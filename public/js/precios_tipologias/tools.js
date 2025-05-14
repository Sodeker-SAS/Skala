// En tools.js
$(document).on("change", "#sel_sistema", function () {
    let id_sistema = $(this).val();
    console.log("ID Sistema: " + id_sistema);
    vue_precios_tipologias.FiltrarTipologias(id_sistema);
});
