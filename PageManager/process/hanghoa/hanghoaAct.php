<?php 
    require '../../database-query/hanghoaCls.php';
    require '../../database-query/dongiabanCls.php';
    require '../../database-query/donbanctCls.php';
    require '../../database-query/doncungungCTCls.php';
    require '../../database-query/sanphamYeuthichCls.php';
    require '../../database-query/hanghoaThuoctinhCls.php';
    require '../../database-query/sanphamGiamgiaCls.php';
    if(isset($_GET['reqact'])){
        $requsetAction = $_GET['reqact'];
        switch ($requsetAction){
            case 'addnew':
                $idphanloai = $_POST['selectPL'];
                $idthuonghieu = $_POST['selectTH'];
                $tenhanghoa = $_POST['tenhanghoa'];
                $donvitinh = $_POST['donvitinh'];
                $soluong = $_POST['soluong'];
                $gianhap = $_POST['gianhap'];
                $giatien = $_POST['giatien'];
                $tungay = $_POST['tungay'];

                $idgiamgia = $_POST['selectGG'];
                if($idgiamgia == "default"){
                    $idgg = null;
                }
                else{
                    $idgg = $idgiamgia;
                }

                $trangthai = $_POST['trangthai'];
                if($trangthai == 'conapdung'){
                    $status = true;
                }else{
                    $status = false;
                }
                if (isset($_FILES['fileimage']['tmp_name'])) {
                    $hinhanh = $_FILES['fileimage']['tmp_name'];
                    $hinhanh = base64_encode(file_get_contents(addslashes($hinhanh)));
                } else {
                    echo 'Tải file lên';
                }
                
                $hanghoa = new Sanpham();
                $rs = $hanghoa->SanphamAdd($tenhanghoa, $donvitinh, $soluong, $hinhanh, $idphanloai, $idthuonghieu,$gianhap,$idgg);
                $dongiaban = new Dongiaban();
                $hh = $hanghoa->SanphamIdLonNhat();
                $idhh = $hh->ID_SP;
                $rx = $dongiaban->DongiabanAdd($giatien, $tungay, $status, $idhh);
                if($rs && $rx){
                    header('location:../../index.php?request=hanghoaView&result=ok');
                }else{
                    header('location:../../index.php?request=hanghoaView&result=notok');
                }
                break;
            case 'hhttAdd':
                $idhh = $_GET['idhh'];

                if (isset($_FILES['fileimage1']['tmp_name'])) {
                    $anh1 = $_FILES['fileimage1']['tmp_name'];
                    $anh1 = base64_encode(file_get_contents(addslashes($anh1)));
                } else {
                    echo 'Tải file lên';
                }
                if (isset($_FILES['fileimage2']['tmp_name'])) {
                    $anh2 = $_FILES['fileimage2']['tmp_name'];
                    $anh2 = base64_encode(file_get_contents(addslashes($anh2)));
                } else {
                    echo 'Tải file lên';
                }
                if (isset($_FILES['fileimage3']['tmp_name'])) {
                    $anh3 = $_FILES['fileimage3']['tmp_name'];
                    $anh3 = base64_encode(file_get_contents(addslashes($anh3)));
                } else {
                    echo 'Tải file lên';
                }
                $mota = $_POST['mota'];
                $mau = $_POST['mau'];
                $size = $_POST['size'];
                $thongtinsanpham = $_POST['thongtinsanpham'];
                $chatlieu = $_POST['chatlieu'];
                $tags = $_POST['tags'];
                
                $hanghoathuoctinh = new HanghoaTT();
                $rs = $hanghoathuoctinh->HanghoaTTAdd($anh1, $anh2, $anh3, $mota,$mau,$size,$thongtinsanpham,$chatlieu,$tags,$idhh);

                if($rs){
                    header('location:../../index.php?request=hanghoaView&result=ok');
                }else{
                    header('location:../../index.php?request=hanghoaView&result=notok');
                }

                break;
            case 'hhttUpdate':
                $idhhtt = $_GET['idhhtt'];
                $hhtt = new HanghoaTT();
                $gethhtt = $hhtt->HanghoaTTGetByID($idhhtt);

                if ($_FILES['fileimage1']['error'] == 0) {
                    $anh1 = $_FILES['fileimage1']['tmp_name'];
                    $anh1 = base64_encode(file_get_contents(addslashes($anh1)));
                } else {
                    $anh1 = $gethhtt->ANH1;
                }
                if ($_FILES['fileimage2']['error'] == 0) {
                    $anh2 = $_FILES['fileimage2']['tmp_name'];
                    $anh2 = base64_encode(file_get_contents(addslashes($anh2)));
                } else {
                    $anh2 = $gethhtt->ANH2;
                }
                if ($_FILES['fileimage1']['error'] == 0) {
                    $anh3 = $_FILES['fileimage3']['tmp_name'];
                    $anh3 = base64_encode(file_get_contents(addslashes($anh3)));
                } else {
                    $anh3 = $gethhtt->ANH3;
                }
                $mota = $_POST['mota'];
                $mau = $_POST['mau'];
                $size = $_POST['size'];
                $thongtinsanpham = $_POST['thongtinsanpham'];
                $chatlieu = $_POST['chatlieu'];
                $tags = $_POST['tags'];

                $res = $hhtt->HanghoaTTUpdate($anh1, $anh2, $anh3, $mota,$mau,$size,$thongtinsanpham,$chatlieu,$tags,$gethhtt->ID_SP,$idhhtt);
                if($res){
                    header('location:../../index.php?request=hanghoaView&result=ok');
                }else{
                    header('location:../../index.php?request=hanghoaView&result=notok');
                }

                break;
            case 'hanghoaDel':
                $idhh = $_GET['idhh'];
                $hanghoa = new Sanpham();
                $dongiaban = new Dongiaban();
                $dbct = new DonbanCT();
                $dcuct = new DoncungungCT();
                $spyt = new SanphamYT();
                $hhtt = new HanghoaTT();

                $list_dbct = $dbct->DonbanCTGetbyIDHanghoa($idhh);
                $list_dcuct = $dcuct->DoncungungCTGetbyIDHanghoa($idhh);
                $list_spyt = $spyt->SanphamYTGetByIDSP($idhh);
                if(count($list_dbct) > 0){
                    echo '<script>';
                    echo 'if (confirm("Hàng hóa đã có trong hóa đơn bán không thể xóa!")) {';
                    echo '  window.location.href="../../index.php?request=hanghoaView&result=notok";'; 
                    echo '}else{';
                    echo '  window.location.href="../../index.php?request=hanghoaView&result=notok";';
                    echo '}';
                    echo '</script>';
                }
                else if(count($list_dcuct) > 0){
                    echo '<script>';
                    echo 'if (confirm("Hàng hóa đã có trong hóa đơn cung ứng không thể xóa!")) {';
                    echo '  window.location.href="../../index.php?request=hanghoaView&result=notok";'; 
                    echo '}else{';
                    echo '  window.location.href="../../index.php?request=hanghoaView&result=notok";';
                    echo '}';
                    echo '</script>';
                }
                else if(count($list_spyt) > 0){
                    echo '<script>';
                    echo 'if (confirm("Hàng hóa đã được khách hàng yêu thích không thể xóa!")) {';
                    echo '  window.location.href="../../index.php?request=hanghoaView&result=notok";'; 
                    echo '}else{';
                    echo '  window.location.href="../../index.php?request=hanghoaView&result=notok";';
                    echo '}';
                    echo '</script>';
                }
                else{
                    $resultDG = $dongiaban->DongiabanDeletebyIDHH($idhh);
                    $resultHHTT = $hhtt->HanghoaTTDeleteByIDSP($idhh);
                    $rs = $hanghoa->SanphamDelete($idhh);
                    if($rs){
                        header('location:../../index.php?request=hanghoaView&result=ok');
                    }else{
                        header('location:../../index.php?request=hanghoaView&result=notok');
                    }
                }       
                break;
            case 'hanghoaUp':
                $idhh = $_GET['idhh'];
                $idphanloai = $_POST['selectPL'];
                $idthuonghieu = $_POST['selectTH'];
                $tenhanghoa = $_POST['tenhanghoa'];
                $donvitinh = $_POST['donvitinh'];
                $soluong = $_POST['soluong'];
                $giatien = $_POST['giatien'];
                $gianhap = $_POST['gianhap'];
                $tungay = $_POST['tungay'];

                $idgiamgia = $_POST['selectGG'];
                if($idgiamgia == "default"){
                    $idgg = null;
                }
                else{
                    $idgg = $idgiamgia;
                }

                $trangthai = $_POST['trangthai'];
                if($trangthai == 'conapdung'){
                    $status = true;
                }else{
                    $status = false;
                }
                $hanghoa = new Sanpham();
                $obj = $hanghoa->SanphamGetbyId($idhh);
                if ($_FILES['fileimage']['error'] == 0) {
                    $hinhanh = $_FILES['fileimage']['tmp_name'];
                    $hinhanh = base64_encode(file_get_contents(addslashes($hinhanh)));
                } else {
                    $hinhanh = $obj->HINHANH;
                }
        
                $dongiaban = new Dongiaban();
                $getdg = $dongiaban->DongiabanGetbyIdHangHoa($idhh);
                $resultDG = $dongiaban->DongiabanUpdate($giatien, $tungay, $status, $getdg->ID_DG);
                $rs = $hanghoa->SanphamUpdate($tenhanghoa, $donvitinh, $soluong, $hinhanh, $idphanloai, $idthuonghieu,$gianhap,$idgg,$idhh);
                if($rs && $resultDG){
                    header('location:../../index.php?request=hanghoaView&result=ok');
                }else{
                    header('location:../../index.php?request=hanghoaView&result=notok');
                }
                break;
                
            default :
                header('location:../../index.php?request=hanghoaView');
                break;
        }
    }else{
        header('location:../../index.php?request=hanghoaView');
    }
?>