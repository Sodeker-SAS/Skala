@extends('layouts.velzon.master')
@section('title', 'Contratos')
@section('content_header')
    Listado contratos
@stop
@section('content')
    <div id="app" style="padding: 0%;" class="">
        <div id="pagina_principal">
            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
                <div class="offcanvas-header pb-2" style="background-color: #f3f6f9">
                    <h5 id="offcanvasRightLabel">Información factura</h5>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body" style="padding-top: 30px">
                    <div class="row align-items-center team-row">
                        <div class="row border-bottom-dashed border-bottom pb-1 mb-2">
                            <div class="col-4 text-center"><strong>Nombre</strong></div>
                            <div class="col-3 text-center"><strong>Porcentaje</strong></div>
                            <div class="col text-center"><strong>Valor</strong></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-4"><span>Base</span></div>
                            <div class="col-3"><span></span></div>
                            <div class="col d-flex justify-content-end">
                                <input type="hidden" :value="formatear_numeros(totalesContrato.subTotal)"
                                    id="txt_base_dinero" class="form-control" disabled>
                                <strong v-text="formatear_numeros(totalesContrato.subTotal)">0</strong>
                            </div>
                        </div>
                        <div class="row border-bottom-dashed border-bottom pb-1 mb-2">
                            <div class="col-4"><span>Descuento</span></div>
                            <div class="col-3 d-flex justify-content-end">
                                {{-- <p><a href="#" class="link-primary link-offset-2 text-decoration-underline link-underline-opacity-25 link-underline-opacity-100-hover"><i class="ri ri-pencil-line"></i> Editar</a></p> --}}
                            </div>
                            <div class="col d-flex justify-content-end">
                                <span v-text="formatear_numeros(totalesContrato.descuento)">0</span>
                                <p>
                                    <a href="#" v-show="Tipouser != 'asistenteproduccion'"
                                        class="ms-2 link-primary link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover"
                                        style="
                                background-color: #e9e8e8;
                                border-radius: 5px;
                                padding: 2px;"
                                        @click="AbrirModalDescuentos()"><i class="ri ri-pencil-line"></i></a>
                                </p>
                            </div>
                        </div>

                        <div class="row border-bottom-dashed border-bottom pb-1 mb-2">
                            <div class="col-4"><span>SubTotal</span></div>
                            <div class="col-3"><span></span></div>
                            <div class="col d-flex justify-content-end">
                                <span v-text="formatear_numeros(totalesContrato.sub_total)">0</span>
                            </div>
                        </div>

                        <div class="row border-bottom-dashed border-bottom pb-1 mb-2">
                            <div class="col">
                                <div class="form-check form-switch" dir="ltr">
                                    <input type="checkbox" class="form-check-input" id="customSwitchsizesm" checked=""
                                        v-model="aplicaAIU" @change="ActualizarValoresTotales()"
                                        :disabled="Tipouser == 'asistenteproduccion'">
                                    <label class="form-check-label" for="customSwitchsizesm">Aplicar AIU</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-4"><span>Administración</span></div>
                            <div class="col-3 d-flex justify-content-end">
                                <div class="input-group input-group-sm">
                                    <input type="number" min="0" max="100"class="form-control"
                                        id="txt_porcentaje_administracion" @blur="ActualizarValoresTotales()"
                                        :disabled="!aplicaAIU">
                                    <span class="input-group-text" id="inputGroup-sizing-sm">%</span>
                                </div>
                            </div>
                            <div class="col d-flex justify-content-end">
                                <span v-text="formatear_numeros(totalesContrato.administracion)">0</span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-4"><span>Imprevistos</span></div>
                            <div class="col-3 d-flex justify-content-end">
                                <div class="input-group input-group-sm">
                                    <input type="number" min="0" max="100" class="form-control"
                                        id="txt_porcentaje_imprevistos" @blur="ActualizarValoresTotales()"
                                        :disabled="!aplicaAIU">
                                    <span class="input-group-text" id="inputGroup-sizing-sm">%</span>
                                </div>
                            </div>
                            <div class="col d-flex justify-content-end">
                                <span v-text="formatear_numeros(totalesContrato.imprevistos)">0</span>
                            </div>
                        </div>
                        <div class="row border-bottom-dashed border-bottom pb-1 mb-2">
                            <div class="col-4"><span>Utilidad</span></div>
                            <div class="col-3 d-flex justify-content-end">
                                <div class="input-group input-group-sm">
                                    <input type="number" min="0" max="100" class="form-control"
                                        id="txt_porcentaje_utilidad" @blur="ActualizarValoresTotales()"
                                        :disabled="!aplicaAIU">
                                    <span class="input-group-text" id="inputGroup-sizing-sm">%</span>
                                </div>
                            </div>
                            <div class="col d-flex justify-content-end">
                                <span v-text="formatear_numeros(totalesContrato.utilidad)">0</span>
                            </div>
                        </div>

                        {{-- <div class="row">
                        <div class="col-4"><span >Iva Sobre Utilidad</span></div>
                        <div class="col-3 d-flex justify-content-end">
                            <div class="input-group input-group-sm">
                                <input type="number" min="0" max="100" class="form-control" id="txt_porcentaje_iva_sobre_utilidad" @blur="ActualizarValoresTotales()">
                                <span class="input-group-text" id="inputGroup-sizing-sm">%</span>
                            </div>
                        </div>
                        <div class="col d-flex justify-content-end">
                            <span v-text="formatear_numeros(totalesContrato.utilidad)">0</span>
                        </div>
                    </div> --}}

                        <div class="row border-bottom-dashed border-bottom pb-1 mb-2">
                            <div class="col-4"><span>Sub Total (2)</span></div>
                            <div class="col-3"><span></span></div>
                            <div class="col d-flex justify-content-end">
                                <strong v-text="formatear_numeros(totalesContrato.sub_total_2)">0</strong>
                            </div>
                        </div>

                        {{-- <div class="row">
                        <div class="col-4"><span >SubTotal</span></div>
                        <div class="col-3"><span ></span></div>
                        <div class="col d-flex justify-content-end">
                            <strong v-text="formatear_numeros(totalesContrato.sub_total)">0</strong>
                        </div>
                    </div> --}}

                        <div class="row mb-2">
                            <div class="col-4"><span>Tipo de Iva</span></div>
                            <div class="col d-flex justify-content-end">
                                <select id="sel_tipo_iva" class="form-select form-select-sm"
                                    :disabled="Tipouser == 'asistenteproduccion'" aria-label=".form-select-sm example"
                                    @change="ChangeTipoIva()">
                                    <option selected="">Seleccione...</option>
                                    <option value="1">IVA Ventas del 19%</option>
                                    <option value="2">IVA Sobre Utilidad 19%</option>
                                    <option value="3">IVA Exportaciones</option>
                                    <option value="4">IVA en Ventas Exento</option>
                                </select>
                            </div>
                        </div>

                        <div class="row border-bottom-dashed border-bottom pb-1 mb-2">
                            <div class="col-4"><span>Iva</span></div>
                            <div class="col-3 d-flex justify-content-end">
                                <div class="input-group input-group-sm">
                                    <input type="number" min="0" max="100" class="form-control"
                                        id="txt_porcentaje_iva" @blur="ActualizarValoresTotales()" disabled>
                                    <span class="input-group-text" id="inputGroup-sizing-sm">%</span>
                                </div>
                            </div>
                            <div class="col d-flex justify-content-end">
                                <span v-text="formatear_numeros(totalesContrato.iva)">0</span>
                            </div>
                        </div>

                        <div class="row border-bottom-dashed border-bottom pb-1 mb-2">
                            <div class="col-4"><strong>Total</strong></div>
                            <div class="col-3"><span></span></div>
                            <div class="col d-flex justify-content-end">
                                <strong v-text="formatear_numeros(totalesContrato.precio_total)">0</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="modal-descuentos" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel"
                aria-hidden="true" style="display: none;">
                <div class="modal-dialog modal-lg  modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modal-descuentos-label">Cotizaciones</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="flex-grow-1 mb-3">
                                <h6 class="mb-1">Aplicación descuentos</h6>
                                <p class="text-muted mb-0">Selecciona una cotización y establece el porcentaje de descuento
                                    que deseas aplicar.</p>
                            </div>

                            <comp-cotizacion-descuentos class="my-3" v-for="(item, index) in descuentosContrato"
                                :item="item" :id-contrato="registro.id" ref="compCotizacionDescuentos" />
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-primary"
                                @click="GuardarDescuentosCotizaciones()">Guardar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!--  Small modal example -->
            <div id="modal_filtro_exportar" class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog"
                aria-labelledby="mySmallModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-sm">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="mySmallModalLabel">Filtro</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            </button>
                        </div>
                        <div class="modal-body">

                        </div>
                        <div class="modal-footer">
                            <a href="javascript:void(0);" class="btn btn-link link-success fw-medium shadow-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Cerrar</a>
                            <button type="button" class="btn btn-primary ">Save changes</button>
                        </div>
                    </div><!-- /.modal-content -->
                </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->

            <div class="modal fade" id="ModalParticipantes" tabindex="-1" aria-labelledby="exampleModalgridLabel">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalgridLabel">Participantes</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="vstack gap-3">
                                <div class="d-flex align-items-center" v-for="(item, index) in miembros">
                                    <div class="avatar-xs flex-shrink-0 me-3">
                                        <div
                                            :class="item.estado == '1' ?
                                                'avatar-title bg-soft-danger text-danger rounded-circle shadow' :
                                                'avatar-title bg-soft-dark text-light rounded-circle shadow'">
                                            @{{ ObtenerPrimeraLetra(item.responsable) }}
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="fs-13 mb-0"><a href="#"
                                                :class="item.estado == '1' ? 'text-body d-block' :
                                                    'text-body d-block text-muted'">@{{ item.responsable }}</a>
                                        </h5>
                                        <span
                                            :class="item.estado == '1' ? 'badge bg-success-subtle text-success' :
                                                'badge bg-success-subtle text-success text-muted'"
                                            v-text="item.role_description">----- ROL USER ----</span>
                                    </div>
                                    <div class="flex-shrink-0 me-3"
                                        v-if="Tipouser == 'admin' || Tipouser == 'asistentecomercial'">
                                        <a title="Eliminar" class="link-danger"
                                            style="margin-inline: 5px; cursor: pointer; font-size: 5px;"
                                            v-show="item.estado == '1'"
                                            @click="EliminarMiembroContrato(item.miembro_id)"><i
                                                class="ri-delete-bin-6-line align-middle fs-16"></i></a>
                                    </div>

                                </div>

                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-default" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="ModalArchivo" tabindex="-1" aria-labelledby="exampleModalgridLabel">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalgridLabel">Adjunto</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row ">
                                    <div class="col-md-12">
                                        <div>
                                            <label for="txt_nombre_documento" class="form-label">Nombre</label>
                                            <input type="text" class="form-control" id="txt_nombre_documento"
                                                placeholder="Ingrese Nombre">
                                        </div>
                                    </div><!--end col-->
                                    <div class="col-md-12">
                                        <div class="form-check form-switch form-switch-success mb-3">
                                            <label class="form-check-label" for="SwitchCheck3">¿Con fecha
                                                vigencia?</label>
                                            <input class="form-check-input" type="checkbox" role="switch"
                                                id="SwitchCheck3" checked="" v-model="registroAdjunto.confecha">
                                        </div>
                                        <div v-if="registroAdjunto.confecha==true">
                                            <label for="txt_fecha_documento" class="form-label">Fecha Vigencia</label>
                                            <input type="date" name="" id="txt_fecha_documento"
                                                class="form-control">
                                        </div>
                                    </div><!--end col-->
                                    <div class="col-md-12">
                                        <div>
                                            <label for="txt_nombre_obra" class="form-label">Archivo</label>
                                            <input type="file" id="file_imagen" name="file_imagen"
                                                class="dropify form-control" />
                                        </div>
                                    </div><!--end col-->
                                </div><!--end row-->
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-sm btn-success" @click="GuardarArchivoContrato()"
                                v-if="botonMostrarAdjunto=='Nuevo'">
                                <i class="fas fa-save"></i>&nbsp;Guardar
                            </button>
                            <button class="btn btn-sm btn-success" @click="ActualizarArchivoContrato()"
                                v-if="botonMostrarAdjunto=='Mostrar'">
                                <i class="fas fa-save"></i>&nbsp;Actualizar
                            </button>
                            <button type="button" class="btn btn-sm btn-default" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="ModalAprobacionCliente" tabindex="-1" data-bs-backdrop="static"
                data-bs-keyboard="false" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-fullscreen-sm-down">
                    <div class="modal-content">
                        <div class="modal-header" style="background-color: transparent !important">
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body" style="padding: 0px !important; padding-inline: 20px !important;">
                            <div class="flex-grow-1 mt-4">
                                <h4 class="fs-18 lh-base mb-0">Solicita aprobación<br> del <span
                                        class="text-success">Cliente</span> </h4>
                                <p class="mb-0 mt-3 mb-3 pt-1 text-muted">Se requiere aprobación para continuar con los
                                    cambios. Por favor, elija un método de notificación.</p>
                                {{-- <div class="d-flex gap-3 mt-4 mb-3">
                                <a href="#!" class="btn btn-primary">Discover Now </a>
                                <a href="#!" class="btn btn-success">Create Your Own</a>
                            </div> --}}
                            </div>

                            <div class="row mt-4 mb-3">
                                <div class="col-6">
                                    <div class="form-check card-radio" @click="CambiarEstadoBtnAprobacion('mail')">
                                        <div class="form-check-label"
                                            :class="{ 'border border-primary': estadoBtnAprobacionCorreo }"
                                            for="paymentMethod02" style="padding: 10px !important">
                                            <span class="fs-16 text-muted me-2"><i
                                                    class="bx bx-mail-send fs-20 align-bottom"
                                                    :class="{ 'text-primary': estadoBtnAprobacionCorreo }"></i></span>
                                            <span class="fs-14 text-wrap">Correo Electronico</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="form-check card-radio" @click="CambiarEstadoBtnAprobacion('whatsapp')">
                                        <div class="form-check-label" for="paymentMethod02"
                                            style="padding: 10px !important; cursor: not-allowed;">
                                            <span class="fs-16 text-muted me-2"><i
                                                    class="bx bxl-whatsapp fs-20 align-bottom"></i></span>
                                            <span class="fs-14 text-wrap text-muted">WhatsApp</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3" v-show="estadoBtnAprobacionCorreo">
                                <div>
                                    <label for="iconInput" class="form-label">Confirmar correo electronico</label>
                                    <div class="form-icon">
                                        <input type="email" class="form-control form-control-icon"
                                            v-model="registroAprobacionCliente.correoCliente">
                                        <i class="ri-mail-unread-line"></i>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-sm btn-soft-success" v-show="estadoBtnAprobacionCorreo"
                                @click="EnviarNotificacionCliente()">&nbsp;Enviar &nbsp;<i
                                    class=" ri-send-plane-2-line align-middle"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="ModalCambioColor" tabindex="-1" data-bs-backdrop="static"
                data-bs-keyboard="false" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header bg-soft-info">
                            <h5 class="modal-title" id="exampleModalgridLabel">Cambio color</h5>
                            {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
                        </div>
                        <div class="modal-body" style="padding: 0px !important; padding-inline: 20px !important;">
                            <p class="mb-0 mt-3 mb-3 pt-1 text-muted col-8">Se requiere hacer ajuste de color a la
                                cotización adjunta al contrato. Por favor, elija un método de cambio.</p>
                            <div class="row mt-4 mb-3">
                                <div class="col-6">
                                    <div class="form-check card-radio" @click="CambiarEstadoBtnCambioColor('total')">
                                        <div class="form-check-label"
                                            :class="{ 'border border-primary': estadoBtnCambioColorTotal }"
                                            for="paymentMethod02" style="padding: 10px !important">
                                            <span class="fs-16 text-muted me-2"><i
                                                    class="bx bx-check-square fs-20 align-bottom"
                                                    :class="{ 'text-primary': estadoBtnCambioColorTotal }"></i></span>
                                            <span class="fs-14 text-wrap">Total</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="form-check card-radio" @click="CambiarEstadoBtnCambioColor('parcial')">
                                        <div class="form-check-label"
                                            :class="{ 'border border-primary': estadoBtnCambioColorParcial }"
                                            for="paymentMethod02" style="padding: 10px !important">
                                            <span class="fs-16 text-muted me-2"><i
                                                    class="bx bx-rectangle fs-20 align-bottom"
                                                    :class="{ 'text-primary': estadoBtnCambioColorParcial }"></i></span>
                                            <span class="fs-14 text-wrap">Parcial</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3" v-show="estadoBtnCambioColorTotal || estadoBtnCambioColorParcial">
                                <div>
                                    <label for="iconInput" class="form-label">Nuevo Color</label>
                                    <div class="form-icon">
                                        <input type="text" class="form-control form-control-icon text-uppercase"
                                            v-model="registroColor.colorNuevo">
                                        <i class=" bx bxs-color-fill"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3" v-show="estadoBtnCambioColorParcial">
                                <label for="iconInput" class="form-label mt-3">Items Cotización</label>
                                <!-- v-bind:key = "post.id" -->
                                <comp-items-contrato-seleccionar v-for="post in productos" v-bind:item=post
                                    v-bind:idui="post.id" ref = "compItemContratoSeleccionar">
                                </comp-items-contrato-seleccionar>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-sm btn-soft-dark" data-bs-dismiss="modal"
                                aria-label="Close">&nbsp;Cancelar&nbsp;</button>
                            <button class="btn btn-sm btn-success" @click="GuardarCambioColor()">&nbsp;Guardar &nbsp;<i
                                    class=" fas fa-save align-middle"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="ModalCambioFormatoCotizacion" tabindex="-1" data-bs-backdrop="static"
                data-bs-keyboard="false" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header bg-soft-info">
                            <h5 class="modal-title" id="exampleModalgridLabel">Cambio Formato Cotización</h5>
                            {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
                        </div>
                        <div class="modal-body" style="padding: 0px !important; padding-inline: 20px !important;">
                            <p class="mb-0 mt-3 mb-3 pt-1 text-muted col-8">Se requiere hacer ajuste al formato de la
                                cotización
                                adjunta al contrato. Por favor, elija un método de cambio.</p>
                            <div class="row mt-4 mb-3">
                                <div class="col-6">
                                    <div class="form-check card-radio"
                                        @click="CambiarEstadoBtnCambioFormatoCotizacion('total')">
                                        <div class="form-check-label"
                                            :class="{ 'border border-primary': estadoBtnCambioFormatoCotizacionTotal }"
                                            for="paymentMethod02" style="padding: 10px !important">
                                            <span class="fs-16 text-muted me-2"><i
                                                    class="bx bx-check-square fs-20 align-bottom"
                                                    :class="{ 'text-primary': estadoBtnCambioFormatoCotizacionTotal }"></i></span>
                                            <span class="fs-14 text-wrap">Total</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="form-check card-radio"
                                        @click="CambiarEstadoBtnCambioFormatoCotizacion('parcial')">
                                        <div class="form-check-label"
                                            :class="{ 'border border-primary': estadoBtnCambioFormatoCotizacionParcial }"
                                            for="paymentMethod02" style="padding: 10px !important">
                                            <span class="fs-16 text-muted me-2"><i
                                                    class="bx bx-rectangle fs-20 align-bottom"
                                                    :class="{ 'text-primary': estadoBtnCambioFormatoCotizacionParcial }"></i></span>
                                            <span class="fs-14 text-wrap">Parcial</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3"
                                v-show="estadoBtnCambioFormatoCotizacionTotal || estadoBtnCambioFormatoCotizacionParcial">
                                <div>
                                    <label for="iconInput" class="form-label">Nuevo Formato</label>
                                    <div class="form-icon">
                                        <select id="sel_formato_cotizacion_nueva_cotizacion"
                                            class="select2Formato form-control custom-select">
                                            <option value="0">Seleccione...</option>
                                            <option value="1">FP-PRO</option>
                                            <option value="2">ARKETIPO</option>
                                            <option value="3">APU</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3" v-show="estadoBtnCambioFormatoCotizacionParcial">
                                <label for="iconInput" class="form-label mt-3">Items Cotización</label>
                                <!-- v-bind:key = "post.id" -->
                                <comp-items-contrato-seleccionar-formato v-for="post in productos" v-bind:item=post
                                    v-bind:idui="post.id" ref = "compItemContratoSeleccionarFormato">
                                </comp-items-contrato-seleccionar-formato>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-sm btn-soft-dark" data-bs-dismiss="modal"
                                aria-label="Close">&nbsp;Cancelar&nbsp;</button>
                            <button class="btn btn-sm btn-success" @click="GuardarCambioFormatoCotizacion()">&nbsp;Guardar
                                &nbsp;
                                <i class=" fas fa-save align-middle"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row" id="barraSuperior"
                style="display: none; z-index: 1000; position: fixed; width: 100%; margin-bottom: 60px !important;">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center">
                        <div class="row" style="width: 95%;">
                            <div class="col-md-4" style="float: left">
                                <button class="btn btn-sm mt-1" id="txt_btn_volver_contrato" @click="volverMain()">
                                    <i class=" bx bx-chevron-left" style="font-size: 20px; padding: 0%;"></i>
                                </button>
                            </div>
                            <div class="col-md-4" style="float: left;text-align: center;">
                                <h4 class="mb-sm-0" v-if="botonMostrar=='Nuevo'" style="position: relative;top: 0.5em;">
                                    Crear Contrato</h4>
                                <h4 class="mb-sm-0" v-if="botonMostrar=='Mostrar'"
                                    style="position: relative;top: 0.5em;">Contrato</h4>
                            </div>
                            <div class="col-md-4" style="float: left;text-align: right;">
                                <button class="btn btn-sm btn-danger" @click="CancelarContrato()"
                                    v-show="botonMostrar=='Nuevo'">
                                    <i class="fas fa-ban"></i>&nbsp;Cancelar</button>
                                <button class="btn btn-sm btn-success" @click="Guardar()" v-if="botonMostrar=='Nuevo'">
                                    <i class="fas fa-save"></i>&nbsp;Guardar
                                </button>
                                <button class="btn btn-sm btn-success" @click="Actualizar()"
                                    v-else-if="botonMostrar=='Mostrar'">
                                    <i class="fas fa-save"></i>&nbsp;Actualizar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row" id="div_nuevo" style="display: none; padding-top: 60px;">
                <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                    <div class="card ">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h5 class="card-title mb-0 flex-grow-1">Información General </h5>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="">
                                <div class="row">
                                    <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 mb-3">
                                        <input type="text" id="sel_tercero" hidden>
                                        <span data-bs-toggle="modal" data-bs-target="#ModalTercero"
                                            @click="NuevoCliente()" class="float-end text-decoration-underline">
                                            <button type="button"
                                                class="btn btn-sm btn-ghost-success waves-effect waves-light">
                                                <i class="fas fa-plus"></i> Nuevo
                                            </button>
                                        </span>
                                        <label class="form-label" for="">Cliente</label>
                                        <div class="input-group">
                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                                                <div class="autoComplete_wrapper " style="width: 100% !important;">
                                                    <input id="autoComplete" type="text" tabindex="1"
                                                        style="width: 100% !important;" autocomplete="off">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6  mb-3">
                                        <span @click="NuevoObra()" class="float-end text-decoration-underline">
                                            <button type="button"
                                                class="btn btn-sm btn-ghost-success waves-effect waves-light">
                                                <i class="fas fa-plus"></i>
                                                Nuevo
                                            </button></span>
                                        <label class="form-label" for="">Proyecto</label>
                                        <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                            <select id="sel_registro_idObra"
                                                class="select2 form-control custom-select accion"
                                                style="width:100%; height:36px !important;">
                                                <option value="0">Seleccione...</option>
                                                <option v-for="option in obras" :value="option.id">
                                                    @{{ option.nombre.toUpperCase() }}
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col mb-3">
                                        <label class="form-label" for="">Municipio</label>
                                        <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                            <select id="sel_registro_idMunicipio"
                                                class="select2 form-control custom-select"
                                                style="width:100%; height:36px !important;" disabled>
                                                <option value="0" selected>Seleccione...</option>
                                                <option v-for="option in municipios" :value="option.id_municipio">
                                                    @{{ option.municipio + ' - ' + option.departamento }}
                                                </option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col mb-3">
                                        <label class="form-label" for="">País</label>
                                        <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                            <select id="sel_registro_id_pais" class="select2 form-control custom-select"
                                                style="width:100%; height:36px !important;" disabled>
                                                <option value="0" selected>Seleccione...</option>
                                                <option v-for="option in paises" :value="option.id">
                                                    @{{ option.descripcion }}
                                                </option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col  mb-3" id="sel_asesores">
                                        <label class="form-label" for="">Asesor</label>
                                        <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                            <select id="sel_asesor" class="select2 form-control custom-select accion"
                                                style="width:100%; height:36px !important;" disabled>
                                                <option value="0" selected>Seleccione...</option>
                                                <option v-for="option in asesores" :value="option.id">
                                                    @{{ option.name.toUpperCase() }}
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col mb-3">
                                        <label class="form-label" for="sel_linea">Línea</label>
                                        <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                            <select id="sel_linea" class="select2 form-control custom-select accion"
                                                style="width:100%; height:36px !important;" disabled>
                                                <option value="0" selected>Seleccione...</option>
                                                <option v-for="option in lineas" :value="option.id">
                                                    @{{ option.descripcion.toUpperCase() }}
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                {{-- v-if="Tipouser=='admin'" --}}
                                <div class="row pt-3 border-top border-top-dashed mb-3">
                                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 d-flex mb-3">
                                        <div class="mr-3" style="margin-right: 20px;">
                                            <label class="form-check-label mb-1" for="check-postventa">Post-venta</label>
                                            <div class="form-check form-switch form-switch-lg" dir="ltr">
                                                <input type="checkbox" class="form-check-input" id="check-postventa"
                                                    v-model="registro.postVenta" checked="">
                                            </div>
                                        </div>
                                        {{-- <div class="pl-3">
                                        <label class="form-check-label mb-1" for="check-tributario">Beneficios Tributarios</label>
                                        <div class="form-check form-switch form-switch-lg" dir="ltr">
                                            <input type="checkbox" class="form-check-input" id="check-tributario" v-model="registro.beneficios_tributarios" checked="">
                                        </div>
                                    </div> --}}
                                    </div>
                                    {{-- <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4" v-show="registro.beneficios_tributarios==true" >
                                    <div >
                                        <label class="form-label">Tipo</label>
                                        <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                            <select id="sel_tipo_beneficio" class="select2 form-control custom-select accion"
                                                style="width:100%; height:36px !important;" v-model="registro.tipo_beneficio" @change="handleChangeTipo"> 
                                                <option value="0" selected>Seleccione...</option>
                                                <option value="1">SUMINISTROS</option>
                                                <option value="2">INSTALACIÓN</option> 
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4" v-show="registro.beneficios_tributarios==true">
                                    <div >
                                        <label class="form-label" for="">Porcentaje</label>
                                        <div class="input-group">
                                            <input id="txt_porc_beneficio" v-model="registro.porc_beneficio" type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default" disabled>
                                            <span class="input-group-text" id="inputGroup-sizing-default">%</span>
                                        </div>
                                    </div>
                                </div> --}}

                                </div>

                                <div class="row pt-3 border-top border-top-dashed">
                                    <div class="col-sm-12 col-md-12 col-lg-12 mb-3">
                                        <label class="form-label" for="">Descripción</label>
                                        <textarea name="" id="" cols="30" rows="2" class="form-control accion"
                                            id="txt_descripcion" v-model="registro.descripcion" placeholder="Ingrese descripción">
                                    </textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Productos create --}}
                    <div class="card text-muted" id="card_productos_contrato">

                        <div class="card-header align-items-center d-flex">
                            {{-- v-if="Tipouser=='admin'" --}}
                            <h4 class="card-title mb-0 flex-grow-1">Productos <span class="text-muted fs-6 fw-normal"
                                    v-text="'('+productos.length+' ítems)'"></span></h4>
                            <button class="btn btn-sm btn-soft-success" type="button" @click="AbrirModalLines()"
                                style="margin-right: 5px;">
                                <i class="fas fa-plus fs-16"></i></a>&nbsp;Agregar Detalle
                            </button>
                            <button class="btn btn-sm btn-soft-info" type="button" data-bs-toggle="offcanvas"
                                data-bs-target="#offcanvasRight" aria-controls="offcanvasRight"
                                @click="mostrarTotalesContrato()">
                                <i class="bx bx-dollar align-middle fs-16"></i></a>&nbsp;Ver Total
                            </button>
                        </div>
                        <div class="card-body text-center" v-if="cargandoListaProductos == 0">
                            <img src="{{ URL::asset('storage/imagenes/subir.gif') }}" alt="" height="70">
                            <h6 class="mt-2">Cargando Cotización</h6>
                        </div>
                        <div class="card-body text-center" v-if="cargandoListaProductos == 1">
                            <img src="{{ URL::asset('storage/imagenes/icon_verificado.gif') }}" alt=""
                                height="70">
                            <h6 class="mt-2">Cotización Cargada con éxito</h6>
                        </div>
                        <div class="card-body text-center" v-if="cargandoListaProductos == 2">
                            <img src="{{ URL::asset('storage/imagenes/icon_advertencia.gif') }}" alt=""
                                height="70">
                            <h6 class="mt-2">Error al cargar la cotización</h6>
                        </div>
                        <div class="card-body text-center" v-if="cargandoListaProductos == 4">
                            <lord-icon src="https://cdn.lordicon.com/dpinvufc.json" trigger="loop"
                                colors="primary:#121331,secondary:#08a88a" style="width:80px;height:80px">
                            </lord-icon>
                            <h6 class="pb-2">Cargando Productos</h6>
                        </div>

                        <span id="contendorAlertasCotizacion">

                        </span>

                        <div class="row" style="padding: 1em;">
                            <div class="col-md-3">

                                <label class="form-label" for="">Formato de Cotización:</label>

                                <select class="form-control  select2 accion" id="sel_formato_cotizacion">
                                    <option value="0">Seleccione...</option>
                                    <option value="1">FP-PRO</option>
                                    <option value="2">Arketipo</option>
                                    <option value="3">APU</option>
                                </select>

                            </div>
                            <div class="col-md-9">
                                <div v-show=" seleccionFormatoCotizacion==3">
                                    <p class="text-muted mb-2">
                                        Adjunte el excel de la cotización APU
                                    </p>
                                    <div class="input-group mb-4">
                                        <input type="file" id="file_apu" class="form-control"
                                            aria-describedby="inputGroupFileAddon023" aria-label="Upload"
                                            accept=".xlsx, .xls, .xlsm">
                                        <button class="btn btn-outline-success shadow-none"
                                            @click="ImportarProductosApu()" id="inputGroupFileAddon023">Subir APU</button>
                                    </div>
                                </div>
                                <div v-show="seleccionFormatoCotizacion!=3">
                                    <p class="text-muted mb-2">
                                        Adjunte el excel de la cotización
                                    </p>
                                    <div class="input-group mb-4">
                                        <input type="file" class="form-control" id="file_imagen_importacion_creacion"
                                            aria-describedby="inputGroupFileAddon04" aria-label="Upload"
                                            accept=".xlsx, .xls, .xlsm">
                                        <button class="btn btn-outline-success shadow-none" type="button"
                                            id="inputGroupFileAddon04"
                                            @click="GuardarArchivoImportacionCreacion()">Subir</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Fin productos create --}}
                    <div class="card" style="display: none">
                        <div class="card-header align-items-center d-flex">
                            <h4 class="card-title mb-0 flex-grow-1">Post Venta</h4>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">
                                    <div class="d-flex">
                                        <input type="text" class="form-control"> <input type="text"
                                            class="form-control"> <input type="text" class="form-control">
                                    </div>
                                </li>
                                <li class="list-group-item">Send over all the documentation.</li>
                                <li class="list-group-item">Meeting with daron to review the intake form</li>
                                <li class="list-group-item">Check uikings theme and give customer support</li>
                                <li class="list-group-item">Start making a presentation</li>
                            </ul>
                        </div>
                    </div>

                    <div class="card team-box" v-for="item in productos">

                        <div class="card-body px-4" v-if="registro.postVenta == 1 || !item.formato_cotizacion">
                            <div class="row align-items-center team-row">
                                <div class="row">
                                    <div class="col-7">
                                        <strong>Descripción</strong>
                                        <span v-text="item.campo4">DESCRIPCIÓN POSTVENTA</span>
                                    </div>
                                    <div class="col-2">
                                        <strong>Cantidad</strong>
                                        <span v-text="item.campo14">CANTIDAD</span>
                                    </div>
                                    <div class="col-3">
                                        <strong>Precio Total.</strong>
                                        <span v-text="item.campo20"></span>
                                    </div>
                                </div>
                                <div class="row mt-2" style="margin: 0px; padding: 0px;">
                                    <a class="link-danger" @click="EliminarProductoContrato(item.id)" href="#!"
                                        style="margin-inline: 5px"
                                        v-if="Tipouser=='admin' || Tipouser == 'asesor' || Tipouser == 'contratacion' || Tipouser == 'asistentecomercial'"><i
                                            class="ri-delete-bin-6-line align-middle "></i>&nbsp;<span>Eliminar</span></a>
                                </div>
                            </div>
                        </div>

                        <div class="card-body px-4" v-if="(item.formato_cotizacion == 1 || item.formato_cotizacion == 3)">
                            <div class="row align-items-center team-row">
                                <div class="row">
                                    <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                                        <strong v-text="item.campo1">Item</strong>
                                        <span v-text="item.campo2">1</span>
                                    </div>
                                    <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                                        <strong v-text="item.campo3">Serie</strong>
                                        <span v-text="item.campo4">FACHADA FLOTADA SISTEMA CW50</span>
                                    </div>
                                </div>
                                <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                    <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                                        <strong v-text="item.campo5">Tipo</strong>
                                        <span v-html="generarBadges(item.campo6)">FF-1:FF-2</span>
                                    </div>
                                    <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                                        <strong v-if="item.campo7=='Ubicacion'">Ubicación</strong>
                                        <strong v-else v-text="item.campo7">Ubicación</strong>
                                        <span v-text="item.campo8">Piso 3 a piso 3 parcial</span>
                                    </div>
                                </div>
                                <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                    <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                        <strong v-text="item.campo9">Largo</strong>
                                        <span v-text="formatear_numeros(item.campo10)">4.320 </span>&nbsp;<span></span>
                                    </div>
                                    <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                        <strong v-text="item.campo11">Alto</strong>
                                        <span v-text="formatear_numeros(item.campo12)">23.310</span>
                                    </div>
                                    <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                        <strong v-text="item.campo13">Cantidad</strong>
                                        <span v-text="item.campo14">1</span>
                                    </div>
                                    <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                        <strong v-text="item.campo15">Area</strong>
                                        <span v-text="item.campo16">100,70</span>
                                    </div>
                                </div>

                                <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                    <div class="col-3">
                                        <strong v-text="item.campo17">Precio Unitario</strong>
                                    </div>
                                    <div class="col-9">
                                        <span>$ <span v-text="formatear_numeros(item.campo18)"> 99.745.478</span> </span>
                                    </div>
                                    <div class="col-3">
                                        <strong v-text="item.campo19">Precio total</strong>
                                    </div>
                                    <div class="col-3">
                                        <span>$ <span v-text="formatear_numeros(item.campo20)"> 99.745.478</span></span>
                                    </div>
                                    <div class="col-3">
                                        <strong v-text="item.campo21">Precio $/m2</strong>
                                    </div>
                                    <div class="col-3">
                                        <span>$ <span v-text="formatear_numeros(item.campo22)">990.529</span> </span>
                                    </div>
                                </div>
                                <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                    <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                        <strong v-text="item.campo23">Vidrio</strong>
                                    </div>
                                    <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                                        <span v-text="item.campo24">LAMINADO CRUDO 4MM INC + PVB 0.38 INC + 4MM INC,
                                            LAMINADO CRUDO INCOLORO 4MM + PVB TRASLUCENT WHITE
                                            0.38 + INCOLORO 4MM BPM</span>
                                    </div>
                                </div>
                                <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                    <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                        <strong v-if="item.campo25=='Descripcion'">Descripción</strong>
                                        <strong v-else v-text="item.campo25">Descripción</strong>
                                    </div>
                                    <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                                        <span v-text="item.campo26">[4270X52112] FACHADA FLOTADA SERIE CW50 CON (176)
                                            FIJOS Y (36) CORREDERAS TOSCANA DISEÑO (XO) CON
                                            ENGANCHE SENCILLO CINTA X UNA CARA Y ASEO</span>
                                    </div>
                                </div>
                                <div class="row pb-2 mb-2">
                                    <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                        <strong v-text="item.campo27"></strong>
                                    </div>
                                    <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                                        <span v-text="item.campo28"></span>
                                    </div>
                                </div>
                                <div class="row pb-2 mb-2" v-show="item.linea_7 != null">
                                    <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                        <strong></strong>
                                    </div>
                                    <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                                        <span v-html="item.linea_7"></span>
                                    </div>
                                </div>
                                <div class="row pb-2 mb-2" v-if="item.linea_8">
                                    <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                        <strong>Color</strong>
                                    </div>
                                    <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                                        <span v-text="item.linea_8"></span>
                                    </div>
                                </div>
                                <div class="row" style="margin: 0px; padding: 0px;">
                                    <a class="link-danger" @click="EliminarProductoContrato(item.id)" href="#!"
                                        style="margin-inline: 5px"
                                        v-if="Tipouser=='admin' || Tipouser == 'asesor' || Tipouser == 'contratacion' || Tipouser == 'asistentecomercial'"><i
                                            class="ri-delete-bin-6-line align-middle "></i>&nbsp;<span>Eliminar</span></a>
                                </div>
                            </div>
                        </div>

                        <div class="card-body px-4" v-if="(item.formato_cotizacion == 2)">
                            <div class="row align-items-center team-row">
                                <div class="row">
                                    <div class="col-1">
                                        <strong>Item</strong>
                                        <span v-text="item.campo2">1</span>
                                    </div>
                                    <div class="col-2">
                                        <strong>Código</strong>
                                        <span v-text="item.campo6">CODIGO ARKETIPO</span>
                                    </div>
                                    <div class="col-2">
                                        <strong>Cantidad</strong>
                                        <span v-text="formatear_numeros(item.campo14)">CANTIDAD</span>
                                    </div>
                                    <div class="col-3">
                                        <strong>Precio Unit.</strong>
                                        <span v-text="formatear_numeros(item.campo18)">PRECIO UNITARIO</span>
                                    </div>
                                    <div class="col-3">
                                        <strong>Precio Total.</strong>
                                        <span v-text="formatear_numeros(item.campo20)"></span>
                                    </div>
                                    <div class="col-1">
                                        <a class="link-danger" @click="EliminarProductoContrato(item.id)" href="#!"
                                            style="margin-inline: 5px" v-if="Tipouser=='admin' || Tipouser == 'asesor'">
                                            <i class="ri-delete-bin-6-line align-middle"></i>&nbsp;<span></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="col-xs-3 col-sm-3	col-md-3 col-lg-3">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h5 class="card-title mb-0 flex-grow-1 mb-1 mt-1">Contrato</h5>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="mb-2">
                                <span class="text-muted">Agregar el contrato</span>
                            </div>
                            <div class="dropzoneAdjuntoContratoLegal border-dashed"
                                style="border-color:rgb(236, 236, 236) !important;text-align: center;">
                                <div class="fallback">
                                    <input name="file" type="file" multiple="multiple">
                                </div>
                                <div class="dz-message needsclick">
                                    <div class="mb-3">
                                        <i class="display-4 text-muted ri-upload-cloud-2-fill"
                                            style="color: rgb(223, 223, 223)!important;"></i>
                                    </div>
                                    <h5 class="text-muted" style="font-size: 15px;">Arrastre y suelte un archivo aquí o
                                        haga clic</h5>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="vstack gap-2  mt-3">
                                <div class="border rounded border-dashed p-2" v-for="role in listarContratoLegal">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar-sm">
                                                <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                    <i class="ri-file-pdf-fill" v-if="role.extension === 'pdf'"
                                                        style="color: red;"></i>
                                                    <i class="ri-video-line" v-else-if="role.extension === 'mp4'"
                                                        style="color: yellow;"></i>
                                                    <i class="ri-file-excel-fill"
                                                        v-else-if="role.extension === 'xlxs' || role.extension === 'xls' || role.extension === 'xlsm'"
                                                        style="color: green;"></i>
                                                    <i class="ri-folder-fill" v-else-if="role.extension === 'docx'"
                                                        style="color: blue;"></i>
                                                    <i class="ri-image-2-fill"
                                                        v-else-if="role.extension === 'png' || role.extension === 'jpg'"
                                                        style="color: blue;"></i>
                                                    <i class="ri-folder-zip-line" v-else-if="role.extension === 'zip'"
                                                        style="color: blue;"></i>
                                                    <i class="ri-file-ppt-fill"
                                                        v-else-if="role.extension === 'ppt' || role.extension === 'pptx'"
                                                        style="color: orange;"></i>
                                                    <i class="ri-file-word-fill" v-else-if="role.extension === 'doc'"
                                                        style="color: blue;"></i>
                                                    <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlsx'"
                                                        style="color: green;"></i>
                                                    <i class="ri-file-text-fill" v-else-if="role.extension === 'txt'"></i>
                                                    <i class="ri-file-download-line"
                                                        v-else-if="role.extension === 'dwg'"></i>
                                                    <i class="ri-mail-send-line" v-else-if="role.extension === 'msg'"></i>
                                                    <i class="ri-file-unknown-fill" v-else></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <h5 class="fs-13 mb-1"><a href="javascript:void(0)"
                                                    class="text-body text-truncate d-block"
                                                    :title="role.nombre">@{{ role.nombre }}</a></h5>
                                            <div><span v-if="role.tamanomb!=null"> @{{ role.tamanomb }}MB </span> <span
                                                    v-else>1MB</span></div>
                                        </div>
                                        <div class="flex-shrink-0 ms-2">
                                            <div class="d-flex gap-1">
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-icon text-muted  fs-18 dropdown"
                                                        type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class=" ri-more-2-line"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <a style="cursor: pointer" class="dropdown-item"
                                                                :href='role.url' target="_blank"
                                                                rel="noopener noreferrer">
                                                                <i
                                                                    class="ri-window-fill align-bottom me-2 text-muted"></i>Descargar
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a style="cursor: pointer" class="dropdown-item"
                                                                @click="MostrarArchivoContrato(role.url,role.extension)">
                                                                <i class="ri-eye-fill align-bottom me-2 text-muted"></i>Ver
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a style="cursor: pointer" class="dropdown-item"
                                                                @click="EliminarAdjuntoContrato(role.id)">
                                                                <i
                                                                    class="ri-delete-bin-fill align-bottom me-2 text-muted"></i>Eliminar
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h5 class="card-title mb-0 flex-grow-1 mb-1 mt-1">Adjuntos Contrato</h5>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="mb-2">
                                <span class="text-muted">Agregar adjuntos del contrato</span>
                            </div>
                            <div class="dropzoneAdjunto border-dashed"
                                style="border-color:rgb(236, 236, 236) !important;text-align: center;">
                                <div class="fallback">
                                    <input name="file" type="file" multiple="multiple">
                                </div>
                                <div class="dz-message needsclick">
                                    <div class="mb-3">
                                        <i class="display-4 text-muted ri-upload-cloud-2-fill"
                                            style="color: rgb(223, 223, 223)!important;"></i>
                                    </div>
                                    <h5 class="text-muted" style="font-size: 15px;">Arrastre y suelte un archivo aquí o
                                        haga clic</h5>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="vstack gap-2  mt-3">
                                <div class="border rounded border-dashed p-2" v-for="role in adjuntosContrato"
                                    v-show="role.tipo_documento!=4">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar-sm">
                                                <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                    <i class="ri-file-pdf-fill" v-if="role.extension === 'pdf'"
                                                        style="color: red;"></i>
                                                    <i class="ri-video-line" v-else-if="role.extension === 'mp4'"
                                                        style="color: yellow;"></i>
                                                    <i class="ri-file-excel-fill"
                                                        v-else-if="role.extension === 'xlxs' || role.extension === 'xls' || role.extension === 'xlsm' "
                                                        style="color: green;"></i>
                                                    <i class="ri-folder-fill" v-else-if="role.extension === 'docx'"
                                                        style="color: blue;"></i>
                                                    <i class="ri-image-2-fill"
                                                        v-else-if="role.extension === 'png' || role.extension === 'jpg'"
                                                        style="color: blue;"></i>
                                                    <i class="ri-folder-zip-line" v-else-if="role.extension === 'zip'"
                                                        style="color: blue;"></i>
                                                    <i class="ri-file-ppt-fill"
                                                        v-else-if="role.extension === 'ppt' || role.extension === 'pptx'"
                                                        style="color: orange;"></i>
                                                    <i class="ri-file-word-fill" v-else-if="role.extension === 'doc'"
                                                        style="color: blue;"></i>
                                                    <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlsx'"
                                                        style="color: green;"></i>
                                                    <i class="ri-file-text-fill" v-else-if="role.extension === 'txt'"></i>
                                                    <i class="ri-file-download-line"
                                                        v-else-if="role.extension === 'dwg'"></i>
                                                    <i class="ri-mail-send-line" v-else-if="role.extension === 'msg'"></i>
                                                    <i class="ri-file-unknown-fill" v-else></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <h5 class="fs-13 mb-1"><a href="javascript:void(0)"
                                                    class="text-body text-truncate d-block"
                                                    :title="role.nombre">@{{ role.nombre }}</a></h5>
                                            <div><span v-if="role.tamanomb!=null"> @{{ role.tamanomb }}MB </span> <span
                                                    v-else>1MB</span></div>
                                        </div>
                                        <div class="flex-shrink-0 ms-2">
                                            <div class="d-flex gap-1">
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-icon text-muted  fs-18 dropdown"
                                                        type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class=" ri-more-2-line"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <a style="cursor: pointer" class="dropdown-item"
                                                                :href='role.url' target="_blank"
                                                                rel="noopener noreferrer">
                                                                <i
                                                                    class="ri-window-fill align-bottom me-2 text-muted"></i>Descargar
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a style="cursor: pointer" class="dropdown-item"
                                                                @click="MostrarArchivoContrato(role.url,role.extension)">
                                                                <i class="ri-eye-fill align-bottom me-2 text-muted"></i>Ver
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a style="cursor: pointer" class="dropdown-item"
                                                                @click="EliminarAdjuntoContrato(role.id)">
                                                                <i
                                                                    class="ri-delete-bin-fill align-bottom me-2 text-muted"></i>Eliminar
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card" v-show="registro.idCliente!='' && registro.idCliente!=null">
                        <div class="card-header" v-show="registro.idCliente!='' && registro.idCliente!=null">
                            <div class="d-flex align-items-center">
                                <h5 class="card-title mb-0 flex-grow-1 mb-1 mt-1">Adjuntos Cliente</h5>
                            </div>
                        </div>
                        <div class="card-body" v-show="registro.idCliente!='' && registro.idCliente!=null">
                            <div class="mb-2">
                                <span class="text-muted">Agregar adjuntos del Cliente</span>
                                <small class="text-muted d-block">Los archivos se guardarán cuando presione
                                    @{{ botonMostrar=='Nuevo' ? 'Guardar' : 'Actualizar' }}.</small>
                            </div>
                            <div class="dropzoneAdjuntoCliente border-dashed"
                                style="border-color:rgb(236, 236, 236) !important;text-align: center;">
                                <div class="fallback">
                                    <input name="file" type="file" multiple="multiple">
                                </div>
                                <div class="dz-message needsclick">
                                    <div class="mb-3">
                                        <i class="display-4 text-muted ri-upload-cloud-2-fill"
                                            style="color: rgb(223, 223, 223)!important;"></i>
                                    </div>
                                    <h5 class="text-muted" style="font-size: 15px;">Arrastre y suelte un archivo aquí o
                                        haga clic</h5>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="vstack gap-2  mt-3">
                                <div class="border rounded border-dashed p-2 bg-warning-subtle"
                                    v-for="item in adjuntosClientePendientes">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar-sm">
                                                <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                    <i class="ri-file-pdf-fill" v-if="item.extension === 'pdf'"
                                                        style="color: red;"></i>
                                                    <i class="ri-video-line" v-else-if="item.extension === 'mp4'"
                                                        style="color: yellow;"></i>
                                                    <i class="ri-file-excel-fill"
                                                        v-else-if="item.extension === 'xlxs' || item.extension === 'xls' || item.extension === 'xlsm' "
                                                        style="color: green;"></i>
                                                    <i class="ri-folder-fill" v-else-if="item.extension === 'docx'"
                                                        style="color: blue;"></i>
                                                    <i class="ri-image-2-fill"
                                                        v-else-if="item.extension === 'png' || item.extension === 'jpg'"
                                                        style="color: blue;"></i>
                                                    <i class="ri-folder-zip-line" v-else-if="item.extension === 'zip'"
                                                        style="color: blue;"></i>
                                                    <i class="ri-file-ppt-fill"
                                                        v-else-if="item.extension === 'ppt' || item.extension === 'pptx'"
                                                        style="color: orange;"></i>
                                                    <i class="ri-file-word-fill" v-else-if="item.extension === 'doc'"
                                                        style="color: blue;"></i>
                                                    <i class="ri-file-excel-fill" v-else-if="item.extension === 'xlsx'"
                                                        style="color: green;"></i>
                                                    <i class="ri-file-text-fill" v-else-if="item.extension === 'txt'"></i>
                                                    <i class="ri-file-download-line"
                                                        v-else-if="item.extension === 'dwg'"></i>
                                                    <i class="ri-mail-send-line" v-else-if="item.extension === 'msg'"></i>
                                                    <i class="ri-file-unknown-fill" v-else></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <h5 class="fs-13 mb-1"><a href="javascript:void(0)"
                                                    class="text-body text-truncate d-block"
                                                    :title="item.nombre">@{{ item.nombre }}</a></h5>
                                            <div>
                                                <span>@{{ item.tamanomb }}MB</span>
                                                <span class="badge bg-warning-subtle text-warning ms-1">Sin
                                                    guardar</span>
                                            </div>
                                        </div>
                                        <div class="flex-shrink-0 ms-2">
                                            <div class="d-flex gap-1">
                                                <button class="btn btn-sm btn-icon text-danger fs-18" type="button"
                                                    title="Quitar" @click="QuitarAdjuntoClientePendiente(item)">
                                                    <i class="ri-close-circle-line"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="border rounded border-dashed p-2" v-for="role in adjuntosClientesContrato">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar-sm">
                                                <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                    {{-- <i class="ri-folder-zip-line"></i> --}}
                                                    <i class="ri-file-pdf-fill" v-if="role.extension === 'pdf'"
                                                        style="color: red;"></i>
                                                    <i class="ri-video-line" v-else-if="role.extension === 'mp4'"
                                                        style="color: yellow;"></i>
                                                    <i class="ri-file-excel-fill"
                                                        v-else-if="role.extension === 'xlxs' || role.extension === 'xls' || role.extension === 'xlsm' "
                                                        style="color: green;"></i>
                                                    <i class="ri-folder-fill" v-else-if="role.extension === 'docx'"
                                                        style="color: blue;"></i>
                                                    <i class="ri-image-2-fill"
                                                        v-else-if="role.extension === 'png' || role.extension === 'jpg'"
                                                        style="color: blue;"></i>
                                                    <i class="ri-folder-zip-line" v-else-if="role.extension === 'zip'"
                                                        style="color: blue;"></i>
                                                    <i class="ri-file-ppt-fill"
                                                        v-else-if="role.extension === 'ppt' || role.extension === 'pptx'"
                                                        style="color: orange;"></i>
                                                    <i class="ri-file-word-fill" v-else-if="role.extension === 'doc'"
                                                        style="color: blue;"></i>
                                                    <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlsx'"
                                                        style="color: green;"></i>
                                                    <i class="ri-file-text-fill"
                                                        v-else-if="role.extension === 'txt'"></i>
                                                    <i class="ri-file-download-line"
                                                        v-else-if="role.extension === 'dwg'"></i>
                                                    <i class="ri-mail-send-line"
                                                        v-else-if="role.extension === 'msg'"></i>
                                                    <i class="ri-file-unknown-fill" v-else></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <h5 class="fs-13 mb-1"><a href="javascript:void(0)"
                                                    class="text-body text-truncate d-block"
                                                    :title="role.nombre">@{{ role.nombre }}</a></h5>
                                            <div><span v-if="role.tamanomb!=null"> @{{ role.tamanomb }}MB </span> <span
                                                    v-else>1MB</span></div>
                                        </div>
                                        <div class="flex-shrink-0 ms-2">
                                            <div class="d-flex gap-1">
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-icon text-muted fs-18 dropdown"
                                                        type="button" data-bs-toggle="dropdown"
                                                        aria-expanded="false">
                                                        <i class=" ri-more-2-line"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <a style="cursor: pointer" class="dropdown-item"
                                                                :href='role.url' target="_blank"
                                                                rel="noopener noreferrer"><i
                                                                    class="ri-window-fill align-bottom me-2 text-muted"></i>Descargar</a>
                                                        </li>
                                                        <li>
                                                            <a style="cursor: pointer" class="dropdown-item"
                                                                @click="MostrarArchivoContrato(role.url,role.extension)"><i
                                                                    class="ri-eye-fill align-bottom me-2 text-muted"></i>Ver</a>
                                                        </li>
                                                        <li>
                                                            <a style="cursor: pointer" v-show="Tipouser=='admin'"
                                                                class="dropdown-item"
                                                                @click="EliminarAdjuntoCliente(role.id)"><i
                                                                    class="ri-delete-bin-fill align-bottom me-2 text-muted"></i>Eliminar</a>
                                                        </li>
                                                    </ul>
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

            <div class="row" id="div_main">

                <div class="card">
                    <div class="card-header border-bottom-dashed">
                        <div class="d-flex align-items-center">
                            <h3 class="card-title mb-0 flex-grow-1">Contratos</h3>
                            <div class="flex-shrink-0" v-if="Tipouser != 'presupuestos' && Tipouser != 'jefe_desarrollo'">
                                <div class="d-flex gap-2 flex-wrap">
                                    <button class="btn btn-sm btn-success" @click="Nuevo()"
                                        v-show="Tipouser!='compras' && Tipouser!='contabilidad' && Tipouser != 'asistenteproduccion'">
                                        <i class="fas fa-plus"></i>&nbsp;Nuevo
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body border-bottom-dashed border-bottom">
                        <form>
                            <div class="row g-3">
                                <div class="col-8">
                                    <div class="search-box">
                                        <input type="text" class="form-control search" id="txt_busqueda_datatable"
                                            placeholder="Buscar" @keyup="busquedaTable()">
                                        <i class="ri-search-line search-icon"></i>
                                    </div>
                                </div>

                                <div class="col-3">
                                    <div class="input-group">
                                        <input type="text" id="text_rango_fechas"
                                            class="form-control border-0 dash-filter-picker shadow flatpickr-input active"
                                            data-provider="flatpickr" data-range-date="true" data-date-format="d M, Y"
                                            data-deafult-date="" readonly="readonly" v-model="fechas">
                                        <div class="input-group-text bg-primary border-primary text-white"
                                            @click="FiltrarFechas(fechas)" style="cursor: pointer">
                                            <i class="mdi mdi-calendar-search"></i>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-1">
                                    <a class="btn btn-soft-success" rel="noopener noreferrer"
                                        @click="ObtenerIdsExportarContratos()"><i
                                            class="ri ri-file-excel-2-line"></i>&nbsp;Exportar</a>
                                </div>
                            </div>
                            <!--end row-->
                        </form>
                    </div>
                    <div style="padding: 1%; ">
                        <div v-if="cargandoLista == 0">
                            <div class="card d-flex justify-content-center align-items-center">
                                <lord-icon src="https://cdn.lordicon.com/dpinvufc.json" trigger="loop"
                                    colors="primary:#121331,secondary:#08a88a" style="width:80px;height:80px">
                                </lord-icon>
                                <h6 class="pb-2">Cargando Contratos</h6>
                            </div>
                        </div>
                        <div v-if="cargandoLista == 1" id="lista_vacia" style="visibility: hidden; display: none">
                            <div class="card d-flex justify-content-center align-items-center">
                                <lord-icon src="https://cdn.lordicon.com/msoeawqm.json"
                                    trigger="loop"colors="primary:#121331,secondary:#08a88a"
                                    style="width:80px;height:80px"></lord-icon>
                                <h6 class="pb-2">No se encontraron contratos</h6>
                            </div>
                        </div>
                        <div v-if="cargandoLista == 2" id="lista_llena" style="visibility: hidden; display: none">
                            <ul class="nav nav-tabs nav-tabs-custom nav-success mb-3" role="tablist">
                                <li class="nav-item" role="presentation" @click="Filtrar('TODOS')">
                                    <a class="nav-link All py-3 active show" data-bs-toggle="tab" id="All"
                                        href="#home1" role="tab" aria-selected="false" tabindex="-1">
                                        <i class="ri-apps-2-line me-1 align-bottom"></i> Todos
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation" @click="Filtrar('CREADO')">
                                    <a class="nav-link py-3 Delivered" data-bs-toggle="tab" id="Delivered"
                                        href="#delivered" role="tab" aria-selected="false" tabindex="-1">
                                        <i class="ri-add-circle-line me-1 align-bottom"></i> Creado
                                        <span
                                            class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                                            v-text="contratosCreados" v-if="contratosCreados > 0"> ---- CONTADOR
                                            PENDIENTE ------</span>
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation" @click="Filtrar('PENDIENTE')">
                                    <a class="nav-link py-3 Delivered" data-bs-toggle="tab" id="Delivered"
                                        href="#delivered" role="tab" aria-selected="false" tabindex="-1">
                                        <i class="ri-time-line me-1 align-bottom"></i> Pendiente
                                        <span
                                            class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                                            v-text="contratosPendiente" v-if="contratosPendiente > 0"> ---- CONTADOR
                                            PENDIENTE ------</span>
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation" @click="Filtrar('VERIFICADO')">
                                    <a class="nav-link py-3 Pickups" data-bs-toggle="tab" id="Pickups"
                                        href="#pickups" role="tab" aria-selected="false" tabindex="-1">
                                        <i class="ri-eye-line me-1 align-bottom"></i> Verificado
                                        <span
                                            class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                                            v-text="contratosVerificados" v-if="contratosVerificados > 0"> ---- CONTADOR
                                            verificado ------</span>
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation" @click="Filtrar('APROBADO')">
                                    <a class="nav-link py-3 Pickups" data-bs-toggle="tab" id="Pickups"
                                        href="#pickups" role="tab" aria-selected="false" tabindex="-1">
                                        <i class="ri-checkbox-circle-line me-1 align-bottom"></i> Aprobado
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation" @click="Filtrar('FINALIZADO')">
                                    <a class="nav-link py-3 Pickups" data-bs-toggle="tab" id="Pickups"
                                        href="#pickups" role="tab" aria-selected="false" tabindex="-1">
                                        <i class="ri-lock-2-line me-1 align-bottom"></i> Finalizado
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation" @click="Filtrar('ANULADO')">
                                    <a class="nav-link py-3 Returns" data-bs-toggle="tab" id="Returns"
                                        href="#returns" role="tab" aria-selected="false" tabindex="-1">
                                        <i class="ri-close-circle-line me-1 align-bottom"></i> Anulado
                                    </a>
                                </li>
                            </ul>
                            <div class="table-responsive">
                                <table id="table_contratos"
                                    class="table table-hover table-sm nowrap dataTable mb-0 table-striped">
                                    <thead class="text-muted table-light">
                                        <tr>
                                            <th>Código</th>
                                            <th>Obra</th>
                                            <th>Fecha</th>
                                            <th>Vigencia</th>
                                            <th>Proyecto</th>
                                            <th v-if="Tipouser == 'admin'">Línea</th>
                                            <th class="all">Cliente</th>
                                            <th class="all" v-if="Tipouser == 'admin'">Asesor</th>
                                            <th>Costo directo</th>
                                            <th>Estado</td>
                                            <th class="all"
                                                v-if="Tipouser != 'auditoria' && Tipouser != 'asistenteproduccion'">
                                                Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody class="list form-check-all" id="tboby">
                                        <tr v-for="(reg,index) in contratos" style="cursor: pointer">
                                            <td @click="Mostrar(reg.id,'ver')">
                                                @{{ reg.id }}
                                            </td>
                                            <td class="" @click="Mostrar(reg.id,'ver')">
                                                <strong class="text-info" v-if="reg.radicado != null">
                                                    @{{ reg.radicado }}
                                                </strong>
                                                <span class="text-info" v-else>
                                                    Sin código
                                                </span>
                                            </td>
                                            <td @click="Mostrar(reg.id,'ver')">
                                                <span class="text-muted">
                                                    @{{ reg.fecha }}
                                                </span>
                                            </td>
                                            <td @click="Mostrar(reg.id,'ver')">
                                                <span v-if="reg.fechaInicio != null && reg.fechaFin != null"
                                                    v-html="verificarFechaCercana(reg.fechaInicio,reg.fechaFin,reg.estado,reg.ok_contratacion,reg.ok_juridica)">
                                                </span>
                                                <span v-if="reg.fechaInicio == null || reg.fechaFin == null"
                                                    class="text-muted">
                                                    Sin definir
                                                </span>
                                            </td>
                                            <td class="text-uppercase text-truncate" @click="Mostrar(reg.id,'ver')"
                                                style="max-width: 300px" :title="reg.nombre_obra">
                                                @{{ reg.nombre_obra }}
                                            </td>

                                            <td class="text-uppercase text-truncate" @click="Mostrar(reg.id,'ver')"
                                                style="max-width: 300px" :title="reg.nombre_obra"
                                                v-if="Tipouser == 'admin'">
                                                @{{ reg.descLinea }}
                                            </td>
                                            <td class="text-uppercase text-truncate" @click="Mostrar(reg.id,'ver')"
                                                style="max-width: 400px">
                                                <i id="icono_infoPendiente"
                                                    class="mdi mdi-account-alert-outline fs-16 text-danger"
                                                    title="Información pendiente"
                                                    v-if="!reg.telefono || reg.estadoTercero == '0'"></i>
                                                <span>
                                                    <span
                                                        v-if="reg.tipoIdentificacion != 6 && reg.tipoIdentificacion != 8 && reg.tipoIdentificacion != 9"
                                                        :class="{ 'text-danger': !reg.telefono || reg.estadoTercero == '0' }">
                                                        <span v-if="reg.apellidos != null">@{{ reg.apellidos + ' ' + reg.nombres }}</span>
                                                        <span
                                                            v-else-if="reg.razon_social != null">@{{ reg.razon_social }}</span>
                                                        <span v-else></span>
                                                    </span>
                                                    <span v-else
                                                        :class="{ 'text-danger': !reg.telefono || reg.estadoTercero == '0' }">
                                                        @{{ reg.razon_social }}
                                                    </span>
                                                </span>
                                            </td>
                                            <td class="upper-case" v-if="Tipouser == 'admin'">
                                                <span v-text="reg.nombreAsesor"></span>
                                            </td>
                                            <td class="align-middle" style="max-width: 200px"
                                                @click='Mostrar(reg.id,"ver")'>
                                                <strong
                                                    class="d-flex justify-content-end">@{{ formatear_numeros(reg.valorContrato) }}</strong>
                                            </td>
                                            <td @click="Mostrar(reg.id,'ver')">
                                                <span class="badge badge-soft-danger"
                                                    v-if="reg.estado=='ANULADO'">ANULADO</span>
                                                <span class="badge badge-soft-dark"
                                                    v-else-if="reg.estado=='FINALIZADO'">FINALIZADO</span>
                                                <span class="badge badge-soft-info"
                                                    v-else-if="reg.estado=='CREADO' && reg.ok_contratacion != 1 && reg.ok_juridica != 1">CREADO</span>
                                                <span class="badge badge-soft-warning"
                                                    v-else-if="reg.ok_contratacion == 1 && reg.ok_juridica != 1 && reg.estado != 'RADICADO'">PENDIENTE</span>
                                                <span class="badge badge-soft-primary"
                                                    v-else-if="reg.ok_contratacion == 1 && reg.ok_juridica == 1 && reg.estado != 'RADICADO'">VERIFICADO</span>
                                                <span class="badge badge-soft-success"
                                                    v-else-if="reg.estado=='RADICADO'">APROBADO</span>
                                                <span class="badge badge-soft-" v-else></span>
                                            </td>
                                            <td v-if="Tipouser != 'auditoria' && Tipouser != 'asistenteproduccion'">
                                                <div class="d-flex flex-shrink-0"
                                                    v-if="Tipouser != 'presupuestos' && Tipouser != 'jefe_desarrollo' && Tipouser!='compras' && Tipouser!='contabilidad' && Tipouser!='direccionCalidad'">
                                                    <a class="link-primary" @click="NoAccion('editar')" href="#!"
                                                        title="Editar" style="margin-inline: 5px"
                                                        v-if="reg.solo_lectura == 1 || ((reg.estado=='RADICADO' || reg.estado == 'ANULADO' || reg.ok_contratacion == 1 || reg.ok_juridica == 1) && Tipouser != 'admin' && Tipouser != 'contratacion' && Tipouser != 'asistentecomercial')">
                                                        <i class="ri-pencil-line align-middle fs-16"></i>
                                                    </a>
                                                    <a class="link-primary" @click="Mostrar(reg.id,'editar')"
                                                        href="#!" title="Editar" style="margin-inline: 5px"
                                                        v-if="reg.solo_lectura != 1 && ((reg.estado=='CREADO' && reg.ok_contratacion != 1 && reg.ok_juridica != 1) || Tipouser == 'admin' || Tipouser == 'contratacion' || Tipouser == 'asistentecomercial')">
                                                        <i class="ri-pencil-line align-middle fs-16"></i>
                                                    </a>
                                                    <a class="link-danger" id="e-si" @click="Eliminar(reg.id)"
                                                        href="#!" title="Eliminar" style="margin-inline: 5px"
                                                        v-if="(Tipouser == 'admin' || Tipouser == 'contratacion' || Tipouser == 'juridica' || (Tipouser == 'asesor' && reg.estado=='CREADO' && reg.ok_contratacion != 1 && reg.ok_juridica != 1)) && (reg.estado != 'ANULADO' && reg.estado != 'RADICADO')">
                                                        <i
                                                            class=" ri-close-circle-line text-danger me-2 align-bottom fs-16"></i>
                                                    </a>
                                                    <a class="link-danger" id="e-no" @click="NoAccion('anular')"
                                                        href="#!" title="Eliminar" style="margin-inline: 5px"
                                                        v-else>
                                                        <i
                                                            class=" ri-close-circle-line text-danger me-2 align-bottom fs-16"></i>
                                                    </a>
                                                    <div class="dropdown"
                                                        v-if="Tipouser == 'admin' || Tipouser == 'contratacion' || Tipouser == 'juridica' || Tipouser == 'asistentecomercial'">
                                                        <a href="#!" class="text-muted" data-bs-toggle="dropdown"
                                                            aria-haspopup="true" aria-expanded="true">
                                                            <i class="ri-more-2-fill me-2 align-middle"></i>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-end"
                                                            style="position: absolute; inset: 0px 0px auto auto; margin: 0px; transform: translate(0px, 21px);"
                                                            data-popper-placement="bottom-end"
                                                            v-if="reg.estado != 'ANULADO'">
                                                            <a class="dropdown-item" href="#"
                                                                @click="AbrirModalRadicado(reg.id, reg.estado, reg.radicado)"
                                                                v-if="reg.ok_contratacion == 1 && reg.ok_juridica == 1 && (Tipouser == 'contratacion' || Tipouser == 'admin' || Tipouser == 'asistentecomercial') && reg.estado != 'RADICADO'">
                                                                <i class="bx bx-check align-bottom fs-20"></i>Aprobar
                                                            </a>
                                                            <a class="dropdown-item" href="#"
                                                                @click="ColocarOkContratacion(reg.id)"
                                                                v-if="reg.ok_contratacion != 1 && (Tipouser == 'contratacion'  || Tipouser == 'admin')">
                                                                <i class="bx bx-check align-bottom fs-20"></i>Ok
                                                                Contratación
                                                            </a>
                                                            <a class="dropdown-item" href="#"
                                                                @click="ColocarOkJuridica(reg.id)"
                                                                v-if="reg.ok_contratacion == 1 && reg.ok_juridica != 1 && (Tipouser == 'juridica' || Tipouser == 'admin')">
                                                                <i class="bx bx-check align-bottom fs-20"></i>Ok Jurídica
                                                            </a>
                                                        </div>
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

            <div id="div_detalles" style="visibility: hidden;display:none;">
                <div class="">
                    <div class="col-lg-12">
                        <div class=" mb-3 mt-n4 mx-n4">
                            <div class="bg-soft-info">
                                <div class="pb-0 px-5 pt-3">
                                    <div class="mb-3">
                                        <div class="col-md">
                                            <div class=" align-items-center g-3">
                                                <div class="col-md">
                                                    <div>
                                                        <div style="display: flex;">
                                                            <div class="row" style="width: 100%">
                                                                <div class="col-md-10">
                                                                    <h4 class="fw-bold" style="cursor: pointer"
                                                                        @click="volverMain()"> <i
                                                                            class="bx bx-left-arrow-alt"
                                                                            style="font-size: 20px;"
                                                                            @click="volverMain()"></i>&nbsp;CONTRATO -
                                                                        OBRA <span v-show="registro.radicado"
                                                                            v-text="registro.radicado"></span><span
                                                                            v-show="!registro.radicado"
                                                                            v-text="'Sin código'"></span></h4>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="hstack gap-3 flex-wrap">
                                                            <div>
                                                                <i class="ri-building-line align-bottom me-1"></i><span
                                                                    v-text="contratoInformacion.nombreObra"></span>
                                                            </div>
                                                            <div class="vr"></div>
                                                            <div>
                                                                <i class="ri-user-line align-bottom me-1"></i><span
                                                                    v-text="registro.nombreCliente"></span>
                                                            </div>
                                                            <div class="hstack gap-3 flex-wrap"
                                                                v-if="registro.fechaCrea != '0000-00-00' && registro.fechaFin != '0000-00-00'">
                                                                <div class="vr"></div>
                                                                <div>Fecha de Creación: <span class="fw-medium"
                                                                        v-text="convertirFecha(registro.fechaCrea)"></span>
                                                                </div>
                                                                <div class="vr"></div>
                                                                <div>Fecha Fin: <span class="fw-medium"
                                                                        v-text="convertirFecha(registro.fechaFin)">29 Dec,
                                                                        2021</span></div>
                                                                <div class="vr"></div>
                                                            </div>
                                                            <div class="badge rounded-pill bg-danger"
                                                                v-if="registro.estado=='ANULADO'">ANULADO</div>
                                                            <div class="badge rounded-pill bg-info"
                                                                v-else-if="registro.estado=='CREADO' && registro.ok_contratacion != 1 && registro.ok_juridica != 1">
                                                                CREADO</div>
                                                            <div class="badge rounded-pill bg-warning"
                                                                v-else-if="registro.ok_contratacion == 1 && registro.ok_juridica != 1 && registro.estado != 'RADICADO'">
                                                                PENDIENTE</div>
                                                            <div class="badge rounded-pill bg-primary"
                                                                v-else-if="registro.ok_contratacion == 1 && registro.ok_juridica == 1 && registro.estado != 'RADICADO'">
                                                                VERIFICADO</div>
                                                            <div class="badge rounded-pill bg-success"
                                                                v-else-if="registro.estado=='RADICADO'">APROBADO</div>
                                                            <div class="badge badge-soft-"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <ul class="nav nav-tabs-custom border-bottom-0" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link fw-semibold active" id="txt_a_detalle"
                                                data-bs-toggle="tab" href="#project-overview" role="tab"
                                                aria-selected="true">
                                                Detalles
                                            </a>
                                        </li>
                                        <li class="nav-item" @click="volverDetalles()">
                                            <a class="nav-link fw-semibold" @click="volverDetalles()"
                                                data-bs-toggle="tab" id="tab_editar" href="#project-resumenEditar"
                                                role="tab" aria-selected="false" tabindex="-1"
                                                id="tab_editarResumen">
                                                Resumen
                                            </a>
                                        </li>
                                        <li class="nav-item" @click="volverDetalles()">
                                            <a class="nav-link fw-semibold" @click="volverDetalles()"
                                                data-bs-toggle="tab" href="#project-activities" role="tab"
                                                aria-selected="false" tabindex="-1">
                                                Seguimientos
                                            </a>
                                        </li>
                                        {{-- <li class="nav-item" @click="volverDetalles()">
                                        <a class="nav-link fw-semibold" @click="volverDetalles()" data-bs-toggle="tab" href="#project-documents"
                                            role="tab" aria-selected="false" tabindex="-1">
                                            Adjuntos
                                        </a>
                                    </li> --}}
                                        <li class="nav-item">
                                            <a class="nav-link fw-semibold" @click="filtrarAdjunto(1)"
                                                data-bs-toggle="tab" href="#project-documents" role="tab"
                                                aria-selected="false" tabindex="-1">
                                                Adjuntos
                                            </a>
                                        </li>
                                        <li class="nav-item" @click="ObtenerinformacionControl()">
                                            <a class="nav-link fw-semibold" data-bs-toggle="tab"
                                                href="#project-control" role="tab" aria-selected="false"
                                                tabindex="-1">
                                                Control
                                            </a>
                                        </li>
                                        <li class="nav-item" @click="ListarOrdenesProduccionInstalacion(); ListarNovedadesInstalacion()"
                                            v-if="Tipouser == 'admin'">
                                            <a class="nav-link fw-semibold" data-bs-toggle="tab"
                                                href="#instalacion-control" role="tab" aria-selected="false"
                                                tabindex="-1">
                                                Instalación
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <!-- end card body -->
                            </div>
                        </div>
                        <!-- end card -->
                    </div>
                    <!-- end col -->
                </div>
                <!-- end row -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="tab-content">
                            <div class="tab-pane fade active show" id="project-overview" role="tabpanel">
                                <div class="row">
                                    <div class="col-xl-8 col-lg-8">
                                        <div class="card">
                                            <div class="card-header">
                                                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2" style="float: left">
                                                    <h4 class="card-title mb-0 flex-grow-1">Detalles</h4>
                                                </div>
                                                <div class="col-xs-10 col-sm-10	col-md-10 col-lg-10"
                                                    style="float: left;text-align:right;">

                                                    <button class="btn btn-sm btn-soft-primary"
                                                        @click="ColocarOkContratacion(registro.id)"
                                                        v-if="(registro.ok_contratacion != 1 && registro.estado != 'ANULADO' && registro.estado != 'RADICADO') && (Tipouser == 'contratacion'  || Tipouser == 'admin' || Tipouser == 'asistentecomercial')">
                                                        <i class="ri-check-line align-middle"></i></a>&nbsp;Ok
                                                        Contratación
                                                    </button>
                                                    <button class="btn btn-sm btn-soft-primary"
                                                        @click="ColocarOkJuridica(registro.id)"
                                                        v-if="(registro.ok_contratacion == 1 && registro.ok_juridica != 1 && registro.estado != 'ANULADO') && (Tipouser == 'juridica' || Tipouser == 'admin')">
                                                        <i class="ri-check-line align-middle"></i></a>&nbsp;Ok Jurídica
                                                    </button>
                                                    <button class="btn btn-sm btn-soft-success"
                                                        @click="AbrirModalRadicado(registro.id, registro.estado, registro.radicado)"
                                                        v-if="registro.ok_contratacion == 1 && registro.ok_juridica == 1 && (Tipouser == 'contratacion' || Tipouser == 'admin' || Tipouser == 'asistentecomercial') && registro.estado != 'RADICADO' && registro.estado != 'ANULADO'">
                                                        <i class="ri-check-line align-middle"></i></a>&nbsp;Aprobar
                                                    </button>

                                                    {{-- Acciones --}}
                                                    <a class="text-reset dropdown-btn" href="#"
                                                        data-bs-toggle="dropdown" aria-haspopup="true"
                                                        aria-expanded="false"
                                                        v-if="Tipouser != 'auditoria' && Tipouser != 'asistenteproduccion'">
                                                        <span class="text-muted">
                                                            <i class="mdi mdi-dots-vertical align-middle fs-20"></i>
                                                        </span>
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-end" style="">
                                                        <a class="dropdown-item" @click="Eliminar(registro.id)"
                                                            v-if="Tipouser == 'admin' || Tipouser == 'contratacion' || Tipouser == 'juridica'"
                                                            href="#">
                                                            <i class="ri-close-circle-line align-middle"></i>&nbsp;Anular
                                                        </a>
                                                        <a class="dropdown-item" @click="NoAccion('anular')" v-else
                                                            href="#">
                                                            <i class="ri-close-circle-line align-middle"></i>&nbsp;Anular
                                                        </a>
                                                        <a class="dropdown-item" @click="EditarContrato()"
                                                            v-if="!contratoSoloLectura && registro.estado=='CREADO' && registro.ok_contratacion != 1 && registro.ok_juridica != 1"
                                                            href="#">
                                                            <i class="ri-pencil-line align-middle"></i>&nbsp;Editar
                                                        </a>
                                                        <div class="dropdown-divider"></div>
                                                        <a class="dropdown-item" @click="enviarId('terceros')"
                                                            v-if="Tipouser == 'asistentecomercial' || Tipouser == 'admin' || Tipouser == 'contratacion'"
                                                            href="#">
                                                            <i class="ri-group-line align-middle"></i>&nbsp;Editar Cliente
                                                        </a>
                                                        {{-- <a class="dropdown-item" href="#">Cargar Adicionales</a>
                                                    <a class="dropdown-item" href="#">Descontratar</a> --}}
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <div class="text-muted">
                                                    <div class="row mb-2">
                                                        <div class="col-4">
                                                            <h6 class="mb-1 fw-semibold">Cliente</h6>
                                                            <p class="text-uppercase"
                                                                v-if="contratoInformacion.razonSocial!=null"
                                                                v-text="contratoInformacion.razonSocial"></p>
                                                            <p class="text-uppercase"
                                                                v-if="contratoInformacion.razonSocial==null"
                                                                v-text="contratoInformacion.cliente"></p>
                                                        </div>
                                                        <div class="col-4">
                                                            <h6 class="mb-1 fw-semibold">Proyecto</h6>
                                                            <p class="text-uppercase"
                                                                v-text="contratoInformacion.nombreObra"></p>
                                                        </div>
                                                        <div class="col-4">
                                                            <h6 class="mb-1 fw-semibold">Costo directo</h6>
                                                            <p class="text-uppercase"
                                                                v-text="'$ ' + formatear_numeros(totalesContrato.subTotal)">
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-2">
                                                        <div class="col-md-4">
                                                            <h6 class="mb-1 fw-semibold">Municipio/Departamento </h6>
                                                            <p class="text-uppercase">@{{ contratoInformacion.municipio + ' / ' + contratoInformacion.departamento }}</p>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <h6 class="mb-1 fw-semibold">Línea </h6>
                                                            <p class="text-uppercase">@{{ contratoInformacion.nombreLinea }}</p>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <h6 class="mb-1 fw-semibold">Código Obra </h6>
                                                            <p class="text-uppercase"
                                                                v-if="contratoInformacion.radicado != null">
                                                                @{{ contratoInformacion.radicado }}</p>
                                                            <p class="text-uppercase"
                                                                v-if="contratoInformacion.radicado == null"> Sin Radicar
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-2">
                                                        <div class="col-md-4">
                                                            <h6 class="mb-1 fw-semibold">Post-venta </h6>
                                                            <p class="text-uppercase"
                                                                v-if="contratoInformacion.postVenta == 1">SI</p>
                                                            <p class="text-uppercase" v-else>NO</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <h6 class="mb-1 fw-semibold">Beneficios Tributarios </h6>
                                                            <p class="text-uppercase"
                                                                v-if="contratoInformacion.beneficios_tributarios == 1">SI
                                                            </p>
                                                            <p class="text-uppercase" v-else>NO</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <h6 class="mb-1 fw-semibold">Tipo Beneficio </h6>
                                                            <p class="text-uppercase"
                                                                v-if="contratoInformacion.tipo_beneficio == 1">SUMINISTRO
                                                            </p>
                                                            <p class="text-uppercase"
                                                                v-if="contratoInformacion.tipo_beneficio == 2">INSTALACIÓN
                                                            </p>
                                                            <p class="text-uppercase" v-else>NINGUNO</p>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <h6 class="mb-1 fw-semibold">Porcentaje </h6>
                                                            <p class="text-uppercase">@{{ contratoInformacion.porc_beneficio }}</p>
                                                        </div>
                                                    </div>
                                                    <h6 class="mb-1 fw-semibold">Descripción</h6>
                                                    <p v-text="contratoInformacion.descripcion"
                                                        v-if="contratoInformacion.descripcion != ''"></p>
                                                    <p class="text-uppercase"
                                                        v-if="contratoInformacion.descripcion == ''">Sin Descripción</p>
                                                </div>
                                            </div>
                                            <!-- end card body -->
                                        </div>
                                        <!-- end card -->
                                        {{-- Productos view --}}
                                        <div class="card text-muted mb-0">
                                            <div class="card-header align-items-center d-flex">
                                                <h4 class="card-title mb-0 flex-grow-1">Productos <span
                                                        class="text-muted fs-6 fw-normal"
                                                        v-text="'('+productos.length+' ítems)'"></span></h4>
                                                <button class="btn btn-sm btn-soft-info" type="button"
                                                    data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"
                                                    aria-controls="offcanvasRight" @click="mostrarTotalesContrato()">
                                                    <i class="bx bx-dollar align-middle fs-16"></i></a>&nbsp;Ver Total
                                                </button>
                                                <a class="text-reset dropdown-btn" href="#"
                                                    data-bs-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="false"
                                                    v-show="Tipouser == 'admin' || Tipouser == 'asistentecomercial'">
                                                    <span class="text-muted">
                                                        <i class="mdi mdi-dots-vertical align-middle fs-20"></i>
                                                    </span>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-end" style="">
                                                    <a class="dropdown-item"
                                                        @click="AbrirModalAjustes('descontratacion')" href="#!">
                                                        <i class=" ri-pencil-line align-middle"></i>&nbsp;Descontratar
                                                    </a>
                                                    <a class="dropdown-item" @click="AbrirModalNuevaCotizacion()"
                                                        href="#!">
                                                        <i class="ri-add-line align-middle"></i>&nbsp;Nueva cotización
                                                    </a>
                                                    <div class="dropdown-divider"></div>
                                                    <a class="dropdown-item" @click="AbrirModalCambioColor()"
                                                        href="#!">
                                                        <i class="bx bxs-color-fill align-middle"></i>&nbsp;Cambio Color
                                                    </a>
                                                    <a class="dropdown-item"
                                                        @click="AbrirModalCambioFormatoCotizacion()" href="#!">
                                                        <i class="ri-file-text-line align-middle"></i>&nbsp;Cambio Formato
                                                        Cotización
                                                    </a>
                                                </div>
                                                <button class="btn btn-soft-info btn-sm shadow-none"
                                                    v-if="botonMostrar!='Ver'" @click="NuevoImportar()">
                                                    <i class="ri-upload-2-fill me-1 align-bottom"></i>&nbsp;Importar
                                                </button>
                                            </div>
                                        </div>
                                        <div class="team-list list-view-filter">
                                            <div class="card team-box"
                                                :class="{
                                                    'text-muted alert-danger alert-border-left': item.estado ==
                                                        0,
                                                    'alert-success alert-border-left': item.estado == 1 && item
                                                        .is_cotizacion_inicial !=
                                                        1,
                                                    'alert-secondary alert-border-left': item.estado == 1 && item
                                                        .is_cotizacion_inicial == 1
                                                }"
                                                v-for="item in productos">
                                                {{-- Ventanería --}}
                                                <div class="card-body px-4"
                                                    v-if="(item.formato_cotizacion == 1 || item.formato_cotizacion == 3)">

                                                    <div class="row align-items-center team-row">
                                                        <div class="row" style="text-align: right"
                                                            v-if="botonMostrar!='Ver'">
                                                            <a class="link-danger"
                                                                @click="EliminarProductoContrato(item.id)"
                                                                href="#!" style="margin-inline: 5px"
                                                                v-if="Tipouser=='admin'"><i
                                                                    class="ri-delete-bin-6-line align-middle "></i></a>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                                                                <strong v-text="item.campo1">Item</strong>
                                                                <span v-text="item.campo2">1</span>
                                                            </div>
                                                            <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                                                                <strong v-text="item.campo3">Serie</strong>
                                                                <span v-text="item.campo4">FACHADA FLOTADA SISTEMA
                                                                    CW50</span>
                                                                {{-- <span v-html="generarBadgesSerie(item.campo4)" v-if="item.estado != 0"></span> --}}
                                                                <span v-text="item.campo4"
                                                                    v-if="item.estado == 0"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                                            <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                                                                <strong v-text="item.campo5">Tipo</strong>
                                                                <span v-html="generarBadges(item.campo6)"
                                                                    v-if="item.estado != 0">FF-1:FF-2</span>
                                                                <span v-text="item.campo6"
                                                                    v-if="item.estado == 0">FF-1:FF-2</span>
                                                            </div>
                                                            <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                                                                <strong v-if="item.campo7=='Ubicacion'">Ubicación</strong>
                                                                <strong v-else v-text="item.campo7">Ubicación</strong>
                                                                <span v-text="item.campo8">Piso 3 a piso 3 parcial</span>
                                                            </div>
                                                        </div>
                                                        <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                                            <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                                <strong v-text="item.campo9">Largo</strong>
                                                                <span v-text="formatear_numeros(item.campo10)">4.320
                                                                </span>&nbsp;<span></span>
                                                            </div>
                                                            <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                                <strong v-text="item.campo11">Alto</strong>
                                                                <span
                                                                    v-text="formatear_numeros(item.campo12)">23.310</span>
                                                            </div>
                                                            <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                                <strong v-text="item.campo13">Cantidad</strong>
                                                                <span v-text="item.campo14">1</span>
                                                            </div>
                                                            <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                                <strong v-text="item.campo15">Area</strong>
                                                                <span v-text="item.campo16">100,70</span>
                                                            </div>
                                                        </div>
                                                        <div v-if="contratoInformacion.beneficios_tributarios == 1"
                                                            class="row border-bottom-dashed border-bottom pb-2 mb-2"
                                                            v-show="item.precioUnitarioOriginal!=null">
                                                            <div class="col-3 text-muted">
                                                                <span v-text="item.campo17">Precio Unitario</span>
                                                                <span>$ <span
                                                                        v-text="formatear_numeros(item.precioUnitarioOriginal)">
                                                                        99.745.478</span></span>
                                                            </div>
                                                            {{-- <div class="col-9 text-muted">
                                                            <span >$ <span v-text="formatear_numeros(item.precioUnitarioOriginal)"> 99.745.478</span> </span>
                                                        </div> --}}
                                                            <div class="col-3 text-muted">
                                                                <span v-text="item.campo19">Precio total</span> <span>$
                                                                    <span
                                                                        v-text="formatear_numeros(item.precioTotalOriginal)">
                                                                        99.745.478</span></span>
                                                            </div>
                                                            {{-- <div class="col-3 text-muted">
                                                            <span>$ <span v-text="formatear_numeros(item.precioTotalOriginal)"> 99.745.478</span></span>
                                                        </div> --}}
                                                        </div>
                                                        <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                                            <div class="col-3">
                                                                <strong v-text="item.campo17">Precio Unitario</strong>
                                                            </div>
                                                            <div class="col-9">
                                                                <span>$ <span v-text="formatear_numeros(item.campo18)">
                                                                        99.745.478</span> </span>
                                                            </div>
                                                            <div class="col-3">
                                                                <strong v-text="item.campo19">Precio total</strong>
                                                            </div>
                                                            <div class="col-3">
                                                                <span>$ <span v-text="formatear_numeros(item.campo20)">
                                                                        99.745.478</span></span>
                                                            </div>
                                                            <div class="col-3">
                                                                <strong v-text="item.campo21">Precio $/m2</strong>
                                                            </div>
                                                            <div class="col-3">
                                                                <span>$ <span
                                                                        v-text="formatear_numeros(item.campo22)">990.529</span>
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                                            <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                                <strong v-text="item.campo23">Vidrio</strong>
                                                            </div>
                                                            <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                                                                <span v-text="item.campo24">LAMINADO CRUDO 4MM INC + PVB
                                                                    0.38 INC + 4MM INC,
                                                                    LAMINADO CRUDO INCOLORO 4MM + PVB TRASLUCENT WHITE
                                                                    0.38 + INCOLORO 4MM BPM</span>
                                                                {{-- <span v-html="generarBadgesVidrios(item.campo24)" v-if="item.estado != 0"></span> --}}
                                                                <span v-text="item.campo24"
                                                                    v-if="item.estado == 0"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                                            <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                                <strong
                                                                    v-if="item.campo25=='Descripcion'">Descripción</strong>
                                                                <strong v-else v-text="item.campo25">Descripción</strong>
                                                            </div>
                                                            <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                                                                <span v-html="item.campo26">[4270X52112] FACHADA FLOTADA
                                                                    SERIE CW50 CON (176)
                                                                    FIJOS Y (36) CORREDERAS TOSCANA DISEÑO (XO) CON
                                                                    ENGANCHE SENCILLO CINTA X UNA CARA Y ASEO</span>
                                                            </div>
                                                        </div>
                                                        <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                                            <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                                <strong v-text="item.campo27"></strong>
                                                            </div>
                                                            <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                                                                <span v-text="item.campo28"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row pb-2 mb-2" v-show="item.linea_7 != null">
                                                            <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                                <strong></strong>
                                                            </div>
                                                            <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                                                                <span v-html="item.linea_7"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row pb-2 mb-2" v-show="item.linea_8 != null">
                                                            <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                                <strong></strong>
                                                            </div>
                                                            <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                                                                <span v-text="item.linea_8"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                {{-- Arketipo --}}
                                                <div class="card-body px-4" v-if="(item.formato_cotizacion == 2)">
                                                    <div class="row align-items-center team-row">
                                                        <div class="row">
                                                            <div class="col-1">
                                                                <strong>Item</strong>
                                                                <span v-text="item.campo2">1</span>
                                                            </div>
                                                            <div class="col-2">
                                                                <strong>Código</strong>
                                                                <span v-text="item.campo6">CODIGO ARKETIPO</span>
                                                            </div>
                                                            <div class="col-2">
                                                                <strong>Cantidad</strong>
                                                                <span
                                                                    v-text="formatear_numeros(item.campo14)">CANTIDAD</span>
                                                            </div>
                                                            <div class="col-3">
                                                                <strong>Precio Unit.</strong>
                                                                <span v-text="formatear_numeros(item.campo18)">PRECIO
                                                                    UNITARIO</span>
                                                            </div>
                                                            <div class="col-3">
                                                                <strong>Precio Total.</strong>
                                                                <span v-text="formatear_numeros(item.campo20)"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row" style="margin: 0px; padding: 0px;">
                                                        </div>
                                                    </div>
                                                </div>
                                                {{-- Postventa --}}
                                                <div class="card-body px-4"
                                                    v-if="registro.postVenta == 1 || !item.formato_cotizacion">
                                                    <div class="row align-items-center team-row">
                                                        <div class="row">
                                                            <div class="col-7">
                                                                <strong>Descripción</strong>
                                                                <span v-text="item.campo4">DESCRIPCIÓN POSTVENTA</span>
                                                            </div>
                                                            <div class="col-2">
                                                                <strong>Cantidad</strong>
                                                                <span v-text="formatear_numeros(item.campo14)">0</span>
                                                            </div>
                                                            <div class="col-3">
                                                                <strong>Precio Total.</strong>
                                                                <span v-text="formatear_numeros(item.campo20)">0</span>
                                                            </div>
                                                        </div>
                                                        <div class="row" style="margin: 0px; padding: 0px;">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- Fin productos view --}}
                                        <div class="card d-flex justify-content-center align-items-center mb-0"
                                            :class="{ 'mb-3': productos }"
                                            v-if="productos.length === 0 && cargandoProductos == 0">
                                            <lord-icon src="https://cdn.lordicon.com/msoeawqm.json"
                                                trigger="loop"colors="primary:#121331,secondary:#08a88a"
                                                style="width:80px;height:80px"></lord-icon>
                                            <h6 class="pb-2">No se encontraron productos</h6>
                                        </div>
                                        <div class="card d-flex justify-content-center align-items-center mb-0"
                                            v-if="cargandoProductos == 1">
                                            <lord-icon src="https://cdn.lordicon.com/dpinvufc.json" trigger="loop"
                                                colors="primary:#121331,secondary:#08a88a"
                                                style="width:80px;height:80px">
                                            </lord-icon>
                                            <h6 class="pb-2">Cargando Productos</h6>
                                        </div>
                                        <div class="card text-muted mb-2 mt-0" v-if="productos.length > 0">
                                            <div class="col-12" style="float: left;text-align:right; padding: 10px">
                                                {{-- <button style="" class="btn btn-sm btn-warning" @click="EditarContrato()" v-if="botonMostrar=='Ver'"><i class="ri-pencil-line align-middle "></i></a>&nbsp;Editar</button> --}}
                                                {{-- v-show="(registro.idUsuarioCrea==idUsuario) || Tipouser=='admin' " --}}
                                                <button class="btn btn-sm btn-soft-info" type="button"
                                                    data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"
                                                    aria-controls="offcanvasRight" @click="mostrarTotalesContrato()"><i
                                                        class="bx bx-dollar align-middle fs-16"></i></a>&nbsp;Ver
                                                    Total</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4">
                                        <div class="card">
                                            <div class="card-header align-items-center d-flex border-bottom-dashed">
                                                <div class="row" style="width: 100%;">
                                                    <div class="col-md-9">
                                                        <h4 class="card-title mb-0 flex-grow-1">Participantes</h4>
                                                    </div>
                                                    <div class="col-md-3" style="text-align: right;">
                                                        <button class="btn btn-success btn-sm"
                                                            v-if="Tipouser != 'directorobra' && Tipouser != 'coordinador_obra' && Tipouser != 'residente_obra' && Tipouser != 'supervisorObra' && Tipouser != 'auditoria' && Tipouser != 'asistenteproduccion'"
                                                            @click="NuevoMiembroContrato()">
                                                            Agregar <i class="fa-solid fa-plus"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-body" v-if="miembros.length!=0">
                                                <div data-simplebar="init" class="mx-n3 px-3">
                                                    <div class="simplebar-wrapper" style="margin: 0px -16px;">
                                                        <div class="simplebar-height-auto-observer-wrapper">
                                                            <div class="simplebar-height-auto-observer"></div>
                                                        </div>
                                                        <div class="simplebar-mask">
                                                            <div class="simplebar-offset"
                                                                style="right: 0px; bottom: 0px;">
                                                                <div class="simplebar-content-wrapper" tabindex="0"
                                                                    role="region" aria-label="scrollable content"
                                                                    style="height: 100%; overflow: hidden scroll;">
                                                                    <div class="simplebar-content"
                                                                        style="padding: 0px 16px;">
                                                                        <div class="vstack gap-3">
                                                                            <div class="d-flex align-items-center"
                                                                                v-for="(item, index) in miembros.slice(0, 2)"
                                                                                @click="AbrirModalParticipantes()">
                                                                                <div class="avatar-xs flex-shrink-0 me-3">
                                                                                    <div
                                                                                        :class="item.estado == '1' ?
                                                                                            'avatar-title bg-soft-danger text-danger rounded-circle shadow' :
                                                                                            'avatar-title bg-soft-dark text-light rounded-circle shadow'">
                                                                                        @{{ ObtenerPrimeraLetra(item.responsable) }}
                                                                                    </div>
                                                                                </div>
                                                                                <div class="flex-grow-1">
                                                                                    <h5 class="fs-13 mb-0"><a
                                                                                            href="#"
                                                                                            :class="item.estado == '1' ?
                                                                                                'text-body d-block' :
                                                                                                'text-body d-block text-muted'">@{{ item.responsable }}</a>
                                                                                    </h5>
                                                                                    <span
                                                                                        :class="item.estado == '1' ?
                                                                                            'badge bg-success-subtle text-success' :
                                                                                            'badge bg-success-subtle text-success text-muted'"
                                                                                        v-text="item.role_description">-----
                                                                                        ROL USER ----</span>
                                                                                </div>

                                                                            </div>
                                                                            <div class="avatar-group"
                                                                                v-show="miembros.length > 2"
                                                                                @click="AbrirModalParticipantes()">
                                                                                <div class="avatar-group-item shadow"
                                                                                    v-for="(item, index) in miembros.slice(2, 5)">
                                                                                    <a href="javascript: void(0);">
                                                                                        <div class="avatar-xxs">
                                                                                            <span
                                                                                                :class="['avatar-title rounded-circle text-white shadow',
                                                                                                    obtenerColorRandom(
                                                                                                        index)
                                                                                                ]">
                                                                                                @{{ ObtenerPrimeraLetra(item.responsable) }}
                                                                                            </span>
                                                                                        </div>
                                                                                    </a>
                                                                                </div>

                                                                                <div class="avatar-group-item shadow"
                                                                                    v-show="miembros.length == 3">
                                                                                    <a href="javascript: void(0);">
                                                                                        <div class="avatar-xxs">
                                                                                            <span
                                                                                                class="avatar-title rounded-circle text-white shadow bg-light">
                                                                                                <i
                                                                                                    class="las la-user text-muted"></i>
                                                                                            </span>
                                                                                        </div>
                                                                                    </a>
                                                                                </div>
                                                                                <div class="avatar-group-item shadow"
                                                                                    v-show="miembros.length < 5">
                                                                                    <a href="javascript: void(0);">
                                                                                        <div class="avatar-xxs">
                                                                                            <span
                                                                                                class="avatar-title rounded-circle text-white shadow bg-light">
                                                                                                <i
                                                                                                    class="las la-user text-muted"></i>
                                                                                            </span>
                                                                                        </div>
                                                                                    </a>
                                                                                </div>

                                                                                <div class="avatar-group-item shadow">
                                                                                    <a href="javascript: void(0);">
                                                                                        <div class="avatar-xxs">
                                                                                            <span
                                                                                                class="avatar-title rounded-circle bg-light text-dark shadow">@{{ "+" + (miembros.length - 2) }}</span>
                                                                                        </div>
                                                                                    </a>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="simplebar-placeholder"
                                                            style="width: auto; height: 284px;">
                                                        </div>
                                                    </div>
                                                    <div class="simplebar-track simplebar-horizontal"
                                                        style="visibility: hidden;">
                                                        <div class="simplebar-scrollbar"
                                                            style="width: 0px; display: none;">
                                                        </div>
                                                    </div>
                                                    <div class="simplebar-track simplebar-vertical"
                                                        style="visibility: visible;">
                                                        <div class="simplebar-scrollbar"
                                                            style="height: 194px; transform: translate3d(0px, 0px, 0px); display: block;">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-body" v-if="cargandoMiembros === 1">
                                                <h5 class="card-title placeholder-glow">
                                                    <span class="placeholder col-9"></span>
                                                </h5>
                                                <p class="card-text placeholder-glow">
                                                    <span class="placeholder col-12"></span>
                                                </p>
                                            </div>
                                            <!-- end card body -->
                                        </div>
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title mb-0 flex-grow-1">Verificación</h4>
                                            </div>
                                            <div class="card-body pt-0">
                                                <ul class="list-group list-group-flush border-dashed">
                                                    {{-- <li class="list-group-item ps-0">
                                                    <div class="row align-items-center g-3">
                                                        <div class="col-auto">
                                                            <div class="avatar-sm p-1 py-2 h-auto bg-light rounded-3 shadow">
                                                                <div class="text-center">
                                                                    <h5 class="mb-0 fs-13" v-text="convertirADosDigitos(confirmaciones.diaCrea)"></h5>
                                                                    <div class="text-muted" v-text="confirmaciones.mesCrea"></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <h5 class="text-muted mt-0 mb-1 fs-13" v-text="convertirHora(confirmaciones.horaCrea)">12:00 am</h5>
                                                            <a href="#" class="text-reset fs-14 mb-0">Creación</a>
                                                        </div>
                                                    </div>
                                                </li> --}}
                                                    {{-- <li class="list-group-item ps-0" v-if="confirmaciones.diaOkComercial">
                                                    <div class="row align-items-center g-3">
                                                        <div class="col-auto">
                                                            <div class="avatar-sm p-1 py-2 h-auto bg-light rounded-3 shadow">
                                                                <div class="text-center">
                                                                    <h5 class="mb-0 fs-13" v-text="convertirADosDigitos(confirmaciones.diaOkComercial)">25</h5>
                                                                    <div class="text-muted" v-text="confirmaciones.mesOkComercial">Tue</div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <h5 class="text-muted mt-0 mb-1 fs-13" v-text="convertirHora(confirmaciones.horaOkComercial)">12:00 am</h5>
                                                            <a href="#" class="text-reset fs-14 mb-0">Ok Comercial</a>
                                                        </div>
                                                    </div>
                                                </li> --}}
                                                    {{-- <li class="list-group-item ps-0" v-if="confirmaciones.diaOkTecnico">
                                                    <div class="row align-items-center g-3">
                                                        <div class="col-auto">
                                                            <div class="avatar-sm p-1 py-2 h-auto bg-light rounded-3 shadow">
                                                                <div class="text-center">
                                                                    <h5 class="mb- fs-13" v-text="convertirADosDigitos(confirmaciones.diaOkTecnico)">25</h5>
                                                                    <div class="text-muted" v-text="confirmaciones.mesOkTecnico">Tue</div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <h5 class="text-muted mt-0 mb-1 fs-13">@{{ convertirHora(confirmaciones.horaOkTecnico) }}</h5>
                                                            <a href="#" class="text-reset fs-14 mb-0">Ok Técnico</a>
                                                        </div>
                                                    </div>
                                                </li> --}}
                                                </ul><!-- end -->
                                            </div>
                                            <!-- end card body -->
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <!-- end tab pane -->
                            <div class="tab-pane fade" id="project-productos" role="tabpanel">
                                <div class="card">
                                    <div id="div_detalles_f" class="card">
                                        <div class="card-body border-bottom-dashed border-bottom">
                                            <h6 class="border-bottom-dashed border-bottom pb-2 mb-3">Detalles *</h6>
                                            <div class="row mb-3">
                                                <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                    <label class="form-label" for="">Producto</label>
                                                    <input class="form-control accion" id="txt_direccionProspecto"
                                                        v-model="registro.direccionProspecto"
                                                        placeholder="Ingrese producto" type="text" name="company">
                                                </div>
                                                <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                    <label class="form-label" for="">Tipo</label>
                                                    <input class="form-control accion" id="txt_direccionProspecto"
                                                        v-model="registro.direccionProspecto" placeholder="Ingrese tipo"
                                                        type="text" name="company">
                                                </div>
                                                <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                    <label class="form-label" for="">Precio</label>
                                                    <input class="form-control accion" id="txt_direccionProspecto"
                                                        v-model="registro.direccionProspecto"
                                                        placeholder="Ingrese precio" type="number" name="company">
                                                </div>
                                                <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                    <label class="form-label" for="">Cantidad</label>
                                                    <input class="form-control accion" id="txt_direccionProspecto"
                                                        v-model="registro.direccionProspecto"
                                                        placeholder="Ingrese cantidad" type="number" name="company">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                    <label class="form-label" for="">Largo</label>
                                                    <input class="form-control accion" id="txt_direccionProspecto"
                                                        v-model="registro.direccionProspecto"
                                                        placeholder="Ingrese largo" type="text" name="company">
                                                </div>
                                                <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                    <label class="form-label" for="">Alto</label>
                                                    <input class="form-control accion" id="txt_direccionProspecto"
                                                        v-model="registro.direccionProspecto" placeholder="Ingrese alto"
                                                        type="text" name="company">
                                                </div>
                                                <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                    <label class="form-label" for="">Area</label>
                                                    <input class="form-control accion" id="txt_direccionProspecto"
                                                        v-model="registro.direccionProspecto" placeholder="Ingrese area"
                                                        type="number" name="company">
                                                </div>
                                                <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                    <label>Precio m2</label>
                                                    <div class="input-group">
                                                        <input type="text" class="form-control"
                                                            placeholder="Ingrese precio">
                                                        <span class="input-group-text">$/m2</i></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-footer" style="text-align: right">
                                            <button class="btn btn-sm btn-success " @click="Crear()"><i
                                                    class="fas fa-save"></i>&nbsp;Guardar</button>
                                        </div>
                                    </div>
                                    {{-- ------------------------------------------------------------------------- --}}
                                    <div class="team-list list-view-filter">
                                        <div class="card team-box">
                                            <div class="card-body px-4">
                                                <div class="row align-items-center team-row">
                                                    <div class="row">
                                                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                                                            <strong>Item</strong>
                                                            <span>1</span>
                                                        </div>
                                                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                                                            <strong>Serie</strong>
                                                            <span>FACHADA FLOTADA SISTEMA CW50</span>
                                                        </div>
                                                    </div>
                                                    <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                                                            <strong>Tipo</strong>
                                                            <span>FF-1:FF-2</span>
                                                        </div>
                                                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                                                            <strong>Ubicación</strong>
                                                            <span>Piso 3 a piso 3 parcial</span>
                                                        </div>
                                                    </div>
                                                    <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                            <strong>Largo</strong>
                                                            <span>4.320 X</span>
                                                        </div>
                                                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                            <strong>Alto</strong>
                                                            <span>23.310</span>
                                                        </div>
                                                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                            <strong>Cantidad</strong>
                                                            <span>1</span>
                                                        </div>
                                                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                            <strong>Area</strong>
                                                            <span>100,70</span>
                                                        </div>
                                                    </div>
                                                    <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                                        <div class="col-3">
                                                            <strong>Precio Unitario</strong>
                                                        </div>
                                                        <div class="col-9">
                                                            <span>$ 99.745.478</span>
                                                        </div>
                                                        <div class="col-3">
                                                            <strong>Precio total</strong>
                                                        </div>
                                                        <div class="col-3">
                                                            <span>$ 99.745.478</span>
                                                        </div>
                                                        <div class="col-3">
                                                            <strong>Precio $/m2</strong>
                                                        </div>
                                                        <div class="col-3">
                                                            <span>$ 990.529</span>
                                                        </div>
                                                    </div>
                                                    <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                            <strong>Vidrio</strong>
                                                        </div>
                                                        <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                                                            <span>LAMINADO CRUDO 4MM INC + PVB 0.38 INC + 4MM INC, LAMINADO
                                                                CRUDO INCOLORO 4MM + PVB
                                                                TRASLUCENT WHITE 0.38 + INCOLORO 4MM BPM</span>
                                                        </div>
                                                    </div>
                                                    <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                            <strong>Descripción</strong>
                                                        </div>
                                                        <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                                                            <span>[4270X52112] FACHADA FLOTADA SERIE CW50 CON (176) FIJOS Y
                                                                (36)
                                                                CORREDERAS TOSCANA
                                                                DISEÑO
                                                                (XO) CON ENGANCHE SENCILLO CINTA X UNA CARA Y ASEO</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card team-box">
                                            <div class="card-body px-4">
                                                <div class="row align-items-center team-row">
                                                    <div class="row">
                                                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                                                            <strong>Item</strong>
                                                            <span>2</span>
                                                        </div>
                                                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                                                            <strong>Serie</strong>
                                                            <span>FACHADA FLOTADA SISTEMA CW50</span>
                                                        </div>
                                                    </div>
                                                    <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                                                            <strong>Tipo</strong>
                                                            <span>FF-3:FF-4</span>
                                                        </div>
                                                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                                                            <strong>Ubicación</strong>
                                                            <span>Piso 3 a piso 3 parcial</span>
                                                        </div>
                                                    </div>
                                                    <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                            <strong>Largo</strong>
                                                            <span>4.320 X</span>
                                                        </div>
                                                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                            <strong>Alto</strong>
                                                            <span>23.310</span>
                                                        </div>
                                                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                            <strong>Cantidad</strong>
                                                            <span>1</span>
                                                        </div>
                                                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                            <strong>Area</strong>
                                                            <span>100,70</span>
                                                        </div>
                                                    </div>
                                                    <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                                        <div class="col-3">
                                                            <strong>Precio Unitario</strong>
                                                        </div>
                                                        <div class="col-9">
                                                            <span>$ 96.744.038</span>
                                                        </div>
                                                        <div class="col-3">
                                                            <strong>Precio total</strong>
                                                        </div>
                                                        <div class="col-3">
                                                            <span>$ 96.744.038</span>
                                                        </div>
                                                        <div class="col-3">
                                                            <strong>Precio $/m2</strong>
                                                        </div>
                                                        <div class="col-3">
                                                            <span>$ 960.723</span>
                                                        </div>
                                                    </div>
                                                    <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                            <strong>Vidrio</strong>
                                                        </div>
                                                        <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                                                            <span>LAMINADO CRUDO 4MM INC + PVB 0.38 INC + 4MM INC, LAMINADO
                                                                CRUDO INCOLORO 4MM + PVB
                                                                TRASLUCENT WHITE 0.38 + INCOLORO 4MM BPM</span>
                                                        </div>
                                                    </div>
                                                    <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                            <strong>Descripción</strong>
                                                        </div>
                                                        <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                                                            <span>[4270X52112] FACHADA FLOTADA SERIE CW50 CON (176) FIJOS Y
                                                                (36)
                                                                CORREDERAS TOSCANA
                                                                DISEÑO
                                                                (XO) CON ENGANCHE SENCILLO CINTA X UNA CARA Y ASEO</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- ----------------------------------------------------------------------------------------- --}}
                                </div>
                            </div>
                            <!-- end tab pane -->
                            <div class="tab-pane fade" id="project-resumenEditar" role="tabpanel">
                                <div class="team-list list-view-filter" id="resumen_ver">
                                    <div class="card team-box">
                                        <div class="card-header mb-0 flex-grow-1">
                                            <div class="row">
                                                <div class="col-9">
                                                    <h4 class="card-title mb-0 flex-grow-1">Resumen</h4>
                                                </div>
                                                <div class="col-xs-3 col-sm-3	col-md-3 col-lg-3"
                                                    style="float: left;text-align:right;">
                                                    <button style="" class="btn btn-sm btn-soft-warning"
                                                        @click="EditarResumen()"
                                                        v-if="(botonMostrar=='Ver' && (Tipouser == 'admin' || Tipouser == 'juridica' ))">
                                                        <i class="ri-pencil-line align-middle"></i>&nbsp;Editar Resumen
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body px-4 mt-2" hidden>
                                        </div>
                                        <div class="card-body px-4 text-muted mt-2">
                                            <div class="align-items-center team-row">
                                                <div class="row border-bottom-dashed border-bottom pb-2 mb-3"
                                                    v-if="visualizarResumen.modalidadCt != ''">
                                                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                                                        <strong>Modalidad CT</strong>
                                                    </div>
                                                    <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8">
                                                        <span v-html="visualizarResumen.modalidadCt"></span>
                                                    </div>
                                                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                                                        <strong>Cláusula</strong>
                                                        <p v-html="visualizarResumen.clausulaModalidadCt"></p>
                                                    </div>
                                                </div>
                                                <div class="row border-bottom-dashed border-bottom pb-2 mb-3"
                                                    v-if="visualizarResumen.valor != ''">
                                                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                                                        <strong>Valor</strong>
                                                    </div>
                                                    <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8">
                                                        <span v-html="visualizarResumen.valor"></span>
                                                    </div>
                                                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                                                        <strong>Cláusula</strong>
                                                        <p v-html="visualizarResumen.clausulaValor"></p>
                                                    </div>
                                                </div>
                                                <div class="row border-bottom-dashed border-bottom pb-2 mb-3"
                                                    v-if="visualizarResumen.formaPago != ''">
                                                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                                                        <strong>Forma de Pago</strong>
                                                    </div>
                                                    <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8">
                                                        <span v-html="visualizarResumen.formaPago"></span>
                                                    </div>
                                                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                                                        <strong>Cláusula</strong>
                                                        <p v-html="visualizarResumen.clausulaFormaPago"></p>
                                                    </div>
                                                </div>
                                                <div class="row border-bottom-dashed border-bottom pb-2 mb-3"
                                                    v-if="visualizarResumen.plazo != ''">
                                                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                                                        <strong>Plazo</strong>
                                                    </div>
                                                    <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8">
                                                        <span v-html="visualizarResumen.plazo"></span>
                                                    </div>
                                                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                                                        <strong>Cláusula</strong>
                                                        <p v-html="visualizarResumen.clausulaPlazo"></p>
                                                    </div>
                                                </div>
                                                <div class="row border-bottom-dashed border-bottom pb-2 mb-3"
                                                    v-if="visualizarResumen.multas != ''">
                                                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                                                        <strong>Multas</strong>
                                                    </div>
                                                    <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8">
                                                        <span v-html="visualizarResumen.multas"></span>
                                                    </div>
                                                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                                                        <strong>Cláusula</strong>
                                                        <p v-html="visualizarResumen.clausulaMultas"></p>
                                                    </div>
                                                </div>
                                                <div class="row border-bottom-dashed border-bottom pb-2 mb-3"
                                                    v-if="visualizarResumen.penal != ''">
                                                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                                                        <strong>Cláusula Penal</strong>
                                                    </div>
                                                    <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8">
                                                        <span v-html="visualizarResumen.penal"></span>
                                                    </div>
                                                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                                                        <strong>Cláusula</strong>
                                                        <p v-html="visualizarResumen.clausulaPenal"></p>
                                                    </div>
                                                </div>
                                                <div class="row border-bottom-dashed border-bottom pb-2 mb-3"
                                                    v-if="visualizarResumen.garantias != ''">
                                                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                                                        <strong>Garantías y/o Pólizas</strong>
                                                    </div>
                                                    <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8">
                                                        <span v-html="visualizarResumen.garantias"></span>
                                                    </div>
                                                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                                                        <strong>Cláusula</strong>
                                                        <p v-html="visualizarResumen.clausulaGarantias"></p>
                                                    </div>
                                                </div>
                                                <div class="card d-flex justify-content-center align-items-center"
                                                    v-if="visualizarResumen.modalidadCt == '' && visualizarResumen.valor == '' && visualizarResumen.formaPago == '' && visualizarResumen.plazo == '' && visualizarResumen.multas == '' && visualizarResumen.penal == '' && visualizarResumen.garantias == ''">
                                                    <lord-icon src="https://cdn.lordicon.com/msoeawqm.json"
                                                        trigger="loop"colors="primary:#121331,secondary:#08a88a"
                                                        style="width:80px;height:80px"></lord-icon>
                                                    <h6 class="pb-2">No se ha encontrado Resumen</h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- NO UTILIZAR --}}
                                <div class="row" id="resumen_editarrr" style="display: none">
                                    {{-- //// email --}}
                                    <div class="card" :class="VisualizarContratoR === true ? 'col-md-2' : 'col-md-3'"
                                        style="height: auto;overflow: hidden;">
                                        <div class="card-header">
                                            <button type="button" class="btn btn-soft-info btn-icon btn-sm fs-16  "
                                                @click="VisualizarContratoResumen()"
                                                v-show="VisualizarContratoR == false">
                                                <i class="fa-solid fa-eye"></i>
                                            </button>
                                            <h4 class="card-title mb-0 flex-grow-1">Items</h4>
                                        </div>
                                        <div class="mail-list mt-3">
                                            <a href="#v-pills-1" aria-controls="v-pills-1" class="resumenop v1 active"
                                                @click="toggleActive('v1','v-pills-1')">
                                                <i class="me-3 align-middle fw-medium"></i><span
                                                    class="mail-list-link">Modalidad Ct</span>
                                            </a>
                                            <a href="#v-pills-2" aria-controls="v-pills-2" class="resumenop v2"
                                                @click="toggleActive('v2','v-pills-2')">
                                                <i class="me-3 align-middle fw-medium"></i></i><span
                                                    class="mail-list-link">Valor</span>
                                            </a>
                                            <a href="#v-pills-3" aria-controls="v-pills-3" class="resumenop v3"
                                                @click="toggleActive('v3','v-pills-3')">
                                                <i class="me-3 align-middle fw-medium"></i><span
                                                    class="mail-list-link">Forma de pago</span>
                                            </a>
                                            <a href="#v-pills-4" aria-controls="v-pills-4" class="resumenop v4"
                                                @click="toggleActive('v4','v-pills-4')">
                                                <i class="me-3 align-middle fw-medium"></i><span
                                                    class="mail-list-link">Plazo</span>
                                            </a>
                                            <a href="#v-pills-5" aria-controls="v-pills-5" class="resumenop v5"
                                                @click="toggleActive('v5','v-pills-5')">
                                                <i class="me-3 align-middle fw-medium"></i><span
                                                    class="mail-list-link">Multas</span>
                                            </a>
                                            <a href="#v-pills-6" aria-controls="v-pills-6" class="resumenop v6"
                                                @click="toggleActive('v6','v-pills-6')">
                                                <i class="me-3 align-middle fw-medium"></i><span
                                                    class="mail-list-link">Cláusila Penal</span>
                                            </a>
                                            <a href="#v-pills-7" aria-controls="v-pills-7" class="resumenop v7"
                                                @click="toggleActive('v7','v-pills-7')">
                                                <i class="me-3 align-middle fw-medium"></i><span
                                                    class="mail-list-link">Garantias y/o Pólizas</span>
                                            </a>
                                            {{-- <a href="#"><i class="ri-price-tag-3-fill me-3 align-middle fw-medium"></i><span class="mail-list-link">Important</span></a> --}}
                                        </div>
                                    </div>
                                    <div :class="VisualizarContratoR === true ? 'col-md-4' : 'col-md-9'"
                                        style="height: auto;overflow: hidden;position: relative;top:-4px; padding-left: 3px; padding-right: 3px">
                                        {{-- <div class="tab-pane fade active show resumentext" id="v-pills-1" role="tabpanel" aria-labelledby="v-pills-1-tab">
                                            <div class="card container-fluid mt-1">
                                                <div class="card-header">
                                                    <h4 class="card-title mb-0 flex-grow-1">Resumen</h4>
                                                </div>
                                                <div class="card-body mt-1">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="project-title-input">Cláusula  <span class="msg_cargando"></span></label>
                                                        <input type="text" id="txt_cl_modalidad" class="form-control accioncl" id="project-title-input" placeholder="Ingrese la Cláusula" v-model="registroResumen.clausulaModalidadCt">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Resumen</label>
                                                        <div id="modalidad-ckeditor-classicccc"></div>
                                                    </div>
                                                </div>
                                                <div class="card-footer" style="text-align: right;">
                                                    <button class="btn btn-sm btn-success" @click="ActualizarResumen()"><i class="fas fa-save"></i>&nbsp;Guardar</button>
                                                </div>
                                                <!-- end card body -->
                                            </div>
                                        </div>
                                        <div class="tab-pane  resumentext" id="v-pills-2" role="tabpanel" aria-labelledby="v-pills-2-tab" >
                                            <div class="card container-fluid mt-1">
                                                <div class="card-header">
                                                    <h4 class="card-title mb-0 flex-grow-1">Resumen</h4>
                                                </div>
                                                <div class="card-body mt-1">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="project-title-input">Cláusula <span class="msg_cargando"></span></label>
                                                        <input type="text" id="txt_cl_valor" class="form-control accioncl" id="project-title-input" placeholder="Ingrese la Cláusula" v-model="registroResumen.clausulaValor">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Resumen</label>
                                                        <div id="valor-ckeditor-classic" ></div>
                                                    </div>
                                                </div>
                                                <div class="card-footer" style="text-align: right;">
                                                    <button class="btn btn-sm btn-success" @click="ActualizarResumen()"><i class="fas fa-save"></i>&nbsp;Guardar</button>
                                                </div>
                                                <!-- end card body -->
                                            </div>
                                        </div>
                                        <div class="tab-pane resumentext" id="v-pills-3" role="tabpanel" aria-labelledby="v-pills-3-tab" >
                                            <div class="card container-fluid mt-1">
                                                <div class="card-header">
                                                    <h4 class="card-title mb-0 flex-grow-1">Resumen</h4>
                                                </div>
                                                <div class="card-body mt-1">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="project-title-input">Cláusula <span class="msg_cargando"></span></label>
                                                        <input type="text" id="txt_cl_forma"  class="form-control accioncl" id="project-title-input" placeholder="Ingrese la Cláusula" v-model="registroResumen.clausulaFormaPago">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Resumen</label>
                                                        <div id="forma-ckeditor-classic" ></div>
                                                    </div>
                                                </div>
                                                <div class="card-footer" style="text-align: right;">
                                                    <button class="btn btn-sm btn-success" @click="ActualizarResumen()"><i class="fas fa-save"></i>&nbsp;Guardar</button>
                                                </div>
                                                <!-- end card body -->
                                            </div>
                                        </div>
                                        <div class="tab-pane resumentext" id="v-pills-4" role="tabpanel" aria-labelledby="v-pills-4-tab" >
                                            <div class="card container-fluid mt-1">
                                                <div class="card-header">
                                                    <h4 class="card-title mb-0 flex-grow-1">Resumen</h4>
                                                </div>
                                                <div class="card-body mt-1">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="project-title-input">Cláusula <span class="msg_cargando"></span></label>
                                                        <input type="text" id="txt_cl_plazo"  class="form-control accioncl" id="project-title-input" placeholder="Ingrese la Cláusula" v-model="registroResumen.clausulaPlazo">
                                                        <div class="row mt-3" hidden>
                                                            <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6  mb-3">
                                                                <label class="form-label" >Fecha Inicio</label>
                                                                <input class="form-control accion"  v-model="registro.fechaCrea"
                                                                    type="date" >
                                                            </div>
                                                            <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6  mb-3">
                                                                <label class="form-label" >Fecha Fin</label>
                                                                <input class="form-control accion"  v-model="registro.fechaFin"
                                                                    type="date" >
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Resumen</label>
                                                        <div id="plazo-ckeditor-classic" ></div>
                                                    </div>
                                                </div>
                                                <div class="card-footer" style="text-align: right;">
                                                    <button class="btn btn-sm btn-success" @click="ActualizarResumen()"><i class="fas fa-save"></i>&nbsp;Guardar</button>
                                                </div>
                                                <!-- end card body -->
                                            </div>
                                        </div>
                                        <div class="tab-pane  resumentext" id="v-pills-5" role="tabpanel" aria-labelledby="v-pills-5-tab" >
                                                <div class="card container-fluid mt-1">
                                                    <div class="card-header">
                                                        <h4 class="card-title mb-0 flex-grow-1">Resumen</h4>
                                                    </div>
                                                    <div class="card-body mt-1">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="project-title-input">Cláusula <span class="msg_cargando"></span></label>
                                                            <input type="text" id="txt_cl_nultas"  class="form-control accioncl" id="project-title-input" placeholder="Ingrese la Cláusula" v-model="registroResumen.clausulaMultas">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Resumen</label>
                                                            <div id="multas-ckeditor-classic" ></div>
                                                        </div>
                                                    </div>
                                                    <div class="card-footer" style="text-align: right;">
                                                        <button class="btn btn-sm btn-success" @click="ActualizarResumen()" ><i class="fas fa-save"></i>&nbsp;Actualizar</button>
                                                    </div>
                                                    <!-- end card body -->
                                                </div>
                                        </div>
                                        <div class="tab-pane  resumentext" id="v-pills-6" role="tabpanel" aria-labelledby="v-pills-6-tab" >
                                                <div class="card container-fluid mt-1">
                                                    <div class="card-header">
                                                        <h4 class="card-title mb-0 flex-grow-1">Resumen</h4>
                                                    </div>
                                                    <div class="card-body mt-1">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="project-title-input">Cláusula  <span class="msg_cargando"></span></label>
                                                            <input type="text" id="txt_cl_penal" class="form-control accioncl" id="project-title-input" placeholder="Ingrese la Cláusula" v-model="registroResumen.clausulaPenal">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Resumen</label>
                                                            <div id="clapenal-ckeditor-classic" ></div>
                                                        </div>
                                                    </div>
                                                    <div class="card-footer" style="text-align: right;">
                                                        <button class="btn btn-sm btn-success" @click="ActualizarResumen()" ><i class="fas fa-save"></i>&nbsp;Guardar</button>
                                                    </div>
                                                    <!-- end card body -->
                                                </div>
                                        </div>
                                        <div class="tab-pane resumentext" id="v-pills-7" role="tabpanel" aria-labelledby="v-pills-7-tab" >
                                                <div class="card container-fluid mt-1">
                                                    <div class="card-header">
                                                        <h4 class="card-title mb-0 flex-grow-1">Resumen</h4>
                                                    </div>
                                                    <div class="card-body mt-1">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="project-title-input">Cláusula <span class="msg_cargando"></span></label>
                                                            <input type="text" id="txt_cl_garantia" class="form-control accioncl" id="project-title-input" placeholder="Ingrese la Cláusula" v-model="registroResumen.clausulaGarantias">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Resumen</label>
                                                            <div id="garantia-ckeditor-classic" ></div>
                                                        </div>
                                                    </div>
                                                    <div class="card-footer" style="text-align: right;">
                                                        <button class="btn btn-sm btn-success" @click="ActualizarResumen()" ><i class="fas fa-save"></i>&nbsp;Guardar</button>
                                                    </div>
                                                    <!-- end card body -->
                                                </div>
                                        </div>   --}}
                                    </div>
                                    <div class="card tab-pane"
                                        :class="VisualizarContratoR === true ? 'col-md-6' : 'col-md-4'"
                                        v-show="VisualizarContratoR === true" style="height: auto;overflow: hidden;">
                                        <div class="row p-1 mb-1 pb-2 border-bottom border-bottom-dashed">
                                            <button type="button"
                                                class="btn btn-soft-danger btn-icon btn-sm fs-16 close-btn-email"
                                                id="close-btn-email" @click="ocultarVisorContrato()"
                                                v-show="VisualizarContratoR == true">
                                                <i class="ri-close-fill align-bottom"></i>
                                            </button>
                                        </div>
                                        <div class="p-1 d-flex flex-column h-100">
                                            <iframe id="frame_legalll" src="" frameborder="0"
                                                style="width:100% !important;height: 700px;"></iframe>
                                        </div>
                                    </div>
                                    {{-- //// end mail --}}
                                    {{-- <div  class="card tab-content  col-md-12"  v-show="VisualizarContratoR==true">
                                    <div class="card-header">
                                    </div>
                                    <div class="card-body">
                                        <iframe id="frame_legal" src="" frameborder="0" 
                                        style="width:100% !important;height: 100%;"></iframe>
                                    </div>
                                </div> --}}
                                    <div class="card" :class="VisualizarContratoR === true ? 'col-md-3' : 'col-md-3'">
                                        {{-- <div class="card-header">
                                        <div class="row">
                                            <div class="col-9">
                                                <h4 class="card-title mb-0 flex-grow-1">Items &nbsp; <button class="btn " @click="VisualizarContratoResumen()" title="ver contrato" v-show="VisualizarContratoR === false"><i class="fa-solid fa-eye"></i></button> &nbsp;  <button class="btn " title="ocultar visor contrato" @click="ocultarVisorContrato()" v-show="VisualizarContratoR === true"><i class="fa-solid fa-eye-slash" ></i>&nbsp;</button></h4>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="col-md-12">
                                            <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                                <a  class="nav-link mb-2 active" id="v-pills-1-tab" data-bs-toggle="pill" href="#v-pills-1" role="tab" aria-controls="v-pills-1" aria-selected="true">Modalidad CT</a>
                                                <a class="nav-link mb-2" id="v-pills-2-tab" data-bs-toggle="pill" href="#v-pills-2" role="tab" aria-controls="v-pills-2" aria-selected="false" tabindex="-1">Valor</a>
                                                <a class="nav-link mb-2" id="v-pills-3-tab" data-bs-toggle="pill" href="#v-pills-3" role="tab" aria-controls="v-pills-3" aria-selected="false" tabindex="-1">Forma de Pago</a>
                                                <a class="nav-link mb-2" id="v-pills-4-tab" data-bs-toggle="pill" href="#v-pills-4" role="tab" aria-controls="v-pills-4" aria-selected="false" tabindex="-1">Plazo</a>
                                                <a class="nav-link mb-2" id="v-pills-5-tab" data-bs-toggle="pill" href="#v-pills-5" role="tab" aria-controls="v-pills-5" aria-selected="true">Multas</a>
                                                <a class="nav-link mb-2" id="v-pills-6-tab" data-bs-toggle="pill" href="#v-pills-6" role="tab" aria-controls="v-pills-6" aria-selected="false" tabindex="-1">Cláusula Penal</a>
                                                <a class="nav-link mb-2" id="v-pills-7-tab" data-bs-toggle="pill" href="#v-pills-7" role="tab" aria-controls="v-pills-7" aria-selected="false" tabindex="-1">Garantias y/o Pólizas</a>
                                            </div>
                                        </div>
                                    </div> --}}
                                    </div>
                                    {{-- /// visualizar --}}
                                    <div :class="VisualizarContratoR === true ? 'col-md-9' : 'col-md-9'">
                                        <div class="tab-content text-muted mt-4 mt-md-0" id="v-pills-tabContent">
                                            {{-- <div class="tab-pane fade active show" id="v-pills-1" role="tabpanel" aria-labelledby="v-pills-1-tab">
                                            <div class="card container-fluid mt-1">
                                                <div class="card-header">
                                                    <h4 class="card-title mb-0 flex-grow-1">Resumen</h4>
                                                </div>
                                                <div class="card-body mt-1">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="project-title-input">Cláusula  <span class="msg_cargando"></span></label>
                                                        <input type="text" id="txt_cl_modalidad" class="form-control accioncl" id="project-title-input" placeholder="Ingrese la Cláusula" v-model="registroResumen.clausulaModalidadCt">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Resumen</label>
                                                        <div id="modalidad-ckeditor-classic"></div>
                                                    </div>
                                                </div>
                                                <div class="card-footer" style="text-align: right;">
                                                    <button class="btn btn-sm btn-success" @click="ActualizarResumen()"><i class="fas fa-save"></i>&nbsp;Guardar</button>
                                                </div>
                                                <!-- end card body -->
                                            </div>
                                        </div>
                                        <div class="tab-pane " id="v-pills-2" role="tabpanel" aria-labelledby="v-pills-2-tab">
                                            <div class="card container-fluid mt-1">
                                                <div class="card-header">
                                                    <h4 class="card-title mb-0 flex-grow-1">Resumen</h4>
                                                </div>
                                                <div class="card-body mt-1">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="project-title-input">Cláusula <span class="msg_cargando"></span></label>
                                                        <input type="text" id="txt_cl_valor" class="form-control accioncl" id="project-title-input" placeholder="Ingrese la Cláusula" v-model="registroResumen.clausulaValor">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Resumen</label>
                                                        <div id="valor-ckeditor-classic" ></div>
                                                    </div>
                                                </div>
                                                <div class="card-footer" style="text-align: right;">
                                                    <button class="btn btn-sm btn-success" @click="ActualizarResumen()"><i class="fas fa-save"></i>&nbsp;Guardar</button>
                                                </div>
                                                <!-- end card body -->
                                            </div>
                                        </div>
                                        <div class="tab-pane " id="v-pills-3" role="tabpanel" aria-labelledby="v-pills-3-tab">
                                            <div class="card container-fluid mt-1">
                                                <div class="card-header">
                                                    <h4 class="card-title mb-0 flex-grow-1">Resumen</h4>
                                                </div>
                                                <div class="card-body mt-1">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="project-title-input">Cláusula <span class="msg_cargando"></span></label>
                                                        <input type="text" id="txt_cl_forma"  class="form-control accioncl" id="project-title-input" placeholder="Ingrese la Cláusula" v-model="registroResumen.clausulaFormaPago">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Resumen</label>
                                                        <div id="forma-ckeditor-classic" ></div>
                                                    </div>
                                                </div>
                                                <div class="card-footer" style="text-align: right;">
                                                    <button class="btn btn-sm btn-success" @click="ActualizarResumen()"><i class="fas fa-save"></i>&nbsp;Guardar</button>
                                                </div>
                                                <!-- end card body -->
                                            </div>
                                        </div>
                                        <div class="tab-pane " id="v-pills-4" role="tabpanel" aria-labelledby="v-pills-4-tab">
                                            <div class="card container-fluid mt-1">
                                                <div class="card-header">
                                                    <h4 class="card-title mb-0 flex-grow-1">Resumen</h4>
                                                </div>
                                                <div class="card-body mt-1">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="project-title-input">Cláusula <span class="msg_cargando"></span></label>
                                                        <input type="text" id="txt_cl_plazo"  class="form-control accioncl" id="project-title-input" placeholder="Ingrese la Cláusula" v-model="registroResumen.clausulaPlazo">
                                                        <div class="row mt-3" hidden>
                                                            <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6  mb-3">
                                                                <label class="form-label" >Fecha Inicio</label>
                                                                <input class="form-control accion"  v-model="registro.fechaCrea"
                                                                    type="date" >
                                                            </div>
                                                            <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6  mb-3">
                                                                <label class="form-label" >Fecha Fin</label>
                                                                <input class="form-control accion"  v-model="registro.fechaFin"
                                                                    type="date" >
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Resumen</label>
                                                        <div id="plazo-ckeditor-classic" ></div>
                                                    </div>
                                                </div>
                                                <div class="card-footer" style="text-align: right;">
                                                    <button class="btn btn-sm btn-success" @click="ActualizarResumen()"><i class="fas fa-save"></i>&nbsp;Guardar</button>
                                                </div>
                                                <!-- end card body -->
                                            </div>
                                        </div>
                                        <div class="tab-pane " id="v-pills-5" role="tabpanel" aria-labelledby="v-pills-5-tab">
                                                <div class="card container-fluid mt-1">
                                                    <div class="card-header">
                                                        <h4 class="card-title mb-0 flex-grow-1">Resumen</h4>
                                                    </div>
                                                    <div class="card-body mt-1">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="project-title-input">Cláusula <span class="msg_cargando"></span></label>
                                                            <input type="text" id="txt_cl_nultas"  class="form-control accioncl" id="project-title-input" placeholder="Ingrese la Cláusula" v-model="registroResumen.clausulaMultas">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Resumen</label>
                                                            <div id="multas-ckeditor-classic" ></div>
                                                        </div>
                                                    </div>
                                                    <div class="card-footer" style="text-align: right;">
                                                        <button class="btn btn-sm btn-success" @click="ActualizarResumen()" ><i class="fas fa-save"></i>&nbsp;Actualizar</button>
                                                    </div>
                                                    <!-- end card body -->
                                                </div>
                                        </div>
                                        <div class="tab-pane " id="v-pills-6" role="tabpanel" aria-labelledby="v-pills-6-tab">
                                                <div class="card container-fluid mt-1">
                                                    <div class="card-header">
                                                        <h4 class="card-title mb-0 flex-grow-1">Resumen</h4>
                                                    </div>
                                                    <div class="card-body mt-1">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="project-title-input">Cláusula  <span class="msg_cargando"></span></label>
                                                            <input type="text" id="txt_cl_penal" class="form-control accioncl" id="project-title-input" placeholder="Ingrese la Cláusula" v-model="registroResumen.clausulaPenal">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Resumen</label>
                                                            <div id="clapenal-ckeditor-classic" ></div>
                                                        </div>
                                                    </div>
                                                    <div class="card-footer" style="text-align: right;">
                                                        <button class="btn btn-sm btn-success" @click="ActualizarResumen()" ><i class="fas fa-save"></i>&nbsp;Guardar</button>
                                                    </div>
                                                    <!-- end card body -->
                                                </div>
                                        </div>
                                        <div class="tab-pane " id="v-pills-7" role="tabpanel" aria-labelledby="v-pills-7-tab">
                                                <div class="card container-fluid mt-1">
                                                    <div class="card-header">
                                                        <h4 class="card-title mb-0 flex-grow-1">Resumen</h4>
                                                    </div>
                                                    <div class="card-body mt-1">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="project-title-input">Cláusula <span class="msg_cargando"></span></label>
                                                            <input type="text" id="txt_cl_garantia" class="form-control accioncl" id="project-title-input" placeholder="Ingrese la Cláusula" v-model="registroResumen.clausulaGarantias">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Resumen</label>
                                                            <div id="garantia-ckeditor-classic" ></div>
                                                        </div>
                                                    </div>
                                                    <div class="card-footer" style="text-align: right;">
                                                        <button class="btn btn-sm btn-success" @click="ActualizarResumen()" ><i class="fas fa-save"></i>&nbsp;Guardar</button>
                                                    </div>
                                                    <!-- end card body -->
                                                </div>
                                        </div> --}}
                                        </div><!--  end col -->
                                    </div>
                                    {{-- /// visualizar --}}
                                    {{-- <div  >
                                    <h1>visualizar frame</h1>
                                </div> --}}
                                    {{-- <div class=" col-md-9">
                                    <div class="card-body">
                                    </div>
                                    <div class="card-footer" style="text-align: right;">
                                        <button class="btn btn-sm btn-success" @click="ActualizarResumen()" v-if="botonMostrar!='Ver'"><i class="fas fa-save"></i>&nbsp;Actualizar</button>
                                    </div>
                                </div> --}}
                                </div>
                                <div class="row" id="resumen_editar" style="">
                                    <div :class="VisualizarContratoR === true ? 'col-md-2' : 'col-md-3'"
                                        style="height: 800px; padding-inline: 0px">
                                        <div class="card card-height-100" style="padding: 0px; height: 800px">
                                            <div class="card-header align-items-center d-flex"
                                                style="padding-top: 10px; padding-bottom: 10px;">
                                                <h4 class="card-title mb-0 flex-grow-1">Criterios</h4>
                                                {{-- <div class="col-xs-10 col-sm-10	col-md-10 col-lg-10" style="float: left;text-align:right;">
                                                <button style="" class="btn btn-sm btn-success" @click="EditarContrato()" style="margin-right: 15px"><i class=" ri-check-line align-middle "></i></a>&nbsp;Guardar</button>
                                            </div> --}}
                                                <div class="dropdown">
                                                    <a class="fs-16" style="padding-bottom: 3px" href="#!"
                                                        type="button" data-bs-toggle="dropdown" aria-haspopup=""
                                                        aria-expanded="">
                                                        <i class="ri-more-2-fill align-bottom"></i>
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-end"
                                                        data-popper-placement="bottom-end"
                                                        style="position: absolute; inset: 0px 0px auto auto; margin: 0px; transform: translate(0px, 35.5556px);">
                                                        {{-- <a class="dropdown-item" href="#!">Guardar</a> --}}
                                                        <a class="dropdown-item" href="#!"
                                                            @click="VisualizarContratoResumen()"
                                                            v-show="VisualizarContratoR == false">Mostrar Contrato</a>
                                                    </div>
                                                </div>
                                            </div><!-- end card header -->
                                            <div class="card-body p-0">
                                                <div data-simplebar="init" style="height: 750px;"
                                                    class="simplebar-scrollable-y">
                                                    <div class="simplebar-wrapper" style="margin: 0px;">
                                                        <div class="simplebar-height-auto-observer-wrapper">
                                                            <div class="simplebar-height-auto-observer"></div>
                                                        </div>
                                                        <div class="simplebar-mask">
                                                            <div class="simplebar-offset"
                                                                style="right: 0px; bottom: 0px;">
                                                                <div class="simplebar-content-wrapper" tabindex="0"
                                                                    role="region" aria-label="scrollable content"
                                                                    style="height: 100%; overflow: hidden scroll;">
                                                                    <div class="simplebar-content"
                                                                        style="padding: 0px;">
                                                                        <ul class="list-unstyled chat-list chat-user-list mt-3"
                                                                            id="userList">
                                                                            <li id="contact-id-1"
                                                                                data-name="direct-message"
                                                                                class="resumen active"
                                                                                @click="verFormularioResumen(1)">
                                                                                <a href="javascript: void(0);">
                                                                                    <div
                                                                                        class="d-flex align-items-center">
                                                                                        <div
                                                                                            class="flex-grow-1 overflow-hidden">
                                                                                            <p
                                                                                                class="text-truncate mb-0 fs-14">
                                                                                                Modalidad CT</p>
                                                                                        </div>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                            <li id="contact-id-2"
                                                                                data-name="direct-message"
                                                                                class="resumen"
                                                                                @click="verFormularioResumen(2)">
                                                                                <a href="javascript: void(0);">
                                                                                    <div
                                                                                        class="d-flex align-items-center">
                                                                                        <div
                                                                                            class="flex-grow-1 overflow-hidden">
                                                                                            <p
                                                                                                class="text-truncate mb-0 fs-14">
                                                                                                Valor</p>
                                                                                        </div>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                            <li id="contact-id-3"
                                                                                data-name="direct-message"
                                                                                class="resumen"
                                                                                @click="verFormularioResumen(3)">
                                                                                <a href="javascript: void(0);">
                                                                                    <div
                                                                                        class="d-flex align-items-center">
                                                                                        <div
                                                                                            class="flex-grow-1 overflow-hidden">
                                                                                            <p
                                                                                                class="text-truncate mb-0 fs-14">
                                                                                                Forma de pago</p>
                                                                                        </div>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                            <li id="contact-id-4"
                                                                                data-name="direct-message"
                                                                                class="resumen"
                                                                                @click="verFormularioResumen(4)">
                                                                                <a href="javascript: void(0);">
                                                                                    <div
                                                                                        class="d-flex align-items-center">
                                                                                        <div
                                                                                            class="flex-grow-1 overflow-hidden">
                                                                                            <p
                                                                                                class="text-truncate mb-0 fs-14">
                                                                                                Plazo</p>
                                                                                        </div>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                            <li id="contact-id-5"
                                                                                data-name="direct-message"
                                                                                class="resumen"
                                                                                @click="verFormularioResumen(5)">
                                                                                <a href="javascript: void(0);">
                                                                                    <div
                                                                                        class="d-flex align-items-center">
                                                                                        <div
                                                                                            class="flex-grow-1 overflow-hidden">
                                                                                            <p
                                                                                                class="text-truncate mb-0 fs-14">
                                                                                                Multas</p>
                                                                                        </div>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                            <li id="contact-id-6"
                                                                                data-name="direct-message"
                                                                                class="resumen"
                                                                                @click="verFormularioResumen(6)">
                                                                                <a href="javascript: void(0);">
                                                                                    <div
                                                                                        class="d-flex align-items-center">
                                                                                        <div
                                                                                            class="flex-grow-1 overflow-hidden">
                                                                                            <p
                                                                                                class="text-truncate mb-0 fs-14">
                                                                                                Cláusula penal</p>
                                                                                        </div>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                            <li id="contact-id-7"
                                                                                data-name="direct-message"
                                                                                class="resumen"
                                                                                @click="verFormularioResumen(7)">
                                                                                <a href="javascript: void(0);">
                                                                                    <div
                                                                                        class="d-flex align-items-center">
                                                                                        <div
                                                                                            class="flex-grow-1 overflow-hidden">
                                                                                            <p
                                                                                                class="text-truncate mb-0 fs-14">
                                                                                                Garantias y/o Pólizas</p>
                                                                                        </div>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="simplebar-placeholder"
                                                            style="width: 382px; height: 570px;"></div>
                                                    </div>
                                                    <div class="simplebar-track simplebar-horizontal"
                                                        style="visibility: hidden;">
                                                        <div class="simplebar-scrollbar"
                                                            style="width: 0px; display: none;"></div>
                                                    </div>
                                                    <div class="simplebar-track simplebar-vertical"
                                                        style="visibility: visible;">
                                                        <div class="simplebar-scrollbar"
                                                            style="height: 438px; transform: translate3d(0px, 62px, 0px); display: block;">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div><!-- end cardbody -->
                                        </div>
                                    </div>
                                    <div :class="VisualizarContratoR === true ? 'col-md-4' : 'col-md-9'"
                                        style="padding-inline: 4px;">
                                        <div class="card card-height-100">
                                            <div class="card-header align-items-center d-flex"
                                                style="padding-top: 10px; padding-bottom: 10px;">
                                                <h4 class="card-title mb-0 flex-grow-1">Resumen</h4>
                                                <div class="col-xs-10 col-sm-10	col-md-10 col-lg-10"
                                                    style="float: left;text-align:right;">
                                                    <button style="" class="btn btn-sm btn-success"
                                                        @click="ActualizarResumen()"><i
                                                            class=" ri-check-line align-middle "></i></a>&nbsp;Guardar</button>
                                                </div>
                                            </div><!-- end card header -->
                                            <div class="card-body p-0">
                                                <div data-simplebar="init" style="height: 750px;"
                                                    class="simplebar-scrollable-y">
                                                    <div class="simplebar-wrapper" style="margin: 0px;">
                                                        <div class="simplebar-height-auto-observer-wrapper">
                                                            <div class="simplebar-height-auto-observer"></div>
                                                        </div>
                                                        <div class="simplebar-mask">
                                                            <div class="simplebar-offset"
                                                                style="right: 0px; bottom: 0px;">
                                                                <div class="simplebar-content-wrapper" tabindex="0"
                                                                    role="region" aria-label="scrollable content"
                                                                    style="height: 100%; overflow: hidden scroll;">
                                                                    <div class="simplebar-content"
                                                                        style="padding: 0px;">
                                                                        <div class="mt-1">
                                                                            <div class="card-body mt-1"
                                                                                style="padding-inline: 5px;">
                                                                                <div id="criterio_modalidad_ct"
                                                                                    v-show="mostrarFormularioResumen == 1">
                                                                                    <div class="mb-3">
                                                                                        <label class="form-label"
                                                                                            for="project-title-input">Cláusula
                                                                                            <span
                                                                                                class="msg_cargando"></span></label>
                                                                                        <input type="text"
                                                                                            id="txt_cl_modalidad"
                                                                                            class="form-control accioncl"
                                                                                            id="project-title-input"
                                                                                            placeholder="Ingrese la Cláusula"
                                                                                            v-model="registroResumen.clausulaModalidadCt">
                                                                                    </div>
                                                                                    <div class="mb-3">
                                                                                        <label
                                                                                            class="form-label">Resumen</label>
                                                                                        <div id="modalidad-ckeditor-classic"
                                                                                            style="height: 450px !important">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div id="criterio_valor"
                                                                                    v-show="mostrarFormularioResumen == 2">
                                                                                    <div class="mb-3">
                                                                                        <label class="form-label"
                                                                                            for="project-title-input">Cláusula
                                                                                            <span
                                                                                                class="msg_cargando"></span></label>
                                                                                        <input type="text"
                                                                                            id="txt_cl_valor"
                                                                                            class="form-control accioncl"
                                                                                            id="project-title-input"
                                                                                            placeholder="Ingrese la Cláusula"
                                                                                            v-model="registroResumen.clausulaValor">
                                                                                    </div>
                                                                                    <div class="mb-3">
                                                                                        <label
                                                                                            class="form-label">Resumen</label>
                                                                                        <div id="valor-ckeditor-classic">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div id="criterio_forma_pago"
                                                                                    v-show="mostrarFormularioResumen == 3">
                                                                                    <div class="mb-3">
                                                                                        <label class="form-label"
                                                                                            for="project-title-input">Cláusula
                                                                                            <span
                                                                                                class="msg_cargando"></span></label>
                                                                                        <input type="text"
                                                                                            id="txt_cl_forma"
                                                                                            class="form-control accioncl"
                                                                                            id="project-title-input"
                                                                                            placeholder="Ingrese la Cláusula"
                                                                                            v-model="registroResumen.clausulaFormaPago">
                                                                                    </div>
                                                                                    <div class="mb-3">
                                                                                        <label
                                                                                            class="form-label">Resumen</label>
                                                                                        <div id="forma-ckeditor-classic">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div id="criterio_plazo"
                                                                                    v-show="mostrarFormularioResumen == 4">
                                                                                    <div class="mb-3">
                                                                                        <label class="form-label"
                                                                                            for="project-title-input">Cláusula
                                                                                            <span
                                                                                                class="msg_cargando"></span></label>
                                                                                        <input type="text"
                                                                                            id="txt_cl_plazo"
                                                                                            class="form-control accioncl"
                                                                                            id="project-title-input"
                                                                                            placeholder="Ingrese la Cláusula"
                                                                                            v-model="registroResumen.clausulaPlazo">
                                                                                        <div class="row mt-3" hidden>
                                                                                            <div
                                                                                                class="col-xs-6 col-sm-6 col-md-6 col-lg-6  mb-3">
                                                                                                <label
                                                                                                    class="form-label">Fecha
                                                                                                    Inicio</label>
                                                                                                <input
                                                                                                    class="form-control accion"
                                                                                                    v-model="registro.fechaCrea"
                                                                                                    type="date">
                                                                                            </div>
                                                                                            <div
                                                                                                class="col-xs-6 col-sm-6 col-md-6 col-lg-6  mb-3">
                                                                                                <label
                                                                                                    class="form-label">Fecha
                                                                                                    Fin</label>
                                                                                                <input
                                                                                                    class="form-control accion"
                                                                                                    v-model="registro.fechaFin"
                                                                                                    type="date">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="mb-3">
                                                                                        <label
                                                                                            class="form-label">Resumen</label>
                                                                                        <div id="plazo-ckeditor-classic">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div id="criterio_multas"
                                                                                    v-show="mostrarFormularioResumen == 5">
                                                                                    <div class="mb-3">
                                                                                        <label class="form-label"
                                                                                            for="project-title-input">Cláusula
                                                                                            <span
                                                                                                class="msg_cargando"></span></label>
                                                                                        <input type="text"
                                                                                            id="txt_cl_nultas"
                                                                                            class="form-control accioncl"
                                                                                            id="project-title-input"
                                                                                            placeholder="Ingrese la Cláusula"
                                                                                            v-model="registroResumen.clausulaMultas">
                                                                                    </div>
                                                                                    <div class="mb-3">
                                                                                        <label
                                                                                            class="form-label">Resumen</label>
                                                                                        <div id="multas-ckeditor-classic">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div id="criterio_clausula_penal"
                                                                                    v-show="mostrarFormularioResumen == 6">
                                                                                    <div class="mb-3">
                                                                                        <label class="form-label"
                                                                                            for="project-title-input">Cláusula
                                                                                            <span
                                                                                                class="msg_cargando"></span></label>
                                                                                        <input type="text"
                                                                                            id="txt_cl_penal"
                                                                                            class="form-control accioncl"
                                                                                            id="project-title-input"
                                                                                            placeholder="Ingrese la Cláusula"
                                                                                            v-model="registroResumen.clausulaPenal">
                                                                                    </div>
                                                                                    <div class="mb-3">
                                                                                        <label class="form-label">Resumen
                                                                                            6</label>
                                                                                        <div
                                                                                            id="clapenal-ckeditor-classic">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div id="criterio_garantias"
                                                                                    v-show="mostrarFormularioResumen == 7">
                                                                                    <div class="mb-3">
                                                                                        <label class="form-label"
                                                                                            for="project-title-input">Cláusula
                                                                                            <span
                                                                                                class="msg_cargando"></span></label>
                                                                                        <input type="text"
                                                                                            id="txt_cl_garantia"
                                                                                            class="form-control accioncl"
                                                                                            id="project-title-input"
                                                                                            placeholder="Ingrese la Cláusula"
                                                                                            v-model="registroResumen.clausulaGarantias">
                                                                                    </div>
                                                                                    <div class="mb-3">
                                                                                        <label
                                                                                            class="form-label">Resumen</label>
                                                                                        <div
                                                                                            id="garantia-ckeditor-classic">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="simplebar-placeholder"
                                                            style="width: 382px; height: 570px;"></div>
                                                    </div>
                                                    <div class="simplebar-track simplebar-horizontal"
                                                        style="visibility: hidden;">
                                                        <div class="simplebar-scrollbar"
                                                            style="width: 0px; display: none;"></div>
                                                    </div>
                                                    <div class="simplebar-track simplebar-vertical"
                                                        style="visibility: visible;">
                                                        <div class="simplebar-scrollbar"
                                                            style="height: 438px; transform: translate3d(0px, 62px, 0px); display: block;">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div><!-- end cardbody -->
                                        </div>
                                    </div>
                                    <div :class="VisualizarContratoR === true ? 'col-md-6' : 'col-md-4'"
                                        v-show="VisualizarContratoR === true" style="padding-inline: 0px;">
                                        <div class="card card-height-100">
                                            <div class="card-header align-items-center d-flex"
                                                style="padding-top: 10px; padding-bottom: 10px;">
                                                <h4 class="card-title mb-0 flex-grow-1">Contrato</h4>
                                                <div class="col-xs-10 col-sm-10	col-md-10 col-lg-10"
                                                    style="float: left;text-align:right;">
                                                    <a href="#!" @click="ocultarVisorContrato()">
                                                        <i class="text-muted ri-close-line align-bottom fs-20"></i>
                                                    </a>
                                                </div>
                                            </div><!-- end card header -->
                                            <div class="card-body p-0">
                                                <div data-simplebar="init" style="height: 750px;"
                                                    class="simplebar-scrollable-y">
                                                    <div class="simplebar-wrapper" style="margin: 0px;">
                                                        <div class="simplebar-height-auto-observer-wrapper">
                                                            <div class="simplebar-height-auto-observer"></div>
                                                        </div>
                                                        <div class="simplebar-mask">
                                                            <div class="simplebar-offset"
                                                                style="right: 0px; bottom: 0px;">
                                                                <div class="simplebar-content-wrapper" tabindex="0"
                                                                    role="region" aria-label="scrollable content"
                                                                    style="height: 100%; overflow: hidden scroll;">
                                                                    <div class="simplebar-content"
                                                                        style="padding: 0px;">
                                                                        <div class="card container-fluid mt-1">
                                                                            {{-- <div class="row p-1  mb-1   pb-2 border-bottom border-bottom-dashed">
                                                        <button type="button" class="btn btn-soft-danger btn-icon btn-sm fs-16 close-btn-email" id="close-btn-email" @click="ocultarVisorContrato()" v-show="VisualizarContratoR == true">
                                                            <i class="ri-close-fill align-bottom"></i>
                                                        </button>
                                                    </div> --}}
                                                                            <div class=" d-flex flex-column h-100">
                                                                                <iframe id="frame_legal" src=""
                                                                                    frameborder="0"
                                                                                    style="width:100% !important;height: 700px;"></iframe>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="simplebar-placeholder"
                                                            style="width: 382px; height: 570px;"></div>
                                                    </div>
                                                    <div class="simplebar-track simplebar-horizontal"
                                                        style="visibility: hidden;">
                                                        <div class="simplebar-scrollbar"
                                                            style="width: 0px; display: none;"></div>
                                                    </div>
                                                    <div class="simplebar-track simplebar-vertical"
                                                        style="visibility: visible;">
                                                        <div class="simplebar-scrollbar"
                                                            style="height: 438px; transform: translate3d(0px, 62px, 0px); display: block;">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div><!-- end cardbody -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- end tab pane -->
                            <div class="tab-pane fade" id="project-activities" role="tabpanel">
                                <div class="row">
                                    <div class="card"
                                        v-bind:class="comentariosCliente.length == 0 ? 'col-12' : 'col-7'">
                                        <div class="card-header">
                                            <button class="btn btn-sm btn-warning" @click="ListarComentariosCliente()"
                                                v-if="comentariosCliente.length == 0 && seguimientos.length > 0">
                                                <i class="ri-upload-2-fill me-1 align-bottom"></i>&nbsp;Comentarios
                                                Cliente
                                            </button>
                                        </div>

                                        <div class="card-body p-4">
                                            <div class=""
                                                :class="comentariosCliente.length == 0 ? 'col-12' : 'col-8'">
                                                <div class="row">
                                                    <card-main-chats v-if="registro.id != '' "
                                                        v-bind:key = "registro.id" v-bind:idui="registro.id"
                                                        v-bind:modulo="'contratos'" :tipo-user="Tipouser"
                                                        :consecutivo="registro.radicad"
                                                        :nombre-obra="contratoInformacion.nombreObra">
                                                    </card-main-chats>

                                                    {{-- <comp-seguimiento v-if="Tipouser == 'admin'"></comp-seguimiento> --}}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-5" v-if="comentariosCliente.length > 0">
                                        <div class="card" style="height: 99%">
                                            <div class="card-header">
                                                <div class="row">
                                                    <div class="col-10">
                                                        <h5 class="mb-1">Comentarios para el Cliente</h5>
                                                    </div>
                                                    <div class="col-1">
                                                        <a href="#!" @click="copiarTodo()" title="Copiar Todo">
                                                            <i class="mt-1 las la-copy fs-20 text-soft-secondary"></i>
                                                        </a>
                                                    </div>
                                                    <div class="col-1">
                                                        <button type="button" class="btn btn-sm btn-close ms-auto"
                                                            data-bs-dismiss="modal" aria-label="Close"
                                                            @click="CerrarListaComentarios()"></button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <div class="pe-2 me-n1 mb-3" data-simplebar="init"
                                                    style="height: 100%">
                                                    <div class="simplebar-wrapper" style="margin: 0px -8px 0px 0px;">
                                                        <div class="simplebar-height-auto-observer-wrapper">
                                                            <div class="simplebar-height-auto-observer"></div>
                                                        </div>
                                                        <div class="simplebar-mask" style="height: 100%">
                                                            <div class="simplebar-content-wrapper"
                                                                style="height: 100%; overflow: hidden scroll;">
                                                                <div class="simplebar-content">
                                                                    <div v-for="registro in comentariosCliente">
                                                                        <div class="card mb-3">
                                                                            <div class="card-body">
                                                                                <div class="d-flex mb-3">
                                                                                    <div class="flex-grow-1">
                                                                                        <i
                                                                                            class="mdi mdi-checkbox-blank-circle me-2 text-primary"></i>
                                                                                        <span
                                                                                            class="fw-medium">@{{ convertirFecha(registro.fechaCrea) }}</span>
                                                                                    </div>
                                                                                    <div class="flex-shrink-0">
                                                                                        {{-- <small class="badge badge-soft-primary ms-auto">Full day event</small> --}}
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row">
                                                                                    <div class="col-9">
                                                                                        <h6 class="card-title fs-16">
                                                                                            @{{ registro.nombre_usuario }}</h6>
                                                                                        <p class="text-muted  mb-0">
                                                                                            @{{ registro.descripcion }}</p>
                                                                                    </div>
                                                                                    <div class="col-3">
                                                                                        <a :id="'btn_copiar' + registro.id"
                                                                                            href="#!"
                                                                                            @click="copiarTexto(registro.fechaCrea, registro.descripcion, registro.id)">
                                                                                            <i
                                                                                                class="mt-2 ri-file-copy-2-line fs-20"></i>
                                                                                        </a>
                                                                                        <small
                                                                                            :id="'txt_copiado' + registro.id"
                                                                                            style="display: none">¡Copiado!</small>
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
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- end tab pane -->
                            <div class="tab-pane fade" id="project-documents" role="tabpanel">
                                <div class="row" id="div-adjuntos">
                                    <div class="col-md-3" style="height: 800px; padding-inline: 0px">
                                        <div class="card card-height-100" style="padding: 0px; height: 800px">
                                            <div class="card-header align-items-center d-flex"
                                                style="padding-top: 10px; padding-bottom: 10px;">
                                                <h4 class="card-title mb-0 flex-grow-1">Mi Unidad</h4>
                                                {{-- <div class="dropdown">
                                                <a class="fs-16" style="padding-bottom: 3px" href="#!" type="button" data-bs-toggle="dropdown" aria-haspopup="" aria-expanded="">
                                                    <i class="ri-more-2-fill align-bottom"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-end" data-popper-placement="bottom-end" style="position: absolute; inset: 0px 0px auto auto; margin: 0px; transform: translate(0px, 35.5556px);">
                                                    <a class="dropdown-item" href="#!" @click="VisualizarContratoResumen()" v-show="VisualizarContratoR == false">Mostrar Contrato</a>
                                                </div>
                                            </div> --}}
                                            </div>
                                            <div class="card-body p-0">
                                                <div data-simplebar="init" style="height: 750px;"
                                                    class="simplebar-scrollable-y">
                                                    <div class="simplebar-wrapper" style="margin: 0px;">
                                                        <div class="simplebar-height-auto-observer-wrapper">
                                                            <div class="simplebar-height-auto-observer"></div>
                                                        </div>
                                                        <div class="simplebar-mask">
                                                            <div class="simplebar-offset"
                                                                style="right: 0px; bottom: 0px;">
                                                                <div class="simplebar-content-wrapper" tabindex="0"
                                                                    role="region" aria-label="scrollable content"
                                                                    style="height: 100%; overflow: hidden scroll;">
                                                                    <div class="simplebar-content"
                                                                        style="padding: 0px;">
                                                                        <ul class="list-unstyled chat-list chat-user-list mt-3"
                                                                            id="userList">
                                                                            <li id="folder-id-1"
                                                                                data-name="direct-message"
                                                                                class="folder active"
                                                                                @click="filtrarAdjunto(1)">
                                                                                <a href="javascript: void(0);">
                                                                                    <div
                                                                                        class="d-flex align-items-center">
                                                                                        <div
                                                                                            class="flex-grow-1 overflow-hidden">
                                                                                            <p
                                                                                                class="text-truncate mb-0 fs-14">
                                                                                                <i
                                                                                                    class="ri-folder-2-line align-bottom me-2"></i>Contrato
                                                                                            </p>
                                                                                        </div>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                            <li id="folder-id-2"
                                                                                data-name="direct-message"
                                                                                class="folder"
                                                                                @click="filtrarAdjunto(2)">
                                                                                <a href="javascript: void(0);">
                                                                                    <div
                                                                                        class="d-flex align-items-center">
                                                                                        <div
                                                                                            class="flex-grow-1 overflow-hidden">
                                                                                            <p
                                                                                                class="text-truncate mb-0 fs-14">
                                                                                                <i
                                                                                                    class="ri-folder-2-line align-bottom me-2"></i>Cliente
                                                                                            </p>
                                                                                        </div>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                            <li id="folder-id-5"
                                                                                data-name="direct-message"
                                                                                class="folder"
                                                                                @click="filtrarAdjunto(5)">
                                                                                <a href="javascript: void(0);">
                                                                                    <div
                                                                                        class="d-flex align-items-center">
                                                                                        <div
                                                                                            class="flex-grow-1 overflow-hidden">
                                                                                            <p
                                                                                                class="text-truncate mb-0 fs-14">
                                                                                                <i
                                                                                                    class="ri-folder-2-line align-bottom me-2"></i>Alistamiento
                                                                                            </p>
                                                                                        </div>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="simplebar-placeholder"
                                                            style="width: 382px; height: 570px;"></div>
                                                    </div>
                                                    <div class="simplebar-track simplebar-horizontal"
                                                        style="visibility: hidden;">
                                                        <div class="simplebar-scrollbar"
                                                            style="width: 0px; display: none;"></div>
                                                    </div>
                                                    <div class="simplebar-track simplebar-vertical"
                                                        style="visibility: visible;">
                                                        <div class="simplebar-scrollbar"
                                                            style="height: 438px; transform: translate3d(0px, 62px, 0px); display: block;">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div><!-- end cardbody -->
                                        </div>
                                    </div>
                                    <div class="col-md-9" style="padding-inline: 4px;">
                                        <div class="card card-height-100">
                                            <div class="card-header align-items-center d-flex"
                                                style="padding-top: 10px; padding-bottom: 10px;">
                                                <h4 class="card-title mb-0 flex-grow-1">Documentos</h4>
                                                <!-- Boton para subir los adjuntos de alistamiento contrato-->
                                                <button type="button" id="btn_subir_alistamiento"
                                                    v-if="!contratoSoloLectura && Tipouser != 'directorobra' && Tipouser != 'coordinador_obra' && Tipouser != 'residente_obra' && Tipouser != 'supervisorObra'"
                                                    class="btn btn-sm btn-success" data-bs-toggle="modal"
                                                    data-bs-target="#modalAlistamientos"
                                                    @click="NuevoAdjuntoAlistamiento()"
                                                    style="margin-right: 15px; display:none">
                                                    <i class="fas fa-upload"></i>&nbsp;Subir
                                                </button>

                                                <button type="button" id="btn_subir_adjunto_contrato"
                                                    v-if="!contratoSoloLectura"
                                                    class="btn btn-sm btn-success" data-bs-toggle="modal"
                                                    data-bs-target="#modalAlistamientos"
                                                    @click="NuevoAdjuntoAlistamiento()"
                                                    style="margin-right: 15px; display:none">
                                                    <i class="fas fa-upload"></i>&nbsp;Subir
                                                </button>

                                                <span class="text-muted me-2 fs-13"
                                                    v-show="ArchivosSeleccionados.length > 0">
                                                    @{{ ArchivosSeleccionados.length }}
                                                    @{{ ArchivosSeleccionados.length == 1 ? 'seleccionado' : 'seleccionados' }}
                                                </span>

                                                <button type="button"
                                                    class="btn btn-sm btn-soft-primary waves-effect me-1"
                                                    v-show="ArchivosSeleccionados.length > 0"
                                                    @click="limpiarSeleccionArchivos()">
                                                    <i class="bx bx-x align-middle me-1 fs-15"></i>Limpiar selección
                                                </button>

                                                <button type="button"
                                                    class="btn btn-sm btn-info waves-effect waves-light"
                                                    v-show="ArchivosSeleccionados.length > 0"
                                                    @click="DescargarSeleccionados()">
                                                    <i class="bx bx-download align-middle me-1 fs-15"></i>Descargar
                                                </button>
                                            </div><!-- end card header -->
                                            <div class="card-body p-0">
                                                <div data-simplebar="init" style="height: 750px;"
                                                    class="simplebar-scrollable-y">
                                                    <div class="simplebar-wrapper" style="margin: 0px;">
                                                        <div class="simplebar-height-auto-observer-wrapper">
                                                            <div class="simplebar-height-auto-observer"></div>
                                                        </div>
                                                        <div class="simplebar-mask">
                                                            <div class="simplebar-offset"
                                                                style="right: 0px; bottom: 0px;">
                                                                <div class="simplebar-content-wrapper" tabindex="0"
                                                                    role="region" aria-label="scrollable content"
                                                                    style="height: 100%; overflow: hidden scroll;">
                                                                    <div class="simplebar-content"
                                                                        style="padding: 0px;">
                                                                        <div class="mt-1">
                                                                            <div class="card-body mt-1"
                                                                                style="padding-inline: 5px;">
                                                                                <div class=" table-card">
                                                                                    <table
                                                                                        class="table table-borderless align-middle mb-0">
                                                                                        <thead class="table-light">
                                                                                            <tr>
                                                                                                <th scope="col"
                                                                                                    style="width: 44px;">
                                                                                                    <input
                                                                                                        class="form-check-input"
                                                                                                        type="checkbox"
                                                                                                        title="Seleccionar todos"
                                                                                                        :disabled="archivosVisibles.length == 0"
                                                                                                        :checked="todosLosArchivosSeleccionados"
                                                                                                        @change="alternarSeleccionTodosLosArchivos()">
                                                                                                </th>
                                                                                                <th scope="col">Nombre
                                                                                                    del archivo</th>
                                                                                                <th scope="col">Tipo
                                                                                                </th>
                                                                                                <th scope="col">Tamaño
                                                                                                </th>
                                                                                                <th scope="col">Fecha
                                                                                                </th>
                                                                                                <th scope="col"
                                                                                                    style="width: 120px;">
                                                                                                    Acciones</th>
                                                                                            </tr>
                                                                                        </thead>
                                                                                        <tbody>
                                                                                            <tr
                                                                                                v-for="item in adjuntosClientesContrato"
                                                                                                :class="{'table-active': ArchivosSeleccionados.includes(item)}">
                                                                                                <td>
                                                                                                    <input
                                                                                                        class="form-check-input"
                                                                                                        type="checkbox"
                                                                                                        :value="item"
                                                                                                        v-model="ArchivosSeleccionados">
                                                                                                </td>
                                                                                                <td>
                                                                                                    <div
                                                                                                        class="d-flex align-items-center">
                                                                                                        <div
                                                                                                            class="avatar-sm">
                                                                                                            <div
                                                                                                                class="avatar-title bg-light text-secondary rounded fs-24 shadow">
                                                                                                                <i class="ri-file-pdf-fill"
                                                                                                                    v-if="item.extension === 'pdf'"
                                                                                                                    style="color: red;"></i>
                                                                                                                <i class="ri-video-line"
                                                                                                                    v-else-if="item.extension === 'mp4'"
                                                                                                                    style="color: yellow;"></i>
                                                                                                                <i class="ri-file-excel-fill"
                                                                                                                    v-else-if="item.extension === 'xlxs' || item.extension === 'xls' || item.extension === 'xlsm' "
                                                                                                                    style="color: green;"></i>
                                                                                                                <i class="ri-folder-fill"
                                                                                                                    v-else-if="item.extension === 'docx'"
                                                                                                                    style="color: blue;"></i>
                                                                                                                <i class="ri-image-2-fill"
                                                                                                                    v-else-if="item.extension === 'png' || item.extension === 'jpg' || item.extension === 'jpeg'"
                                                                                                                    style="color: blue;"></i>
                                                                                                                <i class="ri-folder-zip-line"
                                                                                                                    v-else-if="item.extension === 'zip'"
                                                                                                                    style="color: blue;"></i>
                                                                                                                <i class="ri-file-ppt-fill"
                                                                                                                    v-else-if="item.extension === 'ppt' || item.extension === 'pptx'"
                                                                                                                    style="color: orange;"></i>
                                                                                                                <i class="ri-file-word-fill"
                                                                                                                    v-else-if="item.extension === 'doc'"
                                                                                                                    style="color: blue;"></i>
                                                                                                                <i class="ri-file-excel-fill"
                                                                                                                    v-else-if="item.extension === 'xlsx'"
                                                                                                                    style="color: green;"></i>
                                                                                                                <i class="ri-file-text-fill"
                                                                                                                    v-else-if="item.extension === 'txt'"></i>
                                                                                                                <i class="ri-file-download-line"
                                                                                                                    v-else-if="item.extension === 'dwg'"></i>
                                                                                                                <i class="ri-mail-send-line"
                                                                                                                    v-else-if="item.extension === 'msg'"></i>
                                                                                                                <i class="ri-file-unknown-fill"
                                                                                                                    v-else></i>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div
                                                                                                            class="ms-3 flex-grow-1">
                                                                                                            <h5
                                                                                                                class="fs-14 mb-0">
                                                                                                                <a @click="MostrarArchivoContrato(item.url,item.extension)"
                                                                                                                    href="javascript:void(0)"
                                                                                                                    class="text-dark">@{{ item.nombre }}</a>
                                                                                                            </h5>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </td>
                                                                                                <td>@{{ item.extension }}
                                                                                                    File</td>
                                                                                                <td>@{{ item.tamanomb }}
                                                                                                    MB</td>
                                                                                                <td>@{{ convertirFecha(item.fechaCrea) }}
                                                                                                </td>
                                                                                                <td>
                                                                                                    <div class="dropdown">
                                                                                                        <i class="ri-eye-fill align-bottom me-2 text-muted"
                                                                                                            @click="MostrarArchivoContrato(item.url,item.extension)"></i>
                                                                                                        <a :href="item.url"
                                                                                                            target="_blank"
                                                                                                            rel="noopener noreferrer"><i
                                                                                                                class="ri-window-fill"></i></a>
                                                                                                    </div>
                                                                                                </td>
                                                                                            </tr>
                                                                                            <tr
                                                                                                v-for="item in adjuntosContrato"
                                                                                                :class="{'table-active': ArchivosSeleccionados.includes(item)}">
                                                                                                <td>
                                                                                                    <input
                                                                                                        class="form-check-input"
                                                                                                        type="checkbox"
                                                                                                        :value="item"
                                                                                                        v-model="ArchivosSeleccionados">
                                                                                                </td>
                                                                                                <td>
                                                                                                    <div
                                                                                                        class="d-flex align-items-center">
                                                                                                        <div
                                                                                                            class="avatar-sm">
                                                                                                            <div
                                                                                                                class="avatar-title bg-light text-secondary rounded fs-24 shadow">
                                                                                                                <i class="ri-file-pdf-fill"
                                                                                                                    v-if="item.extension === 'pdf'"
                                                                                                                    style="color: red;"></i>
                                                                                                                <i class="ri-video-line"
                                                                                                                    v-else-if="item.extension === 'mp4'"
                                                                                                                    style="color: yellow;"></i>
                                                                                                                <i class="ri-file-excel-fill"
                                                                                                                    v-else-if="item.extension === 'xlxs' || item.extension === 'xls' || item.extension === 'xlsm' "
                                                                                                                    style="color: green;"></i>
                                                                                                                <i class="ri-folder-fill"
                                                                                                                    v-else-if="item.extension === 'docx'"
                                                                                                                    style="color: blue;"></i>
                                                                                                                <i class="ri-image-2-fill"
                                                                                                                    v-else-if="item.extension === 'png' || item.extension === 'jpg' || item.extension === 'jpeg'"
                                                                                                                    style="color: blue;"></i>
                                                                                                                <i class="ri-folder-zip-line"
                                                                                                                    v-else-if="item.extension === 'zip'"
                                                                                                                    style="color: blue;"></i>
                                                                                                                <i class="ri-file-ppt-fill"
                                                                                                                    v-else-if="item.extension === 'ppt' || item.extension === 'pptx'"
                                                                                                                    style="color: orange;"></i>
                                                                                                                <i class="ri-file-word-fill"
                                                                                                                    v-else-if="item.extension === 'doc'"
                                                                                                                    style="color: blue;"></i>
                                                                                                                <i class="ri-file-excel-fill"
                                                                                                                    v-else-if="item.extension === 'xlsx'"
                                                                                                                    style="color: green;"></i>
                                                                                                                <i class="ri-file-text-fill"
                                                                                                                    v-else-if="item.extension === 'txt'"></i>
                                                                                                                <i class="ri-file-download-line"
                                                                                                                    v-else-if="item.extension === 'dwg'"></i>
                                                                                                                <i class="ri-mail-send-line"
                                                                                                                    v-else-if="item.extension === 'msg'"></i>

                                                                                                                <i class="ri-file-unknown-fill"
                                                                                                                    v-else></i>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div
                                                                                                            class="ms-3 flex-grow-1">
                                                                                                            <h5
                                                                                                                class="fs-14 mb-0">
                                                                                                                <a @click="MostrarArchivoContrato(item.url,item.extension)"
                                                                                                                    href="javascript:void(0)"
                                                                                                                    class="text-dark">@{{ item.nombre }}</a>
                                                                                                            </h5>
                                                                                                            <span
                                                                                                                v-show="item.tipo_documento!=null">
                                                                                                                <span
                                                                                                                    class="badge bg-success-subtle text-success"
                                                                                                                    v-if="item.tipo_documento == 0 && item.origen != 1">Cotización</span>
                                                                                                                <span
                                                                                                                    class="badge bg-success-subtle text-success"
                                                                                                                    v-if="item.tipo_documento == 0 && item.origen == 1">Adicional</span>
                                                                                                                <span
                                                                                                                    class="badge bg-success-subtle text-success"
                                                                                                                    v-else-if="item.tipo_documento==3">Contrato</span>
                                                                                                                <span
                                                                                                                    class="badge bg-success-subtle text-success"
                                                                                                                    v-else-if="item.tipo_documento==4">Documento
                                                                                                                    contrato
                                                                                                                    legal</span>
                                                                                                                <span
                                                                                                                    v-else></span>
                                                                                                            </span>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </td>
                                                                                                <td>@{{ item.extension }}
                                                                                                    File</td>
                                                                                                <td>@{{ item.tamanomb }}
                                                                                                    MB</td>
                                                                                                <td>@{{ convertirFecha(item.fechaCrea) }}
                                                                                                </td>
                                                                                                <td>
                                                                                                    <div class="dropdown">
                                                                                                        <a href="#"
                                                                                                            @click="MostrarArchivoContrato(item.url,item.extension)"><i
                                                                                                                class="ri-eye-fill align-bottom me-2 text-muted"></i></a>
                                                                                                        <a :href="item.url"
                                                                                                            target="_blank"
                                                                                                            rel="noopener noreferrer"><i
                                                                                                                class="ri-window-fill align-bottom me-2 text-muted"></i></a>
                                                                                                    </div>
                                                                                                </td>
                                                                                            </tr>
                                                                                            <tr
                                                                                                v-for="item in adjuntosAlistamiento"
                                                                                                :class="{'table-active': ArchivosSeleccionados.includes(item)}">
                                                                                                <td>
                                                                                                    <input
                                                                                                        class="form-check-input"
                                                                                                        type="checkbox"
                                                                                                        :value="item"
                                                                                                        v-model="ArchivosSeleccionados">
                                                                                                </td>
                                                                                                <td>
                                                                                                    <div
                                                                                                        class="d-flex align-items-center">
                                                                                                        <div
                                                                                                            class="avatar-sm">
                                                                                                            <div
                                                                                                                class="avatar-title bg-light text-secondary rounded fs-24 shadow">
                                                                                                                <i class="ri-file-pdf-fill"
                                                                                                                    v-if="item.extension === 'pdf' || item.extension === 'PDF' "
                                                                                                                    style="color: red;"></i>
                                                                                                                <i class="ri-video-line"
                                                                                                                    v-else-if="item.extension === 'mp4'"
                                                                                                                    style="color: yellow;"></i>
                                                                                                                <i class="ri-file-excel-fill"
                                                                                                                    v-else-if="item.extension === 'xlxs' || item.extension === 'xls' || item.extension === 'xlsm' "
                                                                                                                    style="color: green;"></i>
                                                                                                                <i class="ri-folder-fill"
                                                                                                                    v-else-if="item.extension === 'docx'"
                                                                                                                    style="color: blue;"></i>
                                                                                                                <i class="ri-image-2-fill"
                                                                                                                    v-else-if="item.extension === 'png' || item.extension === 'jpg' || item.extension === 'jpeg'"
                                                                                                                    style="color: blue;"></i>
                                                                                                                <i class="ri-folder-zip-line"
                                                                                                                    v-else-if="item.extension === 'zip'"
                                                                                                                    style="color: blue;"></i>
                                                                                                                <i class="ri-file-ppt-fill"
                                                                                                                    v-else-if="item.extension === 'ppt' || item.extension === 'pptx'"
                                                                                                                    style="color: orange;"></i>
                                                                                                                <i class="ri-file-word-fill"
                                                                                                                    v-else-if="item.extension === 'doc'"
                                                                                                                    style="color: blue;"></i>
                                                                                                                <i class="ri-file-excel-fill"
                                                                                                                    v-else-if="item.extension === 'xlsx'"
                                                                                                                    style="color: green;"></i>
                                                                                                                <i class="ri-file-text-fill"
                                                                                                                    v-else-if="item.extension === 'txt'"></i>
                                                                                                                <i class="ri-file-download-line"
                                                                                                                    v-else-if="item.extension === 'dwg'"></i>
                                                                                                                <i class="ri-mail-send-line"
                                                                                                                    v-else-if="item.extension === 'msg'"></i>
                                                                                                                <i class="ri-file-unknown-fill"
                                                                                                                    v-else></i>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div
                                                                                                            class="ms-3 flex-grow-1">
                                                                                                            <h5
                                                                                                                class="fs-14 mb-0">
                                                                                                                <a @click="MostrarArchivoContrato(item.url,item.extension)"
                                                                                                                    href="javascript:void(0)"
                                                                                                                    class="text-dark">@{{ item.nombre }}</a>
                                                                                                            </h5>
                                                                                                            <span
                                                                                                                v-show="item.tipo_documento!=null">
                                                                                                                <span
                                                                                                                    class="badge bg-success-subtle text-success"
                                                                                                                    v-if="item.tipo_documento==0">Cotización</span>
                                                                                                                <span
                                                                                                                    class="badge bg-success-subtle text-success"
                                                                                                                    v-else-if="item.tipo_documento==3">Contrato</span>
                                                                                                                <span
                                                                                                                    class="badge bg-success-subtle text-success"
                                                                                                                    v-else-if="item.tipo_documento==4">Documento
                                                                                                                    contrato
                                                                                                                    legal</span>
                                                                                                                <span
                                                                                                                    v-else></span>
                                                                                                            </span>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </td>
                                                                                                <td>@{{ item.extension }}
                                                                                                    File</td>
                                                                                                <td>@{{ item.tamanomb }}
                                                                                                    MB</td>
                                                                                                <td>@{{ convertirFecha(item.fechaCrea) }}
                                                                                                </td>
                                                                                                <td>
                                                                                                    <div class="dropdown">
                                                                                                        <a href="#"
                                                                                                            @click="MostrarArchivoContrato(item.url,item.extension)"><i
                                                                                                                class="ri-eye-fill align-bottom me-2 text-muted"></i></a>
                                                                                                        <a :href="item.url"
                                                                                                            target="_blank"
                                                                                                            rel="noopener noreferrer"><i
                                                                                                                class="ri-window-fill align-bottom me-2 text-muted"></i></a>
                                                                                                        <a href="#"
                                                                                                            @click="EliminarAdjuntoContrato(item.id)"><i
                                                                                                                class="ri-delete-bin-6-line align-bottom me-2 text-muted"
                                                                                                                v-if="Tipouser == 'presupuestos' || Tipouser == 'jefe_desarrollo' || Tipouser == 'admin'"></i></a>
                                                                                                    </div>
                                                                                                </td>
                                                                                            </tr>
                                                                                        </tbody>
                                                                                    </table>
                                                                                </div>
                                                                                <iframe id="frame_prueba" src=""
                                                                                    frameborder="0"></iframe>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="simplebar-placeholder"
                                                            style="width: 382px; height: 570px;"></div>
                                                    </div>
                                                    <div class="simplebar-track simplebar-horizontal"
                                                        style="visibility: hidden;">
                                                        <div class="simplebar-scrollbar"
                                                            style="width: 0px; display: none;"></div>
                                                    </div>
                                                    <div class="simplebar-track simplebar-vertical"
                                                        style="visibility: visible;">
                                                        <div class="simplebar-scrollbar"
                                                            style="height: 438px; transform: translate3d(0px, 62px, 0px); display: block;">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div><!-- end cardbody -->
                                        </div>

                                        {{-- <iframe id="frame_prueba" src="" frameborder="0"></iframe> --}}
                                    </div>
                                </div>
                            </div>
                            <!-- end tab pane -->
                            <div class="tab-pane fade" id="project-control" role="tabpanel">
                                <div class="row" id="control-contrato">
                                    <div class="col-xl-3 col-lg-4">
                                        <div class="card">
                                            <div class="card-header">
                                                <div class="d-flex align-items-center">
                                                    <h5 class="card-title mb-0 flex-grow-1 mb-1 mt-1">Totales</h5>
                                                </div>
                                            </div>
                                            <div class="card-body px-0">

                                                <div class="d-flex align-items-center mb-3">
                                                    <div class="avatar-sm flex-shrink-0">
                                                        <span
                                                            class="avatar-title bg-light text-primary rounded-circle fs-3">
                                                            <i class="ri-money-dollar-circle-fill align-middle"></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Total
                                                            base</p>
                                                        <h4 class=" mb-0"
                                                            v-text="totalesEjecucion.totalCotizacionInicial"></h4>
                                                    </div>
                                                </div>

                                                <div class="d-flex align-items-center mb-3">
                                                    <div class="avatar-sm flex-shrink-0">
                                                        <span
                                                            class="avatar-title bg-light text-success rounded-circle shadow fs-3">
                                                            <i class="ri-money-dollar-circle-fill align-middle"
                                                                style="font-size: 25px"></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                                            Total Adicionales</p>
                                                        <h4 class=" mb-0 mx-2"
                                                            v-text="totalesEjecucion.totalAdicionales">$<span>0</span>
                                                        </h4>
                                                    </div>
                                                    <div class="flex-shrink-0 align-self-end mb-2">
                                                        <span class="badge bg-soft-secondary text-secondary"
                                                            v-text="totalesEjecucion.porcentajeAdicionales + ' % '">6.24<span>%</span></span>
                                                    </div>
                                                </div>

                                                {{-- <div class="d-flex align-items-center mb-3">
                                                <div class="avatar-sm flex-shrink-0">
                                                    <span class="avatar-title bg-light text-danger rounded-circle shadow fs-3">
                                                        <i class="ri-money-dollar-circle-fill align-middle" style="font-size: 25px"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                                        Total Descontratados</p>
                                                    <h4 class=" mb-0 mx-2" v-text="totalesEjecucion.totalDescontratados">$<span>0</span></h4> 
                                                </div> 
                                            </div> --}}

                                                <div class="d-flex align-items-center mb-3">
                                                    <div class="avatar-sm flex-shrink-0">
                                                        <span
                                                            class="avatar-title bg-light text-success rounded-circle shadow fs-3">
                                                            <i class="ri-money-dollar-circle-fill align-middle"
                                                                style="font-size: 25px"></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                                            Total Anticipos</p>
                                                        <h4 class=" mb-0 mx-2"><span>0,00</span></h4>
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-center mb-3">
                                                    <div class="avatar-sm flex-shrink-0">
                                                        <span
                                                            class="avatar-title bg-light text-success rounded-circle shadow fs-3">
                                                            <i class="ri-money-dollar-circle-fill align-middle"
                                                                style="font-size: 25px"></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                                            Total Facturado</p>
                                                        <h4 class=" mb-0 mx-2"><span>0,00</span></h4>
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-center mb-3">
                                                    <div class="avatar-sm flex-shrink-0">
                                                        <span
                                                            class="avatar-title bg-light text-primary rounded-circle shadow fs-3">
                                                            <i class="ri-money-dollar-circle-fill align-middle"
                                                                style="font-size: 25px"></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                                            Total Radicado</p>
                                                        <h4 class=" mb-0 mx-2" v-text="totalesEjecucion.totalRadicado">
                                                            $<span>0</span></h4>
                                                    </div>
                                                    <div class="flex-shrink-0 align-self-end mb-2">
                                                        <span class="badge bg-soft-secondary text-secondary"
                                                            v-text="totalesEjecucion.porcentajeEjecucion + ' % '">6.24<span>%</span></span>
                                                    </div>
                                                </div>
                                            </div><!-- end card body -->
                                            <div class="card-footer">
                                                <button class="btn btn-primary w-100" id="btn-new-event"
                                                    @click="LiquidarContrato(registro.id)"
                                                    v-show="Tipouser == 'admin' || Tipouser == 'asistentecomercial'">
                                                    <i class="mdi mdi-lock-check"></i> Finalizar
                                                </button>
                                                <button class="btn btn-secondary w-100 mt-3" id="btn-new-event"
                                                    v-show="Tipouser == 'admin' || Tipouser == 'asistentecomercial' || Tipouser == 'asistenteproduccion'"
                                                    @click="AbrirModalPreliquidacionManoObra()">
                                                    <i class="mdi mdi-lock-check"></i> Liquidar mano obra
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-9 col-lg-8">
                                        <div class="card text-muted mb-3">
                                            <div class="card-header border-bottom-dashed">
                                                <div class="d-flex align-items-center">
                                                    <h4 class="card-title mb-0 flex-grow-1">Radicados <span
                                                            class="text-muted fs-6 fw-normal"
                                                            v-text="' ( '+radicados.length+' ) '"></span></h4>

                                                    <div class="flex-shrink-0">
                                                        <div class="d-flex gap-2 flex-wrap">
                                                            <button class="btn btn-sm btn-soft-success me-1"
                                                                @click="ExportarRadicadosContrato()">
                                                                <i
                                                                    class="ri-file-excel-2-line fs-14 align-middle"></i>&nbsp;Exportar
                                                            </button>
                                                            <a href="#!"
                                                                class="text-reset dropdown-btn d-flex align-items-center"
                                                                @click="VerPreliquidacion()">
                                                                <span class="text-muted">Ver resumen<i
                                                                        class="mdi mdi-chevron-right ms-1"></i></span>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <table
                                                    class="table table-hover table-sm nowrap dataTable mb-0 table-striped"
                                                    id="table_radicados">
                                                    <thead class="text-muted table-lightel table-hover">
                                                        <tr>
                                                            <th>Código</th>
                                                            <th>Fecha</th>
                                                            <th>Tipo</th>
                                                            <th>Estado Facturación</th>
                                                            <th class="text-end mx-4">Valor</th>
                                                            <th>Estado</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="list form-check-all">
                                                        <tr v-for="item in radicados"
                                                            @click="MostrarRadicado(item.id,'ver',item.estado)"
                                                            style="cursor: pointer">
                                                            <td>
                                                                <strong class="text-info"
                                                                    v-text="item.consecutivo"></strong>
                                                            </td>
                                                            <td v-text="item.fecha"></td>
                                                            <td class="text-uppercase text-success"
                                                                v-if="item.idTipo == 1">Fabricación</td>
                                                            <td class="text-uppercase text-warning"
                                                                v-if="item.idTipo == 2">Requisición</td>
                                                            <td class="text-uppercase text-danger"
                                                                v-if="item.idTipo == 3">Reposición</td>
                                                            <td class="text-uppercase text-info"
                                                                v-if="item.idTipo == 4">Suministros</td>
                                                            <td class="text-uppercase text-primary"
                                                                v-if="item.idTipo == 5">Mantenimiento</td>
                                                            <td class="text-uppercase"
                                                                :class="item.estado_facturacion == 1 ? 'text-success' :
                                                                    'text-danger'">
                                                                @{{ item.estado_facturacion == 1 ? 'Facturable' : 'No Facturable' }}</td>

                                                            <td style="max-width: 50px">
                                                                <strong
                                                                    class="d-flex justify-content-end">@{{ formatear_numeros(item.valor_radicado_total) }}</strong>
                                                            </td>
                                                            <td style="max-width: 50px">
                                                                <span class="badge bg-soft-warning text-warning"
                                                                    v-if="item.estado == 0">PENDIENTE</span>
                                                                <span class="badge bg-soft-success text-success"
                                                                    v-if="item.estado == 1">OK TÉCNICO</span>
                                                                <span class="badge bg-soft-secondary text-secondary"
                                                                    v-if="item.estado == 4">OK INGENIERIA</span>
                                                                <span class="badge bg-soft-info text-info"
                                                                    v-if="item.estado == 5">OK COMERCIAL</span>
                                                                <span class="badge bg-soft-danger text-danger"
                                                                    v-if="item.estado == 6">ANULADO</span>
                                                                <span class="badge bg-soft-info text-info"
                                                                    v-if="(item.estado == 2 || item.estado == 7 || item.estado == 8)">EN
                                                                    INGENIERÍA</span>
                                                                <span class="badge bg-soft-primary text-primary"
                                                                    v-if="item.estado == 9">EN PLANTA</span>
                                                                <span class="badge bg-soft-success text-success"
                                                                    v-if="item.estado == 11">DESPACHADO</span>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <div class="card text-muted mb-3">
                                            <div class="card-header align-items-center d-flex">
                                                <h4 class="card-title mb-0 flex-grow-1">Historial</h4>
                                            </div>
                                            <div class="card-body px-0 pt-0">
                                                {{-- <!-- Rounded Buttons -->
                                            <button type="button" class="btn btn-sm rounded-pill btn-outline-primary waves-effect waves-light my-2 active">Todo</button>        
                                            <button type="button" class="btn btn-sm rounded-pill btn-outline-primary waves-effect waves-light my-2">Cot. Inicial</button>        
                                            <button type="button" class="btn btn-sm rounded-pill btn-outline-primary waves-effect waves-light my-2">Descontratación</button>        
                                            <button type="button" class="btn btn-sm rounded-pill btn-outline-primary waves-effect waves-light my-2">Adicional</button>        
                                            <button type="button" class="btn btn-sm rounded-pill btn-outline-primary waves-effect waves-light my-2">Cambio color</button>         --}}
                                                <table
                                                    class="table table-hover table-sm nowrap dataTable mb-0 table-striped"
                                                    id="table_historial">
                                                    <thead class="text-muted table-lightel table-hover">
                                                        <tr>
                                                            <th>Item</th>
                                                            <th>Referencia</th>
                                                            <th>Movimiento</th>
                                                            <th>Fecha</th>
                                                            <th>Estado</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="list form-check-all">
                                                        <tr v-for="item in historialCotizacion">
                                                            <td>
                                                                <strong class="text-info" v-text="item.item"></strong>
                                                            </td>
                                                            <td>
                                                                <strong class="text-info"
                                                                    v-text="item.referencia"></strong>
                                                            </td>
                                                            <td class="text-uppercase">
                                                                <p class="fw-medium fs-12 mb-0"
                                                                    :class="{
                                                                        'text-info': item.tipo == 1,
                                                                        'text-danger': item
                                                                            .tipo == 2,
                                                                        'text-success': item.tipo == 3
                                                                    }">
                                                                    <i class="ri-arrow-up-s-fill fs-5 align-middle"
                                                                        v-if="item.tipo != 5"></i>
                                                                    <strong v-text="item.descripcion"></strong>
                                                                </p>
                                                            </td>

                                                            <td>
                                                                <span v-text="item.created_at"></span>
                                                            </td>
                                                            <td style="max-width: 50px">
                                                                <span class="badge bg-soft-info text-info"
                                                                    v-if="item.tipo == 1">COT INICIAL</span>
                                                                <span class="badge bg-soft-danger text-danger"
                                                                    v-if="item.tipo == 2">DESCONTRATACIÓN</span>
                                                                <span class="badge bg-soft-success text-success"
                                                                    v-if="item.tipo == 3">ADICIONAL</span>
                                                                <span class="badge bg-soft-danger text-danger"
                                                                    v-if="item.tipo == 4">ANULADO</span>
                                                                <span class="badge bg-soft-primary text-primary"
                                                                    v-if="item.tipo == 5">CAMBIO COLOR</span>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <div class="card text-muted mb-0">
                                            <div class="card-header align-items-center d-flex">
                                                <h4 class="card-title mb-0 flex-grow-1">Otrosí <span
                                                        class="text-muted fs-6 fw-normal"
                                                        v-text="'('+productos.length+' ítems)'"></span></h4>
                                                <a class="text-reset dropdown-btn" href="#"
                                                    data-bs-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="false" v-if="Tipouser == 'admin'">
                                                    <span class="text-muted">
                                                        <i class="mdi mdi-dots-vertical align-middle fs-20"></i>
                                                    </span>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-end" style="">
                                                    <a class="dropdown-item" @click="AbrirModalTiempo()"
                                                        href="#!">
                                                        <i class="ri-time-line align-middle"></i>&nbsp;Por tiempo
                                                    </a>
                                                    <a class="dropdown-item" @click="AbrirModalNuevaCotizacion()"
                                                        href="#!">
                                                        <i class="ri-refresh-line align-middle"></i>&nbsp;Cambios
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="instalacion-control" role="tabpanel">
                                <div class="row" id="instalacion-contrato">
                                    
                                    <div class="col-8">
                                        {{-- @foreach ($ventanas as $ventana)
                                            @php
                                                if ($ventana['avance'] >= 90) {
                                                    $color = '#14b8a6';
                                                    $statusClass = 'text-success';
                                                    $statusText = 'Completado';
                                                } elseif ($ventana['avance'] >= 50) {
                                                    $color = '#f7b84b';
                                                    $statusClass = 'text-warning';
                                                    $statusText = 'En progreso';
                                                } elseif ($ventana['avance'] > 0) {
                                                    $color = '#f06548';
                                                    $statusClass = 'text-danger';
                                                    $statusText = 'En progreso';
                                                } else {
                                                    $color = '#d1d1d1';
                                                    $statusClass = 'text-secondary';
                                                    $statusText = 'Sin instalar';
                                                }
                                            @endphp
                                        @endforeach --}}

                                        {{-- Listado de productos y OPs de instalación, comentado hasta definir qué se muestra
                                        <div v-for="(producto, index) in productos">

                                            <div class="card ventanas-contrato mb-2"
                                                    style="border-left: 5px solid {{ '#f7b84b' }};"
                                                    data-referencia="@{{ producto.campo6 }}">


                                        --}}
                                                    {{-- data-bs-toggle="modal" data-bs-target="#myModal" disabled temporarily, replaced by inline dropdown above --}}
                                        {{--
                                                    <div class="card-body ventana-header"
                                                        style="cursor: pointer;"
                                                        data-bs-toggle="collapse"
                                                        aria-expanded="false"
                                                        :data-bs-target="'#instalacion-dropdown-' + index"
                                                        @click="listarOrdenesProduccionItemContrato(producto.id)">
                                                        <div class="d-flex align-items-center">
                                                            <div class="flex-grow-1 ms-3 col-2">
                                                                <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                                                    Referencia</p>
                                                                <span
                                                                    class=" mb-0 fw-bold text-info"><span>@{{ producto.campo6 }}</span></span>
                                                            </div>
                                                            <div class="flex-grow-1 ms-3 col-2">
                                                                <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                                                    Medidas</p>
                                                                <span class=" mb-0"><span>H
                                                                        @{{ formatearNumero(producto.campo12) }} X L
                                                                        @{{ formatearNumero(producto.campo10) }}</span></span>
                                                            </div>
                                                            <div class="flex-grow-1 ms-3 col-2 text-center">
                                                                <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                                                    Cantidad</p>
                                                                <span
                                                                    class=" mb-0"><span>x@{{ producto.campo14 }}</span></span>
                                                            </div>
                                                            <div class="flex-grow-1 ms-3 col-2">
                                                                <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                                                    Area Total</p>
                                                                <span class=" mb-0"><span>@{{ formatearNumero(producto.campo16) }}
                                                                        m2</span></span>
                                                            </div>
                                                            <div class="flex-shrink-0 align-self-center col-2">
                                                                <small class="{{ 'text-warning' }} fw-semibold">
                                                                    @{{ 'En proceso' }}
                                                                </small>
                                                            </div>
                                                            <div class="flex-shrink-0 align-self-center col-1"
                                                                style="position: relative; left: -40px;">
    
    
                                                                <svg width="70" height="70">
                                                                    <!-- Background circle -->
                                                                    <circle cx="35" cy="35" r="25"
                                                                        stroke="#e5e5e5" stroke-width="6"
                                                                        fill="none" />
    
                                                                    <!-- Progress circle -->
                                                                    <circle class="progress-circle" cx="35"
                                                                        cy="35" r="25"
                                                                        stroke="#f7b84b" stroke-width="6"
                                                                        fill="none" transform="rotate(-90 35 35)"
                                                                        :stroke-dasharray="2 * Math.PI * 25"
                                                                        :stroke-dashoffset="2 * Math.PI * 25 * (1 - 80 / 100)" />

                                                                    <!-- Percentage text -->
                                                                    <text class="progress-text" x="35" y="39"
                                                                        text-anchor="middle" font-size="13"
                                                                        font-weight="bold">
                                                                        80%
                                                                    </text>
                                                                </svg>
    
                                                            </div>
                                                            <div class="flex-shrink-0 align-self-center ms-1">
                                                                <i class="ri-arrow-right-s-fill ventana-toggle-icon"
                                                                    style="margin-left: -25px !important;font-size: 22px; color: #878a99;"></i>
                                                            </div>
                                                        </div><!-- end card body -->
                                                    </div>
                                                    <div class="collapse" :id="'instalacion-dropdown-' + index">
                                                        <div class="d-flex align-items-center justify-content-between px-4 py-2 border-top"
                                                            style="background-color: #fff; cursor: default;" @click.stop>
                                                            <span class="text-uppercase fw-semibold fs-12 text-muted">
                                                                <i class="ri-list-check me-1"></i> Órdenes de producción
                                                            </span>
                                                            <div class="dropdown" @click.stop>
                                                                <button class="btn btn-sm btn-soft-secondary d-flex align-items-center gap-1 dropdown-toggle"
                                                                    style="font-size: 12px;"
                                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                                    <i class="ri-settings-3-line" style="font-size: 14px;"></i> Acciones
                                                                </button>
                                                                <ul class="dropdown-menu dropdown-menu-end">
                                                                    <li>
                                                                        <a class="dropdown-item" href="#"
                                                                            data-bs-toggle="modal" data-bs-target="#myModal"
                                                                            @click.prevent="listarRemisionesPorItemContrato(producto.id, producto.campo6)">
                                                                            <i class="ri-file-list-3-line me-2"></i> Ver remisiones
                                                                        </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <template v-for="(orden, oIdx) in (ordenesPorProducto[producto.id] || [])" :key="oIdx">
                                                            <div class="card-body d-flex align-items-center border-top"
                                                                style="cursor: default;">
                                                                <div class="flex-grow-1 ms-3 col-2">
                                                                    <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">OP</p>
                                                                    <span class="mb-0"><span>@{{ orden.op || 'Sin op' }}</span></span>
                                                                </div>
                                                                <div class="flex-grow-1 ms-3 col-2">
                                                                    <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Medidas</p>
                                                                    <span class="mb-0"><span>@{{ (orden.H != null && orden.L != null) ? 'H ' + formatearNumero(orden.H) + ' X L ' + formatearNumero(orden.L) : '-' }}</span></span>
                                                                </div>
                                                                <div class="flex-grow-1 ms-3 col-2 text-center">
                                                                    <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Sistema</p>
                                                                    <span class="mb-0"><span>@{{ orden.sistema || '-' }}</span></span>
                                                                </div>
                                                                <div class="flex-grow-1 ms-3 col-2">
                                                                    <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Cantidad</p>
                                                                    <span class="mb-0"><span>@{{ orden.cantidad != null ? 'x' + orden.cantidad : '-' }}</span></span>
                                                                </div>
                                                                <div class="flex-shrink-0 align-self-center col-2">
                                                                    <span class="mb-0"><span class="badge bg-soft-success text-success">En proceso</span></span>
                                                                </div>
                                                                <div class="flex-shrink-0 align-self-center col-1">
                                                                    <span class="fw-bold text-success" style="margin-left: -20px;">90%</span>
                                                                </div>
                                                                <div class="flex-shrink-0 align-self-center ms-1" style="visibility: hidden;">
                                                                    <i style="font-size: 22px;"></i>
                                                                </div>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </div>
    
                                        </div>
                                        --}}

                                        {{-- Órdenes de producción del contrato; al desplegar una se ven sus piezas con el avance que reporta la app --}}
                                        <div v-for="orden in ordenesInstalacion" :key="orden.id">
                                            <div class="card ventanas-contrato mb-2" style="border-left: 5px solid #f7b84b;">
                                                <div class="card-body ventana-header"
                                                    style="cursor: pointer;"
                                                    data-bs-toggle="collapse"
                                                    aria-expanded="false"
                                                    :data-bs-target="'#instalacion-orden-' + orden.id"
                                                    @click="ListarPiezasOrdenProduccion(orden)">
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-grow-1 ms-2 col-3">
                                                            <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                                                Orden producción</p>
                                                            <span class="mb-0 fw-bold text-info">@{{ orden.orden_produccion }}</span>
                                                        </div>
                                                        <div class="flex-grow-1 ms-2 col-2">
                                                            <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                                                Cantidad</p>
                                                            <span class="mb-0">@{{ orden.cantidad_estructuras }}</span>
                                                        </div>
                                                        <div class="flex-grow-1 ms-2 col-2">
                                                            <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                                                Medidas</p>
                                                            <p class="mb-0">H: @{{ orden.alto }}</p>
                                                            <p class="mb-0">L: @{{ orden.largo }}</p>
                                                        </div>
                                                        <div class="flex-grow-1 ms-2 col-2">
                                                            <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                                                Área</p>
                                                            <p class="mb-0">Unit: @{{ calcularAreaInstalacion(orden.largo, orden.alto, 1) }}</p>
                                                            <p class="mb-0">Total: @{{ calcularAreaInstalacion(orden.largo, orden.alto, orden.cantidad_estructuras) }}</p>
                                                        </div>
                                                        <div class="flex-shrink-0 align-self-center col-1">
                                                            <svg width="70" height="70">
                                                                <circle cx="35" cy="35" r="25" stroke="#e5e5e5" stroke-width="6" fill="none" />
                                                                <circle cx="35" cy="35" r="25"
                                                                    :stroke="colorPorcentajeInstalacion(orden.porcentaje_instalacion)" stroke-width="6"
                                                                    fill="none" transform="rotate(-90 35 35)"
                                                                    :stroke-dasharray="2 * Math.PI * 25"
                                                                    :stroke-dashoffset="2 * Math.PI * 25 * (1 - orden.porcentaje_instalacion / 100)" />
                                                                <text x="35" y="39" text-anchor="middle" font-size="13" font-weight="bold">
                                                                    @{{ Math.round(orden.porcentaje_instalacion) }}%
                                                                </text>
                                                            </svg>
                                                        </div>
                                                        <div class="flex-shrink-0 align-self-center ms-1">
                                                            <i class="ri-arrow-right-s-fill ventana-toggle-icon"
                                                                style="font-size: 22px; color: #878a99;"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="collapse" :id="'instalacion-orden-' + orden.id">
                                                    <div class="d-flex align-items-center px-4 py-2 border-top" style="background-color: #fff;">
                                                        <span class="text-uppercase fw-semibold fs-12 text-muted">
                                                            <i class="ri-list-check me-1 align-middle"></i> Piezas
                                                        </span>
                                                    </div>
                                                    <div class="card-body d-flex align-items-center border-top"
                                                        v-for="pieza in (piezasPorOrden[orden.id] || [])" :key="pieza.pieza">
                                                        <div class="flex-grow-1 ms-3 col-2">
                                                            <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Pieza</p>
                                                            <span class="mb-0">@{{ pieza.pieza }}</span>
                                                        </div>
                                                        <div class="flex-grow-1 ms-3 col-2">
                                                            <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Recibida en obra</p>
                                                            <span :class="pieza.estado_recibe_obra == 1 ? 'badge bg-soft-success text-success' : 'badge bg-soft-secondary text-secondary'">
                                                                @{{ pieza.estado_recibe_obra == 1 ? 'Sí' : 'No' }}
                                                            </span>
                                                        </div>
                                                        <div class="flex-grow-1 ms-3 col-2">
                                                            <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Estado instalación</p>
                                                            <span :class="['badge', pieza.estado_instalacion === null ? 'bg-soft-secondary text-secondary' : (pieza.estado_instalacion == 0 ? 'bg-soft-warning text-warning' : 'bg-soft-success text-success')]">
                                                                @{{ pieza.estado_instalacion === null ? 'Pendiente' : (pieza.estado_instalacion == 0 ? 'En proceso' : 'Finalizado') }}
                                                            </span>
                                                        </div>
                                                        <div class="flex-grow-1 ms-3 col-2">
                                                            <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Instalación</p>
                                                            <span class="fw-bold">@{{ formatear_numeros(pieza.porcentaje_instalacion) }}%</span>
                                                        </div>
                                                    </div>
                                                    <div class="card-body border-top text-center text-muted"
                                                        v-if="piezasPorOrden[orden.id] && !piezasPorOrden[orden.id].length">
                                                        Sin piezas
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card" v-if="!ordenesInstalacion.length">
                                            <div class="card-body text-center text-muted">Sin órdenes de producción</div>
                                        </div>

                                        </div>
                                    {{-- Novedades de instalación (proceso 8) agrupadas por OP; solo lectura, se gestionan desde la app.
                                         Cada novedad sigue el diseño de las novedades de producción (comp-novedades-ordenes). --}}
                                    <div class="col-4">
                                        <div class="card">
                                            <div class="card-header d-flex align-items-center gap-3">
                                                <div class="avatar-xs flex-shrink-0">
                                                    <span class="avatar-title bg-soft-warning text-warning rounded-circle fs-16">
                                                        <i class="ri-alarm-warning-line"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h5 class="card-title mb-0">Novedades de instalación</h5>
                                                    <small class="text-muted">
                                                        @{{ totalNovedadesInstalacion('total') }} novedades ·
                                                        @{{ totalNovedadesInstalacion('pendientes') }} pendientes
                                                    </small>
                                                </div>
                                            </div>
                                            <div class="card-body p-2 novedades-instalacion-lista">
                                                <div class="text-center py-5 text-muted" v-if="!novedadesInstalacion.length">
                                                    <i class="ri-chat-off-line fs-22 d-block mb-2"></i>
                                                    <span class="fs-12">No hay novedades de instalación</span>
                                                </div>

                                                <div class="novedades-instalacion-op" v-for="grupo in novedadesInstalacion" :key="grupo.orden_produccion">
                                                    <a class="d-flex align-items-center gap-2 p-2 text-body" href="javascript: void(0);"
                                                        @click.prevent="ToggleOrdenNovedades(grupo.orden_produccion)">
                                                        <div class="flex-grow-1 min-w-0">
                                                            <h6 class="fs-14 fw-bold text-info mb-0">@{{ grupo.orden_produccion }}</h6>
                                                            <small class="text-muted d-block text-truncate">@{{ grupo.descripcion }}</small>
                                                        </div>
                                                        <span class="badge bg-soft-warning text-warning flex-shrink-0" v-if="grupo.pendientes">
                                                            @{{ grupo.pendientes }} @{{ grupo.pendientes == 1 ? 'pendiente' : 'pendientes' }}
                                                        </span>
                                                        <span class="badge bg-soft-success text-success flex-shrink-0" v-else>Al día</span>
                                                        <span class="badge bg-light text-muted flex-shrink-0" :title="grupo.novedades.length + ' novedades'">
                                                            <i class="ri-chat-3-line align-middle"></i> @{{ grupo.novedades.length }}
                                                        </span>
                                                        <i class="text-muted flex-shrink-0"
                                                            :class="ordenesNovedadesAbiertas[grupo.orden_produccion] ? 'las la-angle-up' : 'las la-angle-down'"></i>
                                                    </a>

                                                    <div class="profile-timeline border-top pt-3 px-1" v-show="ordenesNovedadesAbiertas[grupo.orden_produccion]">
                                                        <div class="accordion accordion-flush">
                                                            <div class="accordion-item border-0 pb-3" v-for="novedad in grupo.novedades" :key="novedad.codigo">
                                                                <div class="accordion-header">
                                                                    <a class="accordion-button p-2 shadow-none d-flex align-items-start w-100"
                                                                        :class="{ collapsed: !novedadesAbiertas[novedad.codigo] }"
                                                                        href="javascript: void(0);"
                                                                        @click.prevent="ToggleNovedadInstalacion(novedad.codigo)">
                                                                        <div class="d-flex flex-grow-1 min-w-0 align-items-start w-100">
                                                                            <div class="flex-shrink-0 avatar-xs">
                                                                                <div class="avatar-title bg-soft-primary text-primary rounded-circle shadow fs-12">
                                                                                    @{{ inicialesUsuario(novedad.usuario_crea) }}
                                                                                </div>
                                                                            </div>
                                                                            <div class="flex-grow-1 ms-3 min-w-0 w-100">
                                                                                <div class="d-flex align-items-start justify-content-between gap-2 w-100">
                                                                                    <h6 class="fs-14 text-break flex-grow-1 min-w-0 mb-0">@{{ novedad.usuario_crea || 'Usuario desconocido' }}</h6>
                                                                                    <div class="d-flex flex-shrink-0 align-items-center gap-1">
                                                                                        <span class="badge bg-soft-warning text-warning" v-if="novedad.estado == 1">Pendiente</span>
                                                                                        <span class="badge bg-soft-success text-success" v-else>Finalizada</span>
                                                                                        <span class="text-muted lh-1">
                                                                                            <i style="font-size: 10px;" :class="novedadesAbiertas[novedad.codigo] ? 'las la-angle-up' : 'las la-angle-down'"></i>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="mt-1 mb-0 text-break w-100">
                                                                                    <span class="fw-semibold text-body">Instalación - </span><small class="text-muted text-uppercase">@{{ formatearFechaNovedad(novedad.fecha) }}</small>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                                <div class="accordion-collapse collapse" :class="{ show: novedadesAbiertas[novedad.codigo] }">
                                                                    <div class="accordion-body ms-2 ps-5 py-1 pe-1">
                                                                        <p class="text-muted mb-0">@{{ novedad.descripcion }}</p>

                                                                        <p class="mb-0 mt-1 fs-12 fw-semibold text-primary">
                                                                            <i class="ri-stack-line me-1 align-middle"></i>@{{ novedad.piezas.length ? 'Piezas: ' + novedad.piezas.join(', ') : 'Toda la orden' }}
                                                                        </p>

                                                                        {{-- Adjuntos como tarjetas de archivo; el panel es angosto, por eso uno por fila --}}
                                                                        <div class="row g-2 mt-1" v-if="novedad.adjuntos.length">
                                                                            <div class="col-12" v-for="(adjunto, aIdx) in novedad.adjuntos" :key="aIdx">
                                                                                <div class="border rounded border-dashed p-2">
                                                                                    <div class="d-flex align-items-center">
                                                                                        <div class="flex-shrink-0 me-3">
                                                                                            <div class="avatar-sm">
                                                                                                <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                                                                    <i :class="iconoAdjuntoNovedad(adjunto.extension)"></i>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="flex-grow-1 overflow-hidden">
                                                                                            <h5 class="fs-13 mb-1">
                                                                                                <a href="javascript: void(0);" class="text-body text-truncate d-block"
                                                                                                    :title="adjunto.nombre + '.' + adjunto.extension"
                                                                                                    @click.prevent="MostrarAdjuntoNovedad(adjunto)">@{{ adjunto.nombre }}.@{{ adjunto.extension }}</a>
                                                                                            </h5>
                                                                                            <div class="text-muted fs-12">@{{ formatear_numeros(adjunto.tamano_mb) }}MB</div>
                                                                                        </div>
                                                                                        <div class="flex-shrink-0 ms-2">
                                                                                            <a :href="adjunto.url" :download="adjunto.nombre + '.' + adjunto.extension"
                                                                                                class="btn btn-icon text-muted btn-sm fs-18" title="Descargar">
                                                                                                <i class="ri-download-2-line"></i>
                                                                                            </a>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    {{-- Respuesta de cierre (solo cuando está finalizada) --}}
                                                                    <div class="profile-timeline" v-if="novedad.estado == 2">
                                                                        <div class="accordion accordion-flush ps-5 pe-2">
                                                                            <div class="accordion-item border-0 col-12">
                                                                                <div class="accordion-header">
                                                                                    <a class="accordion-button p-2 shadow-none d-flex align-items-start w-100" href="javascript: void(0);">
                                                                                        <div class="d-flex flex-grow-1 min-w-0 align-items-start w-100">
                                                                                            <div class="flex-shrink-0 avatar-xs">
                                                                                                <div class="avatar-title bg-soft-success text-success rounded-circle shadow fs-12">
                                                                                                    @{{ inicialesUsuario(novedad.usuario_cierre) }}
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="flex-grow-1 ms-3 min-w-0 w-100">
                                                                                                <div class="d-flex align-items-start justify-content-between gap-2 w-100">
                                                                                                    <h6 class="fs-14 text-break flex-grow-1 min-w-0 mb-0">@{{ novedad.usuario_cierre || 'Usuario desconocido' }}</h6>
                                                                                                    <span class="badge bg-soft-success text-success flex-shrink-0">Finalizó</span>
                                                                                                </div>
                                                                                                <div class="mt-1 mb-0 text-break w-100">
                                                                                                    <span class="fw-semibold text-body">Instalación - </span><small class="text-muted text-uppercase">@{{ formatearFechaNovedad(novedad.fecha_cierre) }}</small>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </a>
                                                                                </div>
                                                                                <div class="accordion-body ms-2 ps-5 py-1">
                                                                                    <span class="text-muted" v-if="novedad.observacion_cierre">@{{ novedad.observacion_cierre }}</span>
                                                                                    <span class="text-muted fst-italic" v-else>Sin observación</span>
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
                                    </div>

                                    {{-- Totales de instalación, comentados hasta definir qué se muestra
                                    <div class="col-4">                                        <div class="card">
                                            <div class="card-header">
                                                <div class="d-flex align-items-center">
                                                    <h5 class="card-title mb-0 flex-grow-1 mb-1 mt-1">Totales</h5>
                                                </div>
                                            </div>
                                            <div class="card-body px-0">
                                                <div class="d-flex align-items-center mb-3">
                                                    <div class="avatar-sm flex-shrink-0"><span
                                                            class="avatar-title bg-light text-success rounded-circle fs-3"><i
                                                                class="ri-money-dollar-circle-fill align-middle"></i></span>
                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                                            Total Instalado</p>
                                                        <h4 class="mb-0">
                                                            @{{ formatearNumero(totalInstalado) }} m2</h4>
                                                    </div>
                                                    <div class="flex-shrink-0 align-self-end mb-2"><span
                                                            class="badge bg-soft-secondary text-secondary">@{{ formatearNumero(porcentajeInstalado) }}%
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-center mb-3 mt-4">
                                                    <div class="avatar-sm flex-shrink-0"><span
                                                            class="avatar-title bg-light text-warning rounded-circle shadow fs-3"><i
                                                                class="ri-money-dollar-circle-fill align-middle"
                                                                style="font-size: 25px;"></i></span></div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                                            Total en Instalación</p>
                                                        <h4 class="mb-0">
                                                            @{{ formatearNumero(totalEnInstalacion) }} m2</h4>
                                                    </div>
                                                    <div class="flex-shrink-0 align-self-end mb-2"><span
                                                            class="badge bg-soft-secondary text-secondary">@{{ formatearNumero(porcentajeEnInstalacion) }}%
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-center mt-4">
                                                    <div class="avatar-sm flex-shrink-0"><span
                                                            class="avatar-title bg-light text-danger rounded-circle shadow fs-3"><i
                                                                class="ri-money-dollar-circle-fill align-middle"
                                                                style="font-size: 25px;"></i></span></div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                                            Total Sin Instalar</p>
                                                        <h4 class="mb-0">
                                                            <span>@{{ formatearNumero(totalSinInstalar) }} m2</span></h4>
                                                    </div>
                                                    <div class="flex-shrink-0 align-self-end mb-2"><span
                                                            class="badge bg-soft-secondary text-secondary">@{{ formatearNumero(porcentajeSinInstalar) }}%
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    --}}

                                </div>
                                <!-- end col -->
                            </div>
                            <!-- end row -->
                        </div>

                        {{-- Modales de remisiones de instalación, comentados hasta definir qué se muestra
                        <div id="myModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel"
                            aria-hidden="true" style="display: none;">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header mt">
                                        <h5 class="modal-title" id="myModalLabel">Remisión @{{ referenciaRemisionActual }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"> </button>
                                    </div>
                                    <div class="modal-body mymodal">
                                        <div class="card-body">
                                            <div class="table-responsive table-card">
                                                <table
                                                    class="table align-middle table-borderless table-centered table-nowrap mt-3">
                                                    <thead class="text-muted table-light">
                                                        <tr>
                                                            <th>Nro. Remisión</th>
                                                            <th>Cantidad</th>
                                                            <th>Fecha</th>
                                                            <th>Estado</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="myModalBody">
                                                        <tr v-for="(rem, rIdx) in remisionesPorProducto" :key="rIdx"
                                                            style="cursor: pointer;"
                                                            data-bs-toggle="modal" data-bs-target="#modalRemision"
                                                            @click="ListarInformacionGeneralRemision(rem.id); listarDetalleArticulosRemision(rem.id)">
                                                            <td>@{{ rem.codigo || '-' }}</td>
                                                            <td>@{{ rem.cantidad != null ? rem.cantidad : '-' }}</td>
                                                            <td>@{{ rem.fecha || '-' }}</td>
                                                            <td>
                                                                <span :class="rem.estado === 'Completado'
                                                                    ? 'badge bg-soft-success text-success'
                                                                    : 'badge bg-soft-warning text-warning'">
                                                                    @{{ rem.estado || '-' }}
                                                                </span>
                                                            </td>
                                                        </tr>
                                                        <tr v-if="!remisionesPorProducto.length" style="cursor: default; pointer-events: none;">
                                                            <td colspan="4" class="text-center text-muted">Sin remisiones</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div><!-- /.modal-dialog -->
                                    </div><!-- /.modal -->
                                    <div class="modal-footer myfooter flex-column flex-sm-row gap-2">
                                        <button type="button" class="btn btn-primary"
                                            data-bs-dismiss="modal">Cerrar</button>
                                    </div> <!-- table-responsive -->
                                </div>
                            </div>
                        </div><!-- /.modal -->

                        <div id="modalRemision" class="modal fade" tabindex="-1"
                            aria-labelledby="modalRemisionLabel" aria-hidden="true">
                            <div class="modal-dialog modal-xl">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalRemisionLabel">Remisión N° @{{ response_general_remision.codigo_remision || '' }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="card">
                                            <div class="d-flex align-items-start justify-content-between flex-nowrap mb-2">
                                                <h4 class="card-title fw-semibold mb-0" style="margin: 25px;">Información general</h4>
                                            </div>
                                            <div class="card-body" style="padding-bottom: 0px;">
                                                <div class="text-muted">
                                                    <div class="row mb-2">
                                                        <div class="col-4">
                                                            <h6 class="mb-1 fw-semibold">Obra</h6>
                                                            <p class="text-uppercase">@{{ response_general_remision.obra || '-' }}</p>
                                                        </div>
                                                        <div class="col-3">
                                                            <h6 class="mb-1 fw-semibold">Codigo Obra</h6>
                                                            <p class="text-uppercase">@{{ response_general_remision.codigo_obra || '-' }}</p>
                                                        </div>
                                                        <div class="col-5">
                                                            <h6 class="mb-1 fw-semibold">Codigo Remisión</h6>
                                                            <p class="text-uppercase">@{{ response_general_remision.codigo_remision || '-' }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-2">
                                                        <div class="col-md-4">
                                                            <h6 class="mb-1 fw-semibold">Ciudad</h6>
                                                            <p class="text-uppercase">@{{ response_general_remision.ciudad || '-' }}</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <h6 class="mb-1 fw-semibold">Dirección</h6>
                                                            <p class="text-uppercase">@{{ response_general_remision.direccion || '-' }}</p>
                                                        </div>
                                                        <div class="col-md-5">
                                                            <h6 class="mb-1 fw-semibold">Fecha</h6>
                                                            <p class="text-uppercase">@{{ response_general_remision.fecha || '-' }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-2">
                                                        <div class="col-md-4">
                                                            <h6 class="mb-1 fw-semibold">Transportadora</h6>
                                                            <p class="text-uppercase">@{{ response_general_remision.transportadora || '-' }}</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <h6 class="mb-1 fw-semibold">Conductor</h6>
                                                            <p class="text-uppercase">@{{ (response_general_remision.conductor_nombre || '') + ' ' + (response_general_remision.conductor_apellido || '') }}</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <h6 class="mb-1 fw-semibold">Placas vehiculo</h6>
                                                            <p class="text-uppercase">@{{ response_general_remision.placa_vehiculo || '-' }}</p>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <h6 class="mb-1 fw-semibold">N° Sello Seguridad</h6>
                                                            <p class="text-uppercase">@{{ response_general_remision.sello_seguridad || '-' }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="pt-3 border-top border-top-dashed" style="margin: 15px; margin-top: 0px;">
                                                <h6 class="mb-3 fw-semibold text-uppercase">Observaciones</h6>
                                                <p class="text-muted">@{{ response_general_remision.observaciones || '-' }}</p>
                                            </div>
                                            <div class="pt-3 border-top border-top-dashed mt-4" style="margin: 15px">
                                                <h6 class="mb-3 fw-semibold text-uppercase">Adjuntos</h6>
                                                <div class="row g-3">
                                                    <div class="col-xxl-4 col-lg-6">
                                                        <div class="border rounded border-dashed p-2">
                                                            <div class="d-flex align-items-center">
                                                                <div class="flex-shrink-0 me-3">
                                                                    <div class="avatar-sm">
                                                                        <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                                            <i class="ri-file-pdf-line"></i>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="flex-grow-1 overflow-hidden">
                                                                    <h5 class="fs-13 mb-1">REMISION.pdf</h5>
                                                                    <div>2.2MB</div>
                                                                </div>
                                                                <div class="flex-shrink-0 ms-2">
                                                                    <div class="d-flex gap-1">
                                                                        <button type="button" class="btn btn-icon text-muted btn-sm fs-18"><i class="ri-download-2-line"></i></button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- end col -->
                                                    <div class="col-xxl-4 col-lg-6">
                                                        <div class="border rounded border-dashed p-2">
                                                            <div class="d-flex align-items-center">
                                                                <div class="flex-shrink-0 me-3">
                                                                    <div class="avatar-sm">
                                                                        <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                                            <i class="ri-image-2-line"></i>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="flex-grow-1 overflow-hidden">
                                                                    <h5 class="fs-13 mb-1">FIRMA_PLANTA.png</h5>
                                                                    <div>2.4MB</div>
                                                                </div>
                                                                <div class="flex-shrink-0 ms-2">
                                                                    <div class="d-flex gap-1">
                                                                        <button type="button" class="btn btn-icon text-muted btn-sm fs-18"><i class="ri-download-2-line"></i></button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- end col -->
                                                    <div class="col-xxl-4 col-lg-6">
                                                        <div class="border rounded border-dashed p-2">
                                                            <div class="d-flex align-items-center">
                                                                <div class="flex-shrink-0 me-3">
                                                                    <div class="avatar-sm">
                                                                        <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                                            <i class="ri-image-2-line"></i>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="flex-grow-1 overflow-hidden">
                                                                    <h5 class="fs-13 mb-1">FIRMA_OBRA.png</h5>
                                                                    <div>2.4MB</div>
                                                                </div>
                                                                <div class="flex-shrink-0 ms-2">
                                                                    <div class="d-flex gap-1">
                                                                        <button type="button" class="btn btn-icon text-muted btn-sm fs-18"><i class="ri-download-2-line"></i></button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- end col -->
                                                </div>
                                                <!-- end row -->
                                            </div>
                                        </div>
                                        <div class="table-responsive table-card" style="padding-left: 20px; padding-right: 20px;">
                                            <table
                                                class="table align-middle table-borderless table-centered table-nowrap mt-3" style="margin-top: 10px; margin-bottom: 10px;">
                                                <thead class="text-muted table-light">
                                                    <tr>
                                                        <th>OP</th>
                                                        <th>Descripción</th>
                                                        <th class="text-center">Cant.</th>
                                                        <th class="text-center">Cant. Art.</th>
                                                        <th style="width: 1%; white-space: normal;">Articulos</th>
                                                        <th class="text-center">Cant. Entregada</th>
                                                        <th class="text-center">Cant. Recibida</th>
                                                        <th>Estado</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(detalle, dIdx) in response_detalle_articulos_remision" :key="dIdx">
                                                        <td>@{{ detalle.op || '-' }}</td>
                                                        <td>@{{ detalle.descripcion || '-' }}</td>
                                                        <td class="text-center">@{{ detalle.cantidad_estructuras != null ? detalle.cantidad_estructuras : '-' }}</td>
                                                        <td class="text-center">@{{ detalle.cantidad_articulos != null ? detalle.cantidad_articulos : '-' }}</td>
                                                        <td>@{{ detalle.articulos || '-' }}</td>
                                                        <td class="text-center">2</td>
                                                        <td class="text-center">
                                                            <div class="d-flex align-items-center justify-content-center gap-1" v-if="!detalle.editandoCantidadRecibida">
                                                                <span>@{{ detalle.cantidad_recibida != null ? detalle.cantidad_recibida : '-' }}</span>
                                                                <button type="button" class="btn btn-icon btn-sm text-muted" title="Editar cantidad recibida" v-if="PuedeEditarCantidadRecibida(detalle)" @click="EditarCantidadRecibida(detalle)">
                                                                    <i class="ri-pencil-line"></i>
                                                                </button>
                                                            </div>
                                                            <div class="d-flex align-items-center justify-content-center gap-1" v-else>
                                                                <input type="number" class="form-control form-control-sm text-center" style="width: 70px;" v-model="detalle.cantidadRecibidaEditada">
                                                                <button type="button" class="btn btn-icon btn-sm"
                                                                    :class="EsCantidadRecibidaValida(detalle) ? 'text-success' : 'text-danger'"
                                                                    :style="EsCantidadRecibidaValida(detalle) ? '' : 'cursor: not-allowed;'"
                                                                    :title="EsCantidadRecibidaValida(detalle) ? 'Guardar cantidad recibida' : 'Cantidad inválida'"
                                                                    @click="GuardarCantidadRecibida(detalle)">
                                                                    <i :class="EsCantidadRecibidaValida(detalle) ? 'ri-check-line' : 'ri-forbid-line'"></i>
                                                                </button>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <span :class="detalle.cantidad_recibida >= detalle.cantidad_estructuras
                                                                ? 'badge bg-success'
                                                                : 'badge bg-warning'">
                                                                @{{ detalle.cantidad_recibida >= detalle.cantidad_estructuras ? 'Completado' : 'En transito' }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                    <tr v-if="!response_detalle_articulos_remision.length">
                                                        <td colspan="8" class="text-center text-muted">Sin artículos</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light"
                                            id="btnBackToMyModal">Atrás</button>
                                        <button type="button" class="btn btn-primary"
                                            data-bs-dismiss="modal">Cerrar</button>
                                    </div>
                                </div><!-- /.modal-content -->
                            </div><!-- /.modal-dialog -->
                        </div><!-- /.modal -->
                        --}}
                    </div>
                    <!-- end col -->
                </div>
                <!-- end row -->
            </div>

                        <div class="modal fade" id="exampleModalPostVenta" tabindex="-1"
                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Agregar Detalle</h5>
                                        <button type="button" class="btn btn-sm btn-close" data-bs-dismiss="modal"
                                            aria-label="Close" @click="CerrarModal()"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <div class="mb-3">
                                                <label class="form-label" for="">Descripción</label>
                                                <textarea name="" id="txt_desc_post" cols="30" rows="2" placeholder="Ingrese descripción"
                                                    v-model="registroPostVenta.descripcion" class="form-control accion"></textarea>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                            <div class="col mb-3">
                                                <label class="form-label" for="txt_cantidad">Cantidad</label>
                                                <input type="text" id="txt_cantidad_postventa"
                                                    v-model="registroPostVenta.cantidad" placeholder="Ingrese cantidad"
                                                    class="form-control accion">
                                            </div>
                                            <div class="col mb-3">
                                                <label class="form-label" for="txt_valor">Valor</label>
                                                <input type="text" id="txt_valor_postventa"
                                                    v-model="registroPostVenta.valor" placeholder="Ingrese valor"
                                                    class="form-control accion">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button id="btn_crear" type="button" class="btn btn-sm btn-success"
                                            @click="CrearPostVenta()">
                                            <i class="fas fa-save"></i>&nbsp;Guardar
                                        </button>
                                        <button type="button" class="btn btn-sm btn-light"
                                            data-bs-dismiss="modal">Cerrar</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="ModalTercero" tabindex="-1"
                            aria-labelledby="ModalTerceroLabel">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold" id="ModalTerceroLabel">Cliente</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="javascript:void(0);">
                                            <div class="row g-3">
                                                <div class="col-12">
                                                    <div>
                                                        <label for="sel_tipo_identificacion" class="form-label">Tipo
                                                            Identificación</label>
                                                        <select name="" id="sel_tipo_identificacion"
                                                            class="accion select2" style="width: 100%;">
                                                            <option value="0">Seleccione...</option>
                                                            <option v-for="role in tiposIdentificacion"
                                                                :value="role.id">
                                                                @{{ role.descripcion }}
                                                            </option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-8">
                                                    <div>
                                                        <label for="lastName" class="form-label">Identificación</label>
                                                        <input type="text" class="form-control"
                                                            id="txt_cliente_identificacion"
                                                            placeholder="Ingrese Identificación"
                                                            v-model="registroCliente.identificacion">
                                                    </div>
                                                </div>
                                                {{-- v-show="mostrarDV==true" --}}
                                                <div class="col-md-4">
                                                    <div>
                                                        <label for="lastName" class="form-label">Dígito
                                                            Verificación</label>
                                                        <input type="text" class="form-control"
                                                            placeholder="Ingrese dígito verificación de la identificación"
                                                            v-model="registroCliente.dv">
                                                    </div>
                                                </div>
                                                <div class="col-md-12" v-if="registroCliente.tipoIdentificacion != 6">
                                                    <div>
                                                        <label for="firstName" class="form-label">Nombres</label>
                                                        <input type="text" class="form-control"
                                                            id="txt_cliente_nombre" placeholder="Ingrese Nombres"
                                                            v-model="registroCliente.nombres">
                                                    </div>
                                                </div>
                                                <div class="col-md-12" v-if="registroCliente.tipoIdentificacion != 6">
                                                    <div>
                                                        <label for="lastName" class="form-label">Apellidos</label>
                                                        <input type="text" class="form-control"
                                                            id="txt_cliente_apellido" placeholder="Ingrese Apellidos"
                                                            v-model="registroCliente.apellidos">
                                                    </div>
                                                </div>
                                                <div class="col-md-12" v-if="registroCliente.tipoIdentificacion == 6">
                                                    <div>
                                                        <label for="lastName" class="form-label">Razón Social</label>
                                                        <input type="text" class="form-control"
                                                            id="txt_razonSocial" placeholder="Ingrese Razón Social"
                                                            v-model="registroCliente.razonSocial">
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn  btn-sm btn-success"
                                        @click="GuardarClienteContrato()"><i
                                            class="fas fa-save"></i>&nbsp;Guardar</button>
                                    <button type="button" class="btn btn-sm btn-light"
                                        data-bs-dismiss="modal">Cerrar</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="ModalObra" tabindex="-1" aria-labelledby="ModalObragridLabel">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="ModalObragridLabel">Proyecto</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="javascript:void(0);">
                                        <div class="row g-3">
                                            <div class="col-md-12">
                                                <div>
                                                    <label for="txt_nombre_obra" class="form-label">Nombre</label>
                                                    <input type="text" class="form-control" id="txt_nombre_obra"
                                                        placeholder="Ingrese nombre ubicación"
                                                        v-model="registroObraCliente.nombre">
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-md-12">
                                                <div>
                                                    <label for="txt_direccion_obra" class="form-label">Dirección</label>
                                                    <input type="text" class="form-control" id="txt_direccion_obra"
                                                        placeholder="Ingrese dirección ubicación"
                                                        v-model="registroObraCliente.direccion">
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-md-12">
                                                <div>
                                                    <label for="sel_municipio_obra" class="form-label">Municipio</label>
                                                    <select id="sel_municipio_obra" class="select2Obra"
                                                        style="width: 100%;">
                                                        <option value="0">Seleccione...</option>
                                                        <option v-for="role in municipios" :value="role.id_municipio">
                                                            @{{ role.municipio }} - @{{ role.departamento }}
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12" v-show="mostrarLugarExterior">
                                                <div>
                                                    <label for="sel_pais_obra" class="form-label">País</label>
                                                    <select id="sel_pais_obra" class="select2Obra"
                                                        style="width: 100%;">
                                                        <option value="0">Seleccione...</option>
                                                        <option v-for="role in paises" :value="role.id">
                                                            <span v-if="role.id != 42">@{{ role.descripcion }}</span>
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <div>
                                                    <label for="txt_direccion_obra" class="form-label">Nombre
                                                        Contacto</label>
                                                    <input type="text" class="form-control"
                                                        id="txt_nombre_contacto" placeholder="Ingrese nombre "
                                                        v-model="registroObraCliente.nombreContacto">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div>
                                                    <label for="txt_direccion_obra" class="form-label">Correo</label>
                                                    <input type="text" class="form-control"
                                                        id="txt_correo_contacto" placeholder="Ingrese correo"
                                                        v-model="registroObraCliente.correoContacto">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div>
                                                    <label for="txt_direccion_obra" class="form-label">Teléfono</label>
                                                    <input type="text" class="form-control"
                                                        id="txt_telefono_contacto" placeholder="Ingrese teléfono"
                                                        v-model="registroObraCliente.telefonoContacto">
                                                </div>
                                            </div>
                                            <!--end col-->
                                        </div>
                                        <!--end row-->
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn btn-sm btn-success" @click="CrearObra()"><i
                                            class="fas fa-save"></i>&nbsp;Guardar</button>
                                    <button type="button" class="btn btn-sm btn-light"
                                        data-bs-dismiss="modal">Cerrar</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal -->
                    <div class="modal fade" id="iframeModal" tabindex="-1" role="dialog"
                        aria-labelledby="iframeModalTitle" aria-hidden="true" style="width: 100% !important; ">
                        <div class="modal-dialog modal-fullscreen" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="iframeModalTitle">Detalles del documento</h5>
                                    <button type="button" class="btn btn-sm btn-close" data-bs-dismiss="modal"
                                        aria-label="Close">
                                        <span aria-hidden="true"></span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <iframe id="frame_vale" src="" frameborder="0"
                                        style="width:100% !important;height: 100% !important;"></iframe>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-sm btn-soft-dark mt-3"
                                        data-bs-dismiss="modal">Cerrar</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- modal --}}
                    <div class="modal fade" id="ModalSeguimientos" tabindex="-1"
                        aria-labelledby="exampleModalgridLabel">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold" id="exampleModalgridLabel">Seguimiento</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="javascript:void(0);">
                                        <div class="row g-3">
                                            <div class="col-md-12">
                                                <div>
                                                    <label for="sel_tipo_seguimiento" class="form-label">Tipo
                                                        Seguimiento</label>
                                                    {{-- <input type="text" class="form-control" id="firstName" placeholder="Enter firstname"> --}}
                                                    <select id="sel_tipo_seguimiento" class=" select2Seguimiento "
                                                        style="width: 100%;">
                                                        <option value="0">Seleccione...</option>
                                                        <option value="1">Comentario</option>
                                                        <option value="2">Compromiso</option>
                                                        {{-- <option v-for="role in municipios" :value="role.id_municipio">
                                                @{{ role.municipio }} - @{{ role.departamento }}
                                            </option> --}}
                                                    </select>
                                                </div>
                                            </div><!--end col-->
                                            <div class="col-md-12">
                                                <div class="form-check form-switch form-switch-success mb-2"
                                                    v-if="registroSeguimiento.tipoSeguimiento != 2">
                                                    <input class="form-check-input" type="checkbox" role="switch"
                                                        id="flexSwitchCheckRightDisabled" checked=""
                                                        v-model="registroSeguimiento.paraCliente">
                                                    <label class="form-check-label"
                                                        for="flexSwitchCheckRightDisabled">Para el
                                                        cliente</label>
                                                </div>
                                            </div>
                                            <div class="col-md-12" id="sel_responsable">
                                                <div>
                                                    <label for="sel_responsable_seguimiento"
                                                        class="form-label">Responsable</label>
                                                    <select id="sel_responsable_seguimiento" class="select2Seguimiento"
                                                        style="width: 100%;">
                                                        <option value="0">Seleccione...</option>
                                                        <option v-for="role in usuarios" :value="role.id">
                                                            @{{ role.name }}
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div>
                                                    <label for="" class="form-label">Descripción</label>
                                                    {{-- <input type="text" class="form-control" id="ingrese descripción" placeholder="Enter lastname">
                                            --}}
                                                    <textarea name="" id="" cols="30" rows="10" class="form-control"
                                                        v-model="registroSeguimiento.descripcion" style="height: auto"></textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <label for="" class="form-label">Archivo (opcional)</label>
                                                <input type="file" id="file_imagen_seguimiento"
                                                    class="dropify form-control"
                                                    accept=".pdf, image/*, .doc, .docx, .xls, .xlsx" />
                                            </div>
                                        </div><!--end row-->
                                    </form>
                                </div>
                                <div class="modal-footer border-top-dashed" style="text-align: right">
                                    <button class="btn btn-sm btn-success" @click="GuardarSeguimientoContrato()"
                                        v-if="botonMostrarSeguimiento=='Nuevo'"><i
                                            class="fas fa-save"></i>&nbsp;Guardar</button>
                                    <button class="btn btn-sm btn-success" @click="ActualizarSeguimientoContrato()"
                                        v-if="botonMostrarSeguimiento=='Mostrar'"><i
                                            class="fas fa-save"></i>&nbsp;Actualizar</button>
                                    <button type="button" class="btn btn-sm btn-light"
                                        data-bs-dismiss="modal">Cerrar</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- modal --}}
                    <div class="modal fade" id="ModalArchivoCompromiso" tabindex="-1"
                        aria-labelledby="exampleModalgridLabel">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalgridLabel">Adjunto</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="javascript:void(0);">
                                        <div class="row g-3">
                                            <div class="col-md-12">
                                                <div>
                                                    <label for="txt_nombre_obra" class="form-label">Archivo</label>
                                                    <input type="file" id="file_imagen_comprimiso"
                                                        name="file_imagen_comprimiso" class="dropify form-control" />
                                                </div>
                                            </div><!--end col-->
                                        </div><!--end row-->
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn btn-sm btn-success" @click="GuardarArchivoCompromiso()"><i
                                            class="fas fa-save"></i>&nbsp;Guardar</button>
                                    <button type="button" class="btn btn-sm btn-default"
                                        data-bs-dismiss="modal">Cerrar</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="ModalImportacion" tabindex="-1"
                        aria-labelledby="exampleModalgridLabel">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalgridLabel">Adjunto</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="javascript:void(0);">
                                        <div class="row g-3">
                                            <div class="col-md-12">
                                                <div>
                                                    <label for="txt_nombre_obra" class="form-label">Archivo</label>
                                                    <input type="file" id="file_imagen_importacion"
                                                        name="file_imagen_importacion" class="dropify form-control" />
                                                </div>
                                            </div><!--end col-->
                                        </div><!--end row-->
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn btn-sm btn-success" @click="GuardarArchivoImportacion()"><i
                                            class="fas fa-save"></i>&nbsp;importar</button>
                                    {{-- <button class="btn btn-sm btn-success" @click="ActualizarArchivoContrato()" v-if="botonMostrarAdjunto=='Mostrar'" >Actualizar</button>  --}}
                                    {{-- <button class="btn btn-sm btn-success" @click="ActualizarArchivoContrato()">Actualizar</button>
                        <button class="btn btn-sm btn-success" @click="GuardarArchivoTercero()"  v-if="botonMostrarAdjunto=='Nuevo'" >Guardar</button> --}}
                                    <button type="button" class="btn btn-sm btn-default"
                                        data-bs-dismiss="modal">Cerrar</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="ModalMiembro" tabindex="-1"
                        aria-labelledby="exampleModalgridLabel">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalgridLabel">Miembro</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="col--md-12">
                                        <div>
                                            <label for="sel_miembro" class="form-label">Miembro</label>
                                            <select id="sel_miembro" class=" select2Miembro " style="width: 100%;">
                                                <option value="0">Seleccione...</option>
                                                <option v-for="role in usuarios" :value="role.id">
                                                    @{{ role.name }}
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn btn-sm btn-success" @click="ActualizarMiembroContrato()"
                                        v-if="botonMostrarMiembro=='Editar'"><i
                                            class="fas fa-save"></i>&nbsp;Actualizar</button>
                                    <button class="btn btn-sm btn-success" @click="GuardarMiembroContrato()"
                                        v-if="botonMostrarMiembro=='Nuevo'"><i
                                            class="fas fa-save"></i>&nbsp;Guardar</button>
                                    <button type="button" class="btn btn-sm btn-default"
                                        data-bs-dismiss="modal">Cerrar</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="ModalAprobacion" tabindex="-1"
                        aria-labelledby="exampleModalgridLabel">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalgridLabel">Código de Obra 1</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <!-- Secondary Alert -->
                                    <div class="alert alert-secondary alert-border-left alert-dismissible fade shadow show alert-cod"
                                        role="alert">
                                        <i class="ri-check-double-line me-3 align-middle"></i> <strong>Alerta</strong> -
                                        El
                                        contrato
                                        ya tiene código de obra
                                    </div>
                                    <div class="mb-3">
                                        <label for="txt_direccion_obra" class="form-label">Código</label>
                                        <input type="text" class="form-control text-uppercase"
                                            id="txt_direccion_obra" placeholder="Ingrese código de obra"
                                            v-model="codigoRadicacion.codigoObra" disabled>
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="form-label">Fecha Inicio</label>
                                        <input type="date" class="form-control" id="txt_fecha_inicio_aprobar">
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="form-label">Fecha Fin</label>
                                        <input type="date" class="form-control" id="txt_fecha_fin_aprobar">
                                    </div>
                                </div>
                                <div class="modal-footer border-top-dashed">
                                    {{-- <button class="btn btn-sm btn-success btn-cod-obra" @click="ActualizarMiembroContrato()"  ><i class="fas fa-save"></i>&nbsp;Actualizar</button> --}}
                                    <button class="btn btn-sm btn-success btn-cod-obra"
                                        @click="GuardarCodigoRadicacion()">
                                        <i class="fas fa-save"></i>&nbsp;Guardar
                                    </button>
                                    <button type="button" class="btn btn-sm btn-soft-dark"
                                        data-bs-dismiss="modal">Cerrar</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="modalAlistamientos" tabindex="-1"
                        aria-labelledby="exampleModalgridLabel">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalgridLabel">Alistamiento</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="col-md-12">
                                        <label for="" class="form-label">Archivo (opcional)</label>
                                        <input type="file" id="file_alistamientos" class="dropify form-control"
                                            accept=".pdf, image/*, .doc, .docx, .xls, .xlsx" />
                                    </div>
                                </div>
                                <div class="modal-footer border-top-dashed">
                                    {{-- <button class="btn btn-sm btn-success btn-cod-obra" @click="ActualizarMiembroContrato()"  ><i class="fas fa-save"></i>&nbsp;Actualizar</button> --}}
                                    <button class="btn btn-sm btn-success btn-cod-obra"
                                        @click="GuardarAlistamientoContrato()"><i
                                            class="fas fa-save"></i>&nbsp;Guardar</button>
                                    <button type="button" class="btn btn-sm btn-soft-dark"
                                        data-bs-dismiss="modal">Cerrar</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="modal_items_nueva_cotizacion" tabindex="-1"
                        data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog"
                        aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-scrollable"
                            :class="nuevosProductos.length > 0 ? 'modal-fullscreen' : 'modal-xl'">
                            <div class="modal-content">
                                <div class="modal-header bg-light p-3">
                                    <h5 class="modal-title" id="exampleModalgridLabel">Cambios y adicionales</h5>
                                    <button type="button" class="btn-close" @CerrarModalCambios()
                                        data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="alert alert-warning alert-border-left alert-dismissible fade shadow show"
                                            role="alert" v-show="superaCostoDirectoNuevaCotizacion == true">
                                            <i class="ri-alert-line me-3 align-middle"></i> <strong>Alerta</strong> - La
                                            cotización ha superado el 10% del valor inicial del contrato..
                                        </div>
                                        <div class="container d-flex" v-if="nuevosProductos.length == 0">

                                            <div class="col-3">

                                                <label class="form-label" for="">Formato de Cotización:</label>

                                                <select class="form-control" id="sel_formato_cotizacion_adicional">
                                                    <option value="0">Seleccione...</option>
                                                    <option value="1">FP-PRO</option>
                                                    <option value="2">Arketipo</option>
                                                    <option value="3">APU</option>
                                                </select>
                                            </div>

                                            <div class="col-9 px-2">
                                                <div id="subir_cotizacion_ventaneria">
                                                    <p class="text-muted mb-2">
                                                        Adjunte el excel de la nueva cotización
                                                    </p>
                                                    <div class="input-group mb-4">
                                                        <input type="file" class="form-control"
                                                            id="file_nueva_cotizacion"
                                                            aria-describedby="inputGroupFileAddon04" aria-label="Upload"
                                                            accept=".xlsx, .xls, .xlsm">
                                                        <button class="btn btn-outline-success shadow-none"
                                                            type="button" id="inputGroupFileAddon04"
                                                            @click="GuardarNuevaCotizacion()">Subir</button>
                                                    </div>
                                                </div>

                                                <div id="subir_cotizacion_apu" style="display: none">
                                                    <p class="text-muted mb-2">
                                                        Adjunte el excel de la cotización APU
                                                    </p>
                                                    <div class="input-group mb-4">
                                                        <input type="file" id="file_nueva_cotizacion_apu"
                                                            class="form-control"
                                                            aria-describedby="inputGroupFileAddon023"
                                                            aria-label="Upload" accept=".xlsx, .xls, .xlsm">
                                                        <button class="btn btn-outline-success shadow-none"
                                                            @click="GuardarNuevaCotizacionApu()"
                                                            id="inputGroupFileAddon023">Subir
                                                            APU</button>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="team-list list-view-filter">
                                                <h5 class="modal-title" id="exampleModalgridLabel"
                                                    style="margin-bottom: 15px; margin-left: 10px;"
                                                    v-if="antiguosProductos.length > 0 && nuevosProductos.length > 0">
                                                    Items Nuevos
                                                </h5>
                                                <div class="scrollable-card-content">
                                                    <comp-items-contrato v-for="post in nuevosProductos"
                                                        v-bind:key = "post.id" v-bind:item=post v-bind:idui="post.id"
                                                        v-bind:tipo_lista = "'nuevaCotizacion'"
                                                        v-bind:tipo_i = "'nuevo'" ref = "compItemsContratos">
                                                    </comp-items-contrato>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6" :style="itemSel == '' ? { 'visibility': 'hidden' } : {}">
                                            <div class="team-list list-view-filter">
                                                <h5 class="modal-title" id="exampleModalgridLabel"
                                                    style="margin-bottom: 15px; margin-left: 10px;"
                                                    v-if="antiguosProductos.length > 0 && nuevosProductos.length > 0">
                                                    Items
                                                    Contrato
                                                </h5>
                                                <div class="scrollable-card-content">
                                                    <comp-items-contrato v-for="post in antiguosProductos"
                                                        v-bind:key = "post.id" v-bind:item=post v-bind:idui="post.id"
                                                        v-bind:tipo_lista = "'nuevaCotizacion'"
                                                        v-bind:tipo_i = "'antiguo'" ref = "compItemsContratos">
                                                    </comp-items-contrato>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn btn-sm btn-info" @click="GuardarCambioItems()"
                                        v-if="itemSel != ''">Cambiar</button>
                                    <button class="btn btn-sm btn-success" @click="FinalizarCambiosItems()"
                                        v-if="itemSel == '' && nuevosProductos.length > 0">Finalizar Cambios</button>
                                    <button class="btn btn-sm btn-danger" id="btn-cancelar-cambios"
                                        @click="CancelarCambiosItems()" data-bs-dismiss="modal"><i
                                            class="fas fa-ban"></i>&nbsp;Cancelar</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="modal_items_ajustes" tabindex="-1" data-bs-backdrop="static"
                        data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel"
                        aria-hidden="true">
                        <div class="modal-dialog modal-dialog-scrollable modal-xl">
                            <div class="modal-content">
                                <div class="modal-header bg-soft-danger p-3">
                                    <h5 class="modal-title" id="exampleModalgridLabel">Items Cotización actual</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close" @click="cerrarModalAjustes()"></button>
                                </div>
                                <div class="modal-body">
                                    <comp-items-contrato v-for="item in productosAjustes" v-bind:key = "item.id"
                                        ref = "compItemsContrato" v-bind:item=item v-bind:idui = "item.id"
                                        v-bind:tipo_i = "'descontratacion'">
                                    </comp-items-contrato>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal"
                                        @click="cerrarModalAjustes()">Cerrar</button>
                                    <button class="btn btn-sm btn-success" id="btn-guardar-seleccionar"
                                        @click="SeleccionarItemsContratos()">Guardar</button>
                                    <button class="btn btn-sm btn-danger" id="btn-cancelar-descontratacion"
                                        @click="cerrarModalAjustes()" style="display: none"><i
                                            class="fas fa-ban"></i>&nbsp;Cancelar</button>
                                    <button class="btn btn-sm btn-success" id="btn-confirmar-descontratacion"
                                        style="display: none"
                                        @click="ConfirmarSeleccionarItems(tipoProcedimientoSeleccionItem)"><i
                                            class="bx bx-check align-middle fs-16"></i>Confirmar</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- <div class="modal fade" id="modal_pre_liquidacion_mano_obra" tabindex="-1" data-bs-backdrop="static"
            data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable modal-xl">
                <div class="modal-content">
                    <div class="modal-header bg-soft-danger p-3">
                        <div class="col-6">
                            <h5 class="modal-title" id="exampleModalgridLabel">Preliquidación mano obra</h5>
                        </div>
                        <div class="col-6 text-end">
                            <a class="btn btn-sm btn-info text-end mb-1 me-2" rel="noopener noreferrer"
                                @click="AbrirModalAjusteValor()"><i class="">%</i>&nbsp;Ajuste
                            </a>
                            <a class="btn btn-sm btn-soft-success text-end mb-1" rel="noopener noreferrer"
                                @click="ExportarTablaCotizacion()"><i class="ri ri-file-excel-2-line"></i>&nbsp;Exportar
                            </a>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="CerrarModalPreLiquidacionManoObra()"></button>
                        </div>
                    </div>
                    <div class="modal-body pt-0">
                        <comp-mano-obra-liquidaciones
                            v-if="modalManoObraLiquidacion"
                            :id-contrato="registro.id"
                            ref="compManoObraLiquidaciones">
                        </comp-mano-obra-liquidaciones>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal"
                            @click="CerrarModalPreLiquidacionManoObra">Cerrar</button>
                        <button class="btn btn-sm btn-success"
                            @click="ActualizarManoObraLiquidacion()">Actualizar</button>
                    </div>
                </div>
            </div>
        </div> --}}

                    <div class="modal fade" id="modal_items_ajustes_editar" tabindex="-1" data-bs-backdrop="static"
                        data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel"
                        aria-hidden="true">
                        <div class="modal-dialog modal-dialog-scrollable modal-xl">
                            <div class="modal-content">
                                <div class="modal-header bg-soft-danger p-3">
                                    <h5 class="modal-title" id="exampleModalgridLabel">Items Cotización actual</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <comp-items-contrato-editar v-for="item in productosAjusteSeleccionados"
                                        v-bind:key = "item.id" v-bind:item=item v-bind:idui = "item.id">
                                    </comp-items-contrato-editar>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-sm btn-light"
                                        data-bs-dismiss="modal">Cerrar</button>
                                    <button class="btn btn-sm btn-success"
                                        @click="GuardarSeleccionarItemsContratos()">Guardar</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="modal_otrosi_tiempo" tabindex="-1"
                        aria-labelledby="exampleModalgridLabel">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalgridLabel">Otro sí por tiempo</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <!-- Secondary Alert -->
                                    <div class="alert alert-secondary alert-border-left alert-dismissible fade shadow show alert-cod"
                                        role="alert">
                                        <i class="ri-check-double-line me-3 align-middle"></i> <strong>Info</strong> - Por
                                        favor
                                        confirme la nueva fecha de finalización del contrato y adjunte el documento
                                        correspondiente
                                    </div>
                                    <div class="mb-3">
                                        <label for="txt_codigo_os" class="form-label">Código</label>
                                        <input type="text" class="form-control text-uppercase accion-cod"
                                            id="txt_codigo_os" placeholder="Ingrese código de obra" disabled>
                                    </div>
                                    <div class="mb-3">
                                        <label for="txt_fecha_inicio_os" class="form-label">Fecha Inicio</label>
                                        <input type="date" class="form-control" id="txt_fecha_inicio_os" disabled>
                                    </div>
                                    <div class="mb-3">
                                        <label for="txt_fecha_fin_os" class="form-label">Fecha Fin</label>
                                        <input type="date" class="form-control" id="txt_fecha_fin_os">
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="form-label">Documento <span
                                                class="text-muted">(pdf)</span></label>
                                        <input type="file" id="file_contrato_os" class="form-control"
                                            accept=".pdf" />
                                    </div>
                                </div>
                                <div class="modal-footer border-top-dashed">
                                    <button class="btn btn-sm btn-success btn-cod-obra"
                                        @click="GuardarCodigoRadicacion()">
                                        <i class="fas fa-save"></i>&nbsp;Guardar
                                    </button>
                                    <button type="button" class="btn btn-sm btn-soft-dark"
                                        data-bs-dismiss="modal">Cerrar</button>
                                </div>
                            </div>
                        </div>
                    </div>


                <div v-if="mostrarPreliquidacion">
                    <comp-preliquidacion :tipo-user="Tipouser" :id-contrato="registro.id"></comp-preliquidacion>
                </div>
                <div>
                    <comp-mano-obra-liquidaciones v-if="modalManoObraLiquidacion" :id-contrato="registro.id"
                        ref="compManoObraLiquidaciones">
                    </comp-mano-obra-liquidaciones>
                </div>
        </div>
    </div>
        @stop
        @section('css')
            <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
            <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
                integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
                crossorigin="anonymous" referrerpolicy="no-referrer" />
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css"
                integrity="sha512-EZSUkJWTjzDlspOoPSpUFR0o0Xy7jdzW//6qhUkoZ9c4StFkVsp9fbbd0O06p9ELS3H486m4wmrCELjza4JEog=="
                crossorigin="anonymous" referrerpolicy="no-referrer" />
            {{-- <link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css"> --}}
            <link href="{{ URL::asset('build/libs/@tarekraafat/autocomplete.js/css/autoComplete.css') }}"
                rel="stylesheet">
            <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
            <!-- quill css -->
            <link href="{{ URL::asset('build/libs/quill/quill.core.css') }}" rel="stylesheet" type="text/css" />
            <link href="{{ URL::asset('build/libs/quill/quill.bubble.css') }}" rel="stylesheet" type="text/css" />
            <link href="{{ URL::asset('build/libs/quill/quill.snow.css') }}" rel="stylesheet" type="text/css" />
            <!-- Layout config Js -->
            <script src="{{ URL::asset('build/js/layout.js') }}"></script>
            <!-- Bootstrap Css -->
            <link href="{{ URL::asset('build/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
            <!-- Icons Css -->
            <link href="{{ URL::asset('build/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
            <!-- App Css-->
            <link href="{{ URL::asset('build/css/app.min.css') }}" rel="stylesheet" type="text/css" />
            <!-- custom Css-->
            <link href="{{ URL::asset('build/css/custom.min.css') }}" rel="stylesheet" type="text/css" />
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
            <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">

            <style>
                #icono_infoPendiente:hover {
                    text-decoration: red;
                }

                .modal-header {
                    background-color: #f3f6f9 !important;
                    padding-bottom: 10px !important;
                }

                .mymodal {
                    padding: 20px 20px 0px !important;
                }

                .myfooter {
                    padding: 10px 16px 16px !important;
                }

                i {
                    margin: 0px !important;
                    padding: 0px !important;
                }

                #sel_registro_idObra {
                    border-radius: 1px 0 0 1px !important;
                }

                .card-body {
                    margin-left: 10px;
                    margin-right: 10px;
                    /* margin-left: 10px !important;
                    margin-right: 10px !important; */
                }

                .ventanas-contrato {
                    overflow: hidden;
                }

                .ventanas-contrato .card-body {
                    margin-left: 0;
                    margin-right: 0;
                }

                .ventana-header {
                    transition: background-color 0.15s ease;
                }

                .ventanas-contrato:not(:has(.collapse.show)):hover .ventana-header {
                    background-color: #f3f6f9;
                }

                .ventanas-contrato:has(.collapse.show) .ventana-header {
                    background-color: #f3f6f9;
                }

                .ventana-toggle-icon {
                    display: inline-block;
                    transition: transform 0.2s ease-in-out;
                }

                .ventanas-contrato.is-open .ventana-toggle-icon {
                    transform: rotate(-90deg);
                }

                .novedades-instalacion-lista {
                    max-height: 640px;
                    overflow-y: auto;
                    scrollbar-width: thin;
                }

                .novedades-instalacion-op {
                    border: 1px solid var(--vz-border-color);
                    border-radius: 6px;
                    margin-bottom: 8px;
                }

                /* Bootstrap marca aria-expanded en el encabezado al abrir o cerrar la OP */
                .ventana-header[aria-expanded="true"] .ventana-toggle-icon {
                    transform: rotate(90deg);
                }

                .user-chat {
                    background: none !important;
                }

                #myModalBody tr {
                    transition: background-color 0.15s ease;
                    cursor: pointer;
                }

                #myModalBody tr:hover {
                    background-color: #f3f6f9;
                }

                .autoComplete_wrapper>input {
                    /* display: block; */
                    /* width: 100%; */
                    height: auto;
                    padding: 0.5rem 0.9rem;
                    font-size: .875rem;
                    font-weight: 400;
                    line-height: 1.5;
                    color: var(--vz-body-color);
                    background-color: var(--vz-input-bg);
                    background-clip: padding-box;
                    border: 1px solid var(--vz-input-border);
                    border-radius: 0.25rem;
                    background-image: none;
                }

                .autoComplete_wrapper>input:hover {
                    /* color: rgba(255, 122, 122, 0.8);
                             */
                    color: black;
                    transition: all 0.3s ease;
                    -webkit-transition: all -webkit-transform 0.3s ease;
                }

                .autoComplete_wrapper {
                    display: contents !important;
                    position: relative !important;
                }

                /* .ui-menu-item{
                            background-color: #f3f6f9 !important;
                            padding: 1em;
                        } */
                .dropify-wrapper .dropify-message p {
                    font-size: 20px
                }

                .divChat {
                    height: 200px;
                    overflow-y: auto;
                }

                .iconorespuesta {
                    font-size: 2em;
                    position: absolute;
                    /* top: 20px; */
                    /* margin-bottom: 2em; */
                }

                .ck-content {
                    height: 550px !important;
                }

                .flatpickr-months {
                    padding: 5px;
                }

                .input-mano-obra {
                    transform: scale(1.4);
                    cursor: pointer;
                    margin-top: 2px;
                }


                .ventanas-table {
                    border-collapse: collapse;
                    width: 100%;
                }

                .ventanas-table td,
                .ventanas-table th {
                    border: 1px solid #ddd;
                    padding: 8px;
                }
            </style>
        @stop
        @section('js')
            <script src="{{ URL::asset('build/libs/@tarekraafat/autocomplete.js/autoComplete.min.js') }}"></script>
            <script src="{{ URL::asset('build/libs/dropzone/dropzone-min.js') }}"></script>
            <!-- chat init js -->
            <script src="{{ URL::asset('build/libs/@ckeditor/ckeditor5-build-classic/build/ckeditor.js') }}"></script>
            <script src="{{ URL::asset('build/js/pages/plugins/lord-icon-2.1.0.js') }}"></script>
            <script src="{{ URL::asset('build/js/app.js') }}"></script>
            {{-- librerias externas --}}
            <script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E="
                crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js"
                integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ=="
                crossorigin="anonymous"></script>
            <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
            <script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
            <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js"
                integrity="sha512-8QFTrG0oeOiyWo/VM9Y8kgxdlCryqhIxVeRpWSezdRRAvarxVtwLnGroJgnVW9/XBRduxO/z1GblzPrMQoeuew=="
                crossorigin="anonymous" referrerpolicy="no-referrer"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/cleave.js/1.0.2/cleave.min.js"
                integrity="sha512-SvgzybymTn9KvnNGu0HxXiGoNeOi0TTK7viiG0EGn2Qbeu/NFi3JdWrJs2JHiGA1Lph+dxiDv5F9gDlcgBzjfA=="
                crossorigin="anonymous" referrerpolicy="no-referrer"></script>
            <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js"></script>

            <script src="/js/global.js?v=<?php echo date('YmdHis'); ?>"></script>
            <script src="{{ URL::asset('build/libs/flatpickr/flatpickr.min.js') }}"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.0/xlsx.full.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx-style/0.8.13/xlsx-style.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js"></script>

            {{-- archivos para el chats global --}}
            <script src="/js/chats/componentessdk/comp-seguimiento.js?v={{ config('app.app_version') }}"></script>
            <script src="/js/chats/componentes/comp-card-main-chats.js?v={{ config('app.app_version') }}"></script>
            <script src="/js/chats/componentes/comp-card-seguimientos-chats.js?v={{ config('app.app_version') }}"></script>
            <script src="/js/chats/componentes/comp-card-adjuntos-seguimientos-chats.js?v={{ config('app.app_version') }}">
            </script>
            <script src="/js/chats/componentes/comp-card-adjuntos-respuestas-chats.js?v={{ config('app.app_version') }}"></script>

            {{-- contratos --}}
            <script src="/js/contratos/componentes/comp-preliquidacion.js?v={{ config('app.app_version') }}"></script>
            <script src="/js/contratos/contratos.js?v={{ config('app.app_version') }}"></script>
            <script src="/js/contratos/componentes/comp-items-contrato.js?v={{ config('app.app_version') }}"></script>
            <script src="/js/contratos/componentes/comp-items-contrato-editar.js?v={{ config('app.app_version') }}"></script>
            <script src="/js/contratos/componentes/comp-items-contrato-seleccionar.js?v={{ config('app.app_version') }}"></script>
            <script src="/js/contratos/componentes/comp-cotizacion-descuentos.js?v={{ config('app.app_version') }}"></script>
            <script src="/js/contratos/componentes/comp-items-contrato-seleccionar-formato.js?v={{ config('app.app_version') }}">
            </script>

            {{-- sin versión, puede ser intencional o necesita revisión --}}
            <script src="/js/contratos/componentes/comp-mano-obra-liquidaciones.js?v={{ config('app.app_version') }}"></script>

            <script src="/js/contratos/tools.js?v={{ config('app.app_version') }}"></script>


            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    flatpickr("[data-provider='flatpickr']", {
                        mode: "range",
                        dateFormat: "d M, Y",
                    });
                });
            </script>

            <script>
                document.querySelectorAll('.ventanas-contrato .collapse').forEach(function(dropdown) {
                    const card = dropdown.closest('.ventanas-contrato');

                    dropdown.addEventListener('show.bs.collapse', function() {
                        card.classList.add('is-open');
                    });

                    dropdown.addEventListener('hide.bs.collapse', function() {
                        card.classList.remove('is-open');
                    });
                });

                document.querySelectorAll('.progress-circle').forEach(circle => {

                    const percentage = parseFloat(
                        circle.dataset.percent
                    );

                    const radius = 25;
                    const circumference = 2 * Math.PI * radius;

                    circle.setAttribute(
                        'stroke-dasharray',
                        circumference
                    );

                    const offset =
                        circumference * (1 - percentage / 100);

                    circle.setAttribute(
                        'stroke-dashoffset',
                        offset
                    );
                });
            </script>

            {{-- Script de los modales de remisiones de instalación, comentado junto con los modales
            <script>
                const modal = document.getElementById('myModal');

                modal.addEventListener('show.bs.modal', function(event) {

                    const card = event.relatedTarget;

                    const referencia = card.getAttribute('data-referencia');

                    document.getElementById('modalReferencia').textContent = referencia;
                });

                document.getElementById('myModalBody').addEventListener('click', function(event) {
                    const row = event.target.closest('tr');

                    if (!row) return;

                    const numeroRemision = row.querySelector('td').textContent.trim();
                    document.getElementById('modalRemisionLabel').textContent = `Remisión N° ${numeroRemision}`;

                    const myModalInstance = bootstrap.Modal.getOrCreateInstance(modal);
                    myModalInstance.hide();

                    const modalRemision = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalRemision'));
                    modalRemision.show();
                });

                document.getElementById('btnBackToMyModal').addEventListener('click', function() {
                    const modalRemisionInstance = bootstrap.Modal.getOrCreateInstance(document.getElementById(
                        'modalRemision'));
                    modalRemisionInstance.hide();

                    const myModalInstance = bootstrap.Modal.getOrCreateInstance(modal);
                    myModalInstance.show();
                });
            </script>
            --}}
        @stop
