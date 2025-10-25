<?php 
    require '../../database-query/doncungungctCls.php';
    require '../../database-query/doncungungCls.php';
    require '../../database-query/nhacungungCls.php';
    require '../../database-query/thueCls.php';
    require '../../database-query/phanloaiCls.php';
    require '../../database-query/hanghoaCls.php';
    if(isset($_GET['req'])){
        $requsetAction = $_GET['req'];
        switch ($requsetAction){
            case 'selectNCU':
                $idnhacungung = $_GET['idnhacungung'];
                $nhacungung = new Nhacungung();
                $getncu = $nhacungung->NhacungungGetbyId($idnhacungung);
                echo json_encode(array("DIACHI" => $getncu->DIACHI));
                
                break;
            case 'selectThue':
                $idthue = $_GET['idthue'];
                $thue = new Thue();           
                $tongtienhang = $_GET['tongtienhang'];

                $getthue = $thue->ThueGetbyId($idthue);
                $tienthue = $tongtienhang * $getthue->TYLE / 100;
                $tongcong = $tongtienhang + $tienthue;
                echo json_encode(array("TIENTHUE" => $tienthue, "TONGCONG" => $tongcong));
                break;
            default :
                header('location:../../index.php?request=donnhapView');
                break;
        }
    }else{
        header('location:../../index.php?request=donnhapView');
    }
?>