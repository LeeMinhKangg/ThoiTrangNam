<?php 
    require '../../database-query/chucvuCls.php';
    require '../../database-query/nhanvienCls.php';
    if(isset($_GET['reqact'])){
        $requsetAction = $_GET['reqact'];
        switch ($requsetAction){
            case 'addnew':
                $tenchucvu = $_POST['tenchucvu'];
                $mota = $_POST['mota'];
                $trangthai = $_POST['trangthai'];
                if($trangthai == 'conapdung'){
                    $status = true;
                }else{
                    $status = false;
                }
                $luongcoban = $_POST['luongcoban'];
                
                $chucvu = new Chucvu();

                $rs = $chucvu->ChucvuAdd($tenchucvu,$mota,$status,$luongcoban);
                if($rs){
                    header('location:../../index.php?request=chucvuView&result=ok');
                }else{
                    header('location:../../index.php?request=chucvuView&result=notok');
                }
                break;
            case 'chucvuDel':
                $idcv = $_GET['idcv'];
                $chucvu = new Chucvu();
                $nhanvien = new Nhanvien();

                $list_nhanvien = $nhanvien->NhanvienOfChucvu($idcv);
                if(count($list_nhanvien) > 0){
                    echo '<script>';
                    echo 'if (confirm("Chức vụ đã có nhân viên không thể xóa!")) {';
                    echo '  window.location.href="../../index.php?request=chucvuView&result=notok";'; 
                    echo '}else{';
                    echo '  window.location.href="../../index.php?request=chucvuView&result=notok";';
                    echo '}';
                    echo '</script>';
                }
                else{
                    $rs = $chucvu->ChucvuDelete($idcv);
                    if($rs){
                        header('location:../../index.php?request=chucvuView&result=ok');
                    }else{
                        header('location:../../index.php?request=chucvuView&result=ok');
                    }
                }       
                break;
            case 'chucvuUp':
                $idcv = $_GET['idcv'];
                $tenchucvu = $_POST['tenchucvu'];
                $mota = $_POST['mota'];
                $trangthai = $_POST['trangthai'];
                if($trangthai == 'conapdung'){
                    $status = true;
                }else{
                    $status = false;
                }
                $luongcoban = $_POST['luongcoban'];

                $chucvu = new Chucvu();
                $obj = $chucvu->ChucvuGetbyId($idcv);
                
                $rs = $chucvu->ChucvuUpdate($tenchucvu,$mota,$status,$luongcoban, $idcv);
                if($rs){
                    header('location:../../index.php?request=chucvuView&result=ok');
                }else{
                    header('location:../../index.php?request=chucvuView&result=notok');
                }
                break;
                
            default :
                header('location:../../index.php?request=chucvuView');
                break;
        }
    }else{
        header('location:../../index.php?request=chucvuView');
    }
?>