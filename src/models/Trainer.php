<?php

declare(strict_types=1);

class Trainer extends Model
{
    public function getAll(): array
    {
        $result = $this->query(
            'SELECT t.trainer_id, t.specialization, t.bio, t.experience_years,
                    u.user_id, u.name, u.email, u.phone, u.active,
                    (SELECT COUNT(*) FROM classes c WHERE c.trainer_id = t.trainer_id AND c.active = 1) AS class_count
             FROM trainers t
             JOIN users u ON t.user_id = u.user_id
             ORDER BY u.name'
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function findById(int $trainerId): ?array
    {
        $result = $this->query(
            'SELECT t.*, u.user_id, u.name, u.email, u.phone, u.active
             FROM trainers t JOIN users u ON t.user_id = u.user_id
             WHERE t.trainer_id = ?',
            [$trainerId], 'i'
        );
        $row = $result->fetch_assoc();
        return $row ?: null;
    }

    public function findByUserId(int $userId): ?array
    {
        $result = $this->query(
            'SELECT t.*, u.name, u.email FROM trainers t
             JOIN users u ON t.user_id = u.user_id
             WHERE t.user_id = ?',
            [$userId], 'i'
        );
        $row = $result->fetch_assoc();
        return $row ?: null;
    }

    public function createProfile(int $userId, string $specialization, int $experienceYears = 0): int
    {
        $this->execute(
            'INSERT INTO trainers (user_id, specialization, experience_years) VALUES (?, ?, ?)',
            [$userId, $specialization, $experienceYears], 'isi'
        );
        return $this->lastInsertId();
    }

    /**
     * Crea usuario con rol trainer + perfil en trainers.
     * Retorna trainer_id.
     */
    public function create(array $data): int
    {
        $hash = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);

        // 1. Insertar usuario con rol trainer (role_id = 2)
        $this->execute(
            'INSERT INTO users (role_id, name, email, password_hash, phone) VALUES (2, ?, ?, ?, ?)',
            [$data['name'], $data['email'], $hash, $data['phone'] ?? ''],
            'ssss'
        );
        $userId = $this->lastInsertId();

        // 2. Insertar perfil trainer
        $this->execute(
            'INSERT INTO trainers (user_id, specialization, bio, experience_years)
             VALUES (?, ?, ?, ?)',
            [$userId, $data['specialization'], $data['bio'] ?? '', (int)($data['experience_years'] ?? 0)],
            'issi'
        );
        return $this->lastInsertId();
    }

    public function update(int $trainerId, array $data): bool
    {
        $trainer = $this->findById($trainerId);
        if (!$trainer) return false;

        $this->execute(
            'UPDATE users SET name=?, email=?, phone=?, active=? WHERE user_id=?',
            [$data['name'], $data['email'], $data['phone'] ?? '', (int)($data['active'] ?? 1), $trainer['user_id']],
            'sssii'
        );

        $this->execute(
            'UPDATE trainers SET specialization=?, bio=?, experience_years=? WHERE trainer_id=?',
            [$data['specialization'], $data['bio'] ?? '', (int)($data['experience_years'] ?? 0), $trainerId],
            'ssii'
        );

        if (!empty($data['password']) && strlen($data['password']) >= 8) {
            $hash = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);
            $this->execute('UPDATE users SET password_hash=? WHERE user_id=?',
                           [$hash, $trainer['user_id']], 'si');
        }

        return true;
    }

    public function delete(int $trainerId): bool
    {
        $trainer = $this->findById($trainerId);
        if (!$trainer) return false;

        return $this->execute(
            'UPDATE users SET active=0 WHERE user_id=?',
            [$trainer['user_id']], 'i'
        ) > 0;
    }

    public function count(): int
    {
        $result = $this->query(
            'SELECT COUNT(*) AS total FROM trainers t
             JOIN users u ON t.user_id = u.user_id WHERE u.active = 1'
        );
        return (int)$result->fetch_assoc()['total'];
    }
}
