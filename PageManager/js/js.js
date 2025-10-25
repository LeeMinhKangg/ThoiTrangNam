var system = document.querySelector(".system");
const data = document.querySelector(".data");
const document_ob = document.querySelector(".document");
const statistical = document.querySelector(".statistical");

// Menu Top
const menuTop = document.querySelector(".menu-top");
const systemMenu = document.querySelector(".menu-system");
const dataMenu = document.querySelector(".menu-data");
const documentMenu = document.querySelector(".menu-document");
const statisticalMenu = document.querySelector(".menu-statistical");

const colorDefault = 'rgb(17, 82, 91)';


system.addEventListener("click", function(){
    // Phan quyen
    var xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            var response = this.responseText;
            if (response == 'admin') {
                system.classList.add("highlight-system");
                data.classList.remove("highlight-data");
                document_ob.classList.remove("highlight-document");
                statistical.classList.remove("highlight-statistical");

                // Display menu system
                if(menuTop.firstChild){
                    while(menuTop.firstChild){
                        menuTop.removeChild(menuTop.firstChild);
                    }
                }  
                menuTop.appendChild(systemMenu);
            } else {
                // alert(response);
                alert('Bạn không có quyền để sử dụng chức năng này!');
            }
        }
    };
    xhttp.open("GET", "./process/phanquyen/phanquyenCheck.php?req=system", true);
    xhttp.send();
});
data.addEventListener("click", function(){
    var xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            var response = this.responseText;
            if (response == 'admin' || response == 'qlkh' || response == 'qlnv' || response == 'qlhh' || response == 'qltgg') {
                data.classList.add("highlight-data");
                system.classList.remove("highlight-system");
                document_ob.classList.remove("highlight-document");
                statistical.classList.remove("highlight-statistical");

                // Display menu data
                if(menuTop.firstChild){
                    while(menuTop.firstChild){
                        menuTop.removeChild(menuTop.firstChild);
                    }
                }  
                menuTop.appendChild(dataMenu);
            } else {
                // alert(response);
                alert('Bạn không có quyền để sử dụng chức năng này!');
            }
        }
    };
    xhttp.open("GET", "./process/phanquyen/phanquyenCheck.php?req=data", true);
    xhttp.send();
});
document_ob.addEventListener("click", function(){
    var xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            var response = this.responseText;
            if (response == 'admin' || response == 'qllhd') {
                document_ob.classList.add("highlight-document");
                system.classList.remove("highlight-system");
                data.classList.remove("highlight-data");
                statistical.classList.remove("highlight-statistical");

                // Display menu document
                if(menuTop.firstChild){
                    while(menuTop.firstChild){
                        menuTop.removeChild(menuTop.firstChild);
                    }
                }  
                menuTop.appendChild(documentMenu);
            } else {
                // alert(response);
                alert('Bạn không có quyền để sử dụng chức năng này!');
            }
        }
    };
    xhttp.open("GET", "./process/phanquyen/phanquyenCheck.php?req=document", true);
    xhttp.send();
});
statistical.addEventListener("click", function(){
    var xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            var response = this.responseText;
            if (response == 'admin' || response == 'qltk') {
                statistical.classList.add("highlight-statistical");
                system.classList.remove("highlight-system");
                data.classList.remove("highlight-data");
                document_ob.classList.remove("highlight-document");

                // Display menu document
                if(menuTop.firstChild){
                    while(menuTop.firstChild){
                        menuTop.removeChild(menuTop.firstChild);
                    }
                }  
                menuTop.appendChild(statisticalMenu);
            } else {
                // alert(response);
                alert('Bạn không có quyền để sử dụng chức năng này!');
            }
        }
    };
    xhttp.open("GET", "./process/phanquyen/phanquyenCheck.php?req=statistics", true);
    xhttp.send();
});

// Menu top
// const systemMenu = document.querySelector(".system-menu");
// systemMenu.addEventListener("click", function(){
    
// });

// Exit
// const exit = document.querySelector('.exit');
// exit.addEventListener("click", function(){
//     window.close();
// });
// var elements = document.querySelector('printhd');
// elements.addEventListener("click", function(){
//     var vale = this.value;
//     alert(vale);
// });
    // var newWindow = window.open("./process/hoadonban/hoadonbanPrint.html");
    // newWindow.onload = function() {
    //     newWindow.print();
    // };
    // newWindow.print();

// Change input when change select
// document.getElementById("nhanvien").addEventListener("select2:select", function(event) {
//     var selectedOption = event.target.value;
//     alert("Sher");
// });

// Bắt lại hiệu ứng
document.addEventListener("DOMContentLoaded", function(){
    var urlParams = new URLSearchParams(window.location.search);
    var requestValue = urlParams.get('request');
    if(requestValue == 'taikhoanView'){
        system.classList.add("highlight-system");
        data.classList.remove("highlight-data");
        document_ob.classList.remove("highlight-document");
        statistical.classList.remove("highlight-statistical");

        // Display menu system
        if(menuTop.firstChild){
            while(menuTop.firstChild){
                menuTop.removeChild(menuTop.firstChild);
            }
        }  
        menuTop.appendChild(systemMenu);

        var account = document.querySelector('.account');
        account.style.backgroundColor = 'rgb(28, 126, 139)';
    }
    else if(requestValue == 'phanquyenView'){
        system.classList.add("highlight-system");
        data.classList.remove("highlight-data");
        document_ob.classList.remove("highlight-document");
        statistical.classList.remove("highlight-statistical");

        // Display menu system
        if(menuTop.firstChild){
            while(menuTop.firstChild){
                menuTop.removeChild(menuTop.firstChild);
            }
        }  
        menuTop.appendChild(systemMenu);

        var permission = document.querySelector('.permission');
        permission.style.backgroundColor = 'rgb(28, 126, 139)';
    }
    else if(requestValue == 'phanloaiView'){
        data.classList.add("highlight-data");
        system.classList.remove("highlight-system");
        document_ob.classList.remove("highlight-document");
        statistical.classList.remove("highlight-statistical");

        // Display menu data
        if(menuTop.firstChild){
            while(menuTop.firstChild){
                menuTop.removeChild(menuTop.firstChild);
            }
        }  
        menuTop.appendChild(dataMenu);

        var classification = document.querySelector('.classification');
        classification.style.backgroundColor = 'rgb(28, 126, 139)';
    }
    else if(requestValue == 'thuonghieuView'){
        data.classList.add("highlight-data");
        system.classList.remove("highlight-system");
        document_ob.classList.remove("highlight-document");
        statistical.classList.remove("highlight-statistical");

        // Display menu data
        if(menuTop.firstChild){
            while(menuTop.firstChild){
                menuTop.removeChild(menuTop.firstChild);
            }
        }  
        menuTop.appendChild(dataMenu);

        var trademark = document.querySelector('.trademark');
        trademark.style.backgroundColor = 'rgb(28, 126, 139)';
    }
    else if(requestValue == 'hanghoaView'){
        data.classList.add("highlight-data");
        system.classList.remove("highlight-system");
        document_ob.classList.remove("highlight-document");
        statistical.classList.remove("highlight-statistical");

        // Display menu data
        if(menuTop.firstChild){
            while(menuTop.firstChild){
                menuTop.removeChild(menuTop.firstChild);
            }
        }  
        menuTop.appendChild(dataMenu);

        var product = document.querySelector('.product');
        product.style.backgroundColor = 'rgb(28, 126, 139)';
    }
    else if(requestValue == 'khachhangView'){
        data.classList.add("highlight-data");
        system.classList.remove("highlight-system");
        document_ob.classList.remove("highlight-document");
        statistical.classList.remove("highlight-statistical");

        // Display menu data
        if(menuTop.firstChild){
            while(menuTop.firstChild){
                menuTop.removeChild(menuTop.firstChild);
            }
        }  
        menuTop.appendChild(dataMenu);

        var customer = document.querySelector('.customer');
        customer.style.backgroundColor = 'rgb(28, 126, 139)';
    }
    else if(requestValue == 'congnoView'){
        data.classList.add("highlight-data");
        system.classList.remove("highlight-system");
        document_ob.classList.remove("highlight-document");
        statistical.classList.remove("highlight-statistical");

        // Display menu data
        if(menuTop.firstChild){
            while(menuTop.firstChild){
                menuTop.removeChild(menuTop.firstChild);
            }
        }  
        menuTop.appendChild(dataMenu);

        var debt = document.querySelector('.debt');
        debt.style.backgroundColor = 'rgb(28, 126, 139)';
    }
    else if(requestValue == 'chucvuView'){
        data.classList.add("highlight-data");
        system.classList.remove("highlight-system");
        document_ob.classList.remove("highlight-document");
        statistical.classList.remove("highlight-statistical");

        // Display menu data
        if(menuTop.firstChild){
            while(menuTop.firstChild){
                menuTop.removeChild(menuTop.firstChild);
            }
        }  
        menuTop.appendChild(dataMenu);

        var position = document.querySelector('.position');
        position.style.backgroundColor = 'rgb(28, 126, 139)';
    }
    else if(requestValue == 'nhanvienView'){
        data.classList.add("highlight-data");
        system.classList.remove("highlight-system");
        document_ob.classList.remove("highlight-document");
        statistical.classList.remove("highlight-statistical");

        // Display menu data
        if(menuTop.firstChild){
            while(menuTop.firstChild){
                menuTop.removeChild(menuTop.firstChild);
            }
        }  
        menuTop.appendChild(dataMenu);

        var employee = document.querySelector('.employee');
        employee.style.backgroundColor = 'rgb(28, 126, 139)';
    }
    else if(requestValue == 'chamcongView'){
        data.classList.add("highlight-data");
        system.classList.remove("highlight-system");
        document_ob.classList.remove("highlight-document");
        statistical.classList.remove("highlight-statistical");

        // Display menu data
        if(menuTop.firstChild){
            while(menuTop.firstChild){
                menuTop.removeChild(menuTop.firstChild);
            }
        }  
        menuTop.appendChild(dataMenu);

        var timekeeping = document.querySelector('.timekeeping');
        timekeeping.style.backgroundColor = 'rgb(28, 126, 139)';
    }
    else if(requestValue == 'luongView'){
        data.classList.add("highlight-data");
        system.classList.remove("highlight-system");
        document_ob.classList.remove("highlight-document");
        statistical.classList.remove("highlight-statistical");

        // Display menu data
        if(menuTop.firstChild){
            while(menuTop.firstChild){
                menuTop.removeChild(menuTop.firstChild);
            }
        }  
        menuTop.appendChild(dataMenu);

        var salary = document.querySelector('.salary');
        salary.style.backgroundColor = 'rgb(28, 126, 139)';
    }
    else if(requestValue == 'nhacungungView'){
        data.classList.add("highlight-data");
        system.classList.remove("highlight-system");
        document_ob.classList.remove("highlight-document");
        statistical.classList.remove("highlight-statistical");

        // Display menu data
        if(menuTop.firstChild){
            while(menuTop.firstChild){
                menuTop.removeChild(menuTop.firstChild);
            }
        }  
        menuTop.appendChild(dataMenu);

        var supplier = document.querySelector('.supplier');
        supplier.style.backgroundColor = 'rgb(28, 126, 139)';
    }
    else if(requestValue == 'thueView'){
        data.classList.add("highlight-data");
        system.classList.remove("highlight-system");
        document_ob.classList.remove("highlight-document");
        statistical.classList.remove("highlight-statistical");

        // Display menu data
        if(menuTop.firstChild){
            while(menuTop.firstChild){
                menuTop.removeChild(menuTop.firstChild);
            }
        }  
        menuTop.appendChild(dataMenu);

        var tax = document.querySelector('.tax');
        tax.style.backgroundColor = 'rgb(28, 126, 139)';
    }
    else if(requestValue == 'giamgiaView'){
        data.classList.add("highlight-data");
        system.classList.remove("highlight-system");
        document_ob.classList.remove("highlight-document");
        statistical.classList.remove("highlight-statistical");

        // Display menu data
        if(menuTop.firstChild){
            while(menuTop.firstChild){
                menuTop.removeChild(menuTop.firstChild);
            }
        }  
        menuTop.appendChild(dataMenu);

        var discount = document.querySelector('.discount');
        discount.style.backgroundColor = 'rgb(28, 126, 139)';
    }
    else if(requestValue == 'donbanView'){
        document_ob.classList.add("highlight-document");
        system.classList.remove("highlight-system");
        data.classList.remove("highlight-data");
        statistical.classList.remove("highlight-statistical");

        // Display menu document
        if(menuTop.firstChild){
            while(menuTop.firstChild){
                menuTop.removeChild(menuTop.firstChild);
            }
        }  
        menuTop.appendChild(documentMenu);

        var document_export = document.querySelector('.document-export-big');
        document_export.style.backgroundColor = 'rgb(28, 126, 139)';
    }
    else if(requestValue == 'hoadonbanView'){
        document_ob.classList.add("highlight-document");
        system.classList.remove("highlight-system");
        data.classList.remove("highlight-data");
        statistical.classList.remove("highlight-statistical");

        // Display menu document
        if(menuTop.firstChild){
            while(menuTop.firstChild){
                menuTop.removeChild(menuTop.firstChild);
            }
        }  
        menuTop.appendChild(documentMenu);

        var document_export = document.querySelector('.document-export-big');
        document_export.style.backgroundColor = 'rgb(28, 126, 139)';
    }
    else if(requestValue == 'donbanTitle'){
        document_ob.classList.add("highlight-document");
        system.classList.remove("highlight-system");
        data.classList.remove("highlight-data");
        statistical.classList.remove("highlight-statistical");

        // Display menu document
        if(menuTop.firstChild){
            while(menuTop.firstChild){
                menuTop.removeChild(menuTop.firstChild);
            }
        }  
        menuTop.appendChild(documentMenu);

        var document_export = document.querySelector('.document-export-big');
        document_export.style.backgroundColor = 'rgb(28, 126, 139)';
    }
    else if(requestValue == 'donnhapView'){
        document_ob.classList.add("highlight-document");
        system.classList.remove("highlight-system");
        data.classList.remove("highlight-data");
        statistical.classList.remove("highlight-statistical");

        // Display menu document
        if(menuTop.firstChild){
            while(menuTop.firstChild){
                menuTop.removeChild(menuTop.firstChild);
            }
        }  
        menuTop.appendChild(documentMenu);

        var document_import = document.querySelector('.document-import');
        document_import.style.backgroundColor = 'rgb(28, 126, 139)';
    }
    else if(requestValue == 'hoadonnhapView'){
        document_ob.classList.add("highlight-document");
        system.classList.remove("highlight-system");
        data.classList.remove("highlight-data");
        statistical.classList.remove("highlight-statistical");

        // Display menu document
        if(menuTop.firstChild){
            while(menuTop.firstChild){
                menuTop.removeChild(menuTop.firstChild);
            }
        }  
        menuTop.appendChild(documentMenu);

        var document_import = document.querySelector('.document-import');
        document_import.style.backgroundColor = 'rgb(28, 126, 139)';
    }
    else if(requestValue == 'donnhapTitle'){
        document_ob.classList.add("highlight-document");
        system.classList.remove("highlight-system");
        data.classList.remove("highlight-data");
        statistical.classList.remove("highlight-statistical");

        // Display menu document
        if(menuTop.firstChild){
            while(menuTop.firstChild){
                menuTop.removeChild(menuTop.firstChild);
            }
        }  
        menuTop.appendChild(documentMenu);

        var document_import = document.querySelector('.document-import');
        document_import.style.backgroundColor = 'rgb(28, 126, 139)';
    }
    else if(requestValue == 'thongkeView'){
        statistical.classList.add("highlight-statistical");
        system.classList.remove("highlight-system");
        data.classList.remove("highlight-data");
        document_ob.classList.remove("highlight-document");

        // Display menu document
        if(menuTop.firstChild){
            while(menuTop.firstChild){
                menuTop.removeChild(menuTop.firstChild);
            }
        }  
        menuTop.appendChild(statisticalMenu);

        var statistical_do = document.querySelector('.do-statistical');
        statistical_do.style.backgroundColor = 'rgb(28, 126, 139)';
    }
    else if(requestValue == 'managerTKView'){
        statistical.classList.add("highlight-statistical");
        system.classList.remove("highlight-system");
        data.classList.remove("highlight-data");
        document_ob.classList.remove("highlight-document");

        // Display menu document
        if(menuTop.firstChild){
            while(menuTop.firstChild){
                menuTop.removeChild(menuTop.firstChild);
            }
        }  
        menuTop.appendChild(statisticalMenu);

        var statistical_manager = document.querySelector('.statistical-manager');
        statistical_manager.style.backgroundColor = 'rgb(28, 126, 139)';
    }
    else if(requestValue == 'trangthaidonbanView'){
        document_ob.classList.add("highlight-document");
        system.classList.remove("highlight-system");
        data.classList.remove("highlight-data");
        statistical.classList.remove("highlight-statistical");

        if(menuTop.firstChild){
            while(menuTop.firstChild){
                menuTop.removeChild(menuTop.firstChild);
            }
        }  
        menuTop.appendChild(documentMenu);

        var status_order = document.querySelector('.status-order');
        status_order.style.backgroundColor = 'rgb(28, 126, 139)';
    }
    else{

    }
});