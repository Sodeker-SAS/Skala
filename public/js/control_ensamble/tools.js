$(document).on("change", '[id^="sel_ensamblador"]', function () {
    let selectId = this.id;
    let ids_ensamblador = $(this).val();
    let id_orden = selectId.replace("sel_ensamblador", "");
    vue_control_ensamble.ObtenerDatosXEnsamblador(id_orden, ids_ensamblador);
});
