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
    $u = './database-query/nhanvienCls.php';
    if(!isset($u)){
        require './database-query/nhanvienCls.php';
    } 
    require './database-query/giamgiaCls.php';
    require './database-query/trangthaidonbanCls.php';
    $khachhang = new Khachhang();
    $nhanvien = new Nhanvien();
    $thue = new Thue();
    $giamgia = new Giamgia();
    $donban = new Donban();
    $trangthaidonban = new TrangthaiDB();
    $getAllKH = $khachhang->KhachhangGetAll();
    $getAllNV = $nhanvien->NhanvienGetAll();
    $getAllThue = $thue->ThueGetAll();
    $getAllGG = $giamgia->GiamgiaGetAll();
    $getAllTTDB = $trangthaidonban->TrangthaiDBGetAll();
    $countSTT = 0;
?>
<div class="bill-top">
    QUẢN LÝ ĐƠN BÁN
</div>
<div class="bill-body">
    <div class="bill-title-input">
        THÔNG TIN CHI TIẾT
    </div>
    <div class="bill-container-update">
        <form class="form-classification" id="addnew-bill" name="form-classification" method="post" enctype="multipart/form-data" 
                    action="./process/donban/donbanAct.php?reqact=addnew">
            <div class="info-bill-input">
                <div class="info-bill-left">
                    <table>
                        <tr>
                            <td><label for="maso">Mã hóa đơn</label></td>
                            <td><input type="text" readonly name="maso" id="maso"></td>
                        </tr>
                        <tr>
                            <td><label for="khachhang">Khách hàng</label></td>
                            <td>
                                <select class="mySelect" name="khachhang" id="khachhang" disabled style="width: 169px;">
                                    <option value="default" selected disabled>--Chọn khách hàng--</option>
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
                            <td><label for="ngayban">Ngày bán</label></td>
                            <td><input type="date" name="ngayban" id="ngayban" readonly style="width: 165px; height: 20px;"></td>
                        </tr>
                        <tr>
                            <td><label for="tongtienhang">Tổng tiền hàng</label></td>
                            <td><input type="text" name="tongtienhang" readonly id="tongtienhang"></td>
                        </tr> 
                    </table>
                </div>
                <div class="info-bill-mid">
                    <table>
                        <tr>
                            <td><label for="thue">Thuế</label></td>
                            <td>
                                <select class="mySelect" name="thue" id="thue" disabled style="width: 169px;">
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
                            <td><input type="text" name="tienthue" readonly id="tienthue"></td>
                        </tr>
                        <tr>
                            <td><label for="giamgia">Giảm giá</label></td>
                            <td>
                                <select class="mySelect" name="giamgia" disabled id="giamgia" style="width: 169px;">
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
                            <td><input type="text" name="tiengiamgia" readonly id="tiengiamgia"></td>
                        </tr>   
                    </table>
                </div>
                <div class="info-bill-right">
                    <table>
                        <tr>
                            <td><label for="nhanvien">Nhân viên</label></td>
                            <td>
                                <select class="mySelect" name="nhanvien" disabled id="nhanvien" style="width: 169px;">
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
                            <td><label for="tongcong">Tổng cộng</label></td>
                            <td><input type="text" name="tongcong" readonly id="tongcong"></td>
                        </tr>
                        <!-- <tr>
                            <td><label for="trangthai">Trạng thái</label></td>
                            <td>
                                <select name="trangthai" id="trangthai" disabled style="width: 169px; height: 24px;">
                                    <option value="thanhtoandu">Thanh toán đủ</option>
                                    <option value="thanhtoanchuadu">Thanh toán chưa đủ</option>
                                </select>
                            </td>
                        </tr>    -->
                        <tr>
                            <td><label for="tienthanhtoan">Tiền thanh toán</label></td>
                            <td><input type="text" name="tienthanhtoan" readonly id="tienthanhtoan"></td>
                        </tr>
                        <tr>
                            <td><label for="conlai">Còn lại</label></td>
                            <td><input type="text" name="conlai" readonly id="conlai"></td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="bill-submit-info submit-database">
                <input type="submit" value="Cập nhật">
                <input type="reset" value="Hủy cập nhật">
                <input class="create-bill" type="button" value="Lập hóa đơn">
            </div>
        </form>
    </div>  
    <div class="search-bill-big" style="top: 49%;">
        <?php 
            if(isset($_POST['search-donban'])){
                $idkh = $_POST['search-donban'];
                if($idkh != "default"){
                    $list_donban = $donban->DonbanSearchByKhachhang($idkh);
                    $count = count($list_donban);
                }
                else{
                    $list_donban = $donban->DonbanGetAll();
                    $count = count($list_donban);
                }            
            }
            else{
                $list_donban = $donban->DonbanGetAll();
                $count = count($list_donban);
            }
        ?>
        <table>
            <tr>
                <form action="index.php?request=donbanView" method="post">
                    <td><label for="search-donban">Chọn khách hàng:</label></td>
                    <td>
                        <select class="mySelect" name="search-donban" id="search-donban" style="width: 169px;">
                            <option value="default">All</option>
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
                <td><input type="text" name="count-donban" readonly id="count-donban" value="<?php echo $count; ?>"></td>
            </tr>
        </table>
    </div>
    <div class="table-bill-big" style="height: 268px; margin-top: 48px;">
        <?php 
            if($count > 0){
        ?>
        <table class="content-table-bill-big">
            <thead>
                <tr>
                    <th>STT</th>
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
                    <th>Trạng Thái Đơn Bán</th>
                    <th>Quản Lý</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    foreach($list_donban as $db){
                ?>
                        <tr>
                            <td style="text-align: center;"><?php echo ++$countSTT; ?></td>
                            <td style="text-align: center;"><?php echo $db->MASO; ?></td>
                            <td style="text-align: center;">
                                <?php 
                                    $getKH = $khachhang->KhachhangGetbyId($db->ID_KH);
                                    echo $getKH->TENKH;
                                ?>
                            </td>
                            <td style="text-align: center;">
                                <?php 
                                    $getNV = $nhanvien->NhanvienGetbyId($db->ID_NV);
                                    echo $getNV != null ? $getNV->TENNV : "Đơn hàng thực hiện online";
                                ?>
                            </td>
                            <td style="text-align: center;"><?php echo date('d/m/Y', strtotime($db->NGAYBAN)); ?></td>
                            <td style="text-align: center;">
                                <?php echo number_format($db->TONGTIENHANG, 0, ',', '.') . " ₫"; ?>
                            </td>
                            <td style="text-align: center;">
                                <?php 
                                    $getThue = $thue->ThueGetbyId($db->ID_THUE);
                                    echo $getThue != null ? $getThue->TENTHUE . " (" . $getThue->TYLE . "%)" : "Không có thuế";
                                ?>
                            </td>
                            <td style="text-align: center;">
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
                            <td style="text-align: center;">
                                <?php echo number_format($db->TONGCONG, 0, ',', '.') . " ₫"; ?>
                            </td>
                            <td style="text-align: center;"><?php echo ($db->TRANGTHAI == 1 ? "Thanh toán đủ" : "Thanh toán chưa đủ"); ?></td>
                            <td style="text-align: center;"><?php echo number_format($db->TIENTHANHTOAN, 0, ',', '.') . " ₫"; ?></td>
                            <td style="text-align: center;"><?php echo number_format($db->CONLAI, 0, ',', '.') . " ₫"; ?></td>
                            <td style="text-align: center; position: relative;">
                                <?php 
                                    $gettrangthaidonban = $trangthaidonban->TrangthaiDBGetbyId($db->ID_TTDB);
                                    echo $gettrangthaidonban != null ? $gettrangthaidonban->TENTRANGTHAI : "Đơn hàng OFFLINE";
                                    if($db->METHOD == "ONLINE"){
                                    ?>
                                        <div class = "update-status">
                                            <div class="title-status">Cập nhật trạng thái</div>
                                            <button class="button-require-status" value="<?php echo $db->ID_DB; ?>">Cập Nhật</button>
                                        </div>
                                    <?php
                                    }
                                ?>
                            </td>
                            <td style="text-align: center;">
                                <a href="./process/donban/donbanAct.php?reqact=donbanDel&iddb=<?php echo $db->ID_DB; ?>">
                                    <img class="icon-table" src="./images/delete-icon.png" alt="">
                                </a>
                                <updatedb value="<?php echo $db->ID_DB; ?>">
                                    <img class="icon-table updb" src="./images/update-icon.png" alt="">
                                </updatedb>  
                                <a href="index.php?request=donbanTitle&iddb=<?php echo $db->ID_DB; ?>">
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
            else{
                ?>
                <div class="" style="overflow: hidden; height: 100%; height: 100%; display: flex; justify-content: center; align-items: center;">
                    <h2 data-text='Không có dữ liệu về đơn bán'>Không có dữ liệu về đơn bán</h2>
                </div>
                <?php
            }
        ?>

        <div class="div-update-status">

        </div>
    </div>
</div>