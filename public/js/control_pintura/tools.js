$(document).on('change', '[id^="sel_referencia_perfil"]', function () {
    let selectId = this.id;
    let id_perfil = $(this).val();
    let index = selectId.replace('sel_referencia_perfil', '');

    vue_control_pintura.ObtenerDatosXReferenciaPerfil(index, id_perfil);

});