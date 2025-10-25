<?php 
    $k = '../../database-query/donbanCls.php';
    $t =  './database-query/donbanCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require $f;
    require './database-query/donbanctCls.php';
    require './database-query/khachhangCls.php';
    $u = './database-query/nhanvienCls.php';
    if(!isset($u)){
        require './database-query/nhanvienCls.php';
    } 
    require './database-query/thueCls.php';
    require './database-query/hanghoaCls.php';
    require './database-query/dongiabanCls.php';
    require './database-query/giamgiaCls.php';
    $khachhang = new Khachhang();
    $getAllKH = $khachhang->KhachhangGetAll();
    $nhanvien = new Nhanvien();
    $getAllNV = $nhanvien->NhanvienGetAll();
    $thue = new Thue();
    $getAllThue = $thue->ThueGetAll();
    $hanghoa = new Sanpham();
    $getAllHH = $hanghoa->SanphamGetAll();
    $dongiaban = new Dongiaban();
    $getAllDGB = $dongiaban->DongiabanGetAll();
    $giamgia = new Giamgia();
    $getAllGG = $giamgia->GiamgiaGetAll();
    $donban = new Donban();
    $donbanct = new Donbanct();

    if(isset($_GET['iddb'])){
        $iddb = $_GET['iddb'];
        $getdb = $donban->DonbanGetbyId($iddb);
        $dbctiet = $donbanct->DonbanCTGetbyIDDonban($iddb);
        $tongtien = 0;
        foreach($dbctiet as $l){
            $tongtien += $l->THANHTIEN;
        }
        $list_dbct = $donbanct->DonbanCTGetbyIDDonban($iddb);

        

        $getkh = $khachhang->KhachhangGetbyId($getdb->ID_KH);
        $tongtiencogg = $tongtien;
        if($getdb->ID_GG != null){
            $getgg = $giamgia->GiamgiaGetbyId($getdb->ID_GG);
            $tongtiencogg = $tongtien - ($tongtien * $getgg->TYLE / 100);
        }   

        $getthue = $thue->ThueGetbyId($getdb->ID_THUE);
        $tongtiencothue = $tongtiencogg + ($tongtien * $getthue->TYLE / 100);
    }else{
        $iddb = null;
        $list_dbct = null;
    }

    $count = 0;
?>
<div class="bill">
    <!-- extra -->
    <input type="text" name="iddb" id="iddb" value="<?php echo $iddb != null ? $iddb : "" ?>" style="display: none;">
    <input type="text" name="conlai-check" id="conlai-check" value="<?php echo $iddb != null ? $getdb->CONLAI : "" ?>" style="display: none;">
    <div class="top-bill">
        CHI TIẾT ĐƠN HÀNG
    </div>
    <div class="body-bill">
        <div class="toCall-update">
            <form class="form-classification" id="form-bill-top" name="form-classification" method="post" enctype="multipart/form-data" 
                        action="./process/hoadonban/hoadonbanAct.php?reqact=addnew<?php echo $iddb != null ? '&iddb=' . $iddb : '' ?>">
                <div class="title-common">Thông tin chung</div>
                <div class="data-common">
                    <div class="data-common-left">
                        <table>
                            <tr>
                                <td><label for="maso">Mã hóa đơn:</label></td>
                                <td><input type="text" name="maso" required id="maso" value="<?php echo $iddb != null ? $getdb->MASO : "" ?>"></td>
                            </tr>
                            <tr>
                                <td><label for="ngayban">Ngày bán:</label></td>
                                <td><input type="date" name="ngayban" id="ngayban" value="<?php echo $iddb != null ? $getdb->NGAYBAN : "" ?>" style="width: 165px; height: 21px;"></td>
                            </tr>
                            <tr>
                                <td><label for="trangthai">Trạng thái:</label></td>
                                <td>
                                    <select name="trangthai" id="trangthai" style="width: 169px; height: 23px;">
                                    <?php 
                                        if($iddb != null && $getdb->TRANGTHAI == false){
                                        ?>
                                            <option value="thanhtoandu">Thanh toán đủ</option>
                                            <option value="thanhtoanthieu" selected>Thanh toán thiếu</option>
                                        <?php
                                        }
                                        else{
                                        ?>
                                            <option value="thanhtoandu">Thanh toán đủ</option>
                                            <option value="thanhtoanthieu">Thanh toán thiếu</option>
                                        <?php
                                        }
                                    ?>                                
                                    </select>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="data-common-mid">
                        <table>
                            <tr>
                                <td><label for="tennhanvien">Nhân viên:</label></td>
                                <td>
                                    <select class="mySelect" name="tennhanvien" id="tennhanvien" style="width: 169px;">
                                    <?php
                                        if($iddb != null){
                                    ?>
                                            <option value="default" disabled>--Chọn nhân viên--</option>
                                            <?php 
                                                foreach($getAllNV as $nv){
                                                    if($getdb->ID_NV == $nv->ID_NV){
                                                ?>
                                                        <option value="<?php echo $nv->ID_NV; ?>" selected><?php echo $nv->TENNV; ?></option>
                                                <?php
                                                    }
                                                    else{
                                                ?>
                                                        <option value="<?php echo $nv->ID_NV; ?>"><?php echo $nv->TENNV; ?></option>
                                                <?php
                                                    }
                                                }
                                        }
                                        else{
                                    ?>
                                            <option value="default" selected disabled>--Chọn nhân viên--</option>
                                            <?php 
                                                foreach($getAllNV as $nv){
                                            ?>
                                                    <option value="<?php echo $nv->ID_NV; ?>"><?php echo $nv->TENNV; ?></option>
                                            <?php
                                                }
                                        }
                                    ?>                                 
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="tenthue">Thuế:</label></td>
                                <td>
                                    <select class="mySelect" name="tenthue" id="tenthue" style="width: 169px;">
                                    <?php
                                        if($iddb != null){
                                    ?>
                                            <option value="default" disabled>--Chọn thuế--</option>
                                            <?php 
                                                foreach($getAllThue as $t){
                                                    if($getdb->ID_THUE == $t->ID_THUE){
                                                ?>
                                                        <option value="<?php echo $t->ID_THUE; ?>" selected><?php echo $t->TENTHUE; ?></option>
                                                <?php
                                                    }
                                                    else{
                                                ?>
                                                        <option value="<?php echo $t->ID_THUE; ?>"><?php echo $t->TENTHUE; ?></option>
                                                <?php
                                                    }
                                                }
                                        }
                                        else{
                                    ?>
                                            <option value="default" selected disabled>--Chọn thuế--</option>
                                            <?php 
                                                foreach($getAllThue as $t){
                                            ?>
                                                    <option value="<?php echo $t->ID_THUE; ?>"><?php echo $t->TENTHUE; ?></option>
                                            <?php
                                                }
                                        }
                                    ?>   
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="tyle">Tỷ lệ:</label></td>
                                <td><input type="text" name="tyle" id="tyle" value="<?php echo $iddb != null ? $getthue->TYLE . " %" : "" ?>" readonly></td>
                            </tr>
                        </table>
                    </div>
                    <div class="data-common-right">
                        <table>
                            <tr>
                                <td><label for="tenkhachhang">Khách hàng:</label></td>
                                <td>
                                    <select class="mySelect" name="tenkhachhang" id="tenkhachhang" style="width: 169px;">
                                    <?php
                                        if($iddb != null){
                                    ?>
                                            <option value="default" disabled>--Chọn khách hàng--</option>
                                            <?php 
                                                foreach($getAllKH as $kh){
                                                    if($getdb->ID_KH == $kh->ID_KH){
                                                ?>
                                                        <option value="<?php echo $kh->ID_KH; ?>" selected><?php echo $kh->TENKH; ?></option>
                                                <?php
                                                    }
                                                    else{
                                                ?>
                                                        <option value="<?php echo $kh->ID_KH; ?>"><?php echo $kh->TENKH; ?></option>
                                                <?php
                                                    }
                                                }
                                        }
                                        else{
                                    ?>
                                            <option value="default" selected disabled>--Chọn khách hàng--</option>
                                            <?php 
                                                foreach($getAllKH as $kh){
                                            ?>
                                                    <option value="<?php echo $kh->ID_KH; ?>"><?php echo $kh->TENKH; ?></option>
                                            <?php
                                                }
                                        }
                                    ?>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="diachi">Địa chỉ:</label></td>
                                <td><input type="text" name="diachi" id="diachi" value="<?php echo $iddb != null ? $getkh->DIACHI : "" ?>" readonly></td>
                            </tr>
                            <tr>
                                <td><label for="sodienthoai">Điện thoại:</label></td>
                                <td><input type="text" name="sodienthoai" id="sodienthoai" value="<?php echo $iddb != null ? $getkh->SDT : "" ?>" readonly></td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="title-product">Thông tin các mặt hàng</div>
                <div class="data-product">
                    <div class="data-product-left">
                        <table>
                            <tr>
                                <td><label for="tenhang">Hàng hóa:</label></td>
                                <td>
                                    <select class="mySelect" name="tenhang" id="tenhang" style="width: 169px;">
                                        <option value="default" selected disabled>--Chọn hàng hóa--</option>
                                        <?php 
                                            foreach($getAllHH as $hh){
                                        ?>
                                                <option value="<?php echo $hh->ID_SP; ?>"><?php echo $hh->TENSP; ?></option>
                                        <?php
                                            }
                                        ?>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="soluong">Số lượng:</label></td>
                                <td><input type="number" name="soluong" id="soluong"></td>
                            </tr>
                        </table>
                    </div>
                    <div class="data-product-mid">
                        <table>
                            <tr>
                                <td><label for="donvitinh">Đơn vị tính:</label></td>
                                <td><input type="text" name="donvitinh" id="donvitinh" readonly></td>
                            </tr>
                            <tr>
                                <td><label for="phanloai">Phân loại:</label></td>
                                <td><input type="text" name="phanloai" id="phanloai" readonly></td>
                            </tr>
                        </table>
                    </div>
                    <div class="data-product-right">
                        <table>
                            <tr>
                                <td><label for="dongiaban">Đơn giá:</label></td>
                                <td><input type="text" name="dongiaban" id="dongiaban" readonly></td>
                            </tr>
                            <tr>
                                <td><label for="thanhtien">Thành tiền:</label></td>
                                <td><input type="text" name="thanhtien" id="thanhtien" readonly></td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="submit-database submit-small">
                    <input type="submit" value="Thêm">
                    <input class="reset-hdb-top" type="button" value="Tạo mới">
                </div>
            </form>
        </div>
        <form class="form-classification" name="form-classification" id="form-bill-big" method="post" enctype="multipart/form-data" 
                    action="./process/hoadonban/hoadonbanAct.php?reqact=addnewSave<?php echo $iddb != null ? '&iddb=' . $iddb : '' ?>">
            <div class="database-product">
                <table class="content-table-bill">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên Hàng Hóa</th>
                            <th>Số Lượng</th>
                            <th>Đơn Giá</th>
                            <th>Thành Tiền</th>
                            <th>Quản Lý</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if($list_dbct != null){
                            foreach($list_dbct as $dbct){
                                $hh = $hanghoa->SanphamGetbyId($dbct->ID_SP);
                                $dgb = $dongiaban->DongiabanGetbyIdHangHoa($dbct->ID_SP);
                                $count++;
                        ?>
                                <tr>
                                    <td style="text-align: center;"><?php echo $count; ?></td>
                                    <td style="text-align: center;"><?php echo $hh->TENSP; ?></td>
                                    <td style="text-align: center;"><?php echo $dbct->SOLUONG; ?></td>
                                    <td style="text-align: center;"><?php echo number_format($dgb->GIATIEN, 0, ',', '.') . " ₫"; ?></td>
                                    <td style="text-align: center;"><?php echo number_format($dbct->THANHTIEN, 0, ',', '.') . " ₫"; ?></td>
                                    <td style="text-align: center;">
                                        <a href="./process/hoadonban/hoadonbanAct.php?reqact=hoadonbanDel&idhoadonban=<?php echo $dbct->ID_DBCT; ?>">
                                            <img class="icon-table" src="./images/delete-icon.png" alt="">
                                        </a>
                                        <updatedbct1 value="<?php echo $dbct->ID_DBCT . " " . $iddb; ?>">
                                            <img class="icon-table updbct" src="./images/update-icon.png" alt="">
                                        </updatedbct1>                                                                           
                                    </td>
                                </tr>
                        <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="discount">
                <div class="choose-discount">
                    <label for="giamgia">Giảm giá</label>
                    <select class="mySelect" name="giamgia" id="giamgia" style="width: 130px;">
                    <?php
                        if($getdb->ID_GG != null){
                    ?>
                            <option value="default">Không giảm giá</option>
                            <?php 
                                foreach($getAllGG as $gg){
                                    if($getdb->ID_GG == $gg->ID_GG){
                                ?>
                                        <option value="<?php echo $gg->ID_GG; ?>" selected><?php echo $gg->TENGIAMGIA; ?></option>
                                <?php
                                    }
                                    else{
                                ?>
                                        <option value="<?php echo $gg->ID_GG; ?>"><?php echo $gg->TENGIAMGIA; ?></option>
                                <?php
                                    }
                                }
                        }
                        else{
                    ?>
                            <option value="default" selected>Không giảm giá</option>
                            <?php 
                                foreach($getAllGG as $gg){
                            ?>
                                    <option value="<?php echo $gg->ID_GG; ?>"><?php echo $gg->TENGIAMGIA; ?></option>
                            <?php
                                }
                        }
                    ?>
                    </select>
                </div>
                <div class="number-percent">
                    <label for="tyleGG">Tỷ lệ</label>
                    <input type="text" name="tyleGG" id="tyleGG" readonly value="<?php echo ($iddb != null && $getdb->ID_GG != null) ? $getgg->TYLE . " %" : '' ?>" style="width: 100px;">
                </div>
                <div class="sum-money">
                    <label for="tongtien">Tổng tiền</label>
                    <input type="text" name="tongtien" id="tongtien" value="<?php
                        if($iddb != null && $getdb->ID_GG != null){
                            echo $tongtiencogg;
                        }
                        else if($iddb != null){
                            echo $tongtien;
                        }
                        else{
                            echo '';
                        }
                    ?>" readonly style="width: 100px;">
                </div>
                <div class="sumtax-money">
                    <label for="sum">Tổng + Thuế</label>
                    <input type="text" name="sum" id="sum" value="<?php echo $iddb != null ? $tongtiencothue : '' ?>" readonly style="width: 100px;">
                </div>
                <div class="pay-money">
                    <label for="tienthanhtoan">Thanh Toán</label>
                    <input type="text" name="tienthanhtoan" id="tienthanhtoan" value="<?php echo ($iddb != null && $getdb->CONLAI != null) ? $getdb->TIENTHANHTOAN : '' ?>" style="width: 100px;">
                </div>
            </div>
            <div class="submit-database submit-big">
                <input class="reset-hdb-bottom" type="button" value="Thêm Hóa Đơn">
                <input type="submit" value="Lưu Hóa Đơn">
                <input class="cancel-hdb" type="button" value="Hủy Hóa Đơn">
                <printhd value="<?php echo $iddb; ?>"> 
                    <input type="button" class="print" value="In Hóa Đơn">
                </printhd>
                <input class="close-bill" type="button" value="Đóng">
            </div> 
        </form>
    </div>
</div>
