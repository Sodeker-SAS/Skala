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
                {{-- <div class="row">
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
                </div> --}}
                <comp-reporte-semanal
                    v-if="mostrarComponenteSemanal"
                    ref="compReporteSemanal"
                    :modulo="'ordenes_produccion'"
                >
                </comp-reporte-semanal>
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
                    :id-usuario="idUsuario"
                ></comp-lista-ordenes-produccion>
            </div>

            <!-- <div class="offcanvas-foorter border-top p-3 text-center" v-show="ordenProduccionSeleccionada.estado != 3">
                <div class="row">
                    <div class="d-grid gap-2" >
                        <button class="btn btn-success waves-effect waves-light" type="button" @click="enviarOrdenProduccionDespacho()">Despacho</button>
                    </div>
                </div>
            </div> -->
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
                    :orden="ordenProduccionAgrupadoSeleccionada"
                    :tipo-user="tipoUser"
                    >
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
        <div class="modal fade" id="modal-edicion-ordenes-fullscreen" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header border-bottom pb-3 bg-light">
                        <h5 class="modal-title">Editar órdenes de producción</h5>
                        <button type="button" class="btn-close" @click="CerrarModalEdicionOrdenes()"></button>
                    </div>
                    <div class="modal-body">
                        <div v-if="ordenesParaEdicionActividad.length > 0">
                            <div class="d-flex align-items-stretch gap-2 mb-3">
                                <button type="button" class="btn btn-sm btn-soft-info flex-shrink-0 align-self-center px-2" v-if="ordenesParaEdicionActividad.length > tamanoPaginaTabsEdicion && offsetTabsEdicionOrdenes > 0" @click="DesplazarTabsEdicionOrdenes(-1)" title="Retroceder una OP" aria-label="Anterior">
                                    <i class="ri-arrow-left-s-line fs-18"></i>
                                </button>
                                <div
                                    class="flex-grow-1 d-grid gap-2 min-w-0 align-items-stretch"
                                    :style="{ gridTemplateColumns: 'repeat(' + Math.min(tamanoPaginaTabsEdicion, ordenesTabsEdicionVisibles.length) + ', minmax(0, 1fr))' }">
                                    <button
                                        v-for="item in ordenesTabsEdicionVisibles"
                                        :key="'tab_orden_edicion_' + item.orden.id"
                                        type="button"
                                        class="btn btn-sm text-nowrap rounded-3 border shadow-none py-2 px-1"
                                        :class="claseTarjetaTabEdicion(item.orden, item.indexGlobal)"
                                        :title="'OP ' + (item.orden.orden_produccion || item.orden.id)"
                                        @click="SeleccionarOrdenEdicion(item.indexGlobal)">
                                        <span class="fw-medium" v-text="'OP ' + (item.orden.orden_produccion || item.orden.id)"></span>
                                    </button>
                                </div>
                                <button type="button" class="btn btn-sm btn-soft-info flex-shrink-0 align-self-center px-2" v-if="ordenesParaEdicionActividad.length > tamanoPaginaTabsEdicion" :disabled="offsetTabsEdicionOrdenes + tamanoPaginaTabsEdicion >= ordenesParaEdicionActividad.length" @click="DesplazarTabsEdicionOrdenes(1)" title="Avanzar una OP" aria-label="Siguiente">
                                    <i class="ri-arrow-right-s-line fs-18"></i>
                                </button>
                            </div>
                            <div class="row g-3" v-if="ordenEdicionActiva">
                                <div class="col-md-6">
                                    <label class="form-label">Radicado</label>
                                    <select id="sel_edicion_radicado" class="form-control selectEdicionOrden" :value="String(ordenEdicionActiva.id_radicado ?? '0')">
                                        <option value="0">Seleccionar...</option>
                                        <option v-for="radicado in radicados" :value="radicado.id" :key="'modal_radicado_' + ordenEdicionActiva.id + '_' + radicado.id" v-text="radicado.consecutivo + ' - ' + radicado.nombre"></option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">N. OP</label>
                                    <input type="number" class="form-control" v-model.number="ordenEdicionActiva.orden_produccion" @input="EvaluarDirtyOrdenEdicionActiva()">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Est.</label>
                                    <input type="number" class="form-control" v-model.number="ordenEdicionActiva.numero_estructura" @input="EvaluarDirtyOrdenEdicionActiva()">
                                </div>
                                <!-- <div class="col-md-4">
                                    <label class="form-label">Ciudad</label>
                                    <select id="sel_edicion_municipio" class="form-control selectEdicionOrden" :value="String(ordenEdicionActiva.id_municipio ?? '0')">
                                        <option value="0">Seleccionar...</option>
                                        <option v-for="municipio in municipios" :value="municipio.id_municipio" :key="'modal_municipio_' + ordenEdicionActiva.id + '_' + municipio.id_municipio" v-text="municipio.municipio + ' - ' + municipio.departamento"></option>
                                    </select>
                                </div> -->
                                <div class="col-md-4">
                                    <label class="form-label">Sistema</label>
                                    <select id="sel_edicion_sistema" class="form-control selectEdicionOrden" :value="String(ordenEdicionActiva.id_sistema_produccion ?? '')">
                                        <option value="">Seleccionar...</option>
                                        <option v-for="sistema in produccion_sistemas" :value="sistema.id" :key="'modal_sistema_' + ordenEdicionActiva.id + '_' + sistema.id" v-text="sistema.descripcion"></option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Color</label>
                                    <input type="text" class="form-control" v-model="ordenEdicionActiva.color_aluminio_import" @input="EvaluarDirtyOrdenEdicionActiva()">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Cantidad</label>
                                    <input type="text" class="form-control formato-miles formato-miles-edicion-op" :id="'txt_cantidad_estructuras_' + ordenEdicionActiva.id">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Largo</label>
                                    <input type="text" class="form-control formato-miles formato-miles-edicion-op" :id="'txt_largo_' + ordenEdicionActiva.id">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Alto</label>
                                    <input type="text" class="form-control formato-miles formato-miles-edicion-op" :id="'txt_alto_' + ordenEdicionActiva.id">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Línea</label>
                                    <select id="sel_edicion_linea" class="form-control selectEdicionOrden" :value="String(ordenEdicionActiva.id_linea_produccion ?? '0')">
                                        <option value="0">Seleccionar...</option>
                                        <option v-for="linea in lineas" :value="linea.id" :key="'modal_linea_' + ordenEdicionActiva.id + '_' + linea.id" v-text="linea.descripcion"></option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Perfiles unit.</label>
                                    <input type="number" class="form-control" v-model.number="ordenEdicionActiva.cantidad_perfiles_unit" @input="EvaluarDirtyOrdenEdicionActiva()">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Perfiles total</label>
                                    <input type="number" class="form-control" v-model.number="ordenEdicionActiva.cantidad_perfiles_total" @input="EvaluarDirtyOrdenEdicionActiva()">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Actividad</label>
                                    <select id="sel_edicion_actividad" class="form-control selectEdicionOrden" :value="String(ordenEdicionActiva.actividad ?? '0')">
                                        <option value="1" v-if="![3, 4, 7, 9].includes(actividadOriginalEdicion(ordenEdicionActiva))">Pintura</option>
                                        <option value="2" v-if="[0, 2].includes(actividadOriginalEdicion(ordenEdicionActiva))">Corte</option>
                                        <option value="3" v-if="[0, 3].includes(actividadOriginalEdicion(ordenEdicionActiva))">Troquelado</option>
                                        <option value="4" v-if="[0, 4].includes(actividadOriginalEdicion(ordenEdicionActiva))">Ensamble</option>
                                        <option value="7" v-if="[0, 7].includes(actividadOriginalEdicion(ordenEdicionActiva))">Silicona</option>
                                        <option value="6" v-if="actividadOriginalEdicion(ordenEdicionActiva) == 6">Despacho</option>
                                        <option value="9" v-if="[0, 9].includes(actividadOriginalEdicion(ordenEdicionActiva))">Calidad</option>
                                        <option v-if="![3, 4, 7, 9].includes(actividadOriginalEdicion(ordenEdicionActiva))" value="12">Inox</option>
                                        <option v-if="![3, 4, 7, 9].includes(actividadOriginalEdicion(ordenEdicionActiva))" value="8">Vidrio</option>
                                        <option v-if="![3, 4, 7, 9].includes(actividadOriginalEdicion(ordenEdicionActiva))" value="10">Lamina</option>
                                        <option v-if="![3, 4, 7, 9].includes(actividadOriginalEdicion(ordenEdicionActiva))" value="11">Material</option>
                                        <option v-if="![3, 4, 7, 9].includes(actividadOriginalEdicion(ordenEdicionActiva))" value="15">Aluminio</option>
                                        <option v-if="![3, 4, 7, 9].includes(actividadOriginalEdicion(ordenEdicionActiva))" value="14">Contrato Externo</option>
                                        <option value="0">Anulado</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Descripción</label>
                                    <textarea class="form-control" rows="3" v-model="ordenEdicionActiva.descripcion" @input="EvaluarDirtyOrdenEdicionActiva()"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="alert alert-warning mb-0" v-else>
                            No hay órdenes seleccionadas para editar.
                        </div>
                    </div>
                    <div class="modal-footer pt-3">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-success" @click="GuardarEdicionOrdenesSeleccionadas()">Actualizar</button>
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
                        <div id="tabla-responsive">
                            <div id="tabla-datos-importados">
                                <div class="row border-bottom mx-1 px-0">
                                    <div class="col-3 mt-2 pb-2 pt-2 align-items-center sticky-column" style="left: 0px;">
                                        <div class="row">
                                            <div class="col-3 px-1">
                                                <h6>Radicado</h6>
                                            </div>
                                            <div class="col-2 px-1">
                                                <h6>Estrutura</h6>
                                            </div>
                                            <div class="col-3 px-1">
                                                <h6>Tipo</h6>
                                            </div>
                                            <div class="col-4 px-1">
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
                                        <div class="row">
                                            <div class="col-5">
                                                <h6>PERFILES</h6>
                                            </div>
                                            <div class="col-7">
                                                <h6>CANT. OP</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                        <h6>NOMBRE DE OBRA</h6>
                                    </div>
                                    <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                        <h6>DESCRIPCIÓN</h6>
                                    </div>
                                    <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                        <h6>SISTEMA</h6>
                                    </div>
                                    <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                        <h6>UBICACIÓN</h6>
                                    </div>
                                    <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                        <h6>COLOR</h6>
                                    </div>
                                    <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                        <h6>Actividad</h6>
                                    </div>
                                    <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                        <h6>Acciones</h6>
                                    </div>
                                </div>
                                <div
                                    class="row border-bottom mx-1 px-0"
                                    :class="{ 'alert-danger alert-border-left': item.no_encontro_radicado || item.no_encontro_sistema || item.orden_ya_existe || item.orden_duplicada_excel || item.campos_obligatorios_vacios || item.no_encontro_item_radicado }"
                                    :style="(item.no_encontro_radicado || item.no_encontro_sistema || item.orden_ya_existe || item.orden_duplicada_excel || item.campos_obligatorios_vacios || item.no_encontro_item_radicado ) ? 'background-color: #f065480a !important;' : ''"
                                    v-for="(item, index) in datos_importados"
                                    :key="item.id"
                                >
                                    <div class="col-3 align-items-center py-2 sticky-column" style="left: 0px;">
                                        <div class="row">
                                            <div class="col-3 px-1">
                                                <h5 class="fs-13 text-truncate my-2 text-info" v-if="item.consecutivo_radicado" v-text="item.consecutivo_radicado"></h5>
                                                <h5 class="fs-13 text-truncate my-2 text-info" v-if="!item.consecutivo_radicado" v-text="item.n_obra"></h5>
                                            </div>
                                            <div class="col-2  px-1">
                                                <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-text="item.numero_estructura"></p>
                                            </div>
                                            <div class="col-3  px-1">
                                                <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-if="item.nombre_tipo" v-text="item.nombre_tipo"></p>
                                                <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-if="!item.nombre_tipo" v-text="item.tipo"></p>
                                            </div>
                                            <div class="col-4 px-1">
                                                <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-text="item.orden_produccion"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-1 align-items-center py-2">
                                        <div class="row">
                                            <div class="col-6">
                                                <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-text="item.largo"></p>
                                            </div>
                                            <div class="col-6">
                                                <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-text="item.alto"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-1 align-items-center py-2">
                                        <div class="row">
                                            <div class="col-5">
                                                <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-text="item.cantidad_perfiles_unit"></p>
                                            </div>
                                            <div class="col-7">
                                                <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-text="item.cantidad_estructuras"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-1 align-items-center py-2 px-1">
                                        <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-if="item.nombre_obra" v-text="item.nombre_obra"></p>
                                        <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-if="!item.nombre_obra" v-text="item.obra"></p>
                                    </div>
                                    <div class="col-1 align-items-center py-2">
                                        <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-text="item.descripcion"></p>
                                    </div>
                                    <div class="col-1 align-items-center py-2">
                                        <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-if="item.nombre_sistema" v-text="item.nombre_sistema"></p>
                                        <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-if="!item.nombre_sistema"  v-text="item.sistema"></p>
                                    </div>
                                    <div class="col-1 align-items-center py-2">
                                        <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-text="item.ubicacion"></p>
                                    </div>
                                    <div class="col-1 align-items-center py-2 px-0">
                                        <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0"
                                            v-if="item.colores && item.colores.length == 1"
                                            v-text="item.colores[0].color">
                                        </p>
                                        <select class="form-control select2ImportColor"
                                                :id="'sel_color' + item.id"
                                                v-if="item.colores && item.colores.length > 1">
                                            <option v-for="option in item.colores"
                                                    :value="option.color"
                                                    v-text="option.color">
                                            </option>
                                        </select>
                                        <input class="form-control "
                                                type="text"
                                                :id="'txt_color' + item.id"
                                                v-if="!item.colores || item.colores.length == 0">
                                    </div>
                                    <div class="col-1 align-items-center py-2 px-2">
                                        <select class="form-control select2ImportColor" :id="'sel_actividad' + item.id">
                                            <option value="1">Pintura</option>
                                            <option value="12">Inox</option>
                                            <option value="8">Vidrio</option>
                                            <option value="10">Lamina</option>
                                            <option value="11">Material</option>
                                            <option value="15">Aluminio</option>
                                            <option value="14">Contrato Externo</option>
                                            <option value="0">Anulado</option>
                                        </select>
                                    </div>
                                    <div class="col-1 d-flex align-items-center justify-content-center py-2">
                                        <!-- <div class="dropdown">
                                            <button class="btn btn-soft-danger btn-sm dropdown"
                                                    type="button"
                                                    data-bs-toggle="dropdown"
                                                    aria-expanded="false">
                                                <i class="ri-more-fill"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li v-show="idUsuario == 2" >
                                                    <a class="dropdown-item edit-list">
                                                        <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Actividad
                                                    </a>
                                                </li>
                                                <li class="dropdown-divider"></li>
                                                <li @click="EliminarDatoImportado(item.id)">
                                                    <a class="dropdown-item remove-list">
                                                        <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Eliminar
                                                    </a>
                                                </li>
                                            </ul>
                                        </div> -->
                                        <button class="btn btn-soft-danger btn-sm mt-1 ms-2" @click="EliminarDatoImportado(item.id)">
                                            <i class="ri-delete-bin-6-line align-bottom"></i>
                                        </button>
                                        <button class="btn btn-soft-info btn-sm mt-1 ms-2" @click="MostrarAlertaImportado(item.id,item.mostrarAlerta)" v-if="item.no_encontro_radicado || item.no_encontro_sistema || item.orden_ya_existe || item.orden_duplicada_excel || item.campos_obligatorios_vacios || item.no_encontro_item_radicado">
                                            <i class="ri-error-warning-line align-middle fs-13"></i>
                                        </button>

                                    </div>
                                    <div class="col-12 py-2" v-if="item.mostrarAlerta">
                                        <div class="row">
                                            <div v-for="(alert, i) in getActiveAlerts(item)" :key="i" :class="'col-' + getColumnClass(item)">
                                                <div class="alert alert-danger alert-border-left alert-dismissible fade shadow show mb-0" style="text-align:left !important;" role="alert">
                                                <i class="ri-error-warning-line me-3 align-middle"></i> @{{ alert.message }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-success btn-sm" @click="GuardarDatosImportados()" :disabled="guardandoDatosImportador == true">Guardar</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal_multiples_ordenes" data-bs-backdrop="static" data-bs-keyboard="false"   tabindex="-1" role="dialog" aria-labelledby="modal_importar_planilla_produccion" aria-hidden="true" style="width: 100% !important; ">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header pb-3 bg-light">
                        <h5 class="modal-title">Control Orden</h5>
                        <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-4 d-flex justify-content-between align-items-center">
                            <!-- Botones de navegación alineados a la izquierda -->
                            <div class="d-flex gap-2">
                                <button type="button" @click="CambiarNav('ensamble')"
                                    :class="['btn btn-sm rounded-pill btn-light waves-effect', { activeBtn: navActivo == 'ensamble' }]">
                                    Ensamble
                                </button>
                                <button type="button" @click="CambiarNav('calidad')"
                                    :class="['btn btn-sm rounded-pill btn-light waves-effect', { activeBtn: navActivo == 'calidad' }]">
                                    Calidad
                                </button>
                                <button type="button" @click="CambiarNav('despacho')"
                                    :class="['btn btn-sm rounded-pill btn-light waves-effect', { activeBtn: navActivo == 'despacho' }]">
                                    Despacho
                                </button>
                            </div>

                            <!-- Botón Agregar y Editar alineados a la derecha -->
                            <div  class="d-flex">
                                <button
                                    type="button" class="btn btn-sm btn-secondary me-2"
                                    v-show="!mostrarFormulario && validarFinalizacion() && validarEstados() && navActivo != 'ensamble'"
                                    @click="FinalizarActividadOpesSeleccionadas()">
                                    Finalizar
                                </button>
                                <button class="btn btn-sm btn-soft-success"
                                    v-show="cantidadSeleccionados == 0 && !mostrarFormulario && validarEstados() && navActivo != 'ensamble'"
                                    @click="MostrarFormulario('agregar')">
                                    <i class="fas fa-plus"></i> Agregar
                                </button>
                                <button class="btn btn-sm btn-soft-warning ms-2"
                                    v-show="cantidadSeleccionados > 0 && !mostrarFormulario && validarEstados()"
                                    @click="MostrarFormulario('editar')">
                                    <i class="ri-edit-line"></i> Editar
                                </button>
                            </div>

                        </div>
                        <div class="acitivity-item d-flex mb-3 mx-2" v-if="mostrarBloqueo == true">
                            <div class="flex-shrink-0">
                                <div class="avatar-xs acitivity-avatar rounded-circle shadow">
                                    <div class="avatar-title rounded-circle bg-soft-danger text-danger">
                                        <i class="ri-shopping-bag-line"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1">
                                    @{{obtenerTituloNavActivo()}}
                                    <span class="badge bg-danger-subtle text-danger align-middle ms-1">Bloqueado</span>
                                </h6>
                                <p class="text-muted mb-2">
                                    Algunas de las órdenes seleccionadas ya han sido finalizadas.
                                </p>
                            </div>
                        </div>
                        <div v-show="navActivo == 'ensamble'" style="max-height: 500px; overflow-y: auto; scrollbar-width: thin;">
                            <h6 class="text-muted mb-3 mt-2 mx-2 text-uppercase fw-semibold" v-show="mostrarFormulario">Formulario Ensamble</h6>
                            <div class=" row mx-1 text-muted mt-3 border border-dashed p-3 rounded" v-show="mostrarFormulario">
                                <div class="col-6 mb-3 align-items-center px-2">
                                    <label class="form-label">Fecha Inicio</label>
                                    <div class="input-group">
                                        <input type="text" placeholder="Seleccione Fecha Inicio" id="sel_fecha_inicio_ensamble_opes_seleccionadas" v-model="registroOpesSeleccionadasEnsamble.fecha_inicio" required="required" class="form-control flatpickr flatpickr-input active flatpickrOpesSeleccionadas" @change="calcularCantidadDiasEnsamble()">
                                        <span class="input-group-text"><i class="ri-calendar-event-line"></i></span>
                                    </div>
                                </div>
                                <div class="col-6 mb-3 align-items-center px-2">
                                    <label class="form-label">Fecha Fin</label>
                                    <div class="input-group">
                                        <input type="text" placeholder="Seleccione Fecha Fin" id="sel_fecha_fin_ensamble_opes_seleccionadas" v-model="registroOpesSeleccionadasEnsamble.fecha_fin" required="required" class="form-control flatpickr flatpickr-input active flatpickrOpesSeleccionadas" @change="calcularCantidadDiasEnsamble()">
                                        <span class="input-group-text"><i class="ri-calendar-event-line"></i></span>
                                    </div>
                                </div>
                                <div class="col-6 mb-3 align-items-center px-2">
                                    <label class="form-label">Días</label>
                                    <input type="number" placeholder="Días" v-model="registroOpesSeleccionadasEnsamble.total_dias" required="required" disabled="disabled" class="form-control">
                                </div>
                                <div class="col-6 mb-3 align-items-center px-2">
                                    <label class="form-label">Ensamblador/es</label>
                                    <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                        <select id="sel_ensamblador_opes_seleccionadas" class="form-control custom-select select2OpesSeleccionadas" multiple="multiple">
                                            <option :value="item.id" v-for="item in operariosEnsamble" v-text="item.name"></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 mb-3 align-items-center px-2">
                                    <label class="form-label">Observaciones</label>
                                    <textarea class="form-control" placeholder="Ingrese Observaciones" v-model="registroOpesSeleccionadasEnsamble.observaciones"></textarea>
                                </div>
                                <div class="col-12 mb-3 px-2">
                                    <div class="text-end">
                                        <button class="btn btn-sm btn-soft-danger mt-4" @click="MostrarFormulario('cancelar')">Cancelar</button>
                                        <button class="btn btn-sm btn-soft-success mt-4" @click="GuardarDetallesOpesSeleccionadasEnsamble()" v-show="cantidadSeleccionados == 0">Guardar</button>
                                        <button class="btn btn-sm btn-soft-success mt-4" @click="ActualizarDetallesOpesSeleccionadasEnsamble()" v-show="cantidadSeleccionados > 0">Actualizar</button>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion custom-accordionwithicon" id="accordionWithicon" v-show="!mostrarFormulario">
                                <div class="accordion" id="accordionWithicon">
                                    <div class="accordion-item shadow" v-for="grupo in detallesOrdenesSeleccionadas" :key="grupo.id_orden_produccion">
                                        <!-- Encabezado del grupo -->
                                        <h2 class="accordion-header" :class="estadoActividadOpe(grupo.estado_ensamble)">
                                            <button class="accordion-button d-flex justify-content-between align-items-center py-2" type="button" data-bs-target="#collapse" aria-expanded="false" aria-controls="collapse" data-bs-toggle="collapse">
                                                <div>
                                                    <h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado" v-text="grupo.consecutivo_radicado"></h5>
                                                    <span class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="grupo.nombre_obra"></span>
                                                </div>
                                                <div class="text-center mx-auto">
                                                    <h5 class="fs-14 my-1 fw-normal">N. OP</h5>
                                                    <span class="text-muted" v-text="grupo.orden_produccion"></span>
                                                </div>

                                                <div class="text-center ms-auto">
                                                    <h5 class="fs-14 my-1 fw-normal">Cantidad</h5>
                                                    <span class="text-muted" v-text="grupo.detalles.length"></span>
                                                </div>
                                            </button>
                                        </h2>

                                        <!-- Cuerpo del acordeón con los detalles -->
                                        <div class="accordion-collapse collapse show" :id="'collapse' + grupo.id_orden_produccion" aria-labelledby="headingOne" data-bs-parent="#accordionWithicon">
                                            <div class="accordion-body px-2">
                                                <div class="row border-bottom card-radicado mx-2 px-0" v-if="!mostrarFormulario">
                                                    <div class="col-3 align-items-center text-center pb-2 px-1">
                                                        <div class="row">
                                                            <div class="col-2 d-flex align-items-center">
                                                            </div>
                                                            <div class="col-10">
                                                                <h5 class="fs-13 my-1 fw-normal">Fecha Inicio</h5>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-2 align-items-center text-center pb-2 px-1">
                                                        <h5 class="fs-13 my-1 fw-normal">Fecha Fin</h5>
                                                    </div>
                                                    <div class="col-1 align-items-center text-center pb-2 px-1">
                                                        <h5 class="fs-13 my-1 fw-normal">Días</h5>
                                                    </div>
                                                    <div class="col-3 align-items-center text-center pb-2 px-1">
                                                        <h5 class="fs-13 my-1 fw-normal">Ensamblador/es</h5>
                                                    </div>
                                                    <div class="col-3 align-items-center text-center pb-2 px-1">
                                                        <h5 class="fs-13 my-1 fw-normal">Observaciones</h5>
                                                    </div>
                                                </div>
                                                <div class="row border-bottom card-radicado mx-2 px-0" v-for="item in grupo.detalles" :key="item.id" :class="{ 'bg-soft-primary': cantidadSeleccionados > 0 && !item.seleccionado }" v-if="!mostrarFormulario">
                                                    <div class="col-3 align-items-center text-center py-2 px-1">
                                                        <div class="row">
                                                            <div class="col-2 d-flex align-items-center">
                                                                <div class="form-check form-check-secondary mt-1 ms-2">
                                                                    <input type="checkbox" :id="'Checkbox'+item.id" class="form-check-input fs-17" :disabled="cantidadSeleccionados > 0 && !item.seleccionado" @change="SeleccionarIgualesEnsamble(item)" v-model="item.seleccionado" v-show="validarEstados()">
                                                                </div>
                                                            </div>
                                                            <div class="col-10">
                                                                <!-- <h5 class="fs-13 my-1 fw-normal">Fecha Inicio</h5> -->
                                                                <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="formatDate(item.fecha_inicio)">--Fecha Inicio--</p>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-2 align-items-center text-center py-2 px-1">
                                                        <!-- <h5 class="fs-13 my-1 fw-normal">Fecha Fin</h5> -->
                                                        <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="formatDate(item.fecha_fin)">--Fecha Fin</p>
                                                    </div>

                                                    <div class="col-1 align-items-center text-center py-2 px-1">
                                                        <!-- <h5 class="fs-13 my-1 fw-normal">Días</h5> -->
                                                        <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="item.total_dias">--Total Días--</p>
                                                    </div>

                                                    <div class="col-3 align-items-center text-center py-2 px-1">
                                                        <!-- <h5 class="fs-13 my-1 fw-normal">Ensamblador/es</h5> -->
                                                        <div class="avatar-group-item d-flex justify-content-center">
                                                            <a>
                                                                <div class="avatar-xs">
                                                                    <span class="avatar-title rounded-circle text-primary bg-soft-primary" v-if="item.ensambladores && item.ensambladores.length <= 1" v-text="item.ensambladores?.[0]?.name ? obtenerLetrasInicialesPalabras(item.ensambladores[0].name, 2) : ''"></span>
                                                                    <span class="avatar-title rounded-circle text-primary bg-soft-primary" v-if="item.ensambladores && item.ensambladores.length > 1" v-text="item.ensambladores.length"></span>
                                                                </div>
                                                            </a>
                                                        </div>
                                                    </div>

                                                    <div class="col-3 align-items-center text-center py-2 px-1">
                                                        <!-- <h5 class="fs-13 my-1 fw-normal">Observaciones</h5> -->
                                                        <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="item.observaciones">--Observaciones--</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-show="navActivo == 'calidad'" style="max-height: 500px; overflow-y: auto; scrollbar-width: thin;">
                            <h6 class="text-muted mb-3 mt-2 mx-2 text-uppercase fw-semibold" v-show="mostrarFormulario">Formulario Calidad</h6>
                            <div class="row mx-1 text-muted mt-3 border border-dashed p-3 rounded" v-show="mostrarFormulario">
                                <div class="col-6 mb-3 align-items-center px-2">
                                    <label class="form-label">Revisado Por</label>
                                    <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                        <select id="sel_revisador_opes_seleccionadas" class="form-control custom-select select2OpesSeleccionadas" multiple="multiple">
                                            <option :value="item.id" v-for="item in operariosSupervisores" v-text="item.name"></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-6 mb-3 align-items-center px-2">
                                    <label class="form-label">Fecha</label>
                                    <div class="input-group">
                                        <input type="text" placeholder="Fecha" id="sel_fecha_calidad_opes_seleccionadas" v-model="registroOpesSeleccionadasCalidad.fecha" required="required" class="form-control flatpickr flatpickr-input active ">
                                        <span class="input-group-text"><i class="ri-calendar-event-line"></i></span>
                                    </div>
                                </div>
                                <div class="col-6 mb-3 align-items-center px-2">
                                    <label class="form-label">Código Supervisor</label>
                                    <input type="text" placeholder="Código Supervisor" v-model="registroOpesSeleccionadasCalidad.codigo_supervisor" required="required" disabled class="form-control">
                                </div>
                                <div class="col-6 mb-3 align-items-center px-2">
                                    <label class="form-label">Marca Bodega</label>
                                    <div dir="ltr" class="form-check form-switch form-switch-lg">
                                        <input type="checkbox" id="customSwitchsizelg" class="form-check-input" v-model="registroOpesSeleccionadasCalidad.marca_bodega">
                                    </div>
                                </div>
                                <div class="col-12 mb-3 align-items-center px-2">
                                    <label class="form-label">Ubicación</label>
                                    <input type="text" placeholder="Ubicación" v-model="registroOpesSeleccionadasCalidad.ubicacion" required="required" class="form-control">
                                </div>
                                <div class="col-12 mb-3 align-items-center px-2">
                                    <label class="form-label">Observaciones</label>
                                    <textarea class="form-control" placeholder="Ingrese Observaciones" v-model="registroOpesSeleccionadasCalidad.observaciones"></textarea>
                                </div>
                                <div class="col-12 mb-3 px-2">
                                    <div class="text-end">
                                        <button class="btn btn-sm btn-soft-danger mt-4" @click="MostrarFormulario('cancelar')">Cancelar</button>
                                        <button class="btn btn-sm btn-soft-success mt-4" @click="GuardarDetallesOpesSeleccionadasCalidad()" v-show="cantidadSeleccionados == 0">Guardar y Enviar</button>
                                        <button class="btn btn-sm btn-soft-success mt-4" @click="ActualizarDetallesOpesSeleccionadasCalidad()" v-show="cantidadSeleccionados > 0">Actualizar</button>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion custom-accordionwithicon" id="accordionWithicon" v-show="!mostrarFormulario">
                                <div class="accordion" id="accordionWithicon">
                                    <div class="accordion-item shadow" v-for="grupo in detallesOrdenesSeleccionadas" :key="grupo.id_orden_produccion">
                                        <!-- Encabezado del grupo -->
                                        <h2 class="accordion-header" :class="estadoActividadOpe(grupo.estado_calidad)">
                                            <button class="accordion-button d-flex justify-content-between align-items-center py-2" type="button" data-bs-target="#collapse" aria-expanded="false" aria-controls="collapse" data-bs-toggle="collapse">
                                                <div>
                                                    <h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado" v-text="grupo.consecutivo_radicado"></h5>
                                                    <span class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="grupo.nombre_obra"></span>
                                                </div>
                                                <div class="text-center mx-auto">
                                                    <h5 class="fs-14 my-1 fw-normal">N. OP</h5>
                                                    <span class="text-muted" v-text="grupo.orden_produccion"></span>
                                                </div>

                                                <div class="text-center ms-auto">
                                                    <h5 class="fs-14 my-1 fw-normal">Cantidad</h5>
                                                    <span class="text-muted" v-text="grupo.detalles.length"></span>
                                                </div>
                                            </button>
                                        </h2>

                                        <!-- Cuerpo del acordeón con los detalles -->
                                        <div class="accordion-collapse collapse show" :id="'collapse' + grupo.id_orden_produccion" aria-labelledby="headingOne" data-bs-parent="#accordionWithicon">
                                            <div class="accordion-body px-2">
                                                <div class="row border-bottom card-radicado mx-2 px-0" v-if="!mostrarFormulario">
                                                    <div class="col-2 align-items-center text-center pb-2 px-1">
                                                        <div class="row">
                                                            <div class="col-3 d-flex align-items-center">
                                                            </div>
                                                            <div class="col-9">
                                                                <h5 class="fs-13 my-1 fw-normal">Revisado Por</h5>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-2 align-items-center text-center pb-2 px-1">
                                                        <h5 class="fs-13 my-1 fw-normal">Fecha</h5>
                                                    </div>
                                                    <div class="col-2 align-items-center text-center pb-2 px-1">
                                                        <h5 class="fs-13 my-1 fw-normal">Código Supervisor</h5>
                                                    </div>
                                                    <div class="col-1 align-items-center text-center pb-2 px-1">
                                                        <h5 class="fs-13 my-1 fw-normal">Marca Bodega</h5>
                                                    </div>
                                                    <div class="col-2 align-items-center text-center pb-2 px-1">
                                                        <h5 class="fs-13 my-1 fw-normal">Ubicación</h5>
                                                    </div>
                                                    <div class="col-3 align-items-center text-center pb-2 px-1">
                                                        <h5 class="fs-13 my-1 fw-normal">Observaciones</h5>
                                                    </div>
                                                </div>
                                                <div class="row border-bottom card-radicado mx-2 px-0" v-for="item in grupo.detalles" :key="item.id" :class="{ 'bg-soft-primary': cantidadSeleccionados > 0 && !item.seleccionado }" v-if="!mostrarFormulario">
                                                    <div class="col-2 align-items-center text-center py-2 px-1">
                                                        <div class="row">
                                                            <div class="col-3 d-flex align-items-center">
                                                                <div class="form-check form-check-secondary mt-1 ms-2">
                                                                    <input type="checkbox" :id="'Checkbox'+item.id" class="form-check-input fs-17" :disabled="cantidadSeleccionados > 0 && !item.seleccionado" @change="SeleccionarIgualesCalidad(item)" v-model="item.seleccionado"  v-show="validarEstados()">
                                                                </div>
                                                            </div>
                                                            <div class="col-9">
                                                                <!-- <h5 class="fs-13 my-1 fw-normal">Revisado Por</h5> -->
                                                                <div class="avatar-group-item d-flex justify-content-center">
                                                                    <a>
                                                                        <div class="avatar-xs">
                                                                            <span class="avatar-title rounded-circle text-primary bg-soft-primary" v-if="item.revisadores && item.revisadores.length <= 1" v-text="item.revisadores?.[0]?.name ? obtenerLetrasInicialesPalabras(item.revisadores[0].name, 2) : ''"></span>
                                                                            <span class="avatar-title rounded-circle text-primary bg-soft-primary" v-if="item.revisadores && item.revisadores.length > 1" v-text="item.revisadores.length"></span>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-2 align-items-center text-center py-2 px-1">
                                                        <!-- <h5 class="fs-13 my-1 fw-normal">Fecha</h5> -->
                                                        <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="formatDate(item.fecha)">--Fecha--</p>
                                                    </div>

                                                    <div class="col-2 align-items-center text-center py-2 px-1">
                                                        <!-- <h5 class="fs-13 my-1 fw-normal">Código Supervisor</h5> -->
                                                        <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="item.codigo_supervisor">--Código Supervisor--</p>
                                                    </div>

                                                    <div class="col-1 align-items-center text-center py-2 px-1">
                                                        <!-- <h5 class="fs-13 my-1 fw-normal">Marca Bodega</h5> -->
                                                        <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="item.marca_bodega ? 'Si' : 'No'">--Marca Bodega--</p>
                                                    </div>

                                                    <div class="col-2 align-items-center text-center py-2 px-1">
                                                        <!-- <h5 class="fs-13 my-1 fw-normal">Ubicación</h5> -->
                                                        <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="item.ubicacion">--Ubicación--</p>
                                                    </div>

                                                    <div class="col-3 align-items-center text-center py-2 px-1">
                                                        <!-- <h5 class="fs-13 my-1 fw-normal">Observaciones</h5> -->
                                                        <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="item.observaciones">--Observaciones--</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div v-show="navActivo == 'despacho'" style="max-height: 500px; overflow-y: auto; scrollbar-width: thin;">
                            <h6 class="text-muted mb-3 mt-2 mx-2 text-uppercase fw-semibold" v-show="mostrarFormulario">Formulario Despacho</h6>
                            <div class="row mx-1 text-muted mt-3 border border-dashed p-3 rounded" v-show="mostrarFormulario">
                                <div class="col-6 mb-3 align-items-center px-2">
                                    <label class="form-label">Fecha</label>
                                    <div class="input-group">
                                        <input type="text" placeholder="Fecha" id="sel_fecha_despacho_opes_seleccionadas" v-model="registroOpesSeleccionadasDespacho.fecha" required="required" class="form-control flatpickr flatpickr-input active ">
                                        <span class="input-group-text"><i class="ri-calendar-event-line"></i></span>
                                    </div>
                                </div>
                                <div class="col-6 mb-3 align-items-center px-2">
                                    <label class="form-label">Número remisión</label>
                                    <input type="text" placeholder="Número remisión" v-model="registroOpesSeleccionadasDespacho.numero_remision" required="required" class="form-control">
                                </div>
                                <div class="col-12 mb-3 align-items-center px-2">
                                    <label class="form-label">Observaciones</label>
                                    <textarea class="form-control" placeholder="Ingrese Observaciones" v-model="registroOpesSeleccionadasDespacho.observaciones"></textarea>
                                </div>
                                <div class="col-12 mb-3 px-2">
                                    <div class="text-end">
                                        <button class="btn btn-sm btn-soft-danger mt-4" @click="MostrarFormulario('cancelar')">Cancelar</button>
                                        <button class="btn btn-sm btn-soft-success mt-4" @click="GuardarDetallesOpesSeleccionadasDespacho()" v-show="cantidadSeleccionados == 0">Guardar</button>
                                        <button class="btn btn-sm btn-soft-success mt-4" @click="ActualizarDetallesOpesSeleccionadasDespacho()" v-show="cantidadSeleccionados > 0">Actualizar</button>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion custom-accordionwithicon" id="accordionWithicon" v-show="!mostrarFormulario">
                                <div class="accordion" id="accordionWithicon">
                                    <div class="accordion-item shadow" v-for="grupo in detallesOrdenesSeleccionadas" :key="grupo.id_orden_produccion">
                                        <!-- Encabezado del grupo -->
                                        <h2 class="accordion-header" :class="estadoActividadOpe(grupo.estado_despacho)">
                                            <button class="accordion-button d-flex justify-content-between align-items-center py-2" type="button"
                                                data-bs-target="#collapse"
                                                aria-expanded="false"
                                                aria-controls="collapse"
                                                data-bs-toggle="collapse">
                                                <div>
                                                    <h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado" v-text="grupo.consecutivo_radicado"></h5>
                                                    <span class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="grupo.nombre_obra"></span>
                                                </div>
                                                <div class="text-center mx-auto">
                                                    <h5 class="fs-14 my-1 fw-normal">N. OP</h5>
                                                    <span class="text-muted
                                                    " v-text="grupo.orden_produccion"></span>
                                                </div>

                                                <div class="text-center ms-auto">
                                                    <h5 class="fs-14 my-1 fw-normal">Cantidad</h5>
                                                    <span class="text-muted
                                                    " v-text="grupo.detalles.length"></span>
                                                </div>
                                            </button>
                                        </h2>

                                        <!-- Cuerpo del acordeón con los detalles -->
                                        <div class="accordion-collapse collapse show" :id="'collapse' + grupo.id_orden_produccion" aria-labelledby="headingOne" data-bs-parent="#accordionWithicon">
                                            <div class="accordion-body px-2">
                                                <div class="row border-bottom card-radicado mx-2 px-0" v-if="!mostrarFormulario">
                                                    <div class="col-3 align-items-center text-center pb-2 px-1">
                                                        <div class="row">
                                                            <div class="col-2 d-flex align-items-center">
                                                            </div>
                                                            <div class="col-10">
                                                                <h5 class="fs-13 my-1 fw-normal">Fecha</h5>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-3 align-items-center text-center pb-2 px-1">
                                                        <h5 class="fs-13 my-1 fw-normal">Número remisión</h5>
                                                    </div>
                                                    <div class="col-6 align-items-center text-center pb-2 px-1">
                                                        <h5 class="fs-13 my-1 fw-normal">Observaciones</h5>
                                                    </div>
                                                </div>
                                                <div class="row border-bottom card-radicado mx-2 px-0" v-for="item in grupo.detalles" :key="item.id" :class="{ 'bg-soft-primary': cantidadSeleccionados > 0 && !item.seleccionado }" v-if="!mostrarFormulario">
                                                    <div class="col-3 align-items-center text-center py-2 px-1">
                                                        <div class="row">
                                                            <div class="col-2 d-flex align-items-center">
                                                                <div class="form-check form-check-secondary mt-1 ms-2">
                                                                    <input type="checkbox" :id="'Checkbox'+item.id" class="form-check-input fs-17" :disabled="cantidadSeleccionados > 0 && !item.seleccionado" @change="SeleccionarIgualesDespacho(item)" v-model="item.seleccionado"  v-show="validarEstados()">
                                                                </div>
                                                            </div>
                                                            <div class="col-10">
                                                                <!-- <h5 class="fs-13 my-1 fw-normal">Fecha</h5> -->
                                                                <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="formatDate(item.fecha)">--Fecha--</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-3 align-items-center text-center py-2 px-1">
                                                        <!-- <h5 class="fs-13 my-1 fw-normal">Número Remisión</h5> -->
                                                        <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="item.numero_remision">--Número Remisión--</p>
                                                    </div>
                                                    <div class="col-6 align-items-center text-center py-2 px-1">
                                                        <!-- <h5 class="fs-13 my-1 fw-normal">Observaciones</h5> -->
                                                        <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="item.observaciones">--Observaciones--</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                    </div>
                </div>
            </div>
        </div>


        <div id="pagina_principal">

            <div id="div_lista_radicados">
                <div class="row" id="barraSuperior">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center">
                            <a href="#!" v-show="mostrarReporteContratos || mostrarReporteSistemas || mostrarReporteMensual" @click="NavegarBase('volver')"><i class="ri ri-arrow-left-s-line fs-18"></i></a>
                            <h4 class="mb-2 mt-2" style="margin-left: 15px" v-text="tituloHeader"></h4>
                        </div>
                    </div>
                </div>

                <div v-if="!mostrarReporteContratos && !mostrarReporteSistemas && !mostrarReporteMensual">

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
                                <button type="button" class="btn btn-soft-danger shadow-none" @click="AbrirModalImportarPlanillaProduccion()" v-show="tipoUser == 'liderproduccion' || tipoUser == 'asistenteproduccion' || tipoUser == 'admin'"><i class="ri-file-excel-2-line me-1 align-bottom"></i> Importar</button>
                                <button type="button" class="btn btn-soft-success shadow-none" @click="ExportarOrdenesProduccion()"><i class="ri-file-excel-2-line me-1 align-bottom"></i> Exportar</button>
                                <div class="btn-group shadow" v-show="!isReporte">
                                    <button type="button" class="btn btn-primary shadow-none d-inline-flex align-items-center" @click="AbrirFiltros()" :title="cantidadFiltrosAplicados > 0 ? (cantidadFiltrosAplicados + ' filtro(s) aplicado(s) — Clic para ver o editar') : 'Abrir filtros'">
                                        <i class="ri-filter-line align-bottom"></i>
                                        <span v-if="cantidadFiltrosAplicados > 0" class="filtros-contador ms-1 px-1 py-0 rounded-pill text-nowrap" :title="cantidadFiltrosAplicados + ' filtro(s) aplicado(s)'">
                                            <span class="fw-semibold" v-text="cantidadFiltrosAplicados"></span>
                                            <span class="opacity-90 ms-1 small" v-text="cantidadFiltrosAplicados == 1 ? 'filtro' : 'filtros'"></span>
                                        </span>
                                    </button>
                                    <button type="button" class="btn btn-primary shadow-none dropdown-toggle dropdown-toggle-split" v-show="tipoUser == 'liderproduccion' || tipoUser == 'asistenteproduccion' || tipoUser == 'admin' || tipoUser == 'auditoriaProduccion'" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="#!" @click="filtrarOrdenes('todos')">Todos</a>
                                        <a class="dropdown-item" href="#!" @click="filtrarOrdenes('pendientes')">Semanal</a>
                                        {{-- <a class="dropdown-item" href="#!" @click="filtrarOrdenes('obras')">Obras/líneas</a> --}}
                                        {{-- <a class="dropdown-item" href="#!" @click="filtrarOrdenes('sistemas')">Sistemas/líneas</a> --}}
                                        {{-- <a class="dropdown-item" href="#!" @click="ObtenerInformacionPorLineaProduccion()">líneas</a> --}}
                                        <a class="dropdown-item" href="#!"  @click="MostrarReporteSemanal()" >Reporte Semanal</a>
                                        <a class="dropdown-item" href="#!"  @click="GenerarReporteMensual()"  v-if="tipoUser == 'admin'" >Reporte Mensual</a>
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    class="btn btn-soft-info shadow-none"
                                    @click="HabilitarCambiarActividad(multiplesOrdenesSeleccionadas[0].id)"
                                    v-show="multiplesOrdenesSeleccionadas.length > 0">
                                    <i class="ri-edit-2-line me-1 align-bottom"></i> Editar <span class="badge bg-danger ms-1" v-text="multiplesOrdenesSeleccionadas.length"></span>
                                </button>
                                <button type="button" class="btn btn-secondary btn-label waves-effect right waves-light" @click="AbrirModalMultiples()" v-show="multiplesOrdenesSeleccionadas.length > 0"><span class="badge bg-danger me-2" v-text="multiplesOrdenesSeleccionadas.length"></span><i class="ri-arrow-right-s-line label-icon align-middle fs-16 ms-2"></i>Actividades</button>
                                <!-- <button type="button" class="btn btn-secondary btn-label waves-effect right waves-light" @click="AbrirOffcanvas()" v-show="multiplesOrdenesSeleccionadas.length > 0"><span class="badge bg-danger me-2" v-text="multiplesOrdenesSeleccionadas.length"></span><i class="ri-arrow-right-s-line label-icon align-middle fs-16 ms-2"></i>Actividades</button> -->
                                <!-- <button type="button" class="btn btn-danger btn-label waves-effect right waves-light" @click="AbrirModalMultiples()" v-show="multiplesOrdenesSeleccionadas.length > 0 && idUsuario == 2"><span class="badge bg-secondary me-2" v-text="multiplesOrdenesSeleccionadas.length"></span><i class="ri-arrow-right-s-line label-icon align-middle fs-16 ms-2"></i>Actividades</button> -->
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
                            <div class="col px-1">
                                <button class="btn btn-soft-primary w-100" @click="MostrarReporteSemanal()"><i class="ri-file-text-line me-1 align-bottom"></i>Semanal</button>
                            </div>
                            <div class="col px-1">
                                <button class="btn btn-soft-primary w-100" @click="VerTodo()"><i class="ri-apps-2-line me-1 align-bottom"></i>Ver todo</button>
                            </div>
                            <div class="col px-1">
                                <button class="btn btn-primary w-100" @click="filtrarOrdenes()"><i class="ri-search-line me-1 align-bottom"></i>Buscar</button>
                            </div>
                        </div>
                    </div>

                    {{-- Vista agrupada: filtros en card (solo Cod radicado y Obra) --}}
                    <div class="card mb-1 p-3" v-show="mostrarFiltros && tipoVista == 'agrupado'">
                        <div class="row">
                            <div class="col">
                                <label class="label-control">Cod radicado</label>
                                <input type="number" id="txt_cod_rad_filtro_agrupado" class="form-control" placeholder="Código radicado" v-model="registroFiltro.codigoRadicado" @keyup.enter="filtrarOrdenes()">
                            </div>
                            <div class="col">
                                <label class="label-control">Obra</label>
                                <div class="d-flex">
                                    <select id="sel_obra_filtro_agrupado" class="form-control select2" v-model="registroFiltro.id_obra" @keyup.enter="filtrarOrdenes()">
                                        <option class="text-dark" value="todos">Todos</option>
                                        <option :value="item.id" v-for="item in obras" v-text="item.nombre"></option>
                                    </select>
                                    <button type="button" class="btn btn-primary ms-3" @click="filtrarOrdenes()">
                                        <i class="ri-search-line align-bottom"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Vista detallada: filtros en offcanvas derecho --}}
                    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasFiltrosOrdenes" aria-labelledby="offcanvasFiltrosOrdenesLabel" data-bs-scroll="true">
                        <div class="offcanvas-header bg-light border-bottom">
                            <h5 id="offcanvasFiltrosOrdenesLabel" class="offcanvas-title m-0">Filtros</h5>
                            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
                        </div>
                        <div class="offcanvas-body p-3">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label text-muted text-uppercase fw-semibold">Cod radicado</label>
                                    <input type="number" id="txt_cod_rad_filtro" class="form-control" placeholder="Código radicado" v-model="registroFiltro.codigoRadicado" @keyup.enter="filtrarOrdenes(); CerrarOffcanvasFiltros();">
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-muted text-uppercase fw-semibold">Obra</label>
                                    <select id="sel_obra_filtro" class="form-control select2" @keyup.enter="filtrarOrdenes(); CerrarOffcanvasFiltros();">
                                        <option class="text-dark" value="todos">Todos</option>
                                        <option :value="item.id" v-for="item in obras" v-text="item.nombre"></option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-muted text-uppercase fw-semibold">Fecha elaboración</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="ri-calendar-event-line"></i></span>
                                        <input type="text" id="fecha_filtro_ordenes" class="form-control flatpickr-input active" placeholder="Fecha elaboración" v-model="registroFiltro.fecha" @keyup.enter="filtrarOrdenes(); CerrarOffcanvasFiltros();">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="fform-label text-muted text-uppercase fw-semibold">Nro orden</label>
                                    <input type="text" class="form-control" placeholder="Nro orden" v-model="registroFiltro.numeroOrden" @keyup.enter="filtrarOrdenes(); CerrarOffcanvasFiltros();">
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-muted text-uppercase fw-semibold">Sistema</label>
                                    <select id="sel_sistema_filtro" class="form-control select2" @keyup.enter="filtrarOrdenes(); CerrarOffcanvasFiltros();">
                                        <option class="text-dark" value="0">Todos</option>
                                        <option v-for="sistema in produccion_sistemas" :value="sistema.id" v-text="sistema.descripcion"></option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-muted text-uppercase fw-semibold">Fecha actividad</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="ri-calendar-event-line"></i></span>
                                        <input type="text" id="fecha_filtro_ordenes_actividad" class="form-control flatpickr-input active" placeholder="Fecha Actividad" v-model="registroFiltro.fechaActividad" @keyup.enter="filtrarOrdenes(); CerrarOffcanvasFiltros();">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-muted text-uppercase fw-semibold">Actividad</label>
                                    <select id="sel_actividad_filtro" class="form-control select2" @keyup.enter="filtrarOrdenes(); CerrarOffcanvasFiltros();">
                                        <option class="text-dark" value="todos">Todos</option>
                                        <option value="1">Pintura</option>
                                        <option value="2">Corte</option>
                                        <option value="3">Troquelado</option>
                                        <option value="4">Ensamble</option>
                                        <option value="9">Calidad</option>
                                        <option value="6">Despacho</option>
                                        <option value="13">Despachados</option>
                                        <option value="12">Inox</option>
                                        <option value="8">Vidrio</option>
                                        <option value="10">Lamina</option>
                                        <option value="11">Material</option>
                                        <option value="15">Aluminio</option>
                                        <option value="14">Contrato Externo</option>
                                        <option value="0">Anulado</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="offcanvas-footer border-top p-3 bg-light">
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-info flex-grow-1" @click="LimpiarFiltros()">
                                    <i class="ri-eraser-line me-1 align-bottom"></i> Limpiar
                                </button>
                                <button type="button" class="btn btn-primary flex-grow-1" @click="filtrarOrdenes(); CerrarOffcanvasFiltros()">
                                    <i class="ri-search-line me-1 align-bottom"></i> Buscar
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="card-ordenes-produccion-pc" class="card" style="padding: 0px;" v-if="sinResultadosBusqueda == false">

                        <div class="table-responsive" style="overflow-x: auto;">
                            <div id="tabla-ordenes-produccion" class="row mb-3 mt-3" style="min-width: 3050px; white-space: nowrap;">
                                <div class="row border-bottom mx-3 px-0 fila-ope">
                                    <div class="col-1 mt-2 pt-2 align-items-center sticky-column" style="left: 0">
                                        <div class="d-flex">
                                            <div class="form-check form-check-secondary" v-show="!isReporte && tipoUser != 'supervisor_pintura' && tipoUser != 'pintura' && tipoUser != 'supervisor_corte' && tipoUser != 'cortador'& tipoUser != 'corte' ">
                                                <input class="form-check-input " type="checkbox" id="check-box-seleccionar-todos" :checked="paginaCompletaSeleccionada" @change="seleccionarMultiplesOrdenesProduccion(null, 'todos')">
                                            </div>
                                            <h6>Radicado</h6>
                                        </div>
                                    </div>
                                    <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                        <div class="row">
                                            <div class="col-5 px-1">
                                                <h6>Est.</h6>
                                            </div>
                                            <div class="col-7 px-1">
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
                                    <!-- <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                        <h6>Color</h6>
                                    </div> -->
                                    <div class="col-2 mt-2 pb-2 pt-2 align-items-center">
                                        <div class="row">
                                            <div class="col-4">
                                                <h6>Color</h6>
                                            </div>
                                            <div class="col-5">
                                                <h6>Descripción</h6>
                                            </div>
                                            <div class="col-3">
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
                                        <h6>Supervisor Calidad</h6>
                                    </div>
                                    <div class="col-2 mt-2 pb-2 pt-2 align-items-center">
                                        <div class="row">
                                            <div class="col-5 px-0 text-center">
                                                <h6>Actividad</h6>
                                            </div>
                                            <div class="col-4 px-0 text-center">
                                                <h6>General</h6>
                                            </div>
                                            <div class="col-3">
                                                <h6>Acciones</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="col-1 mt-2 pb-2 pt-2 align-items-center" v-show="idUsuario == 2">
                                        <h6>Actividad General</h6>
                                    </div> -->
                                </div>
                                <div v-for="orden in ordenesProduccion[paginaActual]" 
                                        :key="orden.id" 
                                        class="row border-bottom card-radicado mx-3 px-0 fila-ope">
                                    <div class="col-1 sticky-column py-2 px-2" :class="estadoGeneralOrden(orden.estado_corte, orden.estado_troquelado, orden.estado_ensamble, orden.estado_liquidacion_ensamble, orden.estado_silicona, orden.estado_calidad, orden.estado_despacho,  orden.estado,orden.actividad)"  style="left: 0">
                                        <div class="d-flex flex-grow-1 overflow-hidden">  
                                            <!-- Without labels Checkbox -->
                                            <div class="form-check form-check-secondary mt-2 mx-0" v-show="!isReporte && tipoUser != 'supervisor_pintura' && tipoUser != 'pintura' && tipoUser != 'supervisor_corte' && tipoUser != 'cortador'& tipoUser != 'corte'">
                                                <input class="form-check-input" type="checkbox" id="inlineCheckbox1" @input="seleccionarMultiplesOrdenesProduccion(orden, 'individual')" :checked="estaSeleccionada(orden)">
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
                                            <div class="col-5">
                                                <p class="text-muted text-truncate fs-12  mt-2 mb-0 text-uppercase px-0" v-text="completarConCeros(orden.numero_estructura)"></p>
                                            </div>
                                            <div class="col-7">
                                                <p class="text-muted text-truncate fs-12  mt-2 mb-0 text-uppercase px-0" v-text="orden.orden_produccion">-- cod radicado --</p>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-1 align-items-center py-2">
                                        <div class="row">
                                            <div class="col-8">
                                                <p class="text-muted text-truncate fs-12  mt-2 mb-0 text-uppercase" v-text="orden.created_at">-- fecha creacion orden produccion --</p>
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
                                    <!-- <div class="col-1 py-2">
                                        <p class="text-muted fs-12 mt-2 mb-0 text-uppercase text-truncate" v-if="orden.color_aluminio" v-text="orden.color_aluminio">-- Color aluminio --</p>
                                        <p class="text-muted fs-12 mt-2 mb-0 text-uppercase text-truncate" v-else-if="orden.color_aluminio_import" v-text="orden.color_aluminio_import">-- Color aluminio --</p>
                                        <p class="text-muted fs-12 mt-2 mb-0 text-uppercase text-truncate" v-else="!orden.color_aluminio">Sin definir</p>
                                    </div> -->
                                    <div class="col-2 py-2">
                                        <div class="row">
                                            <div class="col-4">
                                                <p class="text-muted fs-12 mt-2 mb-0 text-uppercase text-truncate" v-if="orden.color_aluminio_import" v-text="orden.color_aluminio_import">-- Color aluminio --</p>
                                                <p class="text-muted fs-12 mt-2 mb-0 text-uppercase text-truncate" v-if="orden.color_aluminio && !orden.color_aluminio_import" v-text="orden.color_aluminio">-- Color aluminio --</p>
                                                <p class="text-muted fs-12 mt-2 mb-0 text-uppercase text-truncate" v-if="!orden.color_aluminio && !orden.color_aluminio_import">Sin definir</p>
                                            </div>
                                            <div class="col-5">
                                                <p class="text-muted  text-truncate fs-12 mt-2 mb-0 text-uppercase " v-text="orden.descripcion">-- Descripcion (Serie) Item --</p>
                                            </div>
                                            <div class="col-3">
                                                <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase " v-if="orden.all_remisiones" v-text="orden.all_remisiones">-- Remisión --</p>
                                                <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase " v-else>Sin definir</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-1 align-items-center py-2">
                                        <div class="row">
                                            <div class="col-4">
                                                <p class="text-muted text-truncate fs-12  mt-2 mb-0 text-uppercase" v-text="orden.cantidad_estructuras">-- Cantidad --</p>
                                            </div>
                                            <div class="col-8">
                                                <p class="text-muted text-truncate fs-12 mt-0 mb-0 text-uppercase " v-text="'L:' + ' ' + orden.largo" v-if="!orden.editar_actividad">-- Largo --</p>
                                                <p class="text-muted text-truncate fs-12 mt-0 mb-0 text-uppercase " v-text="'H:' + ' ' + orden.alto" v-if="!orden.editar_actividad">-- Alto --</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-1 align-items-center py-2">
                                        <div class="row">
                                            <div class="col-7">
                                                <p class="text-muted text-truncate fs-12 mt-0 mb-0 " v-text="'Unit: ' + ' ' + calcularArea('unitario', orden.largo, orden.alto, 1)">Unit: 99,99</p>
                                                <p class="text-muted text-truncate fs-12 mt-0 mb-0" v-text="'Total: ' + ' ' + calcularArea('total', orden.largo, orden.alto, orden.cantidad_estructuras)">Total: 99,99</p>
                                            </div>
                                            <div class="col-5 px-1">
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
                                    <div class="col-1 align-items-center py-2">
                                        <div class="row">
                                            <div class="col-12">
                                                <p class="text-muted text-truncate fs-12 mt-0 mb-0 text-uppercase" 
                                                    v-for="revisador in (orden.revisadores || []).slice(0, 2)" 
                                                    :key="revisador.id" 
                                                    v-text="revisador.name">
                                                </p>
                                                <p class="text-muted text-truncate fs-12 mt-0 mb-0 text-uppercase" 
                                                    v-if="!orden.revisadores || orden.revisadores.length === 0">
                                                    Sin definir
                                                </p>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-2 align-items-center px-0 py-2">
                                        <div class="row">
                                            <div class="col-5 px-0 text-center">
                                                <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_corte ? 'pendiente' : orden.estado_corte == 1 ? 'en_proceso' : orden.estado_corte == 3 ? 'devolucion' : 'finalizado']" title="Corte">C</span>
                                                <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_troquelado ? 'pendiente' : orden.estado_troquelado == 1 ? 'en_proceso' : orden.estado_troquelado == 3 ? 'devolucion' : 'finalizado']" title="Troquelado">T</span>
                                                <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_ensamble ? 'pendiente' : orden.estado_ensamble == 1 ? 'en_proceso' : orden.estado_ensamble == 3 ? 'devolucion' : 'finalizado']" title="Ensamble">E</span>
                                                <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_calidad ? 'pendiente' : orden.estado_calidad == 1 ? 'en_proceso' : orden.estado_calidad == 3 ? 'devolucion' : 'finalizado']" title="Calidad">CA</span>
                                                <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_despacho ? 'pendiente' : orden.estado_despacho == 1 ? 'en_proceso' : orden.estado_despacho == 3 ? 'devolucion' : 'finalizado']" title="Calidad">D</span>
                                                <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_silicona ? 'pendiente' : orden.estado_silicona == 1 ? 'en_proceso' : orden.estado_silicona == 3 ? 'devolucion' : 'finalizado']" title="Silicona">S</span>
                                            </div>
                                            <div class="col-4 px-0 text-center">
                                                <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase" v-text="ObtenerActividadGeneral(orden.actividad)"></p>
                                            </div>
                                            <div class="col-3">
                                                <button class="btn btn-soft-info btn-sm mt-1" @click="HabilitarCambiarActividad(orden.id)" v-if="puedeEditarOrden(orden)">
                                                    <i class="ri-pencil-line"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class=" bg-light">
                                    <div class="row fila-ope">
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
                                        {{-- <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_pintura ? 'pendiente' : orden.estado_pintura == 1 ? 'en_proceso' : orden.estado_pintura == 3 ? 'devolucion' : 'finalizado']" title="Pintura">P</span> --}}
                                        <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_corte ? 'pendiente' : orden.estado_corte == 1 ? 'en_proceso' : orden.estado_corte == 3 ? 'devolucion' : 'finalizado']" title="Corte">C</span>
                                        <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_troquelado ? 'pendiente' : orden.estado_troquelado == 1 ? 'en_proceso' : orden.estado_troquelado == 3 ? 'devolucion' : 'finalizado']" title="Troquelado">T</span>
                                        <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_ensamble ? 'pendiente' : orden.estado_ensamble == 1 ? 'en_proceso' : orden.estado_ensamble == 3 ? 'devolucion' : 'finalizado']" title="Ensamble">E</span>
                                        <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_calidad ? 'pendiente' : orden.estado_calidad == 1 ? 'en_proceso' : orden.estado_calidad == 3 ? 'devolucion' : 'finalizado']" title="Calidad">CA</span>
                                        <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_despacho ? 'pendiente' : orden.estado_despacho == 1 ? 'en_proceso' : orden.estado_despacho == 3 ? 'devolucion' : 'finalizado']" title="Calidad">D</span>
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
                <comp-reporte-mensual v-if="mostrarReporteMensual"></comp-reporte-mensual>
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <style>
        .card-radicado:hover {
            background-color: #f3f6f9 !important;
        }

        .activeBtn {
            color: #0ab39cb3; /* Cambia el color del texto a naranja */
            font-weight: bold; /* Hace el texto más destacado */
        }

        .sticky-column {
            position: sticky;
            background-color: white;
            z-index: 10;
        }

        /* La tabla de ordenes tiene 13 columnas, no las 12 del grid de bootstrap */
        .fila-ope > .col-1 {
            flex: 0 0 7.6923%;
            width: 7.6923%;
            max-width: 7.6923%;
        }

        .fila-ope > .col-2 {
            flex: 0 0 15.3846%;
            width: 15.3846%;
            max-width: 15.3846%;
        }

        /* Contador de filtros aplicados en el botón */
        .btn-primary .filtros-contador {
            color: white !important;
            font-size: 0.75rem;
            line-height: 1.2;
        }
        .btn-primary .filtros-contador .fw-semibold {
            font-size: 0.8rem;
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

        @media (max-width: 1550px) {
            /* necesito que cuando esto se cumpla coloque los siguientes clase: class="table-responsive" al div con este id: tabla-responsive */
            #tabla-responsive {
                overflow-x: auto; /* Esto hace que la tabla sea desplazable horizontalmente */
                display: block; /* Opcional, ayuda en algunos casos */
                white-space: nowrap; /* Evita que el contenido se ajuste automáticamente */
            }
            #tabla-datos-importados{
                min-width: 1500px !important;
            }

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
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/cleave.js@1.6.0/dist/cleave.min.js"></script>
    <script src="/js/global.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-lista-ordenes-produccion.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-registro-pintura.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-motivos-devolucion.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-registro-corte.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-registro-troquelado.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-lista-adjuntos.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-control-ensamble.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-registro-ensamble.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-registro-silicona.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-registro-liquidacion-ensamble.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-registro-calidad.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-registro-despacho.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-informe-obras-lineas.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-informe-sistemas.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-informe-lineas.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-registro-calidad-parciales.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-reporte-mensual.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-reporte-semanal.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/base_ordenes_produccion/base_ordenes_produccion.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/base_ordenes_produccion/tools.js?v={{ config('app.app_version') }}"></script>
@stop