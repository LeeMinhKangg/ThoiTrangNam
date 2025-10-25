<?php 
    $k = '../../database-query/taikhoanCls.php';
    $t =  './database-query/taikhoanCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    if(!isset($f)){
        require $f;
    }   
    $u1 = './database-query/nhanvienCls.php';
    $u2 = '../../database-query/nhanvienCls.php';
    if(file_exists($u1)){
        $u = $u1;
    }
    else{
        $u = $u2;
    }
    require_once $u;
    $q1 = './database-query/phanquyenCls.php';
    $q2 = '../../database-query/phanquyenCls.php';
    if(file_exists($q1)){
        $q = $q1;
    }
    else{
        $q = $q2;
    }
    // require $q;
    require './database-query/congnoCls.php';
    require './database-query/donbanCls.php';
    require './database-query/donbanctCls.php';
    require './database-query/doncungungCls.php';
    require './database-query/doncungungCTCls.php';
    $nhanvien = new Nhanvien();
    $phanquyen = new Phanquyen();
    $list_nhanvien = $nhanvien->NhanvienGetAll();
    $list_phanquyen = $phanquyen->PhanquyenGetAll();
?>
<div class="bill-top" style="background-color: #00b488;">
    THỐNG KÊ
</div>
<div class="bill-body">
    <div class="bill-title-input bill-title-input-dn">
        CHỌN ĐỂ THỐNG KÊ
    </div>
    <div class="bill-container-update">
        <form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
                    action="index.php?request=thongkeView&check=true">
            <div class="info-bill-input">
                <div class="info-bill-left">
                    <table>
                        <tr>
                            <td><label for="tungay">Từ ngày</label></td>
                            <td><input type="date" value="<?php echo isset($_POST['tungay']) ? $_POST['tungay'] : ""; ?>" required name="tungay" id="tungay" style="width: 170px; height: 30px; font-size: 16px;"></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-mid">
                    <table>
                        <tr>
                            <td><label for="denngay">Đến ngày</label></td>
                            <td><input type="date" value="<?php echo isset($_POST['denngay']) ? $_POST['denngay'] : ""; ?>" required name="denngay" id="denngay" style="width: 170px; height: 30px; font-size: 16px;"></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-right">
                    <table>
                        <tr>
                            <td><label for="type">Chọn thống kê</label></td>
                            <td>
                                <select name="type" id="type" style="width: 170px; height: 35px; font-size: 16px;">
                                <?php 
                                    if(isset($_POST['type'])){
                                        if($_POST['type'] == 'all'){
                                    ?>
                                            <option selected value="all">Tất cả</option>                               
                                            <option value="tonkho">Tồn kho</option>                               
                                            <option value="congno">Công nợ</option>                               
                                            <option value="doanhthu">Doanh thu</option>  
                                    <?php
                                        }
                                        else if($_POST['type'] == 'tonkho'){
                                    ?>
                                            <option value="all">Tất cả</option>                               
                                            <option value="tonkho" selected>Tồn kho</option>                               
                                            <option value="congno">Công nợ</option>                               
                                            <option value="doanhthu">Doanh thu</option>  
                                    <?php
                                        }
                                        else if($_POST['type'] == 'congno'){
                                    ?>
                                            <option value="all">Tất cả</option>                               
                                            <option value="tonkho">Tồn kho</option>                               
                                            <option value="congno" selected>Công nợ</option>                               
                                            <option value="doanhthu">Doanh thu</option>  
                                    <?php
                                        }
                                        else{   
                                    ?>
                                            <option value="all">Tất cả</option>                               
                                            <option value="tonkho">Tồn kho</option>                               
                                            <option value="congno">Công nợ</option>                               
                                            <option value="doanhthu" selected>Doanh thu</option>  
                                    <?php
                                        }
                                    }
                                    else{
                                ?>
                                        <option value="all">Tất cả</option>                               
                                        <option value="tonkho">Tồn kho</option>                               
                                        <option value="congno">Công nợ</option>                               
                                        <option value="doanhthu">Doanh thu</option>  
                                <?php
                                    }
                                ?>                                                               
                                </select>
                            </td>                              
                        </tr>
                    </table>
                </div>
            </div>
            <div class="submit-database" style="text-align: center; margin: 20px 0px;">
                <input type="submit" style="width: 400px; height: 50px; font-size: 18px;" value="Thống Kê">
            </div>
        </form>
    </div>  
    <?php 
        if(isset($_GET['check'])){
            $tungay = $_POST['tungay'];
            $denngay = $_POST['denngay'];
            $type = $_POST['type'];
            if($tungay == null || $denngay == null){
                echo '<script>';
                echo 'if (confirm("Vui lòng chọn ngày đầy đủ!")) {';
                echo '}else{';
                echo '}';
                echo '</script>';
            }
            else{
                if($tungay > $denngay){
                    echo '<script>';
                    echo 'if (confirm("Vui lòng chọn ngày hợp lệ!")) {';
                    echo '}else{';
                    echo '}';
                    echo '</script>';
                }
                else{
                    $tenthongke = $type;
                    if($tenthongke == 'all'){
                        $donban = new Donban();
                        $donbanct = new DonbanCT();
                        $donnhap = new Doncungung();
                        $donnhapct = new DoncungungCT();
                        $congno = new Congno();
                        $listdonban = $donban->DonbanGetByNgay($tungay,$denngay);
                        $listdonnhap = $donnhap->DonnhapGetByNgay($tungay,$denngay);
                        $listcongno = $congno->CongnoGetbyNgay($tungay,$denngay);
                        if(count($listdonban) > 0 || count($listdonnhap) > 0 || count($listcongno) > 0){
                            $soluongban = 0;
                            $soluongmua = 0;
                            foreach($listdonban as $db){
                                $listdbct = $donbanct->DonbanCTGetbyIDDonban($db->ID_DB);
                                foreach($listdbct as $dbct){
                                    $soluongban += $dbct->SOLUONG;
                                }
                            }
                            foreach($listdonnhap as $dn){
                                $listdnct = $donnhapct->DoncungungCTGetbyIdDCU($dn->ID_DCU);
                                foreach($listdnct as $dnct){
                                    $soluongmua += $dnct->SOLUONG;
                                }
                            }
                            $tonkho = $soluongmua - $soluongban;

                            $tongtienno = 0;
                            $tongtientra = 0;
                            foreach($listcongno as $cn){
                                $tongtienno += $cn->SOTIENNO;
                                $tongtientra += $cn->SOTIENTRA;
                            }
                            $conlai = $tongtienno - $tongtientra;

                            $tongthu = 0;
                            $tongchi = 0;
                            foreach($listdonban as $db){
                                $tongthu += $db->TONGCONG;
                            }
                            foreach($listdonnhap as $dn){
                                $tongchi += $dn->TONGCONG;
                            }
                            $loinhuan = $tongthu - $tongchi;
                        ?>
                            <div class="table-new" style="overflow: hidden; height: 270px;">
                                <div style="text-align: center; margin: 10px 0 20px 0; color: white; font-weight: bold; font-size: 25px;">
                                    Kết quả thống kê từ ngày <?php echo date("d-m-Y", strtotime($tungay)); ?> đến ngày <?php echo date("d-m-Y", strtotime($denngay)); ?>
                                </div>
                                <div style="margin-bottom: 30px; display: flex; justify-content: center;">
                                    <table class="content-table-bill-big" style="width: 60%;">
                                        <thead>
                                            <tr>
                                                <th>Số Lượng Nhập</th>
                                                <th>Số Lượng Bán Ra</th>
                                                <th>Tồn Kho</th>                   
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td style="text-align: center;"><?php echo $soluongmua; ?></td>
                                                <td style="text-align: center;"><?php echo $soluongban; ?></td>
                                                <td style="text-align: center;"><?php echo $tonkho; ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div style="display: flex; ">
                                    <div style="flex: 1; display: flex; justify-content: center;">
                                        <table class="content-table-bill-big" style="width: 90%;">
                                            <thead>
                                                <tr>
                                                    <th>Số Hóa Đơn Nợ</th>
                                                    <th>Tổng Số Tiền Nợ</th>
                                                    <th>Tổng Số Tiền Đã Trả</th>
                                                    <th>Còn Lại</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td style="text-align: center;"><?php echo count($listcongno); ?></td>
                                                    <td style="text-align: center;"><?php echo number_format($tongtienno, 0, ',', '.') . " ₫"; ?></td>
                                                    <td style="text-align: center;"><?php echo number_format($tongtientra, 0, ',', '.') . " ₫"; ?></td>
                                                    <td style="text-align: center;"><?php echo number_format($conlai, 0, ',', '.') . " ₫"; ?></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div style="flex: 1; display: flex; justify-content: center;">
                                        <table class="content-table-bill-big" style="width: 90%;"> 
                                            <thead>
                                                <tr>
                                                    <th>Tổng Thu</th>
                                                    <th>Tổng Chi</th>
                                                    <th>Lợi Nhuận</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td style="text-align: center;"><?php echo number_format($tongthu, 0, ',', '.') . " ₫"; ?></td>
                                                    <td style="text-align: center;"><?php echo number_format($tongchi, 0, ',', '.') . " ₫"; ?></td>
                                                    <td style="text-align: center;"><?php echo number_format($loinhuan, 0, ',', '.') . " ₫"; ?></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="submit-database" style="text-align: center; margin: 20px 0px;">
                                <form class="form-classification save-thongke-sub" name="form-classification" method="post" enctype="multipart/form-data" 
                                action="./process/thongke/thongkeAct.php?reqact=addnew">
                                    <input type="date" name="tungay" value="<?php echo $tungay; ?>" style="display: none;">
                                    <input type="date" name="denngay" value="<?php echo $denngay; ?>" style="display: none;">
                                    <input type="text" name="type" value="<?php echo $type; ?>" style="display: none;">
                                    <input type="submit" style="width: 400px; height: 50px; font-size: 18px;" value="Lưu Thống Kê">
                                </form>
                            </div>
                        <?php
                        }
                        else{
                        ?>
                            <div class="table-new" style="overflow: hidden; height: 350px; display: flex; justify-content: center; align-items: center;">
                                <h2 data-text='Không có dữ liệu để thống kê trong khoảng thời gian này'>Không có dữ liệu để thống kê trong khoảng thời gian này</h2>
                            </div>
                        <?php
                        }
                    }
                    else if($tenthongke == 'tonkho'){
                        $donban = new Donban();
                        $donbanct = new DonbanCT();
                        $donnhap = new Doncungung();
                        $donnhapct = new DoncungungCT();
                        $listdonban = $donban->DonbanGetByNgay($tungay,$denngay);
                        $listdonnhap = $donnhap->DonnhapGetByNgay($tungay,$denngay);

                        if(count($listdonban) > 0 || count($listdonnhap) > 0){
                            $soluongban = 0;
                            $soluongmua = 0;
                            foreach($listdonban as $db){
                                $listdbct = $donbanct->DonbanCTGetbyIDDonban($db->ID_DB);
                                foreach($listdbct as $dbct){
                                    $soluongban += $dbct->SOLUONG;
                                }
                            }
                            foreach($listdonnhap as $dn){
                                $listdnct = $donnhapct->DoncungungCTGetbyIdDCU($dn->ID_DCU);
                                foreach($listdnct as $dnct){
                                    $soluongmua += $dnct->SOLUONG;
                                }
                            }
                            $conlai = $soluongmua - $soluongban;
                    ?>
                            <div class="table-new" style="overflow: hidden; height: 270px;">
                                <div style="text-align: center; margin: 10px 0 20px 0; color: white; font-weight: bold; font-size: 25px;">
                                    Kết Quả Thống Kê Từ <?php echo $tungay; ?> Đến <?php echo $denngay; ?>
                                </div>
                                <table class="content-table-bill-big">
                                    <thead>
                                        <tr>
                                            <th>Số Lượng Nhập</th>
                                            <th>Số Lượng Bán Ra</th>
                                            <th>Tồn Kho</th>                   
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td style="text-align: center;"><?php echo $soluongmua; ?></td>
                                            <td style="text-align: center;"><?php echo $soluongban; ?></td>
                                            <td style="text-align: center;"><?php echo $conlai; ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="submit-database" style="text-align: center; margin: 20px 0px;">
                                <form class="form-classification save-thongke-sub" name="form-classification" method="post" enctype="multipart/form-data" 
                                action="./process/thongke/thongkeAct.php?reqact=addnew">
                                    <input type="date" name="tungay" value="<?php echo $tungay; ?>" style="display: none;">
                                    <input type="date" name="denngay" value="<?php echo $denngay; ?>" style="display: none;">
                                    <input type="text" name="type" value="<?php echo $type; ?>" style="display: none;">
                                    <input type="submit" style="width: 400px; height: 50px; font-size: 18px;" value="Lưu Thống Kê">
                                </form>
                            </div>
                    <?php
                        }
                        else{
                        ?>
                            <div class="table-new" style="overflow: hidden; height: 350px; display: flex; justify-content: center; align-items: center;">
                                <h2 data-text='Không có dữ liệu để thống kê trong khoảng thời gian này'>Không có dữ liệu để thống kê trong khoảng thời gian này</h2>
                            </div>
                        <?php
                        }
                    }
                    else if($tenthongke == 'congno'){
                        $congno = new Congno();
                        $listcongno = $congno->CongnoGetbyNgay($tungay,$denngay);

                        if(count($listcongno) > 0){
                            $tongtienno = 0;
                            $tongtientra = 0;
                            foreach($listcongno as $cn){
                                $tongtienno += $cn->SOTIENNO;
                                $tongtientra += $cn->SOTIENTRA;
                            }
                            $conlai = $tongtienno - $tongtientra;
                    ?>
                            <div class="table-new" style="overflow: hidden; height: 270px;">
                                <div style="text-align: center; margin: 10px 0 20px 0; color: white; font-weight: bold; font-size: 25px;">
                                    Kết Quả Thống Kê Từ <?php echo $tungay; ?> Đến <?php echo $denngay; ?>
                                </div>
                                <table class="content-table-bill-big">
                                    <thead>
                                        <tr>
                                            <th>Số Hóa Đơn Nợ</th>
                                            <th>Tổng Số Tiền Nợ</th>
                                            <th>Tổng Số Tiền Đã Trả</th>
                                            <th>Còn Lại</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td style="text-align: center;"><?php echo count($listcongno); ?></td>
                                            <td style="text-align: center;"><?php echo number_format($tongtienno, 0, ',', '.') . " ₫"; ?></td>
                                            <td style="text-align: center;"><?php echo number_format($tongtientra, 0, ',', '.') . " ₫"; ?></td>
                                            <td style="text-align: center;"><?php echo number_format($conlai, 0, ',', '.') . " ₫"; ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="submit-database" style="text-align: center; margin: 20px 0px;">
                                <form class="form-classification save-thongke-sub" name="form-classification" method="post" enctype="multipart/form-data" 
                                action="./process/thongke/thongkeAct.php?reqact=addnew">
                                    <input type="date" name="tungay" value="<?php echo $tungay; ?>" style="display: none;">
                                    <input type="date" name="denngay" value="<?php echo $denngay; ?>" style="display: none;">
                                    <input type="text" name="type" value="<?php echo $type; ?>" style="display: none;">
                                    <input type="submit" style="width: 400px; height: 50px; font-size: 18px;" value="Lưu Thống Kê">
                                </form>
                            </div>
                    <?php
                        }
                        else{
                        ?>
                            <div class="table-new" style="overflow: hidden; height: 350px; display: flex; justify-content: center; align-items: center;">
                                <h2 data-text='Không có dữ liệu để thống kê trong khoảng thời gian này'>Không có dữ liệu để thống kê trong khoảng thời gian này</h2>
                            </div>
                        <?php
                        }
                    }
                    else{
                        // doanh thu
                        $donban = new Donban();
                        $donnhap = new Doncungung();
                        $listdonban = $donban->DonbanGetByNgay($tungay,$denngay);
                        $listdonnhap = $donnhap->DonnhapGetByNgay($tungay,$denngay);


                        if(count($listdonban) > 0 || count($listdonnhap) > 0){
                            $tongthu = 0;
                            $tongchi = 0;
                            foreach($listdonban as $db){
                                $tongthu += $db->TONGCONG;
                            }
                            foreach($listdonnhap as $dn){
                                $tongchi += $dn->TONGCONG;
                            }
                            $loinhuan = $tongthu - $tongchi;
                    ?>
                            <div class="table-new" style="overflow: hidden; height: 270px;">
                                <div style="text-align: center; margin: 10px 0 20px 0; color: white; font-weight: bold; font-size: 25px;">
                                    Kết Quả Thống Kê Từ <?php echo $tungay; ?> Đến <?php echo $denngay; ?>
                                </div>
                                <table class="content-table-bill-big">
                                    <thead>
                                        <tr>
                                            <th>Tổng Thu</th>
                                            <th>Tổng Chi</th>
                                            <th>Lợi Nhuận</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td style="text-align: center;"><?php echo number_format($tongthu, 0, ',', '.') . " ₫"; ?></td>
                                            <td style="text-align: center;"><?php echo number_format($tongchi, 0, ',', '.') . " ₫"; ?></td>
                                            <td style="text-align: center;"><?php echo number_format($loinhuan, 0, ',', '.') . " ₫"; ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="submit-database" style="text-align: center; margin: 20px 0px;">
                                <form class="form-classification save-thongke-sub" name="form-classification" method="post" enctype="multipart/form-data" 
                                action="./process/thongke/thongkeAct.php?reqact=addnew">
                                    <input type="date" name="tungay" value="<?php echo $tungay; ?>" style="display: none;">
                                    <input type="date" name="denngay" value="<?php echo $denngay; ?>" style="display: none;">
                                    <input type="text" name="type" value="<?php echo $type; ?>" style="display: none;">
                                    <input type="submit" style="width: 400px; height: 50px; font-size: 18px;" value="Lưu Thống Kê">
                                </form>
                            </div>
                    <?php
                        }
                        else{
                        ?>
                            <div class="table-new" style="overflow: hidden; height: 350px; display: flex; justify-content: center; align-items: center;">
                                <h2 data-text='Không có dữ liệu để thống kê trong khoảng thời gian này'>Không có dữ liệu để thống kê trong khoảng thời gian này</h2>
                            </div>
                        <?php
                        }
                    }
                }
            }
        }
    ?>
</div>