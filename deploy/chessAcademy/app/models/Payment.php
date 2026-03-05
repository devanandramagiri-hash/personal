<?php
require_once APP_ROOT . '/app/core/Model.php';

class Payment extends Model
{
    protected string $table = 'payments';

    public function getByRegistrationId(int $registrationId): ?array
    {
        return $this->queryOne("SELECT * FROM `{$this->table}` WHERE registration_id = ? LIMIT 1", [$registrationId]);
    }

    public function createPayment(array $data): int
    {
        $allowed = ['registration_id','user_id','tournament_id','amount','upi_ref','screenshot_path','status'];
        return $this->insert(array_intersect_key($data, array_flip($allowed)));
    }

    public function approve(int $id, int $adminId, string $note = ''): bool
    {
        return $this->update($id, [
            'status'      => 'Approved',
            'admin_note'  => $note,
            'reviewed_by' => $adminId,
            'reviewed_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function reject(int $id, int $adminId, string $note = ''): bool
    {
        return $this->update($id, [
            'status'      => 'Rejected',
            'admin_note'  => $note,
            'reviewed_by' => $adminId,
            'reviewed_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function uploadScreenshot(int $id, string $screenshotPath): bool
    {
        return $this->update($id, ['screenshot_path' => $screenshotPath]);
    }

    public function getWithDetails(int $id): ?array
    {
        return $this->queryOne(
            "SELECT p.*, u.name AS user_name, u.email AS user_email, u.phone AS user_phone,
                    t.title AS tournament_title, t.start_date, t.end_date, t.upi_id,
                    rv.name AS reviewed_by_name
             FROM `{$this->table}` p
             JOIN users u ON u.id = p.user_id
             JOIN tournaments t ON t.id = p.tournament_id
             LEFT JOIN users rv ON rv.id = p.reviewed_by
             WHERE p.id = ? LIMIT 1",
            [$id]
        );
    }

    public function adminList(array $filters = [], int $page = 1): array
    {
        $perPage    = RECORDS_PER_PAGE;
        $offset     = ($page - 1) * $perPage;
        $conditions = [];
        $params     = [];

        if (!empty($filters['status'])) {
            $conditions[] = "p.status = ?";
            $params[]     = $filters['status'];
        }
        if (!empty($filters['tournament_id'])) {
            $conditions[] = "p.tournament_id = ?";
            $params[]     = (int) $filters['tournament_id'];
        }

        $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';
        $total = (int) ($this->queryOne("SELECT COUNT(*) AS cnt FROM `{$this->table}` p {$where}", $params)['cnt'] ?? 0);

        $data = $this->query(
            "SELECT p.*, u.name AS user_name, u.email AS user_email,
                    t.title AS tournament_title, rv.name AS reviewed_by_name
             FROM `{$this->table}` p
             JOIN users u ON u.id = p.user_id
             JOIN tournaments t ON t.id = p.tournament_id
             LEFT JOIN users rv ON rv.id = p.reviewed_by
             {$where} ORDER BY p.created_at DESC LIMIT {$perPage} OFFSET {$offset}",
            $params
        );

        return ['data' => $data, 'total' => $total, 'pages' => (int) ceil($total / $perPage), 'current_page' => $page];
    }

    public function getRevenueStats(): array
    {
        $row = $this->queryOne(
            "SELECT
                COALESCE(SUM(CASE WHEN status='Approved' THEN amount ELSE 0 END), 0) AS total_revenue,
                COALESCE(SUM(CASE WHEN status='Pending'  THEN amount ELSE 0 END), 0) AS pending_revenue,
                SUM(status='Rejected') AS rejected_count
             FROM `{$this->table}`"
        );
        return [
            'total_revenue'   => (float) ($row['total_revenue']   ?? 0),
            'pending_revenue' => (float) ($row['pending_revenue'] ?? 0),
            'rejected_count'  => (int)   ($row['rejected_count']  ?? 0),
        ];
    }

    public function getUserPayment(int $userId, int $registrationId): ?array
    {
        return $this->queryOne(
            "SELECT * FROM `{$this->table}` WHERE user_id = ? AND registration_id = ? LIMIT 1",
            [$userId, $registrationId]
        );
    }

    public function getPaymentSuccessRate(): float
    {
        $row = $this->queryOne("SELECT COUNT(*) AS total, SUM(status='Approved') AS approved FROM `{$this->table}`");
        $total = (int) ($row['total'] ?? 0);
        if ($total === 0) return 0.0;
        return round(((int) ($row['approved'] ?? 0) / $total) * 100, 2);
    }
}
