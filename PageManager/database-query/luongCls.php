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
    class Luong extends Database{
        public function LuongGetAll(){
            $getAll = $this->connect->prepare("select * from luong");
            $getAll->setFetchMode(PDO::FETCH_OBJ);
            $getAll->execute();

            return $getAll->fetchAll();
        }
        public function LuongAdd($ngaythanhtoan, $luongcoban, $songaythieu, $luongcuathang, $conlai, $thuong, $lydothuong, $phat, $lydophat, $phucap, $tongcong, $idnv) {
            $add = $this->connect->prepare("INSERT INTO luong(NGAYTHANHTOAN, LUONGCOBAN, SONGAYTHIEU, LUONGCUATHANG, CONLAI, THUONG, LYDOTHUONG, PHAT, LYDOPHAT, PHUCAP, TONGCONG, ID_NV) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
            $add->execute(array($ngaythanhtoan, $luongcoban, $songaythieu, $luongcuathang, $conlai, $thuong, $lydothuong, $phat, $lydophat, $phucap, $tongcong, $idnv));
            
            return $add->rowCount();
        }
        public function LuongDelete($idluong) {
            $del = $this->connect->prepare("delete from luong where ID_LUONG=?");
            $del->execute(array($idluong));

            return $del->rowCount();
        }
        public function LuongUpdate($ngaythanhtoan, $luongcoban, $songaythieu, $luongcuathang, $conlai, $thuong, $lydothuong, $phat, $lydophat, $phucap, $tongcong, $idnv, $idluong) {
            $update = $this->connect->prepare("UPDATE luong SET NGAYTHANHTOAN = ?, LUONGCOBAN = ?, SONGAYTHIEU = ?, LUONGCUATHANG = ?, CONLAI = ?, THUONG = ?, LYDOTHUONG = ?, PHAT =?, LYDOPHAT =?, PHUCAP = ?, TONGCONG =? , ID_NV = ?"
                                                . " WHERE ID_LUONG = ?");
            $update->execute(array($ngaythanhtoan, $luongcoban, $songaythieu, $luongcuathang, $conlai, $thuong, $lydothuong, $phat, $lydophat, $phucap, $tongcong, $idnv, $idluong));
            
            return $update->rowCount();
        }
        public function LuongGetbyId($idluong) {
            $getLuong = $this->connect->prepare("select * from luong where ID_LUONG=?");
            $getLuong->setFetchMode(PDO::FETCH_OBJ);
            $getLuong->execute(array($idluong));
            
            return $getLuong->fetch();
        }
        public function LuongGetbyIdNhanvien($idnv) {
            $getLuong = $this->connect->prepare("select * from luong where ID_NV=?");
            $getLuong->setFetchMode(PDO::FETCH_OBJ);
            $getLuong->execute(array($idnv));
            
            return $getLuong->fetchAll();
        }
        public function LuongGetbyIdNhanvienAndThangNam($idnv, $luongcuathang) {
            $getLuong = $this->connect->prepare("select * from luong where ID_NV = ? AND LUONGCUATHANG = ?");
            $getLuong->setFetchMode(PDO::FETCH_OBJ);
            $getLuong->execute(array($idnv, $luongcuathang));
            
            return $getLuong->fetch();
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