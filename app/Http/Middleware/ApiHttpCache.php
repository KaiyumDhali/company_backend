<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Adds ETag + Cache-Control to GET API responses so browsers / CDN
 * can serve instantly and only revalidate in the background (304).
 */
class ApiHttpCache
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->isMethod('GET') || $response->getStatusCode() !== 200) {
            return $response;
        }

        $response->setEtag(md5($response->getContent()));
        $response->headers->set('Cache-Control', 'public, max-age=30, stale-while-revalidate=600');
        $response->isNotModified($request);

        return $response;
    }
}
