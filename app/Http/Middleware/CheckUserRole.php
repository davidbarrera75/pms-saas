<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // LOG: Debug info
        \Log::info('CheckUserRole ejecutado', [
            'requested_role' => $role,
            'current_path' => $request->path(),
            'is_authenticated' => auth()->check(),
        ]);

        // Verificar si el usuario está autenticado
        if (!auth()->check()) {
            \Log::info('Usuario no autenticado, redirigiendo a login');
            return redirect()->route('filament.admin.auth.login');
        }

        $user = auth()->user();

        // LOG: User info
        \Log::info('Usuario autenticado', [
            'user_id' => $user->id,
            'user_role' => $user->role,
            'user_email' => $user->email,
            'tenant_id' => $user->tenant_id,
            'is_active' => $user->is_active,
        ]);

        // Verificar si el usuario está activo
        if (!$user->is_active) {
            \Log::info('Usuario inactivo, cerrando sesión');
            auth()->logout();
            return redirect()->route('filament.admin.auth.login')
                ->withErrors(['email' => 'Tu cuenta está desactivada.']);
        }

        // Verificar el rol requerido
        if ($user->role !== $role) {
            \Log::info('Rol no coincide', [
                'required_role' => $role,
                'user_role' => $user->role,
                'redirecting_to' => $user->role === 'admin' ? '/admin' : '/app'
            ]);
            
            // Redirigir al panel correcto según su rol
            if ($user->role === 'admin') {
                return redirect('/admin');
            } elseif ($user->role === 'anfitrion') {
                return redirect('/app');
            }
            
            // Si no tiene un rol válido, cerrar sesión
            auth()->logout();
            return redirect()->route('filament.admin.auth.login')
                ->withErrors(['email' => 'No tienes permisos para acceder a esta área.']);
        }

        \Log::info('CheckUserRole: Acceso permitido');
        return $next($request);
    }
}