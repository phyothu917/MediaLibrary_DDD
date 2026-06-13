<?php

namespace App\Catalog\Presentation\Controller;

use App\Catalog\Application\UseCase\GetCatalogItem;
use App\Reservation\Application\UseCase\GetUserReservations;

class DetailsController
{
    private GetCatalogItem $getCatalogItem;
    private GetUserReservations $getUserReservations;

    public function __construct(
        GetCatalogItem $getCatalogItem,
        GetUserReservations $getUserReservations,
    ) {
        $this->getCatalogItem = $getCatalogItem;
        $this->getUserReservations = $getUserReservations;
    }

    public function show(): void
    {
        $mediaId = (int) ($_GET['id'] ?? 0);

        if (!$mediaId) {
            die('Media ID is required');
        }

        $item = $this->getCatalogItem->execute($mediaId);

        $status = null;

        if (isset($_SESSION['user']['id'])) {
            $userId = (int) $_SESSION['user']['id'];

            $reservations = $this->getUserReservations->execute($userId);

            foreach ($reservations as $r) {
                if ((int) $r['media_id'] === $mediaId) {
                    $status = $r; // FULL ROW
                    break;
                }
            }
        }

        require BASE_PATH . '/view/details.php';
    }
}
