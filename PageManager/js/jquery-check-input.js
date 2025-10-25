$(document).ready(function(){
    $(document).on("submit", "#form-taikhoan", function (e) { 
        var username = $('input[name*="username"]').val();
        if(username.length < 8){
            $('.warning-account div').html("Username phải từ 8 ký tự trở lên.");
            $('.warning-account').css('visibility', 'visible');
            $('.warning-account').css('opacity', '1');
            return false;
        }
        else{
            $('.warning-account').css('visibility', 'hidden');
            $('.warning-account').css('opacity', '0');
        }
        var password = $('input[name*="password"]').val();
        if(password.length < 8){
            $('.warning-account div').html("Password phải từ 8 ký tự trở lên.");
            $('.warning-account').css('visibility', 'visible');
            $('.warning-account').css('opacity', '1');
            $('.warning-account').css('top', '-1%');
            return false;
        }
        else if(!/[A-Z]/.test(password)){
            $('.warning-account div').html("Password phải chứa ít nhất một chữ hoa.");
            $('.warning-account').css('visibility', 'visible');
            $('.warning-account').css('opacity', '1');
            $('.warning-account').css('top', '-1%');
            $('.warning-account').css('width', '345px');
            return false;
        }
        else if(!/\d/.test(password)){
            $('.warning-account div').html("Password phải chứa ít nhất một số.");
            $('.warning-account').css('visibility', 'visible');
            $('.warning-account').css('opacity', '1');
            $('.warning-account').css('top', '-1%');
            $('.warning-account').css('width', '300px');
            return false;
        }
        else if(!/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]+/.test(password)){
            $('.warning-account div').html("Password phải chứa ít nhất một ký tự đặc biệt.");
            $('.warning-account').css('visibility', 'visible');
            $('.warning-account').css('opacity', '1');
            $('.warning-account').css('top', '-1%');
            $('.warning-account').css('width', '388px');
            return false;
        }
        else{
            $('.warning-account').css('visibility', 'hidden');
            $('.warning-account').css('opacity', '0');
        }
        return true;
    });
    // $(document).on("submit", "#form-bill-top", function (e){
    // $("#form-bill-top").submit(function(event){
    //     var nhanvien = $('#tennhanvien').val();
    //     var thue = $('#tenthue').val();
    //     var khachhang = $('#tenkhachhang').val();
    //     var hang = $('#tenhang').val();
    //     var soluong = $('#soluong').val();
    //     if(nhanvien == null){
    //         $('.warning-input').css('visibility', 'visible');
    //         $('.warning-input').css('opacity', '1');
    //         return false;
    //     }
    //     else{
    //         $('.warning-input').css('visibility', 'hidden');
    //         $('.warning-input').css('opacity', '0');
    //     }
    //     if(thue == null){
    //         $('.warning-input').css('visibility', 'visible');
    //         $('.warning-input').css('opacity', '1');
    //         $('.warning-input').css('top', '-16%');
    //         return false;
    //     }
    //     else{
    //         $('.warning-input').css('visibility', 'hidden');
    //         $('.warning-input').css('opacity', '0');
    //         $('.warning-input').css('top', '-49%');
    //     }
    //     if(khachhang == null){
    //         $('.warning-input').css('visibility', 'visible');
    //         $('.warning-input').css('opacity', '1');
    //         $('.warning-input').css('left', '78%');
    //         return false;
    //     }
    //     else{
    //         $('.warning-input').css('visibility', 'hidden');
    //         $('.warning-input').css('opacity', '0');
    //         $('.warning-input').css('left', '42%');
    //     }
    //     if(hang == null){
    //         $('.warning-input').css('visibility', 'visible');
    //         $('.warning-input').css('opacity', '1');
    //         $('.warning-input').css('left', '10%');
    //         $('.warning-input').css('top', '88%');
    //         return false;
    //     }
    //     else{
    //         $('.warning-input').css('visibility', 'hidden');
    //         $('.warning-input').css('opacity', '0');
    //         $('.warning-input').css('left', '42%');
    //         $('.warning-input').css('top', '-49%');
    //     }
    //     if(soluong == 0){
    //         $('.warning-input').css('visibility', 'visible');
    //         $('.warning-input').css('opacity', '1');
    //         $('.warning-input').css('left', '10%');
    //         $('.warning-input').css('top', '120%');
    //         return false;
    //     }
    //     else{
    //         $('.warning-input').css('visibility', 'hidden');
    //         $('.warning-input').css('opacity', '0');
    //         $('.warning-input').css('left', '42%');
    //         $('.warning-input').css('top', '-49%');
    //     }
    //     return true;
    // });
    // $('#form-khachhang').submit(function(){
    $(document).on("submit", "#form-khachhang", function (e) { 
        var sodienthoai = $('#sodienthoai').val();
        if(isNaN(sodienthoai)) {
            $('.warning-phone').css('visibility', 'visible');
            $('.warning-phone').css('opacity', '1');
            return false;
        } else {
            $('.warning-phone').css('visibility', 'hidden');
            $('.warning-phone').css('opacity', '0');
        }
    });

    $(document).on("submit", "#form-congno", function (e) { 
        var sotientra = $('#sotientra-congno').val();
        if(isNaN(sotientra)) {
            $('.warning-debt').css('visibility', 'visible');
            $('.warning-debt').css('opacity', '1');
            $('.warning-debt div').html('Vui vòng chỉ nhập chữ số.');
            return false;
        } else {
            $('.warning-debt').css('visibility', 'hidden');
            $('.warning-debt').css('opacity', '0');
        }
    });

    $(document).on("submit", "#form-nhanvien", function (e) { 
        var cccd = $('#cccd').val();
        var sodienthoai = $('#sodienthoai').val();
        if(isNaN(cccd)) {
            $('.warning-staff').css('visibility', 'visible');
            $('.warning-staff').css('opacity', '1');
            return false;
        } else {
            $('.warning-staff').css('visibility', 'hidden');
            $('.warning-staff').css('opacity', '0');
        }
        if(isNaN(sodienthoai)) {
            $('.warning-staff').css('visibility', 'visible');
            $('.warning-staff').css('opacity', '1');
            $('.warning-staff').css('top', '16%');
            return false;
        } else {
            $('.warning-staff').css('visibility', 'hidden');
            $('.warning-staff').css('opacity', '0');
            $('.warning-staff').css('top', '-5%');
        }
    });

    $(document).on("submit", "#form-nhanvien-update", function (e) { 
        var cccd = $('#cccd').val();
        var sodienthoai = $('#sodienthoai').val();
        if(isNaN(cccd)) {
            $('.warning-staff').css('visibility', 'visible');
            $('.warning-staff').css('opacity', '1');
            $('.warning-staff').css('top', '8%');
            $('.warning-staff').css('left', '43%');
            return false;
        } else {
            $('.warning-staff').css('visibility', 'hidden');
            $('.warning-staff').css('opacity', '0');
        }
        if(isNaN(sodienthoai)) {
            $('.warning-staff').css('visibility', 'visible');
            $('.warning-staff').css('opacity', '1');
            $('.warning-staff').css('top', '23%');
            $('.warning-staff').css('left', '43%');
            return false;
        } else {
            $('.warning-staff').css('visibility', 'hidden');
            $('.warning-staff').css('opacity', '0');
            $('.warning-staff').css('top', '-5%');
        }
    });

    $(document).on("submit", "#form-nhacungung", function (e) { 
        var sodienthoai = $('#sodienthoai').val();
        if(isNaN(sodienthoai)) {
            $('.warning-staff').css('visibility', 'visible');
            $('.warning-staff').css('opacity', '1');
            $('.warning-staff').css('top', '-45%');
            $('.warning-staff').css('left', '43%');
            return false;
        } else {
            $('.warning-staff').css('visibility', 'hidden');
            $('.warning-staff').css('opacity', '0');
        }
    });

    $(document).on("submit", "#form-nhacungung-update", function (e) { 
        var sodienthoai = $('#sodienthoai').val();
        if(isNaN(sodienthoai)) {
            $('.warning-staff').css('visibility', 'visible');
            $('.warning-staff').css('opacity', '1');
            $('.warning-staff').css('top', '-33%');
            $('.warning-staff').css('left', '43%');
            return false;
        } else {
            $('.warning-staff').css('visibility', 'hidden');
            $('.warning-staff').css('opacity', '0');
        }
    });
});