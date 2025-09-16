$(document).on("change", "#sel_search_estado_table", function () {
    let id_clasificacion = $(this).val();
    const self = vue_solicitudes_cotizaciones;
    self.FiltrarSolicitudesEstado(id_clasificacion);
});