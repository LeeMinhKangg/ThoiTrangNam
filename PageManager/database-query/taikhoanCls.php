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
    class Taikhoan extends Database{
        public function TaikhoanGetAll(){
            $getAll = $this->connect->prepare("select * from tai_khoan");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute();

            return $getAll->fetchAll();
        }
        public function TaikhoanAdd($username, $password, $ngaycap, $trangthai, $idnv, $idpq) {
            $add = $this->connect->prepare("INSERT INTO tai_khoan(USERNAME, PASSWORD, NGAYCAP, TRANGTHAI, ID_NV, ID_PQ) VALUES (?,?,?,?,?,?)");
            $add->execute(array($username, $password, $ngaycap, $trangthai, $idnv, $idpq));
            
            return $add->rowCount();
        }
        public function TaikhoanDelete($idtk) {
            $del = $this->connect->prepare("delete from tai_khoan where ID_TK=?");
            $del->execute(array($idtk));

            return $del->rowCount();
        }
        public function TaikhoanUpdate($username, $password, $ngaycap, $trangthai, $idnv, $idpq, $idtk) {
            $update = $this->connect->prepare("UPDATE tai_khoan SET USERNAME = ?, PASSWORD = ?, NGAYCAP = ?, TRANGTHAI = ?, ID_NV = ?, ID_PQ = ?"
                                                . " WHERE ID_TK = ?");
            $update->execute(array($username, $password, $ngaycap, $trangthai, $idnv, $idpq, $idtk));
            
            return $update->rowCount();
        }
        public function TaikhoanUpdateAvatar($avatar, $idtk) {
            $update = $this->connect->prepare("UPDATE tai_khoan SET AVATAR = ?"
                                                . " WHERE ID_TK = ?");
            $update->execute(array($avatar, $idtk));
            
            return $update->rowCount();
        }
        public function TaikhoanGetbyId($idtk) {
            $getTk = $this->connect->prepare("select * from tai_khoan where ID_TK=?");
            $getTk->setFetchMode(PDO::FETCH_OBJ);
            $getTk->execute(array($idtk));
            
            return $getTk->fetch();
        }
        public function TaikhoanGetbyUsername($usernam) {
            $getTk = $this->connect->prepare("select * from tai_khoan where USERNAME = ?");
            $getTk->setFetchMode(PDO::FETCH_OBJ);
            $getTk->execute(array($usernam));
            
            return $getTk->fetch();
        }
        public function TaikhoanGetbyUsernameCount($usernam) {
            $getTk = $this->connect->prepare("select * from tai_khoan where USERNAME = ?");
            $getTk->setFetchMode(PDO::FETCH_OBJ);
            $getTk->execute(array($usernam));
            
            return $getTk->fetchAll();
        }
        public function TaikhoanGetbyIdNV($idnv) {
            $getTk = $this->connect->prepare("select * from tai_khoan where ID_NV=?");
            $getTk->setFetchMode(PDO::FETCH_OBJ);
            $getTk->execute(array($idnv));
            
            return $getTk->fetchAll();
        }
        public function TaikhoanOfPhanquyen($idpq) {
            $getTk = $this->connect->prepare("select * from tai_khoan where ID_PQ=?");
            $getTk->setFetchMode(PDO::FETCH_OBJ);
            $getTk->execute(array($idpq));
            
            return $getTk->fetchAll();
        }
        public function SanphamGetNamebyId($idtk){
            $getTk = $this->connect->prepare("select USERNAME from tai_khoan where ID_TK=?");
            $getTk->setFetchMode(PDO::FETCH_ASSOC);
            $getTk->execute(array($idtk));
        
            $result = $getTk->fetch();
            if ($result) {
                return $result['USERNAME'];
            } else {
                return null;
            }
        }
        public function TaikhoanOfNhanvien($idnv) {
            $getTk = $this->connect->prepare("select * from tai_khoan where ID_NV=?");
            $getTk->setFetchMode(PDO::FETCH_OBJ);
            $getTk->execute(array($idnv));
            
            return $getTk->fetchAll();
        }
        public function TaikhoanCheck($username, $password) {
            $getTk = $this->connect->prepare("select * from tai_khoan where BINARY USERNAME = ? AND BINARY PASSWORD = ?");
            $getTk->setFetchMode(PDO::FETCH_OBJ);
            $getTk->execute(array($username, $password));
            
            return $getTk->fetch();
        }
    }
?>