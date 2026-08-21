<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitor
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            \App\Models\Visitor::firstOrCreate([
                'ip_address' => $request->ip(),
                'visit_date' => today(),
            ]);
        } catch (\Exception $e) {
            // Ignore if it fails (e.g. database not migrated yet)
        }

        return $next($request);
    }
}
