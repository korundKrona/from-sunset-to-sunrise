<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Exception;

final class DuplicateInviteCodeException extends \DomainException
{
    public static function withCode(string $inviteCode): self
    {
        return new self(sprintf('Trip order with invite code "%s" already exists.', $inviteCode));
    }
}
