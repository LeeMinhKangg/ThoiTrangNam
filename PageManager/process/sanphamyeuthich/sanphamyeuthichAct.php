<?php 
    session_start();
    require '../../database-query/sanphamYeuthichCls.php';
    if(isset($_GET['reqact'])){
        $requsetAction = $_GET['reqact'];
        switch ($requsetAction){
            case 'addnew':
                $id_tk = $_POST['id_tk'];
                $id_sp = $_POST['id_sp'];
                $date = date('Y-m-d');
                $sanphamyeuthich  = new SanphamYT();
                $res = $sanphamyeuthich->SanphamYTAdd($date,$id_tk,$id_sp);
                break;
            case 'addDetail':
                $id_tk = $_POST['id_tk'];
                $id_hh = $_POST['id_hh'];
                $date = date('Y-m-d');
                $sanphamyeuthich  = new SanphamYT();
                $getspyt = $sanphamyeuthich->SanphamYTGetByIDTKAndIDSP($id_tk, $id_hh);
                if($getspyt == null){
                    $res = $sanphamyeuthich->SanphamYTAdd($date, $id_tk, $id_hh);
                }
                else{
                    $res = $sanphamyeuthich->SanphamYTDelete($getspyt->ID_SPYT);
                }
                break;
            case 'delete':
                $id_spyt = $_POST['id_spyt'];
                $sanphamyeuthich  = new SanphamYT();
                $res = $sanphamyeuthich->SanphamYTDelete($id_spyt);
                  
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
                if ($_FILES["fileInput"] > 0) {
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