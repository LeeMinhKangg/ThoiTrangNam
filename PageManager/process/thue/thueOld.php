<?php 
    $k = '../../database-query/thueCls.php';
    $t =  './database-query/thueCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require $f;
?>
<div class="database-top">
    QUẢN LÝ THUẾ
</div>
<div class="database-body">
    <div class="body-left">
        <div class="title-data">
            THÔNG TIN CHI TIẾT
        </div>
        <div class="input-data">
            <form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
                action="./process/thue/thueAct.php?reqact=addnew">
                <div class="table-input">
                    <table>
                        <tr>
                            <td><label for="tenthue">Tên thuế:</label></td>
                            <td><input type="text" name="tenthue" id="tenthue" required></td>
                        </tr>
                        <tr>
                            <td><label for="ngaybatdau">Ngày bắt đầu:</label></td>
                            <td><input type="date" name="ngaybatdau" required id="ngaybatdau" style="width: 165px;"></td>
                        </tr>
                        <tr>
                            <td><label for="trangthai">Trạng thái:</label></td>
                            <td>
                                <select name="trangthai" id="trangthai" style="width: 169px;">
                                    <option value="conapdung">Còn áp dụng</option>
                                    <option value="khongconapdung">Không còn áp dụng</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="tyle">Tỷ lệ:</label></td>
                            <td><input type="text" required name="tyle" id="tyle"></td>
                        </tr>
                        <tr>
                            <td><label for="mota">Mô tả:</label></td>
                            <td><textarea name="mota" required id="mota" cols="20" rows="10"></textarea></td>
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
            $obj = new Thue();
            if(isset($_POST['search-thue'])){
                $text = $_POST['search-thue'];
                $list_thue = $obj->ThueSearchName($text);
                $count = count($list_thue);


            }
            else{
                $list_thue = $obj->ThueGetAll();
                $count = count($list_thue);
            }
        ?>
        <div class="search-right">
            <table>
                <tr>
                    <form action="index.php?request=thueView" method="post">
                        <td><label for="search-thue">Tên thuế:</label></td>
                        <td><input type="text" name="search-thue" id="search-thue" value="<?php echo (isset($_POST['search-thue']) ? $_POST['search-thue'] : "");  ?>"></td>
                        <td><input class="button-search" type="submit" value="Tìm kiếm"></td>
                    </form>                  
                </tr>
                <tr>
                    <td><label for="count-thue">Số lượng thuế:</label></td>
                    <td><input type="text" name="count-thue" id="count-thue" value="<?php echo $count; ?>"></td>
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
                                <th>Tên Thuế</th>
                                <th>Ngày Bắt Đầu</th>
                                <th>Trạng Thái</th>
                                <th>Tỷ Lệ</th>
                                <th>Mô Tả</th>
                                <th>Quản Lý</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                foreach($list_thue as $t){
                            ?>
                                    <tr>
                                        <td><?php echo $t->TENTHUE; ?></td>
                                        <td><?php echo $t->NGAYBATDAU; ?></td>
                                        <td>
                                            <?php 
                                                if($t->TRANGTHAI == 1){
                                                    echo "Còn áp dụng";
                                                }
                                                else{
                                                    echo "Không còn áp dụng";
                                                }
                                            ?>
                                        </td>
                                        <td><?php echo $t->TYLE . " %"; ?></td>
                                        <td><?php echo $t->MOTA; ?></td>
                                        <td>
                                            <a href="./process/thue/thueAct.php?reqact=thueDel&idthue=<?php echo $t->ID_THUE; ?>">
                                                <img class="icon-table" src="./images/delete-icon.png" alt="">
                                            </a>
                                            <updatethue value="<?php echo $t->ID_THUE; ?>">
                                                <img class="icon-table upthue" src="./images/update-icon.png" alt="">
                                            </updatethue>                                                                           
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