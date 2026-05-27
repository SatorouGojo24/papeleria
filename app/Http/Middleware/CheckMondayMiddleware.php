<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;
use App\Models\Setting;

class CheckMondayMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Obtiene el valor de la base de datos. Si no existe, asume 'false'.
        $emergencyOpen = Setting::where('key', 'emergency_open')->first();
        if ($emergencyOpen && $emergencyOpen->value === '1') {
            return $next($request);
        }

        $currentDay = Carbon::now()->dayOfWeek;

        if ($currentDay !== Carbon::MONDAY) {
            return redirect('/')->with('error', 'Las solicitudes solo se pueden realizar los días lunes.');
        }

        return $next($request);
    }
}