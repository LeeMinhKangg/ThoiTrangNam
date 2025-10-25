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
    class SanphamGG extends Database{
        public function SanphamGGGetAll(){
            $getAll = $this->connect->prepare("select * from san_pham_giam_gia");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute();

            return $getAll->fetchAll();
        }
        public function SanphamGGAdd($idsp, $idgg) {
            $add = $this->connect->prepare("INSERT INTO san_pham_giam_gia(ID_SP, ID_GG) VALUES (?,?)");
            $add->execute(array($idsp, $idgg));
            
            return $add->rowCount();
        }
        public function SanphamGGDelete($idspgg) {
            $del = $this->connect->prepare("delete from san_pham_giam_gia where ID_SPGG=?");
            $del->execute(array($idspgg));

            return $del->rowCount();
        }
        public function SanphamGGGetByIDSP($idsp){
            $getAll = $this->connect->prepare("select * from sanpham_yeuthich where ID_TK = ?");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute(array($idsp));

            return $getAll->fetchAll();
        }
        // public function SanphamYTGetByIDSP($idsp){
        //     $getAll = $this->connect->prepare("select * from sanpham_yeuthich where ID_SP = ?");
        //     $getAll->setFetchMode(PDO::FETCH_OBJ);
        //     $getAll->execute(array($idsp));

        //     return $getAll->fetchAll();
        // }
        // public function SanphamYTGetByIDTKAndIDSP($idtk, $idsp){
        //     $getAll = $this->connect->prepare("select * from sanpham_yeuthich where ID_TK = ? AND ID_SP = ?");
        //     $getAll->setFetchMode(PDO::FETCH_OBJ);
        //     $getAll->execute(array($idtk, $idsp));

        //     return $getAll->fetch();
        // }
        public function SanphamGGUpdate($idsp, $idgg, $idspgg) {
            $update = $this->connect->prepare("UPDATE san_pham_giam_gia SET ID_SP = ?, ID_GG = ?"
                                                . " WHERE ID_SPGG = ?");
            $update->execute(array($idsp, $idgg, $idspgg));
            
            return $update->rowCount();
        }
    }
?>