<?php
require_once APP_ROOT . '/app/core/Model.php';

class Registration extends Model
{
    protected string $table = 'registrations';

    public function isRegistered(int $userId, int $tournamentId): bool
    {
        return (bool) $this->queryOne(
            "SELECT id FROM `{$this->table}` WHERE user_id = ? AND tournament_id = ? LIMIT 1",
            [$userId, $tournamentId]
        );
    }

    public function getUserRegistrations(int $userId): array
    {
        return $this->query(
            "SELECT r.*, r.status AS registration_status, t.title AS tournament_title, t.start_date, t.end_date,
                    t.tournament_type, t.entry_fee, t.upi_id,
                    p.status AS payment_status, p.screenshot_path, p.upi_ref, p.id AS payment_id
             FROM `{$this->table}` r
             JOIN tournaments t ON t.id = r.tournament_id
             LEFT JOIN payments p ON p.registration_id = r.id
             WHERE r.user_id = ? ORDER BY r.registered_at DESC",
            [$userId]
        );
    }

    public function registerUser(array $data): int
    {
        $allowed = ['user_id','tournament_id','discount_code_id','original_fee','discount_amount','final_fee','status'];
        return $this->insert(array_intersect_key($data, array_flip($allowed)));
    }

    public function getStats(): array
    {
        $row = $this->queryOne(
            "SELECT COUNT(*) AS total, SUM(status='Confirmed') AS confirmed, SUM(status='Pending') AS pending
             FROM `{$this->table}`"
        );
        return [
            'total'     => (int) ($row['total']     ?? 0),
            'confirmed' => (int) ($row['confirmed'] ?? 0),
            'pending'   => (int) ($row['pending']   ?? 0),
        ];
    }

    public function getByTournamentWithUser(int $tournamentId): array
    {
        return $this->query(
            "SELECT r.*, u.name AS user_name, u.email AS user_email, u.phone AS user_phone, u.skill_level,
                    p.id AS payment_id, p.status AS payment_status, p.amount AS payment_amount,
                    p.upi_ref, p.screenshot_path, p.reviewed_at
             FROM `{$this->table}` r
             JOIN users u ON u.id = r.user_id
             LEFT JOIN payments p ON p.registration_id = r.id
             WHERE r.tournament_id = ? ORDER BY r.registered_at ASC",
            [$tournamentId]
        );
    }

    public function cancelRegistration(int $id): bool
    {
        return $this->update($id, ['status' => 'Cancelled']);
    }

    public function confirmRegistration(int $id): bool
    {
        return $this->update($id, ['status' => 'Confirmed']);
    }
}
