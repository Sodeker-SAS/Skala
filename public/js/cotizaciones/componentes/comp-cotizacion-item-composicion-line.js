Vue.component("comp-cotizacion-item-composicion-line", {
    name: "comp-cotizacion-item-composicion-line",
    inject: [
        "ActualizarSerieItem",
        "item", // INFORMACION GENERAL DEL ITEM
    ],
    data: function () {
        return {
            registro: {
                id: this.detalle.id,
                tipoArticulo: null, // 'ventaneria', 'accesorio', 'perfil', 'vidrio'
                idArticulo: 0,
                descripcionArticulo: "",
                idTipologia: 0,
                descripcionTipologia: "",
                cantidad: null,
                largo: null,
                alto: null,
                unitario: null, // M2 / ML unitario
                total: null, // M2 / ML total
                idUnidadMedida: null,
                descripcionUnidadMedida: "",
                valorUnitario: null,
                valorTotal: null,
                notas: "",
                aplicaSumaM2: false, // Si aplica suma de M2
                idPrecio: null, // ID del precio asociado al artículo
            },

            tipologias: [],

            sistemasTodos: [],
            sistemasLocal: [],
            sistemasCategorias: [],

            todosArticulos: [],
            articulos: [],

            mostrarFiltroCategoria: false,

            // Para habilitar los inputs en la tabla
            habilitarLargo: false,
            habilitarAlto: false,

            cargandoListaArticulos: false,

            alerta: {
                estado: false,
                mensaje: "",
            },

            fueraRangoAlto: false,
            fueraRangoLargo: false,

            urlImagenSistema: "",
        };
    },

    methods: {
        ObtenerUrlSistema(idSistema) {
            const registro = {
                idSistema: idSistema,
            };

            vue_global.ajax_peticion("ObtenerUrlSistema", registro, [
                (respuesta) => {
                    if (respuesta.status == "success") {
                        this.urlImagenSistema = respuesta.url || "";
                    }
                },
            ]);
        },

        initInputs() {
            const rowEl = this.$el; // <tr> de este componente
            const id = this.detalle.id;
            const editableSelector = `td.editable-${id}`; // ej. "td.editable-123"
            const numericSelector = `td.numeric-${id}`; // ej. "td.numeric-123"

            let activeTd = null;
            let origText = "";

            // 1) Agrega listener SOLO a los tds de esta fila
            Array.from(rowEl.querySelectorAll(editableSelector)).forEach(
                (td) => {
                    td.addEventListener("click", (e) => {
                        e.stopPropagation();
                        if (activeTd) commitEdit();
                        startEdit(td);
                    });
                }
            );

            // 2) Si clicas fuera de un input flotante, confirma la edición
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

                // 2.a) Si la celda tiene clase "numeric-<id>", forzar número
                if (td.classList.contains(`numeric-${id}`)) {
                    input.type = "number";
                    input.inputMode = "numeric";
                    input.addEventListener("keypress", (ev) => {
                        const char = String.fromCharCode(ev.which);
                        if (!/[0-9]/.test(char)) ev.preventDefault();
                    });
                    input.addEventListener("paste", (ev) => {
                        const paste = (
                            ev.clipboardData || window.clipboardData
                        ).getData("text");
                        if (!/^[0-9]*$/.test(paste)) ev.preventDefault();
                    });
                } else {
                    input.type = "text";
                }

                input.value = origText;
                input.className = "floating-input";

                // Posicionar el input sobre la celda
                input.style.position = "absolute";
                input.style.top = window.scrollY + rect.top + "px";
                input.style.left = window.scrollX + rect.left + "px";
                input.style.width = rect.width + "px";
                input.style.height = rect.height + "px";
                input.style.boxSizing = "border-box";

                document.body.appendChild(input);
                input.focus();

                // 2.b) Al perder foco o presionar tecla, confirmamos o cancelamos
                input.addEventListener("blur", commitEdit);
                input.addEventListener("keydown", (ev) => {
                    if (ev.key === "Enter") commitEdit();
                    if (ev.key === "Escape") cancelEdit();
                    if (ev.key === "Tab") {
                        ev.preventDefault();
                        commitEdit();
                        // Opcional: podrías mover el foco al siguiente td de esta fila:
                        // const tds = Array.from(rowEl.querySelectorAll(editableSelector));
                        // const idx = tds.indexOf(activeTd);
                        // const next = tds[idx+1] || tds[0];
                        // startEdit(next);
                    }
                });
            }

            function commitEdit() {
                if (!activeTd) return;
                const input = document.querySelector(".floating-input");
                const newValue = input.value.trim();
                activeTd.textContent = newValue !== "" ? newValue : origText;
                cleanup();

                // 3) Cada vez que confirmo, actualizo el registro de esta fila
                rowEl.__vue__.ActualizarData();
                // (rowEl.__vue__ es la instancia de este componente)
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

            // 4) Dropdowns .priority-cell (idéntico):
            Array.from(rowEl.querySelectorAll("td.priority-cell")).forEach(
                (td) => {
                    const dd = td.querySelector(".priority-dropdown");
                    const inp = dd.querySelector("input");
                    const items = dd.querySelectorAll("li");

                    td.addEventListener("click", (e) => {
                        e.stopPropagation();
                        rowEl
                            .querySelectorAll(".priority-dropdown.show")
                            .forEach((d) => d.classList.remove("show"));
                        dd.classList.toggle("show");
                        inp.value = "";
                        filterItems("");
                        inp.focus();
                    });

                    inp.addEventListener("input", () => filterItems(inp.value));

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
                            // Si quieres actualizar el registro tras elegir:
                            rowEl.__vue__.ActualizarData();
                        })
                    );
                }
            );

            document.addEventListener("click", (e) => {
                if (!e.target.closest("td.priority-cell")) {
                    rowEl
                        .querySelectorAll(
                            "td.priority-cell .priority-dropdown.show"
                        )
                        .forEach((dd) => dd.classList.remove("show"));
                }
            });
        },

        onEditarClick() {
            // 1) limpia cualquier edición previa
            this.clearEdits();

            // 2) copia los datos de “registroArticuloVentaneria” a “registro”
            this.registro.cantidad = this.registroArticuloVentaneria.cantidad;
            this.registro.largo = this.registroArticuloVentaneria.largo;
            this.registro.alto = this.registroArticuloVentaneria.alto;
            // (y unitario, notas, etc si aplica)

            // 3) vuelca esos valores a la tabla
            this.cargarRegistroEnCeldas();

            // 4) re-engancha los inputs flotantes
            this.initInputs();
        },

        cargarRegistroEnCeldas() {
            const id = this.detalle.id;
            const mapea = {
                cantidad: `td-cantidad-${id}`,
                largo: `td-largo-${id}`,
                alto: `td-alto-${id}`,
                // (añade unitario, notas, etc si los necesitas)
            };
            Object.entries(mapea).forEach(([campo, tdId]) => {
                const td = document.getElementById(tdId);
                if (td) {
                    const val = this.registro[campo];
                    td.textContent = val != null ? val : "";
                }
            });
        },

        clearEdits() {
            // 1) Quita floating-inputs que queden
            document
                .querySelectorAll(".floating-input")
                .forEach((inp) => inp.remove());

            // 2) Quita estado editing
            this.$el
                .querySelectorAll("td.editing")
                .forEach((td) => td.classList.remove("editing"));

            // 3) Vacía todas las celdas editables de esta fila
            const id = this.detalle.id;
            this.$el
                .querySelectorAll(`td.editable-${id}, td.numeric-${id}`)
                .forEach((td) => (td.textContent = ""));
        },

        SeleccionarArticulo(id, hideModal = false) {
            this.clearEdits();

            const art = this.articulos.find((a) => a.id_articulo == id);
            if (!art) return;

            this.registro.idArticulo = id;
            this.registro.descripcionArticulo = art.descripcion;
            this.registro.idUnidadMedida = art.id_unidad_medida;
            this.registro.descripcionUnidadMedida = art.unidad_medida;

            if (!hideModal) {
                this.registro.idTipologia = 0;
                this.registro.descripcionTipologia = "";

                this.registro.cantidad = null;
                this.registro.largo = null;
                this.registro.alto = null;

                this.registro.unitario = null;
                this.registro.total = null;
                this.registro.valorUnitario = null;
                this.registro.valorTotal = null;
                this.registro.notas = "";
            }
            this.registro.aplicaSumaM2 =
                this.registro.tipoArticulo == "ventaneria" &&
                this.registro.idUnidadMedida == 9; // M2

            const idUnidadMedida = Number(this.registro.idUnidadMedida);

            const OPCIONES_HABILITAR_LARGO = [17, 9]; // 17: ML (metros lineales), 9: M2 (metros cuadrados)
            const OPCIONES_HABILITAR_ALTO = [9]; // 9: M2 (metros cuadrados)

            this.habilitarLargo =
                OPCIONES_HABILITAR_LARGO.includes(idUnidadMedida);
            this.habilitarAlto =
                OPCIONES_HABILITAR_ALTO.includes(idUnidadMedida);

            if (!hideModal) {
                $("#modal-articulo-" + this.registro.id).modal("hide");
            }

            if (this.registro.tipoArticulo == "ventaneria") {
                this.ListarTipologiasPorSistema(id);
                this.ObtenerUrlSistema(id);
                if (!hideModal) {
                    $("#modal-tipologia-" + this.registro.id).modal("show");
                }

                setTimeout(() => {
                    this.GenerarSerieItemCotizacion();
                }, 1500);

                this.$nextTick(() => {
                    this.clearEdits();

                    this.registro.cantidad = 1;
                    this.registro.largo = this.item.largo;
                    this.registro.alto = this.item.alto;

                    this.cargarRegistroEnCeldas();
                    this.initInputs();
                });
            } else if (
                this.registro.tipoArticulo == "vidrio" &&
                this.hayVentaneriaActiva == true
            ) {
                this.urlImagenSistema = "";

                this.$emit("buscar-articulo-ventaneria");

                this.$nextTick(() => {
                    this.registro.cantidad =
                        this.registroArticuloVentaneria.cantidad;
                    this.registro.largo = this.registroArticuloVentaneria.largo;
                    this.registro.alto = this.registroArticuloVentaneria.alto;

                    this.onEditarClick();
                });
            }
        },

        ListarTipologiasPorSistema(idSistema) {
            this.tipologias = [];

            const registro = {
                idSistema: idSistema,
            };

            return new Promise((resolve) => {
                vue_global.ajax_peticion(
                    "ListarTipologiasPorSistema",
                    registro,
                    [
                        (respuesta) => {
                            if (respuesta.status === "success") {
                                this.tipologias = respuesta.tipologias;
                            }

                            resolve();
                        },
                    ]
                );
            });
        },

        SeleccionarTipologia(id) {
            const tip = this.tipologias.find((a) => a.id == id);
            if (!tip) return;

            this.registro.idTipologia = id;
            this.registro.descripcionTipologia = tip.descripcion;
            this.ActualizarData();

            $("#modal-tipologia-" + this.registro.id).modal("hide");
        },

        ActualizarData() {
            const id = this.detalle.id;

            const cantidadTd = document.getElementById(`td-cantidad-${id}`);
            const largoTd = document.getElementById(`td-largo-${id}`);
            const altoTd = document.getElementById(`td-alto-${id}`);
            const unitarioTd = document.getElementById(`td-area-unit-${id}`);
            const notasTd = document.getElementById(`td-notas-${id}`);

            const cantidad = cantidadTd?.textContent.trim() || "";
            const largo = largoTd?.textContent.trim() || "";
            const alto = altoTd?.textContent.trim() || "";
            const unitario = unitarioTd?.textContent.trim() || "";
            const notas = notasTd?.textContent.trim() || "";

            this.registro.cantidad = cantidad ? parseFloat(cantidad) : null;
            this.registro.largo = largo ? parseFloat(largo) : null;
            this.registro.alto = alto ? parseFloat(alto) : null;
            this.registro.unitario = unitario ? parseFloat(unitario) : null;
            this.registro.notas = notas || "";
        },

        formatear_numeros(numero) {
            return vue_global.formatear_numeros(numero);
        },

        AbrirModalArticulo() {
            if (this.tipoVista == "ver") {
                return false;
            }

            $("#modal-articulo-" + this.registro.id).modal("show");

            this.$emit("buscar-articulo-ventaneria");
        },

        AbrirModalTipologia() {
            if (this.tipoVista == "ver") {
                return false;
            }

            if (this.registro.tipoArticulo == "ventaneria") {
                $("#modal-tipologia-" + this.registro.id).modal("show");
                this.ListarTipologiasPorSistema(this.registro.idArticulo);
            }
        },

        SeleccionarTipoArticulo(tipo) {
            $(".btn-tipo-articulo" + this.registro.id).removeClass("active");
            $("#btn-tipo-categoria-" + tipo + "-" + this.registro.id).addClass(
                "active"
            );
            this.ListarArticulosPorTipo(tipo);
        },

        ListarArticulosPorTipo(tipo) {
            return new Promise((resolve) => {
                this.articulos = [];
                this.cargandoListaArticulos = true;

                const registro = {
                    tipoArticulo: tipo,
                    idComposicion: this.detalle.id_composicion || 0,
                };

                vue_global.ajax_peticion("ListarArticulosPorTipo", registro, [
                    (respuesta) => {
                        if (respuesta.status === "success") {
                            this.articulos = respuesta.articulos || [];
                            this.todosArticulos = respuesta.articulos || [];
                        } else {
                            console.warn(
                                "ListarArticulosPorTipo falló o devolvió otro status:",
                                respuesta
                            );
                        }
                        this.cargandoListaArticulos = false;

                        // Resolvemos siempre, independientemente de status
                        this.$nextTick(() => {
                            // re-inicializa tooltip si quieres
                            $('[data-bs-toggle="tooltip"]').tooltip();
                            this.registro.tipoArticulo = tipo;
                            resolve();
                        });
                    },
                ]);
            });
        },

        CalcularValorTotal() {
            return new Promise((resolve) => {
                const registro = {
                    idCotizacion: this.idCotizacion || 0,
                    idCotizacionItem: this.idCotizacionItem || 0,
                    tipoArticulo: this.registro.tipoArticulo || null,
                    idArticulo: this.registro.idArticulo || 0,
                    idTipologia: this.registro.idTipologia || 0,
                    cantidad: this.registro.cantidad || 0,
                    largo: this.registro.largo || 0,
                    alto: this.registro.alto || 0,
                };

                vue_global.ajax_peticion(
                    "CalcularValoresItemComposicionLine",
                    registro,
                    [
                        (respuesta) => {
                            if (respuesta.status === "success") {
                                this.registro.valorUnitario =
                                    respuesta.valor_unitario;
                                this.registro.valorTotal =
                                    respuesta.valor_total;
                                this.registro.total = Number(
                                    respuesta.total
                                ).toFixed(3);
                                this.registro.idPrecio =
                                    respuesta.id_precio || null;

                                if (
                                    this.registro.tipoArticulo == "ventaneria"
                                ) {
                                    const estadoAlerta =
                                        respuesta.fuera_rango_alto ||
                                        respuesta.fuera_rango_largo;
                                    const mensajeAlerta =
                                        "Las medidas estan por fuera del rango permitido.";

                                    this.fueraRangoAlto =
                                        respuesta.fuera_rango_alto;
                                    this.fueraRangoLargo =
                                        respuesta.fuera_rango_largo;
                                    this.ActualizarAlerta(
                                        estadoAlerta,
                                        mensajeAlerta
                                    );
                                }
                            } else {
                                this.registro.valorUnitario = 0;
                                this.registro.valorTotal = 0;
                            }

                            this.$nextTick(() => {
                                this.$emit(
                                    "sumar-total",
                                    this.registro.valorTotal
                                );
                                resolve();
                            });
                        },
                    ]
                );
            });
        },

        GuardarComposicionLine() {
            return new Promise((resolve) => {
                const registro = {
                    idComposicionLine: this.registro.id,
                    idArticulo: this.registro.idArticulo || 0,
                    tipoArticulo: this.registro.tipoArticulo || "",
                    idTipologia: this.registro.idTipologia || 0,
                    cantidad: this.registro.cantidad || 0,
                    largo: this.registro.largo || 0,
                    alto: this.registro.alto || 0,
                    idUnidadMedida: this.registro.idUnidadMedida || 0,
                    notas: this.registro.notas || "",
                    total: this.registro.total || 0,
                    valorUnitario: this.registro.valorUnitario || 0,
                    valorTotal: this.registro.valorTotal || 0,
                    aplicaSumaM2: this.registro.aplicaSumaM2 || false,
                    idPrecio: this.registro.idPrecio || null,
                };

                vue_global.ajax_peticion("GuardarComposicionLine", registro, [
                    (respuesta) => {
                        if (respuesta.status === "success") {
                            resolve();
                        }
                    },
                ]);
            });
        },

        FiltrarArticulos(dato) {
            dato = String(dato || "").toLowerCase();

            this.articulos = this.todosArticulos.filter((articulo) => {
                return String(articulo.descripcion || "")
                    .toLowerCase()
                    .includes(dato);
            });
        },

        async onRegistroChange() {
            await this.CalcularValorTotal();
            await this.GuardarComposicionLine();
            this.$emit("calcular-totales-composicion");
            this.$emit("buscar-articulo-ventaneria");
            this.$emit("buscar-articulos-vidrio");
        },

        async MostrarComposicionLine() {
            // 1) Mapea tipo
            const tipos = {
                1: "ventaneria",
                2: "accesorio",
                3: "perfil",
                4: "vidrio",
            };
            const tipo = tipos[this.detalle.tipo] || "";

            // 2) Carga la lista sólo UNA vez
            await this.ListarArticulosPorTipo(tipo);

            // 3) Marca el botón activo (sin volver a llamar a la API)
            $(".btn-tipo-articulo" + this.registro.id).removeClass("active");
            $(`#btn-tipo-categoria-${tipo}-${this.registro.id}`).addClass(
                "active"
            );
            this.registro.tipoArticulo = tipo;

            // 4) Ahora sí selecciona el artículo con seguridad
            this.SeleccionarArticulo(this.detalle.id_articulo, true);

            await this.ListarTipologiasPorSistema(this.detalle.id_articulo);
            this.SeleccionarTipologia(this.detalle.tipologia);

            // 5) Rellena resto de campos
            this.registro.alto = this.detalle.alto || 0;
            this.registro.largo = this.detalle.largo || 0;
            this.registro.cantidad = this.detalle.cantidad || 0;
            this.registro.notas = this.detalle.notas || "";
            this.registro.aplicaSumaM2 = this.detalle.suma_m2 == 1 || false; // 1: true, 0: false

            // // 6) Espera a que Vue pinte el template con esos nuevos valores
            await this.$nextTick();

            this.cargarRegistroEnCeldas();

            // // 7) Vuelve a enganchar tus inputs flotantes sobre la fila ya poblada
            this.initInputs();
        },

        ActualizarAlerta(estado, mensaje) {
            this.alerta.estado = estado;
            this.alerta.mensaje = mensaje || "";

            this.$nextTick(() => {
                $('[data-bs-toggle="tooltip"]').tooltip();
            });
        },

        EliminarComposicionLine() {
            this.$emit("eliminar-composicion-line", this.detalle.id);
        },

        GenerarSerieItemCotizacion() {
            const registro = {
                idCotizacionItem: this.idCotizacionItem,
            };

            vue_global.ajax_peticion("GenerarSerieItemCotizacion", registro, [
                (respuesta) => {
                    if (respuesta.status === "success") {
                        const serie = respuesta.serie || "sin definir";
                        this.ActualizarSerieItem(this.idCotizacionItem, serie);
                    } else {
                        console.error(
                            "Error al generar serie de item:",
                            respuesta
                        );
                    }
                },
            ]);
        },
    },

    computed: {
        areaTotalVidrioSuperaAreaVentaneria() {
            if (
                this.registro.tipoArticulo === "vidrio" &&
                this.hayVentaneriaActiva
            ) {
                const areaVidrio = this.registroArticuloVidrio.areaTotal || 0;
                const areaVentaneria =
                    this.registroArticuloVentaneria.areaTotal || 0;
                return areaVidrio > areaVentaneria;
            }
            return false;
        },
    },

    watch: {
        "registro.idArticulo": "onRegistroChange",
        "registro.idTipologia": "onRegistroChange",
        "registro.cantidad": "onRegistroChange",
        "registro.largo": "onRegistroChange",
        "registro.alto": "onRegistroChange",
        "registro.notas": "onRegistroChange",
        "registro.aplicaSumaM2": "onRegistroChange",

        // cuando el área total de vidrio supera el área de ventanería
        areaTotalVidrioSuperaAreaVentaneria(nuevo) {
            // this.ActualizarAlerta();
            if (
                this.registro.tipoArticulo === "vidrio" &&
                this.hayVentaneriaActiva
            ) {
                const areaVidrio = this.registroArticuloVidrio.areaTotal || 0;
                const areaVentaneria =
                    this.registroArticuloVentaneria.areaTotal || 0;
                const estado =
                    areaVidrio.toFixed(3) > areaVentaneria.toFixed(3);
                const mensaje = estado
                    ? "El área de vidrio supera el área de ventanería."
                    : "";

                this.ActualizarAlerta(estado, mensaje);
            } else {
                this.ActualizarAlerta(false, null);
            }
        },
    },

    props: [
        "idCotizacion",
        "idCotizacionItem",
        "detalle",
        "hayVentaneriaActiva",
        "registroArticuloVentaneria",
        "registroArticuloVidrio",
        "tipoVista",
    ],

    async mounted() {
        await this.MostrarComposicionLine();

        await this.$nextTick();

        this.initInputs();
        $('[data-bs-toggle="tooltip"]').tooltip();

        Fancybox.bind('[data-fancybox="gallery"]', {});
    },

    template: /* vue-html */ `
    <tr :class="{'bg-danger bg-opacity-10' : alerta.estado}">
        <td 
        class="py-2 text-uppercase text-truncate" 
        style="cursor: pointer; max-width: 320px !important;"
        @click="AbrirModalArticulo()"
      >
        {{ registro.descripcionArticulo }}
      </td>


      <td 
        class="py-2 text-uppercase"  
        :class="registro.tipoArticulo !== 'ventaneria' ? 'bg-light' : '' " 
        style="cursor: pointer;"
        @click="AbrirModalTipologia()"
      >
        {{registro.descripcionTipologia}}
      </td>

      <td 
        :class="'editable-' + detalle.id + ' numeric-' + detalle.id"
        class="py-2" 
        :id="'td-cantidad-' + detalle.id"
        style="cursor: pointer;"
        v-show="tipoVista != 'ver'"
      >
        {{ registro.cantidad }}
      </td>

      <td 
        class="py-2"
        style="cursor: pointer;"
        v-show="tipoVista == 'ver'"
      >
        {{ registro.cantidad }}
      </td>

      <!-- Editable largo -->
      <td
        :id="'td-largo-' + detalle.id"
        :class="[
          'py-2',
          'editable-' + detalle.id,
          'numeric-' + detalle.id,
          { 'text-danger': fueraRangoLargo },
        ]"
        style="cursor: pointer;"
        v-show="habilitarLargo && tipoVista != 'ver'"
      >
        {{ registro.largo }}
      </td>

      <!-- Lectura de largo -->
      <td
        class="py-2"
        v-show="!habilitarLargo || tipoVista == 'ver'"
        :class="{
          'text-danger': fueraRangoLargo,
          'bg-light': !habilitarLargo
        }"
      >
        {{ registro.largo }}
      </td>



      <!-- Cuando el campo es editable -->
      <td
        :id="'td-alto-' + detalle.id"
        :class="[
          'py-2',
          'editable-' + detalle.id,
          'numeric-' + detalle.id,
          { 'text-danger': fueraRangoAlto }
        ]"
        style="cursor: pointer;"
        v-show="habilitarAlto && tipoVista != 'ver'"
      >
      {{ registro.alto }}
      </td>

      <!-- Cuando el campo está en modo sólo lectura -->
      <td
        class="py-2"
        :class="{
          'text-danger': fueraRangoAlto,
          'bg-light': !habilitarAlto
        }"
        v-show="!habilitarAlto || tipoVista == 'ver'"
      >
      {{ registro.alto }}
      </td>


      <td class="py-2" >
        {{ formatear_numeros(this.registro.total) }}
      </td>

      <td class="py-2" >
        {{ registro.descripcionUnidadMedida }}
      </td>

      <td 
        class="py-2 d-flex justify-content-between align-items-center"
      >
        <span>$</span>
        <span class="text-end">
          {{ formatear_numeros(registro.valorTotal) }}
        </span>
      </td>


      <td
        :class="'editable-' + detalle.id" 
        class="py-2" 
        :id="'td-notas-' + detalle.id"
        style="cursor: pointer;"
        v-show="tipoVista != 'ver'"
      >
        {{ registro.notas }}
      </td>


      <td
        class="py-2"
        style="cursor: pointer;"
        v-show="tipoVista == 'ver'"
      >
        {{ registro.notas }}
      </td>

      <td class="d-flex justify-content-center align-items-center pb-0 pt-1">
        <div class="form-check-success">
          <input class="form-check-input" type="checkbox" 
            style="width: 1.5em; height: 1.5em"
            :id="'check-suma-m2-' + registro.id"
            :disabled="registro.idUnidadMedida != 9 || tipoVista == 'ver'"
            :checked="registro.aplicaSumaM2"
            v-model="registro.aplicaSumaM2" 
          >
        </div>
      </td>


      <td class="py-1" v-if="tipoVista != 'ver' ">
        <div class="hstack gap-3 fs-15">
          <a v-show="urlImagenSistema != ''" :href="urlImagenSistema" data-fancybox="gallery" data-caption="" class="link-primary">
            <i class="ri-settings-4-line"></i>
          </a>
          <a v-show="urlImagenSistema == ''" href="#!" class="link-primary">
            <i class="ri-settings-4-line"></i>
          </a>
          <a href="javascript:void(0);" class="link-primary" @click="EliminarComposicionLine()">
            <i class="ri-delete-bin-5-line"></i>
          </a>
          <a href="javascript:void(0);" class="link-danger" v-if="alerta.estado">
            <i class=" ri-alert-line" data-bs-toggle="tooltip" data-bs-placement="top" :title="alerta.mensaje"></i>
          </a>
        </div>
      </td>




      <div :id="'modal-articulo-' + registro.id" class="modal fade" tabindex="-1" :aria-labelledby="'modal-articulo-label-' + registro.id" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" :id="'modal-articulo-label-' + registro.id">Artículo</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> </button>
            </div>
            <div class="modal-body">

              <h6 class="fs-14">Seleccione un tipo de artículo</h6>
              <div class="mb-2">
                <button 
                  :id="'btn-tipo-categoria-ventaneria-' + registro.id"
                  type="button" 
                  class="btn btn-sm rounded-pill btn-outline-primary waves-effect waves-light mb-2 ms-1"
                  :class="'btn-tipo-articulo' + registro.id"
                  @click="SeleccionarTipoArticulo('ventaneria')"
                  v-if="!hayVentaneriaActiva || registro.tipoArticulo == 'ventaneria'"
                  >
                    Ventanería
                </button>

                <button 
                  :id="'btn-tipo-categoria-accesorio-' + registro.id"
                  type="button" 
                  class="btn btn-sm rounded-pill btn-outline-primary waves-effect waves-light mb-2 ms-1"
                  :class="'btn-tipo-articulo' + registro.id"
                  @click="SeleccionarTipoArticulo('accesorio')"
                  >
                    Accesorios
                </button>

                <button 
                  :id="'btn-tipo-categoria-perfil-' + registro.id"
                  type="button" 
                  class="btn btn-sm rounded-pill btn-outline-primary waves-effect waves-light mb-2 ms-1"
                  :class="'btn-tipo-articulo' + registro.id"
                  @click="SeleccionarTipoArticulo('perfil')"
                  >
                    Perfiles
                </button>

                <button 
                  :id="'btn-tipo-categoria-vidrio-' + registro.id"
                  type="button" 
                  class="btn btn-sm rounded-pill btn-outline-primary waves-effect waves-light mb-2 ms-1"
                  :class="'btn-tipo-articulo' + registro.id"
                  @click="SeleccionarTipoArticulo('vidrio')"
                  >
                    Vidrios / paneles
                </button>
              </div>

              <div class="d-flex flex-column justify-content-center align-items-center w-100 h-100" v-if="cargandoListaArticulos">
                <h6 class="mt-2 text-center">Cargando...</h6>
              </div>

              <div v-if="!cargandoListaArticulos">
                <h6 class="fs-14 mt-3">Seleccione un artículo</h6>
                <div class="search-box">
                  <input type="text" class="form-control search" placeholder="Buscar artículo..." @input="FiltrarArticulos($event.target.value)">
                  <i class="ri-search-line search-icon"></i>
                </div>

                <!-- Contenedor scrollable: fijo máximo 300px de alto -->
                <div 
                  class="mt-3 pt-2" 
                  style="max-height: 300px; overflow-y: auto; overflow-x: hidden;"
                >
                  <div 
                    class="d-flex pb-2 p-2 border-top hover-categoria" 
                    data-bs-toggle="tooltip" data-bs-placement="top" :title="articulo.descripcion"

                    v-for="(articulo, index) in articulos"
                    @click="SeleccionarArticulo(articulo.id_articulo)"
                    v-if="articulos.length > 0"
                  >
                    <div class="flex-grow-1" style="min-width: 0;">
                      <p class="fs-14 mb-0" style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                        <i class="mdi mdi-circle align-middle text-light me-2"></i>
                        {{ articulo.descripcion }}
                      </p>
                    </div>
                    <div class="flex-shrink-0">
                      <p class="mb-0">
                        <i class="ri ri-arrow-right-s-line fs-16"></i>
                      </p>
                    </div>
                  </div>
                </div>
              
              </div>
              <!-- Fin contenedor scrollable -->

            </div>
          </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog modal-lg -->
      </div><!-- /.modal -->


      <div :id="'modal-tipologia-' + registro.id" class="modal fade" tabindex="-1" :aria-labelledby="'modal-tipologia-label-' + registro.id" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" :id="'modal-tipologia-label-' + registro.id">Tipología</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> </button>
            </div>
            <div class="modal-body">
              <div>
                <h6 class="fs-14 mb-3">
                  Seleccione tipología de {{ registro.descripcionSistema }}
                </h6>
                <div 
                  class="d-flex pb-2 p-2 border-top hover-categoria"
                  v-for="tipologia in tipologias"
                  @click="SeleccionarTipologia(tipologia.id)"
                >
                  <div class="flex-grow-1">
                    <p class="text-truncate fs-14 mb-0"><i class="mdi mdi-circle align-middle text-light me-2"></i>{{ tipologia.descripcion }}</p>
                  </div>
                  <div class="flex-shrink-0">
                    <p class="mb-0">
                      <i class="ri ri-arrow-right-s-line fs-16"></i>
                    </p>
                  </div>
                </div>
              </div>

            </div>
          </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog modal-lg -->
      </div><!-- /.modal -->

      
    </tr>

  `,
});
