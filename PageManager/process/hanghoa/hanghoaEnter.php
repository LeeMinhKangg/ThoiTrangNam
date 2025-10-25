<?php 
    require '../../database-query/hanghoaCls.php';
    $hanghoa = new Sanpham();
    $idhhEnter = $_GET['idhhEnter'];
    $getEnter = $hanghoa->SanphamGetbyId($idhhEnter);
?>
<div class="attribute-title">NHẬP THÊM THÔNG TIN SẢN PHẨM</div>
<div class="attribute-name"><?php echo $getEnter->TENSP; ?></div>
<img class="x-attribute" src="./images/x.png" alt="">
<form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
action="./process/hanghoa/hanghoaAct.php?reqact=hhttAdd&idhh=<?php echo $idhhEnter; ?>">
    <div class="attribute-input">
        <div class="info-bill-left" style="display: flex; align-items: center;">
            <table>
                <tr>
                    <td><label for="anh1">Ảnh 1</label></td>
                    <td>
                        <input type="file" name="fileimage1" id="anh1" required>
                    </td>                              
                </tr>
                <tr>
                    <td><label for="anh1">Ảnh 2</label></td>
                    <td>
                        <input type="file" name="fileimage2" id="anh2" required>
                    </td>  
                </tr>
                <tr>
                    <td><label for="anh1">Ảnh 3</label></td>
                    <td>
                        <input type="file" name="fileimage3" id="anh3" required>
                    </td>  
                </tr>
            </table>
        </div>
        <div class="info-bill-mid" style="display: flex; align-items: center;">
            <table>
                <tr>
                    <td><label for="mota">Mô tả</label></td>
                    <td>
                        <textarea name="mota" id="mota" cols="20" rows="5" required></textarea>
                    </td> 
                </tr>
                <tr>
                    <td><label for="mau">Màu</label></td>
                    <td>
                        <input type="text" name="mau" id="mau" required>
                    </td> 
                </tr>
                <tr>
                    <td><label for="size">Size</label></td>
                    <td>
                        <input type="text" name="size" id="size" required>
                    </td> 
                </tr>
            </table>
        </div>
        <div class="info-bill-right" style="display: flex; align-items: center;">
            <table>
                <tr>
                    <td><label for="thongtinsanpham">Thông tin sản phẩm</label></td>
                    <td>
                        <textarea name="thongtinsanpham" id="thongtinsanpham" cols="20" rows="5" required></textarea>
                    </td> 
                </tr>
                <tr>
                    <td><label for="chatlieu">Chất liệu</label></td>
                    <td>
                        <textarea name="chatlieu" id="chatlieu" cols="20" rows="5" required></textarea>
                    </td> 
                </tr>
                <tr>
                    <td><label for="tags">Tags</label></td>
                    <td>
                        <input type="text" name="tags" id="tags" required>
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