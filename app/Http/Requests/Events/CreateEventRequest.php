<?php

namespace App\Http\Requests\Events;

use App\Dto\Dto;
use App\Factories\Dto\DtoFactory;
use App\Http\Requests\ApiRequest;
use Exception;
use OpenApi\Attributes as OA;

class CreateEventRequest extends ApiRequest
{
    #[OA\Schema(
        schema: 'CreateEventRequest',
        required: ['deviceUid','uid','type','occurredAt','payload'],
        properties: [
            new OA\Property(
                property: 'tenantKey',
                description: 'Tenant slug (optional)',
                type: 'string',
                example: 'rhest'
            ),
            new OA\Property(
                property: 'deviceUid',
                description: 'Device unique identifier',
                type: 'string',
                example: 'device-123'
            ),
            new OA\Property(
                property: 'uid',
                description: 'Event unique identifier',
                type: 'string',
                example: 'evt-uuid'
            ),
            new OA\Property(
                property: 'type',
                description: 'Event type',
                type: 'string',
                example: 'location'
            ),
            new OA\Property(
                property: 'occurredAt',
                description: 'Timestamp when the event occurred',
                type: 'string',
                format: 'date-time',
                example: '2025-01-01T10:00:00Z'
            ),
            new OA\Property(
                property: 'payload',
                required: ['lat','lng','accuracy'],
                properties: [
                    new OA\Property(
                        property: 'lat',
                        description: 'Latitude',
                        type: 'number',
                        example: 40.1772
                    ),
                    new OA\Property(
                        property: 'lng',
                        description: 'Longitude',
                        type: 'number',
                        example: 44.5035
                    ),
                    new OA\Property(
                        property: 'accuracy',
                        description: 'Location accuracy in meters',
                        type: 'number',
                        example: 12.5
                    )
                ],
                type: 'object'
            )
        ]
    )]
    public function rules(): array
    {
        return [
            'tenantKey' => [
                'sometimes',
                'string',
                'exists:tenants,slug'
            ],
            'deviceUid' => [
                'required',
                'string'
            ],
            'uid' => [
                'required',
                'string'
            ],
            'type' => [
                'required',
                'string'
            ],
            'occurredAt' => [
                'required',
                'date_format:Y-m-d\TH:i:s\Z'
            ],
            'payload' => [
                'required',
                'array'
            ],
            'payload.lat' => [
                'required',
                'numeric',
                'between:-90,90',
            ],
            'payload.lng' => [
                'required',
                'numeric',
                'between:-180,180',
            ],
            'payload.accuracy' => [
                'required',
                'numeric',
            ],
        ];
    }


    /**
     * @throws Exception
     */
    public function toDto(): Dto
    {
        return DtoFactory::create("Events\\CreateEventRequestDto", [
            'tenantKey' => $this->input('tenantKey'),
            'deviceUid' => $this->input('deviceUid'),
            'uid' => $this->input('uid'),
            'type' => $this->input('type'),
            'occurredAt' => $this->date('occurredAt'),
            'payload' => $this->input('payload'),
        ]);
    }
}
