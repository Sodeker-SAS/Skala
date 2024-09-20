document.addEventListener('DOMContentLoaded', function () {
    flatpickr("#sel_fecha_inicio", {
        dateFormat: "d M Y",
        altFormat: "F j, Y",
        locale: {
            months: {
                shorthand: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
                longhand: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre']
            },
            weekdays: {
                shorthand: ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'],
                longhand: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado']
            }
        }
    });
});
document.addEventListener('DOMContentLoaded', function () {
    flatpickr("#sel_fecha_fin", {
        dateFormat: "d M Y",
        altFormat: "F j, Y",
        locale: {
            months: {
                shorthand: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
                longhand: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre']
            },
            weekdays: {
                shorthand: ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'],
                longhand: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado']
            }
        }
    });
});
$(document).ready(function() {
    $('#txt_busqueda').on('input', function() {
        vue_precios_instalaciones.BusquedaTable();
    });
});
$(document).ready(function() {
    $('#sel_search_estado_table').change(function() {
        vue_precios_instalaciones.FiltrarTablaPorEstado();
    });
});