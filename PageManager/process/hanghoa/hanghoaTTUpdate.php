<?php 
    require '../../database-query/hanghoaCls.php';
    require '../../database-query/hanghoaThuoctinhCls.php';
    $hanghoa = new Sanpham();
    $hanghoathuoctinh = new HanghoaTT();
    $idhhEnter = $_GET['idhhEnter'];
    $getEnter = $hanghoa->SanphamGetbyId($idhhEnter);
    $getHHTTEnter = $hanghoathuoctinh->HanghoaTTGetByIDSP($idhhEnter);
?>
<form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
action="./process/hanghoa/hanghoaAct.php?reqact=hhttUpdate&idhhtt=<?php echo $getHHTTEnter->ID_HHTT; ?>">
    <div class="attribute-input">
        <div class="info-bill-left" style="display: flex; align-items: center;">
            <table>
                <tr>
                    <td><label for="anh1">Ảnh 1</label></td>
                    <td><img class="img-table" src="data:image/png;base64,<?php echo ($getHHTTEnter->ANH1);?>"></td>
                    <td>
                        <input type="file" name="fileimage1" id="anh1">
                    </td>                              
                </tr>
                <tr>
                    <td><label for="anh1">Ảnh 2</label></td>
                    <td><img class="img-table" src="data:image/png;base64,<?php echo ($getHHTTEnter->ANH2);?>"></td>
                    <td>
                        <input type="file" name="fileimage2" id="anh2">
                    </td>  
                </tr>
                <tr>
                    <td><label for="anh1">Ảnh 3</label></td>
                    <td><img class="img-table" src="data:image/png;base64,<?php echo ($getHHTTEnter->ANH3);?>"></td>
                    <td>
                        <input type="file" name="fileimage3" id="anh3">
                    </td>  
                </tr>
            </table>
        </div>
        <div class="info-bill-mid" style="display: flex; align-items: center;">
            <table>
                <tr>
                    <td><label for="mota">Mô tả</label></td>
                    <td>
                        <textarea name="mota" id="mota" cols="20" rows="5" required><?php echo $getHHTTEnter->MOTA; ?></textarea>
                    </td> 
                </tr>
                <tr>
                    <td><label for="mau">Màu</label></td>
                    <td>
                        <input type="text" name="mau" required value="<?php echo $getHHTTEnter->MAU; ?>" id="mau">
                    </td> 
                </tr>
                <tr>
                    <td><label for="size">Size</label></td>
                    <td>
                        <input type="text" name="size" required value="<?php echo $getHHTTEnter->SIZE; ?>" id="size">
                    </td> 
                </tr>
            </table>
        </div>
        <div class="info-bill-right" style="display: flex; align-items: center;">
            <table>
                <tr>
                    <td><label for="thongtinsanpham">Thông tin sản phẩm</label></td>
                    <td>
                        <textarea name="thongtinsanpham" required id="thongtinsanpham" cols="20" rows="5"><?php echo $getHHTTEnter->THONGTINSANPHAM; ?></textarea>
                    </td> 
                </tr>
                <tr>
                    <td><label for="chatlieu">Chất liệu</label></td>
                    <td>
                        <textarea name="chatlieu" required id="chatlieu" cols="20" rows="5"><?php echo $getHHTTEnter->CHATLIEU; ?></textarea>
                    </td> 
                </tr>
                <tr>
                    <td><label for="tags">Tags</label></td>
                    <td>
                        <input type="text" required name="tags" value="<?php echo $getHHTTEnter->TAGS; ?>" id="tags">
                    </td> 
                </tr>
            </table>
        </div>
    </div>
    <div class="submit-database submit-attribute">
        <input type="submit" value="Lưu">
        <input type="reset" class="" value="Reset">
    </div>
</form>