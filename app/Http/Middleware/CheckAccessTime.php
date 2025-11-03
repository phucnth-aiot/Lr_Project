<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;

class CheckAccessTime
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response{
        $now = Carbon::now();
        $start = Carbon::createFromTime(7, 0);
        $end = Carbon::createFromTime(16, 0);

        if($now->lessThan($start) || $now->greaterThan($end)){
            return response("It out time", 403);
        }

        return $next($request);
    }
}
