<?php 
    $k = '../../database-query/phanloaiCls.php';
    $t =  './database-query/phanloaiCls.php';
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
    QUẢN LÝ PHÂN LOẠI
</div>
<div class="bill-body">
    <div class="bill-title-input bill-title-input-dn">
        THÔNG TIN CHI TIẾT
    </div>
    <div class="bill-container-update">
        <form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
                    action="./process/phanloai/phanloaiAct.php?reqact=addnew">
            <div class="info-bill-input">
                <div class="info-bill-left" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="tenphanloai">Tên phân loại</label></td>
                            <td><input type="text" name="tenphanloai" id="tenphanloai" required></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-mid" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="mota">Mô tả</label></td>
                            <td><textarea id="mota" name="mota" id="" cols="25" rows="3" required></textarea></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-right" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="hinhanh">Hình ảnh</label></td>
                            <td><input type="file" name="fileimage" id="hinhanh" required></td>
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
            $obj = new Phanloai();
            if(isset($_POST['search-phanloai'])){
                $text = $_POST['search-phanloai'];
                $list_phanloai = $obj->PhanloaiSearchName($text);
                $count = count($list_phanloai);
            }
            else{
                $list_phanloai = $obj->PhanloaiGetAll();
                $count = count($list_phanloai);
            }
        ?>
        <table>
            <tr>
                <form action="index.php?request=phanloaiView" method="post">
                    <td><label for="search-phanloai">Tên phân loại</label></td>
                    <td><input type="text" name="search-phanloai" id="search-phanloai" value="<?php echo (isset($_POST['search-phanloai']) ? $_POST['search-phanloai'] : "");  ?>"></td>
                    <td><input class="button-search" type="submit" value="Tìm kiếm"></td>
                </form>                  
            </tr>
            <tr>
                <td><label for="count-phanloai">Số lượng phân loại</label></td>
                <td><input type="text" readonly name="count-phanloai" id="count-phanloai" value="<?php echo $count; ?>"></td>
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
                    <th>Tên Phân Loại</th>
                    <th>Mô Tả</th>
                    <th>Hình Ảnh</th>
                    <th>Quản Lý</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    foreach($list_phanloai as $pl){
                ?>
                        <tr>
                            <td style="text-align: center;"><?php echo ++$countSTT; ?></td>
                            <td style="text-align: center;"><?php echo $pl->TENPL; ?></td>
                            <td><?php echo $pl->MOTA; ?></td>
                            <td class="image-center"><img class="img-table" src='data:image/png;base64,<?php echo ($pl->HINHANH); ?>'/></td>
                            <td style="text-align: center;">
                                <a href="./process/phanloai/phanloaiAct.php?reqact=phanloaiDel&idpl=<?php echo $pl->ID_PL; ?>">
                                    <img class="icon-table" src="./images/delete-icon.png" alt="">
                                </a>
                                <updatepl value="<?php echo $pl->ID_PL; ?>">
                                    <img class="icon-table uppl" src="./images/update-icon.png" alt="">
                                </updatepl>                                                                           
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
                    <h2 data-text='Không có dữ liệu về phân loại'>Không có dữ liệu về phân loại</h2>
                </div>
            <?php
            }
        ?>
    </div>
</div>