    <?php 
    session_start();
    require '../../database-query/chamcongCls.php';
    require '../../database-query/nhanvienCls.php';
    require '../../database-query/taikhoanCls.php';
    if(isset($_GET['reqact'])){
        $requsetAction = $_GET['reqact'];
        switch ($requsetAction){
            case 'Diemdanh':
                $currentDate = date("Y-m-d"); 
                $month = date("m", strtotime($currentDate)); 
                $year = date("Y", strtotime($currentDate)); 
                $day = date("d", strtotime($currentDate)); 
                $chamcong = new Chamcong();
                $taikhoan = new Taikhoan();
                $nhanvien = new Nhanvien();
                if(isset($_SESSION['ADMIN'])){
                    $gettk = $taikhoan->TaikhoanGetbyUsername($_SESSION['ADMIN']);
                }
                if(isset($_SESSION['USER'])){
                    $gettk = $taikhoan->TaikhoanGetbyUsername($_SESSION['USER']);
                }
                $check = $chamcong->ChamCongGetbyIdCheck($gettk->ID_NV,$month,$year);
                if($check){
                    if($check->NGAY == $day){
                        echo '<script>';
                        echo 'if (confirm("Hôm nay đã điểm danh!")) {';
                        echo '  window.location.href="../../index.php";'; 
                        echo '} else {';
                        echo '  window.location.href="../../index.php";';
                        echo '}';
                        echo '</script>';
                    }
                    else{
                        $res = $chamcong->ChamcongUpdate($day, $month,$year,$check->SONGAY+1,$gettk->ID_NV,$check->ID_CC);
                        header('location: ../../index.php');
                    }
                }
                else{
                    $res = $chamcong->ChamcongAdd($day, $month,$year,1,$gettk->ID_NV);
                    header('location: ../../index.php');
                }   
                break;
            case 'chamcongDel':
                $idcc = $_GET['idcc'];
                $chamcong = new Chamcong();

                $rs = $chamcong->ChamcongDelete($idcc);
                if($rs){
                    header('location:../../index.php?request=chamcongView&result=ok');
                }else{
                    header('location:../../index.php?request=chamcongView&result=ok');
                }       
                break;
            case 'chucvuUp':
                $idcv = $_GET['idcv'];
                $tenchucvu = $_POST['tenchucvu'];
                $mota = $_POST['mota'];
                $trangthai = $_POST['trangthai'];
                if($trangthai == 'conapdung'){
                    $status = true;
                }else{
                    $status = false;
                }
                $luongcoban = $_POST['luongcoban'];

                $chucvu = new Chucvu();
                $obj = $chucvu->ChucvuGetbyId($idcv);
                
                $rs = $chucvu->ChucvuUpdate($tenchucvu,$mota,$status,$luongcoban, $idcv);
                if($rs){
                    header('location:../../index.php?request=chucvuView&result=ok');
                }else{
                    header('location:../../index.php?request=chucvuView&result=notok');
                }
                break;
                
            default :
                header('location:../../index.php?request=chucvuView');
                break;
        }
    }else{
        header('location:../../index.php?request=chucvuView');
    }
?>