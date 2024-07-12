<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Gate;

class ExampleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        // Gateファサードの使用例
        if (Gate::denies('view', $someResource)) {
            // 権限がない場合の処理
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return $next($request);
    }
}
