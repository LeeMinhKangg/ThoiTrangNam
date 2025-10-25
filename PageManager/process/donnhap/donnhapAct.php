<?php 
    require '../../database-query/doncungungCls.php';
    require '../../database-query/doncungungCTCls.php';
    if(isset($_GET['reqact'])){
        $requsetAction = $_GET['reqact'];
        switch ($requsetAction){
            case 'donnhapDel':
                $iddn = $_GET['iddn'];
                $donnhap = new Doncungung();
                $donnhapct = new DoncungungCT();

                $list_dnct = $donnhapct->DoncungungCTGetbyIdDCU($iddn);
                foreach($list_dnct as $dnct){
                    $res = $donnhapct->DoncungungCTDelete($dnct->ID_DCUCT);
                }
                $rs = $donnhap->DoncungungDelete($iddn);
                if($rs){
                    header('location:../../index.php?request=donnhapView&result=ok');
                }else{
                    header('location:../../index.php?request=donnhapView&result=ok');
                }     
                break;
            case 'donnhapUp':
                $iddn = $_GET['iddn'];
                $idnhacungung = $_POST['nhacungung'];
                $idnhanvien = $_POST['nhanvien'];
                $idthue = $_POST['thue'];

                $ngaycungung = $_POST['ngaycungung'];
                $tongtienhang = $_POST['tongtienhang'];
                $tongcong = $_POST['tongcong'];

                $maso = $_POST['maso'];
                $tienthue = $_POST['tienthue'];

                $donnhap = new Doncungung();
                $rs = $donnhap->DoncungungUpdate($maso,$ngaycungung,$tongtienhang,$tienthue,$tongcong,$idnhacungung,$idnhanvien,null,$idthue,$iddn);
                if($rs){
                    header('location:../../index.php?request=donnhapView&result=ok');
                }else{
                    header('location:../../index.php?request=donnhapView&result=notok');
                }
                break;
                
            default :
                header('location:../../index.php?request=donnhapView');
                break;
        }
    }else{
        header('location:../../index.php?request=donnhapView');
    }
?>