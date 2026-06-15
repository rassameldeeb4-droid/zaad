<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CountVisits
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->expectsJson() && !$request->is('admin/*') && !$request->is('_debugbar/*')) {
            $today = now()->format('Y-m-d');
            Setting::updateOrCreate(['key' => 'visits_total'], ['value' => (int)(Setting::where('key', 'visits_total')->value('value') ?? 0) + 1]);
            $todayVisits = (int)(Setting::where('key', "visits_$today")->value('value') ?? 0);
            Setting::updateOrCreate(['key' => "visits_$today"], ['value' => $todayVisits + 1]);
        }

        return $next($request);
    }
}
