<?php 
    session_start();
    require '../../database-query/phanquyenCls.php';
    require '../../database-query/taikhoanCls.php';
    $req = $_GET['req'];
    switch($req){
        case 'system':
            if(isset($_SESSION['ADMIN'])){
                echo 'admin';
            }
            else{
                echo 'user';
            }
            break;
        case 'statistics':
            if(isset($_SESSION['ADMIN'])){
                echo 'admin';
            }
            else{
                $taikhoan = new Taikhoan();
                $phanquyen = new Phanquyen();
                $gettk = $taikhoan->TaikhoanGetbyUsername($_SESSION['USER']);
                $getpq = $phanquyen->PhanquyenGetbyId($gettk->ID_PQ);
                if($getpq->MAQUYENQL == 'qltk'){
                    echo 'qltk';
                }
                else{
                    echo 'user';
                }
            }
            break;
        case 'document':
            if(isset($_SESSION['ADMIN'])){
                echo 'admin';
            }
            else{
                $taikhoan = new Taikhoan();
                $phanquyen = new Phanquyen();
                $gettk = $taikhoan->TaikhoanGetbyUsername($_SESSION['USER']);
                $getpq = $phanquyen->PhanquyenGetbyId($gettk->ID_PQ);
                if($getpq->MAQUYENQL == 'qllhd'){
                    echo 'qllhd';
                }
                else{
                    echo 'user';
                }
            }
            break;
        case 'data':
            if(isset($_SESSION['ADMIN'])){
                echo 'admin';
            }
            else{
                $taikhoan = new Taikhoan();
                $phanquyen = new Phanquyen();
                $gettk = $taikhoan->TaikhoanGetbyUsername($_SESSION['USER']);
                $getpq = $phanquyen->PhanquyenGetbyId($gettk->ID_PQ);
                if($getpq->MAQUYENQL == 'qlkh'){
                    echo 'qlkh';
                }
                else if($getpq->MAQUYENQL == 'qlnv'){
                    echo 'qlnv';
                }
                else if($getpq->MAQUYENQL == 'qlhh'){
                    echo 'qlhh';
                }
                else if($getpq->MAQUYENQL == 'qltgg'){
                    echo 'qltgg';
                }
                else{
                    echo 'user';
                }
            }

            break;
    }
    
?>