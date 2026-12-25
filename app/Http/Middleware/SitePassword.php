<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SitePassword
{
    public function handle(Request $request, Closure $next)
    {
        $password = (string) config('sparklab.site_password');

        if ($password === '' && app()->environment('local')) {
            return $next($request);
        }

        if ($password === '' || ! hash_equals($password, (string) $request->getPassword())) {
            return response('Unauthorized', 401, ['WWW-Authenticate' => 'Basic realm="SparkLab"']);
        }

        return $next($request);
    }
}