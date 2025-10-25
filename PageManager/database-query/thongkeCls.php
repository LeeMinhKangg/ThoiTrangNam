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
    class Thongke extends Database{
        public function ThongkeGetAll(){
            $getAll = $this->connect->prepare("select * from thong_ke");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute();

            return $getAll->fetchAll();
        }
        public function ThongkeAdd($tenthongke, $ngaytk, $tungay, $denngay, $songayhoatdong, $idnv) {
            $add = $this->connect->prepare("INSERT INTO thong_ke(TENTHONGKE, NGAYTK, TUNGAY, DENNGAY, SONGAYHOATDONG, ID_NV) VALUES (?,?,?,?,?,?)");
            $add->execute(array($tenthongke, $ngaytk, $tungay, $denngay, $songayhoatdong, $idnv));
            
            return $add->rowCount();
        }
        public function ThongkeDelete($idthongke) {
            $del = $this->connect->prepare("delete from thong_ke where ID_THONGKE=?");
            $del->execute(array($idthongke));

            return $del->rowCount();
        }
        public function ThongkeUpdate($tenthongke, $ngaytk, $tungay, $denngay, $songayhoatdong, $idnv, $idtk) {
            $update = $this->connect->prepare("UPDATE thong_ke SET TENTHONGKE = ?, NGAYTK = ?, TUNGAY = ?, DENNGAY = ?, SONGAYHOATDONG = ?, ID_NV = ?"
                                                . " WHERE ID_THONGKE = ?");
            $update->execute(array($tenthongke, $ngaytk, $tungay, $denngay, $songayhoatdong, $idnv, $idtk));
            
            return $update->rowCount();
        }
        public function ThongkeGetbyId($idthongke) {
            $getTk = $this->connect->prepare("select * from thong_ke where ID_THONGKE=?");
            $getTk->setFetchMode(PDO::FETCH_OBJ);
            $getTk->execute(array($idthongke));
            
            return $getTk->fetch();
        }
        public function ThongkeGetbyIdNhanvien($idnv) {
            $getTk = $this->connect->prepare("select * from thong_ke where ID_NV =?");
            $getTk->setFetchMode(PDO::FETCH_OBJ);
            $getTk->execute(array($idnv));
            
            return $getTk->fetchAll();
        }
        public function ThongkeGetbyIdNV($idnv) {
            $getTk = $this->connect->prepare("select * from thong_ke where ID_NV = ?");
            $getTk->setFetchMode(PDO::FETCH_OBJ);
            $getTk->execute(array($idnv));
            
            return $getTk->fetchAll();
        }
        public function ThongkeGetNamebyId($idthongke){
            $getTk = $this->connect->prepare("select TENTHONGKE from thong_ke where ID_THONGKE=?");
            $getTk->setFetchMode(PDO::FETCH_ASSOC);
            $getTk->execute(array($idthongke));
        
            $result = $getTk->fetch();
            if ($result) {
                return $result['TENTHONGKE'];
            } else {
                return null;
            }
        }
    }
?>