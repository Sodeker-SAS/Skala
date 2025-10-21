<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

date_default_timezone_set('America/Bogota');


class CerrarAsistenciasDiarias extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:cerrar-asistencias-diarias';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cierra automáticamente los registros de asistencia que no tienen fecha_salida y hora_salida al final del día.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $fecha = date('Y-m-d'); // Día actual

                // 1️⃣ Buscar registros sin fecha_salida del día actual
                $pendientes = DB::table('asistencia_obras')
                    ->whereDate('fecha_ingreso', $fecha)
                    ->whereNull('fecha_salida')
                    ->where('tipo', '=', 1)
                    ->get();

                if ($pendientes->isEmpty()) {
                    $this->info('✅ No hay asistencias pendientes por cerrar.');
                    return;
                }

                // 2️⃣ Actualizar fecha_salida con la hora actual
                $cerrados = DB::table('asistencia_obras')
                    ->whereDate('fecha_ingreso', $fecha)
                    ->whereNull('fecha_salida')
                    ->where('tipo', '=', 1)
                    ->update([
                        'fecha_salida' => date('Y-m-d H:i:s'),
                        'hora_salida' => date('H:i:s'),
                    ]);

                $this->info("🔒 Se cerraron {$cerrados} registros automáticamente a las 11:59 PM.");
                Log::info("Cierre automático ejecutado correctamente. Registros cerrados: {$cerrados}");
            } catch (\Throwable $e) {
                $this->error("❌ Error al cerrar asistencias: " . $e->getMessage());
                Log::error('Error en cierre automático de asistencias', [
                    'exception' => $e,
                ]);
            }
    }
}
