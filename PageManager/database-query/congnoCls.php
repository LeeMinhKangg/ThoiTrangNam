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
    class Congno extends Database{
        public function CongnoGetAll(){
            $getAll = $this->connect->prepare("select * from cong_no");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute();

            return $getAll->fetchAll();
        }
        public function CongnoAdd($ngayphatsinh, $sotienno, $sotientra, $conlai, $idthongke, $iddb, $idkh) {
            $add = $this->connect->prepare("INSERT INTO cong_no(NGAYPHATSINH, SOTIENNO, SOTIENTRA, CONLAI, ID_THONGKE, ID_DB, ID_KH) VALUES (?,?,?,?,?,?,?)");
            $add->execute(array($ngayphatsinh, $sotienno, $sotientra, $conlai, $idthongke, $iddb, $idkh));
            
            return $add->rowCount();
        }
        public function CongnoDelete($idcn) {
            $del = $this->connect->prepare("delete from cong_no where ID_CN=?");
            $del->execute(array($idcn));

            return $del->rowCount();
        }
        public function CongnoUpdate($ngayphatsinh, $sotienno, $sotientra, $conlai, $idthongke, $iddb, $idkh, $idcn) {
            $update = $this->connect->prepare("UPDATE cong_no SET NGAYPHATSINH = ?, SOTIENNO = ?, SOTIENTRA = ?, CONLAI = ?, ID_THONGKE = ?, ID_DB = ?, ID_KH = ?"
                                                . " WHERE ID_CN = ?");
            $update->execute(array($ngayphatsinh, $sotienno, $sotientra, $conlai, $idthongke, $iddb, $idkh, $idcn));
            
            return $update->rowCount();
        }
        public function CongnoUpdate2($sotientra, $conlai, $idcn) {
            $update = $this->connect->prepare("UPDATE cong_no SET SOTIENTRA = ?, CONLAI = ?"
                                                . " WHERE ID_CN = ?");
            $update->execute(array($sotientra, $conlai, $idcn));
            
            return $update->rowCount();
        }
        public function CongnoUpdate3($sotienno, $sotientra, $conlai, $idcn) {
            $update = $this->connect->prepare("UPDATE cong_no SET SOTIENNO = ?, SOTIENTRA = ?, CONLAI = ?"
                                                . " WHERE ID_CN = ?");
            $update->execute(array($sotienno, $sotientra,$conlai, $idcn));
            
            return $update->rowCount();
        }
        public function CongnoGetbyId($idcn) {
            $getCn = $this->connect->prepare("select * from cong_no where ID_CN=?");
            $getCn->setFetchMode(PDO::FETCH_OBJ);
            $getCn->execute(array($idcn));
            
            return $getCn->fetch();
        }
        public function CongnoGetbyIdDB($iddb) {
            $getCn = $this->connect->prepare("select * from cong_no where ID_DB=?");
            $getCn->setFetchMode(PDO::FETCH_OBJ);
            $getCn->execute(array($iddb));
            
            return $getCn->fetch();
        }
        public function CongnoGetbyNgay($tungay, $denngay) {
            $getCn = $this->connect->prepare("select * from cong_no where NGAYPHATSINH >= ? and NGAYPHATSINH <= ?");
            $getCn->setFetchMode(PDO::FETCH_OBJ);
            $getCn->execute(array($tungay, $denngay));
            
            return $getCn->fetchAll();
        }
        public function CongnoGetbyIdKhachhang($idkh) {
            $getCn = $this->connect->prepare("select * from cong_no where ID_KH=?");
            $getCn->setFetchMode(PDO::FETCH_OBJ);
            $getCn->execute(array($idkh));
            
            return $getCn->fetchAll();
        }
        public function CongnoGetNamebyId($idcn){
            $getCn = $this->connect->prepare("select SOTIENNO from cong_no where ID_CN=?");
            $getCn->setFetchMode(PDO::FETCH_ASSOC);
            $getCn->execute(array($idcn));
        
            $result = $getCn->fetch();
            if ($result) {
                return $result['SOTIENNO'];
            } else {
                return null;
            }
        }
    }
?>