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
    class Giohang extends Database{
        public function GiohangGetAll(){
            $getAll = $this->connect->prepare("select * from gio_hang");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute();

            return $getAll->fetchAll();
        }
        public function GiohangAdd($ngaytao, $tongsosp, $tongphu, $magiamgia, $tongcong, $idtk) {
            $add = $this->connect->prepare("INSERT INTO gio_hang(NGAYTAO, TONGSOSP, TONGPHU, MAGIAMGIA, TONGCONG, ID_TK) VALUES (?,?,?,?,?,?)");
            $add->execute(array($ngaytao, $tongsosp, $tongphu, $magiamgia, $tongcong, $idtk));
            
            return $add->rowCount();
        }
        public function GiohangDelete($idgh) {
            $del = $this->connect->prepare("delete from gio_hang where ID_GH=?");
            $del->execute(array($idgh));

            return $del->rowCount();
        }
        public function GiohangUpdate($ngaytao, $tongsosp, $tongphu, $magiamgia, $tongcong, $idtk, $idgh) {
            $update = $this->connect->prepare("UPDATE gio_hang SET NGAYTAO = ?, TONGSOSP = ?, TONGPHU = ?, MAGIAMGIA = ?, TONGCONG = ?, ID_TK = ?"
                                                . " WHERE ID_GH = ?");
            $update->execute(array($ngaytao, $tongsosp, $tongphu, $magiamgia, $tongcong, $idtk, $idgh));
            
            return $update->rowCount();
        }
        public function GiohangUpdate2($tongsosp, $tongphu, $magiamgia, $tongcong, $idgh) {
            $update = $this->connect->prepare("UPDATE gio_hang SET TONGSOSP = ?, TONGPHU = ?, MAGIAMGIA = ?, TONGCONG = ?"
                                                . " WHERE ID_GH = ?");
            $update->execute(array($tongsosp, $tongphu, $magiamgia, $tongcong, $idgh));
            
            return $update->rowCount();
        }
        public function GiohangGetbyId($idgh) {
            $getGh = $this->connect->prepare("select * from gio_hang where ID_GH=?");
            $getGh->setFetchMode(PDO::FETCH_OBJ);
            $getGh->execute(array($idgh));
            
            return $getGh->fetch();
        }
        public function GiohangGetbyIdTK($idtk) {
            $getGh = $this->connect->prepare("select * from gio_hang where ID_TK = ?");
            $getGh->setFetchMode(PDO::FETCH_OBJ);
            $getGh->execute(array($idtk));
            
            return $getGh->fetch();
        }
        public function GiohangGetLassID(){
            $getGh = $this->connect->prepare("select * from gio_hang WHERE ID_GH = (select max(ID_GH) from gio_hang)");
            $getGh->setFetchMode(PDO::FETCH_OBJ);
            $getGh->execute();
            
            return $getGh->fetch();
        }
    }
?>