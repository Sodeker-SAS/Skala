document.addEventListener('DOMContentLoaded', function () {
    const today = new Date().toISOString().split('T')[0];
    flatpickr("#rango_fechas", {
        mode: "range",
        dateFormat: "d M Y",
        altFormat: "F j Y",
        locale: {
            months: {
                shorthand: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
                longhand: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre']
            },
            weekdays: {
                shorthand: ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'],
                longhand: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado']
            }
        },
    });
});

$(document).off('change', '#sel_radicado').on('change', '#sel_radicado', function () {
    let id_radicado = $(this).val();
    console.log('id_radicado', id_radicado);
    if (!vue_remisiones.onChangeRadicado) {
        vue_remisiones.onChangeRadicado = true;
        vue_remisiones.obtenerDatosRadicado(id_radicado);
    }
});
$(document).off('change', '#sel_transportadora').on('change', '#sel_transportadora', function () {
    let id_transportadora = $(this).val();
    vue_remisiones.registroFormulario.id_transportadora = id_transportadora;
    if (vue_remisiones.guardarRemision) {
        vue_remisiones.GuardarRemision();
    }
});
$(document).off('change', '#sel_conductor').on('change', '#sel_conductor', function () {
    let id_conductor = $(this).val();
    vue_remisiones.registroFormulario.id_conductor = id_conductor;
    if (vue_remisiones.guardarRemision) {
        vue_remisiones.GuardarRemision();
    }
});
$(document).off('change', '#sel_vehiculo').on('change', '#sel_vehiculo', function () {
    let id_vehiculo = $(this).val();
    vue_remisiones.registroFormulario.id_vehiculo = id_vehiculo;
    if (vue_remisiones.guardarRemision) {
        vue_remisiones.GuardarRemision();
    }
});