<?php

declare(strict_types=1);

class User extends Model
{
    public function findByEmail(string $email): ?array
    {
        $result = $this->query(
            'SELECT u.*, r.role_name AS role FROM users u
             JOIN roles r ON u.role_id = r.role_id
             WHERE u.email = ? AND u.active = 1 LIMIT 1',
            [$email], 's'
        );
        $row = $result->fetch_assoc();
        return $row ?: null;
    }

    public function findById(int $id): ?array
    {
        $result = $this->query(
            'SELECT u.*, r.role_name AS role FROM users u
             JOIN roles r ON u.role_id = r.role_id
             WHERE u.user_id = ? LIMIT 1',
            [$id], 'i'
        );
        $row = $result->fetch_assoc();
        return $row ?: null;
    }

    public function getAll(int $offset = 0, int $limit = 20): array
    {
        $result = $this->query(
            'SELECT u.user_id, u.name, u.email, u.phone, u.active, u.created_at,
                    r.role_name AS role
             FROM users u JOIN roles r ON u.role_id = r.role_id
             ORDER BY u.created_at DESC
             LIMIT ? OFFSET ?',
            [$limit, $offset], 'ii'
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function countAll(): int
    {
        $result = $this->query('SELECT COUNT(*) AS total FROM users');
        return (int)$result->fetch_assoc()['total'];
    }

    public function create(string $name, string $email, string $password, int $roleId = 3, string $phone = ''): int
    {
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        $this->execute(
            'INSERT INTO users (name, email, password_hash, role_id, phone) VALUES (?, ?, ?, ?, ?)',
            [$name, $email, $hash, $roleId, $phone], 'sssis'
        );
        return $this->lastInsertId();
    }

    public function update(int $id, array $fields): bool
    {
        $allowed = ['name', 'email', 'phone', 'active', 'role_id'];
        $sets    = [];
        $params  = [];
        $types   = '';

        foreach ($fields as $k => $v) {
            if (!in_array($k, $allowed, true)) continue;
            $sets[]  = "$k = ?";
            $params[] = $v;
            $types   .= is_int($v) ? 'i' : 's';
        }

        if (empty($sets)) return false;

        $params[] = $id;
        $types   .= 'i';
        $affected = $this->execute(
            'UPDATE users SET ' . implode(', ', $sets) . ' WHERE user_id = ?',
            $params, $types
        );
        return $affected > 0;
    }

    public function updatePassword(int $id, string $password): bool
    {
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        return $this->execute(
            'UPDATE users SET password_hash = ? WHERE user_id = ?',
            [$hash, $id], 'si'
        ) > 0;
    }

    public function delete(int $id): bool
    {
        return $this->execute(
            'UPDATE users SET active = 0 WHERE user_id = ?',
            [$id], 'i'
        ) > 0;
    }

    public function emailExists(string $email, int $excludeId = 0): bool
    {
        $result = $this->query(
            'SELECT 1 FROM users WHERE email = ? AND user_id != ?',
            [$email, $excludeId], 'si'
        );
        return (bool)$result->num_rows;
    }

    public function countByRole(): array
    {
        $result = $this->query(
            'SELECT r.role_name, COUNT(u.user_id) AS total
             FROM roles r
             LEFT JOIN users u ON r.role_id = u.role_id AND u.active = 1
             GROUP BY r.role_id'
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
