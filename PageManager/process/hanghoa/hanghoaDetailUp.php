<?php 
    require '../../database-query/hanghoaCls.php';
    require '../../database-query/hanghoaThuoctinhCls.php';
    $hanghoa = new Sanpham();
    $hanghoathuoctinh = new HanghoaTT();
    $idhhEnter = $_GET['idhhEnter'];
    $getEnter = $hanghoa->SanphamGetbyId($idhhEnter);
    $getHHTTEnter = $hanghoathuoctinh->HanghoaTTGetByIDSP($idhhEnter);
?>
<div class="attribute-title">THÔNG TIN THUỘC TÍNH HÀNG HÓA</div>
<div class="attribute-name"><?php echo $getEnter->TENSP; ?></div>
<img class="x-attribute" src="./images/x.png" alt="">
<div class="div-table-attribute">
    <table class="content-table-bill-big" style="margin: 0px 0 0px 0px">
        <thead>
            <tr>
                <th>Ảnh 1</th>            
                <th>Ảnh 2</th>
                <th>Ảnh 3</th>
                <th>Mô Tả</th>
                <th>Màu</th>
                <th>Size</th>
                <th>Thông Tin Sản Phẩm</th>
                <th>Chất Liệu</th>
                <th>Tags</th>
            </tr>
        </thead>
        <tbody>
                <tr>
                    <td class="image-center"><img class="img-table" src='data:image/png;base64,<?php echo ($getHHTTEnter->ANH1); ?>'/></td>
                    <td class="image-center"><img class="img-table" src='data:image/png;base64,<?php echo ($getHHTTEnter->ANH2); ?>'/></td>
                    <td class="image-center"><img class="img-table" src='data:image/png;base64,<?php echo ($getHHTTEnter->ANH3); ?>'/></td>
                    <td style="text-align: center;"><?php echo $getHHTTEnter->MOTA; ?></td>                
                    <td style="text-align: center;">
                        <?php 
                            echo $getHHTTEnter->MAU;
                        ?>
                    </td>
                    <td style="text-align: center;">
                        <?php 
                            echo $getHHTTEnter->SIZE;
                        ?>
                    </td>
                    <td class="image-center"><?php echo $getHHTTEnter->THONGTINSANPHAM; ?></td>
                    <td class="image-center"><?php echo $getHHTTEnter->CHATLIEU; ?></td>
                    <td class="image-center"><?php echo $getHHTTEnter->TAGS; ?></td>
                </tr>
        </tbody>
    </table>
</div>
<div class="update-hhtt" style="text-align: center;">
    <button value="<?php echo $idhhEnter; ?>">Cập Nhật</button>
</div>