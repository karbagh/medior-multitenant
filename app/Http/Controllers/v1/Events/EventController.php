<?php

namespace App\Http\Controllers\v1\Events;

use App\Http\Controllers\v1\ApiController;
use App\Http\Requests\Events\CreateEventRequest;
use App\Http\Requests\Events\ListEventRequest;
use App\Http\Resources\Event\EventResource;
use App\Services\Events\EventService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use OpenApi\Attributes as OA;

final class EventController extends ApiController
{
    #[OA\Get(
        path: '/api/events',
        summary: 'List events',
        security: [['bearerAuth' => []]],
        tags: ['Events'],
        parameters: [
            new OA\Parameter(
                name: 'perPage',
                description: 'Items per page',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer', example: 15)
            ),
            new OA\Parameter(
                name: 'filters[device_uid]',
                description: 'Filter by device UID',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'string', example: 'DEV-002')
            ),
            new OA\Parameter(
                name: 'filters[type]',
                description: 'Filter by event type',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'string', example: 'location')
            ),
            new OA\Parameter(
                name: 'filters[tenant_key]',
                description: 'Filter by tenant slug',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'string', example: 'rhest')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Event list',
                content: new OA\JsonContent(
                    type: "array",
                    items: new OA\Items(ref: "#/components/schemas/EventResource")
                )
            )
        ]
    )]
    public function index(ListEventRequest $request, EventService $service): JsonResponse
    {
        return response()->success([
            'events' => EventResource::collection(
                $service->list($request->toDto()),
            )->response()->getData(true)
        ], 'Event list.');
    }

    #[OA\Post(
        path: '/api/events',
        summary: 'Create event',
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                ref: '#/components/schemas/CreateEventRequest'
            )
        ),
        tags: ['Events'],
        responses: [
            new OA\Response(
                response: 201,
                description: 'Event created successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/EventResource')
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error'
            ),
            new OA\Response(
                response: 409,
                description: 'Duplicate event'
            )
        ]
    )]
    public function create(CreateEventRequest $request, EventService $service): JsonResponse
    {
        return response()->success(
            ['event' => EventResource::make($service->createEvent($request->toDto()))],
            'Event created successfully.',
            Response::HTTP_CREATED
        );
    }
}
