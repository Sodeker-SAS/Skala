@extends('layouts.velzon.master')
@section('title', 'Control Calidad')
@section('content_header')
    Listado Control Calidad
@stop
@section('content')
<div  id="app">
    <div id="pagina_principal">
        <div id="vista-principal-pc" v-if="!isMobile">
            <div id="barraSuperior" class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center">
						<a style="cursor: pointer" @click="Volver('pc')" v-show="btnMostrar == 'Ver'"><i class="ri ri-arrow-left-s-line fs-20"></i></a>
						<h4 class="mb-2 mt-2" style="margin-left: 15px;">
							Control Calidad
						</h4>
                    </div>
                </div>
            </div>
			<div id="listado-control-ensamble">
				<div class="card mb-1">
					<div class="row">
						<div class="col-10">
							<div class="d-flex justify-content-between align-items-center">
								<ul role="tablist" class="nav nav-tabs nav-tabs-custom nav-success mb-0 flex-grow-1">
									<li role="presentation" class="nav-item">
										<a id="todos" data-bs-toggle="tab" href="#hometodos" role="tab" aria-selected="false" tabindex="-1"
											class="nav-link All py-3"
											@click="CambiarNav('todos')"
											:class="{ 'active': estadoActivo == 'todos' }">
											<i class="ri-apps-2-line me-1 align-bottom"></i>&nbsp;Todos &nbsp;
											<span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
													v-text="control_calidadold.length"></span>
										</a>
									</li>
									<li role="presentation" class="nav-item">
										<a id="creado" data-bs-toggle="tab" href="#home1creado" role="tab" aria-selected="false" tabindex="-1"
											class="nav-link All py-3"
											@click="CambiarNav('creado')"
											:class="{ 'active': estadoActivo == 'creado' }">
											<i class="ri-add-circle-line me-1 align-bottom"></i>&nbsp;Creado &nbsp;
											<span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
													v-text="control_calidadold.filter(item => item.estado == 1).length"></span>
										</a>
									</li>
									<li role="presentation" class="nav-item">
										<a id="en-curso" data-bs-toggle="tab" href="#home2en-proceso" role="tab" aria-selected="false" tabindex="-1"
											class="nav-link All py-3"
											@click="CambiarNav('en_proceso')"
											:class="{ 'active': estadoActivo == 'en_proceso' }">
											<i class="ri-time-line me-1 align-bottom"></i>&nbsp;En Proceso &nbsp;
											<span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
													v-text="control_calidadold.filter(item => item.estado == 2).length"></span>
										</a>
									</li>
									<li role="presentation" class="nav-item">
										<a id="finalizado" data-bs-toggle="tab" href="#home3finalizado" role="tab" aria-selected="false" tabindex="-1"
											class="nav-link All py-3"
											@click="CambiarNav('finalizado')"
											:class="{ 'active': estadoActivo == 'finalizado' }">
											<i class="ri-checkbox-circle-line me-1 align-bottom"></i>&nbsp;Finalizado &nbsp;
											<span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
													v-text="control_calidadold.filter(item => item.estado == 3).length"></span>
										</a>
									</li>
								</ul>
							</div>
						</div>
						<div class="col-2 d-flex align-items-center justify-content-end pe-4">
							<button type="button" class="btn  btn-primary shadow-none" @click="MostrarFiltros()"><i class="ri-filter-line align-bottom fs-14"></i></button>
						</div>
					</div>
				</div>
				<div class="card mb-1 p-3" id="filtros" v-show="mostrarFiltros">
					<div class="row">
						<div class="col">
							<label class="label-control">Cod radicado</label>
							<input type="number" id="txt_cod_rad_filtro" class="form-control" placeholder="Código radicado" @keyup.enter="FiltrarOrdenesEnsamble()">
						</div>
						<div class="col">
							<label class="label-control">Obra</label>
							<div class="d-flex">
								<select id="sel_obra" class="form-control select2Filtro" @keyup.enter="FiltrarOrdenesEnsamble()" >
									<option  value="todos">Todos</option>
									<option :value="item.id_radicado" v-for="item in obras" v-text="item.consecutivo + ' - ' +item.nombre_obra"></option>
								</select>
								<button type="button" class="btn btn-primary mx-3" @click="FiltrarOrdenesEnsamble()">
									<i class=" ri-search-line me-1 align-bottom"></i>
								</button>
							</div>
						</div>
					</div>
				</div>
				<div class="card">
					<div class="card-body px-1 pt-0">
						<div id="tabla-control-ensamble">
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
								<div class="col-3 mt-2 pb-2 pt-2  d-flex align-items-center">
									<h6 class="mb-0">Fecha Creación</h6>
								</div>
								<div class="col-5 mt-2 pb-2 pt-2  d-flex align-items-center">
									<h6 class="mb-0" >Radicado</h6>
								</div>
								<div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center">
									<h6 class="mb-0">Estado</h6>
								</div>
								<div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
									<h6 class="mb-0 ">Adjuntos</h6>
								</div>
							</div>
							<div class="row border-bottom card-radicado mx-1 px-0" v-for="(item, index) in control_calidad" style="cursor: pointer;" >
								<div class="col-2 sticky-column py-2" @click="MostrarControlEnsamble(item.id,'pc')">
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
								<div class="col-3 align-items-center py-2" @click="MostrarControlEnsamble(item.id,'pc')">
									<p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="convertirFechaMostrar(item.fecha)" style="cursor:pointer;"></p>
								</div>
								<div class="col-5 align-items-center py-2" style="cursor:pointer;" @click="MostrarControlEnsamble(item.id,'pc')">
									<div class="d-flex flex-grow-1 overflow-hidden">
										<div>
											<h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado" style="cursor: pointer" v-text="item.consecutivo_radicado">-- consecutivo radicado --</h5>
											<p id="obra" class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="item.nombre_obra" >-- nombre obra --</p>
										</div>
									</div>
								</div>
								<div class="col-1 align-items-center py-2" @click="MostrarControlEnsamble(item.id,'pc')">
									<span class="badge bg-soft-info my-2  text-info" v-show="item.estado == 1">Creado</span>
									<span class="badge bg-soft-warning my-2 text-warning" v-show="item.estado == 2">En Proceso</span>
									<span class="badge bg-soft-success my-2 text-success" v-show="item.estado == 3">Finalizado</span>
									<span class="badge bg-soft-dark my-2 text-dark" v-show="item.estado == 4">Borrador</span>
								</div>
								<div class="col-1 py-2 text-center" style="vertical-align: middle;">
									<button @click="AbrirOffCanvasAdjuntos(item)" type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle shadow-none" data-bs-toggle="tooltip" data-bs-placement="top" title="Ver Adjuntos">
										<i class="ri-archive-line fs-18"></i>
										<span class="position-absolute topbar-badge cartitem-badge fs-10 translate-middle badge rounded-pill bg-danger" v-text="item.adjuntos?.length || 0"></span>
									</button>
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
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="crossorigin="anonymous" referrerpolicy="no-referrer" />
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
		@media (min-height: 830px) {
			.max-height-class {
				max-height: 45vh !important;
				overflow-y: auto !important;
				scrollbar-width: thin; /* Firefox */
			}
		}

		@media (max-height: 829px) {
			.max-height-class {
				max-height: 32vh !important;
				overflow-y: auto !important;
				scrollbar-width: thin; /* Firefox */
			}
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
	<script src="https://cdn.jsdelivr.net/npm/lodash@4.17.21/lodash.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/cleave.js@1.6.0/dist/cleave.min.js"></script>
	<script src="/js/base_ordenes_produccion/componentes/comp-lista-adjuntos.js"></script>



	<script src="{{ URL::asset('build/js/app.js') }}"></script>
	<script src="/js/global.js"></script>
	{{-- <script src="/js/control_calidad/tools.js?v=<?php echo date('YmdHis'); ?>"></script>--}}
	<script src="/js/control_calidad/control_calidad.js?v=<?php echo date('YmdHis'); ?>"></script>
@stop

