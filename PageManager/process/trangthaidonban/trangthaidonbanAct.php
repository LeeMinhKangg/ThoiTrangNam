<?php 
    require '../../database-query/trangthaidonbanCls.php';
    if(isset($_GET['reqact'])){
        $requsetAction = $_GET['reqact'];
        switch ($requsetAction){
            case 'addnew':
                $matrangthai = $_POST['matrangthai'];
                $tentrangthai = $_POST['tentrangthai'];
                $mota = $_POST['mota'];

                $trangthaidonban = new TrangthaiDB();
                $gettrangthai = $trangthaidonban->TrangthaiDBGetbyCode($matrangthai);
                if($gettrangthai != null){
                    echo '<script>';
                    echo 'if (confirm("Mã trạng thái không được trùng!")) {';
                    echo '  window.location.href="../../index.php?request=trangthaidonbanView&result=notok";'; 
                    echo '}else{';
                    echo '  window.location.href="../../index.php?request=trangthaidonbanView&result=notok";';
                    echo '}';
                    echo '</script>';
                }
                else{
                    $rs = $trangthaidonban->TrangthaiDBAdd($matrangthai,$tentrangthai,$mota);
                    if($rs){
                        header('location:../../index.php?request=trangthaidonbanView&result=ok');
                    }else{
                        header('location:../../index.php?request=trangthaidonbanView&result=notok');
                    }
                }

                break;
            case 'thuonghieuDel':
                $idth = $_GET['idth'];
                $thuonghieu = new Thuonghieu();
                $hanghoa = new Sanpham();

                $list_sanpham = $hanghoa->SanphamOfThuonghieu($idth);
                if(count($list_sanpham) > 0){
                    echo '<script>';
                    echo 'if (confirm("Thương hiệu đã được sử dụng cho hàng hóa không thể xóa!")) {';
                    echo '  window.location.href="../../index.php?request=thuonghieuView&result=notok";'; 
                    echo '}else{';
                    echo '  window.location.href="../../index.php?request=thuonghieuView&result=notok";';
                    echo '}';
                    echo '</script>';
                }
                else{
                    $rs = $thuonghieu->ThuonghieuDelete($idth);
                    if($rs){
                        header('location:../../index.php?request=thuonghieuView&result=ok');
                    }else{
                        header('location:../../index.php?request=thuonghieuView&result=ok');
                    }
                }       
                break;
            case 'thuonghieuUp':
                $idth = $_GET['idth'];
                $tenthuonghieu = $_POST['tenthuonghieu'];
                $mota = $_POST['mota'];
                $ngaythanhlap = $_POST['ngaythanhlap'];
                $quocgia = $_POST['quocgia'];

                $thuonghieu = new Thuonghieu();
                $obj = $thuonghieu->ThuonghieuGetbyId($idth);
                if ($_FILES['fileimage']['error'] == 0) {
                    $hinhanh = $_FILES['fileimage']['tmp_name'];
                    $hinhanh = base64_encode(file_get_contents(addslashes($hinhanh)));
                } else {
                    $hinhanh = $obj->HINHANH;
                }
                
                $rs = $thuonghieu->ThuonghieuUpdate($tenthuonghieu,$mota,$ngaythanhlap,$quocgia,$hinhanh, $idth);
                if($rs){
                    header('location:../../index.php?request=thuonghieuView&result=ok');
                }else{
                    header('location:../../index.php?request=thuonghieuView&result=notok');
                }
                break;
                
            default :
                header('location:../../index.php?request=thuonghieuView');
                break;
        }
    }else{
        header('location:../../index.php?request=thuonghieuView');
    }
?>