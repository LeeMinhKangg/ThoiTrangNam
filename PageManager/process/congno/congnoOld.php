<?php 
    $k = '../../database-query/congnoCls.php';
    $t =  './database-query/congnoCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require $f;
    require './database-query/khachhangCls.php';
    require './database-query/donbanCls.php';
    $congno = new Congno();
    $khachhang = new Khachhang();
    $donban = new Donban();
    $getAllKH = $khachhang->KhachhangGetAll();
?>
<div class="database-top">
    QUẢN LÝ CÔNG NỢ
</div>
<div class="database-body">
    <div class="body-left">
        <div class="title-data">
            THÔNG TIN CHI TIẾT
        </div>
        <div class="input-data">
            <form class="form-classification" id="form-debt" name="form-classification" method="post" enctype="multipart/form-data" 
                action="./process/congno/congnoAct.php?reqact=addnew">
                <div class="table-input">
                    <table>
                        <tr>
                            <td><label for="khachhang">Khách hàng</label></td>
                            <td>
                                <select disabled class="mySelect" name="khachhang" style="width: 169px" id="khachhang">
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
                            <td><label for="sdt">Số điện thoại</label></td>
                            <td><input class="input-default" type="text" name="sdt" id="sdt" readonly required></td>
                        </tr>
                        <tr>
                            <td><label for="maso">Mã số</label></td>
                            <td><input class="input-default" type="text" name="maso" id="maso" readonly required></td>
                        </tr>
                        <tr>
                            <td><label for="ngayphatsinh">Ngày phát sinh</label></td>
                            <td><input class="input-default" type="date" name="ngayphatsinh" style="width: 165px;" id="ngayphatsinh" readonly required></td>
                        </tr>
                        <tr>
                            <td><label for="sotienno">Số tiền nợ</label></td>
                            <td><input class="input-default" type="text" name="sotienno" id="sotienno" readonly required></td>
                        </tr>
                        <tr>
                            <td><label for="sotientra">Số tiền trả</label></td>
                            <td><input class="input-default" type="text" name="sotientra" id="sotientra" readonly required></td>
                        </tr>
                        <tr>
                            <td><label for="maso">Còn lại</label></td>
                            <td><input class="input-default" type="text" name="maso" id="maso" readonly required></td>
                        </tr>
                    </table>
                </div>             
                <div class="submit-database">
                    <input type="submit" value="Cập nhật">
                    <input type="reset" value="Hủy cập nhật">
                </div>             
            </form>
        </div>
    </div>
    <div class="body-right">
        <?php 
            if(isset($_POST['search-congno'])){
                $idkh = $_POST['search-congno'];
                if($idkh != "default"){
                    $list_congno = $congno->CongnoGetbyIdKhachhang($idkh);
                    $count = count($list_congno);
                }
                else{
                    $list_congno = $congno->CongnoGetAll();
                    $count = count($list_congno);
                }            
            }
            else{
                $list_congno = $congno->CongnoGetAll();
                $count = count($list_congno);
            }
        ?>
        <div class="search-right">
            <table>
                <tr>
                    <form action="index.php?request=congnoView" method="post">
                        <td><label for="search-congno">Khách hàng</label></td>
                        <td>
                            <select class="mySelect" name="search-congno" id="search-congno" style="width: 169px;">
                                <option value="default">All</option>
                                <?php 
                                    if(isset($_POST['search-congno'])){
                                        foreach($getAllKH as $kh){   
                                            if($kh->ID_KH == $_POST['search-congno']){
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
                    <td><label for="count-congno">Số lượng công nợ</label></td>
                    <td><input type="text" name="count-congno" id="count-congno" value="<?php echo $count; ?>"></td>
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
                                <th>Số Điện Thoại</th>
                                <th>Mã Số</th>
                                <th>Ngày Phát Sinh</th>
                                <th>Số Tiền Nợ</th>
                                <th>Số Tiền Trả</th>
                                <th>Còn Lại</th>
                                <th>Quản Lý</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                foreach($list_congno as $cn){
                                    $getkh = $khachhang->KhachhangGetbyId($cn->ID_KH);
                                    $getdb = $donban->DonbanGetbyId($cn->ID_DB);
                            ?>
                                    <tr>
                                        <td>
                                            <?php 
                                                echo $getkh->TENKH;
                                            ?>
                                        </td>
                                        <td>
                                            <?php 
                                                echo $getkh->SDT;
                                            ?>
                                        </td>
                                        <td><?php echo $getdb->MASO; ?></td>
                                        <td><?php echo $cn->NGAYPHATSINH; ?></td>
                                        <td><?php echo number_format($cn->SOTIENNO, 0, ',', '.') . " ₫"; ?></td>
                                        <td><?php echo number_format($cn->SOTIENTRA, 0, ',', '.') . " ₫"; ?></td>
                                        <td><?php echo number_format($cn->CONLAI, 0, ',', '.') . " ₫"; ?></td>
                                        <td>
                                            <a href="./process/congno/congnoAct.php?reqact=congnoDel&idcn=<?php echo $cn->ID_CN; ?>">
                                                <img class="icon-table" src="./images/delete-icon.png" alt="">
                                            </a>
                                            <updatecn value="<?php echo $cn->ID_CN; ?>">
                                                <img class="icon-table upcn" src="./images/update-icon.png" alt="">
                                            </updatecn>                                                                           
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