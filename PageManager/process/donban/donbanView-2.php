<?php 
    $k = '../../database-query/donbanCls.php';
    $t =  './database-query/donbanCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require $f;
    require './database-query/donbanctCls.php';
    require './database-query/khachhangCls.php';
    require './database-query/thueCls.php';
    require './database-query/nhanvienCls.php';
    require './database-query/giamgiaCls.php';
    $khachhang = new Khachhang();
    $nhanvien = new Nhanvien();
    $thue = new Thue();
    $giamgia = new Giamgia();
    $donban = new Donban();
    $getAllKH = $khachhang->KhachhangGetAll();
    $getAllNV = $nhanvien->NhanvienGetAll();
    $getAllThue = $thue->ThueGetAll();
    $getAllGG = $giamgia->GiamgiaGetAll();
?>
<div class="database-top">
    QUẢN LÝ ĐƠN BÁN
</div>
<div class="database-body">
    <div class="body-left">
        <div class="title-data">
            THÔNG TIN CHI TIẾT
        </div>
        <div class="input-data">
            <form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
                action="./process/donban/donbanAct.php?reqact=addnew">
                <div class="table-input">
                    <table>
                        <tr>
                            <td><label for="khachhang">Khách hàng</label></td>
                            <td>
                                <select class="mySelect" name="khachhang" id="khachhang" style="width: 169px;">
                                    <option value="default" selected>--Chọn khách hàng--</option>
                                    <?php 
                                        foreach($getAllKH as $kh){
                                    ?>
                                            <option value="<?php echo $kh->ID_KH; ?>"><?php echo $kh->TENKH; ?></option>
                                    <?php
                                        }
                                    ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="nhanvien">Nhân viên</label></td>
                            <td>
                                <select class="mySelect" name="nhanvien" id="nhanvien" style="width: 169px;">
                                    <option value="default" selected>--Chọn nhân viên--</option>
                                    <?php 
                                        foreach($getAllNV as $nv){
                                    ?>
                                            <option value="<?php echo $nv->ID_NV; ?>"><?php echo $nv->TENNV; ?></option>
                                    <?php
                                        }
                                    ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="maso">Mã hóa đơn</label></td>
                            <td><input type="text" name="maso" id="maso"></td>
                        </tr>
                        <tr>
                            <td><label for="ngayban">Ngày bán</label></td>
                            <td><input type="date" name="ngayban" id="ngayban" style="width: 165px;"></td>
                        </tr>
                        <tr>
                            <td><label for="tongtienhang">Tổng tiền hàng</label></td>
                            <td><input type="text" name="tongtienhang" id="tongtienhang"></td>
                        </tr>
                        <tr>
                            <td><label for="thue">Thuế</label></td>
                            <td>
                                <select class="mySelect" name="thue" id="thue" style="width: 169px;">
                                    <option value="default" selected>--Chọn thuế--</option>
                                    <?php 
                                        foreach($getAllThue as $t){
                                    ?>
                                            <option value="<?php echo $t->ID_THUE; ?>"><?php echo $t->TENTHUE; ?></option>
                                    <?php
                                        }
                                    ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="tienthue">Tiền thuế</label></td>
                            <td><input type="text" name="tienthue" id="tienthue"></td>
                        </tr>
                        <tr>
                            <td><label for="giamgia">Giảm giá</label></td>
                            <td>
                                <select class="mySelect" name="giamgia" id="giamgia" style="width: 169px;">
                                    <option value="default" selected>--Chọn giảm giá--</option>
                                    <?php 
                                        foreach($getAllGG as $gg){
                                    ?>
                                            <option value="<?php echo $gg->ID_GG; ?>"><?php echo $gg->TENGIAMGIA; ?></option>
                                    <?php
                                        }
                                    ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="tiengiamgia">Tiền giảm giá</label></td>
                            <td><input type="text" name="tiengiamgia" id="tiengiamgia"></td>
                        </tr>
                        <tr>
                            <td><label for="tongcong">Tổng cộng</label></td>
                            <td><input type="text" name="tongcong" id="tongcong"></td>
                        </tr>
                        <tr>
                            <td><label for="trangthai">Trạng thái</label></td>
                            <td>
                                <select name="trangthai" id="trangthai" style="width: 169px;">
                                    <option value="thanhtoandu">Thanh toán đủ</option>
                                    <option value="thanhtoanchuadu">Thanh toán chưa đủ</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="tienthanhtoan">Tiền thanh toán</label></td>
                            <td><input type="text" name="tienthanhtoan" id="tienthanhtoan"></td>
                        </tr>
                        <tr>
                            <td><label for="conlai">Còn lại</label></td>
                            <td><input type="text" name="conlai" id="conlai"></td>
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
            if(isset($_POST['search-donban'])){
                $idkh = $_POST['search-donban'];
                $list_donban = $donban->DonbanSearchByKhachhang($idkh);
                $count = count($list_donban);
            }
            else{
                $list_donban = $donban->DonbanGetAll();
                $count = count($list_donban);
            }
        ?>
        <div class="search-right">
            <table>
                <tr>
                    <form action="index.php?request=donbanView" method="post">
                        <td><label for="search-donban">Chọn khách hàng:</label></td>
                        <td>
                            <select class="mySelect" name="search-donban" id="search-donban" style="width: 169px;">
                                <?php 
                                    if(isset($_POST['search-donban'])){
                                        foreach($getAllKH as $kh){   
                                            if($kh->ID_KH == $_POST['search-donban']){
                                        ?>
                                                <option value="<?php echo $kh->ID_KH; ?>" selected><?php echo $kh->TENKH; ?></option>
                                        <?php
                                            }else{
                                        ?>
                                                <option value="<?php echo $kh->ID_KH; ?>"><?php echo $kh->TENKH; ?></option>
                                        <?php
                                            }                                     
                                        }
                                    }
                                    else{
                                        foreach($getAllKH as $kh){                                      
                                            ?>
                                                    <option value="<?php echo $kh->ID_KH; ?>"><?php echo $kh->TENKH; ?></option>
                                            <?php
                                                }                        
                                    }
                                ?> 
                            </select>
                        </td>
                        <td><input class="button-search" type="submit" value="Tìm kiếm"></td>
                    </form>                  
                </tr>
                <tr>
                    <td><label for="count-donban">Số lượng đơn bán:</label></td>
                    <td><input type="text" name="count-donban" id="count-donban" value="<?php echo $count; ?>"></td>
                </tr>
            </table>
        </div>
        <div class="database-option">
            <div class="submit-database create-bill">
                <input type="button" value="Lập hóa đơn">
            </div> 
        </div>
        <?php 
            if($count > 0){
        ?>
        <div class="table-database-extra">
            <table class="content-table">
                <thead>
                    <tr>
                        <th>Mã Hóa Đơn</th>
                        <th>Khách Hàng</th>
                        <th>Nhân Viên</th>
                        <th>Ngày Bán</th>
                        <th>Tổng Tiền Hàng</th>
                        <th>Thuế</th>
                        <th>Giảm Giá</th>
                        <th>Tổng Cộng</th>
                        <th>Trạng Thái</th>
                        <th>Tiền Thanh Toán</th>
                        <th>Còn Lại</th>
                        <th>Quản Lý</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        foreach($list_donban as $db){
                    ?>
                            <tr>
                                <td><?php echo $db->MASO; ?></td>
                                <td>
                                    <?php 
                                        $getKH = $khachhang->KhachhangGetbyId($db->ID_KH);
                                        echo $getKH->TENKH;
                                    ?>
                                </td>
                                <td>
                                    <?php 
                                        $getNV = $nhanvien->NhanvienGetbyId($db->ID_NV);
                                        echo $getNV->TENNV;
                                    ?>
                                </td>
                                <td><?php echo $db->NGAYBAN; ?></td>
                                <td>
                                    <?php echo number_format($db->TONGTIENHANG, 0, ',', '.') . " ₫"; ?>
                                </td>
                                <td>
                                    <?php 
                                        $getThue = $thue->ThueGetbyId($db->ID_THUE);
                                        echo $getThue->TENTHUE . " (" . $getThue->TYLE . "%)";
                                    ?>
                                </td>
                                <td>
                                    <?php 
                                        $getGG = $giamgia->GiamgiaGetbyId($db->ID_GG);
                                        if($getGG != null){
                                            echo $getGG->TENGIAMGIA . " (" . $getGG->TYLE . "%)";
                                        }
                                        else{
                                            echo "Không có giảm giá";
                                        }
                                    ?>
                                </td>
                                <td>
                                    <?php echo number_format($db->TONGCONG, 0, ',', '.') . " ₫"; ?>
                                </td>
                                <td><?php echo ($db->TRANGTHAI == 1 ? "Thanh toán đủ" : "Thanh toán chưa đủ"); ?></td>
                                <td><?php echo number_format($db->TIENTHANHTOAN, 0, ',', '.') . " ₫"; ?></td>
                                <td><?php echo number_format($db->CONLAI, 0, ',', '.') . " ₫"; ?></td>
                                <td>
                                    <a href="./process/chucvu/chucvuAct.php?reqact=chucvuDel&idcv=<?php echo $db->ID_DB; ?>">
                                        <img class="icon-table" src="./images/delete-icon.png" alt="">
                                    </a>
                                    <updatecv value="<?php echo $db->ID_DB; ?>">
                                        <img class="icon-table upcv" src="./images/update-icon.png" alt="">
                                    </updatecv>  
                                    <a href="./process/chucvu/chucvuAct.php?reqact=chucvuDel&idcv=<?php echo $db->ID_DB; ?>">
                                        <img class="icon-table" src="./images/detail.png" alt="">
                                    </a>                                                                         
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