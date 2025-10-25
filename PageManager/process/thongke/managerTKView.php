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
    require './database-query/congnoCls.php';
    require './database-query/donbanCls.php';
    require './database-query/donbanctCls.php';
    require './database-query/doncungungCls.php';
    require './database-query/doncungungCTCls.php';
    // require './database-query/nhanvienCls.php';
    $nhanvien = new Nhanvien();
    $getAllNV = $nhanvien->NhanvienGetAll();
    $countSTT = 0;
?>
<div class="bill-top" style="background-color: #00b488;">
    QUẢN LÝ THỐNG KÊ
</div>
<div class="bill-body">
    <div class="bill-title-input bill-title-input-dn">
        THÔNG TIN CHI TIẾT
    </div>
    <div class="bill-container-update">
        <form class="form-classification" id="form-statistics" name="form-classification" method="post" enctype="multipart/form-data" 
                    action="./process/thongke/thongkeAct.php?reqact=update">
            <div class="info-bill-input">
                <div class="info-bill-left" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="tenthongke">Tên thống kê</label></td>
                            <td><input type="text" readonly name="tenthongke" id="tenthongke" required></td>
                        </tr>
                        <tr>
                            <td><label for="ngaythongke">Ngày thống kê</label></td>
                            <td><input type="date" readonly name="ngaythongke" id="ngaythongke" style="width: 165px; height: 20px;" required></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-mid">
                    <table>
                        <tr>
                            <td><label for="tungay">Từ ngày</label></td>
                            <td><input type="date" readonly name="tungay" id="tungay" style="width: 165px; height: 20px;" required></td>
                        </tr>
                        <tr>
                            <td><label for="denngay">Đến ngày</label></td>
                            <td><input type="date" readonly name="denngay" id="denngay" style="width: 165px; height: 20px;" required></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-right" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="songayhoatdong">Số ngày hoạt động</label></td>
                            <td><input type="text" readonly name="songayhoatdong" id="songayhoatdong" required></td>
                        </tr>
                        <tr>
                            <td><label for="nhanvien">Nhân viên</label></td>
                            <td><input type="text" readonly name="nhanvien" id="nhanvien" required></td>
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
    <div class="search-bill-big" style="top: 41%;">
        <?php 
            $thongke = new Thongke();
            if(isset($_POST['search-thongke'])){
                if($_POST['search-thongke'] == "default"){
                    $list_thongke = $thongke->thongkeGetAll();
                    $count = count($list_thongke);
                }
                else{
                    $idnv = $_POST['search-thongke'];
                    $list_thongke = $thongke->ThongkeGetbyIdNhanvien($idnv);
                    $count = count($list_thongke);   
                }    
            }
            else{
                $list_thongke = $thongke->thongkeGetAll();
                $count = count($list_thongke);
            }
        ?>
        <table>
            <tr>
                <form action="index.php?request=managerTKView" method="post">
                    <td><label for="search-thongke">Nhân viên</label></td>
                    <td>
                        <select class="mySelect" name="search-thongke" id="search-thongke" style="width: 169px;">
                            <option value="default">All</option>
                            <?php 
                                if(isset($_POST['search-thongke'])){
                                    foreach($getAllNV as $nv){   
                                        if($nv->ID_NV == $_POST['search-thongke']){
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
                <td><label for="count-thongke">Số lượng thống kê</label></td>
                <td><input type="text" readonly name="count-thongke" id="count-thongke" value="<?php echo $count; ?>"></td>
            </tr>
        </table>
    </div>
    <div class="table-new" style="margin-top: 50px; height: 325px;">
        <?php 
            if($count > 0){
        ?>
        <table class="content-table-bill-big">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên Thống Kê</th>
                    <th>Ngày Thống Kê</th>
                    <th>Từ Ngày</th>
                    <th>Đến Ngày</th>
                    <th>Số Ngày</th>
                    <th>Nhân Viên</th>
                    <th>Quản Lý</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    foreach($list_thongke as $tk){
                ?>
                        <tr>
                            <td style="text-align: center;"><?php echo ++$countSTT; ?></td>
                            <td style="text-align: center;"><?php echo $tk->TENTHONGKE; ?></td>
                            <td style="text-align: center;"><?php echo date('d/m/Y', strtotime($tk->NGAYTK)); ?></td>
                            <td style="text-align: center;"><?php echo date('d/m/Y', strtotime($tk->TUNGAY)); ?></td>
                            <td style="text-align: center;"><?php echo date('d/m/Y', strtotime($tk->DENNGAY)); ?></td>
                            <td style="text-align: center;"><?php echo $tk->SONGAYHOATDONG; ?></td>
                            <td style="text-align: center;">
                                <?php  
                                    $getnv = $nhanvien->NhanvienGetbyId($tk->ID_NV);
                                    echo $getnv->TENNV;
                                ?>
                            </td>
                            <td style="text-align: center;">
                                <titletke value="<?php echo $tk->ID_THONGKE; ?>">
                                    <img class="icon-table" src="./images/detail.png" alt="">
                                </titletke>    
                                <a href="./process/thongke/thongkeAct.php?reqact=thongkeDel&idtk=<?php echo $tk->ID_THONGKE; ?>">
                                    <img class="icon-table" src="./images/delete-icon.png" alt="">
                                </a>
                                <updatetke value="<?php echo $tk->ID_THONGKE; ?>">
                                    <img class="icon-table uptke" src="./images/update-icon.png" alt="">
                                </updatetke>                                                                                                                                                  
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
                    <h2 data-text='Không có dữ liệu về thống kê'>Không có dữ liệu về thống kê</h2>
                </div>
                <?php
            }
        ?>
    </div>

    <div class="title-statistics">
    </div>
</div>