@extends('layouts.velzon.master')
@section('title', 'Capacidad instalada')
@section('content_header')
    Capacidad instalada
@stop

@section('content')
    <div id="app">
        <div id="pagina_principal">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="mb-1">Capacidad instalada por área</h4>
                            <p class="text-muted mb-0">Topes semanales en m² de cada área y línea de ensamble que usa la programación de producción.</p>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-wrap mt-2 mt-sm-0">
                            <span v-if="totalCambios > 0" class="badge bg-soft-warning text-warning fs-12">@{{ totalCambios }} @{{ totalCambios == 1 ? 'cambio' : 'cambios' }} sin guardar</span>
                            <button class="btn btn-soft-secondary btn-sm" @click="VerHistorial()"><i class="ri-history-line align-bottom"></i>&nbsp;Historial de cambios</button>
                            <button class="btn btn-success btn-sm" @click="Guardar()" :disabled="guardando"><i class="ri-save-3-line align-bottom"></i>&nbsp;Guardar capacidad</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Áreas de producción -->
                <div class="col-12 col-lg-8">
                    <div class="card">
                        <div class="card-header border-bottom-dashed">
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <h5 class="card-title mb-0 flex-grow-1">Áreas de producción</h5>
                                <span class="text-muted fs-13">Unidad de medida: m² por semana (@{{ diasHabiles }} días hábiles)</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive table-card">
                                <table class="table table-nowrap align-middle mb-0">
                                    <thead class="table-light text-muted">
                                        <tr>
                                            <th>Área</th>
                                            <th style="width: 190px">Capacidad m²/semana</th>
                                            <th style="width: 150px">Alertar desde</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="area in areas" :key="area.codigo" :class="{ 'alert-warning alert-border-left': AreaConCambios(area) }">
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="avatar-xs flex-shrink-0">
                                                        <span class="avatar-title rounded fs-16 bg-soft-info text-info">
                                                            <i :class="area.icono"></i>
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0">@{{ area.nombre }}</h6>
                                                        <span class="text-muted fs-12">@{{ area.descripcion }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="input-group input-group-sm">
                                                    <input v-if="area.codigo == 'ENSAMBLE'" type="text" class="form-control text-end bg-light" :value="FormatoNumero(capacidadEnsamble)" readonly title="Suma de las líneas de ensamble">
                                                    <input v-else type="text" inputmode="decimal" class="form-control text-end" v-miles="{ registro: area, campo: 'capacidad' }" @focus="SeleccionarContenido($event)">
                                                    <span class="input-group-text">m²</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="input-group input-group-sm">
                                                    <input type="text" inputmode="numeric" maxlength="3" class="form-control text-end" :value="area.porcentaje_alerta" @input="AsignarPorcentaje(area, $event)" @focus="SeleccionarContenido($event)">
                                                    <span class="input-group-text">%</span>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Líneas de ensamble -->
                <div class="col-12 col-lg-4">
                    <div class="card">
                        <div class="card-header border-bottom-dashed">
                            <div class="d-flex align-items-center gap-2">
                                <div class="flex-grow-1">
                                    <h5 class="card-title mb-1">Líneas ensamble</h5>
                                    <!-- <span class="text-muted fs-13">La suma define la capacidad de Ensamble</span> -->
                                </div>
                                <div class="flex-shrink-0">
                                    <button class="btn btn-success btn-sm" @click="NuevaLinea()"><i class="ri-add-line align-bottom"></i>&nbsp;Agregar</button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive table-card tabla-encabezado-fijo tabla-lineas">
                                <table class="table table-nowrap table-hover align-middle mb-0">
                                    <thead class="table-light text-muted">
                                        <tr>
                                            <th>Línea</th>
                                            <th style="width: 150px">m²/semana</th>
                                            <th style="width: 90px"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="linea in lineas" :key="linea.llave" :class="ClaseLinea(linea)">
                                            <td>
                                                <input v-if="linea.editando" type="text" class="form-control form-control-sm" placeholder="Ej: L7" :ref="'nombreLinea' + linea.llave" v-model="linea.descripcion" @keyup.enter="ConfirmarLinea(linea)">
                                                <div v-else class="d-flex align-items-center flex-wrap gap-1">
                                                    <h6 class="mb-0 nombre-linea">@{{ linea.descripcion }}</h6>
                                                    <span v-if="linea.eliminada" class="badge bg-soft-danger text-danger">Se eliminará</span>
                                                    <span v-else-if="linea.estado == 0" class="badge bg-soft-danger text-danger">Inactiva</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="input-group input-group-sm">
                                                    <input type="text" inputmode="decimal" class="form-control text-end" v-miles="{ registro: linea, campo: 'capacidad' }" @focus="SeleccionarContenido($event)" :disabled="linea.eliminada || linea.estado == 0">
                                                    <span class="input-group-text">m²</span>
                                                </div>
                                            </td>
                                            <td class="text-end">
                                                <a v-if="linea.editando" class="link-success" data-bs-toggle="tooltip" data-bs-placement="top" title="Confirmar nombre" href="#!" style="margin-inline: 3px" @click="ConfirmarLinea(linea)"><i class="ri-check-line align-middle fs-16"></i></a>
                                                <a v-if="!linea.eliminada && !linea.editando" class="link-primary" data-bs-toggle="tooltip" data-bs-placement="top" title="Editar nombre" href="#!" style="margin-inline: 3px" @click="EditarLinea(linea)"><i class="ri-edit-2-line align-middle fs-16"></i></a>
                                                <!-- En uso: solo se puede inactivar -->
                                                <a v-if="!linea.eliminada && linea.estado == 0" class="link-success" data-bs-toggle="tooltip" data-bs-placement="top" title="Activar" href="#!" style="margin-inline: 3px" @click="CambiarEstadoLinea(linea, 1)"><i class="ri-checkbox-circle-line align-middle fs-16"></i></a>
                                                <a v-if="linea.en_uso && linea.estado == 1" class="link-danger" data-bs-toggle="tooltip" data-bs-placement="top" title="Inactivar (la línea está en uso)" href="#!" style="margin-inline: 3px" @click="CambiarEstadoLinea(linea, 0)"><i class="ri-forbid-line align-middle fs-16"></i></a>
                                                <template v-if="!linea.en_uso">
                                                    <a v-if="linea.eliminada" class="link-secondary" data-bs-toggle="tooltip" data-bs-placement="top" title="Restaurar" href="#!" style="margin-inline: 3px" @click="RestaurarLinea(linea)"><i class="ri-arrow-go-back-line align-middle fs-16"></i></a>
                                                    <a v-else class="link-danger" data-bs-toggle="tooltip" data-bs-placement="top" title="Eliminar" href="#!" style="margin-inline: 3px" @click="EliminarLinea(linea)"><i class="ri-delete-bin-6-line align-middle fs-16"></i></a>
                                                </template>
                                            </td>
                                        </tr>
                                        <tr v-if="lineas.length == 0">
                                            <td colspan="3" class="text-center text-muted py-4">No hay líneas registradas</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between flex-wrap gap-2 text-muted fs-13">
                            <span>@{{ lineasActivas.length }} líneas</span>
                            <span>Total: <b class="text-body">@{{ FormatoNumero(capacidadEnsamble) }} m²</b></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- modal historial -->
            <div class="modal fade" id="modal_historial" tabindex="-1" aria-labelledby="modal_historial_label" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bg-light p-3">
                            <h5 class="modal-title" id="modal_historial_label">
                                Historial de cambios
                                <span class="badge bg-soft-info text-info fs-12 ms-1 align-middle">@{{ FormatoNumero(totalHistorial) }} @{{ totalHistorial == 1 ? 'cambio' : 'cambios' }}</span>
                            </h5>
                            <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="table-responsive table-card tabla-encabezado-fijo tabla-historial">
                                <table class="table table-nowrap align-middle mb-0">
                                    <thead class="table-light text-muted">
                                        <tr>
                                            <th style="width: 150px">Fecha</th>
                                            <th>Usuario</th>
                                            <th>Elemento</th>
                                            <th>Cambio</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="item in historial" :key="item.id">
                                            <td class="text-muted fs-13">@{{ FormatoFecha(item.created_at) }}</td>
                                            <td>@{{ item.usuario || 'Sin usuario' }}</td>
                                            <td>
                                                <span class="badge bg-soft-info text-info me-1">@{{ item.tipo == 'AREA' ? 'Área' : 'Línea' }}</span>
                                                <b>@{{ item.nombre }}</b>
                                            </td>
                                            <td :class="ClaseCambio(item)">@{{ DescripcionCambio(item) }}</td>
                                        </tr>
                                        <tr v-if="historial.length == 0">
                                            <td colspan="4" class="text-center text-muted py-4">No hay cambios registrados</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <span class="text-muted fs-13 me-auto">Se muestran los últimos 500 cambios</span>
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cerrar</button>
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

        .tabla-lineas {
            max-height: 600px;
        }

        .tabla-historial {
            max-height: 65vh;
        }

        .table tr.alert-border-left > td {
            background-color: transparent;
        }

        .linea-eliminada td {
            opacity: 0.6;
        }

        .linea-inactiva .nombre-linea {
            opacity: 0.6;
        }

        .linea-eliminada .nombre-linea {
            text-decoration: line-through;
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
    <script src="https://cdn.jsdelivr.net/npm/cleave.js@1.6.0/dist/cleave.min.js"></script>

    <script src="/js/global.js"></script>
    <script src="/js/capacidad_instalada/capacidad_instalada.js"></script>
@stop
