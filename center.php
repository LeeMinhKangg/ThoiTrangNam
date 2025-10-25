<?php 
    if(isset($_GET['request'])){
        $request = $_GET['request'];
        switch($request){
            case 'shop':
                require './shop.php';
                break;
            case 'cart':
                require './cart.php';
                break;
            case 'yourAccount':
                require './profile.php';
                break;
            case 'checkout':
                require './checkout.php';
                break;
            case 'detail':
                require './detail.php';
                break;
            case 'yourOrder':
                require './order.php';
                break;
        }
    }
    else{
        require './default.php';
    }
?>