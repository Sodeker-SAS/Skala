@extends('layouts.velzon.master')
@section('title', 'Produccion')
@section('content_header')
    Programación producción
@stop

@section('content')
    <div  id="app">
        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasReporteSemanal" aria-labelledby="offcanvasRightLabel">
            <div class="offcanvas-header bg-light">
                <div class="d-flex w-100">
                    <h5 id="offcanvasRightLabel m-0">Reporte Semanal</h5>
                </div>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body px-3">
                <div class="row">
                    <div class="col-4 text-center">
                        <h6 class="text-muted  text-uppercase fw-semibold">Actividad</h6>
                    </div>
                    <div class="col-8 text-end">
                        <h6 class="text-muted  text-uppercase fw-semibold">Área X Cantidad</h6>
                    </div>
                </div>
                <div class="accordion lefticon-accordion custom-icon custom-accordionwithicon accordion-border-box mt-3" v-for="(item, index) in reporteSemanalOpe" :key="index">
                    <div class="accordion-item shadow">
                        <h2 class="accordion-header" :id="'accordionHeader' + index">
                            <button class="accordion-button accordion-icon text-uppercase  d-flex align-items-center justify-content-start"
                                    type="button"
                                    :class="{'collapsed': !isAccordionActive(index)}"
                                    :aria-expanded="isAccordionActive(index)"
                                    @click="toggleAccordion(index)">  <!-- Evita que se cierre -->
                                @{{ item.nombre_actividad }}
                                <span class="ms-auto pe-3" v-text="formatearNumero(item.total)"></span>
                                <span v-if="isAccordionActive(index)" @click.stop="FiltrarOrdenesXActividad(item.ids_ordenes, null, null)" class="btn btn-sm btn-soft-primary px-1 py-0 me-1">
                                    <i class="ri-filter-line align-bottom fs-13"></i>
                                </span>
                            </button>
                        </h2>
                        <div :id="'accordionReporteSemanal' + index" class="accordion-collapse" :class="{'collapse': !isAccordionActive(index)}" :aria-labelledby="'accordionHeader' + index">
                            <div class="accordion-body px-2 pt-1">
                                <div class="accordion nesting2-accordion custom-icon custom-accordionwithicon accordion-border-box mt-2" v-for="(obra, obraIndex) in item.obras" :key="obraIndex">
                                    <div class="accordion-item shadow">
                                        <h2 class="accordion-header" :id="'accordionHeader' + obraIndex">
                                            <button class="accordion-button accordion-icon text-uppercase text-muted pe-3"
                                                :aria-expanded="isAccordionActiveObra(obraIndex)"
                                                :class="{'collapsed': !isAccordionActiveObra(obraIndex)}"
                                                @click="toggleAccordionObra(obraIndex)"
                                                >
                                                @{{ obra.nombre_obra }}
                                                <span class="ms-auto pe-3" v-text="formatearNumero(obra.total)"></span>
                                                <span class="btn btn-sm btn-soft-primary px-1 py-0" @click.stop="FiltrarOrdenesXActividad(item.ids_ordenes,obra.id_obra,null)"><i class="ri-filter-line   align-bottom fs-13"></i></span>
                                            </button>
                                        </h2>
                                        <div :id="'accordionReporteSemanal' + item.nombre_actividad + obraIndex" :class="{'collapse': !isAccordionActiveObra(obraIndex)}" class="accordion-collapse">
                                            <div class="accordion-body px-2 pt-1">
                                                <div class="accordion nesting4-accordion custom-icon custom-accordionwithicon accordion-border-box mt-2" v-for="(sistema, sistemaIndex) in obra.sistemas" :key="sistemaIndex">
                                                    <div class="accordion-item shadow">
                                                        <h2 class="accordion-header" :id="'accordionHeader' + sistemaIndex">
                                                            <button class="collapsed text-uppercase pe-2" type="button"
                                                                style="position: relative;display: flex;align-items: center;width: 100%;padding: var(--vz-accordion-btn-padding-y) var(--vz-accordion-btn-padding-x);font-size: .8125rem;color: var(--vz-accordion-btn-color);text-align: left;background-color: var(--vz-accordion-btn-bg);border: 0;border-radius: 0; overflow-anchor: none; transition: var(--vz-accordion-transition);">
                                                                @{{ sistema.nombre_sistema }}
                                                                <span class="ms-auto pe-3" v-text="formatearNumero(sistema.total)"></span>
                                                                <span class="btn btn-sm btn-soft-primary px-1 py-0" @click="FiltrarOrdenesXActividad(item.ids_ordenes,obra.id_obra,sistema.id_sistema)"><i class="ri-filter-line  align-bottom fs-13"></i></button>
                                                            </button>
                                                        </h2>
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
            <div class="offcanvas-footer border-top p-3 bg-light text-start">
                <div class="row mb-2">
                    <div class="row">
                        <div class="col-6">
                            <label class="form-label text-start fs-5 ps-4">Total</label>
                        </div>
                        <div class="col-6">
                            <p class="form-control-plaintext text-end mb-0 py-0 fs-5" v-text="formatearNumero(totalGeneral)"></p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <button type="button" class="btn btn-success w-100 d-flex justify-content-center align-items-center" @click="exportarReporteSemanalOpe()"><i class="ri ri-file-excel-2-line"></i>&nbsp;Exportar</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasReporteLineasProduccion" aria-labelledby="offcanvasRightLabel">
            <div class="offcanvas-header bg-light">
                <div class="d-flex w-100">
                    <h5 id="offcanvasRightLabel m-0">Reporte Líneas</h5>
                </div>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body ps-2 pe-3 pt-0" style="overflow-x: hidden !important;">
                <div class="row">
                    <!-- Cabecera -->
                    <div class="row border-bottom ms-1 px-0"
                        style="position: sticky; top: 0px; background: white; z-index: 1; border-bottom: 2px solid rgb(222, 226, 230);">
                        <div class="col-5 mt-0 pt-2 d-flex align-items-center border-end" style="left: 0px;">
                            <h6 class="text-center">Línea</h6>
                        </div>
                        <div class="col-7 mt-0 pb-0 pt-2 align-items-center border-end bg-light">
                            <div class="row">
                                <div class="col-12">
                                    <h6 class="text-center">Totales</h6>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6 px-1 border-end">
                                    <h6 class="text-center">M2</h6>
                                </div>
                                <div class="col-6">
                                    <h6 class="text-center">CANT</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row border-bottom card-radicado ms-1 px-0" v-for="item in totalPorLineasProduccion">
                        <div class="col-5 py-2 px-2 border-end" style="left: 0px;">
                            <div>
                                <p id="obra" class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="item.nombre">
                                    Línea 0
                                </p>
                            </div>
                        </div>
                        <div class="col-7 align-items-center py-0 px-1 border-end bg-light ">
                            <div class="row">
                                <div class="col-6 border-end">
                                    <p class="text-muted text-truncate fs-12 my-2 py-2 text-uppercase px-0 text-center" v-text="formatear_numeros(item.total_area)">0,00</p>
                                </div>
                                <div class="col-6">
                                    <p class="text-muted text-truncate fs-12 my-2 py-2 text-uppercase px-0 text-center" v-text="formatear_numeros(item.total_cant)">0,00</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="offcanvas-footer border-top p-3 pt-2 bg-light text-start">
                <div class="row mb-2">
                    <!-- <div class="row">
                        <div class="col-6">
                            <label class="form-label text-start fs-5 ps-4">Total</label>
                        </div>
                        <div class="col-6">
                            <p class="form-control-plaintext text-end mb-0 py-0 fs-5" v-text="formatear_numeros(totalGeneral)"></p>
                        </div>
                    </div> -->
                    <!-- Totales al final -->
                    <div class="row card-radicado ms-1 px-0 bg-light">
                        <div class="col-5 pt-3" style="left: 0px;">
                            <h5 class="fs-13 text-truncate mb-0">Totales</h5>
                        </div>
                        <div class="col-7 align-items-center py-0 px-1 bg-light">
                            <div class="row">
                                <div class="col-6">
                                    <p class="text-muted text-truncate fs-12 my-2 py-2 text-uppercase px-0 text-center" v-text="formatear_numeros(totalAreaPorLineasProduccion)">0,00</p>
                                </div>
                                <div class="col-6">
                                    <p class="text-muted text-truncate fs-12 my-2 py-2 text-uppercase px-0 text-center" v-text="formatear_numeros(totalCantidadPorLineasProduccion)">0,00</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <button type="button" @click="ExportarReporteLineasProduccion()" class="btn btn-success w-100 d-flex justify-content-center align-items-center"><i class="ri ri-file-excel-2-line"></i>&nbsp;Exportar</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
            <div class="offcanvas-header bg-light">
                <div class="d-flex w-100">
                    <h5 id="offcanvasRightLabel m-0">Control órden -</h5>&nbsp;
                    <h5 id="offcanvasRightLabel m-0" v-text="ordenProduccionSeleccionada.orden_produccion"></h5>
                </div>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <comp-lista-ordenes-produccion
                    v-if="mostrarComponentes"
                    :key="ordenProduccionSeleccionada.id"
                    :orden="ordenProduccionSeleccionada"
                    :ordenes-seleccionadas="multiplesOrdenesSeleccionadas"
                    :adjuntos-planos-produccion="adjuntosPlanosProduccion"
                    :adjuntos-consolidado-accesorios="adjuntosConsolidadoAccesorios"
                    :adjuntos-consolidado-aluminio="adjuntosConsolidadoAluminio"
                    :adjuntos-consolidado-cristal="adjuntosConsolidadoCristal"
                    :operarios-corte="operariosCorte"
                    :operarios-troquelado="operariosTroquelado"
                    :operarios-ensamble="operariosEnsamble"
                    :operarios-supervisores="operariosSupervisores"
                    :tipo-user="tipoUser"
                ></comp-lista-ordenes-produccion> 
            </div>

            <div class="offcanvas-foorter border-top p-3 text-center" v-show="ordenProduccionSeleccionada.estado != 3">
                <div class="row">
                    <div class="d-grid gap-2" >
                        <button class="btn btn-success waves-effect waves-light" type="button" @click="enviarOrdenProduccionDespacho()">Despacho</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight2" aria-labelledby="offcanvasRightLabel2">
            <div class="offcanvas-header bg-light">
                <div class="d-flex w-100">
                    <h5 id="offcanvasRightLabel m-0" v-text="'Control pintura - Rad. ' + ordenProduccionAgrupadoSeleccionada.consecutivo"></h5>&nbsp;
                </div>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <comp-registro-pintura 
                    :key="ordenProduccionAgrupadoSeleccionada.id"
                    :orden="ordenProduccionAgrupadoSeleccionada">
                </comp-registro-pintura>
            </div>
        </div>

        <div class="modal fade" id="iframeModal" tabindex="-1" role="dialog" aria-labelledby="iframeModalTitle" aria-hidden="true" style="width: 100% !important; ">
            <div class="modal-dialog modal-fullscreen" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="iframeModalTitle">Detalles del documento</h5>
                        <button type="button" class="btn btn-sm btn-close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true"></span>
                        </button>
                    </div> 
                    <div class="modal-body">
                        <iframe id="frame_vale" src="" frameborder="0" style="width:100% !important;height: 100% !important;"></iframe>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal_qr_code" tabindex="-1" role="dialog" aria-labelledby="modal_qr_code_title" aria-hidden="true" style="width: 100% !important; ">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal_qr_code_title">Código QR</h5>
                    </div>
                    <div class="modal-body text-center">
                        <img src="https://skala.sodeker.com/storage/imagenes/QR_SKALA.png" alt="">
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="modal_importar_planilla_produccion" tabindex="-1" role="dialog" aria-labelledby="modal_importar_planilla_produccion" aria-hidden="true" style="width: 100% !important; ">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header pb-3 bg-light">
                        <h5 class="modal-title">Importar Planilla Producción</h5>
                        <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <input type="file" id="file_archivo" name="file_archivo" class="dropify form-control" data-default-file accept=".xls,.xlsx" />
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-success btn-sm" @click="ImportarPlanillaProduccion()">Subir</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="modal_datos_importados" tabindex="-1" role="dialog" aria-labelledby="modal_datos_importados" aria-hidden="true" style="width: 100% !important; ">
            <div class="modal-dialog modal-fullscreen">
                <div class="modal-content">
                    <div class="modal-header pb-3 bg-light">
                        <h5 class="modal-title">Datos Importados</h5>
                        <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center px-1">
                        <div id="tabla-datos-importados">
                            <div class="row border-bottom mx-1 px-0">
                                <div class="col-2 mt-2 pb-2 pt-2 align-items-center sticky-column" style="left: 0px;">
                                    <div class="row">
                                        <div class="col-4 px-1">
                                            <h6>Radicado</h6>
                                        </div>
                                        <div class="col-3 px-1">
                                            <h6>Estrutura</h6>
                                        </div>
                                        <div class="col-5 px-1">
                                            <h6>N° OP</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                    <div class="row">
                                        <div class="col-6">
                                            <h6>ANCHO</h6>
                                        </div>
                                        <div class="col-6">
                                            <h6>ALTO</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                    <h6>PERFILES</h6>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                    <h6>CANTIDAD TOTAL OP</h6>
                                </div>
                                <div class="col-2 mt-2 pb-2 pt-2 align-items-center">
                                    <h6>NOMBRE DE OBRA</h6>
                                </div>
                                <div class="col-2 mt-2 pb-2 pt-2 align-items-center">
                                    <h6>DESCRIPCIÓN</h6>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                    <h6>SISTEMA</h6>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                    <h6>UBICACIÓN</h6>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                    <h6>Acciones</h6>
                                </div>
                            </div>
                            <div
                                class="row border-bottom mx-1 px-0"
                                :class="{ 'alert-danger alert-border-left': item.no_encontro_radicado || item.no_encontro_sistema || item.radicado_ya_existe }"
                                :style="(item.no_encontro_radicado || item.no_encontro_sistema || item.radicado_ya_existe) ? 'background-color: #f065480a;' : ''"
                                v-for="(item, index) in datos_importados"
                                :key="index"
                            >
                                <div class="col-2 align-items-center py-2" style="left: 0px;">
                                    <div class="row">
                                        <div class="col-4 px-1">
                                            <h5 class="fs-13 text-truncate my-2 text-info" v-if="item['consecutivo_radicado']" v-text="item['consecutivo_radicado']"></h5>
                                            <h5 class="fs-13 text-truncate my-2 text-info" v-if="!item['consecutivo_radicado']" v-text="item['N ° OBRA']"></h5>
                                        </div>
                                        <div class="col-3  px-1">
                                            <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-text="item['ESTRUCTURA']"></p>
                                        </div>
                                        <div class="col-5 px-1">
                                            <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-text="item['N° OP']"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2">
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-text="item['ANCHO (mm)']"></p>
                                        </div>
                                        <div class="col-6">
                                            <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-text="item['ALTO (mm)']"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2">
                                    <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-text="item['PERFILES']"></p>
                                </div>
                                <div class="col-1 align-items-center py-2">
                                    <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-text="item['CANTIDAD TOTAL OP DE RADICADO']"></p>
                                </div>
                                <div class="col-2 align-items-center py-2">
                                    <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-if="item['nombre_obra']" v-text="item['nombre_obra']"></p>
                                    <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-if="!item['nombre_obra']" v-text="item['NOMBRE DE OBRA']"></p>
                                </div>
                                <div class="col-2 align-items-center py-2">
                                    <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-text="item['DESCRIPCION']"></p>
                                </div>
                                <div class="col-1 align-items-center py-2">
                                    <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-if="item['nombre_sistema']" v-text="item['nombre_sistema']"></p>
                                    <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-if="!item['nombre_sistema']"  v-text="item['SISTEMA']"></p>
                                </div>
                                <div class="col-1 align-items-center py-2">
                                    <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-text="item['UBICACIÓN']"></p>
                                </div>
                                <div class="col-1 align-items-center py-2">
                                    <button class="btn btn-soft-danger btn-sm mt-1 ms-2" @click="EliminarDatoImportado(index)">
                                        <i class="ri-delete-bin-6-line"></i>
                                    </button>
                                    <button class="btn btn-soft-info btn-sm mt-1 ms-2" @click="MostrarAlertaImportado(index,item.mostrarAlerta)" v-if="item.no_encontro_radicado || item.no_encontro_sistema || item.radicado_ya_existe">
                                        <i class="ri-alert-line fs-12"></i>
                                    </button>
                                </div>
                                <div class="col-12 py-2" v-if="item.mostrarAlerta">
                                    <div class="row">
                                        <div class="col-4">
                                            <div class="alert alert-danger alert-border-left alert-dismissible fade shadow show mb-0" role="alert" v-if="item.radicado_ya_existe">
                                                <i class="ri-error-warning-line me-3 align-middle"></i> La orden ya existe.
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="alert alert-danger alert-border-left alert-dismissible fade shadow show mb-0" role="alert" v-if="item.no_encontro_radicado">
                                                <i class="ri-error-warning-line me-3 align-middle"></i> No se encontró el radicado.
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="alert alert-danger alert-border-left alert-dismissible fade shadow show mb-0" role="alert" v-if="item.no_encontro_sistema">
                                                <i class="ri-error-warning-line me-3 align-middle"></i> No se encontró el sitema.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-success btn-sm" @click="GuardarDatosImportados()">Guardar</button>
                    </div>
                </div>
            </div>
        </div>

        <div id="pagina_principal">

            <div id="div_lista_radicados">
                <div class="row" id="barraSuperior">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center">
                            <a href="#!" v-show="mostrarReporteContratos || mostrarReporteSistemas" @click="NavegarBase('volver')"><i class="ri ri-arrow-left-s-line fs-18"></i></a>
                            <h4 class="mb-2 mt-2" style="margin-left: 15px" v-text="tituloHeader"></h4>
                        </div>
                    </div>
                </div>

                <div v-if="!mostrarReporteContratos && !mostrarReporteSistemas">

                    <div id="navegacion-base-ordenes-pc" class="card mb-1">
                        <div class="row">
                            <div class="col-6">
                                <ul class="nav nav-tabs nav-tabs-custom nav-success" role="tablist">
                                    <li class="nav-item" role="presentation" @click="NavegarBase('detallado')">
                                        <a class="nav-link All py-3 show" :class="{'active': tipoVista == 'detallado'}" data-bs-toggle="tab" id="All" href="#home1" role="tab" aria-selected="false" tabindex="-1">
                                            Detallado
                                        </a>
                                    </li>
                                    <li class="nav-item" role="presentation" @click="NavegarBase('agrupado')">
                                        <a class="nav-link py-3 Delivered" :class="{'active': tipoVista == 'agrupado'}" data-bs-toggle="tab" id="Delivered" href="#delivered" role="tab" aria-selected="false" tabindex="-1">
                                            Agrupado
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-6 text-end pt-2 px-4">
                                <button type="button" class="btn btn-soft-danger shadow-none" @click="AbrirModalImportarPlanillaProduccion()" v-show="idUsuario == 2"><i class="ri-file-excel-2-line me-1 align-bottom"></i> Importar</button>
                                <button type="button" class="btn btn-soft-success shadow-none" @click="ExportarOrdenesProduccion()"><i class="ri-file-excel-2-line me-1 align-bottom"></i> Exportar</button>
                                <div class="btn-group shadow mx-2" v-show="!isReporte">
                                    <button type="button" class="btn btn-primary shadow-none" @click="AbrirFiltros()"><i class=" ri-filter-line me-1 align-bottom"></i></button>
                                    <button type="button" class="btn btn-primary shadow-none dropdown-toggle dropdown-toggle-split" v-show="tipoUser != 'supervisor_pintura' && tipoUser != 'pintura' && tipoUser != 'supervisor_corte' && tipoUser != 'cortador'& tipoUser != 'corte'" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="#!" @click="filtrarOrdenes('todos')">Todos</a>
                                        <a class="dropdown-item" href="#!" @click="filtrarOrdenes('pendientes')">Semanal</a>
                                        <a class="dropdown-item" href="#!" @click="filtrarOrdenes('obras')">Obras/líneas</a>
                                        <a class="dropdown-item" href="#!" @click="filtrarOrdenes('sistemas')">Sistemas/líneas</a>
                                        <a class="dropdown-item" href="#!" @click="ObtenerInformacionPorLineaProduccion()">líneas</a>
                                        <a class="dropdown-item" href="#!"  @click="GenerarReporteSemanalOpe()" >Reporte Semanal</a>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-secondary btn-label waves-effect right waves-light" @click="AbrirOffcanvas()" v-show="multiplesOrdenesSeleccionadas.length > 0"><span class="badge bg-danger me-2" v-text="multiplesOrdenesSeleccionadas.length"></span><i class="ri-arrow-right-s-line label-icon align-middle fs-16 ms-2"></i>Actividades</button>
                            </div>
                        </div>
                    </div>

                    <div id="navegacion-base-ordenes-mobile" class="card mb-1">
                        <div class="row p-3">
                            <div class="col">
                                <label class="label-control">Cod radicado</label>
                                <input type="number" id="txt_cod_rad_filtro_mobile" class="form-control" placeholder="Código radicado" v-model="registroFiltro.codigoRadicado" @keyup.enter="filtrarOrdenes()">
                            </div>
                            <div class="col" v-if="tipoUser != 'supervisor_pintura'">
                                <label class="label-control">Nro orden</label>
                                <input type="number" class="form-control" placeholder="Nro orden" v-model="registroFiltro.numeroOrden" @keyup.enter="filtrarOrdenes()">
                            </div>
                        </div>
                        <div class="row px-3 pb-3 pt-0">
                            <div class="col">
                                <button class="btn btn-soft-primary w-100" @click="VerTodo()"><i class="ri-apps-2-line me-1 align-bottom"></i>Ver todo</button>
                            </div>
                            <div class="col">
                                <button class="btn btn-primary w-100" @click="filtrarOrdenes()"><i class="ri-search-line me-1 align-bottom"></i>Buscar</button>
                            </div>
                        </div>
                    </div>

                    <div class="card mb-1 p-3" v-show="mostrarFiltros">
                        <div class="row">
                            <div class="col">
                                <label class="label-control">Cod radicado</label>
                                <input type="number" id="txt_cod_rad_filtro" class="form-control" placeholder="Código radicado" v-model="registroFiltro.codigoRadicado" @keyup.enter="filtrarOrdenes()">
                            </div>
                            <div class="col" v-show="tipoVista != 'agrupado'">
                                <label for="" class="form-label">Fecha elaboración</label>
                                <div class="input-group">
                                    <input type="text" id="fecha_filtro_ordenes" class="form-control flatpickr-input active" placeholder="Fecha elaboración" required="" v-model="registroFiltro.fecha" @keyup.enter="filtrarOrdenes()">
                                    <span class="input-group-text"><i class="ri-calendar-event-line"></i></span>
                                </div>
                            </div>
                            <div class="col" v-show="tipoVista != 'agrupado'">
                                <label class="label-control">Nro orden</label>
                                <input type="text" class="form-control" placeholder="Nro orden" v-model="registroFiltro.numeroOrden" @keyup.enter="filtrarOrdenes()">
                            </div>

                            <div class="col" v-show="tipoVista != 'agrupado'">
                                <label class="label-control">Actividad</label>
                                <select id="sel_actividad_filtro" class="form-control select2" @keyup.enter="filtrarOrdenes()">
                                    <option class="text-dark" value="0">Todos</option>
                                    <option value="corte">Corte</option>
                                    <option value="troquelado">Troquelado</option>
                                    <option value="ensamble">Ensamble</option>
                                    <option value="calidad">Calidad</option>
                                    <option value="despacho">Despacho</option>
                                </select>
                            </div>

                            <div class="col" v-show="tipoVista != 'agrupado'"> 
                                <label class="label-control">Sistema</label>
                                <div class="d-flex">
                                    <select id="sel_sistema_filtro" class="form-control select2" @keyup.enter="filtrarOrdenes()">
                                        <option class="text-dark" value="0">Todos</option>
                                        <option value="SVELTE50">SVELTE50</option>
                                        <option value="INOX">INOX</option>
                                        <option value="UNITIZAED">UNITIZAED</option>
                                        <option value="AGP">AGP</option>
                                        <option value="3831">3831</option>
                                        <option value="NOVA MILANO">NOVA MILANO</option>
                                        <option value="MAXIMA">MAXIMA</option>
                                        <option value="TORINO">TORINO</option>
                                        <option value="TOSCANA">TOSCANA</option>
                                        <option value="PUERTAS">PUERTAS</option>
                                        <option value="VERONA">VERONA</option>
                                        <option value="PRACTIKA">PRACTIKA</option>
                                        <option value="KONCEPT">KONCEPT</option>
                                        <option value="SERIE 4446">SERIE 4446</option>
                                        <option value="SERIE35">SERIE35</option>
                                        <option value="8025">8025</option>
                                        <option value="CW-50">CW-50</option>
                                        <option value="DVB">DVB</option>
                                        <option value="3890">3890</option>
                                        <option value="VITRINA">VITRINA</option>
                                        <option value="MILANO">MILANO</option>
                                        <option value="PUERTAS">PUERTAS</option>
                                        <option value="PASAMANOS">PASAMANOS</option>
                                    </select>
                                    <button type="button" class="btn btn-primary mx-3" @click="filtrarOrdenes()">
                                        <i class=" ri-search-line me-1 align-bottom"></i>
                                    </button>
                                </div>

                            </div>


                        </div>
                    </div>
                    

                    <div id="card-ordenes-produccion-pc" class="card" style="padding: 0px;" v-if="sinResultadosBusqueda == false">

                        <div class="table-responsive" style="overflow-x: auto;">
                            <div id="tabla-ordenes-produccion" class="row mb-3 mt-3" style="min-width: 2000px; white-space: nowrap;">
                                <div class="row border-bottom mx-3 px-0">
                                    <div class="col-1 mt-2 pt-2 align-items-center sticky-column" style="left: 0">
                                        <div class="d-flex">
                                            <div class="form-check form-check-secondary" v-show="!isReporte && tipoUser != 'supervisor_pintura' && tipoUser != 'pintura' && tipoUser != 'supervisor_corte' && tipoUser != 'cortador'& tipoUser != 'corte' ">
                                                <input class="form-check-input " type="checkbox" id="check-box-seleccionar-todos" @input="seleccionarMultiplesOrdenesProduccion(null, 'todos')">
                                            </div>
                                            <h6>Radicado</h6>
                                        </div>
                                    </div>
                                    <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                        <div class="row">
                                            <div class="col-4 px-1">
                                                <h6>Est.</h6>
                                            </div>
                                            <div class="col-8 px-1">
                                                <h6>N. OP</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                        <div class="row">
                                            <div class="col-8">
                                                <h6>Fecha Elab</h6>
                                            </div>
                                            <div class="col-4">
                                                <h6>Días</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                        <div class="row">
                                            <div class="col-6">
                                                <h6>Ciudad</h6>
                                            </div>
                                            <div class="col-6 px-0">
                                                <h6>Sistema</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                        <h6>Color</h6>
                                    </div>
                                    <div class="col-2 mt-2 pb-2 pt-2 align-items-center">
                                        <div class="row">
                                            <div class="col-7">
                                                <h6>Descripción</h6>
                                            </div>
                                            <div class="col-5">
                                                <h6>Remisión</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                        <div class="row">
                                            <div class="col-5 px-0">
                                                <h6>Cant.</h6>
                                            </div>
                                            <div class="col-7">
                                                <h6>Medidas</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                        <div class="row">
                                            <div class="col-7">
                                                <h6>Área</h6>
                                            </div>
                                            <div class="col-5">
                                                <h6>Linea</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                        <h6>Cortador/es</h6>
                                    </div>
                                    <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                        <h6>Ensamblador/es</h6>
                                    </div>
                                    <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                        <h6>Actividad</h6>
                                    </div>
                                </div>
                                <div v-for="orden in ordenesProduccion[paginaActual]" 
                                        :key="orden.id" 
                                        class="row border-bottom card-radicado mx-3 px-0">
                                    <div class="col-1 sticky-column py-2 px-2" :class="estadoGeneralOrden(orden.estado_corte, orden.estado_troquelado, orden.estado_ensamble, orden.estado_liquidacion_ensamble, orden.estado_silicona, orden.estado_calidad, orden.estado_despacho,  orden.estado)"  style="left: 0">
                                        <div class="d-flex flex-grow-1 overflow-hidden">  
                                            <!-- Without labels Checkbox -->
                                            <div class="form-check form-check-secondary mt-2 mx-0" v-show="!isReporte && tipoUser != 'supervisor_pintura' && tipoUser != 'pintura' && tipoUser != 'supervisor_corte' && tipoUser != 'cortador'& tipoUser != 'corte'">
                                                <input class="form-check-input" type="checkbox" id="inlineCheckbox1" @input="seleccionarMultiplesOrdenesProduccion(orden, 'individual')" :checked="multiplesOrdenesSeleccionadas.includes(orden)">
                                            </div>
                                            <div>
                                                <h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado" 
                                                    v-text="orden.consecutivo_radicado" @click="seleccionarOrdenProduccion(orden.id)" style="cursor: pointer">-- Cod radicado --</h5>
                                                <p id="obra" class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="orden.nombre_obra"> -- nombre obra --</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-1 align-items-center py-2 px-1">
                                        <div class="row">
                                            <div class="col-4">
                                                <p class="text-muted text-truncate fs-12  mt-2 mb-0 text-uppercase px-0" v-text="completarConCeros(orden.numero_estructura)">-- Nro estructura --</p>
                                            </div>
                                            <div class="col-8">
                                                <p class="text-muted text-truncate fs-12  mt-2 mb-0 text-uppercase px-0" v-text="orden.orden_produccion">-- cod radicado --</p>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-1 align-items-center py-2">
                                        <div class="row">
                                            <div class="col-8">
                                                <p class="text-muted text-truncate fs-12  mt-2 mb-0 text-uppercase" v-text="orden.fecha_ok_ingenieria">-- fecha creacion orden produccion --</p>
                                            </div>

                                            <div class="col-4">
                                                <p class="text-muted text-truncate fs-12  mt-2 mb-0 text-uppercase" v-if="orden.fecha_despacho" v-text="calcularCantidadDias(orden.fecha_ok_ingenieria, orden.fecha_despacho)">-- Cantidad dias desde que se radico --</p>
                                                <p class="text-muted text-truncate fs-12  mt-2 mb-0 text-uppercase" v-else v-text="calcularCantidadDias(orden.fecha_ok_ingenieria, null)">-- Cantidad dias desde que se radico --</p>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-1 align-items-center py-2">
                                        <div class="row">
                                            <div class="col-6">
                                                <p class="text-muted text-truncate fs-12  mt-2 mb-0 text-uppercase" v-text="orden.nombre_municipio">-- Ciudad ubicacion obra --</p>
                                            </div>
                                            <div class="col-6 p-0">
                                                <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase " v-text="orden.sistema_produccion">-- Sistema produccion --</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-1 py-2">
                                        <p class="text-muted fs-12 mt-2 mb-0 text-uppercase text-truncate" v-if="orden.color_aluminio" v-text="orden.color_aluminio">-- Color aluminio --</p>
                                        <p class="text-muted fs-12 mt-2 mb-0 text-uppercase text-truncate" v-else-if="orden.color_aluminio_import" v-text="orden.color_aluminio_import">-- Color aluminio --</p>
                                        <p class="text-muted fs-12 mt-2 mb-0 text-uppercase text-truncate" v-else="!orden.color_aluminio">Sin definir</p>
                                    </div>
                                    <div class="col-2 py-2">
                                        <div class="row">
                                            <div class="col-7">
                                                <p class="text-muted  text-truncate fs-12 mt-2 mb-0 text-uppercase " v-text="orden.descripcion">-- Descripcion (Serie) Item --</p>
                                            </div>
                                            <div class="col-5">
                                                <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase " v-if="orden.all_remisiones" v-text="orden.all_remisiones">-- Remisión --</p>
                                                <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase " v-else>Sin definir</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-1 align-items-center py-2">
                                        <div class="row">
                                            <div class="col-5">
                                                <p class="text-muted text-truncate fs-12  mt-2 mb-0 text-uppercase" v-text="orden.cantidad_estructuras">-- Cantidad --</p>
                                            </div>
                                            <div class="col-7">
                                                <p class="text-muted text-truncate fs-12 mt-0 mb-0 text-uppercase " v-text="'L:' + ' ' + orden.largo">-- Largo --</p>
                                                <p class="text-muted text-truncate fs-12 mt-0 mb-0 text-uppercase " v-text="'H:' + ' ' + orden.alto">-- Alto --</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-1 align-items-center py-2">
                                        <div class="row">
                                            <div class="col-8">
                                                <p class="text-muted text-truncate fs-12 mt-0 mb-0 " v-text="'Unit: ' + ' ' + calcularArea('unitario', orden.largo, orden.alto, 1)">Unit: 99,99</p>
                                                <p class="text-muted text-truncate fs-12 mt-0 mb-0" v-text="'Total: ' + ' ' + calcularArea('total', orden.largo, orden.alto, orden.cantidad_estructuras)">Total: 99,99</p>
                                            </div>
                                            <div class="col-4">
                                                <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase " v-text="orden.linea_produccion">-- Linea produccion --</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-1 align-items-center py-2">
                                        <div class="row">
                                            <div class="col-12">
                                                {{-- <p class="text-muted text-truncate fs-12 mt-0 mb-0  text-uppercase" v-for="cortador in orden.cortadores.slice(0, 2)" v-text="cortador.name">-- Nombre cortador --</p> --}}
                                                <p class="text-muted text-truncate fs-12 mt-0 mb-0 text-uppercase" 
                                                    v-for="cortador in orden.cortadores.slice(0, 2)" 
                                                    :key="cortador.id" 
                                                    v-text="cortador.name">
                                                </p>
                                                <p class="text-muted text-truncate fs-12 mt-0 mb-0 text-uppercase" 
                                                    v-if="orden.cortadores.length === 0">
                                                    Sin definir
                                                </p>

                                            </div>
                                        </div> 
                                    </div>
                                    <div class="col-1 align-items-center py-2">
                                        <div class="row">
                                            <div class="col-12">
                                                {{-- <p class="text-muted text-truncate fs-12 mt-0 mb-0  text-uppercase" v-for="ensamblador in orden.ensambladores.slice(0, 2)" v-text="ensamblador.name">-- Nombre ensamblador --</p> --}}

                                                <p class="text-muted text-truncate fs-12 mt-0 mb-0 text-uppercase" 
                                                    v-for="ensamblador in orden.ensambladores.slice(0, 2)" 
                                                    :key="ensamblador.id" 
                                                    v-text="ensamblador.name">
                                                </p>
                                                <p class="text-muted text-truncate fs-12 mt-0 mb-0 text-uppercase" 
                                                    v-if="orden.ensambladores.length === 0">
                                                    Sin definir
                                                </p>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-1 align-items-center px-0 py-2">
                                        {{-- <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_pintura ? 'pendiente' : orden.estado_pintura == 1 ? 'en_proceso' : 'finalizado']" title="Pintura">P</span> --}}
                                        <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_corte ? 'pendiente' : orden.estado_corte == 1 ? 'en_proceso' : 'finalizado']" title="Corte">C</span>
                                        <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_troquelado ? 'pendiente' : orden.estado_troquelado == 1 ? 'en_proceso' : 'finalizado']" title="Troquelado">T</span>
                                        <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_ensamble ? 'pendiente' : orden.estado_ensamble == 1 ? 'en_proceso' : 'finalizado']" title="Ensamble">E</span>
                                        <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_calidad ? 'pendiente' : orden.estado_calidad == 1 ? 'en_proceso' : 'finalizado']" title="Calidad">CA</span>
                                        <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_despacho ? 'pendiente' : orden.estado_despacho == 1 ? 'en_proceso' : 'finalizado']" title="Calidad">D</span>
                                        <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_silicona ? 'pendiente' : orden.estado_silicona == 1 ? 'en_proceso' : 'finalizado']" title="Silicona">S</span>
                                    </div>
                                </div>
                                <div class=" bg-light">
                                    <div class="row">
                                        <div class="col-1 mt-2 pt-2 align-items-center">

                                        </div>
                                        <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                            <div class="row">
                                                <div class="col-8 px-1">

                                                </div>
                                                <div class="col-4 text-center">

                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                            <div class="row">
                                                <div class="col-8">

                                                </div>
                                                <div class="col-4">

                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                            <div class="row">
                                                <div class="col-6">

                                                </div>
                                                <div class="col-6 px-0">

                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-1 mt-2 pb-2 pt-2 align-items-center">

                                        </div>
                                        <div class="col-2 mt-2 pb-2 pt-2 align-items-center">
                                        </div>
                                        <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                            <div class="row">
                                                <div class="col-5 px-0">
                                                    <div class="row">
                                                        <div class="col-12 px-0">
                                                            <h6 v-text="'Total: ' + calcularCantidadTotal()"></h6>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-7">

                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                            <div class="row">
                                                <div class="col-12">
                                                    <h6 v-text="'Total: ' + calcularAreaTotal()"></h6>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-1 mt-2 pb-2 pt-2 align-items-center">

                                        </div>
                                        <div class="col-1 mt-2 pb-2 pt-2 align-items-center">

                                        </div>
                                        <div class="col-1 mt-2 pb-2 pt-2 align-items-center">

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="align-items-center justify-content-between row text-center text-sm-start">
                                <div class="col-sm d-flex">
                                    <div class="text-muted">
                                        Mostrando <span class="fw-semibold">10</span> de <span class="fw-semibold" v-text="cantidarOrdenesProduccion">25</span> Resultados
                                    </div>
                                    {{-- <h6 class="mx-4" v-text="'Total M2: ' + ' ' + calcularAreaTotal()"></h6> --}}
                                </div>
                                <div class="col-sm-auto  mt-3 mt-sm-0">
                                    <ul class="pagination pagination-separated pagination-sm mb-0 justify-content-center mx-4">
                                        <li class="page-item" v-show="paginaActual != 0">
                                            <a href="#!" class="page-link" @click="cambiarPagina('primera')"><i class="bx bxs-chevrons-left"></i></a>
                                        </li>
                                        <li class="page-item" v-show="paginaActual != 0">
                                            <a href="#!" class="page-link" @click="cambiarPagina('anterior')"><i class="bx bxs-chevron-left"></i></a>
                                        </li>
                                        <li class="page-item active">
                                            <a href="#!" class="page-link" v-text="paginaActual + 1"></a>
                                        </li>
                                        <li class="page-item" v-show="paginaActual < totalPaginas - 1">
                                            <a href="#!" class="page-link" @click="cambiarPagina('siguiente')"><i class=" bx bxs-chevron-right"></i></a>
                                        </li>
                                        <li class="page-item" v-show="paginaActual < totalPaginas - 1">
                                            <a href="#!" class="page-link" @click="cambiarPagina('ultima')"><i class=" bx bxs-chevrons-right"></i></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="card-ordenes-produccion-mobile" class="card" style="padding: 0px;" v-if="sinResultadosBusqueda == false && tipoUser != 'supervisor_pintura'">

                        <div class="">
                            <div id="tabla-ordenes-produccion" class="mb-3 mt-3">
                                <div class="row border-bottom mx-3 px-0">
                                    <div class="col-7 mt-2 pt-2 align-items-center">
                                        <h6>Radicado</h6>
                                    </div>
                                    <div class="col-5 mt-2 pb-2 pt-2 align-items-center" style="width: auto">
                                        <h6>Actividad</h6>
                                    </div>
                                </div>
                                <div v-for="orden in ordenesProduccion[paginaActual]" 
                                        @click="seleccionarOrdenProduccion(orden.id)"
                                        :key="orden.id" 
                                        class="row border-bottom card-radicado mx-3 px-0">
                                    <div class="col-7 py-2 px-2" :class="estadoGeneralOrden(orden.estado_corte, orden.estado_troquelado, orden.estado_ensamble, orden.estado_liquidacion_ensamble, orden.estado_silicona, orden.estado_calidad, orden.estado_despacho,  orden.estado)"  style="left: 0">
                                        <h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado" 
                                            v-text="orden.consecutivo_radicado" style="cursor: pointer">-- Cod radicado --</h5>
                                        <p id="obra" class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="orden.nombre_obra"> -- nombre obra --</p>
                                        <p id="obra" class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="orden.orden_produccion"> -- nombre obra --</p>
                                    </div>
                                    <div class="col-5 align-items-center px-0 py-2" style="width: auto">
                                        {{-- <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_pintura ? 'pendiente' : orden.estado_pintura == 1 ? 'en_proceso' : 'finalizado']" title="Pintura">P</span> --}}
                                        <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_corte ? 'pendiente' : orden.estado_corte == 1 ? 'en_proceso' : 'finalizado']" title="Corte">C</span>
                                        <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_troquelado ? 'pendiente' : orden.estado_troquelado == 1 ? 'en_proceso' : 'finalizado']" title="Troquelado">T</span>
                                        <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_ensamble ? 'pendiente' : orden.estado_ensamble == 1 ? 'en_proceso' : 'finalizado']" title="Ensamble">E</span>
                                        <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_calidad ? 'pendiente' : orden.estado_calidad == 1 ? 'en_proceso' : 'finalizado']" title="Calidad">CA</span>
                                        <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_despacho ? 'pendiente' : orden.estado_despacho == 1 ? 'en_proceso' : 'finalizado']" title="Calidad">D</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="align-items-center justify-content-between row text-center text-sm-start">
                                {{-- <div class="col-sm d-flex">
                                    <div class="text-muted">
                                        Mostrando <span class="fw-semibold">10</span> de <span class="fw-semibold" v-text="cantidarOrdenesProduccion">25</span> Resultados
                                    </div>
                                </div> --}}
                                <div class="col-sm-auto  mt-3 mt-sm-0">
                                    <ul class="pagination pagination-separated pagination-sm mb-0 justify-content-center mx-4">
                                        <li class="page-item" v-show="paginaActual != 0">
                                            <a href="#!" class="page-link" @click="cambiarPagina('primera')"><i class="bx bxs-chevrons-left"></i></a>
                                        </li>
                                        <li class="page-item" v-show="paginaActual != 0">
                                            <a href="#!" class="page-link" @click="cambiarPagina('anterior')"><i class="bx bxs-chevron-left"></i></a>
                                        </li>
                                        <li class="page-item active">
                                            <a href="#!" class="page-link" v-text="paginaActual + 1"></a>
                                        </li>
                                        <li class="page-item" v-show="paginaActual < totalPaginas - 1">
                                            <a href="#!" class="page-link" @click="cambiarPagina('siguiente')"><i class=" bx bxs-chevron-right"></i></a>
                                        </li>
                                        <li class="page-item" v-show="paginaActual < totalPaginas - 1">
                                            <a href="#!" class="page-link" @click="cambiarPagina('ultima')"><i class=" bx bxs-chevrons-right"></i></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card d-flex justify-content-center align-items-center py-4" v-if="sinResultadosBusqueda == true">
                        <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"colors="primary:#121331,secondary:#08a88a" style="width:80px;height:80px"></lord-icon>
                        <h6 class="pb-2">No se encontraron resultados de búsqueda</h6>
                    </div>

                    <div class="card" style="padding: 0px; display: none" id="agrupado">
                        <div class="row border-bottom mx-3 px-0">
                            <div class="col-1 mt-2 pt-2 align-items-center">
                                <h6>Radicado</h6>
                            </div>
                            <div class="col-2 mt-2 pt-2 align-items-center">
                                <h6>Obra</h6>
                            </div>
                            <div class="col-1 mt-2 pb-2 pt-2 align-items-center text-center">
                                <h6>Barras</h6>
                            </div>

                            <div class="col-1 mt-2 pb-2 pt-2 align-items-center text-center">
                                <h6>Terminadas</h6>
                            </div>

                            {{-- <div class="col-1 mt-2 pb-2 pt-2 align-items-center text-center">
                                <h6>Saldo</h6>
                            </div> --}}
                        </div>
                        <div v-for="reg in ordenesProduccionAgrupado[paginaActual]" 
                                :key="reg.id" 
                                class="row border-bottom card-radicado mx-3 px-0" 
                                :class="reg.estado == 2 ? 'alert-success alert-border-left' : 'alert-warning alert-border-left'"
                                style="cursor: pointer" 
                                @click="seleccionarRegistroPintura(reg.id)">
                            <div class="col-1 align-items-center py-2">
                                <h5 class="fs-13 text-truncate mt-2 mb-0 text-info consecutivo-radicado" v-text="reg.consecutivo">-- Cod radicado --</h5>
                            </div>
                            <div class="col-2 align-items-center py-2">
                                <p class="text-muted text-truncate fs-12  mt-2 mb-0 text-uppercase" v-text="reg.nombre_obra">-- nombre obra --</p>
                            </div>
                            <div class="col-1 align-items-center justify-content-center py-2">
                                <p class="text-muted text-truncate fs-12  mt-2 mb-0 text-uppercase text-center" v-text="reg.cantidad_barras">-- cantidad barras --</p>
                            </div>

                            <div class="col-1 align-items-center justify-content-center py-2">
                                <p class="text-muted text-truncate fs-12  mt-2 mb-0 text-uppercase text-center" v-text="reg.cantidad_terminada">-- cantidad barras --</p>
                            </div>

                            {{-- <div class="col-1 align-items-center justify-content-center py-2">
                                <p class="text-muted text-truncate fs-12  mt-2 mb-0 text-uppercase text-center" v-text="reg.saldo">-- cantidad barras --</p>
                            </div> --}}
                        </div>
                        <div class="card-footer">
                            <div class="align-items-center justify-content-between row text-center text-sm-start">
                                <div class="col-sm">
                                    <div class="text-muted">
                                        Mostrando <span class="fw-semibold">10</span> de <span class="fw-semibold" v-text="cantidadRegistrosAgrupados">25</span> Resultados
                                    </div>
                                </div>
                                <div class="col-sm-auto  mt-3 mt-sm-0">
                                    <ul class="pagination pagination-separated pagination-sm mb-0 justify-content-center mx-4">
                                        <li class="page-item" v-show="paginaActual != 0">
                                            <a href="#!" class="page-link" @click="cambiarPagina('primera')"><i class="bx bxs-chevrons-left"></i></a>
                                        </li>
                                        <li class="page-item" v-show="paginaActual != 0">
                                            <a href="#!" class="page-link" @click="cambiarPagina('anterior')"><i class="bx bxs-chevron-left"></i></a>
                                        </li>
                                        <li class="page-item active">
                                            <a href="#!" class="page-link" v-text="paginaActual + 1"></a>
                                        </li>
                                        <li class="page-item" v-show="paginaActual < totalPaginasAgrupado - 1">
                                            <a href="#!" class="page-link" @click="cambiarPagina('siguiente')"><i class=" bx bxs-chevron-right"></i></a>
                                        </li>
                                        <li class="page-item" v-show="paginaActual < totalPaginasAgrupado - 1">
                                            <a href="#!" class="page-link" @click="cambiarPagina('ultima')"><i class=" bx bxs-chevrons-right"></i></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card" style="padding: 0px;" id="agrupado-mobile" v-if="tipoUser == 'supervisor_pintura'">
                        <div class="row border-bottom mx-3 px-0">
                            <div class="col-5 mt-2 pt-2 align-items-center">
                                <h6>Radicado</h6>
                            </div>
                            <div class="col-3 mt-2 pb-2 pt-2 align-items-center text-center">
                                <h6>Barras</h6>
                            </div>

                            <div class="col-3 mt-2 pb-2 pt-2 align-items-center text-center">
                                <h6>Termina..</h6>
                            </div>

                            {{-- <div class="col-1 mt-2 pb-2 pt-2 align-items-center text-center">
                                <h6>Saldo</h6>
                            </div> --}}
                        </div>
                        <div v-for="reg in ordenesProduccionAgrupado[paginaActual]" 
                                :key="reg.id" 
                                class="row border-bottom card-radicado mx-0 px-0" 
                                :class="reg.estado == 2 ? 'alert-success alert-border-left' : 'alert-warning alert-border-left'"
                                data-bs-toggle="offcanvas" 
                                data-bs-target="#offcanvasRight2" 
                                aria-controls="offcanvasRight2" 
                                style="cursor: pointer" 
                                @click="seleccionarRegistroPintura(reg.id)">
                            <div class="col-5 align-items-center py-2">
                                <h5 class="fs-13 text-truncate mt-2 mb-0 text-info consecutivo-radicado" v-text="reg.consecutivo">-- Cod radicado --</h5>
                                <p class="text-muted mb-0" v-text="reg.nombre_obra"></p>
                            </div>
                            <div class="col-3 align-items-center justify-content-center py-2">
                                <h6 class="text-muted text-truncate fs-12  mt-2 mb-0 text-uppercase text-center" v-text="reg.cantidad_barras">-- cantidad barras --</h6>
                            </div>

                            <div class="col-3 align-items-center justify-content-center py-2">
                                <h6 class="text-muted text-truncate fs-12  mt-2 mb-0 text-uppercase text-center" v-text="reg.cantidad_terminada">-- cantidad barras --</h6>
                            </div>

                            {{-- <div class="col-1 align-items-center justify-content-center py-2">
                                <p class="text-muted text-truncate fs-12  mt-2 mb-0 text-uppercase text-center" v-text="reg.saldo">-- cantidad barras --</p>
                            </div> --}}
                        </div>
                        <div class="card-footer">
                            <div class="align-items-center justify-content-between row text-center text-sm-start">
                                <div class="col-sm">
                                    <div class="text-muted">
                                        Mostrando <span class="fw-semibold">10</span> de <span class="fw-semibold" v-text="cantidadRegistrosAgrupados">25</span> Resultados
                                    </div>
                                </div>
                                <div class="col-sm-auto  mt-3 mt-sm-0">
                                    <ul class="pagination pagination-separated pagination-sm mb-0 justify-content-center mx-4">
                                        <li class="page-item" v-show="paginaActual != 0">
                                            <a href="#!" class="page-link" @click="cambiarPagina('primera')"><i class="bx bxs-chevrons-left"></i></a>
                                        </li>
                                        <li class="page-item" v-show="paginaActual != 0">
                                            <a href="#!" class="page-link" @click="cambiarPagina('anterior')"><i class="bx bxs-chevron-left"></i></a>
                                        </li>
                                        <li class="page-item active">
                                            <a href="#!" class="page-link" v-text="paginaActual + 1"></a>
                                        </li>
                                        <li class="page-item" v-show="paginaActual < totalPaginasAgrupado - 1">
                                            <a href="#!" class="page-link" @click="cambiarPagina('siguiente')"><i class=" bx bxs-chevron-right"></i></a>
                                        </li>
                                        <li class="page-item" v-show="paginaActual < totalPaginasAgrupado - 1">
                                            <a href="#!" class="page-link" @click="cambiarPagina('ultima')"><i class=" bx bxs-chevrons-right"></i></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <comp-informe-obras-lineas v-if="mostrarReporteContratos"></comp-informe-obras-lineas> 
                <comp-informe-sistemas v-if="mostrarReporteSistemas"></comp-informe-sistemas>
            </div>
        </div>
    </div>
@stop

@section('css')

    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css"> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" /> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tarekraafat/autocomplete.js@10.2.9/dist/css/autoComplete.02.min.css">    

    <style>
        .card-radicado:hover {
            background-color: #f3f6f9 !important;
        }

        .sticky-column {
            position: sticky;
            background-color: white;
            z-index: 10;
        }
        @media (max-width: 415px) {
            #card-ordenes-produccion-pc {
                display: none;
            }

            #card-ordenes-produccion-mobile {
                display: block;
            }

            #navegacion-base-ordenes-pc {
                display: none;
            }

            #navegacion-base-ordenes-mobile {
                display: block;
            }

            #agrupado-mobile {
                display: block;
            }

            .page-content{
                padding: 0px !important;
                margin-left: 10px;
            }

            .container-fluid {
                padding: 20px 0px !important;
            }
        }

        @media (min-width: 1051px) {
            #card-ordenes-produccion-mobile {
                display: none;
            }

            #agrupado-mobile {
                display: none;
            }

            #navegacion-base-ordenes-mobile {
                display: none;
            }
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
            top: 22px !important;  /* Coloca el icono en el centro vertical del contenedor */
            transform: translateY(-50%);  /* Ajuste para asegurar que el icono esté perfectamente centrado */
            pointer-events: none;  /* Evita que el pseudo-elemento interfiera con la interacción */
            transition: top 0.2s ease-in-out;  /* Añade una transición suave en el cambio de posición */
        }



    </style>

@stop

@section('js')
    <!-- CSS -->

<!-- JavaScript -->

    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ URL::asset('build/js/pages/form-pickers.init.js')}}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>

    {{-- librerias externas --}}
    <script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ==" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script lang="javascript" src="dist/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tarekraafat/autocomplete.js@10.2.9/dist/autoComplete.min.js"></script>




    <script src="/js/global.js"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-lista-ordenes-produccion.js"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-registro-pintura.js"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-registro-corte.js"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-registro-troquelado.js"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-lista-adjuntos.js"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-registro-ensamble.js"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-registro-silicona.js"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-registro-liquidacion-ensamble.js"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-registro-calidad.js"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-registro-despacho.js"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-informe-obras-lineas.js"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-informe-sistemas.js"></script>
    <script src="/js/base_ordenes_produccion/base_ordenes_produccion.js"></script>
    <script src="/js/base_ordenes_produccion/tools.js"></script>
@stop