<?php 
    $k = '../../database-query/chamcongCls.php';
    $t =  './database-query/chamcongCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    if(!isset($f)){
        require $f;
    }
    require './database-query/chucvuCls.php';
    $nhanvien = new Nhanvien();
    $chucvu = new Chucvu();
    $NVGetAll = $nhanvien->NhanvienGetAll();
    $countSTT = 0;
?>
<div class="bill-top" style="background-color: #00b488;">
    CHẤM CÔNG NHÂN VIÊN
</div>
<div class="bill-body">
    <?php 
        $obj = new Chamcong();
        if(isset($_POST['nhanvien'])){
            if($_POST['nhanvien'] != "default"){
                $idnv = $_POST['nhanvien'];
                if (!empty($_POST["thang"])){
                    $thangnam = $_POST['thang'];
                    $year = substr($thangnam, 0, 4);
                    $month = substr($thangnam, 5, 2);
                    $list_chamcong = $obj->ChamCongGetbyThangNamAndIDNV($month,$year,$idnv);
                    $count = count($list_chamcong);
                }
                else{
                    $list_chamcong = $obj->ChamCongGetbyIdNV($idnv);
                    $count = count($list_chamcong);
                }
            }
            else{
                if (!empty($_POST["thang"])){
                    $thangnam = $_POST['thang'];
                    $year = substr($thangnam, 0, 4);
                    $month = substr($thangnam, 5, 2);
                    $list_chamcong = $obj->ChamCongGetbyThangNam($month,$year);
                    $count = count($list_chamcong);
                }
                else{
                    $list_chamcong = $obj->ChamCongGetAll();
                    $count = count($list_chamcong);
                }        
            }        
        }
        else{
            if(isset($_POST['thang'])){
                $thangnam = $_POST['thang'];
                $year = substr($thangnam, 0, 4);
                $month = substr($thangnam, 5, 2);
                $list_chamcong = $obj->ChamCongGetbyThangNam($month,$year);
                $count = count($list_chamcong);
            }
            else{
                $list_chamcong = $obj->ChamCongGetAll();
                $count = count($list_chamcong);
            }
        }
    ?>
    <div class="bill-title-input bill-title-input-dn">
        CHỌN ĐỂ XEM
    </div>
    <div class="bill-container-update">
        <form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
                    action="index.php?request=chamcongView">
            <div class="info-bill-input">
                <div class="info-bill-left" style="display: flex; align-items: center; justify-content: center;">
                    <table>
                        <tr>
                            <td><label for="thang">Chọn tháng</label></td>
                            <td><input type="month" style="height: 22px;" value="<?php echo isset($_POST['thang']) ? $_POST['thang'] : "" ?>" name="thang" id="thang"></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-right" style="display: flex; align-items: center; justify-content: center;">
                    <table>
                        <tr>
                            <td><label for="nhanvien">Chọn nhân viên</label></td>
                            <td>
                                <select class="mySelect" name="nhanvien" id="nhanvien" style="width: 170px;">
                                    <option value="default">Tất cả</option>
                                    <?php 
                                        if(isset($_POST['nhanvien'])){
                                            foreach($NVGetAll as $nv){   
                                                if($nv->ID_NV == $_POST['nhanvien']){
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
                                            foreach($NVGetAll as $nv){                                      
                                                ?>
                                                        <option value="<?php echo $nv->ID_NV; ?>"><?php echo $nv->TENNV; ?></option>
                                                <?php
                                                    }                        
                                        }
                                    ?> 
                                </select>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="bill-submit-info submit-database" style="display: flex; justify-content: center;">
                <input type="submit" value="Xem" style="width: 300px;">
            </div>
        </form>
    </div>  
    <div class="search-bill-big" style="top: 42%;">
        <table>
            <tr>
                <td><label for="count-chamcong">Số lượng</label></td>
                <td><input type="text" readonly name="count-chamcong" id="count-chamcong" value="<?php echo $count; ?>"></td>
            </tr>
        </table>
    </div>
    <div class="table-new" style="margin-top: 50px; height: 350px;">
        <?php 
            if($count > 0){
        ?>
        <table class="content-table-bill-big">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Nhân Viên</th>
                    <th>Chức Vụ</th>
                    <th>Tháng Năm</th>
                    <th>Số Ngày Đã Điểm Danh</th>
                    <th>Quản Lý</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    foreach($list_chamcong as $cc){
                ?>
                        <tr>
                            <td style="text-align: center;"><?php echo ++$countSTT; ?></td>
                            <td style="text-align: center;"> 
                                <?php 
                                    $getnv = $nhanvien->NhanvienGetbyId($cc->ID_NV);
                                    echo $getnv->TENNV;
                                ?>
                            </td>
                            <td style="text-align: center;">
                                <?php 
                                    $getnv = $nhanvien->NhanvienGetbyId($cc->ID_NV);
                                    $getcv = $chucvu->ChucvuGetbyId($getnv->ID_CV);
                                    echo $getcv->TENCV;
                                ?>
                            </td>
                            <td style="text-align: center;"><?php echo $cc->THANG . "-" . $cc->NAM; ?></td>
                            <td style="text-align: center;"><?php echo $cc->SONGAY; ?></td>
                            <td style="text-align: center;">
                                <a href="./process/chamcong/chamcongAct.php?reqact=chamcongDel&idcc=<?php echo $cc->ID_CC; ?>">
                                    <img class="icon-table" src="./images/delete-icon.png" alt="">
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
                        <h2 data-text='Không có dữ liệu về chấm công'>Không có dữ liệu về chấm công</h2>
                    </div>
                <?php
            }
        ?>
    </div>
</div>