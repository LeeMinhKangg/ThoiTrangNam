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
    class Phanquyen extends Database{
        public function PhanquyenGetAll(){
            $getAll = $this->connect->prepare("select * from phan_quyen");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute();

            return $getAll->fetchAll();
        }
        public function PhanquyenAdd($maquyenql, $tenquyen, $mota, $ngayapdung, $trangthai) {
            $add = $this->connect->prepare("INSERT INTO phan_quyen(MAQUYENQL, TENQUYEN, MOTA, NGAYAPDUNG, TRANGTHAI) VALUES (?,?,?,?,?)");
            $add->execute(array($maquyenql, $tenquyen, $mota, $ngayapdung, $trangthai));
            
            return $add->rowCount();
        }
        public function PhanquyenDelete($idpq) {
            $del = $this->connect->prepare("delete from phan_quyen where ID_PQ=?");
            $del->execute(array($idpq));

            return $del->rowCount();
        }
        public function PhanquyenUpdate($maquyenql, $tenquyen, $mota, $ngayapdung, $trangthai, $idpq) {
            $update = $this->connect->prepare("UPDATE phan_quyen SET MAQUYENQL = ?, TENQUYEN = ?, MOTA = ?, NGAYAPDUNG = ?, TRANGTHAI = ?"
                                                . " WHERE ID_PQ = ?");
            $update->execute(array($maquyenql, $tenquyen, $mota, $ngayapdung, $trangthai, $idpq));
            
            return $update->rowCount();
        }
        public function PhanquyenGetbyId($idpq) {
            $getPq = $this->connect->prepare("select * from phan_quyen where ID_PQ=?");
            $getPq->setFetchMode(PDO::FETCH_OBJ);
            $getPq->execute(array($idpq));
            
            return $getPq->fetch();
        }
        public function PhanquyenGetNamebyId($idpq){
            $getPq = $this->connect->prepare("select TENQUYEN from phan_quyen where ID_PQ=?");
            $getPq->setFetchMode(PDO::FETCH_ASSOC);
            $getPq->execute(array($idpq));
        
            $result = $getPq->fetch();
            if ($result) {
                return $result['TENQUYEN'];
            } else {
                return null;
            }
        }
        public function PhanquyenSearchName($text){
            $getCv = $this->connect->prepare("select * from phan_quyen where TENQUYEN LIKE '$text%'");
            $getCv->setFetchMode(PDO::FETCH_OBJ);
            $getCv->execute();

            return $getCv->fetchAll();
        }
        public function PhanquyenGetbyMQ($maquyenql){
            $getCv = $this->connect->prepare("select * from phan_quyen where MAQUYENQL =  ?");
            $getCv->setFetchMode(PDO::FETCH_OBJ);
            $getCv->execute(array($maquyenql));

            return $getCv->fetch();
        }
    }
?>