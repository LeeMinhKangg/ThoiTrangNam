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
    class HanghoaTT extends Database{
        public function HanghoaTTGetAll(){
            $getAll = $this->connect->prepare("select * from hanghoa_thuoctinh");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute();

            return $getAll->fetchAll();
        }
        public function HanghoaTTAdd($anh1, $anh2, $anh3, $mota, $mau, $size, $thongtinsanpham, $chatlieu, $tags, $idsp) {
            $add = $this->connect->prepare("INSERT INTO hanghoa_thuoctinh(ANH1, ANH2, ANH3, MOTA, MAU, SIZE, THONGTINSANPHAM, CHATLIEU, TAGS, ID_SP) VALUES (?,?,?,?,?,?,?,?,?,?)");
            $add->execute(array($anh1, $anh2, $anh3, $mota, $mau, $size, $thongtinsanpham, $chatlieu, $tags, $idsp));
            
            return $add->rowCount();
        }
        public function HanghoaTTDelete($idhhtt) {
            $del = $this->connect->prepare("delete from hanghoa_thuoctinh where ID_HHTT = ?");
            $del->execute(array($idhhtt));

            return $del->rowCount();
        }
        public function HanghoaTTDeleteByIDSP($idsp) {
            $del = $this->connect->prepare("delete from hanghoa_thuoctinh where ID_SP = ?");
            $del->execute(array($idsp));

            return $del->rowCount();
        }
        public function HanghoaTTGetByIDSP($idsp){
            $getAll = $this->connect->prepare("select * from hanghoa_thuoctinh where ID_SP = ?");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute(array($idsp));

            return $getAll->fetch();
        }
        public function HanghoaTTGetByID($idhhtt){
            $getAll = $this->connect->prepare("select * from hanghoa_thuoctinh where ID_HHTT = ?");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute(array($idhhtt));

            return $getAll->fetch();
        }
        public function HanghoaTTUpdate($anh1, $anh2, $anh3, $mota, $mau, $size, $thongtinsanpham, $chatlieu, $tags, $idsp, $idhhtt) {
            $update = $this->connect->prepare("UPDATE hanghoa_thuoctinh SET ANH1 = ?, ANH2 = ?, ANH3 = ?, MOTA = ?, MAU = ?, SIZE = ?, THONGTINSANPHAM = ?, CHATLIEU = ?, TAGS = ?, ID_SP = ?"
                                                . " WHERE ID_HHTT = ?");
            $update->execute(array($anh1, $anh2, $anh3, $mota, $mau, $size, $thongtinsanpham, $chatlieu, $tags, $idsp, $idhhtt));
            
            return $update->rowCount();
        }
    }
?>