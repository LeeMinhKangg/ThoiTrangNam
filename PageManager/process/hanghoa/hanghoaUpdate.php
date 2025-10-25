<?php
    $k = '../../database-query/hanghoaCls.php';
    $t =  './database-query/hanghoaCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require $f;
    require '../../database-query/phanloaiCls.php';
    require '../../database-query/thuonghieuCls.php';
    require '../../database-query/dongiabanCls.php';
    require '../../database-query/giamgiaCls.php';
    $idhh = $_GET['idhanghoa'];
    $hanghoa = new Sanpham();
    $gethanghoa = $hanghoa->SanphamGetbyId($idhh);
    $phanloai = new Phanloai();
    $thuonghieu = new Thuonghieu();
    $dongiaban = new Dongiaban();
    $giamgia = new Giamgia();
    $getdongiaban = $dongiaban->DongiabanGetbyIdHangHoa($idhh);
    $obj_phanloai = $phanloai->PhanloaiGetAll();
    $obj_thuonghieu = $thuonghieu->ThuonghieuGetAll();
    $obj_giamgia = $giamgia->GiamgiaGetAll();
?>
<input type="text" style=" display: none;" class="page-update" value="<?php echo 'hanghoaView'; ?>">
<form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
        action="./process/hanghoa/hanghoaAct.php?reqact=hanghoaUp&idhh=<?php echo $idhh; ?>">
<div class="info-bill-input">
    <div class="info-bill-left" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="phanloai">Chọn phân loại</label></td>
                <td>
                    <select name="selectPL" class="mySelect" id="phanloai" style="width: 169px;">
                        <?php 
                            foreach($obj_phanloai as $pl){
                                if($pl->ID_PL == $gethanghoa->ID_PL){
                        ?>  
                                    <option value="<?php echo $pl->ID_PL; ?>" selected><?php echo $pl->TENPL; ?></option>
                        <?php
                                }
                                else{
                        ?>
                                    <option value="<?php echo $pl->ID_PL; ?>"><?php echo $pl->TENPL; ?></option>
                        <?php
                                }
                            }
                        ?>                                 
                    </select>
                </td>                              
            </tr>
            <tr>
                <td><label for="tenhanghoa">Tên hàng hóa</label></td>
                <td><input required type="text" value="<?php echo $gethanghoa->TENSP; ?>" name="tenhanghoa" id="tenhanghoa"></td>
            </tr>
            <tr>
                <td><label for="donvitinh">Đơn vị tính</label></td>
                <td><input required type="text" value="<?php echo $gethanghoa->DONVITINH; ?>" name="donvitinh" id="donvitinh"></td>
            </tr>
            <tr>
                <td><label for="giatien">Giá Bán</label></td>
                <td><input required type="text" name="giatien" value="<?php echo $getdongiaban->GIATIEN; ?>" id="giatien"></td>
            </tr>
        </table>
    </div>
    <div class="info-bill-mid" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="thuonghieu">Chọn thương hiệu</label></td>
                <td>
                    <select name="selectTH" class="mySelect" id="thuonghieu" style="width: 169px;">
                        <?php 
                            foreach($obj_thuonghieu as $th){
                                if($th->ID_TH == $gethanghoa->ID_TH){
                            ?>
                                    <option value="<?php echo $th->ID_TH; ?>" selected><?php echo $th->TENTH; ?></option>
                            <?php
                                }
                                else{
                            ?>
                                    <option value="<?php echo $th->ID_TH; ?>"><?php echo $th->TENTH; ?></option>
                            <?php
                                }
                            }
                        ?>   
                    </select>
                </td> 
            </tr>
            <tr>
                <td><label for="soluong">Số Lượng</label></td>
                <td><input required type="number" name="soluong" value="<?php echo $gethanghoa->SOLUONG; ?>" id="soluong"></td>
            </tr>
            <tr>
                <td><label for="gianhap">Giá Nhập</label></td>
                <td><input required type="text" name="gianhap" value="<?php echo $gethanghoa->GIANHAP; ?>" id="gianhap"></td>
            </tr>
            <tr>
                <td><label for="tungay">Từ Ngày</label></td>
                <td><input required type="date" name="tungay" value="<?php echo $getdongiaban->TUNGAY; ?>" id="tungay" style="width:165px; height: 20px;"></td>
            </tr>
        </table>
    </div>
    <div class="info-bill-right" style="display: flex; align-items: center;">
        <table>
            <tr>
                <td><label for="trangthai">Trạng Thái</label></td>
                <td>
                    <select name="trangthai" id="trangthai" style="width:168px; height: 24px;">
                    <?php 
                        if($getdongiaban->TRANGTHAI == 1){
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
                <td><label for="hinhanh">Hình ảnh</label></td>
                <td><img class="img-table" src="data:image/png;base64,<?php echo ($gethanghoa->HINHANH);?>"></td>
                <td>
                    <input type="file" name="fileimage" id="hinhanh">
                </td>
            </tr>
            <tr>
                <td><label for="giamgia">Chọn giảm giá</label></td>
                <td>
                    <select name="selectGG" class="mySelect" id="giamgia" style="width: 169px;">
                        <option value="default">KHÔNG GIẢM GIÁ</option>
                        <?php 
                            foreach($obj_giamgia as $gg){
                                if($gg->ID_GG == $gethanghoa->ID_GG){
                        ?>  
                                    <option value="<?php echo $gg->ID_GG; ?>" selected><?php echo $gg->TENGIAMGIA; ?></option>
                        <?php
                                }
                                else{
                        ?>
                                    <option value="<?php echo $gg->ID_GG; ?>"><?php echo $gg->TENGIAMGIA; ?></option>
                        <?php
                                }
                            }
                        ?>                                 
                    </select>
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