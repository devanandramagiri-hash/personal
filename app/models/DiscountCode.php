<?php
require_once APP_ROOT . '/app/core/Model.php';

class DiscountCode extends Model
{
    protected string $table = 'discount_codes';

    public function findByCode(string $code): ?array
    {
        return $this->queryOne(
            "SELECT * FROM `{$this->table}` WHERE UPPER(code) = UPPER(?) LIMIT 1",
            [$code]
        );
    }

    public function validate(string $code, int $tournamentId, int $userId): array
    {
        $discount = $this->findByCode($code);

        if (!$discount)
            return ['valid' => false, 'message' => 'Discount code not found.', 'discount' => null];
        if (!$discount['is_active'])
            return ['valid' => false, 'message' => 'This discount code is inactive.', 'discount' => null];
        if (strtotime($discount['expiry_date']) < strtotime(date('Y-m-d')))
            return ['valid' => false, 'message' => 'This discount code has expired.', 'discount' => null];
        if ($discount['used_count'] >= $discount['max_usage'])
            return ['valid' => false, 'message' => 'Usage limit reached.', 'discount' => null];
        if ($discount['tournament_id'] !== null && (int) $discount['tournament_id'] !== $tournamentId)
            return ['valid' => false, 'message' => 'Code not valid for this tournament.', 'discount' => null];

        $alreadyUsed = $this->queryOne(
            "SELECT du.id FROM discount_usage du
             JOIN registrations r ON r.id = du.registration_id
             WHERE du.discount_code_id = ? AND du.user_id = ? AND r.tournament_id = ? LIMIT 1",
            [$discount['id'], $userId, $tournamentId]
        );

        if ($alreadyUsed)
            return ['valid' => false, 'message' => 'You have already used this code for this tournament.', 'discount' => null];

        return ['valid' => true, 'message' => 'Discount code is valid.', 'discount' => $discount];
    }

    public function calculateDiscount(array $discountCode, float $originalFee): array
    {
        $discountAmount = $discountCode['discount_type'] === 'Percentage'
            ? round($originalFee * ($discountCode['value'] / 100), 2)
            : min((float) $discountCode['value'], $originalFee);

        return [
            'discount_amount' => $discountAmount,
            'final_fee'       => round(max(0.0, $originalFee - $discountAmount), 2),
        ];
    }

    public function incrementUsage(int $id): bool
    {
        return (bool) $this->query(
            "UPDATE `{$this->table}` SET used_count = used_count + 1 WHERE id = ?",
            [$id]
        );
    }

    public function getActiveWithTournament(): array
    {
        return $this->query(
            "SELECT dc.*, t.title AS tournament_title
             FROM `{$this->table}` dc
             LEFT JOIN tournaments t ON t.id = dc.tournament_id
             ORDER BY dc.created_at DESC"
        );
    }

    public function createCode(array $data): int
    {
        $allowed = ['code','discount_type','value','expiry_date','max_usage','tournament_id','is_active','created_by'];
        return $this->insert(array_intersect_key($data, array_flip($allowed)));
    }

    public function toggleStatus(int $id): bool
    {
        return (bool) $this->query(
            "UPDATE `{$this->table}` SET is_active = IF(is_active = 1, 0, 1) WHERE id = ?",
            [$id]
        );
    }

    public function getStats(): array
    {
        $row = $this->queryOne(
            "SELECT COUNT(*) AS total, SUM(is_active=1) AS active, COALESCE(SUM(used_count),0) AS total_usage
             FROM `{$this->table}`"
        );
        return [
            'total'       => (int) ($row['total']       ?? 0),
            'active'      => (int) ($row['active']      ?? 0),
            'total_usage' => (int) ($row['total_usage'] ?? 0),
        ];
    }

    public function getWithUsage(int $id): ?array
    {
        $code = $this->findById($id);
        if (!$code) return null;

        $code['usage_list'] = $this->query(
            "SELECT du.*, u.name AS user_name, u.email AS user_email,
                    t.title AS tournament_title, r.final_fee
             FROM discount_usage du
             JOIN users u ON u.id = du.user_id
             JOIN registrations r ON r.id = du.registration_id
             JOIN tournaments t ON t.id = r.tournament_id
             WHERE du.discount_code_id = ? ORDER BY du.used_at DESC",
            [$id]
        );
        return $code;
    }
}
