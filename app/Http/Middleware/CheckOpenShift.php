<?php

namespace App\Http\Middleware;

use App\Models\Shift;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckOpenShift
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && Shift::where('staff_id', $request->user()->id)->where('status', 'open')->exists()) {
            return redirect()->back()->with('error', 'لا يمكنك تسجيل الخروج أثناء وجود شفت مفتوح. أغلق الشفت أولاً.');
        }

        return $next($request);
    }
}
