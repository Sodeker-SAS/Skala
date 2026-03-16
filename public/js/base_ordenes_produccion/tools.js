$("#sel_sistema_filtro").change(function () {
    var sistema = $("#sel_sistema_filtro").val();
    vue_base_ordenes_produccion.registroFiltro.sistema = sistema;
});

$("#sel_actividad_filtro").change(function () {
    var actividad = $("#sel_actividad_filtro").val();
    vue_base_ordenes_produccion.registroFiltro.actividad = actividad;
});
$("#sel_obra_filtro").change(function () {
    var id_obra = $("#sel_obra_filtro").val();
    vue_base_ordenes_produccion.registroFiltro.id_obra = id_obra;
});
$("#sel_obra_filtro_agrupado").change(function () {
    var id_obra = $("#sel_obra_filtro_agrupado").val();
    vue_base_ordenes_produccion.registroFiltro.id_obra = id_obra;
});

$("#sel_revisador_opes_seleccionadas").change(function () {
    const selft = vue_base_ordenes_produccion;
    // Extraer los nombres seleccionados
    let revisadoPor = $("#sel_revisador_opes_seleccionadas").val();
    if (revisadoPor.length > 0) {
        let operariosSeleccionados = selft.operariosSupervisores.filter(
            (operario) => revisadoPor.includes(operario.id.toString())
        );
        selft.registroOpesSeleccionadasCalidad.ids_revisadores =
            operariosSeleccionados.map((operario) => operario.id).join(",");
        selft.registroOpesSeleccionadasCalidad.codigo_supervisor =
            operariosSeleccionados
                .map((operario) =>
                    selft.obtenerLetrasInicialesPalabras(operario.name, 2)
                )
                .join(",");
    } else {
        selft.registroOpesSeleccionadasCalidad.ids_revisadores = "";
        selft.registroOpesSeleccionadasCalidad.codigo_supervisor = "";
    }
});

// $("#sel_actividad_filtro").change(function () {
//     var actividad = $("#sel_actividad_filtro").val();
//     vue_base_ordenes_produccion.registroFiltro.actividad = actividad;
// });
