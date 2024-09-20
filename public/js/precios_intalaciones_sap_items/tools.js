$(document).ready(function() {
    $('#sel_search_estado_table').change(function() {
        let estado = $(this).val();
        vue_precios_instalaciones_sap_items.FiltrarXEstado(estado);
    });
});