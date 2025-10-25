<?php 
    session_start();
?>
<?php 
    require '../PageManager/database-query/taikhoanKhachhangCls.php';
    require '../PageManager/database-query/khachhangCls.php';
    if(isset($_GET['reqact'])){
        $requsetAction = $_GET['reqact'];
        switch ($requsetAction){
            case 'addnew':
                $taikhoan = new TaikhoanKH();
                $khachhang = new Khachhang();
                $username = $_POST['username'];
                $password = $_POST['pass'];
                $passwordagain = $_POST['passagain'];
                $hoten = $_POST['hoten'];
                $sdt = $_POST['sdt'];
                $diachi = $_POST['diachi'];
                $ngaytao = date("Y-m-d");
                $loaikh = 1;

                $resKH = $khachhang->KhachhangAdd($hoten,null,null,$sdt,$diachi,null,$loaikh);
                $getkh = $khachhang->KhachhangIdLonNhat();
                $idkh = $getkh->ID_KH;
                $resTK = $taikhoan->TaikhoanKHAdd($username,$password, $ngaytao,$idkh);

                if($resKH && $resTK){
                    header('location:./index.php?result=ok');
                }
                else{
                    header('location:./index.php?result=notok');
                }
                break;
            case 'checkLogin':
                // if(isset($_POST['remember-me'])){
                //     $_SESSION["REMEMBER"] = $_POST["username"];
                //     setcookie("REMEMBER", $_POST["username"], time() + (86400 * 30), "/");
                //     echo "Kha";
                // }

                $taikhoan = new TaikhoanKH();
                $username = $_POST['username'];
                $password = $_POST['pass'];
                $gettk = $taikhoan->TaikhoanKHCheck($username, $password);
                if($gettk != null){                
                    $_SESSION['USERNAME'] = $username;
                    header('location:../index.php');
                }   
                else{
                    echo '<script>';
                    echo 'if (confirm("Sai tài khoản hoặc mật khẩu!")) {';
                    echo '  window.location.href="./index.php";'; 
                    echo '}else{';
                    echo '  window.location.href="./index.php";';
                    echo '}';
                    echo '</script>';
                }
                break;   
            case 'Logout':
                $timelogin = date('h:i - d/m/Y', strtotime('+5 hours'));
                if(isset($_SESSION['USERNAME'])){
                    $namelogin = $_SESSION['USERNAME'];
                }
                setcookie($namelogin, $timelogin, time() + (86400 * 30), "/");
                
                session_destroy();
                header('location:./index.php');
                break;  
            default :
                header('location:../../index.php?request=loginView');
                break;
        }
    }else{
        header('location:../../index.php?request=loginView');
    }
?>