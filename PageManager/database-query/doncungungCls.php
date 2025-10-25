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
    class Doncungung extends Database{
        public function DoncungungGetAll(){
            $getAll = $this->connect->prepare("select * from don_cung_ung");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute();

            return $getAll->fetchAll();
        }
        public function DoncungungAdd($maso, $ngaycungung, $tongtienhang, $tienthue, $tongcong, $idncu, $idnv, $idthongke, $idthue) {
            $add = $this->connect->prepare("INSERT INTO don_cung_ung(MASO, NGAYCUNGUNG, TONGTIENHANG, TIENTHUE, TONGCONG, ID_NCU, ID_NV, ID_THONGKE, ID_THUE) VALUES (?,?,?,?,?,?,?,?,?)");
            $add->execute(array($maso, $ngaycungung, $tongtienhang, $tienthue, $tongcong, $idncu, $idnv, $idthongke, $idthue));
            
            return $add->rowCount();
        }
        public function DoncungungDelete($iddoncungung) {
            $del = $this->connect->prepare("delete from don_cung_ung where ID_DCU=?");
            $del->execute(array($iddoncungung));

            return $del->rowCount();
        }
        public function DoncungungUpdate($maso, $ngaycungung, $tongtienhang, $tienthue, $tongcong, $idncu, $idnv, $idthongke, $idthue, $iddcu) {
            $update = $this->connect->prepare("UPDATE don_cung_ung SET MASO = ?, NGAYCUNGUNG = ?, TONGTIENHANG = ?, TIENTHUE = ?, TONGCONG = ?, ID_NCU = ?, ID_NV = ?, ID_THONGKE = ?, ID_THUE = ?"
                                                . " WHERE ID_DCU = ?");
            $update->execute(array($maso, $ngaycungung, $tongtienhang, $tienthue, $tongcong, $idncu, $idnv, $idthongke, $idthue, $iddcu));
            
            return $update->rowCount();
        }
        public function DoncungungUpdate2($tongtienhang, $tienthue, $tongcong, $iddcu) {
            $update = $this->connect->prepare("UPDATE don_cung_ung SET TONGTIENHANG = ?, TIENTHUE = ?, TONGCONG = ?"
                                                . " WHERE ID_DCU = ?");
            $update->execute(array($tongtienhang, $tienthue, $tongcong, $iddcu));
            
            return $update->rowCount();
        }
        public function DonnhapUpdate2($tongtienhang,$tienthue,$tongcong, $iddn) {
            $update = $this->connect->prepare("UPDATE don_cung_ung SET TONGTIENHANG = ?, TIENTHUE = ?, TONGCONG  = ?"
                                                . " WHERE ID_DCU = ?");
            $update->execute(array($tongtienhang,$tienthue,$tongcong, $iddn));
            
            return $update->rowCount();
        }
        public function DoncungungGetbyId($iddoncungung) {
            $getDcu = $this->connect->prepare("select * from don_cung_ung where ID_DCU=?");
            $getDcu->setFetchMode(PDO::FETCH_OBJ);
            $getDcu->execute(array($iddoncungung));
            
            return $getDcu->fetch();
        }
        public function DoncungungGetbyIdNCU($idncu) {
            $getDcu = $this->connect->prepare("select * from don_cung_ung where ID_NCU = ?");
            $getDcu->setFetchMode(PDO::FETCH_OBJ);
            $getDcu->execute(array($idncu));
            
            return $getDcu->fetchAll();
        }
        public function DoncungungGetbyIdThue($idthue) {
            $getDcu = $this->connect->prepare("select * from don_cung_ung where ID_THUE = ?");
            $getDcu->setFetchMode(PDO::FETCH_OBJ);
            $getDcu->execute(array($idthue));
            
            return $getDcu->fetchAll();
        }
        public function DoncungungGetbyIdNV($idnv) {
            $getDcu = $this->connect->prepare("select * from don_cung_ung where ID_NV = ?");
            $getDcu->setFetchMode(PDO::FETCH_OBJ);
            $getDcu->execute(array($idnv));
            
            return $getDcu->fetchAll();
        }
        public function DonnhapSearchByNhacungung($idncu) {
            $getNcu = $this->connect->prepare("select * from don_cung_ung where ID_NCU=?");
            $getNcu->setFetchMode(PDO::FETCH_OBJ);
            $getNcu->execute(array($idncu));
            
            return $getNcu->fetchAll();
        }
        public function DonnhapIdLonNhat(){
            $getDcu = $this->connect->prepare("select * from don_cung_ung WHERE ID_DCU = (select max(ID_DCU) from don_cung_ung)");
            $getDcu->setFetchMode(PDO::FETCH_OBJ);
            $getDcu->execute();
            
            return $getDcu->fetch();
        }
        public function DonnhapGetByNgay($tungay, $denngay) {
            $getDcu = $this->connect->prepare("select * from don_cung_ung where NGAYCUNGUNG >= ? and NGAYCUNGUNG <= ?");
            $getDcu->setFetchMode(PDO::FETCH_OBJ);
            $getDcu->execute(array($tungay, $denngay));
            
            return $getDcu->fetchAll();
        }
        // public function LuongGetNamebyId($idphanloai){
        //     $getTk = $this->connect->prepare("select TENPL from phan_loai where ID_PL=?");
        //     $getTk->setFetchMode(PDO::FETCH_ASSOC);
        //     $getTk->execute(array($idphanloai));
        
        //     $result = $getTk->fetch();
        //     if ($result) {
        //         return $result['TENPL'];
        //     } else {
        //         return null;
        //     }
        // }
    }
?>