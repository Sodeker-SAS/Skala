<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\SmsController;

date_default_timezone_set('America/Bogota');

class EnviarReportePersonasObra extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:enviar-reporte-personas-obra';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Enviar reporte de cantidad de personas que se encuentran en obra';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $fechaActual = date('Y-m-d');                                   // Hoy
            $fechaAnterior = date('Y-m-d', strtotime('-1 day', strtotime($fechaActual))); // Ayer

            $asistencias = DB::table('asistencia_obras')
                ->leftJoin('personales', 'asistencia_obras.id_personal', '=', 'personales.id')
                ->leftJoin('obras', 'asistencia_obras.id_obra', '=', 'obras.id')
                ->select(
                    'asistencia_obras.id_obra',
                    'asistencia_obras.id_usuario_crea',
                    'asistencia_obras.id_personal',
                    'personales.nombre as nombre_personal',
                    'obras.nombre as nombre_obra',
                    'asistencia_obras.fecha_ingreso'
                )
                ->whereNull('asistencia_obras.fecha_salida')
                ->where('asistencia_obras.tipo', '=', 1)
                ->whereBetween('asistencia_obras.fecha_ingreso', [$fechaAnterior, $fechaActual])
                ->get();

            if ($asistencias->isEmpty()) {
                $this->info('No hay personas en obra actualmente.');
                return;
            }

            // 2️⃣ Agrupar por usuario creador y obra
            $agrupado = $asistencias->groupBy(['id_usuario_crea', 'id_obra']);

            $sms = new SmsController();

            // 3️⃣ Recorrer usuarios y obras
            foreach ($agrupado as $idUsuario => $obras) {
                $usuario = DB::table('users')->where('id', $idUsuario)->first();

                if (!$usuario || empty($usuario->telefono)) {
                    $this->warn("Usuario con ID {$idUsuario} no encontrado o sin teléfono, se omite.");
                    continue;
                }

                foreach ($obras as $idObra => $personas) {
                    $nombreObra = $personas->first()->nombre_obra ?? 'Obra sin nombre';
                    $cantidad = $personas->count();

                    // 🧮 Texto base antes y después del nombre
                    $baseInicio = "Skala informa: tiene {$cantidad} persona" . ($cantidad > 1 ? 's' : '') . " en la obra ";
                    $baseFin = ". Si ya " . ($cantidad > 1 ? 'salieron' : 'salió') . ", reporte su salida. SODEKER";

                    // 🔢 Calcular longitud máxima disponible para el nombre
                    $maxLongitud = 150 - (strlen($baseInicio) + strlen($baseFin));

                    // ✂️ Si el nombre es muy largo, lo corta y agrega "..."
                    if (strlen($nombreObra) > $maxLongitud) {
                        $nombreObra = substr($nombreObra, 0, $maxLongitud - 3) . "...";
                    }

                    // 💬 Armar el mensaje final
                    $mensaje = $baseInicio . $nombreObra . $baseFin;


                    // 5️⃣ Aquí iría tu envío real (SMS, WhatsApp, etc.)
                    $enviado = $sms->crearMensajeSms($usuario->telefono, $mensaje);


                    $this->info("📤 Enviando a {$usuario->telefono}: {$mensaje}");
                }
            }

            $this->info('✅ Reporte de personas en obra finalizado correctamente.');
        } catch (\Throwable $e) {
            // Manejo de error general
            $this->error("❌ Error en el comando: " . $e->getMessage());
            \Log::error('Error en comando reporte:personas-obra', [
                'exception' => $e,
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }
}
