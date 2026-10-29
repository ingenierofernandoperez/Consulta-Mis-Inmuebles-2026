$(function() {
    $('#state_document_id').on('change', onSelectStateDocChange);
});

function onSelectStateDocChange(){
    var state_document_id = $(this).val();
    $.get('/cities_document/'+state_document_id, function(data){
        var html_select = '';
        //console.log(data);
        for (var i=0; i<data.length; ++i)
            html_select += '<option value="'+data[i].city_code+'">'+data[i].city_name+'</option>';
        $('#city_document_id').html(html_select);
        $('select').formSelect();
    });
}
