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
        <form class="form-classification" id="form-thongkeEx" name="form-classification" method="post" enctype="multipart/form-data" 
                    action="index.php?request=thongkeView&check=true">
            <div class="info-bill-input">
                <div class="info-bill-left" style="display: flex; justify-content: center;">
                    <table>
                        <tr>
                            <td><label for="tungay">Từ ngày</label></td>
                            <td><input type="date" value="<?php echo isset($_POST['tungay']) ? $_POST['tungay'] : ""; ?>" required name="tungay" id="tungay" style="width: 170px; height: 30px; font-size: 16px;"></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-mid" style="display: flex; justify-content: center;">
                    <table>
                        <tr>
                            <td><label for="denngay">Đến ngày</label></td>
                            <td><input type="date" value="<?php echo isset($_POST['denngay']) ? $_POST['denngay'] : ""; ?>" required name="denngay" id="denngay" style="width: 170px; height: 30px; font-size: 16px;"></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-right" style="display: flex; justify-content: center;">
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
                                <div style="display: flex;">
                                    <div style="flex: 1;">
                                        <div style="text-align: center; font-size: 20px; font-style: italic;">Tồn Kho</div>
                                        <div style="height: 180px; display: flex; justify-content: center;">
                                            <canvas id="myPieChart" width="400" height="400"></canvas>      
                                            <?php
                                                echo '<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>'; 
                                                echo '<script>';
                                                echo "var ctx = document.getElementById('myPieChart').getContext('2d');";
                                                echo "var myPieChart = new Chart(ctx, {";
                                                echo "type: 'pie',"; 
                                                echo "data: {";
                                                echo "labels: ['Số Lượng Bán', 'Số Lượng Tồn'],";
                                                echo "datasets: [{";
                                                echo "label: 'Số lượng',";
                                                echo "data: [" . $soluongban . "," . $tonkho ."],"; 
                                                echo "backgroundColor: [";
                                                echo "'rgb(255, 99, 132)',";
                                                echo "'rgb(54, 162, 235)'";
                                                echo "],";
                                                echo "hoverOffset: 4"; 
                                                echo "}]";
                                                echo "}";
                                                echo "});";
                                                echo '</script>';
                                            ?>                                 
                                        </div>                                   
                                    </div>
                                    <div style="flex: 1;">
                                        <div style="text-align: center; font-size: 20px; font-style: italic;">Công Nợ</div>
                                        <div style="height: 180px; display: flex; justify-content: center;">
                                            <canvas id="myPieChart1" width="400" height="400"></canvas>      
                                            <?php
                                                echo '<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>'; 
                                                echo '<script>';
                                                echo "var ctx = document.getElementById('myPieChart1').getContext('2d');";
                                                echo "var myPieChart = new Chart(ctx, {";
                                                echo "type: 'pie',"; 
                                                echo "data: {";
                                                echo "labels: ['Số Tiền Trả', 'Số Còn Nợ'],";
                                                echo "datasets: [{";
                                                echo "label: 'Số tiền',";
                                                echo "data: [" . $tongtientra . "," . $conlai ."],"; 
                                                echo "backgroundColor: [";
                                                echo "'rgb(255, 99, 132)',";
                                                echo "'rgb(54, 162, 235)'";
                                                echo "],";
                                                echo "hoverOffset: 4"; 
                                                echo "}]";
                                                echo "}";
                                                echo "});";
                                                echo '</script>';
                                            ?>                                 
                                        </div>    
                                    </div>
                                    <div style="flex: 1;">
                                        <div style="text-align: center; font-size: 20px; font-style: italic;">Doanh Thu</div>
                                        <div style="height: 180px; display: flex; justify-content: center;">
                                            <canvas id="myPieChart2" width="400" height="400"></canvas>      
                                            <?php
                                                echo '<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>'; 
                                                echo '<script>';
                                                echo "var ctx = document.getElementById('myPieChart2').getContext('2d');";
                                                echo "var myPieChart = new Chart(ctx, {";
                                                echo "type: 'pie',"; 
                                                echo "data: {";
                                                echo "labels: ['Số Tiền Chi', 'Số Tiền Lãi'],";
                                                echo "datasets: [{";
                                                echo "label: 'Số tiền',";
                                                echo "data: [" . $tongchi . "," . $loinhuan ."],"; 
                                                echo "backgroundColor: [";
                                                echo "'rgb(255, 99, 132)',";
                                                echo "'rgb(54, 162, 235)'";
                                                echo "],";
                                                echo "hoverOffset: 4"; 
                                                echo "}]";
                                                echo "}";
                                                echo "});";
                                                echo '</script>';
                                            ?>                                 
                                        </div>    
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
                                <div style="text-align: center; font-size: 20px; font-style: italic;">Tồn Kho</div>
                                <div style="height: 180px; display: flex; justify-content: center;">
                                    <canvas id="myPieChart" width="400" height="400"></canvas>      
                                    <?php
                                        echo '<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>'; 
                                        echo '<script>';
                                        echo "var ctx = document.getElementById('myPieChart').getContext('2d');";
                                        echo "var myPieChart = new Chart(ctx, {";
                                        echo "type: 'pie',"; 
                                        echo "data: {";
                                        echo "labels: ['Số Lượng Bán', 'Số Lượng Tồn'],";
                                        echo "datasets: [{";
                                        echo "label: 'Số lượng',";
                                        echo "data: [" . $soluongban . "," . $conlai ."],"; 
                                        echo "backgroundColor: [";
                                        echo "'rgb(255, 99, 132)',";
                                        echo "'rgb(54, 162, 235)'";
                                        echo "],";
                                        echo "hoverOffset: 4"; 
                                        echo "}]";
                                        echo "}";
                                        echo "});";
                                        echo '</script>';
                                    ?>                                 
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
                                <div style="text-align: center; font-size: 20px; font-style: italic;">Công Nợ</div>
                                <div style="height: 180px; display: flex; justify-content: center;">
                                    <canvas id="myPieChart1" width="400" height="400"></canvas>      
                                    <?php
                                        echo '<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>'; 
                                        echo '<script>';
                                        echo "var ctx = document.getElementById('myPieChart1').getContext('2d');";
                                        echo "var myPieChart = new Chart(ctx, {";
                                        echo "type: 'pie',"; 
                                        echo "data: {";
                                        echo "labels: ['Số Tiền Trả', 'Số Còn Nợ'],";
                                        echo "datasets: [{";
                                        echo "label: 'Số tiền',";
                                        echo "data: [" . $tongtientra . "," . $conlai ."],"; 
                                        echo "backgroundColor: [";
                                        echo "'rgb(255, 99, 132)',";
                                        echo "'rgb(54, 162, 235)'";
                                        echo "],";
                                        echo "hoverOffset: 4"; 
                                        echo "}]";
                                        echo "}";
                                        echo "});";
                                        echo '</script>';
                                    ?>                                 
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
                                <div style="text-align: center; font-size: 20px; font-style: italic;">Doanh Thu</div>
                                <div style="height: 180px; display: flex; justify-content: center;">
                                    <canvas id="myPieChart2" width="400" height="400"></canvas>      
                                    <?php
                                        echo '<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>'; 
                                        echo '<script>';
                                        echo "var ctx = document.getElementById('myPieChart2').getContext('2d');";
                                        echo "var myPieChart = new Chart(ctx, {";
                                        echo "type: 'pie',"; 
                                        echo "data: {";
                                        echo "labels: ['Số Tiền Chi', 'Số Tiền Lãi'],";
                                        echo "datasets: [{";
                                        echo "label: 'Số tiền',";
                                        echo "data: [" . $tongchi . "," . $loinhuan ."],"; 
                                        echo "backgroundColor: [";
                                        echo "'rgb(255, 99, 132)',";
                                        echo "'rgb(54, 162, 235)'";
                                        echo "],";
                                        echo "hoverOffset: 4"; 
                                        echo "}]";
                                        echo "}";
                                        echo "});";
                                        echo '</script>';
                                    ?>                                 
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
                }
            }
        }
    ?>
</div>