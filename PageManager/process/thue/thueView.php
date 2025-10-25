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
    $countSTT = 0;
?>
<div class="bill-top" style="background-color: #00b488;">
    QUẢN LÝ THUẾ
</div>
<div class="bill-body">
    <div class="bill-title-input bill-title-input-dn">
        THÔNG TIN CHI TIẾT
    </div>
    <div class="bill-container-update">
        <form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
                    action="./process/thue/thueAct.php?reqact=addnew">
            <div class="info-bill-input">
                <div class="info-bill-left" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="tenthue">Tên thuế</label></td>
                            <td><input type="text" name="tenthue" id="tenthue" required></td>
                        </tr>
                        <tr>
                            <td><label for="ngaybatdau">Ngày bắt đầu</label></td>
                            <td><input type="date" name="ngaybatdau" required id="ngaybatdau" style="width: 165px; height: 20px;"></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-mid" style="display: flex; align-items: center;">
                    <table>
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
    <div class="search-bill-big" style="top: 42%;">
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
        <table>
            <tr>
                <form action="index.php?request=thueView" method="post">
                    <td><label for="search-thue">Tên thuế</label></td>
                    <td><input type="text" name="search-thue" id="search-thue" value="<?php echo (isset($_POST['search-thue']) ? $_POST['search-thue'] : "");  ?>"></td>
                    <td><input class="button-search" type="submit" value="Tìm kiếm"></td>
                </form>                  
            </tr>
            <tr>
                <td><label for="count-thue">Số lượng thuế</label></td>
                <td><input type="text" readonly name="count-thue" id="count-thue" value="<?php echo $count; ?>"></td>
            </tr>
        </table>
    </div>
    <div class="table-new" style="margin-top: 50px; height: 320px;">
        <?php 
            if($count > 0){
        ?>
        <table class="content-table-bill-big">
            <thead>
                <tr>
                    <th>STT</th>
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
                        <td style="text-align: center;"><?php echo ++$countSTT; ?></td>
                        <td style="text-align: center;"><?php echo $t->TENTHUE; ?></td>
                        <td style="text-align: center;"><?php echo date('d/m/Y', strtotime($t->NGAYBATDAU)); ?></td>
                        <td style="text-align: center;">
                            <?php 
                                if($t->TRANGTHAI == 1){
                                    echo "Còn áp dụng";
                                }
                                else{
                                    echo "Không còn áp dụng";
                                }
                            ?>
                        </td>
                        <td style="text-align: center;"><?php echo $t->TYLE . " %"; ?></td>
                        <td style="text-align: center;"><?php echo $t->MOTA; ?></td>
                        <td style="text-align: center;">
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
            else{
                ?>
                    <div class="" style="overflow: hidden; height: 100%; height: 100%; display: flex; justify-content: center; align-items: center;">
                        <h2 data-text='Không có dữ liệu về thuế'>Không có dữ liệu về thuế</h2>
                    </div>
                <?php
            }
        ?>
    </div>
</div>