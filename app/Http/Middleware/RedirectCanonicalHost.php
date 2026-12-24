<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RedirectCanonicalHost
{
    public function handle(Request $request, Closure $next)
    {
        $origin = config('seo.origin');

        if ($request->getHost() !== 'www.' . parse_url($origin, PHP_URL_HOST)) {
            return $next($request);
        }

        $status = in_array($request->method(), ['GET', 'HEAD'], true) ? 301 : 308;

        return response('', $status)->header('Location', $origin . $request->getRequestUri());
    }
}
