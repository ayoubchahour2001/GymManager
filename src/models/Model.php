<?php

declare(strict_types=1);

abstract class Model
{
    protected mysqli $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    protected function query(string $sql, array $params = [], string $types = ''): mysqli_result|bool
    {
        try {
            $stmt = $this->db->prepare($sql);
            if (!$stmt) {
                throw new RuntimeException('Prepare failed: ' . $this->db->error);
            }
            if (!empty($params)) {
                if ($types === '') $types = str_repeat('s', count($params));
                $stmt->bind_param($types, ...$params);
            }
            $stmt->execute();
            return $stmt->get_result();
        } catch (\mysqli_sql_exception $e) {
            Logger::dbQueryError($e->getMessage(), $sql);
            throw new RuntimeException('Error de base de datos: ' . $e->getMessage(), 0, $e);
        }
    }

    protected function execute(string $sql, array $params = [], string $types = ''): int
    {
        try {
            $stmt = $this->db->prepare($sql);
            if (!$stmt) {
                throw new RuntimeException('Prepare failed: ' . $this->db->error);
            }
            if (!empty($params)) {
                if ($types === '') $types = str_repeat('s', count($params));
                $stmt->bind_param($types, ...$params);
            }
            $stmt->execute();
            return $stmt->affected_rows;
        } catch (\mysqli_sql_exception $e) {
            Logger::dbQueryError($e->getMessage(), $sql);
            throw new RuntimeException('Error de base de datos: ' . $e->getMessage(), 0, $e);
        }
    }

    protected function lastInsertId(): int
    {
        return (int)$this->db->insert_id;
    }
}
