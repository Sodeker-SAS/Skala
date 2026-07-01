@extends('layouts.velzon.master')
@section('title', 'Instalación')
@section('content_header')
    Instalación
@stop

@section('content')
    <div id="app">
        <div class="card">
            <div class="card-body">

                <div v-if="response_general_remision">
                    <p><strong>Obra:</strong> @{{ response_general_remision.obra }}</p>
                    <p><strong>Código obra:</strong> @{{ response_general_remision.codigo_obra }}</p>
                    <p><strong>Código remisión:</strong> @{{ response_general_remision.codigo_remision }}</p>
                    <p><strong>Ciudad:</strong> @{{ response_general_remision.ciudad }}</p>
                    <p><strong>Dirección:</strong> @{{ response_general_remision.direccion }}</p>
                    <p><strong>Fecha:</strong> @{{ response_general_remision.fecha }}</p>
                    <p><strong>Transportadora:</strong> @{{ response_general_remision.transportadora }}</p>
                    <p><strong>Conductor:</strong> @{{ response_general_remision.conductor_nombre }} @{{ response_general_remision.conductor_apellido }}</p>
                    <p><strong>Placa vehículo:</strong> @{{ response_general_remision.placa_vehiculo }}</p>
                    <p><strong>Sello seguridad:</strong> @{{ response_general_remision.sello_seguridad }}</p>
                    <p><strong>Observaciones:</strong> @{{ response_general_remision.observaciones }}</p>
                </div>

                <hr>

                <h5>Remisiones por item de contrato</h5>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="item in response_remisiones_por_item_contrato">
                            <td>@{{ item.codigo }}</td>
                            <td>@{{ item.fecha }}</td>
                            <td>@{{ item.estado }}</td>
                        </tr>
                    </tbody>
                </table>

                <hr>

                <h5>Detalle de artículos de la remisión</h5>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>OP</th>
                            <th>Descripción</th>
                            <th>Cant.</th>
                            <th>Cant. Art.</th>
                            <th>Tipo etiqueta</th>
                            <th>Cantidad por tipo</th>
                            <th>Cant. Recibida</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="item in response_detalle_articulos_remision">
                            <td>@{{ item.op }}</td>
                            <td>@{{ item.descripcion }}</td>
                            <td>@{{ item.cantidad_estructuras }}</td>
                            <td>@{{ item.cantidad_articulos }}</td>
                            <td>@{{ item.tipo_etiqueta }}</td>
                            <td>@{{ item.cantidad_por_tipo }}</td>
                            <td>@{{ item.cantidad_recibida }}</td>
                            <td>@{{ item.estado }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card mt-3" v-if="response_detalle_orden_produccion.length">
            <div class="card-body">
                <div class="d-flex align-items-center" v-for="(item, index) in response_detalle_orden_produccion" :key="index">
                    <div class="flex-grow-1 ms-3 col-2">
                        <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">OP</p>
                        <span class="fw-bold">@{{ item.op || 'Sin OP' }}</span>
                    </div>
                    <div class="flex-grow-1 ms-3 col-2">
                        <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Medidas</p>
                        <span>H @{{ item.H || '-' }} X L @{{ item.L || '-' }}</span>
                    </div>
                    <div class="flex-grow-1 ms-3 col-2 text-center">
                        <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Sistema</p>
                        <span>@{{ item.sistema || '-' }}</span>
                    </div>
                    <div class="flex-grow-1 ms-3 col-2">
                        <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Cantidad</p>
                        <span>x@{{ item.cantidad }}</span>
                    </div>
                    <div class="flex-shrink-0 align-self-center col-2">
                        <span class="badge bg-soft-success text-success">Completado</span>
                    </div>
                    <div class="flex-shrink-0 align-self-center col-1">
                        <span class="fw-bold text-success">@{{ item.porcentaje }}%</span>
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

    <script src="/js/global.js"></script>
    <script src="/js/instalacion/instalacion.js"></script>
@stop