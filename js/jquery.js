$(document).ready(function(){
    $('.menu-home').click(function(){
        $(this).addClass('menu-highlight');
        $('.menu-shop').removeClass('menu-highlight');
        $('.menu-categories').removeClass('menu-highlight');
        $('.menu-blog').removeClass('menu-highlight');
        $('.menu-contact').removeClass('menu-highlight');  
    });
    $('.menu-shop').click(function(){
        $(this).addClass('menu-highlight');  
        $('.menu-home').removeClass('menu-highlight');
        $('.menu-categories').removeClass('menu-highlight');
        $('.menu-blog').removeClass('menu-highlight');
        $('.menu-contact').removeClass('menu-highlight'); 
    });
    $('.menu-categories').click(function(){
        $(this).addClass('menu-highlight');
        $('.menu-home').removeClass('menu-highlight');
        $('.menu-shop').removeClass('menu-highlight');
        $('.menu-blog').removeClass('menu-highlight');
        $('.menu-contact').removeClass('menu-highlight'); 
    });
    $('.menu-blog').click(function(){
        $(this).addClass('menu-highlight');
        $('.menu-home').removeClass('menu-highlight');
        $('.menu-categories').removeClass('menu-highlight');
        $('.menu-shop').removeClass('menu-highlight');
        $('.menu-contact').removeClass('menu-highlight'); 
    });
    $('.menu-contact').click(function(){
        $(this).addClass('menu-highlight');
        $('.menu-home').removeClass('menu-highlight');
        $('.menu-categories').removeClass('menu-highlight');
        $('.menu-blog').removeClass('menu-highlight');
        $('.menu-shop').removeClass('menu-highlight'); 
    });

    // Search main
    $('.search img').click(function(){
        $('.search-main').css('visibility', 'visible');
        $('.search-main').css('opacity', '1');
        $('.search-main input').focus();
    });

    $('.search-main div').click(function(){
        $('.search-main').css('visibility', 'hidden');
        $('.search-main').css('opacity', '0');
    });

    $('.search-main input').keypress(function(event) {
        if (event.which === 13) { 
            event.preventDefault();
            var value = $('.search-main input').val();
            window.location.href = "index.php?request=shop&search="+ value;
        }
    });

    //

    var urlParams = new URLSearchParams(window.location.search);
    var requestValue = urlParams.get('request');
    if(requestValue === 'shop'){
        $('.menu-shop').addClass('menu-highlight');
        $('.menu-home').removeClass('menu-highlight');
        $('.menu-categories').removeClass('menu-highlight');
        $('.menu-blog').removeClass('menu-highlight');
        $('.menu-contact').removeClass('menu-highlight');  
    }
    else if(requestValue === null){
        $('.menu-home').addClass('menu-highlight');
        $('.menu-shop').removeClass('menu-highlight');
        $('.menu-categories').removeClass('menu-highlight');
        $('.menu-blog').removeClass('menu-highlight');
        $('.menu-contact').removeClass('menu-highlight');  
    }

    $('.best-seller').click(function(){
        $(this).css('color', 'black');
        $('.new-arrive').css('color', 'gray');
        $('.hot-sale').css('color', 'gray');

        window.location.href = "index.php?type=bestSeller";
    });
    $('.new-arrive').click(function(event){

        // event.preventDefault();

        $(this).css('color', 'black');
        $('.best-seller').css('color', 'gray');
        $('.hot-sale').css('color', 'gray');

        window.location.href = "index.php?type=newArrive";
    });

    // Default
    const scrollHeight = document.documentElement.scrollHeight;
    var urlDefault = window.location.href;
    if(urlDefault.indexOf('type=newArrive') !== -1 || urlDefault.indexOf('type=bestSeller') !== -1 || urlDefault.indexOf('type=hotSale') !== -1){
        const targetScrollHeight = scrollHeight * 0.46;
            window.scrollTo({
                top: targetScrollHeight,
                behavior: 'smooth'
            });
    }

    if(urlDefault.indexOf('request=shop') !== -1){
        document.title = "Shoping";
    }
    if(urlDefault.indexOf('request=cart') !== -1){
        document.title = "Giỏ Hàng";
    }
    if(urlDefault.indexOf('request=yourAccount') !== -1){
        document.title = "Tài Khoản";
    }
    if(urlDefault.indexOf('request=detail') !== -1){
        document.title = $('.name-product-title').html();
    }
    if(urlDefault.indexOf('request=checkout') !== -1){
        document.title = "Thanh Toán";
    }
    
    if(urlDefault.indexOf('type=newArrive') !== -1){
        $('.new-arrive').css('color', 'black');
        $('.best-seller').css('color', 'gray');
        $('.hot-sale').css('color', 'gray');
    }
    if(urlDefault.indexOf('type=hotSale') !== -1){
        $('.hot-sale').css('color', 'black');
        $('.new-arrive').css('color', 'gray');
        $('.best-seller').css('color', 'gray');
    }

    //

    $('.hot-sale').click(function(){
        $(this).css('color', 'black');
        $('.new-arrive').css('color', 'gray');
        $('.best-seller').css('color', 'gray');

        window.location.href = "index.php?type=hotSale";
    });

    // Loader
    $(window).on("load", function() {
        const loader = $(".loader");
    
        loader.addClass("loader--hidden");
    
        loader.on("transitionend", function() {
            loader.remove();
        });
    });

    // Countdown

    // var endTime = new Date();
    // endTime.setDate(endTime.getDate() + 30);
    // endTime.setHours(endTime.getHours() + 14);
    // endTime.setMinutes(endTime.getMinutes() + 20);

    // var countdownInterval = setInterval(function() {
    //     var now = new Date().getTime();
    //     var distance = endTime - now;

    //     var days = Math.floor(distance / (1000 * 60 * 60 * 24));
    //     var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    //     var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    //     var seconds = Math.floor((distance % (1000 * 60)) / 1000);

    //     $('.day').html(days);
    //     $('.hour').html(hours);
    //     $('.minute').html(minutes);
    //     $('.second').html(seconds);
    //     if (distance < 0) {
    //         clearInterval(countdownInterval);
    //         $('#countdown').html("Đã hết thời gian");
    //     }
    // }, 1000);

    var current = 1;
    var currentBack = 1;
    const arrImages = ['./images/hero-we/hero-1.jpg', './images/hero-we/hero-2.jpg'];
    $('.next-arrow').click(function(){
        $('.banner-image').addClass('hidden');
        $('.mid-arrow').addClass('mid-arrow-top');
        setTimeout(function(){
            if(current >= arrImages.length){
                current = 0;
                $('.banner-image').attr('src', arrImages[current]);
                current++;
            }
            else{
                $('.banner-image').attr('src', arrImages[current]);
                current++;
            }
            $('.banner-image').removeClass('hidden');
            $('.mid-arrow').removeClass('mid-arrow-top');
        }, 300);
        currentBack = current-1;
    });

    $('.back-arrow').click(function(){
        $('.banner-image').addClass('hidden');
        $('.mid-arrow').addClass('mid-arrow-top');
        setTimeout(function(){
            if(currentBack >= 0){
                $('.banner-image').attr('src', arrImages[currentBack]);
                currentBack--;
            }
            else{
                currentBack = arrImages.length-1;
                $('.banner-image').attr('src', arrImages[currentBack]);
                currentBack--;
            }
            $('.banner-image').removeClass('hidden');
            $('.mid-arrow').removeClass('mid-arrow-top');
        }, 300);
    });

    // Default

    $('.button').click(function(){
        window.location.href = "index.php?request=shop&brand=11";
    });

    // Shop
    $('.list-images img').click(function(){
        var source = $(this).attr('src');
        $('.image-detail img').attr('src', source);
    });

    $('.add-cart').click(function(){
        var checkAccount = $('.account-check').attr('value');
        if(checkAccount == ""){
            window.location.href = "Login/index.php";
        }
        else{
            $(this).find('img').attr('src', './images/icon/check.png');
            $(this).find('span').html('Đã Thêm Vào Giỏ Hàng');
            $(this).css('color', 'rgb(0, 213, 75)');

            var id = $(this).attr('value');
            var slip = id.split(" ");
            var idsp = slip[0];
            var idtk = slip[1];
            $.ajax({
                type: "POST",
                url: "./PageManager/process/giohangct/giohangCTAct.php?reqact=addnew", 
                data: { id_sp: idsp, id_tk:  idtk},
                success: function(response){
                    location.reload();
                }
            });
        }
    });

    $('.next-1').click(function(){
        $(this).css('border-color', 'rgb(85, 85, 85)');
        $('.next-2').css('border-color', 'rgb(255, 255, 255)');
        $('.next-3').css('border-color', 'rgb(255, 255, 255)');
    
        // var clickCurrent = $(this).text();
        // window.location.href = "index.php?request=shop&current=" + clickCurrent + "&next=1";
        
        var clickCurrent = $(this).text();
        var url = window.location.href;
        if(url.indexOf('&next=1') !== -1){
            window.location.href = url.replace(/&current=.*?&next=1/, '&current=' + clickCurrent + "&next=1");
        } else if(url.indexOf('&next=2') !== -1){
            window.location.href = url.replace(/&current=.*?&next=2/, '&current=' + clickCurrent + "&next=1");
        } else if(url.indexOf('&next=3') !== -1){
            window.location.href = url.replace(/&current=.*?&next=3/, '&current=' + clickCurrent + "&next=1");
        } else {
            window.location.href = url + '&current=' + clickCurrent + "&next=1";
        }
    });
    $('.next-2').click(function(){
        $(this).css('border-color', 'rgb(85, 85, 85)');
        $('.next-1').css('border-color', 'rgb(255, 255, 255)');
        $('.next-3').css('border-color', 'rgb(255, 255, 255)');
        
        // var clickCurrent = $(this).text();
        // window.location.href = "index.php?request=shop&current=" + clickCurrent + "&next=2";

        var clickCurrent = $(this).text();
        var url = window.location.href;
        if(url.indexOf('&next=1') !== -1){
            window.location.href = url.replace(/&current=.*?&next=1/, '&current=' + clickCurrent + "&next=2");
        } else if(url.indexOf('&next=2') !== -1){
            window.location.href = url.replace(/&current=.*?&next=2/, '&current=' + clickCurrent + "&next=2");
        } else if(url.indexOf('&next=3') !== -1){
            window.location.href = url.replace(/&current=.*?&next=3/, '&current=' + clickCurrent + "&next=2");
        } else {
            window.location.href = url + '&current=' + clickCurrent + "&next=2";
        }
    });
    $('.next-3').click(function(){
        $(this).css('border-color', 'rgb(85, 85, 85)');
        $('.next-2').css('border-color', 'rgb(255, 255, 255)');
        $('.next-1').css('border-color', 'rgb(255, 255, 255)');

        // var clickCurrent = $(this).text();
        // window.location.href = "index.php?request=shop&current=" + clickCurrent + "&next=3";

        var clickCurrent = $(this).text();
        var url = window.location.href;
        if(url.indexOf('&next=1') !== -1){
            window.location.href = url.replace(/&current=.*?&next=1/, '&current=' + clickCurrent + "&next=3");
        } else if(url.indexOf('&next=2') !== -1){
            window.location.href = url.replace(/&current=.*?&next=2/, '&current=' + clickCurrent + "&next=3");
        } else if(url.indexOf('&next=3') !== -1){
            window.location.href = url.replace(/&current=.*?&next=3/, '&current=' + clickCurrent + "&next=3");
        } else {
            window.location.href = url + '&current=' + clickCurrent + "&next=3";
        }
    });
    $('.next-product img:eq(0)').click(function(){
        var current1 = $('.next-1').html();
        var current2 = $('.next-2').html();
        if(parseInt(current1) > 1){
            var current1Int = parseInt(current1)-1;
            var current2Int = parseInt(current2)-1;
            $('.next-1').html(current1Int);
            $('.next-2').html(current2Int);
        }
    });
    $('.next-product img:eq(1)').click(function(){
        var current1 = $('.next-1').html();
        var current2 = $('.next-2').html();
        if(parseInt(current2) < 20){
            var current1Int = parseInt(current1)+1;
            var current2Int = parseInt(current2)+1;
            $('.next-1').html(current1Int);
            $('.next-2').html(current2Int);
        }
    });
    var downCategories = 0;
    $('.categories-shop').click(function(){
        if(downCategories == 0){
            $('.categories-list').css('display', 'block');
            $('.categories-list').css('max-height', $('.categories-list').prop('scrollHeight'));
            downCategories = 1;

            $('.brand-list').css('display', 'none');
            $('.brand-list').css('max-height', 0);
            downBrand = 0;

            $('.cost-list').css('display', 'none');
            $('.cost-list').css('max-height', 0);
            downCost = 0;
        }
        else{
            $('.categories-list').css('display', 'none');
            $('.categories-list').css('max-height', 0);
            downCategories = 0;
        }
    });
    var downBrand = 0;
    $('.brand-shop').click(function(){
        if(downBrand == 0){
            $('.brand-list').css('display', 'block');
            $('.brand-list').css('max-height', $('.brand-list').prop('scrollHeight'));
            downBrand = 1;

            $('.categories-list').css('display', 'none');
            $('.categories-list').css('max-height', 0);
            downCategories = 0;

            $('.cost-list').css('display', 'none');
            $('.cost-list').css('max-height', 0);
            downCost = 0;
        }
        else{
            $('.brand-list').css('display', 'none');
            $('.brand-list').css('max-height', 0);
            downBrand = 0;
        }
    });
    var downCost = 0;
    $('.cost-shop').click(function(){
        if(downCost == 0){
            $('.cost-list').css('display', 'block');
            $('.cost-list').css('max-height', $('.cost-list').prop('scrollHeight'));
            downCost = 1;

            $('.brand-list').css('display', 'none');
            $('.brand-list').css('max-height', 0);
            downBrand = 0;

            $('.categories-list').css('display', 'none');
            $('.categories-list').css('max-height', 0);
            downCategories = 0;
        }
        else{
            $('.cost-list').css('display', 'none');
            $('.cost-list').css('max-height', 0);
            downCost = 0;
        }
    });

    $('.cart-heart').click(function(){
        var id = $(this).attr('value');
        if(id==""){
            window.location.href = "Login/index.php";
        }
    });

    $('.cart-heart-click').click(function(){
        if($('.cart-heart img').attr('src') != './images/icon/heart-fill.png'){
            $('.cart-heart img').attr('src', './images/icon/heart-fill.png');
        }   
        else{
            $('.cart-heart img').attr('src', './images/icon/heart.png');
        }
        var id = $(this).attr('value');
        var slip = id.split(" ");
        var idtk = slip[0];
        var idsp = slip[1];
        $.ajax({
            type: "POST",
            url: "./PageManager/process/sanphamyeuthich/sanphamyeuthichAct.php?reqact=addnew", 
            data: { id_tk: idtk, id_sp:  idsp},
            success: function(response){
                location.reload();
            }
        });
    });

    $('.heart-product').click(function(){
        var idhh = $(this).attr('value');
        window.location.href = "index.php?request=detail&idhh="+idhh;
    });

    $('.heart-product-delete').click(function(){
        var id = $(this).attr('value');
        $.ajax({
            type: "POST",
            url: "./PageManager/process/sanphamyeuthich/sanphamyeuthichAct.php?reqact=delete", 
            data: { id_spyt: id},
            success: function(response){
                location.reload();
            }
        });
    });

    $('.cart-search').click(function(){
        var idhh = $(this).attr('value');
        window.location.href = "index.php?request=detail&idhh="+idhh;
    });

    $('.select-price').change(function(){
        var value = $(this).val();
        var url = window.location.href;

        if(url.indexOf('&price=') !== -1){
            window.location.href = url.replace(/&price=.*/, '&price=' + value);
        } else {
            window.location.href = "index.php?request=shop&price=" + value;
        }
    });

    $('.categories-list div').click(function(){
        var value = $(this).attr('value');
        var url = window.location.href;

        if(url.indexOf('&categories=') !== -1){
            window.location.href = url.replace(/&categories=.*/, '&categories=' + value);
        } else {
            window.location.href = "index.php?request=shop&categories=" + value;
        }
    });

    $('.brand-list div').click(function(){
        var value = $(this).attr('value');
        var url = window.location.href;

        if(url.indexOf('&brand=') !== -1){
            window.location.href = url.replace(/&brand=.*/, '&brand=' + value);
        } else {
            window.location.href = "index.php?request=shop&brand=" + value;
        }
    });
    $('.cost-list div').click(function(){
        var value = $(this).attr('value');
        var url = window.location.href;
        if(url.indexOf('&filter=') !== -1){
            window.location.href = url.replace(/&filter=.*/, '&filter=' + value);
        } else {
            window.location.href = "index.php?request=shop&filter=" + value;
        }
    });
    $('.search-shop img').click(function(){
        var value = $('.search-shop input').val();
        window.location.href = "index.php?request=shop&search="+ value;
    });

    $('.search-shop input').keypress(function(event) {
        if (event.which === 13) { 
            event.preventDefault();
            var value = $('.search-shop input').val();
            window.location.href = "index.php?request=shop&search="+ value;
        }
    });
    // $('.search-shop img').click(function(){
    //     var value = $('.search-shop input').val();
    //     window.location.href = "index.php?request=shop&search="+ value;
    // });

    // $('.search-shop input').keypress(function(event) {
    //     if (event.which === 13) { 
    //         event.preventDefault();
    //         var value = $('.search-shop input').val();
    //         window.location.href = "index.php?request=shop&search="+ value;
    //     }
    // });

    // Detail
    $('.size-XXL').css('background-color', 'black');
    $('.size-XXL').css('color', 'white');
    var lastSize = 'XXL';
    $('.size-XXXL').click(function() {
        $(this).css('background-color', 'black');
        $(this).css('color', 'white');
        lastSize = 'XXXL';
        $('.size-XXL').css('background-color', 'white');
        $('.size-XXL').css('color', 'black');
        $('.size-XL').css('background-color', 'white');
        $('.size-XL').css('color', 'black');
        $('.size-L').css('background-color', 'white');
        $('.size-L').css('color', 'black');
        $('.size-S').css('background-color', 'white');
        $('.size-S').css('color', 'black');
    });
    $('.size-XXL').click(function() {
        $(this).css('background-color', 'black');
        $(this).css('color', 'white');
        lastSize = 'XXL';
        $('.size-XL').css('background-color', 'white');
        $('.size-XL').css('color', 'black');
        $('.size-XXXL').css('background-color', 'white');
        $('.size-XXXL').css('color', 'black');
        $('.size-L').css('background-color', 'white');
        $('.size-L').css('color', 'black');
        $('.size-S').css('background-color', 'white');
        $('.size-S').css('color', 'black');
    });
    $('.size-XL').click(function() {
        $(this).css('background-color', 'black');
        $(this).css('color', 'white');
        lastSize = 'XL';
        $('.size-XXL').css('background-color', 'white');
        $('.size-XXL').css('color', 'black');
        $('.size-XXXL').css('background-color', 'white');
        $('.size-XXXL').css('color', 'black');
        $('.size-L').css('background-color', 'white');
        $('.size-L').css('color', 'black');
        $('.size-S').css('background-color', 'white');
        $('.size-S').css('color', 'black');
    });
    $('.size-L').click(function() {
        $(this).css('background-color', 'black');
        $(this).css('color', 'white');
        lastSize = 'L';
        $('.size-XXL').css('background-color', 'white');
        $('.size-XXL').css('color', 'black');
        $('.size-XXXL').css('background-color', 'white');
        $('.size-XXXL').css('color', 'black');
        $('.size-XL').css('background-color', 'white');
        $('.size-XL').css('color', 'black');
        $('.size-S').css('background-color', 'white');
        $('.size-S').css('color', 'black');
    });
    $('.size-S').click(function() {
        $(this).css('background-color', 'black');
        $(this).css('color', 'white');
        lastSize = 'S';
        $('.size-XXL').css('background-color', 'white');
        $('.size-XXL').css('color', 'black');
        $('.size-XXXL').css('background-color', 'white');
        $('.size-XXXL').css('color', 'black');
        $('.size-XL').css('background-color', 'white');
        $('.size-XL').css('color', 'black');
        $('.size-L').css('background-color', 'white');
        $('.size-L').css('color', 'black');
    });

    $('.black').css('border-color', 'gray');
    var lastColor = 'Đen';
    $('.black').click(function(){
        $(this).css('border-color', 'gray');
        lastColor = 'Đen';
        $('.blue').css('border-color', 'rgb(220, 220, 220)');
        $('.yellow').css('border-color', 'rgb(220, 220, 220)');
        $('.red').css('border-color', 'rgb(220, 220, 220)');
        $('.white').css('border-color', 'rgb(220, 220, 220)');
    });
    $('.blue').click(function(){
        $(this).css('border-color', 'gray');
        lastColor = 'Xanh';
        $('.black').css('border-color', 'rgb(220, 220, 220)');
        $('.yellow').css('border-color', 'rgb(220, 220, 220)');
        $('.red').css('border-color', 'rgb(220, 220, 220)');
        $('.white').css('border-color', 'rgb(220, 220, 220)');
    });
    $('.yellow').click(function(){
        $(this).css('border-color', 'gray');
        lastColor = 'Vàng';
        $('.blue').css('border-color', 'rgb(220, 220, 220)');
        $('.black').css('border-color', 'rgb(220, 220, 220)');
        $('.red').css('border-color', 'rgb(220, 220, 220)');
        $('.white').css('border-color', 'rgb(220, 220, 220)');
    });
    $('.red').click(function(){
        $(this).css('border-color', 'gray');
        lastColor = 'Đỏ';
        $('.blue').css('border-color', 'rgb(220, 220, 220)');
        $('.yellow').css('border-color', 'rgb(220, 220, 220)');
        $('.black').css('border-color', 'rgb(220, 220, 220)');
        $('.white').css('border-color', 'rgb(220, 220, 220)');
    });
    $('.white').click(function(){
        $(this).css('border-color', 'gray');
        lastColor = 'Trắng';
        $('.blue').css('border-color', 'rgb(220, 220, 220)');
        $('.red').css('border-color', 'rgb(220, 220, 220)');
        $('.yellow').css('border-color', 'rgb(220, 220, 220)');
        $('.black').css('border-color', 'rgb(220, 220, 220)');
    });

    $('.icon-up').click(function(){
        var currentValue = parseInt($('.choose-number input').val());
        var newValue = currentValue + 1;
        $('.choose-number input').val(newValue);
    });
    $('.icon-down').click(function(){
        var currentValue = parseInt($('.choose-number input').val());
        var newValue = currentValue - 1;
        if(newValue > 0){
            $('.choose-number input').val(newValue);
        }
    });

    $('.detail-favourite').click(function(){
        var idtk = $('.account-check').attr('value');
        if(idtk == ""){
            window.location.href = "./Login/index.php";
        }
        else{
            $('.detail-favourite img').attr('src', './images/icon/heart-fill.png');
            var idhh = $(this).attr('value');
            $.ajax({
                type: "POST",
                url: "./PageManager/process/sanphamyeuthich/sanphamyeuthichAct.php?reqact=addDetail", 
                data: { id_tk: idtk, id_hh: idhh},
                success: function(response){
                    location.reload();
                }
            });
        }
    });

    $('.add-cart-detail').click(function(){
        var idtk = $('.account-check').attr('value');
        if(idtk == ""){
            window.location.href = "./Login/index.php";
        }
        else{
            var quantity = $('#number-detail').val();
            var idhh = $(this).attr('value');
            $.ajax({
                type: "POST",
                url: "./PageManager/process/giohangct/giohangCTAct.php?reqact=addCartDetail", 
                data: { quantityA: quantity, idhhA: idhh, idtkA: idtk, lastSizeA: lastSize, lastColorA: lastColor},
                success: function(response){
                    window.location.href = "index.php?request=cart";
                }
            });
        }
    });

    $('.buy-right-now').click(function(){
        var idtk = $('.account-check').attr('value');
        if(idtk == ""){
            window.location.href = "./Login/index.php";
        }
        else{
            var quantity = $('#number-detail').val();
            var idhh = $(this).attr('value');
            $.ajax({
                type: "POST",
                url: "./PageManager/process/giohangct/giohangCTAct.php?reqact=addCartDetail", 
                data: { quantityA: quantity, idhhA: idhh, idtkA: idtk, lastSizeA: lastSize, lastColorA: lastColor},
                success: function(response){
                    window.location.href = "index.php?request=checkout";
                }
            });
        }
    });

    // cart
    $('.item-quantity-left').click(function(){
        var input = $(this).siblings('input');
        var current = (input.val() - 1);
        var idghct = $(this).attr('value');
        var itemQuantityLeft = $(this);
        var cart = $('.cart-number-title');
        var cartSum = parseInt(cart.text());
        cartSum--;

        var tongphu = $('.extra-money').text();
        var tongcong = $('.total-money').text();
        var tongphuInt = parseInt(tongphu.replace(/[^\d]/g, ''));
        var tongcongInt = parseInt(tongcong.replace(/[^\d]/g, ''));
        var cost = $(this).closest('.item-quantity').siblings('.item-name').find('.cost-product-cart').text();
        var costInt = parseInt(cost.replace(/[^\d]/g, ''));

        tongphuInt -= costInt;
        tongcongInt -= costInt;
        if(current > 0){
            input.val(current); 

            $.ajax({
                type: "POST",
                url: "./PageManager/process/giohangct/giohangCTAct.php?reqact=updateSL", 
                data: { currentQ: current, id_ghct: idghct},
                success: function(response){
                    // location.reload();
                    itemQuantityLeft.closest('.item-quantity').siblings('.cost-x').find('.item-cost').text(response);
                    cart.text(cartSum);
                    $('.extra-money').text(tongphuInt.toLocaleString('vi', { style: 'currency', currency: 'VND' }));
                    $('.total-money').text(tongcongInt.toLocaleString('vi', { style: 'currency', currency: 'VND' }));
                }
            });
        }
    });
    $('.item-quantity-right').click(function(){
        var input = $(this).siblings('input');
        var current = (parseInt(input.val()) + 1);
        var idghct = $(this).attr('value');
        input.val(current); 
        var itemQuantityLeft = $(this);
        var cart = $('.cart-number-title');
        var cartSum = parseInt(cart.text());
        cartSum++;
        var tongphu = $('.extra-money').text();
        var tongcong = $('.total-money').text();
        var tongphuInt = parseInt(tongphu.replace(/[^\d]/g, ''));
        var tongcongInt = parseInt(tongcong.replace(/[^\d]/g, ''));
        var cost = $(this).closest('.item-quantity').siblings('.item-name').find('.cost-product-cart').text();
        var costInt = parseInt(cost.replace(/[^\d]/g, ''));

        tongphuInt += costInt;
        tongcongInt += costInt;
        $.ajax({
            type: "POST",
            url: "./PageManager/process/giohangct/giohangCTAct.php?reqact=updateSL", 
            data: { currentQ: current, id_ghct: idghct},
            success: function(response){
                // location.reload();
                itemQuantityLeft.closest('.item-quantity').siblings('.cost-x').find('.item-cost').text(response);
                cart.text(cartSum);
                $('.extra-money').text(tongphuInt.toLocaleString('vi', { style: 'currency', currency: 'VND' }));
                $('.total-money').text(tongcongInt.toLocaleString('vi', { style: 'currency', currency: 'VND' }));
            }
        });
    });

    $('#file-upload').change(function() {
        $('#form-update').submit();
    });

    $('.item-x').click(function(){
        var idghct = $(this).attr('value');
        $.ajax({
            type: "POST",
            url: "./PageManager/process/giohangct/giohangCTAct.php?reqact=delete", 
            data: { id_ghct: idghct},
            success: function(response){
                // alert.text(response); 
                location.reload();
            }
        });
    });

    $.ajax({
        url: './PageManager/process/giamgia/giamgiaAct.php?reqact=saleOf',
        type: 'GET',
        success: function(response){
            const data = JSON.parse(response);
            
            function updateCountdown() {
                const expirationTime = new Date(data.expirationTime).getTime();
                const currentTime = new Date().getTime();
                const timeRemaining = expirationTime - currentTime;

                const days = Math.floor(timeRemaining / (1000 * 60 * 60 * 24));
                const hours = Math.floor((timeRemaining % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((timeRemaining % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((timeRemaining % (1000 * 60)) / 1000);

                $('.day').html(days);
                $('.hour').html(hours);
                $('.minute').html(minutes);
                $('.second').html(seconds);

                if (timeRemaining <= 0) {
                    clearInterval(interval);
                }
            }

            updateCountdown();
            const interval = setInterval(updateCountdown, 1000);
        }
    });

    $('.code-discount button').click(function(){
        event.preventDefault();
        var code = $('.code-discount input').val();
        $.ajax({
            type: "POST",
            url: "./PageManager/process/giamgia/giamgiaAct.php?reqact=GetDiscount", 
            data: { codeDiscount: code},
            success: function(response){
                const data = JSON.parse(response);
                if(data.GIAMGIA == "NO"){
                    alert("Mã giảm giá không hợp lệ.");
                    $('.code-discount input').val("");
                }
                else{
                    var tongphu = $('.extra-money').html();
                    var numberTong = tongphu.replace(/[^\d]/g, '');
                    var number = parseInt(numberTong);
                    $('.total-money').html((number - (number * data.GIAMGIA / 100)).toLocaleString('vi', { style: 'currency', currency: 'VND' }));
                }
            }
        });
    });

    $('#form-go-to-checkout').submit(function(event){
        event.preventDefault();
        var tong = parseFloat($('.extra-money').html())
        if(tong <= 0){
            alert("Vui lòng thêm ít nhất một sản phẩm đến đến quá trình thanh toán.");
            window.location.href = "index.php?request=shop";
        }
        else{
            this.submit();
        }
    });

    // Order
    $('.order-menu > div').each(function(){
        $(this).click(function(){
            $('.order-menu > div').css('border-color', 'white');
            $('.order-menu > div').css('color', 'black');
            
            $(this).css('border-color', 'red');
            $(this).css('color', 'red');

            var value = $(this).attr('value');
            $('.container-order').load('./orderLoad.php?value=' + value, function(){
                // $('.toCall-update .mySelect').select2();
            });
        });
    });

    $('.search-order input').keypress(function(event) {
        if (event.which === 13) { 
            event.preventDefault();
            var value = $('.search-order input').val();
            window.location.href = "index.php?request=yourOrder&search="+ value;
        }
    });

    $('.buy-again').click(function(){
        var id = $(this).attr('value');
        var slip = id.split(" ");
        var iddb = slip[0];
        var idtk = slip[1];
        $.ajax({
            type: "POST",
            url: "./PageManager/process/giohangct/giohangCTAct.php?reqact=addAgain&idtk=" + idtk, 
            data: { iddbA: iddb},
            success: function(response){
                window.location.href = "index.php?request=cart";
            }
        });
    });

});