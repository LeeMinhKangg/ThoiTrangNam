<?php 
    $k = '../../database-query/thuonghieuCls.php';
    $t =  './database-query/thuonghieuCls.php';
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
    QUẢN LÝ THƯƠNG HIỆU
</div>
<div class="bill-body">
    <div class="bill-title-input bill-title-input-dn">
        THÔNG TIN CHI TIẾT
    </div>
    <div class="bill-container-update">
        <form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
                    action="./process/thuonghieu/thuonghieuAct.php?reqact=addnew">
            <div class="info-bill-input">
                <div class="info-bill-left" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="tenthuonghieu">Tên thương hiệu</label></td>
                            <td><input type="text" name="tenthuonghieu" id="tenthuonghieu" required></td>
                        </tr>
                        <tr>
                            <td><label for="ngaythanhlap">Ngày thành lập</label></td>
                            <td><input type="date" name="ngaythanhlap" id="ngaythanhlap" style="width: 165px; height: 20px;" required></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-mid">
                    <table>
                        <tr>
                            <td><label for="quocgia">Quốc gia</label></td>
                            <td><input type="text" name="quocgia" id="quocgia" required></td>
                        </tr>
                        <tr>
                            <td><label for="hinhanh">Hình ảnh</label></td>
                            <td><input type="file" name="fileimage" id="hinhanh" required></td>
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
    <div class="search-bill-big search-thuonghieu" style="top: 42%;">
        <?php 
            $obj = new Thuonghieu();
            if(isset($_POST['search-thuonghieu'])){
                $text = $_POST['search-thuonghieu'];
                $list_thuonghieu = $obj->ThuonghieuSearchName($text);
                $count = count($list_thuonghieu);


            }
            else{
                $list_thuonghieu = $obj->ThuonghieuGetAll();
                $count = count($list_thuonghieu);
            }
        ?>
        <table>
            <tr>
                <form action="index.php?request=thuonghieuView" method="post">
                    <td><label for="search-thuonghieu">Tên thương hiệu</label></td>
                    <td><input type="text" name="search-thuonghieu" id="search-thuonghieu" value="<?php echo (isset($_POST['search-thuonghieu']) ? $_POST['search-thuonghieu'] : "");  ?>"></td>
                    <td><input class="button-search" type="submit" value="Tìm kiếm"></td>
                </form>                  
            </tr>
            <tr>
                <td><label for="count-thuonghieu">Số lượng thương hiệu</label></td>
                <td><input type="text" readonly name="count-thuonghieu" id="count-thuonghieu" value="<?php echo $count; ?>"></td>
            </tr>
        </table>
    </div>
    <div class="table-new table-thuonghieu" style="margin-top: 50px; height: 325px;">
        <?php 
            if($count > 0){
        ?>
        <table class="content-table-bill-big">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên Thương Hiệu</th>
                    <th>Ngày Thành Lập</th>
                    <th>Quốc Gia</th>
                    <th>Mô Tả</th>
                    <th>Hình Ảnh</th>
                    <th>Quản Lý</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    foreach($list_thuonghieu as $th){
                ?>
                        <tr>
                            <td style="text-align: center;"><?php echo ++$countSTT; ?></td>
                            <td style="text-align: center;"><?php echo $th->TENTH; ?></td>
                            <td style="text-align: center;"><?php echo date('d/m/Y', strtotime($th->NGAYTHANHLAP)); ?></td>
                            <td style="text-align: center;"><?php echo $th->QUOCGIA; ?></td>
                            <td><?php echo $th->MOTA; ?></td>
                            <td class="image-center"><img class="img-table" src='data:image/png;base64,<?php echo ($th->HINHANH); ?>'/></td>
                            <td style="text-align: center;">
                                <a href="./process/thuonghieu/thuonghieuAct.php?reqact=thuonghieuDel&idth=<?php echo $th->ID_TH; ?>">
                                    <img class="icon-table" src="./images/delete-icon.png" alt="">
                                </a>
                                <updateth value="<?php echo $th->ID_TH; ?>">
                                    <img class="icon-table upth" src="./images/update-icon.png" alt="">
                                </updateth>                                                                           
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
                        <h2 data-text='Không có dữ liệu về thương hiệu'>Không có dữ liệu về thương hiệu</h2>
                    </div>
                <?php
            }
        ?>
    </div>
</div>