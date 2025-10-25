<?php 
    $k = '../../database-query/luongCls.php';
    $t =  './database-query/luongCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require $f;
    $u = './database-query/nhanvienCls.php';
    if(!isset($u)){
        require './database-query/nhanvienCls.php';
    } 
    $nhanvien = new Nhanvien();
    $getAllNV = $nhanvien->NhanvienGetAll();
    $countSTT = 0;
?>
<div class="bill-top" style="background-color: #00b488;">
    QUẢN LÝ TIỀN LƯƠNG
</div>
<div class="bill-body">
    <div class="bill-title-input bill-title-input-dn">
        THÔNG TIN CHI TIẾT
    </div>
    <div class="bill-container-update">
        <form class="form-classification" id="form-tienluong" name="form-classification" method="post" enctype="multipart/form-data" 
                    action="./process/tienluong/tienluongAct.php?reqact=addnew">
            <div class="info-bill-input">
                <div class="info-bill-left" style="display: flex; align-items: center; position: relative;">
                    <table>
                        <tr>
                            <td><label for="nhanvien">Chọn nhân viên</label></td>
                            <td>
                                <select class="mySelect" name="nhanvien" id="nhanvien" style="width: 169px;">
                                    <option value="default" selected disabled>--Chọn nhân viên--</option>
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
                            <td><label for="luongcoban">Lương cơ bản</label></td>
                            <td><input type="text" name="luongcoban" id="luongcoban" readonly></td>
                        </tr>
                        <tr>
                            <td><label for="luongcuathang">Chọn tháng</label></td>
                            <td><input type="month" name="luongcuathang" id="luongcuathang" style="width: 165px; height: 20px;"></td>
                        </tr>
                        <tr>
                            <td><label for="songaythieu">Số ngày thiếu</label></td>
                            <td><input type="text" readonly name="songaythieu" required id="songaythieu"></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-mid">
                    <table>
                        <tr>
                            <td><label for="conlai">Còn lại</label></td>
                            <td><input type="text" name="conlai" id="conlai" readonly></td>
                        </tr>
                        <tr>
                            <td><label for="thuong">Thưởng</label></td>
                            <td><input type="text" name="thuong" id="thuong"></td>
                        </tr>
                        <tr>
                            <td><label for="lydothuong">Lý do thưởng</label></td>
                            <td><input type="text" name="lydothuong" id="lydothuong"></td>
                        </tr>
                        <tr>
                            <td><label for="phat">Phạt</label></td>
                            <td><input type="text" name="phat" id="phat"></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-right" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="lydophat">Lý do phạt</label></td>
                            <td><input type="text" name="lydophat" id="lydophat"></td>
                        </tr>
                        <tr>
                            <td><label for="phucap">Phụ cấp</label></td>
                            <td><input type="text" name="phucap" id="phucap"></td>
                        </tr>
                        <tr>
                            <td><label for="tongcong">Tổng cộng</label></td>
                            <td><input type="text" name="tongcong" id="tongcong" readonly></td>
                        </tr>
                        <tr>
                            <td><label for="ngaythanhtoan">Ngày thanh toán</label></td>
                            <td><input type="date" name="ngaythanhtoan" id="ngaythanhtoan" style="width: 165px; height: 20px;"></td>
                        </tr>
                    </table>
                </div>
                <div class="warning-input-luong">
                    <img src="./images/warning.png" alt="">
                    <div>Vui lòng điền vào trường này.</div>
                </div>
            </div>
            <div class="bill-submit-info submit-database">
                <button class="save-fast">Tạo Nhanh</button>
                <input type="submit" value="Lưu">
                <input type="reset" value="Tạo mới">
            </div>
        </form>
    </div>  
    <div class="search-bill-big" style="top: 48%;">
        <?php 
            $obj = new Luong();
            if(isset($_POST['search-luong'])){
                if($_POST['search-luong'] == 'all'){
                    $list_luong = $obj->LuongGetAll();
                    $count = count($list_luong);
                }
                else{
                    $idnv = $_POST['search-luong'];
                    $list_luong = $obj->LuongGetbyIdNhanvien($idnv);
                    $count = count($list_luong);
                }
            }
            else{
                $list_luong = $obj->LuongGetAll();
                $count = count($list_luong);
            }
        ?>
        <table>
            <tr>
                <form action="index.php?request=luongView" method="post">
                    <td><label for="search-luong">Chọn nhân viên:</label></td>
                    <td>
                        <select class="mySelect" name="search-luong" id="search-luong" style="width: 169px;">
                            <option value="all">Tất cả</option>
                            <?php 
                                if(isset($_POST['search-luong'])){
                                    foreach($getAllNV as $nv){   
                                        if($nv->ID_NV == $_POST['search-luong']){
                                    ?>
                                            <option value="<?php echo $nv->ID_NV; ?>" selected><?php echo $nv->TENNV; ?></option>
                                    <?php
                                        }else{
                                    ?>
                                            <option value="<?php echo $nv->ID_NV; ?>"><?php echo $nv->TENNV; ?></option>
                                    <?php
                                        }                                     
                                    }
                                }
                                else{
                                    foreach($getAllNV as $nv){                                      
                                        ?>
                                                <option value="<?php echo $nv->ID_NV; ?>"><?php echo $nv->TENNV; ?></option>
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
                <td><label for="count-luong">Số lượng lương:</label></td>
                <td><input type="text" readonly name="count-luong" id="count-luong" value="<?php echo $count; ?>"></td>
            </tr>
        </table>
    </div>
    <div class="table-new" style="height: 275px; margin-top: 46px;">
        <?php 
            if($count > 0){
        ?>
        <table class="content-table-bill-big">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Nhân Viên</th>
                    <th>Ngày Thanh Toán</th>
                    <th>Lương Cơ Bản</th>
                    <th>Số Ngày Thiếu</th>
                    <th>Lương Tháng</th>
                    <th>Còn Lại</th>
                    <th>Thưởng</th>
                    <th>Lý Do Thưởng</th>
                    <th>Phạt</th>
                    <th>Lý Do Phạt</th>
                    <th>Phụ Cấp</th>
                    <th>Tổng Cộng</th>
                    <th>Quản Lý</th>
                </tr>
            </thead>
            <tbody>
            <?php 
                foreach($list_luong as $l){
            ?>
                    <tr>
                        <td style="text-align: center;"><?php echo ++$countSTT; ?></td>
                        <td style="text-align: center;">
                            <?php 
                                $nv = $nhanvien->NhanvienGetbyId($l->ID_NV);
                                echo $nv->TENNV;
                            ?>
                        </td>
                        <td style="text-align: center;"><?php echo date('d/m/Y', strtotime($l->NGAYTHANHTOAN)); ?></td>
                        <td style="text-align: center;"><?php echo number_format($l->LUONGCOBAN, 0, ',', '.') . " ₫"; ?></td>
                        <td style="text-align: center;"><?php echo $l->SONGAYTHIEU; ?></td>
                        <td style="text-align: center;"><?php echo date('m/Y', strtotime($l->LUONGCUATHANG)); ?></td>
                        <td style="text-align: center;"><?php echo number_format($l->CONLAI, 0, ',', '.') . " ₫"; ?></td>
                        <td style="text-align: center;"><?php echo number_format($l->THUONG, 0, ',', '.') . " ₫"; ?></td>
                        <td style="text-align: center;"><?php echo $l->LYDOTHUONG; ?></td>
                        <td style="text-align: center;"><?php echo number_format($l->PHAT, 0, ',', '.') . " ₫"; ?></td>
                        <td style="text-align: center;"><?php echo $l->LYDOPHAT; ?></td>
                        <td style="text-align: center;"><?php echo number_format($l->PHUCAP, 0, ',', '.') . " ₫"; ?></td>
                        <td style="text-align: center;"><?php echo number_format($l->TONGCONG, 0, ',', '.') . " ₫"; ?></td>
                        <td style="text-align: center;">
                            <a href="./process/tienluong/tienluongAct.php?reqact=luongDel&idluong=<?php echo $l->ID_LUONG; ?>">
                                <img class="icon-table" src="./images/delete-icon.png" alt="">
                            </a>
                            <updateluong value="<?php echo $l->ID_LUONG; ?>">
                                <img class="icon-table upluong" src="./images/update-icon.png" alt="">
                            </updateluong>                                                                           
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
                        <h2 data-text='Không có dữ liệu về tiền lương'>Không có dữ liệu về tiền lương</h2>
                    </div>
                <?php
            }
        ?>
    </div>
    <div class="show-salary">

    </div>
</div>