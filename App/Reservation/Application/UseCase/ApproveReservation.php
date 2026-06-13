<?php
namespace App\Reservation\Application\UseCase;

use App\Reservation\Domain\Repository\ReservationRepositoryInterface;

class ApproveReservation
{
    public function __construct(private ReservationRepositoryInterface $repo) {}

    public function execute(int $reservationId, int $adminId): bool
    {
        return $this->repo->approve($reservationId, $adminId);
    }
}
?>
