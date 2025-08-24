<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\Establecimiento;
use App\Models\Reserva;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ReservaWebhookController extends Controller
{
    public function store(Request $request, $tenant_id)
    {
        try {
            // Validar datos entrantes
            $validated = $request->validate([
                'codigo_confirmacion' => 'required|string',
                'rnt' => 'required|string',
                'nombre_huesped' => 'required|string',
                'fecha_entrada' => 'required|date',
                'fecha_salida' => 'required|date',
                'valor_total' => 'required|numeric',
                'numero_huespedes' => 'integer',
                'email_huesped' => 'nullable|email',
                'telefono_huesped' => 'nullable|string',
            ]);

            // Encontrar el tenant
            $tenant = Tenant::find($tenant_id);
            
            if (!$tenant) {
                return response()->json(['error' => 'Tenant no encontrado'], 404);
            }

            // Ejecutar dentro del contexto del tenant
            $tenant->run(function () use ($validated, $tenant_id, $request) {
                // Buscar el establecimiento por RNT
                $establecimiento = Establecimiento::where('rnt', $validated['rnt'])
                    ->where('tenant_id', $tenant_id)
                    ->first();

                if (!$establecimiento) {
                    throw new \Exception("Establecimiento con RNT {$validated['rnt']} no encontrado");
                }

                // Calcular ganancia neta (ejemplo: 85% del total)
                $comision = $validated['valor_total'] * 0.15;
                $ganancia_neta = $validated['valor_total'] - $comision;

                // Crear la reserva
                Reserva::create([
                    'tenant_id' => $tenant_id,
                    'establecimiento_id' => $establecimiento->id,
                    'codigo_confirmacion' => $validated['codigo_confirmacion'],
                    'nombre_huesped' => $validated['nombre_huesped'],
                    'email_huesped' => $validated['email_huesped'] ?? null,
                    'telefono_huesped' => $validated['telefono_huesped'] ?? null,
                    'fecha_entrada' => $validated['fecha_entrada'],
                    'fecha_salida' => $validated['fecha_salida'],
                    'numero_huespedes' => $validated['numero_huespedes'] ?? 1,
                    'valor_total' => $validated['valor_total'],
                    'comision_airbnb' => $comision,
                    'ganancia_neta' => $ganancia_neta,
                    'estado' => 'confirmada',
                    'data_original' => $request->all(),
                ]);
            });

            return response()->json([
                'success' => true,
                'message' => 'Reserva registrada exitosamente'
            ], 201);

        } catch (\Exception $e) {
            Log::error('Error en webhook de reserva: ' . $e->getMessage());
            
            return response()->json([
                'error' => 'Error al procesar reserva',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}