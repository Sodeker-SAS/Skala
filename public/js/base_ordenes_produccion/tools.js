$("#sel_sistema_filtro").change(function () {
    var sistema = $("#sel_sistema_filtro").val();
    vue_base_ordenes_produccion.registroFiltro.sistema = sistema;
});

$("#sel_actividad_filtro").change(function () {
    var actividad = $("#sel_actividad_filtro").val();
    vue_base_ordenes_produccion.registroFiltro.actividad = actividad;
}); 

// $("#sel_actividad_filtro").change(function () {
//     var actividad = $("#sel_actividad_filtro").val();
//     vue_base_ordenes_produccion.registroFiltro.actividad = actividad;
// });