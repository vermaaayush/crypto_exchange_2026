<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureKycVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->attributes->get('authenticated_user');

        if (! $user) {
            $userId = data_get($request->session()->get('s_user'), 'id');
            $user = $userId ? User::find($userId) : null;
        }

        if (!$user?->isKycVerified()) {
            $message = 'Complete identity and address verification to unlock transfers and withdrawals.';
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $message,
                    'verification_url' => url('/authentication'),
                ], 403);
            }
            return redirect('/authentication')->with('error', $message);
        }

        if (!$user?->activation_status) {
            $message = 'Account activation pending. Please complete the activation process to unlock transfers and withdrawals.';
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $message,
                    'activation_url' => url('/activation'),
                ], 403);
            }
            return redirect('/activation')->with('error', $message);
        }

        return $next($request);
    }
}
