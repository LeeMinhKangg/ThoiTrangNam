<?php
    $k = '../../database-query/luongCls.php';
    $t =  './database-query/luongCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require $f;
    require '../../database-query/nhanvienCls.php';
    $idluong = $_GET['idluong'];
    $luong = new Luong();
    $getluong = $luong->LuongGetbyId($idluong);
    $nhanvien = new Nhanvien();
    $getAllNV = $nhanvien->NhanvienGetAll();
?>
<input type="text" style=" display: none;" class="page-update" value="<?php echo 'luongView'; ?>">
<form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
        action="./process/tienluong/tienluongAct.php?reqact=luongUp&idluong=<?php echo $idluong; ?>">
<div class="info-bill-input">
    <div class="info-bill-left" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="nhanvien">Chọn nhân viên</label></td>
                <td>
                    <select class="mySelect" name="nhanvien" id="nhanvien" style="width: 169px;">
                        <option value="default" selected disabled>--Chọn nhân viên--</option>
                        <?php 
                            foreach($getAllNV as $nv){
                                if($getluong->ID_NV == $nv->ID_NV){
                            ?>
                                    <option value="<?php echo $nv->ID_NV; ?>" selected><?php echo $nv->TENNV; ?></option>
                            <?php
                                }else{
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
                <td><label for="luongcoban">Lương cơ bản</label></td>
                <td><input type="text" name="luongcoban" value="<?php echo $getluong->LUONGCOBAN; ?>" id="luongcoban" readonly></td>
            </tr>
            <tr>
                <td><label for="luongcuathang">Chọn tháng</label></td>
                <td><input type="month" value="<?php echo $getluong->LUONGCUATHANG; ?>" name="luongcuathang" required id="luongcuathang" style="width: 165px; height: 20px;"></td>
            </tr>
            <tr>
                <td><label for="songaythieu">Số ngày thiếu</label></td>
                <td><input type="text" value="<?php echo $getluong->SONGAYTHIEU; ?>" name="songaythieu" readonly id="songaythieu"></td>
            </tr>
        </table>
    </div>
    <div class="info-bill-mid" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="conlai">Còn lại:</label></td>
                <td><input type="text" name="conlai" value="<?php echo $getluong->CONLAI; ?>" id="conlai" readonly></td>
            </tr>
            <tr>
                <td><label for="thuong">Thưởng:</label></td>
                <td><input type="text" name="thuong" required value="<?php echo $getluong->THUONG; ?>" id="thuong"></td>
            </tr>
            <tr>
                <td><label for="lydothuong">Lý do thưởng:</label></td>
                <td><input type="text" required name="lydothuong" value="<?php echo $getluong->LYDOTHUONG; ?>" id="lydothuong"></td>
            </tr>
            <tr>
                <td><label for="phat">Phạt:</label></td>
                <td><input type="text" required name="phat" id="phat" value="<?php echo $getluong->PHAT; ?>"></td>
            </tr>
        </table>
    </div>
    <div class="info-bill-right" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="lydophat">Lý do phạt:</label></td>
                <td><input type="text" required name="lydophat" id="lydophat" value="<?php echo $getluong->LYDOPHAT; ?>"></td>
            </tr>
            <tr>
                <td><label for="phucap">Phụ cấp:</label></td>
                <td><input type="text" required name="phucap" id="phucap" value="<?php echo $getluong->PHUCAP; ?>"></td>
            </tr>
            <tr>
                <td><label for="tongcong">Tổng cộng:</label></td>
                <td><input type="text" name="tongcong" value="<?php echo $getluong->TONGCONG; ?>" id="tongcong" readonly></td>
            </tr>
            <tr>
                <td><label for="ngaythanhtoan">Ngày thanh toán:</label></td>
                <td><input type="date" required name="ngaythanhtoan" value="<?php echo $getluong->NGAYTHANHTOAN; ?>" id="ngaythanhtoan" style="width: 165px; height: 20px;"></td>
            </tr>
        </table>
    </div>
    <!-- <div class="warning-input-luong">
        <img src="./images/warning.png" alt="">
        <div>Vui lòng điền vào trường này.</div>
    </div> -->
</div>
<div class="bill-submit-info submit-database">
    <input type="submit" value="Cập nhật">
    <input type="button" class="cancel-update-table" value="Hủy cập nhật">
</div>
</form>