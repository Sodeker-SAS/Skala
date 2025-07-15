$(document).ready(function () {
    $("#sel_formato_filtro").change(function () {
        vue_radicacion.idTipoFiltro = $(this).val();
    });
});
