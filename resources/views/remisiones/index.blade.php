@extends('layouts.velzon.master') @section('title', 'Remisiones') @section('content_header') 
Listado Remisiones 
@stop 
@section('content') 
<div id="app">
    <div class="modal fade" id="exampleModalRemision" tabindex="-1" aria-labelledby="exampleModalLabelRemision" aria-hidden="true">
        <div v-if="modalPc" class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-light p-3">
                    <h5 class="modal-title" id="exampleModalLabelRemision">Remisión</h5>
                    <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close" @click="CerrarModalRemision()"></button>
                </div>
                <div class="modal-body px-1">
					<div>
						<!-- <div class="card-header border-bottom-dashed" style="position: sticky; top: 0; z-index: 10;">
							<div class="d-flex align-items-center">
								<h3 class="card-title mb-0 flex-grow-1" >Ordenes Producción</h3>
							</div>
						</div> -->
						<div class="px-0 py-0">
							<div class="row border-bottom mx-1 px-0 " style="position: sticky; top: 0; z-index: 9;">
								<div class="col-2 mt-2 pb-2 pt-2" style="left: 0">
									<div class="row">
										<!-- <div class="col-2 d-flex align-items-center justify-content-center px-0">
											<div class="form-check mt-0">
												<input class="form-check-input check-tamano" @change="SeleccionarTodos()" v-model="todos_seleccionados" type="checkbox">
											</div>
										</div> -->
										<div class="col-12 d-flex align-items-center justify-content-center">
											<h6 class="mb-0">Código Orden</h6>
										</div>
									</div>
								</div>
								<div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
									<h6 class="mb-0">Estructura</h6>
								</div>
								<div class="col-4 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
									<h6 class="mb-0">Descripción</h6>
								</div>
								<div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
									<h6 class="mb-0">Pendiente</h6>
								</div>
								<div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
									<h6 class="mb-0">Cantidad</h6>
								</div>
								<div class="col-3 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
									<h6 class="mb-0">Observación</h6>
								</div>
								<!-- <div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
									<h6 class="mb-0">Acciones</h6>
								</div> -->
							</div>
							<div style="max-height: 78vh; overflow-y: auto;">
								<div class="row border-bottom d-flex align-items-center card-radicado mx-1 px-0" v-for="(item, index) in ordenes_produccion_radicadosold">
									<div class="col-2 py-2">
										<div class="row">
											<!-- <div class="col-2 d-flex  justify-content-center px-0">
												<div class="form-check mt-0">
													<input class="form-check-input check-tamano" v-model="item.seleccionado" type="checkbox" @change="SeleccionarOrden()">
												</div>
											</div> -->
											<div class="col-12 d-flex justify-content-center">
												<p class="text-muted text-center text-truncate fs-12 mt-1 mb-0 text-uppercase px-0" v-text="item.orden_produccion ? item.orden_produccion : 'SIN ORDEN'" ></p>
											</div>
										</div>
									</div>
									<div class="col-1 py-2 text-center">
										<p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" v-text="completarConCeros(item.numero_estructura)" ></p>
										<!-- <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" v-text="(item.numero_estructura ? item.numero_estructura : ' - ')" ></p> -->
									</div>
									<div class="col-4 py-2 text-center">
										<p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" v-text="item.descripcion ? item.descripcion : ' - '"></p>
									</div>
									<!-- <div class="col-1 py-2 text-center">
										<p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" v-text="item.entregado"></p>
									</div> -->
									<div class="col-1 py-2 text-center">
										<!-- <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" v-text="item.pendiente_entregar ? item.pendiente_entregar : ' - '"></p> -->
										<p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" v-text="item.pendiente"></p>
									</div>
									<div class="col-1 py-2">
										<!-- <p v-show="item.editar == false" class="text-muted text-truncate fs-12 py-1 my-1 mb-0 text-uppercase px-0 text-center" v-text="(item.cantidad_estructuras) ? (item.cantidad_estructuras) : 'SIN DEFINIR'"></p> -->
										<input type="text" :id="'cantidad_estructuras'+ item.id" class="form-control" @input="FormatoNumeroMiles(item)">
									</div>
									<div class="col-3 text-center py-2">
										<!-- <p v-show="item.editar == false" class="text-muted text-truncate fs-12 py-1 my-1 mb-0 text-uppercase px-0 text-center" v-text="item.observacion ? item.observacion : 'SIN OBSERVACIÓN'"></p> -->
										<input type="text" id="observacion" v-model="item.observacion" class="form-control">
									</div>
									<!-- <div class="col-1 text-center py-2">
										<button v-show="item.editar == false" class="btn btn-soft-success btn-sm" @click="EditarRemision(item)"><i class="ri-pencil-line "></i></button>
										<button v-show="item.editar == true" class="btn btn-soft-success btn-sm" @click="GuardarLineRemision(item)"><i class="ri-check-line"></i></button>
									</div> -->
								</div>
							</div>
						</div>
					</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" @click="CerrarModalRemision()">Cerrar</button>
                    <button type="button" class="btn btn-success btn-sm " @click="GuardarRemision()">Guardar</button>
                </div>
            </div>
        </div>

		<div v-if="!modalPc" class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="modal-header bg-light p-3">
                    <h5 class="modal-title" id="exampleModalLabelRemision">Remisión</h5>
                    <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close" @click="CerrarModalRemision()"></button>
                </div>
                <div class="modal-body px-1 py-2">
					<div class="px-0 py-0">
						<!-- <div class="card card-radicado mx-1 px-0" v-for="(item, index) in ordenes_produccion_radicadosold">
							<div class="px-2">
								<div class="row">
									<p class="text-info text-truncate fs-12 mt-1 mb-0 text-uppercase px-0" v-text="item.orden_produccion ? item.orden_produccion : 'SIN ORDEN'" ></p>
									<p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" v-text="item.descripcion ? item.descripcion : ' - '"></p>
								</div>
								<div class="row">
									<p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" v-text="completarConCeros(item.numero_estructura)" ></p>
									<!- <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" v-text="(item.numero_estructura ? item.numero_estructura : ' - ')" ></p> ->
								</div>
								<div class="row">
									<p v-show="item.editar == false" class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0" v-text="(item.cantidad_estructuras) ? (item.cantidad_estructuras) : 'SIN DEFINIR'"></p>
									<input v-show="item.editar == true" type="text" :id="'cantidad_estructuras'+item.id" class="form-control" @input="FormatoNumeroMiles(item.id)">
								</div>
								<div class="row">
									<p v-show="item.editar == false" class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0" v-text="item.observacion ? item.observacion : 'SIN OBSERVACIÓN'"></p>
									<input v-show="item.editar == true" type="text" id="observacion" v-model="item.observacion" class="form-control">
								</div>
								<div class="row">
									<button v-show="item.editar == false" class="btn btn-soft-success btn-sm" @click="EditarRemision(item)"><i class="ri-pencil-line "></i></button>
									<button v-show="item.editar == true" class="btn btn-soft-success btn-sm" @click="GuardarLineRemision(item)"><i class="ri-check-line"></i></button>
								</div>
							</div>
						</div> -->
						<div class="row border-bottom card-radicado mx-1 px-0 mb-1" v-for="(item, index) in ordenes_produccion_radicadosold" :key="index">
							<div class="px-2 py-2">
								<div class="row mx-2">
								<!-- Columna principal con los datos -->
								<div class="col-12">
									<!-- Primera fila: Cod. Orden - Descripción -->
									<div class="row mb-0">
										<div class="col-12 ps-0 pe-1">
											<span class="text-muted">Cod. Orden:</span>
											<span class="text-uppercase text-info fs-12" v-text="item.orden_produccion || 'SIN ORDEN'"></span>
										</div>
									</div>

									<div class="row mb-0">
										<div class="col-12 ps-0 pe-1">
											<span class="text-muted">Descripción:</span>
											<span class="text-uppercase fs-12 text-dark text-truncate" v-text="item.descripcion || '-'"></span>
										</div>
									</div>

									<div class="row mb-0">
										<div class="col-12 ps-0">
											<span class="text-muted">Estructura:</span>
											<span class="text-uppercase fs-12 text-dark" v-text="completarConCeros(item.numero_estructura)"></span>
										</div>
									</div>

									<!-- Segunda fila: Cantidad -->
									<div class="row mb-0">
										<div class="col-6 px-0">
											<span class="text-muted">Pendiente:</span>
											<!-- <span class="text-uppercase fs-12 text-dark" v-text="item.cantidad_estructuras || 'SIN DEFINIR'"></span> -->
											 <div class="row">
												<div class="col-12">
													<span class="text-uppercase fs-12 text-dark" v-text="item.pendiente"></span>
												</div>
											 </div>
										</div>
										<div class="col-6 px-0">
											<span class="text-muted">Cantidad:</span>
											<!-- <span class="text-uppercase fs-12 text-dark" v-text="item.cantidad_estructuras || 'SIN DEFINIR'"></span> -->
											 <div class="row">
												<div class="col-12">
													<input type="text" :id="'cantidad_estructuras' + item.id" class="form-control form-control-sm d-inline-block" @input="FormatoNumeroMiles(item.id)">
												</div>
											 </div>
										</div>
									</div>

									<!-- Tercera fila: Observación -->
									<div class="row mb-1">
										<div class="col-12 px-0">
											<span class="text-muted">Observación:</span>
											<div class="row">
												<div class="col-12">
													<textarea id="observacion" v-model="item.observacion" class="form-control form-control-sm mt-1"></textarea>
												</div>
											</div>
										</div>
									</div>
								</div>

								<!-- Columna del botón alineado verticalmente al centro -->
								<!-- <div class="col-3 d-flex align-items-center justify-content-end">
									<button v-show="!item.editar" class="btn btn-soft-success" @click="EditarRemision(item)">
										<i class="ri-pencil-line fs-5"></i>
									</button>
									<button v-show="item.editar" class="btn btn-soft-success" @click="GuardarLineRemision(item)">
										<i class="ri-check-line fs-5"></i>
									</button>
								</div> -->
								</div>
							</div>
						</div>
					</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" @click="CerrarModalRemision()">Cerrar</button>
                    <button type="button" class="btn btn-success btn-sm " @click="GuardarRemision()">Guardar</button>
                </div>
            </div>
        </div>
    </div>

    <div id="pagina_principal">
        <div id="vista-principal-pc" v-if="!isMobile">
            <div id="barraSuperior" class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center">
						<a style="cursor: pointer" @click="Volver('pc')" v-show="botonMostrar == 'Ver'"><i class="ri ri-arrow-left-s-line fs-20"></i></a>
						<h4 class="mb-2 mt-2" style="margin-left: 15px;">
							Remisiones
						</h4>
                    </div>
                </div>
            </div>
			<div class="card mb-1" id="filtro-modulo-pc">
				<div class="row">
					<div class="col-12 px-3">
						<!-- <div class="card mb-1" id="card-pc"> -->
							<div class="row">
								<div class="col-10">
									<div class="d-flex justify-content-between align-items-center">
										<ul role="tablist" class="nav nav-tabs nav-tabs-custom nav-info mb-0 flex-grow-1">
											<li role="presentation" class="nav-item">
												<a id="todos" data-bs-toggle="tab" href="#hometodos" role="tab" aria-selected="false" tabindex="-1"
													class="nav-link All py-3"
													@click="CambiarModulo('radicados')"
													:class="{ 'active': moduloActivo == 'radicados' }">
													<i class="ri-survey-line me-1 align-bottom"></i>&nbsp;Radicados&nbsp;
												</a>
											</li>
											<li role="presentation" class="nav-item">
												<a id="enPlanta" data-bs-toggle="tab" href="#home1enPlanta" role="tab" aria-selected="false" tabindex="-1"
													class="nav-link All py-3"
													@click="CambiarModulo('remisiones')"
													:class="{ 'active': moduloActivo == 'remisiones' }">
													<i class="ri-truck-line me-1 align-bottom"></i>&nbsp;Remisiones&nbsp;
												</a>
											</li>
										</ul>
									</div>
								</div>
								<!-- <div class="col-2 d-flex align-items-center justify-content-end pe-4"> -->
								<div class="col-2 text-end mt-2">
									<button type="button" class="btn btn-primary shadow-none me-3" @click="MostrarFiltros()"><i class="ri-filter-line align-bottom fs-14"></i></button>
								</div>
							</div>
						<!-- </div> -->
					</div>
				</div>
			</div>
			<div id="vista-radicados-pc" v-show="moduloActivo == 'radicados'">
				<div class="card mb-1 p-3" id="filtros_pc" v-show="mostrarFiltros">
					<div class="row">
						<div class="col-6 col-md-6 mb-3">
							<label class="label-control">Cod radicado</label>
							<input type="number" id="txt_cod_rad_filtro_pc" class="form-control" placeholder="Código radicado" @keyup.enter="FiltrarRadicadosPc()">
						</div>
						<div class="col-6 col-md-6">
							<div class="row">
								<div class="col-11 pe-0">
									<label class="label-control">Obra</label>
									<select id="sel_obra_pc" class="form-control select2Filtro" @keyup.enter="FiltrarRadicadosPc()" >
										<option  value="todos">Todos</option>
										<option :value="item.consecutivo" v-for="item in obras" v-text="item.consecutivo + ' - ' +item.nombre_obra"></option>
									</select>
								</div>
								<div class="col-1 pe-0 mt-auto text-end pe-3">
									<button type="button" class="btn btn-primary " @click="FiltrarRadicadosPc()">
										<i class="ri-search-line fs-14 align-bottom"></i>
									</button>
								</div>
							</div>
						</div>
						<!-- <div class="col-12 col-md-4">
							<div class="row">
								<div class="col-10 pe-0">
									<label class="label-control">Estado</label>
									<select id="sel_estado_pc" class="form-control select2Filtro">
										<option value="0">Todos</option>
										<option value="1">En Planta</option>
										<option value="2">Despachado</option>
									</select>
								</div>
								<div class="col-2 pe-0 mt-auto">
									<button type="button" class="btn btn-primary " @click="FiltrarRadicadosPc()">
										<i class="ri-search-line fs-14 align-bottom"></i>
									</button>
								</div>
							</div>
						</div> -->
					</div>
					<!-- <div class="col-3">
						<div class="input-group">
							<input type="text" id="rango_fechas" class="form-control flatpickr-input active text-uppercase" placeholder="Seleccione Fecha" v-model="fechas">
							<div class="input-group-text bg-primary border-primary text-white fs-15" style="cursor: pointer;" @click="FiltrarRadicadosPorFecha()">
								<i class="mdi mdi-calendar-search"></i>
							</div>
						</div>
					</div> -->
				</div>
				<div id="radicados-pc" class="card">
					<div class="card-body px-1 pt-0">
						<div class="col-12 col-md-12 px-0 mb-0 py-0">
							<div class="col-12">
								<div class="d-flex justify-content-between align-items-center">
									<ul role="tablist" class="nav nav-tabs nav-tabs-custom nav-success mb-0 flex-grow-1">
										<li role="presentation" class="nav-item">
											<a id="todos" data-bs-toggle="tab" href="#hometodos" role="tab" aria-selected="false" tabindex="-1"
												class="nav-link All py-3"
												@click="CambiarNav('todos')"
												:class="{ 'active': estadoActivo == 'todos' }">
												<i class="ri-apps-2-line me-1 align-bottom"></i>&nbsp;Todos&nbsp;
												<span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
														v-text="radicadosold.length"></span>
											</a>
										</li>
										<li role="presentation" class="nav-item">
											<a id="enPlanta" data-bs-toggle="tab" href="#home1enPlanta" role="tab" aria-selected="false" tabindex="-1"
												class="nav-link All py-3"
												@click="CambiarNav('enPlanta')"
												:class="{ 'active': estadoActivo == 'enPlanta' }">
												<i class="ri-time-lin me-1 align-bottom"></i>&nbsp;En Planta&nbsp;
												<span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
														v-text="radicadosold.filter(item => item.estado == 1).length"></span>
											</a>
										</li>
										<!-- <li role="presentation" class="nav-item">
											<a id="en-curso" data-bs-toggle="tab" href="#home2en-proceso" role="tab" aria-selected="false" tabindex="-1"
												class="nav-link All py-3"
												@click="CambiarNav('borrador')"
												:class="{ 'active': estadoActivo == 'borrador' }">
												<i class="ri-time-line me-1 align-bottom"></i>&nbsp;Borrador&nbsp;
												<span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
														v-text="radicadosold.filter(item => item.estado == 2).length"></span>
											</a>
										</li> -->
										<li role="presentation" class="nav-item">
											<a id="despachado" data-bs-toggle="tab" href="#home3despachado" role="tab" aria-selected="false" tabindex="-1"
												class="nav-link All py-3"
												@click="CambiarNav('despachado')"
												:class="{ 'active': estadoActivo == 'despachado' }">
												<i class="ri-checkbox-circle-line me-1 align-bottom"></i>&nbsp;Despachado&nbsp;
												<span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
														v-text="radicadosold.filter(item => item.estado == 3).length"></span>
											</a>
										</li>
									</ul>
								</div>
							</div>
						</div>
						<div id="tabla-radicados">
							<div class="row border-bottom mx-1 px-0 ">
								<div class="col-2 mt-2 pb-2 pt-2" style="left: 0">
									<div class="row">
										<!-- <div class="col-2 d-flex align-items-center justify-content-center px-0">
											<div class="form-check mt-0">
												<input class="form-check-input check-tamano" type="checkbox">
											</div>
										</div> -->
										<div class="col-12 d-flex align-items-center">
											<h6 class="mb-0">Cod. Radicado</h6>
										</div>
									</div>
								</div>
								<div class="col-4 mt-2 pb-2 pt-2  d-flex align-items-center">
									<h6 class="mb-0">Nombre Obra</h6>
								</div>
								<div class="col-2 mt-2 pb-2 pt-2  d-flex align-items-center">
									<h6 class="mb-0" >Ciudad Obra</h6>
								</div>
								<div class="col-3 mt-2 pb-2 pt-2  d-flex align-items-center">
									<h6 class="mb-0">Dirección</h6>
								</div>
								<div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center">
									<h6 class="mb-0">Estado</h6>
								</div>
							</div>
							<div class="row border-bottom mx-1 px-0" v-for="(item, index) in radicados" style="cursor: pointer;" @click="MostrarOrdenesProduccion(item.codigo_radicado, 'pc')">
								<div class="col-2 sticky-column py-2">
									<div class="row">
										<!-- <div class="col-2 px-0 d-flex align-items-center justify-content-center">
											<div class="form-check mt-0">
												<input class="form-check-input check-tamano" type="checkbox" >
											</div>
										</div> -->
										<div class="col-12 align-items-center" style="cursor: pointer;">
											<h5 class="fs-13 text-truncate my-2 text-info" v-text="item.codigo_radicado"></h5>
										</div>
									</div>
								</div>
								<div class="col-4 align-items-center py-2" style="cursor:pointer;">
									<p id="obra" class="fs-12 text-muted text-truncate mt-2 mb-0 text-uppercase" v-text="item.nombre_obra" >-- nombre obra --</p>
								</div>
								<div class="col-2 align-items-center py-2">
									<p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="item.municipio_obra" style="cursor:pointer;"></p>
								</div>
								<div class="col-3 align-items-center py-2">
									<p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="item.direccion_obra" style="cursor:pointer;"></p>
								</div>
								<div class="col-1 align-items-center py-2">
									<!-- <span class="badge bg-soft-info my-2  text-info" v-show="item.estado == 1">Despacho</span> -->
									<!-- <span class="badge bg-soft-dark my-2 text-dark" v-show="item.estado == 4">Borrador</span> -->
									<span class="badge bg-soft-warning my-2 text-warning" v-show="item.estado == 1">En Planta</span>
									<span class="badge bg-soft-success my-2 text-success" v-show="item.estado == 2">Despachado</span>
									<span class="badge bg-soft-warning my-2 text-warning" v-show="item.estado == null">En Planta</span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div id="listado-ordenes-produccion-radicados" v-if="mostrarListadoOrdenes">
				<div class="card mb-1" style="position: sticky; top: 0; z-index: 11;">
					<div class="card-body">
						<div class="row">
							<div class="align-content-center col-3">
								<div class="row">
									<div class="col-12">
										<h6 class="mb-0">Radicado:</h6>
									</div>
									<div class="col-12">
										<h5 class="fs-13 text-truncate mb-0 text-info" v-text="registroRadicado.codigo_radicado"></h5>
									</div>
								</div>
							</div>
							<div class="col-3 align-content-center">
								<div class="row">
									<div class="col-12">
										<h6 class="mb-0">Obra:</h6>
									</div>
									<div class="col-12">
										<p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" v-text="registroRadicado.nombre_obra"></p>
									</div>
								</div>
							</div>
							<div class="col-3 align-content-center" >
								<div class="row">
									<div class="col-12">
										<h6 class="mb-0" >Ciudad:</h6>
									</div>
									<div class="col-12">
										<h5 class="fs-13 text-truncate mb-0 text-muted" v-text="registroRadicado.municipio_obra"></h5>
									</div>
								</div>
							</div>
							<div class="col-3 align-content-center text-end" v-if="countSeleccionados > 0">
								<button type="button" class="btn btn-secondary btn-label waves-effect right waves-light"  @click="AbrirModalRemision('pc')">
									<span class="badge bg-danger me-2">@{{countSeleccionados}}</span>
									<i class="ri-arrow-right-s-line label-icon align-middle fs-16 ms-2"></i>
									Despachar
								</button>
							</div>
						</div>
					</div>
				</div>
				<div class="card">
					<div class="card-header border-bottom-dashed" style="position: sticky; top: 0; z-index: 10;">
						<div class="d-flex align-items-center">
							<h3 class="card-title mb-0 flex-grow-1" >Órdenes Producción</h3>
						</div>
					</div>
					<div class="card-body px-1 py-0">
						<div class="row border-bottom mx-1 px-0 " style="position: sticky; top: 0; z-index: 9;">
							<div class="col-3 mt-2 pb-2 pt-2" style="left: 0">
								<div class="row">
									<div class="col-2 d-flex align-items-center justify-content-center px-0">
										<div class="form-check mt-0">
											<input class="form-check-input check-tamano" @change="SeleccionarTodos()" v-model="todos_seleccionados" type="checkbox">
										</div>
									</div>
									<div class="col-10 d-flex align-items-center">
										<h6 class="mb-0">Código Orden</h6>
									</div>
								</div>
							</div>
							<div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
								<h6 class="mb-0"># Estructura</h6>
							</div>
							<div class="col-4 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
								<h6 class="mb-0">Descripción</h6>
							</div>
							<div class="col-3 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
								<h6 class="mb-0">Cantidad</h6>
							</div>
							<div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
								<h6 class="mb-0">Observación</h6>
							</div>
							<!-- <div class="col-2 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
								<h6 class="mb-0">Acciones</h6>
							</div> -->
						</div>
						<div style="max-height: 78vh; overflow-y: auto;">
							<div class="row border-bottom  d-flex align-items-center card-radicado mx-1 px-0" v-for="(item, index) in ordenes_produccion_radicados">
								<div class="col-3 py-2">
									<div class="row">
										<div class="col-2 d-flex  justify-content-center px-0">
											<div class="form-check mt-0">
												<input class="form-check-input check-tamano" v-model="item.seleccionado" type="checkbox" @change="SeleccionarOrden()">
											</div>
										</div>
										<div class="col-10 d-flexr">
											<p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0" v-text="item.orden_produccion ? item.orden_produccion : 'SIN ORDEN'" ></p>
										</div>
									</div>
								</div>
								<div class="col-1 py-2 text-center">
									<!-- <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" v-text="completarConCeros(item.numero_estructura)" ></p> -->
									<p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" v-text="(item.numero_estructura ? item.numero_estructura : 'SIN DEFINIR')" ></p>
								</div>
								<div class="col-4 py-2 text-center">
									<p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" v-text="item.descripcion ? item.descripcion : ' - '"></p>
								</div>
								<div class="col-3 py-2">
									<!-- <div v-if="item.estado_troquelado != 2 && (tipoUser == 'troquelador' || tipoUser == 'admin') && item.estado_corte == 2 && item.actividad != 0">
										<select :id="'sel_troquelador'+item.id" class="form-control select2Troquelado" multiple="multiple" >
											<option :value="operario.id" v-for="operario in operariosTroquelado" v-text="operario.name"></option>
										</select>
									</div> -->
									<p class="text-muted text-truncate fs-12 py-1 my-1 mb-0 text-uppercase px-0 text-center" v-text="item.cantidad_estructuras ? item.cantidad_estructuras : 'SIN DEFINIR'"></p>
								</div>
								<div class="col-1 text-center py-2">
									<p class="text-muted text-truncate fs-12 py-1 my-1 mb-0 text-uppercase px-0 text-center" v-text="item.obseervacion ? item.obseervacion : 'SIN OBSERVACIÓN'"></p>
									<!-- <span class="badge bg-soft-warning text-warning" v-show="(!item.estado_troquelado || item.estado_troquelado == 0 || item.estado_troquelado == 1) && item.estado_corte == 2 && item.actividad != 0">Pendiente</span>
									<span class="badge bg-soft-success text-success" v-show="item.estado_troquelado == 2 && item.estado_corte == 2 && item.actividad != 0">Finalizado</span>
									<span class="badge bg-soft-dark text-dark" v-show="item.estado_corte != 2 && item.actividad != 0">Pendiente En Corte</span>
									<span class="badge bg-soft-danger text-danger" v-show="item.actividad == 0">Anulado</span> -->
								</div>
							</div>
						</div>
					</div>
					<div class="card-footer">
						<div class="align-items-center justify-content-between row text-center text-sm-start">
							<div class="col-sm d-flex">
								<div class="text-muted">
									Mostrando <span class="fw-semibold" v-text="ordenes_produccion_radicados?.length || 0"></span> Resultados
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div id="vista-remisiones-pc" v-show="moduloActivo == 'remisiones'">
				<div id="remisiones-pc">
					<div class="row px-2" style="position: sticky; top: 0; z-index: 11;">
						<div class="col-12 px-1">
							<div class="card mb-1 px-3 py-3 pb-0" id="filtros_movil" v-show="mostrarFiltros">
								<div class="row">
									<div class="col-6 col-md-5 mb-3">
										<label class="label-control">Cod Remisión</label>
										<input type="number" id="txt_cod_rem_filtro" class="form-control" placeholder="Código Remisión" @keyup.enter="FiltrarRemisionesPc()">
									</div>
									<div class="col-6 col-md-7">
										<div class="row">
											<div class="col-11 pe-0 ps-0">
												<label class="label-control">Obra</label>
												<select id="sel_obra_remision" class="form-control select2Filtro" @keyup.enter="FiltrarRemisionesPc()" >
													<option  value="todos">Todos</option>
													<option :value="item.nombre_obra" v-for="item in obras" v-text="item.consecutivo + ' - ' +item.nombre_obra"></option>
												</select>
											</div>
											<div class="col-1 pe-0 mt-auto text-end pe-3">
												<button type="button" class="btn btn-primary " @click="FiltrarRemisionesPc()">
													<i class="ri-search-line fs-14 align-bottom"></i>
												</button>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="row px-2">
						<div class="col-12 px-1">
							<div class="card" id="card-encabezado-pc">
								<div class="card-body px-1 pt-0">
									<div class="col-12 col-md-12 px-0 mb-0 py-0">
										<div class="col-12">
											<div class="d-flex justify-content-between align-items-center">
												<ul role="tablist" class="nav nav-tabs nav-tabs-custom nav-success mb-0 flex-grow-1">
													<li role="presentation" class="nav-item">
														<a id="todos" data-bs-toggle="tab" href="#hometodos" role="tab" aria-selected="false" tabindex="-1"
															class="nav-link All py-3"
															@click="CambiarNavRemision('todos')"
															:class="{ 'active': estadoActivoRemision == 'todos' }">
															<i class="ri-apps-2-line me-1 align-bottom"></i>&nbsp;Todos&nbsp;
															<span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
																	v-text="remisionesold.length"></span>
														</a>
													</li>
													<li role="presentation" class="nav-item">
														<a id="borrador" data-bs-toggle="tab" href="#home1borrador" role="tab" aria-selected="false" tabindex="-1"
															class="nav-link All py-3"
															@click="CambiarNavRemision('borrador')"
															:class="{ 'active': estadoActivoRemision == 'borrador' }">
															<i class="ri-time-lin me-1 align-bottom"></i>&nbsp;Borrador&nbsp;
															<span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
																	v-text="remisionesold.filter(item => item.estado == 1).length"></span>
														</a>
													</li>
													<li role="presentation" class="nav-item">
														<a id="despachado" data-bs-toggle="tab" href="#home3despachado" role="tab" aria-selected="false" tabindex="-1"
															class="nav-link All py-3"
															@click="CambiarNavRemision('despachado')"
															:class="{ 'active': estadoActivoRemision == 'despachado' }">
															<i class="ri-checkbox-circle-line me-1 align-bottom"></i>&nbsp;Despachado&nbsp;
															<span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
																	v-text="remisionesold.filter(item => item.estado == 2).length"></span>
														</a>
													</li>
												</ul>
											</div>
										</div>
									</div>
									<div id="tabla-remisiones-movil" style="white-space: nowrap;">
										<div class="row border-bottom mx-0 px-0" style="position: sticky; top: 0; z-index: 10;">
											<div class="col-2 mt-2 pt-2 ps-2 pe-4">
												<h6>Código</h6>
											</div>
											<div class="col-1 mt-2 pt-2 text-center">
												<h6>Fecha</h6>
											</div>
											<div class="col-2 mt-2 pt-2 text-center">
												<h6>Dirección</h6>
											</div>
											<div class="col-1 mt-2 pt-2 text-center">
												<h6>Sello Seguridad</h6>
											</div>
											<div class="col-1 mt-2 pt-2 text-center">
												<h6>Transportadora</h6>
											</div>
											<!-- <div class="col mt-2 pt-2 text-center">
												<h6>Conductor</h6>
											</div> -->
											<div class="col-1 mt-2 pt-2 text-center">
												<h6>Placa</h6>
											</div>
											<div class="col-2 mt-2 pt-2 text-center">
												<h6>Observación</h6>
											</div>
											<!-- <div class="col mt-2 pt-2 text-center">
												<h6>Valor</h6>
											</div> -->
											<div class="col-1 mt-2 pb-2 pt-2 text-center">
												<h6>Estado</h6>
											</div>
											<div class="col-1 mt-2 pb-2 pt-2 text-center">
												<h6>Acciones</h6>
											</div>
										</div>
										<div style="max-height: 72vh; overflow-y: auto;">
											<!-- <div class="row border-bottom card-radicado mx-0 px-0" v-for="item in remisiones" @click="MostrarRemisionesLines(item.codigo_radicado, 'movil')" style="cursor: pointer;"> -->
											<div class="row border-bottom card-radicado mx-0 px-0" v-for="item in remisiones">
												<div class="col-2 py-2 ps-2 pe-2">
													<div class="d-flex flex-grow-1 overflow-hidden">
														<div>
															<h5 class="fs-13 text-truncate mb-0" :class="item.codigo ? 'text-info' : 'text-muted'" style="cursor: pointer" v-text="item.codigo ? item.codigo : 'SIN DEFINIR'">-- Código Remisión --</h5>
															<p class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="item.nombre_obra" >-- nombre obra --</p>
														</div>
													</div>
												</div>
												<div class="col-1 align-items-center text-center py-2 ps-0 pe-2">
													<p class="fs-12 text-muted text-truncate my-2 text-uppercase" v-text="formatDate(item.fecha)"></p>
												</div>
												<div class="col-2 align-items-center text-center py-2 ps-0 pe-2">
													<p class="fs-12 text-muted text-truncate my-2 text-uppercase" v-text="item.direccion"></p>
												</div>
												<div class="col-1 align-items-center text-center py-2 ps-0 pe-2">
													<p class="fs-12 text-muted text-truncate my-2 text-uppercase" v-text="item.sello_seguridad"></p>
												</div>
												<div class="col-1 align-items-center text-center py-2 ps-0 pe-2">
													<p class="fs-12 text-muted text-truncate my-2 text-uppercase" v-text="item.transportadora ? item.transportadora : 'SIN ASIGNAR'"></p>
												</div>
												<!-- <div class="col align-items-center text-center py-2 ps-0 pe-2">
													<p class="fs-12 text-muted text-truncate my-2 text-uppercase" v-text="item.nombre_conductor ? (item.nombre_conductor + ' ' + (item.apellido_conductor || '')) : 'SIN ASIGNAR'"></p>
												</div> -->
												<div class="col-1 align-items-center text-center py-2 ps-0 pe-2">
													<p class="fs-12 text-muted text-truncate my-2 text-uppercase" v-text="item.placa ? item.placa : 'SIN ASIGNAR'"></p>
												</div>
												<div class="col-2 align-items-center text-center py-2 ps-0 pe-2">
													<p class="fs-12 text-muted text-truncate my-2 text-uppercase" v-text="item.observaciones"></p>
												</div>
												<!-- <div class="col align-items-center text-center py-2 ps-0 pe-2">
													<p class="fs-12 text-muted text-truncate my-2 text-uppercase" v-text="item.valor"></p>
												</div> -->
												<div class="col-1 align-items-center text-center py-2  px-0">
													<span class="badge bg-soft-warning my-2 text-warning" v-show="item.estado == 1">Borrador</span>
													<span class="badge bg-soft-success my-2 text-success" v-show="item.estado == 2">Despachado</span>
													<span class="badge bg-soft-warning my-2 text-warning" v-show="item.estado == null">En Planta</span>
												</div>
												<div class="col-1">
													<div class="dropdown mt-2">
														<a href="#" 
															class="text-reset dropdown-btn d-flex align-items-center justify-content-center" 
															data-bs-toggle="dropdown" 
															aria-haspopup="true" 
															aria-expanded="true">
															<span class="text-muted">
																<i class="mdi mdi-dots-vertical align-middle fs-20" style="cursor: pointer;"></i>
															</span>
														</a>
														<div class="dropdown-menu dropdown-menu-end" data-popper-placement="bottom-end" style="position: absolute; inset: 0px 0px auto auto; margin: 0px; transform: translate(0px, 26px);">
															<a href="#" class="dropdown-item" @click="MostrarRemision(item.id, 'ver')">
																<i class="ri-eye-line align-middle"></i>&nbsp;Ver
															</a>
															<a href="#" v-show="item.estado == 1" class="dropdown-item" @click="MostrarRemision(item.id, 'editar')">
																<i class="ri-pencil-line align-middle"></i>&nbsp;Editar
															</a>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div v-show="mostrarFormulario" id="formulario-encabezado-remision-pc">
					<div class="card mb-3">
						<div class="card-header border-bottom-dashed">
							<div class="d-flex align-items-center">
								<h3 class="card-title mb-0 flex-grow-1" v-text="'Remisión - ' + codigo_remision"></h3>
								<div class="flex-shrink-0">
									<div class="d-flex gap-2 flex-wrap">
										<button class="btn btn-sm btn-danger" @click="Volver('pcFormulario')">
											<i class="ri-close-circle-line"></i>&nbsp;Cancelar </button>
										<!-- <button
											v-if="botonMostrar == 'ver'" 
											class="btn btn-sm btn-success botones" 
											@click="EditarRemision()">
											<i class="ri-save-line"></i>&nbsp;Actualizar
										</button> -->
										<button 
											v-if="botonMostrar == 'editar'"
											class="btn btn-sm btn-success botones" 
											@click="ActualizarRemision()">
											<i class="ri-save-line"></i>&nbsp;Guardar 
										</button>
									</div>
								</div>
							</div>
						</div>
						<div style="padding: 1%;">
							<div class="row">
								<div class="form-group col-3">
									<div class="mb-3">
										<label class="form-label" for="">Código</label>
										<input type="text" v-model="registroFormulario.codigo" class="form-control accionRemision" placeholder="Ingrese Código">
									</div>
								</div>
								<div class="form-group col-3">
									<label class="form-label">Contrato</label>
									<select class="form-control select2Filtro" id="sel_contrato" style="width: 100%;" disabled>
										<option value="0">Seleccione...</option>
										<option v-for="contrato in contratos" :value="contrato.id" v-text="contrato.consecutivo + ' - ' + contrato.nombreCliente"></option>
									</select>
								</div>
								<div class="form-group col-3">
									<div class="mb-3">
										<label class="form-label" for="">Dirección Obra</label>
										<input id="txt_direccion" type="text" class="form-control" v-model="registroFormulario.direccion" disabled>
									</div>
								</div>
								<div class="form-group col-3">
									<div class="mb-3">
										<label class="form-label" for="">Ciudad Obra</label>
										<input id="txt_ciudad" type="text"  class="form-control" v-model="registroFormulario.ciudad" disabled>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-3">
									<div class="mb-3">
										<label class="form-label" for="">Fecha</label>
										<input id="fecha" type="text" class="form-control" :value="formatDate(registroFormulario.fecha)" disabled/>
									</div>
								</div>
								<div class="col-3">
									<div class="d-flex justify-content-between align-items-center">
										<label class="form-label">Transportadora</label>
										<!-- <button class="btn btn-link text-success p-0 m-0 border-0 shadow-none text-decoration-none" @click="NuevaTransportadora()"><i class="ri-add-line"></i>&nbsp;Nuevo</button> -->
									</div>
									<select class="form-control select2Filtro accionRemision" id="sel_transportadora" style="width: 100%;">
										<option value="0">Seleccione...</option>
										<option v-for="transportadora in transportadoras" :value="transportadora.id" v-text="transportadora.descripcion"></option>
									</select>
								</div>
								<div class="col-3">
									<div class="d-flex justify-content-between align-items-center">
										<label class="form-label">Conductor</label>
										<!-- <button class="btn btn-link text-success p-0 m-0 border-0 shadow-none text-decoration-none" @click="NuevoConductor()"><i class="ri-add-line"></i>&nbsp;Nuevo</button> -->
									</div>
									<select class="form-control select2Filtro accionRemision" id="sel_conductor" style="width: 100%;">
										<option value="0">Seleccione...</option>
										<option v-for="conductor in conductores" :value="conductor.id" v-text="conductor.nombre + ' ' + conductor.apellido"></option>
									</select>
								</div>
								<div class="col-3">
									<div class="d-flex justify-content-between align-items-center">
										<label class="form-label">Placa Vehículo</label>
										<!-- <button class="btn btn-link text-success p-0 m-0 border-0 shadow-none text-decoration-none" @click="NuevoVehiculo()"><i class="ri-add-line"></i>&nbsp;Nuevo</button> -->
									</div>
									<select class="form-control select2Filtro accionRemision" id="sel_vehiculo" style="width: 100%;">
										<option value="0">Seleccione...</option>
										<option v-for="vehiculo in vehiculos" :value="vehiculo.id" v-text="vehiculo.descripcion"></option>
									</select>
								</div>
							</div>
							<div class="row">
								<div class="form-group col-6">
									<div class="mb-3">
										<label class="form-label">Sello de Seguridad</label>
										<input v-model="registroFormulario.sello_seguridad" type="text" class="form-control accionRemision" placeholder="Ingrese Sello de Seguridad">
									</div>
								</div>
								<div class="form-group col-6">
									<div class="mb-3">
										<label class="form-label">Valor</label>
										<input id="valorRemision" type="text" class="form-control accionRemision" placeholder="Ingrese Valor" @input="FormatoNumeroMilesFormulario()">
									</div>
								</div>
							</div>
							<div class="row">
								<div class="form-group">
									<div class="col-12 mb-3 pb-2">
										<label class="form-label">Observación</label>
										<textarea class="form-control accionRemision" v-model="registroFormulario.observaciones" id="exampleFormControlTextarea" placeholder="Observación" rows="3"></textarea>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="card">
						<div class="card-header border-bottom-dashed">
							<div class="d-flex align-items-center">
								<h3 class="card-title mb-0 flex-grow-1">Detalles</h3>
								<div class="flex-shrink-0">
									<div class="d-flex gap-2 flex-wrap">
										<!-- <button class="btn btn-sm btn-success botonesLines" @click="NuevoItem()">
											<i class="fas fa-plus"></i>&nbsp;Agregar Item </button> -->
									</div>
								</div>
							</div>
						</div>
						<div style="padding: 1%;">
							<table class="table mb-0" style="border-collapse: collapse; border-spacing: 0; width: 100%; " id="table_remisiones_lines">
								<thead class="text-muted table-light">
									<th class="col-2">Orden Produccion</th>
									<th class="col-4">Descripción</th>
									<th class="col-1">Cantidad</th>
									<th class="col-3">Observación</th>
									<th class="col-1">Estado</th>
									<th v-show="botonMostrar == 'editar'" class="col-1 text-center">Acciones</th>
								</thead>
								<tbody>
									<tr v-for="(item, index) in remisionesLines">
										<td class="col-2">
											<p class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="item.orden_produccion" >-- OP --</p>
										</td>
										<td class="col-4">
											<p class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="item.descripcion" ></p>
										</td>
										<td class="col-1">
											<p class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="item.cantidad"></p>
										</td>
										<td class="col-3">
											<p class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="item.observacion" ></p>
										</td>
										<td :class="botonMostrar == 'editar' ? 'col-2' : 'col-1'">
											<span class="badge bg-soft-warning my-0 text-warning" v-show="item.estado == 1">En Planta</span>
											<span class="badge bg-soft-success my-0 text-success" v-show="item.estado == 2">Despachado</span>
										</td>
										<td  v-show="botonMostrar == 'editar'" class="col-1 text-center py-0">
											<!-- <button v-show="item.editar == false" class="btn btn-soft-success btn-sm" @click="EditarRemision(item)"><i class="ri-pencil-line "></i></button>
											<button v-show="item.editar == true" class="btn btn-soft-success btn-sm" @click="GuardarLineRemision(item)"><i class="ri-check-line"></i></button> -->
											<div class="dropdown mt-2">
												<a href="#" 
													class="text-reset dropdown-btn d-flex align-items-center justify-content-center" 
													data-bs-toggle="dropdown" 
													aria-haspopup="true" 
													aria-expanded="true">
													<span class="text-muted">
														<i class="mdi mdi-dots-vertical align-middle fs-20" style="cursor: pointer;"></i>
													</span>
												</a>
												<div class="dropdown-menu dropdown-menu-end" data-popper-placement="bottom-end" style="position: absolute; inset: 0px 0px auto auto; margin: 0px; transform: translate(0px, 26px);">
													<a href="#" v-show="item.estado == 1" class="dropdown-item" @click="EditarLineRemision(item.id, 'editar')">
														<i class="ri-pencil-line align-middle"></i>&nbsp;Editar
													</a>
													<a href="#" v-show="item.estado == 1" class="dropdown-item" @click="EliminarRemisionLine(item.id)">
														<i class="ri-delete-bin-6-line align-middle"></i>&nbsp;Eliminar
													</a>
												</div>
											</div>
										</td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div id="vista-principal-movil" v-if="isMobile">
			<div class="row" id="filtro-modulo-movil">
				<div class="col-12 px-1">
					<div class="card mb-1" id="card-movil">
						<div class="row">
							<div class="col-9">
								<div class="d-flex justify-content-between align-items-center">
									<ul role="tablist" class="nav nav-tabs nav-tabs-custom nav-info mb-0 flex-grow-1">
										<li role="presentation" class="nav-item">
											<a id="todos" data-bs-toggle="tab" href="#hometodos" role="tab" aria-selected="false" tabindex="-1"
												class="nav-link All py-3"
												@click="CambiarModulo('radicados')"
												:class="{ 'active': moduloActivo == 'radicados' }">
												<i class="ri-survey-line me-1 align-bottom"></i>&nbsp;Radicados&nbsp;
											</a>
										</li>
										<li role="presentation" class="nav-item">
											<a id="enPlanta" data-bs-toggle="tab" href="#home1enPlanta" role="tab" aria-selected="false" tabindex="-1"
												class="nav-link All py-3"
												@click="CambiarModulo('remisiones')"
												:class="{ 'active': moduloActivo == 'remisiones' }">
												<i class="ri-truck-line me-1 align-bottom"></i>&nbsp;Remisiones&nbsp;
											</a>
										</li>
									</ul>
								</div>
							</div>
							<!-- <div class="col-2 d-flex align-items-center justify-content-end pe-4"> -->
							<div class="col-3 text-end mt-2">
								<button type="button" class="btn btn-primary shadow-none me-2" @click="MostrarFiltros()"><i class="ri-filter-line align-bottom fs-14"></i></button>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div id="vista-radicados-movil" v-show="moduloActivo == 'radicados'">
				<div id="radicados-movil">
					<div class="row" style="position: sticky; top: 0; z-index: 11;">
						<div class="col-12 px-1">
							<!-- <div class="card mb-1" id="card-movil">
								<div class="card-body pt-3 pb-0">
									<div class="row">
										<div class="col-10 col-md-2 px-2">
											<div class="d-flex justify-content-between align-items-center">
												<ul role="tablist" class="nav nav-tabs nav-tabs-custom nav-success mb-0 flex-grow-1">
													<li role="presentation" class="nav-item">
														<a id="todos" data-bs-toggle="tab" href="#hometodos" role="tab" aria-selected="false" tabindex="-1"
															class="nav-link All py-3"
															@click="CambiarNav('todos')"
															:class="{ 'active': estadoActivo == 'todos' }">
															<i class="ri-apps-2-line me-1 align-bottom"></i>&nbsp;Radicados&nbsp;
														</a>
													</li>
													<li role="presentation" class="nav-item">
														<a id="enPlanta" data-bs-toggle="tab" href="#home1enPlanta" role="tab" aria-selected="false" tabindex="-1"
															class="nav-link All py-3"
															@click="CambiarNav('enPlanta')"
															:class="{ 'active': estadoActivo == 'enPlanta' }">
															<i class="ri-time-lin me-1 align-bottom"></i>&nbsp;Remisiones&nbsp;
														</a>
													</li>
												</ul>
											</div>
										</div>
										<div class="col-2 col-md-2 px-0 mb-3 text-end">
											<button type="button" class="btn btn-primary shadow-none me-3" @click="MostrarFiltros()">
												<i class="ri-filter-line align-bottom fs-14"></i>
											</button>
										</div>
									</div>
								</div>
							</div> -->
							<!-- <button type="button" class="btn btn-primary shadow-none me-3" @click="MostrarFiltros()">
								<i class="ri-filter-line align-bottom fs-14"></i>
							</button> -->
							<div class="card mb-1 px-3 py-3 pb-0" id="filtros_movil" v-show="mostrarFiltros">
								<div class="row">
									<div class="col-5 col-md-5 mb-3">
										<label class="label-control">Cod radicado</label>
										<input type="number" id="txt_cod_rad_filtro" class="form-control" placeholder="Código radicado" @keyup.enter="FiltrarRadicados()">
									</div>
									<div class="col-7 col-md-7">
										<div class="row">
											<div class="col-8 pe-0 ps-0">
												<label class="label-control">Obra</label>
												<select id="sel_obra" class="form-control select2Filtro" @keyup.enter="FiltrarRadicados()" >
													<option  value="todos">Todos</option>
													<option :value="item.consecutivo" v-for="item in obras" v-text="item.consecutivo + ' - ' +item.nombre_obra"></option>
												</select>
											</div>
											<div class="col-4 pe-0 mt-auto text-end pe-2">
												<button type="button" class="btn btn-primary " @click="FiltrarRadicados()">
													<i class="ri-search-line fs-14 align-bottom"></i>
												</button>
											</div>
										</div>
									</div>
									<!-- <div class="col-4 col-md-4">
										<div class="row">
											<div class="col-10 pe-0">
												<label class="label-control">Estado</label>
												<select id="sel_proceso_filtro" class="form-control select2Filtro">
													<option value="0">Todos</option>
													<option value="1">En Planta</option>
													<option value="2">Despachado</option>
												</select>
											</div>
											<div class="col-2 pe-0 mt-auto">
												<button type="button" class="btn btn-primary " @click="FiltrarRadicados()">
													<i class="ri-search-line fs-14 align-bottom"></i>
												</button>
											</div>
										</div>
									</div> -->
								</div>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-12 px-1">
							<div class="card" id="card-encabezado-movil">
								<div class="card-body px-1 pt-0">
									<div class="col-12 col-md-12 px-0 mb-0 py-2 border-bottom">
										<button type="button" @click="CambiarNav('todos')"
											:class="['btn btn-sm rounded-pill btn-light waves-effect py-2 ms-0', { activeBtnFinalizado: estadoActivo == 'todos' }]">
											Todos
										</button>
	
										<button type="button" @click="CambiarNav('enPlanta')"
											:class="['btn btn-sm rounded-pill btn-light waves-effect', { activeBtnFinalizado: estadoActivo == 'enPlanta' }]">
											En Planta
											<span class="badge bg-danger ms-1 rounded-pill my-1" v-text="ordenes_produccion_radicados.filter(op => op.estado == 1).length"></span>
										</button>
	
										<button type="button" @click="CambiarNav('despachado')"
											:class="['btn btn-sm rounded-pill btn-light waves-effect', { activeBtnFinalizado: estadoActivo == 'despachado' }]">
											Despachado
											<span class="badge bg-danger ms-1 rounded-pill my-1" v-text="ordenes_produccion_radicados.filter(op => op.estado == 2).length"></span>
										</button>
									</div>
									<div id="tabla-radicados" style="white-space: nowrap;">
										<div class="row border-bottom mx-0 px-0" style="position: sticky; top: 0; z-index: 10;">
											<div class="col-6 mt-2 pt-2 ps-2 pe-4">
												<h6>Radicado</h6>
											</div>
											<div class="col-4 mt-2 pt-2 text-center">
												<h6>Dirección</h6>
											</div>
											<div class="col-2 mt-2 pb-2 pt-2 text-center">
												<h6>Estado</h6>
											</div>
										</div>
										<div style="max-height: 72vh; overflow-y: auto;">
											<div class="row border-bottom card-radicado mx-0 px-0" v-for="item in radicados" @click="MostrarOrdenesProduccion(item.codigo_radicado, 'movil')" style="cursor: pointer;">
												<div class="col-6 py-2 ps-2 pe-2">
													<div class="d-flex flex-grow-1 overflow-hidden">
														<div>
															<h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado" style="cursor: pointer" v-text="item.codigo_radicado">-- consecutivo radicado --</h5>
															<p id="obra" class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="item.nombre_obra" >-- nombre obra --</p>
														</div>
													</div>
												</div>
												<div class="col-4 align-items-center text-center py-2 ps-0 pe-2">
													<!-- <p class="fs-12 text-muted text-truncate my-2 text-uppercase" v-text="item.municipio_obra + ', ' + item.direccion_obra" ></p> -->
													<p class="fs-12 text-muted text-truncate my-2 text-uppercase" v-text="item.municipio_obra + ', ' + (item.direccion_obra ? item.direccion_obra : 'SIN DIRECCIÓN')"></p>
												</div>
												<div class="col-2 align-items-center text-center py-2  px-0">
													<span class="badge bg-soft-warning my-2 text-warning" v-show="item.estado == 1">En Planta</span>
													<span class="badge bg-soft-success my-2 text-success" v-show="item.estado == 2">Despachado</span>
													<span class="badge bg-soft-warning my-2 text-warning" v-show="item.estado == null">En Planta</span>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div id="listado-ordenes-produccion-radicados-movil" v-if="mostrarListadoOrdenes">
					<div class="row" style="position: sticky; top: 0; z-index: 11;">
						<div class="col-12 px-1">
							<div class="card mb-1">
								<div class="card-header p-1">
									<!-- Botón Volver alineado a la izquierda -->
									<a style="cursor: pointer; position: absolute; left: 10px; top: 50%; transform: translateY(-50%);" class="d-flex align-items-center text-muted fs-14" @click="Volver('movil')">
										<i class="ri ri-arrow-left-s-line fs-20"></i>
										<span class="ms-1">Volver</span>
									</a>
									<!-- Título centrado -->
									<h5 class="text-center my-2">Órdenes Producción</h5>
								</div>
							</div>
						</div>
					</div>
					<div class="row" v-show="countSeleccionados > 0" style="position: sticky; top: 0; z-index: 10;">
						<div class="col-12 px-1 mt-0">
							<div class="card mb-1">
								<div class="card-header p-2 d-flex justify-content-end align-items-center gap-2">
									<div v-show="countSeleccionados > 0">
										<button type="button" class="btn btn-secondary btn-label waves-effect right waves-light d-flex align-items-center" @click="AbrirModalRemision('movil')">
											<span class="badge bg-danger me-2">@{{countSeleccionados}}</span>
											<i class="ri-arrow-right-s-line label-icon align-middle fs-16 ms-2"></i>
											Despachar
										</button>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="row"  >
						<div class="col-12 px-1">
							<div class="accordion lefticon-accordion custom-icon custom-accordionwithicon accordion-border-box " :class="getClasRadicado()" id="accordionBordered">
								<div class="accordion-item shadow mt-2 mx-0">
									<h2 class="accordion-header" id="accordionborderedExample2" style="position: sticky; top: 0; z-index: 9;">
										<button class="accordion-button ps-4" type="button" data-bs-toggle="collapse" aria-expanded="true" aria-controls="accor_borderedExamplecollapse2">
											<div>
												Radicado: @{{registroRadicado.codigo_radicado}} <br>
												@{{ registroRadicado.nombre_obra }}
											</div>
											<div class="form-check mt-0 ms-auto">
												<input class="form-check-input input-check check-tamano" @change="SeleccionarTodos()" v-model="todos_seleccionados" type="checkbox">
											</div>
										</button>
									</h2>
									<div  class="accordion-collapse collapse show" aria-labelledby="accordionborderedExample2" data-bs-parent="#accordionBordered" style="max-height: 78vh; overflow-y: auto;">
										<div class="accordion-body" >
											<div v-for="(item, index) in ordenes_produccion_radicados" :key="index">
												<div class="mb-3">
													<div class="d-flex justify-content-between align-items-center">
														<div>
															<h6 class="text-muted">Código Orden: <span class="text-dark">@{{item.orden_produccion}}</span></h6>
														</div>
														<div class="form-check mt-0">
															<input class="form-check-input input-check check-tamano"  v-model="item.seleccionado" type="checkbox" @change="SeleccionarOrden()" type="checkbox">
														</div>
													</div>
													<h6 class="text-muted">Estructura: <span class="text-dark">@{{completarConCeros(item.numero_estructura)}}</span></h6>
													<div class="d-flex align-items-center">
														<h6 class="text-muted">Descripción: <span class="text-dark">@{{item.descripcion}}</span></h6>
														<!-- <span class="badge bg-soft-success text-success ms-2 mb-1" v-show="item.estado == null">En Planta</span>
														<span class="badge bg-soft-success text-success ms-2 mb-1" v-show="item.estado == 1">En Planta</span>
														<span class="badge bg-soft-dark text-dark ms-2 mb-1" v-show="item.estado == 2">Despachado</span> -->
													</div>
													<h6 class="text-muted">Cantidad: <span class="text-dark">@{{item.cantidad_estructuras}}</span></h6>
													<h6 class="text-muted">Observación: <span class="text-dark">@{{item.observacion ? item.observacion : 'SIN OBSERVACIÓN'}}</span></h6>
												</div>
												<hr>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div id="vista-remisiones-movil" v-show="moduloActivo == 'remisiones'">
				<div id="remisiones-movil">
					<div class="row" style="position: sticky; top: 0; z-index: 11;">
						<div class="col-12 px-1">
							<div class="card mb-1 px-3 py-3 pb-0" id="filtros_movil" v-show="mostrarFiltros">
								<div class="row">
									<div class="col-5 col-md-5 mb-3">
										<label class="label-control">Cod radicado</label>
										<input type="number" id="txt_cod_rad_filtro" class="form-control" placeholder="Código radicado" @keyup.enter="FiltrarRadicados()">
									</div>
									<div class="col-7 col-md-7">
										<div class="row">
											<div class="col-8 pe-0 ps-0">
												<label class="label-control">Obra</label>
												<select id="sel_obra" class="form-control select2Filtro" @keyup.enter="FiltrarRadicados()" >
													<option  value="todos">Todos</option>
													<option :value="item.consecutivo" v-for="item in obras" v-text="item.consecutivo + ' - ' +item.nombre_obra"></option>
												</select>
											</div>
											<div class="col-4 pe-0 mt-auto text-end pe-2">
												<button type="button" class="btn btn-primary " @click="FiltrarRadicados()">
													<i class="ri-search-line fs-14 align-bottom"></i>
												</button>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-12 px-1">
							<div class="card" id="card-encabezado-movil">
								<div class="card-body px-1 pt-0">
									<div class="col-12 col-md-12 px-0 mb-0 py-2 border-bottom">
										<button type="button" @click="CambiarNavRemision('todos')"
											:class="['btn btn-sm rounded-pill btn-light waves-effect py-2 ms-0', { activeBtnFinalizado: estadoActivoRemision == 'todos' }]">
											Todos
										</button>
	
										<button type="button" @click="CambiarNavRemision('borrador')"
											:class="['btn btn-sm rounded-pill btn-light waves-effect', { activeBtnFinalizado: estadoActivoRemision == 'borrador' }]">
											Borrador
											<span class="badge bg-danger ms-1 rounded-pill my-1" v-text="remisionesold.filter(remision => remision.estado == 1).length"></span>
										</button>
	
										<button type="button" @click="CambiarNavRemision('despachado')"
											:class="['btn btn-sm rounded-pill btn-light waves-effect', { activeBtnFinalizado: estadoActivoRemision == 'despachado' }]">
											Despachado
											<span class="badge bg-danger ms-1 rounded-pill my-1" v-text="remisionesold.filter(remision => remision.estado == 2).length"></span>
										</button>
									</div>
									<div id="tabla-remisiones-movil" style="white-space: nowrap;">
										<div class="row border-bottom mx-0 px-0" style="position: sticky; top: 0; z-index: 10;">
											<div class="col-5 mt-2 pt-2 ps-2 pe-4">
												<h6>Código</h6>
											</div>
											<!-- <div class="col-2 mt-2 pt-2 text-center">
												<h6>Fecha</h6>
											</div> -->
											<div class="col-4 mt-2 pt-2 text-center">
												<h6>Transportadora</h6>
											</div>
											<div class="col-3 mt-2 pb-2 pt-2 text-center">
												<h6>Estado</h6>
											</div>
										</div>
										<div style="max-height: 72vh; overflow-y: auto;">
											<div class="row border-bottom card-radicado mx-0 px-0" v-for="item in remisiones" @click="MostrarRemision(item.id, 'ver')" style="cursor: pointer;">
												<div class="col-5 py-2 ps-2 pe-2">
													<div class="d-flex flex-grow-1 overflow-hidden">
														<div>
															<h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado" style="cursor: pointer" v-text="item.codigo">-- Código Remisión --</h5>
															<p class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="item.nombre_obra" >-- nombre obra --</p>
														</div>
													</div>
												</div>
												<!-- <div class="col-2 align-items-center text-center py-2 ps-0 pe-2">
													<p class="fs-12 text-muted text-truncate my-2 text-uppercase" v-text="formatDate(item.fecha)"></p>
												</div> -->
												<div class="col-4 align-items-center text-center py-2 ps-0 pe-2">
													<p class="fs-12 text-muted text-truncate my-2 text-uppercase" v-text="item.transportadora ? item.transportadora : 'SIN ASIGNAR'"></p>
												</div>
												<div class="col-3 align-items-center text-center py-2  px-0">
													<span class="badge bg-soft-warning my-2 text-warning" v-show="item.estado == 1">En Planta</span>
													<span class="badge bg-soft-success my-2 text-success" v-show="item.estado == 2">Despachado</span>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- <div id="remisiones-lines-movil" v-if="mostrarRemisionesLines">
					<div class="row" style="position: sticky; top: 0; z-index: 11;">
						<div class="col-12 px-1">
							<div class="card mb-1">
								<div class="card-header p-1">
									<a style="cursor: pointer; position: absolute; left: 10px; top: 50%; transform: translateY(-50%);" class="d-flex align-items-center text-muted fs-14" @click="Volver('movil')">
										<i class="ri ri-arrow-left-s-line fs-20"></i>
										<span class="ms-1">Volver</span>
									</a>
									<h5 class="text-center my-2">Órdenes Producción</h5>
								</div>
							</div>
						</div>
					</div>
					<div class="row" v-show="countSeleccionados > 0" style="position: sticky; top: 0; z-index: 10;">
						<div class="col-12 px-1 mt-0">
							<div class="card mb-1">
								<div class="card-header p-2 d-flex justify-content-end align-items-center gap-2">
									<div v-show="countSeleccionados > 0">
										<button type="button" class="btn btn-secondary btn-label waves-effect right waves-light d-flex align-items-center" @click="AbrirModalRemision('movil')">
											<span class="badge bg-danger me-2">@{{countSeleccionados}}</span>
											<i class="ri-arrow-right-s-line label-icon align-middle fs-16 ms-2"></i>
											Despachar
										</button>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="row"  >
						<div class="col-12 px-1">
							<div class="accordion lefticon-accordion custom-icon custom-accordionwithicon accordion-border-box " :class="getClasRadicado()" id="accordionBordered">
								<div class="accordion-item shadow mt-2 mx-0">
									<h2 class="accordion-header" id="accordionborderedExample2" style="position: sticky; top: 0; z-index: 9;">
										<button class="accordion-button ps-4" type="button" data-bs-toggle="collapse" aria-expanded="true" aria-controls="accor_borderedExamplecollapse2">
											<div>
												Radicado: @{{registroRadicado.codigo_radicado}} <br>
												@{{ registroRadicado.nombre_obra }}
											</div>
											<div class="form-check mt-0 ms-auto">
												<input class="form-check-input input-check check-tamano" @change="SeleccionarTodos()" v-model="todos_seleccionados" type="checkbox">
											</div>
										</button>
									</h2>
									<div  class="accordion-collapse collapse show" aria-labelledby="accordionborderedExample2" data-bs-parent="#accordionBordered" style="max-height: 78vh; overflow-y: auto;">
										<div class="accordion-body" >
											<div v-for="(item, index) in ordenes_produccion_radicados" :key="index">
												<div class="mb-3">
													<div class="d-flex justify-content-between align-items-center">
														<div>
															<h6 class="text-muted">Código Orden: <span class="text-dark">@{{item.orden_produccion}}</span></h6>
														</div>
														<div class="form-check mt-0">
															<input class="form-check-input input-check check-tamano"  v-model="item.seleccionado" type="checkbox" @change="SeleccionarOrden()" type="checkbox">
														</div>
													</div>
													<h6 class="text-muted">Estructura: <span class="text-dark">@{{completarConCeros(item.numero_estructura)}}</span></h6>
													<div class="d-flex align-items-center">
														<h6 class="text-muted">Descripción: <span class="text-dark">@{{item.descripcion}}</span></h6>
														<span class="badge bg-soft-success text-success ms-2 mb-1" v-show="item.estado == 1">En Planta</span>
													</div>
													<h6 class="text-muted">Cantidad: <span class="text-dark">@{{item.cantidad_estructuras}}</span></h6>
													<h6 class="text-muted">Observación: <span class="text-dark">@{{item.observacion ? item.observacion : 'SIN OBSERVACIÓN'}}</span></h6>
												</div>
												<hr>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div> -->
				<div v-show="mostrarFormulario" id="formulario-encabezado-remision-pc">
					<div class="card mb-2">
						<div class="card-header border-bottom-dashed">
							<div class="d-flex align-items-center">
								<h3 class="card-title mb-0 flex-grow-1" v-text="'Remisión'"></h3>
								<div class="flex-shrink-0">
									<div class="d-flex gap-2 flex-wrap">
										<button class="btn btn-sm btn-danger" @click="Volver('movilFormulario')">
											<i class="ri-close-circle-line"></i>&nbsp;Cancelar </button>
										<button 
											v-if="esModoEdicion == 1" 
											class="btn btn-sm btn-success botones" 
											@click="EditarRemision()">
											<i class="ri-save-line"></i>&nbsp;Actualizar 
										</button>
										<button 
											v-else 
											class="btn btn-sm btn-success botones" 
											@click="ActualizarRemision()">
											<i class="ri-save-line"></i>&nbsp;Guardar 
										</button>
									</div>
								</div>
							</div>
						</div>
						<div class="px-3">
							<div class="row mt-3">
								<div class="col-6">
									<div class="mb-3">
										<label class="form-label" for="">Código</label>
										<input v-if="botonMostrar != 'ver'" type="text" v-model="registroFormulario.codigo" class="form-control accionRemision" placeholder="Ingrese Código">
										<p v-if="botonMostrar == 'ver'" class="fs-12 text-muted text-truncate my-0 text-uppercase" v-text="registroFormulario.codigo"></p>
									</div>
								</div>
								<div class="col-6">
									<div class="mb-3">
										<label class="form-label" for="">Fecha</label>
										<input v-if="botonMostrar != 'ver'" id="fecha" type="text" class="form-control" :value="formatDate(registroFormulario.fecha)" disabled/>
										<p v-if="botonMostrar == 'ver'" class="fs-12 text-muted text-truncate my-0 text-uppercase" v-text="formatDate(registroFormulario.fecha)"></p>
									</div>
								</div>
							</div>
							<div class="row mb-3">
								<div class="form-group col-12">
									<label class="form-label">Contrato</label>
									<div v-show="botonMostrar != 'ver'">
										<select class="form-control select2Filtro" id="sel_contrato" style="width: 100%;" disabled>
											<option value="0">Seleccione...</option>
											<option v-for="contrato in contratos" :value="contrato.id" v-text="contrato.consecutivo + ' - ' + contrato.nombreCliente"></option>
										</select>
									</div>
									<p v-show="botonMostrar == 'ver'" class="fs-12 text-muted text-truncate my-0 text-uppercase" v-text="registroFormulario.consecutivo + ' - ' + registroFormulario.nombre_cliente"></p>
								</div>
							</div>
							<div class="row">
								<div class="form-group col-12">
									<div class="mb-3">
										<label class="form-label" for="">Dirección Obra</label>
										<input v-show="botonMostrar != 'ver'" id="txt_direccion" type="text" class="form-control" v-model="registroFormulario.direccion" :disabled="true">
										<p v-show="botonMostrar == 'ver'" class="fs-12 text-muted text-truncate my-0 text-uppercase" v-text="registroFormulario.direccion"></p>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="form-group col-12">
									<div class="mb-3">
										<label class="form-label" for="">Ciudad Obra</label>
										<input v-show="botonMostrar != 'ver'" id="txt_ciudad" type="text"  class="form-control" v-model="registroFormulario.ciudad" :disabled="true">
										<p v-show="botonMostrar == 'ver'" class="fs-12 text-muted text-truncate my-0 text-uppercase" v-text="registroFormulario.ciudad"></p>
									</div>
								</div>
							</div>
							<div class="row mb-3">
								<div class="form-group col-6">
									<div>
										<label class="form-label">Sello de Seguridad</label>
										<input v-show="botonMostrar != 'ver'" v-model="registroFormulario.sello_seguridad" type="text" class="form-control accionRemision" placeholder="Ingrese Sello de Seguridad">
										<p v-show="botonMostrar == 'ver'" class="fs-12 text-muted text-truncate my-0 text-uppercase" v-text="registroFormulario.sello_seguridad"></p>
									</div>
								</div>
								<div class="col-6">
									<div class="d-flex justify-content-between align-items-center">
										<label class="form-label">Transportadora</label>
										<!-- <button class="btn btn-link text-success p-0 m-0 border-0 shadow-none text-decoration-none" @click="NuevaTransportadora()"><i class="ri-add-line"></i>&nbsp;Nuevo</button> -->
									</div>
									<div v-show="botonMostrar != 'ver'">
										<select class="form-control select2Filtro" id="sel_transportadora" style="width: 100%;">
											<option value="0">Seleccione...</option>
											<option v-for="transportadora in transportadoras" :value="transportadora.id" v-text="transportadora.descripcion"></option>
										</select>
									</div>
									<p v-show="botonMostrar == 'ver'" class="fs-12 text-muted text-truncate my-0 text-uppercase" v-text="registroFormulario.transportadora"></p>
								</div>
							</div>
							<div class="row mb-3">
								<div class="col-6">
									<div class="d-flex justify-content-between align-items-center">
										<label class="form-label">Conductor</label>
										<!-- <button class="btn btn-link text-success p-0 m-0 border-0 shadow-none text-decoration-none" @click="NuevoConductor()"><i class="ri-add-line"></i>&nbsp;Nuevo</button> -->
									</div>
									<div v-show="botonMostrar != 'ver'">
										<select class="form-control select2Filtro" id="sel_conductor" style="width: 100%;">
											<option value="0">Seleccione...</option>
											<option v-for="conductor in conductores" :value="conductor.id" v-text="conductor.nombre + ' ' + conductor.apellido"></option>
										</select>
									</div>
									<p v-show="botonMostrar == 'ver'" class="fs-12 text-muted text-truncate my-0 text-uppercase" v-text="registroFormulario.nombre_conductor + ' ' + registroFormulario.apellido_conductor"></p>
								</div>
								<div class="col-6">
									<div class="d-flex justify-content-between align-items-center">
										<label class="form-label">Placa Vehículo</label>
										<!-- <button class="btn btn-link text-success p-0 m-0 border-0 shadow-none text-decoration-none" @click="NuevoVehiculo()"><i class="ri-add-line"></i>&nbsp;Nuevo</button> -->
									</div>
									<div v-show="botonMostrar != 'ver'">
										<select class="form-control select2Filtro" id="sel_vehiculo" style="width: 100%;">
											<option value="0">Seleccione...</option>
											<option v-for="vehiculo in vehiculos" :value="vehiculo.id" v-text="vehiculo.descripcion"></option>
										</select>
									</div>
									<p v-if="botonMostrar == 'ver'" class="fs-12 text-muted text-truncate my-0 text-uppercase" v-text="registroFormulario.placa"></p>
								</div>
							</div>
							<div class="row">
								<div class="form-group col-12">
									<div class="mb-3">
										<label class="form-label">Valor</label>
										<input v-show="botonMostrar != 'ver'" id="valorRemision" type="text" class="form-control accionRemision" placeholder="Ingrese Valor" @input="FormatoNumeroMilesFormulario()">
										<p v-show="botonMostrar == 'ver'" class="fs-12 text-muted text-truncate my-0 text-uppercase" v-text="FormatearNumeroParaMostrar(registroFormulario.valor)"></p>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="form-group">
									<div class="col-12 mb-3 pb-2">
										<label class="form-label">Observación</label>
										<textarea v-if="botonMostrar != 'ver'" class="form-control accionRemision" v-model="registroFormulario.observaciones" id="exampleFormControlTextarea" placeholder="Observación" rows="3"></textarea>
										<p v-if="botonMostrar == 'ver'" class="fs-12 text-muted text-truncate my-0 text-uppercase" v-text="registroFormulario.observaciones"></p>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="card">
						<div class="card-header border-bottom-dashed">
							<div class="d-flex align-items-center">
								<h3 class="card-title mb-0 flex-grow-1">Detalles</h3>
								<div class="flex-shrink-0">
									<div class="d-flex gap-2 flex-wrap">
										<!-- <button class="btn btn-sm btn-success botonesLines" @click="NuevoItem()">
											<i class="fas fa-plus"></i>&nbsp;Agregar Item </button> -->
									</div>
								</div>
							</div>
						</div>
						<div style="padding: 1%;">
							<div id="tabla-remisiones-movil" style="white-space: nowrap;">
								<div class="row border-bottom mx-0 px-0" style="position: sticky; top: 0; z-index: 10;">
									<div class="col-6 mt-2 pt-2 ps-2">
										<h6>Orden Producción</h6>
									</div>
									<!-- <div class="col-2 mt-2 pt-2 text-center">
										<h6>Fecha</h6>
									</div> -->
									<div class="col-3 mt-2 pt-2 text-center">
										<h6>Cantidad</h6>
									</div>
									<!-- <div class="col-3 mt-2 pt-2 text-center">
										<h6>Observación</h6>
									</div> -->
									<div class="col-3 mt-2 pb-2 pt-2 text-center">
										<h6>Estado</h6>
									</div>
								</div>
								<div style="max-height: 72vh; overflow-y: auto;">
									<div class="row border-bottom card-radicado mx-0 px-0" v-for="item in remisionesLines" style="cursor: pointer;">
										<div class="col-6 py-2 ps-2 pe-2">
											<div class="d-flex flex-grow-1 overflow-hidden">
												<div>
													<h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado" style="cursor: pointer" v-text="item.orden_produccion"></h5>
													<p class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="item.descripcion" >-- descripcion --</p>
												</div>
											</div>
										</div>
										<div class="col-3 align-items-center text-center py-2 ps-0 pe-2">
											<p class="fs-12 text-muted text-truncate my-2 text-uppercase" v-text="item.cantidad"></p>
										</div>
										<!-- <div class="col-4 align-items-center text-center py-2 ps-0 pe-2">
											<p class="fs-12 text-muted text-truncate my-2 text-uppercase" v-text="item.observacion ? item.observacion : 'SIN OBSERVACIÓN'"></p>
										</div> -->
										<div class="col-3 align-items-center text-center py-2  px-0">
											<span class="badge bg-soft-warning my-2 text-warning" v-show="item.estado == 1">En Planta</span>
											<span class="badge bg-soft-success my-2 text-success" v-show="item.estado == 2">Despachado</span>
										</div>
									</div>
								</div>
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
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
<!-- <link rel="stylesheet" type="text/css" href="https://npmcdn.com/flatpickr/dist/themes/airbnb.css"> -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tarekraafat/autocomplete.js@10.2.9/dist/css/autoComplete.02.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
    .activeBtnFinalizado {
        color: #ffffff !important;
        /* font-weight: bold !important; */
        background-color: #45cb85 !important; /* Success */
    }
    .check-tamano {
        width: 20px;
        height: 20px;
    }
    .custom-icon .accordion-icon::after {
        background-image: none !important;
        font-family: "Material Design Icons";
        content: "\f0142";  /* El código del icono */
        font-size: 1.1rem;
        vertical-align: middle;  /* Asegura la alineación vertical del icono */
        line-height: 1;  /* Ajuste de la altura de la línea para alinear correctamente */
        position: absolute;  /* Necesario para posicionar el icono dentro del contenedor del botón */
        left: 1.25rem;  /* Ubicación horizontal del icono */
        top: 30px !important;  /* Coloca el icono en el centro vertical del contenedor */
        transform: translateY(-50%);  /* Ajuste para asegurar que el icono esté perfectamente centrado */
        pointer-events: none;  /* Evita que el pseudo-elemento interfiera con la interacción */
        transition: top 0.2s ease-in-out;  /* Añade una transición suave en el cambio de posición */
    }
    .lefticon-accordion .accordion-button:not(.collapsed):after {
        top: 24px !important;
    }
	.lefticon-accordion .accordion-button:after {
		display: none !important;
	}
</style> 
@stop @section('js') 
<script>
    setTimeout(() => {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
    }, 1000);
</script>
{{-- librerias extgernas --}}
<script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ==" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@tarekraafat/autocomplete.js@10.2.9/dist/autoComplete.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js" integrity="sha384-NaWTHo/8YCBYJ59830LTz/P4aQZK1sS0SneOgAvhsIl3zBu8r9RevNg5lHCHAuQ/" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.4/jspdf.plugin.autotable.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cleave.js/1.0.2/cleave.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.2/html2pdf.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
{{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script> --}}
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script src="/js/global.js"></script>
{{-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> --}}
<script src="/js/remisiones/tools.js"></script>
<script src="/js/remisiones/remisiones.js?v=<?php echo date('YmdHis'); ?>">

</script>
<script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
{{-- <script src="{{ URL::asset('build/js/pages/select2.init.js')}}"></script> --}} @stop