<?php

declare(strict_types=1);

class Reservation extends Model
{
    /**
     * Llama al procedimiento almacenado CreateReservation.
     * Retorna: 0=OK, 1=ya reservado, 2=sin plazas, 3=clase inactiva
     */
    public function create(int $userId, int $classId): int
    {
        try {
            $stmt = $this->db->prepare('CALL CreateReservation(?, ?, @gym_result)');
            $stmt->bind_param('ii', $userId, $classId);
            $stmt->execute();

            do {
                $rs = $stmt->get_result();
                if ($rs) $rs->free();
            } while ($stmt->more_results() && $stmt->next_result());

            $stmt->close();

            $row = $this->db->query('SELECT @gym_result AS result');
            return (int)($row->fetch_assoc()['result'] ?? -1);

        } catch (\mysqli_sql_exception $e) {
            error_log('Reservation::create error: ' . $e->getMessage());
            // Duplicate entry = ya reservado
            if (str_contains($e->getMessage(), 'Duplicate entry')) {
                return 1;
            }
            return -1;
        }
    }

    public function cancel(int $reservationId, int $userId): bool
    {
        return $this->execute(
            "UPDATE reservations SET status = 'cancelled'
             WHERE reservation_id = ? AND user_id = ? AND status = 'confirmed'",
            [$reservationId, $userId], 'ii'
        ) > 0;
    }

    public function getByUser(int $userId): array
    {
        $result = $this->query(
            'SELECT * FROM view_reservations_detail WHERE user_id = ? ORDER BY schedule DESC',
            [$userId], 'i'
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getAll(int $offset = 0, int $limit = 20): array
    {
        $result = $this->query(
            'SELECT * FROM view_reservations_detail ORDER BY reserved_at DESC LIMIT ? OFFSET ?',
            [$limit, $offset], 'ii'
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function countAll(): int
    {
        $result = $this->query("SELECT COUNT(*) AS total FROM reservations WHERE status = 'confirmed'");
        return (int)$result->fetch_assoc()['total'];
    }

    public function userHasReservation(int $userId, int $classId): bool
    {
        $result = $this->query(
            "SELECT 1 FROM reservations WHERE user_id=? AND class_id=? AND status='confirmed'",
            [$userId, $classId], 'ii'
        );
        return (bool)$result->num_rows;
    }

    public function getRecentActivity(int $limit = 5): array
    {
        $result = $this->query(
            'SELECT * FROM view_reservations_detail ORDER BY reserved_at DESC LIMIT ?',
            [$limit], 'i'
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getRecentByTrainer(int $trainerId, int $limit = 5): array
    {
        $result = $this->query(
            "SELECT vr.* FROM view_reservations_detail vr
             JOIN classes c ON vr.class_id = c.class_id
             WHERE c.trainer_id = ? AND vr.status = 'confirmed'
             ORDER BY vr.reserved_at DESC LIMIT ?",
            [$trainerId, $limit], 'ii'
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function countByTrainer(int $trainerId): int
    {
        $result = $this->query(
            "SELECT COUNT(*) AS total FROM reservations r
             JOIN classes c ON r.class_id = c.class_id
             WHERE c.trainer_id = ? AND r.status = 'confirmed'",
            [$trainerId], 'i'
        );
        return (int)$result->fetch_assoc()['total'];
    }

    public function countByUser(int $userId): int
    {
        $result = $this->query(
            "SELECT COUNT(*) AS total FROM reservations WHERE user_id = ? AND status = 'confirmed'",
            [$userId], 'i'
        );
        return (int)$result->fetch_assoc()['total'];
    }

    public function getUpcomingByUser(int $userId, int $limit = 3): array
    {
        $result = $this->query(
            "SELECT vr.* FROM view_reservations_detail vr
             WHERE vr.user_id = ? AND vr.status = 'confirmed' AND vr.schedule >= NOW()
             ORDER BY vr.schedule ASC LIMIT ?",
            [$userId, $limit], 'ii'
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
