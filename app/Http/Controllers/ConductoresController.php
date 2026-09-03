<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

date_default_timezone_set('America/Bogota');

/**
 * Los conductores son usuarios con rol «conductor», no filas de la tabla
 * conductores: necesitan entrar al sistema para firmar sus remisiones.
 *
 * Este controlador sigue hablando en «conductores» —con nombre y apellido— para
 * que las pantallas que ya lo consumen no cambien, pero por debajo lee y
 * escribe en users. La tabla conductores queda como respaldo del dato original.
 */
class ConductoresController extends Controller
{
    private const ROL = 'conductor';

    public function index()
    {
        return view('conductores.index');
    }

    public function Listar()
    {
        $conductores = '';
        try {
            $conductores = $this->consultaBase()->orderBy('users.name')->get();
            $mensaje = ['Titulo' => 'Éxito', 'Respuesta' => 'la informaci&oacuten satisfatoria', 'Tipo' => 'success', 'conductores' => $conductores];
        } catch (\Exception $e) {
            $mensaje = ['Titulo' => 'Error', 'Respuesta' => 'Algo salio mal contacte con al administrador del sistema.', 'Tipo' => 'error', 'conductores' => $conductores];
        }

        return json_encode($mensaje);
    }

    public function Guardar()
    {
        $datos = json_decode($_POST['data']);
        try {
            $identificacion = trim((string) $datos->identificacion);

            if ($this->existeIdentificacion($identificacion)) {
                return json_encode(['Titulo' => 'Alerta', 'Respuesta' => 'Ya existe un conductor con esa identificación', 'Tipo' => 'warning']);
            }

            $conductor = DB::transaction(function () use ($datos, $identificacion) {
                $usuario = User::create([
                    'name' => trim($datos->nombre.' '.$datos->apellido),
                    // El correo es la identificación: es la credencial con la que
                    // entra el conductor.
                    'email' => $identificacion,
                    'password' => Hash::make($identificacion),
                    'identificacion' => $identificacion,
                    'estado' => '1',
                ]);

                $usuario->roles()->attach($this->idDelRol());

                return $usuario;
            });

            $mensaje = ['Titulo' => 'Éxito', 'Respuesta' => 'El registro se guardó correctamente', 'Tipo' => 'success', 'conductor' => $this->comoConductor($conductor)];
        } catch (\Throwable $th) {
            $mensaje = ['Titulo' => 'Error', 'Respuesta' => 'Algo salió mal, contacte con el administrador del sistema.', 'Tipo' => 'error'];
        }

        return json_encode($mensaje);
    }

    public function Eliminar()
    {
        $datos = json_decode($_POST['data']);
        try {
            // No se borra el usuario: sus remisiones lo referencian y quedarían
            // sin conductor. Se desactiva, que es como el resto del sistema
            // retira a una persona.
            User::where('id', $datos->id)->update(['estado' => '0']);
            $mensaje = ['Titulo' => 'Éxito', 'Respuesta' => 'Se eliminó el registro de manera correcta', 'Tipo' => 'success'];
        } catch (\Exception $e) {
            $mensaje = ['Titulo' => 'Error', 'Respuesta' => 'Algo salio mal contacte con al administrador del sistema.', 'Tipo' => 'error'];
        }

        return json_encode($mensaje);
    }

    public function Mostrar()
    {
        $datos = json_decode($_POST['data']);
        $conductores = '';
        try {
            $conductores = $this->consultaBase()->where('users.id', $datos->id)->first();
            $mensaje = ['Titulo' => 'Éxito', 'Respuesta' => 'Se creó el registro de manera correcta', 'Tipo' => 'success', 'conductores' => $conductores];
        } catch (\Exception $e) {
            $mensaje = ['Titulo' => 'Error', 'Respuesta' => 'No se creó el registro de manera correcta', 'Tipo' => 'error', 'conductores' => $conductores];
        }

        return json_encode($mensaje);
    }

    public function Actualizar()
    {
        $datos = json_decode($_POST['data']);
        try {
            $identificacion = trim((string) $datos->identificacion);

            if ($this->existeIdentificacion($identificacion, (int) $datos->id)) {
                return json_encode(['Titulo' => 'Alerta', 'Respuesta' => 'Ya existe un conductor con esa identificación', 'Tipo' => 'warning']);
            }

            // La contraseña no se toca al editar: cambiarla aquí dejaría fuera al
            // conductor sin avisarle.
            User::where('id', $datos->id)->update([
                'name' => trim($datos->nombre.' '.$datos->apellido),
                'email' => $identificacion,
                'identificacion' => $identificacion,
            ]);

            $mensaje = ['Titulo' => 'Éxito', 'Respuesta' => 'Se actualizó el registro de manera correcta', 'Tipo' => 'success'];
        } catch (\Exception $e) {
            $mensaje = ['Titulo' => 'Error', 'Respuesta' => 'No se actualizó el registro de manera correcta', 'Tipo' => 'error'];
        }

        return json_encode($mensaje);
    }

    /**
     * Usuarios con rol conductor, con la forma que esperan las pantallas.
     *
     * users guarda un solo `name`, así que va entero en `nombre` y `apellido`
     * queda vacío: las vistas concatenan los dos y muestran el nombre completo.
     */
    private function consultaBase()
    {
        return DB::table('users')
            ->join('role_user', 'role_user.user_id', '=', 'users.id')
            ->join('roles', 'roles.id', '=', 'role_user.role_id')
            ->where('roles.name', self::ROL)
            ->where('users.estado', 1)
            ->select([
                'users.id',
                'users.identificacion',
                'users.name as nombre',
                DB::raw("'' as apellido"),
                'users.email',
            ]);
    }

    private function comoConductor(User $usuario): array
    {
        return [
            'id' => $usuario->id,
            'identificacion' => $usuario->identificacion,
            'nombre' => $usuario->name,
            'apellido' => '',
            'email' => $usuario->email,
        ];
    }

    private function existeIdentificacion(string $identificacion, ?int $exceptoId = null): bool
    {
        return User::where('identificacion', $identificacion)
            ->when($exceptoId !== null, fn ($consulta) => $consulta->where('id', '<>', $exceptoId))
            ->exists();
    }

    private function idDelRol(): int
    {
        return (int) DB::table('roles')->where('name', self::ROL)->value('id');
    }
}
