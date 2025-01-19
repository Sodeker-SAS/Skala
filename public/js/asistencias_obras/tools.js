document.addEventListener('DOMContentLoaded', function () {
    const today = new Date().toISOString().split('T')[0];
    flatpickr("#rango_fechas", {
        mode: "range",
        dateFormat: "d M, Y",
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
        },
    });
});
document.addEventListener('DOMContentLoaded', function () {
    flatpickr("#hora_ingreso", {
        enableTime: true,
        noCalendar: true,
        dateFormat: "H:i",  // Solo hora y minutos
        time_24hr: true,
        minuteIncrement: 1,
        locale: {
            weekdays: {
                shorthand: ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'],
                longhand: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado']
            }
        }
    });

    flatpickr("#hora_salida", {
        enableTime: true,
        noCalendar: true,
        dateFormat: "H:i",  // Solo hora y minutos
        time_24hr: true,
        minuteIncrement: 1,
        locale: {
            weekdays: {
                shorthand: ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'],
                longhand: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado']
            }
        }
    });
});
// $(document).ready(() => {
//     let isUpdating = false; // Variable de control para evitar bucles de eventos

//     // Cambios en el select de bodegas
//     $(document).on('change', '#sel_bodega', function () {
//         if (isUpdating) return;
//         isUpdating = true;

//         let selectedBodegas = $(this).val(); // Obtener las bodegas seleccionadas
//         if (selectedBodegas && selectedBodegas.length > 0) {
//             // Filtrar lotes asociados a las bodegas seleccionadas
//             let lotesFiltrados = vue_kardex.lotes.filter(lote =>
//                 selectedBodegas.includes(lote.id_bodega.toString())
//             );

//             // Mantener los lotes previamente seleccionados
//             let lotesSeleccionados = $('#sel_lote').val() || [];
//             let nuevosLotesSeleccionados = lotesSeleccionados.filter(loteId =>
//                 lotesFiltrados.some(l => l.id == loteId)
//             );

//             // Actualizar el select de lotes
//             $('#sel_lote').empty();
//             lotesFiltrados.forEach(lote => {
//                 $('#sel_lote').append(new Option(lote.codigo, lote.id));
//             });
//             $('#sel_lote').val(nuevosLotesSeleccionados).trigger('change');
//         } else {
//             // Si no hay bodegas seleccionadas, mostrar todos los lotes
//             $('#sel_lote').empty();
//             vue_kardex.lotes.forEach(lote => {
//                 $('#sel_lote').append(new Option(lote.codigo, lote.id));
//             });
//             $('#sel_lote').val([]).trigger('change');
//         }

//         isUpdating = false;
//     });

//     // Cambios en el select de lotes
//     $(document).on('change', '#sel_lote', function () {
//         if (isUpdating) return;
//         isUpdating = true;

//         let selectedLotes = $(this).val(); // Obtener los lotes seleccionados
//         if (selectedLotes && selectedLotes.length > 0) {
//             // Obtener las bodegas relacionadas con los lotes seleccionados
//             let bodegasRelacionadas = selectedLotes
//                 .map(loteId => {
//                     let lote = vue_kardex.lotes.find(l => l.id == loteId);
//                     return lote ? lote.id_bodega : null;
//                 })
//                 .filter((value, index, self) => self.indexOf(value) === index); // Eliminar duplicados

//             // Actualizar el select de bodegas
//             $('#sel_bodega').val(bodegasRelacionadas).trigger('change');
//         } else {
//             // Si no hay lotes seleccionados, no hacemos nada especial
//         }

//         isUpdating = false;
//     });
// }); 
