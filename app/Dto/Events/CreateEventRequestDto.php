<?php

namespace App\Dto\Events;

use App\Dto\Dto;
use Carbon\Carbon;
use Illuminate\Support\Str;

final class CreateEventRequestDto extends Dto
{
    public function __construct(
        private readonly string $tenantKey,
        private readonly string $deviceUid,
        private readonly string $uid,
        private readonly string $type,
        private readonly Carbon $occurredAt,
        private readonly array $payload
    )
    {
    }

    public function getTenantKey(): string
    {
        return $this->tenantKey;
    }

    public function getDeviceUid(): string
    {
        return $this->deviceUid;
    }

    public function getUid(): string
    {
        return $this->uid;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getOccurredAt(): Carbon
    {
        return $this->occurredAt;
    }

    public function getPayload(): array
    {
        return $this->payload;
    }

    public function toArray(): array
    {
        $host = request()->getHost();
        $tenantKey = Str::before($host, '.');

        return [
            'device_uid' => $this->getDeviceUid() ?? $tenantKey,
            'uid' => $this->getUid(),
            'type' => $this->getType(),
            'occurred_at' => $this->getOccurredAt(),
            'payload' => $this->getPayload(),
        ];
    }
}
