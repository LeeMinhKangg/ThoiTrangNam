<?php
    $k = '../../database-query/thongkeCls.php';
    $t =  './database-query/thongkeCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require $f;
    require '../../database-query/congnoCls.php';
    require '../../database-query/donbanCls.php';
    require '../../database-query/donbanctCls.php';
    require '../../database-query/doncungungCls.php';
    require '../../database-query/doncungungCTCls.php';
    require '../../database-query/nhanvienCls.php';
    $nhanvien = new Nhanvien();
    $getAllNV = $nhanvien->NhanvienGetAll();
    $idtk = $_GET['idthongke'];
    $thongke = new Thongke();
    $getthongke = $thongke->ThongkeGetbyId($idtk);
    $getnhanvien = $nhanvien->NhanvienGetbyId($getthongke->ID_NV);
?>
<input type="text" style=" display: none;" class="page-update" value="<?php echo 'managerTKView'; ?>">
<form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
        action="./process/thongke/thongkeAct.php?reqact=thongkeUp&idtk=<?php echo $idtk; ?>">
<div class="info-bill-input">
    <div class="info-bill-left" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="tenthongke">Tên thống kê</label></td>
                <td><input type="text" value="<?php echo $getthongke->TENTHONGKE; ?>" readonly name="tenthongke" id="tenthongke" required></td>
            </tr>
            <tr>
                <td><label for="ngaythongke">Ngày thống kê</label></td>
                <td><input type="date" value="<?php echo $getthongke->NGAYTK; ?>" readonly name="ngaythongke" id="ngaythongke" style="width: 165px; height: 20px;" required></td>
            </tr>
        </table>
    </div>
    <div class="info-bill-mid" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="tungay">Từ ngày</label></td>
                <td><input type="date" value="<?php echo $getthongke->TUNGAY; ?>" name="tungay" id="tungay" style="width: 165px; height: 20px;" required></td>
            </tr>
            <tr>
                <td><label for="denngay">Đến ngày</label></td>
                <td><input type="date" value="<?php echo $getthongke->DENNGAY; ?>" name="denngay" id="denngay" style="width: 165px; height: 20px;" required></td>
            </tr>
        </table>
    </div>
    <div class="info-bill-right" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="songayhoatdong">Số ngày hoạt động</label></td>
                <td><input type="text" value="<?php echo $getthongke->SONGAYHOATDONG; ?>" readonly name="songayhoatdong" id="songayhoatdong" required></td>
            </tr>
            <tr>
                <td><label for="nhanvien">Nhân viên</label></td>
                <td><input type="text" value="<?php echo $getnhanvien->TENNV; ?>" readonly name="nhanvien" id="nhanvien" required></td>
            </tr>
        </table>
    </div>
</div>
<div class="bill-submit-info submit-database">
    <input type="submit" value="Cập nhật">
    <input type="button" class="cancel-update-table" value="Hủy cập nhật">
</div>
</form>