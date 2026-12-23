<?php

declare(strict_types=1);

namespace App\Application\Common\Port\Outbound;

use App\Application\Common\Domain\Model\TripOrder;

interface TripOrderRepositoryInterface
{
    public function findByInviteCode(string $inviteCode): ?TripOrder;

    public function save(TripOrder $tripOrder): TripOrder;
}
