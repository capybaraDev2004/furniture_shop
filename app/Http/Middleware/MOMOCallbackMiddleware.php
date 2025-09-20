<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MOMOCallbackMiddleware
{
    /**
     * Handle an incoming request.
     * Middleware cho callback MOMO - không cần auth
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Log để debug
        \Log::info('MOMOCallbackMiddleware - START', [
            'url' => $request->url(),
            'method' => $request->method(),
            'params' => $request->all()
        ]);

        // Cho phép callback MOMO đi qua mà không cần auth
        return $next($request);
    }
}
