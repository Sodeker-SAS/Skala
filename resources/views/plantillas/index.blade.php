@extends('layouts.velzon.master')
@section('title', 'Plantillas')
@section('content_header')
    Plantillas
@stop
@section('content')
    <div  id="app">
        <!-- modal -->
        <div class="modal fade" id="modal_plantillas" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="exampleModalLabel">Plantilla</h5>
                        <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close" @click="CerrarModal()"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <div class="mb-3">
                                <label class="form-label">Responsable</label>
                                <input type="text" v-model="registroPlantilla.responsable" class="form-control accion" placeholder="Ingrese Responsable">
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Prefijo</label>
                            <input type="text" v-model="registroPlantilla.prefijo" class="form-control accion" placeholder="Ingrese Prefijo">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Porcentaje Desperdicio</label>
                            <input type="text" id="porcentaje_desperdicio" class="form-control accion" placeholder="Ingrese Porcentaje Desperdicio" @input="formatInputMiles($event, registroPlantilla, 'porcentaje_desperdicio', true)">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Porcentaje Ruptura</label>
                            <input type="text" id="porcentaje_ruptura" class="form-control accion" placeholder="Ingrese Procentaje Ruptura" @input="formatInputMiles($event, registroPlantilla, 'porcentaje_ruptura', true)">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Condiciones</label>
                            <div v-show="btnMostrar != 'ver'">
                                <textarea id="editor_plantillas"></textarea>
                            </div>
                            <p v-show="btnMostrar == 'ver'" v-html="registroPlantilla.condiciones"></p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button v-if="btnMostrar != 'ver' && btnMostrar != 'editar'" type="button" class="btn btn-success btn-sm"  @click="GuardarPlantilla()">Guardar</button>
                        <button v-if="btnMostrar == 'editar'" id="btn_actualizar" type="button" class="btn btn-success btn-sm" @click="ActualizarPlantilla()">Actualizar</button>
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" @click="CerrarModal()">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header border-bottom-dashed">
                <div class="d-flex align-items-center">
                    <h3 class="card-title mb-0 flex-grow-1">Plantillas</h3>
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
                                <input type="text" class="form-control search" id="txt_busqueda_plantilla" placeholder="Buscar" @input="BuscarPlantilla()">
                                <i class="ri-search-line search-icon"></i>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div style="padding: 1%;" id="plantillas">
                <div id="table_plantillas" class="table-responsive">
                    <table id="tabla_plantillas" class="table table-hover table-sm nowrap dataTable mb-0 table-striped" style="border-collapse: collapse; border-spacing: 0px; width: 100%;">
                        <thead class = "text-muted bg-light">
                            <tr>
                                <th scope="col">Código</th>
                                <th scope="col">Responsable</th>
                                <th scope="col">Prefijo</th>
                                <!-- <th scope="col">Condiciones</th> -->
                                <th scope="col">Porcentaje Desperdicio</th>
                                <th scope="col">Porcentaje Ruptura</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="item in plantillas">
                                <td class="text-uppercase" v-text="item.id"></td>
                                <td class="text-uppercase" v-text="item.responsable"></td>
                                <td class="text-uppercase" v-text="item.prefijo"></td>
                                <!-- <td class="text-uppercase" v-text="item.condiciones"></td> -->
                                <td class="text-uppercase" v-text="FormatoNumeroConMilesDecimales(item.porcentaje_desperdicio)"></td>
                                <td class="text-uppercase" v-text="FormatoNumeroConMilesDecimales(item.porcentaje_ruptura)"></td>
                                <td>
                                    <div class="hstack gap-3 fs-15">
                                        <a class="link-primary" @click="MostrarPlantilla(item.id, 'ver')"><i class=" ri-eye-line" style="cursor: pointer;"></i></a>
                                        <a class="link-primary" @click="MostrarPlantilla(item.id, 'editar')"><i class=" ri-pencil-line" style="cursor: pointer;"></i></a>
                                        <a class="link-danger" @click="EliminarPlantilla(item.id)"><i class="ri-delete-bin-5-line" style="cursor: pointer;"></i></a>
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

<style>
    .ck-button[data-cke-tooltip-text="Increase indent"],
    .ck-button[data-cke-tooltip-text="Decrease indent"],
    .ck-button[data-cke-tooltip-text="Insert image"],
    .ck-button[data-cke-tooltip-text="Insert media"],
    .ck-button[data-cke-tooltip-text="Link (⌘K)"],
    .ck-button[data-cke-tooltip-text="Italic (⌘I)"],
    .ck-button[data-cke-tooltip-text="Italic (Ctrl+I)"],
    .ck-button[data-cke-tooltip-text="Numbered List"],
    .ck-button[data-cke-tooltip-text="Heading"],
    .ck-button[data-cke-tooltip-text="Block quote"],
    .ck-button[data-cke-tooltip-text="Insert table"],
    .ck-button[data-cke-tooltip-text="Undo (⌘Z)"],
    .ck-button[data-cke-tooltip-text="Undo (Ctrl+Z)"],
    .ck-button[data-cke-tooltip-text="Link (Ctrl+K)"],
    .ck-button[data-cke-tooltip-text="Redo (⌘Y)"],
    .ck-button[data-cke-tooltip-text="Redo (Ctrl+Y)"]
    {
        display: none !important;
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
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropify/0.2.2/js/dropify.min.js"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/37.0.0/classic/ckeditor.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/cleave.js/1.0.2/cleave.min.js" integrity="sha512-SvgzybymTn9KvnNGu0HxXiGoNeOi0TTK7viiG0EGn2Qbeu/NFi3JdWrJs2JHiGA1Lph+dxiDv5F9gDlcgBzjfA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>


<script src="/js/global.js"></script> 
<script src="/js/plantillas/plantillas.js"></script> 
@stop