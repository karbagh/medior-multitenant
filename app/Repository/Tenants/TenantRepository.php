<?php

namespace App\Repository\Tenants;

use App\Models\Tenant;

class TenantRepository
{
    public function getTenantByKey(string $tenantKey): Tenant
    {
        return Tenant::query()->getByKey($tenantKey);
    }
}
