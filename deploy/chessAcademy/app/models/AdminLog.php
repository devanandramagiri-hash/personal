<?php
require_once APP_ROOT . '/app/core/Model.php';

class AdminLog extends Model
{
    protected string $table = 'admin_logs';

    public function log(int $adminId, string $action, ?string $entityType = null, ?int $entityId = null, ?string $details = null): int
    {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? null;
        if ($ip && str_contains($ip, ',')) $ip = trim(explode(',', $ip)[0]);

        return $this->insert([
            'admin_id'    => $adminId,
            'action'      => $action,
            'entity_type' => $entityType,
            'entity_id'   => $entityId,
            'details'     => $details,
            'ip_address'  => $ip,
        ]);
    }

    public function getRecentLogs(int $limit = 50): array
    {
        return $this->query(
            "SELECT al.*, u.name AS admin_name, u.email AS admin_email
             FROM `{$this->table}` al
             JOIN users u ON u.id = al.admin_id
             ORDER BY al.created_at DESC LIMIT ?",
            [$limit]
        );
    }

    public function getLogsByAdmin(int $adminId, int $page = 1): array
    {
        $perPage = 25;
        $offset  = ($page - 1) * $perPage;

        $total = (int) ($this->queryOne(
            "SELECT COUNT(*) AS cnt FROM `{$this->table}` WHERE admin_id = ?",
            [$adminId]
        )['cnt'] ?? 0);

        $data = $this->query(
            "SELECT al.*, u.name AS admin_name
             FROM `{$this->table}` al
             JOIN users u ON u.id = al.admin_id
             WHERE al.admin_id = ?
             ORDER BY al.created_at DESC LIMIT {$perPage} OFFSET {$offset}",
            [$adminId]
        );

        return ['data' => $data, 'total' => $total, 'pages' => (int) ceil($total / $perPage), 'current_page' => $page];
    }
}
