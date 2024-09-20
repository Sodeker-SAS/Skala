Vue.component("comp-registro-corte", {
    inject: ["cambiarEstadoOrden", "ListarBaseOrdenesProduccionDetallado"],
    data: function () {
        return {
            botonMostrar: 0,
            botonActualizar :0,
            mostrarContenedores: 0,
            inputDisabled: false,
            registroActualizar:"",
            finalizar: "",
            badgets: 0,
            mostrarContenedor: 'tabla',
            bandera: 0,
            registro: {
                fechaInicio: "",
                fechaFin: "",
                cantidadDias: 0,
                totalCortes: "",
                numeroPerfiles: "",
                idsCortadores: [],
                observaciones: ""
            },
            listaRegistros:[],
            estadosActividadClass: {
                pendiente: "alert-light alert-border-left",
                en_proceso: "alert-warning alert-border-left",
                finalizado: "alert-success alert-border-left",
            },
            informacionObtenida: false,
            estado: 0,
        };
    },
    methods: {
        finalizarEstadoCorte(id){
            this.badgets = 1;
            const registro = { id: id };
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons.fire({
                title: "¿Está seguro que deseas finalizar estos registros?",
                text: "El sistema tomara los cambios",
                icon: "warning",
                showCancelButton: true,
                showCloseButton: true,
                confirmButtonText: "SI, finalizar!",
                cancelButtonText: "No, cancelar!",
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) {              
                    vue_global.ajax_peticion("finalizarEstadoCorte",registro,[
                        (respuesta) => {
                            this.traerInformacionRegistroCorte();
                            Swal.fire({
                                icon: respuesta.Tipo,
                                title: respuesta.Titulo,
                                text: respuesta.Respuesta,
                                timer: 1500
                            })
                            this.ListarBaseOrdenesProduccionDetallado();
                        },
                    ]
                    );
                }
            });  
        },

        mostrarTabla() {
            const fechaInicioPicker = flatpickr("#sel_fecha_inicio_corte" + this.orden.id, vue_global.configurarFlatpickr());
            fechaInicioPicker.setDate(null); // Limpiar la fecha
            const fechaFinPicker = flatpickr("#sel_fecha_fin_corte" + this.orden.id, vue_global.configurarFlatpickr());
            fechaFinPicker.setDate(null); // Limpiar la fecha
            this.mostrarContenedor = 'tabla';
            this.mostrarContenedores = 0
            this.$nextTick(() => {
                this.Vaciar();
            });
        },
        mostrarFormulario() {
            this.mostrarContenedor = 'formulario';
            this.mostrarContenedores = 1
        },
        configurarFlatpickr(){
            $('.flatpickr' + this.orden.id).flatpickr(vue_global.configurarFlatpickr());
            $('#sel_cortador'+ this.orden.id).select2();
        },
        cambiarEstadoAcordeon(){
            // ? Si el acordeon no ha sido abierto, traer la información del registro de pintura
            // ? para mostrarla en el formulario, Solo permite traer la información una vez
            if (!this.informacionObtenida) {
                this.traerInformacionRegistroCorte();
                // ? Cambiar el estado del acordeon, para no permitir traer la información más de una vez
                this.informacionObtenida = true;
            }
        },
        formatDate(dateString) {
            const months = [
                'Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
                'Jul', 'Ago', 'Sept', 'Oct', 'Nov', 'Dic'
            ];
            const [year, month, day] = dateString.split('-');
            return `${day} ${months[parseInt(month, 10) - 1]} ${year}`;
        },
        

        traerInformacionRegistroCorte(){
            const registro = {
                idOrdenProduccion: this.orden.id
            };
            vue_global.ajax_peticion("TraerInformacionRegistroCorte", registro, [
                (respuesta) => {
                    this.listaRegistros = respuesta.registroCorte;
                    if (this.listaRegistros.length ==0) {
                        this.bandera = 1
                        console.log(this.bandera);
                        this.mostrarFormulario();
                    }
                    this.finalizar = respuesta.registroCorte[0].estado;
                    console.log(this.finalizar);
                    if (this.registro.fechaInicio != '0000-00-00') {
                        const fechaInicioPicker = flatpickr("#sel_fecha_inicio_corte" + this.orden.id, vue_global.configurarFlatpickr());
                        fechaInicioPicker.setDate(this.registro.fechaInicio, true, "Y-m-d");
                    }
                    if (this.registro.fechaFin != '0000-00-00') {
                        const fechaFinPicker = flatpickr("#sel_fecha_fin_corte" + this.orden.id, vue_global.configurarFlatpickr());
                        fechaFinPicker.setDate(this.registro.fechaFin, true, "Y-m-d");
                    }
                }
            ]);
        },
        ListarRegistroCorte(id, modo='listar'){
            const registro = { id: id };  
            this.registroActualizar = id 
            vue_global.ajax_peticion("ListarRegistroCorte", registro, [
                (respuesta) => {
                    this.registro.fechaInicio = respuesta.registroCorte.fecha_inicio;
                    this.registro.fechaFin = respuesta.registroCorte.fecha_fin;
                    this.registro.cantidadDias = respuesta.registroCorte.total_dias;
                    this.registro.totalCortes = respuesta.registroCorte.total_cortes;
                    this.registro.numeroPerfiles = respuesta.registroCorte.cantidad_perfiles;
                    this.registro.observaciones = respuesta.registroCorte.observaciones;
                    this.registro.idsCortadores = respuesta.registroCorte.ids_cortadores.split(",");
                    if (modo === 'listar') {
                        this.inputDisabled = true
                        this.botonMostrar = 1;
                    } else if(modo === 'actualizar'){
                        this.inputDisabled = false
                        this.botonMostrar = 2;
                    }
                    
                    this.mostrarFormulario();
                    // Usar Vue.nextTick para asegurarse de que el DOM se actualice antes de manipularlo
                    this.$nextTick(() => {
                        $("#sel_cortador" + this.orden.id).val(this.registro.idsCortadores).trigger("change");
                        if (this.registro.fechaInicio != '0000-00-00') {
                            const fechaInicioPicker = flatpickr("#sel_fecha_inicio_corte" + this.orden.id, vue_global.configurarFlatpickr());
                            fechaInicioPicker.setDate(this.registro.fechaInicio, true, "Y-m-d");
                        }
                        if (this.registro.fechaFin != '0000-00-00') {
                            const fechaFinPicker = flatpickr("#sel_fecha_fin_corte" + this.orden.id, vue_global.configurarFlatpickr());
                            fechaFinPicker.setDate(this.registro.fechaFin, true, "Y-m-d");
                        }
                    });
                }
            ]);
        },
        EliminarCorte(id){
            const registro = { id: id };
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
            .fire({
                title: "¿Está seguro que deseas eliminar este registro?",
                text: "El sistema tomara los cambios",
                icon: "warning",
                showCancelButton: true,
                showCloseButton: true,
                confirmButtonText: "SI, Eliminar!",
                cancelButtonText: "No, cancelar!",
                reverseButtons: true,
            })
            .then((result) => {
                if (result.isConfirmed) {                
                    vue_global.ajax_peticion(
                        "EliminarCorte",
                        registro,
                        [
                            (respuesta) => {
                                console.log(respuesta);
                                this.traerInformacionRegistroCorte();
                                Swal.fire({
                                    icon: "success",
                                    title: "Éxito",
                                    text: "Se ha eliminado el registro",
                                    timer: 1500
                                });
                            },
                        ]
                        
                    );
                    
                }
            });  
        },
        
        calcularCantidadDias() {
            setTimeout(() => {
                let fechaInicio = new Date(this.registro.fechaInicio);
                let fechaFin = new Date(this.registro.fechaFin);
                // Validar que ambas fechas sean válidas
                if (isNaN(fechaInicio) || isNaN(fechaFin)) {
                    this.registro.cantidadDias = 0;
                    return;
                }
                let diferencia = fechaFin.getTime() - fechaInicio.getTime();
                let dias = Math.ceil(diferencia / (1000 * 3600 * 24));
                this.registro.cantidadDias = dias < 0 ? 0 : dias;
            }, 500);
        },
        Vaciar() {
            this.inputDisabled = false; // Activa el campo
            this.registro.numeroPerfiles = "";
            this.registro.cantidadDias = "";
            this.registro.fechaInicio ="";
            this.registro.fechaFin ="";
            this.registro.totalCortes = "";
            this.registro.idsCortadores = [];
            this.registro.observaciones = "";
            this.botonMostrar = 0;
            // Limpiar el campo del select
            this.$nextTick(() => {
                // Limpiar los selectores flatpickr si es necesario
                if (this.registro.fechaInicio) {
                    const fechaInicioPicker = flatpickr("#sel_fecha_inicio_corte" + this.orden.id, vue_global.configurarFlatpickr());
                    fechaInicioPicker.setDate(null); // Limpiar la fecha
                }
                if (this.registro.fechaFin) {
                    const fechaFinPicker = flatpickr("#sel_fecha_fin_corte" + this.orden.id, vue_global.configurarFlatpickr());
                    fechaFinPicker.setDate(null); // Limpiar la fecha
                }
                // Limpiar el select
                const selectElement = this.$el.querySelector(`#sel_cortador${this.orden.id}`);
                if (selectElement) {
                    selectElement.value = ''; // Limpia la selección
                    $(selectElement).trigger('change'); // Notifica a select2 que el valor ha cambiado
                }
            });
        },
        guardarRegistroCorte(){
            let s=$('#sel_cortador'+ this.orden.id).select2('val');
            console.log(s);
            let fechaInicio = this.registro.fechaInicio
            let fechaFin = this.registro.fechaFin
            let cantidadDias = this.registro.cantidadDias
            let totalCortes = this.registro.totalCortes
            let numeroPerfiles = this.registro.numeroPerfiles
            let observaciones = this.registro.observaciones
            let idOrdenProduccion = this.orden.id
            if (fechaInicio == "" || fechaInicio == undefined ||
                fechaFin == "" || fechaFin == undefined ||
                totalCortes == "" || totalCortes == undefined ||
                numeroPerfiles == "" || numeroPerfiles == undefined ||
                idOrdenProduccion == "" || idOrdenProduccion == undefined) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, ingrese todos los campos",
                });
                return false;
            }
            let registro = {
                fechaInicio: fechaInicio ,
                fechaFin: fechaFin ,
                cantidadDias: cantidadDias ,
                totalCortes: totalCortes,
                numeroPerfiles:numeroPerfiles ,
                idsCortadores: s,
                observaciones:observaciones,
                idOrdenProduccion: idOrdenProduccion
            };
            vue_global.ajax_peticion("GuardarRegistroCorte", registro, [
                (respuesta) => {
                    this.traerInformacionRegistroCorte();
                    if (respuesta.Tipo == 'success') {
                        Swal.fire({
                            icon: "success",
                            title: "Éxito",
                            text: "Se han guardado los cambios",
                            timer: 1500
                        });
                        this.Vaciar();
                        this.mostrarTabla();
                        this.bandera =0
                        this.ListarBaseOrdenesProduccionDetallado();
                    }else {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.titulo,
                            text: respuesta.Respuesta,
                            timer: 1500
                        });

                        return false;
                    }
                }
            ]);
        },

        ActualizarCorte(){
            let id = this.registroActualizar
            let s=$('#sel_cortador'+ this.orden.id).select2('val');
            let fechaInicio = this.registro.fechaInicio
            let fechaFin = this.registro.fechaFin
            let cantidadDias = this.registro.cantidadDias
            let totalCortes = this.registro.totalCortes
            let numeroPerfiles = this.registro.numeroPerfiles
            let observaciones = this.registro.observaciones

            let registro = {
                id: id,
                fechaInicio: fechaInicio ,
                fechaFin: fechaFin ,
                cantidadDias: cantidadDias ,
                totalCortes: totalCortes,
                numeroPerfiles:numeroPerfiles ,
                idsCortadores: s,
                observaciones:observaciones,
            };
            vue_global.ajax_peticion("ActualizarCorte", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == 'success') {
                        this.botonMostrar = 1;
                        this.mostrarFormulario();
                        this.traerInformacionRegistroCorte();
                        this.$nextTick(() => {
                            $("#sel_cortador" + this.orden.id).val(this.registro.idsCortadores).trigger("change");
                            if (this.registro.fechaInicio != '0000-00-00') {
                                const fechaInicioPicker = flatpickr("#sel_fecha_inicio_corte" + this.orden.id, vue_global.configurarFlatpickr());
                                fechaInicioPicker.setDate(this.registro.fechaInicio, true, "Y-m-d");
                            }
                            if (this.registro.fechaFin != '0000-00-00') {
                                const fechaFinPicker = flatpickr("#sel_fecha_fin_corte" + this.orden.id, vue_global.configurarFlatpickr());
                                fechaFinPicker.setDate(this.registro.fechaFin, true, "Y-m-d");
                            }
                        });
                        Swal.fire({
                            icon: "success",
                            title: "Éxito",
                            text: "Se han guardado los cambios",
                            timer: 1500
                        });
                        this.Vaciar();
                        this.mostrarTabla();
                    }else {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.titulo,
                            text: respuesta.Respuesta,
                            timer: 1500
                        });
                        return false;
                    }
                }
            ]);
        },

        CalcularCortesTerminados(){
            let totalCortes = 0;
            this.listaRegistros.forEach((element) => {
                totalCortes += parseInt(element.cantidad_perfiles);
            });
            return totalCortes;
        }
    },
    computed: {
        estadoCorteComp(){
            return this.estadosActividadClass[!this.orden.estado_corte ? 'pendiente' : this.orden.estado_corte == 1 ? 'en_proceso' : 'finalizado']
        }
    },
    props: [
        "orden",
    ],
    mounted() {
        this.configurarFlatpickr();
        
    },
    template: /* vue-html */`
    <div class="accordion custom-accordionwithicon" :id="'accordionWithicon_corte' + orden.id">
        <div class="accordion-item shadow" :class="estadoCorteComp"> 
            <h2 class="accordion-header" :id="'accordionwithicon_corte'+ orden.id">
                <button :id="'btn-corte' + orden.id" class="accordion-button collapsed" type="button" data-bs-toggle="collapse" :data-bs-target="'#accor_icon_corte'+ orden.id" aria-expanded="false" :aria-controls="'accor_icon_corte'+ orden.id"  @click="cambiarEstadoAcordeon()">
                    <i class="ri-scissors-cut-line"></i>&nbsp;Corte 
                </button> 
                
            </h2>
            <div :id="'accor_icon_corte'+ orden.id" class="accordion-collapse collapse" :aria-labelledby="'accordionwithicon_corte'+ orden.id" :data-bs-parent="'#accordionWithicon_corte'+ orden.id">
                <div class=" px-0 pt-0 accordion-body">
                    <div v-show="mostrarContenedor ==='tabla'">             
                        <div class=" card-body">
                            <div class="row g-0 text-center bg-light">
                                <div class="col-6">
                                    <div class="p-2 border border-dashed border-start-0">
                                        <h6 class="mb-1"><span class="counter-value" v-text="orden.cantidad_perfiles">-- cantidad perfiles orden produccion -- </span></h6>
                                        <p class="text-muted mb-0">Cant. Orden</p>
                                    </div>
                                </div>
                                <!--end col-->
                                <div class="col-6">
                                    <div class="p-2 border border-dashed border-start-0">
                                        <h6 class="mb-1"><span class="counter-value" v-text="CalcularCortesTerminados()">-- cantidad cortes terminados --</span></h6>
                                        <p class="text-muted mb-0">Terminados</p>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive ">
                                <table class="table table-centered align-middle table-nowrap">
                                    <thead class="text-muted" style="background-color: white !important;">
                                        <tr class="border-bottom mx-3">
                                            <th scope="col">Fecha Inicio</th>
                                            <th scope="col">Cantidad</th>
                                            <th scope="col"></th>
                                            <th scope="col">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-if="listaRegistros.length === 0">
                                            <td colspan="3" class="text-center">
                                                No hay información
                                            </td>
                                        </tr>
                                        <tr v-for="item in listaRegistros" :key="item.id">
                                            <td>
                                                <span>{{ formatDate(item.fecha_fin) }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-shrink-0 ">
                                                    </div>
                                                    <div class="flex-grow-1 text-center">
                                                        <span>{{ item.cantidad_perfiles }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <!--<div id="assignee-member" class="hstack avatar-group justify-content-center">
                                                    <a v-for="(responsable, index) in item.responsables"  href="#" class="avatar-group-item mb-2 btn-avatar" style="margin-left: -25px" data-bs-toggle="tooltip" data-bs-placement="top" :title="ConvertirAMayuscula(responsable.name)" :data-bs-original-title="ConvertirAMayuscula(responsable.name)" v-if="index < 3">
                                                        <div class="avatar-xs flex-shrink-0 me-3">
                                                            <div class="avatar-title bg-soft-danger text-danger rounded-circle shadow text-uppercase"
                                                                v-text="ObtenerInicialNombre(responsable.name)">
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>-->
                                                <div class="avatar-group">
                                                    <div class="avatar-group-item shadow">
                                                        <a href="javascript: void(0);">
                                                            <div class="avatar-xs">
                                                                <span class="avatar-title rounded-circle text-primary bg-soft-primary">
                                                                    AG
                                                                </span>
                                                            </div>
                                                        </a>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="">
                                                <span class="me-3 ">
                                                    <i class="ri-eye-line text-success align-items-center" @click="ListarRegistroCorte(item.id, 'listar')"></i>
                                                </span> 
                                                <span v-if="item.estado !=2" class="me-3">
                                                <i class=" ri-edit-line f-3 text-info" @click="ListarRegistroCorte(item.id,'actualizar')"></i>
                                                </span>
                                                <span v-if="item.estado !=2 " >
                                                <i class=" ri-delete-bin-line f-3 text-danger" @click="EliminarCorte(item.id)"></i>
                                                </span> 
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="m-2" v-show="mostrarContenedor === 'formulario'">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="" class="form-label">Fecha Inicio</label>
                                <div class="input-group">
                                    <input type="text" :id="'sel_fecha_inicio_corte'+ orden.id" class="form-control flatpickr flatpickr-input active" :class="'flatpickr' + orden.id" placeholder="Seleccione Fecha Inicio" required="" v-model="registro.fechaInicio" @change="calcularCantidadDias()" :disabled="inputDisabled">
                                        <span class="input-group-text"><i class="ri-calendar-event-line"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="" class="form-label">Fecha Fin</label>
                                <div class="input-group">
                                    <input type="text" :id="'sel_fecha_fin_corte'+ orden.id" class="form-control flatpickr flatpickr-input active" :class="'flatpickr' + orden.id" placeholder="Seleccione Fecha Fin" required="" v-model="registro.fechaFin" @change="calcularCantidadDias()" :disabled="inputDisabled">
                                    <span class="input-group-text"><i class="ri-calendar-event-line"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="" class="form-label">Días</label>
                                <input type="number" :id="'txt_dias_corte'+ orden.id" class="form-control" placeholder="Días" required="" disabled v-model="registro.cantidadDias" :disabled='true'>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label for="" class="form-label">Total Cortes</label>
                                <input type="number" :id="'txt_total_cortes_corte'+ orden.id" class="form-control" placeholder="Total Cortes" required="" v-model="registro.totalCortes" :disabled="inputDisabled">
                            </div>
                            <div class="col-6 mb-3">
                                <label for="" class="form-label">Número Perfiles</label>
                                <input type="number" :id="'txt_numero_perfiles_corte'+ orden.id" class="form-control" placeholder="Perfiles" required="" v-model="registro.numeroPerfiles" :disabled="inputDisabled">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="" class="form-label">Cortador/es</label>
                                <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                    <select :id="'sel_cortador' + orden.id" class="select2edit form-control custom-select  " :class="'select2' + orden.id"  name="states[]" multiple="multiple" :disabled="inputDisabled">
                                        <option value="0">Seleccione...</option>
                                        <option value="1">Keyner Julian Ortiz Chacon</option>
                                        <option value="2">Alferth Eduardo Gonzales Trigos</option>
                                        <option value="3">Jerson Camilo Florez Cabeza</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="" class="form-label">Observaciones</label>
                                <textarea class="form-control" :id="'txt_observaciones_corte'+ orden.id" rows="3" placeholder="Ingrese Observaciones" v-model="registro.observaciones" :disabled="inputDisabled"></textarea>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div style="text-align: right;">
                                <button v-show="botonMostrar == 0 && bandera ==0" class="btn btn-sm btn-soft-danger" @click="mostrarTabla">Cancelar</button>
                                <button v-show="botonMostrar == 1 || botonMostrar ==2" class="btn btn-sm btn-soft-dark" @click="mostrarTabla">Cerrar</button>
                                <button v-show="botonMostrar == 2" class="btn btn-sm btn-success" @click="ActualizarCorte()">Actualizar</button>
                                <button v-show="botonMostrar == 0" class="btn btn-sm btn-info" @click="guardarRegistroCorte()">Guardar</button>
                            </div>
                        </div>
                    </div>
                    <div>
                </div>
                <div v-show="finalizar !=2 " style="text-align: right;" class="me-2">
                    <button v-show="mostrarContenedores == 0" class="btn btn-sm btn-info" @click="finalizarEstadoCorte(orden.id)">Finalizar</button>
                    <button v-show="mostrarContenedores == 0" class="btn btn-sm btn-success" @click="mostrarFormulario">+ Nuevo</button>
                </div>
            </div>
        </div>
        </div>
    </div>

    
`,
}

);
