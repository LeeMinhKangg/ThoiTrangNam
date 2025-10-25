<?php 
    $type = "bestSeller";
    $countNumber = 0;
    $list_HH = array();
    $list_HHH = $hanghoa->SanphamGetAll();
    if(isset($_GET['type'])){
        $type = $_GET['type'];
    }
    if($type == 'bestSeller'){
        foreach($list_HHH as $HH){
            $checkSP = $donbanct->DonbanCTGetbyIDHanghoa($HH->ID_SP);
            if(count($checkSP) > 10){
                $list_HH[$countNumber++] = $HH;
            }
        }
    }
    else if($type == "newArrive"){
        foreach($list_HHH as $HH){
            $getdgb = $dongiaban->DongiabanGetbyIdHangHoa($HH->ID_SP);
            $currentNow = date('Y-m-d');
            $getday = $getdgb->TUNGAY;
            $minus = floor((strtotime($currentNow) - strtotime($getday))/ (60*60*24));
            if($minus <= 3){
                $list_HH[$countNumber++] = $HH;
            }
        }
    }
    else{
        foreach($list_HHH as $HH){
            if($HH->ID_GG != null){
                $list_HH[$countNumber++] = $HH;
            }
        }
    }
?>
<div class="banner">
    <img class="banner-image" src="./images/hero-we/hero-1.jpg" alt="">
    <div class="back-arrow">
        <img class="icon-banner" src="./images/icon/back.png" alt="">
    </div>
    <div class="mid-arrow">
        <div class="banner-name">SƯU TẬP MÙA HÈ</div>
        <div class="banner-type">ÁO - QUẦN</div>
        <div class="banner-brand">GUCCI 2024</div>
        <div class="banner-describe">Thời trang không chỉ là trang phục, đó là cách diễn đạt cá nhân, là ngôn ngữ của phong cách và sự tự tin. Khám phá phong cách của bạn, để thế giới biết bạn là ai.</div>
        <button class="button">
            SHOP NOW
            <img width="20px" src="./images/icon/next-banner.png" alt="">
        </button>
    </div>
    <div class="banner-society">
        <a href="https://www.facebook.com/NguyenHoangKha1910/" target="_blank"><img src="./images/icon/facebook.png" alt=""></a>
        <a href="https://twitter.com/nguy19605088" target="_blank"><img src="./images/icon/twitter.png" alt=""></a>
        <a href="https://www.instagram.com/sherlock0023/" target="_blank"><img src="./images/icon/instagram.png" alt=""></a>
        <a href="https://www.wechat.com/vi/" target="_blank"><img src="./images/icon/wechat.png" alt=""></a>
    </div>
    <div class="next-arrow">
        <img class="icon-banner" src="./images/icon/next.png" alt="">
    </div>
</div>
<div class="popular">
    <img class="popular-image-1" src="./images/popular/popular-1.jpg" alt="">
    <div class="popular-1">
        <div class="popular-1-title">
            QUẦN ÁO 2024
        </div>
        <div class="popular-1-shop" onclick="window.location.href = 'index.php?request=shop&categories=18';">
            MUA NGAY
        </div>
    </div>
    <img class="popular-image-2" src="./images/popular/popular-2.jpg" alt="">
    <div class="popular-2">
        <div class="popular-2-title">
            PHỤ KIỆN
        </div>
        <div class="popular-2-shop" onclick="window.location.href = 'index.php?request=shop&categories=20';">
            MUA NGAY
        </div>
    </div>
    <img class="popular-image-3" src="./images/popular/popular-3.jpg" alt="">
    <div class="popular-3">
        <div class="popular-3-title">
            GIÀY MÙA XUÂN
        </div>
        <div class="popular-3-shop" onclick="window.location.href = 'index.php?request=shop&categories=21';">
            MUA NGAY
        </div>
    </div>
</div>
<div class="product-popular">
    <div class="popular-kind">
        <div class="best-seller">Bán Chạy Nhất</div>
        <div class="new-arrive">Mới Đến</div>
        <div class="hot-sale">Giảm Giá Sốc</div>
    </div>
    <div class="product">
    <?php 
            foreach($list_HH as $HH){
                $checkSP = null;
                if($gh != null){
                    $checkSP = $giohangct->GiohangCTGetbyIdTKandSP($gh->ID_GH, $HH->ID_SP);
                }
        ?>
                <div class="product-1">
                    <div class="product-image-big">
                        <img src='data:image/png;base64,<?php echo ($HH->HINHANH); ?>'/>
                    </div>
                    <div class="add-cart" style="<?php echo $checkSP != null ? 'color: rgb(0, 213, 75);' : ''; ?>" value="<?php echo isset($_SESSION['USERNAME']) ? $HH->ID_SP . " " . $gettaikhoan->ID_TK : ""; ?>"><img style="width: 10px;" src="<?php echo $checkSP != null ? './images/icon/check.png' : './images/icon/plus.png'; ?>" alt=""> 
                        <span><?php echo $checkSP != null ? "Đã Thêm Vào Giỏ Hàng" : "Thêm Giỏ Hàng" ?></span>
                    </div>
                    <div class="option-cart">
                        <div class="cart-heart <?php echo isset($_SESSION['USERNAME']) ? 'cart-heart-click' : ''; ?>" value="<?php echo isset($_SESSION['USERNAME']) ? $gettaikhoan->ID_TK . " " . $HH->ID_SP : ""; ?>">
                            <?php 
                                if(isset($_SESSION['USERNAME'])){
                                    $getspyt = $sanphamyeuthich->SanphamYTGetByIDTKAndIDSP($gettaikhoan->ID_TK, $HH->ID_SP);
                                    if($getspyt != null){
                                ?>
                                        <img class="icon" src="./images/icon/heart-fill.png" alt="">
                                <?php
                                    }
                                    else{
                                ?>
                                        <img class="icon" src="./images/icon/heart.png" alt="">
                                <?php
                                    }
                                }
                                else{
                                ?>
                                        <img class="icon" src="./images/icon/heart.png" alt="">
                                <?php
                                }
                            ?>
                        </div>
                        <div class="cart-search" value="<?php echo $HH->ID_SP; ?>">
                            <img class="icon" src="./images/icon/search.png" alt="">
                        </div>
                    </div>
                    <div class="product-name">
                        <?php echo $HH->TENSP; ?>   
                    </div>
                    <div class="product-star">
                        <img class="star-1" src="./images/icon/star-fill.png" alt="">
                        <img class="star-2" src="./images/icon/star-fill.png" alt="">
                        <img class="star-3" src="./images/icon/star.png" alt="">
                        <img class="star-4" src="./images/icon/star.png" alt="">
                        <img class="star-5" src="./images/icon/star.png" alt="">
                    </div>
                    <div class="product-cost">
                        <?php
                            $getdongia = $dongiaban->DongiabanGetbyIdHangHoa($HH->ID_SP);
                            echo number_format($getdongia->GIATIEN, 0, ',', '.') . " ₫";
                        ?>
                    </div>
                    <?php 
                        $currentNow = date('Y-m-d');
                        $getday = $getdongia->TUNGAY;
                        $minus = floor((strtotime($currentNow) - strtotime($getday))/ (60*60*24));
                        if($minus <= 3){
                    ?>
                            <div class="sticker-new">
                                NEW
                            </div>
                    <?php
                        }else if($HH->ID_GG != null){
                        ?>
                            <div class="sticker-sale">
                                SALE
                            </div>
                    <?php
                        }
                        else{
                            
                        }
                    ?>
                </div>
        <?php
            }
        ?>
    </div>
</div> 
<div class="hot-timer">
    <?php
        $getggSale = $giamgia->GiamgiaGetbyId(8);
        $gethhsaleOf = ($hanghoa->SanphamGetbyIdGiamgia($getggSale->ID_GG))[0];
        $getdgbSale = $dongiaban->DongiabanGetbyIDHanghoa($gethhsaleOf->ID_SP);
        $remaining = $getdgbSale->GIATIEN - ($getdgbSale->GIATIEN * $getggSale->TYLE / 100);
    ?>
    <div class="timer-kind">
        <p>Quần Áo</p>
        <p>Giày Dép</p>
        <p>Phụ Kiện</p>
    </div>
    <div class="image-timer">
        <img src="data:image/png;base64,<?php echo $gethhsaleOf->HINHANH; ?>" alt="">
        <div class="sale-of">
            <p>Sale Of</p>
            <p class="timer-cost"><?php echo number_format($remaining, 0, ',', '.'). " ₫"; ?></p>
        </div>
    </div>
    <div class="timer-shop">
        <p style="color: rgb(209, 0, 0); font-weight: bold;">GIAO DỊCH TRONG TUẦN</p>
        <p class="name-product-timer"><?php echo $gethhsaleOf->TENSP; ?></p>
        <div>
            <div class="countdown">
                <div class="day">30</div>
                <img class="icon-countdown" src="./images/icon/colon.png" alt="">
                <div class="hour">14</div>
                <img class="icon-countdown" src="./images/icon/colon.png" alt="">
                <div class="minute">19</div>
                <img class="icon-countdown" src="./images/icon/colon.png" alt="">
                <div class="second">30</div>
            </div>
            <div class="attr-countdown">
                <div style="margin-left: 5px;">Days</div>
                <div style="margin-left: 65px;">Hours</div>
                <div style="margin-left: 50px;">Minutes</div>
                <div style="margin-left: 45px;">Seconds</div>
            </div>
            <button class="button-default" onclick="window.location.href = 'index.php?request=detail&idhh=<?php echo $gethhsaleOf->ID_SP; ?>' ">MUA NGAY</button>
        </div>
    </div>
</div>
<div class="instagram">
    <div class="instagram-image">
        <img src="./images/instagram/instagram-1.jpg" alt="">
        <img src="./images/instagram/instagram-2.jpg" alt="">
        <img src="./images/instagram/instagram-3.jpg" alt="">
        <img src="./images/instagram/instagram-4.jpg" alt="">
        <img src="./images/instagram/instagram-5.jpg" alt="">
        <img src="./images/instagram/instagram-6.jpg" alt="">
    </div>
    <div class="instagram-story">
        <div>Instagram</div>
        <div style="width: 330px; color: rgb(61, 61, 61); font-weight: lighter;">
            Thời trang nam không chỉ là cách để bạn mặc trên người mình, mà còn là 
            cách để bạn thể hiện bản thân và phản ánh cái tôi của mình.
        </div>
        <div class="hash-tag">
            #Double_KS
        </div>
    </div>
</div>