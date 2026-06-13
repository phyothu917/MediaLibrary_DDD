<?php
namespace App\Reservation\Domain\Entity;

class Reservation
{
    public const PENDING = 'PENDING';
    public const APPROVED = 'APPROVED';
    public const REJECTED = 'REJECTED';
    public const PAID = 'PAID';

    public function __construct(
        private int $id,
        private int $userId,
        private int $mediaId,
        private string $status,
    ) {}

    public function getId(): int
    {
        return $this->id;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getMediaId(): int
    {
        return $this->mediaId;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    /** Approve */
    public function approve(): void
    {
        if ($this->status !== self::PENDING) {
            throw new \DomainException(
                'Only pending reservations can be approved',
            );
        }

        $this->status = self::APPROVED;
    }

    /** Reject */
    public function reject(): void
    {
        if ($this->status !== self::PENDING) {
            throw new \DomainException(
                'Only pending reservations can be rejected',
            );
        }

        $this->status = self::REJECTED;
    }

    /** Mark Paid */
    public function markPaid(): void
    {
        if ($this->status !== self::APPROVED) {
            throw new \DomainException('Reservation must be approved first');
        }

        $this->status = self::PAID;
    }

    
}
?>
