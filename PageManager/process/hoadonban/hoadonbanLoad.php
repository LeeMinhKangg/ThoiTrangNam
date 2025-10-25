<?php 
    require '../../database-query/donbanctCls.php';
    require '../../database-query/donbanCls.php';
    require '../../database-query/khachhangCls.php';
    require '../../database-query/thueCls.php';
    require '../../database-query/dongiabanCls.php';
    require '../../database-query/phanloaiCls.php';
    require '../../database-query/hanghoaCls.php';
    require '../../database-query/giamgiaCls.php';
    if(isset($_GET['req'])){
        $requsetAction = $_GET['req'];
        switch ($requsetAction){
            case 'selectKH':
                $idkh = $_GET['idkh'];
                $khachhang = new Khachhang();
                $kh = $khachhang->KhachhangGetbyId($idkh);
                $diachi = $kh->DIACHI;
                $dienthoai = $kh->SDT;
                echo json_encode(array("DIACHI" => $diachi, "SODIENTHOAI" => $dienthoai));
                break;
            case 'selectTHUE':
                $idthue = $_GET['idthue'];
                $thue = new Thue();
                $t = $thue->ThueGetbyId($idthue);
                $tyle = $t->TYLE;
                echo json_encode(array("TYLE" => $tyle . " %"));
                break;
            case 'selectHH':
                $phanloai = new Phanloai();
                $dongiaban = new Dongiaban();
                $hanghoa = new Sanpham();
                $idhh = $_GET['idhh'];
                $sl = $_GET['soluong'];
                $hh = $hanghoa->SanphamGetbyId($idhh);
                $dgb = $dongiaban->DongiabanGetbyIdHangHoa($hh->ID_SP);
                $pl = $phanloai->PhanloaiGetbyId($hh->ID_PL);
                $donvitinh = $hh->DONVITINH;
                $dongia = $dgb->GIATIEN;
                $tenphanloai = $pl->TENPL;
                $thanhtien = (int)$sl * $dongia;
                echo json_encode(array("DONVITINH" => $donvitinh, "DONGIABAN" => $dongia, "PHANLOAI" => $tenphanloai, "THANHTIEN" => $thanhtien));
                break;  
            case 'changeSL':
                $dongia = $_GET['dongia'];
                $sl = $_GET['soluong'];
                $thanhtien = (int)$sl * $dongia;
                echo json_encode(array("THANHTIEN" => $thanhtien));
                break;  
            case 'selectGG':
                $idgg = $_GET['idgg'];
                if($idgg == "default"){
                    $iddb = $_GET['iddb'];
                    $donbanct = new DonbanCT();
                    $list_dbct = $donbanct->DonbanCTGetbyIDDonban($iddb);
                    $tongtienhang = 0;
                    foreach($list_dbct as $dbct){
                        $tongtienhang += $dbct->THANHTIEN;
                    }
                    $donban = new Donban();
                    $db = $donban->DonbanGetbyId($iddb);
                    $thue = new Thue();
                    $t = $thue->ThueGetbyId($db->ID_THUE);
                    $tong = $tongtienhang + ($tongtienhang * $t->TYLE / 100);
                    echo json_encode(array("TYLE" => "", "TONGTIEN" => $tongtienhang, "TONG" => $tong));
                }
                else{
                    $iddb = $_GET['iddb'];
                    $giamgia = new Giamgia();
                    $gg = $giamgia->GiamgiaGetbyId($idgg);
                    $tyle = $gg->TYLE;
                    $donbanct = new DonbanCT();
                    $list_dbct = $donbanct->DonbanCTGetbyIDDonban($iddb);
                    $tongtienhang = 0;
                    foreach($list_dbct as $dbct){
                        $tongtienhang += $dbct->THANHTIEN;
                    }
                    $tongtien = $tongtienhang - ($tongtienhang * $tyle / 100);
                    $donban = new Donban();
                    $db = $donban->DonbanGetbyId($iddb);
                    $thue = new Thue();
                    $t = $thue->ThueGetbyId($db->ID_THUE);
                    $tong = $tongtien + ($tongtienhang * $t->TYLE / 100);
                    echo json_encode(array("TYLE" => $tyle, "TONGTIEN" => $tongtien, "TONG" => $tong));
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