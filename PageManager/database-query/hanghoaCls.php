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
    class Sanpham extends Database{
        public function SanphamGetAll(){
            $getAll = $this->connect->prepare("select * from san_pham");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute();

            return $getAll->fetchAll();
        }
        public function SanphamAdd($tensp, $donvitinh, $soluong, $hinhanh, $idphanloai, $idthuonghieu, $gianhap, $idgg) {
            $add = $this->connect->prepare("INSERT INTO san_pham(TENSP, DONVITINH, SOLUONG, HINHANH, ID_PL, ID_TH,GIANHAP,ID_GG) VALUES (?,?,?,?,?,?,?,?)");
            $add->execute(array($tensp, $donvitinh, $soluong, $hinhanh, $idphanloai, $idthuonghieu, $gianhap, $idgg));
            
            return $add->rowCount();
        }
        public function SanphamDelete($idsp) {
            $del = $this->connect->prepare("delete from san_pham where ID_SP=?");
            $del->execute(array($idsp));

            return $del->rowCount();
        }
        public function SanphamUpdate($tensp, $donvitinh, $soluong, $hinhanh, $idphanloai, $idthuonghieu,$gianhap,$idgg, $idhh) {
            $update = $this->connect->prepare("UPDATE san_pham SET TENSP = ?, DONVITINH = ?, SOLUONG = ?, HINHANH = ?, ID_PL = ?, ID_TH = ?, GIANHAP = ?, ID_GG = ?"
                                                . " WHERE ID_SP = ?");
            $update->execute(array($tensp, $donvitinh, $soluong, $hinhanh, $idphanloai, $idthuonghieu, $gianhap,$idgg, $idhh));
            
            return $update->rowCount();
        }
        public function SanphamGetbyId($idsp) {
            $getSp = $this->connect->prepare("select * from san_pham where ID_SP=?");
            $getSp->setFetchMode(PDO::FETCH_OBJ);
            $getSp->execute(array($idsp));
            
            return $getSp->fetch();
        }
        public function SanphamGetbyIdGiamgia($idgg) {
            $getSp = $this->connect->prepare("select * from san_pham where ID_GG = ?");
            $getSp->setFetchMode(PDO::FETCH_OBJ);
            $getSp->execute(array($idgg));
            
            return $getSp->fetchAll();
        }
        public function SanphamGetNamebyId($idsp){
            $getSp = $this->connect->prepare("select TENSP from san_pham where ID_SP=?");
            $getSp->setFetchMode(PDO::FETCH_ASSOC);
            $getSp->execute(array($idsp));
        
            $result = $getSp->fetch();
            if ($result) {
                return $result['TENSP'];
            } else {
                return null;
            }
        }
        public function SanphamOfPhanloai($idpl){
            $getSp = $this->connect->prepare("select * from san_pham where ID_PL = ?");
            $getSp->setFetchMode(PDO::FETCH_OBJ);
            $getSp->execute(array($idpl));

            return $getSp->fetchAll();
        }
        public function SanphamOfThuonghieu($idth){
            $getSp = $this->connect->prepare("select * from san_pham where ID_TH = ?");
            $getSp->setFetchMode(PDO::FETCH_OBJ);
            $getSp->execute(array($idth));

            return $getSp->fetchAll();
        }
        public function SanphamIdLonNhat(){
            $getSp = $this->connect->prepare("select * from san_pham WHERE ID_SP = (select max(ID_SP) from san_pham)");
            $getSp->setFetchMode(PDO::FETCH_OBJ);
            $getSp->execute();
            
            return $getSp->fetch();
        }
        public function SanphamUpdateSL($soluong, $idhh) {
            $update = $this->connect->prepare("UPDATE san_pham SET SOLUONG = ?"
                                                . " WHERE ID_SP = ?");
            $update->execute(array($soluong, $idhh));
            
            return $update->rowCount();
        }
        public function SanphamSearchName($text){
            $getSp = $this->connect->prepare("select * from san_pham where TENSP LIKE '%$text%'");
            $getSp->setFetchMode(PDO::FETCH_OBJ);
            $getSp->execute();

            return $getSp->fetchAll();
        }
    }
?>