<?php
    $k = '../../database-query/thuonghieuCls.php';
    $t =  './database-query/thuonghieuCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require $f;
    $idth = $_GET['idthuonghieu'];
    $thuonghieu = new Thuonghieu();
    $getthuonghieu = $thuonghieu->ThuonghieuGetbyId($idth);
?>
<input type="text" style=" display: none;" class="page-update" value="<?php echo 'thuonghieuView'; ?>">
<form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
        action="./process/thuonghieu/thuonghieuAct.php?reqact=thuonghieuUp&idth=<?php echo $idth; ?>">
<div class="info-bill-input">
    <div class="info-bill-left" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="tenthuonghieu">Tên thương hiệu</label></td>
                <td><input type="text" name="tenthuonghieu" id="tenthuonghieu" value="<?php echo $getthuonghieu->TENTH; ?>" required></td>
            </tr>
            <tr>
                <td><label for="ngaythanhlap">Ngày thành lập</label></td>
                <td><input type="date" name="ngaythanhlap" id="ngaythanhlap" value="<?php echo $getthuonghieu->NGAYTHANHLAP; ?>" style="width: 165px; height: 20px;" required></td>
            </tr>
        </table>
    </div>
    <div class="info-bill-mid" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="quocgia">Quốc gia</label></td>
                <td><input type="text" name="quocgia" value="<?php echo $getthuonghieu->QUOCGIA; ?>" id="quocgia" required></td>
            </tr>
            <tr>
                <td><label for="hinhanh">Hình ảnh</label></td>
                <td><img class="img-table" src="data:image/png;base64,<?php echo ($getthuonghieu->HINHANH);?>"></td>
                <td>
                    <input type="file" name="fileimage" id="hinhanh">
                </td>
            </tr>
        </table>
    </div>
    <div class="info-bill-right" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="mota">Mô tả</label></td>
                <td><textarea id="mota" name="mota" id="" cols="25" rows="3" required><?php echo $getthuonghieu->MOTA; ?></textarea></td>
            </tr>
        </table>
    </div>
</div>
<div class="bill-submit-info submit-database">
    <input type="submit" value="Cập nhật">
    <input type="button" class="cancel-update-table" value="Hủy cập nhật">
</div>
</form>