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
    require '../../database-query/donbanctCls.php';
    require '../../database-query/khachhangCls.php';
    require '../../database-query/thueCls.php';
    // $u = '../../database-query/nhanvienCls.php';
    // if(!isset($u)){
    //     require '../../database-query/nhanvienCls.php';
    // } 
    require '../../database-query/nhanvienCls.php';
    require '../../database-query/giamgiaCls.php';
    $iddb = $_GET['iddonban'];
    $khachhang = new Khachhang();
    $nhanvien = new Nhanvien();
    $thue = new Thue();
    $giamgia = new Giamgia();
    $donban = new Donban();
    $getAllKH = $khachhang->KhachhangGetAll();
    $getAllNV = $nhanvien->NhanvienGetAll();
    $getAllThue = $thue->ThueGetAll();
    $getAllGG = $giamgia->GiamgiaGetAll();
    $getdonban = $donban->DonbanGetbyId($iddb);
?>
<form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
    action="./process/donban/donbanAct.php?reqact=donbanUp&iddb=<?php echo $iddb; ?>">
    <div class="info-bill-input">
        <div class="info-bill-left">
            <table>
                <tr>
                    <td><label for="maso">Mã hóa đơn</label></td>
                    <td><input type="text" name="maso" id="maso" value="<?php echo $getdonban->MASO; ?>"></td>
                </tr>
                <tr>
                    <td><label for="khachhang">Khách hàng</label></td>
                    <td>
                        <select class="mySelect" name="khachhang" id="khachhang" style="width: 169px;">
                            <option value="default" disabled>--Chọn khách hàng--</option>
                            <?php 
                                foreach($getAllKH as $kh){
                                    if($kh->ID_KH == $getdonban->ID_KH){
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
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td><label for="ngayban">Ngày bán</label></td>
                    <td><input type="date" name="ngayban" id="ngayban" style="width: 165px; height: 20px;" value="<?php echo $getdonban->NGAYBAN; ?>"></td>
                </tr>
                <tr>
                    <td><label for="tongtienhang-update">Tổng tiền hàng</label></td>
                    <td><input type="text" name="tongtienhang" id="tongtienhang-update" readonly value="<?php echo $getdonban->TONGTIENHANG; ?>"></td>
                </tr> 
            </table>
        </div>
        <div class="info-bill-mid">
            <table>
                <tr>
                    <td><label for="thue-update">Thuế</label></td>
                    <td>
                        <select class="mySelect" name="thue" id="thue-update" style="width: 169px;">
                            <option value="default" selected disabled>--Chọn thuế--</option>
                            <?php 
                                foreach($getAllThue as $t){
                                    if($t->ID_THUE == $getdonban->ID_THUE){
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
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td><label for="tienthue-update">Tiền thuế</label></td>
                    <td><input type="text" name="tienthue" id="tienthue-update" value="<?php echo $getdonban->TIENTHUE; ?>" readonly></td>
                </tr>
                <tr>
                    <td><label for="giamgia-update">Giảm giá</label></td>
                    <td>
                        <select class="mySelect" name="giamgia" id="giamgia-update" style="width: 169px;">
                            <option value="default" selected>Không giảm giá</option>
                            <?php 
                                foreach($getAllGG as $gg){
                                    if($gg->ID_GG == $getdonban->ID_GG){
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
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td><label for="tiengiamgia-update">Tiền giảm giá</label></td>
                    <td><input type="text" name="tiengiamgia" id="tiengiamgia-update" value="<?php echo $getdonban->TIENGIAMGIA; ?>" readonly></td>
                </tr>
                <!-- <tr>
                    <td><label for="trangthai">Trạng thái</label></td>
                    <td>
                        <select name="trangthai" id="trangthai" style="width: 169px; height: 24px;">
                            <option value="thanhtoandu">Thanh toán đủ</option>
                            <option value="thanhtoanchuadu">Thanh toán chưa đủ</option>
                        </select>
                    </td>
                </tr>    -->
            </table>
        </div>
        <div class="info-bill-right">
            <table>
                <tr>
                    <td><label for="nhanvien">Nhân viên</label></td>
                    <td>
                        <select class="mySelect" name="nhanvien" id="nhanvien" style="width: 169px;">
                            <option value="default" selected disabled>--Chọn nhân viên--</option>
                            <?php 
                                foreach($getAllNV as $nv){
                                    if($nv->ID_NV == $getdonban->ID_NV){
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
                            ?>
                        </select>
                    </td>
                </tr>   
                <tr>
                    <td><label for="tongcong-update">Tổng cộng</label></td>
                    <td><input type="text" name="tongcong" id="tongcong-update" readonly value="<?php echo $getdonban->TONGCONG; ?>"></td>
                </tr>              
                <tr>
                    <td><label for="tienthanhtoan-update">Tiền thanh toán</label></td>
                    <td><input type="text" name="tienthanhtoan" id="tienthanhtoan-update" value="<?php echo $getdonban->TIENTHANHTOAN; ?>"></td>
                </tr>
                <tr>
                    <td><label for="conlai-update">Còn lại</label></td>
                    <td><input type="text" name="conlai" id="conlai-update" value="<?php echo $getdonban->CONLAI; ?>" readonly></td>
                </tr>
            </table>
        </div>
    </div>
    <div class="bill-submit-info submit-database">
        <input type="submit" value="Cập nhật">
        <input class="cancel-update" type="button" value="Hủy cập nhật">
        <input class="create-bill-update" type="button" value="Lập hóa đơn">
    </div>
</form>