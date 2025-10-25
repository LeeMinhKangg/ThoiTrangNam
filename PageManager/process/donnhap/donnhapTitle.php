<?php 
    $k = '../../database-query/doncungungCls.php';
    $t =  './database-query/doncungungCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require $f;
    require './database-query/doncungungCTCls.php';
    require './database-query/nhacungungCls.php';
    // require './database-query/nhanvienCls.php';
    require './database-query/thueCls.php';
    require './database-query/hanghoaCls.php';
    $nhacungung = new Nhacungung();
    $getAllNCU = $nhacungung->NhacungungGetAll();
    $nhanvien = new Nhanvien();
    $getAllNV = $nhanvien->NhanvienGetAll();
    $thue = new Thue();
    $getAllThue = $thue->ThueGetAll();
    $hanghoa = new Sanpham();
    $getAllHH = $hanghoa->SanphamGetAll();
    $donnhap = new Doncungung();
    $donnhapct = new DoncungungCT();

    if(isset($_GET['iddn'])){
        $iddn = $_GET['iddn'];
        $getdn = $donnhap->DoncungungGetbyId($iddn);
        $dnctiet = $donnhapct->DoncungungCTGetbyIdDCU($iddn);
        $tongtien = 0;
        foreach($dnctiet as $l){
            $tongtien += $l->THANHTIEN;
        }
        $list_dnct = $donnhapct->DoncungungCTGetbyIdDCU($iddn);

        

        $getncu = $nhacungung->NhacungungGetbyId($getdn->ID_NCU);
        $tongtiencogg = $tongtien;

        $getthue = $thue->ThueGetbyId($getdn->ID_THUE);
        $tongtiencothue = $tongtiencogg + ($tongtien * $getthue->TYLE / 100);
        $getnv = $nhanvien->NhanvienGetbyId($getdn->ID_NV);
    }else{
        $iddn = null;
        $list_dnct = null;
    }

    $count = 0;
?>
<div class="bill">
    <!-- extra -->
    <input type="text" name="iddn" id="iddn" value="<?php echo $iddn != null ? $iddn : "" ?>" style="display: none;">
    <input type="text" name="tongcong-check" id="tongcong-check" value="<?php echo $iddn != null ? $getdn->TONGCONG : "" ?>" style="display: none;">
    <div class="top-bill">
        CHI TIẾT ĐƠN HÀNG
    </div>
    <div class="body-bill">
        <div class="toCall-update">
            <form class="form-classification" id="form-bill-top-hdn" name="form-classification" method="post" enctype="multipart/form-data" 
                        action="./process/hoadonnhap/hoadonnhapAct.php?reqact=addnew<?php echo $iddn != null ? '&iddn=' . $iddn : '' ?>">
                <div class="title-common">Thông tin chung</div>
                <div class="data-common">
                    <div class="data-common-left">
                        <table>
                            <tr>
                                <td><label for="maso">Mã hóa đơn</label></td>
                                <td><input type="text" name="maso" required id="maso" value="<?php echo $iddn != null ? $getdn->MASO : "" ?>"></td>
                            </tr>
                            <tr>
                                <td><label for="tenthue">Thuế</label></td>
                                <td>
                                    <select class="mySelect" name="tenthue" id="tenthue" style="width: 169px;">
                                    <?php
                                        if($iddn != null){
                                    ?>
                                            <option value="default" disabled>--Chọn thuế--</option>
                                            <?php 
                                                foreach($getAllThue as $t){
                                                    if($getdn->ID_THUE == $t->ID_THUE){
                                                ?>
                                                        <option value="<?php echo $t->ID_THUE; ?>" selected><?php echo $t->TENTHUE; ?></option>
                                                <?php
                                                    }
                                                    else{
                                                ?>
                                                        <option value="<?php echo $t->ID_THUE; ?>"><?php echo $t->TENTHUE; ?></option>
                                                <?php
                                                    }
                                                }
                                        }
                                        else{
                                    ?>
                                            <option value="default" selected disabled>--Chọn thuế--</option>
                                            <?php 
                                                foreach($getAllThue as $t){
                                            ?>
                                                    <option value="<?php echo $t->ID_THUE; ?>"><?php echo $t->TENTHUE; ?></option>
                                            <?php
                                                }
                                        }
                                    ?>   
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="tyle">Tỷ lệ</label></td>
                                <td><input type="text" name="tyle" id="tyle" value="<?php echo $iddn != null ? $getthue->TYLE . " %" : "" ?>" readonly></td>
                            </tr>
                        </table>
                    </div>
                    <div class="data-common-mid">
                        <table>
                            <tr>
                                <td><label for="tennhanvien">Nhân viên</label></td>
                                <td>
                                    <select class="mySelect" name="tennhanvien" id="tennhanvien" style="width: 169px;">
                                    <?php
                                        if($iddn != null){
                                    ?>
                                            <option value="default" disabled>--Chọn nhân viên--</option>
                                            <?php 
                                                foreach($getAllNV as $nv){
                                                    if($getdn->ID_NV == $nv->ID_NV){
                                                ?>
                                                        <option value="<?php echo $nv->ID_NV; ?>" selected><?php echo $nv->TENNV; ?></option>
                                                <?php
                                                    }
                                                    else{
                                                ?>
                                                        <option value="<?php echo $nv->ID_NV; ?>"><?php echo $nv->TENNV; ?></option>
                                                <?php
                                                    }
                                                }
                                        }
                                        else{
                                    ?>
                                            <option value="default" selected disabled>--Chọn nhân viên--</option>
                                            <?php 
                                                foreach($getAllNV as $nv){
                                            ?>
                                                    <option value="<?php echo $nv->ID_NV; ?>"><?php echo $nv->TENNV; ?></option>
                                            <?php
                                                }
                                        }
                                    ?>                                 
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="sodienthoai-nv">Điện thoại</label></td>
                                <td><input type="text" name="sodienthoai-nv" id="sodienthoai-nv" value="<?php echo $iddn != null ? $getnv->SDT : "" ?>" style="width: 165px; height: 21px;"></td>
                            </tr>
                            <tr>
                                <td><label for="ngaycungung">Ngày cung ứng</label></td>
                                <td><input type="date" name="ngaycungung" id="ngaycungung" value="<?php echo $iddn != null ? $getdn->NGAYCUNGUNG : "" ?>" style="width: 165px; height: 21px;"></td>
                            </tr>
                        </table>
                    </div>
                    <div class="data-common-right">
                        <table>
                            <tr>
                                <td><label for="tennhacungung">Nhà cung ứng</label></td>
                                <td>
                                    <select class="mySelect" name="tennhacungung" id="tennhacungung" style="width: 169px;">
                                    <?php
                                        if($iddn != null){
                                    ?>
                                            <option value="default" disabled>--Chọn nhà cung ứng--</option>
                                            <?php 
                                                foreach($getAllNCU as $ncu){
                                                    if($getdn->ID_NCU == $ncu->ID_NCU){
                                                ?>
                                                        <option value="<?php echo $ncu->ID_NCU; ?>" selected><?php echo $ncu->TENNCU; ?></option>
                                                <?php
                                                    }
                                                    else{
                                                ?>
                                                        <option value="<?php echo $ncu->ID_NCU; ?>"><?php echo $ncu->TENNCU; ?></option>
                                                <?php
                                                    }
                                                }
                                        }
                                        else{
                                    ?>
                                            <option value="default" selected disabled>--Chọn nhà cung ứng--</option>
                                            <?php 
                                                foreach($getAllNCU as $ncu){
                                            ?>
                                                    <option value="<?php echo $ncu->ID_NCU; ?>"><?php echo $ncu->TENNCU; ?></option>
                                            <?php
                                                }
                                        }
                                    ?>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="diachi">Địa chỉ:</label></td>
                                <td><input type="text" name="diachi" id="diachi" value="<?php echo $iddn != null ? $getncu->DIACHI : "" ?>" readonly></td>
                            </tr>
                            <tr>
                                <td><label for="sodienthoai">Điện thoại:</label></td>
                                <td><input type="text" name="sodienthoai" id="sodienthoai" value="<?php echo $iddn != null ? $getncu->SDT : "" ?>" readonly></td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="title-product">Thông tin các mặt hàng</div>
                <div class="data-product">
                    <div class="data-product-left" style="margin-left: 10px;">
                        <table>
                            <tr>
                                <td><label for="tenhang-dn">Hàng hóa</label></td>
                                <td>
                                    <select class="mySelect" name="tenhang" id="tenhang-dn" style="width: 169px;">
                                        <option value="default" selected disabled>--Chọn hàng hóa--</option>
                                        <?php 
                                            foreach($getAllHH as $hh){
                                        ?>
                                                <option value="<?php echo $hh->ID_SP; ?>"><?php echo $hh->TENSP; ?></option>
                                        <?php
                                            }
                                        ?>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="soluong">Số lượng</label></td>
                                <td><input type="number" name="soluong" id="soluong"></td>
                            </tr>
                        </table>
                    </div>
                    <div class="data-product-mid" style="margin-left: 20px;">
                        <table>
                            <tr>
                                <td><label for="donvitinh">Đơn vị tính</label></td>
                                <td><input type="text" name="donvitinh" id="donvitinh" readonly></td>
                            </tr>
                            <tr>
                                <td><label for="phanloai">Phân loại</label></td>
                                <td><input type="text" name="phanloai" id="phanloai" readonly></td>
                            </tr>
                        </table>
                    </div>
                    <div class="data-product-right" style="margin-left: 20px;">
                        <table>
                            <tr>
                                <td><label for="dongiaban">Giá nhập</label></td>
                                <td><input type="text" name="dongiaban" id="dongiaban" readonly></td>
                            </tr>
                            <tr>
                                <td><label for="thanhtien">Thành tiền</label></td>
                                <td><input type="text" name="thanhtien" id="thanhtien" readonly></td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="submit-database submit-small">
                    <input type="submit" value="Thêm">
                    <input class="reset-hdb-top" type="button" value="Tạo mới">
                </div>
            </form>
        </div>
        <form class="form-classification" name="form-classification" id="form-bill-big-import" method="post" enctype="multipart/form-data" 
                    action="./process/hoadonnhap/hoadonnhapAct.php?reqact=addnewSave<?php echo $iddn != null ? '&iddn=' . $iddn : '' ?>">
            <div class="database-product">
                <table class="content-table-bill">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên Hàng Hóa</th>
                            <th>Số Lượng</th>
                            <th>Đơn Giá</th>
                            <th>Thành Tiền</th>
                            <th>Quản Lý</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if($list_dnct != null){
                            foreach($list_dnct as $dnct){
                                $hh = $hanghoa->SanphamGetbyId($dnct->ID_SP);
                                $count++;
                        ?>
                                <tr>
                                    <td style="text-align: center;"><?php echo $count; ?></td>
                                    <td style="text-align: center;"><?php echo $hh->TENSP; ?></td>
                                    <td style="text-align: center;"><?php echo $dnct->SOLUONG; ?></td>
                                    <td style="text-align: center;"><?php echo $dnct->GIANHAP; ?></td>
                                    <td style="text-align: center;"><?php echo $dnct->THANHTIEN; ?></td>
                                    <td style="text-align: center;">
                                        <a href="./process/hoadonnhap/hoadonnhapAct.php?reqact=hoadonnhapDel&idhoadonnhap=<?php echo $dnct->ID_DCUCT; ?>">
                                            <img class="icon-table" src="./images/delete-icon.png" alt="">
                                        </a>
                                        <updatednct1 value="<?php echo $dnct->ID_DCUCT . " " . $iddn; ?>">
                                            <img class="icon-table updnct" src="./images/update-icon.png" alt="">
                                        </updatednct1>                                                                           
                                    </td>
                                </tr>
                        <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="discount">
                <div class="sum-money">
                    <label for="tongtien">Tổng tiền</label>
                    <input type="text" name="tongtien" id="tongtien" value="<?php
                        if($iddn != null){
                            echo $tongtien;
                        }
                        else{
                            echo '';
                        }
                    ?>" readonly style="width: 100px;">
                </div>
                <div class="sumtax-money">
                    <label for="sum">Tổng + Thuế</label>
                    <input type="text" name="sum" id="sum" value="<?php echo $iddn != null ? $tongtiencothue : '' ?>" readonly style="width: 100px;">
                </div>
            </div>
            <div class="submit-database submit-big">
                <input class="reset-hdn-bottom" type="button" value="Thêm Hóa Đơn">
                <input type="submit" value="Lưu Hóa Đơn">
                <input class="cancel-hdn" type="button" value="Hủy Hóa Đơn">
                <input class="close-bill-hdn" type="button" value="Đóng">
            </div> 
        </form>
    </div>
</div>
