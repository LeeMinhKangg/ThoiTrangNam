<?php 
    require '../../database-query/congnoCls.php';
    require '../../database-query/khachhangCls.php';
    if(isset($_GET['reqact'])){
        $requsetAction = $_GET['reqact'];
        switch ($requsetAction){
            case 'addnew':
                break;
            case 'congnoDel':
                $idcn = $_GET['idcn'];
                echo $idcn;
                $congno = new Congno();

                $rs = $congno->CongnoDelete($idcn);
                if($rs){
                    header('location:../../index.php?request=congnoView&result=ok');
                }else{
                    header('location:../../index.php?request=congnoView&result=notok');
                }     
                break;
            case 'congnoUp':
                $idcn = $_GET['idcn'];
                $sotienno = $_POST['sotienno'];
                $sotientra = $_POST['sotientra'];
                $conlai = $sotienno - $sotientra;
                $congno = new Congno();
                $rs = $congno->CongnoUpdate2($sotientra,$conlai,$idcn);
                if($rs){
                    header('location:../../index.php?request=congnoView&result=ok');
                }else{
                    header('location:../../index.php?request=congnoView&result=notok');
                }
                break;
                
            default :
                header('location:../../index.php?request=congnoView');
                break;
        }
    }else{
        header('location:../../index.php?request=congnoView');
    }
?>