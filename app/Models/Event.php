<?php

namespace App\Models;

use Database\Factories\EventFactory;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'device_uid',
        'uid',
        'type',
        'occurred_at',
        'payload',
    ];

    protected $casts = [
        'occurred_at' => 'datetime',
        'payload' => 'array',
    ];

    public function scopeFilter(
        Builder $query,
        string  $deviceUid,
        string  $type,
        ?Tenant  $tenant,
    ): Builder
    {
        return $query
            ->when($tenant, fn(Builder $query) => $query->where('tenant_id', $tenant->id))
            ->when($deviceUid, fn(Builder $query) => $query->where('device_uid', $deviceUid))
            ->when($type, fn(Builder $query) => $query->where('type', $type));
    }
}
