@extends('layouts.velzon.master')
@section('title', 'Liquidación')
@section('content_header')
    Listado Liquidación
@stop
@section('content')
    <div id="app">
        <div id="pagina_principal">

            <div class="row" id="barraSuperior" style="z-index: 1000; position: fixed; width: 100%; margin-bottom: 60px; display: none;">
                <div class="col-12"> 
                    <div class="page-title-box d-sm-flex align-items-center">
                        <button class="btn btn-sm mt-1" id="txt_btn_volver_contrato" @click="volverMain()">
                            <i class=" bx bx-chevron-left" style="font-size: 20px; padding: 0%;"></i>
                        </button>
                        <h4 class="mb-sm-0">Liquidación Mano Obra</h4>
                        <button class="btn btn-sm btn-success" @click="CrearRadicado()" style="margin-left: auto; margin-right: 120px">
                            <i class="fas fa-save"></i>&nbsp;Guardar
                        </button>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="card" id="lista_liquidaciones">
                    <div class="card-header border-bottom-dashed">
                        <div class="d-flex align-items-center">
                            <h3 class="card-title mb-0 flex-grow-1">Liquidaciones mano obra</h3>
                            <div class="flex-shrink-0">
                                <div class="d-flex gap-2 flex-wrap">
                                    <button class="btn btn-sm btn-success" @click="NuevaLiquidacionManoObra()">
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
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <select name="" id="sel_search_estado_table" class="form-select">
                                                <option value="">Seleccione...</option>
                                                <option value="1">Activo</option>
                                                <option value="0">Inactivo</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--end row-->
                        </form>
                    </div>
                    <div style="padding: 1%;">
                        <table  class="table nowrap dataTable mb-0" style="border-collapse: collapse; border-spacing: 0; width: 100%;"   id="tabla_liquidaciones">
                            <thead class="text-muted table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Consecutivo</th>
                                    <th>Obra</th>
                                    <th>Fecha creación</th>
                                    <th>Valor</th>
                                    <th>Estado</th>
                                    <th class="all">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="list form-check-all">
                                <tr v-for="item in liquidacionesManoObra">
                                    <td class="text-uppercase" style="cursor: pointer;" :title="item.id" @click="MostrarLiquidacionManoObra(item.id,'Ver')" v-text="item.id"></td>
                                    <td class="text-uppercase" style="cursor: pointer;" :title="item.consecutivo" @click="MostrarLiquidacionManoObra(item.id,'Ver')" v-text="item.consecutivo"></td>
                                    <td class="text-uppercase" style="cursor: pointer;" :title="item.nombre_obra" @click="MostrarLiquidacionManoObra(item.id,'Ver')" v-text="item.nombre_obra"></td>
                                    <td class="text-uppercase" style="cursor: pointer;" :title="item.created_at" @click="MostrarLiquidacionManoObra(item.id,'Ver')" v-text="formatoFecha(item.created_at)"></td>
                                    <td class="text-uppercase" style="cursor: pointer;" :title="item.valor" @click="MostrarLiquidacionManoObra(item.id,'Ver')" v-text="formatear_numeros(item.valor)"></td>
                                    <td class="text-uppercase" style="cursor: pointer;" :title="item.valor" @click="MostrarLiquidacionManoObra(item.id,'Ver')">
                                        <span class="badge bg-soft-warning text-warning">PENDIENTE</span>
                                    </td>
                                    <td>
                                        <a class="link-primary" href="#!" style="margin-inline: 5px" @click="MostrarListaPrecios(item.id,'Editar')">
                                            <i class="ri-pencil-line align-middle fs-16"></i>
                                        </a>
                                        <a class="link-danger" href="#!" style="margin-inline: 5px" @click="EliminarListaPrecios(item.id)">
                                            <i class="ri-delete-bin-6-line align-middle fs-16"></i>
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
    
                <div id="liquidacion" style="display: none; margin-top: 60px">
                    <div class="row">
                        <div class="card mb-1">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-4">
                                        <div class="d-flex">
                                            <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                                <select id="buscar_contrato" class="form-select form-select-sm select2" aria-label=".form-select-sm example" style="width: 100%">
                                                    <option selected="">Buscar Contrato...</option>
                                                    <option v-for="item in contratos" :value="item.id" v-text="item.descripcion"></option>
                                                </select>
                                            </div>
                                            <button class="btn btn-primary mx-1" @click="BuscarItemsContrato()"><i class="ri-search-line"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
        
                    <div class="row" id="liquidacion-mano-obra">
                        <div class="card" style="padding: 1%">
                            <div class="row border-bottom">
                                <div class="col-2 mt-2 pt-2">
                                    <div class="row">
                                        <div class="col-4" style="text-align: center;">
                                            <h6>Item</h6>
                                        </div>
                                        <div class="col-8" style="text-align: center;">
                                            <h6>Código SAP</h6>
                                        </div>
                                    </div>
                                </div>
                                {{-- <div class="col-1 mt-2 pt-2" style="text-align: center;">
                                    <h6>Cód Obra</h6>
                                </div> --}}
                                <div class="col-1 mt-2 pt-2" style="text-align: center;">
                                    <h6>Referencia</h6>
                                </div>
                                <div class="col-2 mt-2 pt-2" style="text-align: center;">
                                    <h6>Descripción</h6>
                                </div>
                                <div class="col-2 mt-2 pt-2">
                                    <div class="row">
                                        <div class="col-4" style="text-align: center;">
                                            <h6>Ancho</h6>
                                        </div>
                                        <div class="col-4" style="text-align: center;">
                                            <h6>Alto</h6>
                                        </div>
                                        <div class="col-4" style="text-align: center;">
                                            <h6>M²</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 mt-2 pt-2">
                                    <div class="row">
                                        <div class="col-6" style="text-align: center;">
                                            <h6>Cant</h6>
                                        </div>
                                        <div class="col-6 px-0" style="text-align: center;">
                                            <h6>Tot. M²</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 mt-2 pt-2" style="text-align: center;">
                                    <h6>Lista SAP</h6>
                                </div>
                                <div class="col-1 mt-2 pt-2" style="text-align: center;">
                                    <h6>Lista Precio</h6>
                                </div>
                                <div class="col-1 mt-2 pt-2" style="text-align: center;">
                                    <h6>Total</h6>
                                </div>
                            </div>
                            <div class="row border-bottom py-2 item_liquidacion" v-for="(item, index) in itemsContrato">
                                <div class="col-2 align-items-center">
                                    <div class="row">
                                        <div class="col-4 px-1" style="text-align: center;">
                                            <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                                <select :id="'sel_contrato' + index" class="form-select form-select-sm select2" aria-label=".form-select-sm example" style="width: 100%">
                                                    <option selected=""></option>
                                                    <option v-for="reg in itemsListaPrecio" :value="reg.id" v-text="reg.item">1.1.1</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-8 px-1" style="text-align: center;">
                                            <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                                <select :id="'sel_contrato_2' + index" class="form-select form-select-sm select2" aria-label=".form-select-sm example" style="width: 100%">
                                                    <option selected=""></option>
                                                    <option v-for="item in itemsListaPrecio" :value="item.id" v-text="item.codigo_sap">1.1.1</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
        
                                {{-- <div class="col-1 align-items-center px-1" style="text-align: center;">
                                    <p class="text-muted text-truncate fs-12  mt-1 mb-0 text-uppercase" v-text="codigoObra">3001495</p>
                                </div> --}}
                                <div class="col-1 align-items-center px-1" style="text-align: center;">
                                    <strong class="text-truncate fs-12  mt-1 mb-0 text-uppercase text-info" v-text="item.campo6">DV-01(PUERTA)</strong>
                                </div>
                                <div class="col-2 align-items-center px-1" style="text-align: center;">
                                    <p class="text-muted text-truncate fs-12  mt-1 mb-0 text-uppercase" v-text="item.campo4">FUNDACION UNIVERSITARIA COMPENSAR</p>
                                </div>
                                <div class="col-2">
                                    <div class="row">
                                        <div class="col-4  align-items-center px-1" style="text-align: center;">
                                            <p class="text-muted text-truncate fs-12  mt-1 mb-0 text-uppercase" v-text="FormatoNumero(item.campo10)">1</p>
                                        </div>
                                        <div class="col-4  align-items-center px-1" style="text-align: center;">
                                            <p class="text-muted text-truncate fs-12  mt-1 mb-0 text-uppercase" v-text="FormatoNumero(item.campo12)">24</p>
                                        </div>
                                        <div class="col-4  align-items-center px-1" style="text-align: center;">
                                            <p class="text-muted text-truncate fs-12  mt-1 mb-0 text-uppercase" v-text="CalcularAreaUnitaria(item.campo10, item.campo12)">240</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 ">
                                    <div class="row">
                                        <div class="col-6  align-items-center px-1" style="text-align: center;">
                                            <p class="text-muted text-truncate fs-12  mt-1 mb-0 text-uppercase" v-text="item.campo14">2</p>
                                        </div>
                                        <div class="col-6  align-items-center px-1" style="text-align: center;">
                                            <p class="text-muted text-truncate fs-12  mt-1 mb-0 text-uppercase" v-text="item.campo16">4,80</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 px-1" style="text-align: center;">
                                    <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase">19</p>
                                </div>
                                <div class="col-1 align-items-center px-1" style="text-align: center;">
                                    <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase ">17.671</p>
                                </div>
                                <div class="col-1 align-items-center px-1" style="text-align: center;">
                                    <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase ">$84.820</p>
                                </div>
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
<style>
    .select2-container .select2-selection--single {
        height: 22.5px !important;
        border-color: #ced4da !important;
    }

    .item_liquidacion:hover {
        background-color: #f3f6f9;
    }

    #select2-buscar_contrato-container {
        padding-top: 3px;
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

<script src="/js/global.js"></script>
<script src="/js/liquidacion_mano_obra/liquidacion_mano_obra.js"></script>
@stop