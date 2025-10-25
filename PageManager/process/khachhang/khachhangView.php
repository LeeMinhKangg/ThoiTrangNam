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
    $countSTT = 0;
?>
<div class="bill-top" style="background-color: #00b488;">
    QUẢN LÝ KHÁCH HÀNG
</div>
<div class="bill-body">
    <div class="bill-title-input bill-title-input-dn">
        THÔNG TIN CHI TIẾT
    </div>
    <div class="bill-container-update">
        <form class="form-classification" id="form-khachhang" name="form-classification" method="post" enctype="multipart/form-data" 
                    action="./process/khachhang/khachhangAct.php?reqact=addnew">
            <div class="info-bill-input">
                <div class="info-bill-left" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="tenkhachhang">Tên khách hàng</label></td>
                            <td><input type="text" name="tenkhachhang" id="tenkhachhang" required></td>
                        </tr>
                        <tr>
                            <td><label for="gioitinh">Giới tính</label></td>
                            <td>
                                <select name="gioitinh" id="gioitinh" style="width: 170px; height: 24px;">
                                    <option value="nam">Nam</option>
                                    <option value="nu">Nữ</option>
                                </select>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-mid">
                    <table>
                        <tr>
                            <td><label for="ngaysinh">Ngày sinh</label></td>
                            <td><input type="date" required name="ngaysinh" id="ngaysinh" style="width: 167px; height: 20px;"></td>
                        </tr>
                        <tr>
                            <td><label for="sodienthoai">Số điện thoại</label></td>
                            <td><input type="text" required name="sodienthoai" id="sodienthoai" style="width: 165px;"></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-right" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="diachi">Địa chỉ</label></td>
                            <td><input type="text" required name="diachi" id="diachi" style="width: 165px;"></td>
                        </tr>
                        <tr>
                            <td><label for="hinhanh">Hình ảnh</label></td>
                            <td><input type="file" name="fileimage" id="hinhanh" required></td>
                        </tr>
                    </table>
                </div>
                <div class="warning-phone">
                    <img src="./images/warning.png" alt="">
                    <div>Số điện thoại chỉ chứa chữ số.</div>
                </div>
            </div>
            <div class="bill-submit-info submit-database">
                <input type="submit" value="Lưu">
                <input type="reset" value="Tạo mới">
            </div>
        </form>
    </div>  
    <div class="search-bill-big search-khachhang" style="top: 40%;">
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
        <table>
            <tr>
                <form action="index.php?request=khachhangView" method="post">
                    <td><label for="search-khachhang">Tên khách hàng</label></td>
                    <td><input type="text" name="search-khachhang" id="search-khachhang" value="<?php echo (isset($_POST['search-khachhang']) ? $_POST['search-khachhang'] : "");  ?>"></td>
                    <td><input class="button-search" type="submit" value="Tìm kiếm"></td>
                </form>                  
            </tr>
            <tr>
                <td><label for="count-khachhang">Số lượng khách hàng</label></td>
                <td><input type="text" readonly name="count-khachhang" id="count-khachhang" value="<?php echo $count; ?>"></td>
            </tr>
        </table>
    </div>
    <div class="table-new table-khachhang" style="margin-top: 50px; height: 325px;">
        <?php 
            if($count > 0){
        ?>
        <table class="content-table-bill-big">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên Khách Hàng</th>
                    <th>Giới Tính</th>
                    <th>Ngày Sinh</th>
                    <th>SĐT</th>
                    <th>Địa Chỉ</th>
                    <th>Hình Ảnh</th>
                    <th>Loại Khách Hàng</th>
                    <th>Quản Lý</th>
                </tr>
            </thead>
            <tbody>
            <?php 
                foreach($list_khachhang as $kh){
            ?>
                    <tr>
                        <td style="text-align: center;"><?php echo ++$countSTT; ?></td>
                        <td style="text-align: center;"><?php echo $kh->TENKH; ?></td>
                        <td style="text-align: center;">
                            <?php 
                                if($kh->GIOITINH == 1){
                                    echo "Nam";
                                }
                                else{
                                    echo "Nữ";
                                }
                            ?>
                        </td>
                        <td style="text-align: center;"><?php echo date('d/m/Y', strtotime($kh->NGAYSINH)); ?></td>
                        <td style="text-align: center;"><?php echo $kh->SDT; ?></td>
                        <td style="text-align: center;"><?php echo $kh->DIACHI; ?></td>
                        <td class="image-center"><img class="img-table" src='data:image/png;base64,<?php echo ($kh->HINHANH); ?>'/></td>
                        <td style="text-align: center;">
                            <?php echo $kh->LOAIKH == 1 ? "Online" : "Offline" ?>
                        </td>
                        <td style="text-align: center;">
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
            else{
                ?>
                <div class="" style="overflow: hidden; height: 100%; height: 100%; display: flex; justify-content: center; align-items: center;">
                    <h2 data-text='Không có dữ liệu về khách hàng'>Không có dữ liệu về khách hàng</h2>
                </div>
                <?php
            }
        ?>
    </div>
</div>