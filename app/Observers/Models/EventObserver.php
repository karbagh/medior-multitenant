<?php

namespace App\Observers\Models;

use App\Jobs\Event\LogCreatedEventJob;
use App\Models\Event;

class EventObserver
{
    public function created(Event $event): void
    {
        LogCreatedEventJob::dispatch($event);
    }
}
