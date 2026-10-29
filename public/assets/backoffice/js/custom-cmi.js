$(function () {
    $('.datepicker').datepicker({
        container: '#date',
        firstDay: true,
        autoClose: false,
        isOpen: true,
        format: 'dd/mm/yyyy',
        i18n: {
            monthsFull: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
            months: ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"],
            monthsShort: ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"],
            weekdays: ["Domingo","Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"],
            weekdaysFull: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
            weekdaysShort: ["Domingo","Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"],
            weekdaysAbbrev: ["D","L", "M", "M", "J", "V", "S"],
            selectMonths: true,
            selectYears: 100,
            cancel: 'Cancelar',
            done: 'OK',
            today: 'Hoy',
            clear: 'Limpiar',
            close: 'Ok',
            labelMonthNext: 'Siguiente mes',
            labelMonthPrev: 'Mes anterior',
            labelMonthSelect: 'Seleccionar mes',
            labelYearSelect: 'Seleccionar año',
            formatSubmit: 'yyyy-mm-dd'
        }
    });
    $("#phone").keydown(function(event) {
        // Permitir solo la tecla de retroceso (para eliminar) y las teclas de número
        if (event.keyCode == 46 || event.keyCode == 8 || event.keyCode == 9 || event.keyCode == 27 || event.keyCode == 13 ||
            // Permitir: Ctrl+A
            (event.keyCode == 65 && event.ctrlKey === true) ||
            // Permitir: Ctrl+C
            (event.keyCode == 67 && event.ctrlKey === true) ||
            // Permitir: Ctrl+X
            (event.keyCode == 88 && event.ctrlKey === true) ||
            // Permitir: home, end, izquierda, derecha
            (event.keyCode >= 35 && event.keyCode <= 39)) {
                // permitir la entrada de números
                return;
        }
        else {
        // asegúrate de que es un número
        if (event.shiftKey || (event.keyCode < 48 || event.keyCode > 57) && (event.keyCode < 96 || event.keyCode > 105)) {
            event.preventDefault();
        }
        }
    });
    $("#view-more-description").on('click touchstart', function(e) {
        $("#short-text-description").hide();
        $("#full-text-description").show();
        e.preventDefault();
    });
    $("#view-less-description").on('click touchstart', function(e) {
        $("#short-text-description").show();
        $("#full-text-description").hide();
        e.preventDefault();
    });

    $("#view-more-inventory").on('click touchstart', function(e) {
        $("#short-text-inventory").hide();
        $("#full-text-inventory").show();
        e.preventDefault();
    });
    $("#view-less-inventory").on('click touchstart', function(e) {
        $("#short-text-inventory").show();
        $("#full-text-inventory").hide();
        e.preventDefault();
    });

    $("#view-more-private_notes").on('click touchstart', function(e) {
        $("#short-text-private_notes").hide();
        $("#full-text-private_notes").show();
        e.preventDefault();
    });
    $("#view-less-private_notes").on('click touchstart', function(e) {
        $("#short-text-private_notes").show();
        $("#full-text-private_notes").hide();
        e.preventDefault();
    });
});
