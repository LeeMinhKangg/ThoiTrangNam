<?php 
    $k = '../../database-query/hanghoaCls.php';
    $t =  './database-query/hanghoaCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require $f;
    require './database-query/phanloaiCls.php';
    require './database-query/thuonghieuCls.php';
    require './database-query/dongiabanCls.php';
    $phanloai = new Phanloai();
    $thuonghieu = new Thuonghieu();
    $dongiaban = new Dongiaban();
    $obj_phanloai = $phanloai->PhanloaiGetAll();
    $obj_thuonghieu = $thuonghieu->ThuonghieuGetAll();
?>
<div class="database-top">
    QUẢN LÝ HÀNG HÓA
</div>
<div class="database-body">
    <div class="body-left">
        <div class="title-data">
            THÔNG TIN CHI TIẾT
        </div>
        <div class="input-data">
            <form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
                action="./process/hanghoa/hanghoaAct.php?reqact=addnew">
                <div class="table-input">
                    <table>
                        <tr>
                            <td><label for="phanloai">Chọn phân loại:</label></td>
                            <td>
                                <select name="selectPL" class="mySelect" id="phanloai" style="width: 169px;">
                                    <?php 
                                        foreach($obj_phanloai as $pl){
                                    ?>
                                            <option value="<?php echo $pl->ID_PL; ?>"><?php echo $pl->TENPL; ?></option>
                                    <?php
                                        }
                                    ?>                                 
                                </select>
                            </td>                              
                        </tr>
                        <tr>
                            <td><label for="thuonghieu">Chọn thương hiệu:</label></td>
                            <td>
                                <select name="selectTH" class="mySelect" id="thuonghieu" style="width: 169px;">
                                    <?php 
                                        foreach($obj_thuonghieu as $th){
                                    ?>
                                            <option value="<?php echo $th->ID_TH; ?>"><?php echo $th->TENTH; ?></option>
                                    <?php
                                        }
                                    ?>   
                                </select>
                            </td> 
                        </tr>
                        <tr>
                            <td><label for="tenhanghoa">Tên hàng hóa:</label></td>
                            <td><input required type="text" name="tenhanghoa" id="tenhanghoa"></td>
                        </tr>
                        <tr>
                            <td><label for="donvitinh">Đơn vị tính:</label></td>
                            <td><input required type="text" name="donvitinh" id="donvitinh"></td>
                        </tr>
                        <tr>
                            <td><label for="soluong">Số Lượng</label></td>
                            <td><input required type="number" name="soluong" id="soluong"></td>
                        </tr>
                        <tr>
                            <td><label for="gianhap">Giá Nhập</label></td>
                            <td><input required type="text" name="gianhap" id="gianhap"></td>
                        </tr>
                        <tr>
                            <td><label for="giatien">Giá Bán</label></td>
                            <td><input required type="text" name="giatien" id="giatien"></td>
                        </tr>
                        <tr>
                            <td><label for="tungay">Từ Ngày</label></td>
                            <td><input required type="date" name="tungay" id="tungay" style="width:165px;"></td>
                        </tr>
                        <tr>
                            <td><label for="trangthai">Trạng Thái</label></td>
                            <td>
                                <select name="trangthai" id="trangthai" style="width:168px;">
                                    <option value="conapdung">Còn áp dụng</option>
                                    <option value="khongconapdung">Không còn áp dụng</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="hinhanh">Hình ảnh:</label></td>
                            <td><input required type="file" name="fileimage" id="hinhanh"></td>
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
            $obj = new Sanpham();
            $list_sanpham = $obj->SanphamGetAll();
            $count = count($list_sanpham);
        ?>
        <div class="search-right">
            <table>
                <tr>
                    <td><label for="search-hanghoa">Tên hàng hóa:</label></td>
                    <td><input type="text" name="search-hanghoa" id="search-hanghoa"></td>
                    <td><input class="button-search" type="submit" value="Tìm kiếm"></td>
                </tr>
                <tr>
                    <td><label for="count-hanghoa">Số lượng hàng hóa:</label></td>
                    <td><input type="text" name="count-hanghoa" id="count-hanghoa" value="<?php echo $count; ?>"></td>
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
                                <th>Tên Hàng Hóa</th>
                                <th>Đơn Vị Tính</th>
                                <th>Số Lượng</th>
                                <th>Phân Loại</th>
                                <th>Thương Hiệu</th>
                                <th>Hình Ảnh</th>
                                <th>Giá Nhập</th>
                                <th>Giá Bán</th>
                                <th>Từ Ngày</th>
                                <th>Trạng Thái</th>
                                <th>Quản Lý</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                foreach($list_sanpham as $sp){
                                    $dgb = $dongiaban->DongiabanGetbyIdHangHoa($sp->ID_SP);
                            ?>
                                    <tr>
                                        <td><?php echo $sp->TENSP; ?></td>
                                        <td><?php echo $sp->DONVITINH; ?></td>
                                        <td><?php echo $sp->SOLUONG; ?></td>
                                        <td>
                                            <?php 
                                                $pl = $phanloai->PhanloaiGetbyId($sp->ID_PL);
                                                echo $pl->TENPL;
                                            ?>
                                        </td>
                                        <td>
                                            <?php 
                                                $th = $thuonghieu->ThuonghieuGetbyId($sp->ID_TH);
                                                echo $th->TENTH;
                                            ?>
                                        </td>
                                        <td class="image-center"><img class="img-table" src='data:image/png;base64,<?php echo ($sp->HINHANH); ?>'/></td>
                                        <td><?php echo number_format($sp->GIANHAP, 0, ',', '.') . " ₫"; ?></td>
                                        <td><?php echo number_format($dgb->GIATIEN, 0, ',', '.') . " ₫"; ?></td>
                                        <td><?php echo $dgb->TUNGAY; ?></td>
                                        <td>
                                            <?php 
                                                if($dgb->TRANGTHAI == 1){
                                                    echo "Còn áp dụng";
                                                }
                                                else{
                                                    echo "Không còn áp dụng";
                                                }
                                            ?>
                                        </td>
                                        <td>
                                            <a href="./process/hanghoa/hanghoaAct.php?reqact=hanghoaDel&idhh=<?php echo $sp->ID_SP; ?>">
                                                <img class="icon-table" src="./images/delete-icon.png" alt="">
                                            </a>                                          
                                            <updatehh value="<?php echo $sp->ID_SP; ?>">
                                                <img class="icon-table uphh" src="./images/update-icon.png" alt="">
                                            </updatehh> 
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