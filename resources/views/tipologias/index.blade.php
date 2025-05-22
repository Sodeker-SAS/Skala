@extends('layouts.velzon.master')
@section('title', 'Tipologías')
@section('content_header')
    Listado Tipologías
@stop
@section('content')
    <div  id="app">
        <!-- modal -->
        <div class="modal fade" id="modal_tipologias" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="exampleModalLabel">Tipología</h5>
                        <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close" @click="CerrarModal()"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <div class="mb-3">
                                <label class="form-label">Descripción</label>
                                <input type="text" v-model="registroTipologia.descripcion" class="form-control accion" placeholder="Ingrese Descripción">
                            </div>
                            <!-- <div class="mb-3">
                                <label class="form-label" for="">Estado</label>
                                <select class="form-control" name="" id="select_estado">
                                    <option value="1">Activo</option>
                                    <option value="0">Inactivo</option>
                                </select>
                            </div> -->
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button v-if="btnMostrar != 'ver' && btnMostrar != 'editar'" type="button" class="btn btn-success btn-sm"  @click="GuardarTipologia()">Guardar</button>
                        <button v-if="btnMostrar == 'editar'" id="btn_actualizar" type="button" class="btn btn-success btn-sm" @click="ActualizarTipologia()">Actualizar</button>
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" @click="CerrarModal()">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header border-bottom-dashed">
                <div class="d-flex align-items-center">
                    <h3 class="card-title mb-0 flex-grow-1">Tipologías</h3>
                    <div class="flex-shrink-0">
                        <div class="d-flex gap-2 flex-wrap">
                            <button class="btn btn-success btn-sm" @click="Nuevo()"><i class="fas fa-plus"></i>&nbsp;Nuevo</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body border-bottom-dashed border-bottom">
                <form>
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="search-box">
                                <input type="text" class="form-control search" id="txt_busqueda_tipologia" placeholder="Buscar" @input="BuscarTipologia()">
                                <i class="ri-search-line search-icon"></i>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div style="padding: 1%;" id="tipologias">
                <div id="table_tipologias" class="table-responsive">
                    <table id="tabla_tipologias" class="table table-hover table-sm nowrap dataTable mb-0 table-striped" style="border-collapse: collapse; border-spacing: 0px; width: 100%;">
                        <thead class = "text-muted bg-light">
                            <tr>
                                <th scope="col">Código</th>
                                <th scope="col">Descripción</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="item in tipologias">
                                <td class="text-uppercase" v-text="item.id" ></td>
                                <td class="text-uppercase" v-text="item.descripcion" ></td>
                                <td>
                                    <div class="hstack gap-3 fs-15">
                                        <a class="link-primary" @click="MostrarTipologia(item.id, 'ver')"><i class=" ri-eye-line" style="cursor: pointer;"></i></a>
                                        <a class="link-primary" @click="MostrarTipologia(item.id, 'editar')"><i class=" ri-pencil-line" style="cursor: pointer;"></i></a>
                                        <a class="link-danger" @click="EliminarTipologia(item.id, item.url_adjunto)"><i class="ri-delete-bin-5-line" style="cursor: pointer;"></i></a>
                                        <!-- <a v-if="item.estado!=0" class="link-danger" @click="CambiarEstadoProcesos(item.id)"><i class="ri-close-circle-line" style="cursor: pointer;"></i></a> -->
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop
@section('css')   
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" /> 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropify/0.2.2/css/dropify.min.css" />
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropify/0.2.2/js/dropify.min.js"></script>

<script src="/js/global.js"></script> 
<script src="/js/tipologias/tipologias.js"></script> 
@stop