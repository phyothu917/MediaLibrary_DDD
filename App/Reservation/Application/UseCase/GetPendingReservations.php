<?php
namespace App\Reservation\Application\UseCase;

use App\Reservation\Domain\Repository\ReservationRepositoryInterface;

class GetPendingReservations
{
    public function __construct(
        private ReservationRepositoryInterface $repo
    ) {}

    public function execute(): array
    {
        return $this->repo->getPending();
    }
}
?>