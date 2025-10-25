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
    class Nhanvien extends Database{
        public function NhanvienGetAll(){
            $getAll = $this->connect->prepare("select * from nhan_vien");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute();

            return $getAll->fetchAll();
        }
        public function NhanvienAdd($tennv, $gioitinh, $ngaysinh,$cccd, $sdt, $diachi, $email,$ngaybatdaulam,$hinhanh, $idcv) {
            $add = $this->connect->prepare("INSERT INTO nhan_vien(TENNV, GIOITINH, NGAYSINH, CCCD, SDT, DIACHI, EMAIL, NGAYBATDAULAM, HINHANH, ID_CV) VALUES (?,?,?,?,?,?,?,?,?,?)");
            $add->execute(array($tennv, $gioitinh, $ngaysinh,$cccd, $sdt, $diachi, $email, $ngaybatdaulam,$hinhanh, $idcv));
            
            return $add->rowCount();
        }
        public function NhanvienDelete($idnhanvien) {
            $del = $this->connect->prepare("delete from nhan_vien where ID_NV=?");
            $del->execute(array($idnhanvien));

            return $del->rowCount();
        }
        public function NhanvienUpdate($tennv, $gioitinh, $ngaysinh,$cccd, $sdt, $diachi,$email,$ngaybatdaulam,$hinhanh,$idcv,$idnv) {
            $update = $this->connect->prepare("UPDATE nhan_vien SET TENNV = ?, GIOITINH = ?, NGAYSINH = ?,CCCD = ?, SDT = ?, DIACHI = ?, EMAIL = ?, NGAYBATDAULAM = ?,HINHANH= ?, ID_CV = ?"
                                                . " WHERE ID_NV = ?");
            $update->execute(array($tennv, $gioitinh, $ngaysinh,$cccd, $sdt, $diachi,$email,$ngaybatdaulam,$hinhanh, $idcv,$idnv));
            
            return $update->rowCount();
        }
        public function NhanvienGetbyId($idnhanvien) {
            $getNv = $this->connect->prepare("select * from nhan_vien where ID_NV=?");
            $getNv->setFetchMode(PDO::FETCH_OBJ);
            $getNv->execute(array($idnhanvien));
            
            return $getNv->fetch();
        }
        public function NhanvienGetNamebyId($idnhanvien){
            $getNv = $this->connect->prepare("select TENNV from nhan_vien where ID_NV=?");
            $getNv->setFetchMode(PDO::FETCH_ASSOC);
            $getNv->execute(array($idnhanvien));
        
            $result = $getNv->fetch();
            if ($result) {
                return $result['TENNV'];
            } else {
                return null;
            }
        }
        public function NhanvienOfChucvu($idcv){
            $getNv = $this->connect->prepare("select * from nhan_vien where ID_CV = ?");
            $getNv->setFetchMode(PDO::FETCH_OBJ);
            $getNv->execute(array($idcv));

            return $getNv->fetchAll();
        }
        public function NhanvienSearchName($text){
            $getNv = $this->connect->prepare("select * from nhan_vien where TENNV LIKE '$text%'");
            $getNv->setFetchMode(PDO::FETCH_OBJ);
            $getNv->execute();

            return $getNv->fetchAll();
        }
    }
?>