<?php 
    require './database-query/chucvuCls.php';
    $chucvu = new Chucvu();
    $taikhoan = new Taikhoan();
    $nhanvien = new Nhanvien();
    $phanquyen = new Phanquyen();
    if(isset($_SESSION['ADMIN'])){
        $gettaikhoan = $taikhoan->TaikhoanGetbyUsername($_SESSION['ADMIN']);
    }
    else{
        $gettaikhoan = $taikhoan->TaikhoanGetbyUsername($_SESSION['USER']);
    }
    $getnhanvien = $nhanvien->NhanvienGetbyId($gettaikhoan->ID_NV);
    $getchucvu = $chucvu->ChucvuGetbyId($getnhanvien->ID_CV);
    $getphanquyen = $phanquyen->PhanquyenGetbyId($gettaikhoan->ID_PQ);
?>
<div class="profile-body">
    <div class="left-profile">
        <div class="image-profile">
            <?php 
                if($gettaikhoan->AVATAR != null){
            ?>
                    <img src="data:image/png;base64,<?php echo ($gettaikhoan->AVATAR);?>">
            <?php
                }
                else{
                    if($getnhanvien->GIOITINH == 1){
                ?>
                        <img src="./images/boy-avatar.jpg" alt="">
                <?php
                    }
                    else{
                ?>
                        <img src="./images/girl-avatar.jpg" alt="">
                <?php
                    }
                }
            ?>
            <form class="form-classification" id="form-avatar" name="form-classification" method="post" enctype="multipart/form-data" 
                action="./process/taikhoan/taikhoanAct.php?reqact=changeAvatar&idtk=<?php echo $gettaikhoan->ID_TK; ?>">
                <label class="label-avatar" for="avatarInput">Chọn ảnh đại diện</label>
                <input id="avatarInput" style="cursor: pointer;" type="file" name="avatar">
            </form>
        </div>
        <div class="name-profile" style="margin-top: 10px;">
            <?php echo $getnhanvien->TENNV; ?>
        </div>
        <div class="email-profile">
            <?php echo $getnhanvien->EMAIL; ?>
        </div>
        <div class="address-profile">
            <?php echo $getnhanvien->DIACHI; ?>
        </div>
    </div>
    <div class="right-profile">
        <div class="back">
            <div class="back-home" style="display: flex; align-items: center; cursor: pointer;">
                <img width="30px" src="./images/back-white.png" alt="">
                Trở về trang chủ
            </div>
            <div class="open-edit" style="cursor: pointer;">
                Chỉnh sửa
            </div>
        </div>
        <form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
                action="./process/nhanvien/nhanvienAct.php?reqact=selfUp&idnv=<?php echo $getnhanvien->ID_NV; ?>">
            <div class="info-profile">
                <div class="left-info">
                    <table>
                        <tr class="title-information">
                            <td><label for="tennv">Nhân viên</label></td>
                        </tr>
                        <tr>
                            <td><input class="input-out" readonly value="<?php echo $getnhanvien->TENNV; ?>" type="text" name="tennv" id=""></td>           
                        </tr>
                        <tr class="title-information">
                            <td><label for="ngaysinh">Ngày sinh</label></td>
                        </tr>
                        <tr>
                            <td><input class="input" readonly value="<?php echo $getnhanvien->NGAYSINH; ?>" style="width: 303px;" type="date" name="ngaysinh" id=""></td>
                        </tr>
                        <tr class="title-information">
                            <td><label for="sodienthoai">Số điện thoại</label></td>
                        </tr>
                        <tr>
                            <td><input class="input" readonly value="<?php echo $getnhanvien->SDT; ?>" type="text" name="sodienthoai" id=""></td>
                        </tr>
                        <tr class="title-information">
                            <td><label for="quyen">Quyền</label></td>
                        </tr>
                        <tr>

                            <td><input class="input-out" readonly value="<?php echo $getphanquyen->TENQUYEN; ?>" type="text" name="quyen" id=""></td>
                        </tr>
                    </table>
                </div>
                <div class="right-info">
                    <table>
                        <tr class="title-information">
                            <td><label for="gioitinh">Giới tính</label></td>
                        </tr>
                        <tr>
                            <td class="gioitinh">
                                <input class="input" readonly value="<?php echo $getnhanvien->GIOITINH == true ? "Nam" : "Nữ"; ?>" type="text" name="gioitinh" id="">   
                            </td>   
                        </tr>
                        <tr class="title-information">
                            <td><label for="email">Email</label></td>
                        </tr>
                        <tr>
                            <td><input class="input" readonly value="<?php echo $getnhanvien->EMAIL; ?>" type="email" name="email" id=""></td>   
                        </tr>
                        <tr class="title-information">
                            <td><label for="diachi">Địa chỉ</label></td>
                        </tr>
                        <tr>
                            <td><input class="input" readonly value="<?php echo $getnhanvien->DIACHI; ?>" type="text" name="diachi" id=""></td>
                        </tr>
                        <tr class="title-information">
                            <td><label for="chucvu">Chức vụ</label></td>
                        </tr>
                        <tr>
                            <td><input class="input-out" readonly value="<?php echo $getchucvu->TENCV; ?>" type="text" name="chucvu" id=""></td>
                        </tr>    
                    </table>
                </div>
            </div>
            <div class="button-save submit-database">
                <input type="submit" value="Lưu Thông Tin">
            </div>
        </form>
    </div>
</div>