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
    require '../../database-query/doncungungCTCls.php';
    require '../../database-query/nhacungungCls.php';
    require '../../database-query/thueCls.php';
    require '../../database-query/nhanvienCls.php';
    require '../../database-query/hanghoaCls.php';
    require '../../database-query/phanloaiCls.php';
    $iddn = $_GET['iddonnhap'];
    $iddnct = $_GET['iddonnhapct'];
    $nhacungung = new Nhacungung();
    $nhanvien = new Nhanvien();
    $thue = new Thue();
    $donnhap = new Doncungung();
    $donnhapct = new DoncungungCT();
    $hanghoa = new Sanpham();
    $phanloai = new Phanloai();
    $getAllNCU = $nhacungung->NhacungungGetAll();
    $getAllNV = $nhanvien->NhanvienGetAll();
    $getAllThue = $thue->ThueGetAll();
    $getdonnhap = $donnhap->DoncungungGetbyId($iddn);
    $getdonnhapct = $donnhapct->DoncungungCTGetbyId($iddnct);
    $getthue = $thue->ThueGetbyId($getdonnhap->ID_THUE);
    $getncu = $nhacungung->NhacungungGetbyId($getdonnhap->ID_NCU);
    $getAllHH = $hanghoa->SanphamGetAll();
    $gethanghoa = $hanghoa->SanphamGetbyId($getdonnhapct->ID_SP);
    $getphanloai = $phanloai->PhanloaiGetbyId($gethanghoa->ID_PL);
    $getnv = $nhanvien->NhanvienGetbyId($getdonnhap->ID_NV);
?>
<input class="iddn-to-update" style="display: none;" type="text" value="<?php echo $iddn; ?>">
<form class="form-classification" id="form-bill-top-hdn" name="form-classification" method="post" enctype="multipart/form-data" 
                        action="./process/hoadonnhap/hoadonnhapAct.php?reqact=hoadonnhapUp&iddnct=<?php echo $iddnct ?>">
    <div class="title-common">Thông tin chung</div>
    <div class="data-common">
        <div class="data-common-left">
            <table>
                <tr>
                    <td><label for="maso">Mã hóa đơn</label></td>
                    <td><input type="text" name="maso" required id="maso" <?php echo $iddn != null ? 'value="' . $getdonnhap->MASO. '"' . ' readonly' : ''; ?>></td>
                </tr>
                <tr>
                    <td><label for="tenthue">Thuế</label></td>
                    <td>
                        <select class="mySelect" name="tenthue" id="tenthue" style="width: 169px;">
                        <?php
                            if($iddn != null){
                        ?>
                                <option value="default" disabled>--Chọn thuế--</option>
                                <?php 
                                    foreach($getAllThue as $t){
                                        if($getdonnhap->ID_THUE == $t->ID_THUE){
                                    ?>
                                            <option value="<?php echo $t->ID_THUE; ?>" selected><?php echo $t->TENTHUE; ?></option>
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
                    <td><label for="tyle">Tỷ lệ</label></td>
                    <td><input type="text" name="tyle" id="tyle" value="<?php echo $iddn != null ? $getthue->TYLE . " %" : "" ?>" readonly></td>
                </tr>
            </table>
        </div>
        <div class="data-common-mid">
            <table>
                <tr>
                    <td><label for="tennhanvien">Nhân viên</label></td>
                    <td>
                        <select class="mySelect" name="tennhanvien" id="tennhanvien" style="width: 169px;">
                        <?php
                            if($iddn != null){
                        ?>
                                <option value="default" disabled>--Chọn nhân viên--</option>
                                <?php 
                                    foreach($getAllNV as $nv){
                                        if($getdonnhap->ID_NV == $nv->ID_NV){
                                    ?>
                                            <option value="<?php echo $nv->ID_NV; ?>" selected><?php echo $nv->TENNV; ?></option>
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
                    <td><label for="sodienthoai-nv">Điện thoại</label></td>
                    <td><input type="text" readonly name="sodienthoai-nv" id="sodienthoai-nv" value="<?php echo $iddn != null ? $getnv->SDT : "" ?>"></td>
                </tr>
                <tr>
                    <td><label for="ngaycungung">Ngày cung ứng</label></td>
                    <td><input type="date" name="ngaycungung" id="ngaycungung" <?php echo $iddn != null ? 'value="' . $getdonnhap->NGAYCUNGUNG. '"' . ' readonly' : ''; ?> style="width: 165px; height: 21px;"></td>
                </tr>
            </table>
        </div>
        <div class="data-common-right">
            <table>
                <tr>
                    <td><label for="tennhacungung">Nhà cung ứng</label></td>
                    <td>
                        <select class="mySelect" name="tennhacungung" id="tennhacungung" style="width: 169px;">
                        <?php
                            if($iddn != null){
                        ?>
                                <option value="default" disabled>--Chọn nhà cung ứng--</option>
                                <?php 
                                    foreach($getAllNCU as $ncu){
                                        if($getdonnhap->ID_NCU == $ncu->ID_NCU){
                                    ?>
                                            <option value="<?php echo $ncu->ID_NCU; ?>" selected><?php echo $ncu->TENNCU; ?></option>
                                    <?php
                                        }
                                    }
                            }
                            else{
                        ?>
                                <option value="default" selected disabled>--Chọn nhà cung ứng--</option>
                                <?php 
                                    foreach($getAllNCU as $ncu){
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
                    <td><label for="diachi">Địa chỉ:</label></td>
                    <td><input type="text" name="diachi" id="diachi" value="<?php echo $iddn != null ? $getncu->DIACHI : "" ?>" readonly></td>
                </tr>
                <tr>
                    <td><label for="sodienthoai">Điện thoại:</label></td>
                    <td><input type="text" name="sodienthoai" id="sodienthoai" value="<?php echo $iddn != null ? $getncu->SDT : "" ?>" readonly></td>
                </tr>
            </table>
        </div>
    </div>
    <div class="title-product">Cập nhật mặt hàng</div>
    <div class="data-product">
        <div class="data-product-left" style="margin-left: 10px;">
            <table>
                <tr>
                    <td><label for="tenhang-dn">Hàng hóa</label></td>
                    <td>
                        <select class="mySelect" name="tenhang" id="tenhang-dn" style="width: 169px;">
                            <option value="default" selected disabled>--Chọn hàng hóa--</option>
                            <?php 
                                foreach($getAllHH as $hh){
                                    if($hh->ID_SP == $getdonnhapct->ID_SP){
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
                    <td><label for="soluong">Số lượng</label></td>
                    <td><input type="number" required value="<?php echo $getdonnhapct->SOLUONG; ?>" name="soluong" id="soluong"></td>
                </tr>
            </table>
        </div>
        <div class="data-product-mid" style="margin-left: 20px;">
            <table>
                <tr>
                    <td><label for="donvitinh">Đơn vị tính</label></td>
                    <td><input type="text" value="<?php echo $gethanghoa->DONVITINH; ?>" name="donvitinh" id="donvitinh" readonly></td>
                </tr>
                <tr>
                    <td><label for="phanloai">Phân loại</label></td>
                    <td><input type="text" value="<?php echo $getphanloai->TENPL; ?>" name="phanloai" id="phanloai" readonly></td>
                </tr>
            </table>
        </div>
        <div class="data-product-right" style="margin-left: 20px;">
            <table>
                <tr>
                    <td><label for="dongiaban">Giá nhập</label></td>
                    <td><input type="text" value="<?php echo $getdonnhapct->GIANHAP; ?>" name="dongiaban" id="dongiaban" readonly></td>
                </tr>
                <tr>
                    <td><label for="thanhtien">Thành tiền</label></td>
                    <td><input type="text" value="<?php echo $getdonnhapct->THANHTIEN; ?>" name="thanhtien" id="thanhtien" readonly></td>
                </tr>
            </table>
        </div>
    </div>
    <div class="submit-database submit-small">
        <input type="submit" value="Cập nhật">
        <input class="reset-hdnct-top" type="button" value="Hủy cập nhật">
    </div>
</form>
