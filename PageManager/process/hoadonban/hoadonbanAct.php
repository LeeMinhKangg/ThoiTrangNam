<?php 
    require '../../database-query/donbanCls.php';
    require '../../database-query/dongiabanCls.php';
    require '../../database-query/donbanctCls.php';
    require '../../database-query/thueCls.php';
    require '../../database-query/giamgiaCls.php';
    require '../../database-query/congnoCls.php';
    require '../../database-query/hanghoaCls.php';
    require '../../database-query/giohangCls.php';
    require '../../database-query/giohangCTCls.php';
    require '../../database-query/taikhoanKhachhangCls.php';
    require '../../database-query/KhachhangCls.php';
    require '../../database-query/trangthaidonbanCls.php';
    if(isset($_GET['reqact'])){
        $requsetAction = $_GET['reqact'];
        switch ($requsetAction){
            case 'addnew':
                if(isset($_GET['iddb'])){
                    $iddb = $_GET['iddb'];

                    $idhh = $_POST['tenhang'];
                    $soluong = $_POST['soluong'];
                    $thanhtien = $_POST['thanhtien'];
                    $hanghoa = new Sanpham();
                    $gethanghoa = $hanghoa->SanphamGetbyId($idhh);
                    if($gethanghoa->SOLUONG >= $soluong){
                        $donbanct = new DonbanCT();
                        $resHH = $hanghoa->SanphamUpdateSL($gethanghoa->SOLUONG - $soluong, $idhh);
                        $getdonbanct = $donbanct->DonbanCTGetbyIDDonbanAndIDSP($iddb, $idhh);
                        if($getdonbanct != null){
                            $resDBCT = $donbanct->DonbanCTUpdate($soluong + $getdonbanct->SOLUONG,$getdonbanct->THANHTIEN + $thanhtien, $iddb,$idhh,$getdonbanct->ID_DBCT);
                        }
                        else{
                            $resDBCT = $donbanct->DonbanCTAdd($soluong,$thanhtien,$iddb,$idhh);
                        }
                        if($resDBCT && $resHH){
                            header('location:../../index.php?request=hoadonbanView&result=ok&iddb='.$iddb);
                        }else{
                            header('location:../../index.php?request=hoadonbanView&result=notok&iddb='.$iddb);
                        }
                    }
                    else{
                        echo '<script>';
                        echo 'if (confirm("Số lượng hàng hóa trong kho không đủ, vui lòng chọn số lượng ít hơn!")) {';
                        echo '  window.location.href="../../index.php?request=hoadonbanView&result=ok&iddb=' . $iddb . '";'; 
                        echo '} else {';
                        echo '  window.location.href="../../index.php?request=hoadonbanView&result=notok&iddb=' . $iddb . '";';
                        echo '}';
                        echo '</script>';
                    }
                }
                else{
                    $mahoadon = $_POST['maso'];
                    $donban = new Donban();
                    $checkDB = $donban->DonbanGetbyCode($mahoadon);
                    if($checkDB != null){
                        echo '<script>';
                        echo 'if (confirm("Mã hóa đơn đã tồn tại vui lòng nhập mã khác!")) {';
                        echo '  window.location.href="../../index.php?request=hoadonbanView"';
                        echo '} else {';
                        echo '  window.location.href="../../index.php?request=hoadonbanView"';
                        echo '}';
                        echo '</script>';
                    }
                    else{
                        $ngayban = $_POST['ngayban'];
                        $trangthai = $_POST['trangthai'];
                        if($trangthai == 'thanhtoandu'){
                            $status = true;
                        }else{
                            $status = false;
                        }
                        $idnv = $_POST['tennhanvien'];
                        $idkh = $_POST['tenkhachhang'];
                        $idthue = $_POST['tenthue'];
                        $method = "OFFLINE";
                        $resDB = $donban->DonbanAdd($mahoadon,$ngayban,null,null,null,null,$status,null,null,$idthue,$idkh,null,$idnv,null, $method, null,null,null);

                        $idhh = $_POST['tenhang'];
                        $soluong = $_POST['soluong'];
                        $thanhtien = $_POST['thanhtien'];

                        $hanghoa = new Sanpham();
                        $gethanghoa = $hanghoa->SanphamGetbyId($idhh);
                        if($gethanghoa->SOLUONG >= $soluong){
                            $resHH = $hanghoa->SanphamUpdateSL($gethanghoa->SOLUONG - $soluong, $idhh);
                            $donbanLass = $donban->DonbanIdLonNhat();
                            $iddbLass = $donbanLass->ID_DB;

                            $donbanct = new DonbanCT();                          
                            $resDBCT = $donbanct->DonbanCTAdd($soluong,$thanhtien,$iddbLass,$idhh);

                            if($resDB && $resDBCT){
                                header('location:../../index.php?request=hoadonbanView&result=ok&iddb='.$iddbLass);
                            }else{
                                header('location:../../index.php?request=hoadonbanView&result=notok&iddb='.$iddbLass);
                            }
                        }
                        else{
                            $donbanLass = $donban->DonbanIdLonNhat();
                            $iddbLass = $donbanLass->ID_DB;
                            echo '<script>';
                            echo 'if (confirm("Số lượng hàng hóa trong kho không đủ, vui lòng chọn số lượng ít hơn!")) {';
                            echo '  window.location.href="../../index.php?request=hoadonbanView&result=ok&iddb=' . $iddbLass . '";'; 
                            echo '} else {';
                            echo '  window.location.href="../../index.php?request=hoadonbanView&result=notok&iddb=' . $iddbLass . '";';
                            echo '}';
                            echo '</script>';
                        }     
                    }
                }              
                break;
            case 'addnewSave':
                $iddb = $_GET['iddb'];
                $donbanct = new DonbanCT();
                $list_dbct = $donbanct->DonbanCTGetbyIDDonban($iddb);
                $donban = new Donban();
                $getdb = $donban->DonbanGetbyId($iddb);
                $thue = new Thue();
                $t = $thue->ThueGetbyId($getdb->ID_THUE);
                $idgg = $_POST['giamgia'];
                $tyleGG = $_POST['tyleGG'];
                if($idgg == "default"){
                    $idgg = null;
                    $tyleGG = 0;
                }
                $tongtienhang = 0;
                foreach($list_dbct as $dbct){
                    $tongtienhang  += $dbct->THANHTIEN;
                }
                $tienthue = $tongtienhang * $t->TYLE / 100;
                $tienthanhtoan = (float)$_POST['tienthanhtoan'];
                $tiengiamgia = $tongtienhang * $tyleGG / 100;
                $tongcong = $tongtienhang + $tienthue - $tiengiamgia;
                $conlai = $tongcong - $tienthanhtoan;
                $status = true;
                if($conlai > 0){
                    $congno = new Congno();
                    $res = $congno->CongnoAdd($getdb->NGAYBAN,$conlai,0,$conlai,null,$iddb,$getdb->ID_KH);
                    $status = false;
                }
                $rs = $donban->DonbanUpdate2($status,$tongtienhang,$tienthue,$tiengiamgia,$tongcong,$tienthanhtoan,$conlai,$idgg,$iddb);
                
                if($rs){
                    header('location:../../index.php?request=hoadonbanView&result=ok&iddb='.$getdb->ID_DB);
                }else{
                    header('location:../../index.php?request=hoadonbanView&result=ok&iddb='.$getdb->ID_DB);
                }
                break;
            case 'cancel':
                $iddb = $_GET['iddb'];
                $donban = new Donban();
                $donbanct = new DonbanCT();
                $hanghoa = new Sanpham();
                $list_dbct = $donbanct->DonbanCTGetbyIDDonban($iddb);
                foreach($list_dbct as $dbct){
                    $gethh = $hanghoa->SanphamGetbyId($dbct->ID_SP);
                    $resHH = $hanghoa->SanphamUpdateSL($gethh->SOLUONG + $dbct->SOLUONG, $dbct->ID_SP);
                    $donbanct->DonbanCTDelete($dbct->ID_DBCT);
                }
                $rs = $donban->DonbanDelete($iddb);
                
                if($rs){
                    header('location:../../index.php?request=hoadonbanView&result=ok');
                }else{
                    header('location:../../index.php?request=hoadonbanView&result=notok');
                }
                break;
            case 'hoadonbanDel':
                $idhoadonban = $_GET['idhoadonban'];
                $donban = new Donban();
                $donbanct = new DonbanCT();
                $thue = new Thue();
                $giamgia = new Giamgia();
                $hanghoa = new Sanpham();
                $congno = new Congno();
                $getdbct = $donbanct->DonbanCTGetbyId($idhoadonban);
                $getdb = $donban->DonbanGetbyId($getdbct->ID_DB);

                if($getdb->TONGCONG == 0){
                    $getsoluong = $getdbct->SOLUONG;
                    $gethanghoa = $hanghoa->SanphamGetbyId($getdbct->ID_SP);
                    $res_HH = $hanghoa->SanphamUpdateSL($gethanghoa->SOLUONG + $getsoluong, $gethanghoa->ID_SP);

                    $list_dbct = $donbanct->DonbanCTGetbyIDDonban($getdb->ID_DB);
                    if(count($list_dbct) == 1){
                        $resDBCT = $donbanct->DonbanCTDelete($idhoadonban);
                        $resDB = $donban->DonbanDelete($getdb->ID_DB);
                        if($resDBCT && $resDB){
                            header('location:../../index.php?request=hoadonbanView&result=ok');
                        }else{
                            header('location:../../index.php?request=hoadonbanView&result=notok');
                        }
                        break;
                    }
                    else{
                        $resDBCT = $donbanct->DonbanCTDelete($idhoadonban);
                        if($resDBCT){
                            header('location:../../index.php?request=hoadonbanView&result=ok&iddb='.$getdb->ID_DB);
                        }else{
                            header('location:../../index.php?request=hoadonbanView&result=notok&iddb='.$getdb->ID_DB);
                        }
                        break;
                    }
                }
                else{
                    $getsoluong = $getdbct->SOLUONG;
                    $gethanghoa = $hanghoa->SanphamGetbyId($getdbct->ID_SP);
                    $res_HH = $hanghoa->SanphamUpdateSL($gethanghoa->SOLUONG + $getsoluong, $gethanghoa->ID_SP);
                    $getthue = $thue->ThueGetbyId($getdb->ID_THUE);
                    $getgiamgia = $giamgia->GiamgiaGetbyId($getdb->ID_GG);

                    $tongtienhang = $getdb->TONGTIENHANG - $getdbct->THANHTIEN;
                    $tienthue = $tongtienhang * $getthue->TYLE / 100;
                    $tiengiamgia = $tongtienhang * $getgiamgia->TYLE / 100;
                    $tongcong = $tongtienhang + $tienthue - $tiengiamgia;
                    $tienthanhtoan = $getdb->TIENTHANHTOAN;
                    $conlai = $tongcong - $tienthanhtoan;

                    $status = true;
                    if($conlai > 0){
                        $status = false;
                        $getCN = $congno->CongnoGetbyIdDB($getdb->ID_DB);
                        if($getCN != null){
                            $resCN = $congno->CongnoUpdate3($conlai, $getCN->SOTIENTRA ,$conlai - $getCN->SOTIENTRA,$getCN->ID_CN);
                        }
                    }
                    else{
                        $getCN = $congno->CongnoGetbyIdDB($getdb->ID_DB);
                        if($getCN != null){
                            $resCN = $congno->CongnoDelete($getCN->ID_CN);
                        }
                    }

                    $rs = $donban->DonbanUpdate2($status,$tongtienhang,$tienthue,$tiengiamgia,$tongcong,$tienthanhtoan,$conlai,$getdb->ID_GG,$getdb->ID_DB);

                    $list_dbct = $donbanct->DonbanCTGetbyIDDonban($getdb->ID_DB);
                    if(count($list_dbct) == 1){
                        $donbanct->DonbanCTDelete($idhoadonban);
                        $donban->DonbanDelete($getdb->ID_DB);
                        if($rs){
                            header('location:../../index.php?request=hoadonbanView&result=ok');
                        }else{
                            header('location:../../index.php?request=hoadonbanView&result=notok');
                        }
                        break;
                    }
                    else{
                        $donbanct->DonbanCTDelete($idhoadonban);
                        if($rs){
                            header('location:../../index.php?request=hoadonbanView&result=ok&iddb='.$getdb->ID_DB);
                        }else{
                            header('location:../../index.php?request=hoadonbanView&result=notok&iddb='.$getdb->ID_DB);
                        }
                        break;
                    }
                }
            case 'hoadonbanUp':
                $iddbct = $_GET['iddbct'];
                $donbanct = new DonbanCT();
                $donban = new Donban();
                $getdbct = $donbanct->DonbanCTGetbyId($iddbct);
                $getdb = $donban->DonbanGetbyId($getdbct->ID_DB);
                $idhh = $_POST['tenhang'];
                $soluong = $_POST['soluong'];
                $thanhtien = $_POST['thanhtien'];

                $hanghoa = new Sanpham();
                $congno = new Congno();
                $gethanghoa = $hanghoa->SanphamGetbyId($idhh);
                $soluong_real = $soluong-$getdbct->SOLUONG;

                if($getdb->TONGCONG == 0){
                    if($gethanghoa->SOLUONG >= $soluong_real){
                        $resHH = $hanghoa->SanphamUpdateSL($gethanghoa->SOLUONG - $soluong_real, $idhh);

                        $resDBCT = $donbanct->DonbanCTUpdate($soluong, $thanhtien, $getdbct->ID_DB, $idhh, $iddbct);

                        if($resHH && $resDBCT){
                            header('location:../../index.php?request=hoadonbanView&result=ok&iddb='.$getdbct->ID_DB);
                        }else{
                            header('location:../../index.php?request=hoadonbanView&result=notok&iddb='.$getdbct->ID_DB);
                        }
                    }
                    else{
                        echo '<script>';
                        echo 'if (confirm("Số lượng hàng hóa trong kho không đủ, vui lòng chọn số lượng ít hơn!")) {';
                        echo '  window.location.href="../../index.php?request=hoadonbanView&result=ok&iddb=' . $getdbct->ID_DB . '";'; 
                        echo '} else {';
                        echo '  window.location.href="../../index.php?request=hoadonbanView&result=notok&iddb=' . $getdbct->ID_DB . '";';
                        echo '}';
                        echo '</script>';
                    }
                }
                else{
                    if($gethanghoa->SOLUONG >= $soluong_real){
                        $resHH = $hanghoa->SanphamUpdateSL($gethanghoa->SOLUONG - $soluong_real, $idhh);
    
                        $rs = $donbanct->DonbanCTUpdate($soluong,$thanhtien,$getdbct->ID_DB,$idhh,$iddbct);
    
                        $list_dbct = $donbanct->DonbanCTGetbyIDDonban($getdbct->ID_DB);
                        $thue = new Thue();
                        $t = $thue->ThueGetbyId($getdb->ID_THUE);
                        if($getdb->ID_GG != null){
                            $idgg = $getdb->ID_GG;
                            $giamgia = new Giamgia();
                            $getgg = $giamgia->GiamgiaGetbyId($getdb->ID_GG);
                            $tyleGG = $getgg->TYLE;
                        }     
                        else{
                            $idgg = null;
                            $tyleGG = 0;
                        }       
                        $tongtienhang = 0;
                        foreach($list_dbct as $dbct){
                            $tongtienhang  += $dbct->THANHTIEN;
                        }                
                        $tienthue = $tongtienhang * $t->TYLE / 100;
                        $tienthanhtoan = $getdb->TIENTHANHTOAN;
                        $tiengiamgia = $tongtienhang * $tyleGG / 100;
                        $tongcong = $tongtienhang + $tienthue - $tiengiamgia;
                        $conlai = $tongcong - $tienthanhtoan;
                        $status = true;
                        if($conlai > 0){
                            $status = false;
                            $getCN = $congno->CongnoGetbyIdDB($getdb->ID_DB);
                            if($getCN != null){
                                $resCN = $congno->CongnoUpdate3($conlai,$getCN->SOTIENTRA ,$conlai - $getCN->SOTIENTRA, $getCN->ID_CN);
                            }
                            else{
                                $resCN = $congno->CongnoAdd($getdb->NGAYBAN, $conlai,0,$conlai,null,$getdb->ID_DB,$getdb->ID_KH);
                            }
                        }
                        else{
                            $getCN = $congno->CongnoGetbyIdDB($getdb->ID_DB);
                            if($getCN != null){
                                $resCN = $congno->CongnoDelete($getCN->ID_CN);
                            }
                        }
    
                        $res = $donban->DonbanUpdate2($status,$tongtienhang,$tienthue,$tiengiamgia,$tongcong,$tienthanhtoan,$conlai,$idgg,$getdb->ID_DB);
    
                        if($rs && $res){
                            header('location:../../index.php?request=hoadonbanView&result=ok&iddb='.$getdbct->ID_DB);
                        }else{
                            header('location:../../index.php?request=hoadonbanView&result=notok&iddb='.$getdbct->ID_DB);
                        }
                    }
                    else{
                        echo '<script>';
                        echo 'if (confirm("Số lượng hàng hóa trong kho không đủ, vui lòng chọn số lượng ít hơn!")) {';
                        echo '  window.location.href="../../index.php?request=hoadonbanView&result=ok&iddb=' . $getdbct->ID_DB . '";'; 
                        echo '} else {';
                        echo '  window.location.href="../../index.php?request=hoadonbanView&result=notok&iddb=' . $getdbct->ID_DB . '";';
                        echo '}';
                        echo '</script>';
                    }
                }

                break;
            case 'orderOnline':
                $giamgia = new Giamgia();
                $donban = new Donban();
                $donbanct = new DonbanCT();
                $giohang = new Giohang();
                $giohangct = new GiohangCT();
                $khachhang = new Khachhang();
                $taikhoan = new TaikhoanKH();
                $trangthaidonban = new TrangthaiDB();
                $hanghoa = new Sanpham();
                $idgh = $_GET['idgh'];
                $methodpay = $_POST['thanhtoan'];
                $getgiohang = $giohang->GiohangGetbyId($idgh);
                $gettaikhoan = $taikhoan->TaikhoanKHGetbyId($getgiohang->ID_TK);
                $idgg = null;
                $tyle = 0;
                if(isset($_GET['idgg'])){
                    $idgg = $_GET['idgg'];
                    $getgiamgia = $giamgia->GiamgiaGetbyId($idgg);
                    $tyle = $getgiamgia->TYLE;
                }
                $getAllDB = $donban->DonbanGetByMethod('ONLINE');
                $maso = "ONLINE" . count($getAllDB) + 1;
                $method = "ONLINE";
                $ngayban = date('Y-m-d');
                $trangthai = true;
                $idthue = null;
                $tienthue = null;
                $idkh = $gettaikhoan->ID_KH;
                $idnv = null;
                
                $resDB = $donban->DonbanAdd($maso,$ngayban,null,null,null,null,1,null,null,null,$idkh,null,null,null, $method, $methodpay,1,0);

                $donbanLass = $donban->DonbanIdLonNhat();
                $iddbLass = $donbanLass->ID_DB;

                $list_ghct = $giohangct->GiohangCTGetbyIdGH($idgh);
                $tongtienhang = 0;
                foreach($list_ghct as $ghct){
                    $tongtienhang += $ghct->THANHTIEN;
                    $resDBCT = $donbanct->DonbanCTAddOnline($ghct->SOLUONG, $ghct->THANHTIEN, $ghct->THUOCTINH ,$iddbLass, $ghct->ID_SP);
                    $gethanghoa = $hanghoa->SanphamGetbyId($ghct->ID_SP);
                    $resUpHH = $hanghoa->SanphamUpdateSL($gethanghoa->SOLUONG - $ghct->SOLUONG, $gethanghoa->ID_SP);
                }
                $tiengiamgia = $tongtienhang * (int)$tyle / 100;
                $resDBUp = $donban->DonbanUpdate2(1, $tongtienhang, null, $tiengiamgia, $tongtienhang - $tiengiamgia, $tongtienhang - $tiengiamgia, 0, $idgg, $iddbLass);

                // Delete cart
                foreach($list_ghct as $ghct){
                    $resGHCT = $giohangct->GiohangCTDelete($ghct->ID_GHCT);
                }
                $resGH = $giohang->GiohangDelete($getgiohang->ID_GH);

                if($resDBUp){
                    header('location:../../../index.php?request=yourOrder&result=ok');
                }else{
                    header('location:../../../index.php?request=yourOrder&result=notok');
                }

                break;
            default :
                header('location:../../index.php?request=hoadonbanView');
                break;
        }
    }else{
        header('location:../../index.php?request=hoadonbanView');
    }
?>