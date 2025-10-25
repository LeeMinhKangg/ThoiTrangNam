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
?>
<div class="database-top">
    QUẢN LÝ NHÂN VIÊN
</div>
<div class="database-body">
    <div class="body-left">
        <div class="title-data">
            THÔNG TIN CHI TIẾT
        </div>
        <div class="input-data">
            <form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
                action="./process/nhanvien/nhanvienAct.php?reqact=addnew">
                <div class="table-input">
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
                            <td><label for="tennhanvien">Tên nhân viên:</label></td>
                            <td><input type="text" name="tennhanvien" id="tennhanvien" required></td>
                        </tr>
                        <tr>
                            <td><label for="gioitinh">Giới tính:</label></td>
                            <td>
                                <select name="gioitinh" id="gioitinh" style="width: 170px;">
                                    <option value="nam">Nam</option>
                                    <option value="nu">Nữ</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="ngaysinh">Ngày sinh:</label></td>
                            <td><input type="date" required name="ngaysinh" id="ngaysinh" style="width: 165px;"></td>
                        </tr>
                        <tr>
                            <td><label for="cccd">Căn cước công dân:</label></td>
                            <td><input type="text" required name="cccd" id="cccd"></td>
                        </tr>
                        <tr>
                            <td><label for="sodienthoai">Số điện thoại:</label></td>
                            <td><input type="text" name="sodienthoai" required id="sodienthoai"></td>
                        </tr>
                        <tr>
                            <td><label for="diachi">Địa chỉ:</label></td>
                            <td><input type="text" name="diachi" required id="diachi"></td>
                        </tr>
                        <tr>
                            <td><label for="email">Email:</label></td>
                            <td><input type="email" name="email" required id="email"></td>
                        </tr>
                        <tr>
                            <td><label for="ngaybatdaulam">Ngày bắt đầu:</label></td>
                            <td><input type="date" name="ngaybatdaulam" required id="ngaybatdaulam" style="width: 165px;"></td>
                        </tr>
                        <tr>
                            <td><label for="hinhanh">Hình ảnh:</label></td>
                            <td><input type="file" name="fileimage" id="hinhanh" required></td>
                        </tr>
                    </table>
                </div>             
                <div class="submit-database">
                    <input type="submit" value="Lưu">
                    <input type="reset" value="Tạo mới">
                </div>             
            </form>
        </div>
    </div>
    <div class="body-right">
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
        <div class="search-right">
            <table>
                <tr>
                    <form action="index.php?request=nhanvienView" method="post">
                        <td><label for="search-nhanvien">Tên nhân viên:</label></td>
                        <td><input type="text" name="search-nhanvien" id="search-nhanvien" value="<?php echo (isset($_POST['search-nhanvien']) ? $_POST['search-nhanvien'] : "");  ?>"></td>
                        <td><input class="button-search" type="submit" value="Tìm kiếm"></td>
                    </form>                  
                </tr>
                <tr>
                    <td><label for="count-nhanvien">Số lượng nhân viên:</label></td>
                    <td><input type="text" name="count-nhanvien" id="count-nhanvien" value="<?php echo $count; ?>"></td>
                </tr>
            </table>
        </div>
        <?php 
            if($count > 0){
        ?>
        <div class="table-database">
                    <table class="content-table">
                        <thead>
                            <tr>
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
                                        <td><?php echo $nv->TENNV; ?></td>
                                        <td>
                                            <?php 
                                                if($nv->GIOITINH == 1){
                                                    echo "Nam";
                                                }
                                                else{
                                                    echo "Nữ";
                                                }
                                            ?>
                                        </td>
                                        <td><?php echo $nv->NGAYSINH; ?></td>
                                        <td><?php echo $nv->CCCD; ?></td>
                                        <td><?php echo $nv->SDT; ?></td>
                                        <td><?php echo $nv->DIACHI; ?></td>
                                        <td><?php echo $nv->EMAIL; ?></td>
                                        <td><?php echo $nv->NGAYBATDAULAM; ?></td>
                                        <td class="image-center"><img class="img-table" src='data:image/png;base64,<?php echo ($nv->HINHANH); ?>'/></td>
                                        <td>
                                            <?php 
                                                $getCV = $chucvu->ChucvuGetbyId($nv->ID_CV);
                                                echo $getCV->TENCV;
                                            ?>
                                        </td>
                                        <td>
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
            ?>
        </div>
    </div>
</div>