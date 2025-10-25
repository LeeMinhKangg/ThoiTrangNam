<?php 
    session_start();
    $gh = null;
    if(isset($_SESSION['USERNAME']))
    {
        require './PageManager/database-query/taikhoanKhachhangCls.php';
        require './PageManager/database-query/khachhangCls.php';
        require './PageManager/database-query/sanphamYeuthichCls.php';
        require './PageManager/database-query/hanghoaCls.php';
        require './PageManager/database-query/dongiabanCls.php';
        require './PageManager/database-query/giohangCls.php';
        require './PageManager/database-query/giohangCTCls.php';
        require './PageManager/database-query/hanghoaThuoctinhCls.php';
        require './PageManager/database-query/phanloaiCls.php';
        require './PageManager/database-query/giamgiaCls.php';
        require './PageManager/database-query/thuonghieuCls.php';
        require './PageManager/database-query/donbanCls.php';
        require './PageManager/database-query/donbanCTCls.php';
        require './PageManager/database-query/trangthaidonbanCls.php';
        $donban = new Donban();
        $donbanct = new DonbanCT();
        $thuonghieu = new Thuonghieu();
        $taikhoan = new TaikhoanKH();
        $khachhang = new Khachhang();
        $sanphamyeuthich = new SanphamYT();
        $hanghoa = new Sanpham();
        $dongiaban = new Dongiaban();
        $giohang = new Giohang();
        $giohangct = new GiohangCT();
        $hanghoathuoctinh = new HanghoaTT();
        $phanloai = new Phanloai();
        $giamgia = new Giamgia();
        $trangthaidonban = new TrangthaiDB();
        $gettaikhoan = $taikhoan->TaikhoanKHGetbyUsername($_SESSION['USERNAME']);
        $getkhachhang = $khachhang->KhachhangGetbyId($gettaikhoan->ID_KH);
        $list_spyt = $sanphamyeuthich->SanphamYTGetByIDTK($gettaikhoan->ID_TK);
        $gh = $giohang->GiohangGetbyIdTK($gettaikhoan->ID_TK);
        if($gh != null){
            $list_ghct = $giohangct->GiohangCTGetbyIdGH($gh->ID_GH);
        }
        $list_PL  = $phanloai->PhanloaiGetAll();
    }
    else {
        require './PageManager/database-query/taikhoanKhachhangCls.php';
        require './PageManager/database-query/khachhangCls.php';
        require './PageManager/database-query/sanphamYeuthichCls.php';
        require './PageManager/database-query/hanghoaCls.php';
        require './PageManager/database-query/dongiabanCls.php';
        require './PageManager/database-query/giohangCls.php';
        require './PageManager/database-query/giohangCTCls.php';
        require './PageManager/database-query/hanghoaThuoctinhCls.php';
        require './PageManager/database-query/phanloaiCls.php';
        require './PageManager/database-query/giamgiaCls.php';
        require './PageManager/database-query/thuonghieuCls.php';
        require './PageManager/database-query/donbanCls.php';
        require './PageManager/database-query/donbanCTCls.php';
        $donban = new Donban();
        $donbanct = new DonbanCT();
        $thuonghieu = new Thuonghieu();
        $taikhoan = new TaikhoanKH();
        $khachhang = new Khachhang();
        $sanphamyeuthich = new SanphamYT();
        $hanghoa = new Sanpham();
        $dongiaban = new Dongiaban();
        $giohang = new Giohang();
        $giohangct = new GiohangCT();
        $hanghoathuoctinh = new HanghoaTT();
        $phanloai = new Phanloai();
        $giamgia = new Giamgia();
        $list_PL  = $phanloai->PhanloaiGetAll();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Double KS Store</title>
    <link rel="stylesheet" href="./styles/style.css">
    <link rel="stylesheet" href="./styles/style-shop.css">
    <link rel="stylesheet" href="./styles/style-cart.css">
    <link rel="stylesheet" href="./styles/style-detail.css">
    <link rel="stylesheet" href="./styles/style-checkout.css">
    <link rel="stylesheet" href="./styles/style-profile.css">
    <link rel="stylesheet" href="./styles/style-order.css">
    <link rel="shortcut icon" href="./images/logo-short.png">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body>
    <div class="account-check" value="<?php echo isset($_SESSION['USERNAME']) ? $gettaikhoan->ID_TK : ""; ?>"></div>
    <div class="loader"></div>
    <div class="search-main">
      <div>
          x
      </div>
      <input type="text" placeholder="Search here....">
    </div>
    <div class="header-main">
        <div class="header-free">Miễn phí ship, đảm bảo hoàn trả hoặc hoàn tiền trong 30 ngày.</div>
        <div class="option-header">
            <div class="support">Hỗ Trợ</div>
            <div class="language">Tiếng Việt</div>
            <?php 
                if(isset($_SESSION['USERNAME'])){
            ?>
                    <div class="profile">
                        <a href="index.php?request=yourAccount"><?php echo $getkhachhang->TENKH; ?></a>
                        <div class="menu-profile">
                            <a href="index.php?request=yourAccount"><div>Tài Khoản Của Tôi</div></a>
                            <a href="index.php?request=yourOrder"><div>Đơn Mua</div></a>
                            <a href="./Login/loginAct.php?reqact=Logout"><div>Đăng Xuất</div></a>
                        </div>
                    </div>
            <?php
                }
                else{
            ?>
                    <div class="profile"><a href="./Login/index.php">Đăng nhập</a></div>
            <?php
                }
            ?>
        </div>
    </div>
    <div class="menu-main">
        <div class="logo-main">
            <a href="index.php">
                <img src="./images/logo-4.png" alt="">
            </a>
        </div>
        <div class="menu">
            <div class="menu-home">
                <a href="index.php">Home</a>
            </div>
            <div class="menu-shop">
                <a href="index.php?request=shop">Shop</a>
            </div>
            <div class="menu-categories">
                Categories
                <div class="menu-categories-show">
                    <?php 
                        foreach($list_PL as $pl){
                    ?>
                        <a href="index.php?request=shop&categories=<?php echo $pl->ID_PL; ?>"><div value="<?php echo $pl->ID_PL; ?>"><?php echo $pl->TENPL; ?></div></a>
                    <?php
                        }
                    ?>
                </div>
            </div>
            <div class="menu-blog">Blog</div>
            <div class="menu-contact">Contacts</div>
        </div>
        <div class="search-cart">
            <div class="search">
                <img class="icon" src="./images/icon/search.png" alt="">
            </div>
            <div class="heart" <?php echo isset($_SESSION['USERNAME']) ? '' : 'onclick="window.location.href = \'Login/index.php\' "'; ?>>
                <img class="icon" src="./images/icon/heart.png" alt="">
                <?php 
                        if(isset($_SESSION['USERNAME'])){
                ?>
                    <div class="heart-number-title">
                <?php
                            echo count($list_spyt);
                ?>
                    </div>
                <?php
                        }
                ?>
                <?php 
                    if(isset($_SESSION['USERNAME'])){
                ?>
                        <div class="menu-heart">
                            <div>SẢN PHẨM YÊU THÍCH</div>
                            <hr>
                            <div class="heart-quantity">Số lượng: <span style="font-weight: 700;"><?php echo count($list_spyt) ?></span></div>
                            <?php 
                                foreach($list_spyt as $spyt){
                                    $gethanghoa = $hanghoa->SanphamGetbyId($spyt->ID_SP);
                            ?>
                                    <div class="list-heart">
                                        <div class="heart-product" value="<?php echo $gethanghoa->ID_SP; ?>">
                                            <div class="heart-product-image">
                                                <img src='data:image/png;base64,<?php echo ($gethanghoa->HINHANH); ?>'/>
                                            </div>
                                            <div class="heart-product-information">
                                                <div><?php echo $gethanghoa->TENSP; ?></div>
                                                <div>
                                                    <?php 
                                                        $getdgb = $dongiaban->DongiabanGetbyIdHangHoa($gethanghoa->ID_SP);
                                                        echo $getdgb->GIATIEN . ' đ';
                                                    ?>
                                                </div>  
                                            </div>
                                            <div class="heart-product-delete" value="<?php echo $spyt->ID_SPYT; ?>">
                                                <img src="./images/icon/x.png" alt="">
                                            </div>
                                        </div>
                                        <hr>
                                    </div>
                            <?php
                                }
                            ?>
                        </div>
                <?php
                    }
                ?>
                
            </div>
            <div class="cart">
                <a href="./index.php?request=cart">
                    <img class="icon" src="./images/icon/cart.png" alt="">
                    <?php 
                            if(isset($_SESSION['USERNAME'])){
                    ?>
                        <div class="cart-number-title">
                    <?php
                                echo $gh != null ? $gh->TONGSOSP : "0";
                    ?>
                        </div>
                    <?php
                            }
                    ?>
                </a>
            </div>
        </div>
    </div>
    <div class="body-main">
        <?php require './center.php'; ?>
    </div>
    <div class="bottom-main">
        <div class="bottom-main-top">
            <div class="bottom-left">
                <img style="width: 196px;" src="./images/footer-logo-2.png" alt="">
                <div>
                    Khách hàng là trung tâm của mô hình kinh doanh độc đáo của chúng tôi, bao gồm cả thiết kế.
                </div>
                <img src="./images/payment.png" alt="">
            </div>
            <div class="bottom-mid">
                <div style="font-weight: 700; margin-bottom: 22px; color: white;">SHOPPING</div>
                <div onclick="window.location.href = 'index.php?request=shop&categories=18';">Quần Áo</div>
                <div onclick="window.location.href = 'index.php?request=shop&categories=20';">Phụ Kiện</div>
                <div onclick="window.location.href = 'index.php?request=shop&categories=24';">Đồ Ngủ</div>
                <div onclick="window.location.href = 'index.php?request=shop&categories=21';">Giày Dép</div>
                <div onclick="window.location.href = 'index.php?request=shop&categories=23';">Trang Sức</div>
            </div>
            <div class="bottom-right">
                <div style="font-weight: 700; margin-bottom: 22px; color: white;">BẢN TIN</div>
                <div style="color:rgb(167, 167, 167); width: 265px;">
                    Hãy là người đầu tiên biết về hàng mới, sách tra cứu, khuyến mại và khuyến mãi!
                </div>
                <div class="bottom-email">
                    <input type="text" placeholder="Your email" name="your-email" id="your-email">
                    <img src="./images/icon/email.png" alt="">
                </div>
            </div>
        </div>
        <hr style="margin: 20px 150px; border: none; background-color: rgb(90, 90, 90); height: 0.1px;">
        <div style="text-align: center; line-height: 30px; padding-bottom: 10px;">
            Địa chỉ: Nhà trọ Diệu Hiền, đường số 5, Phường Lê Bình, Quận Cái Răng, Thành phố Cần Thơ, Việt Nam<br> Tổng đài hỗ trợ: 19001221 - Email: doublek@gmail.com
        </div>
    </div>
    
    <!-- script -->
    <script src="./js/jquery-3.7.1.min.js"></script>
    <script src="./js/jquery.js"></script>
</body>
</html>