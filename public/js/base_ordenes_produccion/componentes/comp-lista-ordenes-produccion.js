Vue.component("comp-lista-ordenes-produccion", {
    data: function () {
        return {
            estadosActividadClass: {
                pendiente: "bg-light text-body",
                en_proceso: "bg-warning text-light",
                finalizado: "bg-success text-light",
            },

            estadosGeneralClass: {
                pendiente: "alert-info alert-border-left",
                en_proceso: "alert-warning alert-border-left",
                finalizado: "alert-success alert-border-left",
            },
            infogeneral: {},
        };
    },
    methods: {

        formatearFecha(inputDate) {
            const [year, month, day] = inputDate.split('-');
        
            const date = new Date(year, month - 1, day); // Los meses en JavaScript son indexados desde 0
        
            const options = { day: '2-digit', month: 'short', year: 'numeric' };
            const formattedDate = new Intl.DateTimeFormat('es-ES', options).format(date);
        
            return formattedDate.replace(/\./g, '');
        },

        formatearNumeros(numero) {
            return vue_global.formatear_numeros(numero);
        },

        listarAdjuntosIngenieria() {

            if (this.adjuntosIngenieria.length > 0) {
                return;
            }

            const registro = {
                idItemRadicado: this.orden.id_item_radicado
            };

            vue_global.ajax_peticion("ListarAdjuntosIngenieriaOrdenProduccion", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == 'success') {

                        if (respuesta.adjuntosIngenieria.length == 0) {
                            return;
                        }

                        this.adjuntosIngenieria = respuesta.adjuntosIngenieria;
                        this.adjuntosIngenieria.forEach(adjunto => {
                            switch (adjunto.tipo_documento) {
                                case 2:
                                    this.adjuntosPlanosProduccion.push(adjunto);
                                    break;
                            
                                case 5:
                                    this.adjuntosConsolidadoAccesorios.push(adjunto);
                                    break;
                                case 6:
                                    this.adjuntosConsolidadoAluminio.push(adjunto);
                                    break;
                                case 7:
                                    this.adjuntosConsolidadoCristal.push(adjunto);
                                    break;
                            }
                        });
                    }
                }
            ]);
        },

        traerInformacionOrdenProduccion() {
            this.listarAdjuntosIngenieria();
        },

        enviarOrdenProduccionDespacho() {
            const registro = {
                idOrdenProduccion: this.orden.id
            };

            vue_global.ajax_peticion("EnviarOrdenProduccionDespacho", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == 'success') {
                        swal.fire({
                            title: 'Orden de producción enviada a despacho',
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        });

                        this.orden.estado = 3;
                    }
                }
            ]);
        },

        MostrarRadicado(id, accion, estado) {
            // Llamar a tu función AJAX con el ID

            // this.$root.idCompartido = id;
            window.localStorage.setItem("idCompartido", id);
            // window.location.href = `/radicacion`;
            this.$nextTick(() => {
                console.log(estado.toString());
                window.open("/radicacion", "_blank");
            });
        },

        VerQrCode(){
            $('#modal_qr_code').modal('show');
        },

        MostrarReferecias(){
            console.log('ref componente');
            console.log(this.$refs);
            
        }
        

    },
    computed: {
        estadoPinturaComp(){
            return this.estadosActividadClass[!this.orden.estado_pintura ? 'pendiente' : this.orden.estado_pintura == 1 ? 'en_proceso' : 'finalizado']
        },
        estadoCorteComp(){
            return this.estadosActividadClass[!this.orden.estado_corte ? 'pendiente' : this.orden.estado_corte == 1 ? 'en_proceso' : 'finalizado']
        },
        estadoTroqueladoComp(){
            return this.estadosActividadClass[!this.orden.estado_troquelado ? 'pendiente' : this.orden.estado_troquelado == 1 ? 'en_proceso' : 'finalizado']
        },
        estadoEnsambleComp(){
            return this.estadosActividadClass[!this.orden.estado_ensamble ? 'pendiente' : this.orden.estado_ensamble == 1 ? 'en_proceso' : 'finalizado']
        },
        estadoGeneralComp(){
            if (!this.orden.estado_pintura && !this.orden.estado_corte && !this.orden.estado_troquelado && !this.orden.estado_ensamble) {
                estado = 'pendiente';
            } else if ((this.orden.estado_pintura || this.orden.estado_corte || this.orden.estado_troquelado || this.orden.estado_ensamble) && this.estado != 3) {
                estado = 'en_proceso';
            }
            
            if (this.orden.estado == 3) {
                estado = 'finalizado';
            }

            return this.estadosGeneralClass[estado];
        }
    },
    props: [
        "orden",
        "adjuntosPlanosProduccion",
        "adjuntosConsolidadoAccesorios",
        "adjuntosConsolidadoAluminio",
        "adjuntosConsolidadoCristal",
    ],
    mounted() {
        // this.traerInformacionOrdenProduccion();
    },
    template: /* vue-html */`
    <div>
        <h6 class="text-muted mb-3 text-uppercase fw-semibold" @click="MostrarReferecias()">Actividades</h6>
        <div class="row mb-3">
            <comp-registro-corte
                :orden="orden"
            ></comp-registro-corte>
        </div>

        <div class="row mb-3">
            <comp-registro-troquelado
                :orden="orden"
            ></comp-registro-troquelado>
        </div>

        <div class="row mb-3">
            <comp-registro-ensamble
                :orden="orden"
            ></comp-registro-ensamble>
        </div>

        <div class="row mb-3">
            <comp-registro-silicona
                :orden="orden"
            ></comp-registro-silicona>
        </div>

        <div class="row text-center">
            <div class="d-grid gap-2" >
                <a href="javascript:void(0);" class="link-primary" @click="MostrarRadicado(orden.id_radicado,'ver',orden.estado)">Ver radicado<i class="ri-arrow-right-s-line align-middle ms-1"></i></a>
            </div>
        </div>

        <div class="row">
            <comp-lista-adjuntos
                :nombre-carpeta="'Planos producción'"
                :adjuntos="adjuntosPlanosProduccion"
                :ref="'lista-adjuntos'"
            ></comp-lista-adjuntos>

            <comp-lista-adjuntos
                :nombre-carpeta="'Consolidado accesorios'"
                :adjuntos="adjuntosConsolidadoAccesorios"
                :ref="'lista-adjuntos'"
            ></comp-lista-adjuntos>
            <comp-lista-adjuntos
                :nombre-carpeta="'Consolidado aluminio'"
                :adjuntos="adjuntosConsolidadoAluminio"
                :ref="'lista-adjuntos'"
            ></comp-lista-adjuntos>
            <comp-lista-adjuntos
                :nombre-carpeta="'Consolidado cristal'"
                :adjuntos="adjuntosConsolidadoCristal"
                :ref="'lista-adjuntos'"
            ></comp-lista-adjuntos>
        </div>
    </div>
`,
});