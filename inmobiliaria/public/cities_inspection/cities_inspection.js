$(function() {
    $('#state_code').on('change', onSelectStateChange);
});

function onSelectStateChange(){
    var state_code = $(this).val();
    $.get('/cities_inspection/'+state_code, function(data){
        var html_select = '';
        //console.log(data);
        for (var i=0; i<data.length; ++i)
            html_select += '<option value="'+data[i].city_code+'">'+data[i].city_name+'</option>';
        $('#city_code').html(html_select);
        $('select').formSelect();
    });
}
