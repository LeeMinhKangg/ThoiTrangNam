<?php 
    session_start();
    require '../../database-query/thongkeCls.php';
    require '../../database-query/nhanvienCls.php';
    require '../../database-query/taikhoanCls.php';
    if(isset($_GET['reqact'])){
        $requsetAction = $_GET['reqact'];
        switch ($requsetAction){
            case 'addnew':
                $tungay = $_POST['tungay'];
                $denngay = $_POST['denngay'];
                $type = $_POST['type'];
                if($type == 'all'){
                    $type = "Tất cả";
                }
                else if($type == 'doanhthu'){
                    $type = "Doanh thu";
                }
                else if($type == 'tonkho'){
                    $type = "Tồn kho";
                }
                else{
                    $type = "Công nợ";
                }
                $currentDate = date("Y-m-d"); 

                $thongke = new Thongke();
                $taikhoan = new Taikhoan();
                if(isset($_SESSION['ADMIN'])){
                    $gettk = $taikhoan->TaikhoanGetbyUsername($_SESSION['ADMIN']);
                    $rs = $thongke->ThongkeAdd($type,$currentDate,$tungay,$denngay,date("d", strtotime($denngay))-date("d", strtotime($tungay))+1,$gettk->ID_NV);
                    if($rs){
                        header('location:../../index.php?request=thongkeView&result=ok');
                    }else{
                        header('location:../../index.php?request=thongkeView&result=ok');
                    }
                }
                else{
                    $gettk = $taikhoan->TaikhoanGetbyUsername($_SESSION['USER']);
                    $rs = $thongke->ThongkeAdd($type,$currentDate,$tungay,$denngay,date("d", strtotime($denngay))-date("d", strtotime($tungay))+1,$gettk->ID_NV);
                    if($rs){
                        header('location:../../index.php?request=thongkeView&result=ok');
                    }else{
                        header('location:../../index.php?request=thongkeView&result=ok');
                    }
                }
                
                break;
            case 'thongkeDel':
                $idtk = $_GET['idtk'];
                $thongke = new Thongke();

                
                $rs = $thongke->ThongkeDelete($idtk);
                if($rs){
                    header('location:../../index.php?request=managerTKView&result=ok');
                }else{
                    header('location:../../index.php?request=managerTKView&result=ok');
                }
     
                break;
            case 'thongkeUp':
                $idtk = $_GET['idtk'];
                $tungay = $_POST['tungay'];
                $denngay = $_POST['denngay'];
                $thongke = new Thongke();
                $gettk = $thongke->ThongkeGetbyId($idtk);
                
                $rs = $thongke->ThongkeUpdate($gettk->TENTHONGKE,$gettk->NGAYTK, $tungay, $denngay, date("d", strtotime($denngay))-date("d", strtotime($tungay))+1, $gettk->ID_NV, $idtk);
                if($rs){
                    header('location:../../index.php?request=managerTKView&result=ok');
                }else{
                    header('location:../../index.php?request=managerTKView&result=notok');
                }
                break;             
            default :
                header('location:../../index.php?request=thongkeView');
                break;
        }
    }else{
        header('location:../../index.php?request=thongkeView');
    }
?>