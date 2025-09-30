@extends('layouts.velzon.master')
@section('title', 'Items SAP')
@section('content_header')
    Items SAP
@stop
@section('content')
    <div id="app">
        <div id="pagina_principal">
            <div class="card" id="div_main">
                <div class="card-header border-bottom-dashed">
                    <div class="d-flex align-items-center">
                        <h3 class="card-title mb-0 flex-grow-1">Items SAP</h3>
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
                                    <input type="text" class="form-control search" id="txt_busqueda" placeholder="Buscar" @keyup="BusquedaTabla">
                                    <i class="ri-search-line search-icon"></i>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <select id="sel_search_estado_table" class="form-select">
                                            <option  value="">Seleccione...</option>
                                            <option  value="1">Activo</option>
                                            <option  value="0">Inactivo</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div style="padding: 1%;">
                    <div class="table-responsive">
                        <table  class="table nowrap dataTable mb-0" style="border-collapse: collapse; border-spacing: 0; width: 100%;"   id="tabla_items_sap">
                            <thead class="text-muted table-light">
                                <tr>
                                    <th>Item</th>
                                    <th>Código SAP</th>
                                    <th>Título</th>
                                    <th>Categoría</th>
                                    <th>Unidad</th>
                                    <th>Estado</th>
                                    <th class="all">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="list form-check-all">
                                <tr v-for="item in items_sap">
                                    <td @click="MostrarItemSap(item.id,'Ver')" style="cursor: pointer; max-width: 250px;" title="Ver"v-text="item.item"></td>
                                    <td @click="MostrarItemSap(item.id,'Ver')" style="cursor: pointer; max-width: 250px;" title="Ver"v-text="item.codigo_sap"></td>
                                    <td @click="MostrarItemSap(item.id,'Ver')" class="text-uppercase text-truncate" style="cursor: pointer; max-width: 250px;" title="Ver"  v-text="item.titulo"></td>
                                    <td @click="MostrarItemSap(item.id,'Ver')" class="text-uppercase text-truncate" style="cursor: pointer; max-width: 150px;" title="Ver"  v-text="item.categoria"></td>
                                    <td @click="MostrarItemSap(item.id,'Ver')" style="cursor: pointer; max-width: 250px;" title="Ver" v-text="item.unidad_medida"></td>
                                    <td @click="MostrarItemSap(item.id,'Ver')">
                                        <span class="badge badge-soft-success" style="cursor: pointer; max-width: 250px;" title="Ver" v-if="item.estado == 1">Activo</span>
                                        <span class="badge badge-soft-danger" style="cursor: pointer; max-width: 250px;" title="Ver" v-if="item.estado == 0">Inactivo</span>
                                    </td>
                                    <td>
                                        <a title="Editar" v-if="item.estado != 0" class="link-primary" href="#!" style="margin-inline: 5px" @click="MostrarItemSap(item.id,'Editar')"><i class="ri-pencil-line align-middle fs-16"></i></a>
                                        <a title="Anular"  v-if="item.estado != 0"class="link-danger" href="#!" style="margin-inline: 5px" @click="AnularItemSap(item.id)"><i class="ri-close-circle-line align-middle fs-16"></i></a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
                <div class="modal fade" id="modal_nuevo_items_sap" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header bg-light p-3">
                                <h5 class="modal-title" id="exampleModalLabel">Item SAP</h5>
                                <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row" v-show="btnMostrar != 'Ver'">
                                    <div class="col-12 col-lg-6 mb-3">
                                        <label class="form-label" for="">Item</label>
                                        <input type="text" class="form-control accion" placeholder="Ingrese Item" v-model="registro.item">
                                    </div>
                                    <div class="col-12 col-lg-6 mb-3">
                                        <label class="form-label" for="">Código SAP</label>
                                        <input type="text" class="form-control accion" placeholder="Ingrese Código SAP" v-model="registro.codigo_sap">
                                    </div>
                                </div>
                                <div class="row " v-show="btnMostrar == 'Ver'">
                                    <div class="col-12 col-lg-6 mb-3">
                                        <label class="form-label" for="">Item</label>
                                        <p class="text-uppercase text-muted mb-0" v-text="registro.item"></p>
                                    </div>
                                    <div class="col-12 col-lg-6 mb-3">
                                        <label class="form-label" for="">Código SAP</label>
                                        <p class="text-uppercase text-muted mb-0" v-text="registro.codigo_sap"></p>
                                    </div>
                                </div>
                                <div class="row " v-show="btnMostrar != 'Ver'">
                                    <div class="col-12 col-lg-6 mb-3" >
                                        <label class="form-label" for="">Categoría</label>
                                        <select id="sel_categoria" class="form-control accion select2">
                                            <option value="0">Seleccione...</option>
                                            <option :value="option.id" v-for="option in categorias" v-text="option.descripcion"></option>
                                        </select>
                                    </div>
                                    <div class="col-12 col-lg-6 mb-3">
                                        <label class="form-label" for="">Unidad Medida</label>
                                        <select id="sel_unidad_medida" class="form-control accion select2">
                                            <option value="0">Seleccione...</option>
                                            <option :value="option.id" v-for="option in unidades_medidas" v-text="option.descripcion"></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row" v-show="btnMostrar == 'Ver'" >
                                    <div class="col-12 col-lg-6 mb-3">
                                        <label class="form-label" for="">Categoría</label>
                                        <p class="text-uppercase text-muted mb-0" v-text="registro.categoria"></p>
                                    </div>
                                    <div class="col-12 col-lg-6 mb-3">
                                        <label class="form-label" for="">Unidad Medida</label>
                                        <p class="text-uppercase text-muted mb-0" v-text="registro.unidad_medida"></p>
                                    </div>
                                </div>
                                <div class="row" v-show="btnMostrar != 'Ver'">
                                    <div class="col-12 mb-3">
                                        <label class="form-label" for="">Título</label>
                                        <input type="text" class="form-control accion" placeholder="Ingrese Título" v-model="registro.titulo">
                                    </div>
                                </div>
                                <div class="row" v-show="btnMostrar == 'Ver'" >
                                    <div class="col-12 mb-3">
                                        <label class="form-label" for="">Título</label>
                                        <p class="text-uppercase text-muted mb-0" v-text="registro.titulo"></p>
                                    </div>
                                </div>
                                <div class="row" v-show="btnMostrar != 'Ver'">
                                    <div class="col-12 mb-3">
                                        <label class="form-label" for="">Descripción</label>
                                        <textarea class="form-control accion" rows="3" placeholder="Ingrese Descripción" v-model="registro.descripcion"></textarea>
                                    </div>
                                </div>
                                <div class="row" v-show="btnMostrar == 'Ver'" >
                                    <div class="col-12 mb-3">
                                        <label class="form-label" for="">Descripción</label>
                                        <p class="text-uppercase text-muted mb-0" v-text="registro.descripcion"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" aria-label="Close">Cerrar</button>
                                <button type="button" class="btn btn-success btn-sm" @click="ActualizarItemSap()" v-show="btnMostrar == 'Editar'">Actualizar</button>
                                <button type="button" class="btn btn-success btn-sm" @click="GuardarItemsSap()" v-show="btnMostrar == 'Nuevo'">Guardar</button>
                            </div>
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

<script src="/js/global.js"></script>
<script src="/js/precios_intalaciones_sap_items/precios_intalaciones_sap_items.js"></script>
<script src="/js/precios_intalaciones_sap_items/tools.js"></script>
@stop