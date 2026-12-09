<?php

namespace App\Http\Middleware;

use App\Support\License;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureLicensed
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! License::enforced() || $request->routeIs('license.*') || License::valid()) {
            return $next($request);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['message' => 'MobiPOS is not activated on this computer.'], 403);
        }

        return redirect()->route('license.show');
    }
}
