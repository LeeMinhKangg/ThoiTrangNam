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
    require './database-query/thueCls.php';
    $u = './database-query/nhanvienCls.php';
    if(!isset($u)){
        require './database-query/nhanvienCls.php';
    } 
    $nhacungung = new Nhacungung();
    $nhanvien = new Nhanvien();
    $thue = new Thue();
    $donnhap = new Doncungung();
    $getAllNCU = $nhacungung->NhacungungGetAll();
    $getAllNV = $nhanvien->NhanvienGetAll();
    $getAllThue = $thue->ThueGetAll();
    $countSTT = 0;
?>
<div class="bill-top" style="background-color: #3399FF;">
    QUẢN LÝ ĐƠN NHẬP
</div>
<div class="bill-body">
    <div class="bill-title-input bill-title-input-dn">
        THÔNG TIN CHI TIẾT
    </div>
    <div class="bill-container-update">
        <form class="form-classification" id="addnew-bill" name="form-classification" method="post" enctype="multipart/form-data" 
                    action="./process/donban/donbanAct.php?reqact=addnew">
            <div class="info-bill-input">
                <div class="info-bill-left">
                    <table>
                        <tr>
                            <td><label for="nhacungung">Nhà cung ứng</label></td>
                            <td>
                                <select class="mySelect" name="nhacungung" id="nhacungung" disabled style="width: 169px;">
                                    <option value="default" selected disabled>--Chọn nhà cung ứng--</option>
                                    <?php 
                                        foreach($getAllNCU as $ncu){
                                    ?>
                                            <option value="<?php echo $ncu->ID_NCU; ?>"><?php echo $ncu->TENNCU; ?></option>
                                    <?php
                                        }
                                    ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="diachi">Địa chỉ</label></td>
                            <td><input type="text" name="diachi" id="diachi" readonly></td>
                        </tr>
                        <tr>
                            <td><label for="ngaycungung">Ngày cung ứng</label></td>
                            <td><input type="date" name="ngaycungung" id="ngaycungung" readonly style="width: 165px;"></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-mid">
                    <table>
                        <tr>
                            <td><label for="nhanvien">Nhân viên</label></td>
                            <td>
                                <select class="mySelect" name="nhanvien" disabled id="nhanvien" style="width: 169px;">
                                    <option value="default" selected>--Chọn nhân viên--</option>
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
                            <td><label for="tongtienhang">Tổng tiền hàng</label></td>
                            <td><input type="text" name="tongtienhang" readonly id="tongtienhang"></td>
                        </tr> 
                        <tr>
                            <td><label for="tongcong">Tổng cộng</label></td>
                            <td><input type="text" name="tongcong" readonly id="tongcong"></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-right">
                    <table>
                        <tr>
                            <td><label for="maso">Mã hóa đơn</label></td>
                            <td><input type="text" readonly name="maso" id="maso"></td>
                        </tr>
                        <tr>
                            <td><label for="thue">Thuế</label></td>
                            <td>
                                <select class="mySelect" name="thue" id="thue" disabled style="width: 169px;">
                                    <option value="default" selected>--Chọn thuế--</option>
                                    <?php 
                                        foreach($getAllThue as $t){
                                    ?>
                                            <option value="<?php echo $t->ID_THUE; ?>"><?php echo $t->TENTHUE; ?></option>
                                    <?php
                                        }
                                    ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="tienthue">Tiền thuế</label></td>
                            <td><input type="text" name="tienthue" readonly id="tienthue"></td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="bill-submit-info submit-database">
                <input type="submit" value="Cập nhật">
                <input type="reset" value="Hủy cập nhật">
                <input class="create-bill-import" type="button" value="Lập hóa đơn">
            </div>
        </form>
    </div>  
    <div class="search-bill-big" style="top: 45%;">
        <?php 
            if(isset($_POST['search-donnhap'])){
                $idncu = $_POST['search-donnhap'];
                if($idncu != "default"){
                    $list_donnhap = $donnhap->DonnhapSearchByNhacungung($idncu);
                    $count = count($list_donnhap);
                }
                else{
                    $list_donnhap = $donnhap->DoncungungGetAll();
                    $count = count($list_donnhap);
                }            
            }
            else{
                $list_donnhap = $donnhap->DoncungungGetAll();
                $count = count($list_donnhap);
            }
        ?>
        <table>
            <tr>
                <form action="index.php?request=donnhapView" method="post">
                    <td><label for="search-donnhap">Chọn nhà cung ứng</label></td>
                    <td>
                        <select class="mySelect" name="search-donnhap" id="search-donnhap" style="width: 169px;">
                            <option value="default">All</option>
                            <?php 
                                if(isset($_POST['search-donnhap'])){
                                    foreach($getAllNCU as $ncu){   
                                        if($ncu->ID_NCU == $_POST['search-donnhap']){
                                    ?>
                                            <option value="<?php echo $ncu->ID_NCU; ?>" selected><?php echo $ncu->TENNCU; ?></option>
                                    <?php
                                        }else{
                                    ?>
                                            <option value="<?php echo $ncu->ID_NCU; ?>"><?php echo $ncu->TENNCU; ?></option>
                                    <?php
                                        }                                     
                                    }
                                }
                                else{
                                    foreach($getAllNCU as $ncu){                                      
                                        ?>
                                                <option value="<?php echo $ncu->ID_NCU; ?>"><?php echo $ncu->TENNCU; ?></option>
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
                <td><label for="count-donnhap">Số lượng đơn nhập</label></td>
                <td><input type="text" name="count-donnhap" readonly id="count-donnhap" value="<?php echo $count; ?>"></td>
            </tr>
        </table>
    </div>
    <div class="table-bill-big" style="margin-top: 46px; height: 300px;">
        <?php 
            if($count > 0){
        ?>
        <table class="content-table-bill-big">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã Hóa Đơn</th>
                    <th>Nhà Cung Ứng</th>
                    <th>Nhân Viên</th>
                    <th>Ngày Cung Ứng</th>
                    <th>Tổng Tiền Hàng</th>
                    <th>Thuế</th>
                    <th>Tổng Cộng</th>
                    <th>Quản Lý</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    foreach($list_donnhap as $dn){
                ?>
                        <tr>
                            <td style="text-align: center;"><?php echo ++$countSTT; ?></td>
                            <td style="text-align: center;"><?php echo $dn->MASO; ?></td>
                            <td style="text-align: center;">
                                <?php 
                                    $getNCU = $nhacungung->NhacungungGetbyId($dn->ID_NCU);
                                    echo $getNCU->TENNCU;
                                ?>
                            </td>
                            <td style="text-align: center;">
                                <?php 
                                    $getNV = $nhanvien->NhanvienGetbyId($dn->ID_NV);
                                    echo $getNV->TENNV;
                                ?>
                            </td>
                            <td style="text-align: center;"><?php echo date('d/m/Y', strtotime($dn->NGAYCUNGUNG)); ?></td>
                            <td style="text-align: center;">
                                <?php echo number_format($dn->TONGTIENHANG, 0, ',', '.') . " ₫"; ?>
                            </td>
                            <td style="text-align: center;">
                                <?php 
                                    $getThue = $thue->ThueGetbyId($dn->ID_THUE);
                                    echo $getThue->TENTHUE . " (" . $getThue->TYLE . "%)";
                                ?>
                            </td>
                            <td style="text-align: center;">
                                <?php echo number_format($dn->TONGCONG, 0, ',', '.') . " ₫"; ?>
                            </td>
                            <td style="text-align: center;">
                                <a href="./process/donnhap/donnhapAct.php?reqact=donnhapDel&iddn=<?php echo $dn->ID_DCU; ?>">
                                    <img class="icon-table" src="./images/delete-icon.png" alt="">
                                </a>
                                <updatedn value="<?php echo $dn->ID_DCU; ?>">
                                    <img class="icon-table updn" src="./images/update-icon.png" alt="">
                                </updatedn>  
                                <a href="index.php?request=donnhapTitle&iddn=<?php echo $dn->ID_DCU; ?>">
                                    <img class="icon-table" src="./images/detail.png" alt="">
                                </a>                                                                         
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
                    <h2 data-text='Không có dữ liệu về đơn nhập'>Không có dữ liệu về đơn nhập</h2>
                </div>
                <?php
            }
        ?>
    </div>
</div>