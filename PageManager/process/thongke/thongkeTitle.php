<?php 
    $k = '../../database-query/thongkeCls.php';
    $t =  './database-query/thongkeCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require $f;
    require '../../database-query/congnoCls.php';
    require '../../database-query/donbanCls.php';
    require '../../database-query/donbanctCls.php';
    require '../../database-query/doncungungCls.php';
    require '../../database-query/doncungungCTCls.php';
    $thongke = new Thongke();
        if(isset($_GET['idtk'])){
            $idtk = $_GET['idtk'];
        ?>
        <div class="exit-thongke">
            <img src="./images/x.png" alt="">
        </div>
        <div class="title-thongke">CHI TIẾT THỐNG KÊ</div>
        <div class="data-thongke"></div>
        <div class="table-thongke">
            <?php 
                $idtk = $_GET['idtk'];
                $gettk = $thongke->ThongkeGetbyId($idtk);
                $tungay = $gettk->TUNGAY;
                $denngay = $gettk->DENNGAY;

                $tenthongke = $gettk->TENTHONGKE;
                if($tenthongke == 'Tất cả'){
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
                            <div style="text-align: center; margin: 0px 0 10px 0; color: black; font-weight: bold; font-size: 25px;">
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
                    <?php
                    }
                    else{
                    ?>
                        <div class="table-new" style="overflow: hidden; height: 290px; display: flex; justify-content: center; align-items: center;">
                            <h2 data-text='Không có dữ liệu để thống kê trong khoảng thời gian này'>Không có dữ liệu để thống kê trong khoảng thời gian này</h2>
                        </div>
                    <?php
                    }
                }
                else if($tenthongke == 'Tồn kho'){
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
                            <div style="text-align: center; margin: 10px 0 20px 0; color: black; font-weight: bold; font-size: 25px;">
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
                <?php
                    }
                    else{
                    ?>
                        <div class="table-new" style="overflow: hidden; height: 290px; display: flex; justify-content: center; align-items: center;">
                            <h2 data-text='Không có dữ liệu để thống kê trong khoảng thời gian này'>Không có dữ liệu để thống kê trong khoảng thời gian này</h2>
                        </div>
                    <?php
                    }
                }
                else if($tenthongke == 'Công nợ'){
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
                            <div style="text-align: center; margin: 10px 0 20px 0; color: black; font-weight: bold; font-size: 25px;">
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
                <?php
                    }
                    else{
                    ?>
                        <div class="table-new" style="overflow: hidden; height: 290px; display: flex; justify-content: center; align-items: center;">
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
                            <div style="text-align: center; margin: 10px 0 20px 0; color: black; font-weight: bold; font-size: 25px;">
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
                <?php
                    }
                    else{
                    ?>
                        <div class="table-new" style="overflow: hidden; height: 290px; display: flex; justify-content: center; align-items: center;">
                            <h2 data-text='Không có dữ liệu để thống kê trong khoảng thời gian này'>Không có dữ liệu để thống kê trong khoảng thời gian này</h2>
                        </div>
                    <?php
                    }
                }
            ?>
        </div>
    </div>
<?php
}
?>