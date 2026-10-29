$(function () {
    $("#no_acta_ultima_visita").keydown(function(event) {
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
    $('.datepicker').datepicker({
        container: '#fecha_ultima_visita',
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
    // OCULTA Y MUESTRA TITULO DEL INMUEBLE
    function toggleTitleField() {
        if ($('#title_flag_si').prop('checked')) {
            $('#oculta_tf').removeClass('oculta_tf');
        } else {
            $('#oculta_tf').addClass('oculta_tf');
        }
    }
    toggleTitleField(); // Set initial visibility
    $('#title_flag_si, #title_flag_no').on('change', toggleTitleField);
    $('.materialboxed').materialbox();
    /*
        $('.dropdown-settings').dropdown({
            inDuration: 300,
            outDuration: 225,
            constrainWidth: false, // Does not change width of dropdown to that of the activator
            hover: true, // Activate on hover
            gutter: 0, // Spacing from edge
            coverTrigger: false, // Displays dropdown below the button
            alignment: 'left', // Displays dropdown with edge aligned to the left of button
            stopPropagation: false // Stops event propagation
        });
    */
});
