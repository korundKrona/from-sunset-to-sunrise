<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Exception;

final class TourNotFoundException extends \DomainException
{
    public static function withId(int $tourId): self
    {
        return new self(sprintf('Tour with ID %d was not found.', $tourId));
    }
}
