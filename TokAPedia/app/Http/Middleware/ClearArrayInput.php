<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ClearArrayInput
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $bags = [$request->query, $request->isJson() ? $request->json() : $request->request];

        foreach ($bags as $bag) {
            foreach ($bag->all() as $key => $value) {
                if (is_array($value)) {
                    $bag->set($key, "");
                }
            }
        }

        return $next($request);
    }
}
