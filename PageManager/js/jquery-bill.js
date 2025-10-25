$(document).ready(function(){
    var HHSLDefault = $("#tenhang").prop("selectedIndex");
    $(document).on("select2:select", "#tenkhachhang", function (e) { 
        var idkh = this.value;
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                var data = JSON.parse(this.responseText);
                document.getElementById("diachi").value = data.DIACHI;
                document.getElementById("sodienthoai").value = data.SODIENTHOAI;
            }
        };
        xhttp.open("GET", "./process/hoadonban/hoadonbanLoad.php?req=selectKH&idkh=" + idkh, true);
        xhttp.send();
    });
    $(document).on("select2:select", "#tennhacungung", function (e) { 
        var idncu = this.value;
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                var data = JSON.parse(this.responseText);
                document.getElementById("diachi").value = data.DIACHI;
                document.getElementById("sodienthoai").value = data.SODIENTHOAI;
            }
        };
        xhttp.open("GET", "./process/hoadonnhap/hoadonnhapLoad.php?req=selectNCU&idncu=" + idncu, true);
        xhttp.send();
    });
    $(document).on("select2:select", "#tennhanvien", function (e) { 
        var idnv = this.value;
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                var data = JSON.parse(this.responseText);
                document.getElementById("sodienthoai-nv").value = data.SODIENTHOAI;
            }
        };
        xhttp.open("GET", "./process/hoadonnhap/hoadonnhapLoad.php?req=selectNV&idnv=" + idnv, true);
        xhttp.send();
    });
    $(document).on("select2:select", "#tenthue", function (e) { 
        var idthue = this.value;
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                var data = JSON.parse(this.responseText);
                document.getElementById("tyle").value = data.TYLE;
            }
        };
        xhttp.open("GET", "./process/hoadonban/hoadonbanLoad.php?req=selectTHUE&idthue=" + idthue, true);
        xhttp.send();
    });
    $(document).on("select2:select", "#tenhang", function (e) { 
        var idhh = this.value;
        var sl = $("#soluong").val();
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                var data = JSON.parse(this.responseText);
                document.getElementById("donvitinh").value = data.DONVITINH;
                document.getElementById("dongiaban").value = data.DONGIABAN;
                document.getElementById("phanloai").value = data.PHANLOAI;
                document.getElementById("thanhtien").value = data.THANHTIEN;
            }
        };
        xhttp.open("GET", "./process/hoadonban/hoadonbanLoad.php?req=selectHH&idhh=" + idhh + "&soluong=" + sl, true);
        xhttp.send();
    });
    $(document).on("select2:select", "#tenhang-dn", function (e) { 
        var idhh = this.value;
        var sl = $("#soluong").val();
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                var data = JSON.parse(this.responseText);
                document.getElementById("donvitinh").value = data.DONVITINH;
                document.getElementById("dongiaban").value = data.GIANHAP;
                document.getElementById("phanloai").value = data.PHANLOAI;
                document.getElementById("thanhtien").value = data.THANHTIEN;
            }
        };
        xhttp.open("GET", "./process/hoadonnhap/hoadonnhapLoad.php?req=selectHH&idhh=" + idhh + "&soluong=" + sl, true);
        xhttp.send();
    });
    $(document).on("select2:select", "#giamgia", function (e) { 
        var idgg = this.value;
        var iddb = $("#iddb").val();
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                var data = JSON.parse(this.responseText);
                document.getElementById("tyleGG").value = data.TYLE;
                document.getElementById("tongtien").value = data.TONGTIEN;
                document.getElementById("sum").value = data.TONG;
            }
        };
        xhttp.open("GET", "./process/hoadonban/hoadonbanLoad.php?req=selectGG&idgg=" + idgg + "&iddb=" + iddb, true);
        xhttp.send();
    });
    $(document).on("change", "#soluong", function (e) { 
        var soluong = this.value;
        var dongia = $("#dongiaban").val();
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                var data = JSON.parse(this.responseText);
                document.getElementById("thanhtien").value = data.THANHTIEN;
            }
        };
        xhttp.open("GET", "./process/hoadonban/hoadonbanLoad.php?req=changeSL&dongia=" + dongia + "&soluong=" + soluong, true);
        xhttp.send();
    });
    $(".reset-hdb-top").on("click", function () { 
        $("#tenhang").val(null).trigger('change');
        $('#soluong').val('');
        $('#donvitinh').val('');
        $('#phanloai').val('');
        $('#dongiaban').val('');
        $('#thanhtien').val('');
    });
    $(".reset-hdb-bottom").on("click", function(){
        var conlai = $("#conlai-check").val();
        var iddb = $("#iddb").val();
        var cl = parseInt(conlai);
        if(isNaN(cl)){
            if(iddb == ""){
                window.location.href = "index.php?request=hoadonbanView";
            }
            else{
                event.preventDefault();
                alert("Vui lòng lưu hóa đơn để thực hiện tạo mới!");
            }
        }
        else{
            window.location.href = "index.php?request=hoadonbanView";
        }
    });
    $(".reset-hdn-bottom").on("click", function(){
        var iddn = $("#iddn").val();
        var tongcong = $("#tongcong-check").val();
        var tc = parseInt(tongcong);
        if(isNaN(tc)){
            if(iddn == ""){
                window.location.href = "index.php?request=hoadonnhapView";
            }
            else{
                event.preventDefault();
                alert("Vui lòng lưu hóa đơn để thực hiện tạo mới!");
            }
        }
        else{
            window.location.href = "index.php?request=hoadonnhapView";
        }
    });
    $(".cancel-hdb").on("click", function(){
        var iddb = $("#iddb").val();
        if(iddb == ""){
            alert("Hóa đơn sẵn sàng tạo!");
        }
        else{
            window.location.href = "./process/hoadonban/hoadonbanAct.php?reqact=cancel&iddb="+iddb;
        }     
    });
    $(".cancel-hdn").on("click", function(){
        var iddn = $("#iddn").val();
        if(iddn == ""){
            
        }
        else{
            window.location.href = "./process/hoadonnhap/hoadonnhapAct.php?reqact=cancel&iddn="+iddn;
        }     
    });
    $("#form-bill-top").submit(function(event){
        var conlai = $("#conlai-check").val();
        var cl = parseInt(conlai);
        if(!isNaN(cl)){
            event.preventDefault();
            alert("Hóa đơn đã hoàn thành!");
        }
        else{
            var nhanvien = $('#tennhanvien').val();
            var thue = $('#tenthue').val();
            var khachhang = $('#tenkhachhang').val();
            var hang = $('#tenhang').val();
            var soluong = $('#soluong').val();
            if(nhanvien == null){
                $('.warning-input').css('visibility', 'visible');
                $('.warning-input').css('opacity', '1');
                return false;
            }
            else{
                $('.warning-input').css('visibility', 'hidden');
                $('.warning-input').css('opacity', '0');
            }
            if(thue == null){
                $('.warning-input').css('visibility', 'visible');
                $('.warning-input').css('opacity', '1');
                $('.warning-input').css('top', '-16%');
                return false;
            }
            else{
                $('.warning-input').css('visibility', 'hidden');
                $('.warning-input').css('opacity', '0');
                $('.warning-input').css('top', '-49%');
            }
            if(khachhang == null){
                $('.warning-input').css('visibility', 'visible');
                $('.warning-input').css('opacity', '1');
                $('.warning-input').css('left', '78%');
                return false;
            }
            else{
                $('.warning-input').css('visibility', 'hidden');
                $('.warning-input').css('opacity', '0');
                $('.warning-input').css('left', '42%');
            }
            if(hang == null){
                $('.warning-input').css('visibility', 'visible');
                $('.warning-input').css('opacity', '1');
                $('.warning-input').css('left', '10%');
                $('.warning-input').css('top', '88%');
                return false;
            }
            else{
                $('.warning-input').css('visibility', 'hidden');
                $('.warning-input').css('opacity', '0');
                $('.warning-input').css('left', '42%');
                $('.warning-input').css('top', '-49%');
            }
            if(soluong == 0){
                $('.warning-input').css('visibility', 'visible');
                $('.warning-input').css('opacity', '1');
                $('.warning-input').css('left', '10%');
                $('.warning-input').css('top', '120%');
                return false;
            }
            else{
                $('.warning-input').css('visibility', 'hidden');
                $('.warning-input').css('opacity', '0');
                $('.warning-input').css('left', '42%');
                $('.warning-input').css('top', '-49%');
            }
            return true;
        }
    });
    $("#form-bill-top-hdn").submit(function(event){
        var tongcong = $("#tongcong-check").val();
        var tc = parseInt(tongcong);
        if(!isNaN(tc)){
            event.preventDefault();
            alert("Hóa đơn đã hoàn thành!");
        }
        else{
            var nhanvien = $('#tennhanvien').val();
            var thue = $('#tenthue').val();
            var nhacungung = $('#tennhacungung').val();
            var hang = $('#tenhang-dn').val();
            var soluong = $('#soluong').val();
            var ngaycungung = $('#ngaycungung').val();
            if(thue == null){
                $('.warning-input').css('visibility', 'visible');
                $('.warning-input').css('opacity', '1');
                $('.warning-input').css('left', '10%');
                $('.warning-input').css('top', '-23%');
                return false;
            }
            else{
                $('.warning-input').css('visibility', 'hidden');
                $('.warning-input').css('opacity', '0');

                $('.warning-input').css('left', '42%');
                $('.warning-input').css('top', '-49%');
            }
            if(nhanvien == null){
                $('.warning-input').css('visibility', 'visible');
                $('.warning-input').css('opacity', '1');
                $('.warning-input').css('left', '45%');
                $('.warning-input').css('top', '-50%');
                return false;
            }
            else{
                $('.warning-input').css('visibility', 'hidden');
                $('.warning-input').css('opacity', '0');
                $('.warning-input').css('left', '42%');
                $('.warning-input').css('top', '-49%');
            }
            if(ngaycungung == ""){
                $('.warning-input').css('visibility', 'visible');
                $('.warning-input').css('opacity', '1');
                $('.warning-input').css('left', '45%');
                $('.warning-input').css('top', '10%');
                return false;
            }
            else{
                $('.warning-input').css('visibility', 'hidden');
                $('.warning-input').css('opacity', '0');
                $('.warning-input').css('left', '42%');
                $('.warning-input').css('top', '-49%');
            }
            if(nhacungung == null){
                $('.warning-input').css('visibility', 'visible');
                $('.warning-input').css('opacity', '1');
                $('.warning-input').css('left', '78%');
                $('.warning-input').css('top', '-50%');
                return false;
            }
            else{
                $('.warning-input').css('visibility', 'hidden');
                $('.warning-input').css('opacity', '0');
                $('.warning-input').css('left', '42%');
                $('.warning-input').css('top', '-49%');
            }
            if(hang == null){
                $('.warning-input').css('visibility', 'visible');
                $('.warning-input').css('opacity', '1');
                $('.warning-input').css('left', '10%');
                $('.warning-input').css('top', '87%');
                return false;
            }
            else{
                $('.warning-input').css('visibility', 'hidden');
                $('.warning-input').css('opacity', '0');
                $('.warning-input').css('left', '42%');
                $('.warning-input').css('top', '-49%');
            }
            if(soluong == 0){
                $('.warning-input').css('visibility', 'visible');
                $('.warning-input').css('opacity', '1');
                $('.warning-input').css('left', '10%');
                $('.warning-input').css('top', '120%');
                return false;
            }
            else{
                $('.warning-input').css('visibility', 'hidden');
                $('.warning-input').css('opacity', '0');
                $('.warning-input').css('left', '42%');
                $('.warning-input').css('top', '-49%');
            }
            return true;
        }
    });

    $('#form-tienluong').submit(function(event) {
        var nhanvien = $('#nhanvien').val();
        var luongcuathang = $('#luongcuathang').val();
        var thuong = $('#thuong').val();
        var lydothuong = $('#lydothuong').val();
        var phat = $('#phat').val();
        var lydophat = $('#lydophat').val();
        var phucap = $('#phucap').val();
        var ngaythanhtoan = $('#ngaythanhtoan').val();
        if(nhanvien == null) {
            $('.warning-input-luong').css('visibility', 'visible');
            $('.warning-input-luong').css('opacity', '1');
            return false;
        } else {
            $('.warning-input-luong').css('visibility', 'hidden');
            $('.warning-input-luong').css('opacity', '0');
        }
        if(luongcuathang == "") {
            $('.warning-input-luong').css('visibility', 'visible');
            $('.warning-input-luong').css('opacity', '1');
            $('.warning-input-luong').css('top', '18%');
            return false;
        } else {
            $('.warning-input-luong').css('visibility', 'hidden');
            $('.warning-input-luong').css('opacity', '0');
            $('.warning-input-luong').css('top', '-25%');
        }
        if(thuong == "") {
            $('.warning-input-luong').css('visibility', 'visible');
            $('.warning-input-luong').css('opacity', '1');
            $('.warning-input-luong').css('top', '-5%');
            $('.warning-input-luong').css('left', '43%');
            return false;
        } else {
            $('.warning-input-luong').css('visibility', 'hidden');
            $('.warning-input-luong').css('opacity', '0');
            $('.warning-input-luong').css('top', '-25%');
            $('.warning-input-luong').css('left', '11%');
        }
        if(lydothuong == "") {
            $('.warning-input-luong').css('visibility', 'visible');
            $('.warning-input-luong').css('opacity', '1');
            $('.warning-input-luong').css('top', '14%');
            $('.warning-input-luong').css('left', '43%');
            return false;
        } else {
            $('.warning-input-luong').css('visibility', 'hidden');
            $('.warning-input-luong').css('opacity', '0');
            $('.warning-input-luong').css('top', '-25%');
            $('.warning-input-luong').css('left', '11%');
        }
        if(phat == "") {
            $('.warning-input-luong').css('visibility', 'visible');
            $('.warning-input-luong').css('opacity', '1');
            $('.warning-input-luong').css('top', '33%');
            $('.warning-input-luong').css('left', '43%');
            return false;
        } else {
            $('.warning-input-luong').css('visibility', 'hidden');
            $('.warning-input-luong').css('opacity', '0');
            $('.warning-input-luong').css('top', '-25%');
            $('.warning-input-luong').css('left', '11%');
        }
        if(lydophat == "") {
            $('.warning-input-luong').css('visibility', 'visible');
            $('.warning-input-luong').css('opacity', '1');
            $('.warning-input-luong').css('top', '-23%');
            $('.warning-input-luong').css('left', '77%');
            return false;
        } else {
            $('.warning-input-luong').css('visibility', 'hidden');
            $('.warning-input-luong').css('opacity', '0');
            $('.warning-input-luong').css('top', '-25%');
            $('.warning-input-luong').css('left', '11%');
        }
        if(phucap == "") {
            $('.warning-input-luong').css('visibility', 'visible');
            $('.warning-input-luong').css('opacity', '1');
            $('.warning-input-luong').css('top', '-2%');
            $('.warning-input-luong').css('left', '77%');
            return false;
        } else {
            $('.warning-input-luong').css('visibility', 'hidden');
            $('.warning-input-luong').css('opacity', '0');
            $('.warning-input-luong').css('top', '-25%');
            $('.warning-input-luong').css('left', '11%');
        }
        if(ngaythanhtoan == "") {
            $('.warning-input-luong').css('visibility', 'visible');
            $('.warning-input-luong').css('opacity', '1');
            $('.warning-input-luong').css('top', '35%');
            $('.warning-input-luong').css('left', '77%');
            return false;
        } else {
            $('.warning-input-luong').css('visibility', 'hidden');
            $('.warning-input-luong').css('opacity', '0');
            $('.warning-input-luong').css('top', '-25%');
            $('.warning-input-luong').css('left', '11%');
        }
    });
    

    $(".create-bill").click(function(){
        window.location.href = "index.php?request=hoadonbanView";
    });
    $(".create-bill-import").click(function(){
        window.location.href = "index.php?request=hoadonnhapView";
    });
    $(".close-bill").click(function(){
        var iddb = $("#iddb").val();
        var conlai = $("#conlai-check").val();
        var cl = parseInt(conlai);
        if(iddb.trim() == ""){
            window.location.href = "index.php?request=donbanView";   
        }
        else
        {
            if(isNaN(cl)){
                event.preventDefault();
                alert("Vui lòng lưu hóa đơn để đóng!");
            }
            else{
                window.location.href = "index.php?request=donbanView";   
            }
        }
    });
    $(".close-bill-hdn").click(function(){
        var iddn = $("#iddn").val();
        var tongcong = $("#tongcong-check").val();
        var tc = parseInt(tongcong);
        if(iddn.trim() == ""){
            window.location.href = "index.php?request=donnhapView";  
        }
        else
        {
            if(isNaN(tc)){
                event.preventDefault();
                alert("Vui lòng lưu hóa đơn để đóng!");
            }
            else{
                window.location.href = "index.php?request=donnhapView";  
            }
        }
    });
    $(document).on("click", ".reset-hdbct-top", function (e) { 
        var iddb = $('.iddb-to-update').val();
        window.location.href = "index.php?request=hoadonbanView&iddb="+iddb;
    });
    $(document).on("click", ".reset-hdnct-top", function (e) { 
        var iddn = $('.iddn-to-update').val();
        window.location.href = "index.php?request=hoadonnhapView&iddn="+iddn;
    });

    // bill big
    $(document).on("select2:select", "#giamgia-update", function (e) { 
        var idgg = this.value;
        var tongtienhang = $('#tongtienhang-update').val();
        var tienthue = $('#tienthue-update').val();
        var tienthanhtoan = $('#tienthanhtoan-update').val();
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                var data = JSON.parse(this.responseText);
                document.getElementById("tiengiamgia-update").value = data.TIENGIAMGIA;
                document.getElementById("tongcong-update").value = data.TONGCONG;
                document.getElementById("conlai-update").value = data.CONLAI;
            }
        };
        xhttp.open("GET", "./process/donban/donbanLoad.php?req=selectGG&idgg=" + idgg + "&tongtienhang=" + tongtienhang + "&tienthue=" + tienthue + "&tienthanhtoan=" + tienthanhtoan, true);
        xhttp.send();
    });
    $(document).on("select2:select", "#thue-update", function (e) { 
        var idthue = this.value;
        var tongtienhang = $('#tongtienhang-update').val();
        var tiengiamgia = $('#tiengiamgia-update').val();
        var tienthanhtoan = $('#tienthanhtoan-update').val();
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                var data = JSON.parse(this.responseText);
                document.getElementById("tienthue-update").value = data.TIENTHUE;
                document.getElementById("tongcong-update").value = data.TONGCONG;
                document.getElementById("conlai-update").value = data.CONLAI;
            }
        };
        xhttp.open("GET", "./process/donban/donbanLoad.php?req=selectThue&idthue=" + idthue + "&tongtienhang=" + tongtienhang + "&tiengiamgia=" + tiengiamgia + "&tienthanhtoan=" + tienthanhtoan, true);
        xhttp.send();
    });
    $(document).on("select2:select", "#nhacungung-update", function (e) { 
        var idnhacungung = this.value;
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                var data = JSON.parse(this.responseText);
                document.getElementById("diachi-update").value = data.DIACHI;
            }
        };
        xhttp.open("GET", "./process/donnhap/donnhapLoad.php?req=selectNCU&idnhacungung=" + idnhacungung, true);
        xhttp.send();
    });
    $(document).on("select2:select", "#thue-dn", function (e) { 
        var idthue = this.value;
        var tongtienhang = $('#tongtienhang-update').val();
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                var data = JSON.parse(this.responseText);
                document.getElementById("tienthue-update").value = data.TIENTHUE;
                document.getElementById("tongcong-update").value = data.TONGCONG;
            }
        };
        xhttp.open("GET", "./process/donnhap/donnhapLoad.php?req=selectThue&idthue=" + idthue + "&tongtienhang=" + tongtienhang, true);
        xhttp.send();
    });
    $(document).on("change", "#tienthanhtoan-update", function (e) { 
        var tienthanhtoan = this.value;
        var tongcong = $("#tongcong-update").val();
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                var data = JSON.parse(this.responseText);
                document.getElementById("conlai-update").value = data.CONLAI;
            }
        };
        xhttp.open("GET", "./process/donban/donbanLoad.php?req=changeTTT&tienthanhtoan=" + tienthanhtoan + "&tongcong=" + tongcong, true);
        xhttp.send();
    });
    $("#addnew-bill").submit(function(event){
        event.preventDefault();
        alert("Vui lòng chọn hóa đơn cần cập nhật!");
    });
    $(document).on("click", ".cancel-update", function (e) { 
        window.location.href = "index.php?request=donbanView";
    });
    $(document).on("click", ".cancel-update-dn", function (e) { 
        window.location.href = "index.php?request=donnhapView";
    });
    $(document).on("click", ".create-bill-update", function (e) { 
        alert("Vui lòng cập nhật đơn bán xong thực hiện lập hóa đơn!")
    });
    $(document).on("click", ".create-bill-update-dn", function (e) { 
        alert("Vui lòng cập nhật đơn nhập xong thực hiện lập hóa đơn!")
    });
    $("#form-bill-big").submit(function(event){
        var conlai = $("#conlai-check").val();
        var cl = parseInt(conlai);
        var iddb = $('#iddb').val();
        if(!isNaN(cl)){
            event.preventDefault();
            alert("Hóa đơn đã hoàn thành!");
        }
        else if(iddb.trim() == ""){
            event.preventDefault();
            alert("Vui nhập thông tin và thêm trước khi lưu thông tin hóa đơn!");
        }
        else 
        {
            alert("Hóa đơn đã được lưu!");
        }
    });
    $("#form-bill-big-import").submit(function(event){
        var tongcong = $("#tongcong-check").val();
        var tc = parseInt(tongcong);
        var iddn = $('#iddn').val();
        if(!isNaN(tc)){
            event.preventDefault();
            alert("Hóa đơn đã hoàn thành!");
        }
        else if(iddn.trim() == ""){
            event.preventDefault();
            alert("Vui nhập thông tin và thêm trước khi lưu thông tin hóa đơn!");
        }
        else{
            alert("Hóa đơn đã được lưu!");
        }
    });

    // save thong ke
    $('.save-thongke-sub').submit(function(){
        alert("Thống kê đã được lưu");
    });

    // var result = confirm("Are you sure you want to delete this item?");
    // if(result){

    // }
    // else{

    // }
});