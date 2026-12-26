<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Closes the online store (catalog, cart, delivery page) while app.store_enabled is off.
 *
 * Page visits go to the home page, so old links and search results still work. Write requests return 404.
 */
class EnsureStoreEnabled
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (config('app.store_enabled')) {
            return $next($request);
        }

        abort_unless($request->isMethodSafe(), 404);

        // Temporary redirect: the store can be switched back on.
        return redirect()->to('/');
    }
}
