<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Config;
use Illuminate\Support\Facades\Schema;

class MaintenanceMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Schema::hasColumn('configs', 'maintenance_mode')) {
            $config = Config::first();
            if ($config && $config->maintenance_mode) {
                // If user is not logged in as Admin and not accessing admin routes
                if (!session()->has('admin') && !$request->is('admin*')) {
                    return response()->view('maintenance');
                }
            }
        }

        return $next($request);
    }
}
