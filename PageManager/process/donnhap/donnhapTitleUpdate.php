<?php 
    $k = '../../database-query/doncungungCls.php';
    $t =  './database-query/doncungungCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require $f;
    require '../../database-query/donbanctCls.php';
    require '../../database-query/khachhangCls.php';
    require '../../database-query/thueCls.php';
    require '../../database-query/nhanvienCls.php';
    require '../../database-query/giamgiaCls.php';
    require '../../database-query/hanghoaCls.php';
    require '../../database-query/dongiabanCls.php';
    require '../../database-query/phanloaiCls.php';
    $iddb = $_GET['iddonban'];
    $iddbct = $_GET['iddonbanct'];
    $khachhang = new Khachhang();
    $nhanvien = new Nhanvien();
    $thue = new Thue();
    $giamgia = new Giamgia();
    $donban = new Donban();
    $donbanct = new DonbanCT();
    $hanghoa = new Sanpham();
    $dongiaban = new Dongiaban();
    $phanloai = new Phanloai();
    $getAllKH = $khachhang->KhachhangGetAll();
    $getAllNV = $nhanvien->NhanvienGetAll();
    $getAllThue = $thue->ThueGetAll();
    $getAllGG = $giamgia->GiamgiaGetAll();
    $getdonban = $donban->DonbanGetbyId($iddb);
    $getdonbanct = $donbanct->DonbanCTGetbyId($iddbct);
    $getthue = $thue->ThueGetbyId($getdonban->ID_THUE);
    $getkh = $khachhang->KhachhangGetbyId($getdonban->ID_KH);
    $getAllHH = $hanghoa->SanphamGetAll();
    $gethanghoa = $hanghoa->SanphamGetbyId($getdonbanct->ID_SP);
    $getdongiaban = $dongiaban->DongiabanGetbyIdHangHoa($getdonbanct->ID_SP);
    $getphanloai = $phanloai->PhanloaiGetbyId($gethanghoa->ID_PL);
?>
<input class="iddb-to-update" style="display: none;" type="text" value="<?php echo $iddb; ?>">
<form class="form-classification" id="form-bill-top" name="form-classification" method="post" enctype="multipart/form-data" 
                        action="./process/hoadonban/hoadonbanAct.php?reqact=hoadonbanUp&iddbct=<?php echo $iddbct ?>">
    <div class="title-common">Thông tin chung</div>
    <div class="data-common">
        <div class="data-common-left">
            <table>
                <tr>
                    <td><label for="maso">Mã hóa đơn:</label></td>
                    <td><input type="text" name="maso" required id="maso" value="<?php echo $iddb != null ? $getdonban->MASO : "" ?>"></td>
                </tr>
                <tr>
                    <td><label for="ngayban">Ngày bán:</label></td>
                    <td><input type="date" name="ngayban" id="ngayban" value="<?php echo $iddb != null ? $getdonban->NGAYBAN : "" ?>" style="width: 165px; height: 21px;"></td>
                </tr>
                <tr>
                    <td><label for="trangthai">Trạng thái:</label></td>
                    <td>
                        <select name="trangthai" id="trangthai" style="width: 169px; height: 23px;">
                        <?php 
                            if($iddb != null && $getdonban->TRANGTHAI == false){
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
                                        if($getdonban->ID_NV == $nv->ID_NV){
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
                                        if($getdonban->ID_THUE == $t->ID_THUE){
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
                                        if($getdonban->ID_KH == $kh->ID_KH){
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
    <div class="title-product">Cập nhật mặt hàng</div>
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
                                    if($hh->ID_SP == $getdonbanct->ID_SP){
                                ?>
                                        <option value="<?php echo $hh->ID_SP; ?>" selected><?php echo $hh->TENSP; ?></optio>
                                <?php
                                    }
                                    else{
                                ?>
                                        <option value="<?php echo $hh->ID_SP; ?>"><?php echo $hh->TENSP; ?></option>
                                <?php
                                    }
                                }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td><label for="soluong">Số lượng:</label></td>
                    <td><input type="number" value="<?php echo $getdonbanct->SOLUONG; ?>" name="soluong" id="soluong"></td>
                </tr>
            </table>
        </div>
        <div class="data-product-mid">
            <table>
                <tr>
                    <td><label for="donvitinh">Đơn vị tính:</label></td>
                    <td><input type="text" value="<?php echo $gethanghoa->DONVITINH; ?>" name="donvitinh" id="donvitinh" readonly></td>
                </tr>
                <tr>
                    <td><label for="phanloai">Phân loại:</label></td>
                    <td><input type="text" value="<?php echo $getphanloai->TENPL; ?>" name="phanloai" id="phanloai" readonly></td>
                </tr>
            </table>
        </div>
        <div class="data-product-right">
            <table>
                <tr>
                    <td><label for="dongiaban">Đơn giá:</label></td>
                    <td><input type="text" value="<?php echo $getdongiaban->GIATIEN; ?>" name="dongiaban" id="dongiaban" readonly></td>
                </tr>
                <tr>
                    <td><label for="thanhtien">Thành tiền:</label></td>
                    <td><input type="text" value="<?php echo $getdonbanct->THANHTIEN; ?>" name="thanhtien" id="thanhtien" readonly></td>
                </tr>
            </table>
        </div>
    </div>
    <div class="submit-database submit-small">
        <input type="submit" value="Cập nhật">
        <input class="reset-hdbct-top" type="button" value="Hủy cập nhật">
    </div>
</form>
