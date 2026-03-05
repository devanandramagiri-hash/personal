<?php
/**
 * Base Model - PDO wrapper with common CRUD operations
 */
class Model
{
    protected PDO $db;
    protected string $table = '';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findAll(string $conditions = '', array $params = [], string $orderBy = 'id DESC', ?int $limit = null, ?int $offset = null): array
    {
        $sql = "SELECT * FROM `{$this->table}`";
        if ($conditions) $sql .= " WHERE {$conditions}";
        if ($orderBy)    $sql .= " ORDER BY {$orderBy}";
        if ($limit !== null) $sql .= " LIMIT {$limit}";
        if ($offset !== null) $sql .= " OFFSET {$offset}";
        return $this->query($sql, $params);
    }

    public function findById(int $id): ?array
    {
        $result = $this->query("SELECT * FROM `{$this->table}` WHERE id = ? LIMIT 1", [$id]);
        return $result[0] ?? null;
    }

    public function findWhere(string $conditions, array $params = []): ?array
    {
        $result = $this->query("SELECT * FROM `{$this->table}` WHERE {$conditions} LIMIT 1", $params);
        return $result[0] ?? null;
    }

    public function findAllWhere(string $conditions, array $params = [], string $orderBy = 'id DESC'): array
    {
        $sql = "SELECT * FROM `{$this->table}` WHERE {$conditions}";
        if ($orderBy) $sql .= " ORDER BY {$orderBy}";
        return $this->query($sql, $params);
    }

    public function insert(array $data): int
    {
        $cols = array_keys($data);
        $placeholders = implode(', ', array_fill(0, count($cols), '?'));
        $colList = implode(', ', array_map(fn($c) => "`{$c}`", $cols));
        $sql = "INSERT INTO `{$this->table}` ({$colList}) VALUES ({$placeholders})";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(array_values($data));
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        if (empty($data)) return false;
        $set = implode(', ', array_map(fn($c) => "`{$c}` = ?", array_keys($data)));
        $sql = "UPDATE `{$this->table}` SET {$set} WHERE id = ?";
        $values = array_values($data);
        $values[] = $id;
        return $this->db->prepare($sql)->execute($values);
    }

    public function delete(int $id): bool
    {
        return $this->db->prepare("DELETE FROM `{$this->table}` WHERE id = ?")->execute([$id]);
    }

    public function count(string $conditions = '', array $params = []): int
    {
        $sql = "SELECT COUNT(*) AS cnt FROM `{$this->table}`";
        if ($conditions) $sql .= " WHERE {$conditions}";
        $row = $this->queryOne($sql, $params);
        return (int) ($row['cnt'] ?? 0);
    }

    public function paginate(int $page = 1, int $perPage = 15, string $conditions = '', array $params = [], string $orderBy = 'id DESC'): array
    {
        $page   = max(1, $page);
        $offset = ($page - 1) * $perPage;
        $total  = $this->count($conditions, $params);
        $pages  = (int) ceil($total / $perPage);
        $data   = $this->findAll($conditions, $params, $orderBy, $perPage, $offset);
        return ['data' => $data, 'total' => $total, 'pages' => $pages, 'current' => $page];
    }

    public function query(string $sql, array $params = []): array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function queryOne(string $sql, array $params = []): ?array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row !== false ? $row : null;
    }
}
