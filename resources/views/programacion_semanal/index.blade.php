@extends('layouts.velzon.master')
@section('title', 'Programación producción')
@section('content_header')
    Programación de producción
@stop

@section('content')
    <div id="app">
        <div id="pagina_principal">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-xl-flex align-items-center justify-content-between gap-3">
                        <div>
                            <h4 class="mb-1">Programación de producción</h4>
                            <p class="text-muted mb-0">Elija las áreas de cada OP; si incluye Ensamble, elija la línea.</p>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-wrap mt-3 mt-xl-0">
                            <!-- Navegación de semanas -->
                            <div class="btn-group" role="group" aria-label="Semana">
                                <button type="button" class="btn btn-soft-primary btn-sm d-inline-flex align-items-center" data-bs-toggle="tooltip" data-bs-placement="top" title="Semana anterior" @click="IrSemana(-1)"><i class="ri-arrow-left-s-line fs-16 lh-1"></i></button>
                                <span class="btn btn-soft-primary btn-sm pe-none fw-medium d-inline-flex align-items-center">Semana @{{ semana.rango }}</span>
                                <button type="button" class="btn btn-soft-primary btn-sm d-inline-flex align-items-center" data-bs-toggle="tooltip" data-bs-placement="top" title="Semana siguiente" :disabled="desplazamiento >= 1" @click="IrSemana(1)"><i class="ri-arrow-right-s-line fs-16 lh-1"></i></button>
                            </div>
                            <!-- Exporta lo guardado; el tooltip avisa si hay cambios sin guardar -->
                            <span class="d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top" :title="tituloExportar">
                                <button type="button" class="btn btn-soft-success btn-sm" :disabled="!puedeExportar" @click="ExportarSemana()"><i class="ri-file-excel-2-line align-bottom"></i>&nbsp;Exportar Excel</button>
                            </span>
                            <a href="programacion-produccion" class="btn btn-soft-primary btn-sm"><i class="ri-pie-chart-2-line align-bottom"></i>&nbsp;Cumplimiento</a>
                            <!-- Solo se habilita con cambios; el tooltip va en el span porque un botón deshabilitado no lo muestra -->
                            <span v-if="estadoSemana == 'editable' && puedeEditar" class="d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top" :title="totalCambios == 0 ? 'No hay cambios por guardar' : (totalCambios == 1 ? '1 OP con cambios sin guardar' : totalCambios + ' OP con cambios sin guardar')">
                                <button type="button" class="btn btn-success btn-sm" :disabled="totalCambios == 0" @click="Guardar()"><i class="ri-save-3-line align-bottom"></i>&nbsp;Guardar programación<span v-if="totalCambios > 0"> (@{{ totalCambios }})</span></button>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Semana en solo lectura -->
            <div v-if="estadoSemana == 'solo-lectura'" class="alert alert-secondary alert-border-left d-flex align-items-center flex-wrap gap-2" role="alert">
                <i class="ri-lock-line fs-16 align-middle"></i>
                <span class="flex-grow-1">La semana @{{ semana.rango }} es solo para consulta. Solo se puede modificar la última semana abierta.</span>
                <button class="btn btn-sm btn-soft-secondary" @click="IrSemanaEditable()">Ir a la semana editable</button>
            </div>

            <div class="row">
                <div class="col-12 col-xl-9 columna-listado">

                    <div v-if="estadoSemana == 'cargando'" class="card">
                        <div class="card-body text-center text-muted py-5">Cargando programación...</div>
                    </div>

                    <!-- Semana siguiente sin abrir -->
                    <div v-else-if="estadoSemana == 'por-abrir'" class="card">
                        <div class="card-body text-center py-5">
                            <div class="avatar-md mx-auto mb-3">
                                <div class="avatar-title bg-soft-primary text-primary rounded-circle fs-24">
                                    <i class="ri-calendar-event-line"></i>
                                </div>
                            </div>
                            <h5>La programación de la semana @{{ semana.rango }} aún no está abierta</h5>
                            <p class="text-muted mx-auto" style="max-width: 520px">Al abrirla podrá programar las OP de esa semana. La semana @{{ semanaActual.rango }} y las anteriores quedarán en solo lectura.</p>
                            <button v-if="puedeEditar" class="btn btn-primary" @click="AbrirSemanaSiguiente()"><i class="ri-lock-unlock-line align-bottom"></i>&nbsp;Abrir programación de la semana @{{ semana.rango }}</button>
                            <p v-else class="text-muted mb-0">Solo admin, líder y asistente de producción pueden abrirla.</p>
                        </div>
                    </div>

                    <!-- Semana anterior sin datos -->
                    <div v-else-if="estadoSemana == 'sin-programacion'" class="card">
                        <div class="card-body text-center py-5">
                            <div class="avatar-md mx-auto mb-3">
                                <div class="avatar-title bg-light text-muted rounded-circle fs-24">
                                    <i class="ri-calendar-line"></i>
                                </div>
                            </div>
                            <h5>No hay programación registrada</h5>
                            <p class="text-muted mb-0">La semana @{{ semana.rango }} no tiene programación.</p>
                        </div>
                    </div>

                    <div v-else class="card card-listado">
                        <div class="card-header border-bottom-dashed">
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <div class="btn-group me-2" role="group" aria-label="Programar por">
                                    <button type="button" class="btn btn-sm" :class="agrupacion == 'op' ? 'btn-primary' : 'btn-outline-primary'" @click="agrupacion = 'op'">Por orden (OP)</button>
                                    <button type="button" class="btn btn-sm" :class="agrupacion == 'radicado' ? 'btn-primary' : 'btn-outline-primary'" @click="agrupacion = 'radicado'">Por radicado</button>
                                </div>
                                <div class="search-box flex-grow-1" style="min-width: 220px">
                                    <input type="text" class="form-control form-control-sm search" placeholder="Buscar OP, radicado u obra" v-model="busqueda">
                                    <i class="ri-search-line search-icon"></i>
                                </div>
                                <div class="d-flex gap-1 flex-wrap">
                                    <button type="button" class="btn btn-sm rounded-pill" :class="filtro == 'todas' ? 'btn-dark' : 'btn-light'" @click="filtro = 'todas'">Todas <span class="badge bg-white text-dark ms-1">@{{ conteos.todas }}</span></button>
                                    <button type="button" class="btn btn-sm rounded-pill" :class="filtro == 'sin' ? 'btn-dark' : 'btn-light'" @click="filtro = 'sin'">Sin programar <span class="badge bg-white text-dark ms-1">@{{ conteos.sin }}</span></button>
                                    <button type="button" class="btn btn-sm rounded-pill" :class="filtro == 'programadas' ? 'btn-dark' : 'btn-light'" @click="filtro = 'programadas'">Programadas <span class="badge bg-white text-dark ms-1">@{{ conteos.programadas }}</span></button>
                                </div>
                                <!-- Ordenamiento según la pestaña -->
                                <div class="d-flex align-items-center gap-1">
                                    <label for="sel_orden" class="text-muted fs-13 mb-0 text-nowrap">Ordenar por</label>
                                    <select id="sel_orden" :key="agrupacion" v-select2="{ ancho: '280px' }" class="form-select form-select-sm selector-orden" :value="ordenActual.campo" @change="CambiarOrden($event.target.value)">
                                        <option v-for="opcion in opcionesOrden" :key="opcion.valor" :value="opcion.valor">@{{ opcion.texto }}</option>
                                    </select>
                                    <button type="button" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center" data-bs-toggle="tooltip" data-bs-placement="top" :title="ordenActual.desc ? 'De mayor a menor' : 'De menor a mayor'" :aria-label="ordenActual.desc ? 'Orden descendente' : 'Orden ascendente'" @click="InvertirOrden()"><i class="lh-1 fs-16" :class="ordenActual.desc ? 'ri-sort-desc' : 'ri-sort-asc'"></i></button>
                                </div>
                            </div>
                            <div v-if="!soloLectura" class="text-muted fs-12 mt-2">
                                <i class="ri-information-line align-bottom"></i> Haga clic en las áreas para agregarlas o quitarlas; puede marcar varias. El borde celeste punteado indica el área sugerida según la actividad actual.
                            </div>
                        </div>
                        <div class="card-body cuerpo-listado">
                            <div class="table-responsive table-card tabla-encabezado-fijo tabla-programacion" @scroll="CrecerTabla($event)">

                                <!-- Por OP -->
                                <table v-if="agrupacion == 'op'" class="table table-nowrap align-middle mb-0">
                                    <thead class="table-light text-muted">
                                        <tr>
                                            <th>N. OP</th>
                                            <th>Radicado</th>
                                            <th>Sistema</th>
                                            <th class="text-end">m²</th>
                                            <th>Actividad</th>
                                            <th class="text-center">Días</th>
                                            <th>Programar en</th>
                                            <th>Línea</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="fila in filasOpVisibles" :key="fila.op" :class="{ 'alert-warning alert-border-left': fila.cambiada && !soloLectura }">
                                            <td>
                                                <div class="fw-medium">@{{ fila.op }}</div>
                                                <span v-if="fila.arrastre" class="badge badge-arrastre" data-bs-toggle="tooltip" data-bs-placement="top" :title="TituloArrastre(fila.id)"><i class="ri-history-line align-bottom"></i> Arrastre</span>
                                                <span v-if="fila.cerrada" class="badge badge-arrastre" data-bs-toggle="tooltip" data-bs-placement="top" title="Ya no está abierta para programar: solo se consulta"><i class="ri-lock-line align-bottom"></i> Cerrada</span>
                                            </td>
                                            <td>
                                                <div class="texto-obra">
                                                    <h5 class="fs-13 text-truncate mb-0 text-info">@{{ fila.rad }}</h5>
                                                    <p class="fs-12 text-muted text-truncate mb-0 text-uppercase" :title="fila.obra">@{{ fila.obra }}</p>
                                                </div>
                                            </td>
                                            <td class="fs-13"><div class="texto-sistema text-truncate">@{{ fila.sistema }}</div></td>
                                            <td class="text-end">@{{ FormatoNumero(fila.m2) }}</td>
                                            <td><p class="text-muted text-truncate fs-12 mb-0 text-uppercase">@{{ NombreActividad(fila.actividad) }}</p></td>
                                            <td class="text-center text-muted">@{{ fila.dias }}</td>
                                            <td>
                                                <div class="d-flex gap-1">
                                                    <!-- El tooltip va en el span: los botones deshabilitados no lo muestran -->
                                                    <span v-for="area in areas" :key="area.codigo" class="d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top" :title="TituloBotonArea(area, EstadoAreaOp(fila, fila.areasProgramadas, area.codigo), Sugerida(fila) == area.codigo && fila.areasProgramadas.length == 0)">
                                                        <button type="button" class="btn btn-sm boton-area"
                                                            :class="ClaseBotonArea(area, EstadoAreaOp(fila, fila.areasProgramadas, area.codigo), Sugerida(fila) == area.codigo && fila.areasProgramadas.length == 0)"
                                                            :disabled="soloLectura || fila.cerrada || EstadoAreaOp(fila, fila.areasProgramadas, area.codigo) == 'finalizada'"
                                                            @click="AlternarAreaOp(fila, area.codigo)">@{{ area.abreviatura }}</button>
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                                <select v-if="fila.areasProgramadas.includes('ENSAMBLE')" v-select2="{ ancho: '95px' }" class="form-select form-select-sm selector-linea" :value="fila.lineaProgramada" :disabled="soloLectura || fila.cerrada" @change="AsignarLineaOp(fila, $event.target.value)">
                                                    <option v-for="opcion in opcionesLinea" :key="opcion.id" :value="opcion.id">@{{ opcion.texto }}</option>
                                                </select>
                                                <span v-else class="text-muted fs-12">Solo Ensamble</span>
                                            </td>
                                        </tr>
                                        <tr v-if="filasSinPintar > 0">
                                            <td colspan="8" class="text-center text-muted fs-13 py-3">Desplácese para ver más · faltan @{{ filasSinPintar }} OP</td>
                                        </tr>
                                        <tr v-if="filasOp.length == 0">
                                            <td colspan="8" class="text-center text-muted py-4">Sin resultados encontrados</td>
                                        </tr>
                                    </tbody>
                                </table>

                                <!-- Por radicado -->
                                <table v-else class="table table-nowrap align-middle mb-0">
                                    <thead class="table-light text-muted">
                                        <tr>
                                            <th>Radicado</th>
                                            <th class="text-center">OP</th>
                                            <th class="text-end">m²</th>
                                            <th>Actividad actual</th>
                                            <th>Programar en</th>
                                            <th>Línea</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="fila in filasRadicadoVisibles" :key="fila.rad" :class="{ 'alert-warning alert-border-left': fila.cambiada && !soloLectura }">
                                            <td>
                                                <div class="texto-obra">
                                                    <h5 class="fs-13 text-truncate mb-0 text-info">@{{ fila.rad }}</h5>
                                                    <p class="fs-12 text-muted text-truncate mb-0 text-uppercase" :title="fila.obra">@{{ fila.obra }}</p>
                                                </div>
                                                <span v-if="fila.arrastre" class="badge badge-arrastre" data-bs-toggle="tooltip" data-bs-placement="top" :title="'Viene de la semana ' + semanaAnterior.rango"><i class="ri-history-line align-bottom"></i> Arrastre</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="fw-medium">@{{ fila.programadas }}</span><span class="text-muted">/@{{ fila.ops.length }}</span>
                                            </td>
                                            <td class="text-end">@{{ FormatoNumero(fila.m2) }}</td>
                                            <td>
                                                <div class="actividades-radicado">
                                                    <p v-for="actividad in fila.actividades" :key="actividad.codigo" class="text-muted text-truncate fs-12 mb-0 text-uppercase">@{{ NombreActividad(actividad.codigo) }} (@{{ actividad.cantidad }})</p>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-1">
                                                    <span v-for="area in areas" :key="area.codigo" class="d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top" :title="TituloBotonArea(area, EstadoAreaRadicado(fila, area.codigo), false)">
                                                        <button type="button" class="btn btn-sm boton-area"
                                                            :class="ClaseBotonArea(area, EstadoAreaRadicado(fila, area.codigo), false)"
                                                            :disabled="soloLectura || EstadoAreaRadicado(fila, area.codigo) == 'finalizada'"
                                                            @click="AlternarAreaRadicado(fila, area.codigo)">@{{ area.abreviatura }}</button>
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                                <select v-if="fila.tieneEnsamble" v-select2="{ ancho: '95px' }" class="form-select form-select-sm selector-linea" :value="fila.lineaComun" :disabled="soloLectura" @change="AsignarLineaRadicado(fila, $event.target.value)">
                                                    <option v-if="fila.lineaComun == 'MIX'" value="MIX" disabled>Varias</option>
                                                    <option v-for="opcion in opcionesLinea" :key="opcion.id" :value="opcion.id">@{{ opcion.texto }}</option>
                                                </select>
                                                <span v-else class="text-muted fs-12">Solo con Ensamble</span>
                                            </td>
                                            <td class="text-end">
                                                <button type="button" class="btn btn-sm btn-soft-primary" data-bs-toggle="tooltip" data-bs-placement="top" title="Ajustar OP por OP" @click="AbrirRadicado(fila)">OP <i class="ri-arrow-right-s-line align-middle"></i></button>
                                            </td>
                                        </tr>
                                        <tr v-if="filasSinPintar > 0">
                                            <td colspan="7" class="text-center text-muted fs-13 py-3">Desplácese para ver más · faltan @{{ filasSinPintar }} radicados</td>
                                        </tr>
                                        <tr v-if="filasRadicado.length == 0">
                                            <td colspan="7" class="text-center text-muted py-4">Sin resultados encontrados</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between flex-wrap gap-2 text-muted fs-13">
                            <span>Mostrando @{{ totalOpsMostradas }} de @{{ opsVista.length }} @{{ estadoSemana == 'editable' ? 'OP abiertas' : 'OP programadas' }}</span>
                            <span>Programado esta semana: <b class="text-body">@{{ conteos.programadas }} OP · @{{ FormatoNumero(conteos.m2) }} m²</b></span>
                        </div>
                    </div>
                </div>

                <!-- Capacidad de la semana -->
                <div class="col-12 col-xl-3">
                    <div class="card panel-capacidad">
                        <div class="card-header border-bottom-dashed d-flex align-items-center">
                            <h5 class="card-title mb-0 flex-grow-1">Capacidad de la semana</h5>
                            <a href="capacidad-instalada" class="fs-13" data-bs-toggle="tooltip" data-bs-placement="top" title="Configurar topes">Topes <i class="ri-settings-3-line align-bottom"></i></a>
                        </div>
                        <div class="card-body">
                            <div class="d-flex flex-wrap gap-3 fs-12 text-muted mb-3">
                                <span v-if="estadoSemana == 'editable'" data-bs-toggle="tooltip" data-bs-placement="top" title="OP con el área en proceso que no están programadas en ella esta semana"><span class="leyenda bg-primary bg-opacity-50"></span> En curso</span>
                                <span><span class="leyenda bg-primary"></span> Esta programación</span>
                                <span><span class="leyenda bg-warning"></span> Cerca del tope</span>
                                <span><span class="leyenda bg-danger"></span> Excede</span>
                            </div>
                            <div v-if="cargando" class="text-center text-muted py-3">Cargando capacidades...</div>
                            <div v-for="area in panelAreas" :key="area.codigo" class="area-capacidad" :class="{ 'area-excede': area.medidor.nivel == 'excede' || area.lineaExcede }">
                                <div class="d-flex align-items-center gap-2">
                                    <i :class="area.icono" class="text-muted"></i>
                                    <span class="fw-medium flex-grow-1">@{{ area.nombre }}</span>
                                    <span class="fs-12 text-muted">@{{ FormatoNumero(area.medidor.carga) }} / @{{ FormatoNumero(area.capacidad) }} m²</span>
                                </div>
                                <div class="progress progress-sm mt-2">
                                    <div class="progress-bar bg-opacity-50" :class="'bg-' + ClaseNivel(area.medidor.nivel)" :style="{ width: area.medidor.anchoEnCurso + '%' }"></div>
                                    <div class="progress-bar" :class="'bg-' + ClaseNivel(area.medidor.nivel)" :style="{ width: area.medidor.anchoProgramado + '%' }"></div>
                                </div>
                                <div class="fs-12 mt-1" :class="'text-' + (area.lineaExcede ? 'danger' : ClaseNivel(area.medidor.nivel))">
                                    @{{ area.medidor.texto }}<span v-if="area.medidor.nivel != 'sin-tope'"> (@{{ area.medidor.pct }} %)</span><span v-if="area.lineaExcede && area.medidor.nivel != 'excede'"> · una línea excede</span>
                                </div>
                                <!-- Líneas de ensamble -->
                                <div v-if="area.esEnsamble" class="mt-2 ps-2 border-start border-2">
                                    <div v-for="linea in medidoresLineas" :key="linea.id" class="d-flex align-items-center gap-2 py-1">
                                        <span class="fs-12 fw-medium" style="width: 28px" :class="{ 'text-danger': linea.medidor.nivel == 'excede' }">@{{ linea.descripcion }}</span>
                                        <div class="progress progress-sm flex-grow-1">
                                            <div class="progress-bar bg-opacity-50" :class="'bg-' + ClaseNivel(linea.medidor.nivel)" :style="{ width: linea.medidor.anchoEnCurso + '%' }"></div>
                                            <div class="progress-bar" :class="'bg-' + ClaseNivel(linea.medidor.nivel)" :style="{ width: linea.medidor.anchoProgramado + '%' }"></div>
                                        </div>
                                        <span class="fs-11 text-nowrap" :class="'text-' + (linea.medidor.nivel == 'ok' ? 'muted' : ClaseNivel(linea.medidor.nivel))">@{{ FormatoNumero(linea.medidor.carga) }} / @{{ FormatoNumero(linea.capacidad) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- modal detalle de radicado -->
            <div class="modal fade" id="modal_radicado" tabindex="-1" aria-labelledby="modal_radicado_label" aria-hidden="true">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content" v-if="borradorRadicado">
                        <div class="modal-header bg-light p-3">
                            <div>
                                <div class="fs-12 text-muted">Radicado @{{ borradorRadicado.rad }} · @{{ borradorRadicado.ciudad }} · @{{ borradorRadicado.sistema }}</div>
                                <h5 class="modal-title" id="modal_radicado_label">@{{ borradorRadicado.obra }}</h5>
                                <div class="fs-12 text-muted">
                                    @{{ borradorRadicado.ops.length }} OP · @{{ FormatoNumero(borradorRadicado.m2) }} m²
                                    <span v-if="borradorRadicado.arrastre > 0"> · @{{ borradorRadicado.arrastre }} en arrastre de la semana @{{ semanaAnterior.rango }}</span>
                                </div>
                            </div>
                            <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <!-- Aplicar a todas -->
                            <div v-if="!soloLectura" class="bg-light rounded p-3 mb-3 d-flex align-items-center flex-wrap gap-3">
                                <span class="fw-medium">Aplicar a todas las OP</span>
                                <div class="d-flex gap-1">
                                    <span v-for="area in areas" :key="area.codigo" class="d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top" :title="TituloBotonArea(area, EstadoAreaBorrador(area.codigo), false)">
                                        <button type="button" class="btn btn-sm boton-area"
                                            :class="ClaseBotonArea(area, EstadoAreaBorrador(area.codigo), false)"
                                            :disabled="EstadoAreaBorrador(area.codigo) == 'finalizada'"
                                            @click="AlternarAreaBorrador(null, area.codigo)">@{{ area.abreviatura }}</button>
                                    </span>
                                </div>
                                <div v-if="borradorRadicado.ops.some((op) => op.areas.includes('ENSAMBLE'))" class="d-flex align-items-center gap-2">
                                    <span class="text-muted fs-13">Línea</span>
                                    <select v-select2="{ ancho: '170px' }" class="form-select form-select-sm" style="width: 170px" :value="LineaComun(borradorRadicado.ops.map((op) => ({ areas: op.areas, linea: op.lineaProgramada })))" @change="AsignarLineaBorrador(null, $event.target.value)">
                                        <option value="MIX" disabled>Varias</option>
                                        <option v-for="opcion in opcionesLinea" :key="opcion.id" :value="opcion.id">@{{ opcion.texto }}</option>
                                    </select>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-nowrap align-middle mb-0">
                                    <thead class="table-light text-muted">
                                        <tr>
                                            <th>N. OP</th>
                                            <th>Sistema</th>
                                            <th class="text-end">m²</th>
                                            <th>Actividad</th>
                                            <th>Programar en</th>
                                            <th style="width: 190px">Línea</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="op in borradorRadicado.ops" :key="op.op">
                                            <td>
                                                <div class="fw-medium">@{{ op.op }}</div>
                                                <span v-if="op.arrastre" class="badge badge-arrastre" data-bs-toggle="tooltip" data-bs-placement="top" :title="TituloArrastre(op.id)"><i class="ri-history-line align-bottom"></i> Arrastre</span>
                                                <span v-if="op.cerrada" class="badge badge-arrastre" data-bs-toggle="tooltip" data-bs-placement="top" title="Ya no está abierta para programar: solo se consulta"><i class="ri-lock-line align-bottom"></i> Cerrada</span>
                                            </td>
                                            <td class="fs-13"><div class="texto-sistema text-truncate">@{{ op.sistema }}</div></td>
                                            <td class="text-end">@{{ FormatoNumero(op.m2) }}</td>
                                            <td><p class="text-muted text-truncate fs-12 mb-0 text-uppercase">@{{ NombreActividad(op.actividad) }}</p></td>
                                            <td>
                                                <div class="d-flex gap-1">
                                                    <span v-for="area in areas" :key="area.codigo" class="d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top" :title="TituloBotonArea(area, EstadoAreaOp(op, op.areas, area.codigo), Sugerida(op) == area.codigo && op.areas.length == 0)">
                                                        <button type="button" class="btn btn-sm boton-area"
                                                            :class="ClaseBotonArea(area, EstadoAreaOp(op, op.areas, area.codigo), Sugerida(op) == area.codigo && op.areas.length == 0)"
                                                            :disabled="soloLectura || op.cerrada || EstadoAreaOp(op, op.areas, area.codigo) == 'finalizada'"
                                                            @click="AlternarAreaBorrador(op, area.codigo)">@{{ area.abreviatura }}</button>
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                                <div v-if="op.areas.includes('ENSAMBLE')" class="d-flex align-items-center gap-2">
                                                    <select v-select2="{ ancho: '95px' }" class="form-select form-select-sm" :value="op.lineaProgramada" :disabled="soloLectura || op.cerrada" @change="AsignarLineaBorrador(op, $event.target.value)">
                                                        <option v-for="opcion in opcionesLinea" :key="opcion.id" :value="opcion.id">@{{ opcion.texto }}</option>
                                                    </select>
                                                    <span v-if="op.lineaOriginal && op.lineaOriginal != op.lineaProgramada" class="text-warning fs-12 text-nowrap">antes @{{ DescripcionLinea(op.lineaOriginal) }}</span>
                                                </div>
                                                <span v-else class="text-muted fs-12">Solo con Ensamble</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Impacto en la capacidad -->
                            <div v-if="impactoRadicado.length > 0" class="mt-3">
                                <h6 class="mb-2">Impacto en la capacidad de la semana</h6>
                                <div class="row g-2">
                                    <div v-for="item in impactoRadicado" :key="item.clave" class="col-md-6">
                                        <div class="border rounded p-2" :class="{ 'border-danger': item.medidor.nivel == 'excede' }">
                                            <div class="d-flex justify-content-between fs-13">
                                                <span class="fw-medium">@{{ item.nombre }}</span>
                                                <span class="text-muted">antes @{{ FormatoNumero(item.antes) }} → <b class="text-body">@{{ FormatoNumero(item.medidor.carga) }}</b> / @{{ FormatoNumero(item.medidor.capacidad) }} m²</span>
                                            </div>
                                            <div class="progress progress-sm mt-2">
                                                <div class="progress-bar bg-opacity-50" :class="'bg-' + ClaseNivel(item.medidor.nivel)" :style="{ width: item.medidor.anchoEnCurso + '%' }"></div>
                                                <div class="progress-bar" :class="'bg-' + ClaseNivel(item.medidor.nivel)" :style="{ width: item.medidor.anchoProgramado + '%' }"></div>
                                            </div>
                                            <div class="fs-12 mt-1" :class="'text-' + ClaseNivel(item.medidor.nivel)">@{{ item.medidor.texto }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <span class="text-muted fs-13 me-auto">
                                @{{ borradorRadicado.ops.filter((op) => op.areas.length > 0).length }} de @{{ borradorRadicado.ops.length }} OP programadas
                            </span>
                            <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">@{{ soloLectura ? 'Cerrar' : 'Cancelar' }}</button>
                            <button v-if="!soloLectura" type="button" class="btn btn-success btn-sm" @click="AplicarRadicado()">Aplicar cambios</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- fin modal -->
        </div>
    </div>
@stop

@section('css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        /* Select2 del tamaño de form-select-sm (el layout fija los Select2 en 37.5px) */
        .select2-container.select2-programacion .select2-selection--single {
            height: 31px !important;
            border-radius: 0.2rem;
        }

        .select2-container.select2-programacion .select2-selection--single .select2-selection__rendered {
            line-height: 29px;
            font-size: 0.7875rem;
            padding-left: 0.5rem;
        }

        .select2-container.select2-programacion .select2-selection--single .select2-selection__arrow {
            height: 29px;
        }

        /* Ordenar por: ancho fijo para que se lean completas todas las opciones de las dos pestañas */
        #sel_orden + .select2-container {
            width: 280px !important;
        }

        .select2-programacion-opciones .select2-results__option {
            font-size: 0.7875rem;
            padding: 4px 8px;
        }

        /* El contenedor hace el scroll para que el encabezado quede fijo arriba */
        .tabla-encabezado-fijo {
            overflow-y: auto;
        }

        .tabla-encabezado-fijo thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background-color: var(--vz-light);
            box-shadow: inset 0 -1px 0 var(--vz-border-color);
        }

        .tabla-programacion {
            max-height: 65vh;
        }

        /* Relleno lateral más corto en las celdas internas para que las columnas quepan sin scroll
           horizontal en pantallas de portátil (Velzon usa .6rem); los bordes conservan su margen */
        .tabla-programacion .table > :not(caption) > * > * {
            padding-left: 0.4rem;
            padding-right: 0.4rem;
        }

        .tabla-programacion .table > :not(caption) > * > *:first-child {
            padding-left: 0.75rem;
        }

        .tabla-programacion .table > :not(caption) > * > *:last-child {
            padding-right: 0.75rem;
        }

        /* Con las tarjetas lado a lado, el listado toma la altura de la columna de Capacidad de la semana
           y la tabla llena ese espacio con su propio scroll; así no queda espacio perdido debajo */
        @media (min-width: 1200px) {
            .columna-listado {
                display: flex;
                flex-direction: column;
            }

            .columna-listado > .card-listado {
                flex: 1 1 auto;
                display: flex;
                flex-direction: column;
            }

            .card-listado > .cuerpo-listado {
                flex: 1 1 auto;
                position: relative;
                min-height: 420px;
                padding: 0;
            }

            .card-listado .tabla-programacion {
                position: absolute;
                inset: 0;
                margin: 0;
                max-height: none;
            }
        }

        .table tr.alert-border-left > td {
            background-color: transparent;
        }

        /* Anchos máximos para que la tabla no necesite scroll horizontal */
        .texto-obra {
            max-width: 150px;
        }

        .texto-sistema {
            max-width: 120px;
        }

        .actividades-radicado {
            max-width: 190px;
        }

        .selector-orden {
            width: 280px;
        }

        .selector-linea {
            width: 95px;
        }

        /* Botones de área: mismo ancho para que las columnas queden alineadas */
        .boton-area {
            min-width: 28px;
            padding-left: 4px;
            padding-right: 4px;
            font-weight: 500;
        }

        /* OP que viene de la semana anterior: etiqueta neutra en gris */
        .badge-arrastre {
            background-color: #f3f6f9;
            border: 1px solid #ced4da;
            color: #495057;
            font-weight: 500;
        }

        /* Sin marcar: blanco con borde gris.
           Con las variables de Bootstrap para que hover, foco y clic conserven el fondo */
        .boton-area-libre {
            --vz-btn-color: #5d6276;
            --vz-btn-bg: #ffffff;
            --vz-btn-border-color: #ced4da;
            --vz-btn-hover-color: #405189;
            --vz-btn-hover-bg: #f3f6f9;
            --vz-btn-hover-border-color: #ced4da;
            --vz-btn-active-color: #405189;
            --vz-btn-active-bg: #f3f6f9;
            --vz-btn-active-border-color: #ced4da;
            --vz-btn-disabled-color: #5d6276;
            --vz-btn-disabled-bg: #ffffff;
            --vz-btn-disabled-border-color: #ced4da;
        }

        /* Por radicado, marcada solo en algunas OP: ámbar suave con borde warning,
           distinto del azul de "programada" y del celeste de "sugerida" */
        .boton-area-parcial {
            --vz-btn-color: #8a5a00;
            --vz-btn-bg: #fef4e4;
            --vz-btn-border-color: var(--vz-warning);
            --vz-btn-hover-color: #8a5a00;
            --vz-btn-hover-bg: #fde8c4;
            --vz-btn-hover-border-color: var(--vz-warning);
            --vz-btn-active-color: #8a5a00;
            --vz-btn-active-bg: #fde8c4;
            --vz-btn-active-border-color: var(--vz-warning);
            --vz-btn-disabled-color: #8a5a00;
            --vz-btn-disabled-bg: #fef4e4;
            --vz-btn-disabled-border-color: var(--vz-warning);
        }

        /* Área que la OP ya finalizó: deshabilitada, mismo fondo gris y letra muy tenue */
        .boton-area-finalizada,
        .boton-area-finalizada:disabled {
            color: #b8bcc6 !important;
            background-color: var(--vz-light);
            border-color: var(--vz-light);
            opacity: 1;
        }

        .boton-area-sugerida {
            border-style: dashed;
        }

        .panel-capacidad {
            position: sticky;
            top: 90px;
        }

        .area-capacidad {
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid var(--vz-border-color);
            border-radius: 6px;
        }

        .area-capacidad.area-excede {
            border-color: var(--vz-danger);
            background-color: rgba(var(--vz-danger-rgb), 0.05);
        }

        .leyenda {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 2px;
            vertical-align: middle;
        }
    </style>
@stop

@section('js')
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    {{-- librerias externas --}}
    <script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ==" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="/js/global.js"></script>
    <script src="/js/programacion_semanal/programacion_semanal.js"></script>
@stop
