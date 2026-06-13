<?php

namespace App\Reservation\Domain\Repository;

interface ReservationRepositoryInterface
{
    public function createReservation(int $userId, int $mediaId): bool;

    public function approve(int $reservationId, int $adminId): bool;

    public function reject(int $reservationId, int $adminId): bool;

    public function getByUser(int $userId): array;

    public function getPending(): array;

    public function getStatus(int $userId, int $mediaId): ?array;

    public function getHistory(): array;

    public function markPaid(int $reservationId): bool;
}