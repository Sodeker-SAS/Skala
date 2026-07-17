<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tablas físicas que reemplazan las vistas pesadas de reportes. Conservan el
 * mismo nombre que la vista original (vw_*) para que el código que ya consulta
 * esos nombres siga funcionando una vez sustituida la vista por la tabla:
 *
 *   vw_base_ordenes_produccion
 *   vw_contratos
 *   vw_m2_pendientes_programar_ingenieria
 *   vw_ordenes_produccion_corte
 *   vw_ordenes_produccion_ensamble
 *   vw_ordenes_produccion_novedades
 *   vw_ordenes_produccion_pintura
 *   vw_ordenes_produccion_troquelado
 *
 * La tabla de control reporte_sincronizaciones NO reemplaza a ninguna vista:
 * guarda el cursor y el estado de cada sincronización.
 *
 * Se agregan identificadores técnicos (id_*) que no existen en las vistas para
 * poder hacer UPSERT seguro; los textos visibles (nombres, descripciones) NO
 * hacen parte de las llaves únicas.
 */
return new class extends Migration
{
    public function up(): void
    {
        /* Migración desactivada: no se ejecuta.
        // Control de sincronizaciones: una fila por reporte con su cursor
        // (ultima_sincronizacion) y el resultado de la última ejecución.
        Schema::create('reporte_sincronizaciones', function (Blueprint $table) {
            $table->id();
            $table->string('reporte', 100)->unique();
            // Cursor: marca de agua de la última sincronización exitosa.
            // Solo se actualiza cuando el reporte termina sin errores.
            $table->dateTime('ultima_sincronizacion')->nullable();
            $table->string('ultimo_modo', 20)->nullable();      // full | incremental
            $table->string('ultimo_estado', 20)->nullable();    // exitoso | fallido
            $table->text('ultimo_error')->nullable();
            $table->json('metricas')->nullable();
            $table->dateTime('iniciado_at')->nullable();
            $table->dateTime('finalizado_at')->nullable();
            $table->timestamps();
        });

        // Grano: una fila por ordenes_produccion_radicados.id (la vista agrupa por opr.id).
        Schema::create('vw_base_ordenes_produccion', function (Blueprint $table) {
            $table->id();
            $table->string('consecutivo_radicado', 50)->nullable();
            $table->text('nombre_obra')->nullable();
            $table->integer('numero_estructura')->nullable();
            $table->string('orden_produccion', 255)->nullable();
            $table->date('fecha_elaboracion')->nullable();
            // Campo dinámico: se recalcula en cada sincronización de la fila y
            // se refresca globalmente con la corrida --full diaria.
            $table->integer('dias')->nullable();
            $table->string('ciudad', 255)->nullable();
            $table->text('sistema_produccion')->nullable();
            $table->text('color_aluminio')->nullable();
            $table->text('descripcion')->nullable();
            $table->text('remisiones')->nullable();
            $table->integer('cantidad_estructuras')->nullable();
            $table->text('largo')->nullable();
            $table->text('alto')->nullable();
            $table->text('area')->nullable();
            $table->double('area_total')->nullable();
            $table->text('linea_produccion')->nullable();
            $table->text('cortadores')->nullable();
            $table->text('ensambladores')->nullable();
            $table->text('ubicacion')->nullable();
            $table->integer('cantidad_perfiles')->nullable();
            $table->date('fecha_despacho')->nullable();
            $table->string('actividad', 30)->nullable();
            $table->string('ids_cortadores', 50)->nullable();
            $table->text('valor_liquidacion_ensamble')->nullable();
            $table->string('origen', 5)->nullable();
            $table->string('estado_pintura', 20)->nullable();
            $table->string('estado_corte', 20)->nullable();
            $table->string('estado_troquelado', 20)->nullable();
            $table->string('estado_ensamble', 20)->nullable();
            $table->string('estado_liquidacion_ensamble', 20)->nullable();
            $table->string('estado_silicona', 20)->nullable();
            $table->string('estado_calidad', 20)->nullable();
            $table->string('estado_despacho', 20)->nullable();
            // Identificadores técnicos al final.
            $table->integer('id_orden_produccion')->unique();   // ordenes_produccion_radicados.id
            $table->integer('id_radicado')->nullable()->index();
            $table->integer('id_contrato')->nullable()->index();
            $table->timestamps();
        });

        // Grano: una fila por contrato (contratos.id).
        Schema::create('vw_contratos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_contrato', 20)->nullable();
            $table->date('fecha_creacion')->nullable();
            $table->date('fechaInicio')->nullable();
            $table->date('fechaFin')->nullable();
            $table->text('nombre_obra')->nullable();
            $table->string('ciudad', 255)->nullable();
            $table->text('linea_contrato')->nullable();
            $table->text('identificacion_cliente')->nullable();
            $table->text('nombre_cliente')->nullable();
            $table->string('asesor', 255)->nullable();
            $table->double('total_base')->nullable();
            $table->double('total_descuento')->nullable();
            $table->double('monto_administracion')->nullable();
            $table->double('monto_imprevistos')->nullable();
            $table->double('monto_utilidad')->nullable();
            $table->double('monto_iva')->nullable();
            $table->double('total_contrato')->nullable();
            $table->string('is_post_venta', 5)->nullable();
            $table->text('estado_contrato')->nullable();
            $table->integer('cantidad_items')->nullable();
            $table->double('total_radicado')->nullable();
            // Identificador técnico al final.
            $table->integer('id_contrato')->unique();           // contratos.id
            $table->timestamps();
        });

        // Grano: una fila por línea de ingeniería (lineas_ingenieria.id).
        Schema::create('vw_m2_pendientes_programar_ingenieria', function (Blueprint $table) {
            $table->id();
            $table->integer('id_linea_ingenieria');             // lineas_ingenieria.id
            $table->unique('id_linea_ingenieria', 'uq_reporte_m2_linea_ing');
            $table->text('linea_ingenieria')->nullable();
            $table->integer('total_radicados_pendientes_programar_ing')->nullable();
            $table->double('m2_pendientes_programar_ing')->nullable();
            $table->timestamps();
        });

        // Grano verificado de la vista: (radicado, orden_produccion, cortador).
        // Nota: la vista agrupa por u.name; aquí se agrupa por u.id (existen
        // nombres de usuario duplicados que la vista fusionaría de forma errónea).
        Schema::create('vw_ordenes_produccion_corte', function (Blueprint $table) {
            $table->id();
            $table->string('consecutivo_radicado', 50)->nullable();
            $table->text('nombre_obra')->nullable();
            $table->string('orden_produccion', 255);
            $table->string('cortador', 255)->nullable();
            $table->double('cant_perfiles_alistados')->nullable();
            $table->double('cant_perfiles_cortados')->nullable();
            $table->double('area')->nullable();
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_fin')->nullable();
            $table->string('estado_corte', 20)->nullable();
            // Identificadores técnicos al final: componen la llave única del UPSERT.
            $table->integer('id_radicado');                     // radicaciones.id
            $table->integer('id_usuario_cortador');             // users.id
            $table->timestamps();

            $table->unique(['id_radicado', 'orden_produccion', 'id_usuario_cortador'], 'uq_reporte_corte');
        });

        // Grano: (radicado, orden_produccion, ensamblador).
        Schema::create('vw_ordenes_produccion_ensamble', function (Blueprint $table) {
            $table->id();
            $table->string('consecutivo_radicado', 50)->nullable();
            $table->text('nombre_obra')->nullable();
            $table->string('orden_produccion', 255);
            $table->string('ensamblador', 255)->nullable();
            $table->double('area')->nullable();
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_fin')->nullable();
            $table->string('estado_ensamble', 20)->nullable();
            // Identificadores técnicos al final: componen la llave única del UPSERT.
            $table->integer('id_radicado');
            $table->integer('id_usuario_ensamblador');          // users.id
            $table->timestamps();

            $table->unique(['id_radicado', 'orden_produccion', 'id_usuario_ensamblador'], 'uq_reporte_ensamble');
        });

        // Grano: una fila por novedad (ordenes_produccion_radicados_novedades.id).
        Schema::create('vw_ordenes_produccion_novedades', function (Blueprint $table) {
            $table->id();
            $table->string('consecutivo_radicado', 50)->nullable();
            $table->text('nombre_obra')->nullable();
            $table->string('numero_estructura', 50)->nullable();
            $table->string('orden_produccion', 255)->nullable();
            $table->dateTime('fecha_creacion')->nullable();
            $table->string('proceso', 20)->nullable();
            $table->text('novedad')->nullable();
            $table->string('estado', 20)->nullable();
            $table->string('creado_por', 255)->nullable();
            $table->dateTime('fecha_finalizacion')->nullable();
            $table->string('proceso_finalizacion', 20)->nullable();
            $table->text('observacion_finalizacion')->nullable();
            $table->string('finalizado_por', 255)->nullable();
            // Identificadores técnicos al final.
            $table->integer('id_novedad')->unique();            // ordenes_produccion_radicados_novedades.id
            $table->integer('id_orden_produccion')->nullable()->index();
            $table->timestamps();
        });

        // Grano de la vista: (radicado, acabado_requerido).
        // acabado_requerido no registra nulos hoy; si llegara NULL se almacena ''
        // para que la llave única siga siendo efectiva.
        Schema::create('vw_ordenes_produccion_pintura', function (Blueprint $table) {
            $table->id();
            $table->string('consecutivo_radicado', 50)->nullable();
            $table->text('nombre_obra')->nullable();
            $table->text('orden_pintura')->nullable();
            $table->string('acabado', 255)->default('');
            $table->double('cantidad')->nullable();
            $table->double('m2_total')->nullable();
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_fin')->nullable();
            $table->string('estado_pintura', 20)->nullable();
            // Identificador técnico al final: junto con acabado compone la llave única.
            $table->integer('id_radicado');                     // radicaciones.id
            $table->timestamps();

            $table->unique(['id_radicado', 'acabado'], 'uq_reporte_pintura');
        });

        // Grano: (radicado, orden_produccion, troquelador).
        Schema::create('vw_ordenes_produccion_troquelado', function (Blueprint $table) {
            $table->id();
            $table->string('consecutivo_radicado', 50)->nullable();
            $table->text('nombre_obra')->nullable();
            $table->string('orden_produccion', 255);
            $table->string('troquelador', 255)->nullable();
            $table->double('cant_perfiles_alistados')->nullable();
            $table->double('total_piezas_troqueladas')->nullable();
            $table->double('area')->nullable();
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_fin')->nullable();
            $table->string('estado_troquelado', 20)->nullable();
            // Identificadores técnicos al final: componen la llave única del UPSERT.
            $table->integer('id_radicado');
            $table->integer('id_usuario_troquelador');          // users.id
            $table->timestamps();

            $table->unique(['id_radicado', 'orden_produccion', 'id_usuario_troquelador'], 'uq_reporte_troquelado');
        });
        */
    }

    public function down(): void
    {
        /* Migración desactivada: no se ejecuta.
        Schema::dropIfExists('vw_ordenes_produccion_troquelado');
        Schema::dropIfExists('vw_ordenes_produccion_pintura');
        Schema::dropIfExists('vw_ordenes_produccion_novedades');
        Schema::dropIfExists('vw_ordenes_produccion_ensamble');
        Schema::dropIfExists('vw_ordenes_produccion_corte');
        Schema::dropIfExists('vw_m2_pendientes_programar_ingenieria');
        Schema::dropIfExists('vw_contratos');
        Schema::dropIfExists('vw_base_ordenes_produccion');
        Schema::dropIfExists('reporte_sincronizaciones');
        */
    }
};
