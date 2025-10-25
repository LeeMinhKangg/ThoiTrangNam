<?php 
    require '../../database-query/donbanCls.php';
    require '../../database-query/donbanctCls.php';
    require '../../database-query/congnoCls.php';
    if(isset($_GET['reqact'])){
        $requsetAction = $_GET['reqact'];
        switch ($requsetAction){
            case 'addnew':
                $tenchucvu = $_POST['tenchucvu'];
                $mota = $_POST['mota'];
                $trangthai = $_POST['trangthai'];
                if($trangthai == 'conapdung'){
                    $status = true;
                }else{
                    $status = false;
                }
                $luongcoban = $_POST['luongcoban'];
                
                $chucvu = new Chucvu();
                $rs = $chucvu->ChucvuAdd($tenchucvu,$mota,$status,$luongcoban);
                if($rs){
                    header('location:../../index.php?request=chucvuView&result=ok');
                }else{
                    header('location:../../index.php?request=chucvuView&result=notok');
                }
                break;
            case 'donbanDel':
                $iddb = $_GET['iddb'];
                $donban = new Donban();
                $donbanct = new DonbanCT();
                $congno = new Congno();

                $list_cn = $congno->CongnoGetbyIdDB($iddb);
                if($list_cn != null){
                    echo '<script>';
                    echo 'if (confirm("Đơn bán còn nợ không được xóa!")) {';
                    echo '  window.location.href="../../index.php?request=donbanView&result=notok";'; 
                    echo '}else{';
                    echo '  window.location.href="../../index.php?request=donbanView&result=notok";';
                    echo '}';
                    echo '</script>';
                }else{
                    $list_dbct = $donbanct->DonbanCTGetbyIDDonban($iddb);
                    foreach($list_dbct as $dbct){
                        $res = $donbanct->DonbanCTDelete($dbct->ID_DBCT);
                    }
                    $rs = $donban->DonbanDelete($iddb);
                    if($rs){
                        header('location:../../index.php?request=donbanView&result=ok');
                    }else{
                        header('location:../../index.php?request=donbanView&result=ok');
                    }   
                }
                  
                break;
            case 'donbanUp':
                $iddb = $_GET['iddb'];
                $idkhachhang = $_POST['khachhang'];
                $idnhanvien = $_POST['nhanvien'];
                $idthue = $_POST['thue'];
                $idgg = $_POST['giamgia'];
                if($idgg == "default"){
                    $idgg = null;
                }
                $tiengiamgia = $_POST['tiengiamgia'];
                $ngayban = $_POST['ngayban'];
                $tongtienhang = $_POST['tongtienhang'];
                $tongcong = $_POST['tongcong'];
                // $trangthai = $_POST['trangthai'];
                // if($trangthai == 'thanhtoandu'){
                //     $status = true;
                // }else{
                //     $status = false;
                // }
                $maso = $_POST['maso'];
                $tienthue = $_POST['tienthue'];
                $tienthanhtoan = $_POST['tienthanhtoan'];
                $conlai = $_POST['conlai'];
                $congno = new Congno();
                $donban = new Donban();
                $getcn = $congno->CongnoGetbyIdDB($iddb);
                if($conlai > 0 && $getcn == null){
                    $status = false;
                    $resCN = $congno->CongnoAdd($ngayban,$conlai,0,$conlai,null,$iddb,$idkhachhang);
                }   
                else if($conlai > 0){
                    $status = false;
                    $resCN = $congno->CongnoUpdate($ngayban,$conlai,$getcn->SOTIENTRA,$conlai-$getcn->SOTIENTRA,null,$getcn->ID_DB, $getcn->ID_KH, $getcn->ID_CN);
                }
                else{
                    $status = true;
                    $resCN = $congno->CongnoDelete($getcn->ID_CN);
                }
                $rs = $donban->DonbanUpdate($maso,$ngayban,$tongtienhang,$tienthue,$tiengiamgia,$tongcong,$status,
                    $tienthanhtoan,$conlai,$idthue,$idkhachhang,null,$idnhanvien,$idgg,$iddb);
                if($rs && $resCN){
                    header('location:../../index.php?request=donbanView&result=ok');
                }else{
                    header('location:../../index.php?request=donbanView&result=notok');
                }
                break;
            case 'donbanUpTTDB':
                $iddb = $_GET['iddb'];
                $idttdb = $_POST['status'];
                $donban = new Donban();
                $resDB = $donban->DonbanUpdateTrangThaiDB($idttdb, $iddb);

                break;
                
            default :
                header('location:../../index.php?request=donbanView');
                break;
        }
    }else{
        header('location:../../index.php?request=donbanView');
    }
?>