$(document).on("change", '[id^="sel_cortador"]', function () {
    let selectId = this.id;
    let ids_cortador = $(this).val();
    let id_orden = selectId.replace("sel_cortador", "");
    vue_control_corte.ObtenerDatosXCortador(id_orden, ids_cortador);
});
