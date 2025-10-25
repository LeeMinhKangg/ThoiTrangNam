<?php 
    require '../../database-query/phanloaiCls.php';
    require '../../database-query/hanghoaCls.php';
    if(isset($_GET['reqact'])){
        $requsetAction = $_GET['reqact'];
        switch ($requsetAction){
            case 'addnew':
                $tenphanloai = $_POST['tenphanloai'];
                $mota = $_POST['mota'];
                if (isset($_FILES['fileimage']['tmp_name'])) {
                    $hinhanh = $_FILES['fileimage']['tmp_name'];
                    $hinhanh = base64_encode(file_get_contents(addslashes($hinhanh)));
                } else {
                    echo 'Tải file lên';
                }
               
                $phanloai = new Phanloai();
                $rs = $phanloai->PhanloaiAdd($tenphanloai,$mota,$hinhanh);
                if($rs){
                    header('location:../../index.php?request=phanloaiView&result=ok');
                }else{
                    header('location:../../index.php?request=phanloaiView&result=notok');
                }
                break;
            case 'phanloaiDel':
                $idpl = $_GET['idpl'];
                $phanloai = new Phanloai();
                $hanghoa = new Sanpham();

                $list_sanpham = $hanghoa->SanphamOfPhanloai($idpl);
                if(count($list_sanpham) > 0){
                    echo '<script>';
                    echo 'if (confirm("Phân loại đã được sử dụng cho hàng hóa không thể xóa!")) {';
                    echo '  window.location.href="../../index.php?request=phanloaiView&result=notok";'; 
                    echo '}else{';
                    echo '  window.location.href="../../index.php?request=phanloaiView&result=notok";';
                    echo '}';
                    echo '</script>';
                }
                else{
                    $rs = $phanloai->PhanloaiDelete($idpl);
                    if($rs){
                        header('location:../../index.php?request=phanloaiView&result=ok');
                    }else{
                        header('location:../../index.php?request=phanloaiView&result=notok');
                    }
                }       
                break;
            case 'phanloaiUp':
                $idpl = $_GET['idpl'];
                $tenphanloai = $_POST['tenphanloai'];
                $mota = $_POST['mota'];

                $phanloai = new Phanloai();
                $obj = $phanloai->PhanloaiGetbyId($idpl);
                if ($_FILES['fileimage']['error'] == 0) {
                    $hinhanh = $_FILES['fileimage']['tmp_name'];
                    $hinhanh = base64_encode(file_get_contents(addslashes($hinhanh)));
                } else {
                    $hinhanh = $obj->HINHANH;
                }
                
                $rs = $phanloai->PhanloaiUpdate($tenphanloai, $mota, $hinhanh, $idpl);
                if($rs){
                    header('location:../../index.php?request=phanloaiView&result=ok');
                }else{
                    header('location:../../index.php?request=phanloaiView&result=notok');
                }
                break;
                
            default :
                header('location:../../index.php?request=phanloaiView');
                break;
        }
    }else{
        header('location:../../index.php?request=phanloaiView');
    }
?>