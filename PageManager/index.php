<?php 
    session_start();
    // session_destroy();
    // setcookie(session_name(), '', time() - 3600, '/');
    if(isset($_SESSION['ADMIN']) || isset($_SESSION['USER']))
    {
        require './database-query/taikhoanCls.php';
        require './database-query/nhanvienCls.php';
        require './database-query/chamcongCls.php';
        require './database-query/phanquyenCls.php';
        $taikhoan = new Taikhoan();
        $nhanvien = new Nhanvien();
        $chamcong = new Chamcong();
        $phanquyen = new Phanquyen();
        if(isset($_SESSION['ADMIN'])){
            $currentDate = date("Y-m-d"); 
            $thang = date("m", strtotime($currentDate)); 
            $nam = date("Y", strtotime($currentDate)); 
            $ngay = date("d", strtotime($currentDate)); 
            $gettk = $taikhoan->TaikhoanGetbyUsername($_SESSION['ADMIN']);
            $getnv = $nhanvien->NhanvienGetbyId($gettk->ID_NV);
            $getcc = $chamcong->ChamCongGetbyIdCheck($getnv->ID_NV,$thang,$nam);
        }
        if(isset($_SESSION['USER'])){
            $currentDate = date("Y-m-d"); 
            $thang = date("m", strtotime($currentDate)); 
            $nam = date("Y", strtotime($currentDate));
            $ngay = date("d", strtotime($currentDate));  
            $gettk = $taikhoan->TaikhoanGetbyUsername($_SESSION['USER']);
            $getnv = $nhanvien->NhanvienGetbyId($gettk->ID_NV);
            $getcc = $chamcong->ChamCongGetbyIdCheck($getnv->ID_NV,$thang,$nam);
        }
    }
    else {
        header('location:login.php');
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Bán Hàng</title>
    <link rel="shortcut icon" href="./images/icon-shop.png">
    <link rel="stylesheet" href="">
    <link rel="stylesheet" href="./styles/style.css">
    <link rel="stylesheet" href="./styles/style-default.css">
    <link rel="stylesheet" href="./styles/style-view.css">
    <link rel="stylesheet" href="./styles/style-bill.css">
    <link rel="stylesheet" href="./styles/style-bill-big.css">
    <link rel="stylesheet" href="./styles/style-profile.css">
    <link rel="stylesheet" href="./styles/style-support.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/css/select2.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body>
    <div class="left">
        <div class="logo">
            <a href="index.php">
                <img class="logo-image" src="./images/LOGO-WEB.png" alt="">
            </a>          
        </div>
        <div class="menu-main">
            <div class="system menu">
                <img class="icon-menu" src="./images/system-update.png" alt="">
                Hệ Thống
            </div>
            <div class="data menu">
                <img class="icon-menu" src="./images/database-management.png" alt="">
                Dữ Liệu
            </div>
            <div class="document menu">
                <img class="icon-menu" src="./images/checklist.png" alt="">
                Hóa Đơn
            </div>
            <div class="statistical menu">
                <img class="icon-menu" src="./images/statistics.png" alt="">
                Thống Kê
            </div>
            <div class="logout menu">
                <a class="tag-a" style="color: white; display: flex; align-items: center;" href="./process/dangnhap/dangnhapAct.php?reqact=Logout">
                    <img class="icon-menu" src="./images/logout.png" alt="">
                    Đăng Xuất
                </a>
            </div>
            <!-- <div class="exit menu" onclick="exit()">
                <img class="icon-menu" src="./images/switch.png" alt="">
                Thoát
            </div> -->
        </div>
        <div class="information">
            <!-- <div class="my-name">Nguyen Hoang Kha</div>
            <div class="my-address">Tran Chien - Cai Rang - Can Tho</div>
            <div class="my-email">nguyenhoangkha1910@gmail.com</div> -->
            <div class="slogan">
                <img src="./images/slogun.jpg" alt="">
            </div>
            <!-- <div class="my-social">
                <a href="https://www.facebook.com/yourfacebookpage" target="_blank" class="facebook-icon icon-social-left">
                    <i class="fab fa-facebook"></i>
                </a>
                <a href="https://www.facebook.com/yourfacebookpage" target="_blank" class="instagram-icon icon-social-left">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="https://www.facebook.com/yourfacebookpage" target="_blank" class="google-icon icon-social-left">
                    <i class="fab fa-google"></i>
                </a>
                <a href="https://www.facebook.com/yourfacebookpage" target="_blank" class="youtube-icon icon-social-left">
                    <i class="fab fa-youtube"></i>
                </a>
            </div> -->
            <hr class="hr-left">
            <div class="copy-right">© MyWeb, All Right Reserved | Designed By</div>
            <div class="my-website">
                <a class="sherlock" href="https://nguyenhoangkha1910.github.io/hoangkha2003/#team" target="_blank">My Team</a>
            </div>
        </div>
    </div>
    <div class="body">
        <div class="body-top">
            <div class="option">
                <div class="title">
                    Trang Quản Lý Bán Hàng Dành Cho Nhân Viên
                </div>
                <div class="images-option">
                    <div class="question">
                        <img class="option-icon question-icon" src="./images/question.png" alt="">
                        <div class="menu-small-question">
                            <div class="lmd-title">Lời Mở Đầu</div>
                            <div class="lmd-content">
                                Thời trang không chỉ là một ngành công nghiệp mà còn là ngôn ngữ của cái đẹp, 
                                sự sáng tạo và biểu tượng của từng cá nhân. Với sức ảnh hưởng mạnh mẽ đối với văn hóa và 
                                xã hội ngày nay, ngành thời trang ngày càng trở thành một lĩnh vực đầy thách thức và cơ hội. 
                            </div>
                            <div class="lco-title">Lời Cảm Ơn</div>
                            <div class="lco-content">
                                Em xin chân thành cảm ơn thầy Nguyễn Chí Cường đã tận tình hướng dẫn bọn em 
                                trong suốt thời gian thực hiện đề tài niên luận. Mặc dù đã có gắng hoàn
                                thành đề tài trong phạm vi và khả năng cho phép nhưng chắc chắn không tránh khỏi những thiếu sót. 
                                Chúng em mong nhận được sự đánh giá và góp ý của quý Thầy (Cô) và các bạn.
                            </div>        
                            <div class="implement-title">
                                Sinh Viên Thực Hiện
                            </div>
                            <div class="implement-body">
                                <div class="info-kha">
                                    <div class="info-name">
                                        Nguyễn Hoàng Kha - 217060159
                                    </div>                            
                                    <div class="social-information">
                                        <a href="https://web.facebook.com/NguyenHoangKha1910/" target="_blank" class="icon-social">
                                            <i class="fab fa-facebook"></i>
                                        </a>
                                        <a href="https://www.instagram.com/sherlock0023/" target="_blank" class="icon-social">
                                            <i class="fab fa-instagram"></i>
                                        </a>
                                        <a href="https://www.facebook.com/yourfacebookpage" target="_blank" class="icon-social">
                                            <i class="fab fa-google"></i>
                                        </a>
                                        <a href="https://www.facebook.com/yourfacebookpage" target="_blank" class="icon-social">
                                            <i class="fab fa-youtube"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="info-khang">
                                    <div class="info-name">
                                        Lê Minh Khang - 217060111 
                                    </div>
                                    <div class="social-information">
                                        <a href="https://web.facebook.com/profile.php?id=100015480962017" target="_blank" class="icon-social">
                                            <i class="fab fa-facebook"></i>
                                        </a>
                                        <a href="https://www.instagram.com/_kangleee/" target="_blank" class="icon-social">
                                            <i class="fab fa-instagram"></i>
                                        </a>
                                        <a href="https://www.facebook.com/yourfacebookpage" target="_blank" class="icon-social">
                                            <i class="fab fa-google"></i>
                                        </a>
                                        <a href="https://www.facebook.com/yourfacebookpage" target="_blank" class="icon-social">
                                            <i class="fab fa-youtube"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>        
                        </div>                    
                    </div>               
                    <div class="setting">
                        <img class="option-icon setting-icon" src="./images/setting.png" alt="">
                        <div class="menu-small-setting">
                            <img width="20px" style="margin-right: 10px;" src="./images/backarrow.png" alt="">
                            Đổi theme
                            <div class="choose-theme">
                                <div class="blue">
                                    <div style="background-color: blue; width: 75%; height: 20px;"></div>
                                    <img width="25px" src="./images/check.png" alt="">
                                </div>
                                <div class="white">
                                    <div style="background-color: white; width: 75%; height: 20px;"></div>
                                    <img width="25px" src="./images/check.png" alt="">
                                </div>
                            </div>
                        </div>
                    </div>    
                    <div class="user">
                        <?php 
                            if($gettk->AVATAR != null){

                        ?>
                                <img class="option-icon user-icon" src="data:image/png;base64,<?php echo ($gettk->AVATAR);?>">
                        <?php
                            }
                            else{
                                if($getnv->GIOITINH == 1){
                            ?>
                                    <img class="option-icon user-icon" src="./images/boy-avatar.jpg" alt="">
                            <?php
                                }
                                else{
                            ?>
                                    <img class="option-icon user-icon" src="./images/girl-avatar.jpg" alt="">
                            <?php
                                }
                            }
                        ?>
                        <div class="menu-small-user">
                            <?php 
                            
                            ?>
                            <div class="profile-name-avatar">
                                <div class="profile-avatar">
                                    <?php 
                                        if($gettk->AVATAR != null){
                                    ?>
                                            <img class="avatar-title" src="data:image/png;base64,<?php echo ($gettk->AVATAR);?>">
                                    <?php
                                        }
                                        else{
                                            if($getnv->GIOITINH == 1){
                                        ?>
                                                <img class="avatar-title" src="./images/boy-avatar.jpg" alt="">
                                        <?php
                                            }
                                            else{
                                        ?>
                                                <img class="" src="./images/girl-avatar.jpg" alt="">
                                        <?php
                                            }
                                        }
                                    ?>
                                </div>
                                <div class="profile-name">
                                    <div class="full-name"><?php echo $getnv->TENNV; ?></div>
                                    <div class="email"><?php echo $getnv->EMAIL; ?></div>
                                </div>
                            </div>
                            <hr>
                            <div class="option-user">
                                <a class="tag-a" href="./index.php?request=profile">
                                    <img class="icon-user" src="./images/user-setting.png" alt="">
                                    Hồ Sơ
                                </a>
                            </div>
                            <div class="option-user diemdanh" style="justify-content: space-between;">
                                <a class="tag-a" style="justify-content: space-between; align-items: center;" href="./process/chamcong/chamcongAct.php?reqact=Diemdanh">
                                    <div style="display: flex; align-items: center;">
                                        <img style="width: 20px; margin-right: 10px;" src="./images/user-attendance.png" alt="">
                                        Điểm Danh
                                    </div>
                                    <?php
                                        if($getcc){
                                            if($getcc->NGAY == $ngay){
                                        ?>
                                                <img class="icon-user icon-diemdanh" src="./images/check-box.png" alt="">
                                        <?php
                                            }
                                            else{
                                        ?>
                                                <img class="icon-user icon-diemdanh" src="./images/check-box-empty.png" alt="">
                                        <?php
                                            }
                                        } 
                                        else{
                                        ?>
                                            <img class="icon-user icon-diemdanh" src="./images/check-box-empty.png" alt="">
                                        <?php
                                        }
                                    ?>
                                </a>
                            </div>
                            <div class="option-user">
                                <a class="tag-a" href="./index.php?request=help">
                                    <img class="icon-user" src="./images/user-help.png" alt="">
                                    Trung Tâm Trợ Giúp
                                </a>
                            </div>
                            <hr>
                            <div class="option-user logout">
                                <a class="tag-a" href="./process/dangnhap/dangnhapAct.php?reqact=Logout">
                                    <img class="icon-user" src="./images/user-logout.png" alt="">
                                    Đăng Xuất
                                </a>
                            </div>
                        </div>
                    </div>                  
                </div>             
            </div>
            <div class="menu-top">
                
            </div>
        </div>
        <div class="body-data">
            <?php 
                // include './process/hoadonban/hoadonbanView.php';
                include './center.php';
            ?>
        </div>
    </div>

    <!-- Menu Top -->
    <!-- He thong -->
    <div class="menu-system menu-top-style">
        <div class="account div-menu-top">
            <a href="index.php?request=taikhoanView">
                <div style="display: flex; justify-content: center; align-items: center; width: 100%; height: 100%;">
                    <div class="menu-icon" style="margin-right: 5px;">
                        <img class="menu-top-icon icon" src="./images/icon-TopMenu/account.png" alt="">
                    </div>       
                    <div class="menu-name">
                        Tài Khoản
                    </div>       
                </div>            
            </a>  
        </div>
        <div class="permission div-menu-top">
            <a href="index.php?request=phanquyenView">
                <div style="display: flex; justify-content: center; align-items: center; width: 100%; height: 100%;">
                    <div class="menu-icon" style="margin-right: 5px;">
                        <img class="menu-top-icon icon" src="./images/icon-TopMenu/permission.png" alt="">
                    </div>       
                    <div class="menu-name">
                        Phân Quyền
                    </div>       
                </div>            
            </a>  
        </div>
    </div>
    <!-- Du lieu -->
    <?php 
        if(isset($_SESSION['USER'])){
            $getuser = $taikhoan->TaikhoanGetbyUsername($_SESSION['USER']);
            $getq = $phanquyen->PhanquyenGetbyId($getuser->ID_PQ);
        }
    ?>
    <div class="menu-data menu-top-style">
        <div class="classification div-menu-top" <?php echo (!isset($_SESSION['ADMIN']) && $getq->MAQUYENQL != 'qlhh') ? 'style="display:none;"' : "" ?> >
            <a href="index.php?request=phanloaiView">
                <div style="display: flex; justify-content: center; align-items: center; width: 100%; height: 100%;">
                    <div class="menu-icon" style="margin-right: 3px;">
                        <img class="menu-top-icon icon" src="./images/icon-TopMenu/classification.png" alt="">
                    </div>       
                    <div class="menu-name">
                        Phân Loại
                    </div>       
                </div>            
            </a>      
        </div>
        <div class="trademark div-menu-top" <?php echo (!isset($_SESSION['ADMIN']) && $getq->MAQUYENQL != 'qlhh') ? 'style="display:none;"' : "" ?>>
            <a href="index.php?request=thuonghieuView">
                <div style="display: flex; justify-content: center; align-items: center; width: 100%; height: 100%;">
                    <div class="menu-icon" style="margin-right: 3px;">
                        <img class="menu-top-icon icon" src="./images/icon-TopMenu/trademark.png" alt="">
                    </div>       
                    <div class="menu-name">
                        Thương Hiệu
                    </div>       
                </div>            
            </a>     
        </div>
        <div class="product div-menu-top" <?php echo (!isset($_SESSION['ADMIN']) && $getq->MAQUYENQL != 'qlhh') ? 'style="display:none;"' : "" ?>>
            <a href="index.php?request=hanghoaView">
                <div style="display: flex; justify-content: center; align-items: center; width: 100%; height: 100%;">
                    <div class="menu-icon" style="margin-right: 1px;">
                        <img class="menu-top-icon icon" src="./images/icon-TopMenu/product.png" alt="">
                    </div>       
                    <div class="menu-name">
                        Hàng Hóa
                    </div>       
                </div>            
            </a>    
        </div>
        <div class="customer div-menu-top" <?php echo (!isset($_SESSION['ADMIN']) && $getq->MAQUYENQL != 'qlkh') ? 'style="display:none;"' : "" ?>>
            <a href="index.php?request=khachhangView">
                <div style="display: flex; justify-content: center; align-items: center; width: 100%; height: 100%;">
                    <div class="menu-icon" style="margin-right: 5px;">
                        <img class="menu-top-icon icon" src="./images/icon-TopMenu/customer.png" alt="">
                    </div>       
                    <div class="menu-name">
                        Khách Hàng
                    </div>       
                </div>            
            </a>  
        </div>
        <div class="debt div-menu-top" <?php echo (!isset($_SESSION['ADMIN']) && $getq->MAQUYENQL != 'qlkh') ? 'style="display:none;"' : "" ?>>
            <a href="index.php?request=congnoView">
                <div style="display: flex; justify-content: center; align-items: center; width: 100%; height: 100%;">
                    <div class="menu-icon" style="margin-right: 5px;">
                        <img class="menu-top-icon icon" src="./images/icon-TopMenu/debt.png" alt="">
                    </div>       
                    <div class="menu-name">
                        Công Nợ
                    </div>       
                </div>            
            </a> 
        </div>
        <div class="position div-menu-top" <?php echo (!isset($_SESSION['ADMIN']) && $getq->MAQUYENQL != 'qlnv') ? 'style="display:none;"' : "" ?>>
            <a href="index.php?request=chucvuView">
                <div style="display: flex; justify-content: center; align-items: center; width: 100%; height: 100%;">
                    <div class="menu-icon" style="margin-right: 1px;">
                        <img class="menu-top-icon icon" src="./images/icon-TopMenu/position.png" alt="">
                    </div>       
                    <div class="menu-name">
                        Chức Vụ
                    </div>       
                </div>            
            </a>    
        </div>
        <div class="employee div-menu-top" <?php echo (!isset($_SESSION['ADMIN']) && $getq->MAQUYENQL != 'qlnv') ? 'style="display:none;"' : "" ?>>
            <a href="index.php?request=nhanvienView">
                <div style="display: flex; justify-content: center; align-items: center; width: 100%; height: 100%;">
                    <div class="menu-icon" style="margin-right: 5px;">
                        <img class="menu-top-icon icon" src="./images/icon-TopMenu/employee.png" alt="">
                    </div>       
                    <div class="menu-name">
                        Nhân Viên
                    </div>       
                </div>            
            </a> 
        </div>
        <div class="timekeeping div-menu-top" <?php echo (!isset($_SESSION['ADMIN']) && $getq->MAQUYENQL != 'qlnv') ? 'style="display:none;"' : "" ?>>
            <a href="index.php?request=chamcongView">
                <div style="display: flex; justify-content: center; align-items: center; width: 100%; height: 100%;">
                    <div class="menu-icon" style="margin-right: 2px;">
                        <img class="menu-top-icon icon" src="./images/icon-TopMenu/timekeeping.png" alt="">
                    </div>       
                    <div class="menu-name">
                        Chấm Công
                    </div>       
                </div>            
            </a> 
        </div>
        <div class="salary div-menu-top" <?php echo (!isset($_SESSION['ADMIN']) && $getq->MAQUYENQL != 'qlnv') ? 'style="display:none;"' : "" ?>>
            <a href="index.php?request=luongView">
                <div style="display: flex; justify-content: center; align-items: center; width: 100%; height: 100%;">
                    <div class="menu-icon" style="margin-right: 5px;">
                        <img class="menu-top-icon icon" src="./images/icon-TopMenu/salary.png" alt="">
                    </div>       
                    <div class="menu-name">
                        Tiền Lương
                    </div>       
                </div>            
            </a> 
        </div>
        <div class="supplier div-menu-top" <?php echo (!isset($_SESSION['ADMIN']) && $getq->MAQUYENQL != 'qlkh') ? 'style="display:none;"' : "" ?>>
            <a href="index.php?request=nhacungungView">
                <div style="display: flex; justify-content: center; align-items: center; width: 100%; height: 100%;">
                    <div class="menu-icon" style="margin-right: 5px;">
                        <img class="menu-top-icon icon" src="./images/icon-TopMenu/supplier.png" alt="">
                    </div>       
                    <div class="menu-name">
                        Nhà Cung Ứng
                    </div>       
                </div>            
            </a> 
        </div>
        <div class="tax div-menu-top" <?php echo (!isset($_SESSION['ADMIN']) && $getq->MAQUYENQL != 'qltgg') ? 'style="display:none;"' : "" ?>> 
            <a href="index.php?request=thueView">
                <div style="display: flex; justify-content: center; align-items: center; width: 100%; height: 100%;">
                    <div class="menu-icon" style="margin-right: 0px;">
                        <img class="menu-top-icon icon" src="./images/icon-TopMenu/tax.png" alt="">
                    </div>       
                    <div class="menu-name">
                        Thuế
                    </div>       
                </div>            
            </a> 
        </div>
        <div class="discount div-menu-top" <?php echo (!isset($_SESSION['ADMIN']) && $getq->MAQUYENQL != 'qltgg') ? 'style="margin-top: 0; padding: 0 0 0 10px; display:none;"' : 'style="margin-top: 0; padding: 0 0 0 10px;"' ?>>
            <a href="index.php?request=giamgiaView">
                <div style="display: flex; justify-content: center; align-items: center; width: 100%; height: 100%;">
                    <div class="menu-icon" style="margin-right: 2px;">
                        <img class="menu-top-icon icon" src="./images/icon-TopMenu/discount.png" alt="">
                    </div>       
                    <div class="menu-name">
                        Giảm Giá
                    </div>       
                </div>            
            </a>  
        </div>
    </div>
    <!-- Hoa Don -->
    <div class="menu-document menu-top-style">
        <div class="document-export-big div-menu-top">
            <a href="index.php?request=donbanView">
                <div style="display: flex; justify-content: center; align-items: center; width: 100%; height: 100%;">
                    <div class="menu-icon" style="margin-right: 5px;">
                        <img class="menu-top-icon icon" src="./images/icon-TopMenu/export.png" alt="">
                    </div>       
                    <div class="menu-name">
                        Đơn Bán
                    </div>       
                </div>            
            </a> 
        </div>
        <div class="status-order div-menu-top">
            <a href="index.php?request=trangthaidonbanView">
                <div style="display: flex; justify-content: center; align-items: center; width: 100%; height: 100%;">
                    <div class="menu-icon" style="margin-right: 5px;">
                        <img class="menu-top-icon icon" src="./images/icon-TopMenu/status-order.png" alt="">
                    </div>       
                    <div class="menu-name">
                        Trạng Thái Đơn Bán
                    </div>       
                </div>            
            </a> 
        </div>
        <div class="document-import div-menu-top">
            <a href="index.php?request=donnhapView">
                <div style="display: flex; justify-content: center; align-items: center; width: 100%; height: 100%;">
                    <div class="menu-icon" style="margin-right: 5px;">
                        <img class="menu-top-icon icon" src="./images/icon-TopMenu/import.png" alt="">
                    </div>       
                    <div class="menu-name">
                        Đơn Nhập
                    </div>       
                </div>            
            </a> 
        </div>
    </div>
    <!-- Thong Ke -->
    <div class="menu-statistical menu-top-style">
        <div class="do-statistical div-menu-top">
            <a href="index.php?request=thongkeView">
                <div style="display: flex; justify-content: center; align-items: center; width: 100%; height: 100%;">
                    <div class="menu-icon" style="margin-right: 0px;">
                        <img class="menu-top-icon icon" src="./images/icon-TopMenu/statistics.png" alt="">
                    </div>       
                    <div class="menu-name">
                        Thống Kê
                    </div>       
                </div>            
            </a> 
        </div>
        <div class="statistical-manager div-menu-top color-of-menu-top">
            <a href="index.php?request=managerTKView">
                <div style="display: flex; justify-content: center; align-items: center; width: 100%; height: 100%;">
                    <div class="menu-icon" style="margin-right: 3px;">
                        <img class="menu-top-icon icon" src="./images/icon-TopMenu/statistics-manager.png" alt="">
                    </div>       
                    <div class="menu-name">
                        Quản Lý Thống Kê
                    </div>       
                </div>            
            </a> 
        </div>
    </div>

    <!-- Script -->
    <script src="./js/jquery-3.7.1.min.js"></script>
    <script src="./js/jquery.js"></script>
    <script src="./js/jquery-bill.js"></script>
    <script src="./js/jquery-check-input.js"></script>
    <script src="./js/jquery-theme.js"></script>
    <script src="./js/js.js"></script>
    <script src="./js/script-default.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function exit() {
            window.location.href = "index.php";
            window.exit();
        }
    </script>
</body>
</html>
