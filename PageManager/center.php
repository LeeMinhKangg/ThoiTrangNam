<?php 
    if(isset($_GET['request'])){
        $request = $_GET['request'];
        switch($request){
            case 'phanloaiView':
                require './process/phanloai/phanloaiView.php';
                break;
            case 'thuonghieuView':
                require './process/thuonghieu/thuonghieuView.php';
                break;
            case 'chucvuView':
                require './process/chucvu/chucvuView.php';
                break;
            case 'hanghoaView':
                require './process/hanghoa/hanghoaView.php';
                break;
            case 'khachhangView':
                require './process/khachhang/khachhangView.php';
                break;
            case 'nhanvienView':
                require './process/nhanvien/nhanvienView.php';
                break;
            case 'nhacungungView':
                require './process/nhacungung/nhacungungView.php';
                break;
            case 'thueView':
                require './process/thue/thueView.php';
                break;
            case 'congnoView':
                require './process/congno/congnoView.php';
                break;
            case 'luongView':
                require './process/tienluong/tienluongView.php';
                break;
            case 'giamgiaView':
                require './process/giamgia/giamgiaView.php';
                break;
            case 'hoadonnhapView':
                require './process/hoadonnhap/hoadonnhapView.php';
                break;
            case 'hoadonbanView':
                require './process/hoadonban/hoadonbanView.php';
                break;
            case 'donbanView':
                require './process/donban/donbanView.php';
                break;
            case 'donnhapView':
                require './process/donnhap/donnhapView.php';
                break;
            case 'hoadonnhapView':
                require './process/hoadonnhap/hoadonnhapView.php';
                break;
            case 'donbanTitle':
                $iddb = $_GET['iddb'];
                require './process/donban/donbanTitleEx.php';
                break;
            case 'donnhapTitle':
                require './process/donnhap/donnhapTitleEx.php';
                break;
            case 'phanquyenView':
                require './process/phanquyen/phanquyenView.php';
                break;
            case 'taikhoanView':
                require './process/taikhoan/taikhoanView.php';
                break;
            case 'profile':
                require './profile.php';
                break;
            case 'help':
                require './support.php';
                break;
            case 'thongkeView':
                require './process/thongke/thongkeViewEx.php';
                break;
            case 'managerTKView':
                require './process/thongke/managerTKView.php';
                break;
            case 'thongkeTitle':
                require './process/thongke/thongkeTitle.php';
                break;
            case 'chamcongView':
                require './process/chamcong/chamcongView.php';
                break;
            case 'trangthaidonbanView':
                require './process/trangthaidonban/trangthaidonbanView.php';
                break;
        }
    }
    else{
        require './default.php';
    }
?>