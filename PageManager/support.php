<div class="help-body">
    <div class="help-left">
        <div class="title-help-1">We're here to support</div>
        <div class="title-help-2">Nếu các bạn gặp khó khăn hay bất cứ lỗi gì trong quá trình sử 
            dụng phần mền xin liên hệ chúng tôi để được giúp đỡ</div>
        <div class="help-avatar"> 
            <img src="./images/kk.jpg" alt="">
        </div>
    </div>
    <div class="help-right">
        <form class="form-classification" name="form-classification" method="post" enctype="multipart/form-data" 
                    action="./process/nhanvien/nhanvienAct.php?reqact=sendMail">
            <table class="table-email">
                <tr>
                    <td><label for="name">Name</label></td>
                </tr>
                <tr>
                    <td><input class="input-help" type="text" placeholder="Enter your Name" style="font-size: 16px; width: 420px; height: 40px; margin-bottom: 20px; border: none;" name="name" id="name"></td>
                </tr>
                <tr>
                    <td><label for="email">Email</label></td>
                </tr>
                <tr>
                    <td><input class="input-help" type="email" placeholder="Enter a valid email address" style="font-size: 16px; width: 420px; height: 40px; margin-bottom: 20px; border: none;" name="email" id="email"></td>
                </tr>
                <tr>
                    <td><label for="message">Message</label></td>
                </tr>
                <tr>
                    <td><textarea class="input-help" name="message" placeholder="Enter your message" id="message" style="font-size: 16px; border: none; padding-top: 10px;" cols="50" rows="8"></textarea></td>
                </tr>
                <tr>
                    <td><input class="submit-email" type="submit" value="SUBMIT"></td>
                </tr>
            </table>
        </form>
    </div>
</div>