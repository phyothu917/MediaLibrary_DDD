<?php

namespace App\Reservation\Infrastructure\Repository;

use App\Shared\Infrastructure\BaseRepository;
use App\Reservation\Domain\Repository\ReservationRepositoryInterface;
use PDO;

class ReservationRepository extends BaseRepository implements
    ReservationRepositoryInterface
{
    protected function map(array $row): mixed
    {
        return $row;
    }

    public function createReservation(int $userId, int $mediaId): bool
    {
        return $this->call('sp_create_reservation', [
            $userId,
            $mediaId,
        ])->rowCount() > 0;
    }

    public function approve(int $reservationId, int $adminId): bool
    {
        return $this->call('sp_approve_reservation', [
            $reservationId,
            $adminId,
        ])->rowCount() > 0;
    }

    public function reject(int $reservationId, int $adminId): bool
    {
        return $this->call('sp_reject_reservation', [
            $reservationId,
            $adminId,
        ])->rowCount() > 0;
    }

    public function getByUser(int $userId): array
    {
        return $this->call('sp_get_user_reservations', [$userId])->fetchAll(
            PDO::FETCH_ASSOC,
        );
    }

    public function getPending(): array
    {
        return $this->call('sp_get_pending_reservations')->fetchAll(
            PDO::FETCH_ASSOC,
        );
    }

    public function getStatus(int $userId, int $mediaId): ?array
    {
        return $this->query(
            "SELECT reservation_id, status, created_at
             FROM reservations
             WHERE user_id = ? AND media_id = ?
             ORDER BY created_at DESC
             LIMIT 1",
            [$userId, $mediaId],
        )->fetch(PDO::FETCH_ASSOC) ?:
            null;
    }

    public function getHistory(): array
    {
        return $this->call('sp_get_reservation_history')->fetchAll(
            PDO::FETCH_ASSOC,
        );
    }

    public function markPaid(int $reservationId): bool
    {
        return $this->query(
            "UPDATE reservations
             SET status = 'PAID', paid_at = NOW()
             WHERE reservation_id = ?",
            [$reservationId],
        )->rowCount() > 0;
    }
}
