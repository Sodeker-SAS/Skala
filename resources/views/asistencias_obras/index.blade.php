@extends('layouts.velzon.master')
@section('title', 'Asistencia Obras')
@section('content_header')
    Asistencia Obras
@stop

@section('content')
    <div id="app">
        <div id="asistencia_obras">
            <div class="card mb-1">
                <div class="row py-2 g-2 align-items-center">
                    <div class="col-8 ps-4">
                        <div class="d-flex align-items-center gap-2">
                            <span class="avatar-title bg-soft-info text-info rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                                <i class="ri-calendar-2-line fs-5"></i>
                            </span>
                            <div class="d-flex flex-column">
                                <small class="text-muted fw-semibold mb-0">FECHA FILTRADA</small>
                                <span class="text-dark fw-semibold text-uppercase" v-text="fechaFiltroMostrada"></span>
                            </div>
                        </div>
                    </div>

                    <div class="col-4 d-flex justify-content-end align-items-center pe-4">
                        {{-- <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                            <label for="customSwitchsizelg" class="label-control">Estado</label>
                            <div dir="ltr" class="form-check form-switch form-switch-success form-switch-md flex-grow-2">
                                <input id="chk_estado" type="checkbox" checked="checked" class="form-check-input accionEquipos">
                            </div>
                        </div> --}}
                            <button type="button"
                                class="btn btn-soft-primary btn-sm d-inline-flex align-items-center gap-1 px-3 py-2 rounded-pill border border-primary-subtle shadow-sm me-1"
                                data-bs-toggle="tooltip" data-bs-placement="top" title="Mostrar Filtros"
                                @click="MostrarFiltros()">
                                <i class="ri-filter-3-line fs-17"></i><span class="fw-medium">Filtros</span>
                            </button>
                            <button type="button"
                                class="btn btn-soft-info btn-sm d-inline-flex align-items-center gap-1 px-3 py-2 rounded-pill border border-info-subtle shadow-sm me-1"
                                data-bs-toggle="tooltip" data-bs-placement="top" title="Importar Biométrico"
                                @click="AbrirModalImportarExcelAsistenciasObras()">
                                <i class="ri-upload-2-line fs-17"></i><span class="fw-medium">Importar Biométrico</span>
                            </button>
                            <!-- <button type="button" class="btn btn-sm btn-soft-success me-2" @click="ObtenerDatosAsistenciasObras()"><i class="ri ri-file-excel-2-line"></i>&nbsp;Exportar</button> -->
                            <button type="button"
                                class="btn btn-soft-success btn-sm d-inline-flex align-items-center gap-1 px-3 py-2 rounded-pill border border-success-subtle shadow-sm"
                                data-bs-toggle="tooltip" data-bs-placement="top" title="Exportar Datos"
                                @click="ObtenerDatosAsistenciasObrasAgrupadas()">
                                <i class="ri-file-excel-2-line fs-17"></i><span class="fw-medium">Exportar</span>
                            </button>
                    </div>
                </div>
            </div>
            <div v-show="mostrarFiltro == true" class="card mb-1 p-3" id="filtros">
                <div class="row">

                    <div class="col">
                        <label class="label-control">Obra</label>
                        <select id="sel_obras" class="form-control selectAsistenciasObras" style="width: 100%;" multiple="multiple">
                            <option :value="item.id" v-for="item in obras" v-text="item.nombre"></option>
                        </select>
                    </div>

                    <div class="col">
                        <label class="label-control">Empleado</label>
                        <select id="sel_nombre" class="form-control selectAsistenciasObras" style="width: 100%;" multiple="multiple">
                            <option :value="item.id" v-for="item in personal" v-text="item.nombre"></option>
                        </select>
                    </div>

                    <div class="col">
                        <label class="form-label">Fecha Ingreso</label>
                        <div class="input-group">
                            <input type="text" id="rango_fechas" class="form-control flatpickr-input active text-uppercase" data-provider="flatpickr" data-range-date="true" data-date-format="d M, Y" data-deafult-date="" readonly="readonly" placeholder="Seleccione Fecha" v-model="registroFiltro.fechas">
                            <span class="input-group-text" @click="LimpiarRangoFechas()" style="cursor: pointer;">
                            <i class="ri-calendar-event-line"></i>
                            </span>
                        </div>
                    </div>

                    {{-- <div class="col-1">
                        <label class="form-label">Hora Ingreso</label>
                        <div class="input-group">
                            <input type="text" id="hora_ingreso" class="form-control flatpickr-input active text-uppercase"
                                data-provider="flatpickr" readonly="readonly" placeholder="Hora Ingreso"
                                v-model="registroFiltro.horaIngreso">
                            <span class="input-group-text" @click="LimpiarHoraIngreso()" style="cursor: pointer;">
                                <i class="ri-alarm-line"></i>
                            </span>
                        </div>
                    </div>

                    {{-- HORA --}}
                    {{-- <div class="col">
                        <label class="form-label">Horas</label>
                        <div class="input-group">
                            <!-- Input para la Hora de Ingreso -->
                            <input type="text" id="hora_ingreso"
                                class="form-control flatpickr-input text-uppercase text-center"
                                placeholder="Hora Ingreso" readonly v-model="registroFiltro.horaIngreso"
                                style="border-right: 0;">
                            <!-- Guion entre los inputs con fondo blanco -->
                            <span class="input-group-text bg-white" style="border-left: 0; border-right: 0;">-</span>
                            <!-- Input para la Hora de Salida -->
                            <input type="text" id="hora_salida"
                                class="form-control flatpickr-input text-uppercase text-center"
                                placeholder="Hora Salida" readonly v-model="registroFiltro.horaSalida"
                                style="border-left: 0;">
                            <!-- Botón para limpiar ambos inputs -->
                            <span class="input-group-text" @click="LimpiarHoras()" style="cursor: pointer;">
                                <i class="ri-alarm-line"></i>
                            </span>
                        </div>
                    </div> --}}

                    {{-- <div class="col">
                        <label class="label-control">Identificación</label>
                        <select id="sel_articulo" class="form-control selectAsistenciasObras" style="width: 100%;" multiple="multiple">
                            <option :value="item.id" v-for="item in articulos" v-text="item.nombre"></option>
                        </select>
                    </div> --}}
                    <div class="col">
                        <label class="label-control">Tipo Persona</label>
                        <div class="d-flex">
                            <select id="sel_tipo" class="form-control selectAsistenciasObras">
                                <option value="2">Todos</option>
                                <option value="0">Empleado</option>
                                <option value="1">Contratista</option>
                                <option value="2">Temporal</option>
                            </select>
                            <button type="button" class="btn btn-primary mx-3" @click="Filtrar()">
                                <i class="ri-search-line me-1 align-bottom"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div style="padding: 1%;" id="vista_asistencia_obras">
                    <div id="table_asistencia_obras" class="table-responsive">
                        <table id="tabla_asistencia_obras" class="table table-hover table-sm nowrap dataTable mb-0 table-striped" style="border-collapse: collapse; border-spacing: 0px; width: 100%;">
                            <thead class = "text-muted bg-light">
                                <tr>
                                    <th scope="col">Cod. Obra</th>
                                    <th scope="col">Obra</th>
                                    <th scope="col">Tipo Persona</th>
                                    <th scope="col">Persona</th>
                                    <th scope="col">Fecha Ingreso</th>
                                    <th scope="col">Fecha Salida</th>
                                    <th scope="col">Hora Ingreso</th>
                                    <th scope="col">Hora Salida</th>
                                    <th scope="col">Tipo</th>
                                    {{-- <th scope="col">Identificación</th> --}}
                                    <!-- <th scope="col">Acciones</th> -->
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="item in asistencia_obras">
                                    <td class="text-uppercase" ><strong class="text-info" v-text="item.codigo_obra"></strong></td>
                                    <td class="text-uppercase" v-text="item.nombre_obra" ></td>
                                    <td>
                                        <span v-if="item.tipo_persona == 0" class="badge bg-soft-success text-success">Empleado</span>
                                        <span v-else-if="item.tipo_persona == 1" class="badge bg-soft-warning text-warning">Contratista</span>
                                        <span v-else-if="item.tipo_persona == 2" class="badge bg-soft-dark text-dark">Temporal</span>
                                        <span v-else></span>
                                    </td>
                                    <td class="text-uppercase" v-text="item.nombre_personal" ></td>
                                    <td class="text-uppercase" v-text="FormatoFecha(item.fecha_ingreso)"></td>
                                    <td class="text-uppercase" v-text="item.fecha_salida == '0000-00-00' ? 'SIN DEFINIR' : FormatoFecha(item.fecha_salida)"></td>
                                    <td class="text-uppercase" v-text="item.hora_ingreso"></td>
                                    <td class="text-uppercase" v-text="item.hora_salida == '00:00:00' ? 'SIN DEFINIR' : item.hora_salida"></td>
                                    <td>
                                        <span v-if="item.tipo == 2" class="badge bg-soft-danger text-danger">Ausentismo</span>
                                        <span v-else class="badge bg-soft-info text-info">Ingreso</span>
                                    </td>
                                    {{-- <td class="text-uppercase" v-text="item.identificacion" ></td> --}}
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>

        <div class="modal fade" id="modal_importar_excel_asistencias_obras" tabindex="-1" role="dialog" aria-labelledby="modal_importar_excel_asistencias_obras" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header pb-3 bg-light">
                        <h5 class="modal-title">Importar asistencias biométrico</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted small mb-2">El archivo debe incluir las columnas: <strong>identificación</strong>, <strong>nombre</strong>, <strong>fecha</strong>, <strong>Hora entrada</strong> y <strong>Hora salida</strong>.</p>
                        <input type="file" id="file_asistencias_obras_excel" name="file_asistencias_obras_excel" class="form-control" accept=".xls,.xlsx" />
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-success btn-sm" @click="ImportarExcelAsistenciasObras()">Subir</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal_personas_no_encontradas_asistencias_obras" tabindex="-1" role="dialog" aria-labelledby="modal_personas_no_encontradas_asistencias_obras" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header pb-3 bg-light">
                        <h5 class="modal-title">Personas no encontradas en el sistema</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-3 text-muted">
                            No se pudo registrar la asistencia de estas personas porque no existen en el sistema.
                            Debe crearlas primero y volver a importar el archivo Excel para registrar su asistencia.
                        </p>

                        <div class="table-responsive">
                            <table class="table table-sm table-striped align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Identificación</th>
                                        <th scope="col">Nombre</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(item, index) in personasNoImportadasAsistenciasObras" :key="'persona_no_encontrada_' + index">
                                        <td v-text="index + 1"></td>
                                        <td class="text-uppercase" v-text="item.identificacion || 'SIN IDENTIFICACIÓN'"></td>
                                        <td class="text-uppercase" v-text="item.nombre || 'SIN NOMBRE'"></td>
                                    </tr>
                                    <tr v-if="!personasNoImportadasAsistenciasObras.length">
                                        <td colspan="3" class="text-center text-muted">No hay personas pendientes por mostrar.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary btn-sm" data-bs-dismiss="modal">Entendido</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
@section('css')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
@stop
@section('js')
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
{{-- librerias externas --}}
    <script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ==" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cleave.js/1.0.2/cleave.min.js" integrity="sha512-SvgzybymTn9KvnNGu0HxXiGoNeOi0TTK7viiG0EGn2Qbeu/NFi3JdWrJs2JHiGA1Lph+dxiDv5F9gDlcgBzjfA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js"></script>

    <script src="/js/global.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/asistencias_obras/tools.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/asistencias_obras/asistencias_obras.js?v={{ config('app.app_version') }}"></script>
@stop