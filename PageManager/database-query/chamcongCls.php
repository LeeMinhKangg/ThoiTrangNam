<?php 
    $s = '../../database-query/database.php';
    $k = '../database-query/database.php';
    $t = './database-query/database.php';
    if(file_exists($s)){
        $f = $s;
    }
    else if(file_exists($k)){
        $f = $k;
    }
    else{
        $f = $t;
    }
    require_once $f;
    class Chamcong extends Database{
        public function ChamCongGetAll(){
            $getAll = $this->connect->prepare("select * from cham_cong");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute();

            return $getAll->fetchAll();
        }
        public function ChamcongAdd($ngay, $thang, $nam, $songay, $idnv) {
            $add = $this->connect->prepare("INSERT INTO cham_cong(NGAY, THANG, NAM, SONGAY, ID_NV) VALUES (?,?,?,?,?)");
            $add->execute(array($ngay, $thang, $nam, $songay, $idnv));
            
            return $add->rowCount();
        }
        public function ChamcongDelete($idchamcong) {
            $del = $this->connect->prepare("delete from cham_cong where ID_CC=?");
            $del->execute(array($idchamcong));

            return $del->rowCount();
        }
        public function ChamcongUpdate($ngay, $thang, $nam, $songay, $idnv, $idcc) {
            $update = $this->connect->prepare("UPDATE cham_cong SET NGAY = ?, THANG = ?, NAM = ?, SONGAY = ?, ID_NV = ?"
                                                . " WHERE ID_CC = ?");
            $update->execute(array($ngay, $thang, $nam, $songay, $idnv, $idcc));
            
            return $update->rowCount();
        }
        public function ChamCongGetbyId($idchamcong) {
            $getCC = $this->connect->prepare("select * from cham_cong where ID_CC=?");
            $getCC->setFetchMode(PDO::FETCH_OBJ);
            $getCC->execute(array($idchamcong));
            
            return $getCC->fetch();
        }
        public function ChamCongGetbyIdNV($idnv) {
            $getCC = $this->connect->prepare("select * from cham_cong where ID_NV=?");
            $getCC->setFetchMode(PDO::FETCH_OBJ);
            $getCC->execute(array($idnv));
            
            return $getCC->fetchAll();
        }
        public function ChamCongGetbyIdCheck($idnv, $thang, $nam) {
            $getCC = $this->connect->prepare("select * from cham_cong where ID_NV=? AND THANG = ? AND NAM = ?");
            $getCC->setFetchMode(PDO::FETCH_OBJ);
            $getCC->execute(array($idnv, $thang, $nam));
            
            return $getCC->fetch();
        }
        public function ChamCongGetbyThangNam($thang, $nam) {
            $getCC = $this->connect->prepare("select * from cham_cong where THANG = ? AND NAM = ?");
            $getCC->setFetchMode(PDO::FETCH_OBJ);
            $getCC->execute(array($thang, $nam));
            
            return $getCC->fetchAll();
        }
        public function ChamCongGetbyThangNamAndIDNV($thang, $nam, $idnv) {
            $getCC = $this->connect->prepare("select * from cham_cong where THANG = ? AND NAM = ? AND ID_NV = ?");
            $getCC->setFetchMode(PDO::FETCH_OBJ);
            $getCC->execute(array($thang, $nam, $idnv));
            
            return $getCC->fetchAll();
        }
        public function ChamCongGetbyThangNamAndIDNV2($thang, $nam, $idnv) {
            $getCC = $this->connect->prepare("select * from cham_cong where THANG = ? AND NAM = ? AND ID_NV = ?");
            $getCC->setFetchMode(PDO::FETCH_OBJ);
            $getCC->execute(array($thang, $nam, $idnv));
            
            return $getCC->fetch();
        }
        public function ChamCongGet($year, $month) {
            $getCC = $this->connect->prepare("select * from cham_cong where NAM = ? AND THANG = ?");
            $getCC->setFetchMode(PDO::FETCH_OBJ);
            $getCC->execute(array($year, $month));
            
            return $getCC->fetch();
        }
        // public function ChamCongGetNamebyId($idchamcong){
        //     $getTk = $this->connect->prepare("select TENPL from cham_cong where ID_PL=?");
        //     $getTk->setFetchMode(PDO::FETCH_ASSOC);
        //     $getTk->execute(array($idchamcong));
        
        //     $result = $getTk->fetch();
        //     if ($result) {
        //         return $result['TENPL'];
        //     } else {
        //         return null;
        //     }
        // }
    }
?>