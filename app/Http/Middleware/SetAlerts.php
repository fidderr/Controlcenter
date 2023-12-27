<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetAlerts
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        $alerts = json_encode(session()->get('alerts'));

        $response->header('x-alerts', $alerts);

        if (! $response->isRedirect()) {
            session()->forget('alerts');
        }

        return $response;
    }
}
