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
?>
<div class="database-top">
    QUẢN LÝ NHÀ CUNG ỨNG
</div>
<div class="database-body">
    <div class="body-left">
        <div class="title-data">
            THÔNG TIN CHI TIẾT
        </div>
        <div class="input-data">
            <form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
                action="./process/nhacungung/nhacungungAct.php?reqact=addnew">
                <div class="table-input">
                    <table>
                        <tr>
                            <td><label for="tennhacungung">Tên nhà cung ứng:</label></td>
                            <td><input type="text" name="tennhacungung" id="tennhacungung" required></td>
                        </tr>
                        <tr>
                            <td><label for="diachi">Địa chỉ:</label></td>
                            <td><input type="text" required name="diachi" id="diachi"></td>
                        </tr>
                        <tr>
                            <td><label for="sodienthoai">Số điện thoại:</label></td>
                            <td><input type="text" required name="sodienthoai" id="sodienthoai"></td>
                        </tr>
                        <tr>
                            <td><label for="quocgia">Quốc gia:</label></td>
                            <td><input type="text" required name="quocgia" id="quocgia"></td>
                        </tr>
                        <tr>
                            <td><label for="email">Email:</label></td>
                            <td><input type="email" required name="email" id="email"></td>
                        </tr>
                        <tr>
                            <td><label for="hinhanh">Hình ảnh:</label></td>
                            <td><input type="file" name="fileimage" id="hinhanh" required></td>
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
        <div class="search-right">
            <table>
                <tr>
                    <form action="index.php?request=nhacungungView" method="post">
                        <td><label for="search-nhacungung">Tên nhà cung ứng:</label></td>
                        <td><input type="text" name="search-nhacungung" id="search-nhacungung" value="<?php echo (isset($_POST['search-nhacungung']) ? $_POST['search-nhacungung'] : "");  ?>"></td>
                        <td><input class="button-search" type="submit" value="Tìm kiếm"></td>
                    </form>                  
                </tr>
                <tr>
                    <td><label for="count-nhacungung">Số lượng nhà cung ứng:</label></td>
                    <td><input type="text" name="count-nhacungung" id="count-nhacungung" value="<?php echo $count; ?>"></td>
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
                                        <td><?php echo $ncu->TENNCU; ?></td>
                                        <td><?php echo $ncu->DIACHI; ?></td>
                                        <td><?php echo $ncu->SDT; ?></td>
                                        <td><?php echo $ncu->QUOCGIA; ?></td>
                                        <td><?php echo $ncu->EMAIL; ?></td>
                                        <td class="image-center"><img class="img-table" src='data:image/png;base64,<?php echo ($ncu->HINHANH); ?>'/></td>
                                        <td>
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
            ?>
        </div>
    </div>
</div>