$(function() {
    $('#country_code').on('change', onSelectCountryChange);
});

function onSelectCountryChange(){
    var country_code = $(this).val();
    $.get('/states/'+country_code, function(data){
        var html_select = '';
        //console.log(data);
        for (var i=0; i<data.length; ++i)
            html_select += '<option value="'+data[i].state_code+'">'+data[i].state_name+'</option>';
        $('#state_code').html(html_select);
        $('select').formSelect();
    });
}
