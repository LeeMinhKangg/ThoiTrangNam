<?php 
    session_start();
    require '../../database-query/khachhangCls.php';
    require '../../database-query/donbanCls.php';
    require '../../database-query/congnoCls.php';
    require '../../database-query/taikhoanKhachhangCls.php';
    if(isset($_GET['reqact'])){
        $requsetAction = $_GET['reqact'];
        switch ($requsetAction){
            case 'addnew':
                $tenkhachhang = $_POST['tenkhachhang'];
                $gioitinh = $_POST['gioitinh'];
                if($gioitinh == 'nam'){
                    $sex = true;
                }else{
                    $sex = false;
                }
                $ngaysinh = $_POST['ngaysinh'];
                $sodienthoai = $_POST['sodienthoai'];
                $diachi = $_POST['diachi'];
                if (isset($_FILES['fileimage']['tmp_name'])) {
                    $hinhanh = $_FILES['fileimage']['tmp_name'];
                    $hinhanh = base64_encode(file_get_contents(addslashes($hinhanh)));
                } else {
                    echo 'Tải file lên';
                }
                $loaikh = 0;
                
                $khachhang = new Khachhang();
                $rs = $khachhang->KhachhangAdd($tenkhachhang,$sex,$ngaysinh,$sodienthoai,$diachi,$hinhanh, $loaikh);
                if($rs){
                    header('location:../../index.php?request=khachhangView&result=ok');
                }else{
                    header('location:../../index.php?request=khachhangView&result=notok');
                }
                break;
            case 'khachhangDel':
                $idkh = $_GET['idkh'];
                $khachhang = new Khachhang();
                $congno = new Congno();
                $donban = new Donban();
                $list_congno = $congno->CongnoGetbyIdKhachhang($idkh);
                $list_donban = $donban->DonbanSearchByKhachhang($idkh);
                if(count($list_congno) > 0){
                    echo '<script>';
                    echo 'if (confirm("Khách hàng vẫn còn nợ không thể xóa!")) {';
                    echo '  window.location.href="../../index.php?request=khachhangView&result=notok";'; 
                    echo '}else{';
                    echo '  window.location.href="../../index.php?request=khachhangView&result=notok";';
                    echo '}';
                    echo '</script>';
                }
                else if(count($list_donban) > 0){
                    echo '<script>';
                    echo 'if (confirm("Khách hàng đã có trong hóa đơn bán không thể xóa!")) {';
                    echo '  window.location.href="../../index.php?request=khachhangView&result=notok";'; 
                    echo '}else{';
                    echo '  window.location.href="../../index.php?request=khachhangView&result=notok";';
                    echo '}';
                    echo '</script>';
                }
                else{
                    $rs = $khachhang->KhachhangDelete($idkh);
                    if($rs){
                        header('location:../../index.php?request=khachhangView&result=ok');
                    }else{
                        header('location:../../index.php?request=khachhangView&result=notok');
                    } 
                }
                  
                break;
            case 'khachhangUp':
                $idkh = $_GET['idkh'];
                $tenkhachhang = $_POST['tenkhachhang'];
                $gioitinh = $_POST['gioitinh'];
                if($gioitinh == 'nam'){
                    $sex = true;
                }else{
                    $sex = false;
                }
                $ngaysinh = $_POST['ngaysinh'];
                $sodienthoai = $_POST['sodienthoai'];
                $diachi = $_POST['diachi'];
                $khachhang = new Khachhang();
                $obj = $khachhang->KhachhangGetbyId($idkh);
                if ($_FILES['fileimage']['error'] == 0) {
                    $hinhanh = $_FILES['fileimage']['tmp_name'];
                    $hinhanh = base64_encode(file_get_contents(addslashes($hinhanh)));
                } else {
                    $hinhanh = $obj->HINHANH;
                }
                $loaikh = 0;

                $rs = $khachhang->KhachhangUpdate($tenkhachhang,$sex,$ngaysinh,$sodienthoai,$diachi,$hinhanh,$loaikh,$idkh);
                if($rs){
                    header('location:../../index.php?request=khachhangView&result=ok');
                }else{
                    header('location:../../index.php?request=khachhangView&result=notok');
                }
                break;
            case 'profileUpdate':
                if ($_FILES['fileInput']['error'] === UPLOAD_ERR_OK) {
                    $username = $_SESSION['USERNAME'];
                    $taikhoan = new TaikhoanKH();
                    $khachhang = new Khachhang();
                    $gettaikhoan = $taikhoan->TaikhoanKHGetbyUsername($username);
                    $getkhachhang = $khachhang->KhachhangGetbyId($gettaikhoan->ID_KH);

                    $hinhanh = $_FILES['fileInput']['tmp_name'];
                    $hinhanh = base64_encode(file_get_contents(addslashes($hinhanh)));

                    $resTK = $taikhoan->TaikhoanKHUpdateAvatar($hinhanh, $gettaikhoan->ID_TK);
                    $resKH = $khachhang->KhachhangUpdateHinhanh($hinhanh, $getkhachhang->ID_KH);

                    if($resTK && $resKH){
                        header('location:../../../index.php?request=yourAccount&result=ok');
                    }else{
                        header('location:../../../index.php?request=yourAccount&result=notok');
                    }

                } else {
                    $username = $_SESSION['USERNAME'];
                    $taikhoan = new TaikhoanKH();
                    $khachhang = new Khachhang();
                    $gettaikhoan = $taikhoan->TaikhoanKHGetbyUsername($username);
                    $getkhachhang = $khachhang->KhachhangGetbyId($gettaikhoan->ID_KH);

                    $hoten = $_POST['hoten'];
                    $email = $_POST['email'];
                    $sdt = $_POST['sdt'];
                    $diachi = $_POST['diachi'];
                    $gioitinh = $_POST['gioitinh'];
                    if($gioitinh == 'nam'){
                        $sex = 1;
                    }
                    else if($gioitinh == 'nu'){
                        $sex = 0;
                    }
                    else{
                        $sex = null;
                    }
                    $ngaysinh = $_POST['ngaysinh'];

                    $resKH = $khachhang->KhachhangUpdate($hoten,$sex,$ngaysinh,$sdt,$diachi,null,1,$getkhachhang->ID_KH);
                    $resTK = $taikhoan->TaikhoanKHUpdateEmail($email,$gettaikhoan->ID_TK);

                    if($resKH && $resTK){
                        header('location:../../../index.php?request=yourAccount&result=ok');
                    }else{
                        header('location:../../../index.php?request=yourAccount&result=notok');
                    }
                }
                break;
                
            default :
                header('location:../../index.php?request=khachhangView');
                break;
        }
    }else{
        header('location:../../index.php?request=khachhangView');
    }
?>