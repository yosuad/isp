<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ContractSignedMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user        = auth()->user();
        $userService = $user->userServices()->latest()->first();

        // Si no tiene acceso al portal habilitado
        if (!$userService || !$userService->portal_enabled) {
            abort(403, 'No tienes acceso al portal todavía.');
        }

        // Si tiene acceso pero no ha firmado, solo puede ir al contrato
        $contract = $userService->contract;
        if (!$contract || !$contract->signed_at) {
            if (!$request->routeIs('portal.contract') && !$request->routeIs('portal.contract.sign')) {
                return redirect()->route('portal.contract');
            }
        }

        return $next($request);
    }
}