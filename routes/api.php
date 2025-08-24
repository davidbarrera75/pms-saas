<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\PropertyMappingController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Aquí es donde puedes registrar las rutas API para tu aplicación.
| Estas rutas son cargadas por el RouteServiceProvider y todas ellas
| serán asignadas al grupo de middleware "api".
|
*/

// ===================================================================
// RUTAS AUTENTICADAS (Requieren Sanctum)
// ===================================================================
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    // Puedes agregar más rutas protegidas aquí si las necesitas
});

// ===================================================================
// ENDPOINTS PARA N8N (Webhooks y APIs públicas)
// ===================================================================
/*Route::prefix('bookings')->group(function () {
    // Webhook principal para recibir reservas desde n8n
    Route::post('/webhook', [BookingController::class, 'webhook'])->name('api.bookings.webhook');
    
    // Webhook con tenant_id explícito (útil si n8n no puede enviar headers)
    Route::post('/webhook/{tenant_id}', [BookingController::class, 'webhookWithTenant'])->name('api.bookings.webhook.tenant');
    
    // Endpoint de prueba para verificar que la API funciona
    Route::get('/test', [BookingController::class, 'test'])->name('api.bookings.test');
    
    // Listar todos los establecimientos (requiere tenant context via header o query param)
    Route::get('/establecimientos', [BookingController::class, 'establecimientos'])->name('api.bookings.establecimientos');
    
    // Listar todas las reservas (requiere tenant context)
    Route::get('/', [BookingController::class, 'index'])->name('api.bookings.index');
    
    // Obtener una reserva específica
    Route::get('/{booking}', [BookingController::class, 'show'])->name('api.bookings.show');
    
    // Actualizar estado de una reserva (para n8n cuando se completa/cancela)
    Route::patch('/{booking}/status', [BookingController::class, 'updateStatus'])->name('api.bookings.update-status');
});

// ===================================================================
// API DE MAPEO DE PROPIEDADES (No requiere tenant context)
// ===================================================================
Route::prefix('mapping')->group(function () {
    // Resolver propiedad basado en RNT o código de Airbnb
    Route::post('/resolve-property', [PropertyMappingController::class, 'resolve'])->name('api.mapping.resolve');
    
    // Listar todas las propiedades mapeadas
    Route::get('/properties', [PropertyMappingController::class, 'index'])->name('api.mapping.properties');
    
    // Crear nuevo mapeo de propiedad
    Route::post('/properties', [PropertyMappingController::class, 'store'])->name('api.mapping.store');
    
    // Actualizar mapeo existente
    Route::put('/properties/{mapping}', [PropertyMappingController::class, 'update'])->name('api.mapping.update');
    
    // Eliminar mapeo
    Route::delete('/properties/{mapping}', [PropertyMappingController::class, 'destroy'])->name('api.mapping.destroy');
    
    // Buscar propiedad por diferentes criterios
    Route::get('/search', [PropertyMappingController::class, 'search'])->name('api.mapping.search');
});
*/
// ===================================================================
// ENDPOINTS DE MÉTRICAS Y REPORTES (Para dashboards)
// ===================================================================
Route::prefix('metrics')->middleware('throttle:60,1')->group(function () {
    // Métricas generales del tenant
    Route::get('/dashboard', [App\Http\Controllers\Api\MetricsController::class, 'dashboard'])->name('api.metrics.dashboard');
    
    // Ocupación por propiedad
    Route::get('/occupancy', [App\Http\Controllers\Api\MetricsController::class, 'occupancy'])->name('api.metrics.occupancy');
    
    // Ingresos por período
    Route::get('/revenue', [App\Http\Controllers\Api\MetricsController::class, 'revenue'])->name('api.metrics.revenue');
    
    // Top propiedades por ingresos
    Route::get('/top-properties', [App\Http\Controllers\Api\MetricsController::class, 'topProperties'])->name('api.metrics.top-properties');
});

// ===================================================================
// HEALTH CHECK Y STATUS
// ===================================================================
Route::get('/health', function () {
    return response()->json([
        'status' => 'healthy',
        'timestamp' => now()->toIso8601String(),
        'service' => 'PMS SaaS API',
        'version' => config('app.version', '1.0.0')
    ]);
})->name('api.health');

// ===================================================================
// WEBHOOK DE FALLBACK (Para debugging)
// ===================================================================
Route::fallback(function () {
    return response()->json([
        'error' => 'Endpoint no encontrado',
        'message' => 'Verifica la URL y el método HTTP',
        'documentation' => url('/api/documentation')
    ], 404);
});