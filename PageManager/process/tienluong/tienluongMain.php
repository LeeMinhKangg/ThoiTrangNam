<?php 
    require '../../database-query/nhanvienCls.php';
    require '../../database-query/luongCls.php';
    $nhanvien = new Nhanvien();
    $tienluong = new Luong();
    $thangnam = $_GET['luongcuathang'];
    $list_nhanvienReal = array();
    $list_nhanvien = $nhanvien->NhanvienGetAll();
    foreach($list_nhanvien as $nv){
        if($tienluong->LuongGetbyIdNhanvienAndThangNam($nv->ID_NV, $thangnam) == null){
            array_push($list_nhanvienReal, $nv);
        }
    }
?>
<form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
        action="./process/tienluong/tienluongAct.php?reqact=luongFast&thangnam=<?php echo $thangnam; ?>">
    <div class="fast-top">
        <div>CẤP PHÁT NHANH LƯƠNG CHO NHÂN VIÊN</div>
        <img src="./images/x.png" alt="">
    </div>
    <div class="fast-all">
    </div>
    <div class="fast-body">
        <input style="margin-left: 6px;" type="checkbox" name="check-all" id="check-all">
        <label for="check-all">Tất cả</label>
        <div>
            <table class="table-fast">
            <?php 
                foreach($list_nhanvienReal as $nv){
            ?>
                    <tr>
                        <td><input type="checkbox" value="<?php echo $nv->ID_NV; ?>" name="selectedCheckbox[]" id=""></td>
                        <td><?php echo $nv->TENNV; ?></td>
                        <td><?php echo "      -              " ?></td>
                        <td><?php echo $nv->DIACHI; ?></td>
                    </tr>                
            <?php   
                }
            ?>
            </table>
        </div>
    </div>
    <div class="submit-fast">
        <input type="submit" value="Cấp Phát">
    </div>
</form>