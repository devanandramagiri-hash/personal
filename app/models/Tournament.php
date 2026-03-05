<?php
require_once APP_ROOT . '/app/core/Model.php';

class Tournament extends Model
{
    protected string $table = 'tournaments';

    public function getActiveTournaments(): array
    {
        return $this->query(
            "SELECT * FROM `{$this->table}` WHERE is_active = 1 AND end_date >= CURDATE() ORDER BY start_date ASC"
        );
    }

    public function getWithParticipantCount(): array
    {
        return $this->query(
            "SELECT t.*, COUNT(r.id) AS participant_count
             FROM `{$this->table}` t
             LEFT JOIN registrations r ON r.tournament_id = t.id AND r.status != 'Cancelled'
             GROUP BY t.id ORDER BY t.created_at DESC"
        );
    }

    public function getParticipants(int $tournamentId): array
    {
        return $this->query(
            "SELECT u.id AS user_id, u.name, u.email, u.phone, u.skill_level,
                    r.id AS registration_id, r.status AS registration_status,
                    r.original_fee, r.discount_amount, r.final_fee, r.registered_at,
                    p.status AS payment_status, p.upi_ref, p.screenshot_path
             FROM registrations r
             JOIN users u ON u.id = r.user_id
             LEFT JOIN payments p ON p.registration_id = r.id
             WHERE r.tournament_id = ? AND r.status != 'Cancelled'
             ORDER BY r.registered_at ASC",
            [$tournamentId]
        );
    }

    public function getStats(): array
    {
        $row = $this->queryOne("SELECT COUNT(*) AS total, SUM(is_active=1) AS active FROM `{$this->table}`");
        $regRow = $this->queryOne("SELECT COUNT(*) AS total_registrations FROM registrations WHERE status != 'Cancelled'");
        return [
            'total'               => (int) ($row['total'] ?? 0),
            'active'              => (int) ($row['active'] ?? 0),
            'total_registrations' => (int) ($regRow['total_registrations'] ?? 0),
        ];
    }

    public function getRevenueByTournament(): array
    {
        return $this->query(
            "SELECT t.title, COALESCE(SUM(p.amount), 0) AS total_revenue
             FROM `{$this->table}` t
             LEFT JOIN payments p ON p.tournament_id = t.id AND p.status = 'Approved'
             GROUP BY t.id, t.title ORDER BY total_revenue DESC"
        );
    }

    public function getMonthlyRevenue(): array
    {
        return $this->query(
            "SELECT DATE_FORMAT(p.created_at, '%Y-%m') AS month,
                    COALESCE(SUM(p.amount), 0) AS revenue
             FROM payments p
             WHERE p.status = 'Approved' AND p.created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
             GROUP BY DATE_FORMAT(p.created_at, '%Y-%m') ORDER BY month ASC"
        );
    }

    public function getMostPopular(): ?array
    {
        return $this->queryOne(
            "SELECT t.*, COUNT(r.id) AS participant_count
             FROM `{$this->table}` t
             LEFT JOIN registrations r ON r.tournament_id = t.id AND r.status != 'Cancelled'
             GROUP BY t.id ORDER BY participant_count DESC LIMIT 1"
        );
    }

    public function getRegistrationTrend(): array
    {
        return $this->query(
            "SELECT DATE(r.registered_at) AS day, COUNT(*) AS registrations
             FROM registrations r
             WHERE r.registered_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
             GROUP BY DATE(r.registered_at) ORDER BY day ASC"
        );
    }

    public function createTournament(array $data): int
    {
        $allowed = ['title','description','entry_fee','start_date','end_date','max_participants','tournament_type','upi_id','is_active','created_by'];
        return $this->insert(array_intersect_key($data, array_flip($allowed)));
    }

    public function updateTournament(int $id, array $data): bool
    {
        $allowed = ['title','description','entry_fee','start_date','end_date','max_participants','tournament_type','upi_id','is_active'];
        $filtered = array_intersect_key($data, array_flip($allowed));
        return !empty($filtered) && $this->update($id, $filtered);
    }

    public function toggleStatus(int $id): bool
    {
        return (bool) $this->query(
            "UPDATE `{$this->table}` SET is_active = IF(is_active = 1, 0, 1) WHERE id = ?",
            [$id]
        );
    }

    public function getWithDetails(int $id): ?array
    {
        return $this->queryOne(
            "SELECT t.*, COUNT(DISTINCT r.id) AS participant_count,
                    COALESCE(SUM(CASE WHEN p.status='Approved' THEN p.amount ELSE 0 END), 0) AS total_revenue
             FROM `{$this->table}` t
             LEFT JOIN registrations r ON r.tournament_id = t.id AND r.status != 'Cancelled'
             LEFT JOIN payments p ON p.tournament_id = t.id
             WHERE t.id = ? GROUP BY t.id",
            [$id]
        );
    }
}
