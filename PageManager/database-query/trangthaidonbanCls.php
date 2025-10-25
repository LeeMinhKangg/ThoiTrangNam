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
    class TrangthaiDB extends Database{
        public function TrangthaiDBGetAll(){
            $getAll = $this->connect->prepare("select * from trangthai_donban");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute();

            return $getAll->fetchAll();
        }
        public function TrangthaiDBAdd($matrangthai,$tentrangthai, $mota) {
            $add = $this->connect->prepare("INSERT INTO trangthai_donban(MATRANGTHAI, TENTRANGTHAI, MOTA) VALUES (?,?,?)");
            $add->execute(array($matrangthai,$tentrangthai, $mota));
            
            return $add->rowCount();
        }
        public function TrangthaiDBDelete($idtrangthai) {
            $del = $this->connect->prepare("delete from trangthai_donban where ID_TTDB = ?");
            $del->execute(array($idtrangthai));

            return $del->rowCount();
        }
        public function TrangthaiDBUpdate($matrangthai,$tentrangthai, $mota, $idttdb) {
            $update = $this->connect->prepare("UPDATE trangthai_donban SET MATRANGTHAI = ?, TENTRANGTHAI = ?, MOTA = ?"
                                                . " WHERE ID_TTDB = ?");
            $update->execute(array($matrangthai,$tentrangthai, $mota, $idttdb));
            
            return $update->rowCount();
        }
        public function TrangthaiDBGetbyId($idttdb) {
            $getTh = $this->connect->prepare("select * from trangthai_donban where ID_TTDB=?");
            $getTh->setFetchMode(PDO::FETCH_OBJ);
            $getTh->execute(array($idttdb));
            
            return $getTh->fetch();
        }
        public function TrangthaiDBGetbyCode($code) {
            $getTh = $this->connect->prepare("select * from trangthai_donban where MATRANGTHAI=?");
            $getTh->setFetchMode(PDO::FETCH_OBJ);
            $getTh->execute(array($code));
            
            return $getTh->fetch();
        }
        public function TrangthaiDBGetNamebyId($idttdb){
            $getTh = $this->connect->prepare("select TENTRANGTHAI from trangthai_donban where ID_TTDB=?");
            $getTh->setFetchMode(PDO::FETCH_ASSOC);
            $getTh->execute(array($idttdb));
        
            $result = $getTh->fetch();
            if ($result) {
                return $result['TENTH'];
            } else {
                return null;
            }
        }
        public function TrangthaiDBSearchName($text){
            $getTh = $this->connect->prepare("select * from trangthai_donban where TENTRANGTHAI LIKE '$text%'");
            $getTh->setFetchMode(PDO::FETCH_OBJ);
            $getTh->execute();

            return $getTh->fetchAll();
        }
    }
?>