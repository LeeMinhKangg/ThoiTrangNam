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
    class Dongiaban extends Database{
        public function DongiabanGetAll(){
            $getAll = $this->connect->prepare("select * from don_gia_ban");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute();

            return $getAll->fetchAll();
        }
        public function DongiabanAdd($giatien, $tungay, $trangthai, $idsp) {
            $add = $this->connect->prepare("INSERT INTO don_gia_ban(GIATIEN, TUNGAY, TRANGTHAI, ID_SP) VALUES (?,?,?,?)");
            $add->execute(array($giatien, $tungay, $trangthai, $idsp));
            
            return $add->rowCount();
        }
        public function DongiabanDelete($iddgb) {
            $del = $this->connect->prepare("delete from don_gia_ban where ID_DG = ?");
            $del->execute(array($iddgb));

            return $del->rowCount();
        }
        public function DongiabanDeletebyIDHH($idhh) {
            $del = $this->connect->prepare("delete from don_gia_ban where ID_SP = ?");
            $del->execute(array($idhh));

            return $del->rowCount();
        }
        public function DongiabanUpdate($giatien, $tungay, $trangthai, $iddg) {
            $update = $this->connect->prepare("UPDATE don_gia_ban SET GIATIEN = ?, TUNGAY = ?, TRANGTHAI = ?"
                                                . " WHERE ID_DG = ?");
            $update->execute(array($giatien, $tungay, $trangthai, $iddg));
            
            return $update->rowCount();
        }
        public function DongiabanUpdatebyIDSanPham($giatien, $tungay, $trangthai, $idsp) {
            $update = $this->connect->prepare("UPDATE don_gia_ban SET GIATIEN = ?, TUNGAY = ?, TRANGTHAI = ?"
                                                . " WHERE ID_SP = ?");
            $update->execute(array($giatien, $tungay, $trangthai, $idsp));
            
            return $update->rowCount();
        }
        public function DongiabanGetbyId($idgb) {
            $getDg = $this->connect->prepare("select * from don_gia_ban where ID_DG = ?");
            $getDg->setFetchMode(PDO::FETCH_OBJ);
            $getDg->execute(array($idgb));
            
            return $getDg->fetch();
        }
        public function DongiabanGetbyIdHangHoa($idhh) {
            $getDg = $this->connect->prepare("select * from don_gia_ban where ID_SP = ?");
            $getDg->setFetchMode(PDO::FETCH_OBJ);
            $getDg->execute(array($idhh));
            
            return $getDg->fetch();
        }
        public function DongiabanGetNamebyId($iddg){
            $getDg = $this->connect->prepare("select GIATIEN from don_gia_ban where ID_DG=?");
            $getDg->setFetchMode(PDO::FETCH_ASSOC);
            $getDg->execute(array($iddg));
        
            $result = $getDg->fetch();
            if ($result) {
                return $result['GIATIEN'];
            } else {
                return null;
            }
        }
    }
?>