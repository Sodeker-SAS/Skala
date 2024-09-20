Vue.component("comp-registro-ensamble", {
    inject: ["cambiarEstadoOrden", "ListarBaseOrdenesProduccionDetallado"],
    data: function () {
        return {
            botonMostrar: 0,
            botonActualizar :0,
            mostrarContenedores: 0,
            inputDisabled: false,
            registroActualizar:"",
            finalizar: "",
            mostrarContenedor: 'tabla',
            bandera: 0,
            registro: {
                fechaInicio: "",
                fechaFin: "",
                cantidadDias: 0,
                idsEnsambladores: [],
                observaciones: ""
            },
            listaRegistros:[],
            usuarios:[],
            listasUsuarios:[],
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
        finalizarEstadoEnsamble(id){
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
                title: "¿Está seguro que deseas finalizar estos registros?",
                text: "El sistema tomara los cambios",
                icon: "warning",
                showCancelButton: true,
                showCloseButton: true,
                confirmButtonText: "SI, finalizar!",
                cancelButtonText: "No, cancelar!",
                reverseButtons: true,
            })
            .then((result) => {
                if (result.isConfirmed) {              
                    vue_global.ajax_peticion(
                        "finalizarEstadoEnsamble",
                        registro,
                        [
                            (respuesta) => {
                                this.traerInformacionRegistroEnsamble();
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer: 1500
                                })
                                this.ListarBaseOrdenesProduccionDetallado();

                                const swalWithBootstrapButtons2 = Swal.mixin({
                                    customClass: {
                                        confirmButton: "btn btn-success",
                                        cancelButton: "btn btn-primary",
                                    },
                                    buttonsStyling: false,
                                });
                                swalWithBootstrapButtons2
                                .fire({
                                    title: "¿A donde desea enviar la op?",
                                    text: "El sistema tomara los cambios",
                                    icon: "warning",
                                    showCancelButton: true,
                                    showCloseButton: true,
                                    confirmButtonText: "Silicona",
                                    cancelButtonText: "Despacho",
                                    reverseButtons: true,
                                })
                                .then((result) => {
                                    if (result.isConfirmed) {     
                                        $(".seccion-silicona").css("display", "");
                                    }
                                });
                            },
                        ]
                        
                    );
                    
                }
            });  
        },

        mostrarTabla() {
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
        },

        cambiarEstadoAcordeon(){
            // ? Si el acordeon no ha sido abierto, traer la información del registro de pintura
            // ? para mostrarla en el formulario, Solo permite traer la información una vez
            if (!this.informacionObtenida) {
                this.traerInformacionRegistroEnsamble();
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

        traerInformacionRegistroEnsamble(){
            const registro = {
                idOrdenProduccion: this.orden.id
            };
            vue_global.ajax_peticion("TraerInformacionRegistroEnsamble", registro, [
                (respuesta) => {
                    this.listaRegistros = respuesta.registroEnsamble;
                    this.usuarios = respuesta.users;
                    this.listasUsuarios=respuesta.ensambladores;


                    console.log(this.listasUsuarios);
                    console.log(this.usuarios);
                    console.log(this.registro);
                    if (this.listaRegistros.length ==0) {
                        this.bandera = 1
                        console.log(this.bandera);
                        this.mostrarFormulario();
                    }
                    this.finalizar = respuesta.registroEnsamble[0].estado;
                    console.log(this.finalizar);
                    if (this.registro.fechaInicio != '0000-00-00') {
                        const fechaInicioPicker = flatpickr("#sel_fecha_inicio_ensamble" + this.orden.id, vue_global.configurarFlatpickr());
                        fechaInicioPicker.setDate(this.registro.fechaInicio, true, "Y-m-d");
                    }
                    if (this.registro.fechaFin != '0000-00-00') {
                        const fechaFinPicker = flatpickr("#sel_fecha_fin_ensamble" + this.orden.id, vue_global.configurarFlatpickr());
                        fechaFinPicker.setDate(this.registro.fechaFin, true, "Y-m-d");
                    }
                }
            ]);
        },

        ListarRegistroEnsamble(id, modo='listar'){
            const registro = { id: id };  
            this.registroActualizar = id 
            vue_global.ajax_peticion("ListarRegistroEnsamble", registro, [
                (respuesta) => {
                    console.log(respuesta);
                    this.registro.fechaInicio = respuesta.registroCorte.fecha_inicio;
                    this.registro.fechaFin = respuesta.registroCorte.fecha_fin;
                    this.registro.cantidadDias = respuesta.registroCorte.total_dias;
                    this.registro.observaciones = respuesta.registroCorte.observaciones;
                    this.registro.idsEnsambladores = respuesta.registroCorte.ids_ensambladores.split(",");
                    if (modo === 'listar') {
                        this.inputDisabled = true
                        this.botonMostrar = 1;
                    } else if(modo === 'actualizar'){
                        console.log("actualizar");
                        this.inputDisabled = false
                        this.botonMostrar = 2;
                    }
                    this.mostrarFormulario();
                    // Usar Vue.nextTick para asegurarse de que el DOM se actualice antes de manipularlo
                    this.$nextTick(() => {
                        $("#sel_ensamblador" + this.orden.id).val(this.registro.idsEnsambladores).trigger("change");
                        if (this.registro.fechaInicio != '0000-00-00') {
                            const fechaInicioPicker = flatpickr("#sel_fecha_inicio_ensamble" + this.orden.id, vue_global.configurarFlatpickr());
                            fechaInicioPicker.setDate(this.registro.fechaInicio, true, "Y-m-d");
                        }
                        if (this.registro.fechaFin != '0000-00-00') {
                            const fechaFinPicker = flatpickr("#sel_fecha_fin_ensamble" + this.orden.id, vue_global.configurarFlatpickr());
                            fechaFinPicker.setDate(this.registro.fechaFin, true, "Y-m-d");
                        }
                    });
                }
            ]);
        },

        EliminarEnsamble(id){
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
                        "EliminarEnsamble",
                        registro,
                        [
                            (respuesta) => {
                                console.log(respuesta);
                                this.traerInformacionRegistroEnsamble();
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
            this.registro.cantidadDias = "";
            this.registro.fechaInicio ="";
            this.registro.fechaFin ="";
            this.registro.idsEnsambladores = [];
            this.registro.observaciones = "";
            this.botonMostrar = 0;
            // Limpiar el campo del select
            this.$nextTick(() => {
                // Limpiar los selectores flatpickr si es necesario
                if (this.registro.fechaInicio) {
                    const fechaInicioPicker = flatpickr("#sel_fecha_inicio_ensamble" + this.orden.id, vue_global.configurarFlatpickr());
                    fechaInicioPicker.setDate(null); // Limpiar la fecha
                }
                if (this.registro.fechaFin) {
                    const fechaFinPicker = flatpickr("#sel_fecha_fin_ensamble" + this.orden.id, vue_global.configurarFlatpickr());
                    fechaFinPicker.setDate(null); // Limpiar la fecha
                }
                // Limpiar el select
                const selectElement = this.$el.querySelector(`#sel_ensamblador${this.orden.id}`);
                if (selectElement) {
                    selectElement.value = ''; // Limpia la selección
                    $(selectElement).trigger('change'); // Notifica a select2 que el valor ha cambiado
                }
            });
        },

        guardarRegistroEnsamble(){
            let s=$('#sel_ensamblador'+ this.orden.id).select2('val');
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
            vue_global.ajax_peticion("GuardarRegistroEnsamble", registro, [
                (respuesta) => {
                    this.traerInformacionRegistroEnsamble();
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
                        vue_base_ordenes_produccion.ordenesProduccion.forEach((orden) => {
                            if (orden.id == this.orden.id) {
                                orden.estado_corte = respuesta.estado;
                            }
                        });
                    }
                }
            ]);
        },
        ActualizarEnsamble(){
            let id = this.registroActualizar
            let s=$('#sel_ensamblador'+ this.orden.id).select2('val');
            let fechaInicio = this.registro.fechaInicio
            let fechaFin = this.registro.fechaFin
            let cantidadDias = this.registro.cantidadDias
            let observaciones = this.registro.observaciones
            let registro = {
                id: id,
                fechaInicio: fechaInicio ,
                fechaFin: fechaFin ,
                cantidadDias: cantidadDias ,
                idsEnsambladores: s,
                observaciones:observaciones,
            };
            vue_global.ajax_peticion("ActualizarEnsamble", registro, [
                (respuesta) => {
                    this.botonMostrar = 1;
                    this.mostrarFormulario();
                    this.traerInformacionRegistroEnsamble();
                    this.$nextTick(() => {
                        $("#sel_ensamblador" + this.orden.id).val(this.registro.idsEnsambladores).trigger("change");
                        if (this.registro.fechaInicio != '0000-00-00') {
                            const fechaInicioPicker = flatpickr("#sel_fecha_inicio_ensamble" + this.orden.id, vue_global.configurarFlatpickr());
                            fechaInicioPicker.setDate(this.registro.fechaInicio, true, "Y-m-d");
                        }
                        if (this.registro.fechaFin != '0000-00-00') {
                            const fechaFinPicker = flatpickr("#sel_fecha_fin_ensamble" + this.orden.id, vue_global.configurarFlatpickr());
                            fechaFinPicker.setDate(this.registro.fechaFin, true, "Y-m-d");
                        }
                    });
                    if (respuesta.Tipo == 'success') {
                        Swal.fire({
                            icon: "success",
                            title: "Éxito",
                            text: "Se han guardado los cambios",
                            timer: 1500
                        });
                        this.Vaciar();
                        this.mostrarTabla();
                    }
                }
            ]);
                                this.botonMostrar = 1;
                    this.mostrarFormulario();
        },

    },
    computed: {
        estadoEnsambleComp(){
            return this.estadosActividadClass[!this.orden.estado_ensamble ? 'pendiente' : this.orden.estado_ensamble == 1 ? 'en_proceso' : 'finalizado']
        }
    },
    props: [
        "orden", //id
    ],
    mounted() {
        this.configurarFlatpickr();
        $('#sel_ensamblador' + this.orden.id).select2();
    },

    template: /* vue-html */`
    <div class="accordion custom-accordionwithicon" :id="'accordionWithicon_ensamble' + orden.id">
    <div class="accordion-item shadow" :class="estadoEnsambleComp"> 
        <h2 class="accordion-header" :id="'accordionwithicon_ensamble'+ orden.id">
            <button :id="'btn-corte' + orden.id" class="accordion-button collapsed" type="button" data-bs-toggle="collapse" :data-bs-target="'#accor_icon_ensamble'+ orden.id" aria-expanded="false" :aria-controls="'accor_icon_ensamble'+ orden.id"  @click="cambiarEstadoAcordeon()">
                <i class=" ri-hammer-line"></i>&nbsp;Ensamble
            </button>
        </h2>
        <div :id="'accor_icon_ensamble'+ orden.id" class="accordion-collapse collapse" :aria-labelledby="'accordionwithicon_ensamble'+ orden.id" :data-bs-parent="'#accordionWithicon_ensamble'+ orden.id">
            <div class=" px-0 accordion-body">
                <div v-show="mostrarContenedor ==='tabla'">             
                    <div class=" card-body">
                        <div class="table-responsive ">
                            <table class="table table-centered align-middle table-nowrap">
                                <thead class="text-muted" style="background-color: white !important;">
                                    <tr class="border-bottom mx-3">
                                        <th scope="col">Fecha Inicio</th>
                                        <th scope="col">Ensamblador</th>
                                        <th scope="col">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody> 
                                    <tr v-for="item in listaRegistros" :key="item.id">
                                        <td>
                                            <span>{{ formatDate(item.fecha_fin) }}</span>
                                        </td>
                                        <td class="dropdown">
                                            <div class="d-flex align-items-center dropdown-toggle" id="dropdownMenuButton2" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <span v-for="reg in listasUsuarios" v-if="item.id == reg.id" class="text-truncate " style="max-width: 100px;">
                                                    {{ reg.nombres_ensambladores }}
                                                    </span>
                                                        <ul class="dropdown-menu dropdown-menu-dark dropdown" aria-labelledby="dropdownMenuButton2">
                                                        <li><span v-for="reg in listasUsuarios" v-if="item.id == reg.id" class="dropdown-item active">{{ reg.nombres_ensambladores }}</span></li>
                                                        </ul>
                                            </div>
                                        </td>

                                        <td class="d-flex align-items-center">
                                            <span class="me-3 ">
                                                <i class="ri-eye-line text-success align-items-center" @click="ListarRegistroEnsamble(item.id, 'listar')"></i>
                                            </span> 
                                            <span v-if="item.estado !=2" class="me-3">
                                            <i class=" ri-edit-line f-3 text-info" @click="ListarRegistroEnsamble(item.id,'actualizar')"></i>
                                            </span>
                                            <span v-if="item.estado !=2 " >
                                            <i class=" ri-delete-bin-line f-3 text-danger" @click="EliminarEnsamble(item.id)"></i>
                                            </span> 
                                        </td>
                                    </tr><!-- end tr -->
                                </tbody> <!-- end tbody -->
                            </table> <!-- end table -->
                        </div>
                    </div>
                </div> <!-- end card-body -->
                <div class="m-2" v-show="mostrarContenedor === 'formulario'">
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label for="" class="form-label">Fecha Inicio</label>
                            <div class="input-group">
                                <input type="text" :id="'sel_fecha_inicio_ensamble'+ orden.id" class="form-control flatpickr flatpickr-input active" :class="'flatpickr' + orden.id" placeholder="Seleccione Fecha Inicio" required="" v-model="registro.fechaInicio" @change="calcularCantidadDias()" :disabled="inputDisabled">
                                    <span class="input-group-text"><i class="ri-calendar-event-line"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label for="" class="form-label">Fecha Fin</label>
                            <div class="input-group">
                                <input type="text" :id="'sel_fecha_fin_ensamble'+ orden.id" class="form-control flatpickr flatpickr-input active" :class="'flatpickr' + orden.id" placeholder="Seleccione Fecha Fin" required="" v-model="registro.fechaFin" @change="calcularCantidadDias()" :disabled="inputDisabled">
                                <span class="input-group-text"><i class="ri-calendar-event-line"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 col-lg-6 mb-3">
                            <label for="" class="form-label">Días</label>
                            <input type="number" :id="'txt_dias_ensamble'+ orden.id" class="form-control" placeholder="Días" required="" disabled v-model="registro.cantidadDias" :disabled='true'>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label for="" class="form-label">Ensamblador</label>
                            <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                            <select :id="'sel_ensamblador' + orden.id" 
                                class="select2edit form-control custom-select" 
                                :class="'select2' + orden.id" 
                                name="states[]" 
                                multiple="multiple" 
                                :disabled="inputDisabled">
                                <option value="0">Seleccione...</option>
                                <option v-for="usuario in this.usuarios" :key="usuario.id" :value="usuario.id">
                                    {{ usuario.name }}
                                </option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label for="" class="form-label">Observaciones</label>
                            <textarea class="form-control" :id="'txt_observaciones_ensamble'+ orden.id" rows="3" placeholder="Ingrese Observaciones" v-model="registro.observaciones" :disabled="inputDisabled"></textarea>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div style="text-align: right;">
                            <button v-if="this.botonMostrar == 0 && this.bandera ==0" class="btn btn-sm btn-warning" @click="mostrarTabla">Cancelar</button>
                            <button v-if="this.botonMostrar == 1 || this.botonMostrar ==2" class="btn btn-sm btn-warning" @click="mostrarTabla">Cerrar</button>
                            <button v-if="this.botonMostrar == 2" class="btn btn-sm btn-success" @click="ActualizarEnsamble()">Actualizar</button>
                            <button v-if="this.botonMostrar == 0" class="btn btn-sm btn-info" @click="guardarRegistroEnsamble()">Guardar</button>
                        </div>
                    </div>
                </div>
                <div>
            </div>
            <div v-if="this.finalizar !=2 " style="text-align: right;" class="me-2">

                    <button v-if="this.mostrarContenedores == 0" class="btn btn-sm btn-info" @click="finalizarEstadoEnsamble(orden.id)">Finalizar</button>

                <button v-if="this.mostrarContenedores == 0" class="btn btn-sm btn-success" @click="mostrarFormulario">+ Nuevo</button>

            </div>
        </div>
        </div>
    </div>
</div>
`,
});