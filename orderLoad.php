<?php 
    session_start();
    require './PageManager/database-query/donbanCls.php';
    require './PageManager/database-query/donbanCTCls.php';
    require './PageManager/database-query/taikhoanKhachhangCls.php';
    require './PageManager/database-query/trangthaidonbanCls.php';
    require './PageManager/database-query/hanghoaCls.php';
    require './PageManager/database-query/thuonghieuCls.php';
    require './PageManager/database-query/giamgiaCls.php';
    $donban = new Donban();
    $donbanct = new DonbanCT();
    $taikhoan = new TaikhoanKH();
    $trangthaidonban = new TrangthaiDB();
    $hanghoa = new Sanpham();
    $thuonghieu = new Thuonghieu();
    $giamgia = new Giamgia();
    $value = 'all';
    $gettaikhoan = $taikhoan->TaikhoanKHGetbyUsername($_SESSION['USERNAME']);
    if(isset($_GET['value'])){
        $value = $_GET['value'];
        $gettrangthai = $trangthaidonban->TrangthaiDBGetByCode($value);
        if($gettrangthai != null){
            $list_db = $donban->DonbanSearchByKhachhangAndTrangthai($gettaikhoan->ID_KH, $gettrangthai->ID_TTDB);
        }
        else{
            $list_db = $donban->DonbanSearchByKhachhang($gettaikhoan->ID_KH);
        }
    }else{
        $list_db = $donban->DonbanSearchByKhachhang($gettaikhoan->ID_KH);
    }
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
                <button>Đánh Giá</button>
                <button>Liên Hệ Người Bán</button>
                <button>Mua Lại</button>
            </div>
        </div>
    <?php
    }