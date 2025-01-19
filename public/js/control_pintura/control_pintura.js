var control_pintura = new Vue({
    el: '#app',
    data: {
        ordenes_produccion: [],
        ordenes_produccionold: [],
        obras: [],
        control_pintura: [],
        ordenes_produccion_seleccionadas: [],
        todos_check: false,
        cantidad_seleccionados: 0,
        mostrarSeleccionados: false,
    },
    methods: {
        AbrirModalOrdenesProduccion() {
            $("#modal_ordenes_produccion").modal("show");
            this.todos_check = false;
            this.cantidad_seleccionados = 0;
            this.ordenes_produccion = this.ordenes_produccionold.map(item => {
                item.check = false;
                return item;
            });

            this.ordenes_produccion.forEach(item => {
                const index = this.ordenes_produccionold.findIndex(oldItem => oldItem.id == item.id);
                if (index != -1) {
                    this.ordenes_produccionold[index].check = item.check;
                }
            });

            //inicializar el select2
            $('.select2Filtro').select2({
                dropdownParent: $('#modal_ordenes_produccion')
            });
        },
        ListarOrdenesProduccionControlPintura() {
            vue_global.ajax_peticion('ListarOrdenesProduccionControlPintura', null, [
                (respuesta) => {
                    // Agregar el campo "check" con valor false en cada objeto de la colección
                    this.ordenes_produccion = respuesta.ordenes_produccion.map(item => {
                        item.check = false; // Agrega el campo "check" con valor false
                        return item;
                    });

                    this.ordenes_produccionold = [...this.ordenes_produccion]; // Copiar la misma estructura a "ordenes_produccionold"
                }
            ]);
        },
        ListarObrasControlPintura() {
            vue_global.ajax_peticion('ListarObrasControlPintura', null, [
                (respuesta) => {
                    this.obras = respuesta.obras;
                }
            ]);
        },
        SeleccionarTodos() {
            this.todos_check = !this.todos_check;
            this.ordenes_produccion.forEach(item => {
                item.check = this.todos_check;
            });
            // Paso 2: Buscar y actualizar los valores de 'check' en 'this.ordenes_produccionold'
            this.ordenes_produccion.forEach(item => {
                const index = this.ordenes_produccionold.findIndex(oldItem => oldItem.id == item.id);
                if (index != -1) {
                    // Si encontramos el item, lo actualizamos en 'ordenes_produccionold'
                    this.ordenes_produccionold[index].check = item.check;
                }
            });

            this.cantidad_seleccionados = this.ordenes_produccionold.filter(item => item.check == true).length;
        },
        FiltrarOrdenesProduccion() {
            let orden_produccion = $("#txt_cod_orden_filtro").val();
            let consecutivo_radicado = $("#txt_consecutivo_radicado_filtro").val();
            let id_contrato = $("#sel_obra_filtro").val();

            // Paso 1: Buscar por esos filtros si son diferentes a "" y actualizar 'this.ordenes_produccion'
            this.ordenes_produccion = this.ordenes_produccionold.filter(item => {
                let cumple_codigo = orden_produccion != "" ? item.orden_produccion == orden_produccion : true;
                let cumple_consecutivo = consecutivo_radicado != "" ? item.consecutivo_radicado == consecutivo_radicado : true;
                let cumple_obra = id_contrato != 0 ? item.id_contrato == id_contrato : true;

                return cumple_codigo && cumple_consecutivo && cumple_obra;
            });
            // Paso 2: Verificar si todos los elementos están seleccionados
            let todos_check = this.ordenes_produccion.every(item => item.check == true);
            this.todos_check = todos_check;
        },
        SeleccionarOrdenProduccion(id_ordenes_produccion) {
            //buscar por el id y cambiar el valor de check
            let orden_produccion = this.ordenes_produccionold.find(item => item.id == id_ordenes_produccion);
            if (orden_produccion) {
                orden_produccion.check = !orden_produccion.check;
            }
            setTimeout(() => {

                this.cantidad_seleccionados = this.ordenes_produccionold.filter(item => item.check == true).length;
                console.log(this.cantidad_seleccionados);
            }, 100);
        },
        CargarOrdenesProduccion() {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "!Alerta!",
                    text: "¿Está seguro que desea guardar estas ordenes de producción?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, guardar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        //Tomar los seleccionados y guardarlos en control_pintura
                        let ordenes_produccion_seleccionadas = this.ordenes_produccionold.filter(item => item.check == true);
                        if (ordenes_produccion_seleccionadas.length > 0) {
                            ordenes_produccion_seleccionadas.forEach(item => {
                                this.control_pintura.push({
                                    id_ordenes_produccion: item.id_ordenes_produccion,
                                    orden_produccion: item.orden_produccion,
                                    consecutivo_radicado: item.consecutivo_radicado,
                                    nombre_obra: item.nombre_obra,
                                    referencia_perfil: "",
                                    acabado_inicial: "",
                                    acabado_requerido: item.color_aluminio,
                                    medida: "",
                                    cantidad_alistada: "",
                                    m2_unidad: "",
                                    m2_total: "",
                                    kg_total: "",
                                    cantidad_recibida: "",
                                    firma_recibido_pintura: "",
                                    cantidad_entregada: "",
                                    firma_recibido_almacen: "",
                                    observaciones: "",
                                    estado: 1,
                                });
                            });
                        }
                        $("#modal_ordenes_produccion").modal("hide");
                    }
                });
        },
        MostrarSeleccionados() {
            this.mostrarSeleccionados = !this.mostrarSeleccionados;

            if (this.mostrarSeleccionados) {
                this.ordenes_produccion_seleccionadas = this.ordenes_produccionold.filter(item => item.check == true);
                this.todos_check = true;
            } else {
                // Paso 2: Verificar si todos los elementos están seleccionados
                let todos_check = this.ordenes_produccion.every(item => item.check == true);
                this.todos_check = todos_check;
            }
        },
        NuevoControlPintura() {
            $("#vista-principal").css("display", "none");
            $("#vista-crecion").css("display", "");
        },
        Volver() {
            $("#vista-crecion").css("display", "none");
            $("#vista-principal").css("display", "");
        }
    },
    created() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
    },
    mounted() {
        this.ListarOrdenesProduccionControlPintura();
        this.ListarObrasControlPintura();
    }
});