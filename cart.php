<div class="address-cart">
    <div>Giỏ Hàng</div>
    <div class="cart-address">
        <div><a href="index.php">Home</a></div>
        <img style="width: 8px;" src="./images/icon/next-address.png" alt="">
        <div><a href="index.php?reqact=shop">Shop</a></div>
        <img style="width: 8px;" src="./images/icon/next-address.png" alt="">
        <div style="cursor: default;" class="next-address">Giỏ Hàng</div>
    </div>
</div>
<div class="cart-product">
    <div class="list-cart">
        <div>
            <div style="width: 52%;">SẢN PHẨM</div>
            <div style="width: 24%;">SỐ LƯỢNG</div>
            <div style="width: 24%;">TỔNG</div>
        </div>
        <?php
            if(isset($list_ghct)){
                foreach($list_ghct as $ghct){
                    $getHHinCart = $hanghoa->SanphamGetbyId($ghct->ID_SP);
        ?>
        <div class="items-product">
            <hr class="item-hr">
            <div class="item-cart">
                <div class="item-image">
                    <img src="data:image/png;base64,<?php echo $getHHinCart->HINHANH; ?>" alt="">
                </div>
                <div class="item-name">
                    <div><?php echo $getHHinCart->TENSP; ?></div>
                    <div class="cost-product-cart"><?php echo number_format($ghct->GIA, 0, ',', '.') . " ₫"; ?></div>
                    <div class="attribute-cart"><?php echo $ghct->THUOCTINH; ?></div>
                </div>
                <div class="item-quantity">
                    <img class="item-quantity-left" src="./images/icon/next-left.png" alt="" value="<?php echo $ghct->ID_GHCT; ?>"> 
                    <input type="text" value="<?php echo $ghct->SOLUONG; ?>">
                    <img class="item-quantity-right" src="./images/icon/next-right.png" alt="" value="<?php echo $ghct->ID_GHCT; ?>">
                </div>
                <div class="cost-x">
                    <div class="item-cost">
                        <?php echo number_format($ghct->THANHTIEN, 0, ',', '.') . " ₫"; ?>
                    </div>
                    <div class="item-x" value="<?php echo $ghct->ID_GHCT; ?>">
                        <img src="./images/icon/x.png" alt="">
                    </div>
                </div>
            </div>
        </div>
        <?php
            }
        }
        else{
        ?>
            <div style="margin: 150px 0 150px 0; font-weight: 700;"></div>
        <?php
        }
        ?>
        <hr>
        <button class="button-continue" onclick="window.location.href='index.php?request=shop'">TIẾP TỤC MUA SẮM</button>
    </div>
    <div class="pay-cart">
        <form class="form-classification" id="form-go-to-checkout" name="form-classification" method="post" enctype="multipart/form-data" 
                action="index.php?request=checkout">
            <div>
                MÃ GIẢM GIÁ
            </div>
            <div class="code-discount">
                <input type="text" name="code-discount" placeholder="Mã giảm giá">
                <button>ÁP DỤNG</button>
            </div>
            <div class="cart-total">
                <div>TỔNG GIỎ HÀNG</div>
                <div class="total-extra">
                    <div>Tổng phụ</div>
                    <div class="extra-money"><?php echo $gh != null ? number_format($gh->TONGPHU,0,',','.') . " ₫" : "0 ₫"; ?></div>
                </div>
                <div class="total-end">
                    <div>Tổng cộng</div>
                    <div class="total-money"><?php echo $gh != null ? number_format($gh->TONGCONG,0,',','.') . " ₫": "0 ₫"; ?></div>
                </div>
                <input type="submit" value="ĐẾN TRANG THANH TOÁN">
            </div>
        </form>
    </div>
</div>