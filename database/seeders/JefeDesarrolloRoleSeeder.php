<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

/**
 * Crea el rol «jefe_desarrollo», que ve lo mismo que «presupuestos».
 *
 * En Skala no hay tabla de permisos: el acceso está escrito en el sidebar y en
 * los if por rol de cada controlador y cada vista. Este seeder solo crea la
 * fila en «roles»; los permisos se replicaron en esos archivos junto a los de
 * «presupuestos».
 *
 * Se ejecuta solo, no con el DatabaseSeeder completo —ese recrea admin y user
 * desde cero—:
 *
 *     php artisan db:seed --class=JefeDesarrolloRoleSeeder
 */
class JefeDesarrolloRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $yaExiste = Role::where('name', 'jefe_desarrollo')->exists();

        if ($yaExiste) {
            return;
        }

        $role = new Role();
        $role->name = 'jefe_desarrollo';
        $role->description = 'Jefe Desarrollo';
        $role->save();
    }
}
