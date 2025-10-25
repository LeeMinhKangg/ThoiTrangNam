<?php 
    if(isset($_GET['search'])){
        $search = $_GET['search'];
        $list_db = $donban->DonbanSearchByKhachhangAndNameSP($gettaikhoan->ID_KH, $search);
    }
    else{
        $list_db = $donban->DonbanSearchByKhachhang($gettaikhoan->ID_KH);
        // $list_db = $donban->DonbanGetAll();
    }
?>
<div class="address-cart">
    <div>Đơn mua</div>
    <div class="cart-address">
        <div><a href="index.php">Home</a></div>
        <img style="width: 8px;" src="./images/icon/next-address.png" alt="">
        <div style="cursor: default;" class="next-address">Đơn Mua</div>
    </div>
</div>
<div class="body-order">
    <div class="order-menu">
        <div class="order-all" value="<?php echo 'all'; ?>">
            Tất cả
        </div>
        <div class="order-waiting-pay" value="<?php echo "WAITINGTOPAY" ?>">
            Chờ thanh toán
        </div>
        <div class="order-transport" value="<?php echo "TRANSPORT" ?>">
            Vận chuyển
        </div>
        <div class="order-delivery" value="<?php echo "WAITINGTODELIVERY" ?>">
            Chờ giao hàng
        </div>
        <div class="order-complete" value="<?php echo "COMPLETE" ?>">
            Hoàn thành
        </div>
        <div class="order-cancel" value="<?php echo "CANCEL" ?>">
            Đã hủy
        </div>
    </div>
    <div class="search-order">
        <img src="./images/icon/search-gray-left.png" alt="">
        <input type="text" placeholder="Nhập tên sản phẩm để tìm kiếm" value="<?php echo isset($_GET['search']) ? $search : ""; ?>">
    </div>
    <div class="container-order">
        <?php 
            foreach($list_db as $db){
            ?>
                <div class="list-order">
                    <div class="top-list">
                        <div class="top-list-left">
                            Cửa Hàng Thời Trang Nam - Double KS
                        </div>
                        <div class="top-list-right">
                            <div>
                                <?php 
                                    $getttdb = $trangthaidonban->trangthaiDBGetByID($db->ID_TTDB);
                                    if($getttdb->MATRANGTHAI == 'COMPLETE'){
                                        echo "Giao hàng thành công";
                                    }
                                    else{
                                        echo "Giao hàng chưa thành công";
                                    }
                                ?>
                            </div>
                            <div>
                                <?php 
                                    $getttdb = $trangthaidonban->trangthaiDBGetByID($db->ID_TTDB);
                                    echo mb_strtoupper($getttdb->TENTRANGTHAI, 'UTF-8')
                                ?>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <?php 
                        $list_dbct = $donbanct->DonbanCTGetbyIDDonban($db->ID_DB);
                        foreach($list_dbct as $dbct){
                            $gethhdb = $hanghoa->SanphamGetbyId($dbct->ID_SP);
                            $getttdb = $thuonghieu->ThuonghieuGetbyID($gethhdb->ID_TH);
                    ?>
                            <div class="list-each-product">
                                <div class="order-product">
                                    <div class="image-order">
                                        <img src="data:image/png;base64,<?php echo $gethhdb->HINHANH;  ?>" alt="">
                                    </div>
                                    <div class="information-order">
                                        <div>
                                            <?php 
                                                echo $gethhdb->TENSP . " thuộc thương hiệu " . $getttdb->TENTH;
                                            ?>
                                        </div>
                                        <div>
                                            Phân loại hàng:
                                            <?php 
                                                echo $dbct->THUOCTINH;
                                            ?>
                                        </div>
                                        <div>
                                            <?php 
                                                echo "x" . $dbct->SOLUONG;
                                            ?>
                                        </div>
                                    </div>
                                    <div class="cost-order">
                                    <?php 
                                        if($gethhdb->ID_GG != null){
                                    ?>  
                                            <div class="cost-order-old">
                                                <?php echo number_format($dbct->THANHTIEN, 0, ',', '.') . " ₫"; ?>
                                            </div>
                                            <div class="cost-order-discount">
                                                <?php 
                                                    $getgghh = $giamgia->GiamgiaGetbyId($gethhdb->ID_GG);
                                                    echo number_format($dbct->THANHTIEN - ($dbct->THANHTIEN * $getgghh->TYLE / 100), 0, ',', '.') . " ₫";
                                                ?>
                                            </div>
                                    <?php
                                        }
                                        else{
                                    ?>
                                            <div class="cost-order-discount">
                                                <?php echo number_format($dbct->THANHTIEN, 0, ',', '.') . " ₫"; ?>
                                            </div>
                                    <?php
                                        }
                                    ?>
                                    </div>
                                </div>
                                <hr>
                            </div>
                    <?php
                        }
                    ?>
                    <div class="total-order">
                        <?php 
                            if($db->ID_GG != null){
                        ?>
                                <div class="order-remaining">
                                    Thành tiền: <span><?php echo number_format($db->TONGCONG, 0, ',', '.') . " ₫"; ?></span>
                                </div>
                                <div class="order-total-money">
                                    <?php echo number_format($db->TONGTIENHANG, 0, ',', '.') . " ₫"; ?>
                                </div>
                        <?php
                            }
                            else{
                        ?>
                                <div class="order-remaining">
                                    Thành tiền: <span><?php echo number_format($db->TONGCONG, 0, ',', '.') . " ₫"; ?></span>
                                </div>
                        <?php
                            }
                        ?>
                        
                    </div>
                    <div class="button-order">
                        <button class="evaluate-order">Đánh Giá</button>
                        <button>Liên Hệ Người Bán</button>
                        <button value="<?php echo $db->ID_DB . " " . $gettaikhoan->ID_TK; ?>" class="buy-again">Mua Lại</button>
                    </div>
                </div>
            <?php
            }
        ?>
    </div>
</div>