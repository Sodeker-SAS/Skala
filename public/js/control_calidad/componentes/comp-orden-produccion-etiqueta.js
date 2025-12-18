Vue.component("comp-orden-produccion-etiqueta", {
    name: "comp-orden-produccion-etiqueta",
    data: function () {
        return {
            tiposEstructura: [
                // { id: 0, nombre: "" },
                { id: 1, nombre: "HOJA" },
                { id: 2, nombre: "MARCO" },
                { id: 3, nombre: "PARAL" },
                { id: 4, nombre: "TRAVESAÑO" },
                { id: 5, nombre: "ALFAJÍA" },
                { id: 6, nombre: "MODULO" },
                { id: 7, nombre: "ACCESORIO" },
                { id: 8, nombre: "REJILLA" },
                { id: 9, nombre: "MARCO FIJO" },
                { id: 10, nombre: "TUBULAR" },
                { id: 11, nombre: "ZOCALO" },
                { id: 12, nombre: "TAPA" },
                { id: 13, nombre: "ANCLAJE" },
                { id: 14, nombre: "PISAVIDRIO" },
                { id: 15, nombre: "SILLAR" },
                { id: 16, nombre: "REFUERZO" },
                { id: 17, nombre: "PROYECTANTE" },
                { id: 18, nombre: "PUERTA" },
            ],
            etiquetas: [
                {
                    tipo_estructura: "",
                    cantidad: 1,
                }
            ],
        };
    },

    methods: {
        toggleSeleccion(estructura) {
            estructura.seleccionado = !estructura.seleccionado;
        },
        toggleSeleccionarTodos() {
            // Si todas están seleccionadas, deseleccionar todas
            if (this.todasSeleccionadas) {
                this.item.estructuras.forEach(estructura => {
                    estructura.seleccionado = false;
                });
            } else {
                // Si no todas están seleccionadas, seleccionar todas
                this.item.estructuras.forEach(estructura => {
                    estructura.seleccionado = true;
                });
            }
        },
        AgregarEtiqueta() {
            this.etiquetas.push({
                tipo_estructura: "",
                cantidad: 1,
            });
            
            const nuevoIndice = this.etiquetas.length - 1;
            const selectId = "sel_tipo_etiqueta_" + this.index + "_" + nuevoIndice;
            
            this.$nextTick(() => {
                let self = this;
                $("#" + selectId).select2({
                    dropdownParent: $("#modalGenerarEtiquetas"),
                });
                
                $("#" + selectId).val(0).trigger("change");
                
                $("#" + selectId).on("change", function() {
                    const tipoSeleccionado = self.tiposEstructura.find(tipo => tipo.id == $(this).val());
                    if (tipoSeleccionado) {
                        self.etiquetas[nuevoIndice].tipo_estructura = tipoSeleccionado.nombre;
                    }
                });
            });
        },
        inicializarSelect2(idx) {
            const selectId = "sel_tipo_etiqueta_" + this.index + "_" + idx;
            let self = this;
            
            this.$nextTick(() => {
                if ($("#" + selectId).length && !$("#" + selectId).hasClass("select2-hidden-accessible")) {
                    $("#" + selectId).select2({
                        dropdownParent: $("#modalGenerarEtiquetas"),
                    });
                    
                    $("#" + selectId).on("change", function() {
                        const tipoSeleccionado = self.tiposEstructura.find(tipo => tipo.id == $(this).val());
                        if (tipoSeleccionado) {
                            self.etiquetas[idx].tipo_estructura = tipoSeleccionado.nombre;
                        }
                    });
                }
            });
        },
        eliminarEtiqueta(idx) {
            // Destruir el select2 antes de eliminar
            const selectId = "sel_tipo_etiqueta_" + this.index + "_" + idx;
            if ($("#" + selectId).hasClass("select2-hidden-accessible")) {
                $("#" + selectId).select2('destroy');
            }
            
            // Eliminar la etiqueta del array
            this.etiquetas.splice(idx, 1);
            
            // Reinicializar los select2 con los nuevos índices
            this.$nextTick(() => {
                this.etiquetas.forEach((etiqueta, nuevoIdx) => {
                    this.inicializarSelect2(nuevoIdx);
                });
            });
        }
    },
    computed: {
        cantidadEstructurasSeleccionadas() {
            return this.item.estructuras.filter(estructura => estructura.seleccionado).length;
        },
        estructurasSeleccionadas() {
            return this.item.estructuras.filter(estructura => estructura.seleccionado);
        },
        todasSeleccionadas() {
            if (!this.item.estructuras || this.item.estructuras.length === 0) return false;
            return this.item.estructuras.every(estructura => estructura.seleccionado);
        },
    },
    watch: {},
    props: [
        "item",
        "index"
    ],
    mounted() {
        // Inicializar select2 para todas las etiquetas existentes
        this.etiquetas.forEach((etiqueta, idx) => {
            this.inicializarSelect2(idx);
        });
    },
    template: /* vue-html */ `
    <div>
        <div class="card mb-3 border-bottom">
            <div class="card-header bg-light d-flex justify-content-between align-items-center py-2 mb-3">
                <div>
                    <strong>CÓDIGO OP - {{ item.orden_produccion }}</strong>
                </div>
                <div class="d-flex gap-2">
                    <div class="dropdown">
                        <button type="button" class="btn btn-sm dropdown-toggle" 
                            :class="{'btn-success': cantidadEstructurasSeleccionadas ==  item.cantidad, 'btn-warning': cantidadEstructurasSeleccionadas != item.cantidad}"
                            data-bs-toggle="dropdown" 
                            data-bs-auto-close="outside"
                            aria-expanded="false"
                            :id="'dropdownEstructuras_' + index"
                        >
                            Piezas Seleccionadas <span class="badge bg-danger ms-2">{{ cantidadEstructurasSeleccionadas }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" :aria-labelledby="'dropdownEstructuras_' + index" style="max-height: 400px; overflow-y: auto; min-width: 350px;">
                            <li v-if="!item.estructuras || item.estructuras.length === 0">
                                <span class="dropdown-item-text text-muted">No hay estructuras disponibles</span>
                            </li>
                            <li v-if="item.estructuras && item.estructuras.length > 0">
                                <a class="dropdown-item d-flex justify-content-between align-items-center bg-light" 
                                   href="javascript:void(0)"
                                   @click.stop.prevent="toggleSeleccionarTodos()">
                                    <div class="form-check mb-0">
                                        <input 
                                            class="form-check-input" 
                                            type="checkbox" 
                                            :checked="todasSeleccionadas"
                                            @click.stop.prevent="toggleSeleccionarTodos()"
                                        >
                                        <label class="form-check-label fw-bold" @click.stop.prevent="toggleSeleccionarTodos()">
                                            {{ todasSeleccionadas ? 'Desmarcar Todas' : 'Marcar Todas' }}
                                        </label>
                                    </div>
                                    <span class="badge bg-primary">
                                        {{ cantidadEstructurasSeleccionadas }}/{{ item.estructuras.length }}
                                    </span>
                                </a>
                            </li>
                            <li v-if="item.estructuras && item.estructuras.length > 0"><hr class="dropdown-divider my-0"></li>
                            <li v-for="(estructura, idx) in item.estructuras" :key="idx">
                                <a class="dropdown-item d-flex justify-content-between align-items-center" 
                                   href="javascript:void(0)"
                                   @click.stop.prevent="toggleSeleccion(estructura)">
                                    <div class="form-check mb-0">
                                        <input 
                                            class="form-check-input" 
                                            type="checkbox" 
                                            :checked="estructura.seleccionado"
                                            @click.stop.prevent="toggleSeleccion(estructura)"
                                        >
                                        <label class="form-check-label" @click.stop.prevent="toggleSeleccion(estructura)">
                                            {{ estructura.orden_produccion + ' - ' + estructura.consecutivo }}
                                        </label>
                                    </div>
                                    <span class="badge" :class="estructura.seleccionado ? 'bg-success' : 'bg-warning'">
                                        <i class="ri-check-line text-white" v-if="estructura.seleccionado"></i>
                                        <i class="ri-subtract-line text-white" v-else></i>
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <button type="button" class="btn btn-soft-info btn-sm" title="Agregar etiqueta" @click="AgregarEtiqueta()">
                        <i class="ri-add-line"></i> Agregar Etiqueta
                    </button>
                </div>
            </div>
            <div class="card-body px-3 pt-1">
                <div class="row border-bottom mx-1 px-0 bg-light" style="position: sticky; top: 0; z-index: 9;">
                    <div class="col-5 py-2" >
                        <h6 class="mb-0">Tipo Estructura</h6>
                    </div>
                    <div class="col-5 py-2 pe-3">
                        <h6 class="mb-0 text-center ">Cantidad Etiquetas</h6>
                    </div>
                    <div class="col-2 py-2 text-center">
                        <h6 class="mb-0"></h6>
                    </div>
                </div>
                <div class="row border-bottom mx-1 px-0" v-for="(etiqueta, idx) in etiquetas" :key="idx">
                    <div class="col-5 py-1 ps-2">
                        <select class="form-control" :id="'sel_tipo_etiqueta_' + index + '_' + idx">
                            <option value="0">Seleccione...</option>
                            <option :value="tipo.id" v-for="tipo in tiposEstructura" v-text="tipo.nombre"></option>
                        </select>
                    </div>
                    <div class="col-5 py-1">
                        <div class="input-step-wrapper">
                            <div class="input-step d-flex justify-content-center align-items-center w-100" style="margin: 0 auto;">
                                <button type="button" class="minus" style="font-size: 22px;" @click="etiqueta.cantidad > 1 && etiqueta.cantidad--">–</button>
                                <input type="number" class="product-quantity mx-1 w-100" style="text-align: center; font-size: 14px;" v-model="etiqueta.cantidad" min="1">
                                <button type="button" class="plus" style="font-size: 22px;" @click="etiqueta.cantidad++">+</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-2 py-1 text-center">
                        <button type="button" class="btn btn-soft-danger btn-sm" @click="eliminarEtiqueta(idx)" v-if="etiquetas.length > 1">
                            <i class="ri-delete-bin-line"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div> 
    </div>
    `,
  });
  