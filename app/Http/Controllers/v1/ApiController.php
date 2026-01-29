<?php

namespace App\Http\Controllers\v1;

use App\Http\Controllers\Controller;
use OpenApi\Attributes as OA;

#[OA\OpenApi]
#[OA\Info(
    version: '1.0.0',
    description: 'API for collecting and retrieving device events per tenant.
    Supports multi-tenant architecture via subdomains.
    Events include location, telemetry, and device activity data.
    Designed for frontend dashboards and terminal-based clients.',
    title: 'Event Tracking API',
    contact: new OA\Contact(
        name: 'Karen Baghdasaryan',
        email: 'karenbaghdasaryan598@gmail.com'
    )
)]
#[OA\Server(
    url: 'https://api.rhe.st',
    description: 'Event Tracking API Server'
)]
#[OA\Tag(
    name: 'Events',
    description: 'Device event operations'
)]
class ApiController extends Controller
{
}
