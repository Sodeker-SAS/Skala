<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class produccion_lineas extends Model
{
    use HasFactory;
    protected $fillable = [
        'descripcion',
        'capacidad',
        'estado',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at'
    ];
    public $timestamps = false;

    /**
     * Ids de las líneas que ya se usan en órdenes de producción (línea planeada o
     * líneas reales de ensamble), sistemas, familias o usuarios. Una línea en uso
     * no se elimina: solo se inactiva.
     */
    public static function IdsEnUso(array $ids)
    {
        if (empty($ids)) {
            return [];
        }

        $enUso = [];
        foreach (['ordenes_produccion_radicados', 'produccion_sistemas', 'produccion_familias', 'users', 'produccion_programacion_semana_ops'] as $tabla) {
            $usados = DB::table($tabla)->whereIn('id_produccion_linea', $ids)->distinct()->pluck('id_produccion_linea')->all();
            $enUso = array_merge($enUso, $usados);
        }

        // ids_produccion_lineas guarda las líneas reales de ensamble separadas por coma
        foreach (array_diff($ids, $enUso) as $id) {
            $usada = DB::table('ordenes_produccion_radicados')
                ->whereRaw('FIND_IN_SET(?, ids_produccion_lineas)', [$id])
                ->exists();
            if ($usada) {
                $enUso[] = $id;
            }
        }

        return array_values(array_unique(array_map('intval', $enUso)));
    }
}
