$(function() {
    $('#state_id').on('change', onSelectStateIdChange);
});

function onSelectStateIdChange(){
    var state_id = $(this).val();
    $.get('/cities/'+state_id, function(data){
        var html_select = '';
        //console.log(data);
        for (var i=0; i<data.length; ++i)
            html_select += '<option value="'+data[i].city_code+'">'+data[i].city_name+'</option>';
        $('#city_id').html(html_select);
        $('select').formSelect();
    });
}


$(function() {
    $('#state_code').on('change', onSelectStateCodeChange);
});

function onSelectStateCodeChange(){
    var state_code = $(this).val();
    $.get('/cities/'+state_code, function(data){
        var html_select = '';
        //console.log(data);
        for (var i=0; i<data.length; ++i)
            html_select += '<option value="'+data[i].city_code+'">'+data[i].city_name+'</option>';
        $('#city_code').html(html_select);
        $('select').formSelect();
    });
}
