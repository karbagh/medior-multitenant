<?php

namespace App\Services\Events;

use App\Dto\Events\CreateEventRequestDto;
use App\Dto\Events\ListEventRequestDto;
use App\Models\Event;
use App\Repository\Events\EventRepository;
use App\Repository\Tenants\TenantRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class EventService
{
    private readonly EventRepository $repository;
    private readonly TenantRepository $tenantRepository;
    public function __construct()
    {
        $this->repository = new EventRepository();
        $this->tenantRepository = new TenantRepository();
    }

    public function list(ListEventRequestDto $dto): LengthAwarePaginator
    {
        if ($dto->getTenantKey()) {
            $tenant = $this->tenantRepository->getTenantByKey($dto->getTenantKey());
        }

        return Event::query()->filter(
            $dto->getDeviceUid(),
            $dto->getType(),
            $tenant ?? null
        )->paginate($dto->getPerPage());
    }

    public function createEvent(CreateEventRequestDto $dto): Event
    {
        $tenant = $this->tenantRepository->getTenantByKey($dto->getTenantKey());

        return $this->repository->createOrFirst($tenant, ...$dto->toArray());
    }
}
