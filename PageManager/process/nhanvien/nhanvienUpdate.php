<?php
    $k = '../../database-query/nhanvienCls.php';
    $t =  './database-query/nhanvienCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require $f;
    require '../../database-query/chucvuCls.php';
    $idnv = $_GET['idnhanvien'];
    $nhanvien = new Nhanvien();
    $getnhanvien = $nhanvien->NhanvienGetbyId($idnv);
    $chucvu = new Chucvu();
    $CVGetAll = $chucvu->ChucvuGetAll();
?>
<input type="text" style=" display: none;" class="page-update" value="<?php echo 'nhanvienView'; ?>">
<form class="form-classification" id="form-nhanvien-update" name="form-classification" method="post" enctype="multipart/form-data" 
        action="./process/nhanvien/nhanvienAct.php?reqact=nhanvienUp&idnv=<?php echo $idnv; ?>">
<div class="info-bill-input">
    <div class="info-bill-left" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="chucvu">Chức vụ</label></td>
                <td>
                    <select class="mySelect" name="chucvu" id="chucvu" style="width: 170px;">
                        <?php 
                            foreach($CVGetAll as $cv){
                                if($cv->ID_CV == $getnhanvien->ID_CV)
                                {
                            ?>
                                    <option value="<?php echo $cv->ID_CV; ?>" selected><?php echo $cv->TENCV; ?></option>
                            <?php
                                }
                                else{
                            ?>
                                    <option value="<?php echo $cv->ID_CV; ?>"><?php echo $cv->TENCV; ?></option>
                            <?php
                                }
                            }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td><label for="tennhanvien">Tên nhân viên</label></td>
                <td><input type="text" value="<?php echo $getnhanvien->TENNV; ?>" name="tennhanvien" id="tennhanvien" required></td>
            </tr>
            <tr>
                <td><label for="gioitinh">Giới tính</label></td>
                <td>
                    <select name="gioitinh" id="gioitinh" style="width: 170px; height: 24px;">
                    <?php 
                        if($getnhanvien->GIOITINH == 1){
                    ?>
                            <option value="nam" selected>Nam</option>
                            <option value="nu">Nữ</option>
                    <?php
                        }
                        else{
                    ?>
                            <option value="nam">Nam</option>
                            <option value="nu" selected>Nữ</option>
                    <?php
                        }
                    ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td><label for="email">Email</label></td>
                <td><input type="email" value="<?php echo $getnhanvien->EMAIL; ?>" name="email" required id="email"></td>
            </tr>
        </table>
    </div>
    <div class="info-bill-mid" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="ngaysinh">Ngày sinh</label></td>
                <td><input type="date" required value="<?php echo $getnhanvien->NGAYSINH; ?>" name="ngaysinh" id="ngaysinh" style="width: 165px; height: 20px;"></td>
            </tr>
            <tr>
                <td><label for="cccd">Căn cước công dân</label></td>
                <td><input type="text" required value="<?php echo $getnhanvien->CCCD; ?>" name="cccd" id="cccd"></td>
            </tr>
            <tr>
                <td><label for="sodienthoai">Số điện thoại</label></td>
                <td><input type="text" name="sodienthoai" value="<?php echo $getnhanvien->SDT; ?>" required id="sodienthoai"></td>
            </tr>
            <tr>
                <td><label for="diachi">Địa chỉ</label></td>
                <td><input type="text" value="<?php echo $getnhanvien->DIACHI; ?>" name="diachi" required id="diachi"></td>
            </tr>
        </table>
    </div>
    <div class="info-bill-right" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="ngaybatdaulam">Ngày bắt đầu</label></td>
                <td><input type="date" value="<?php echo $getnhanvien->NGAYBATDAULAM; ?>" name="ngaybatdaulam" required id="ngaybatdaulam" style="width: 165px; height: 20px;"></td>
            </tr>
            <tr>
                <td><label for="hinhanh">Hình ảnh</label></td>
                <td><img class="img-table" src="data:image/png;base64,<?php echo ($getnhanvien  ->HINHANH);?>"></td>
                <td>
                    <input type="file" name="fileimage" id="hinhanh">
                </td>
            </tr>
        </table>
    </div>
    <div class="warning-staff">
        <img src="./images/warning.png" alt="">
        <div>Vui vòng chỉ nhập chữ số.</div>
    </div>
</div>
<div class="bill-submit-info submit-database">
    <input type="submit" value="Cập nhật">
    <input type="button" class="cancel-update-table" value="Hủy cập nhật">
</div>
</form>