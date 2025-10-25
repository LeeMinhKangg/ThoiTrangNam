<?php 
    require '../../database-query/luongCls.php';
    require '../../database-query/nhanvienCls.php';
    require '../../database-query/chucvuCls.php';
    require '../../database-query/chamcongCls.php';
    if(isset($_GET['reqact'])){
        $requsetAction = $_GET['reqact'];
        switch ($requsetAction){
            case 'addnew':
                $idnv = $_POST['nhanvien'];
                $ngaythanhtoan = $_POST['ngaythanhtoan'];
                $luongcoban = $_POST['luongcoban'];
                $songaythieu = $_POST['songaythieu'];
                $luongcuathang = $_POST['luongcuathang'];
                $conlai = $_POST['conlai'];
                $thuong = $_POST['thuong'];
                $lydothuong = $_POST['lydothuong'];
                $phat = $_POST['phat'];
                $lydophat = $_POST['lydophat'];
                $phucap = $_POST['phucap'];
                $tongcong = $_POST['tongcong'];
            
                $luong = new Luong();
                $rs = $luong->LuongAdd($ngaythanhtoan,$luongcoban,$songaythieu,$luongcuathang,$conlai,$thuong,$lydothuong,$phat,$lydophat,$phucap,$tongcong,$idnv);
                if($rs){
                    header('location:../../index.php?request=luongView&result=ok');
                }else{
                    header('location:../../index.php?request=luongView&result=notok');
                }
                break;
            case 'luongDel':
                $idluong = $_GET['idluong'];
                $luong = new Luong();

                $rs = $luong->LuongDelete($idluong);
                if($rs){
                    header('location:../../index.php?request=luongView&result=ok');
                }else{
                    header('location:../../index.php?request=luongView&result=ok');
                }     
                break;
            case 'luongUp':
                $idluong = $_GET['idluong'];
                $idnv = $_POST['nhanvien'];
                $ngaythanhtoan = $_POST['ngaythanhtoan'];
                $luongcoban = $_POST['luongcoban'];
                $songaythieu = $_POST['songaythieu'];
                $luongcuathang = $_POST['luongcuathang'];
                $conlai = $_POST['conlai'];
                $thuong = $_POST['thuong'];
                $lydothuong = $_POST['lydothuong'];
                $phat = $_POST['phat'];
                $lydophat = $_POST['lydophat'];
                $phucap = $_POST['phucap'];
                $tongcong = $_POST['tongcong'];

                $luong = new Luong();
                $rs = $luong->LuongUpdate($ngaythanhtoan,$luongcoban,$songaythieu,$luongcuathang,$conlai,$thuong,$lydothuong,$phat,$lydophat,$phucap,$tongcong,$idnv,$idluong);
                if($rs){
                    header('location:../../index.php?request=luongView&result=ok');
                }else{
                    header('location:../../index.php?request=luongView&result=notok');
                }
                break;
            case 'luongFast':
                $nhanvien = new Nhanvien();
                $selectedCheckbox = $_POST['selectedCheckbox'];
                $thangnam = $_GET['thangnam'];
                $month = date("m", strtotime($thangnam)); 
                $year = date("Y", strtotime($thangnam)); 
                $luong = new Luong();
                $ngaythanhtoan = date('Y-m-d');
                $chucvu = new Chucvu();
                $chamcong = new Chamcong();
                foreach($selectedCheckbox as $Sc){
                    $getnhanvien = $nhanvien->NhanvienGetbyId($Sc);
                    $getchucvu = $chucvu->ChucvuGetbyId($getnhanvien->ID_CV);
                    $getchamcong = $chamcong->ChamCongGetbyThangNamAndIDNV2($month,$year,$Sc);
                    if($getchamcong != null){
                        $rs = $luong->LuongAdd($ngaythanhtoan,$getchucvu->LUONGCOBAN,30-$getchamcong->SONGAY,$thangnam,
                        $getchucvu->LUONGCOBAN - ($getchucvu->LUONGCOBAN / 30 * (30-$getchamcong->SONGAY)),null,
                        null,null,null,null,$getchucvu->LUONGCOBAN - ($getchucvu->LUONGCOBAN / 30 * (30-$getchamcong->SONGAY)),$Sc);
                    }
                    else{
                        $rs = $luong->LuongAdd($ngaythanhtoan,$getchucvu->LUONGCOBAN,30,$thangnam,
                        0,null,
                        null,null,null,null,0,$Sc);
                    }
                }
                if($rs){
                    header('location:../../index.php?request=luongView&result=ok');
                }else{
                    header('location:../../index.php?request=luongView&result=notok');
                }
                
                break;
                
            default :
                header('location:../../index.php?request=luongView');
                break;
        }
    }else{
        header('location:../../index.php?request=luongView');
    }
?>