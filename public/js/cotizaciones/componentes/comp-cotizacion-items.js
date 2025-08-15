Vue.component("comp-cotizacion-items", {
    name: "comp-cotizacion-items",
    provide() {
        return {
            ActualizarSerieItem: this.ActualizarSerieItem,
        };
    },
    data: function () {
        return {
            items: [],
            registroItem: {
                id: null, // id solo utilizado para editar
                ref: "",
                ubicacion: "",
                cantidad: "",
                largo: "",
                alto: "",
                notas: "",
            },

            editor: null, // para CKEditor
            tipoForm: null, // para saber si es nuevo o editar
        };
    },
    methods: {
        AbrirModalNuevoItem(tipo, idItem = null) {
            $("#modal-nuevo-item").modal("show");

            this.tipoForm = tipo;

            if (tipo == "nuevo") {
                this.registroItem = {
                    id: null, // nuevo item no tiene id
                    ref: "",
                    ubicacion: "",
                    cantidad: "",
                    largo: "",
                    alto: "",
                    notas: "",
                };
            } else if (tipo == "editar") {
                const registroItem = this.items.find(
                    (item) => item.id == idItem
                );

                if (registroItem) {
                    this.registroItem = {
                        id: registroItem.id,
                        ref: registroItem.referencia,
                        ubicacion: registroItem.ubicacion,
                        cantidad: registroItem.cantidad,
                        largo: registroItem.largo,
                        alto: registroItem.alto,
                        notas: registroItem.notas || "",
                    };
                }
            }
            this.initEditor();
        },

        initInputs() {
            let activeTd = null;
            let origText = "";

            document.querySelectorAll("td.editable").forEach((td) => {
                td.addEventListener("click", (e) => {
                    e.stopPropagation();
                    // Si ya hay un input abierto, cerrarlo primero
                    if (activeTd) commitEdit();

                    startEdit(td);
                });
            });

            document.addEventListener("click", (e) => {
                if (
                    activeTd &&
                    !e.target.classList.contains("floating-input")
                ) {
                    commitEdit();
                }
            });

            function startEdit(td) {
                activeTd = td;
                origText = td.textContent.trim();
                td.classList.add("editing");

                const rect = td.getBoundingClientRect();
                const input = document.createElement("input");
                input.type = "text";
                input.value = origText;
                input.className = "floating-input";

                // posición absoluta respecto al viewport
                input.style.top = window.scrollY + rect.top + "px";
                input.style.left = window.scrollX + rect.left + "px";

                document.body.appendChild(input);
                input.focus();

                // eventos de finalización
                input.addEventListener("blur", commitEdit);
                input.addEventListener("keydown", (e) => {
                    if (e.key === "Enter") {
                        commitEdit();
                    }
                    if (e.key === "Escape") {
                        cancelEdit();
                    }
                });
            }

            function commitEdit() {
                if (!activeTd) return;
                const input = document.querySelector(".floating-input");
                const newValue = input.value.trim();
                // reemplaza texto en la celda
                activeTd.textContent = newValue !== "" ? newValue : origText;
                cleanup();
            }

            function cancelEdit() {
                if (!activeTd) return;
                activeTd.textContent = origText;
                cleanup();
            }

            function cleanup() {
                const input = document.querySelector(".floating-input");
                if (input) document.body.removeChild(input);
                activeTd.classList.remove("editing");
                activeTd = null;
                origText = "";
            }

            // SOLO para celdas .priority-cell
            document.querySelectorAll("td.priority-cell").forEach((td) => {
                const dd = td.querySelector(".priority-dropdown");
                const input = dd.querySelector("input");
                const items = dd.querySelectorAll("li");

                td.addEventListener("click", (e) => {
                    e.stopPropagation();
                    // cerrar cualquier otro
                    document
                        .querySelectorAll(".priority-dropdown.show")
                        .forEach((d) => d.classList.remove("show"));
                    dd.classList.toggle("show");
                    input.value = "";
                    filterItems("");
                    input.focus();
                });

                input.addEventListener("input", () => filterItems(input.value));

                function filterItems(text) {
                    const q = text.trim().toLowerCase();
                    items.forEach((li) => {
                        const lbl = li
                            .querySelector(".label")
                            .textContent.toLowerCase();
                        li.classList.toggle("hidden", !lbl.includes(q));
                    });
                }

                items.forEach((li) =>
                    li.addEventListener("click", () => {
                        td.firstChild.textContent = li.dataset.value;
                        dd.classList.remove("show");
                    })
                );
            });

            // cerrar al clicar fuera (solo afecta dropdowns de .priority-cell)
            document.addEventListener("click", (e) => {
                if (!e.target.closest("td.priority-cell")) {
                    document
                        .querySelectorAll(
                            "td.priority-cell .priority-dropdown.show"
                        )
                        .forEach((dd) => dd.classList.remove("show"));
                }
            });
        },

        initEditor() {
            const editorConfig = {
                toolbar: ["bold", "bulletedList", "numberedList"],
            };

            let editorElement = document.getElementById("notas_item");

            if (this.editor) {
                // Si ya está inicializado, sólo refrescamos el contenido
                this.editor.setData(this.registroItem.notas || "");
            } else {
                ClassicEditor.create(editorElement, editorConfig)
                    .then((editor) => {
                        this.editor = editor;
                        if (this.registroItem.notas) {
                            editor.setData(this.registroItem.notas);
                        }
                    })
                    .catch((error) =>
                        console.error("Error initializing the editor:", error)
                    );
            }
        },

        CrearNuevoItemCotizacion() {
            const registro = {
                idCotizacion: this.idCotizacion,
                ref: this.registroItem.ref,
                ubicacion: this.registroItem.ubicacion,
                cantidad: this.registroItem.cantidad,
                largo: this.registroItem.largo,
                alto: this.registroItem.alto,
                notas: this.editor
                    ? this.editor.getData()
                    : this.registroItem.notas,
            };

            vue_global.ajax_peticion("CrearNuevoItemCotizacion", registro, [
                (respuesta) => {
                    if (respuesta.status == "success") {
                        this.items.push(respuesta.item);
                        Swal.fire({
                            title: "Éxito",
                            text: "El nuevo item ha sido creado exitosamente.",
                            icon: "success",
                            timer: 2000,
                        });
                        $("#modal-nuevo-item").modal("hide");
                    }
                },
            ]);
        },

        ActualizarItemCotizacion() {
            const registro = {
                idCotizacion: this.idCotizacion,
                idItem: this.registroItem.id,
                ref: this.registroItem.ref,
                ubicacion: this.registroItem.ubicacion,
                cantidad: this.registroItem.cantidad,
                largo: this.registroItem.largo,
                alto: this.registroItem.alto,
                notas: this.editor
                    ? this.editor.getData()
                    : this.registroItem.notas,
            };

            vue_global.ajax_peticion("ActualizarItemCotizacion", registro, [
                (respuesta) => {
                    if (respuesta.status == "success") {
                        const index = this.items.findIndex(
                            (item) => item.id == this.registroItem.id
                        );
                        if (index !== -1) {
                            Vue.set(
                                this.items,
                                index,
                                respuesta.item_actualizado
                            ); // Actualiza el item en el array

                            if (
                                this.$refs.cotizacionItem &&
                                this.$refs.cotizacionItem[index]
                            ) {
                                this.$refs.cotizacionItem[
                                    index
                                ].ObtenerComposicionesCotizacion();
                            }
                        }

                        this.CalcularTotalesItems();

                        Swal.fire({
                            title: "Éxito",
                            text: "El item ha sido actualizado exitosamente.",
                            icon: "success",
                            timer: 2000,
                        });
                        $("#modal-nuevo-item").modal("hide");
                    }
                },
            ]);
        },

        DuplicarItem(idItem) {
            const registro = {
                idCotizacion: this.idCotizacion,
                idItem: idItem,
            };

            vue_global.ajax_peticion("DuplicarItemCotizacion", registro, [
                (respuesta) => {
                    if (respuesta.status == "success") {
                        this.items.push(respuesta.nuevo_item);
                        Swal.fire({
                            title: "Éxito",
                            text: "El item ha sido duplicado exitosamente.",
                            icon: "success",
                            timer: 2000,
                        });
                    }
                },
            ]);
        },

        ListarItemsCotizacion() {
            const registro = {
                idCotizacion: this.idCotizacion,
            };

            vue_global.ajax_peticion("ListarItemsCotizacion", registro, [
                (respuesta) => {
                    if (respuesta.status == "success") {
                        this.items = respuesta.items;
                    }
                },
            ]);
        },

        EditarItem(idItem) {
            this.AbrirModalNuevoItem("editar", idItem);
        },
        EliminarItem(idItem) {
            Swal.fire({
                title: "¡Alerta!",
                text: "¿Está seguro de eliminar este item?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#0ab39c",
                cancelButtonColor: "#f06548",
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar",
            }).then((result) => {
                if (result.isConfirmed) {
                    let registro = {
                        idItem: idItem,
                    };
                    vue_global.ajax_peticion(
                        "EliminarItemCotizacion",
                        registro,
                        [
                            (respuesta) => {
                                if (respuesta.status == "success") {
                                    this.items = this.items.filter(
                                        (item) => item.id != idItem
                                    );
                                    Swal.fire({
                                        title: "Éxito",
                                        text: "El item ha sido eliminado exitosamente.",
                                        icon: "success",
                                        timer: 2000,
                                    });
                                    this.CalcularTotalesItems();
                                }
                            },
                        ]
                    );
                }
            });
        },

        CalcularTotalesItems() {
            (this.$refs.cotizacionItem || []).forEach((comp) => {
                if (typeof comp.CalcularTotalesItem == "function") {
                    comp.CalcularTotalesItem();
                }
            });
        },

        ActualizarSerieItem(idItem, serie) {
            this.items = this.items.map((item) => {
                if (item.id == idItem) {
                    return { ...item, serie: serie };
                }
                return item;
            });
        },

        ObtenerTotalesTodosItemsCotizacion() {
            (this.$refs.cotizacionItem || []).forEach((comp) => {
                comp.ObtenerTotalesItemCotizacion();
            });
        },
    },
    computed: {},
    props: [
        "idCotizacion",
        "tipoVista", // "crear", "editar", "ver"
    ],
    mounted() {
        // this.initInputs();
        // this.initEditor();

        if (this.tipoVista == "ver" || this.tipoVista == "editar") {
            this.ListarItemsCotizacion();
        }

        $('[data-bs-toggle="tooltip"]').tooltip("dispose");
        $('[data-bs-toggle="tooltip"]').tooltip();
    },
    template: /* vue-html */ `
    <div>

      <div id="modal-nuevo-item" class="modal fade" tabindex="-1" aria-labelledby="label-modal-nuevo-item" aria-hidden="true" style="display: none;">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="label-modal-nuevo-item">
                <span v-if="tipoForm == 'nuevo' " >Nuevo Item</span>
                <span v-if="tipoForm == 'editar' " >Editar Item</span>
              </h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="row">
                <div class="col-6">
                  <label class="form-label d-flex align-items-center" for="item-input"> Referencia arq. <i class="ri ri-information-line ms-2 text-muted" style="cursor: pointer;" data-bs-toggle="tooltip" data-bs-placement="top" title="Referencia arquitectónica. Ejemplo: V-1, PV-2"></i>
                  </label>
                  <input type="text" class="form-control" id="ref-item" placeholder="Ingrese referencia" v-model="registroItem.ref">
                </div>
                <div class="col-6">
                  <label class="form-label d-flex align-items-center" for="item-input"> Ubicación <i class="ri ri-information-line ms-2 text-muted" style="cursor: pointer;" data-bs-toggle="tooltip" data-bs-placement="top" title="Ingrese la ubicación del item en el proyecto. Por ejemplo: Piso 2, Sector A, Baño, etc."></i>
                  </label>
                  <input type="text" class="form-control" id="item-input" placeholder="Ingrese ubicación" v-model="registroItem.ubicacion">
                </div>
              </div>
              <div class="row mt-3">
                <div class="col-6">
                  <label class="form-label" for="item-input">Cantidad</label>
                  <input type="number" class="form-control" id="item-input" placeholder="Ingrese cantidad" v-model="registroItem.cantidad">
                </div>
                <div class="col-3">
                  <label class="form-label" for="item-input">Largo</label>
                  <input type="text" class="form-control" id="item-input" v-model="registroItem.largo">
                </div>
                <div class="col-3">
                  <label class="form-label" for="item-input">Alto</label>
                  <input type="text" class="form-control" id="item-input" v-model="registroItem.alto">
                </div>
              </div>
              <!-- <div class="row mt-3">
                <div class="col-12">
                  <label class="form-label" for="item-input">Notas</label>
                  <textarea id="notas_item" v-model="registroItem.notas"></textarea>
                </div>
              </div> -->
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
              <button type="button" class="btn btn-primary " @click="CrearNuevoItemCotizacion()" v-if="tipoForm == 'nuevo' ">Guardar</button>
              <button type="button" class="btn btn-primary " @click="ActualizarItemCotizacion()" v-if="tipoForm == 'editar' ">Actualizar</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->

      <div class="card mb-2">
        <div class="card-header py-2">
          <div class="d-flex align-items-center">
            <i class="ri ri-stack-line fs-16 text-primary me-2"></i>
            <h5 class="card-title mb-0">Items</h5>
            <button type="button" class="btn btn-sm btn-outline-success waves-effect waves-light ms-auto" @click="AbrirModalNuevoItem('nuevo')" v-if="tipoVista != 'ver' "> 
              <i class="ri ri-add-line fs-15 align-middle"></i>Nuevo
            </button>
          </div>
        </div>
        
      </div>
      
      <comp-cotizacion-item v-for="(item, index) in items" v-if="items.length > 0"
        ref="cotizacionItem"
        :item="item"
        :index="index"
        :key="'item-' + item.id"
        :id-cotizacion="idCotizacion"
        :tipo-vista="tipoVista"
        @duplicar-item="DuplicarItem"
        @editar-item="EditarItem"
        @eliminar-item="EliminarItem"
        @obtener-totales-todos-items-cotizacion="ObtenerTotalesTodosItemsCotizacion"
        >
      </comp-cotizacion-item>

      <div class="card mb-2" v-if="items.length === 0">
        <div class="card-body text-center my-3">
          <img src="/storage/recursos/producto.png" alt="No hay items" class="img-fluid mb-3" style="max-width: 100px;">
          <h6 class="text-muted">No hay items agregados</h6>
        </div>
      </div>

    </div>
  `,
});
