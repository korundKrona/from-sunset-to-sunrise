<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Exception;

final class TourCreationForbiddenException extends \DomainException
{
    public static function notTourOperator(int $userId): self
    {
        return new self(sprintf('User with ID %d does not have the tour_operator role.', $userId));
    }
}
