
(function ($) {
    "use strict";


    /*==================================================================
    [ Focus Contact2 ]*/
    $('.input100').each(function(){
        $(this).on('blur', function(){
            if($(this).val().trim() != "") {
                $(this).addClass('has-val');
            }
            else {
                $(this).removeClass('has-val');
            }
        })    
    })
  
  
    /*==================================================================
    [ Validate ]*/
    var input = $('.validate-input .input100');
    
    $('.validate-form').on('submit',function(event){
        event.preventDefault(); 
        var check = true;

        for(var i=0; i<input.length; i++) {
            if(validate(input[i]) == false){
                showValidate(input[i]);
                check=false;
            }
        }

        // Kiểm tra xác nhận mật khẩu
        var password = $('#password').val();
        var confirmPassword = $('#confirmPassword').val();

        if (password != confirmPassword) {
            showValidate($('#confirmPassword'));
            check = false;
        }

        if (check) {
            var username = $('#username').val();
            var xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    var data = JSON.parse(this.responseText);
                    var res = data.RES;
                    if(res == 1){
                        $('.validate-form')[0].submit(); 
                    }
                    else{
                        $('.div-username').attr('data-validate', 'Username does exist');
                        showValidate($('#username'));
                    }
                }
            };
            xhttp.open("GET", "./signupLoad.php?req=checkUsername&username=" + username, true);
            xhttp.send();
        }
    });


    $('.validate-form .input100').each(function(){
        $(this).focus(function(){
           hideValidate(this);
        });
    });

    function validate (input) {
        if($(input).attr('type') == 'email' || $(input).attr('name') == 'email') {
            if($(input).val().trim().match(/^([a-zA-Z0-9_\-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([a-zA-Z0-9\-]+\.)+))([a-zA-Z]{1,5}|[0-9]{1,3})(\]?)$/) == null) {
                return false;
            }
        }
        else {
            if($(input).val().trim() == ''){
                return false;
            }
        }
    }

    function showValidate(input) {
        var thisAlert = $(input).parent();

        $(thisAlert).addClass('alert-validate');
    }

    function hideValidate(input) {
        var thisAlert = $(input).parent();

        $(thisAlert).removeClass('alert-validate');
    }
    
    $('.create-account').click(function(){
        window.location.href = './signup.php';
    });
    $('.login-account').click(function(){
        window.location.href = './index.php';
    });

    /*loader */
    $(window).on("load", function() {
        const loader = $(".loader");
    
        loader.addClass("loader--hidden");
    
        loader.on("transitionend", function() {
            loader.remove();
        });
    });

})(jQuery);