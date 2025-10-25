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
    class TaikhoanKH extends Database{
        public function TaikhoanKHGetAll(){
            $getAll = $this->connect->prepare("select * from taikhoan_khachhang");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute();

            return $getAll->fetchAll();
        }
        public function TaikhoanKHAdd($username, $password, $ngaytao, $idkh) {
            $add = $this->connect->prepare("INSERT INTO taikhoan_khachhang(USERNAME, PASSWORD, NGAYTAO, ID_KH) VALUES (?,?,?,?)");
            $add->execute(array($username, $password, $ngaytao, $idkh));
            
            return $add->rowCount();
        }
        public function TaikhoanKHDelete($idtk) {
            $del = $this->connect->prepare("delete from taikhoan_khachhang where ID_TK=?");
            $del->execute(array($idtk));

            return $del->rowCount();
        }
        public function TaikhoanKHUpdate($username, $password, $ngaytao, $idkh, $idtk) {
            $update = $this->connect->prepare("UPDATE tai_khoan SET USERNAME = ?, PASSWORD = ?, NGAYTAO = ?, ID_KH = ?"
                                                . " WHERE ID_TK = ?");
            $update->execute(array($username, $password, $ngaytao, $idkh, $idtk));
            
            return $update->rowCount();
        }
        public function TaikhoanKHUpdateEmail($email, $idtk) {
            $update = $this->connect->prepare("UPDATE taikhoan_khachhang SET EMAIL = ?"
                                                . " WHERE ID_TK = ?");
            $update->execute(array($email, $idtk));
            
            return $update->rowCount();
        }
        public function TaikhoanKHUpdateAvatar($avatar, $idtk) {
            $update = $this->connect->prepare("UPDATE taikhoan_khachhang SET HINHANH = ?"
                                                . " WHERE ID_TK = ?");
            $update->execute(array($avatar, $idtk));
            
            return $update->rowCount();
        }
        public function TaikhoanKHGetbyId($idtk) {
            $getTk = $this->connect->prepare("select * from taikhoan_khachhang where ID_TK=?");
            $getTk->setFetchMode(PDO::FETCH_OBJ);
            $getTk->execute(array($idtk));
            
            return $getTk->fetch();
        }
        public function TaikhoanKHGetbyUsername($username) {
            $getTk = $this->connect->prepare("select * from taikhoan_khachhang where USERNAME = ?");
            $getTk->setFetchMode(PDO::FETCH_OBJ);
            $getTk->execute(array($username));
            
            return $getTk->fetch();
        }
        public function TaikhoanKHGetbyUsernameCount($username) {
            $getTk = $this->connect->prepare("select * from taikhoan_khachhang where USERNAME = ?");
            $getTk->setFetchMode(PDO::FETCH_OBJ);
            $getTk->execute(array($username));
            
            return $getTk->fetchAll();
        }
        public function TaikhoanKHGetbyIdKH($idkh) {
            $getTk = $this->connect->prepare("select * from taikhoan_khachhang where ID_KH=?");
            $getTk->setFetchMode(PDO::FETCH_OBJ);
            $getTk->execute(array($idkh));
            
            return $getTk->fetchAll();
        }
        public function TaikhoanKHCheck($username, $password) {
            $getTk = $this->connect->prepare("select * from taikhoan_khachhang where BINARY USERNAME = ? AND BINARY PASSWORD = ?");
            $getTk->setFetchMode(PDO::FETCH_OBJ);
            $getTk->execute(array($username, $password));
            
            return $getTk->fetch();
        }
    }
?>