<?php 
    $k = '../../database-query/phanquyenCls.php';
    $t =  './database-query/phanquyenCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    // require $f;
    $countSTT = 0;
?>
<div class="bill-top" style="background-color: lightseagreen;">
    QUẢN LÝ PHÂN QUYỀN
</div>
<div class="bill-body">
    <div class="bill-title-input bill-title-input-dn">
        THÔNG TIN CHI TIẾT
    </div>
    <div class="bill-container-update">
        <form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
                    action="./process/phanquyen/phanquyenAct.php?reqact=addnew">
            <div class="info-bill-input">
                <div class="info-bill-left" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="maquyenql">Mã quyền</label></td>
                            <td><input type="text" required name="maquyenql" id="maquyenql"></td>
                        </tr>
                        <tr>
                            <td><label for="tenquyen">Tên quyền</label></td>
                            <td><input type="text" required name="tenquyen" id="tenquyen"></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-mid" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="ngayapdung">Ngày áp dụng</label></td>
                            <td><input type="date" required name="ngayapdung" id="ngayapdung" style="width: 165px; height: 20px;"></td>
                        </tr>
                        <tr>
                            <td><label for="trangthai">Trạng thái</label></td>
                            <td>
                                <select name="trangthai" style="width: 169px; height: 24px;" id="trangthai">
                                    <option value="conapdung">Còn áp dụng</option>
                                    <option value="khongconapdung">Không còn áp dụng</option>
                                </select>
                            </td>
                        </tr> 
                    </table>
                </div>
                <div class="info-bill-right" style="display: flex; align-items: center;">
                    <table>
                        <tr >
                            <td rowspan="2"><label for="mota">Mô tả</label></td>
                            <td rowspan="2"><textarea name="mota" required id="mota" cols="30" rows="3"></textarea></td>
                        </tr>
                        <tr >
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
    <div class="search-bill-big" id="div-search-phanquyen" style="top: 42%;">
        <?php 
            $obj = new Phanquyen();
            if(isset($_POST['search-phanquyen'])){
                $text = $_POST['search-phanquyen'];
                $list_phanquyen = $obj->PhanquyenSearchName($text);
                $count = count($list_phanquyen);
            }
            else{
                $list_phanquyen = $obj->PhanquyenGetAll();
                $count = count($list_phanquyen);
            }
        ?>
        <table>
            <tr>
                <form action="index.php?request=phanquyenView" method="post">
                    <td><label for="search-phanquyen">Tên phân quyền</label></td>
                    <td><input type="text" name="search-phanquyen" id="search-phanquyen" value="<?php echo (isset($_POST['search-phanquyen']) ? $_POST['search-phanquyen'] : "");  ?>"></td>
                    <td><input class="button-search" type="submit" value="Tìm kiếm"></td>
                </form>                  
            </tr>
            <tr>
                <td><label for="count-phanquyen">Số lượng phân quyền</label></td>
                <td><input type="text" readonly name="count-phanquyen" id="count-phanquyen" value="<?php echo $count; ?>"></td>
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
                    <th>Mã Quyền QL</th>
                    <th>Tên Quyền</th>
                    <th>Ngày Áp Dụng</th>
                    <th>Trạng Thái</th>
                    <th>Mô Tả</th>
                    <th>Quản Lý</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    foreach($list_phanquyen as $pq){
                ?>
                        <tr>
                            <td style="text-align: center;"><?php echo ++$countSTT; ?></td>
                            <td style="text-align: center;"><?php echo $pq->MAQUYENQL; ?></td>
                            <td style="text-align: center;"><?php echo $pq->TENQUYEN; ?></td>
                            <td style="text-align: center;"><?php echo date('d/m/Y', strtotime($pq->NGAYAPDUNG)); ?></td>
                            <td style="text-align: center;"><?php echo $pq->TRANGTHAI == true ? "Còn áp dụng" : "Không còn áp dụng"; ?></td>
                            <td style="text-align: center;"><?php echo $pq->MOTA; ?></td>
                            <td style="text-align: center;">
                                <a href="./process/phanquyen/phanquyenAct.php?reqact=phanquyenDel&idpq=<?php echo $pq->ID_PQ; ?>">
                                    <img class="icon-table" src="./images/delete-icon.png" alt="">
                                </a>
                                <updatepq value="<?php echo $pq->ID_PQ; ?>">
                                    <img class="icon-table uppq" src="./images/update-icon.png" alt="">
                                </updatepq>                                                                      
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
                        <h2 data-text='Không có dữ liệu về phân quyền'>Không có dữ liệu về phân quyền</h2>
                    </div>
                <?php
            }
        ?>
    </div>
</div>