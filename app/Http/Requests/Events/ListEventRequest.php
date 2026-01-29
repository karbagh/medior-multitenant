<?php

namespace App\Http\Requests\Events;

use App\Dto\Dto;
use App\Factories\Dto\DtoFactory;
use App\Http\Requests\ApiRequest;
use OpenApi\Attributes as OA;

class ListEventRequest extends ApiRequest
{
    #[OA\Schema(
        schema: 'ListEventRequest',
        properties: [
            new OA\Property(
                property: 'perPage',
                description: 'Number of items per page',
                type: 'integer',
                example: 15
            ),
            new OA\Property(
                property: 'filters',
                properties: [
                    new OA\Property(
                        property: 'device_uid',
                        description: 'Filter by device UID',
                        type: 'string',
                        example: 'DEV-002'
                    ),
                    new OA\Property(
                        property: 'type',
                        description: 'Filter by event type',
                        type: 'string',
                        example: 'location'
                    ),
                    new OA\Property(
                        property: 'tenant_key',
                        description: 'Filter by tenant slug',
                        type: 'string',
                        example: 'rhest'
                    )
                ],
                type: 'object'
            )
        ],
        type: 'object'
    )]
    public function rules(): array
    {
        return [
            'perPage' => [
                'sometimes',
                'numeric'
            ],
            'filters' => [
                'sometimes',
                'array'
            ],
            'filters.device_uid' => [
                'sometimes',
                'string'
            ],
            'filters.type' => [
                'sometimes',
                'string'
            ],
            'filters.tenant_key' => [
                'sometimes',
                'string',
                'exists:tenants,slug'
            ],
        ];
    }

    public function toDto(): Dto
    {
        return DtoFactory::create("Events\\ListEventRequestDto", [
            'perPage' => $this->integer('perPage'),
            'deviceUid' => $this->string('filters.device_uid'),
            'type' => $this->string('filters.type'),
            'tenantKey' => $this->string('filters.tenant_key'),
        ]);
    }
}
