<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\QrSession;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateQrSession
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $token = $request->get('token');

        if (!$token) {
            abort(403);
        }

        $session = QrSession::where('token', $token)->first();

        if (!$session || !$session->isValid()) {
            abort(403);
        }

        $request->merge(['qr_session' => $session]);

        return $next($request);
    }
}
