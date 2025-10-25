<?php 
    $idhh = $_GET['idhh'];
    $gethhdetail = $hanghoa->SanphamGetbyId($idhh);
    $getttdetail = $hanghoathuoctinh->HanghoaTTGetByIDSP($idhh);
    $getdgbdetail = $dongiaban->DongiabanGetbyIdHangHoa($idhh);
    $getlhdetail  = $phanloai->PhanloaiGetbyId($gethhdetail->ID_PL);
    $list_HH = $hanghoa->SanphamOfPhanloai($gethhdetail->ID_PL);
    $count = 0;
?>
<div class="detail-product">
    <div class="detail-address">
        <div><a href="index.php">Home</a></div>
        <img style="width: 8px;" src="./images/icon/next-address.png" alt="">
        <div><a href="index.php?request=shop">Shop</a></div>
        <img style="width: 8px;" src="./images/icon/next-address.png" alt="">
        <div style="cursor: default;" class="next-address">Sản Phẩm</div>
    </div>
    <div class="image-detail">
        <img src='data:image/png;base64,<?php echo ($gethhdetail->HINHANH); ?>'/>
    </div>
    <div class="list-images">
        <img src='data:image/png;base64,<?php echo ($gethhdetail->HINHANH); ?>'/>
        <img src='data:image/png;base64,<?php echo ($getttdetail->ANH1); ?>'/>
        <img src='data:image/png;base64,<?php echo ($getttdetail->ANH2); ?>'/>
        <img src='data:image/png;base64,<?php echo ($getttdetail->ANH3); ?>'/>
    </div>
</div>
<div class="choose-cart">
    <div class="name-product-title"><?php echo $gethhdetail->TENSP; ?></div>
    <div class="detail-star">
        <img class="star-1" src="./images/icon/star-fill.png" alt="">
        <img class="star-2" src="./images/icon/star-fill.png" alt="">
        <img class="star-3" src="./images/icon/star.png" alt="">
        <img class="star-4" src="./images/icon/star.png" alt="">
        <img class="star-5" src="./images/icon/star.png" alt="">
    </div>
    <div class="cost-detail">
        <?php 
            if($gethhdetail->ID_GG == null){
        ?>
                <div class="cost-now"><?php echo number_format($getdgbdetail->GIATIEN,0,',','.') . "  ₫"; ?></div>
        <?php
            }
            else{
                $getgg = $giamgia->GiamgiaGetbyId($gethhdetail->ID_GG);
                $tienconlai = $getdgbdetail->GIATIEN - ($getdgbdetail->GIATIEN * (int)$getgg->TYLE / 100);
        ?>
                <div class="cost-now"><?php echo number_format($tienconlai,0,',','.') . "  ₫"; ?></div>
                <div class="cost-discount"><?php echo number_format($getdgbdetail->GIATIEN,0,',','.') . "  ₫"; ?></div>
        <?php
            }
        ?>
    </div>
    <div class="detail-cart">           
        <?php echo $getttdetail->MOTA; ?>
    </div>
    <div class="size-color">
        <div class="product-size">
            Size:
            <?php 
                $size = $getttdetail->SIZE;
                $sizeArr = explode(",", $size);
                foreach($sizeArr as $arr){
            ?>
                    <button class="<?php echo "size-" . $arr; ?>"><?php echo $arr; ?></button>
            <?php
                }
            ?>
        </div>
        <div class="product-color">
            Color: 
            <div class="black"></div>
            <div class="blue"></div>
            <div class="yellow"></div>
            <div class="red"></div>
            <div class="white"></div>
        </div>
    </div>
    <div class="number-add">
        <div class="choose-number">
            <input type="text" value="1" name="number-detail" id="number-detail">
            <img class="icon-up" src="./images/icon/next-up.png" alt="">
            <img class="icon-down" src="./images/icon/next-down.png" alt="">
        </div>
        <button class="add-cart-detail" value="<?php echo $gethhdetail->ID_SP; ?>">THÊM GIỎ HÀNG</button>
        <button class="buy-right-now" value="<?php  echo $gethhdetail->ID_SP; ?>">MUA NGAY</button>
    </div>
    <div class="detail-favourite" value="<?php echo $gethhdetail->ID_SP; ?>">
        <?php 
            if(isset($_SESSION['USERNAME'])){
                $getspytdetail = $sanphamyeuthich->SanphamYTGetByIDTKAndIDSP($gettaikhoan->ID_TK, $gethhdetail->ID_SP);
                if($getspytdetail != null){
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
        THÊM VÀO SẢN PHẨM YÊU THÍCH
    </div>
    <div class="hr-div">
        <hr>
        <div>Thanh Toán An Toàn</div>
    </div>
    <div class="details-payment">
        <img src="./images/details-payment.png" alt="">
    </div>
    <div class="tag-categories">
        Loại hàng: 
        <span><?php echo $getlhdetail->TENPL; ?></span>
    </div>
    <div class="tag-tag">
        Tag:
        <span><?php echo $getttdetail->TAGS; ?></span>
    </div>
</div>
<div class="detail-show">
    <div>
        Mô Tả
    </div>
    <hr>
    <div class="detail-content">
        <div>
            Thông Tin Sản Phẩm
        </div>
        <div>
            <?php echo $getttdetail->THONGTINSANPHAM; ?>
        </div>
        <div>
            Chất Liệu Sử Dụng
        </div>
        <div>
            <?php echo $getttdetail->CHATLIEU; ?>
        </div>
    </div>
</div>
<div class="related">
    <div>
        Sản Phẩm Liên Quan
    </div>
    <div style="display: flex; justify-content: center; width: 100%; margin-bottom: 80px;">
        <div class="product-related">
        <?php 
            foreach($list_HH as $HH){
                $count++;
                if($count == 9){
                    break;
                }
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
                    <div class="sticker-new">
                        NEW
                    </div>
                </div>
        <?php
            }
        ?>
        </div>
    </div>
</div>