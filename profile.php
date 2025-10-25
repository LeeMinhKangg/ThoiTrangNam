<div class="address-profile">
    <div>Tài Khoản</div>
    <div class="profile-address">
        <div><a href="index.php">Home</a></div>
        <img style="width: 8px;" src="./images/icon/next-address.png" alt="">
        <div style="cursor: default;" class="next-address">Tài khoản</div>
    </div>
</div>
<form class="form-classification" id="form-update" name="form-classification" method="post" enctype="multipart/form-data" 
    action="./PageManager/process/khachhang/khachhangAct.php?reqact=profileUpdate">
    <div class="profile-account">
        <div class="left-profile">
            <div>THÔNG TIN TÀI KHOẢN</div>
            <hr>
            <div class="input-profile">
                <div>Tên</div>
                <input type="text" name="hoten" value="<?php echo $getkhachhang->TENKH; ?>">
            </div>
            <div class="input-profile">
                <div>Email</div>
                <input type="email" name="email" value="<?php echo $gettaikhoan->EMAIL != "" ? $gettaikhoan->EMAIL : ""; ?>">
            </div>
            <div class="input-profile">
                <div>Số điện thoại</div>
                <input type="text" name="sdt" value="<?php echo $getkhachhang->SDT; ?>">
            </div>
            <div class="input-profile">
                <div>Địa chỉ</div>
                <input type="text" name="diachi" value="<?php echo $getkhachhang->DIACHI; ?>">
            </div>
            <div class="input-profile">
                <div>Giới tính</div>
                <div class="radio-sex">
                    <input type="radio" name="gioitinh" <?php echo $getkhachhang->GIOITINH == 1 ? "checked" : ""; ?> value="nam" id="nam">
                    <label for="nam">Nam</label>
                    <input type="radio" name="gioitinh" <?php echo $getkhachhang->GIOITINH == 0 ? "checked" : ""; ?> value="nu" id="nu">
                    <label for="nu">Nữ</label>
                    <input type="radio" name="gioitinh" <?php echo is_null($getkhachhang->GIOITINH ) ? "checked" : ""; ?> value="khac" id="khac">
                    <label for="khac">Khác</label>
                </div>
            </div>
            <div class="input-profile">
                <div>Ngày sinh</div>
                <input type="date" name="ngaysinh" value="<?php echo $getkhachhang->NGAYSINH != "" ? $getkhachhang->NGAYSINH : ""; ?>">
            </div>
            <hr style="margin-top: 10px; width: 98%;">
            <div class="button-update"><input type="submit" value="CẬP NHẬT"></div>
        </div>
        <div class="right-profile">
            <div>CẬP NHẬT ẢNH ĐẠI DIỆN</div>
            <hr>
            <div class="avatar">
                <div class="image-avatar">
                <?php 
                    if($gettaikhoan->HINHANH != null){
                ?>
                        <img src='data:image/png;base64,<?php echo ($gettaikhoan->HINHANH); ?>'/>
                <?php
                    }
                    else{
                ?>
                        <img src="./images/instagram/instagram-1.jpg" alt="">
                <?php
                    }
                ?>
                </div>
                <div class="file-avatar">
                    <label for="file-upload">Chọn Ảnh</label>
                    <input type="file" name="fileInput" id="file-upload">
                </div>
                <div class="rule-image">
                    Dụng lượng file tối đa 1 MB
                    <br>
                    Định dạng:.JPEG, .PNG
                </div>
            </div>
        </div>
    </div>
</form>