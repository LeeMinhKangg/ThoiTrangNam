<?php 
    require '../../database-query/giamgiaCls.php';
    require '../../database-query/donbanCls.php';
    if(isset($_GET['reqact'])){
        $requsetAction = $_GET['reqact'];
        switch ($requsetAction){
            case 'addnew':
                $tengiamgia = $_POST['tengiamgia'];
                $ngaybatdau = $_POST['ngaybatdau'];
                $ngayketthuc = $_POST['ngayketthuc'];
                $trangthai = $_POST['trangthai'];
                if($trangthai == 'conapdung'){
                    $status = true;
                }else{
                    $status = false;
                }
                $tyle = $_POST['tyle'];
                $mota = $_POST['mota'];
                
                $giamgia = new Giamgia();
                $rs = $giamgia->GiamgiaAdd($tengiamgia,$ngaybatdau,$ngayketthuc,$status,$tyle,$mota);
                if($rs){
                    header('location:../../index.php?request=giamgiaView&result=ok');
                }else{
                    header('location:../../index.php?request=giamgiaView&result=notok');
                }
                break;
            case 'giamgiaDel':
                $idgg = $_GET['idgg'];
                $giamgia = new Giamgia();
                $donban = new Donban();
                $list_donban = $donban->DonbanGetbyIdGG($idgg);
                if(count($list_donban) > 0){
                    echo '<script>';
                    echo 'if (confirm("Giảm giá đã áp dụng cho đơn bán không thể xóa!")) {';
                    echo '  window.location.href="../../index.php?request=giamgiaView&result=notok";'; 
                    echo '}else{';
                    echo '  window.location.href="../../index.php?request=giamgiaView&result=notok";';
                    echo '}';
                    echo '</script>';
                }
                else{
                    $rs = $giamgia->GiamgiaDelete($idgg);
                    if($rs){
                        header('location:../../index.php?request=giamgiaView&result=ok');
                    }else{
                        header('location:../../index.php?request=giamgiaView&result=ok');
                    }      
                }
                
                break;
            case 'giamgiaUp':
                $idgg = $_GET['idgg'];
                $tengiamgia = $_POST['tengiamgia'];
                $ngaybatdau = $_POST['ngaybatdau'];
                $ngayketthuc = $_POST['ngayketthuc'];
                $trangthai = $_POST['trangthai'];
                if($trangthai == 'conapdung'){
                    $status = true;
                }else{
                    $status = false;
                }
                $tyle = $_POST['tyle'];
                $mota = $_POST['mota'];

                $giamgia = new Giamgia();                
                $rs = $giamgia->GiamgiaUpdate($tengiamgia,$ngaybatdau,$ngayketthuc,$status,$tyle,$mota,$idgg);
                if($rs){
                    header('location:../../index.php?request=giamgiaView&result=ok');
                }else{
                    header('location:../../index.php?request=giamgiaView&result=notok');
                }
                break;
            case 'saleOf':
                $giamgia = new Giamgia();
                $expirationTime = ($giamgia->GiamgiaGetbyId(8))->NGAYKETTHUC;
                echo json_encode(array("expirationTime" => $expirationTime));
                break;
            case 'GetDiscount':
                $codeDiscount = $_POST['codeDiscount'];
                $giamgia = new Giamgia();

                $getgiamgia = $giamgia->GiamgiaSearchCode($codeDiscount);

                // echo json_encode(array("GIAMGIA" => "NO"));

                if($getgiamgia != null){
                    echo json_encode(array("GIAMGIA" => $getgiamgia->TYLE));
                }
                else{
                    echo json_encode(array("GIAMGIA" => "NO"));
                }
                break;
            default :
                header('location:../../index.php?request=giamgiaView');
                break;
        }
    }else{
        header('location:../../index.php?request=giamgiaView');
    }
?>