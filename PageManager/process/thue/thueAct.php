<?php 
    require '../../database-query/thueCls.php';
    require '../../database-query/doncungungCls.php';
    require '../../database-query/donbanCls.php';
    if(isset($_GET['reqact'])){
        $requsetAction = $_GET['reqact'];
        switch ($requsetAction){
            case 'addnew':
                $tenthue = $_POST['tenthue'];
                $ngaybatdau = $_POST['ngaybatdau'];
                $trangthai = $_POST['trangthai'];
                if($trangthai == 'conapdung'){
                    $status = true;
                }else{
                    $status = false;
                }
                $tyle = $_POST['tyle'];
                $mota = $_POST['mota'];
                
                $thue = new Thue();
                $rs = $thue->ThueAdd($tenthue,$ngaybatdau,$status,$tyle,$mota);
                if($rs){
                    header('location:../../index.php?request=thueView&result=ok');
                }else{
                    header('location:../../index.php?request=thueView&result=notok');
                }
                break;
            case 'thueDel':
                $idthue = $_GET['idthue'];
                $thue = new Thue();
                $donban = new Donban();
                $doncungung = new Doncungung();
                $list_db = $donban->DonbanGetbyIdThue($idthue);
                $list_dcu = $doncungung->DoncungungGetbyIdThue($idthue);
                if(count($list_db) > 0){
                    echo '<script>';
                    echo 'if (confirm("Thuế đã được áp dụng cho đơn bán không thể xóa!")) {';
                    echo '  window.location.href="../../index.php?request=thueView&result=notok";'; 
                    echo '}else{';
                    echo '  window.location.href="../../index.php?request=thueView&result=notok";';
                    echo '}';
                    echo '</script>';
                }
                else if(count($list_dcu) > 0){
                    echo '<script>';
                    echo 'if (confirm("Thuế đã được áp dụng cho đơn cung ứng không thể xóa!")) {';
                    echo '  window.location.href="../../index.php?request=thueView&result=notok";'; 
                    echo '}else{';
                    echo '  window.location.href="../../index.php?request=thueView&result=notok";';
                    echo '}';
                    echo '</script>';
                }
                else{
                    $rs = $thue->ThueDelete($idthue);
                    if($rs){
                        header('location:../../index.php?request=thueView&result=ok');
                    }else{
                        header('location:../../index.php?request=thueView&result=notok');
                    }    
                }
                 
                break;
            case 'thueUp':
                $idthue = $_GET['idthue'];
                $tenthue = $_POST['tenthue'];
                $ngaybatdau = $_POST['ngaybatdau'];
                $trangthai = $_POST['trangthai'];
                if($trangthai == 'conapdung'){
                    $status = true;
                }else{
                    $status = false;
                }
                $tyle = $_POST['tyle'];
                $mota = $_POST['mota'];

                $thue = new Thue();
                $rs = $thue->ThueUpdate($tenthue,$ngaybatdau,$status,$tyle,$mota,$idthue);
                if($rs){
                    header('location:../../index.php?request=thueView&result=ok');
                }else{
                    header('location:../../index.php?request=thueView&result=notok');
                }
                break;
                
            default :
                header('location:../../index.php?request=thueView');
                break;
        }
    }else{
        header('location:../../index.php?request=thueView');
    }
?>