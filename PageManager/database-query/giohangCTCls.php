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
    class GiohangCT extends Database{
        public function GiohangCTGetAll(){
            $getAll = $this->connect->prepare("select * from gio_hang_ct");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute();

            return $getAll->fetchAll();
        }
        public function GiohangCTAdd($soluong, $gia, $thanhtien,$thuoctinh, $idsp, $idgh) {
            $add = $this->connect->prepare("INSERT INTO gio_hang_ct(SOLUONG, GIA, THANHTIEN, THUOCTINH, ID_SP, ID_GH) VALUES (?,?,?,?,?,?)");
            $add->execute(array($soluong, $gia, $thanhtien, $thuoctinh, $idsp, $idgh));
            
            return $add->rowCount();
        }
        public function GiohangCTDelete($idghct) {
            $del = $this->connect->prepare("delete from gio_hang_ct where ID_GHCT=?");
            $del->execute(array($idghct));

            return $del->rowCount();
        }
        public function GiohangCTUpdate($soluong, $gia, $thanhtien, $thuoctinh, $idsp, $idgh, $idghct) {
            $update = $this->connect->prepare("UPDATE gio_hang_ct SET SOLUONG = ?, GIA = ?, THANHTIEN = ?, THUOCTINH = ?, ID_SP = ?, ID_GH = ?"
                                                . " WHERE ID_GHCT = ?");
            $update->execute(array($soluong, $gia, $thanhtien, $thuoctinh, $idsp, $idgh, $idghct));
            
            return $update->rowCount();
        }
        public function GiohangCTGetbyId($igghct) {
            $getGh = $this->connect->prepare("select * from gio_hang_ct where ID_GHCT = ?");
            $getGh->setFetchMode(PDO::FETCH_OBJ);
            $getGh->execute(array($igghct));
            
            return $getGh->fetch();
        }
        public function GiohangCTGetbyIdGH($idgh) {
            $getGh = $this->connect->prepare("select * from gio_hang_ct where ID_GH = ?");
            $getGh->setFetchMode(PDO::FETCH_OBJ);
            $getGh->execute(array($idgh));
            
            return $getGh->fetchAll();
        }
        public function GiohangCTGetbyIdTKandSP($idgh, $idsp) {
            $getGh = $this->connect->prepare("select * from gio_hang_ct where ID_GH = ? AND ID_SP = ?");
            $getGh->setFetchMode(PDO::FETCH_OBJ);
            $getGh->execute(array($idgh, $idsp));
            
            return $getGh->fetch();
        }
    }
?>