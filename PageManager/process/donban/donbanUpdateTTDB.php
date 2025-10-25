<?php 
    $iddb = $_GET['iddb'];
    $k = '../../database-query/trangthaidonbanCls.php';
    $t =  './database-query/trangthaidonbanCls.php';
    if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require $f;
    $trangthai = new TrangthaiDB();
    $getAllTTDB = $trangthai->TrangthaiDBGetAll();
?>
<div class="select-status" style="">
    <select class="mySelect trangthaidonban" name="trangthaidonban" style="width: 125px;">
    <?php 
        foreach($getAllTTDB as $ttdb){
    ?>
            <option value="<?php echo $ttdb->ID_TTDB; ?>"><?php echo $ttdb->TENTRANGTHAI; ?></option>
    <?php
        }
    ?>
    </select>
</div>
<button value="<?php echo $iddb; ?>" class="button-update-status">Cập Nhật</button>