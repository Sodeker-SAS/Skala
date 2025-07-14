$(document).on("change", "#sel_lista_precio_ensamble", function () {
    let id_lista_ensamble = $(this).val();
    const self = vue_sistemas;
    self.FiltrarListaPrecioEnsamble(id_lista_ensamble);
});

$(document).on("change", "#sel_lista_precio_instalacion", function () {
    let id_lista_instalacion = $(this).val();
    const self = vue_sistemas;
    self.FiltrarListaPrecioInstalacion(id_lista_instalacion);
});