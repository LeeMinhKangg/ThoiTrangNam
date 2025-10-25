<?php 
    require '../../database-query/nhacungungCls.php';
    require '../../database-query/hanghoaCls.php';
    require '../../database-query/doncungungCls.php';
    if(isset($_GET['reqact'])){
        $requsetAction = $_GET['reqact'];
        switch ($requsetAction){
            case 'addnew':
                $tennhacungung = $_POST['tennhacungung'];
                $diachi = $_POST['diachi'];
                $sodienthoai = $_POST['sodienthoai'];
                $quocgia = $_POST['quocgia'];
                $email = $_POST['email'];
                if (isset($_FILES['fileimage']['tmp_name'])) {
                    $hinhanh = $_FILES['fileimage']['tmp_name'];
                    $hinhanh = base64_encode(file_get_contents(addslashes($hinhanh)));
                } else {
                    echo 'Tải file lên';
                }
                
                $nhacungung = new Nhacungung();
                $rs = $nhacungung->NhacungungAdd($tennhacungung,$diachi,$sodienthoai,$quocgia,$email,$hinhanh);
                if($rs){
                    header('location:../../index.php?request=nhacungungView&result=ok');
                }else{
                    header('location:../../index.php?request=nhacungungView&result=notok');
                }
                break;
            case 'nhacungungDel':
                $idncu = $_GET['idncu'];
                $nhacungung = new Nhacungung();
                $doncungung = new Doncungung();
                $list_dcu = $doncungung->DoncungungGetbyIdNCU($idncu);
                if(count($list_dcu) > 0){
                    echo '<script>';
                    echo 'if (confirm("Nhà cung ứng đã cung ứng đơn cung ứng không thể xóa!")) {';
                    echo '  window.location.href="../../index.php?request=nhacungungView&result=notok";'; 
                    echo '}else{';
                    echo '  window.location.href="../../index.php?request=nhacungungView&result=notok";';
                    echo '}';
                    echo '</script>';
                }
                else{
                    $rs = $nhacungung->NhacungungDelete($idncu);
                    if($rs){
                        header('location:../../index.php?request=nhacungungView&result=ok');
                    }else{
                        header('location:../../index.php?request=nhacungungView&result=notok');
                    }    
                }
                 
                break;
            case 'nhacungungUp':
                $idncu = $_GET['idncu'];
                $tennhacungung = $_POST['tennhacungung'];
                $diachi = $_POST['diachi'];
                $sodienthoai = $_POST['sodienthoai'];
                $quocgia = $_POST['quocgia'];
                $email = $_POST['email'];
                $nhacungung = new Nhacungung();
                $obj = $nhacungung->NhacungungGetbyId($idncu);
                if ($_FILES['fileimage']['error'] == 0) {
                    $hinhanh = $_FILES['fileimage']['tmp_name'];
                    $hinhanh = base64_encode(file_get_contents(addslashes($hinhanh)));
                } else {
                    $hinhanh = $obj->HINHANH;
                }

                $rs = $nhacungung->NhacungungUpdate($tennhacungung,$diachi,$sodienthoai,$quocgia,$email,$hinhanh,$idncu);
                if($rs){
                    header('location:../../index.php?request=nhacungungView&result=ok');
                }else{
                    header('location:../../index.php?request=nhacungungView&result=notok');
                }
                break;
                
            default :
                header('location:../../index.php?request=nhacungungView');
                break;
        }
    }else{
        header('location:../../index.php?request=nhacungungView');
    }
?>