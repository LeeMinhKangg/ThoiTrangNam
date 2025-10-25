<?php 
    $k = '../../database-query/nhanvienCls.php';
    $t =  './database-query/nhanvienCls.php';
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
    $chucvu = new Chucvu();
    $CVGetAll = $chucvu->ChucvuGetAll();
    $countSTT = 0;
?>
<div class="bill-top" style="background-color: #00b488;">
    QUẢN LÝ NHÂN VIÊN
</div>
<div class="bill-body">
    <div class="bill-title-input bill-title-input-dn">
        THÔNG TIN CHI TIẾT
    </div>
    <div class="bill-container-update">
        <form class="form-classification" id="form-nhanvien" name="form-classification" method="post" enctype="multipart/form-data" 
                    action="./process/nhanvien/nhanvienAct.php?reqact=addnew">
            <div class="info-bill-input">
                <div class="info-bill-left" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="chucvu">Chức vụ</label></td>
                            <td>
                                <select class="mySelect" name="chucvu" id="chucvu" style="width: 170px;">
                                    <?php 
                                        foreach($CVGetAll as $cv){
                                            ?>
                                                <option value="<?php echo $cv->ID_CV; ?>"><?php echo $cv->TENCV; ?></option>
                                            <?php
                                        }
                                    ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="tennhanvien">Tên nhân viên</label></td>
                            <td><input type="text" name="tennhanvien" id="tennhanvien" required></td>
                        </tr>
                        <tr>
                            <td><label for="gioitinh">Giới tính</label></td>
                            <td>
                                <select name="gioitinh" id="gioitinh" style="width: 170px; height: 24px;">
                                    <option value="nam">Nam</option>
                                    <option value="nu">Nữ</option>
                                </select>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-mid">
                    <table>
                        <tr>
                            <td><label for="ngaysinh">Ngày sinh</label></td>
                            <td><input type="date" required name="ngaysinh" id="ngaysinh" style="width: 165px; height: 20px;"></td>
                        </tr>
                        <tr>
                            <td><label for="cccd">Căn cước công dân</label></td>
                            <td><input type="text" required name="cccd" id="cccd"></td>
                        </tr>
                        <tr>
                            <td><label for="sodienthoai">Số điện thoại</label></td>
                            <td><input type="text" name="sodienthoai" required id="sodienthoai"></td>
                        </tr>
                        <tr>
                            <td><label for="diachi">Địa chỉ</label></td>
                            <td><input type="text" name="diachi" required id="diachi"></td>
                        </tr>
                    </table>
                </div>
                <div class="info-bill-right" style="display: flex; align-items: center;">
                    <table>
                        <tr>
                            <td><label for="email">Email</label></td>
                            <td><input type="email" name="email" required id="email"></td>
                        </tr>
                        <tr>
                            <td><label for="ngaybatdaulam">Ngày bắt đầu</label></td>
                            <td><input type="date" name="ngaybatdaulam" required id="ngaybatdaulam" style="width: 165px; height: 20px;"></td>
                        </tr>
                        <tr>
                            <td><label for="hinhanh">Hình ảnh</label></td>
                            <td><input type="file" name="fileimage" id="hinhanh" required></td>
                        </tr>
                    </table>
                </div>
                <div class="warning-staff">
                    <img src="./images/warning.png" alt="">
                    <div>Vui vòng chỉ nhập chữ số.</div>
                </div>
            </div>
            <div class="bill-submit-info submit-database">
                <input type="submit" value="Lưu">
                <input type="reset" value="Tạo mới">
            </div>
        </form>
    </div>  
    <div class="search-bill-big search-nhanvien" style="top: 46%;">
        <?php 
            $nhanvien = new Nhanvien();
            if(isset($_POST['search-nhanvien'])){
                $text = $_POST['search-nhanvien'];
                $list_nhanvien = $nhanvien->NhanvienSearchName($text);
                $count = count($list_nhanvien);
            }
            else{
                $list_nhanvien = $nhanvien->NhanvienGetAll();
                $count = count($list_nhanvien);
            }
        ?>
        <table>
            <tr>
                <form action="index.php?request=nhanvienView" method="post">
                    <td><label for="search-nhanvien">Tên nhân viên</label></td>
                    <td><input type="text" name="search-nhanvien" id="search-nhanvien" value="<?php echo (isset($_POST['search-nhanvien']) ? $_POST['search-nhanvien'] : "");  ?>"></td>
                    <td><input class="button-search" type="submit" value="Tìm kiếm"></td>
                </form>                  
            </tr>
            <tr>
                <td><label for="count-nhanvien">Số lượng nhân viên</label></td>
                <td><input type="text" readonly name="count-nhanvien" id="count-nhanvien" value="<?php echo $count; ?>"></td>
            </tr>
        </table>
    </div>
    <div class="table-new table-nhanvien" style="height: 290px; margin-top: 35px;">
        <?php 
            if($count > 0){
        ?>
        <table class="content-table-bill-big">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên Nhân Viên</th>
                    <th>Giới Tính</th>
                    <th>Ngày Sinh</th>
                    <th>CCCD</th>
                    <th>SĐT</th>
                    <th>Địa Chỉ</th>
                    <th>Email</th>
                    <th>Ngày Bắt Đầu</th>
                    <th>Hình Ảnh</th>
                    <th>Chức Vụ</th>
                    <th>Quản Lý</th>
                </tr>
            </thead>
            <tbody>
            <?php 
                foreach($list_nhanvien as $nv){
            ?>
                    <tr>
                        <td style="text-align: center;"><?php echo ++$countSTT; ?></td>
                        <td style="text-align: center;"><?php echo $nv->TENNV; ?></td>
                        <td style="text-align: center;">
                            <?php 
                                if($nv->GIOITINH == 1){
                                    echo "Nam";
                                }
                                else{
                                    echo "Nữ";
                                }
                            ?>
                        </td>
                        <td style="text-align: center;"><?php echo date('d/m/Y', strtotime($nv->NGAYSINH)); ?></td>
                        <td style="text-align: center;"><?php echo $nv->CCCD; ?></td>
                        <td style="text-align: center;"><?php echo $nv->SDT; ?></td>
                        <td style="text-align: center;"><?php echo $nv->DIACHI; ?></td>
                        <td style="text-align: center;"><?php echo $nv->EMAIL; ?></td>
                        <td style="text-align: center;"><?php echo date('d/m/Y', strtotime($nv->NGAYBATDAULAM)); ?></td>
                        <td class="image-center"><img class="img-table" src='data:image/png;base64,<?php echo ($nv->HINHANH); ?>'/></td>
                        <td style="text-align: center;">
                            <?php 
                                $getCV = $chucvu->ChucvuGetbyId($nv->ID_CV);
                                echo $getCV->TENCV;
                            ?>
                        </td>
                        <td style="text-align: center;">
                            <a href="./process/nhanvien/nhanvienAct.php?reqact=nhanvienDel&idnv=<?php echo $nv->ID_NV; ?>">
                                <img class="icon-table" src="./images/delete-icon.png" alt="">
                            </a>
                            <updatenv value="<?php echo $nv->ID_NV; ?>">
                                <img class="icon-table upnv" src="./images/update-icon.png" alt="">
                            </updatenv>                                                                           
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
                        <h2 data-text='Không có dữ liệu về nhân viên'>Không có dữ liệu về nhân viên</h2>
                    </div>
                <?php
            }
        ?>
    </div>
</div>