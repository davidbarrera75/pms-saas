<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PropertyMapping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PropertyMappingController extends Controller
{
    /**
     * Resolver propiedad por título de Airbnb
     */
    public function resolve(Request $request)
    {
        try {
            // Validar entrada
            $validated = $request->validate([
                'property_title' => 'required|string|min:3',
                'platform' => 'string|in:airbnb,booking',
            ]);

            $propertyTitle = $validated['property_title'];
            $platform = $validated['platform'] ?? 'airbnb';

            // Buscar mapeo exacto primero
            $mapping = PropertyMapping::where('airbnb_listing_title', $propertyTitle)
                                    ->where('platform', $platform)
                                    ->where('active', true)
                                    ->first();

            // Si no encuentra exacto, buscar con LIKE
            if (!$mapping) {
                $mapping = PropertyMapping::where('airbnb_listing_title', 'LIKE', '%' . $propertyTitle . '%')
                                        ->where('platform', $platform)
                                        ->where('active', true)
                                        ->first();
            }

            if (!$mapping) {
                return response()->json([
                    'success' => false,
                    'message' => 'Propiedad no encontrada',
                    'property_title' => $propertyTitle,
                    'suggestions' => $this->getSuggestions($propertyTitle)
                ], 404);
            }

            // Log para debugging
            Log::info('Property mapping resolved', [
                'property_title' => $propertyTitle,
                'tenant_id' => $mapping->tenant_id,
                'establecimiento_id' => $mapping->establecimiento_id
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'tenant_id' => $mapping->tenant_id,
                    'establecimiento_id' => $mapping->establecimiento_id,
                    'internal_name' => $mapping->internal_name,
                    'platform' => $mapping->platform
                ]
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Datos inválidos',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Property mapping error', [
                'message' => $e->getMessage(),
                'property_title' => $request->property_title ?? 'unknown'
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al resolver propiedad',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener sugerencias de propiedades similares
     */
    private function getSuggestions($title)
    {
        return PropertyMapping::where('airbnb_listing_title', 'LIKE', '%' . substr($title, 0, 5) . '%')
                            ->where('active', true)
                            ->limit(3)
                            ->pluck('airbnb_listing_title')
                            ->toArray();
    }

    /**
     * Listar todos los mapeos (para admin)
     */
    public function index()
    {
        try {
            $mappings = PropertyMapping::with('tenant')->where('active', true)->get();
            
            return response()->json([
                'success' => true,
                'data' => $mappings,
                'count' => $mappings->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener mapeos',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}