<?php

namespace App\Repository\Events;

use App\Models\Event;
use App\Models\Tenant;
use Carbon\Carbon;

class EventRepository
{
    public function createOrFirst(
        Tenant $tenant,
        string $device_uid,
        string $uid,
        string $type,
        Carbon $occurred_at,
        array $payload,
    ): Event
    {
        return Event::query()->firstOrCreate([
            'tenant_id' => $tenant->id,
            'uid' => $uid,
        ], [
            'device_uid' => $device_uid,
            'type' => $type,
            'occurred_at' => $occurred_at,
            'payload' => $payload,
        ]);
    }
}
