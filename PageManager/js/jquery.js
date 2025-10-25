$(document).ready(function(){
    // $('.div-menu-top').click(function(){
    //     var a = $(this).find('a');
    //     event.preventDefault();
    //     var pageUrl = a.attr('href');
    //     $('.body-data').load(pageUrl);
    // });
    var check = true;
    $('updatepl').click(function(){
        var idpl = $(this).attr('value');
        var title = $('.bill-title-input');
        title.html("CẬP NHẬT PHÂN LOẠI");
        $('.bill-container-update').load('./process/phanloai/phanloaiUpdate.php?idphanloai='+idpl, function(){
            $('.bill-container-update .mySelect').select2();
        });
    });
    $('updateth').click(function(){
        var idth = $(this).attr('value');
        var title = $('.bill-title-input');
        title.html("CẬP NHẬT THƯƠNG HIỆU");
        var tableTH = $('.table-thuonghieu');
        var searchTH = $('.search-thuonghieu');
        searchTH.css('top', '50%');
        tableTH.css('height', '265px');
        $('.bill-container-update').load('./process/thuonghieu/thuonghieuUpdate.php?idthuonghieu='+idth, function(){
            $('.bill-container-update .mySelect').select2();
        });
    });
    $('updatecv').click(function(){
        var idcv = $(this).attr('value');
        var title = $('.bill-title-input');
        title.html("CẬP NHẬT CHỨC VỤ");
        $('.bill-container-update').load('./process/chucvu/chucvuUpdate.php?idchucvu='+idcv, function(){
            $('.bill-container-update .mySelect').select2();
        });
    });
    $('updatehh').click(function(){
        var idhh = $(this).attr('value');
        // alert(idhh);
        // $('.body-left').empty();
        var title = $('.bill-title-input');
        title.html("CẬP NHẬT HÀNG HÓA");
        var tableHH = $('.table-hanghoa');
        var searchHH = $('.search-hanghoa');
        searchHH.css('top', '45%');
        tableHH.css('height', '210px');
        $('.bill-container-update').load('./process/hanghoa/hanghoaUpdate.php?idhanghoa='+idhh, function(){
            $('.bill-container-update .mySelect').select2();
        });
    });
    $('updatekh').click(function(){
        var idkh = $(this).attr('value');
        var title = $('.bill-title-input');
        title.html("CẬP NHẬT KHÁCH HÀNG");
        var tableKH = $('.table-khachhang');
        var searchKH = $('.search-khachhang');
        searchKH.css('top', '45%');
        tableKH.css('height', '300px');
        $('.bill-container-update').load('./process/khachhang/khachhangUpdate.php?idkhachhang='+idkh, function(){
            $('.bill-container-update .mySelect').select2();
        });
    });
    $('updatenv').click(function(){
        var idnv = $(this).attr('value');
        var title = $('.bill-title-input');
        title.html("CẬP NHẬT NHÂN VIÊN");
        var tableNV = $('.table-nhanvien');
        var searchNV = $('.search-nhanvien');
        searchNV.css('top', '51%');
        tableNV.css('height', '255px');
        $('.bill-container-update').load('./process/nhanvien/nhanvienUpdate.php?idnhanvien='+idnv, function(){
            $('.bill-container-update .mySelect').select2();
        });
    });
    $('updatencu').click(function(){
        var idncu = $(this).attr('value');
        var title = $('.bill-title-input');
        title.html("CẬP NHẬT NHÀ CUNG ỨNG");
        var tableNCU = $('.table-nhacungung');
        var searchNCU = $('.search-nhacungung');
        searchNCU.css('top', '43%');
        tableNCU.css('height', '300px');
        $('.bill-container-update').load('./process/nhacungung/nhacungungUpdate.php?idnhacungung='+idncu, function(){
            $('.bill-container-update .mySelect').select2();
        });
    });
    $('updatethue').click(function(){
        var idthue = $(this).attr('value');
        var title = $('.bill-title-input');
        title.html("CẬP NHẬT THUẾ");
        $('.bill-container-update').load('./process/thue/thueUpdate.php?idthue='+idthue, function(){
            $('.bill-container-update .mySelect').select2();
        });
    });
    $('updategg').click(function(){
        var idgg = $(this).attr('value');
        var title = $('.bill-title-input');
        title.html("CẬP NHẬT GIẢM GIÁ");
        $('.bill-container-update').load('./process/giamgia/giamgiaUpdate.php?idgiamgia='+idgg, function(){
            $('.bill-container-update .mySelect').select2();
        });
    });
    $('updateluong').click(function(){
        var idluong = $(this).attr('value');
        var title = $('.bill-title-input');
        title.html("CẬP NHẬT LƯƠNG");
        $('.bill-container-update').load('./process/tienluong/tienluongUpdate.php?idluong='+idluong, function(){
            $('.bill-container-update .mySelect').select2();
        });
    });
    
    $('updatecn').click(function(){
        var idcn = $(this).attr('value');
        var title = $('.bill-title-input');
        title.html("CẬP NHẬT CÔNG NỢ");
        $('.bill-container-update').load('./process/congno/congnoUpdate.php?idcongno='+idcn, function(){
            $('.bill-container-update .mySelect').select2();
            $('#sotientra-congno').css('backgroundColor', 'lightgray');
            $('#sotientra-congno').focus();
            var input = document.getElementById('sotientra-congno');
            input.selectionStart = input.selectionEnd = input.value.length;
        });
    });

    $(document).on("click", "printhd", function (e) {  
        var iddb = $(this).attr('value');
        var conlai = $("#conlai-check").val();
        var cl = parseInt(conlai);
        if(iddb.trim() == ""){
            event.preventDefault();
            alert("Vui lòng lập hóa đơn để thực hiện chức năng in!");
        }
        else if(isNaN(cl)){
            event.preventDefault();
            alert("Vui lòng lưu hóa đơn để thực hiện chức năng in!");
        }
        else{
            var newWindow = window.open("./process/hoadonban/hoadonbanPrint.php?iddb=" + iddb);
            newWindow.onload = function() {
                newWindow.print();
            };
            newWindow.print();
        }
    });  
    // $('printhd').click(function(){
    //     var iddb = $(this).attr('value');
    //     var newWindow = window.open("./process/hoadonban/hoadonbanPrint.php?iddb=" + iddb);
    //     newWindow.onload = function() {
    //         newWindow.print();
    //     };
    //     newWindow.print();
        
    // });
    $('updatedbct').click(function(){
        var rec = $(this).attr('value');
        var id = rec.split(" ");
        var iddbct = id[0];
        var iddb = id[1];

        // alert(idnv);
        // $('.body-left').empty();
        $('.toCall-update').load('./process/hoadonban/hoadonbanUpdate.php?iddonban='+iddb + "&iddonbanct=" + iddbct, function(){
            $('.toCall-update .mySelect').select2();
        });
    });
    $('updatednct').click(function(){
        var rec = $(this).attr('value');
        var id = rec.split(" ");
        var iddnct = id[0];
        var iddn = id[1];

        // alert(idnv);
        // $('.body-left').empty();
        $('.toCall-update').load('./process/hoadonnhap/hoadonnhapUpdate.php?iddonnhap='+iddn + "&iddonnhapct=" + iddnct, function(){
            $('.toCall-update .mySelect').select2();
        });
    });
    // $('updatedbct').click(function(){
    //     var rec = $(this).attr('value');
    //     var id = rec.split(" ");
    //     var iddbct = id[0];
    //     var iddb = id[1];

    //     // alert(idnv);
    //     // $('.body-left').empty();
    //     $('.toCall-update').load('./process/hoadonban/hoadonbanUpdate.php?iddonban='+iddb + "&iddonbanct=" + iddbct, function(){
    //         $('.toCall-update .mySelect').select2();
    //     });
    // });
    $('updatedbct1').click(function(){
        var rec = $(this).attr('value');
        var id = rec.split(" ");
        var iddbct = id[0];
        var iddb = id[1];

        $('.toCall-update').load('./process/donban/donbanTitleUpdate.php?iddonban='+iddb + "&iddonbanct=" + iddbct, function(){
            $('.toCall-update .mySelect').select2();
        });
    });
    $('updatednct1').click(function(){
        var rec = $(this).attr('value');
        var id = rec.split(" ");
        var iddnct = id[0];
        var iddn = id[1];

        $('.toCall-update').load('./process/hoadonnhap/hoadonnhapUpdate.php?iddonnhap='+iddn + "&iddonnhapct=" + iddnct, function(){
            $('.toCall-update .mySelect').select2();
        });
    });
    $('updatedb').click(function(){
        var iddb = $(this).attr('value');
        var title = $('.bill-title-input');
        title.html("CẬP NHẬT ĐƠN BÁN");
        // $('.body-left').empty();
        $('.bill-container-update').load('./process/donban/donbanUpdate.php?iddonban='+iddb, function(){
            $('.bill-container-update .mySelect').select2();
        });
    });
    $('updatepq').click(function(){
        var idpq = $(this).attr('value');
        var title = $('.bill-title-input');
        title.html("CẬP NHẬT PHÂN QUYỀN");
        $('.bill-container-update').load('./process/phanquyen/phanquyenUpdate.php?idphanquyen='+idpq, function(){
            $('.bill-container-update .mySelect').select2();
        });
    });
    $('updatetk').click(function(){
        var idtk = $(this).attr('value');
        var title = $('.bill-title-input');
        title.html("CẬP NHẬT TÀI KHOẢN");
        $('.bill-container-update').load('./process/taikhoan/taikhoanUpdate.php?idtaikhoan='+idtk, function(){
            $('.bill-container-update .mySelect').select2();
        });
    });
    $('updatetke').click(function(){
        var idtk = $(this).attr('value');
        var title = $('.bill-title-input');
        title.html("CẬP NHẬT THỐNG KÊ");
        $('.bill-container-update').load('./process/thongke/thongkeUpdate.php?idthongke='+idtk, function(){
            $('.bill-container-update .mySelect').select2();
        });
    });
    $('updatedn').click(function(){
        var iddn = $(this).attr('value');
        var title = $('.bill-title-input-dn');
        title.html("CẬP NHẬT ĐƠN NHẬP");
        // $('.body-left').empty();
        $('.bill-container-update').load('./process/donnhap/donnhapUpdate.php?iddonnhap='+iddn, function(){
            $('.bill-container-update .mySelect').select2();
        });
    });
    $(document).on("click", ".cancel-update-table", function (e) {  
        var url = $('.page-update').val();
        window.location.href = "index.php?request=" + url;
    });  
    // change data
    $(document).on("select2:select", "#nhanvien", function (e) { 
        var idnv = this.value;
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                var data = JSON.parse(this.responseText);
                document.getElementById("luongcoban").value = data.LUONGCOBAN;
            }
        };
        xhttp.open("GET", "./process/tienluong/tienluongLoad.php?req=select&idnv=" + idnv, true);
        xhttp.send();
    }); 
    // $("#nhanvien").on("select2:select", function (e) { 
    //     var idnv = this.value;
    //     var xhttp = new XMLHttpRequest();
    //     xhttp.onreadystatechange = function() {
    //         if (this.readyState == 4 && this.status == 200) {
    //             var data = JSON.parse(this.responseText);
    //             document.getElementById("luongcoban").value = data.LUONGCOBAN;
    //         }
    //     };
    //     xhttp.open("GET", "./process/tienluong/tienluongLoad.php?req=select&idnv=" + idnv, true);
    //     xhttp.send();
    // });    
    $(document).on("select2:select", "#nhanvien-update", function (e) { 
        var idnv = this.value;
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                var data = JSON.parse(this.responseText);
                document.getElementById("luongcoban").value = data.LUONGCOBAN;
            }
        };
        xhttp.open("GET", "./process/tienluong/tienluongLoad.php?req=select&idnv=" + idnv, true);
        xhttp.send();
    }); 
    $('#sogiothieu').on("change", function(){
        var hour = $(this).val();
        var luong = $('#luongcoban').val();
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                var data = JSON.parse(this.responseText);
                document.getElementById("conlai").value = data.CONLAI;
            }
        };
        xhttp.open("GET", "./process/tienluong/tienluongLoad.php?req=conlai&hour=" + hour +"&luong=" + luong, true);
        xhttp.send();
    });
    $(document).on("change", "#sogiothieu-update", function (e){
        alert("Kha");
        var hour = $(this).val();
        var luong = $('#luongcoban').val();
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                var data = JSON.parse(this.responseText);
                document.getElementById("conlai").value = data.CONLAI;
            }
        };
        xhttp.open("GET", "./process/tienluong/tienluongLoad.php?req=conlai&hour=" + hour +"&luong=" + luong, true);
        xhttp.send();
    });
    // $('#phucap').on("change", function(){
    //     var phucap = $(this).val();
    //     var conlai = $('#conlai').val();
    //     var thuong = $('#thuong').val();
    //     var phat = $('#phat').val();
    //     var xhttp = new XMLHttpRequest();
    //     xhttp.onreadystatechange = function() {
    //         if (this.readyState == 4 && this.status == 200) {
    //             var data = JSON.parse(this.responseText);
    //             document.getElementById("tongcong").value = data.TONGCONG;
    //         }
    //     };
    //     xhttp.open("GET", "./process/tienluong/tienluongLoad.php?req=tongcong&thuong=" + thuong +"&phat=" + phat + "&phucap=" + phucap + "&conlai=" + conlai, true);
    //     xhttp.send();
    // });
    $(document).on("change", "#phucap", function (e) {
        var phucap = $(this).val();
        var conlai = $('#conlai').val();
        var thuong = $('#thuong').val();
        var phat = $('#phat').val();
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                var data = JSON.parse(this.responseText);
                document.getElementById("tongcong").value = data.TONGCONG;
            }
        };
        xhttp.open("GET", "./process/tienluong/tienluongLoad.php?req=tongcong&thuong=" + thuong +"&phat=" + phat + "&phucap=" + phucap + "&conlai=" + conlai, true);
        xhttp.send();
    });
    $("#form-debt").submit(function(event){
        event.preventDefault();
        alert("Vui lòng chọn công nợ cần cập nhật!");
    });
    $("#form-statistics").submit(function(event){
        event.preventDefault();
        alert("Vui lòng chọn thống kê cần cập nhật!");
    });
    $(document).on("change", "#sotientra-congno", function (e) { 
        var sotientra = this.value;
        var sotienno = $("#sotienno-congno").val();
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                var data = JSON.parse(this.responseText);
                document.getElementById("conlai-congno").value = data.CONLAI;
            }
        };
        xhttp.open("GET", "./process/congno/congnoLoad.php?req=changeTT&sotienno=" + sotienno + "&sotientra=" + sotientra, true);
        xhttp.send();
    });
    $(document).on("change", "#luongcuathang", function (e) { 
        var thang = this.value;
        var luongcoban = $('#luongcoban').val();
        var thuong = $('#thuong').val();
        var phat = $('#phat').val();
        var phucap = $('#phucap').val();
        var nhanvien = $('#nhanvien').val();
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                var data = JSON.parse(this.responseText);
                document.getElementById("songaythieu").value = data.SONGAYTHIEU;
                document.getElementById("conlai").value = data.CONLAI;
                document.getElementById("tongcong").value = data.TONGCONG;
            }
        };
        xhttp.open("GET", "./process/tienluong/tienluongLoad.php?req=changeThang&thang=" + thang + "&luongcoban=" + luongcoban + "&thuong=" + thuong + "&phat=" + phat + "&phucap=" + phucap + "&nhanvien=" + nhanvien, true);
        xhttp.send();
    });
    $(document).on("change", "#thuong", function (e) { 
        var thuong = this.value;
        var conlai = $('#conlai').val();
        var phat = $('#phat').val();
        var phucap = $('#phucap').val();
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                var data = JSON.parse(this.responseText);
                document.getElementById("tongcong").value = data.TONGCONG;
            }
        };
        xhttp.open("GET", "./process/tienluong/tienluongLoad.php?req=changeThuong&thuong=" + thuong + "&conlai=" + conlai + "&phat=" + phat + "&phucap=" + phucap, true);
        xhttp.send();
    });
    $(document).on("change", "#phat", function (e) { 
        var phat = this.value;
        var conlai = $('#conlai').val();
        var thuong = $('#thuong').val();
        var phucap = $('#phucap').val();
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                var data = JSON.parse(this.responseText);
                document.getElementById("tongcong").value = data.TONGCONG;
            }
        };
        xhttp.open("GET", "./process/tienluong/tienluongLoad.php?req=changePhat&thuong=" + thuong + "&conlai=" + conlai + "&phat=" + phat + "&phucap=" + phucap, true);
        xhttp.send();
    });
    $('.diemdanh').click(function(){
        $('.icon-diemdanh').attr('src','./images/check-box.png');
    });
    // $('.logout').click(function(){
    //     $.ajax({
    //         url: './process/dangnhap/dangnhapAct.php?reqact=Logout', 
    //         type: 'post',
    //         data: {}, 
    //         success: function(response){
    //             console.log(response);
    //         },
    //         error: function(xhr, status, error){
    //             console.error(error);
    //         }
    //     });
    // });

    // profile
    $('.choose-avatar').click(function(){
        var input = document.createElement('input');
        input.type = 'file';
        input.accept = 'image/*'; 
        input.onchange = function(event) {
            var file = event.target.files[0];
            uploadAvatar(file);
        };
        input.click();
    });

    $('.back-home').click(function(){
        window.location.href = './index.php';
    });

    var checkEdit = false;
    $('.open-edit').click(function(){
        if(checkEdit == false){
            $(this).html("Thoát chỉnh sửa");
            $('.input').prop('readonly', false);
            // $('.input[name*=tennv]').prop('readonly', true);
            $('.input').css('background-color', 'white');
            $('.input-out').css('background-color', 'rgb(155, 155, 155)');
            $('.input:first').focus();
            $('.gioitinh').html('<select class="input" name="gioitinh" id="gioitinh"> <option value="nam">Nam</option> <option value="nu">Nữ</option> </select>');
            $('select').css('background-color', 'white');
            checkEdit = true;
        }
        else{
            checkEdit = false;
            window.location.href = "index.php?request=profile";
        }
    });

    $('.input-out[name*=tennv]').click(function(){
        if(checkEdit == true){
            alert("Bạn không được sửa tên!");
        }
    });

    $('.input-out[name*=chucvu]').click(function(){
        if(checkEdit == true){
            alert("Bạn không được sửa chức vụ!");
        }
    });

    $('.input-out[name*=quyen]').click(function(){
        if(checkEdit == true){
            alert("Bạn không được sửa quyền!");
        }
    });

    $('#avatarInput').change(function() {
        $('#form-avatar').submit();
    });

    // Thong ke
    $('titletke').click(function(){
        var idtk = $(this).attr('value');
        var titTK = $('.title-statistics');
        if(check == true){
            titTK.css('visibility', 'visible');
            check = false;
            $('.title-statistics').load('./process/thongke/thongkeTitle.php?idtk='+idtk, function(){
                $('.title-statistics .mySelect').select2();
            });
        }
        else{
            // titTK.css('visibility', 'hidden');
            check = true;
        }
    });

    $(document).on("click", ".exit-thongke", function (e) { 
        window.location.href = 'index.php?request=managerTKView';
    });

    // Chart
    // var ctx = document.getElementById('myPieChart').getContext('2d');
    // var myPieChart = new Chart(ctx, {
    //     type: 'pie', // Loại biểu đồ (pie chart)
    //     data: {
    //         labels: ['SL Bán', 'SL Tồn'],
    //         datasets: [{
    //             label: 'Số lượng',
    //             data: [50, 50], // Dữ liệu cho biểu đồ
    //             backgroundColor: [
    //                 'rgb(255, 99, 132)',
    //                 'rgb(54, 162, 235)'
    //             ],
    //             hoverOffset: 4 // Khoảng cách khi hover
    //         }]
    //     }
    // });

    // $(document).on("submit", "#form-thongkeEx", function (e) { 
    //     var tungay = $('#tungay').val();
    //     var denngay = $('#denngay').val();
    //     var type = $('#type').val();
    //     var xhttp = new XMLHttpRequest();
    //     xhttp.onreadystatechange = function() {
    //         if (this.readyState == 4 && this.status == 200) {
    //             var data = JSON.parse(this.responseText);
    //             document.getElementById("tongcong").value = data.TONGCONG;
    //         }
    //     };
    //     xhttp.open("GET", "./process/tienluong/tienluongLoad.php?req=changeThuong&thuong=" + thuong + "&conlai=" + conlai + "&phat=" + phat + "&phucap=" + phucap, true);
    //     xhttp.send();
    // });

    // hang hoa thuoc tinh
    $('.button-enter').click(function(){
        $('.attribute').css('visibility', 'visible');
        $('.attribute').css('opacity', '1');
        $('.attribute').css('height', '65%');
        var idhh = $(this).attr('value');
        $('.attribute').load('./process/hanghoa/hanghoaEnter.php?idhhEnter='+idhh, function(){
            // $('.bill-container-update .mySelect').select2();
        });
    });

    $(document).on("click", ".x-attribute", function (e) { 
        window.location.href = "index.php?request=hanghoaView";
    });

    $('detailProduct').click(function(){
        var idhh = $(this).attr('value');
        if(idhh != ""){
            $('.attribute').css('visibility', 'visible');
            $('.attribute').css('opacity', '1');
            $('.attribute').css('height', '52%');
            $('.attribute').load('./process/hanghoa/hanghoaDetailUp.php?idhhEnter='+idhh, function(){
                // $('.bill-container-update .mySelect').select2();
            });
        }
        else{
            alert("Chưa có dữ liệu để xem vui lòng nhập dữ liệu thêm!");
        }    
    });

    $(document).on("click", ".update-hhtt button", function (e) { 
        var idhh = $(this).attr('value');
        $('.attribute').css('height', '99%');
        $('.div-table-attribute').css('height', '24%');
        $('.update-hhtt').load('./process/hanghoa/hanghoaTTUpdate.php?idhhEnter=' + idhh, function(){
            // $('.bill-container-update .mySelect').select2();
        });
    });

    /* Update TTDB */
    $('.button-require-status').click(function(){
        $('.button-update-status').css('display', 'block');
        $('.select-status').css('display', 'block');

        $('.div-update-status').css('visibility', 'visible');
        $('.div-update-status').css('opacity', '1');

        var value = $(this).attr('value');
        $('.div-update-status').load('./process/donban/donbanUpdateTTDB.php?iddb=' + value, function(){
            $('.div-update-status .mySelect').select2();
        });
    });

    $(document).on("click", ".button-update-status", function (e) { 
        var iddb = $(this).attr('value');
        var trangthaidonban = $('.trangthaidonban').val();
        $.ajax({
            url: './process/donban/donbanAct.php?reqact=donbanUpTTDB&iddb='+iddb, 
            type: 'POST',
            data: {status: trangthaidonban}, 
            success: function(response){
                location.reload();
            },
            error: function(xhr, status, error){
                console.error(error);
            }
        });
    });

    $('.save-fast').click(function(event){
        event.preventDefault();
        var chonthang = $('#luongcuathang').val();
        if(chonthang == ""){
            $('.warning-input-luong').css('visibility', 'visible');
            $('.warning-input-luong').css('opacity', '1');
            $('.warning-input-luong').css('top', '18%');
        }
        else{
            $('.warning-input-luong').css('visibility', 'hidden');
            $('.warning-input-luong').css('opacity', '0');
            $('.warning-input-luong').css('top', '-25%');

            $('.show-salary').css('visibility', 'visible');
            $('.show-salary').css('opacity', '1');
            $('.show-salary').load('./process/tienluong/tienluongMain.php?luongcuathang='+chonthang, function(){
                // $('.div-update-status .mySelect').select2();
            });
        }
    });

    $(document).on("click", ".fast-top img", function(e){
        window.location.href = "index.php?request=luongView";
    });
    $(document).on("change", "#check-all", function(e){
        if($(this).is(':checked')){
            $('.table-fast input').prop('checked', true);
        }
        else{
            $('.table-fast input').prop('checked', false);
        }
    });

    $('.mySelect').select2();
});