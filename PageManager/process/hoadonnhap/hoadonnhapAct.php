<?php 
    require '../../database-query/doncungungCls.php';
    require '../../database-query/doncungungCTCls.php';
    require '../../database-query/thueCls.php';
    require '../../database-query/hanghoaCls.php';
    if(isset($_GET['reqact'])){
        $requsetAction = $_GET['reqact'];
        switch ($requsetAction){
            case 'addnew':
                if(isset($_GET['iddn'])){
                    $iddn = $_GET['iddn'];
                    $idhh = $_POST['tenhang'];
                    $soluong = $_POST['soluong'];
                    $thanhtien = $_POST['thanhtien'];

                    $donnhapct = new DoncungungCT();
                    $list_dnct = $donnhapct->DoncungungCTGetbyIdDCU($iddn);
                    $hanghoa = new Sanpham();
                    $gethanghoa = $hanghoa->SanphamGetbyId($idhh);
                    $check = 0;
                    foreach($list_dnct as $dnct){
                        if($idhh == $dnct->ID_SP){
                            $check = 1;
                            $iddnct = $dnct->ID_DCUCT;
                        }
                    }
                    if($check == 1){
                        $getdoncungungct = $donnhapct->DoncungungCTGetbyId($iddnct);
                        $resHH = $hanghoa->SanphamUpdateSL($gethanghoa->SOLUONG + $soluong, $idhh);
                        $resDNCT = $donnhapct->DoncungungCTUpdate($gethanghoa->GIANHAP,$getdoncungungct->SOLUONG + $soluong, 
                                            $getdoncungungct->THANHTIEN + ($gethanghoa->GIANHAP * $soluong), $iddn, $idhh, $iddnct);

                        // echo $getdoncungungct->SOLUONG + $soluong;
                    }
                    else{
                        $resHH = $hanghoa->SanphamUpdateSL($gethanghoa->SOLUONG + $soluong, $idhh);

                        $resDNCT = $donnhapct->DoncungungCTAdd($gethanghoa->GIANHAP,$soluong,$thanhtien,$iddn,$idhh);
                    }

                    if($resDNCT && $resHH){
                        header('location:../../index.php?request=hoadonnhapView&result=ok&iddn='.$iddn);
                    }else{
                        header('location:../../index.php?request=hoadonnhapView&result=notok&iddn='.$iddn);
                    }
                }
                else{
                    $mahoadon = $_POST['maso'];
                    $ngaycungung = $_POST['ngaycungung'];
                    $idnv = $_POST['tennhanvien'];
                    $idncu = $_POST['tennhacungung'];
                    $idthue = $_POST['tenthue'];

                    $donnhap = new Doncungung();
                    $resDN = $donnhap->DoncungungAdd($mahoadon,$ngaycungung,null,null,null,$idncu,$idnv,null,$idthue);

                    $idhh = $_POST['tenhang'];
                    $soluong = $_POST['soluong'];
                    $thanhtien = $_POST['thanhtien'];

                    $hanghoa = new Sanpham();
                    $gethanghoa = $hanghoa->SanphamGetbyId($idhh);

                    $resHH = $hanghoa->SanphamUpdateSL($gethanghoa->SOLUONG + $soluong, $idhh);

                    $donnhapLass = $donnhap->DonnhapIdLonNhat();
                    $iddnLass = $donnhapLass->ID_DCU;

                    $donnhapct = new DoncungungCT();
                    $resDNCT = $donnhapct->DoncungungCTAdd($gethanghoa->GIANHAP,$soluong,$thanhtien,$iddnLass,$idhh);
                    if($resDN && $resDNCT){
                        header('location:../../index.php?request=hoadonnhapView&result=ok&iddn='.$iddnLass);
                    }else{
                        header('location:../../index.php?request=hoadonnhapView&result=notok&iddn='.$iddnLass);
                    }
                }              
                break;
            case 'addnewSave':
                $iddn = $_GET['iddn'];
                $donnhapct = new DoncungungCT();
                $list_dnct = $donnhapct->DoncungungCTGetbyIdDCU($iddn);
                $donnhap = new Doncungung();
                $getdn = $donnhap->DoncungungGetbyId($iddn);
                $thue = new Thue();
                $t = $thue->ThueGetbyId($getdn->ID_THUE);

                $tongtienhang = 0;
                foreach($list_dnct as $dnct){
                    $tongtienhang  += $dnct->THANHTIEN;
                }
                $tienthue = $tongtienhang * $t->TYLE / 100;

                $tongcong = $tongtienhang + $tienthue;

                $rs = $donnhap->DonnhapUpdate2($tongtienhang,$tienthue,$tongcong, $iddn);
                
                if($rs){
                    header('location:../../index.php?request=hoadonnhapView&result=ok&iddn='.$getdn->ID_DCU);
                }else{
                    header('location:../../index.php?request=hoadonnhapView&result=ok&iddn='.$getdn->ID_DCU);
                }
                break;
            case 'hoadonnhapDel':
                $idhoadonnhap = $_GET['idhoadonnhap'];
                $donnhap = new Doncungung();
                $donnhapct = new DoncungungCT();
                $thue = new Thue();
                $hanghoa = new Sanpham();

                $getdnct = $donnhapct->DoncungungCTGetbyId($idhoadonnhap);
                $getdn = $donnhap->DoncungungGetbyId($getdnct->ID_DCU);

                if($getdn->TONGCONG == 0){
                    $gethh = $hanghoa->SanphamGetbyId($getdnct->ID_SP);
                    $resHH = $hanghoa->SanphamUpdateSL($gethh->SOLUONG - $getdnct->SOLUONG, $gethh->ID_SP);

                    $list_dnct = $donnhapct->DoncungungCTGetbyIdDCU($getdn->ID_DCU);
                    if(count($list_dnct) == 1){
                        $resDNCT = $donnhapct->DoncungungCTDelete($idhoadonnhap);
                        $resDN = $donnhap->DoncungungDelete($getdn->ID_DCU);
                        if($resDNCT && $resDN){
                            header('location:../../index.php?request=hoadonnhapView&result=ok');
                        }else{
                            header('location:../../index.php?request=hoadonnhapView&result=notok');
                        }
                        break;
                    }
                    else{
                        $resDNCT = $donnhapct->DoncungungCTDelete($idhoadonnhap);
                        if($resDNCT){
                            header('location:../../index.php?request=hoadonnhapView&result=ok&iddn='.$getdn->ID_DCU);
                        }else{
                            header('location:../../index.php?request=hoadonnhapView&result=notok&iddn='.$getdn->ID_DCU);
                        }
                        break;
                    }

                }
                else{
                    $getthue = $thue->ThueGetbyId($getdn->ID_THUE);
                    $gethh = $hanghoa->SanphamGetbyId($getdnct->ID_SP);
                    $resHH = $hanghoa->SanphamUpdateSL($gethh->SOLUONG - $getdnct->SOLUONG, $gethh->ID_SP);

                    $tongtienhang = $getdn->TONGTIENHANG - $getdnct->THANHTIEN;
                    $tienthue = $tongtienhang * $getthue->TYLE / 100;
                    $tongcong = $tongtienhang + $tienthue;

                    $rs = $donnhap->DonnhapUpdate2($tongtienhang,$tienthue,$tongcong,$getdn->ID_DCU);

                    $list_dnct = $donnhapct->DoncungungCTGetbyIdDCU($getdn->ID_DCU);
                    if(count($list_dnct) == 1){
                        $donnhapct->DoncungungCTDelete($idhoadonnhap);
                        $donnhap->DoncungungDelete($getdn->ID_DCU);
                        if($rs){
                            header('location:../../index.php?request=hoadonnhapView&result=ok');
                        }else{
                            header('location:../../index.php?request=hoadonnhapView&result=notok');
                        }
                        break;
                    }
                    else{
                        $donnhapct->DoncungungCTDelete($idhoadonnhap);
                        if($rs){
                            header('location:../../index.php?request=hoadonnhapView&result=ok&iddn='.$getdn->ID_DCU);
                        }else{
                            header('location:../../index.php?request=hoadonnhapView&result=notok&iddn='.$getdn->ID_DCU);
                        }
                        break;
                    }
                }
            case 'hoadonnhapUp':
                $iddnct = $_GET['iddnct'];
                $donnhapct = new DoncungungCT();
                $donnhap = new Doncungung();
                $getdnct = $donnhapct->DoncungungCTGetbyId($iddnct);
                $getdn = $donnhap->DoncungungGetbyId($getdnct->ID_DCU);
                $idhh = $_POST['tenhang'];
                $soluong = $_POST['soluong'];
                $thanhtien = $_POST['thanhtien'];

                if($getdn->TONGCONG == 0){
                    // Sửa
                    $soluongOld = $getdnct->SOLUONG;
                    $hanghoa = new Sanpham();
                    $gethanghoa = $hanghoa->SanphamGetbyId($idhh);

                    $resHH = $hanghoa->SanphamUpdateSL($gethanghoa->SOLUONG - $soluongOld + $soluong, $idhh);

                    $donnhapct = new DoncungungCT();

                    $rs = $donnhapct->DoncungungCTUpdate($gethanghoa->GIANHAP,$soluong,$thanhtien,$getdnct->ID_DCU,$idhh,$iddnct);

                    if($rs && $resHH){
                        header('location:../../index.php?request=hoadonnhapView&result=ok&iddn='.$getdnct->ID_DCU);
                    }else{
                        header('location:../../index.php?request=hoadonnhapView&result=notok&iddn='.$getdnct->ID_DCU);
                    }   
                }
                else{
                    $hanghoa = new Sanpham();
                    $gethanghoa = $hanghoa->SanphamGetbyId($idhh);
                    $soluongOld = $getdnct->SOLUONG;
                    $resHH = $hanghoa->SanphamUpdateSL($gethanghoa->SOLUONG - $soluongOld + $soluong, $idhh);


                    $rs = $donnhapct->DoncungungCTUpdate($gethanghoa->GIANHAP,$soluong,$thanhtien,$getdnct->ID_DCU,$idhh,$iddnct);

                    $list_dnct = $donnhapct->DoncungungCTGetbyIdDCU($getdnct->ID_DCU);
                    $thue = new Thue();
                    $t = $thue->ThueGetbyId($getdn->ID_THUE);
        
                    $tongtienhang = 0;
                    foreach($list_dnct as $dnct){
                        $tongtienhang  += $dnct->THANHTIEN;
                    }                
                    $tienthue = $tongtienhang * $t->TYLE / 100;
                    $tongcong = $tongtienhang + $tienthue;

                    $res = $donnhap->DoncungungUpdate2($tongtienhang,$tienthue,$tongcong,$getdnct->ID_DCU);

                    if($rs && $res){
                        header('location:../../index.php?request=hoadonnhapView&result=ok&iddn='.$getdnct->ID_DCU);
                    }else{
                        header('location:../../index.php?request=hoadonnhapView&result=notok&iddn='.$getdnct->ID_DCU);
                    }   
                }

                break;
            case 'cancel':
                $iddn = $_GET['iddn'];
                $donnhap = new Doncungung();
                $donnhapct = new DoncungungCT();
                $hanghoa = new Sanpham();
                $list_dnct = $donnhapct->DoncungungCTGetbyIdDCU($iddn);
                foreach($list_dnct as $dnct){
                    $gethh = $hanghoa->SanphamGetbyId($dnct->ID_SP);
                    $resHH = $hanghoa->SanphamUpdateSL($gethh->SOLUONG - $dnct->SOLUONG, $dnct->ID_SP);
                    $donnhapct->DoncungungCTDelete($dnct->ID_DCUCT);
                }
                $rs = $donnhap->DoncungungDelete($iddn);
                
                if($rs){
                    header('location:../../index.php?request=hoadonnhapView&result=ok');
                }else{
                    header('location:../../index.php?request=hoadonnhapView&result=notok');
                }
                break;
            default :
                header('location:../../index.php?request=hoadonbanView');
                break;
        }
    }else{
        header('location:../../index.php?request=hoadonbanView');
    }
?>