<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Establecimiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class BookingController extends Controller
{
    /**
     * Obtener todas las reservas con sus establecimientos
     */
    public function index()
    {
        try {
            $bookings = \App\Models\Booking::with('establecimiento')->get();
            
            return response()->json([
                'success' => true,
                'data' => $bookings,
                'count' => $bookings->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener reservas',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Webhook para procesar reservas
     */
    public function webhook(Request $request)
    {
        try {
            // Validar datos recibidos
            $validated = $request->validate([
                'tenant_id' => 'required|string|exists:tenants,id', // ← NUEVA LÍNEA
                'guest_name' => 'required|string|max:255',
                'guest_email' => 'required|email',
                'guest_phone' => 'nullable|string',
                'check_in' => 'required|date',
                'check_out' => 'required|date|after:check_in',
                'guests' => 'required|integer|min:1',
                'total_amount' => 'required|numeric|min:0',
                'establecimiento_id' => 'required|exists:establecimientos,id',
                'airbnb_reservation_id' => 'required|string',
                'status' => 'required|in:pending,confirmed,cancelled'
            ]);

            // Switch al tenant correcto
            tenancy()->initialize($validated['tenant_id']);

            // Mapear estado de inglés a español
            $statusMap = [
                'pending' => 'confirmada',
                'confirmed' => 'confirmada',
                'cancelled' => 'cancelada',
                'completed' => 'completada'
            ];

            $estadoEspanol = $statusMap[$validated['status']] ?? 'confirmada';

            // Verificar si ya existe una reserva con este código de confirmación
            $existingBooking = \App\Models\Booking::where('codigo_confirmacion', $validated['airbnb_reservation_id'])->first();
            
            if ($existingBooking) {
                return response()->json([
                    'success' => false,
                    'message' => 'La reserva ya existe',
                    'booking_id' => $existingBooking->id
                ], 409);
            }

            // Mapear campos del webhook a columnas de la DB
            $bookingData = [
                'establecimiento_id' => $validated['establecimiento_id'],
                'codigo_confirmacion' => $validated['airbnb_reservation_id'],
                'nombre_huesped' => $validated['guest_name'],
                'email_huesped' => $validated['guest_email'],
                'telefono_huesped' => $validated['guest_phone'],
                'fecha_llegada' => $validated['check_in'],
                'fecha_salida' => $validated['check_out'],
                'numero_huespedes' => $validated['guests'],
                'pago_total' => $validated['total_amount'],
                'estado' => $estadoEspanol,
                // Calcular número de noches
                'numero_noches' => \Carbon\Carbon::parse($validated['check_in'])->diffInDays(\Carbon\Carbon::parse($validated['check_out'])),
                
                // Campo requerido que faltaba
                'ganancia_anfitrion' => $validated['total_amount'] * 0.85, // 85% del total como ganancia
            ];

            // Crear nueva reserva
            $booking = \App\Models\Booking::create($bookingData);

            return response()->json([
                'success' => true,
                'message' => 'Reserva creada exitosamente',
                'data' => $booking
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Datos de validación incorrectos',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al procesar webhook',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Método de prueba
     */
    public function test()
    {
        try {
            $testData = [
                'timestamp' => Carbon::now()->toDateTimeString(),
                'status' => 'active',
                'bookings_count' => Booking::count(),
                'establecimientos_count' => Establecimiento::count()
            ];

            return response()->json([
                'success' => true,
                'message' => 'Test ejecutado correctamente',
                'data' => $testData
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error en test',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener todos los establecimientos
     */
    public function establecimientos()
    {
        try {
            $establecimientos = Establecimiento::with('bookings')->get();

            return response()->json([
                'success' => true,
                'data' => $establecimientos,
                'count' => $establecimientos->count()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener establecimientos',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}