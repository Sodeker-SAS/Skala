var vue_precios_tipologias = new Vue({
    el: "#app",
    data: {
        precios_tipologias: [],
        precios_tipologiasold: [],
        registro: {
            id_tipologia: "",
            id_sistema: "",
            minimo_alto: "",
            maximo_alto: "",
            minimo_largo: "",
            maximo_largo: "",
        },
    },
    methods: {
        AbrirModalImportar() {
            $("#modal-importar").modal("show");
        },
        ListarPreciosTipologias() {
            this.precios_tipologias = [];
            this.precios_tipologiasold = [];
            if ($.fn.dataTable.isDataTable("#tabla-precios-tipologias")) {
                var table = $("#tabla-precios-tipologias").DataTable();
                table.destroy();
            }
            vue_global.ajax_peticion("ListarPreciosTipologias", null, [
                (respuesta) => {
                    this.precios_tipologias = respuesta.precios_tipologias;
                    this.precios_tipologiasold = respuesta.precios_tipologias;
                    this.InicializarTabla("tabla-precios-tipologias");
                },
            ]);
        },
        InicializarTabla(id_tabla) {
            vue_global.ajax_datatable_peticion(id_tabla);
        },
        ImportarPreciosTipologias() {
            const { minimo_largo, maximo_largo, minimo_alto, maximo_alto } =
                this.registro;
            const id_tipologia = $("#sel_tipologia").val();
            const id_sistema = $("#sel_sistema").val();
            const archivo = $("#file_archivo_precios_tipologias").val();

            const esVacio = (valor) =>
                valor == "" || valor == null || valor == undefined;

            const mostrarAlerta = (mensaje) => {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: mensaje,
                });
            };

            if (esVacio(id_tipologia) || id_tipologia == 0)
                return mostrarAlerta("Seleccione una tipología.");
            if (esVacio(id_sistema) || id_sistema == 0)
                return mostrarAlerta("Seleccione un sistema.");

            const camposNumericos = [
                { nombre: "mínimo largo", valor: minimo_largo },
                { nombre: "máximo largo", valor: maximo_largo },
                { nombre: "mínimo alto", valor: minimo_alto },
                { nombre: "máximo alto", valor: maximo_alto },
            ];

            for (let campo of camposNumericos) {
                if (esVacio(campo.valor))
                    return mostrarAlerta(`Ingrese el ${campo.nombre}.`);
                if (campo.valor < 0)
                    return mostrarAlerta(
                        `El ${campo.nombre} no puede ser menor a 0.`
                    );
            }

            if (minimo_largo > maximo_largo)
                return mostrarAlerta(
                    "El mínimo largo no puede ser mayor al máximo largo."
                );
            if (minimo_alto > maximo_alto)
                return mostrarAlerta(
                    "El mínimo alto no puede ser mayor al máximo alto."
                );

            if (minimo_largo == maximo_largo)
                return mostrarAlerta(
                    "El mínimo largo no puede ser igual al máximo largo."
                );
            if (minimo_alto == maximo_alto)
                return mostrarAlerta(
                    "El mínimo alto no puede ser igual al máximo alto."
                );

            if (esVacio(archivo))
                return mostrarAlerta("Seleccione un archivo para importar.");

            this.registro.id_tipologia = id_tipologia;
            this.registro.id_sistema = id_sistema;

            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "Alerta",
                    text: "¿Está seguro que desea guardar este registro?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, guardar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        const registro = {
                            id_tipologia,
                            id_sistema,
                            minimo_alto,
                            maximo_alto,
                            minimo_largo,
                            maximo_largo,
                        };

                        vue_global.ajax_archivo_peticion(
                            "ImportarPreciosTipologias",
                            "file_archivo_precios_tipologias",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                    });
                                    if (respuesta.Tipo == "success") {
                                        $("#modal-importar").modal("hide");
                                        this.ListarPreciosTipologias();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
    },
    mounted() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
        this.ListarPreciosTipologias();
        $(".select2").select2({
            dropdownParent: $("#modal-importar"),
        });
    },
});
