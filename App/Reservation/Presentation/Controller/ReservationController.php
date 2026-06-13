<?php
namespace App\Reservation\Presentation\Controller;

use App\Reservation\Application\UseCase\CreateReservation;
use App\Reservation\Application\UseCase\GetUserReservations;
use App\Shared\Application\Auth\AuthService;

class ReservationController
{
    public function __construct(
        private CreateReservation $createReservation,
        private GetUserReservations $getUserReservations,
        private AuthService $auth
    ) {}

    public function store(): void
    {
        $this->auth->requireLogin();

        $userId = $this->auth->id();
        $mediaId = (int) ($_POST['media_id'] ?? 0);

        if ($mediaId <= 0) {
            throw new \InvalidArgumentException("Invalid media ID");
        }

        $this->createReservation->execute($userId, $mediaId);

        header("Location: index.php?page=details&id=$mediaId");
        exit();
    }

    public function myReservations(): void
    {
        $this->auth->requireLogin();

        $reservations = $this->getUserReservations->execute(
            $this->auth->id()
        );

        require BASE_PATH . '/view/reservations/my_reservations.php';
    }
}