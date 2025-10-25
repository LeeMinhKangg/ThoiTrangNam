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
    $countSTT = 0;
?>
<div class="bill-top" style="background-color: #00b488;">
    QUẢN LÝ CHỨC VỤ
</div>
<div class="bill-body">
    <div class="bill-title-input bill-title-input-dn">
        THÔNG TIN CHI TIẾT
    </div>
    <div class="bill-container-update">
        <form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
                    action="./process/chucvu/chucvuAct.php?reqact=addnew">
            <div class="info-bill-input">
                <div class="info-bill-left" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="tenchucvu">Tên chức vụ</label></td>
                            <td><input type="text" required name="tenchucvu" id="tenchucvu"></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-mid" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="trangthai">Trạng thái</label></td>
                            <td>
                                <select name="trangthai" style="width: 169px; height: 24px;" id="trangthai">
                                    <option value="conapdung">Còn áp dụng</option>
                                    <option value="khongconapdung">Không còn áp dụng</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="luongcoban">Lương Cơ Bản</label></td>
                            <td><input type="number" required name="luongcoban" id="luongcoban"></td>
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
        <table>
            <tr>
                <form action="index.php?request=chucvuView" method="post">
                    <td><label for="search-chucvu">Tên chức vụ</label></td>
                    <td><input type="text" name="search-chucvu" id="search-chucvu" value="<?php echo (isset($_POST['search-chucvu']) ? $_POST['search-chucvu'] : "");  ?>"></td>
                    <td><input class="button-search" type="submit" value="Tìm kiếm"></td>
                </form>                  
            </tr>
            <tr>
                <td><label for="count-chucvu">Số lượng chức vụ</label></td>
                <td><input type="text" readonly name="count-chucvu" id="count-chucvu" value="<?php echo $count; ?>"></td>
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
                        <td style="text-align: center;"><?php echo ++$countSTT; ?></td>
                        <td style="text-align: center;"><?php echo $cv->TENCV; ?></td>
                        <td><?php echo $cv->MOTA; ?></td>
                        <td style="text-align: center;"><?php echo ($cv->TRANGTHAI == 1 ? "Còn áp dụng" : "Không còn áp dụng"); ?></td>
                        <td style="text-align: center;"><?php echo number_format($cv->LUONGCOBAN, 0, ',', '.') . " ₫"; ?></td>
                        <td style="text-align: center;">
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
            else{
                ?>
                    <div class="" style="overflow: hidden; height: 100%; height: 100%; display: flex; justify-content: center; align-items: center;">
                        <h2 data-text='Không có dữ liệu về chức vụ'>Không có dữ liệu về chức vụ</h2>
                    </div>
                <?php
            }
        ?>
    </div>
</div>