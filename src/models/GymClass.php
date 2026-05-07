<?php

declare(strict_types=1);

class GymClass extends Model
{
    public function getAll(bool $activeOnly = false, int $offset = 0, int $limit = 20): array
    {
        $where = $activeOnly ? 'WHERE active = 1 AND schedule >= NOW()' : '';
        $result = $this->query(
            "SELECT * FROM view_classes_detail $where ORDER BY schedule ASC LIMIT ? OFFSET ?",
            [$limit, $offset], 'ii'
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function findById(int $id): ?array
    {
        $result = $this->query(
            'SELECT * FROM view_classes_detail WHERE class_id = ?',
            [$id], 'i'
        );
        $row = $result->fetch_assoc();
        return $row ?: null;
    }

    public function countAll(bool $activeOnly = false): int
    {
        $where  = $activeOnly ? 'WHERE active = 1 AND schedule >= NOW()' : '';
        $result = $this->query("SELECT COUNT(*) AS total FROM classes $where");
        return (int)$result->fetch_assoc()['total'];
    }

    public function create(array $data): int
    {
        $this->execute(
            'INSERT INTO classes (trainer_id, name, description, capacity, price, duration_minutes, schedule, location)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $data['trainer_id'],
                $data['name'],
                $data['description'] ?? '',
                $data['capacity'],
                $data['price'] ?? 0,
                $data['duration_minutes'],
                $data['schedule'],
                $data['location'] ?? 'Sala Principal',
            ],
            'issidiss'
        );
        return $this->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        return $this->execute(
            'UPDATE classes SET name=?, description=?, capacity=?, price=?, duration_minutes=?,
             schedule=?, location=?, trainer_id=?, active=?
             WHERE class_id=?',
            [
                $data['name'],
                $data['description'] ?? '',
                $data['capacity'],
                $data['price'] ?? 0,
                $data['duration_minutes'],
                $data['schedule'],
                $data['location'] ?? 'Sala Principal',
                $data['trainer_id'],
                $data['active'] ?? 1,
                $id,
            ],
            'ssidissiii'
        ) > 0;
    }

    public function delete(int $id): bool
    {
        return $this->execute(
            'UPDATE classes SET active = 0 WHERE class_id = ?',
            [$id], 'i'
        ) > 0;
    }

    public function getUpcomingCount(): int
    {
        $result = $this->query(
            'SELECT COUNT(*) AS total FROM classes WHERE active = 1 AND schedule >= NOW()'
        );
        return (int)$result->fetch_assoc()['total'];
    }

    public function getByTrainer(int $trainerId): array
    {
        $result = $this->query(
            'SELECT * FROM view_classes_detail WHERE trainer_id = ? ORDER BY schedule',
            [$trainerId], 'i'
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
