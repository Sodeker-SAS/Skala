Vue.component("comp-modal-personal", {
    data: function () {
        return {
            registroPersonal: {
                id: "",
                identificacion: "",
                nombre: "",
                fecha_ingreso: "",
                fecha_retiro: "",
                id_municipio: "",
                id_cargo: "",
                id_empresa: "",
                estado: "1",
            },
            btnMostrar: "",
            tiposPersona: [],
            municipios: [],
            cargos: [],
            empresas: [],
            novedadesLines: [],
        };
    },
    methods: {
        Nuevo() {
            this.btnMostrar = "nuevo";
            $("#modal_personal").modal("show");
            this.VaciarCampos();
        },

        normalizarFechaYmd(val) {
            if (val == null || val === "") {
                return "";
            }
            const s = String(val).trim();
            return s.length >= 10 ? s.slice(0, 10) : s;
        },

        destruirFlatpickrFechasPersonal() {
            const elIn = document.getElementById("sel_fecha_ingreso_personal");
            const elOut = document.getElementById("sel_fecha_retiro_personal");
            if (elIn && elIn._flatpickr) {
                elIn._flatpickr.destroy();
            }
            if (elOut && elOut._flatpickr) {
                elOut._flatpickr.destroy();
            }
        },

        /** Flatpickr con altInput deja .flatpickr-wrapper en inline-block y el campo no llena la columna. */
        aplicarAnchoCompletoFlatpickr(fp) {
            if (!fp) {
                return;
            }
            const wrap = fp.element.closest(".flatpickr-wrapper");
            if (wrap) {
                wrap.style.width = "100%";
                wrap.style.maxWidth = "100%";
                wrap.style.display = "block";
                wrap.style.cursor = "pointer";
                wrap.classList.add("cursor-pointer");
            }
            if (fp.altInput) {
                fp.altInput.classList.add(
                    "form-control",
                    "w-100",
                    "cursor-pointer"
                );
                fp.altInput.style.cursor = "pointer";
            }
            fp.element.classList.add("w-100", "cursor-pointer");
            fp.element.style.cursor = "pointer";
        },

        uidNovedad() {
            return (
                "nv_" +
                Date.now() +
                "_" +
                Math.random().toString(36).slice(2, 10)
            );
        },

        filaNovedadVacia() {
            return {
                id: null,
                uid: this.uidNovedad(),
                fecha_inicio: "",
                fecha_fin: "",
                tipo: "",
                observaciones: "",
            };
        },

        destruirFlatpickrNovedades() {
            document
                .querySelectorAll('[id^="novedad_fp_ini_"], [id^="novedad_fp_fin_"]')
                .forEach((el) => {
                    if (el._flatpickr) {
                        el._flatpickr.destroy();
                    }
                });
        },

        initFlatpickrNovedades() {
            this.destruirFlatpickrNovedades();
            this.$nextTick(() => {
                if (!this.novedadesLines.length) {
                    return;
                }
                const soloLectura = this.btnMostrar === "ver";
                const base = vue_global.configurarFlatpickr();
                const opts = Object.assign({}, base, {
                    static: true,
                    clickOpens: !soloLectura,
                    allowInput: false,
                });
                this.novedadesLines.forEach((item) => {
                    const elIni = document.getElementById(
                        "novedad_fp_ini_" + item.uid
                    );
                    const elFin = document.getElementById(
                        "novedad_fp_fin_" + item.uid
                    );
                    if (!elIni || !elFin) {
                        return;
                    }
                    flatpickr(
                        elIni,
                        Object.assign({}, opts, {
                            onChange: (selectedDates, dateStr) => {
                                item.fecha_inicio = dateStr || "";
                            },
                        })
                    );
                    flatpickr(
                        elFin,
                        Object.assign({}, opts, {
                            onChange: (selectedDates, dateStr) => {
                                item.fecha_fin = dateStr || "";
                            },
                        })
                    );
                    const fpI = elIni._flatpickr;
                    const fpF = elFin._flatpickr;
                    if (item.fecha_inicio) {
                        fpI.setDate(item.fecha_inicio, false);
                    } else {
                        fpI.clear();
                    }
                    if (item.fecha_fin) {
                        fpF.setDate(item.fecha_fin, false);
                    } else {
                        fpF.clear();
                    }
                    this.aplicarAnchoCompletoFlatpickr(fpI);
                    this.aplicarAnchoCompletoFlatpickr(fpF);
                });
                if (
                    typeof $ !== "undefined" &&
                    $('[data-bs-toggle="tooltip"]').tooltip
                ) {
                    $('[data-bs-toggle="tooltip"]').tooltip("dispose");
                    $('[data-bs-toggle="tooltip"]').tooltip();
                }
            });
        },

        AgregarNovedad() {
            this.novedadesLines.push(this.filaNovedadVacia());
            this.$nextTick(() => {
                this.initFlatpickrNovedades();
            });
        },

        EliminarNovedad(index) {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¡Alerta!",
                    text: "¿Está seguro de eliminar esta novedad?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, eliminar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        this.novedadesLines.splice(index, 1);
                        if (
                            this.novedadesLines.length === 0 &&
                            this.btnMostrar !== "ver"
                        ) {
                            this.novedadesLines.push(this.filaNovedadVacia());
                        }
                        this.$nextTick(() => {
                            this.initFlatpickrNovedades();
                        });
                    }
                });
        },

        /** Devuelve timestamp local medianoche para YYYY-MM-DD, o null si no es válida. */
        parseFechaNovedadYmd(val) {
            const s =
                val != null ? String(val).trim().slice(0, 10) : "";
            const m = s.match(/^(\d{4})-(\d{2})-(\d{2})$/);
            if (!m) {
                return null;
            }
            const y = Number(m[1]);
            const mo = Number(m[2]) - 1;
            const d = Number(m[3]);
            const t = new Date(y, mo, d).getTime();
            return Number.isNaN(t) ? null : t;
        },

        /** Rangos inclusivos [ini, fin] se solapan si comparten al menos un día. */
        rangosNovedadesSeSolapan(msIniA, msFinA, msIniB, msFinB) {
            return msIniA <= msFinB && msIniB <= msFinA;
        },

        novedadesParaGuardar() {
            return this.novedadesLines
                .filter((r) => {
                    const fi =
                        r.fecha_inicio != null
                            ? String(r.fecha_inicio).trim()
                            : "";
                    const ff =
                        r.fecha_fin != null
                            ? String(r.fecha_fin).trim()
                            : "";
                    const tp =
                        r.tipo != null ? String(r.tipo).trim() : "";
                    return fi !== "" && ff !== "" && tp !== "";
                })
                .map((r) => ({
                    fecha_inicio: String(r.fecha_inicio).trim(),
                    fecha_fin: String(r.fecha_fin).trim(),
                    tipo: String(r.tipo).trim(),
                    observaciones:
                        r.observaciones != null &&
                        String(r.observaciones).trim() !== ""
                            ? String(r.observaciones).trim()
                            : null,
                }));
        },

        validarNovedades() {
            for (let i = 0; i < this.novedadesLines.length; i++) {
                const r = this.novedadesLines[i];
                const fi =
                    r.fecha_inicio != null
                        ? String(r.fecha_inicio).trim()
                        : "";
                const ff =
                    r.fecha_fin != null ? String(r.fecha_fin).trim() : "";
                const tp =
                    r.tipo != null ? String(r.tipo).trim() : "";
                const obs =
                    r.observaciones != null
                        ? String(r.observaciones).trim()
                        : "";
                const algunoLleno =
                    fi !== "" || ff !== "" || tp !== "" || obs !== "";
                if (!algunoLleno) {
                    continue;
                }
                if (fi !== "" && ff !== "") {
                    const msIniPar = this.parseFechaNovedadYmd(fi);
                    const msFinPar = this.parseFechaNovedadYmd(ff);
                    if (msIniPar === null || msFinPar === null) {
                        Swal.fire({
                            icon: "warning",
                            title: "¡Alerta!",
                            text:
                                "En novedades (fila " +
                                (i + 1) +
                                "): las fechas no tienen un formato válido (AAAA-MM-DD).",
                        });
                        return false;
                    }
                    if (msIniPar > msFinPar) {
                        Swal.fire({
                            icon: "warning",
                            title: "¡Alerta!",
                            text:
                                "En novedades (fila " +
                                (i + 1) +
                                "): la fecha de inicio no puede ser posterior a la fecha de fin.",
                        });
                        return false;
                    }
                }
                if (fi === "" || ff === "" || tp === "") {
                    Swal.fire({
                        icon: "warning",
                        title: "¡Alerta!",
                        text: "Fila " + (i + 1) + ": complete los campos requeridos de la novedad."
                    });
                    return false;
                }
            }
            const rangosCompletos = [];
            for (let i = 0; i < this.novedadesLines.length; i++) {
                const r = this.novedadesLines[i];
                const fi =
                    r.fecha_inicio != null
                        ? String(r.fecha_inicio).trim()
                        : "";
                const ff =
                    r.fecha_fin != null ? String(r.fecha_fin).trim() : "";
                const tp =
                    r.tipo != null ? String(r.tipo).trim() : "";
                if (fi === "" || ff === "" || tp === "") {
                    continue;
                }
                const msIni = this.parseFechaNovedadYmd(fi);
                const msFin = this.parseFechaNovedadYmd(ff);
                if (msIni === null || msFin === null) {
                    Swal.fire({
                        icon: "warning",
                        title: "¡Alerta!",
                        text:
                            "En novedades (fila " +
                            (i + 1) +
                            "): las fechas no tienen un formato válido (AAAA-MM-DD).",
                    });
                    return false;
                }
                rangosCompletos.push({
                    fila: i + 1,
                    msIni,
                    msFin,
                    fi,
                    ff,
                });
            }
            for (let a = 0; a < rangosCompletos.length; a++) {
                for (let b = a + 1; b < rangosCompletos.length; b++) {
                    const ra = rangosCompletos[a];
                    const rb = rangosCompletos[b];
                    if (
                        this.rangosNovedadesSeSolapan(
                            ra.msIni,
                            ra.msFin,
                            rb.msIni,
                            rb.msFin
                        )
                    ) {
                        const mismoRango =
                            ra.msIni === rb.msIni && ra.msFin === rb.msFin;
                        Swal.fire({
                            icon: "warning",
                            title: "¡Alerta!",
                            text: mismoRango
                                ? "Hay dos novedades con el mismo rango de fechas (del " +
                                  ra.fi +
                                  " al " +
                                  ra.ff +
                                  "). Debe usar rangos distintos o unir la información en una sola novedad."
                                : "Las novedades de las filas " +
                                  ra.fila +
                                  " (" +
                                  ra.fi +
                                  " al " +
                                  ra.ff +
                                  ") y " +
                                  rb.fila +
                                  " (" +
                                  rb.fi +
                                  " al " +
                                  rb.ff +
                                  ") se solapan en el calendario. No puede haber dos novedades con días en común; por ejemplo, si una termina el " +
                                  ra.ff +
                                  ", la siguiente puede iniciar el día siguiente.",
                        });
                        return false;
                    }
                }
            }
            return true;
        },

        initFlatpickrFechasPersonal() {
            this.$nextTick(() => {
                const elIn = document.getElementById("sel_fecha_ingreso_personal");
                const elOut = document.getElementById("sel_fecha_retiro_personal");
                if (!elIn || !elOut) {
                    return;
                }
                this.destruirFlatpickrFechasPersonal();
                const soloLectura = this.btnMostrar === "ver";
                const base = vue_global.configurarFlatpickr();
                const opts = Object.assign({}, base, {
                    static: true,
                    clickOpens: !soloLectura,
                    allowInput: false,
                });
                flatpickr(elIn, Object.assign({}, opts, {
                    onChange: (selectedDates, dateStr) => {
                        this.registroPersonal.fecha_ingreso = dateStr || "";
                    },
                }));
                flatpickr(elOut, Object.assign({}, opts, {
                    onChange: (selectedDates, dateStr) => {
                        this.registroPersonal.fecha_retiro = dateStr || "";
                    },
                }));
                const fpIn = elIn._flatpickr;
                const fpOut = elOut._flatpickr;
                if (this.registroPersonal.fecha_ingreso) {
                    fpIn.setDate(this.registroPersonal.fecha_ingreso, false);
                } else {
                    fpIn.clear();
                }
                if (this.registroPersonal.fecha_retiro) {
                    fpOut.setDate(this.registroPersonal.fecha_retiro, false);
                } else {
                    fpOut.clear();
                }
                this.aplicarAnchoCompletoFlatpickr(fpIn);
                this.aplicarAnchoCompletoFlatpickr(fpOut);
            });
        },

        VaciarCampos() {
            this.registroPersonal.identificacion = "";
            this.registroPersonal.nombre = "";
            this.registroPersonal.id = "";
            this.registroPersonal.fecha_ingreso = "";
            this.registroPersonal.fecha_retiro = "";
            this.registroPersonal.id_municipio = "";
            this.registroPersonal.id_cargo = "";
            this.registroPersonal.id_empresa = "";
            this.registroPersonal.estado = "1";
            $("#sel_tipo").val("0").trigger("change");
            $("#sel_municipio").val(null).trigger("change");
            $("#sel_cargo").val(null).trigger("change");
            $("#sel_empresa").val(null).trigger("change");
            $("#sel_estado").val("1").trigger("change");
            this.destruirFlatpickrNovedades();
            if (this.btnMostrar === "nuevo") {
                this.novedadesLines = [this.filaNovedadVacia()];
            } else {
                this.novedadesLines = [];
            }
            this.initFlatpickrFechasPersonal();
            this.$nextTick(() => {
                this.initFlatpickrNovedades();
            });
        },
        NuevoCargoPersonal() {
            if (this.btnMostrar === "ver") {
                return;
            }
            $("#modal_personal").one("hidden.bs.modal", () => {
                const ref = this.$root.$refs.compModalCargo;
                if (ref) {
                    ref.AbrirDesdePersonal();
                }
            });
            $("#modal_personal").modal("hide");
        },
        NuevoEmpresaPersonal() {
            if (this.btnMostrar === "ver") {
                return;
            }
            $("#modal_personal").one("hidden.bs.modal", () => {
                const ref = this.$root.$refs.compModalEmpresa;
                if (ref) {
                    ref.AbrirDesdePersonal();
                }
            });
            $("#modal_personal").modal("hide");
        },
        recargarCargosYSeleccionar(idCargo, callback) {
            vue_global.ajax_peticion("ObtenerDatosInicialesPersonal", null, [
                (respuesta) => {
                    this.municipios = respuesta.municipios || [];
                    this.cargos = respuesta.cargos || [];
                    this.empresas = respuesta.empresas || [];
                    const idStr =
                        idCargo != null && idCargo !== ""
                            ? String(idCargo)
                            : "";
                    this.registroPersonal.id_cargo = idStr;
                    this.$nextTick(() => {
                        $("#sel_cargo").val(idStr).trigger("change");
                        if (typeof callback === "function") {
                            callback();
                        }
                    });
                },
            ]);
        },
        recargarEmpresasYSeleccionar(idEmpresa, callback) {
            vue_global.ajax_peticion("ObtenerDatosInicialesPersonal", null, [
                (respuesta) => {
                    this.municipios = respuesta.municipios || [];
                    this.cargos = respuesta.cargos || [];
                    this.empresas = respuesta.empresas || [];
                    const idStr =
                        idEmpresa != null && idEmpresa !== ""
                            ? String(idEmpresa)
                            : "";
                    this.registroPersonal.id_empresa = idStr;
                    this.$nextTick(() => {
                        $("#sel_empresa").val(idStr).trigger("change");
                        if (typeof callback === "function") {
                            callback();
                        }
                    });
                },
            ]);
        },
        InitFormulario() {
            let self = this;

            $("#sel_tipo").off("change");
            $("#sel_municipio").off("change");
            $("#sel_cargo").off("change");
            $("#sel_empresa").off("change");
            $("#sel_estado").off("change");

            $(".select2").select2({
                dropdownParent: $("#modal_personal"),
            });

            $("#sel_tipo").on("change", function () {
                self.registroPersonal.tipo = $(this).val();
            });

            $("#sel_municipio").on("change", function () {
                self.registroPersonal.id_municipio = $(this).val() || "";
            });

            $("#sel_cargo").on("change", function () {
                self.registroPersonal.id_cargo = $(this).val() || "";
            });

            $("#sel_empresa").on("change", function () {
                self.registroPersonal.id_empresa = $(this).val() || "";
            });

            $("#sel_estado").on("change", function () {
                self.registroPersonal.estado = $(this).val() || "1";
            });
            self.initFlatpickrFechasPersonal();
        },
        ObtenerDatosInicialesPersonal() {
            vue_global.ajax_peticion("ObtenerDatosInicialesPersonal", null, [
                (respuesta) => {
                    this.municipios = respuesta.municipios || [];
                    this.cargos = respuesta.cargos || [];
                    this.empresas = respuesta.empresas || [];
                },
            ]);
        },

        GuardarPersonal() {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea guardar este registro?",
                    text: "El registro se guardará",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, guardar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let tipo = $("#sel_tipo").val();
                        if (this.registroPersonal.nombre == "" || this.registroPersonal.nombre == null) {
                            Swal.fire({
                                icon: "warning",
                                title: "¡Alerta!",
                                text: "Por favor, Ingrese Nombre",
                            });
                            return false;
                        }
                        if (this.registroPersonal.identificacion == "" || this.registroPersonal.identificacion == null) {
                            Swal.fire({
                                icon: "warning",
                                title: "¡Alerta!",
                                text: "Por favor, Ingrese Identificación",
                            });
                            return false;
                        }
                        if (this.registroPersonal.tipo == "" || this.registroPersonal.tipo == null) {
                            Swal.fire({
                                icon: "warning",
                                title: "¡Alerta!",
                                text: "Por favor, Seleccione un tipo",
                            });
                            return false;
                        }
                        if (this.registroPersonal.id_cargo == "" || this.registroPersonal.id_cargo == null) {
                            Swal.fire({
                                icon: "warning",
                                title: "¡Alerta!",
                                text: "Por favor, Seleccione un cargo",
                            });
                            return false;
                        }
                        if (this.registroPersonal.id_empresa == "" || this.registroPersonal.id_empresa == null) {
                            Swal.fire({
                                icon: "warning",
                                title: "¡Alerta!",
                                text: "Por favor, seleccione una empresa",
                            });
                            return false;
                        }
                        if (this.registroPersonal.id_municipio == "" || this.registroPersonal.id_municipio == null || this.registroPersonal.id_municipio == 0) {
                            Swal.fire({
                                icon: "warning",
                                title: "¡Alerta!",
                                text: "Por favor, Seleccione una ciudad",
                            });
                            return false;
                        }
                        if (this.registroPersonal.fecha_ingreso == "" || this.registroPersonal.fecha_ingreso == null) {
                            Swal.fire({
                                icon: "warning",
                                title: "¡Alerta!",
                                text: "Por favor, seleccione la fecha de ingreso",
                            });
                            return false;
                        }
                        if (!this.validarNovedades()) {
                            return false;
                        }

                        let registro = {
                            nombre: this.registroPersonal.nombre,
                            identificacion:
                                this.registroPersonal.identificacion,
                            tipo: tipo,
                            fecha_ingreso: this.registroPersonal.fecha_ingreso,
                            fecha_retiro: this.registroPersonal.fecha_retiro || null,
                            id_municipio:
                                this.registroPersonal.id_municipio || null,
                            id_cargo: this.registroPersonal.id_cargo || null,
                            id_empresa: this.registroPersonal.id_empresa || null,
                            estado: this.registroPersonal.estado,
                            novedades: this.novedadesParaGuardar(),
                        };
                        vue_global.ajax_peticion("GuardarPersonal", registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.tipo,
                                    title: respuesta.titulo,
                                    text: respuesta.mensaje,
                                    ...(respuesta.tipo != "warning"
                                        ? { timer: 1000 }
                                        : {}),
                                });
                                if (respuesta.tipo == "success") {
                                    $("#modal_personal").modal("hide"); //Cerrar modal
                                    this.VaciarCampos();
                                    switch (this.modulo) {
                                        case "Personal":
                                            vue_personal.ListarPersonal();
                                            break;
                                        case "menuIngresoPersonal":
                                            vue_menu_ingreso_personal.ListarPersonal(
                                                respuesta.id_personal
                                            );
                                            break;
                                        default:
                                            break;
                                    }
                                }
                            },
                        ]);
                    }
                });
        },

        MostrarPersonal(id, tipo) {
            this.registroPersonal.id = id;
            let registro = {
                id: id,
            };
            this.btnMostrar = tipo;
            vue_global.ajax_peticion("MostrarPersonal", registro, [
                (respuesta) => {
                    this.registroPersonal.nombre = respuesta.personal.nombre;
                    this.registroPersonal.identificacion =
                        respuesta.personal.identificacion;
                    this.registroPersonal.id_municipio =
                        respuesta.personal.id_municipio || "";
                    this.registroPersonal.id_cargo =
                        respuesta.personal.id_cargo || "";
                    this.registroPersonal.id_empresa =
                        respuesta.personal.id_empresa != null &&
                        respuesta.personal.id_empresa !== ""
                            ? String(respuesta.personal.id_empresa)
                            : "";
                    this.registroPersonal.estado =
                        respuesta.personal.estado == 0 ? "0" : "1";
                    this.registroPersonal.fecha_ingreso = this.normalizarFechaYmd(
                        respuesta.personal.fecha_ingreso
                    );
                    this.registroPersonal.fecha_retiro = this.normalizarFechaYmd(
                        respuesta.personal.fecha_retiro
                    );
                    $("#sel_tipo")
                        .val(respuesta.personal.tipo)
                        .trigger("change");
                    $("#sel_municipio")
                        .val(respuesta.personal.id_municipio)
                        .trigger("change");
                    $("#sel_cargo")
                        .val(respuesta.personal.id_cargo)
                        .trigger("change");
                    $("#sel_empresa")
                        .val(
                            respuesta.personal.id_empresa != null
                                ? String(respuesta.personal.id_empresa)
                                : null
                        )
                        .trigger("change");
                    $("#sel_estado")
                        .val(this.registroPersonal.estado)
                        .trigger("change");
                    this.novedadesLines = (
                        respuesta.novedades || []
                    ).map((n) => ({
                        id: n.id,
                        uid: "nv_" + n.id,
                        fecha_inicio: this.normalizarFechaYmd(n.fecha_inicio),
                        fecha_fin: this.normalizarFechaYmd(n.fecha_fin),
                        tipo: n.tipo != null ? String(n.tipo) : "",
                        observaciones: n.observaciones || "",
                    }));
                    if (
                        this.novedadesLines.length === 0 &&
                        this.btnMostrar !== "ver"
                    ) {
                        this.novedadesLines.push(this.filaNovedadVacia());
                    }
                    $("#modal_personal").modal("show"); //Abre modal
                    this.initFlatpickrFechasPersonal();
                    this.$nextTick(() => {
                        this.initFlatpickrNovedades();
                    });
                },
            ]);
        },

        ActualizarPersonal() {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea actualizar este registro?",
                    text: "El registro se actualizará",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, actualizar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let tipo = $("#sel_tipo").val();
                        if (this.registroPersonal.nombre == "" || this.registroPersonal.nombre == null) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor, Ingrese Nombre",
                            });
                            return false;
                        }
                        if (this.registroPersonal.identificacion == "" || this.registroPersonal.identificacion == null) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor, Ingrese Identificación",
                            });
                            return false;
                        }
                        if (this.registroPersonal.tipo == "" || this.registroPersonal.tipo == null) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor, Seleccione un tipo",
                            });
                            return false;
                        }
                        if (this.registroPersonal.id_cargo == "" || this.registroPersonal.id_cargo == null) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor, Seleccione un cargo",
                            });
                            return false;
                        }
                        if (this.registroPersonal.id_empresa == "" || this.registroPersonal.id_empresa == null) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor, seleccione una empresa",
                            });
                            return false;
                        }
                        if (this.registroPersonal.id_municipio == "" || this.registroPersonal.id_municipio == null || this.registroPersonal.id_municipio == 0) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor, Seleccione una ciudad",
                            });
                            return false;
                        }
                        if (this.registroPersonal.fecha_ingreso == "" || this.registroPersonal.fecha_ingreso == null) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor, seleccione la fecha de ingreso",
                            });
                            return false;
                        }
                        if (!this.validarNovedades()) {
                            return false;
                        }
                        let registro = {
                            id: this.registroPersonal.id,
                            nombre: this.registroPersonal.nombre,
                            identificacion:
                                this.registroPersonal.identificacion,
                            tipo: tipo,
                            fecha_ingreso: this.registroPersonal.fecha_ingreso,
                            fecha_retiro: this.registroPersonal.fecha_retiro || null,
                            id_municipio:
                                this.registroPersonal.id_municipio || null,
                            id_cargo: this.registroPersonal.id_cargo || null,
                            id_empresa: this.registroPersonal.id_empresa || null,
                            estado: this.registroPersonal.estado || null,
                            novedades: this.novedadesParaGuardar(),
                        };
                        vue_global.ajax_peticion(
                            "ActualizarPersonal",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.tipo,
                                        title: respuesta.titulo,
                                        text: respuesta.mensaje,
                                        ...(respuesta.tipo != "warning"
                                            ? { timer: 1500 }
                                            : {}),
                                    });
                                    if (respuesta.tipo == "success") {
                                        $("#modal_personal").modal("hide"); //Cerrar modal
                                        this.VaciarCampos();
                                        switch (this.modulo) {
                                            case "Personal":
                                                vue_personal.ListarPersonal();
                                                break;
                                            default:
                                                break;
                                        }
                                    }
                                },
                            ]
                        );
                    }
                });
        },

        EliminarPersonal(id) {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea guardar este registro?",
                    text: "El registro se eliminará permanentemente",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, eliminar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id: id,
                        };
                        vue_global.ajax_peticion("EliminarPersonal", registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.tipo,
                                    title: respuesta.titulo,
                                    text: respuesta.mensaje,
                                });
                                if (respuesta.tipo == "success") {
                                    switch (this.modulo) {
                                        case "Personal":
                                            vue_personal.ListarPersonal();
                                            break;
                                        default:
                                            break;
                                    }
                                }
                            },
                        ]);
                    }
                });
        },
        initSelect2() {
            $(".select2").select2({
                dropdownParent: $("#modal_personal"),
            });
        },
    },
    props: ["modulo"], //Todo lo que se envia desde el index
    mounted() {
        this.ObtenerDatosInicialesPersonal();
        this.$nextTick(() => {
            this.InitFormulario();
        });
    },
    template: /* vue-html */ `
    <!---->
        <div class="modal fade" id="modal_personal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static">
            <div :class="['modal-dialog', this.modulo == 'menuIngresoPersonal' ? 'modal-fullscreen' : 'modal-xl']">
                <div class="modal-content">
                    <div class="modal-header pb-3 bg-light">
                        <h5 id="exampleModalLabel" class="modal-title">Personal</h5>
                        <button type="button"  class="btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-6 col-12 mb-3">
                                <label class="label-control">Identificación</label>
                                <input class="form-control" type="number" placeholder="Ingrese Identificación" v-model="registroPersonal.identificacion" :disabled="btnMostrar == 'ver'">
                            </div>
                            <div class="col-lg-6 col-12 mb-3">
                                <label class="label-control">Nombre</label>
                                <input class="form-control " placeholder="Ingrese Nombre" v-model="registroPersonal.nombre" :disabled="btnMostrar == 'ver'">
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-lg-6 col-12 mb-3">
                                <label class="label-control">Tipo</label>
                                <select class="form-select select2" id="sel_tipo" :disabled="btnMostrar == 'ver'">
                                    <option value="0">Empleado</option>
                                    <option value="1">Contratista</option>
                                    <option value="2">Empleado Temporal</option>
                                </select>
                            </div>
                             <div class="col-lg-6 col-12 mb-3">
                                <span v-if="btnMostrar != 'ver'" class="float-end text-decoration-underline">
                                    <button type="button" class="btn btn-sm btn-ghost-success waves-effect waves-light fs-13" @click="NuevoCargoPersonal()"><i class="fas fa-plus"></i> Nuevo</button>
                                </span>
                                <label class="label-control">Cargo</label>
                                <select class="form-select select2" id="sel_cargo" :disabled="btnMostrar == 'ver'">
                                    <option value="">Seleccione...</option>
                                    <option v-for="item in cargos" :key="'cargo_' + item.id" :value="item.id" v-text="item.descripcion"></option>
                                </select>
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-lg-6 col-12 mb-3">
                                <label class="label-control">Fecha Ingreso</label>
                                <div class="w-100">
                                    <input type="text" id="sel_fecha_ingreso_personal" class="form-control w-100 cursor-pointer" style="cursor: pointer;" placeholder="Fecha Ingreso" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-lg-6 col-12 mb-3">
                                <label class="label-control">Fecha Retiro</label>
                                <div class="w-100">
                                    <input type="text" id="sel_fecha_retiro_personal" class="form-control w-100 cursor-pointer" style="cursor: pointer;" placeholder="Fecha Retiro" autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-lg-6 col-12 mb-3">
                                <label class="label-control">Ciudad</label>
                                <select class="form-select select2" id="sel_municipio" :disabled="btnMostrar == 'ver'">
                                    <option value="">Seleccione...</option>
                                    <option v-for="item in municipios" :key="'municipio_' + item.id_municipio" :value="item.id_municipio" v-text="item.municipio + ' - ' + item.departamento"></option>
                                </select>
                            </div>
                            <div class="col-lg-6 col-12 mb-3">
                                <label class="label-control">Estado</label>
                                <select class="form-select select2" id="sel_estado" :disabled="btnMostrar == 'ver'">
                                    <option value="1">Activo</option>
                                    <option value="0">Inactivo</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <span v-if="btnMostrar != 'ver'" class="float-end text-decoration-underline">
                                    <button type="button" class="btn btn-sm btn-ghost-success waves-effect waves-light fs-13" @click="NuevoEmpresaPersonal()"><i class="fas fa-plus"></i> Nuevo</button>
                                </span>
                                <label class="label-control">Empresa</label>
                                <select class="form-select select2" id="sel_empresa" :disabled="btnMostrar == 'ver'">
                                    <option value="">Seleccione...</option>
                                    <option v-for="item in empresas" :key="'empresa_' + item.id" :value="item.id" v-text="item.descripcion"></option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="label-control mb-0">Novedades</label>
                                    <button type="button" class="btn btn-sm btn-soft-primary d-flex align-items-center" @click="AgregarNovedad()" data-bs-toggle="tooltip" data-bs-placement="top" title="Agregar novedad" v-if="btnMostrar != 'ver'">
                                        <i class="ri-add-line me-1"></i>Agregar
                                    </button>
                                </div>
                                <table class="table table-hover table-sm nowrap mb-0 table-striped" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    <thead class="text-muted bg-light">
                                        <tr>
                                            <th scope="col">Fecha inicio</th>
                                            <th scope="col">Fecha fin</th>
                                            <th scope="col">Tipo</th>
                                            <th scope="col">Observaciones</th>
                                            <th scope="col" class="text-center" v-show="btnMostrar != 'ver'">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(item, index) in novedadesLines" :key="item.uid">
                                            <td>
                                                <div class="w-100">
                                                    <input type="text" :id="'novedad_fp_ini_' + item.uid" class="form-control w-100 cursor-pointer" style="cursor: pointer;" placeholder="Inicio" autocomplete="off">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="w-100">
                                                    <input type="text" :id="'novedad_fp_fin_' + item.uid" class="form-control w-100 cursor-pointer" style="cursor: pointer;" placeholder="Fin" autocomplete="off">
                                                </div>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control" v-model="item.tipo" placeholder="Tipo" :disabled="btnMostrar == 'ver'">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control" v-model="item.observaciones" placeholder="Observaciones" :disabled="btnMostrar == 'ver'">
                                            </td>
                                            <td class="text-center align-middle" v-show="btnMostrar != 'ver'">
                                                <button type="button" class="btn btn-soft-danger btn-sm" @click="EliminarNovedad(index)" data-bs-toggle="tooltip" data-bs-placement="top" title="Eliminar">
                                                    <i class="ri-delete-bin-5-line"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                    <button type="button" v-if="btnMostrar != 'ver' && btnMostrar != 'editar'" :class="['btn btn-success', this.modulo == 'menuIngresoPersonal' ? '' : 'btn-sm']" @click="GuardarPersonal()">Guardar</button>
                    <button type="button" v-if="btnMostrar == 'editar'" :class="['btn btn-success', this.modulo == 'menuIngresoPersonal' ? '' : 'btn-sm']" @click="ActualizarPersonal()">Actualizar</button>
                    <button type="button" :class="['btn btn-secondary', this.modulo == 'menuIngresoPersonal' ? '' : 'btn-sm']"  data-bs-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>
    `,
});
