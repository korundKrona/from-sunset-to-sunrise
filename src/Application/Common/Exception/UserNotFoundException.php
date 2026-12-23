<?php

declare(strict_types=1);

namespace App\Application\Common\Exception;

final class UserNotFoundException extends \DomainException
{
    public static function withId(int $userId): self
    {
        return new self(sprintf('User with ID %d was not found.', $userId));
    }
}
