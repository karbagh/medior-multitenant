<?php

namespace App\Http\Middleware;

use App\Repository\Tenants\TenantRepository;
use Closure;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

readonly class TenantMiddleware
{
    private TenantRepository $tenantRepository;

    public function __construct()
    {
        $this->tenantRepository = new TenantRepository();
    }

    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        $tenantKey = Str::before($host, '.');

        try {
            $this->tenantRepository->getTenantByKey($tenantKey);
        } catch (ModelNotFoundException) {
            throw new BadRequestHttpException('Tenant not found');
        }

        return $next($request);
    }
}
