<?php 
    $k = '../../database-query/nhacungungCls.php';
    $t =  './database-query/nhacungungCls.php';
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
    QUẢN LÝ NHÀ CUNG ỨNG
</div>
<div class="bill-body">
    <div class="bill-title-input bill-title-input-dn">
        THÔNG TIN CHI TIẾT
    </div>
    <div class="bill-container-update">
        <form class="form-classification" id="form-nhacungung" name="form-classification" method="post" enctype="multipart/form-data" 
                    action="./process/nhacungung/nhacungungAct.php?reqact=addnew">
            <div class="info-bill-input">
                <div class="info-bill-left" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="tennhacungung">Tên nhà cung ứng</label></td>
                            <td><input type="text" name="tennhacungung" id="tennhacungung" required></td>
                        </tr>
                        <tr>
                            <td><label for="diachi">Địa chỉ</label></td>
                            <td><input type="text" required name="diachi" id="diachi"></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-mid" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="sodienthoai">Số điện thoại</label></td>
                            <td><input type="text" required name="sodienthoai" id="sodienthoai"></td>
                        </tr>
                        <tr>
                            <td><label for="quocgia">Quốc gia</label></td>
                            <td><input type="text" required name="quocgia" id="quocgia"></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-right" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="email">Email</label></td>
                            <td><input type="email" required name="email" id="email"></td>
                        </tr>
                        <tr>
                            <td><label for="hinhanh">Hình ảnh</label></td>
                            <td><input type="file" name="fileimage" id="hinhanh" required></td>
                        </tr>
                    </table>
                </div>
                <div class="warning-staff">
                    <img src="./images/warning.png" alt="">
                    <div>Vui vòng chỉ nhập chữ số.</div>
                </div>
            </div>
            <div class="bill-submit-info submit-database">
                <input type="submit" value="Lưu">
                <input type="reset" value="Tạo mới">
            </div>
        </form>
    </div>  
    <div class="search-bill-big search-nhacungung" style="top: 40%;">
        <?php 
            $obj = new Nhacungung();
            if(isset($_POST['search-nhacungung'])){
                $text = $_POST['search-nhacungung'];
                $list_nhacungung = $obj->NhacungungSearchName($text);
                $count = count($list_nhacungung);
            }
            else{
                $list_nhacungung = $obj->NhacungungGetAll();
                $count = count($list_nhacungung);
            }
        ?>
        <table>
            <tr>
                <form action="index.php?request=nhacungungView" method="post">
                    <td><label for="search-nhacungung">Tên nhà cung ứng</label></td>
                    <td><input type="text" name="search-nhacungung" id="search-nhacungung" value="<?php echo (isset($_POST['search-nhacungung']) ? $_POST['search-nhacungung'] : "");  ?>"></td>
                    <td><input class="button-search" type="submit" value="Tìm kiếm"></td>
                </form>                  
            </tr>
            <tr>
                <td><label for="count-nhacungung">Số lượng nhà cung ứng</label></td>
                <td><input type="text" readonly name="count-nhacungung" id="count-nhacungung" value="<?php echo $count; ?>"></td>
            </tr>
        </table>
    </div>
    <div class="table-new table-nhacungung" style="margin-top: 45px; height: 330px;">
        <?php 
            if($count > 0){
        ?>
        <table class="content-table-bill-big">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên Nhà Cung Ứng</th>
                    <th>Địa Chỉ</th>
                    <th>SĐT</th>
                    <th>Quốc Gia</th>
                    <th>Email</th>
                    <th>Hình Ảnh</th>
                    <th>Quản Lý</th>
                </tr>
            </thead>
            <tbody>
            <?php 
                foreach($list_nhacungung as $ncu){
            ?>
                    <tr>
                        <td style="text-align: center;"><?php echo ++$countSTT; ?></td>
                        <td style="text-align: center;"><?php echo $ncu->TENNCU; ?></td>
                        <td style="text-align: center;"><?php echo $ncu->DIACHI; ?></td>
                        <td style="text-align: center;"><?php echo $ncu->SDT; ?></td>
                        <td style="text-align: center;"><?php echo $ncu->QUOCGIA; ?></td>
                        <td style="text-align: center;"><?php echo $ncu->EMAIL; ?></td>
                        <td class="image-center"><img class="img-table" src='data:image/png;base64,<?php echo ($ncu->HINHANH); ?>'/></td>
                        <td style="text-align: center;">
                            <a href="./process/nhacungung/nhacungungAct.php?reqact=nhacungungDel&idncu=<?php echo $ncu->ID_NCU; ?>">
                                <img class="icon-table" src="./images/delete-icon.png" alt="">
                            </a>
                            <updatencu value="<?php echo $ncu->ID_NCU; ?>">
                                <img class="icon-table upncu" src="./images/update-icon.png" alt="">
                            </updatencu>                                                                           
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
                        <h2 data-text='Không có dữ liệu về nhà cung ứng'>Không có dữ liệu về nhà cung ứng</h2>
                    </div>
                <?php
            }
        ?>
    </div>
</div>