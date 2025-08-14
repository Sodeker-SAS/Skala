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
                                    {{-- <button class="btn btn-info btn-sm d-flex align-items-center" @click="AbrirModalImportar()"><i class="ri-file-upload-line"></i>&nbsp;Importar</button> --}}
                                    <button class="btn btn-success btn-sm" @click="AbrirModalImportar()"><i class="fas fa-plus"></i>&nbsp;Nuevo</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body border-bottom-dashed border-bottom">
                        <form>
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="search-box">
                                        <input type="text" class="form-control search" id="txt_busqueda_datatable" placeholder="Buscar" @keyup="BuscarPreciosTipologias()">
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
                                <th>Sistema</th>
                                <th>Tipología</th>
                                <th>Largo</th>
                                <th>Alto</th>
                                <th class="all"> Acciones</th>
                            </thead>
                            <tbody>
								<tr v-for="item in precios_tipologias">
									<td>@{{item.id}}</td>
									<td>@{{item.nombre_sistema}}</td>
									<td>@{{item.nombre_tipologia}}</td>
                                    <td>@{{item.minimo_largo}} mm - @{{item.maximo_largo}} mm</td>
                                    <td>@{{item.minimo_alto}} mm - @{{item.maximo_alto}} mm</td>
									<td>
										<a class="link-primary" style="margin-inline: 5px; cursor:pointer;" @click="MostrarPrecioTipologia(item.id,'ver')"><i class="ri-eye-line align-middle fs-16"></i></a>
										{{-- <a class="link-primary" style="margin-inline: 5px"><i class="ri-pencil-line align-middle fs-16"></i></a>
										<a class="link-danger" style="margin-inline: 5px"><i class="ri-delete-bin-6-line align-middle fs-16"></i></a> --}}
									</td>
								</tr>
                            </tbody>
                        </table>
                    </div>
            </div>

			<div class="modal fade" id="modal-importar" tabindex="-1" role="dialog" aria-labelledby="modal-importar" aria-hidden="true" style="width: 100% !important; ">
				<div class="modal-dialog" :class="btnMostrar == 'ver' ? 'modal-fullscreen' : 'modal-lg'">
					<div class="modal-content">
						<div class="modal-header pb-3 bg-light">
							<h5 class="modal-title">Precios Tipologías</h5>
							<button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
						</div>
						<div class="modal-body">
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <Label class="form-label">Sistema</Label>
                                    <select class="form-control select2" id="sel_sistema" style="width: 100%;" :disabled="btnMostrar == 'ver'">
                                        <option value="0">Seleccione...</option>
                                        <option v-for="sistema in sistemas" :value="sistema.id" v-text="sistema.descripcion"></option>
                                    </select>
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label">Tipología</label>
                                    <select class="form-control select2" id="sel_tipologia" style="width: 100%;" :disabled="btnMostrar == 'ver' || (registro.id_sistema == '' ||registro.id_sistema == null || registro.id_sistema == 0)">
                                        <option value="0">Seleccione...</option>
                                        <option v-for="tipologia in tipologias" :value="tipologia.id" v-text="tipologia.descripcion"></option>
                                    </select>
                                </div>
                            </div>
                            <div class="row" v-show="btnMostrar == 'ver'">
                                <div class="col-3 mb-3">
                                    <label class="form-label">Mínimo Largo <span class="text-muted">(mm)</span></label>
                                    <input type="number" class="form-control" v-model="registro.minimo_largo" placeholder="Mínimo Largo" :disabled="btnMostrar == 'ver'">
                                </div>
                                <div class="col-3 mb-3">
                                    <label class="form-label">Máximo Largo <span class="text-muted">(mm)</span></label>
                                    <input type="number" class="form-control" v-model="registro.maximo_largo" placeholder="Máximo Largo" :disabled="btnMostrar == 'ver'">
                                </div>
                                <div class="col-3 mb-3">
                                    <label class="form-label">Mínimo Alto <span class="text-muted">(mm)</span></label>
                                    <input type="number" class="form-control" v-model="registro.minimo_alto" placeholder="Mínimo Alto" :disabled="btnMostrar == 'ver'">
                                </div>
                                <div class="col-3 mb-3">
                                    <label class="form-label">Máximo Alto <span class="text-muted">(mm)</span></label>
                                    <input type="number" class="form-control" v-model="registro.maximo_alto" placeholder="Máximo Alto" :disabled="btnMostrar == 'ver'">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label class="form-label">Observaciones</label>
                                    <textarea class="form-control" v-model="registro.observaciones" rows="3" placeholder="Ingrese Observaciones" :disabled="btnMostrar == 'ver'"></textarea>
                                </div>
                            </div>
                            <div class="row" v-show="btnMostrar != 'ver'">
                                <div class="col-12 mb-3">
                                    <label class="form-label">Adjunto</label>
                                    <input type="file" id="file_archivo_precios_tipologias" name="file_archivo" class="dropify form-control" data-default-file accept=".xls,.xlsx,.xlsm" />
                                </div>
                            </div>
                            <div class="row " v-show="btnMostrar == 'ver'">
                                <div class="col-12 mb-3">
                                    {{-- <div class="table-responsive" style="overflow: auto; max-height: 500px; position: relative;">
                                        <table class="table nowrap dataTable mb-0" id="tabla-precios-tipologias"
                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead class="thead-light text-muted">
                                                <tr>
                                                    <th
                                                        style="position: sticky; top: 0; left: 0; z-index: 11; background: #f8f9fa; border: 1px solid #dee2e6; padding: 8px; text-align: center; white-space: nowrap;">
                                                    </th>
                                                    <th v-for="largo in largosUnicos" :key="largo"
                                                        style="position: sticky; top: 0; z-index: 10; background: #f8f9fa; border: 1px solid #dee2e6; padding: 8px; text-align: center; white-space: nowrap;">
                                                        @{{ FormatearNumeroMostrar(largo) }}
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="alto in altosUnicos" :key="alto">
                                                    <td
                                                        class="text-muted"
                                                        style="position: sticky; left: 0; z-index: 9;font-weight: bold; background: rgb(248, 249, 250);border: 1px solid rgb(222, 226, 230);padding: 8px; text-align: center; white-space: nowrap;">
                                                        @{{ FormatearNumeroMostrar(alto) }}
                                                    </td>
                                                    <td v-for="largo in largosUnicos" :key="largo"
                                                        style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">
                                                        @{{ mapaPrecios[alto] && mapaPrecios[alto][largo] ? FormatearNumeroMostrar(mapaPrecios[alto][largo]) : '0,00' }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div> --}}
                                    {{-- <div class="table-responsive" style="overflow: auto; max-height: 500px; position: relative;">
                                        <table class="table nowrap dataTable mb-0" id="tabla-precios-tipologias"
                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead class="thead-light text-muted">
                                                <tr>
                                                    <th
                                                        style="position: sticky; top: 0; left: 0; z-index: 11; background: #f8f9fa; border: 1px solid #dee2e6; padding: 8px; text-align: center; white-space: nowrap;">
                                                    </th>
                                                    <th v-for="(largo, colIndex) in largosUnicos" :key="largo"
                                                        :class="{ 'highlight-col': hoveredCol == colIndex }"
                                                        style="position: sticky; top: 0; z-index: 10; background: #f8f9fa; border: 1px solid #dee2e6; padding: 8px; text-align: center; white-space: nowrap;">
                                                        @{{ FormatearNumeroMostrar(largo) }}
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(alto, rowIndex) in altosUnicos" :key="alto">
                                                    <td class="text-muted"
                                                        :class="{ 'highlight-row': hoveredRow == rowIndex }"
                                                        style="position: sticky; left: 0; z-index: 9; font-weight: bold; background: #f8f9fa; border: 1px solid #dee2e6; padding: 8px; text-align: center; white-space: nowrap;">
                                                        @{{ FormatearNumeroMostrar(alto) }}
                                                    </td>
                                                    <td v-for="(largo, colIndex) in largosUnicos" :key="largo"
                                                        :class="{
                                                            'highlight-row': hoveredRow == rowIndex,
                                                            'highlight-col': hoveredCol == colIndex
                                                        }"
                                                        @mouseover="hoveredRow = rowIndex; hoveredCol = colIndex"
                                                        @mouseleave="hoveredRow = null; hoveredCol = null"
                                                        style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">
                                                        @{{ mapaPrecios[alto] && mapaPrecios[alto][largo] ? FormatearNumeroMostrar(mapaPrecios[alto][largo]) : '0,00' }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div> --}}
                                    <template>
                                        <div class="table-responsive" style="overflow: auto; max-height: 500px; position: relative;">
                                            <table class="table nowrap dataTable mb-0" id="tabla-precios-tipologias"
                                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead class="thead-light text-muted">
                                                <tr>
                                                <th
                                                    style="position: sticky; top: 0; left: 0; z-index: 11; background: #f8f9fa; border: 1px solid #dee2e6; padding: 8px; text-align: center; white-space: nowrap;">
                                                </th>
                                                <th v-for="(largo, colIndex) in largosUnicos" :key="largo"
                                                    style="position: sticky; top: 0; z-index: 10; background: #f8f9fa; border: 1px solid #dee2e6; padding: 8px; text-align: center; white-space: nowrap;">
                                                    @{{ FormatearNumeroMostrar(largo) }}
                                                </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(alto, rowIndex) in altosUnicos" :key="alto">
                                                <td class="text-muted"
                                                    style="position: sticky; left: 0; z-index: 9; font-weight: bold; background: #f8f9fa; border: 1px solid #dee2e6; padding: 8px; text-align: center; white-space: nowrap;">
                                                    @{{ FormatearNumeroMostrar(alto) }}
                                                </td>
                                                <td v-for="(largo, colIndex) in largosUnicos" :key="largo"
                                                    :class="{
                                                        'highlight-row': hoveredCell.row === rowIndex,
                                                        'highlight-col': hoveredCell.col === colIndex,
                                                        'highlight-cell': hoveredCell.row === rowIndex && hoveredCell.col === colIndex
                                                    }"
                                                    @mouseover="hoveredCell = { row: rowIndex, col: colIndex }"
                                                    @mouseleave="hoveredCell = { row: null, col: null }"
                                                    style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">
                                                    @{{ mapaPrecios[alto] && mapaPrecios[alto][largo] ? FormatearNumeroMostrar(mapaPrecios[alto][largo]) : '0,00' }}
                                                </td>
                                                </tr>
                                            </tbody>
                                            </table>
                                        </div>
                                    </template>
                                </div>
                            </div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancelar</button>
							<button type="button" class="btn btn-success btn-sm" v-show="btnMostrar != 'ver'" @click="ImportarPreciosTipologias()">Guardar</button>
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
        .highlight-row {
            background-color: rgba(0, 123, 255, 0.1) !important;
        }

        .highlight-col {
            background-color: rgba(40, 167, 69, 0.1) !important;
        }

        .highlight-cell {
            background-color: #ffe082 !important; /* amarillo suave */
            font-weight: bold;
            border: 2px solid #ff9800;
            z-index: 2;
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
    <script src="/js/precios_tipologias/tools.js"></script>
	<script src="/js/precios_tipologias/precios_tipologias.js"></script>
@stop