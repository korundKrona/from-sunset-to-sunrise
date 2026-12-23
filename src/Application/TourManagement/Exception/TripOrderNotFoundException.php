<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Exception;

final class TripOrderNotFoundException extends \DomainException
{
    public static function withInviteCode(string $inviteCode): self
    {
        return new self(sprintf('Trip order with invite code "%s" was not found.', $inviteCode));
    }
}
