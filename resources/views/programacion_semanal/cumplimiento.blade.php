@extends('layouts.velzon.master')
@section('title', 'Cumplimiento programación')
@section('content_header')
    Cumplimiento de la programación
@stop

@section('content')
    <div id="app">
        <div id="pagina_principal">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-xl-flex align-items-center justify-content-between gap-3">
                        <div>
                            <h4 class="mb-1">Cumplimiento de la programación</h4>
                            <p class="text-muted mb-0">Compara lo programado en la semana con el avance real de las órdenes de producción.</p>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-wrap mt-3 mt-xl-0">
                            <!-- Navegación de semanas -->
                            <div class="btn-group" role="group" aria-label="Semana">
                                <button type="button" class="btn btn-soft-primary btn-sm d-inline-flex align-items-center" data-bs-toggle="tooltip" data-bs-placement="top" title="Semana anterior" @click="IrSemana(-1)"><i class="ri-arrow-left-s-line fs-16 lh-1"></i></button>
                                <span class="btn btn-soft-primary btn-sm pe-none fw-medium d-inline-flex align-items-center">Semana @{{ semana.rango }}</span>
                                <button type="button" class="btn btn-soft-primary btn-sm d-inline-flex align-items-center" data-bs-toggle="tooltip" data-bs-placement="top" title="Semana siguiente" :disabled="desplazamiento >= 0" @click="IrSemana(1)"><i class="ri-arrow-right-s-line fs-16 lh-1"></i></button>
                            </div>
                            <!-- El tooltip va en el span porque un botón deshabilitado no lo muestra -->
                            <span class="d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top" :title="puedeExportar ? 'Descargar la programación y su cumplimiento en Excel' : 'No hay programación registrada para exportar en esta semana'">
                                <button type="button" class="btn btn-soft-success btn-sm" :disabled="!puedeExportar" @click="Exportar()"><i class="ri-file-excel-2-line align-bottom"></i>&nbsp;Exportar Excel</button>
                            </span>
                            <a href="programar-produccion" class="btn btn-primary btn-sm"><i class="ri-calendar-check-line align-bottom"></i>&nbsp;Ir a la programación</a>
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="cargandoSemana" class="card">
                <div class="card-body text-center text-muted py-5">Cargando cumplimiento...</div>
            </div>

            <!-- Semana sin programación -->
            <div v-else-if="!hayDatos" class="card">
                <div class="card-body text-center py-5">
                    <div class="avatar-md mx-auto mb-3">
                        <div class="avatar-title bg-light text-muted rounded-circle fs-24">
                            <i class="ri-calendar-line"></i>
                        </div>
                    </div>
                    <h5>No hay programación registrada</h5>
                    <p class="text-muted mb-0">La semana @{{ semana.rango }} no tiene programación para evaluar.</p>
                </div>
            </div>

            <template v-else>
                <div v-if="enCurso" class="alert alert-success alert-border-left d-flex align-items-center gap-2" role="alert">
                    <i class="ri-time-line fs-16"></i>
                    <span>La semana @{{ semana.rango }} está en curso: los resultados se actualizan a medida que avanzan las OP.</span>
                </div>
                <div v-else-if="cortePendiente" class="alert alert-warning alert-border-left d-flex align-items-center gap-2" role="alert">
                    <i class="ri-error-warning-line fs-16"></i>
                    <span>La semana @{{ semana.rango }} aún no tiene corte: los resultados usan la actividad de hoy de cada OP, no la del cierre del domingo.</span>
                </div>

                <!-- Indicadores -->
                <div class="row">
                    <!-- Cumplimiento en m²: medidor -->
                    <div class="col-xl-3 col-md-6 d-flex">
                        <div class="card card-animate w-100">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex align-items-center">
                                    <p class="text-uppercase fw-medium text-muted mb-0 flex-grow-1">Cumplimiento (m²)</p>
                                </div>
                                <div class="d-flex align-items-center gap-3 mt-3">
                                    <svg class="flex-shrink-0" width="120" height="68" viewBox="0 0 160 90" role="img" :aria-label="'Cumplimiento ' + FormatoNumero(resumen.pct) + ' %'">
                                        <path d="M10 80 A70 70 0 0 1 150 80" fill="none" stroke="var(--vz-border-color)" stroke-width="14" stroke-linecap="round" pathLength="100"></path>
                                        <path v-if="resumen.pct > 0" d="M10 80 A70 70 0 0 1 150 80" fill="none" stroke="var(--vz-primary)" stroke-width="14" stroke-linecap="round" pathLength="100" :stroke-dasharray="Math.min(resumen.pct, 100) + ' 100'"></path>
                                    </svg>
                                    <div>
                                        <h4 class="fs-22 fw-semibold ff-secondary mb-0 text-primary">@{{ FormatoNumero(resumen.pct) }} %</h4>
                                    </div>
                                </div>
                                <p class="text-muted fs-13 mb-0 mt-auto pt-2">@{{ FormatoNumero(resumen.cumplido) }} de @{{ FormatoNumero(resumen.programado) }} m² programados</p>
                            </div>
                        </div>
                    </div>

                    <!-- Resultado de las OP: una tarjeta por estado -->
                    <div v-for="item in resultadosOp" :key="item.clave" class="col-xl-3 col-md-6 d-flex">
                        <div class="card card-animate w-100">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex align-items-center">
                                    <p class="text-uppercase fw-medium text-muted mb-0 flex-grow-1">@{{ item.titulo }}</p>
                                    <span class="avatar-xs flex-shrink-0">
                                        <span class="avatar-title rounded fs-16" :class="item.claseIcono"><i :class="item.icono"></i></span>
                                    </span>
                                </div>
                                <div class="d-flex align-items-baseline flex-wrap gap-2 mt-2">
                                    <h4 class="fs-22 fw-semibold ff-secondary mb-0">@{{ item.cantidad }} <small class="text-muted fs-13 fw-normal">OP</small></h4>
                                    <span v-if="item.pct !== null" class="fs-12 text-muted">@{{ item.pct }} % de las @{{ ops.length }} OP</span>
                                </div>
                                <p class="text-muted fs-13 mb-0 mt-auto pt-3">@{{ FormatoNumero(item.m2) }} m² · @{{ item.detalle }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cumplimiento por área -->
                <div class="card">
                    <div class="card-header border-bottom-dashed d-flex align-items-center flex-wrap gap-2">
                        <h5 class="card-title mb-0 flex-grow-1">Cumplimiento por área</h5>
                        <span class="text-muted fs-13">cumplido / programado (m²)</span>
                    </div>
                    <div class="card-body">
                        <div v-for="area in cumplimientoAreas" :key="area.codigo" class="mb-3">
                            <div class="row align-items-center g-2">
                                <div class="col-12 col-md-2 fw-medium"><i :class="area.icono" class="text-muted me-1"></i>@{{ area.nombre }}</div>
                                <div class="col-8 col-md-7">
                                    <div class="progress progress-sm">
                                        <div class="progress-bar bg-primary" :style="{ width: Math.min(area.pct, 100) + '%' }"></div>
                                    </div>
                                </div>
                                <template v-if="area.programado > 0">
                                    <div class="col-3 col-md-2 text-end fs-13 text-muted">@{{ FormatoNumero(area.cumplido) }} / @{{ FormatoNumero(area.programado) }}</div>
                                    <div class="col-1 text-end fw-semibold fs-13 text-primary">@{{ area.pct }} %</div>
                                </template>
                                <div v-else class="col-4 col-md-3 text-end fs-13 text-muted">Sin programación</div>
                            </div>
                            <!-- Líneas de ensamble -->
                            <div v-if="area.lineas.length > 0" class="row g-2 mt-2">
                                <div class="col-12 col-md-10 offset-md-2">
                                    <div class="row g-2">
                                        <div v-for="linea in area.lineas" :key="linea.descripcion" class="col-6 col-sm-4 col-lg-3 col-xxl-2">
                                            <div class="tarjeta-linea h-100">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="fw-semibold fs-13">@{{ linea.descripcion }}</span>
                                                    <span class="fw-semibold fs-13 text-primary">@{{ linea.pct }} %</span>
                                                </div>
                                                <div class="fs-12 text-muted mt-1">@{{ FormatoNumero(linea.cumplido) }} / @{{ FormatoNumero(linea.programado) }} m²</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-if="cargando" class="text-center text-muted py-3">Cargando áreas...</div>
                    </div>
                </div>

                <!-- Detalle programación -->
                <div class="card">
                    <div class="card-header border-bottom-dashed">
                        <div class="d-flex align-items-center flex-wrap gap-2">
                            <h5 class="card-title mb-0 me-2">Detalle programación</h5>
                            <div class="btn-group me-2" role="group" aria-label="Agrupar por">
                                <button type="button" class="btn btn-sm" :class="agrupacion == 'op' ? 'btn-primary' : 'btn-outline-primary'" @click="agrupacion = 'op'">Por OP</button>
                                <button type="button" class="btn btn-sm" :class="agrupacion == 'radicado' ? 'btn-primary' : 'btn-outline-primary'" @click="agrupacion = 'radicado'">Por radicado</button>
                            </div>
                            <div class="search-box flex-grow-1" style="min-width: 220px">
                                <input type="text" class="form-control form-control-sm search" placeholder="Buscar OP, radicado, obra o área" aria-label="Buscar en el detalle" v-model="busqueda">
                                <i class="ri-search-line search-icon"></i>
                            </div>
                            <div class="d-flex gap-1 flex-wrap">
                                <button type="button" class="btn btn-sm rounded-pill" :class="filtro == 'no' ? 'btn-dark' : 'btn-light'" @click="filtro = 'no'">No cumplidas <span class="badge bg-white text-dark ms-1">@{{ conteos.no }}</span></button>
                                <button type="button" class="btn btn-sm rounded-pill" :class="filtro == 'cumplidas' ? 'btn-dark' : 'btn-light'" @click="filtro = 'cumplidas'">Cumplidas <span class="badge bg-white text-dark ms-1">@{{ conteos.cumplidas }}</span></button>
                                <button type="button" class="btn btn-sm rounded-pill" :class="filtro == 'todas' ? 'btn-dark' : 'btn-light'" @click="filtro = 'todas'">Todas <span class="badge bg-white text-dark ms-1">@{{ conteos.todas }}</span></button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive table-card tabla-encabezado-fijo tabla-detalle" @scroll="CrecerTabla($event)">

                            <!-- Por OP -->
                            <table v-if="agrupacion == 'op'" class="table table-nowrap align-middle mb-0">
                                <thead class="table-light text-muted">
                                    <tr>
                                        <th>Estado</th>
                                        <th>N. OP</th>
                                        <th>Radicado</th>
                                        <th>Programada en</th>
                                        <th>@{{ enCurso || cortePendiente ? 'Actividad actual' : 'Actividad al cierre' }}</th>
                                        <th class="text-end">m²</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="op in filasOpVisibles" :key="op.id">
                                        <td class="text-nowrap"><span class="badge" :class="ClaseEstado(op.estado)">@{{ EtiquetaEstado(op.estado) }}</span><span v-if="op.novedades > 0" class="badge bg-soft-warning text-warning ms-1" data-bs-toggle="tooltip" data-bs-placement="top" :title="TituloNovedades(op)">Con novedad</span></td>
                                        <td class="fw-medium">@{{ op.op }}</td>
                                        <td>
                                            <div class="texto-obra">
                                                <h5 class="fs-13 text-truncate mb-0 text-info">@{{ op.rad }}</h5>
                                                <p class="fs-12 text-muted text-truncate mb-0 text-uppercase" :title="op.obra">@{{ op.obra }}</p>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-wrap gap-2">
                                                <span v-for="area in op.areas" :key="area.area" class="fs-13 text-nowrap" data-bs-toggle="tooltip" data-bs-placement="top" :title="EtiquetaEstado(area.resultado)">
                                                    <i :class="IconoResultado(area.resultado)" class="align-middle"></i>
                                                    @{{ NombreArea(area.area) }}<span v-if="area.linea" class="text-muted"> · @{{ area.linea }}</span>
                                                </span>
                                            </div>
                                        </td>
                                        <td><p class="text-muted text-truncate fs-12 mb-0 text-uppercase">@{{ TextoActividad(op) }}</p></td>
                                        <td class="text-end">@{{ FormatoNumero(op.m2) }}</td>
                                    </tr>
                                    <tr v-if="filasSinPintar > 0">
                                        <td colspan="6" class="text-center text-muted fs-13 py-3">Desplácese para ver más · faltan @{{ filasSinPintar }} OP</td>
                                    </tr>
                                    <tr v-if="filasOp.length == 0">
                                        <td colspan="6" class="text-center text-muted py-4">Sin resultados encontrados</td>
                                    </tr>
                                </tbody>
                            </table>

                            <!-- Por radicado -->
                            <table v-else class="table table-nowrap align-middle mb-0">
                                <thead class="table-light text-muted">
                                    <tr>
                                        <th>Estado</th>
                                        <th>Radicado</th>
                                        <th class="text-center">OP</th>
                                        <th style="width: 200px">OP cumplidas</th>
                                        <th class="text-end">m² programados</th>
                                        <th class="text-end">m² cumplidos</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="radicado in filasRadicadoVisibles" :key="radicado.rad">
                                        <td class="text-nowrap"><span class="badge" :class="ClaseEstado(radicado.estado)">@{{ EtiquetaEstado(radicado.estado) }}</span><span v-if="radicado.novedades > 0" class="badge bg-soft-warning text-warning ms-1" data-bs-toggle="tooltip" data-bs-placement="top" :title="TituloNovedades(radicado)">Con novedad</span></td>
                                        <td>
                                            <div class="texto-obra">
                                                <h5 class="fs-13 text-truncate mb-0 text-info">@{{ radicado.rad }}</h5>
                                                <p class="fs-12 text-muted text-truncate mb-0 text-uppercase" :title="radicado.obra">@{{ radicado.obra }}</p>
                                            </div>
                                        </td>
                                        <td class="text-center">@{{ radicado.ops.length }}</td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="progress progress-sm flex-grow-1">
                                                    <div class="progress-bar" :class="radicado.cumplidas == radicado.ops.length ? 'bg-primary' : 'bg-warning'" :style="{ width: radicado.pctOps + '%' }"></div>
                                                </div>
                                                <span class="fs-13 text-muted text-nowrap">@{{ radicado.cumplidas }} de @{{ radicado.ops.length }}</span>
                                            </div>
                                        </td>
                                        <td class="text-end">@{{ FormatoNumero(radicado.programado) }}</td>
                                        <td class="text-end">@{{ FormatoNumero(radicado.cumplido) }}</td>
                                        <td class="text-end">
                                            <button type="button" class="btn btn-sm btn-soft-primary" data-bs-toggle="tooltip" data-bs-placement="top" title="Ver el detalle por OP" @click="VerRadicado(radicado)">OP <i class="ri-arrow-right-s-line align-middle"></i></button>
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
                    <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2 text-muted fs-13">
                        <span>Las OP que no cumplen pasan como <b class="text-body">arrastre</b> a la programación de la semana siguiente.</span>
                        <a href="programar-produccion" class="link-primary fw-medium">Ir a la programación <i class="ri-arrow-right-line align-middle"></i></a>
                    </div>
                </div>
            </template>

            <!-- modal detalle de radicado -->
            <div class="modal fade" id="modal_radicado" tabindex="-1" aria-labelledby="modal_radicado_label" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content" v-if="radicadoDetalle">
                        <div class="modal-header bg-light p-3">
                            <div>
                                <div class="fs-12 text-muted">Radicado @{{ radicadoDetalle.rad }} · semana @{{ semana.rango }}</div>
                                <h5 class="modal-title" id="modal_radicado_label">@{{ radicadoDetalle.obra }}</h5>
                                <div class="fs-12 text-muted">@{{ radicadoDetalle.cumplidas }} de @{{ radicadoDetalle.ops.length }} OP cumplidas · @{{ FormatoNumero(radicadoDetalle.cumplido) }} de @{{ FormatoNumero(radicadoDetalle.programado) }} m²</div>
                            </div>
                            <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="table-responsive">
                                <table class="table table-nowrap align-middle mb-0">
                                    <thead class="table-light text-muted">
                                        <tr>
                                            <th>Estado</th>
                                            <th>N. OP</th>
                                            <th>Programada en</th>
                                            <th>@{{ enCurso || cortePendiente ? 'Actividad actual' : 'Actividad al cierre' }}</th>
                                            <th class="text-end">m²</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="op in radicadoDetalle.ops" :key="op.id">
                                            <td class="text-nowrap"><span class="badge" :class="ClaseEstado(op.estado)">@{{ EtiquetaEstado(op.estado) }}</span><span v-if="op.novedades > 0" class="badge bg-soft-warning text-warning ms-1" data-bs-toggle="tooltip" data-bs-placement="top" :title="TituloNovedades(op)">Con novedad</span></td>
                                            <td class="fw-medium">@{{ op.op }}</td>
                                            <td>
                                                <div class="d-flex flex-wrap gap-2">
                                                    <span v-for="area in op.areas" :key="area.area" class="fs-13 text-nowrap" data-bs-toggle="tooltip" data-bs-placement="top" :title="EtiquetaEstado(area.resultado)">
                                                        <i :class="IconoResultado(area.resultado)" class="align-middle"></i>
                                                        @{{ NombreArea(area.area) }}<span v-if="area.linea" class="text-muted"> · @{{ area.linea }}</span>
                                                    </span>
                                                </div>
                                            </td>
                                            <td><p class="text-muted text-truncate fs-12 mb-0 text-uppercase">@{{ TextoActividad(op) }}</p></td>
                                            <td class="text-end">@{{ FormatoNumero(op.m2) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- fin modal -->
        </div>
    </div>
@stop

@section('css')
    <style>
        .texto-obra {
            max-width: 220px;
        }

        /* Detalle con scroll interno y encabezado fijo */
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

        .tabla-detalle {
            max-height: 65vh;
        }

        /* Mini tarjeta por línea de ensamble */
        .tarjeta-linea {
            padding: 10px 12px;
            border: 1px solid var(--vz-border-color);
            border-radius: 6px;
            background-color: var(--vz-light);
        }
    </style>
@stop

@section('js')
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    {{-- librerias externas --}}
    <script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ==" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="/js/global.js"></script>
    <script src="/js/programacion_semanal/cumplimiento.js"></script>
@stop
