<?php
    $k = '../../database-query/taikhoanCls.php';
    $t =  './database-query/taikhoanCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require $f;
    require '../../database-query/nhanvienCls.php';
    require '../../database-query/phanquyenCls.php';
    $idtk = $_GET['idtaikhoan'];
    $taikhoan = new Taikhoan();
    $phanquyen = new Phanquyen();
    $nhanvien = new Nhanvien();
    $list_nhanvien = $nhanvien->NhanvienGetAll();
    $list_phanquyen = $phanquyen->PhanquyenGetAll();
    $gettaikhoan = $taikhoan->TaikhoanGetbyId($idtk);
?>
<input type="text" style=" display: none;" class="page-update" value="<?php echo 'taikhoanView'; ?>">
<form class="form-classification" id="form-taikhoan" name="form-classification" method="post" enctype="multipart/form-data" 
        action="./process/taikhoan/taikhoanAct.php?reqact=taikhoanUp&idtk=<?php echo $idtk; ?>">
<div class="info-bill-input">
    <div class="info-bill-left" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="nhanvien">Chọn nhân viên</label></td>
                <td>
                    <select name="nhanvien" class="mySelect" id="nhanvien" style="width: 169px;">
                        <?php 
                            foreach($list_nhanvien as $nv){
                                if($nv->ID_NV == $gettaikhoan->ID_NV){
                            ?>
                                    <option value="<?php echo $nv->ID_NV; ?>" selected><?php echo $nv->TENNV; ?></option>
                            <?php
                                }
                                else{
                            ?>
                                    <option value="<?php echo $nv->ID_NV; ?>"><?php echo $nv->TENNV; ?></option>
                            <?php
                                }
                            }
                        ?>                                 
                    </select>
                </td>                              
            </tr>
            <tr>
                <td><label for="phanquyen">Chọn quyền</label></td>
                <td>
                    <select name="phanquyen" class="mySelect" id="phanquyen" style="width: 169px">
                        <?php 
                            foreach($list_phanquyen as $pq){
                                if($pq->ID_PQ == $gettaikhoan->ID_PQ){
                            ?>
                                    <option value="<?php echo $pq->ID_PQ; ?>" selected><?php echo $pq->TENQUYEN; ?></option>
                            <?php
                                }
                                else{
                            ?>
                                    <option value="<?php echo $pq->ID_PQ; ?>"><?php echo $pq->TENQUYEN; ?></option>
                            <?php
                                }
                            }
                        ?>    
                    </select>
                </td> 
            </tr>
        </table>
    </div>
    <div class="info-bill-mid" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="username">Username</label></td>
                <td><input type="text" required value="<?php echo $gettaikhoan->USERNAME; ?>" name="username" id="username"></td>
            </tr>
            <tr>
                <td><label for="password">Password</label></td>
                <td><input type="text" required value="<?php echo $gettaikhoan->PASSWORD; ?>" name="password" id="password"></td>
            </tr>
        </table>
    </div>
    <div class="info-bill-right" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="ngaycap">Ngày cấp</label></td>
                <td><input type="date" required value="<?php echo $gettaikhoan->NGAYCAP; ?>" name="ngaycap" id="ngaycap" style="width: 165px; height: 20px;"></td>
            </tr>
            <tr>
                <td><label for="trangthai">Trạng thái</label></td>
                <td>
                    <select name="trangthai" style="width: 169px; height: 24px;" id="trangthai">
                    <?php 
                        if($gettaikhoan->TRANGTHAI == true){
                    ?>
                            <option value="consudung" selected>Còn sử dụng</option>
                            <option value="khongconsudung">Không còn sử dụng</option>   
                    <?php
                        }
                        else{
                    ?>
                            <option value="consudung">Còn sử dụng</option>
                            <option value="khongconsudung" selected>Không còn sử dụng</option>
                    <?php
                        }
                    ?>
                    </select>
                </td>
            </tr>
        </table>
    </div>
    <div class="note-username" style="top: -4%;">              
    </div>
    <div class="arrow-username" style="top: 3px;"></div>  
    <div class="note-password" style="top: 86%;"></div>
    <div class="arrow-password" style="top: 75%;"></div>  
</div>
<div class="bill-submit-info submit-database">
    <input type="submit" value="Cập nhật">
    <input type="button" class="cancel-update-table" value="Hủy cập nhật">
</div>
</form>