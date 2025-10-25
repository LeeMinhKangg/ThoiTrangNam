<?php
    $k = '../../database-query/nhacungungCls.php';
    $t =  './database-query/nhacungungCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require $f;
    $idncu = $_GET['idnhacungung'];
    $nhacungung = new Nhacungung();
    $getnhacungung = $nhacungung->NhacungungGetbyId($idncu);
?>
<input type="text" style=" display: none;" class="page-update" value="<?php echo 'nhacungungView'; ?>">
<form class="form-classification" id="form-nhacungung-update" name="form-classification" method="post" enctype="multipart/form-data" 
        action="./process/nhacungung/nhacungungAct.php?reqact=nhacungungUp&idncu=<?php echo $idncu; ?>">
<div class="info-bill-input">
    <div class="info-bill-left" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="tennhacungung">Tên nhà cung ứng</label></td>
                <td><input type="text" value="<?php echo $getnhacungung->TENNCU; ?>" name="tennhacungung" id="tennhacungung" required></td>
            </tr>
            <tr>
                <td><label for="diachi">Địa chỉ</label></td>
                <td><input type="text" value="<?php echo $getnhacungung->DIACHI; ?>" required name="diachi" id="diachi"></td>
            </tr>
        </table>
    </div>
    <div class="info-bill-mid" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="sodienthoai">Số điện thoại</label></td>
                <td><input type="text" value="<?php echo $getnhacungung->SDT; ?>" required name="sodienthoai" id="sodienthoai"></td>
            </tr>
            <tr>
                <td><label for="quocgia">Quốc gia</label></td>
                <td><input type="text" value="<?php echo $getnhacungung->QUOCGIA; ?>" required name="quocgia" id="quocgia"></td>
            </tr>
            <tr>
                <td><label for="email">Email</label></td>
                <td><input type="email" value="<?php echo $getnhacungung->EMAIL; ?>" required name="email" id="email"></td>
            </tr>
        </table>
    </div>
    <div class="info-bill-right" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="hinhanh">Hình ảnh</label></td>
                <td><img class="img-table" src="data:image/png;base64,<?php echo ($getnhacungung->HINHANH);?>"></td>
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