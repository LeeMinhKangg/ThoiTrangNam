<?php 
    session_start();
    require '../../database-query/phanquyenCls.php';
    require '../../database-query/taikhoanCls.php';
    if(isset($_GET['reqact'])){
        $requsetAction = $_GET['reqact'];
        switch ($requsetAction){
            case 'addnew':
                $idnv = $_POST['nhanvien'];
                $idpq = $_POST['phanquyen'];
                $username = $_POST['username'];
                $password = $_POST['password'];
                $ngaycap = $_POST['ngaycap'];
                $trangthai = $_POST['trangthai'];
                if($trangthai == 'consudung'){
                    $status = true;
                }else{
                    $status = false;
                }
                
                $taikhoan = new Taikhoan();

                $checkUser = $taikhoan->TaikhoanGetbyUsername($username);
                if($checkUser != null){
                    echo '<script>';
                    echo 'if (confirm("Username không được trùng!")) {';
                    echo '  window.location.href="../../index.php?request=taikhoanView&result=notok";'; 
                    echo '}else{';
                    echo '  window.location.href="../../index.php?request=taikhoanView&result=notok";';
                    echo '}';
                    echo '</script>';
                }
                else{
                    $rs = $taikhoan->TaikhoanAdd($username,$password,$ngaycap,$status, $idnv,$idpq);
                    if($rs){
                        header('location:../../index.php?request=taikhoanView&result=ok');
                    }else{
                        header('location:../../index.php?request=taikhoanView&result=notok');
                    }
                }

                break;
            case 'taikhoanDel':
                $idtk = $_GET['idtk'];
                $taikhoan = new Taikhoan();
                $obj = $taikhoan->TaikhoanGetbyId($idtk);

                if(isset($_SESSION['ADMIN'])){
                    $gettk = $taikhoan->TaikhoanGetbyUsername($_SESSION['ADMIN']);
                    if($gettk->ID_TK == $obj->ID_TK){
                        echo '<script>';
                        echo 'if (confirm("Không thể xóa tài khoản đang đăng nhập!")) {';
                        echo '  window.location.href="../../index.php?request=taikhoanView&result=notok";'; 
                        echo '}else{';
                        echo '  window.location.href="../../index.php?request=taikhoanView&result=notok";';
                        echo '}';
                        echo '</script>';
                    }
                    else{
                        $rs = $taikhoan->TaikhoanDelete($idtk);
                        if($rs){
                            header('location:../../index.php?request=taikhoanView&result=ok');
                        }else{
                            header('location:../../index.php?request=taikhoanView&result=ok');
                        }
                    }
                }else{
                    $rs = $taikhoan->TaikhoanDelete($idtk);
                    if($rs){
                        header('location:../../index.php?request=taikhoanView&result=ok');
                    }else{
                        header('location:../../index.php?request=taikhoanView&result=ok');
                    }
                }
      
                break;
            case 'taikhoanUp':
                $idtk = $_GET['idtk'];
                $idnv = $_POST['nhanvien'];
                $idpq = $_POST['phanquyen'];
                $username = $_POST['username'];
                $password = $_POST['password'];
                $ngaycap = $_POST['ngaycap'];
                $trangthai = $_POST['trangthai'];
                if($trangthai == 'consudung'){
                    $status = true;
                }else{
                    $status = false;
                }
                $taikhoan = new Taikhoan();
                $obj = $taikhoan->TaikhoanGetbyId($idtk);

                if(isset($_SESSION['ADMIN'])){
                    $gettk = $taikhoan->TaikhoanGetbyUsername($_SESSION['ADMIN']);
                    if($gettk->ID_TK == $obj->ID_TK){
                        echo '<script>';
                        echo 'if (confirm("Không cập nhật tài khoản đang đăng nhập!")) {';
                        echo '  window.location.href="../../index.php?request=taikhoanView&result=notok";'; 
                        echo '}else{';
                        echo '  window.location.href="../../index.php?request=taikhoanView&result=notok";';
                        echo '}';
                        echo '</script>';
                    }
                    else{
                        if($username == $obj->USERNAME){
                            $rs = $taikhoan->TaikhoanUpdate($username,$password,$ngaycap,$status, $idnv,$idpq, $idtk);
                            if($rs){
                                header('location:../../index.php?request=taikhoanView&result=ok');
                            }else{
                                header('location:../../index.php?request=taikhoanView&result=notok');
                            }
                        }
                        else{
                            $checkUser = $taikhoan->TaikhoanGetbyUsername($username);
                            if($checkUser != null){
                                echo '<script>';
                                echo 'if (confirm("Username không được trùng!")) {';
                                echo '  window.location.href="../../index.php?request=taikhoanView&result=notok";'; 
                                echo '}else{';
                                echo '  window.location.href="../../index.php?request=taikhoanView&result=notok";';
                                echo '}';
                                echo '</script>';
                            }
                            else{
                                $rs = $taikhoan->TaikhoanUpdate($username,$password,$ngaycap,$status, $idnv,$idpq, $idtk);
                                if($rs){
                                    header('location:../../index.php?request=taikhoanView&result=ok');
                                }else{
                                    header('location:../../index.php?request=taikhoanView&result=notok');
                                }
                            }
                        }
                    }
                }
                else{
                    $gettk = $taikhoan->TaikhoanGetbyUsername($_SESSION['USER']);
                    if($gettk->ID_TK == $obj->ID_TK){
                        echo '<script>';
                        echo 'if (confirm("Không cập nhật tài khoản đang đăng nhập!")) {';
                        echo '  window.location.href="../../index.php?request=taikhoanView&result=notok";'; 
                        echo '}else{';
                        echo '  window.location.href="../../index.php?request=taikhoanView&result=notok";';
                        echo '}';
                        echo '</script>';
                    }
                    else{
                        if($username == $obj->USERNAME){
                            $rs = $taikhoan->TaikhoanUpdate($username,$password,$ngaycap,$status, $idnv,$idpq, $idtk);
                            if($rs){
                                header('location:../../index.php?request=taikhoanView&result=ok');
                            }else{
                                header('location:../../index.php?request=taikhoanView&result=notok');
                            }
                        }
                        else{
                            $checkUser = $taikhoan->TaikhoanGetbyUsername($username);
                            if($checkUser != null){
                                echo '<script>';
                                echo 'if (confirm("Username không được trùng!")) {';
                                echo '  window.location.href="../../index.php?request=taikhoanView&result=notok";'; 
                                echo '}else{';
                                echo '  window.location.href="../../index.php?request=taikhoanView&result=notok";';
                                echo '}';
                                echo '</script>';
                            }
                            else{
                                $rs = $taikhoan->TaikhoanUpdate($username,$password,$ngaycap,$status, $idnv,$idpq, $idtk);
                                if($rs){
                                    header('location:../../index.php?request=taikhoanView&result=ok');
                                }else{
                                    header('location:../../index.php?request=taikhoanView&result=notok');
                                }
                            }
                        }
                    }
                }

                break;  
            case 'changeAvatar':
                $idtk = $_GET['idtk'];
                if (isset($_FILES['avatar']['tmp_name'])) {
                    $avatar = $_FILES['avatar']['tmp_name'];
                    $avatar = base64_encode(file_get_contents(addslashes($avatar)));
                } else {
                    echo 'Tải file lên';
                }
                $taikhoan = new Taikhoan();
                $res = $taikhoan->TaikhoanUpdateAvatar($avatar,$idtk);
                if($res){
                    header('location:../../index.php?request=profile&result=ok');
                }else{
                    header('location:../../index.php?request=profile&result=notok');
                }
                break;           
            default :
                header('location:../../index.php?request=taikhoanView');
                break;
        }
    }else{
        header('location:../../index.php?request=taikhoanView');
    }
?>