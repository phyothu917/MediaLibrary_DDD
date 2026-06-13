<?php
namespace App\Reservation\Application\UseCase;

use App\Reservation\Domain\Repository\ReservationRepositoryInterface;

class PayReservation
{
    public function __construct(private ReservationRepositoryInterface $repo) {}

    public function execute(int $reservationId): bool
    {
        return $this->repo->markPaid($reservationId);
    }
}
