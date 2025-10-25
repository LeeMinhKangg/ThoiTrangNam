<?php 
    require '../../database-query/donbanctCls.php';
    require '../../database-query/donbanCls.php';
    require '../../database-query/khachhangCls.php';
    require '../../database-query/thueCls.php';
    require '../../database-query/dongiabanCls.php';
    require '../../database-query/phanloaiCls.php';
    require '../../database-query/hanghoaCls.php';
    require '../../database-query/giamgiaCls.php';
    if(isset($_GET['req'])){
        $requsetAction = $_GET['req'];
        switch ($requsetAction){
            case 'selectGG':
                $idgg = $_GET['idgg'];
                $giamgia = new Giamgia();           
                $tongtienhang = $_GET['tongtienhang'];
                $tienthue = $_GET['tienthue'];
                $tienthanhtoan = $_GET['tienthanhtoan'];
                if($idgg == "default"){
                    $tiengiamgia = 0;
                    $tongcong = $tongtienhang + $tienthue;
                    $conlai = $tongcong - $tienthanhtoan;
                    echo json_encode(array("TIENGIAMGIA" => $tiengiamgia, "TONGCONG" => $tongcong, "CONLAI" => $conlai));
                }
                else{
                    $getgiamgia = $giamgia->GiamgiaGetbyId($idgg);
                    $tiengiamgia = $tongtienhang * $getgiamgia->TYLE / 100;
                    $tongcong = $tongtienhang + $tienthue - $tiengiamgia;
                    $conlai = $tongcong - $tienthanhtoan; 
                    echo json_encode(array("TIENGIAMGIA" => $tiengiamgia, "TONGCONG" => $tongcong, "CONLAI" => $conlai));
                }
                break;
            case 'selectThue':
                $idthue = $_GET['idthue'];
                $thue = new Thue();           
                $tongtienhang = $_GET['tongtienhang'];
                $tiengiamgia = $_GET['tiengiamgia'];
                $tienthanhtoan = $_GET['tienthanhtoan'];

                $getthue = $thue->ThueGetbyId($idthue);
                $tienthue = $tongtienhang * $getthue->TYLE / 100;
                $tongcong = $tongtienhang + $tienthue - $tiengiamgia;
                $conlai = $tongcong - $tienthanhtoan; 
                echo json_encode(array("TIENTHUE" => $tienthue, "TONGCONG" => $tongcong, "CONLAI" => $conlai));
                break;
            case 'changeTTT':
                $tienthanhtoan = $_GET['tienthanhtoan'];
                $tongcong = $_GET['tongcong'];
                $conlai = $tongcong - $tienthanhtoan;
                echo json_encode(array("CONLAI" => $conlai));
                break;
            default :
                header('location:../../index.php?request=donbanView');
                break;
        }
    }else{
        header('location:../../index.php?request=donbanView');
    }
?>