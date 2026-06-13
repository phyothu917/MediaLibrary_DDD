<?php
namespace App\Reservation\Application\UseCase;
use App\Reservation\Domain\Repository\ReservationRepositoryInterface;

class CreateReservation
{
    public function __construct(private ReservationRepositoryInterface $repo) {}

    public function execute(int $userId, int $mediaId): void
    {
        if ($userId <= 0 || $mediaId <= 0) {
            throw new \InvalidArgumentException('Invalid input');
        }

        $existing = $this->repo->getStatus($userId, $mediaId);

        if ($existing && $existing['status'] === 'PENDING') {
            throw new \RuntimeException('Already reserved');
        }

        $this->repo->createReservation($userId, $mediaId);
    }
}
?>
