@extends('layouts.velzon.master') @section('title', 'Remisiones') @section('content_header') 
Listado Remisiones 
@stop 
@section('content') 
<div id="app" style="padding: 1%;">
    <div class="modal fade" id="exampleModalTransportadora" tabindex="-1" aria-labelledby="exampleModalLabelTransportadora" aria-hidden="true">
        <div class="modal-dialog modal-m">
            <div class="modal-content">
                <div class="modal-header bg-light p-3">
                    <h5 class="modal-title" id="exampleModalLabelTransportadora">Transportadora</h5>
                    <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close" @click="CerrarModal()"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <div class="mb-3">
                            <label class="form-label" for="">Descripción</label>
                            <input type="text" v-model="registroTransportadora.descripcion" class="form-control accion">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" @click="CerrarModalTransportadora()">Cerrar</button>
                    <button type="button" class="btn btn-success btn-sm " @click="CrearTransportadoraDesdeRemision()">Guardar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="exampleModalConductor" tabindex="-1" aria-labelledby="exampleModalLabelConductor" aria-hidden="true">
        <div class="modal-dialog modal-m">
            <div class="modal-content">
                <div class="modal-header bg-light p-3">
                    <h5 class="modal-title" id="exampleModalLabelConductor">Conductor</h5>
                    <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close" @click="CerrarModal()"></button>
                </div>
                <div class="modal-body row">
                    <div class="form-group col-12">
                        <div class="mb-3">
                            <label class="form-label" for="">identificacion</label>
                            <input type="number" v-model="registroConductor.identificacion" class="form-control accion">
                        </div>
                    </div>
                    <div class="form-group col-6">
                        <div class="mb-3">
                            <label class="form-label" for="">Nombre</label>
                            <input type="text" v-model="registroConductor.nombre" class="form-control accion">
                        </div>
                    </div>
                    <div class="form-group col-6">
                        <div class="mb-3">
                            <label class="form-label" for="">Apellido</label>
                            <input type="text" v-model="registroConductor.apellido" class="form-control accion">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" @click="CerrarModalConductor()">Cerrar</button>
                    <button type="button" class="btn btn-success btn-sm" @click="CrearConductorDesdeRemision()">Guardar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="exampleModalVehiculo" tabindex="-1" aria-labelledby="exampleModalLabelVehiculo" aria-hidden="true">
        <div class="modal-dialog modal-m">
            <div class="modal-content">
                <div class="modal-header bg-light p-3">
                    <h5 class="modal-title" id="exampleModalLabelVehiculo">Vehiculo</h5>
                    <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close" @click="CerrarModal()"></button>
                </div>
                <div class="modal-body row">
                    <div class="col-6">
                        <div class="form-group">
                            <label for="">Placa</label>
                            <input type="text" id="txt_placa_cv" v-model="registroVehiculo.descripcion" class="form-control accion" placeholder="Ingrese placa">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label for="" class="form-label">Tipo Vehículo</label>
                            <select name="" id="sel_tipo_vehiculo_cv_" class="form-control accion  select2TipoVehiculo" style="width: 100%;">
                                <option value="0">Seleccione...</option>
                                <option :value="Item.id" v-for="Item in tipos_vehiculos" v-text="Item.descripcion"></option>
                            </select>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label for="">Marca</label>
                            <input type="text" id="txt_marca_cv_" v-model="registroVehiculo.marca" class="form-control accion" placeholder="Ingrese marca">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label for="">Modelo</label>
                            <input type="text" id="txt_modelo_cv_" v-model="registroVehiculo.modelo" class="form-control accion" placeholder="Ingrese modelo">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" @click="CerrarModalVehiculo()">Cerrar</button>
                    <button type="button" class="btn btn-success btn-sm" @click="CrearVehiculoDesdeRemision()">Guardar</button>
                </div>
            </div>
        </div>
    </div>


    <div id="pagina_principal">
        <div class="card">
            <div class="card-header border-bottom-dashed">
                <div class="d-flex align-items-center">
                    <h3 class="card-title mb-0 flex-grow-1">Remisiones</h3>
                    <div class="flex-shrink-0">
                        <div class="d-flex gap-2 flex-wrap">
                            <button class="btn btn-sm btn-success" @click="cambiarVistaCrear()">
                                <i class="fas fa-plus"></i>&nbsp;Nuevo </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body border-bottom-dashed border-bottom">
                <form>
                    <div class="row g-3">
                        <div class="col-9">
                            <div class="search-box">
                                <input type="text" class="form-control search" id="txt_busqueda_datatable" placeholder="Buscar" @keyup="busquedaTable()">
                                <i class="ri-search-line search-icon"></i>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="input-group">
                                <input type="text" id="rango_fechas" class="form-control flatpickr-input active text-uppercase" placeholder="Seleccione Fecha" v-model="fechas">
                                <div class="input-group-text bg-primary border-primary text-white fs-15" style="cursor: pointer;" @click="FiltrarRadicadosPorFecha()">
                                    <i class="mdi mdi-calendar-search"></i>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="col-3">
                            <div class="input-group">
                                <input placeholder="buscar por fecha" type="text" id="text_rango_fechas" data-provider="flatpickr" data-range-date="true" data-date-format="d M, Y" data-deafult-date="" readonly="readonly" class="form-control border-0 dash-filter-picker shadow flatpickr-input active" v-model="fechas">
                                <div class="input-group-text bg-primary border-primary text-white" style="cursor: pointer;" @click="FiltrarRadicadosPorFecha()">
                                    <i class="mdi mdi-calendar-search"></i>
                                </div>
                            </div>
                        </div> -->
                        <!--end col-->
                    </div>
                </form>
            </div>
            <div style="padding: 1%;">
                <ul class="nav nav-tabs nav-tabs-custom nav-success mb-3" role="tablist">
                    <li class="nav-item" role="presentation" @click="Filtrar('TODOS')"> 
                        <a class="nav-link All py-3 active show" data-bs-toggle="tab" id="All" href="#home1" role="tab" aria-selected="false" tabindex="-1">
                            <i class="ri-apps-2-line me-1 align-bottom"></i> Todos
                        </a>
                    </li>
                    <li class="nav-item" role="presentation"  @click="Filtrar('CREADO')">
                        <a class="nav-link py-3 Delivered" data-bs-toggle="tab" id="Delivered" href="#delivered" role="tab" aria-selected="false" tabindex="-1">
                            <i class="ri-add-circle-line me-1 align-bottom"></i> Creado
                            <span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1" v-text="contratosCreados" v-if="contratosCreados > 0"> ---- CONTADOR PENDIENTE ------</span>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation"  @click="Filtrar('PENDIENTE')">
                        <a class="nav-link py-3 Delivered" data-bs-toggle="tab" id="Delivered" href="#delivered" role="tab" aria-selected="false" tabindex="-1">
                            <i class="ri-time-line me-1 align-bottom"></i> Pendiente
                            <span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1" v-text="contratosPendiente" v-if="contratosPendiente > 0"> ---- CONTADOR PENDIENTE ------</span>
                        </a>
                    </li>
                </ul>
                <div class="table-responsive">
                    <!-- <table class="table nowrap dataTable mb-0" style="border-collapse: collapse; border-spacing: 0; width: 100%; visibility:hidden" id="table_remisiones"> -->
                    <table id="table_remisiones" class="table table-hover table-sm nowrap dataTable mb-0 table-striped">
                        <thead class="text-muted table-light">
                            <th>Código</th>
                            <th>Obra</th>
                            <th>Fecha</th>
                            <th>Ciudad</th>
                            <th>Estado</th>
                            <th class="text-center"> Acciones</th>
                        </thead>
                        <tbody class="list form-check-all">
                            <tr v-for="user in remisiones">
                                <td class="fw-bold">@{{user.codigo}} </td>
                                <td>@{{user.obra}} </td>
                                <td>@{{ formatDate(user.fecha) }}</td>
                                <!-- <td>@{{ user.fecha }}</td> -->
                                <td>@{{user.municipio}}-@{{user.departamento}}</td>
                                <td>
                                    <span class="badge badge-soft-info" v-if="user.estado == 1">Borrador</span>
                                    <span class="badge badge-soft-success" v-else>Creado</span>
                                    <!-- <span v-if="user.estado === 1" class="badge bg-primary">Borrador</span>
                                    <span v-else class="badge bg-success">Creado</span> -->
                                </td>
                                <td  class="text-center">
                                <div class="btn-group dropstart">
                                    <i data-bs-toggle="dropdown" aria-expanded="false" class=" ri-more-2-fill align-middle fs-16" style="cursor: pointer;"></i>
                                    <ul class="dropdown-menu">
                                        <li class="link-primary" @click="Mostrar(user.id,'ver')" title="Editar" href="#!" style="margin-inline: 5px; cursor:pointer;">
                                        <i class="ri-eye-line align-middle fs-16"></i>&nbsp; Ver</li>
                                        <li v-if="user.estado === 1" class="link-primary" @click="Mostrar(user.id,'editar')" title="Editar" href="#!" style="margin-inline: 5px; cursor:pointer;">
                                        <i class="ri-pencil-line align-middle fs-16"></i>&nbsp; Editar</li>
                                        <li v-if="user.estado === 1" class="link-primary" @click="CambiarEstado(user.id)" title="Cambiar" href="#!" style="margin-inline: 5px; cursor:pointer;">
                                        <i class=" ri-check-fill align-middle fs-16"></i>&nbsp; Cambiar Estado</li>
                                        <li  @click="descargarPDF(user.id)" class="link-primary" style="margin-inline: 5px; cursor:pointer;">
                                        <i class="ri-file-text-line align-middle fs-16"></i>&nbsp; Exportar PDF</li>
                                        <li class="link-danger" @click="Eliminar(user.id)" style="margin-inline: 5px; cursor:pointer;">
                                        <i class="ri-delete-bin-6-line align-middle fs-16"></i>&nbsp; Eliminar</li>
                                    </ul>
                                </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="pagina_crear_remision" style="display: none;">
        <div class="card">
            <div class="card-header border-bottom-dashed">
                <div class="d-flex align-items-center">
                    <h3 class="card-title mb-0 flex-grow-1">Remisiones</h3>
                    <div class="flex-shrink-0">
                        <div class="d-flex gap-2 flex-wrap">
                        <div class="form-check form-switch form-switch-right form-switch-md botones">
                                            <label for="default" class="form-label text-muted" style="padding-top: 2px;">Marcar como Borrador</label>
                                            <input class="form-check-input " v-model="registro.estado" type="checkbox" :checked="registro.estado">
                                        </div>
                            <button class="btn btn-sm btn-danger" @click="cambiarVistaPrincipal()">
                                <i class="ri-close-circle-line"></i>&nbsp;Cancelar </button>
                            <button 
                                v-if="esModoEdicion ==1" 
                                class="btn btn-sm btn-success botones" 
                                @click="Actualizar()">
                                <i class="ri-save-line"></i>&nbsp;Actualizar 
                            </button>
                            <button 
                                v-else 
                                class="btn btn-sm btn-success botones" 
                                @click="Crear()">
                                <i class="ri-save-line"></i>&nbsp;Guardar 
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div style="padding: 1%;">
                <div class="row">
                    <div class="form-group col-3">
                        <div class="mb-3">
                            <label class="form-label" for="">Código</label>
                            <input type="text" v-model="registro.codigo" class="form-control accion" placeholder="Ingrese Código">
                        </div>
                    </div>
                    <div class="form-group col-3">
                        <div class="mb-3">
                            <label class="form-label" for="">Contrato</label>
                            <input class="accion inputs" id="autoCompleteContratos" type="search" dir="ltr" spellcheck=false autocorrect="off" autocomplete="off" autocapitalize="off" maxlength="2048" tabindex="1">
                        </div>
                    </div>
                    <div class="form-group col-2">
                        <div class="mb-3">
                            <label class="form-label" for="">Dirección Obra</label>
                            <input id="txt_direccion" type="text"  class="form-control " placeholder="Ingrese Dirección" :disabled="true">
                        </div>
                    </div>
                    <div class="form-group col-2">
                        <div class="mb-3">
                            <label class="form-label" for="">Ciudad Obra</label>
                            <input id="txt_ciudad" type="text"  class="form-control " placeholder="Ingrese Ciudad" :disabled="true">

                        </div>
                    </div>
                    <div class="form-group col-2">
                        <div class="mb-3">
                            <label class="form-label" for="">Fecha Salida</label>
                            <input placeholder="ingrese fecha" id="fechaResponsable" type="text" class="form-control selector accion" />
                        </div>
                    </div>
                    <div class="form-group col-4">
                        <div class="mb-3">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-right: 10px;">
                                <label class="form-label" for="">Transportadora</label>
                                <span @click="AgregarTransportadora()" class="add botonesLines">+ Nuevo</span>
                            </div>
                            <input class="accion inputs" id="autoCompleteTransportadoras" type="search" dir="ltr" spellcheck=false autocorrect="off" autocomplete="off" autocapitalize="off" maxlength="2048" tabindex="1">
                        </div>
                    </div>


                    <div class="form-group col-4">
                        <div class="mb-3 ">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-right: 10px;">
                                <label class="form-label" for="">Conductor</label>
                                <span @click="AgregarConductor()" class="add botonesLines">+ Nuevo</span>
                            </div>
                            <input class="accion inputs" id="autoCompleteConductor" type="search" dir="ltr" spellcheck=false autocorrect="off" autocomplete="off" autocapitalize="off" maxlength="2048" tabindex="1">
                        </div>
                    </div>
                    <div class="form-group col-4">
                        <div class=" mb-3 ">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-right: 10px;">
                                <label class="form-label" for="">Placa Vehiculo</label>
                                <span @click="AgregarVehiculo()" class="add botonesLines">+ Nuevo</span>
                            </div>
                            <input class="accion inputs" id="autoCompleteVehiculo" type="search" dir="ltr" spellcheck=false autocorrect="off" autocomplete="off" autocapitalize="off" maxlength="2048" tabindex="1">
                        </div>
                    </div>
                    <div class="form-group col-6">
                        <div class="mb-3">
                            <label class="form-label" for="">Sello de Seguridad</label>
                            <input v-model="registro.sello_seguridad" type="number" class="form-control accion" placeholder="Ingrese Sello de Seguridad">
                        </div>
                    </div>
                    <div class="form-group col-6">
                        <div class="mb-3">
                            <label class="form-label" for="">Valor</label>
                            <input id="valorRemision" v-model="registro.valor" type="text" class="form-control accion" placeholder="Ingrese Valor">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="mb-3 pb-2">
                            <label for="exampleFormControlTextarea" class="form-label">Observación</label>
                            <textarea class="form-control accion" v-model="registro.observaciones" id="exampleFormControlTextarea" placeholder="Observación" rows="3"></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header border-bottom-dashed">
                <div class="d-flex align-items-center">
                    <h3 class="card-title mb-0 flex-grow-1">Items</h3>
                    <div class="flex-shrink-0">
                        <div class="d-flex gap-2 flex-wrap">
                            <button class="btn btn-sm btn-success botonesLines" @click="NuevoItem()">
                                <i class="fas fa-plus"></i>&nbsp;Agregar Item </button>
                        </div>
                    </div>
                </div>
            </div>
            <div style="padding: 1%;">
                <table class="table nowrap dataTable mb-0" style="border-collapse: collapse; border-spacing: 0; width: 100%; " id="table_remisiones_lines">
                    <thead class="text-muted table-light">
                        <th>Orden Produccion</th>
                        <th>Descripción</th>
                        <th>Cantidad</th>
                        <th>Observación</th>
                        <th>Acciones</th>
                    </thead>
                    <tbody>
                        <tr v-if="botonMostrar == 0" v-for="(item, index) in remisionesLines">
                            <td>
                                <select :ref="'select2_' + index" :id="'select2_' + index" v-model="item.orden_produccion" class="form-control select2">
                                    <option value="0">Seleccione...</option>
                                    <option v-for="role in ordenesProduccion" :value="role.id"> @{{ role.orden_produccion }}
                                    </option>
                                </select>
                            </td>
                            <td>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-right: 10px;">
                                <!-- <span @click="AgregarTransportadora()" class="add botonesLines">Cantidad disponible: </span> -->
                            </div>
                            <input type="text" class="form-control accion" v-model="item.descripcion" />
                            <label 
                                class="form-label" 
                                :style="'color: ' + (item.cantidadDisponible > 0 ? '#3cd188' : 'red') + '; padding-left: 10px; font-size: 12px;'">
                                Cantidad disponible: @{{ item.cantidadDisponible ||0 }}
                            </label>
                            </td>
                            <td>
                            <input
                                id="cantidadItem"
                                style="margin: 0 auto;"
                                type="number"
                                class="form-control accion"
                                v-model="item.cantidad"
                            />
                                </td>
                            <td >
                                <input type="text" class="form-control accion" v-model="item.observacion" />
                            </td>
                            <td  class="text-center" style="padding-top: 15px;">
                                <a class="link-danger" @click="ConfirmarEliminar(index)" title="Eliminar" href="#!" style="margin-inline: 5px">
                                    <i class="ri-delete-bin-6-line  fs-16"></i>&nbsp; </a>
                            </td>
                        </tr>
                        <tr 
                            v-if="botonMostrar == 1" 
                            v-for="(item, index) in remisionesLines" 
                            :style="{ backgroundColor: index % 2 === 0 ? '#f2f2f2' : '#ffffff' }"
                        >
                            <td>@{{item.ordenes}}</td>
                            <td style="max-width: 200px; word-wrap: break-word; white-space: normal;">@{{item.descripcion}}</td>
                            <td>@{{item.cantidad}}</td>
                            <td style="max-width: 200px; word-wrap: break-word; white-space: normal;">@{{item.observacion}}</td>
                            <td class="align-middle">----</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div></div>
    </div>
</div> 
@stop 
@section('css')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
<!-- <link rel="stylesheet" type="text/css" href="https://npmcdn.com/flatpickr/dist/themes/airbnb.css"> -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tarekraafat/autocomplete.js@10.2.9/dist/css/autoComplete.02.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
    .add {
        color: #3cd188;
        font-weight: 600;
        cursor: pointer;
    }

    /* .flatpickr-months {
        background-color: #92beff;
    } */

    .autoComplete_wrapper>ul>li mark {
        background-color: transparent;
        color: #4b38b3;
        font-weight: bold;
    }

    .autoComplete_wrapper>ul {
        max-height: 158px;
        width: 300px;
    }
    .autoComplete_wrapper {
        width: 100%;
    }

    #autoCompleteContratos {
        height: 37px;
        width: 100%;
        font-size: .8125rem;
        font-weight: 400;
        border: solid 1px gainsboro;
        border-radius: 5px;
        padding-left: 15px;
    }

    #autoCompleteTransportadoras {
        height: 37px;
        width: 100%;
        font-size: .8125rem;
        font-weight: 400;
        border: solid 1px gainsboro;
        border-radius: 5px;
        padding-left: 15px;
    }

    #autoCompleteCiudades {
        height: 37px;
        width: 100%;
        font-size: .8125rem;
        font-weight: 400;
        border: solid 1px gainsboro;
        border-radius: 5px;
        padding-left: 15px;
    }

    #autoCompleteConductor {
        height: 37px;
        width: 100%;
        font-size: .8125rem;
        font-weight: 400;
        border: solid 1px gainsboro;
        border-radius: 5px;
        padding-left: 15px;
    }

    #autoCompleteVehiculo {
        height: 37px;
        width: 100%;
        font-size: .8125rem;
        font-weight: 400;
        border: solid 1px gainsboro;
        border-radius: 5px;
        padding-left: 15px;
    }

    .autoComplete_results .autoComplete_result strong {
        color: #4b38b3;
        /* Cambia el color a azul */
    }

    .modal-header {
        background-color: #f3f6f9 !important;
        padding-bottom: 10px !important;
    }
</style> 
@stop @section('js') 
<script>
    setTimeout(() => {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
    }, 1000);
</script>
{{-- librerias extgernas --}}
<script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ==" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@tarekraafat/autocomplete.js@10.2.9/dist/autoComplete.min.js"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/es.js"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js" integrity="sha384-NaWTHo/8YCBYJ59830LTz/P4aQZK1sS0SneOgAvhsIl3zBu8r9RevNg5lHCHAuQ/" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.4/jspdf.plugin.autotable.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cleave.js/1.0.2/cleave.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.2/html2pdf.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
{{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script> --}}
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script src="/js/global.js"></script>
{{-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> --}}
<script src="/js/remisiones/tools.js"></script>
<script src="/js/remisiones/remisiones.js?v=<?php echo date('YmdHis'); ?>">

</script>
<script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
{{-- <script src="{{ URL::asset('build/js/pages/select2.init.js')}}"></script> --}} @stop