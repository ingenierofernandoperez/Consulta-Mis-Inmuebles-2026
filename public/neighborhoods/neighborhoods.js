$(function() {
    $('#city_id').on('change', onSelectCityIdChange);
});

function onSelectCityIdChange(){
    var city_id = $(this).val();
    $.get('/neighborhoods/'+city_id, function(data){
        var html_select = '';
        //console.log(data);
        for (var i=0; i<data.length; ++i)
            html_select += '<option value="'+data[i].neighborhood_code+'">'+data[i].neighborhood_name+'</option>';
        $('#neighborhood_id').html(html_select);
        $('select').formSelect();
    });
}

$(function() {
    $('#city_code').on('change', onSelectCityCodeChange);
});

function onSelectCityCodeChange(){
    var city_code = $(this).val();
    $.get('/neighborhoods/'+city_code, function(data){
        var html_select = '';
        //console.log(data);
        for (var i=0; i<data.length; ++i)
            html_select += '<option value="'+data[i].neighborhood_code+'">'+data[i].neighborhood_name+'</option>';
        $('#neighborhood_code').html(html_select);
        $('select').formSelect();
    });
}
