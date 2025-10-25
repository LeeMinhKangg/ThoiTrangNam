<?php 
    $k = '../../database-query/chucvuCls.php';
    $t =  './database-query/chucvuCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require $f;
?>
<div class="database-top">
    QUẢN LÝ CHỨC VỤ
</div>
<div class="database-body">
    <div class="body-left">
        <div class="title-data">
            THÔNG TIN CHI TIẾT
        </div>
        <div class="input-data">
            <form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
                action="./process/chucvu/chucvuAct.php?reqact=addnew">
                <div class="table-input">
                    <table>
                        <tr>
                            <td><label for="tenchucvu">Tên chức vụ:</label></td>
                            <td><input type="text" required name="tenchucvu" id="tenchucvu"></td>
                        </tr>
                        <tr>
                            <td><label for="mota">Mô tả:</label></td>
                            <td><textarea id="mota" required name="mota" id="" cols="20" rows="8"></textarea></td>
                        </tr>
                        <tr>
                            <td><label for="trangthai">Trang thái:</label></td>
                            <td>
                                <select name="trangthai" style="width: 169px;" id="trangthai">
                                    <option value="conapdung">Còn áp dụng</option>
                                    <option value="khongconapdung">Không còn áp dụng</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="luongcoban">Lương Cơ Bản:</label></td>
                            <td><input type="text" required name="luongcoban" id="luongcoban"></td>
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
            $obj = new Chucvu();
            if(isset($_POST['search-chucvu'])){
                $text = $_POST['search-chucvu'];
                $list_chucvu = $obj->ChucvuSearchName($text);
                $count = count($list_chucvu);


            }
            else{
                $list_chucvu = $obj->ChucvuGetAll();
                $count = count($list_chucvu);
            }
        ?>
        <div class="search-right">
            <table>
                <tr>
                    <form action="index.php?request=chucvuView" method="post">
                        <td><label for="search-chucvu">Tên chức vụ:</label></td>
                        <td><input type="text" name="search-chucvu" id="search-chucvu" value="<?php echo (isset($_POST['search-chucvu']) ? $_POST['search-chucvu'] : "");  ?>"></td>
                        <td><input class="button-search" type="submit" value="Tìm kiếm"></td>
                    </form>                  
                </tr>
                <tr>
                    <td><label for="count-chucvu">Số lượng chức vụ:</label></td>
                    <td><input type="text" name="count-chucvu" id="count-chucvu" value="<?php echo $count; ?>"></td>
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
                                <th>Tên Chức Vụ</th>
                                <th>Mô Tả</th>
                                <th>Trạng Thái</th>
                                <th>Lương Cơ Bản</th>
                                <th>Quản Lý</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                foreach($list_chucvu as $cv){
                            ?>
                                    <tr>
                                        <td><?php echo $cv->TENCV; ?></td>
                                        <td><?php echo $cv->MOTA; ?></td>
                                        <td><?php echo ($cv->TRANGTHAI == 1 ? "Còn áp dụng" : "Không còn áp dụng"); ?></td>
                                        <td><?php echo number_format($cv->LUONGCOBAN, 0, ',', '.') . " ₫"; ?></td>
                                        <td>
                                            <a href="./process/chucvu/chucvuAct.php?reqact=chucvuDel&idcv=<?php echo $cv->ID_CV; ?>">
                                                <img class="icon-table" src="./images/delete-icon.png" alt="">
                                            </a>
                                            <updatecv value="<?php echo $cv->ID_CV; ?>">
                                                <img class="icon-table upcv" src="./images/update-icon.png" alt="">
                                            </updatecv>                                                                           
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