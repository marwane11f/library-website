<?php

namespace App\Http\Middleware;

use Illuminate\Routing\Middleware\Authorize as Middleware;

class Admin extends Middleware
{
    protected function authenticate($request, array $guards)
    {
        if ($request->user() && $request->user()->isAdmin()) {
            return;
        }
        
        return redirect('/')->with('error', 'Access denied.');
    }
}
