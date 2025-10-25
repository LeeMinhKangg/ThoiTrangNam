<?php 
    require '../../database-query/nhanvienCls.php';
    require '../../database-query/thongkeCls.php';
    require '../../database-query/doncungungCls.php';
    require '../../database-query/luongCls.php';
    require '../../database-query/donbanCls.php';
    require '../../database-query/chamcongCls.php';
    require '../../database-query/taikhoanCls.php';
    if(isset($_GET['reqact'])){
        $requsetAction = $_GET['reqact'];
        switch ($requsetAction){
            case 'addnew':
                $tennhanvien = $_POST['tennhanvien'];
                $gioitinh = $_POST['gioitinh'];
                if($gioitinh == 'nam'){
                    $sex = true;
                }else{
                    $sex = false;
                }
                $ngaysinh = $_POST['ngaysinh'];
                $cccd = $_POST['cccd'];
                $sodienthoai = $_POST['sodienthoai'];
                $diachi = $_POST['diachi'];
                $email = $_POST['email'];
                $ngaybatdaulam = $_POST['ngaybatdaulam'];
                if (isset($_FILES['fileimage']['tmp_name'])) {
                    $hinhanh = $_FILES['fileimage']['tmp_name'];
                    $hinhanh = base64_encode(file_get_contents(addslashes($hinhanh)));
                } else {
                    echo 'Tải file lên';
                }
                $idcv = $_POST['chucvu'];
                
                $nhanvien = new Nhanvien();
                $rs = $nhanvien->NhanvienAdd($tennhanvien,$sex,$ngaysinh,$cccd,$sodienthoai,$diachi,$email,$ngaybatdaulam,$hinhanh,$idcv);
                if($rs){
                    header('location:../../index.php?request=nhanvienView&result=ok');
                }else{
                    header('location:../../index.php?request=nhanvienView&result=notok');
                }
                break;
            case 'nhanvienDel':
                $idnv = $_GET['idnv'];
                $nhanvien = new Nhanvien();
                $doncungung = new Doncungung();
                $luong = new Luong();
                $thongke = new Thongke();
                $donban = new Donban();
                $chamcong = new Chamcong();
                $taikhoan = new Taikhoan();
                $list_dcu = $doncungung->DoncungungGetbyIdNV($idnv);
                $list_luong = $luong->LuongGetbyIdNhanvien($idnv);
                $list_thongke = $thongke->ThongkeGetbyIdNV($idnv);
                $list_donban = $donban->DonbanGetbyIdNV($idnv);
                $list_chamcong = $chamcong->ChamCongGetbyIdNV($idnv);
                $list_taikhoan = $taikhoan->TaikhoanGetbyIdNV($idnv);
                if(count($list_dcu) > 0){
                    echo '<script>';
                    echo 'if (confirm("Nhân viên đã có trong đơn cung ứng không thể xóa!")) {';
                    echo '  window.location.href="../../index.php?request=nhanvienView&result=notok";'; 
                    echo '}else{';
                    echo '  window.location.href="../../index.php?request=nhanvienView&result=notok";';
                    echo '}';
                    echo '</script>';
                }
                else if(count($list_luong) > 0){
                    echo '<script>';
                    echo 'if (confirm("Nhân viên đang hưởng lương không thể xóa!")) {';
                    echo '  window.location.href="../../index.php?request=nhanvienView&result=notok";'; 
                    echo '}else{';
                    echo '  window.location.href="../../index.php?request=nhanvienView&result=notok";';
                    echo '}';
                    echo '</script>';
                }
                else if(count($list_thongke) > 0){
                    echo '<script>';
                    echo 'if (confirm("Nhân viên đã có trong thống kê không thể xóa!")) {';
                    echo '  window.location.href="../../index.php?request=nhanvienView&result=notok";'; 
                    echo '}else{';
                    echo '  window.location.href="../../index.php?request=nhanvienView&result=notok";';
                    echo '}';
                    echo '</script>';
                }
                else if(count($list_donban) > 0){
                    echo '<script>';
                    echo 'if (confirm("Nhân viên đã có trong đơn bán không thể xóa!")) {';
                    echo '  window.location.href="../../index.php?request=nhanvienView&result=notok";'; 
                    echo '}else{';
                    echo '  window.location.href="../../index.php?request=nhanvienView&result=notok";';
                    echo '}';
                    echo '</script>';
                }
                else if(count($list_chamcong) > 0){
                    echo '<script>';
                    echo 'if (confirm("Nhân viên đã được chấm công không thể xóa!")) {';
                    echo '  window.location.href="../../index.php?request=nhanvienView&result=notok";'; 
                    echo '}else{';
                    echo '  window.location.href="../../index.php?request=nhanvienView&result=notok";';
                    echo '}';
                    echo '</script>';
                }
                else if(count($list_taikhoan) > 0){
                    echo '<script>';
                    echo 'if (confirm("Nhân viên đã được cấp tài khoản không thể xóa!")) {';
                    echo '  window.location.href="../../index.php?request=nhanvienView&result=notok";'; 
                    echo '}else{';
                    echo '  window.location.href="../../index.php?request=nhanvienView&result=notok";';
                    echo '}';
                    echo '</script>';
                }
                else{
                    $rs = $nhanvien->NhanvienDelete($idnv);
                    if($rs){
                        header('location:../../index.php?request=nhanvienView&result=ok');
                    }else{
                        header('location:../../index.php?request=nhanvienView&result=notok');
                    }   
                }

                break;
            case 'nhanvienUp':
                $idnv = $_GET['idnv'];
                $tennhanvien = $_POST['tennhanvien'];
                $gioitinh = $_POST['gioitinh'];
                if($gioitinh == 'nam'){
                    $sex = true;
                }else{
                    $sex = false;
                }
                $ngaysinh = $_POST['ngaysinh'];
                $cccd = $_POST['cccd'];
                $sodienthoai = $_POST['sodienthoai'];
                $diachi = $_POST['diachi'];
                $email = $_POST['email'];
                $ngaybatdaulam = $_POST['ngaybatdaulam'];
                $nhanvien = new Nhanvien();
                $obj = $nhanvien->NhanvienGetbyId($idnv);
                if ($_FILES['fileimage']['error'] == 0) {
                    $hinhanh = $_FILES['fileimage']['tmp_name'];
                    $hinhanh = base64_encode(file_get_contents(addslashes($hinhanh)));
                } else {
                    $hinhanh = $obj->HINHANH;
                }
                $idcv = $_POST['chucvu'];
                
                $rs = $nhanvien->NhanvienUpdate($tennhanvien,$sex,$ngaysinh,$cccd,$sodienthoai,$diachi,$email,$ngaybatdaulam,$hinhanh,$idcv,$idnv);
                if($rs){
                    header('location:../../index.php?request=nhanvienView&result=ok');
                }else{
                    header('location:../../index.php?request=nhanvienView&result=notok');
                }
                break;
            case 'selfUp':
                $idnv = $_GET['idnv'];
                $nhanvien = new Nhanvien();
                $getnhanvien = $nhanvien->NhanvienGetbyId($idnv);
                $tennv = $_POST['tennv'];
                $ngaysinh = $_POST['ngaysinh'];
                $sodienthoai = $_POST['sodienthoai'];
                $email = $_POST['email'];
                $diachi = $_POST['diachi'];
                $gioitinh = $_POST['gioitinh'];
                if($gioitinh == "nam"){
                    $gioitinh = true;
                }
                else{
                    $gioitinh = false;
                }
                $rs = $nhanvien->NhanvienUpdate($tennv,$gioitinh,$ngaysinh,$getnhanvien->CCCD,
                    $sodienthoai,$diachi,$email,$getnhanvien->NGAYBATDAULAM,$getnhanvien->HINHANH,$getnhanvien->ID_CV,$idnv);
                if($rs){
                    header('location:../../index.php?request=profile&result=ok');
                }else{
                    header('location:../../index.php?request=profile&result=notok');
                }

                break; 
            case 'sendMail':
                $name = $_POST['name'];
                $email = $_POST['email'];
                $mes = $_POST['message'];
                
                $to = "nhkhacntt16@gmail.com"; 
                $subject = $name . " cần giúp đỡ!";
                $message = $mes; 
                $headers = "From:" . " " . $email; 


                if (mail($to, $subject, $message, $headers)) {
                    header('location:../../index.php?request=help&result=ok');
                } else {
                    header('location:../../index.php?request=help&result=notok');
                }

                break;
            default :
                header('location:../../index.php?request=nhanvienView');
                break;
        }
    }else{
        header('location:../../index.php?request=nhanvienView');
    }
?>