@extends('layouts.velzon.master')
@section('title', 'Control Corte')
@section('content_header')
    Listado Control Corte
@stop
@section('content')
<div  id="app">
    <div id="pagina_principal">
        <div id="vista-principal-pc">
            <div id="barraSuperior" class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center">
					<a style="cursor: pointer" @click="Volver()" v-show="btnMostrar == 'Ver'"><i class="ri ri-arrow-left-s-line fs-20"></i></a>
                    <h4 class="mb-2 mt-2" style="margin-left: 15px;">
                        Control Corte
                    </h4>
                    </div>
                </div>
            </div>
			<div id="listado-control-corte">
				<div class="card mb-1">
					<div class="row">
						<div class="col-9">
							<div class="d-flex justify-content-between align-items-center">
								<ul role="tablist" class="nav nav-tabs nav-tabs-custom nav-success mb-0 flex-grow-1">
									<li role="presentation" class="nav-item">
										<a id="todos" data-bs-toggle="tab" href="#hometodos" role="tab" aria-selected="false" tabindex="-1" class="nav-link All py-3" @click="CambiarNav('todos')" :class="{ 'active': estadoActivo == 'todos' }">
											<i class="ri-apps-2-line me-1 align-bottom"></i>&nbsp;Todos &nbsp;
											<span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1" v-text="control_corteold.length"></span>
										</a>
									</li>
									<li role="presentation" class="nav-item">
										<a id="creado" data-bs-toggle="tab" href="#home1creado" role="tab" aria-selected="false" tabindex="-1" class="nav-link All py-3" @click="CambiarNav('creado')" :class="{ 'active': estadoActivo == 'creado' }">
											<i class="ri-add-circle-line me-1 align-bottom"></i>&nbsp;Creado &nbsp;
											<span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1" v-text="control_corteold.filter((item) => item.estado == 1).length"></span>
										</a>
									</li>
									<li role="presentation" class="nav-item">
										<a id="en-curso" data-bs-toggle="tab" href="#home2en-proceso" role="tab" aria-selected="false" tabindex="-1" class="nav-link All py-3" @click="CambiarNav('en_proceso')" :class="{ 'active': estadoActivo == 'en_proceso' }">
											<i class="ri-time-line me-1 align-bottom"></i>&nbsp;En Proceso &nbsp;
											<span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1" v-text="control_corteold.filter((item) => item.estado == 2).length"></span>
										</a>
									</li>
									<li role="presentation" class="nav-item">
										<a id="finalizado" data-bs-toggle="tab" href="#home3finalizado" role="tab" aria-selected="false" tabindex="-1" class="nav-link All py-3" @click="CambiarNav('finalizado')" :class="{ 'active': estadoActivo == 'finalizado' }">
											<i class="ri-checkbox-circle-line me-1 align-bottom"></i>&nbsp;Finalizado &nbsp;
											<span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1" v-text="control_corteold.filter((item) => item.estado == 3).length"></span>
										</a>
									</li>
								</ul>
							</div>
						</div>
						<div class="col-3 text-end pt-2 px-4 mt-1">
						</div>
					</div>
				</div>
				<div class="card">
					<div class="card-body px-1 pt-0">
						<div id="tabla-control-corte">
							<div class="row border-bottom mx-1 px-0 ">
								<div class="col-2 mt-2 pb-2 pt-2" style="left: 0">
									<div class="row">
										<div class="col-2 d-flex align-items-center justify-content-center px-0">
											<div class="form-check mt-0">
												<input class="form-check-input check-tamano" type="checkbox">
											</div>
										</div>
										<div class="col-10 d-flex align-items-center">
											<h6 class="mb-0">Consecutivo</h6>
										</div>
									</div>
								</div>
								<div class="col-2 mt-2 pb-2 pt-2  d-flex align-items-center">
									<h6 class="mb-0">Fecha Creación</h6>
								</div>
								<div class="col-4 mt-2 pb-2 pt-2  d-flex align-items-center">
									<h6 class="mb-0" >Radicado</h6>
								</div>
								<div class="col-3 mt-2 pb-2 pt-2  d-flex align-items-center">
									<h6 class="mb-0">Acabado</h6>
								</div>
								<div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center">
									<h6 class="mb-0">Estado</h6>
								</div>
							</div>
							<div class="row border-bottom card-radicado mx-1 px-0" v-for="(item, index) in control_corte" style="cursor: pointer;" @click="MostrarControlCorte(item.id)">
								<div class="col-2 sticky-column py-2">
									<div class="row">
										<div class="col-2 px-0 d-flex align-items-center justify-content-center">
											<div class="form-check mt-0">
												<input class="form-check-input check-tamano" type="checkbox" >
											</div>
										</div>
										<div class="col-10 align-items-center" style="cursor: pointer;">
											<h5 class="fs-13 text-truncate my-2 text-info" v-text="item.consecutivo"></h5>
										</div>
									</div>
								</div>
								<div class="col-2 align-items-center py-2">
									<p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="item.created_at" style="cursor:pointer;"></p>
								</div>
								<div class="col-4 align-items-center py-2" style="cursor:pointer;">
									<div class="d-flex flex-grow-1 overflow-hidden">
										<div>
											<h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado" style="cursor: pointer" v-text="item.consecutivo_radicado">-- consecutivo radicado --</h5>
											<p id="obra" class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="item.nombre_obra" >-- nombre obra --</p>
										</div>
									</div>
								</div>
								<div class="col-3 align-items-center py-2">
									<p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="item.acabado" style="cursor:pointer;"></p>
								</div>
								<div class="col-1 align-items-center py-2">
									<span class="badge bg-soft-info my-2  text-info" v-show="item.estado == 1">Creado</span>
									<span class="badge bg-soft-warning my-2 text-warning" v-show="item.estado == 2">En Proceso</span>
									<span class="badge bg-soft-success my-2 text-success" v-show="item.estado == 3">Finalizado</span>
									<span class="badge bg-soft-dark my-2 text-dark" v-show="item.estado == 4">Borrador</span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div id="listado-control-corte-lines"style="display:none;">
				<div class="card mb-1">
					<div class="card-body">
						<div class="row">
							<div class="col-2 align-content-center">
								<div class="row">
									<div class="col-12">
										<h6 class="mb-0" >Consecutivo No:</h6>
									</div>
									<div class="col-12">
										<p class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0" v-text="registro.consecutivo"></p>
									</div>
								</div>
							</div>
							<div class="col-2 align-content-center">
								<div class="row">
									<div class="col-12">
										<h6 class="mb-0">Fecha Creación:</h6>
									</div>
									<div class="col-12">
										<p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" v-text="registro.created_at"></p>
									</div>
								</div>
							</div>
							<div class="col-2 align-content-center">
								<div class="row">
									<div class="col-12">
										<h6 class="mb-0">Radicado:</h6>
									</div>
									<div class="col-12">
										<p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" v-text="registro.consecutivo_radicado"></p>
									</div>
								</div>
							</div>
							<div class="col-3 align-content-center">
								<div class="row">
									<div class="col-12">
										<h6 class="mb-0">Obra:</h6>
									</div>
									<div class="col-12">
										<p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" v-text="registro.nombre_obra"></p>
									</div>
								</div>
							</div>
							<div class="col-3 align-content-center">
								<div class="row">
									<div class="col-12">
										<h6 class="mb-0" >Acabado:</h6>
									</div>
									<div class="col-12">
										<p class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0" v-text="registro.acabado"></p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="card">
					<div class="card-header border-bottom-dashed">
						<div class="d-flex align-items-center">
							<div class="d-flex justify-content-between align-items-center" >
								<button type="button" @click="CambiarNavDetallesOrden('recepcion')" :class="['btn rounded-pill btn-light waves-effect me-1', { activeBtnFinalizado: navDetallesOrden == 'recepcion' }]">
									Recibir Para Cortar
									<span class="badge bg-danger ms-1">@{{ totalRecibirParaCortar }}</span>
								</button>
								<button type="button" @click="CambiarNavDetallesOrden('cortado')" :class="['btn rounded-pill btn-light waves-effect', { activeBtnFinalizado: navDetallesOrden == 'cortado' }]">
									Enviar Cortadas
									<span class="badge bg-danger ms-1">@{{ totalEnviarCortadas }}</span>
								</button>
							</div>
						</div>
					</div>
					<div class="card-body px-1 pt-0">
						<div class="row border-bottom mx-1 px-0 ">
							<div class="col-3 mt-2 pb-2 pt-2 align-items-center">
								<div class="row">
									<div class="col-6">
										<h6 class="mb-0">Referencia</h6>
									</div>
									<div class="col-6">
										<h6 class="mb-0 text-center">Metros Lineales</h6>
									</div>
								</div>
							</div>
                            <div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
                                <h6 class="mb-0"v-text="navDetallesOrden == 'recepcion' ? 'Cantidad' : 'Recibidas'"></h6>
                            </div>
                            <div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
                                <h6 class="mb-0" v-text="navDetallesOrden == 'recepcion' ? 'Recibidas' : 'Enviadas'"></h6>
                            </div>
                            <div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
                                <h6 class="mb-0">Faltantes</h6>
                            </div>
                            <div class="col-2 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
                                <h6 class="mb-0">Estado</h6>
                            </div>
                            <div class="col-3 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
                                <h6 class="mb-0">Observaciones</h6>
                            </div>
                            <div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
                                <h6 class="mb-0">Acciones</h6>
                            </div>
                        </div>
						<div class="row border-bottom card-radicado mx-1 px-0" v-for="(item, index) in control_corte_lines">
							<div class="col-3 py-2">
								<div class="row">
									<div class="col-6">
										<p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="item.referencia_perfil" ></p>
									</div>
									<div class="col-6">
										<p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="FormatearNumeroMostrar(item.metros_lineales)"></p>
									</div>
								</div>
							</div>
							<div class="col-1 py-2 text-center" v-if="navDetallesOrden == 'recepcion'">
								<p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="FormatearNumeroMostrar(item.cantidad)"></p>
							</div>
							<div class="col-1 py-2 text-center" v-if="navDetallesOrden == 'recepcion'">
								<p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="FormatearNumeroMostrar(item.total_recibe_corte)"></p>
							</div>
							<div class="col-1 py-2 text-center" v-if="navDetallesOrden == 'recepcion'">
								<p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="isNaN(item.cantidad - item.total_recibe_corte) ? '0' : FormatearNumeroMostrar(item.cantidad - item.total_recibe_corte)"></p>
							</div>
							<div class="col-1 py-2 text-center" v-if="navDetallesOrden == 'cortado'">
								<p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="FormatearNumeroMostrar(item.total_recibe_corte)"></p>
							</div>
							<div class="col-1 py-2 text-center" v-if="navDetallesOrden == 'cortado'">
								<p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="FormatearNumeroMostrar(item.total_cortado)"></p>
							</div>
							<div class="col-1 py-2 text-center" v-if="navDetallesOrden == 'cortado'">
								<p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0"  v-text="isNaN(item.total_recibe_corte - item.total_cortado) ? '0' : FormatearNumeroMostrar(item.total_recibe_corte - item.total_cortado)"></p>
							</div>
                            <div class="col-2 py-2 text-center">
								<span class="badge border mt-2 mb-0 text-uppercase" :class="estadosActividadClass[!item.estado_recibe_corte ? 'creado' : item.estado_recibe_corte == 1 ? 'en_proceso' : 'finalizado']" title="Recibe Corte">Recepción</span>
                                <span  class="badge border mt-2 mb-0 text-uppercase" :class="estadosActividadClass[!item.estado_cortado ? 'creado' : item.estado_cortado == 1 ? 'en_proceso' : 'finalizado']" title="En Pintura">Cortado</span>
                            </div>
							<div class="col-3 py-2 text-center">
								<input v-if="registro.estado != 3" type="text" class="form-control form-control-sm mt-2" v-model="item.observaciones" @input="GuardarObservacioneControlCorte(item.id,item.observaciones)">
								<p v-else class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="item.observaciones"></p>
							</div>
							<div class="col-1 text-center py-2 d-flex align-items-center justify-content-center">
								<button class="btn btn-soft-danger btn-sm me-2" @click="AbrirOffcanvasRecibirParcialesCorte(item)"
									v-show="(navDetallesOrden == 'recepcion' && item.estado_recibe_corte != 2) ||
									(navDetallesOrden == 'cortado' && item.estado_cortado != 2 &&
									(item.estado_recibe_corte == 2 || (item.estado_recibe_corte == 1 && item.total_recibe_corte > item.total_cortado)))"
									>
									<i class="ri-close-fill fs-15"></i>
								</button>
								<button class="btn btn-soft-success btn-sm " @click="RecibirTodaLaCantidadCorte(item)"
									v-show="(navDetallesOrden == 'recepcion' && item.estado_recibe_corte != 2) ||
									(navDetallesOrden == 'cortado' && item.estado_cortado != 2 &&
									(item.estado_recibe_corte == 2 || (item.estado_recibe_corte == 1 && item.total_recibe_corte > item.total_cortado)))"
									>
									<i class="ri-check-fill fs-15"></i>
								</button>
                            </div>
                        </div>
					</div>
				</div>
			</div>
			<div tabindex="-1" id="canvasControlCorte" aria-labelledby="offcanvasRightLabel" class="offcanvas offcanvas-end" data-bs-scroll="true" aria-modal="true" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
				<div class="offcanvas-header bg-light">
					<div class="d-flex w-100 d-flex align-items-center justify-content-start">
						<h5 id="offcanvasRightLabel" class="m-0" v-text="'Referencia - ' + registroDetalleLine.referencia_perfil"></h5>
					</div>
					<button type="button" data-bs-dismiss="offcanvas" aria-label="Close" class="btn-close text-reset"></button>
				</div>
				<div class="offcanvas-body px-3">
					<comp-parciales-corte v-if="mostrarComponente"
						:proceso="navDetallesOrden == 'recepcion' ? 1 : 2"
						:item = "registroDetalleLine"
					></comp-parciales-corte>
					<div class="table-responsive">
						<table class="table mb-0">
							<tbody>
								<!-- Recorrer el array control_corte_line una sola vez -->
								<tr >
									<th class="fw-bold" >Referencia: </th>
									<td class="text-end text-uppercase" v-text="registroDetalleLine.referencia_perfil" ></td>
								</tr>
								<tr >
									<th class="fw-bold" >Cantidad: </th>
									<td class="text-end text-uppercase" v-text="FormatearNumeroMostrar(registroDetalleLine.cantidad)"></td>
								</tr>
								<tr >
									<th class="fw-bold">Metros Lineales: </th>
									<td class="text-end text-uppercase" v-text="FormatearNumeroMostrar(registroDetalleLine.metros_lineales)"></td>
								</tr>
								<tr >
									<th class="fw-bold">Observaciones: </th>
									<td class="text-end text-uppercase" v-text="registroDetalleLine.observaciones"></td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
				<div class="offcanvas-footer border-top">
					<div class=" p-2">
						<button class="btn btn-light w-100" data-bs-dismiss="offcanvas" aria-label="Close">Cerrar</button>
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="crossorigin="anonymous" referrerpolicy="no-referrer" />
	<style>
		.activeBtnFinalizado {
            color: #ffffff !important;
            /* font-weight: bold !important; */
            background-color: #45cb85 !important; /* Success */
        }
	</style>
@stop
@section('js')
{{-- librerias extgernas --}}
<script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ==" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js" integrity="sha384-NaWTHo/8YCBYJ59830LTz/P4aQZK1sS0SneOgAvhsIl3zBu8r9RevNg5lHCHAuQ/" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.4/jspdf.plugin.autotable.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.2/html2pdf.bundle.min.js"></script>


<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script src="/js/global.js"></script>
<script src="/js/control_corte/componentes/comp-parciales-corte.js?v=<?php echo date('YmdHis'); ?>"></script>
<script src="/js/control_corte/control_corte.js?v=<?php echo date('YmdHis'); ?>"></script>
@stop
