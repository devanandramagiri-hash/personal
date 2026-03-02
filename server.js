const express  = require('express');
const Database = require('better-sqlite3');
const bcrypt   = require('bcryptjs');
const jwt      = require('jsonwebtoken');
const path     = require('path');
const fs       = require('fs');

const app = express();
let DB_PATH = process.env.DB_PATH || path.join(__dirname, 'habitflow.db');
try {
  fs.mkdirSync(path.dirname(DB_PATH), { recursive: true });
} catch {
  DB_PATH = path.join(__dirname, 'habitflow.db');
}
const db  = new Database(DB_PATH);

const JWT_SECRET = process.env.JWT_SECRET || 'habitflow-secret-change-in-production';
const PORT       = process.env.PORT || 3000;

// ─── MIDDLEWARE ───────────────────────────────────────────────────────────────
app.use(express.json());
app.use(express.static(path.join(__dirname)));

// ─── DATABASE SETUP ───────────────────────────────────────────────────────────
db.pragma('journal_mode = WAL');
db.pragma('foreign_keys = ON');

db.exec(`
  CREATE TABLE IF NOT EXISTS users (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    username      TEXT    UNIQUE NOT NULL,
    password_hash TEXT    NOT NULL,
    name          TEXT    DEFAULT '',
    created_at    DATETIME DEFAULT CURRENT_TIMESTAMP
  );

  CREATE TABLE IF NOT EXISTS habits (
    id           TEXT    PRIMARY KEY,
    user_id      INTEGER NOT NULL,
    name         TEXT    NOT NULL,
    icon         TEXT    DEFAULT '🎯',
    color        TEXT    DEFAULT '#6366f1',
    cat          TEXT    DEFAULT 'other',
    time_reminder TEXT,
    freq         TEXT    DEFAULT '7',
    created_at   DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
  );

  CREATE TABLE IF NOT EXISTS completions (
    user_id  INTEGER NOT NULL,
    habit_id TEXT    NOT NULL,
    date     TEXT    NOT NULL,
    PRIMARY KEY (user_id, habit_id, date),
    FOREIGN KEY (user_id)  REFERENCES users(id)  ON DELETE CASCADE,
    FOREIGN KEY (habit_id) REFERENCES habits(id) ON DELETE CASCADE
  );

  CREATE TABLE IF NOT EXISTS settings (
    user_id      INTEGER PRIMARY KEY,
    tg_token     TEXT    DEFAULT '',
    tg_chatid    TEXT    DEFAULT '',
    morning      INTEGER DEFAULT 0,
    morning_time TEXT    DEFAULT '08:00',
    evening      INTEGER DEFAULT 0,
    evening_time TEXT    DEFAULT '21:00',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
  );
`);

// ─── AUTH MIDDLEWARE ──────────────────────────────────────────────────────────
function auth(req, res, next) {
  const header = req.headers.authorization;
  if (!header || !header.startsWith('Bearer ')) {
    return res.status(401).json({ error: 'No token provided' });
  }
  try {
    req.user = jwt.verify(header.slice(7), JWT_SECRET);
    next();
  } catch {
    res.status(401).json({ error: 'Invalid or expired token' });
  }
}

// ─── AUTH ROUTES ──────────────────────────────────────────────────────────────
app.post('/api/register', (req, res) => {
  const { username, password, name } = req.body;
  if (!username || !password) {
    return res.status(400).json({ error: 'Username and password are required' });
  }
  if (password.length < 6) {
    return res.status(400).json({ error: 'Password must be at least 6 characters' });
  }
  if (!/^[a-zA-Z0-9_]{3,30}$/.test(username)) {
    return res.status(400).json({ error: 'Username: 3-30 chars, letters/numbers/underscores only' });
  }

  try {
    const hash   = bcrypt.hashSync(password, 10);
    const result = db.prepare(
      'INSERT INTO users (username, password_hash, name) VALUES (?, ?, ?)'
    ).run(username, hash, name || '');

    const userId = result.lastInsertRowid;
    db.prepare('INSERT OR IGNORE INTO settings (user_id) VALUES (?)').run(userId);

    const token = jwt.sign({ id: userId, username }, JWT_SECRET, { expiresIn: '30d' });
    res.json({ token, user: { id: userId, username, name: name || '' } });
  } catch (e) {
    if (e.message.includes('UNIQUE')) {
      res.status(400).json({ error: 'Username already taken' });
    } else {
      console.error(e);
      res.status(500).json({ error: 'Server error' });
    }
  }
});

app.post('/api/login', (req, res) => {
  const { username, password } = req.body;
  if (!username || !password) {
    return res.status(400).json({ error: 'Username and password are required' });
  }

  const user = db.prepare('SELECT * FROM users WHERE username = ?').get(username);
  if (!user || !bcrypt.compareSync(password, user.password_hash)) {
    return res.status(401).json({ error: 'Invalid username or password' });
  }

  db.prepare('INSERT OR IGNORE INTO settings (user_id) VALUES (?)').run(user.id);

  const token = jwt.sign({ id: user.id, username: user.username }, JWT_SECRET, { expiresIn: '30d' });
  res.json({ token, user: { id: user.id, username: user.username, name: user.name } });
});

app.get('/api/me', auth, (req, res) => {
  const user = db.prepare('SELECT id, username, name FROM users WHERE id = ?').get(req.user.id);
  if (!user) return res.status(404).json({ error: 'User not found' });
  res.json(user);
});

// ─── HABITS ROUTES ────────────────────────────────────────────────────────────
app.get('/api/habits', auth, (req, res) => {
  const habits = db.prepare(
    'SELECT * FROM habits WHERE user_id = ? ORDER BY created_at ASC'
  ).all(req.user.id);
  res.json(habits);
});

app.post('/api/habits', auth, (req, res) => {
  const { id, name, icon, color, cat, time, freq } = req.body;
  if (!name || !name.trim()) return res.status(400).json({ error: 'Habit name is required' });

  const habitId = id || String(Date.now());
  db.prepare(`
    INSERT OR REPLACE INTO habits (id, user_id, name, icon, color, cat, time_reminder, freq)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
  `).run(habitId, req.user.id, name.trim(), icon || '🎯', color || '#6366f1', cat || 'other', time || null, freq || '7');

  res.json({ id: habitId });
});

app.put('/api/habits/:id', auth, (req, res) => {
  const { name, icon, color, cat, time, freq } = req.body;
  const result = db.prepare(`
    UPDATE habits SET name=?, icon=?, color=?, cat=?, time_reminder=?, freq=?
    WHERE id=? AND user_id=?
  `).run(name, icon, color, cat, time || null, freq, req.params.id, req.user.id);

  if (result.changes === 0) return res.status(404).json({ error: 'Habit not found' });
  res.json({ ok: true });
});

app.delete('/api/habits/:id', auth, (req, res) => {
  db.prepare('DELETE FROM habits WHERE id=? AND user_id=?').run(req.params.id, req.user.id);
  res.json({ ok: true });
});

// ─── COMPLETIONS ROUTES ───────────────────────────────────────────────────────
app.get('/api/completions', auth, (req, res) => {
  const rows = db.prepare(
    'SELECT habit_id, date FROM completions WHERE user_id=?'
  ).all(req.user.id);

  // Convert to { 'YYYY-MM-DD': { habitId: true } }
  const result = {};
  rows.forEach(r => {
    if (!result[r.date]) result[r.date] = {};
    result[r.date][r.habit_id] = true;
  });
  res.json(result);
});

app.post('/api/completions/toggle', auth, (req, res) => {
  const { habitId, date, done } = req.body;
  if (!habitId || !date) return res.status(400).json({ error: 'habitId and date required' });

  if (done) {
    db.prepare(
      'INSERT OR IGNORE INTO completions (user_id, habit_id, date) VALUES (?, ?, ?)'
    ).run(req.user.id, habitId, date);
  } else {
    db.prepare(
      'DELETE FROM completions WHERE user_id=? AND habit_id=? AND date=?'
    ).run(req.user.id, habitId, date);
  }
  res.json({ ok: true });
});

// ─── SETTINGS ROUTES ─────────────────────────────────────────────────────────
app.get('/api/settings', auth, (req, res) => {
  db.prepare('INSERT OR IGNORE INTO settings (user_id) VALUES (?)').run(req.user.id);
  const s    = db.prepare('SELECT * FROM settings WHERE user_id=?').get(req.user.id);
  const user = db.prepare('SELECT name FROM users WHERE id=?').get(req.user.id);
  res.json({
    name:        user.name        || '',
    token:       s.tg_token      || '',
    chatid:      s.tg_chatid     || '',
    morning:     !!s.morning,
    morningTime: s.morning_time  || '08:00',
    evening:     !!s.evening,
    eveningTime: s.evening_time  || '21:00'
  });
});

app.put('/api/settings', auth, (req, res) => {
  const { name, token, chatid, morning, morningTime, evening, eveningTime } = req.body;

  if (name !== undefined) {
    db.prepare('UPDATE users SET name=? WHERE id=?').run(name, req.user.id);
  }
  db.prepare(`
    INSERT OR REPLACE INTO settings
      (user_id, tg_token, tg_chatid, morning, morning_time, evening, evening_time)
    VALUES (?, ?, ?, ?, ?, ?, ?)
  `).run(
    req.user.id,
    token      || '',
    chatid     || '',
    morning    ? 1 : 0,
    morningTime || '08:00',
    evening    ? 1 : 0,
    eveningTime || '21:00'
  );
  res.json({ ok: true });
});

// ─── START SERVER ─────────────────────────────────────────────────────────────
app.listen(PORT, () => {
  console.log(`\n🎯 HabitFlow running at http://localhost:${PORT}`);
  console.log(`   Database: habitflow.db`);
  console.log(`   Press Ctrl+C to stop\n`);
});
