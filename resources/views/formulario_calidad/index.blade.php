@extends('layouts.velzon.master')
@section('title', 'Formulario Calidad')
@section('content_header')
    Listado Formulario Calidad
@stop
@section('content')
    <div  id="app">
        <div class="modal fade" id="modal_formulario_calidad" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="exampleModalLabel">Formulario Calidad</h5>
                        <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close" ></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Descripción</label>
                                <input type="text" v-model="registro.descripcion" class="form-control" placeholder="Ingrese Descripción" :disabled="btnMostrar == 'Ver'">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Sistema</label>
                                <select id="sel_sistemas" class="form-control" multiple="multiple" :disabled="btnMostrar == 'Ver'">
                                    <option :value="sistema.id" v-for="sistema in sistemas" v-text="sistema.descripcion"></option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Estado</label>
                                <select class="form-control" id="sel_estado" :disabled="btnMostrar == 'Ver'">
									<option value="1">Activo</option>
									<option value="0">Inactivo</option>
								</select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
						<button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" >Cerrar</button>
                        <button v-if="btnMostrar == 'Nuevo'" type="button" class="btn btn-success btn-sm" @click="GuardarFormularioCalidad()" >Guardar</button>
                        <button v-if="btnMostrar == 'Editar'" type="button" class="btn btn-success btn-sm" @click="ActualizarFormularioCalidad()" >Actualizar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header border-bottom-dashed">
                <div class="d-flex align-items-center">
                    <h3 class="card-title mb-0 flex-grow-1">Formulario Calidad</h3>
                    <div class="flex-shrink-0">
                        <div class="d-flex gap-2 flex-wrap align-items-center">
                            <div class="dropdown card-header-dropdown d-flex align-items-center flex-shrink-0">
                                <a class="text-reset dropdown-btn d-flex align-items-center p-0 text-nowrap"
                                    href="#"
                                    data-bs-toggle="dropdown"
                                    aria-haspopup="true"
                                    aria-expanded="false">
                                    <span class="fw-semibold text-uppercase fs-12 me-1 d-none d-sm-inline">Filtrar por sistema:</span>
                                    <span class="text-muted text-uppercase text-nowrap">
                                        @{{ filtroSistemaLabel }} <i class="ri-arrow-down-s-line ms-1"></i>
                                    </span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end" style="max-height: 280px; overflow-y: auto;">
                                    <a class="dropdown-item text-uppercase" href="#" @click.prevent="setFiltroSistema('todos', 'Todos')">Todos</a>
                                    <a class="dropdown-item text-uppercase" href="#" @click.prevent="setFiltroSistema('sin_definir', 'Sin definir')">Sin definir</a>
                                    <a class="dropdown-item text-uppercase" href="#"
                                        v-for="sistema in sistemas"
                                        :key="sistema.id"
                                        @click.prevent="setFiltroSistema(String(sistema.id), sistema.descripcion)"
                                        v-text="sistema.descripcion"></a>
                                </div>
                            </div>
                            <button class="btn btn-success btn-sm" @click="Nuevo()"><i class="fas fa-plus"></i>&nbsp;Nuevo</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body border-bottom-dashed border-bottom">
				<div class="row">
					<div class="col-12">
						<div class="search-box">
							<input type="text" class="form-control search" id="txt_busqueda_formulario_calidad" placeholder="Buscar" @keyup="BuscarFormularioCalidad()">
							<i class="ri-search-line search-icon"></i>
						</div>
					</div>
				</div>
            </div>
            <div style="padding: 1%;" >
                <div class="table-responsive">
                    <table id="tabla_formulario_calidad" class="table table-hover table-sm nowrap dataTable mb-0 table-striped" style="border-collapse: collapse; border-spacing: 0px; width: 100%;">
                        <thead class = "text-muted bg-light">
                            <tr>
                                <th scope="col">Código</th>
                                <th scope="col">Descripción</th>
                                <th scope="col">Sistema</th>
                                <th scope="col">Estado</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="item in formulario_calidad">
                                <td class="text-uppercase" v-text="item.id" ></td>
                                <td class="text-uppercase" v-text="item.descripcion" ></td>
                                <td class="text-uppercase" v-text="nombresSistemas(item)"></td>
                                <td class="text-uppercase">
									<span v-if="item.estado == 1" class="badge badge-soft-success">Activo</span>
									<span v-if="item.estado == 0" class="badge badge-soft-danger">Inactivo</span>
								</td>
                                <td>
                                    <div class="hstack gap-3 fs-15">
                                        <a class="link-primary" title="Ver" @click="MostrarFormularioCalidad(item.id, 'Ver')"><i class=" ri-eye-line" style="cursor: pointer;"></i></a>
                                        <a class="link-primary" title="Editar" @click="MostrarFormularioCalidad(item.id, 'Editar')"><i class=" ri-pencil-line" style="cursor: pointer;"></i></a>
                                        {{-- <a class="link-danger" title="Eliminar" @click="EliminarFormularioCalidad(item.id)"><i class="ri-delete-bin-5-line" style="cursor: pointer;"></i></a> --}}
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
	<script src="/js/formulario_calidad/formulario_calidad.js"></script>
@stop