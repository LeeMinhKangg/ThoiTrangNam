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
    class DoncungungCT extends Database{
        public function DoncungungCTGetAll(){
            $getAll = $this->connect->prepare("select * from don_cung_ung_ct");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute();

            return $getAll->fetchAll();
        }
        public function DoncungungCTAdd($gianhap, $soluong, $thanhtien, $iddcu, $idsp) {
            $add = $this->connect->prepare("INSERT INTO don_cung_ung_ct(GIANHAP, SOLUONG, THANHTIEN, ID_DCU, ID_SP) VALUES (?,?,?,?,?)");
            $add->execute(array($gianhap, $soluong, $thanhtien, $iddcu, $idsp));
            
            return $add->rowCount();
        }
        public function DoncungungCTDelete($iddcuct) {
            $del = $this->connect->prepare("delete from don_cung_ung_ct where ID_DCUCT = ?");
            $del->execute(array($iddcuct));

            return $del->rowCount();
        }
        public function DoncungungCTUpdate($gianhap, $soluong, $thanhtien, $iddcu, $idsp, $iddcuct) {
            $update = $this->connect->prepare("UPDATE don_cung_ung_ct SET GIANHAP = ?, SOLUONG = ?, THANHTIEN = ?, ID_DCU = ?, ID_SP = ?"
                                                . " WHERE ID_DCUCT = ?");
            $update->execute(array($gianhap, $soluong, $thanhtien, $iddcu, $idsp, $iddcuct));
            
            return $update->rowCount();
        }
        public function DoncungungCTGetbyId($iddcuct) {
            $getDcuCT = $this->connect->prepare("select * from don_cung_ung_ct where ID_DCUCT=?");
            $getDcuCT->setFetchMode(PDO::FETCH_OBJ);
            $getDcuCT->execute(array($iddcuct));
            
            return $getDcuCT->fetch();
        }
        public function DoncungungCTGetNamebyId($iddcuct){
            $getDcuCT = $this->connect->prepare("select GIANHAP from don_cung_ung_ct where ID_DCUCT=?");
            $getDcuCT->setFetchMode(PDO::FETCH_ASSOC);
            $getDcuCT->execute(array($iddcuct));
        
            $result = $getDcuCT->fetch();
            if ($result) {
                return $result['GIANHAP'];
            } else {
                return null;
            }
        }
        public function DoncungungCTGetbyIDHanghoa($idhh){
            $getDbCT = $this->connect->prepare("select * from don_cung_ung_ct where ID_SP=?");
            $getDbCT->setFetchMode(PDO::FETCH_OBJ);
            $getDbCT->execute(array($idhh));
            
            return $getDbCT->fetchAll();
        }
        public function DoncungungCTGetbyIdDCU($iddcu){
            $getDbCT = $this->connect->prepare("select * from don_cung_ung_ct where ID_DCU=?");
            $getDbCT->setFetchMode(PDO::FETCH_OBJ);
            $getDbCT->execute(array($iddcu));
            
            return $getDbCT->fetchAll();
        }
    }
?>