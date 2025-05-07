@extends('layouts.velzon.master')
@section('title', 'Precios Tipologías')
@section('content_header')
    Listado Precios Tipologías
@stop
@section('content')
    <div  id="app">
        <div id="pagina_principal">

            <div class="card">
                    <div class="card-header border-bottom-dashed">
                        <div class="d-flex align-items-center">
                            <h3 class="card-title mb-0 flex-grow-1">Precios Tipologías</h3>
                            <div class="flex-shrink-0">
                                <div class="d-flex gap-2 flex-wrap">
                                    <button class="btn btn-info btn-sm d-flex align-items-center" @click="AbrirModalImportar()"><i class="ri-file-upload-line"></i>&nbsp;Importar</button>
                                    <button class="btn btn-success btn-sm"><i class="fas fa-plus"></i>&nbsp;Nuevo</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body border-bottom-dashed border-bottom">
                        <form>
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="search-box">
                                        <input type="text" class="form-control search" id="txt_busqueda_datatable" placeholder="Buscar">
                                        <i class="ri-search-line search-icon"></i>
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>

                    <div style="padding: 1%; ">
                        <table class="table nowrap dataTable mb-0" style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="tabla-precios-tipologias">
                            <thead class="thead-light text-muted">
                                <th>Código</th>
                                <th>Tipología</th>
                                <th>Sistema</th>
                                <th>Largo</th>
                                <th>Ancho</th>
                                <th class="all"> Acciones</th>
                            </thead>
                            <tbody>
								{{-- <tr v-for="reg in sistemas">
									<td>@{{reg.id}}</td>
									<td>@{{reg.descripcion}}</td>

									<td>

										<a class="link-primary" @click="Mostrar(reg.id,'ver')" href="#!" style="margin-inline: 5px"><i class="ri-eye-line align-middle fs-16"></i></a>
										<a class="link-primary" @click="Mostrar(reg.id,'editar')" href="#!" style="margin-inline: 5px"><i class="ri-pencil-line align-middle fs-16"></i></a>
										<a class="link-danger" @click="Eliminar(reg.id)" href="#!" style="margin-inline: 5px"><i class="ri-delete-bin-6-line align-middle fs-16"></i></a>
									</td>
								</tr> --}}
                            </tbody>
                        </table>
                    </div>
            </div>

			<div class="modal fade" id="modal-importar" tabindex="-1" role="dialog" aria-labelledby="modal-importar" aria-hidden="true" style="width: 100% !important; ">
				<div class="modal-dialog modal-lg">
					<div class="modal-content">
						<div class="modal-header pb-3 bg-light">
							<h5 class="modal-title">Precios Tipologías</h5>
							<button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
						</div>
						<div class="modal-body">
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <Label class="form-label">Sistema</Label>
                                    <select class="form-control select2" id="sel_sistema" style="width: 100%;">
                                        <option value="0">Seleccione...</option>
                                    </select>
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label">Tipología</label>
                                    <select class="form-control select2" id="sel_tipologia" style="width: 100%;">
                                        <option value="0">Seleccione...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-3 mb-3">
                                    <label class="form-label">Mínimo Largo</label>
                                    <input type="text" class="form-control" v-model="registro.minimo_largo" placeholder="Mínimo Largo">
                                </div>
                                <div class="col-3 mb-3">
                                    <label class="form-label">Máximo Largo</label>
                                    <input type="text" class="form-control" v-model="registro.maximo_largo" placeholder="Máximo Largo">
                                </div>
                                <div class="col-3 mb-3">
                                    <label class="form-label">Mínimo Alto</label>
                                    <input type="text" class="form-control" v-model="registro.minimo_alto" placeholder="Mínimo Alto">
                                </div>
                                <div class="col-3 mb-3">
                                    <label class="form-label">Máximo Alto</label>
                                    <input type="text" class="form-control" v-model="registro.maximo_alto" placeholder="Máximo Alto">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label class="form-label">Adjunto</label>
                                    <input type="file" id="file_archivo_precios_tipologias" name="file_archivo" class="dropify form-control" data-default-file accept=".xls,.xlsx,.xlsm" />
                                </div>
                            </div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancelar</button>
							<button type="button" class="btn btn-success btn-sm" @click="ImportarPreciosTipologias()">Guardar</button>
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
	<script src="/js/precios_tipologias/precios_tipologias.js"></script>
@stop