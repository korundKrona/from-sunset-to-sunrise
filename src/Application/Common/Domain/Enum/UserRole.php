<?php

declare(strict_types=1);

namespace App\Application\Common\Domain\Enum;

enum UserRole: string
{
    case USER = 'user';
    case TOUR_OPERATOR = 'tour_operator';
}
