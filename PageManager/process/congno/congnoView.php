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
    $countSTT = 0;
?>
<div class="bill-top" style="background-color: #00b488;">
    QUẢN LÝ CÔNG NỢ
</div>
<div class="bill-body">
    <div class="bill-title-input bill-title-input-dn">
        THÔNG TIN CHI TIẾT
    </div>
    <div class="bill-container-update">
        <form class="form-classification" id="form-debt" name="form-classification" method="post" enctype="multipart/form-data" 
                    action="./process/congno/congnoAct.php?reqact=addnew">
            <div class="info-bill-input">
                <div class="info-bill-left" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="khachhang">Khách hàng</label></td>
                            <td><input type="text" name="khachhang" id="khachhang" readonly></td>
                        </tr>
                        <tr>
                            <td><label for="sdt">Số điện thoại</label></td>
                            <td><input type="text" name="sdt" id="sdt" readonly required></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-mid">
                    <table>
                        <tr>
                            <td><label for="maso">Mã số</label></td>
                            <td><input type="text" name="maso" id="maso" readonly required></td>
                        </tr>
                        <tr>
                            <td><label for="ngayphatsinh">Ngày phát sinh</label></td>
                            <td><input type="date" name="ngayphatsinh" style="width: 165px; height: 20px;" id="ngayphatsinh" readonly required></td>
                        </tr>
                        <tr>
                            <td><label for="sotienno">Số tiền nợ</label></td>
                            <td><input type="text" name="sotienno" id="sotienno" readonly required></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-right" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="sotientra">Số tiền trả</label></td>
                            <td><input type="text" name="sotientra" id="sotientra" readonly required></td>
                        </tr>
                        <tr>
                            <td><label for="maso">Còn lại</label></td>
                            <td><input type="text" name="maso" id="maso" readonly required></td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="bill-submit-info submit-database">
                <input type="submit" value="Cập nhật">
                <input type="reset" value="Hủy cập nhật">
            </div>
        </form>
    </div>  
    <div class="search-bill-big" style="top: 44%;">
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
                <td><input type="text" readonly name="count-congno" id="count-congno" value="<?php echo $count; ?>"></td>
            </tr>
        </table>
    </div>
    <div class="table-new" style="margin-top: 50px;">
        <?php 
            if($count > 0){
        ?>
        <table class="content-table-bill-big">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên Khách Hàng</th>
                    <th>Số Điện Thoại</th>
                    <th>Mã Số Đơn Hàng</th>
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
                        <td style="text-align: center;"><?php echo ++$countSTT; ?></td>
                        <td style="text-align: center;">
                            <?php 
                                echo $getkh->TENKH;
                            ?>
                        </td>
                        <td style="text-align: center;">
                            <?php 
                                echo $getkh->SDT;
                            ?>
                        </td>
                        <td style="text-align: center;"><?php echo $getdb->MASO; ?></td>
                        <td style="text-align: center;"><?php echo date('d/m/Y', strtotime($cn->NGAYPHATSINH)); ?></td>
                        <td style="text-align: center;"><?php echo number_format($cn->SOTIENNO, 0, ',', '.') . " ₫"; ?></td>
                        <td style="text-align: center;"><?php echo number_format($cn->SOTIENTRA, 0, ',', '.') . " ₫"; ?></td>
                        <td style="text-align: center;"><?php echo number_format($cn->CONLAI, 0, ',', '.') . " ₫"; ?></td>
                        <td style="text-align: center;">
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
            else{
            ?>
                <div class="" style="overflow: hidden; height: 100%; height: 100%; display: flex; justify-content: center; align-items: center;">
                    <h2 data-text='Không có dữ liệu về công nợ'>Không có dữ liệu về công nợ</h2>
                </div>
            <?php
            }
        ?>
    </div>
</div>