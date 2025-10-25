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
    class Donban extends Database{
        public function DonbanGetAll(){
            $getAll = $this->connect->prepare("select * from don_ban");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute();

            return $getAll->fetchAll();
        }
        public function DonbanGetByMethod($method){
            $getAll = $this->connect->prepare("select * from don_ban where METHOD LIKE '$method%'");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute(array());

            return $getAll->fetchAll();
        }
        public function DonbanAdd($maso, $ngayban, $tongtienhang, $tienthue, $tiengiamgia, $tongcong, $trangthai, $tienthanhtoan, $conlai, $idthue, $idkh, $idthongke, $idnv, $idgg, $method, $methodpay, $idttdb, $yeucauhuydon) {
            $add = $this->connect->prepare("INSERT INTO don_ban(MASO, NGAYBAN, TONGTIENHANG, TIENTHUE, TIENGIAMGIA, TONGCONG, TRANGTHAI, TIENTHANHTOAN, CONLAI, ID_THUE, ID_KH, ID_THONGKE, ID_NV, ID_GG, METHOD, METHOD_PAY, ID_TTDB, YEUCAUHUYDON) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
            $add->execute(array($maso, $ngayban, $tongtienhang, $tienthue, $tiengiamgia, $tongcong, $trangthai, $tienthanhtoan, $conlai, $idthue, $idkh, $idthongke, $idnv, $idgg, $method,$methodpay, $idttdb, $yeucauhuydon));
            
            return $add->rowCount();
        }
        public function DonbanDelete($iddb) {
            $del = $this->connect->prepare("delete from don_ban where ID_DB = ?");
            $del->execute(array($iddb));

            return $del->rowCount();
        }
        public function DonbanUpdate($maso, $ngayban, $tongtienhang, $tienthue, $tiengiamgia, $tongcong, $trangthai, $tienthanhtoan, $conlai, $idthue, $idkh, $idthongke, $idnv, $idgg, $iddb) {
            $update = $this->connect->prepare("UPDATE don_ban SET MASO = ?, NGAYBAN = ?, TONGTIENHANG = ?, TIENTHUE = ?, TIENGIAMGIA = ?, TONGCONG = ?, TRANGTHAI = ?, TIENTHANHTOAN = ?, CONLAI = ?, ID_THUE = ?, ID_KH = ?, ID_THONGKE = ?, ID_NV = ?, ID_GG = ?"
                                                . " WHERE ID_DB = ?");
            $update->execute(array($maso, $ngayban, $tongtienhang, $tienthue, $tiengiamgia, $tongcong, $trangthai, $tienthanhtoan, $conlai, $idthue, $idkh, $idthongke, $idnv, $idgg, $iddb));
            
            return $update->rowCount();
        }
        public function DonbanUpdate2($trangthai, $tongtienhang, $tienthue, $tiengiamgia, $tongcong, $tienthanhtoan, $conlai, $idgg, $iddb) {
            $update = $this->connect->prepare("UPDATE don_ban SET TRANGTHAI = ?, TONGTIENHANG = ?, TIENTHUE = ?, TIENGIAMGIA = ?, TONGCONG = ?, TIENTHANHTOAN = ?, CONLAI = ?, ID_GG = ?"
                                                . " WHERE ID_DB = ?");
            $update->execute(array($trangthai, $tongtienhang, $tienthue, $tiengiamgia, $tongcong, $tienthanhtoan, $conlai, $idgg, $iddb));
            
            return $update->rowCount();
        }
        public function DonbanUpdateTrangThaiDB($idttdb, $iddb) {
            $update = $this->connect->prepare("UPDATE don_ban SET ID_TTDB = ?"
                                                . " WHERE ID_DB = ?");
            $update->execute(array($idttdb, $iddb));
            
            return $update->rowCount();
        }
        public function DonbanUpdateYeuCauHuyDon($yeucauhuydon, $iddb) {
            $update = $this->connect->prepare("UPDATE don_ban SET YEUCAUHUYDON = ?"
                                                . " WHERE ID_DB = ?");
            $update->execute(array($yeucauhuydon, $iddb));
            
            return $update->rowCount();
        }
        public function DonbanGetbyId($iddb) {
            $getDb = $this->connect->prepare("select * from don_ban where ID_DB=?");
            $getDb->setFetchMode(PDO::FETCH_OBJ);
            $getDb->execute(array($iddb));
            
            return $getDb->fetch();
        }
        public function DonbanGetbyCode($code) {
            $getDb = $this->connect->prepare("select * from don_ban where MASO=?");
            $getDb->setFetchMode(PDO::FETCH_OBJ);
            $getDb->execute(array($code));
            
            return $getDb->fetch();
        }
        public function DonbanGetbyIdNV($idnv) {
            $getDb = $this->connect->prepare("select * from don_ban where ID_NV=?");
            $getDb->setFetchMode(PDO::FETCH_OBJ);
            $getDb->execute(array($idnv));
            
            return $getDb->fetchAll();
        }
        public function DonbanGetbyIdThue($idthue) {
            $getDb = $this->connect->prepare("select * from don_ban where ID_THUE=?");
            $getDb->setFetchMode(PDO::FETCH_OBJ);
            $getDb->execute(array($idthue));
            
            return $getDb->fetchAll();
        }
        public function DonbanGetbyIdGG($idgg) {
            $getDb = $this->connect->prepare("select * from don_ban where ID_GG=?");
            $getDb->setFetchMode(PDO::FETCH_OBJ);
            $getDb->execute(array($idgg));
            
            return $getDb->fetchAll();
        }
        public function DonbanGetNamebyId($iddb){
            $getDb = $this->connect->prepare("select MASO from don_ban where ID_DB=?");
            $getDb->setFetchMode(PDO::FETCH_ASSOC);
            $getDb->execute(array($iddb));
        
            $result = $getDb->fetch();
            if ($result) {
                return $result['MASO'];
            } else {
                return null;
            }
        }
        public function DonbanIdLonNhat(){
            $getDb = $this->connect->prepare("select * from don_ban WHERE ID_DB = (select max(ID_DB) from don_ban)");
            $getDb->setFetchMode(PDO::FETCH_OBJ);
            $getDb->execute();
            
            return $getDb->fetch();
        }
        public function DonbanSearchByKhachhang($idkh) {
            $getDb = $this->connect->prepare("select * from don_ban where ID_KH=?");
            $getDb->setFetchMode(PDO::FETCH_OBJ);
            $getDb->execute(array($idkh));
            
            return $getDb->fetchAll();
        }
        public function DonbanSearchByKhachhangAndNameSP($idkh, $namesp) {
            $getDb = $this->connect->prepare("SELECT DISTINCT don_ban.ID_DB, don_ban.ID_TTDB, don_ban.TONGCONG,
                                              don_ban.TONGTIENHANG, don_ban.ID_GG FROM don_ban 
                                              JOIN don_ban_ct ON don_ban.ID_DB = don_ban_ct.ID_DB
                                              JOIN san_pham ON don_ban_ct.ID_SP = san_pham.ID_SP
                                              WHERE don_ban.ID_KH = ? AND san_pham.TENSP LIKE ?");
            $getDb->setFetchMode(PDO::FETCH_OBJ);
            $getDb->execute(array($idkh, '%'.$namesp.'%'));
            
            return $getDb->fetchAll();
        }
        public function DonbanSearchByKhachhangAndTrangthai($idkh, $idttdb) {
            $getDb = $this->connect->prepare("select * from don_ban where ID_KH=? and ID_TTDB = ?");
            $getDb->setFetchMode(PDO::FETCH_OBJ);
            $getDb->execute(array($idkh, $idttdb));
            
            return $getDb->fetchAll();
        }
        public function DonbanGetByNgay($tungay, $denngay) {
            $getDb = $this->connect->prepare("select * from don_ban where NGAYBAN >= ? and NGAYBAN <= ?");
            $getDb->setFetchMode(PDO::FETCH_OBJ);
            $getDb->execute(array($tungay, $denngay));
            
            return $getDb->fetchAll();
        }
    }
?>