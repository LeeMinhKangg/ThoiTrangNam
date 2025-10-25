<?php 
    $countCheckout = 0;
    $subTotal = 0;
    $code = 'default';
    if(isset($_POST['code-discount'])){
        $code = $_POST['code-discount'];
    }
    $getggCheckout = $giamgia->GiamgiaSearchCode($code);
    if($getggCheckout != null){
        $tyle = $getggCheckout->TYLE;
    }
    else{
        $tyle = 0;
    }
?>
<div class="address-profile">
    <div>Thanh Toán</div>
    <div class="profile-address">
        <div><a href="index.php">Home</a></div>
        <img style="width: 8px;" src="./images/icon/next-address.png" alt="">
        <div style="cursor: default;" class="next-address">Thanh toán</div>
    </div>
</div>
<form class="form-classification" id="form-checkout" name="form-classification" method="post" enctype="multipart/form-data" 
    action="./PageManager/process/hoadonban/hoadonbanAct.php?reqact=orderOnline&idgh=<?php echo $gh->ID_GH . ($getggCheckout != null ? ('&idgg=' . $getggCheckout->ID_GG ) : '' ); ?>">
    <div class="profile-account">
        <div class="left-profile">
            <div>THÔNG TIN ĐƠN HÀNG</div>
            <hr style="width: 98%; height: 5px; background-color: green;">
            <div class="input-profile">
                <div>Tên</div>
                <input readonly type="text" name="hoten" value="<?php echo $getkhachhang->TENKH; ?>">
            </div>
            <div class="input-profile">
                <div>Email</div>
                <input readonly type="email" name="email" value="<?php echo $gettaikhoan->EMAIL != "" ? $gettaikhoan->EMAIL : ""; ?>">
            </div>
            <div class="input-profile">
                <div>Số điện thoại</div>
                <input readonly type="text" name="sdt" value="<?php echo $getkhachhang->SDT; ?>">
            </div>
            <div class="input-profile">
                <div>Địa chỉ</div>
                <input readonly type="text" name="diachi" value="<?php echo $getkhachhang->DIACHI; ?>">
            </div>
            <div class="input-profile">
                <div>Giới tính</div>
                <div class="radio-sex">
                    <input disabled type="radio" name="gioitinh" <?php echo $getkhachhang->GIOITINH == 1 ? "checked" : ""; ?> value="nam" id="nam">
                    <label for="nam">Nam</label>
                    <input disabled type="radio" name="gioitinh" <?php echo $getkhachhang->GIOITINH == 0 ? "checked" : ""; ?> value="nu" id="nu">
                    <label for="nu">Nữ</label>
                    <input disabled type="radio" name="gioitinh" <?php echo is_null($getkhachhang->GIOITINH ) ? "checked" : ""; ?> value="khac" id="khac">
                    <label for="khac">Khác</label>
                </div>
            </div>
            <div class="input-profile">
                <div>Ngày sinh</div>
                <input readonly type="date" name="ngaysinh" value="<?php echo $getkhachhang->NGAYSINH != "" ? $getkhachhang->NGAYSINH : ""; ?>">
            </div>
            <hr style="margin-top: 10px; width: 98%;">
            <!-- <div class="button-update"><input type="submit" value="CẬP NHẬT"></div> -->
        </div>
        <div class="right-checkout">
            <div class="checkout-title">ĐƠN HÀNG CỦA BẠN</div>
            <hr style="margin-bottom: 30px;">
            <div class="product-checkout-title">
                <div>Sản phẩm</div>
                <div>Tổng</div>
            </div>
            <?php 
                foreach($list_ghct as $ghct){
                    $gethhCheckout = $hanghoa->SanphamGetbyId($ghct->ID_SP);
                    $subTotal += $ghct->THANHTIEN;
            ?>
                    <div class="list-product-checkout">
                        <div><?php echo "0" . ++$countCheckout . ". " . $gethhCheckout->TENSP . " x " . $ghct->SOLUONG; ?></div>
                        <div><?php echo number_format($ghct->THANHTIEN, 0, ',', '.') . " ₫"; ?></div>
                    </div>
            <?php
                }
            ?>
            <hr style="margin: 20px 0;">
            <div class="checkout-subtotal">
                <div>Tổng phụ</div>
                <div><?php echo number_format($subTotal, 0, ',', '.') . " ₫"; ?></div>
            </div>
            <div class="checkout-total">
                <div>Tổng</div>
                <div><?php echo number_format($subTotal - ($subTotal * $tyle / 100), 0, ',', '.') . " ₫"; ?></div>
            </div>
            <hr style="margin: 15px 0;">
            <div class="method-pay">Phương thức thanh toán</div>
            <div class="list-method">
                <div>
                    <input required type="radio" name="thanhtoan" value="nhanhang" id="nhanhang"> 
                    <label for="nhanhang">Thanh toán khi nhận hàng</label>
                </div>
                <div>
                    <input required type="radio" name="thanhtoan" value="thenganhang" id="thenganhang"> 
                    <label for="thenganhang">Thanh toán thẻ ngân hàng</label>
                </div>
                <div>
                    <input required type="radio" name="thanhtoan" value="vidientu" id="vidientu"> 
                    <label for="vidientu">Thanh toán bằng ví điện tử</label>
                </div>
            </div>
            <div class="button-checkout">
                <button>ĐẶT HÀNG</button>
            </div>
        </div>
    </div>
</form>