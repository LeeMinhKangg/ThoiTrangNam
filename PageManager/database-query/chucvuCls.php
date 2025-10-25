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
    class Chucvu extends Database{
        public function ChucvuGetAll(){
            $getAll = $this->connect->prepare("select * from chuc_vu");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute();

            return $getAll->fetchAll();
        }
        public function ChucvuAdd($tencv, $mota, $trangthai, $luongcoban) {
            $add = $this->connect->prepare("INSERT INTO chuc_vu(TENCV, MOTA, TRANGTHAI, LUONGCOBAN) VALUES (?,?,?,?)");
            $add->execute(array($tencv, $mota, $trangthai, $luongcoban));
            
            return $add->rowCount();
        }
        public function ChucvuDelete($idcv) {
            $del = $this->connect->prepare("delete from chuc_vu where ID_CV=?");
            $del->execute(array($idcv));

            return $del->rowCount();
        }
        public function ChucvuUpdate($tencv, $mota, $trangthai, $luongcoban, $idcv) {
            $update = $this->connect->prepare("UPDATE chuc_vu SET TENCV = ?, MOTA = ?, TRANGTHAI = ?, LUONGCOBAN = ?"
                                                . " WHERE ID_CV = ?");
            $update->execute(array($tencv, $mota, $trangthai, $luongcoban, $idcv));
            
            return $update->rowCount();
        }
        public function ChucvuGetbyId($idcv) {
            $getCv = $this->connect->prepare("select * from chuc_vu where ID_CV=?");
            $getCv->setFetchMode(PDO::FETCH_OBJ);
            $getCv->execute(array($idcv));
            
            return $getCv->fetch();
        }
        public function ChucvuGetNamebyId($idcv){
            $getCv = $this->connect->prepare("select TENCV from chuc_vu where ID_CV=?");
            $getCv->setFetchMode(PDO::FETCH_ASSOC);
            $getCv->execute(array($idcv));
        
            $result = $getCv->fetch();
            if ($result) {
                return $result['TENCV'];
            } else {
                return null;
            }
        }
        public function ChucvuSearchName($text){
            $getCv = $this->connect->prepare("select * from chuc_vu where TENCV LIKE '$text%'");
            $getCv->setFetchMode(PDO::FETCH_OBJ);
            $getCv->execute();

            return $getCv->fetchAll();
        }
    }
?>