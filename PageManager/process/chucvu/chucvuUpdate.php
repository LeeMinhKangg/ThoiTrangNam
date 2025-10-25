<?php
    $k = '../../database-query/chucvuCls.php';
    $t =  './database-query/chucvuCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require $f;
    $idcv = $_GET['idchucvu'];
    $chucvu = new Chucvu();
    $getchucvu = $chucvu->ChucvuGetbyId($idcv);
?>
<input type="text" style=" display: none;" class="page-update" value="<?php echo 'chucvuView'; ?>">
<form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
        action="./process/chucvu/chucvuAct.php?reqact=chucvuUp&idcv=<?php echo $idcv; ?>">
<div class="info-bill-input">
    <div class="info-bill-left" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="tenchucvu">Tên chức vụ</label></td>
                <td><input type="text" name="tenchucvu" value="<?php echo $getchucvu->TENCV; ?>" id="tenchucvu" required></td>
            </tr>
        </table>
    </div>
    <div class="info-bill-mid" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="trangthai">Trạng thái</label></td>
                <td>
                    <select name="trangthai" style="width: 169px; height: 24px;" id="trangthai">
                    <?php 
                        if($getchucvu->TRANGTHAI == 1){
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
                <td><label for="luongcoban">Lương Cơ Bản</label></td>
                <td><input type="number" required name="luongcoban" value="<?php echo $getchucvu->LUONGCOBAN; ?>" id="luongcoban"></td>
            </tr>
        </table>
    </div>
    <div class="info-bill-right" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="mota">Mô tả</label></td>
                <td><textarea id="mota" name="mota" id="" cols="25" rows="3" required><?php echo $getchucvu->MOTA; ?></textarea></td>
            </tr>
        </table>
    </div>
</div>
<div class="bill-submit-info submit-database">
    <input type="submit" value="Cập nhật">
    <input type="button" class="cancel-update-table" value="Hủy cập nhật">
</div>
</form>