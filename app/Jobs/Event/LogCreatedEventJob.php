<?php

namespace App\Jobs\Event;

use App\Models\Event;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class LogCreatedEventJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(private readonly Event $event)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info("Created new event for {$this->event->device_uid}, uid: {$this->event->uid} with payload:", $this->event->payload);
    }
}
