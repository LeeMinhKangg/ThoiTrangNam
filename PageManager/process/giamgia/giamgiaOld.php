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
?>
<div class="database-top">
    QUẢN LÝ GIẢM GIÁ
</div>
<div class="database-body">
    <div class="body-left">
        <div class="title-data">
            THÔNG TIN CHI TIẾT
        </div>
        <div class="input-data">
            <form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
                action="./process/giamgia/giamgiaAct.php?reqact=addnew">
                <div class="table-input">
                    <table>
                        <tr>
                            <td><label for="tengiamgia">Tên giảm giá</label></td>
                            <td><input type="text" required name="tengiamgia" id="tengiamgia"></td>
                        </tr>
                        <tr>
                            <td><label for="ngaybatdau">Ngày bắt đầu</label></td>
                            <td><input type="date" required name="ngaybatdau" id="ngaybatdau" style="width: 165px;"></td>
                        </tr>
                        <tr>
                            <td><label for="ngayketthuc">Ngày kết thúc</label></td>
                            <td><input type="date" required name="ngayketthuc" id="ngayketthuc" style="width: 165px;"></td>
                        </tr>
                        <tr>
                            <td><label for="trangthai">Trạng thái</label></td>
                            <td>
                                <select name="trangthai" id="trangthai" style="width: 169px; height: 23px;">
                                    <option value="conapdung">Còn áp dụng</option>
                                    <option value="khongconapdung">Không còn áp dụng</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="tyle">Tỷ lệ</label></td>
                            <td><input type="text" required name="tyle" id="tyle"></td>
                        </tr>
                        <tr>
                            <td><label for="mota">Mô tả</label></td>
                            <td><textarea id="mota" required name="mota" id="" cols="20" rows="8"></textarea></td>
                        </tr>
                    </table>
                </div>             
                <div class="submit-database">
                    <input type="submit" value="Lưu">
                    <input type="reset" value="Tạo mới">
                </div>             
            </form>
        </div>
    </div>
    <div class="body-right">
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
        <div class="search-right">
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
                    <td><input type="text" name="count-giamgia" id="count-giamgia" value="<?php echo $count; ?>" readonly></td>
                </tr>
            </table>
        </div>
        <?php 
            if($count > 0){
        ?>
        <div class="table-database">
                    <table class="content-table">
                        <thead>
                            <tr>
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
                                        <td><?php echo $gg->TENGIAMGIA; ?></td>
                                        <td><?php echo $gg->NGAYBATDAU; ?></td>
                                        <td><?php echo $gg->NGAYKETTHUC; ?></td>
                                        <td><?php echo ($gg->TRANGTHAI == 1 ? "Còn áp dụng" : "Không còn áp dụng"); ?></td>
                                        <td><?php echo $gg->TYLE . " %"; ?></td>
                                        <td><?php echo $gg->MOTA; ?></td>
                                        <td>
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
            ?>
        </div>
    </div>
</div>