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
?>
<div class="database-top">
    QUẢN LÝ TIỀN LƯƠNG
</div>
<div class="database-body">
    <div class="body-left">
        <div class="title-data">
            THÔNG TIN CHI TIẾT
        </div>
        <div class="input-data">
            <form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
                action="./process/tienluong/tienluongAct.php?reqact=addnew">
                <div class="table-input">
                    <table>
                        <tr>
                            <td><label for="nhanvien">Chọn nhân viên:</label></td>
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
                            <td><label for="ngaythanhtoan">Ngày thanh toán:</label></td>
                            <td><input type="date" name="ngaythanhtoan" required id="ngaythanhtoan" style="width: 165px;"></td>
                        </tr>
                        <tr>
                            <td><label for="luongcoban">Lương cơ bản:</label></td>
                            <td><input type="text" class="input-default" name="luongcoban" id="luongcoban" readonly></td>
                        </tr>
                        <tr>
                            <td><label for="sogiothieu">Số giờ thiếu:</label></td>
                            <td><input type="text" name="sogiothieu" required id="sogiothieu"></td>
                        </tr>
                        <tr>
                            <td><label for="conlai">Còn lại:</label></td>
                            <td><input type="text" class="input-default" name="conlai" id="conlai" readonly></td>
                        </tr>
                        <tr>
                            <td><label for="thuong">Thưởng:</label></td>
                            <td><input type="text" name="thuong" required id="thuong"></td>
                        </tr>
                        <tr>
                            <td><label for="lydothuong">Lý do thưởng:</label></td>
                            <td><input type="text" name="lydothuong" required id="lydothuong"></td>
                        </tr>
                        <tr>
                            <td><label for="phat">Phạt:</label></td>
                            <td><input type="text" required name="phat" id="phat"></td>
                        </tr>
                        <tr>
                            <td><label for="lydophat">Lý do phạt:</label></td>
                            <td><input type="text" required name="lydophat" id="lydophat"></td>
                        </tr>
                        <tr>
                            <td><label for="phucap">Phụ cấp:</label></td>
                            <td><input type="text" required name="phucap" id="phucap"></td>
                        </tr>
                        <tr>
                            <td><label for="tongcong">Tổng cộng:</label></td>
                            <td><input class="input-default" type="text" name="tongcong" id="tongcong" readonly></td>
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
            $obj = new Luong();
            if(isset($_POST['search-luong'])){
                $idnv = $_POST['search-luong'];
                $list_luong = $obj->LuongGetbyIdNhanvien($idnv);
                $count = count($list_luong);
            }
            else{
                $list_luong = $obj->LuongGetAll();
                $count = count($list_luong);
            }
        ?>
        <div class="search-right">
            <table>
                <tr>
                    <form action="index.php?request=luongView" method="post">
                        <td><label for="search-luong">Chọn nhân viên:</label></td>
                        <td>
                            <select class="mySelect" name="search-luong" id="search-luong" style="width: 169px;">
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
                    <td><input type="text" name="count-luong" id="count-luong" value="<?php echo $count; ?>"></td>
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
                                <th>Nhân Viên</th>
                                <th>Ngày Thanh Toán</th>
                                <th>Lương Cơ Bản</th>
                                <th>Số Giờ Thiếu</th>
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
                                        <td>
                                            <?php 
                                                $nv = $nhanvien->NhanvienGetbyId($l->ID_NV);
                                                echo $nv->TENNV;
                                            ?>
                                        </td>
                                        <td><?php echo $l->NGAYTHANHTOAN; ?></td>
                                        <td><?php echo number_format($l->LUONGCOBAN, 0, ',', '.') . " ₫"; ?></td>
                                        <td><?php echo $l->SOGIOTHIEU; ?></td>
                                        <td><?php echo number_format($l->CONLAI, 0, ',', '.') . " ₫"; ?></td>
                                        <td><?php echo number_format($l->THUONG, 0, ',', '.') . " ₫"; ?></td>
                                        <td><?php echo $l->LYDOTHUONG; ?></td>
                                        <td><?php echo number_format($l->PHAT, 0, ',', '.') . " ₫"; ?></td>
                                        <td><?php echo $l->LYDOPHAT; ?></td>
                                        <td><?php echo number_format($l->PHUCAP, 0, ',', '.') . " ₫"; ?></td>
                                        <td><?php echo number_format($l->TONGCONG, 0, ',', '.') . " ₫"; ?></td>
                                        <td>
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
            ?>
        </div>
    </div>
</div>