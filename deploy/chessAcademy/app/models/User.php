<?php
require_once APP_ROOT . '/app/core/Model.php';

class User extends Model
{
    protected string $table = 'users';

    public function findByEmail(string $email): ?array
    {
        return $this->queryOne("SELECT * FROM `{$this->table}` WHERE email = ? LIMIT 1", [$email]);
    }

    public function createUser(array $data): int
    {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT, ['cost' => 12]);
        $allowed = ['role_id', 'name', 'email', 'phone', 'password', 'age', 'skill_level', 'avatar'];
        return $this->insert(array_intersect_key($data, array_flip($allowed)));
    }

    public function authenticate(string $email, string $password): array|false
    {
        $user = $this->findByEmail($email);
        if (!$user || !$user['is_active'] || !password_verify($password, $user['password'])) {
            return false;
        }
        return $user;
    }

    public function updateProfile(int $id, array $data): bool
    {
        $allowed = ['name', 'phone', 'age', 'skill_level', 'avatar'];
        $filtered = array_intersect_key($data, array_flip($allowed));
        return !empty($filtered) && $this->update($id, $filtered);
    }

    public function updatePassword(int $id, string $newPassword): bool
    {
        return $this->update($id, ['password' => password_hash($newPassword, PASSWORD_DEFAULT, ['cost' => 12])]);
    }

    public function setResetToken(string $email): string|false
    {
        $user = $this->findByEmail($email);
        if (!$user) return false;

        $token = bin2hex(random_bytes(32));
        $this->update($user['id'], [
            'reset_token'   => $token,
            'reset_expires' => date('Y-m-d H:i:s', time() + 3600),
        ]);
        return $token;
    }

    public function validateResetToken(string $token): ?array
    {
        return $this->queryOne(
            "SELECT * FROM `{$this->table}` WHERE reset_token = ? AND reset_expires > NOW() LIMIT 1",
            [$token]
        );
    }

    public function resetPassword(int $userId, string $newPassword): bool
    {
        return $this->update($userId, [
            'password'      => password_hash($newPassword, PASSWORD_DEFAULT, ['cost' => 12]),
            'reset_token'   => null,
            'reset_expires' => null,
        ]);
    }

    public function getStats(): array
    {
        $row = $this->queryOne(
            "SELECT COUNT(*) AS total, SUM(is_active=1) AS active, SUM(role_id=1) AS admins FROM `{$this->table}`"
        );
        return [
            'total'  => (int) ($row['total']  ?? 0),
            'active' => (int) ($row['active'] ?? 0),
            'admins' => (int) ($row['admins'] ?? 0),
        ];
    }

    public function getUsersWithPagination(int $page = 1, string $search = ''): array
    {
        $perPage = RECORDS_PER_PAGE;
        $offset  = ($page - 1) * $perPage;
        $params  = [];
        $where   = '';

        if ($search !== '') {
            $where  = "WHERE (u.name LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)";
            $like   = "%{$search}%";
            $params = [$like, $like, $like];
        }

        $total = (int) ($this->queryOne("SELECT COUNT(*) AS cnt FROM `{$this->table}` u {$where}", $params)['cnt'] ?? 0);

        $data = $this->query(
            "SELECT u.*, r.name AS role FROM `{$this->table}` u
             JOIN roles r ON r.id = u.role_id
             {$where} ORDER BY u.created_at DESC LIMIT {$perPage} OFFSET {$offset}",
            $params
        );

        return ['data' => $data, 'total' => $total, 'pages' => (int) ceil($total / $perPage), 'current_page' => $page];
    }
}
