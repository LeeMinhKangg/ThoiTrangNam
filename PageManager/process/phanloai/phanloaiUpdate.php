<?php
    $k = '../../database-query/phanloaiCls.php';
    $t =  './database-query/phanloaiCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require $f;
    $idpl = $_GET['idphanloai'];
    $phanloai = new Phanloai();
    $getphanloai = $phanloai->PhanloaiGetbyId($idpl);
?>
<input type="text" style=" display: none;" class="page-update" value="<?php echo 'phanloaiView'; ?>">
<form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
        action="./process/phanloai/phanloaiAct.php?reqact=phanloaiUp&idpl=<?php echo $idpl; ?>">
<div class="info-bill-input">
    <div class="info-bill-left" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="tenphanloai">Tên phân loại</label></td>
                <td><input type="text" name="tenphanloai" value="<?php echo $getphanloai->TENPL; ?>" id="tenphanloai" required></td>
            </tr>
        </table>
    </div>
    <div class="info-bill-mid" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="mota">Mô tả</label></td>
                <td><textarea id="mota" name="mota" id="" cols="25" rows="3" required><?php echo $getphanloai->MOTA; ?></textarea></td>
            </tr>
        </table>
    </div>
    <div class="info-bill-right" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="hinhanh">Hình ảnh</label></td>
                <td><img class="img-table" src="data:image/png;base64,<?php echo ($getphanloai->HINHANH);?>"></td>
                <td>
                    <input type="file" name="fileimage" id="hinhanh">
                </td>
            </tr>
        </table>
    </div>
</div>
<div class="bill-submit-info submit-database">
    <input type="submit" value="Cập nhật">
    <input type="button" class="cancel-update-table" value="Hủy cập nhật">
</div>
</form>