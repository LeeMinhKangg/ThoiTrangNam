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
    require '../../database-query/doncungungctCls.php';
    require '../../database-query/nhacungungCls.php';
    require '../../database-query/thueCls.php';
    require '../../database-query/nhanvienCls.php';
    $iddn = $_GET['iddonnhap'];
    $nhacungung = new Nhacungung();
    $nhanvien = new Nhanvien();
    $thue = new Thue();
    $donnhap = new Doncungung();
    $getAllNCU = $nhacungung->NhacungungGetAll();
    $getAllNV = $nhanvien->NhanvienGetAll();
    $getAllThue = $thue->ThueGetAll();
    $getdonnhap = $donnhap->DoncungungGetbyId($iddn);
    $getnhacungung = $nhacungung->NhacungungGetbyId($getdonnhap->ID_NCU);
?>
<form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
    action="./process/donnhap/donnhapAct.php?reqact=donnhapUp&iddn=<?php echo $iddn; ?>">
    <div class="info-bill-input">
        <div class="info-bill-left">
            <table>
                <tr>
                    <td><label for="nhacungung-update">Nhà cung ứng</label></td>
                    <td>
                        <select class="mySelect" name="nhacungung" id="nhacungung-update" style="width: 169px;">
                            <option value="default" disabled>--Chọn nhà cung ứng--</option>
                            <?php 
                                foreach($getAllNCU as $ncu){
                                    if($ncu->ID_NCU == $getdonnhap->ID_NCU){
                                ?>
                                        <option value="<?php echo $ncu->ID_NCU; ?>" selected><?php echo $ncu->TENNCU; ?></option>
                                <?php
                                    }
                                    else{
                                ?>
                                        <option value="<?php echo $ncu->ID_NCU; ?>"><?php echo $ncu->TENNCU; ?></option>
                                <?php
                                    }
                                }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td><label for="diachi-update">Địa chỉ</label></td>
                    <td><input type="text" readonly name="diachi" id="diachi-update" value="<?php echo $getnhacungung->DIACHI; ?>"></td>
                </tr>
                <tr>
                    <td><label for="ngaycungung">Ngày cung ứng</label></td>
                    <td><input type="date" name="ngaycungung" id="ngaycungung" style="width: 165px;" value="<?php echo $getdonnhap->NGAYCUNGUNG; ?>"></td>
                </tr>
            </table>
        </div>
        <div class="info-bill-mid">
            <table>
                <tr>
                    <td><label for="nhanvien">Nhân viên</label></td>
                    <td>
                        <select class="mySelect" name="nhanvien" id="nhanvien" style="width: 169px;">
                            <option value="default" selected disabled>--Chọn nhân viên--</option>
                            <?php 
                                foreach($getAllNV as $nv){
                                    if($nv->ID_NV == $getdonnhap->ID_NV){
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
                    <td><label for="tongtienhang-update">Tổng tiền hàng</label></td>
                    <td><input type="text" name="tongtienhang" id="tongtienhang-update" readonly value="<?php echo $getdonnhap->TONGTIENHANG; ?>"></td>
                </tr> 
                <tr>
                    <td><label for="tongcong-update">Tổng cộng</label></td>
                    <td><input type="text" name="tongcong" id="tongcong-update" readonly value="<?php echo $getdonnhap->TONGCONG; ?>"></td>
                </tr>
            </table>
        </div>
        <div class="info-bill-right">
            <table>
                <tr>
                    <td><label for="maso">Mã hóa đơn</label></td>
                    <td><input type="text" name="maso" id="maso" value="<?php echo $getdonnhap->MASO; ?>"></td>
                </tr>
                <tr>
                    <td><label for="thue-dn">Thuế</label></td>
                    <td>
                        <select class="mySelect" name="thue" id="thue-dn" style="width: 169px;">
                            <option value="default" selected disabled>--Chọn thuế--</option>
                            <?php 
                                foreach($getAllThue as $t){
                                    if($t->ID_THUE == $getdonnhap->ID_THUE){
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
                    <td><input type="text" name="tienthue" id="tienthue-update" value="<?php echo $getdonnhap->TIENTHUE; ?>" readonly></td>
                </tr>
            </table>
        </div>
    </div>
    <div class="bill-submit-info submit-database">
        <input type="submit" value="Cập nhật">
        <input class="cancel-update-dn" type="button" value="Hủy cập nhật">
        <input class="create-bill-update-dn" type="button" value="Lập hóa đơn">
    </div>
</form>