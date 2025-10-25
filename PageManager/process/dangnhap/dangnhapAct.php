<?php 
    session_start();
?>
<?php 
    require '../../database-query/taikhoanCls.php';
    require '../../database-query/phanquyenCls.php';
    if(isset($_GET['reqact'])){
        $requsetAction = $_GET['reqact'];
        switch ($requsetAction){
            case 'checkLogin':
                $taikhoan = new Taikhoan();
                $username = $_POST['username'];
                $password = $_POST['pass'];
                $gettk = $taikhoan->TaikhoanCheck($username, $password);
                if($gettk != null){
                    $trangthai = $gettk->TRANGTHAI;
                    if($trangthai == 1){
                        $phanquyen = new Phanquyen();
                        $quyen = $phanquyen->PhanquyenGetbyId($gettk->ID_PQ);
                        if($quyen->MAQUYENQL == "admin"){
                            $_SESSION['ADMIN'] = $username;
                        }
                        else{
                            $_SESSION['USER'] = $username;
                        }
                        header('location:../../index.php');
                    }
                    else{
                        echo '<script>';
                        echo 'if (confirm("Tài khoản không còn sử dụng!")) {';
                        echo '  window.location.href="../../login.php";'; 
                        echo '}else{';
                        echo '  window.location.href="../../login.php";';
                        echo '}';
                        echo '</script>';
                    }
                }   
                else{
                    echo '<script>';
                    echo 'if (confirm("Sai tài khoản hoặc mật khẩu!")) {';
                    echo '  window.location.href="../../login.php";'; 
                    echo '}else{';
                    echo '  window.location.href="../../login.php";';
                    echo '}';
                    echo '</script>';
                }
                break;   
            case 'Logout':
                $timelogin = date('h:i - d/m/Y', strtotime('+5 hours'));
                if(isset($_SESSION['USER'])){
                    $namelogin = $_SESSION['USER'];
                }
                if(isset($_SESSION['ADMIN'])){
                    $namelogin = $_SESSION['ADMIN'];
                }
                setcookie($namelogin, $timelogin, time() + (86400 * 30), "/");
                
                session_destroy();
                header('location:../../login.php');
                break;  
            default :
                header('location:../../index.php?request=loginView');
                break;
        }
    }else{
        header('location:../../index.php?request=loginView');
    }
?>