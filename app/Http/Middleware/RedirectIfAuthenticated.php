<?php

use Illuminate\Support\Facades\Auth;

public function handle(Request $request, Closure $next, ...$guards)
{
    if (Auth::check()) {
        return redirect('/admin');
    }

    return $next($request);
}
