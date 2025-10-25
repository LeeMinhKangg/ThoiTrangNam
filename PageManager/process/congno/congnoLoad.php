<?php 
    require '../../database-query/congnoCls.php';
    if(isset($_GET['req'])){
        $requsetAction = $_GET['req'];
        switch ($requsetAction){
            case 'changeTT':
                $sotienno = $_GET['sotienno'];
                $sotientra = $_GET['sotientra'];
                $conlai = $sotienno - $sotientra;
                echo json_encode(array("CONLAI" => $conlai));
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
                header('location:../../index.php?request=congnoView');
                break;
        }
    }else{
        header('location:../../index.php?request=congnoView');
    }
?>