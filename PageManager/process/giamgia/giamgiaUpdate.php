<?php
    $k = '../../database-query/giamgiaCls.php';
    $t =  './database-query/giamgiaCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require $f;
    $idgg = $_GET['idgiamgia'];
    $giamgia = new Giamgia();
    $getgiamgia = $giamgia->GiamgiaGetbyId($idgg);
?>
<input type="text" style=" display: none;" class="page-update" value="<?php echo 'giamgiaView'; ?>">
<form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
        action="./process/giamgia/giamgiaAct.php?reqact=giamgiaUp&idgg=<?php echo $idgg; ?>">
<div class="info-bill-input">
    <div class="info-bill-left" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="tengiamgia">Tên giảm giá</label></td>
                <td><input type="text" value="<?php echo $getgiamgia->TENGIAMGIA; ?>" required name="tengiamgia" id="tengiamgia"></td>
            </tr>
            <tr>
                <td><label for="ngaybatdau">Ngày bắt đầu</label></td>
                <td><input type="date" value="<?php echo $getgiamgia->NGAYBATDAU; ?>" required name="ngaybatdau" id="ngaybatdau" style="width: 165px; height: 20px;"></td>
            </tr>
        </table>
    </div>
    <div class="info-bill-mid" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="ngayketthuc">Ngày kết thúc</label></td>
                <td><input type="date" value="<?php echo $getgiamgia->NGAYKETTHUC; ?>" required name="ngayketthuc" id="ngayketthuc" style="width: 165px; height: 20px;"></td>
            </tr>
            <tr>
                <td><label for="trangthai">Trạng thái</label></td>
                <td>
                    <select name="trangthai" id="trangthai" style="width: 169px; height: 24px;">
                    <?php 
                        if($getgiamgia->TRANGTHAI == 1){
                    ?>
                            <option value="conapdung" selected>Còn áp dụng</option>
                            <option value="khongconapdung">Không còn áp dụng</option>
                    <?php
                        }
                        else{
                    ?>
                            <option value="conapdung">Còn áp dụng</option>
                            <option value="khongconapdung" selected>Không còn áp dụng</option>
                    <?php
                        }
                    ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td><label for="tyle">Tỷ lệ</label></td>
                <td><input type="number" value="<?php echo $getgiamgia->TYLE; ?>" required name="tyle" id="tyle"></td>
            </tr>
        </table>
    </div>
    <div class="info-bill-right" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="mota">Mô tả</label></td>
                <td><textarea id="mota" name="mota" id="" cols="25" rows="3" required><?php echo $getgiamgia->MOTA; ?></textarea></td>
            </tr>
        </table>
    </div>
</div>
<div class="bill-submit-info submit-database">
    <input type="submit" value="Cập nhật">
    <input type="button" class="cancel-update-table" value="Hủy cập nhật">
</div>
</form>