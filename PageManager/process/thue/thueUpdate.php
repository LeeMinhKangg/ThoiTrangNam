<?php
    $k = '../../database-query/thueCls.php';
    $t =  './database-query/thueCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require $f;
    $idthue = $_GET['idthue'];
    $thue = new Thue();
    $getthue = $thue->ThueGetbyId($idthue);
?>
<input type="text" style=" display: none;" class="page-update" value="<?php echo 'thueView'; ?>">
<form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
        action="./process/thue/thueAct.php?reqact=thueUp&idthue=<?php echo $idthue; ?>">
<div class="info-bill-input">
    <div class="info-bill-left" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="tenthue">Tên thuế</label></td>
                <td><input type="text" value="<?php echo $getthue->TENTHUE; ?>" name="tenthue" id="tenthue" required></td>
            </tr>
            <tr>
                <td><label for="ngaybatdau">Ngày bắt đầu:</label></td>
                <td><input type="date" value="<?php echo $getthue->NGAYBATDAU; ?>" name="ngaybatdau" required id="ngaybatdau" style="width: 165px; height: 20px;"></td>
            </tr>
        </table>
    </div>
    <div class="info-bill-mid" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="trangthai">Trạng thái:</label></td>
                <td>
                    <select name="trangthai" id="trangthai" style="width: 169px; height: 24px;">
                        <?php 
                            if($getthue->TRANGTHAI == 1){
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
                <td><label for="tyle">Tỷ lệ:</label></td>
                <td><input type="number" value="<?php echo $getthue->TYLE; ?>" required name="tyle" id="tyle"></td>
            </tr>
        </table>
    </div>
    <div class="info-bill-right" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="mota">Mô tả</label></td>
                <td><textarea id="mota" name="mota" id="" cols="25" rows="3" required><?php echo $getthue->MOTA; ?></textarea></td>
            </tr>
        </table>
    </div>
</div>
<div class="bill-submit-info submit-database">
    <input type="submit" value="Cập nhật">
    <input type="button" class="cancel-update-table" value="Hủy cập nhật">
</div>
</form>