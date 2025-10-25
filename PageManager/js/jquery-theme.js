$(document).ready(function(){
    if(localStorage.getItem('color') == 'blue'){
        $('.blue img').attr('src', './images/check.png');
        $('.white img').attr('src', '');
    }
    else{
        $('.white img').attr('src', './images/check.png');
        $('.blue img').attr('src', '');
        $('.left').css('backgroundColor', 'rgb(242, 235, 235)');
        $('.left').css('color', 'black');
        $('.tag-a').css('color', 'black');
        $('.information').css('backgroundColor', 'rgb(242, 235, 235)');
        $('.logo').css('backgroundColor', 'cornflowerblue');
        $('.body-data').css('backgroundColor', 'cornflowerblue');
        $('.menu-top').css('backgroundColor', 'gray');
        $('.option').css('backgroundColor', 'black');
        $('.bill-top').css('backgroundColor', '#00b488');
        $('.top-bill').css('backgroundColor', '#00b488');
        $('.bill-top').css('color', 'black');
        $('.bill-body').css('backgroundColor', 'rgb(242, 235, 235)');
        $('.bill-body').css('color', 'black');
        $('.content-table-bill-big tbody tr').css('backgroundColor', 'white');
        $('.content-table-bill tbody tr').css('backgroundColor', 'white');
        $('input[type*=submit]').css('backgroundColor', '#01cbfe');
        $('input[type*=reset]').css('backgroundColor', '#01cbfe');
        $('input[type*=button]').css('backgroundColor', '#01cbfe');
        $('.content-table-bill-big thead tr').css('backgroundColor', '#00b488');
        $('.content-table-bill thead tr').css('backgroundColor', '#00b488');
        $('.bill').css('backgroundColor', 'rgb(242, 235, 235)');
        $('.bill').css('color', 'black');
        $('.database-product').css('backgroundColor', 'white');
    }

    $('.blue').click(function(){
        localStorage.setItem('color', 'blue');
        window.location.href = "index.php";
    });
    $('.white').click(function(){
        localStorage.setItem('color', 'white');
        window.location.href = "index.php";
    });
});
