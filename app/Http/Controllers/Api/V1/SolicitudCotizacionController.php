<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;
use App\Models\solicitudes_cotizaciones;
use App\Models\solicitudes_cotizaciones_adjuntos;
use App\Models\clasificacion_obras;
use App\Models\clasificacion_cotizaciones;
use App\Models\terceros;
use App\Models\obras;
use App\Models\municipios;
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
                'negocio.municipio' => 'nullable|string',
                'negocio.tipo_negocio' => 'required|string|max:100',
                'negocio.tipo_cotizacion' => 'required|string|max:100',
                'negocio.etapa' => 'required|string|max:100',
                'negocio.fecha_inicio' => 'required|date',
                'negocio.fecha_fin' => 'required|date',

                'cliente' => 'required|array',
                'cliente.nombre' => 'required|string|max:255',
                'cliente.telefono' => 'required|string|max:20',
                'cliente.correo' => 'nullable|string|max:100',

                'creador' => 'required|array',
                'creador.nombre' => 'required|string|max:255',
                'creador.identificacion' => 'required|string|max:20',

                'adjuntos' => 'nullable|array',
            ])->validate();

            $id_negocio = $data['negocio']['id'];
            $nombre_negocio = $data['negocio']['nombre'];
            $direccion_negocio = $data['negocio']['direccion'];
            $municipio_negocio = $data['negocio']['municipio'];
            $tipo_negocio = $data['negocio']['tipo_negocio'];
            $tipo_cotizacion = $data['negocio']['tipo_cotizacion'];
            $etapa = $data['negocio']['etapa'];
            $fecha_inicio = $data['negocio']['fecha_inicio'];
            $fecha_fin = $data['negocio']['fecha_fin'];
            $nombre_cliente = $data['cliente']['nombre'];
            $telefono_cliente = $data['cliente']['telefono'];
            $correo_cliente = $data['cliente']['correo'];
            $nombre_creador = $data['creador']['nombre'];
            $identificacion_creador = $data['creador']['identificacion'];
            $adjuntos = $data['adjuntos'];

            // dd(count($adjuntos));

            // Lógica separada en helpers privados
            $id_tercero = $this->createTercero($nombre_cliente, $telefono_cliente, $correo_cliente);
            $id_obra = $this->createObra($nombre_negocio, $direccion_negocio, $municipio_negocio, $id_tercero);
            
            // Crear solicitud de cotización
            $solicitud = solicitudes_cotizaciones::create([
                'codigo' => $this->generarCodigoSolicitud(),
                'id_obra' => $id_obra,
                'tipo_negocio' => $tipo_negocio,
                'tipo_cotizacion' => $tipo_cotizacion,
                'etapa' => $etapa,
                'id_tercero' => $id_tercero,
                'id_negocio_api' => $id_negocio,
                'fecha_inicio' => Carbon::parse($fecha_inicio),
                'fecha_fin' => Carbon::parse($fecha_fin),
                'estado_presupuesto' => 0,
                'estado' => 0,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
                'id_usuario_crea' => 1,
                'id_usuario_modifica' => 1,
                'nombre_creador' => $nombre_creador,
            ]);

            if (count($adjuntos) > 0) {
                foreach ($adjuntos as $adjunto) {
                    $nombre = $adjunto['nombre'];
                    $url = $adjunto['url'];
                    $extension = $adjunto['extension'];

                    solicitudes_cotizaciones_adjuntos::create([
                        'id_solicitud' => $solicitud->id,
                        'nombre' => $nombre,
                        'url' => $url,
                        'extension' => $extension,
                        'tamanomb' => 20,
                        'id_usuario_crea' => 1,
                        'id_usuario_modifica' => 1,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);
                }
            }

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

    private function generarCodigoSolicitud()
    {
        $ultima_solicitud = solicitudes_cotizaciones::orderBy('id', 'desc')->first();
        $ultimo_codigo = $ultima_solicitud->codigo ?? 0;
        $ultimo_codigo = (int)$ultimo_codigo + 1;
        return $ultimo_codigo;
    }

    private function createObra(string $nombre, string $direccion, string $municipio, int $id_tercero)
    {
        try {
            $id_municipio = $this->getMunicipioId($municipio);
            $obra = obras::create([
                'nombre' => $nombre,
                'direccion' => $direccion,
                "idMunicipio" => $id_municipio,
                'idTercero' => $id_tercero,
                'fechaCrea' => Carbon::now(),
            ]);
    
            return $obra->id;
        } catch (\Throwable $th) {
            Log::error('❌ Error al crear obra:', [
                'message' => $th->getMessage(),
                'line' => $th->getLine(),
                'file' => $th->getFile(),
            ]);
            
            // Lanzar la excepción para que sea manejada por el método store()
            throw new \Exception('Error al crear la obra: ' . $th->getMessage());
        }
    }

    private function getMunicipioId(string $municipio): ?int
    {
        return optional(municipios::whereRaw('LOWER(municipio) = ?', [strtolower($municipio)])->first())->id_municipio;
    }

    private function createTercero(string $nombre, string $telefono, ?string $correo): int
    {
        $tercero = terceros::where('telefono', $telefono)->first(); //Prospecto

        if ($tercero) return $tercero->id;

        $nuevo = terceros::create([
            'nombres' => $nombre,
            'nombreCompletoBusqueda' => $nombre,
            'telefono' => $telefono,
            'tipo' => '2', //Prospecto por defecto
            'estado' => '1', //Activo por defecto
            'check_sagrilaft' => '0',
            'email' => $correo,
            "created_at" => date('Y-m-d H:i:s'),
            "updated_at" => date('Y-m-d H:i:s'),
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

