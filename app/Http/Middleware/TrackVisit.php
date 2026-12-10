<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Visit;
use Jenssegers\Agent\Agent;

class TrackVisit
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $agent = new Agent();
        $agent->setUserAgent($request->userAgent());

        $deviceType = $agent->isDesktop()
            ? 'desktop'
            : ($agent->isTablet() ? 'tablet' : 'mobile');

        $browser = $agent->browser();

        if ($request->isMethod('GET') && !$request->is('api/admin/*')) {
            Visit::create([
                'session_id' => $request->hasSession()
                    ? $request->session()->getId()
                    : null,
                'ip_hash' => $request->ip()
                    ? hash('sha256', $request->ip())
                    : null,
                'path' => $request->path(),
                'referrer' => $request->headers->get('referer'),
                'user_agent' => $request->userAgent(),
                'device_type' => $deviceType ?: null,
                'browser' => $browser ?: null,
                'visited_at' => now(),
            ]);
        }

        return $response;
    }
}
