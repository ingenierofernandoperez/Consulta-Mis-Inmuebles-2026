$(function () {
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

    // Mostrar/ocultar la lista de agentes al hacer clic en el botón de WhatsApp
    $('.whatsapp-button').click(function () {
        $('.agent-list').toggle();
    });

    // Redirigir a WhatsApp al hacer clic en un agente
    $('.agent').click(function () {
        var phone = $(this).data('whatsapp');
        var url = 'https://wa.me/' + phone;
        window.open(url, '_blank');
    });
});
