<?php 
    $k = '../../database-query/hanghoaCls.php';
    $t =  './database-query/hanghoaCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require $f;
    require './database-query/phanloaiCls.php';
    require './database-query/thuonghieuCls.php';
    require './database-query/dongiabanCls.php';
    require './database-query/hanghoaThuoctinhCls.php';
    require './database-query/giamgiaCls.php';
    require './database-query/sanphamGiamgiaCls.php';
    $hanghoathuoctinh = new HanghoaTT();
    $phanloai = new Phanloai();
    $thuonghieu = new Thuonghieu();
    $dongiaban = new Dongiaban();
    $giamgia = new Giamgia();
    $sanphamgiamgia = new SanphamGG();
    $obj_phanloai = $phanloai->PhanloaiGetAll();
    $obj_thuonghieu = $thuonghieu->ThuonghieuGetAll();
    $obj_giamgia = $giamgia->GiamgiaGetAll();
    $countSTT = 0;
?>
<div class="bill-top" style="background-color: #00b488;">
    QUẢN LÝ HÀNG HÓA 
</div>
<div class="bill-body" style="position: relative;">
    <div class="bill-title-input bill-title-input-dn">
        THÔNG TIN CHI TIẾT
    </div>
    <div class="bill-container-update">
        <form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
                    action="./process/hanghoa/hanghoaAct.php?reqact=addnew">
            <div class="info-bill-input">
                <div class="info-bill-left" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="phanloai">Chọn phân loại</label></td>
                            <td>
                                <select name="selectPL" class="mySelect" id="phanloai" style="width: 169px;">
                                    <?php 
                                        foreach($obj_phanloai as $pl){
                                    ?>
                                            <option value="<?php echo $pl->ID_PL; ?>"><?php echo $pl->TENPL; ?></option>
                                    <?php
                                        }
                                    ?>                                 
                                </select>
                            </td>                              
                        </tr>
                        <tr>
                            <td><label for="tenhanghoa">Tên hàng hóa</label></td>
                            <td><input required type="text" name="tenhanghoa" id="tenhanghoa"></td>
                        </tr>
                        <tr>
                            <td><label for="donvitinh">Đơn vị tính</label></td>
                            <td><input required type="text" name="donvitinh" id="donvitinh"></td>
                        </tr>
                        <tr>
                            <td><label for="gianhap">Giá nhập</label></td>
                            <td><input required type="number" name="gianhap" id="gianhap"></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-mid" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="thuonghieu">Chọn thương hiệu</label></td>
                            <td>
                                <select name="selectTH" class="mySelect" id="thuonghieu" style="width: 169px;">
                                    <?php 
                                        foreach($obj_thuonghieu as $th){
                                    ?>
                                            <option value="<?php echo $th->ID_TH; ?>"><?php echo $th->TENTH; ?></option>
                                    <?php
                                        }
                                    ?>   
                                </select>
                            </td> 
                        </tr>
                        <tr>
                            <td><label for="soluong">Số lượng</label></td>
                            <td><input required type="number" name="soluong" id="soluong"></td>
                        </tr>
                        <tr>
                            <td><label for="giatien">Giá bán</label></td>
                            <td><input required type="number" name="giatien" id="giatien"></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-right" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="giamgia">Chọn giảm giá</label></td>
                            <td>
                                <select name="selectGG" class="mySelect" id="giamgia" style="width: 169px;">
                                    <option value="default">KHÔNG GIẢM GIÁ</option>
                                    <?php 
                                        foreach($obj_giamgia as $gg){
                                    ?>
                                            <option value="<?php echo $gg->ID_GG; ?>"><?php echo $gg->TENGIAMGIA; ?></option>
                                    <?php
                                        }
                                    ?>                                 
                                </select>
                            </td>                              
                        </tr>
                        <tr>
                            <td><label for="tungay">Từ ngày</label></td>
                            <td><input required type="date" name="tungay" id="tungay" style="width:165px; height: 20px;"></td>
                        </tr>
                        <tr>
                            <td><label for="trangthai">Trạng thái</label></td>
                            <td>
                                <select name="trangthai" id="trangthai" style="width:168px; height: 24px;">
                                    <option value="conapdung">Còn áp dụng</option>
                                    <option value="khongconapdung">Không còn áp dụng</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="hinhanh">Hình ảnh</label></td>
                            <td><input required type="file" name="fileimage" id="hinhanh"></td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="bill-submit-info submit-database">
                <input type="submit" value="Lưu">
                <input type="reset" value="Tạo mới">
            </div>
        </form>
    </div>  
    <div class="search-bill-big search-hanghoa" style="top: 32%;">
        <?php 
            $obj = new Sanpham();
            if(isset($_POST['search-hanghoa'])){
                $text = $_POST['search-hanghoa'];
                $list_hanghoa = $obj->SanphamSearchName($text);
                $count = count($list_hanghoa);
            }
            else{
                $list_hanghoa = $obj->SanphamGetAll();
                $count = count($list_hanghoa);
            }
        ?>
        <table>
            <tr>
                <form action="index.php?request=hanghoaView" method="post">
                    <td><label for="search-hanghoa">Tên hàng hóa</label></td>
                    <td><input type="text" name="search-hanghoa" id="search-hanghoa" value="<?php echo (isset($_POST['search-hanghoa']) ? $_POST['search-hanghoa'] : "");  ?>"></td>
                    <td><input class="button-search" type="submit" value="Tìm kiếm"></td>
                </form>                  
            </tr>
            <tr>
                <td><label for="count-hanghoa">Số lượng hàng hóa</label></td>
                <td><input type="text" readonly name="count-hanghoa" id="count-hanghoa" value="<?php echo $count; ?>"></td>
            </tr>
        </table>
    </div>
    <div class="table-new table-hanghoa" style="height: 285px; margin-top: 40px;">
        <?php 
            if($count > 0){
        ?>
        <table class="content-table-bill-big">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên Hàng Hóa</th>            
                    <th>Số Lượng</th>
                    <th>Đơn Vị Tính</th>
                    <th>Phân Loại</th>
                    <th>Thương Hiệu</th>
                    <th>Hình Ảnh</th>
                    <th>Giá Nhập</th>
                    <th>Giá Bán</th>
                    <th>Từ Ngày</th>
                    <th>Trạng Thái</th>
                    <th>Giảm Giá</th>
                    <th>Quản Lý</th>
                </tr>
            </thead>
            <tbody>
            <?php 
                foreach($list_hanghoa as $sp){
                    $dgb = $dongiaban->DongiabanGetbyIdHangHoa($sp->ID_SP);
                    $hhtt = $hanghoathuoctinh->HanghoaTTGetByIDSP($sp->ID_SP);
                    $getgg = $giamgia->GiamgiaGetbyId($sp->ID_GG);
            ?>
                    <tr>
                        <td style="text-align: center; ">
                            <?php echo ++$countSTT; ?>
                            
                        </td>
                        <td style="text-align: center; position: relative;">
                            <?php echo $sp->TENSP; 
                                if($hhtt == null){
                            ?>
                                    <div class = "enter-detail">Dữ liệu chưa hoàn thành vui lòng 
                                        <button class="button-enter" value="<?php echo $sp->ID_SP; ?>">Nhập Dữ Liệu</button>
                                    </div>
                            <?php
                                }
                            ?>
                        </td>
                        <td style="text-align: center;"><?php echo $sp->SOLUONG; ?></td>
                        <td style="text-align: center;"><?php echo $sp->DONVITINH; ?></td>                
                        <td style="text-align: center;">
                            <?php 
                                $pl = $phanloai->PhanloaiGetbyId($sp->ID_PL);
                                echo $pl->TENPL;
                            ?>
                        </td>
                        <td style="text-align: center;">
                            <?php 
                                $th = $thuonghieu->ThuonghieuGetbyId($sp->ID_TH);
                                echo $th->TENTH;
                            ?>
                        </td>
                        <td class="image-center"><img class="img-table" src='data:image/png;base64,<?php echo ($sp->HINHANH); ?>'/></td>
                        <td style="text-align: center;"><?php echo number_format($sp->GIANHAP, 0, ',', '.') . " ₫"; ?></td>
                        <td style="text-align: center;"><?php echo number_format($dgb->GIATIEN, 0, ',', '.') . " ₫"; ?></td>
                        <td style="text-align: center;"><?php echo date('d/m/Y', strtotime($dgb->TUNGAY)); ?></td>
                        <td style="text-align: center;">
                            <?php 
                                if($dgb->TRANGTHAI == 1){
                                    echo "Còn áp dụng";
                                }
                                else{
                                    echo "Không còn áp dụng";
                                }
                            ?>
                        </td>
                        <td style="text-align: center;">
                            <?php echo $getgg != null ?  $getgg->TENGIAMGIA . " (" . $getgg->TYLE . "%)" : "Không giảm giá"; ?>
                        </td>
                        <td style="text-align: center;">
                            <a href="./process/hanghoa/hanghoaAct.php?reqact=hanghoaDel&idhh=<?php echo $sp->ID_SP; ?>">
                                <img class="icon-table" src="./images/delete-icon.png" alt="">
                            </a>                                          
                            <updatehh value="<?php echo $sp->ID_SP; ?>">
                                <img class="icon-table uphh" src="./images/update-icon.png" alt="">
                            </updatehh> 
                            <detailProduct value="<?php echo $hhtt != null ? $sp->ID_SP : ""; ?>">
                                <img class="icon-table detailhh" src="./images/detail-product.png" alt="">
                            </detailProduct>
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
                        <h2 data-text='Không có dữ liệu về hàng hóa'>Không có dữ liệu về hàng hóa</h2>
                    </div>
                <?php
            }
        ?>
    </div>
    <div class="attribute">
        
    </div>
</div>