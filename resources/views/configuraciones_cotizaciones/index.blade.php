@extends('layouts.velzon.master')
@section('title', 'Configuraciones')
@section('content_header')
    Listado Configuraciones
@stop
@section('content')
    <div  id="app">
        <div class="modal fade" id="modal_configuracion" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="exampleModalLabel">Configuración</h5>
                        <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close" @click="CerrarModal()"></button>
                    </div>
                    <div class="modal-body">
						<div class="row">
							<div class="col-6 mb-3">
								<label for="txt_codigo" class="form-label">Código</label>
								<input type="text" class="form-control " id="txt_codigo" v-model="registro.codigo" :disabled="btnMostrar == 'ver'" placeholder="Ingrese Código">
							</div>
							<div class="col-6 mb-3">
								<label for="sel_zona" class="form-label">Zona</label>
								<select class="form-control select2" id="sel_zona" :disabled="btnMostrar == 'ver'" style="width: 100%;">
									<option value="0">Seleccione...</option>
									{{-- <option v-for="zona in zonas" :value="zona.id" v-text="zona.nombre"></option> --}}
									<option value="1" v-text="'Zona 1'"></option>
								</select>
							</div>
						</div>
						<div class="row">
							<div class="col-6 mb-3">
								<label for="sel_tipo_iva" class="form-label">Tipo Iva</label>
								<select class="form-control select2" id="sel_tipo_iva" :disabled="btnMostrar == 'ver'" style="width: 100%;">
									<option value="0">Seleccione...</option>
									{{-- <option v-for="iva in ivas" :value="iva.id" v-text="iva.nombre"></option> --}}
									<option value="1" v-text="'IVA 1'"></option>
								</select>
							</div>
							<div class="col-6 mb-3">
								<label for="sel_rango" class="form-label">Rango</label>
								<select class="form-control select2" id="sel_rango" :disabled="btnMostrar == 'ver'" style="width: 100%;">
									<option value="0">Seleccione...</option>
									{{-- <option v-for="rango in rangos" :value="rango.id" v-text="rango.nombre"></option> --}}
									<option value="1" v-text="'Rango 1'"></option>
								</select>
							</div>
						</div>
						<div class="row">
							<div class="col-12 mb-3">
								<label for="txt_descripcion" class="form-label">Descripción</label>
								<textarea class="form-control" id="txt_descripcion" v-model="registro.descripcion" :disabled="btnMostrar == 'ver'" rows="3" placeholder="Ingrese Descripción"></textarea>
							</div>
						</div>
						<div class="row">
							<div class="col-12 mb-3">
								<div class="d-flex justify-content-between align-items-center mb-2">
									<label class="form-label mb-0">Detalles</label>
									<button type="button" class="btn btn-sm btn-soft-primary d-flex align-items-center" @click="AgregarDetalle()">
										<i class="ri-add-line me-1"></i>Agregar
									</button>
								</div>
								<div id="table_configuraciones_cotizaciones_lines" class="table-responsive">
									<table id="tabla_sistemas" class="table table-hover table-sm nowrap dataTable mb-0 table-striped" style="border-collapse: collapse; border-spacing: 0px; width: 100%;">
										<thead class = "text-muted bg-light">
											<tr>
												<th scope="col">No.</th>
												<th scope="col">Rubro</th>
												<th scope="col">Porcentaje</th>
												<th scope="col" class="text-center">¿Opcional?</th>
												<th scope="col" class="text-center">Acciones</th>
											</tr>
										</thead>
										<tbody>
											<tr v-for="(item, index) in configuraciones_cotizaciones_lines">
												<td class="text-uppercase align-middle" v-text="index + 1"></td>
												<td>
													<select class="form-select select2" :id="'sel_rubros'+index":disabled="btnMostrar == 'ver'" style="width: 100%;">
														<option value="">Seleccione...</option>
														{{-- <option v-for="rubro in rubros" :value="rubro.id" v-text="rubro.nombre"></option> --}}
													</select>
												</td>
												<td>
													<input type="number" class="form-control" v-model="item.porcentaje" :disabled="btnMostrar == 'ver'" placeholder="Ingrese Porcentaje">
												</td>
												<td class="align-middle">
													<div class="form-check form-check-success text-center">
														<input class="form-check-input fs-16" type="checkbox" id="formCheck8" >
													</div>
												</td>
												<td class="text-center align-middle">
													<button class="btn btn-soft-danger btn-sm" @click="EliminarDetalle(index)" v-show="btnMostrar != 'ver'">
														<i class="ri-delete-bin-5-line fs-16"></i>
													</button>
												</td>
											</tr>
										</tbody>
									</table>
								</div>
							</div>
						</div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cerrar</button>
                        <button v-if="btnMostrar == 'nuevo'" type="button" class="btn btn-success btn-sm"  @click="GuardarSistema()">Guardar</button>
                        <button v-if="btnMostrar == 'editar'" id="btn_actualizar" type="button" class="btn btn-success btn-sm" @click="ActualizarSistema()">Actualizar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header border-bottom-dashed">
                <div class="d-flex align-items-center">
                    <h3 class="card-title mb-0 flex-grow-1">Configuraciones</h3>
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
                                <input type="text" class="form-control search" id="txt_busqueda_sistema" placeholder="Buscar" @input="BuscarSistema()">
                                <i class="ri-search-line search-icon"></i>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div style="padding: 1%;">
                <div class="table-responsive">
                    <table id="tabla_configuraciones" class="table table-hover table-sm nowrap dataTable mb-0 table-striped" style="border-collapse: collapse; border-spacing: 0px; width: 100%;">
                        <thead class = "text-muted bg-light">
                            <tr>
                                <th scope="col">Código</th>
                                <th scope="col">Fecha Creación</th>
                                <th scope="col">Zona</th>
                                <th scope="col">Tipo Iva</th>
                                <th scope="col">Descripción</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="item in configuraciones_cotizaciones">
                                <td class="text-uppercase" v-text="item.id" ></td>
                                <td class="text-uppercase" v-text="item.created_at" ></td>
                                <td class="text-uppercase" v-text="item.nombre_zona" ></td>
                                <td class="text-uppercase" v-text="item.nombre_tipo_iva" ></td>
                                <td class="text-uppercase" v-text="item.descripcion" ></td>
                                <td>
                                    <div class="hstack gap-3 fs-15">
                                        <a class="link-primary" @click="MostrarSistema(item.id, 'ver')"><i class=" ri-eye-line" style="cursor: pointer;"></i></a>
                                        <a class="link-primary" @click="MostrarSistema(item.id, 'editar')"><i class=" ri-pencil-line" style="cursor: pointer;"></i></a>
                                        <a class="link-danger" @click="EliminarSistema(item.id, item.url_adjunto)"><i class="ri-delete-bin-5-line" style="cursor: pointer;"></i></a>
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
<script src="/js/configuraciones_cotizaciones/configuraciones_cotizaciones.js"></script>
@stop