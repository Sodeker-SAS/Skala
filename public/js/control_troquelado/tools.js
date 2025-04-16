$(document).on("change", '[id^="sel_troquelador"]', function () {
    let selectId = this.id;
    let ids_troquelador = $(this).val();
    let id_orden = selectId.replace("sel_troquelador", "");
    vue_control_troquelado.ObtenerDatosXTroquelador(id_orden, ids_troquelador);
});
