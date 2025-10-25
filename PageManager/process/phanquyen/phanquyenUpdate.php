<?php
    $k = '../../database-query/phanquyenCls.php';
    $t =  './database-query/phanquyenCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require $f;
    $idpq = $_GET['idphanquyen'];
    $phanquyen = new Phanquyen();
    $getphanquyen = $phanquyen->PhanquyenGetbyId($idpq);
?>
<input type="text" style=" display: none;" class="page-update" value="<?php echo 'phanquyenView'; ?>">
<form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
        action="./process/phanquyen/phanquyenAct.php?reqact=phanquyenUp&idpq=<?php echo $idpq; ?>">
<div class="info-bill-input">
    <div class="info-bill-left" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="maquyenql">Mã quyền</label></td>
                <td><input type="text" required value="<?php echo $getphanquyen->MAQUYENQL; ?>" name="maquyenql" id="maquyenql"></td>
            </tr>
            <tr>
                <td><label for="tenquyen">Tên quyền</label></td>
                <td><input type="text" required value="<?php echo $getphanquyen->TENQUYEN; ?>" name="tenquyen" id="tenquyen"></td>
            </tr>
        </table>
    </div>
    <div class="info-bill-mid" style="display: flex; align-items: center;"> 
        <table>
            <tr>
                <td><label for="ngayapdung">Ngày áp dụng</label></td>
                <td><input type="date" required value="<?php echo $getphanquyen->NGAYAPDUNG; ?>" name="ngayapdung" id="ngayapdung" style="width: 165px; height: 20px;"></td>
            </tr>
            <tr>
                <td><label for="trangthai">Trạng thái</label></td>
                <td>
                    <select name="trangthai" style="width: 169px; height: 24px;" id="trangthai">
                    <?php 
                        if($getphanquyen->TRANGTHAI == 1){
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
        </table>
    </div>
    <div class="info-bill-right" style="display: flex; align-items: center;">
        <table>
            <tr >
                <td rowspan="2"><label for="mota">Mô tả</label></td>
                <td rowspan="2"><textarea name="mota" required id="mota" cols="30" rows="3"><?php echo $getphanquyen->MOTA; ?></textarea></td>
            </tr>
            <tr >
            </tr>
        </table>
    </div>
</div>
<div class="bill-submit-info submit-database">
    <input type="submit" value="Cập nhật">
    <input type="button" class="cancel-update-table" value="Hủy cập nhật">
</div>
</form>