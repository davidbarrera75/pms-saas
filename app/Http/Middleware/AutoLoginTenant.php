<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AutoLoginTenant
{
    public function handle(Request $request, Closure $next)
    {
        // ✅ VERIFICACIÓN DEFENSIVA DE SESIÓN
        if (!$this->canUseSession($request)) {
            return $next($request);
        }

        // Tu lógica de auto-login aquí
        if ($request->has('tenant')) {
            $tenantId = $request->get('tenant');
            $tenant = \App\Models\Tenant::find($tenantId);
            
            if ($tenant) {
                $user = $tenant->users()->where('role', 'anfitrion')->first();
                
                if ($user && $user->is_active) {
                    Auth::login($user);
                    // ✅ REGENERAR SESIÓN DE FORMA SEGURA
                    $request->session()->regenerate();
                    
                    // Inicializar contexto del tenant
                    tenancy()->initialize($tenant);
                }
            }
        }

        return $next($request);
    }

    private function canUseSession(Request $request): bool
    {
        return $request->hasSession() && 
               $request->session()->isStarted();
    }
}