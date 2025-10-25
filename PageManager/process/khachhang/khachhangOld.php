<?php 
    $k = '../../database-query/khachhangCls.php';
    $t =  './database-query/khachhangCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require $f;
?>
<div class="database-top">
    QUẢN LÝ KHÁCH HÀNG
</div>
<div class="database-body">
    <div class="body-left">
        <div class="title-data">
            THÔNG TIN CHI TIẾT
        </div>
        <div class="input-data">
            <form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
                action="./process/khachhang/khachhangAct.php?reqact=addnew">
                <div class="table-input">
                    <table>
                        <tr>
                            <td><label for="tenkhachhang">Tên khách hàng:</label></td>
                            <td><input type="text" name="tenkhachhang" id="tenkhachhang" required></td>
                        </tr>
                        <tr>
                            <td><label for="gioitinh">Giới tính:</label></td>
                            <td>
                                <select name="gioitinh" id="gioitinh" style="width: 170px;">
                                    <option value="nam">Nam</option>
                                    <option value="nu">Nữ</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="ngaysinh">Ngày sinh:</label></td>
                            <td><input type="date" required name="ngaysinh" id="ngaysinh" style="width: 165px;"></td>
                        </tr>
                        <tr>
                            <td><label for="sodienthoai">Số điện thoại:</label></td>
                            <td><input type="text" required name="sodienthoai" id="sodienthoai" style="width: 165px;"></td>
                        </tr>
                        <tr>
                            <td><label for="diachi">Địa chỉ:</label></td>
                            <td><input type="text" required name="diachi" id="diachi" style="width: 165px;"></td>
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
            $obj = new Khachhang();
            if(isset($_POST['search-khachhang'])){
                $text = $_POST['search-khachhang'];
                $list_khachhang = $obj->KhachhangSearchName($text);
                $count = count($list_khachhang);


            }
            else{
                $list_khachhang = $obj->KhachhangGetAll();
                $count = count($list_khachhang);
            }
        ?>
        <div class="search-right">
            <table>
                <tr>
                    <form action="index.php?request=khachhangView" method="post">
                        <td><label for="search-khachhang">Tên khách hàng:</label></td>
                        <td><input type="text" name="search-khachhang" id="search-khachhang" value="<?php echo (isset($_POST['search-khachhang']) ? $_POST['search-khachhang'] : "");  ?>"></td>
                        <td><input class="button-search" type="submit" value="Tìm kiếm"></td>
                    </form>                  
                </tr>
                <tr>
                    <td><label for="count-khachhang">Số lượng khách hàng:</label></td>
                    <td><input type="text" name="count-khachhang" id="count-khachhang" value="<?php echo $count; ?>"></td>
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
                                <th>Tên Khách Hàng</th>
                                <th>Giới Tính</th>
                                <th>Ngày Sinh</th>
                                <th>SĐT</th>
                                <th>Địa Chỉ</th>
                                <th>Hình Ảnh</th>
                                <th>Quản Lý</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                foreach($list_khachhang as $kh){
                            ?>
                                    <tr>
                                        <td><?php echo $kh->TENKH; ?></td>
                                        <td>
                                            <?php 
                                                if($kh->GIOITINH == 1){
                                                    echo "Nam";
                                                }
                                                else{
                                                    echo "Nữ";
                                                }
                                            ?>
                                        </td>
                                        <td><?php echo $kh->NGAYSINH; ?></td>
                                        <td><?php echo $kh->SDT; ?></td>
                                        <td><?php echo $kh->DIACHI; ?></td>
                                        <td class="image-center"><img class="img-table" src='data:image/png;base64,<?php echo ($kh->HINHANH); ?>'/></td>
                                        <td>
                                            <a href="./process/khachhang/khachhangAct.php?reqact=khachhangDel&idkh=<?php echo $kh->ID_KH; ?>">
                                                <img class="icon-table" src="./images/delete-icon.png" alt="">
                                            </a>
                                            <updatekh value="<?php echo $kh->ID_KH; ?>">
                                                <img class="icon-table upkh" src="./images/update-icon.png" alt="">
                                            </updatekh>                                                                           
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