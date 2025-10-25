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
    class Phanloai extends Database{
        public function PhanloaiGetAll(){
            $getAll = $this->connect->prepare("select * from phan_loai");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute();

            return $getAll->fetchAll();
        }
        public function PhanloaiAdd($tenpl, $mota, $hinhanh) {
            $add = $this->connect->prepare("INSERT INTO phan_loai(TENPL, MOTA, HINHANH) VALUES (?,?,?)");
            $add->execute(array($tenpl,$mota,$hinhanh));
            
            return $add->rowCount();
        }
        public function PhanloaiDelete($idphanloai) {
            $del = $this->connect->prepare("delete from phan_loai where ID_PL=?");
            $del->execute(array($idphanloai));

            return $del->rowCount();
        }
        public function PhanloaiUpdate($tenpl, $mota, $hinhanh, $idphanloai) {
            $update = $this->connect->prepare("UPDATE phan_loai SET TENPL = ?, MOTA = ?, HINHANH = ?"
                                                . " WHERE ID_PL = ?");
            $update->execute(array($tenpl, $mota, $hinhanh, $idphanloai));
            
            return $update->rowCount();
        }
        public function PhanloaiGetbyId($idphanloai) {
            $getPl = $this->connect->prepare("select * from phan_loai where ID_PL=?");
            $getPl->setFetchMode(PDO::FETCH_OBJ);
            $getPl->execute(array($idphanloai));
            
            return $getPl->fetch();
        }
        public function PhanloaiGetNamebyId($idphanloai){
            $getPl = $this->connect->prepare("select TENPL from phan_loai where ID_PL=?");
            $getPl->setFetchMode(PDO::FETCH_ASSOC);
            $getPl->execute(array($idphanloai));
        
            $result = $getPl->fetch();
            if ($result) {
                return $result['TENPL'];
            } else {
                return null;
            }
        }
        public function PhanloaiSearchName($text){
            $getPl = $this->connect->prepare("select * from phan_loai where TENPL LIKE '$text%'");
            $getPl->setFetchMode(PDO::FETCH_OBJ);
            $getPl->execute();

            return $getPl->fetchAll();
        }

        // public function PhanloaiSearchName($text) {
        
        //     $getPl = $this->connect->prepare("SELECT * FROM phan_loai WHERE TENPL LIKE :text");
        //     $getPl->bindParam(':text', $text, PDO::PARAM_STR);
        //     $getPl->setFetchMode(PDO::FETCH_OBJ);
        //     $getPl->execute();
        
        //     return $getPl->fetchAll();
        // }
        
    }
?>