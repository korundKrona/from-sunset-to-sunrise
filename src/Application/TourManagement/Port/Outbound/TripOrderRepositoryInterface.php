<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Port\Outbound;

use App\Application\TourManagement\Domain\Model\TripOrder;

interface TripOrderRepositoryInterface
{
    public function findByInviteCode(string $inviteCode): ?TripOrder;

    /**
     * @return list<TripOrder>
     */
    public function findAll(): array;

    public function save(TripOrder $tripOrder): TripOrder;
}
