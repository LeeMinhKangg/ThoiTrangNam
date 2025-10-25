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
    class Thuonghieu extends Database{
        public function ThuonghieuGetAll(){
            $getAll = $this->connect->prepare("select * from thuong_hieu");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute();

            return $getAll->fetchAll();
        }
        public function ThuonghieuAdd($tenth, $mota, $ngaythanhlap, $quocgia, $hinhanh) {
            $add = $this->connect->prepare("INSERT INTO thuong_hieu(TENTH, MOTA, NGAYTHANHLAP, QUOCGIA, HINHANH) VALUES (?,?,?,?,?)");
            $add->execute(array($tenth, $mota, $ngaythanhlap, $quocgia, $hinhanh));
            
            return $add->rowCount();
        }
        public function ThuonghieuDelete($idth) {
            $del = $this->connect->prepare("delete from thuong_hieu where ID_TH=?");
            $del->execute(array($idth));

            return $del->rowCount();
        }
        public function ThuonghieuUpdate($tenthuonghieu,$mota,$ngaythanhlap,$quocgia,$hinhanh, $idth) {
            $update = $this->connect->prepare("UPDATE thuong_hieu SET TENTH = ?, MOTA = ?, NGAYTHANHLAP = ?, QUOCGIA = ?, HINHANH = ?"
                                                . " WHERE ID_TH = ?");
            $update->execute(array($tenthuonghieu,$mota,$ngaythanhlap,$quocgia,$hinhanh, $idth));
            
            return $update->rowCount();
        }
        public function ThuonghieuGetbyId($idth) {
            $getTh = $this->connect->prepare("select * from thuong_hieu where ID_TH=?");
            $getTh->setFetchMode(PDO::FETCH_OBJ);
            $getTh->execute(array($idth));
            
            return $getTh->fetch();
        }
        public function ThuonghieuGetNamebyId($idth){
            $getTh = $this->connect->prepare("select TENTH from thuong_hieu where ID_TH=?");
            $getTh->setFetchMode(PDO::FETCH_ASSOC);
            $getTh->execute(array($idth));
        
            $result = $getTh->fetch();
            if ($result) {
                return $result['TENTH'];
            } else {
                return null;
            }
        }
        public function ThuonghieuSearchName($text){
            $getTh = $this->connect->prepare("select * from thuong_hieu where TENTH LIKE '$text%'");
            $getTh->setFetchMode(PDO::FETCH_OBJ);
            $getTh->execute();

            return $getTh->fetchAll();
        }
    }
?>