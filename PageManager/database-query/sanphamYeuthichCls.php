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
    class SanphamYT extends Database{
        public function SanphamYTGetAll(){
            $getAll = $this->connect->prepare("select * from sanpham_yeuthich");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute();

            return $getAll->fetchAll();
        }
        public function SanphamYTAdd($ngayyeuthich, $idtk, $idsp) {
            $add = $this->connect->prepare("INSERT INTO sanpham_yeuthich(NGAYYEUTHICH, ID_TK, ID_SP) VALUES (?,?,?)");
            $add->execute(array($ngayyeuthich, $idtk, $idsp));
            
            return $add->rowCount();
        }
        public function SanphamYTDelete($idspyt) {
            $del = $this->connect->prepare("delete from sanpham_yeuthich where ID_SPYT=?");
            $del->execute(array($idspyt));

            return $del->rowCount();
        }
        public function SanphamYTGetByIDTK($idtk){
            $getAll = $this->connect->prepare("select * from sanpham_yeuthich where ID_TK = ?");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute(array($idtk));

            return $getAll->fetchAll();
        }
        public function SanphamYTGetByIDSP($idsp){
            $getAll = $this->connect->prepare("select * from sanpham_yeuthich where ID_SP = ?");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute(array($idsp));

            return $getAll->fetchAll();
        }
        public function SanphamYTGetByIDTKAndIDSP($idtk, $idsp){
            $getAll = $this->connect->prepare("select * from sanpham_yeuthich where ID_TK = ? AND ID_SP = ?");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute(array($idtk, $idsp));

            return $getAll->fetch();
        }
        // public function TaikhoanKHUpdate($username, $password, $ngaytao, $idkh, $idtk) {
        //     $update = $this->connect->prepare("UPDATE tai_khoan SET USERNAME = ?, PASSWORD = ?, NGAYTAO = ?, ID_KH = ?"
        //                                         . " WHERE ID_TK = ?");
        //     $update->execute(array($username, $password, $ngaytao, $idkh, $idtk));
            
        //     return $update->rowCount();
        // }
    }
?>