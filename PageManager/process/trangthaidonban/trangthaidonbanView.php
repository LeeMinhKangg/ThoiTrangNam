<?php 
    $k = '../../database-query/trangthaidonbanCls.php';
    $t =  './database-query/trangthaidonbanCls.php';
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
    TRẠNG THÁI ĐƠN BÁN
</div>
<div class="bill-body">
    <div class="bill-title-input bill-title-input-dn">
        THÔNG TIN CHI TIẾT
    </div>
    <div class="bill-container-update">
        <form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
                    action="./process/trangthaidonban/trangthaidonbanAct.php?reqact=addnew">
            <div class="info-bill-input">
                <div class="info-bill-left" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="matrangthai">Mã trạng thái</label></td>
                            <td><input type="text" name="matrangthai" id="matrangthai" required></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-mid" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="tentrangthai">Tên trạng thái</label></td>
                            <td><input type="text" name="tentrangthai" id="tentrangthai" style="width: 165px; height: 20px;" required></td>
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
            $obj = new TrangthaiDB();
            if(isset($_POST['search-trangthaidonban'])){
                $text = $_POST['search-trangthaidonban'];
                $list_trangthaidonban = $obj->trangthaiDBSearchName($text);
                $count = count($list_trangthaidonban);
            }
            else{
                $list_trangthaidonban = $obj->trangthaiDBGetAll();
                $count = count($list_trangthaidonban);
            }
        ?>
        <table>
            <tr>
                <form action="index.php?request=trangthaidonbanView" method="post">
                    <td><label for="search-trangthaidonban">Tên trạng thái</label></td>
                    <td><input type="text" name="search-trangthaidonban" id="search-trangthaidonban" value="<?php echo (isset($_POST['search-trangthaidonban']) ? $_POST['search-trangthaidonban'] : "");  ?>"></td>
                    <td><input class="button-search" type="submit" value="Tìm kiếm"></td>
                </form>                  
            </tr>
            <tr>
                <td><label for="count-trangthaidonban">Số lượng trạng thái</label></td>
                <td><input type="text" readonly name="count-trangthaidonban" id="count-trangthaidonban" value="<?php echo $count; ?>"></td>
            </tr>
        </table>
    </div>
    <div class="table-new table-trangthaidonban" style="margin-top: 50px; height: 325px;">
        <?php 
            if($count > 0){
        ?>
        <table class="content-table-bill-big">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã Trạng Thái</th>
                    <th>Tên Trạng Thái</th>
                    <th>Mô Tả</th>
                    <th>Quản Lý</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    foreach($list_trangthaidonban as $th){
                ?>
                        <tr>
                            <td style="text-align: center;"><?php echo ++$countSTT; ?></td>
                            <td style="text-align: center;"><?php echo $th->MATRANGTHAI; ?></td>
                            <td style="text-align: center;"><?php echo $th->TENTRANGTHAI; ?></td>
                            <td style="text-align: center;"><?php echo $th->MOTA; ?></td>
                            <td style="text-align: center;">
                                <a href="./process/trangthaidonban/trangthaidonbanAct.php?reqact=trangthaidonbanDel&idttdb=<?php echo $th->ID_TTDB; ?>">
                                    <img class="icon-table" src="./images/delete-icon.png" alt="">
                                </a>
                                <updatettdb value="<?php echo $th->ID_TTDB; ?>">
                                    <img class="icon-table upth" src="./images/update-icon.png" alt="">
                                </updatettdb>                                                                           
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
                        <h2 data-text='Không có dữ liệu về trạng thái đơn bán'>Không có dữ liệu về trạng thái đơn bán</h2>
                    </div>
                <?php
            }
        ?>
    </div>
</div>