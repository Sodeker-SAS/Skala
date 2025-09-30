@extends('layouts.velzon.master')
@section('title', 'Listas Precios')
@section('content_header')
    Listado Precios
@stop
@section('content')
    <div id="app">
        <div id="pagina_principal">
            <div class="row" id="barraSuperior" style="display: none; z-index: 1000; position: fixed; width: 100%; margin-bottom: 60px;">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-end" style="padding-right: 120px;">
                        <div class="flex-shrink-0 ms-2">
                            <button class="btn btn-sm btn-danger me-2" v-if="btnMostrar != 'Ver'" @click="Cancelar()"><i class="fas fa-ban"></i>&nbsp;Cancelar</button>
                            <button class="btn btn-sm btn-success me-2" v-if="btnMostrar == 'Nuevo'" @click="GuardarListaPrecios()"><i class="fas fa-save"></i>&nbsp;Guardar</button>
                            <button class="btn btn-sm btn-success" v-if="btnMostrar == 'Editar'" @click="GuardarListaPrecios()"><i class="fas fa-save"></i>&nbsp;Actualizar</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container" id="div_detalle"  :style="{ 'padding-top': btnMostrar == 'Ver' ? '0' : '50px', 'max-width': '1330px', 'display': 'none' }">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <button class="btn btn-sm mt-1" @click="Cancelar()" v-if="btnMostrar == 'Ver'" >
                                        <i class="bx bx-left-arrow-alt" style="font-size: 20px"></i>
                                    </button>
                                    <h4 class="card-title mb-0 flex-grow-1">Lista Precios</h4>
                                    <label class="form-check-label mx-3" for="customSwitchsizelg">Estado</label>
                                    <div class="form-check form-switch form-switch-lg flex-grow-2" dir="ltr">
                                        <input type="checkbox" class="form-check-input accion" id="customSwitchsizelg" checked="" v-model="registro.estado">
                                    </div>
                                </div>
                            </div>
                            <div class="card-body border-bottom-dashed border-bottom">
                                <p class="mb-0 flex-grow-1">Información General*</p>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="txt_nombre" class="form-label">Nombre</label>
                                        <input type="text" id="txt_nombre" v-model="registro.nombre" class="form-control accion" placeholder="Ingrese Nombre" >
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="sel_municipios" class="form-label">Municipios</label>
                                        <select id="sel_municipios" class="form-control select2 accion" multiple="multiple">
                                            <option :value="item.id_municipio" v-for="item in municipios" v-text="item.municipio+'-'+item.departamento"></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Tipo</label>
                                        <select name="" id="sel_tipo" class="form-control select2 accion">
                                            <option value="0">Seleccione...</option>
                                            <option value="1">Mano Obra Ensamble</option>
                                            <option value="2">Mano Obra Instalación</option>
                                            <option value="3">Liquidaciones</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="sel_fecha_inicio" class="form-label">Fecha Inicio</label>
                                        <div class="input-group">
                                            <input type="text" id="sel_fecha_inicio" class="form-control flatpickr flatpickr-input active accion" placeholder="Seleccione Fecha Inicio" required="" readonly="readonly">
                                            <span class="input-group-text"><i class="ri-calendar-event-line"></i></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="sel_fecha_fin" class="form-label">Fecha Fin</label>
                                        <div class="input-group">
                                            <input type="text" id="sel_fecha_fin" class="form-control flatpickr flatpickr-input active accion" placeholder="Seleccione Fecha Fin" required="" readonly="readonly">
                                            <span class="input-group-text"><i class="ri-calendar-event-line"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="txt_descripcion" class="form-label">Descripción</label>
                                        <textarea id="txt_descripcion" class="form-control accion" v-model="registro.descripcion" placeholder="Ingrese Descripción" ></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card" id="card-detalles">
                            <div id="lista_llena">
                                <ul class="nav nav-tabs nav-tabs-custom nav-success mb-3" role="tablist">
                                    <li class="nav-item" role="presentation" @click="NavPrecios()">
                                        <a class="nav-link py-3 Precios active" id="Precios-tab" data-bs-toggle="tab" href="#precios" role="tab" aria-selected="true">
                                            <i class="ri-money-dollar-circle-fill me-1 align-bottom"></i> Precios
                                            <span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1" v-text="precios_instalaciones_lines.length"></span>
                                        </a>
                                    </li>
                                    {{-- <li class="nav-item" role="presentation" @click="NavRecargos()">
                                        <a class="nav-link py-3 Recargos" id="Recargos-tab" data-bs-toggle="tab" href="#recargos" role="tab" aria-selected="false">
                                            <i class="ri-add-circle-line me-1 align-bottom"></i> Recargos
                                            <span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1" v-text="recargos.length"></span>
                                        </a>
                                    </li>
                                    <li class="nav-item ms-auto pt-3 pe-3" v-if="mostrarRecargo == true && btnMostrar != 'Ver'">
                                        <button class="btn btn-sm btn-success" @click="NuevoRecargo()">
                                            <i class="fas fa-plus"></i>&nbsp;Recargo
                                        </button>
                                    </li> --}}
                                    <li class="nav-item ms-auto pt-3 pe-3" v-if="mostrarRecargo == false && btnMostrar != 'Ver'">
                                        <button class="btn btn-sm btn-info me-1" v-if="btnMostrar == 'Editar'" @click="AbrirModalAjusteValor()"><i class="">%</i>&nbsp;Ajuste</button>
                                        <button class="btn btn-sm btn-success" @click="NuevoPrecios()">
                                            <i class="fas fa-plus"></i>&nbsp;Precios
                                        </button>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive" id="table_precios" >
                                    <table class="table table-striped dataTable mb-0" style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="tabla_precios_instalaciones_lines">
                                        <thead class="text-muted table-light">
                                            <tr>
                                                <th>Item</th>
                                                <th>Código SAP</th>
                                                <th>Categoría</th>
                                                <th>Título</th>
                                                <th>Unidad</th>
                                                <th>Valor</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="detalle in precios_instalaciones_lines" :key="detalle.id" class="align-middle">
                                                <td v-text="detalle.item"></td>
                                                <td v-text="detalle.codigo_sap"></td>
                                                <td class="text-uppercase text-truncate" style="max-width: 150px;" v-text="detalle.categoria"></td>
                                                <td class="text-uppercase text-truncate" style="max-width: 250px;" v-text="detalle.titulo"></td>
                                                <td class="text-uppercase"  v-text="detalle.unidad_medida"></td>
                                                <!-- <td v-text="'$'+detalle.valor"></td> -->
                                                <td style="min-width: 120px;">
                                                    <div class="input-group">
                                                        <!-- <input type="text" class="form-control formato-miles" :id="'txt_valor' + detalle.id" :value="(detalle.valor)" @input="GuardarValorItemsSap(detalle.id)" placeholder="Ingrese Valor" aria-label="Ingrese Valor" aria-describedby="basic-addon2" :disabled="btnMostrar == 'Ver'"> -->
                                                        <input type="text" class="form-control formato-miles" :id="'txt_valor' + detalle.id" @input="GuardarValorItemsSap(detalle.id)" placeholder="Ingrese Valor" :disabled="btnMostrar == 'Ver'">
                                                        <!-- <span class="input-group-text" id="basic-addon2">$</span> -->
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="table-responsive" id="table_recargos" style="display: none;" >
                                    <table class="table table-striped dataTable mb-0" style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="tabla_recargos">
                                        <thead class="text-muted table-light">
                                            <tr>
                                                <th>Item</th>
                                                <th>Código SAP</th>
                                                <th>Descripción</th>
                                                <th>Porcentaje</th>
                                                <th>Estado</th>
                                                <th v-show="btnMostrar != 'Ver'">Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(recargo, index) in recargos">
                                                <td class="text-uppercase" style="cursor: pointer;" title="Ver" @click="MostrarRecargo(recargo.id, 'Ver')" v-text="recargo.item"></td>
                                                <td class="text-uppercase" title="Ver" @click="MostrarRecargo(recargo.id, 'Ver')" v-text="recargo.codigo_sap"></td>
                                                <td class="text-uppercase text-truncate" style="cursor: pointer; max-width: 200px;" title="Ver" @click="MostrarRecargo(recargo.id, 'Ver')" v-text="recargo.descripcion"></td>
                                                <td style="cursor: pointer;" title="Ver" @click="MostrarRecargo(recargo.id, 'Ver')" v-text="recargo.porcentaje+'%'"></td>
                                                <td class="text-uppercase"  style="cursor: pointer;" title="Ver" @click="MostrarRecargo(recargo.id,'Ver')">
                                                    <span class="badge badge-soft-success" v-if="recargo.estado == 1">Activo</span>
                                                    <span class="badge badge-soft-danger"  v-if="recargo.estado == 0">Inactivo</span>
                                                </td>
                                                <td v-show="btnMostrar != 'Ver'">
                                                    <a class="link-primary" href="#!" style="margin-inline: 5px" @click="MostrarRecargo(recargo.id, 'Editar')">
                                                        <i class="ri-pencil-line align-middle fs-16"></i>
                                                    </a>
                                                    <a class="link-danger" href="#!" style="margin-inline: 5px" @click="EliminarRecargo(recargo.id)" >
                                                        <i class="ri-delete-bin-6-line align-middle fs-16"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card" id="div_main">
                <div class="card-header border-bottom-dashed">
                    <div class="d-flex align-items-center">
                        <h3 class="card-title mb-0 flex-grow-1">Listas Precios</h3>
                        <div class="flex-shrink-0">
                            <div class="d-flex gap-2 flex-wrap">
                                <button class="btn btn-sm btn-success" @click="Nuevo()">
                                    <i class="fas fa-plus"></i>&nbsp;Nuevo
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body border-bottom-dashed border-bottom">
                    <form>
                        <div class="row g-3">
                            <div class="col-9">
                                <div class="search-box">
                                    <input type="text" class="form-control search" id="txt_busqueda" placeholder="Buscar">
                                    <i class="ri-search-line search-icon"></i>
                                </div>
                            </div>
                            <!--end col-->
                            <div class="col-3">
                                <select name="" id="sel_search_estado_table" class="form-select">
                                    <option value="">Seleccione...</option>
                                    <option value="1">Activo</option>
                                    <option value="0">Inactivo</option>
                                </select>
                            </div>
                        </div>
                        <!--end row-->
                    </form>
                </div>
                <div style="padding: 1%;">
                    <table  class="table nowrap dataTable mb-0" style="border-collapse: collapse; border-spacing: 0; width: 100%;visibility:hidden;" id="tabla_listas_precios">
                        <thead class="text-muted table-light">
                            <tr>
                                <th>Código</th>
                                <th>Nombre</th>
                                <th>Estado</th>
                                <th class="all">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="list form-check-all">
                            <tr v-for="(item, index) in listasPrecios">
                                <td style="cursor: pointer;" title="Ver" @click="MostrarListaPrecios(item.id,'Ver')" >@{{index + 1}}</td>
                                <td class="text-uppercase" style="cursor: pointer;" title="Ver" @click="MostrarListaPrecios(item.id,'Ver')" v-text="item.nombre"></td>
                                <td class="text-uppercase" style="cursor: pointer;" title="Ver" @click="MostrarListaPrecios(item.id,'Ver')">
                                    <span class="badge badge-soft-success" v-if="item.estado == 1">Activo</span>
                                    <span class="badge badge-soft-danger"  v-if="item.estado == 0">Inactivo</span>
                                </td>
                                <td>
                                    <a class="link-primary" href="#!" style="margin-inline: 5px" @click="MostrarListaPrecios(item.id,'Editar')">
                                        <i class="ri-pencil-line align-middle fs-16"></i>
                                    </a>
                                    <a class="link-success" href="#!" style="margin-inline: 5px" @click="DuplicarListaPrecios(item.id)">
                                        <i class=" ri-file-copy-line align-middle fs-16"></i>
                                    </a>
                                    <a class="link-danger" href="#!" style="margin-inline: 5px" @click="InactivarListaPrecios(item.id)">
                                        <i class="ri-close-circle-line align-middle fs-16"></i>
                                    </a>
                                    <!-- <a class="link-danger" href="#!" style="margin-inline: 5px" @click="EliminarListaPrecios(item.id)">
                                        <i class="ri-delete-bin-6-line align-middle fs-16"></i>
                                    </a> -->
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <!--Modal Recargos-->
            <div id="modal_recargos" class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" data-bs-backdrop="static" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xs">
                    <div class="modal-content">
                        <div class="modal-header pb-3 bg-soft-success">
                            <h5 class="modal-title" id="mySmallModalLabel">Recargo</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Item</label>
                                    <input type="text"  v-model="registroRecargos.item" class="form-control accion accionRecargo" placeholder="Ingrese Item">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label  class="form-label">Código SAP</label>
                                    <input type="text"  v-model="registroRecargos.codigo_sap" class="form-control accion accionRecargo" placeholder="Ingrese Código SAP">
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label  class="form-label">Descripción</label>
                                    <textarea  class="form-control accion accionRecargo" v-model="registroRecargos.descripcion" placeholder="Ingrese Descripción"></textarea>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Porcentaje</label>
                                    <div class="input-group">
                                        <input type="number" v-model="registroRecargos.porcentaje" class="form-control accionRecargo accion" placeholder="Ingrese Porcentaje" aria-label="Ingrese Porcentaje" aria-describedby="basic-addon2">
                                        <span class="input-group-text" id="basic-addon2"><i class="ri-percent-fill"></i></span>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label  class="form-label">Estado</label>
                                    <select name="" id="sel_estado_recargos" class="form-select accionRecargo accion">
                                        <option value="1">Activo</option>
                                        <option value="0">Inactivo</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-sm btn-success" v-if="btnMostrarRecargo == 'Nuevo'" @click="GuardarRecargo()">Guardar</button>
                            <button type="button" class="btn btn-sm btn-success" v-if="btnMostrarRecargo == 'Editar'" @click="ActualizarRecargo()">Actualizar</button>
                        </div>
                    </div>
                </div>
            </div>
            <!--Fin Modal Recargos-->

            <div id="modal_ajuste_valor" class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" data-bs-backdrop="static" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header pb-3 bg-soft-success">
                            <h5 class="modal-title" id="mySmallModalLabel">Ajuste Masivo</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            </button>
                        </div>
                        <div class="modal-body">
                            {{-- <div class="row g-3">
                                <div class="col-12 mb-3">
                                    <div class="search-box">
                                        <input type="text" class="form-control search"  id="txt_busqueda_items_sap" placeholder="Buscar..." @keyup="BuscarItemsSap">
                                        <i class="ri-search-line search-icon"></i>
                                    </div>
                                </div>
                            </div> --}}
                            <div class="row">
                                <div class="col-6">
                                    <label class="form-label">Acción</label>
                                    <select id="sel_ajuste_masivo" class="form-select">
                                        <option value="0">Seleccione...</option>
                                        <option value="1">Disminuir</option>
                                        <option value="2">Incrementar</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Ajuste</label>
                                    <div class="input-group">
                                        <input type="text" id="txt_aumento_porcentual" v-model="ajuste_porcentual" class="form-control formato-miles" placeholder="Ingrese valor">
                                        <span class="input-group-text">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-sm btn-success" @click="AjusteMasivo()" v-text="'Guardar'"></button>
                            <!-- <button type="button" class="btn btn-sm btn-success">Actualizar</button> -->
                        </div>
                    </div>
                </div>
            </div>
            <div id="modal_precios" class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" data-bs-backdrop="static" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="modal-header pb-3 bg-soft-success">
                            <h5 class="modal-title" id="mySmallModalLabel">Precios</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-12 mb-3">
                                    <div class="search-box">
                                        <input type="text" class="form-control search"  id="txt_busqueda_items_sap" placeholder="Buscar..." @keyup="BuscarItemsSap">
                                        <i class="ri-search-line search-icon"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped dataTable mb-0" style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="tabla_items_sap">
                                    <thead class="text-muted table-light">
                                        <tr>
                                            <th>
                                                <div class="form-check form-check-info form-check-inline">
                                                    <!-- Checkbox "todos" -->
                                                    <input
                                                        class="form-check-input checkbox-lg"
                                                        type="checkbox"
                                                        id="check"
                                                        @input="SeleccionarItemSap('todos')"
                                                        :checked="items_sap.length > 0 && items_sap.every(item => items_sap_seleccionados.some(selectedItem => selectedItem.id === item.id))"
                                                    >
                                                </div>
                                            </th>
                                            <th>Item</th>
                                            <th>Código SAP</th>
                                            <th>Categoría</th>
                                            <th>Título</th>
                                            <th>Unidad</th>
                                            <!-- <th>Valor</th> -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="item in items_sap" :key="item.id">
                                            <td  @click="SeleccionarItemSap(item.id)">
                                                <div class="form-check form-check-info form-check-inline">
                                                    <input
                                                        class="form-check-input checkbox-lg"
                                                        type="checkbox"
                                                        :id="'Check' + item.id"
                                                        :checked="items_sap_seleccionados.some(selectedItem => selectedItem.id == item.id)"
                                                    >
                                                </div>
                                            </td>
                                            <td style="cursor: pointer;"  v-text="item.item"  @click="SeleccionarItemSap(item.id)"></td>
                                            <td style="cursor: pointer;"  v-text="item.codigo_sap"  @click="SeleccionarItemSap(item.id)"></td>
                                            <td class="text-uppercase text-truncate" style="cursor: pointer; max-width: 150px;"  v-text="item.categoria"  @click="SeleccionarItemSap(item.id)"></td>
                                            <td class="text-uppercase text-truncate" style="cursor: pointer; max-width: 250px;"  v-text="item.titulo"  @click="SeleccionarItemSap(item.id)"></td>
                                            <td class="text-uppercase" style="cursor: pointer;"  v-text="item.unidad_medida"  @click="SeleccionarItemSap(item.id)"></td>
                                            <!-- <td style="min-width: 120px;">
                                                <div class="input-group">
                                                    <span class="input-group-text" id="basic-addon2">$</span>
                                                    <input type="text"  class="form-control" :id="'txt_valor' +item.id" :value="(item.valor)" @input="GuardarValorItemsSap(item.id)" placeholder="Ingrese Valor" aria-label="Ingrese Valor" aria-describedby="basic-addon2">
                                                </div>
                                            </td> -->
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-sm btn-success" @click="CargarItemsSap()">Cargar Items</button>
                            <!-- <button type="button" class="btn btn-sm btn-success">Actualizar</button> -->
                        </div>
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
<style>
    .checkbox-lg {
        transform: scale(1.4);
        transform-origin: center;
    }
</style>
@stop
@section('js')
<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
{{-- librerias extgernas --}}
<script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ==" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/cleave.js@1.6.0/dist/cleave.min.js"></script>

<script src="/js/global.js"></script>
<script src="/js/precios_instalaciones/precios_instalaciones.js"></script>
<script src="/js/precios_instalaciones/tools.js"></script>
@stop