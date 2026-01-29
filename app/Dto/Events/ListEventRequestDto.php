<?php

namespace App\Dto\Events;

use App\Dto\Dto;
use Carbon\Carbon;

final class ListEventRequestDto extends Dto
{
    public function __construct(
        private readonly string $perPage,
        private readonly string $deviceUid,
        private readonly string $type,
        private readonly string $tenantKey,
    )
    {
    }

    public function getPerPage(): string
    {
        return $this->perPage;
    }

    public function getDeviceUid(): string
    {
        return $this->deviceUid;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getTenantKey(): string
    {
        return $this->tenantKey;
    }

    public function toArray(): array
    {
        return [
            'tenant_key' => $this->getTenantKey(),
            'device_uid' => $this->getDeviceUid(),
            'type' => $this->getType(),
            'per_page' => $this->getPerPage(),
        ];
    }
}
