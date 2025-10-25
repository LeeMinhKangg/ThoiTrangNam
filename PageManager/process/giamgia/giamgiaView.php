<?php 
    $k = '../../database-query/giamgiaCls.php';
    $t =  './database-query/giamgiaCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require $f;
    $countSTT = 0;
?>
<div class="bill-top" style="background-color: #00b488;">
    QUẢN LÝ GIẢM GIÁ
</div>
<div class="bill-body">
    <div class="bill-title-input bill-title-input-dn">
        THÔNG TIN CHI TIẾT
    </div>
    <div class="bill-container-update">
        <form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
                    action="./process/giamgia/giamgiaAct.php?reqact=addnew">
            <div class="info-bill-input">
                <div class="info-bill-left" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="tengiamgia">Tên giảm giá</label></td>
                            <td><input type="text" required name="tengiamgia" id="tengiamgia"></td>
                        </tr>
                        <tr>
                            <td><label for="ngaybatdau">Ngày bắt đầu</label></td>
                            <td><input type="date" required name="ngaybatdau" id="ngaybatdau" style="width: 165px; height: 20px;"></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-mid" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="ngayketthuc">Ngày kết thúc</label></td>
                            <td><input type="date" required name="ngayketthuc" id="ngayketthuc" style="width: 165px; height: 20px;"></td>
                        </tr>
                        <tr>
                            <td><label for="trangthai">Trạng thái</label></td>
                            <td>
                                <select name="trangthai" id="trangthai" style="width: 169px; height: 24px;">
                                    <option value="conapdung">Còn áp dụng</option>
                                    <option value="khongconapdung">Không còn áp dụng</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="tyle">Tỷ lệ</label></td>
                            <td><input type="number" required name="tyle" id="tyle"></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-right" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="mota">Mô tả</label></td>
                            <td><textarea id="mota" name="mota" id="" cols="25" rows="3" required></textarea></td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="bill-submit-info submit-database">
                <input type="submit" value="Lưu">
                <input type="reset" value="Tạo mới">
            </div>
        </form>
    </div>  
    <div class="search-bill-big" style="top: 45%;">
        <?php 
            $obj = new Giamgia();
            if(isset($_POST['search-giamgia'])){
                $text = $_POST['search-giamgia'];
                $list_giamgia = $obj->GiamgiaSearchName($text);
                $count = count($list_giamgia);
            }
            else{
                $list_giamgia = $obj->GiamgiaGetAll();
                $count = count($list_giamgia);
            }
        ?>
        <table>
            <tr>
                <form action="index.php?request=giamgiaView" method="post">
                    <td><label for="search-giamgia">Tên giảm giá</label></td>
                    <td><input type="text" name="search-giamgia" id="search-giamgia" value="<?php echo (isset($_POST['search-giamgia']) ? $_POST['search-giamgia'] : "");  ?>"></td>
                    <td><input class="button-search" type="submit" value="Tìm kiếm"></td>
                </form>                  
            </tr>
            <tr>
                <td><label for="count-giamgia">Số lượng giảm giá</label></td>
                <td><input type="text" readonly name="count-giamgia" id="count-giamgia" value="<?php echo $count; ?>"></td>
            </tr>
        </table>
    </div>
    <div class="table-new" style="margin-top: 50px;">
        <?php 
            if($count > 0){
        ?>
        <table class="content-table-bill-big">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên Giảm Giá</th>
                    <th>Ngày Bắt Đầu</th>
                    <th>Ngày Kết Thúc</th>
                    <th>Trạng Thái</th>
                    <th>Tỷ Lệ</th>
                    <th>Mô Tả</th>
                    <th>Quản Lý</th>
                </tr>
            </thead>
            <tbody>
            <?php 
                foreach($list_giamgia as $gg){
            ?>
                    <tr>
                        <td style="text-align: center;"><?php echo ++$countSTT; ?></td>
                        <td style="text-align: center;"><?php echo $gg->TENGIAMGIA; ?></td>
                        <td style="text-align: center;"><?php echo date('d/m/Y', strtotime($gg->NGAYBATDAU)); ?></td>
                        <td style="text-align: center;"><?php echo date('d/m/Y', strtotime($gg->NGAYKETTHUC)); ?></td>
                        <td style="text-align: center;"><?php echo ($gg->TRANGTHAI == 1 ? "Còn áp dụng" : "Không còn áp dụng"); ?></td>
                        <td style="text-align: center;"><?php echo $gg->TYLE . " %"; ?></td>
                        <td style="text-align: center;"><?php echo $gg->MOTA; ?></td>
                        <td style="text-align: center;">
                            <a href="./process/giamgia/giamgiaAct.php?reqact=giamgiaDel&idgg=<?php echo $gg->ID_GG; ?>">
                                <img class="icon-table" src="./images/delete-icon.png" alt="">
                            </a>
                            <updategg value="<?php echo $gg->ID_GG; ?>">
                                <img class="icon-table upgg" src="./images/update-icon.png" alt="">
                            </updategg>                                                                           
                        </td>
                    </tr>
            <?php
                }
            ?>
        </tbody>
        </table>
        <?php 
            }
            else{
                ?>
                    <div class="" style="overflow: hidden; height: 100%; height: 100%; display: flex; justify-content: center; align-items: center;">
                        <h2 data-text='Không có dữ liệu về giảm giá'>Không có dữ liệu về giảm giá</h2>
                    </div>
                <?php
            }
        ?>
    </div>
</div>