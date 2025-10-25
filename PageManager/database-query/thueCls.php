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
    class Thue extends Database{
        public function ThueGetAll(){
            $getAll = $this->connect->prepare("select * from thue");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute();

            return $getAll->fetchAll();
        }
        public function ThueAdd($tenthue, $ngaybatdau, $trangthai, $tyle, $mota) {
            $add = $this->connect->prepare("INSERT INTO thue(TENTHUE, NGAYBATDAU, TRANGTHAI, TYLE, MOTA) VALUES (?,?,?,?,?)");
            $add->execute(array($tenthue, $ngaybatdau, $trangthai, $tyle, $mota));
            
            return $add->rowCount();
        }
        public function ThueDelete($idthue) {
            $del = $this->connect->prepare("delete from thue where ID_THUE=?");
            $del->execute(array($idthue));

            return $del->rowCount();
        }
        public function ThueUpdate($tenthue, $ngaybatdau, $trangthai, $tyle, $mota, $idthue) {
            $update = $this->connect->prepare("UPDATE thue SET TENTHUE = ?, NGAYBATDAU = ?, TRANGTHAI = ?, TYLE = ?, MOTA =?"
                                                . " WHERE ID_THUE = ?");
            $update->execute(array($tenthue, $ngaybatdau, $trangthai, $tyle, $mota, $idthue));
            
            return $update->rowCount();
        }
        public function ThueGetbyId($idthue) {
            $getThue = $this->connect->prepare("select * from thue where ID_THUE=?");
            $getThue->setFetchMode(PDO::FETCH_OBJ);
            $getThue->execute(array($idthue));
            
            return $getThue->fetch();
        }
        public function ThueGetNamebyId($idthue){
            $getThue = $this->connect->prepare("select TENTHUE from thue where ID_THUE=?");
            $getThue->setFetchMode(PDO::FETCH_ASSOC);
            $getThue->execute(array($idthue));
        
            $result = $getThue->fetch();
            if ($result) {
                return $result['TENTHUE'];
            } else {
                return null;
            }
        }
        public function ThueSearchName($text){
            $getThue = $this->connect->prepare("select * from thue where TENTHUE LIKE '$text%'");
            $getThue->setFetchMode(PDO::FETCH_OBJ);
            $getThue->execute();

            return $getThue->fetchAll();
        }
    }
?>