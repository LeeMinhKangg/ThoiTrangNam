<?php 
    session_start();
    require '../../database-query/giohangCTCls.php';
    require '../../database-query/giohangCls.php';
    require '../../database-query/hanghoaCls.php';
    require '../../database-query/dongiabanCls.php';
    require '../../database-query/donbanCls.php';
    require '../../database-query/donbanCTCls.php';
    require '../../database-query/taikhoanKhachhangCls.php';
    if(isset($_GET['reqact'])){
        $requsetAction = $_GET['reqact'];
        switch ($requsetAction){
            case 'addnew':
                $idsp = $_POST['id_sp'];
                $idtk = $_POST['id_tk'];
                $giohang = new Giohang();
                $giohangct = new GiohangCT();
                $hanghoa = new Sanpham();
                $dongiaban = new Dongiaban();
                $gethanghoa = $hanghoa->SanphamGetbyId($idsp);
                $getgh = $giohang->GiohangGetbyIdTK($idtk);
                $getdongia = $dongiaban->DongiabanGetbyIdHangHoa($idsp);

                if($getgh != null){
                    $check = 0;
                    $idghct = 0;
                    $list_ghct = $giohangct->GiohangCTGetAll();
                    foreach($list_ghct as $ghct){
                        if($idsp == $ghct->ID_SP){
                            $check = 1;
                            $idghct = $ghct->ID_GHCT;
                            break;
                        }
                    }
                    if($check == 1){
                        $getgiohangct = $giohangct->GiohangCTGetbyId($idghct);
                        $resGHCTUpdate = $giohangct->GiohangCTUpdate($getgiohangct->SOLUONG + 1, $getgiohangct->GIA, 
                                                                    $getgiohangct->THANHTIEN + $getgiohangct->GIA, "XL, Đen" , $idsp,$getgh->ID_GH, $idghct);
                        $resGHUpdate = $giohang->GiohangUpdate2($getgh->TONGSOSP + 1, $getgh->TONGPHU + $getdongia->GIATIEN, null, 
                                                                $getgh->TONGPHU + $getdongia->GIATIEN , $getgh->ID_GH);
                    }
                    else{
                        $resGHCT = $giohangct->GiohangCTAdd(1,$getdongia->GIATIEN, $getdongia->GIATIEN, "XL, Đen" , $idsp,$getgh->ID_GH);
                        $resGHUpdate = $giohang->GiohangUpdate2($getgh->TONGSOSP + 1, $getgh->TONGPHU + $getdongia->GIATIEN, null, 
                                                                    $getgh->TONGPHU + $getdongia->GIATIEN , $getgh->ID_GH);
                    }
                }
                else{
                    $date = date('Y-m-d');
                    $resGH = $giohang->GiohangAdd($date,0,0,0,0,$idtk);
                    $lass = $giohang->GiohangGetLassID();
                    $lassID = $lass->ID_GH;

                    $resGHCT = $giohangct->GiohangCTAdd(1,$getdongia->GIATIEN, $getdongia->GIATIEN, "XL, Đen" ,$idsp,$lassID);
                    $resGHUpdate = $giohang->GiohangUpdate2(1,$getdongia->GIATIEN, null, $getdongia->GIATIEN, $lassID);
                }
                break;
            case 'delete':
                $id_ghct = $_POST['id_ghct'];
                $giohang = new Giohang();
                $giohangct = new GiohangCT();
                $getgiohangct = $giohangct->GiohangCTGetbyId($id_ghct);
                $getgiohang = $giohang->GiohangGetbyId($getgiohangct->ID_GH);

                $soluong = $getgiohangct->SOLUONG;
                $thanhtien = $getgiohangct->THANHTIEN;
                $resGHCT = $giohangct->GiohangCTDelete($id_ghct);
                $resGH = $giohang->GiohangUpdate2($getgiohang->TONGSOSP - $soluong,$getgiohang->TONGPHU - $thanhtien,null,$getgiohang->TONGPHU - $thanhtien,$getgiohang->ID_GH);
                
                $list_ghct = $giohangct->GiohangCTGetbyIdGH($getgiohang->ID_GH);
                if(count($list_ghct) == 0){
                    $resGHDel = $giohang->GiohangDelete($getgiohang->ID_GH);
                }
                break;
            case 'updateSL':
                $id_ghct = $_POST['id_ghct'];
                $currentQ = $_POST['currentQ'];
                $giohang = new Giohang();
                $giohangct = new GiohangCT();

                $getgiohangct = $giohangct->GiohangCTGetbyId($id_ghct);
                $getgiohang = $giohang->GiohangGetbyId($getgiohangct->ID_GH);

                $resGHCT = $giohangct->GiohangCTUpdate($currentQ,$getgiohangct->GIA,$getgiohangct->GIA * $currentQ, $getgiohangct->THUOCTINH,$getgiohangct->ID_SP,$getgiohangct->ID_GH,$id_ghct);

                $list_ghct = $giohangct->GiohangCTGetbyIdGH($getgiohang->ID_GH);
                $soluong = 0;
                $tong = 0;
                foreach($list_ghct as $ghct){
                    $soluong += $ghct->SOLUONG;
                    $tong += $ghct->THANHTIEN;
                }
                $resGH = $giohang->GiohangUpdate2($soluong, $tong, null, $tong, $getgiohangct->ID_GH);
                
                echo number_format($getgiohangct->GIA * $currentQ, 0, ',', '.') . " ₫";

                break;
            case 'addCartDetail':
                $idsp = $_POST['idhhA'];
                $idtk = $_POST['idtkA'];
                $quantity = $_POST['quantityA'];
                $lastSize = $_POST['lastSizeA'];
                $lastColor = $_POST['lastColorA'];
                $giohang = new Giohang();
                $giohangct = new GiohangCT();
                $hanghoa = new Sanpham();
                $dongiaban = new Dongiaban();
                $gethanghoa = $hanghoa->SanphamGetbyId($idsp);
                $getgh = $giohang->GiohangGetbyIdTK($idtk);
                $getdongia = $dongiaban->DongiabanGetbyIdHangHoa($idsp);

                if($getgh != null){
                    $check = 0;
                    $idghct = 0;
                    $list_ghct = $giohangct->GiohangCTGetAll();
                    foreach($list_ghct as $ghct){
                        if($idsp == $ghct->ID_SP){
                            $check = 1;
                            $idghct = $ghct->ID_GHCT;
                            break;
                        }
                    }
                    if($check == 1){
                        $getgiohangct = $giohangct->GiohangCTGetbyId($idghct);
                        $resGHCTUpdate = $giohangct->GiohangCTUpdate($getgiohangct->SOLUONG + $quantity, $getgiohangct->GIA, 
                                                                    $getgiohangct->THANHTIEN + ($getgiohangct->GIA * $quantity) , $lastSize . ", " . $lastColor ,$idsp,$getgh->ID_GH, $idghct);
                        $resGHUpdate = $giohang->GiohangUpdate2($getgh->TONGSOSP + $quantity, $getgh->TONGPHU + ($getdongia->GIATIEN * $quantity), null, 
                                                                $getgh->TONGPHU + ($getdongia->GIATIEN * $quantity) , $getgh->ID_GH);
                    }
                    else{
                        $resGHCT = $giohangct->GiohangCTAdd($quantity,$getdongia->GIATIEN, $getdongia->GIATIEN * $quantity,$lastSize . ", " . $lastColor ,$idsp,$getgh->ID_GH);
                        $resGHUpdate = $giohang->GiohangUpdate2($getgh->TONGSOSP + $quantity, $getgh->TONGPHU + ($getdongia->GIATIEN * $quantity), null, 
                                                                    $getgh->TONGPHU + ($getdongia->GIATIEN * $quantity) , $getgh->ID_GH);
                    }
                }
                else{
                    $date = date('Y-m-d');
                    $resGH = $giohang->GiohangAdd($date,0,0,0,0,$idtk);
                    $lass = $giohang->GiohangGetLassID();
                    $lassID = $lass->ID_GH;

                    $resGHCT = $giohangct->GiohangCTAdd($quantity,$getdongia->GIATIEN, $getdongia->GIATIEN * $quantity, $lastSize . ", " . $lastColor ,$idsp,$lassID);
                    $resGHUpdate = $giohang->GiohangUpdate2($quantity,$getdongia->GIATIEN * $quantity, null, $getdongia->GIATIEN * $quantity, $lassID);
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
            case 'addAgain':
                $iddb = $_POST['iddbA'];
                $idtk = $_GET['idtk'];
                $giohang = new Giohang();
                $giohangct = new GiohangCT();
                $donban = new Donban();
                $donbanct = new DonbanCT();
                $taikhoan = new TaikhoanKH();
                $dongiaban = new Dongiaban();
                $getdonban = $donban->DonbanGetbyId($iddb);
                $getdonbanct = $donbanct->DonbanCTGetbyIDDonban($iddb);
                $getgiohang = $giohang->GiohangGetbyIdTK($idtk);
                if($getgiohang != null){
                    $list_ghct = $giohangct->GiohangCTGetbyIdGH($getgiohang->ID_GH);
                    foreach($getdonbanct as $dbct){
                        $check = 0;
                        $idghct = 0;
                        foreach($list_ghct as $ghct){
                            if($ghct->ID_SP == $dbct->ID_SP){
                                $check = 1;
                                $idghct = $ghct->ID_GHCT;
                                break;
                            }
                        }
                        if($check == 1){
                            $getgiohangct = $giohangct->GiohangCTGetbyId($idghct);
                            $resGHCTUpdate = $giohangct->GiohangCTUpdate($getgiohangct->SOLUONG + $dbct->SOLUONG, $getgiohangct->GIA, 
                                                                        $getgiohangct->THANHTIEN + ($getgiohangct->GIA * $dbct->SOLUONG ), $dbct->THUOCTINH , $getgiohangct->ID_SP,$getgiohang->ID_GH, $idghct);
                        }
                        else{
                            $getdongiaban = $dongiaban->DongiabanGetbyIdHangHoa($dbct->ID_SP);
                            $resGHCT = $giohangct->GiohangCTAdd($dbct->SOLUONG,$getdongiaban->GIATIEN, $getdongiaban->GIATIEN * $dbct->SOLUONG, $dbct->THUOCTINH , $dbct->ID_SP,$getgiohang->ID_GH);
                            // $resGHUpdate = $giohang->GiohangUpdate2($getgiohang->TONGSOSP + $dbct->SOLUONG, $getgiohang->TONGPHU + ($getdongiaban->GIATIEN * $dbct->SOLUONG), null, 
                            //                                             $getgiohang->TONGCONG + ($getdongiaban->GIATIEN * $dbct->SOLUONG) , $getgiohang->ID_GH);
                        }
                    }

                    $list_ghct_new = $giohangct->GiohangCTGetbyIdGH($getgiohang->ID_GH);
                    $tongsosp = 0;
                    $tongcong = 0;
                    foreach($list_ghct_new as $ghct){
                        $tongsosp += $ghct->SOLUONG;
                        $tongcong += $ghct->THANHTIEN;
                    }
                    $resGHUpdate2 = $giohang->GiohangUpdate2($tongsosp,$tongcong,null,$tongcong,$getgiohang->ID_GH);
                }
                else{
                    $date = date('Y-m-d');
                    $resGH = $giohang->GiohangAdd($date,0,0,0,0,$idtk);
                    $lass = $giohang->GiohangGetLassID();
                    $lassID = $lass->ID_GH;
                    $tongsanpham = 0;

                    foreach($getdonbanct as $dbct){
                        $getdongiaban = $dongiaban->DongiabanGetbyIdHangHoa($dbct->ID_SP);
                        $tongsanpham += $dbct->SOLUONG;
                        $resGHCT = $giohangct->GiohangCTAdd($dbct->SOLUONG,$getdongiaban->GIATIEN,$dbct->THANHTIEN, $dbct->THUOCTINH ,$dbct->ID_SP,$lassID);
                    }
                    $resGHUpdate = $giohang->GiohangUpdate2($tongsanpham,$getdonban->TONGTIENHANG,null,$getdonban->TONGCONG,$lassID);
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