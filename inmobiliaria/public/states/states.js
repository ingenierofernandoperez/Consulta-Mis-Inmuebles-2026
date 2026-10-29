$(function() {
    $('#country_id').on('change', onSelectCountryIdChange);
});

function onSelectCountryIdChange(){
    var country_id = $(this).val();
    $.get('/states/'+country_id, function(data){
        var html_select = '';
        //console.log(data);
        for (var i=0; i<data.length; ++i)
            html_select += '<option value="'+data[i].state_code+'">'+data[i].state_name+'</option>';
        $('#state_id').html(html_select);
        $('select').formSelect();
    });
}

$(function() {
    $('#country_code').on('change', onSelectCountryCodeChange);
});

function onSelectCountryCodeChange(){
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

