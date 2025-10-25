<?php 
    require '../../database-query/donbanCls.php';
    require '../../database-query/donbanctCls.php';
    require '../../database-query/nhanvienCls.php';
    require '../../database-query/hanghoaCls.php';
    require '../../database-query/dongiabanCls.php';
    require '../../database-query/khachhangCls.php';
    $hanghoa = new Sanpham();
    $nhanvien = new Nhanvien();
    $donban = new Donban();
    $donbanct = new DonbanCT();
    $dongiaban = new Dongiaban();
    $khachhang = new Khachhang();
    $iddb = $_GET['iddb'];
    // $iddb = 34;
    $getdb = $donban->DonbanGetbyId($iddb);
    $getdbct = $donbanct->DonbanCTGetbyIDDonban($iddb);
    $getkh = $khachhang->KhachhangGetbyId($getdb->ID_KH);
    $count = 0;
    $sum = 0;

    $currentDate = date("Y-m-d"); 
    $month = date("m", strtotime($currentDate)); 
    $year = date("Y", strtotime($currentDate)); 
    $day = date("d", strtotime($currentDate)); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href= "../../styles/style-bill-print.css">
    <link rel="shortcut icon" href="../../images/icon-shop.png">
    <title>In Hóa Đơn</title>
</head>
<body>
    <div class="page">
        <div class="top">
            <div class="top-left">
                <div class="name-store">
                    <div class="logo">
                        <img src="../../images/LOGO-WEB.png" alt="">
                    </div>
                    <div class="name-company">
                        <div class="name">DOUBLE K</div>
                        <div class="expert">CHUYÊN: THỜI TRANG NAM, CÁC THƯƠNG HIỆU NỔI TIẾNG</div>
                    </div>
                </div>
                <div class="info">
                    <div class="info-address">ĐC: Trần Chiên - Cái Răng - Cần Thơ</div>
                    <div class="info-phone">ĐT: 0365907475</div>
                    <div class="info-business">ĐKKD: 0976283123 - KT: 0956745243</div>
                </div>
            </div>
            <div class="top-right">
                <div class="name-bill">HÓA ĐƠN BÁN HÀNG THỜI TRANG NAM</div>
                <div class="bill-expert">
                    <p>MUA - BÁN - SỬA CHỮA</p>
                    <p>CUNG CẤP PHỤ KIỆN THỜI TRANG NAM</p>
                    <p>DỊCH VỤ TƯ VẤN THỜI TRANG</p>
                    <p>PHỤC VỤ CHO MỌI NGƯỜI ĐÀN ÔNG</p>
                </div>
            </div>
        </div>
        <div class="body">
            <div class="code-bill">
                Mã hóa đơn: <span style="font-style: italic; font-weight: bold;"> <?php echo $getdb->MASO; ?> </span>
            </div>
            <div class="name-customer">
                Tên khách hàng: <span style="font-style: italic; font-weight: bold;"> <?php echo $getkh->TENKH; ?> </span>
            </div>
            <div class="address-customer">
                Địa chỉ: <span style="font-style: italic; font-weight: bold;"> <?php echo $getkh->DIACHI; ?> </span>
            </div>
            <div class="table" style="margin-top: 20px;">
                <table>
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th style="width: 40%;">Tên hàng</th>
                            <th>Số lượng</th>
                            <th>Đơn giá</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            foreach($getdbct as $dbct){
                                $count++;
                        ?>
                            <tr style="height: 30px;">
                                <td><?php echo $count; ?></td>
                                <td>
                                    <?php
                                        $gethh = $hanghoa->SanphamGetbyId($dbct->ID_SP);
                                        echo $gethh->TENSP;
                                    ?>
                                </td>
                                <td>
                                    <?php echo $dbct->SOLUONG; ?>
                                </td>
                                <td>
                                    <?php
                                        $getdgb = $dongiaban->DongiabanGetbyIdHangHoa($dbct->ID_SP);
                                        echo $getdgb->GIATIEN . " đồng";
                                    ?>
                                </td>
                                <td>
                                    <?php
                                        $sum += $dbct->THANHTIEN;
                                        echo $dbct->THANHTIEN . " đồng";
                                    ?>
                                </td>
                            </tr>
                        <?php
                            }
                        ?>
                        
                        <tr style="height: 50px;">
                            <td><?php echo $count+1; ?></td>
                            <td colspan="3" style="text-align: center; font-weight: bold;">TỔNG CỘNG</td>
                            <td><?php echo $sum . " đồng"; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="discount-tax-sum">
                <div class="discount"></div>
                <div class="tax"></div>
                <div class="sum"></div>
            </div>
            <div class="text-money" style="margin-top: 10px;">
                Bằng chữ:
            </div>
            <div class="sign">
                
            </div>
        </div>
    </div>
</body>
</html>