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
    class Nhacungung extends Database{
        public function NhacungungGetAll(){
            $getAll = $this->connect->prepare("select * from nha_cung_ung");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute();

            return $getAll->fetchAll();
        }
        public function NhacungungAdd($tenncu, $diachi, $sdt, $quocgia, $email, $hinhanh) {
            $add = $this->connect->prepare("INSERT INTO nha_cung_ung(TENNCU, DIACHI, SDT, QUOCGIA, EMAIL, HINHANH) VALUES (?,?,?,?,?,?)");
            $add->execute(array($tenncu, $diachi, $sdt, $quocgia, $email, $hinhanh));
            
            return $add->rowCount();
        }
        public function NhacungungDelete($idncu) {
            $del = $this->connect->prepare("delete from nha_cung_ung where ID_NCU=?");
            $del->execute(array($idncu));

            return $del->rowCount();
        }
        public function NhacungungUpdate($tenncu, $diachi, $sdt, $quocgia, $email, $hinhanh, $idncu) {
            $update = $this->connect->prepare("UPDATE nha_cung_ung SET TENNCU = ?, DIACHI = ?, SDT = ?, QUOCGIA = ?, EMAIL = ?, HINHANH = ?"
                                                . " WHERE ID_NCU = ?");
            $update->execute(array($tenncu, $diachi, $sdt, $quocgia, $email, $hinhanh, $idncu));
            
            return $update->rowCount();
        }
        public function NhacungungGetbyId($idncu) {
            $getNcu = $this->connect->prepare("select * from nha_cung_ung where ID_NCU=?");
            $getNcu->setFetchMode(PDO::FETCH_OBJ);
            $getNcu->execute(array($idncu));
            
            return $getNcu->fetch();
        }
        public function SanphamGetNamebyId($idncu){
            $getNcu = $this->connect->prepare("select TENNCU from nha_cung_ung where ID_NCU=?");
            $getNcu->setFetchMode(PDO::FETCH_ASSOC);
            $getNcu->execute(array($idncu));
        
            $result = $getNcu->fetch();
            if ($result) {
                return $result['TENNCU'];
            } else {
                return null;
            }
        }
        public function NhacungungSearchName($text){
            $getNcu = $this->connect->prepare("select * from nha_cung_ung where TENNCU LIKE '$text%'");
            $getNcu->setFetchMode(PDO::FETCH_OBJ);
            $getNcu->execute();

            return $getNcu->fetchAll();
        }
    }
?>