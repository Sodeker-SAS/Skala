// En tools.js
$(document).on("change", "#sel_sistema", function () {
  let id_sistema = $(this).val();
  console.log("ID Sistema: " + id_sistema);
  vue_precios_tipologias.FiltrarTipologias(id_sistema);
});
$(document).on("change", "#sel_tipologia", function () {
  let id_tipologia = $(this).val();
  vue_precios_tipologias.ValidarTipologia(id_tipologia);
});