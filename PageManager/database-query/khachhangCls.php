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
    class Khachhang extends Database{
        public function KhachhangGetAll(){
            $getAll = $this->connect->prepare("select * from khach_hang");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute();

            return $getAll->fetchAll();
        }
        public function KhachhangAdd($tenkh, $gioitinh, $ngaysinh, $sdt, $diachi, $hinhanh, $loaikh) {
            $add = $this->connect->prepare("INSERT INTO khach_hang(TENKH, GIOITINH, NGAYSINH, SDT, DIACHI, HINHANH, LOAIKH) VALUES (?,?,?,?,?,?,?)");
            $add->execute(array($tenkh, $gioitinh, $ngaysinh, $sdt, $diachi, $hinhanh, $loaikh));
            
            return $add->rowCount();
        }
        public function KhachhangDelete($idkh) {
            $del = $this->connect->prepare("delete from khach_hang where ID_KH=?");
            $del->execute(array($idkh));

            return $del->rowCount();
        }
        public function KhachhangUpdate($tenkh, $gioitinh, $ngaysinh, $sdt, $diachi, $hinhanh, $loaikh, $idkh) {
            $update = $this->connect->prepare("UPDATE khach_hang SET TENKH = ?, GIOITINH = ?, NGAYSINH = ?, SDT = ?, DIACHI = ?, HINHANH = ?, LOAIKH = ?"
                                                . " WHERE ID_KH = ?");
            $update->execute(array($tenkh, $gioitinh, $ngaysinh, $sdt, $diachi, $hinhanh, $loaikh, $idkh));
            
            return $update->rowCount();
        }
        public function KhachhangUpdateHinhanh($hinhanh, $idkh) {
            $update = $this->connect->prepare("UPDATE khach_hang SET HINHANH = ?"
                                                . " WHERE ID_KH = ?");
            $update->execute(array($hinhanh, $idkh));
            
            return $update->rowCount();
        }
        public function KhachhangGetbyId($idkh) {
            $getKh = $this->connect->prepare("select * from khach_hang where ID_KH=?");
            $getKh->setFetchMode(PDO::FETCH_OBJ);
            $getKh->execute(array($idkh));
            
            return $getKh->fetch();
        }
        public function KhachhangGetNamebyId($idkh){
            $getKh = $this->connect->prepare("select TENKH from khach_hang where ID_KH=?");
            $getKh->setFetchMode(PDO::FETCH_ASSOC);
            $getKh->execute(array($idkh));
        
            $result = $getKh->fetch();
            if ($result) {
                return $result['TENKH'];
            } else {
                return null;
            }
        }
        public function KhachhangSearchName($text){
            $getKh = $this->connect->prepare("select * from khach_hang where TENKH LIKE '$text%'");
            $getKh->setFetchMode(PDO::FETCH_OBJ);
            $getKh->execute();

            return $getKh->fetchAll();
        }
        public function KhachhangIdLonNhat(){
            $getDb = $this->connect->prepare("select * from khach_hang WHERE ID_KH = (select max(ID_KH) from khach_hang)");
            $getDb->setFetchMode(PDO::FETCH_OBJ);
            $getDb->execute();
            
            return $getDb->fetch();
        }
    }
?>