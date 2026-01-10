Vue.component("comp-orden-produccion-etiqueta", {
    name: "comp-orden-produccion-etiqueta",
    data: function () {
        return {
            etiquetas: [
                {
                    tipo_estructura: "",
                    cantidad_etiquetas: 1,
                    id_tipo_etiqueta: 0,
                    codido_tipo_etiqueta: "",
                    cantidad: 1,
                    observaciones: "",
                    is_agrupable: false,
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
                cantidad_etiquetas: 1,
                cantidad: 1,
                id_tipo_etiqueta: 0,
                codido_tipo_etiqueta: "",
                observaciones: "",
                is_agrupable: false,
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
                    const tipoSeleccionado = self.tiposEtiquetas.find(tipo => tipo.id == $(this).val());
                    if (tipoSeleccionado) {
                        self.etiquetas[nuevoIndice].tipo_estructura = tipoSeleccionado.descripcion;
                        self.etiquetas[nuevoIndice].id_tipo_etiqueta = tipoSeleccionado.id;
                        self.etiquetas[nuevoIndice].codido_tipo_etiqueta = tipoSeleccionado.codigo;
                        self.etiquetas[nuevoIndice].is_agrupable = tipoSeleccionado.is_agrupable;
                        self.etiquetas[nuevoIndice].cantidad = 1;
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
                        const tipoSeleccionado = self.tiposEtiquetas.find(tipo => tipo.id == $(this).val());
                        if (tipoSeleccionado) {
                            self.etiquetas[idx].tipo_estructura = tipoSeleccionado.descripcion;
                            self.etiquetas[idx].id_tipo_etiqueta = tipoSeleccionado.id;
                            self.etiquetas[idx].codido_tipo_etiqueta = tipoSeleccionado.codigo;
                            self.etiquetas[idx].is_agrupable = tipoSeleccionado.is_agrupable;
                            self.etiquetas[idx].cantidad = 1;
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
        "index",
        "tiposEtiquetas",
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
            <div class="card-body px-2 pt-1">
                <div class="row border-bottom mx-1 px-0 bg-light" style="position: sticky; top: 0; z-index: 9;">
                    <div class="col-3 py-2" >
                        <h6 class="mb-0">Tipo Estructura</h6>
                    </div>
                    <div class="col-2 py-2">
                        <h6 class="mb-0 text-center ">Cant.</h6>
                    </div>
                    <div class="col-3 py-2">
                        <h6 class="mb-0 text-center ">Cant. Etiquetas</h6>
                    </div>
                    <div class="col-3 py-2">
                        <h6 class="mb-0 text-center ">Observaciones</h6>
                    </div>
                    <div class="col-1 py-2 text-center">
                        <h6 class="mb-0"></h6>
                    </div>
                </div>
                <div class="row border-bottom mx-1 px-0" v-for="(etiqueta, idx) in etiquetas" :key="idx">
                    <div class="col-3 py-1 px-2">
                        <select class="form-control" :id="'sel_tipo_etiqueta_' + index + '_' + idx">
                            <option value="0">Seleccione...</option>
                            <option :value="tipo.id" v-for="tipo in tiposEtiquetas" v-text="tipo.descripcion"></option>
                        </select>
                    </div>
                    <div class="col-2 py-1 px-2 d-flex align-items-center justify-content-center">
                        <div class="input-step-wrapper" v-if="etiqueta.is_agrupable">
                            <div class="input-step d-flex justify-content-center align-items-center w-100" style="margin: 0 auto;">
                                <button type="button" class="minus" style="font-size: 22px;" @click="etiqueta.cantidad > 1 && etiqueta.cantidad--" :disabled="!etiqueta.is_agrupable">–</button>
                                <input type="number" class="product-quantity mx-1 w-100" style="text-align: center; font-size: 14px;" v-model="etiqueta.cantidad" min="1" :disabled="!etiqueta.is_agrupable">
                                <button type="button" class="plus" style="font-size: 22px;" @click="etiqueta.cantidad++" :disabled="!etiqueta.is_agrupable">+</button>
                            </div>
                        </div>
                        <p v-else class="mb-0 text-muted fs-14">{{ etiqueta.cantidad }}</p>
                    </div>
                    <div class="col-3 py-1 px-2">
                        <div class="input-step-wrapper">
                            <div class="input-step d-flex justify-content-center align-items-center w-100" style="margin: 0 auto;">
                                <button type="button" class="minus" style="font-size: 22px;" @click="etiqueta.cantidad_etiquetas > 1 && etiqueta.cantidad_etiquetas--">–</button>
                                <input type="number" class="product-quantity mx-1 w-100" style="text-align: center; font-size: 14px;" v-model="etiqueta.cantidad_etiquetas" min="1">
                                <button type="button" class="plus" style="font-size: 22px;" @click="etiqueta.cantidad_etiquetas++">+</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-3 py-1 px-2">
                        <textarea class="form-control" v-model="etiqueta.observaciones" style="height: 38px;" placeholder="Observaciones"></textarea>
                    </div>
                    <div class="col-1 py-1 d-flex align-items-center justify-content-center">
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
  