<?php 
    $u = '../../../PageManager/database-query/database.php';
    $s = '../../PageManager/database-query/database.php';
    $k = '../PageManager/database-query/database.php';
    $t = './PageManager/database-query/database.php';
    $j = './PageManager/database-query/database.php';
    if(file_exists($s)){
        $f = $s;
    }
    else if(file_exists($k)){
        $f = $k;
    }
    else if(file_exists($t)){
        $f = $t;
    }
    else if(file_exists($u)){
        $f = $u;
    }
    else{
        $f = $j;
    }
    require_once $f;
    class DonbanCT extends Database{
        public function DonbanCTGetAll(){
            $getAll = $this->connect->prepare("select * from don_ban_ct");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute();

            return $getAll->fetchAll();
        }
        public function DonbanCTAdd($soluong, $thanhtien, $iddb, $idsp) {
            $add = $this->connect->prepare("INSERT INTO don_ban_ct(SOLUONG, THANHTIEN, ID_DB, ID_SP) VALUES (?,?,?,?)");
            $add->execute(array($soluong, $thanhtien, $iddb, $idsp));
            
            return $add->rowCount();
        }
        public function DonbanCTAddOnline($soluong, $thanhtien, $thuoctinh, $iddb, $idsp) {
            $add = $this->connect->prepare("INSERT INTO don_ban_ct(SOLUONG, THANHTIEN, THUOCTINH, ID_DB, ID_SP) VALUES (?,?,?,?,?)");
            $add->execute(array($soluong, $thanhtien, $thuoctinh, $iddb, $idsp));
            
            return $add->rowCount();
        }
        public function DonbanCTDelete($iddbct) {
            $del = $this->connect->prepare("delete from don_ban_ct where ID_DBCT = ?");
            $del->execute(array($iddbct));

            return $del->rowCount();
        }
        public function DonbanCTUpdate($soluong, $thanhtien, $iddb, $idsp,$iddbct) {
            $update = $this->connect->prepare("UPDATE don_ban_ct SET SOLUONG = ?, THANHTIEN = ?, ID_DB = ?, ID_SP = ?"
                                                . " WHERE ID_DBCT = ?");
            $update->execute(array($soluong, $thanhtien, $iddb, $idsp,$iddbct));
            
            return $update->rowCount();
        }
        public function DonbanCTGetbyId($iddbct) {
            $getDbCT = $this->connect->prepare("select * from don_ban_ct where ID_DBCT=?");
            $getDbCT->setFetchMode(PDO::FETCH_OBJ);
            $getDbCT->execute(array($iddbct));
            
            return $getDbCT->fetch();
        }
        public function DonbanCTGetNamebyId($iddbct){
            $getDbCT = $this->connect->prepare("select SOLUONG from don_ban_ct where ID_DBCT=?");
            $getDbCT->setFetchMode(PDO::FETCH_ASSOC);
            $getDbCT->execute(array($iddbct));
        
            $result = $getDbCT->fetch();
            if ($result) {
                return $result['SOLUONG'];
            } else {
                return null;
            }
        }
        public function DonbanCTGetbyIDHanghoa($idhh){
            $getDbCT = $this->connect->prepare("select * from don_ban_ct where ID_SP=?");
            $getDbCT->setFetchMode(PDO::FETCH_OBJ);
            $getDbCT->execute(array($idhh));
            
            return $getDbCT->fetchAll();
        }
        public function DonbanCTGetbyIDDonban($iddb){
            $getDbCT = $this->connect->prepare("select * from don_ban_ct where ID_DB=?");
            $getDbCT->setFetchMode(PDO::FETCH_OBJ);
            $getDbCT->execute(array($iddb));
            
            return $getDbCT->fetchAll();
        }
        public function DonbanCTGetbyIDDonbanAndIDSP($iddb, $idsp){
            $getDbCT = $this->connect->prepare("select * from don_ban_ct where ID_DB=? AND ID_SP = ?");
            $getDbCT->setFetchMode(PDO::FETCH_OBJ);
            $getDbCT->execute(array($iddb, $idsp));
            
            return $getDbCT->fetch();
        }
    }
?>