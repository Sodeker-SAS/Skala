$(document).on("change", '[id^="sel_responsables_calidad"]', function () {
    if (vue_control_calidad.evitarCambioResponsable) return;
    let selectId = this.id;
    setTimeout(() => {
        let ids_responsables = $(this).val();
        let id_orden = parseInt(
            selectId.replace("sel_responsables_calidad", "")
        );
        vue_control_calidad.ObtenerDatosXSupervisor(id_orden, ids_responsables);
    }, 100); // 0ms da tiempo al navegador a finalizar el ciclo de eventos actual
});
