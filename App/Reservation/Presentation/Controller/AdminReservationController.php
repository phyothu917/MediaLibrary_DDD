<?php
namespace App\Reservation\Presentation\Controller;

use App\Reservation\Application\UseCase\GetPendingReservations;
use App\Reservation\Application\UseCase\ApproveReservation;
use App\Reservation\Application\UseCase\RejectReservation;
use App\Reservation\Application\UseCase\GetReservationHistory;

class AdminReservationController
{
    public function __construct(
        private GetPendingReservations $getPending,
        private ApproveReservation $approve,
        private RejectReservation $reject,
        private GetReservationHistory $history,
    ) {
        $this->ensureAdmin();
    }

    private function ensureAdmin(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (
            !isset($_SESSION['user']) ||
            $_SESSION['user']['role'] !== 'admin'
        ) {
            header('Location: index.php?page=login');
            exit();
        }
    }

    public function index(): void
    {
        $reservations = $this->getPending->execute();
        require BASE_PATH . '/view/admin/reservations.php';
    }

    public function approve(): void
    {
        $id = (int) $_GET['id'];
        $adminId = (int) $_SESSION['user']['id'];

        $this->approve->execute($id, $adminId);

        header('Location: index.php?page=admin-reservations');
        exit();
    }

    public function reject(): void
    {
        $id = (int) $_GET['id'];
        $adminId = (int) $_SESSION['user']['id'];

        $this->reject->execute($id, $adminId);

        header('Location: index.php?page=admin-reservations');
        exit();
    }

    public function history(): void
    {
        $reservations = $this->history->execute();
        require BASE_PATH . '/view/admin/reservation_history.php';
    }
}
?>
