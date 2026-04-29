<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class SetCurrentFarm
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (!$user) return $next($request);

        $farm = session('current_farm_id')
            ? $user->farms()->find(session('current_farm_id'))
            : $user->farms()->first();

        if ($farm) {
            $request->merge(['current_farm' => $farm]);
            View::share('currentFarm', $farm);
            app()->instance('currentFarm', $farm);
        }

        return $next($request);
    }
}
