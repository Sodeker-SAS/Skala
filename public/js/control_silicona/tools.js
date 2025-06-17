$(document).on("change", '[id^="sel_responsables_silicona"]', function () {
    if (vue_control_silicona.evitarCambioResponsable) return;
    let selectId = this.id;
    setTimeout(() => {
        let ids_responsables = $(this).val();
        let id_orden = parseInt(
            selectId.replace("sel_responsables_silicona", "")
        );
        vue_control_silicona.ObtenerDatosXOperario(id_orden, ids_responsables);
    }, 100); // 0ms da tiempo al navegador a finalizar el ciclo de eventos actual
});
