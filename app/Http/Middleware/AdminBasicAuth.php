<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminBasicAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $login = 'admin';
        $password = 'hunimalis'; // pas très compliqué XDDD

        if ($request->getUser() !== $login || $request->getPassword() !== $password) {
            $headers = ['WWW-Authenticate' => 'Basic'];
            return response('Accès refusé. Identifiants incorrects.', 401, $headers);
        }

        return $next($request);
    }
}