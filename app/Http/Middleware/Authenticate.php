<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Redirect unauthenticated users.
     */
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            return '/'; // or route('login')
        }
    }
}
