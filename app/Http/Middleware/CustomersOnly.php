<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// "my account" is for customers; the team has the admin panel instead
class CustomersOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->is_admin) {
            return redirect($request->user()->adminHome());
        }

        return $next($request);
    }
}
