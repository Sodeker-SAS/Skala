<?php

namespace App\Http\Controllers;

use App\Imports\AsistenciaObrasExcelImport;
use App\Models\asistencia_obras;
use App\Models\personales;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Maatwebsite\Excel\Facades\Excel;

date_default_timezone_set('America/Bogota');

class AsistenciaObrasController extends Controller
{
    public function index(){
        return view('asistencias_obras.index');
    }

    public function ListarAsistenciaObras(Request $request){
        try {
            $filtros = json_decode($request->data ?? '');
            $hoy = date('Y-m-d');
            $fechaInicio = !empty($filtros->fechaInicio) ? $filtros->fechaInicio : $hoy;
            $fechaFin = !empty($filtros->fechaFin) ? $filtros->fechaFin : $fechaInicio;
            $idPersonas = array_filter((array) ($filtros->idPersonas ?? []), fn ($id) => (int) $id > 0);
            $idObras = array_filter((array) ($filtros->idObras ?? []), fn ($id) => (int) $id > 0);
            $idTipo = $filtros->idTipo ?? null;

            $asistencia_obras = DB::table('asistencia_obras')
                    ->join('personales', 'asistencia_obras.id_personal', '=', 'personales.id')
                    ->join('obras', 'asistencia_obras.id_obra', '=', 'obras.id')
                    ->leftJoin("municipios", "obras.idMunicipio", "=", "municipios.id_municipio")
                    ->leftJoin("departamentos", "municipios.departamento_id", "=", "departamentos.id_departamento")
                    ->leftJoin('contratos', 'asistencia_obras.id_obra', '=', 'contratos.idObra')
                    // Solo lo que usa la vista: el listado puede traer miles de filas
                    ->select('asistencia_obras.id', 'asistencia_obras.tipo', 'asistencia_obras.id_obra', 'asistencia_obras.id_personal',
                    'asistencia_obras.fecha_ingreso', 'asistencia_obras.fecha_salida', 'asistencia_obras.hora_ingreso', 'asistencia_obras.hora_salida',
                    'asistencia_obras.novedad', 'asistencia_obras.observaciones', 'personales.nombre as nombre_personal', 'personales.identificacion as identificacion',
                    'personales.tipo as tipo_persona', 'obras.nombre as nombre_obra', 'contratos.consecutivo as codigo_obra', 'municipios.municipio as municipio', 'departamentos.departamento as departamento')
                    ->whereBetween('asistencia_obras.fecha_ingreso', [$fechaInicio, $fechaFin])
                    ->when(!empty($idPersonas), fn ($query) => $query->whereIn('asistencia_obras.id_personal', $idPersonas))
                    ->when(!empty($idObras), fn ($query) => $query->whereIn('asistencia_obras.id_obra', $idObras))
                    ->when($idTipo !== null && $idTipo !== '', fn ($query) => $query->where('personales.tipo', (int) $idTipo))
                    ->cursor()
                    ->getIterator();
            // Ejecuta la consulta aquí para que un error responda como error y no a mitad del stream
            $asistencia_obras->valid();
        } catch (\Throwable $th) {
            return json_encode([
                "titulo"=>"Error", "mensaje"=>"No se listó correctamente", "tipo"=>"error", "asistencia_obras" => []
            ]);
        }

        // Se escribe el JSON fila por fila: armarlo completo agota la memoria de PHP con rangos de varios meses
        return response()->stream(function () use ($asistencia_obras) {
            $encabezado = json_encode(["titulo"=>"Éxito", "mensaje"=>"Se listó correctamente", "tipo"=>"success"]);
            echo substr($encabezado, 0, -1).',"asistencia_obras":[';
            $separador = '';
            foreach ($asistencia_obras as $asistencia_obra) {
                echo $separador.json_encode($asistencia_obra);
                $separador = ',';
            }
            echo ']}';
        }, 200, ['Content-Type' => 'application/json']);
    }

    public function ImportarExcelAsistenciaObras(Request $request)
    {
        try {
            $archivo = $request->file('fileDato');
            if (!$archivo) {
                return response()->json([
                    'Titulo' => 'Error',
                    'Respuesta' => 'No se encontró el archivo.',
                    'Tipo' => 'error',
                    'encabezados' => null,
                    'fila_encabezado' => null,
                    'registros' => [],
                ], 400);
            }

            $extension = strtolower($archivo->getClientOriginalExtension() ?: '');

            if (!in_array($extension, ['xls', 'xlsx', 'xlsm', 'csv'], true)) {
                return response()->json([
                    'Titulo' => 'Error',
                    'Respuesta' => 'Formato no permitido. Use un archivo .xlsx, .xls o .csv.',
                    'Tipo' => 'error',
                    'encabezados' => null,
                    'fila_encabezado' => null,
                    'registros' => [],
                ], 422);
            }

            // La extensión .xls no implica BIFF/OLE: muchos biométricos exportan HTML/XML con nombre .xls
            $readerType = $this->resolverLectorSegunContenido($archivo, $extension);

            if ($readerType === ExcelFormat::HTML) {
                $html = file_get_contents($archivo->getRealPath()) ?: '';
                $html = $this->repararHtmlFilasSinTr($html);
                $tmpHtml = sys_get_temp_dir().'/'.uniqid('asist_obras_', true).'.html';
                file_put_contents($tmpHtml, $html);
                try {
                    Excel::import(new AsistenciaObrasExcelImport, $tmpHtml, null, ExcelFormat::HTML);
                } finally {
                    @unlink($tmpHtml);
                }
            } else {
                Excel::import(new AsistenciaObrasExcelImport, $archivo, null, $readerType);
            }
            $payload = session('asistencias_obras_excel_import', []);
            session()->forget('asistencias_obras_excel_import');

            if (!empty($payload['error'])) {
                return response()->json([
                    'Titulo' => 'Alerta',
                    'Respuesta' => $payload['error'],
                    'Tipo' => 'warning',
                    'encabezados' => $payload['encabezados'] ?? null,
                    'fila_encabezado' => $payload['fila_encabezado'] ?? null,
                    'registros' => [],
                ]);
            }

            $registros = $payload['registros'] ?? [];
            $personales = [];
            $personalesIndexados = [];
            $usuarioId = Auth::id();
            $ahora = date('Y-m-d H:i:s');

            foreach ($registros as $dato) {

                //buscar el personal en la tabla personales por identificacion y si no por nombre
                $identificacion = trim((string) ($dato['identificacion'] ?? ''));
                $nombre = trim((string) ($dato['nombre'] ?? ''));
                $personal = $this->buscarPersonalPorIdentificacionONombre($identificacion, $nombre);
                //si la personba no existe guardarla en un array temporal
                if (!$personal) {
                    if ($identificacion === '' && $nombre === '') {
                        continue;
                    }
                    $clavePersonal = strtolower($identificacion).'|'.strtolower($nombre);
                    if (!isset($personalesIndexados[$clavePersonal])) {
                        $personalesIndexados[$clavePersonal] = true;
                        $personales[] = [
                        'identificacion' => $identificacion,
                        'nombre' => $nombre,
                        ];
                    }
                    continue;
                }

                $fecha = trim(str_replace('-', '', (string) ($dato['fecha'] ?? '')));
                $entrada = trim(str_replace('-', '', (string) ($dato['entrada'] ?? '')));
                $salida = trim(str_replace('-', '', (string) ($dato['salida'] ?? '')));

                // no crear asistencia si la hora de entrada no es válida
                if (!preg_match('/^(?:[01]?\d|2[0-3]):[0-5]\d(?:\:[0-5]\d)?$/', $entrada)) {
                    continue;
                }

                $fechaIngreso = $fecha !== '' ? $fecha : date('Y-m-d');

                // actualizar asistencia existente en misma persona+fecha, o crear si no existe
                $asistencia = asistencia_obras::where('id_personal', $personal->id)
                    ->where('fecha_ingreso', $fechaIngreso)
                    ->first();

                if ($asistencia) {
                    $asistencia->id_obra = 2116;
                    $asistencia->fecha_salida = $salida != '' ? $fechaIngreso : null;
                    $asistencia->hora_ingreso = $entrada;
                    $asistencia->hora_salida = $salida;
                    $asistencia->tipo = 1;
                    $asistencia->novedad = null;
                    $asistencia->observaciones = null;
                    $asistencia->id_usuario_modifica = $usuarioId;
                    $asistencia->updated_at = $ahora;
                    $asistencia->save();
                } else {
                    $asistencia = new asistencia_obras();
                    $asistencia->id_personal = $personal->id;
                    $asistencia->id_obra = 2116;
                    $asistencia->fecha_ingreso = $fechaIngreso;
                    $asistencia->fecha_salida = $salida !== '' ? $fechaIngreso : null;
                    $asistencia->hora_ingreso = $entrada;
                    $asistencia->hora_salida = $salida;
                    $asistencia->tipo = 1;
                    $asistencia->novedad = null;
                    $asistencia->observaciones = null;
                    $asistencia->id_usuario_crea = $usuarioId;
                    $asistencia->id_usuario_modifica = $usuarioId;
                    $asistencia->created_at = $ahora;
                    $asistencia->updated_at = $ahora;
                    $asistencia->save();
                }
            }

            return response()->json([
                'Titulo' => 'Éxito',
                'Respuesta' => 'Archivo procesado correctamente.',
                'Tipo' => 'success',
                'personales' => $personales,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'Titulo' => 'Error',
                'Respuesta' => 'Error al leer el archivo.',
                'Tipo' => 'error',
                'personales' => [],
            ], 500);
        }
    }

    /**
     * Elige el lector de Maatwebsite/PhpSpreadsheet según el contenido real del archivo, no solo la extensión.
     */
    private function resolverLectorSegunContenido($archivo, string $extension): string
    {
        if ($extension === 'csv') {
            return ExcelFormat::CSV;
        }
        if (in_array($extension, ['xlsx', 'xlsm'], true)) {
            return ExcelFormat::XLSX;
        }

        $path = $archivo->getRealPath();
        if (!$path || !is_readable($path)) {
            return ExcelFormat::HTML;
        }

        $head = file_get_contents($path, false, null, 0, 4096) ?: '';
        $trim = ltrim($head, "\xEF\xBB\xBF");

        if (str_starts_with($head, "PK\x03\x04")) {
            return ExcelFormat::XLSX;
        }

        if (strlen($head) >= 4 && $head[0] === "\xD0" && $head[1] === "\xCF" && $head[2] === "\x11" && $head[3] === "\xE0") {
            return ExcelFormat::XLS;
        }

        $trimParaMarkup = ltrim($trim);
        if (str_starts_with($trimParaMarkup, '<?xml')) {
            return ExcelFormat::XML;
        }

        if (
            str_starts_with($trimParaMarkup, '<')
            || stripos($trimParaMarkup, '<html') !== false
            || stripos($trimParaMarkup, '<!doctype') !== false
            || stripos($trimParaMarkup, '<table') !== false
        ) {
            return ExcelFormat::HTML;
        }

        if ($extension === 'xls') {
            return ExcelFormat::HTML;
        }

        return ExcelFormat::XLSX;
    }

    /**
     * Exportaciones tipo Excel-HTML (p. ej. biométrico) suelen omitir <tr> entre filas: </tr> seguido de <td>.
     * Eso rompe DOMDocument y el lector HTML de PhpSpreadsheet.
     */
    private function repararHtmlFilasSinTr(string $html): string
    {
        if ($html === '') {
            return $html;
        }

        return (string) preg_replace(
            '/<\/tr>\s*(?=<td\b)/i',
            '</tr><tr>',
            $html
        );
    }

    /**
     * Busca primero por identificación exacta. Si no existe, compara por nombre sin depender del orden
     * (nombres/apellidos o apellidos/nombres) y normalizando acentos, mayúsculas y espacios.
     */
    private function buscarPersonalPorIdentificacionONombre(string $identificacion, string $nombre): ?personales
    {
        if ($identificacion !== '') {
            $porIdentificacion = personales::where('identificacion', $identificacion)->first();
            if ($porIdentificacion) {
                return $porIdentificacion;
            }
        }

        if ($nombre === '') {
            return null;
        }

        $firmaObjetivo = $this->construirFirmaNombre($nombre);
        if ($firmaObjetivo === '') {
            return null;
        }

        $tokensObjetivo = explode(' ', $firmaObjetivo);

        // Reducimos candidatos con LIKE por tokens para no recorrer toda la tabla.
        $candidatos = personales::where(function ($query) use ($tokensObjetivo) {
            foreach ($tokensObjetivo as $token) {
                $query->orWhere('nombre', 'like', '%'.$token.'%');
            }
        })->limit(250)->get();

        if ($candidatos->isEmpty()) {
            return null;
        }

        // 1) Coincidencia exacta por firma (mismos tokens sin importar orden).
        foreach ($candidatos as $candidato) {
            if ($this->construirFirmaNombre((string) $candidato->nombre) === $firmaObjetivo) {
                return $candidato;
            }
        }

        // 2) Fallback: que todos los tokens del Excel estén presentes en el nombre del candidato.
        foreach ($candidatos as $candidato) {
            $firmaCandidato = $this->construirFirmaNombre((string) $candidato->nombre);
            if ($firmaCandidato === '') {
                continue;
            }
            $tokensCandidato = explode(' ', $firmaCandidato);
            $faltanTokens = array_diff($tokensObjetivo, $tokensCandidato);
            if (empty($faltanTokens)) {
                return $candidato;
            }
        }

        return null;
    }

    private function construirFirmaNombre(string $nombre): string
    {
        $normalizado = Str::lower(Str::ascii(trim($nombre)));
        $normalizado = (string) preg_replace('/[^a-z0-9\s]/', ' ', $normalizado);
        $normalizado = (string) preg_replace('/\s+/', ' ', $normalizado);
        $tokens = array_filter(explode(' ', trim($normalizado)), static function ($token) {
            return $token !== '';
        });
        $tokensUnicos = array_values(array_unique($tokens));
        sort($tokensUnicos);

        return implode(' ', $tokensUnicos);
    }
}
