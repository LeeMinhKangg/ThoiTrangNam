<?php 
    session_start();
    require '../../database-query/luongCls.php';
    require '../../database-query/nhanvienCls.php';
    require '../../database-query/chucvuCls.php';
    require '../../database-query/chamcongCls.php';
    require '../../database-query/taikhoanCls.php';
    if(isset($_GET['req'])){
        $requsetAction = $_GET['req'];
        switch ($requsetAction){
            case 'select':
                $idnv = $_GET['idnv'];
                $nhanvien = new Nhanvien();
                $chucvu = new Chucvu();
                $nv = $nhanvien->NhanvienGetbyId($idnv);
                $cv = $chucvu->ChucvuGetbyId($nv->ID_CV);
                $luong = $cv->LUONGCOBAN;
                echo json_encode(array("LUONGCOBAN" => $luong));
                break;
            case 'conlai':
                $hour = $_GET['hour'];
                $luong = $_GET['luong'];
                $tienthieu = $hour*($luong / 240);   
                $conlai = $luong - $tienthieu;

                echo json_encode(array("CONLAI" => $conlai));
                break;
            case 'tongcong':
                $conlai = (float)$_GET['conlai'];
                $phucap = (float)$_GET['phucap'];
                $thuong = (float)$_GET['thuong'];
                $phat = (float)$_GET['phat'];
                $tongcong = $conlai + $phucap + $thuong - $phat;
                echo json_encode(array("TONGCONG" => $tongcong));

                break;   
            case 'changeThang':
                $thang = $_GET['thang'];
                $dateParts = explode("-", $thang);
                $month = $dateParts[1];
                $year = $dateParts[0]; 
                $luongcoban = (float)$_GET['luongcoban'];
                $thuong = (float)$_GET['thuong'];
                $phat = (float)$_GET['phat'];
                $phucap = (float)$_GET['phucap'];
                $idnv = $_GET['nhanvien']; 
                $chamcong = new Chamcong();
                $getchamcong = $chamcong->ChamCongGetbyThangNamAndIDNV2($month,$year,$idnv);
                if($getchamcong != null){
                    $songay = $getchamcong->SONGAY;
                }
                else{
                    $songay = 0;
                }        
                $songaythieu = 30 - $songay;
                $tienluongperngay = $luongcoban / 30;
                $tienthieu = $songaythieu * $tienluongperngay;
                $conlai = (int)($luongcoban - $tienthieu);
                $tongcong = (int)($conlai + $thuong + $phucap - $phat);

                echo json_encode(array("SONGAYTHIEU" => $songaythieu, "CONLAI" => $conlai, "TONGCONG" => $tongcong));

                break;
            case 'changeThuong':
                $thuong = (float)$_GET['thuong'];
                $conlai = (float)$_GET['conlai'];
                $phat = (float)$_GET['phat'];
                $phucap = (float)$_GET['phucap'];

                $tongcong = (int)($conlai + $thuong + $phucap - $phat);

                echo json_encode(array("TONGCONG" => $tongcong));

                break;
            case 'changePhat':
                $thuong = (float)$_GET['thuong'];
                $conlai = (float)$_GET['conlai'];
                $phat = (float)$_GET['phat'];
                $phucap = (float)$_GET['phucap'];

                $tongcong = (int)($conlai + $thuong + $phucap - $phat);

                echo json_encode(array("TONGCONG" => $tongcong));

                break;
            default :
                header('location:../../index.php?request=luongView');
                break;
        }
    }else{
        header('location:../../index.php?request=luongView');
    }
?>