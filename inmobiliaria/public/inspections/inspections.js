$(function() {
    $('#city_id').on('change', onSelectCityIdChange);
});

function onSelectCityIdChange(){
    var city_id = $(this).val();
    $.get('/inspections/'+city_id, function(data){
        var html_select = '';
        //console.log(data);
        for (var i=0; i<data.length; ++i)
            html_select += '<option value="'+data[i].inspection_code+'">'+data[i].inspection_name+'</option>';
        $('#inspection_id').html(html_select);
        $('select').formSelect();
    });
}
/*
$(function() {
    $('#city_code').on('change', onSelectCityCodeChange);
});

function onSelectCityCodeChange(){
    var city_code = $(this).val();
    $.get('/inspections/'+city_code, function(data){
        var html_select = '';
        //console.log(data);
        for (var i=0; i<data.length; ++i)
            html_select += '<option value="'+data[i].inspection_code+'">'+data[i].inspection_name+'</option>';
        $('#inspection_code').html(html_select);
        $('select').formSelect();
    });
}
*/