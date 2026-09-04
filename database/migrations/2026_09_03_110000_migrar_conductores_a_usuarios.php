<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Convierte los conductores en usuarios con rol «conductor», para que puedan
 * entrar al sistema y firmar sus remisiones.
 *
 * Cada conductor recibe un usuario cuyo correo Y contraseña son su
 * identificación, igual que hace UsuariosController con cualquier usuario. El
 * correo no es un correo real: por eso el login de la API valida el campo como
 * cadena y no como email.
 *
 * Nunca se reutiliza un usuario existente, ni siquiera cuando la identificación
 * coincide: una misma persona puede tener ya un usuario con otro rol y esta
 * migración no debe tocarlo.
 *
 * Después se reapunta remisiones.id_conductor, que pasa de referenciar
 * conductores.id a referenciar users.id. La tabla conductores NO se borra: es
 * el respaldo del dato original y lo que permite revertir.
 */
return new class extends Migration
{
    private const ROL = 'conductor';

    public function up(): void
    {
        DB::transaction(function () {
            $idRol = $this->idDelRol();
            $ahora = now();
            $mapa = [];

            foreach (DB::table('conductores')->orderBy('id')->get() as $conductor) {
                $identificacion = (string) $conductor->identificacion;

                // Idempotente: si la migración ya corrió a medias, se reutiliza el
                // usuario que ella misma creó en vez de duplicarlo.
                $idUsuario = $this->idDelUsuarioDeConductor($identificacion);

                if ($idUsuario === null) {
                    $idUsuario = DB::table('users')->insertGetId([
                        'name' => trim($conductor->nombre.' '.$conductor->apellido),
                        'email' => $identificacion,
                        'password' => Hash::make($identificacion),
                        'identificacion' => $identificacion,
                        'estado' => '1',
                        'created_at' => $ahora,
                        'updated_at' => $ahora,
                    ]);
                }

                $this->asignarRol($idRol, $idUsuario);

                $mapa[$conductor->id] = $idUsuario;
            }

            $this->reapuntarRemisiones($mapa);
        });
    }

    public function down(): void
    {
        DB::transaction(function () {
            $mapa = [];
            $idsCreados = [];

            foreach (DB::table('conductores')->orderBy('id')->get() as $conductor) {
                $idUsuario = $this->idDelUsuarioDeConductor((string) $conductor->identificacion);

                if ($idUsuario !== null) {
                    $mapa[$idUsuario] = $conductor->id;
                    $idsCreados[] = $idUsuario;
                }
            }

            $this->reapuntarRemisiones($mapa);

            DB::table('role_user')->whereIn('user_id', $idsCreados)->delete();
            DB::table('users')->whereIn('id', $idsCreados)->delete();
            DB::table('roles')->where('name', self::ROL)->delete();
        });
    }

    /**
     * El usuario que esta migración crea para un conductor: su correo es la
     * identificación.
     *
     * Se compara contra el correo y no solo contra la identificación porque una
     * persona puede tener ya otro usuario con la misma identificación y un
     * correo real —ese no lo creó esta migración y no debe tocarse—.
     */
    private function idDelUsuarioDeConductor(string $identificacion): ?int
    {
        $id = DB::table('users')->where('email', $identificacion)->value('id');

        return $id === null ? null : (int) $id;
    }

    private function idDelRol(): int
    {
        $idRol = DB::table('roles')->where('name', self::ROL)->value('id');

        if ($idRol !== null) {
            return (int) $idRol;
        }

        return (int) DB::table('roles')->insertGetId([
            'name' => self::ROL,
            'description' => 'Conductor',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function asignarRol(int $idRol, int $idUsuario): void
    {
        $yaLoTiene = DB::table('role_user')
            ->where('role_id', $idRol)
            ->where('user_id', $idUsuario)
            ->exists();

        if (! $yaLoTiene) {
            DB::table('role_user')->insert([
                'role_id' => $idRol,
                'user_id' => $idUsuario,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reapunta id_conductor en dos pasadas, marcando en negativo.
     *
     * En una sola pasada el id nuevo de un conductor podría coincidir con el id
     * viejo de otro que aún no se ha procesado, y esa fila se reapuntaría dos
     * veces. Los negativos no colisionan con ningún id real.
     *
     * @param  array<int,int>  $mapa  id actual => id destino
     */
    private function reapuntarRemisiones(array $mapa): void
    {
        foreach ($mapa as $desde => $hacia) {
            DB::table('remisiones')
                ->where('id_conductor', $desde)
                ->update(['id_conductor' => -$hacia]);
        }

        DB::table('remisiones')
            ->where('id_conductor', '<', 0)
            ->update(['id_conductor' => DB::raw('-id_conductor')]);
    }
};
