<?php

namespace App\Http\Controllers;

use App\Models\produccion_capacidades_historial;
use App\Models\produccion_lineas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

date_default_timezone_set('America/Bogota');

class CapacidadInstaladaController extends Controller
{
    // Roles que pueden ver y modificar la capacidad instalada (los mismos del sidebar)
    private const ROLES_PERMITIDOS = ['admin', 'liderproduccion', 'asistenteproduccion'];

    public function index()
    {
        return view('capacidad_instalada.index');
    }

    public function Listar()
    {
        $areas = [];
        $lineas = [];
        try {
            $areas = DB::table('produccion_areas')
                ->select('id', 'codigo', 'nombre', 'descripcion', 'icono', 'capacidad', 'porcentaje_alerta')
                ->where('estado', 1)
                ->orderBy('orden')
                ->get();

            $lineas = DB::table('produccion_lineas')
                ->select('id', 'descripcion', 'capacidad', 'estado')
                ->orderBy('descripcion')
                ->get();

            $enUso = produccion_lineas::IdsEnUso($lineas->pluck('id')->all());
            foreach ($lineas as $linea) {
                $linea->en_uso = in_array($linea->id, $enUso);
            }

            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Información cargada", "Tipo" => "success", "areas" => $areas, "lineas" => $lineas];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error", "areas" => $areas, "lineas" => $lineas];
        }
        return json_encode($mensaje);
    }

    public function Guardar()
    {
        if (!$this->TienePermiso()) {
            return json_encode(["Titulo" => "Alerta", "Respuesta" => "No tiene permisos para modificar la capacidad instalada.", "Tipo" => "warning"]);
        }

        $datos = json_decode($_POST['data']);
        $idUsuario = Auth::id();
        $fecha = date('Y-m-d H:i:s');

        $error = $this->ValidarDatos($datos);
        if ($error != null) {
            return json_encode(["Titulo" => "Alerta", "Respuesta" => $error, "Tipo" => "warning"]);
        }

        // Todas las filas de historial de este guardado comparten el lote
        $historial = [];
        $registrar = function ($tipo, $idRegistro, $nombre, $accion, $campo = null, $anterior = null, $nuevo = null) use (&$historial) {
            $historial[] = ['tipo' => $tipo, 'id_registro' => $idRegistro, 'nombre' => $nombre, 'accion' => $accion, 'campo' => $campo, 'valor_anterior' => $anterior, 'valor_nuevo' => $nuevo];
        };

        DB::beginTransaction();
        try {
            foreach ($datos->areas as $area) {
                $actual = DB::table('produccion_areas')->where('id', $area->id)->first();
                if (!$actual) {
                    continue;
                }
                // La capacidad de Ensamble es la suma de las líneas, no se guarda en el área
                $capacidad = $actual->codigo == 'ENSAMBLE' ? $actual->capacidad : $area->capacidad;
                if ((float) $actual->capacidad == (float) $capacidad && (int) $actual->porcentaje_alerta == (int) $area->porcentaje_alerta) {
                    continue;
                }
                DB::table('produccion_areas')->where('id', $area->id)->update([
                    'capacidad' => $capacidad,
                    'porcentaje_alerta' => $area->porcentaje_alerta,
                    'id_usuario_modifica' => $idUsuario,
                    'updated_at' => $fecha,
                ]);
                if ((float) $actual->capacidad != (float) $capacidad) {
                    $registrar('AREA', $actual->id, $actual->nombre, 'MODIFICAR', 'capacidad', $this->Valor($actual->capacidad), $this->Valor($capacidad));
                }
                if ((int) $actual->porcentaje_alerta != (int) $area->porcentaje_alerta) {
                    $registrar('AREA', $actual->id, $actual->nombre, 'MODIFICAR', 'porcentaje_alerta', $this->Valor($actual->porcentaje_alerta), $this->Valor($area->porcentaje_alerta));
                }
            }

            $idsEliminar = [];
            foreach ($datos->lineas as $linea) {
                if ($linea->id === null) {
                    if (!$linea->eliminada) {
                        $idLinea = DB::table('produccion_lineas')->insertGetId([
                            'descripcion' => $linea->descripcion,
                            'capacidad' => $linea->capacidad,
                            'estado' => 1,
                            'id_usuario_crea' => $idUsuario,
                            'created_at' => $fecha,
                            'updated_at' => $fecha,
                        ]);
                        $registrar('LINEA', $idLinea, $linea->descripcion, 'CREAR', 'capacidad', null, $this->Valor($linea->capacidad));
                    }
                    continue;
                }

                if ($linea->eliminada) {
                    $idsEliminar[] = $linea->id;
                    continue;
                }

                $actual = DB::table('produccion_lineas')->where('id', $linea->id)->first();
                if (!$actual) {
                    continue;
                }
                if ($actual->descripcion == $linea->descripcion && (float) $actual->capacidad == (float) $linea->capacidad && (int) $actual->estado == (int) $linea->estado) {
                    continue;
                }
                DB::table('produccion_lineas')->where('id', $linea->id)->update([
                    'descripcion' => $linea->descripcion,
                    'capacidad' => $linea->capacidad,
                    'estado' => $linea->estado,
                    'id_usuario_modifica' => $idUsuario,
                    'updated_at' => $fecha,
                ]);
                if ($actual->descripcion != $linea->descripcion) {
                    $registrar('LINEA', $actual->id, $linea->descripcion, 'MODIFICAR', 'nombre', $actual->descripcion, $linea->descripcion);
                }
                if ((float) $actual->capacidad != (float) $linea->capacidad) {
                    $registrar('LINEA', $actual->id, $linea->descripcion, 'MODIFICAR', 'capacidad', $this->Valor($actual->capacidad), $this->Valor($linea->capacidad));
                }
                if ((int) $actual->estado != (int) $linea->estado) {
                    $registrar('LINEA', $actual->id, $linea->descripcion, (int) $linea->estado == 1 ? 'ACTIVAR' : 'INACTIVAR');
                }
            }

            if (!empty($idsEliminar)) {
                // Se vuelve a revisar aquí por si la línea empezó a usarse después de cargar la pantalla
                $enUso = produccion_lineas::IdsEnUso($idsEliminar);
                if (!empty($enUso)) {
                    DB::rollBack();
                    $nombres = DB::table('produccion_lineas')->whereIn('id', $enUso)->pluck('descripcion')->implode(', ');
                    return json_encode(["Titulo" => "Alerta", "Respuesta" => "Las líneas " . $nombres . " ya están en uso: solo se pueden inactivar.", "Tipo" => "warning"]);
                }
                $eliminadas = DB::table('produccion_lineas')->whereIn('id', $idsEliminar)->get(['id', 'descripcion', 'capacidad']);
                foreach ($eliminadas as $eliminada) {
                    $registrar('LINEA', $eliminada->id, $eliminada->descripcion, 'ELIMINAR', 'capacidad', $this->Valor($eliminada->capacidad), null);
                }
                DB::table('produccion_lineas')->whereIn('id', $idsEliminar)->delete();
            }

            produccion_capacidades_historial::Registrar($historial, $idUsuario, $fecha);

            DB::commit();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se guardó la capacidad instalada de manera correcta", "Tipo" => "success"];
        } catch (\Throwable $th) {
            DB::rollBack();
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }

    public function ListarHistorial()
    {
        $historial = [];
        $total = 0;
        try {
            // Se cargan los últimos 500; el total es para el contador
            $total = DB::table('produccion_capacidades_historial')->count();
            $historial = DB::table('produccion_capacidades_historial as h')
                ->leftJoin('users as u', 'u.id', '=', 'h.id_usuario_crea')
                ->select('h.id', 'h.id_lote', 'h.tipo', 'h.nombre', 'h.accion', 'h.campo', 'h.valor_anterior', 'h.valor_nuevo', 'h.created_at', 'u.name as usuario')
                ->orderByDesc('h.created_at')
                ->orderByDesc('h.id')
                ->limit(500)
                ->get();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Información cargada", "Tipo" => "success", "historial" => $historial, "total" => $total];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error", "historial" => $historial, "total" => $total];
        }
        return json_encode($mensaje);
    }

    // Valor numérico como texto, sin ceros decimales sobrantes (1000.00 -> 1000)
    private function Valor($valor)
    {
        return rtrim(rtrim(number_format((float) $valor, 2, '.', ''), '0'), '.');
    }

    private function TienePermiso()
    {
        $usuario = Auth::user();
        foreach (self::ROLES_PERMITIDOS as $rol) {
            if ($usuario->hasRole($rol)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Valida lo que llega del formulario contra lo que hay en la base.
     * Devuelve el mensaje del primer error o null si todo está bien.
     */
    private function ValidarDatos($datos)
    {
        if (!isset($datos->areas) || !isset($datos->lineas) || !is_array($datos->areas) || !is_array($datos->lineas)) {
            return "La información enviada no es válida.";
        }

        $codigos = DB::table('produccion_areas')->pluck('codigo', 'id');
        foreach ($datos->areas as $area) {
            $codigo = $codigos[$area->id] ?? null;
            if ($codigo === null) {
                return "Una de las áreas enviadas no existe.";
            }
            if ($codigo != 'ENSAMBLE' && !(is_numeric($area->capacidad) && $area->capacidad > 0)) {
                return "Ingrese la capacidad del área " . $area->nombre . ".";
            }
            if (!(is_numeric($area->porcentaje_alerta) && $area->porcentaje_alerta >= 1 && $area->porcentaje_alerta <= 100)) {
                return "La alerta del área " . $area->nombre . " debe estar entre 1 y 100.";
            }
        }

        // Nombres finales de todas las líneas que quedan en la tabla, activas o inactivas
        $nombres = DB::table('produccion_lineas')->pluck('descripcion', 'id')->map(fn($nombre) => mb_strtoupper(trim($nombre)))->all();
        foreach ($datos->lineas as $linea) {
            if ($linea->eliminada) {
                if ($linea->id !== null) {
                    unset($nombres[$linea->id]);
                }
                continue;
            }
            $linea->descripcion = mb_strtoupper(trim($linea->descripcion ?? ''));
            if ($linea->descripcion == '') {
                return "Ingrese el nombre de todas las líneas.";
            }
            if (mb_strlen($linea->descripcion) > 50) {
                return "El nombre de la línea " . $linea->descripcion . " es muy largo.";
            }
            if (!(is_numeric($linea->capacidad) && $linea->capacidad >= 0)) {
                return "Ingrese la capacidad de la línea " . $linea->descripcion . ".";
            }
            if ($linea->id !== null) {
                if (!array_key_exists($linea->id, $nombres)) {
                    return "La línea " . $linea->descripcion . " ya no existe, recargue la página.";
                }
                if (!in_array((int) $linea->estado, [0, 1], true)) {
                    return "El estado de la línea " . $linea->descripcion . " no es válido.";
                }
                $nombres[$linea->id] = $linea->descripcion;
            } else {
                $nombres['nueva_' . count($nombres)] = $linea->descripcion;
            }
        }

        $repetidos = array_unique(array_diff_assoc($nombres, array_unique($nombres)));
        if (!empty($repetidos)) {
            return "La línea " . reset($repetidos) . " está repetida.";
        }
        return null;
    }

}
