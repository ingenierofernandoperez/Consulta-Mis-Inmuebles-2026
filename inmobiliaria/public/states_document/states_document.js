$(document).ready(function(){
    $('#country_document_id').on('change', onSelectCountryDocChange);
});

function onSelectCountryDocChange(){
    var country_document_id = $(this).val();
    $.get('/states_document/'+country_document_id, function(data){
        var html_select = '';
        //console.log(data);
        for (var i=0; i<data.length; ++i)
            html_select += '<option value="'+data[i].state_code+'">'+data[i].state_name+'</option>';
        $('#state_document_id').html(html_select);
        $('select').formSelect();
    });
}
