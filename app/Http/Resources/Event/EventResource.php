<?php

namespace App\Http\Resources\Event;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

class EventResource extends JsonResource
{
    #[OA\Schema(
        schema: 'EventResource',
        properties: [
            new OA\Property(
                property: 'deviceUid',
                description: 'Device unique identifier',
                type: 'string',
                example: 'DEV-002'
            ),
            new OA\Property(
                property: 'uid',
                description: 'Event unique identifier',
                type: 'string',
                example: 'evt_000002'
            ),
            new OA\Property(
                property: 'type',
                description: 'Event type',
                type: 'string',
                example: 'location'
            ),
            new OA\Property(
                property: 'occurredAt',
                description: 'Timestamp in human readable format',
                type: 'string',
                example: '2 minutes ago'
            ),
            new OA\Property(
                property: 'payload',
                description: 'Event payload, typically includes location or telemetry data',
                type: 'object',
                example: ['lat' => 48.1486, 'lng' => 17.1077, 'accuracy' => 12]
            )
        ],
        type: 'object'
    )]
    public function toArray(Request $request): array
    {
        return [
            'deviceUid' => $this->device_uid,
            'uid' => $this->uid,
            'type' => $this->type,
            'occurredAt' => $this->occurred_at->diffForHumans(),
            'payload' => $this->payload,
        ];
    }
}
