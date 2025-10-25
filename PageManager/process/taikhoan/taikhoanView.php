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
    $u = './database-query/nhanvienCls.php';
    if(!isset($u)){
        require './database-query/nhanvienCls.php';
    }  
    // require './database-query/phanquyenCls.php';
    $nhanvien = new Nhanvien();
    $phanquyen = new Phanquyen();
    $list_nhanvien = $nhanvien->NhanvienGetAll();
    $list_phanquyen = $phanquyen->PhanquyenGetAll();
    $countSTT = 0;
?>
<div class="bill-top" style="background-color: #00b488;">
    QUẢN LÝ TÀI KHOẢN
</div>
<div class="bill-body">
    <div class="bill-title-input bill-title-input-dn">
        THÔNG TIN CHI TIẾT
    </div>
    <div class="bill-container-update">
        <form class="form-classification" id="form-taikhoan" name="form-classification" method="post" enctype="multipart/form-data" 
                    action="./process/taikhoan/taikhoanAct.php?reqact=addnew">
            <div class="info-bill-input">
                <div class="info-bill-left" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="nhanvien">Chọn nhân viên</label></td>
                            <td>
                                <select name="nhanvien" class="mySelect" id="nhanvien" style="width: 169px;">
                                    <?php 
                                        foreach($list_nhanvien as $nv){
                                    ?>
                                            <option value="<?php echo $nv->ID_NV; ?>"><?php echo $nv->TENNV; ?></option>
                                    <?php
                                        }
                                    ?>                                 
                                </select>
                            </td>                              
                        </tr>
                        <tr>
                            <td><label for="phanquyen">Chọn quyền</label></td>
                            <td>
                                <select name="phanquyen" class="mySelect" id="phanquyen" style="width: 169px;">
                                    <?php 
                                        foreach($list_phanquyen as $pq){
                                    ?>
                                            <option value="<?php echo $pq->ID_PQ; ?>"><?php echo $pq->TENQUYEN; ?></option>
                                    <?php
                                        }
                                    ?>   
                                </select>
                            </td> 
                        </tr>
                    </table>
                </div>
                <div class="info-bill-mid" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="username">Username</label></td>
                            <td><input type="text" name="username" required id="username"></td>
                        </tr>
                        <tr>
                            <td><label for="password">Password</label></td>
                            <td><input type="text" required name="password" id="password"></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-right" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="ngaycap">Ngày cấp</label></td>
                            <td><input type="date" required name="ngaycap" id="ngaycap" style="width: 165px; height: 20px;"></td>
                        </tr>
                        <tr>
                            <td><label for="trangthai">Trạng thái</label></td>
                            <td>
                                <select name="trangthai" style="width: 169px; height: 24px;" id="trangthai">
                                    <option value="consudung">Còn sử dụng</option>
                                    <option value="khongconsudung">Không còn sử dụng</option>
                                </select>
                            </td>
                        </tr> 
                    </table>
                </div>
                <!-- <div class="note-username" style="top: -4%;">              
                </div>
                <div class="arrow-username" style="top: 3px;"></div>  
                <div class="note-password" style="top: 86%;"></div>
                <div class="arrow-password" style="top: 75%;"></div>   -->
                <div class="warning-account">
                    <img src="./images/warning.png" alt="">
                    <div>Username phải từ 8 ký tự trở lên.</div>
                </div>
            </div>
            <div class="bill-submit-info submit-database">
                <input type="submit" value="Lưu">
                <input type="button" onclick="window.location.href='index.php?request=taikhoanView';" value="Tạo mới">
            </div>
        </form>
    </div>  
    <div class="search-bill-big" style="top: 42%;">
        <?php 
            $taikhoan = new Taikhoan();
            if(isset($_POST['search-taikhoan'])){
                $idnv = $_POST['search-taikhoan'];
                if($idnv != "default"){
                    $list_taikhoan = $taikhoan->TaikhoanOfNhanvien($idnv);
                    $count = count($list_taikhoan);
                }
                else{
                    $list_taikhoan = $taikhoan->TaikhoanGetAll();
                    $count = count($list_taikhoan);
                }            
            }
            else{
                $list_taikhoan = $taikhoan->TaikhoanGetAll();
                $count = count($list_taikhoan);
            }
        ?>
        <table>
            <tr>
                <form action="index.php?request=taikhoanView" method="post">
                    <td><label for="search-taikhoan">Nhân viên</label></td>
                    <td>
                        <select class="mySelect" name="search-taikhoan" id="search-taikhoan" style="width: 169px;">
                            <option value="default">Tất cả</option>
                            <?php 
                                if(isset($_POST['search-taikhoan'])){
                                    foreach($list_nhanvien as $nv){   
                                        if($nv->ID_NV == $_POST['search-taikhoan']){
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
                                    foreach($list_nhanvien as $nv){                                      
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
                <td><label for="count-taikhoan">Số lượng tài khoản</label></td>
                <td><input type="text" readonly name="count-taikhoan" id="count-taikhoan" value="<?php echo $count; ?>"></td>
            </tr>
        </table>
    </div>
    <div class="table-new" style="margin-top: 47px; height: 320px;">
        <?php 
            if($count > 0){
        ?>
        <table class="content-table-bill-big">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Nhân Viên</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>Ngày Cấp</th>
                    <th>Trạng Thái</th>
                    <th>Quyền Hạn</th>
                    <th>Quản Lý</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    foreach($list_taikhoan as $tk){
                ?>
                        <tr>
                            <td style="text-align: center;"><?php echo ++$countSTT; ?></td>
                            <td style="text-align: center;">
                                <?php 
                                    $getnhanvien = $nhanvien->NhanvienGetbyId($tk->ID_NV);
                                    echo $getnhanvien->TENNV;
                                ?>
                            </td>
                            <td style="text-align: center;"><?php echo $tk->USERNAME; ?></td>
                            <td style="text-align: center;"><?php echo $tk->PASSWORD; ?></td>
                            <td style="text-align: center;"><?php echo date('d/m/Y', strtotime($tk->NGAYCAP)); ?></td>
                            <td style="text-align: center;"><?php echo $tk->TRANGTHAI == true ? "Còn sử dụng" : "Không còn sử dụng"; ?></td>
                            <td style="text-align: center;">
                                <?php 
                                    $getphanquyen = $phanquyen->PhanquyenGetbyId($tk->ID_PQ);
                                    echo $getphanquyen->TENQUYEN;
                                ?>
                            </td>
                            <td style="text-align: center;">
                                <a href="./process/taikhoan/taikhoanAct.php?reqact=taikhoanDel&idtk=<?php echo $tk->ID_TK; ?>">
                                    <img class="icon-table" src="./images/delete-icon.png" alt="">
                                </a>
                                <updatetk value="<?php echo $tk->ID_TK; ?>">
                                    <img class="icon-table uptk" src="./images/update-icon.png" alt="">
                                </updatetk>                                                                      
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
                    <h2 data-text='Không có dữ liệu về tài khoản'>Không có dữ liệu về tài khoản</h2>
                </div>
                <?php
            }
        ?>
    </div>
</div>