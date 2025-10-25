<?php
    $k = '../../database-query/khachhangCls.php';
    $t =  './database-query/khachhangCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require $f;
    $idkh = $_GET['idkhachhang'];
    $khachhang = new Khachhang();
    $getkhachhang = $khachhang->KhachhangGetbyId($idkh);
?>
<input type="text" style=" display: none;" class="page-update" value="<?php echo 'khachhangView'; ?>">
<form class="form-classification" id="form-khachhang" name="form-classification" method="post" enctype="multipart/form-data" 
        action="./process/khachhang/khachhangAct.php?reqact=khachhangUp&idkh=<?php echo $idkh; ?>">
<div class="info-bill-input">
    <div class="info-bill-left" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="tenkhachhang">Tên khách hàng</label></td>
                <td><input type="text" value="<?php echo $getkhachhang->TENKH; ?>" name="tenkhachhang" id="tenkhachhang" required></td>
            </tr>
            <tr>
                <td><label for="gioitinh">Giới tính</label></td>
                <td>
                    <select name="gioitinh" id="gioitinh" style="width: 170px; height: 24px;">
                    <?php 
                        if($getkhachhang->GIOITINH == 1){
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
        </table>
    </div>
    <div class="info-bill-mid" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="ngaysinh">Ngày sinh</label></td>
                <td><input type="date" required name="ngaysinh" value="<?php echo $getkhachhang->NGAYSINH; ?>" id="ngaysinh" style="width: 165px; height: 20px;"></td>
            </tr>
            <tr>
                <td><label for="sodienthoai">Số điện thoại</label></td>
                <td><input type="text" required value="<?php echo $getkhachhang->SDT; ?>" name="sodienthoai" id="sodienthoai" style="width: 165px;"></td>
            </tr>
            <tr>
                <td><label for="diachi">Địa chỉ</label></td>
                <td><input type="text" required name="diachi" value="<?php echo $getkhachhang->DIACHI; ?>" id="diachi" style="width: 165px;"></td>
            </tr>
        </table>
    </div>
    <div class="info-bill-right" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="hinhanh">Hình ảnh</label></td>
                <td><img class="img-table" src="data:image/png;base64,<?php echo ($getkhachhang->HINHANH);?>"></td>
                <td>
                    <input type="file" name="fileimage" id="hinhanh">
                </td>
            </tr>
        </table>
    </div>
    <div class="warning-phone">
        <img src="./images/warning.png" alt="">
        <div>Số điện thoại chỉ chứa chữ số.</div>
    </div>
</div>
<div class="bill-submit-info submit-database">
    <input type="submit" value="Cập nhật">
    <input type="button" class="cancel-update-table" value="Hủy cập nhật">
</div>
</form>