<?php 
    require '../../database-query/phanquyenCls.php';
    require '../../database-query/taikhoanCls.php';
    if(isset($_GET['reqact'])){
        $requsetAction = $_GET['reqact'];
        switch ($requsetAction){
            case 'addnew':
                $maquyenql = $_POST['maquyenql'];
                $tenquyen = $_POST['tenquyen'];
                $ngayapdung = $_POST['ngayapdung'];
                $mota = $_POST['mota'];
                $trangthai = $_POST['trangthai'];
                if($trangthai == 'conapdung'){
                    $status = true;
                }else{
                    $status = false;
                }
                
                $phanquyen = new Phanquyen();

                $check = $phanquyen->PhanquyenGetbyMQ($maquyenql);
                if($check == null){
                    $rs = $phanquyen->PhanquyenAdd($maquyenql,$tenquyen,$mota,$ngayapdung,$status);
                    if($rs){
                        header('location:../../index.php?request=phanquyenView&result=ok');
                    }else{
                        header('location:../../index.php?request=phanquyenView&result=notok');
                    }
                }
                else{
                    echo '<script>';
                    echo 'if (confirm("Mã quyền không được trùng!")) {';
                    echo '  window.location.href="../../index.php?request=phanquyenView&result=notok";'; 
                    echo '}else{';
                    echo '  window.location.href="../../index.php?request=phanquyenView&result=notok";';
                    echo '}';
                    echo '</script>';
                }
                
                break;
            case 'phanquyenDel':
                $idpq = $_GET['idpq'];
                $phanquyen = new Phanquyen();
                $taikhoan = new Taikhoan();

                $list_taikhoan = $taikhoan->TaikhoanOfPhanquyen($idpq);
                if(count($list_taikhoan) > 0){
                    echo '<script>';
                    echo 'if (confirm("Phân quyền đã có tài khoản sử dụng không thể xóa!")) {';
                    echo '  window.location.href="../../index.php?request=phanquyenView&result=notok";'; 
                    echo '}else{';
                    echo '  window.location.href="../../index.php?request=phanquyenView&result=notok";';
                    echo '}';
                    echo '</script>';
                }
                else{
                    $rs = $phanquyen->PhanquyenDelete($idpq);
                    if($rs){
                        header('location:../../index.php?request=phanquyenView&result=ok');
                    }else{
                        header('location:../../index.php?request=phanquyenView&result=ok');
                    }
                }       
                break;
            case 'phanquyenUp':
                $idpq = $_GET['idpq'];
                $maquyenql = $_POST['maquyenql'];
                $tenquyen = $_POST['tenquyen'];
                $ngayapdung = $_POST['ngayapdung'];
                $mota = $_POST['mota'];
                $trangthai = $_POST['trangthai'];
                if($trangthai == 'conapdung'){
                    $status = true;
                }else{
                    $status = false;
                }

                $phanquyen = new Phanquyen();
                $obj = $phanquyen->PhanquyenGetbyId($idpq);

                if($obj->MAQUYENQL == $maquyenql){
                    $rs = $phanquyen->PhanquyenUpdate($maquyenql,$tenquyen,$mota,$ngayapdung,$status,$idpq);
                    if($rs){
                        header('location:../../index.php?request=phanquyenView&result=ok');
                    }else{
                        header('location:../../index.php?request=phanquyenView&result=notok');
                    }
                }
                else{
                    $check = $phanquyen->PhanquyenGetbyMQ($maquyenql);
                    if($check == null){
                        $rs = $phanquyen->PhanquyenUpdate($maquyenql,$tenquyen,$mota,$ngayapdung,$status,$idpq);
                        if($rs){
                            header('location:../../index.php?request=phanquyenView&result=ok');
                        }else{
                                header('location:../../index.php?request=phanquyenView&result=notok');
                        }
                    }
                    else{
                        echo '<script>';
                        echo 'if (confirm("Mã quyền không được trùng!")) {';
                        echo '  window.location.href="../../index.php?request=phanquyenView&result=notok";'; 
                        echo '}else{';
                        echo '  window.location.href="../../index.php?request=phanquyenView&result=notok";';
                        echo '}';
                        echo '</script>';
                    }
                }

                break;             
            default :
                header('location:../../index.php?request=phanquyenView');
                break;
        }
    }else{
        header('location:../../index.php?request=phanquyenView');
    }
?>