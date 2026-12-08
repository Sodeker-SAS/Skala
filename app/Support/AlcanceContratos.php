<?php

namespace App\Support;

use App\Models\User;

/**
 * Qué contratos puede ver un usuario.
 *
 * Los roles de esta lista ven todos los contratos; el resto, solo los propios
 * (los que creó o en los que participa). Es la misma regla del listado web
 * (ContratosController@Listar) y de la API v1, para que un usuario vea las
 * mismas obras en la web y en la app.
 */
final class AlcanceContratos
{
    /**
     * api es el rol de las integraciones que consumen la API con su propio
     * token.
     */
    public const ROLES_VEN_TODOS = [
        'admin',
        'contratacion',
        'juridica',
        'presupuestos',
        'jefe_desarrollo',
        'asistentecomercial',
        'compras',
        'contabilidad',
        'direccionCalidad',
        'comprasVidrioPaneles',
        'comprasAccesoriosPerfiles',
        'api',
        'auditoria',
        'asistenteproduccion',
    ];

    /**
     * Ve todos los contratos, pero en la web los ajenos le quedan en solo
     * lectura; por eso va aparte de ROLES_VEN_TODOS.
     */
    public const ROL_POST_VENTA = 'encargado_post_venta';

    /**
     * Basta con que uno de los roles del usuario esté en la lista: un usuario
     * con dos roles no pierde el alcance de uno por tener también el otro.
     */
    public static function veTodos(User $usuario): bool
    {
        return $usuario->roles()->whereIn('name', [...self::ROLES_VEN_TODOS, self::ROL_POST_VENTA])->exists();
    }
}
