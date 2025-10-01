<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;
use App\Models\solicitudes_cotizaciones;
use App\Models\clasificacion_obras;
use App\Models\clasificacion_cotizaciones;
use App\Models\terceros;
use App\Models\obras;
use Carbon\Carbon;

class SolicitudCotizacionController extends Controller
{
    public function store(Request $request)
    {
        try {
            $rawBody = $request->getContent();
            Log::info('📥 Solicitud de cotización recibida:', [$rawBody]);

            if (empty($rawBody)) {
                return response()->json(['error' => 'El cuerpo de la petición está vacío'], 400);
            }

            $data = json_decode($rawBody, true);
            if (!$data) {
                return response()->json(['error' => 'El JSON es inválido'], 400);
            }

            Log::info('✅ JSON decodificado:', [$data]);

            // Validación (tipo fuerte)
            $validated = validator($data, [
                'negocio' => 'required|array',
                'negocio.id' => 'required',
                'negocio.nombre' => 'required|string|max:255',
                'negocio.direccion' => 'nullable|string',
                'negocio.cliente' => 'nullable|string',
                'negocio.municipio' => 'nullable|string',

                'id_tipo_negociacion' => 'required|string|max:100',
                'id_tipo_cotizacion' => 'required|string|max:100',

                'cliente' => 'required|array',
                'cliente.nombre' => 'required|string|max:255',
                'cliente.telefono' => 'required|string|max:20',

                'probabilidad' => 'required|integer|between:0,100',
                'fecha_inicio' => 'required|date_format:Y-m-d',
                'fecha_fin' => 'required|date_format:Y-m-d|after_or_equal:fecha_inicio',
                'valor' => 'required|numeric|min:0',
                'etapa' => 'required|integer',
            ])->validate();

            // Simulación de ID de usuario por ahora
            $id_usuario = $request->header('Id-Usuario', 1);

            // Lógica separada en helpers privados
            $id_obra = $this->getOrCreateObra($data['negocio'], $id_usuario);
            $id_tercero = $this->getOrCreateTercero($data['cliente'], $id_usuario);
            $id_tipo_negocio = $this->getTipoNegocioId($data['id_tipo_negociacion']);
            $id_tipo_cotizacion = $this->getTipoCotizacionId($data['id_tipo_cotizacion']);
            $id_negocio = $data['negocio']['id'];

            // dd($id_tipo_cotizacion);
            // Crear solicitud de cotización
            $solicitud = solicitudes_cotizaciones::create([
                'id_obra' => $id_obra,
                'id_tipo_negocio' => $id_tipo_negocio,
                'id_tipo_cotizacion' => $id_tipo_cotizacion,
                'id_tercero' => $id_tercero,
                'id_negocio_api' => $id_negocio,
                'fecha_inicio' => Carbon::parse($data['fecha_inicio']),
                'fecha_fin' => Carbon::parse($data['fecha_fin']),
                'fecha_creacion' => now(),
                'estado_presupuesto' => '1',
                'probabilidad' => $data['probabilidad'],
                'valor' => $data['valor'],
                'etapa' => $data['etapa'],
                'estado' => 1, //Creado
                'id_usuario_crea' => $id_usuario,
                'id_usuario_modifica' => $id_usuario,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Solicitud creada correctamente',
                'solicitud_id' => $solicitud,
            ], 201);

        } catch (\Exception $e) {
            Log::error('❌ Error al crear solicitud de cotización:', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Error inesperado al procesar la solicitud.',
                'exception' => $e->getMessage()
            ], 500);
        }
    }

    private function getOrCreateObra(array $negocio, int $usuarioId): int
    {
        $obra = obras::whereRaw('LOWER(nombre) = ?', [strtolower($negocio['nombre'])])->first();

        if ($obra) return $obra->id;

        $nueva = obras::create([
            'nombre' => $negocio['nombre'],
            'direccion' => $negocio['direccion'] ?? null,
            "idMunicipio" => $negocio['idMunicipio'] ?? null,
            'idUsuarioCrea' => $usuarioId,
            'fechaCrea' => now(),
        ]);

        return $nueva->id;
    }

    private function getOrCreateTercero(array $cliente, int $usuarioId): int
    {
        $tercero = terceros::where('telefono', $cliente['telefono'])->first(); //Prospecto

        if ($tercero) return $tercero->id;

        $nuevo = terceros::create([
            'nombres' => $cliente['nombre'],
            'telefono' => $cliente['telefono'],
            'tipo' => $cliente['tipo'] ?? '2', //Prospecto por defecto
            'estado' => $cliente['estado'] ?? '1', //Activo por defecto
            'idUsuarioCrea' => $usuarioId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $nuevo->id;
    }

    private function getTipoNegocioId(string $nombre): ?int
    {
        return optional(clasificacion_obras::whereRaw('LOWER(nombre) = ?', [strtolower($nombre)])->first())->id;
    }

    private function getTipoCotizacionId(string $nombre): ?int
    {
        return optional(clasificacion_cotizaciones::whereRaw('LOWER(nombre) = ?', [strtolower($nombre)])->first())->id; //El optional evita error si no encuentra devuelve null o el id
    }

    public function updateEtapaSolicitudCotizacion(Request $request)
    {
        $validated = $request->validate([
            'id_negocio_api' => 'required|string',
            'etapa' => 'required|string' // Ej: Pendiente, Aprobado, Finalizado, Rechazado
        ]);

        $solicitud = solicitudes_cotizaciones::where('id_negocio_api', $request->id_negocio_api)->first();

        if (!$solicitud) {
            return response()->json(['error' => 'Solicitud no encontrada con ese id_negocio_api'], 404);
        }

        $solicitud->etapa = $request->etapa;
        $solicitud->id_usuario_modifica = $request->header('Id-Usuario', 1);
        $solicitud->updated_at = now();
        $solicitud->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Etapa actualizada correctamente',
            'solicitud_id' => $solicitud
        ]);
    }
}

