<?php 
    // $list_PL  = $phanloai->PhanloaiGetAll();
    $list_TH  = $thuonghieu->ThuonghieuGetAll();
    $list_HH = array();
    $countNumber = 0;
    $current = 1;
    $next = 1;
    $price = "default";
    $categories = 0;
    $brand = 0;
    $filter = "default";    
    $search = "";
    $countDGB = 0;
    if(isset($_GET['search'])){
        $search = $_GET['search'];
    }
    $HH_Search = $hanghoa->SanphamSearchName($search);
    foreach($HH_Search as $s){
        $list_DGB[$countDGB++] = $dongiaban->DongiabanGetbyIdHangHoa($s->ID_SP);
    }
    if(isset($_GET['current'])){
        $current = $_GET['current'];   
    }
    if(isset($_GET['next'])){
        $next = $_GET['next'];   
    }
    if(isset($_GET['price'])){
        $price = $_GET['price'];
    }
    if(isset($list_DGB)){
        if(isset($_GET['categories'])){
            $categories = $_GET['categories'];
            for ($k = 0; $k < count($list_DGB) - 1; $k++) {
                for ($l = $k + 1; $l < count($list_DGB); $l++) {
                    if($list_DGB[$k]->GIATIEN > $list_DGB[$l]->GIATIEN){
                        $temp = $list_DGB[$k];
                        $list_DGB[$k] = $list_DGB[$l];
                        $list_DGB[$l] = $temp;
                    }
                }
            }
        
            if($price == "default"){
                for ($k = 0; $k < count($list_DGB); $k++) {
                    if(($hanghoa->SanphamGetbyId($list_DGB[$k]->ID_SP))->ID_PL == $categories){
                        $list_HH[$countNumber] = $hanghoa->SanphamGetbyId($list_DGB[$k]->ID_SP);
                        $countNumber++;
                    }
                }
            }
            else if($price == "0-50"){
                for ($k = 0; $k < count($list_DGB); $k++) {
                    if(($list_DGB[$k]->GIATIEN <= 50000) && (($hanghoa->SanphamGetbyId($list_DGB[$k]->ID_SP))->ID_PL == $categories)){
                        $list_HH[$countNumber] = $hanghoa->SanphamGetbyId($list_DGB[$k]->ID_SP);
                    }
                    else 
                        break;
                }
            }
            else{
                for ($k = 0; $k < count($list_DGB); $k++) {
                    if($list_DGB[$k]->GIATIEN >= 50000 && $list_DGB[$k]->GIATIEN <= 400000 && (($hanghoa->SanphamGetbyId($list_DGB[$k]->ID_SP))->ID_PL == $categories))
                    {
                        $list_HH[$countNumber] = $hanghoa->SanphamGetbyId($list_DGB[$k]->ID_SP);
                        $countNumber++;
                    }
                }
            }
        }
        else if(isset($_GET['brand'])){
            $brand = $_GET['brand'];
            for ($k = 0; $k < count($list_DGB) - 1; $k++) {
                for ($l = $k + 1; $l < count($list_DGB); $l++) {
                    if($list_DGB[$k]->GIATIEN > $list_DGB[$l]->GIATIEN){
                        $temp = $list_DGB[$k];
                        $list_DGB[$k] = $list_DGB[$l];
                        $list_DGB[$l] = $temp;
                    }
                }
            }
        
            if($price == "default"){
                for ($k = 0; $k < count($list_DGB); $k++) {
                    if(($hanghoa->SanphamGetbyId($list_DGB[$k]->ID_SP))->ID_TH == $brand){
                        $list_HH[$countNumber] = $hanghoa->SanphamGetbyId($list_DGB[$k]->ID_SP);
                        $countNumber++;
                    }
                }
            }
            else if($price == "0-50"){
                for ($k = 0; $k < count($list_DGB); $k++) {
                    if(($list_DGB[$k]->GIATIEN <= 50000) && (($hanghoa->SanphamGetbyId($list_DGB[$k]->ID_SP))->ID_TH == $brand)){
                        $list_HH[$countNumber] = $hanghoa->SanphamGetbyId($list_DGB[$k]->ID_SP);
                    }
                    else 
                        break;
                }
            }
            else{
                for ($k = 0; $k < count($list_DGB); $k++) {
                    if($list_DGB[$k]->GIATIEN >= 50000 && $list_DGB[$k]->GIATIEN <= 400000 && (($hanghoa->SanphamGetbyId($list_DGB[$k]->ID_SP))->ID_TH == $brand))
                    {
                        $list_HH[$countNumber] = $hanghoa->SanphamGetbyId($list_DGB[$k]->ID_SP);
                        $countNumber++;
                    }
                }
            }
        }
        else if(isset($_GET['filter'])){
            $filter = $_GET['filter'];
            for ($k = 0; $k < count($list_DGB) - 1; $k++) {
                for ($l = $k + 1; $l < count($list_DGB); $l++) {
                    if($list_DGB[$k]->GIATIEN > $list_DGB[$l]->GIATIEN){
                        $temp = $list_DGB[$k];
                        $list_DGB[$k] = $list_DGB[$l];
                        $list_DGB[$l] = $temp;
                    }
                }
            }
        
            if($filter == "100-200"){
                for ($k = 0; $k < count($list_DGB); $k++) {
                    if($list_DGB[$k]->GIATIEN >= 100000 && $list_DGB[$k]->GIATIEN <= 200000){
                        $list_HH[$countNumber] = $hanghoa->SanphamGetbyId($list_DGB[$k]->ID_SP);
                        $countNumber++;
                    }
                }
            }
            else if($filter == "200-400"){
                for ($k = 0; $k < count($list_DGB); $k++) {
                    if($list_DGB[$k]->GIATIEN >= 200000 && $list_DGB[$k]->GIATIEN <= 400000){
                        $list_HH[$countNumber] = $hanghoa->SanphamGetbyId($list_DGB[$k]->ID_SP);
                        $countNumber++;
                    }
                }
            }
            else{
                for ($k = 0; $k < count($list_DGB); $k++) {
                    if($list_DGB[$k]->GIATIEN >= 400000){
                        $list_HH[$countNumber] = $hanghoa->SanphamGetbyId($list_DGB[$k]->ID_SP);
                        $countNumber++;
                    }
                }
            }
        }
        else{
            for ($k = 0; $k < count($list_DGB) - 1; $k++) {
                for ($l = $k + 1; $l < count($list_DGB); $l++) {
                    if($list_DGB[$k]->GIATIEN > $list_DGB[$l]->GIATIEN){
                        $temp = $list_DGB[$k];
                        $list_DGB[$k] = $list_DGB[$l];
                        $list_DGB[$l] = $temp;
                    }
                }
            }
        
            if($price == "default"){
                for ($k = 0; $k < count($list_DGB); $k++) {
                    $list_HH[$k] = $hanghoa->SanphamGetbyId($list_DGB[$k]->ID_SP);
                }
            }
            else if($price == "0-50"){
                for ($k = 0; $k < count($list_DGB); $k++) {
                    if($list_DGB[$k]->GIATIEN <= 50000){
                        $list_HH[$k] = $hanghoa->SanphamGetbyId($list_DGB[$k]->ID_SP);
                    }
                    else 
                        break;
                }
            }
            else{
                for ($k = 0; $k < count($list_DGB); $k++) {
                    if($list_DGB[$k]->GIATIEN >= 50000 && $list_DGB[$k]->GIATIEN <= 400000 )
                    {
                        $list_HH[$countNumber] = $hanghoa->SanphamGetbyId($list_DGB[$k]->ID_SP);
                        $countNumber++;
                    }
                }
            }
        }
    }

?>
<div class="currentShop" value="12"></div>
<div class="shop-top">
    <div>Shop</div>
    <div class="shop-address">
        <div><a href="index.php">Home</a></div>
        <img style="width: 8px;" src="./images/icon/next-address.png" alt="">
        <div class="next-address">Shop</div>
    </div>
</div>
<div class="shop-body">
    <div class="option-search">
        <div class="search-shop">
            <input type="text" value="<?php echo $search; ?>" placeholder="Search...">
            <div>
                <img style="width: 25px;" src="./images/icon/search-gray.png" alt="">
            </div>
        </div>
        <div class="categories-shop"><span>DANH MỤC</span> <img style="width: 15px;" src="./images/icon/next-down.png" alt=""></div>
        <div class="categories-list">
            <?php 
                foreach($list_PL as $pl){
            ?>
                <div <?php echo $pl->ID_PL == $categories ? "style='background-color: rgb(177, 196, 191);'" : ""; ?> value="<?php echo $pl->ID_PL; ?>"><?php echo $pl->TENPL; ?></div>
            <?php
                }
            ?>
            <hr>
        </div>
        <div class="brand-shop"><span>THƯƠNG HIỆU</span> <img style="width: 15px;" src="./images/icon/next-down.png" alt=""></div>
        <div class="brand-list">
            <?php 
                foreach($list_TH as $th){
            ?>
                <div <?php echo $th->ID_TH == $brand ? "style='background-color: rgb(177, 196, 191);'" : ""; ?> value="<?php echo $th->ID_TH; ?>"><?php echo $th->TENTH; ?></div>
            <?php
                }
            ?>
            <hr>
        </div>
        <div class="cost-shop"><span>LỌC GIÁ</span> <img style="width: 15px;" src="./images/icon/next-down.png" alt=""></div>
        <div class="cost-list">
            <div <?php echo $filter == "100-200" ? "style='background-color: rgb(177, 196, 191);'" : ""; ?> value="100-200">100.000 đ - 200.000 đ</div>
            <div <?php echo $filter == "200-400" ? "style='background-color: rgb(177, 196, 191);'" : ""; ?> value="200-400">200.000 đ - 400.000 đ</div>
            <div <?php echo $filter == ">400" ? "style='background-color: rgb(177, 196, 191);'" : ""; ?> value=">400">400.000 đ +</div>
            <hr>
        </div>
    </div>
    <div class="product-shop">
        <div class="product-shop-top">
            <div class="display-number">Hiển thị <span><?php echo isset($list_DGB) ? ($current == 1 ? ($current*12)-11 : ($current*12)-12 ) . "-" . ($current*12 <= count($list_HH) ? $current*12 : count($list_HH)) : "0-0"; ?></span> trong <?php echo isset($list_HH) ? count($list_HH) : "0"; ?> kết quả</div>
            <div class="select-cost">
                <div>Sắp xếp theo giá:</div>
                <select class="select-price" name="" id="">
                    <option <?php echo $price == "default" ? "selected" : "";  ?> value="default">Thấp Đến Cao</option>
                    <option <?php echo $price == "0-50" ? "selected" : "";  ?> value="0-50">0 - 50.000</option>
                    <option <?php echo $price == "50-400" ? "selected" : "";  ?> value="50-400">50.000 - 400.000</option>
                </select>
                <img src="./images/icon/next-down.png" alt="">
            </div>
        </div>
        <div class="product-shop-body">
        <?php 
            for($i = ($current*12)-12; $i < $current*12; $i++){
                if($i == count($list_HH)){
                    break;
                }
                $checkSP = null;
                if($gh != null){
                    $checkSP = $giohangct->GiohangCTGetbyIdTKandSP($gh->ID_GH, $list_HH[$i]->ID_SP);
                }
        ?>
                <div class="product-1">
                    <div class="product-image-big">
                        <img src='data:image/png;base64,<?php echo ($list_HH[$i]->HINHANH); ?>'/>
                    </div>
                    <div class="add-cart" style="<?php echo $checkSP != null ? 'color: rgb(0, 213, 75);' : ''; ?>" value="<?php echo isset($_SESSION['USERNAME']) ? $list_HH[$i]->ID_SP . " " . $gettaikhoan->ID_TK : ""; ?>"><img style="width: 10px;" src="<?php echo $checkSP != null ? './images/icon/check.png' : './images/icon/plus.png'; ?>" alt=""> 
                        <span><?php echo $checkSP != null ? "Đã Thêm Vào Giỏ Hàng" : "Thêm Giỏ Hàng" ?></span>
                    </div>
                    <div class="option-cart">
                        <div class="cart-heart <?php echo isset($_SESSION['USERNAME']) ? 'cart-heart-click' : ''; ?>" value="<?php echo isset($_SESSION['USERNAME']) ? $gettaikhoan->ID_TK . " " . $list_HH[$i]->ID_SP : ""; ?>">
                            <?php 
                                if(isset($_SESSION['USERNAME'])){
                                    $getspyt = $sanphamyeuthich->SanphamYTGetByIDTKAndIDSP($gettaikhoan->ID_TK, $list_HH[$i]->ID_SP);
                                    if($getspyt != null){
                                ?>
                                        <img class="icon" src="./images/icon/heart-fill.png" alt="">
                                <?php
                                    }
                                    else{
                                ?>
                                        <img class="icon" src="./images/icon/heart.png" alt="">
                                <?php
                                    }
                                }
                                else{
                                ?>
                                        <img class="icon" src="./images/icon/heart.png" alt="">
                                <?php
                                }
                            ?>
                        </div>
                        <div class="cart-search" value="<?php echo $list_HH[$i]->ID_SP; ?>">
                            <img class="icon" src="./images/icon/search.png" alt="">
                        </div>
                    </div>
                    <div class="product-name">
                        <?php echo $list_HH[$i]->TENSP; ?>   
                    </div>
                    <div class="product-star">
                        <img class="star-1" src="./images/icon/star-fill.png" alt="">
                        <img class="star-2" src="./images/icon/star-fill.png" alt="">
                        <img class="star-3" src="./images/icon/star.png" alt="">
                        <img class="star-4" src="./images/icon/star.png" alt="">
                        <img class="star-5" src="./images/icon/star.png" alt="">
                    </div>
                    <div class="product-cost">
                        <?php
                            $getdongia = $dongiaban->DongiabanGetbyIdHangHoa($list_HH[$i]->ID_SP);
                            echo number_format($getdongia->GIATIEN, 0, ',', '.') . " ₫";
                        ?>
                    </div>
                    <?php 
                        $currentNow = date('Y-m-d');
                        $getday = $getdongia->TUNGAY;
                        $minus = floor((strtotime($currentNow) - strtotime($getday))/ (60*60*24));
                        if($minus <= 3){
                    ?>
                            <div class="sticker-new">
                                NEW
                            </div>
                    <?php
                        }else if($list_HH[$i]->ID_GG != null){
                        ?>
                            <div class="sticker-sale">
                                SALE
                            </div>
                    <?php
                        }
                        else{
                            
                        }
                    ?>
                </div>
        <?php
            }
        ?>
        </div>
        <div class="next-product">
            <?php 
                $phandu = ceil(count($list_HH) / 12);
                if($phandu == 0){

                }
                else if($phandu == 1){
                ?>
                    <div class="next-1" style="border: 1px solid rgb(85, 85, 85);">1</div>
                <?php
                }   
                else if($phandu == 2){
                ?>
                    <?php 
                        if($next == 1){
                    ?>
                            <div class="next-1" style="border: 1px solid rgb(85, 85, 85);">1</div>
                    <?php
                        }else{  
                    ?>
                            <div class="next-1">1</div>
                    <?php
                    }
                    ?>
                    <?php 
                        if($next == 2){
                    ?>
                            <div class="next-2" style="border: 1px solid rgb(85, 85, 85);">2</div>
                    <?php
                        }else{  
                    ?>
                            <div class="next-2">2</div>
                    <?php
                    }
                }
                else if($phandu == 3){
                ?>
                    <?php 
                        if($next == 1){
                    ?>
                            <div class="next-1" style="border: 1px solid rgb(85, 85, 85);">1</div>
                    <?php
                        }else{  
                    ?>
                            <div class="next-1">1</div>
                    <?php
                    }
                    ?>
                    <?php 
                        if($next == 2){
                    ?>
                            <div class="next-2" style="border: 1px solid rgb(85, 85, 85);">2</div>
                    <?php
                        }else{  
                    ?>
                            <div class="next-2">2</div>
                    <?php
                    }
                    ?>
                    <?php 
                        if($next == 3){
                    ?>
                            <div class="next-3" style="border: 1px solid rgb(85, 85, 85);"><?php echo $phandu; ?></div>
                    <?php
                        }else{  
                    ?>
                            <div class="next-3"><?php echo $phandu; ?></div>
                    <?php
                    }
                    ?>
                <?php
                }
                else{
            ?>
                    <img style="margin-right: 10px;" src="./images/icon/next-left.png" alt="">
                    <?php 
                        if($next == 1){
                    ?>
                            <div class="next-1" style="border: 1px solid rgb(85, 85, 85);">1</div>
                    <?php
                        }else{  
                    ?>
                            <div class="next-1">1</div>
                    <?php
                    }
                    ?>
                    <?php 
                        if($next == 2){
                    ?>
                            <div class="next-2" style="border: 1px solid rgb(85, 85, 85);">2</div>
                    <?php
                        }else{  
                    ?>
                            <div class="next-2">2</div>
                    <?php
                    }
                    ?>
                    <div style="cursor: default; border: none;">...</div>
                    <?php 
                        if($next == 3){
                    ?>
                            <div class="next-3" style="border: 1px solid rgb(85, 85, 85);"><?php echo $phandu; ?></div>
                    <?php
                        }else{  
                    ?>
                            <div class="next-3"><?php echo $phandu; ?></div>
                    <?php
                    }
                    ?>
                    <img style="margin-left: 5px;" src="./images/icon/next-right.png" alt="">
            <?php
                }
            ?>
        </div>
    </div>
</div>