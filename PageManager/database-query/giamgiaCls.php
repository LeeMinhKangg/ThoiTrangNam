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
    class Giamgia extends Database{
        public function GiamgiaGetAll(){
            $getAll = $this->connect->prepare("select * from giam_gia");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute();

            return $getAll->fetchAll();
        }
        public function GiamgiaAdd($tengiamgia, $ngaybatdau, $ngayketthuc, $trangthai, $tyle, $mota) {
            $add = $this->connect->prepare("INSERT INTO giam_gia(TENGIAMGIA, NGAYBATDAU, NGAYKETTHUC, TRANGTHAI, TYLE, MOTA) VALUES (?,?,?,?,?,?)");
            $add->execute(array($tengiamgia, $ngaybatdau, $ngayketthuc, $trangthai, $tyle, $mota));
            
            return $add->rowCount();
        }
        public function GiamgiaDelete($idgg) {
            $del = $this->connect->prepare("delete from giam_gia where ID_GG = ?");
            $del->execute(array($idgg));

            return $del->rowCount();
        }
        // public function DongiabanDeletebyIDHH($idhh) {
        //     $del = $this->connect->prepare("delete from don_gia_ban where ID_SP = ?");
        //     $del->execute(array($idhh));

        //     return $del->rowCount();
        // }
        public function GiamgiaUpdate($tengiamgia, $ngaybatdau, $ngayketthuc, $trangthai, $tyle, $mota, $idgg) {
            $update = $this->connect->prepare("UPDATE giam_gia SET TENGIAMGIA = ?, NGAYBATDAU = ?, NGAYKETTHUC = ?, TRANGTHAI = ?, TYLE = ?, MOTA = ?"
                                                . " WHERE ID_GG = ?");
            $update->execute(array($tengiamgia, $ngaybatdau, $ngayketthuc, $trangthai, $tyle, $mota, $idgg));
            
            return $update->rowCount();
        }
        // public function DongiabanUpdatebyIDSanPham($giatien, $tungay, $trangthai, $idsp) {
        //     $update = $this->connect->prepare("UPDATE don_gia_ban SET GIATIEN = ?, TUNGAY = ?, TRANGTHAI = ?"
        //                                         . " WHERE ID_SP = ?");
        //     $update->execute(array($giatien, $tungay, $trangthai, $idsp));
            
        //     return $update->rowCount();
        // }
        public function GiamgiaGetbyId($idgg) {
            $getGg = $this->connect->prepare("select * from giam_gia where ID_GG = ?");
            $getGg->setFetchMode(PDO::FETCH_OBJ);
            $getGg->execute(array($idgg));
            
            return $getGg->fetch();
        }
        // public function DongiabanGetbyIdHangHoa($idhh) {
        //     $getDg = $this->connect->prepare("select * from don_gia_ban where ID_SP = ?");
        //     $getDg->setFetchMode(PDO::FETCH_OBJ);
        //     $getDg->execute(array($idhh));
            
        //     return $getDg->fetch();
        // }
        // public function GiamgiaGetNamebyId($iddg){
        //     $getDg = $this->connect->prepare("select GIATIEN from don_gia_ban where ID_DG=?");
        //     $getDg->setFetchMode(PDO::FETCH_ASSOC);
        //     $getDg->execute(array($iddg));
        
        //     $result = $getDg->fetch();
        //     if ($result) {
        //         return $result['GIATIEN'];
        //     } else {
        //         return null;
        //     }
        // }
        public function GiamgiaSearchName($text){
            $getGg = $this->connect->prepare("select * from giam_gia where TENGIAMGIA LIKE '$text%'");
            $getGg->setFetchMode(PDO::FETCH_OBJ);
            $getGg->execute(array($text));

            return $getGg->fetchAll();
        }
        public function GiamgiaSearchCode($code){
            $getGg = $this->connect->prepare("select * from giam_gia where TENGIAMGIA = ?");
            $getGg->setFetchMode(PDO::FETCH_OBJ);
            $getGg->execute(array($code));

            return $getGg->fetch();
        }
    }
?>