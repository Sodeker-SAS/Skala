$(document).ready(function () {
    $("#sel_formato_filtro").change(function () {
        vue_radicacion_compras.idTipoFiltro = $(this).val();
    });
});
