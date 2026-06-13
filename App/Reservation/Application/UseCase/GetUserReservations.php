<?php
namespace App\Reservation\Application\UseCase;

use App\Reservation\Domain\Repository\ReservationRepositoryInterface;

class GetUserReservations
{
    public function __construct(
        private ReservationRepositoryInterface $repo
    ) {}

    public function execute(int $userId): array
    {
        return $this->repo->getByUser($userId);
    }
}
?>