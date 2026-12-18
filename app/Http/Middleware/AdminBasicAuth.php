<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminBasicAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->getUser();
        $pass = $request->getPassword();

        $expectedUser = config('voz-segura.admin_user');
        $expectedPass = config('voz-segura.admin_password');

        $valid = $expectedUser !== null
            && $expectedPass !== null
            && hash_equals((string) $expectedUser, (string) $user)
            && hash_equals((string) $expectedPass, (string) $pass);

        if (! $valid) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(
                    ['message' => 'Credenciais inválidas.'],
                    401
                );
            }

            return response('Unauthorized', 401, [
                'WWW-Authenticate' => 'Basic realm="Voz Segura Admin"',
            ]);
        }

        return $next($request);
    }
}