<?php
    $k = '../../database-query/congnoCls.php';
    $t =  './database-query/congnoCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require $f;
    require '../../database-query/khachhangCls.php';
    require '../../database-query/donbanCls.php';
    $idcn = $_GET['idcongno'];
    $congno = new Congno();
    $getcongno = $congno->CongnoGetbyId($idcn);
    $khachhang = new Khachhang();
    $getAllKH = $khachhang->KhachhangGetAll();
    $getkhachhang = $khachhang->KhachhangGetbyId($getcongno->ID_KH);
    $donban = new Donban();
    $getdonban = $donban->DonbanGetbyId($getcongno->ID_DB);
?>
<input type="text" style=" display: none;" class="page-update" value="<?php echo 'congnoView'; ?>">
<form class="form-classification" id="form-congno" name="form-classification" method="post" enctype="multipart/form-data" 
        action="./process/congno/congnoAct.php?reqact=congnoUp&idcn=<?php echo $idcn; ?>">
<div class="info-bill-input">
    <div class="info-bill-left" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="khachhang">Khách hàng</label></td>
                <td><input type="text" value="<?php echo $getkhachhang->TENKH; ?>" readonly name="khachhang" id="khachhang" required></td>
            </tr>
            <tr>
                <td><label for="sdt">Số điện thoại</label></td>
                <td><input type="text" value="<?php echo $getkhachhang->SDT; ?>" readonly name="sdt" id="sdt" required></td>
            </tr>
        </table>
    </div>
    <div class="info-bill-mid" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="maso">Mã số</label></td>
                <td><input type="text" value="<?php echo $getdonban->MASO; ?>" readonly name="maso" id="maso" required></td>
            </tr>
            <tr>
                <td><label for="ngayphatsinh">Ngày phát sinh</label></td>
                <td><input type="date" name="ngayphatsinh" readonly value="<?php echo $getcongno->NGAYPHATSINH; ?>" style="width: 165px; height: 20px;" id="ngayphatsinh" required></td>
            </tr>
            <tr>
                <td><label for="sotienno-congno">Số tiền nợ</label></td>
                <td><input type="text" name="sotienno" readonly value="<?php echo $getcongno->SOTIENNO; ?>" id="sotienno-congno" required></td>
            </tr>
        </table>
    </div>
    <div class="info-bill-right" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="sotientra-congno">Số tiền trả</label></td>
                <td><input type="text" name="sotientra" value="<?php echo $getcongno->SOTIENTRA; ?>" id="sotientra-congno" required></td>
            </tr>
            <tr>
                <td><label for="conlai-congno">Còn lại</label></td>
                <td><input type="text" name="conlai" value="<?php echo $getcongno->CONLAI; ?>" readonly id="conlai-congno" required></td>
            </tr>
        </table>
    </div>
    <div class="warning-debt">
        <img src="./images/warning.png" alt="">
        <div>Chỉ được cập nhật trường này.</div>
    </div>
</div>
<div class="bill-submit-info submit-database">
    <input type="submit" value="Cập nhật">
    <input type="button" class="cancel-update-table" value="Hủy cập nhật">
</div>
</form>