<?php

declare(strict_types=1);

class Payment extends Model
{
    public function getByUser(int $userId): array
    {
        $result = $this->query(
            'SELECT * FROM payments WHERE user_id = ? ORDER BY payment_date DESC',
            [$userId], 'i'
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getAll(int $offset = 0, int $limit = 20): array
    {
        $result = $this->query(
            'SELECT p.*, u.name AS user_name, u.email
             FROM payments p JOIN users u ON p.user_id = u.user_id
             ORDER BY p.payment_date DESC LIMIT ? OFFSET ?',
            [$limit, $offset], 'ii'
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function create(int $userId, float $amount, string $method, string $description = ''): int
    {
        $this->execute(
            'INSERT INTO payments (user_id, amount, payment_method, description) VALUES (?, ?, ?, ?)',
            [$userId, $amount, $method, $description], 'idss'
        );
        return $this->lastInsertId();
    }

    public function totalRevenue(): float
    {
        $result = $this->query(
            "SELECT COALESCE(SUM(amount), 0) AS total FROM payments WHERE status = 'completed'"
        );
        return (float)$result->fetch_assoc()['total'];
    }

    public function monthlyRevenue(): array
    {
        $result = $this->query(
            "SELECT DATE_FORMAT(payment_date, '%Y-%m') AS month,
                    SUM(amount) AS revenue,
                    COUNT(*) AS transactions
             FROM payments WHERE status='completed'
             GROUP BY month ORDER BY month DESC LIMIT 6"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
