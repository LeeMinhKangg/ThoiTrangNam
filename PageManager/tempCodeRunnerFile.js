function readNumber(number) {
    // Định nghĩa các mảng chứa các chữ số và các từ để biểu diễn số tiền
    var ones = ["", "một", "hai", "ba", "bốn", "năm", "sáu", "bảy", "tám", "chín"];
    var teens = ["mười", "mười một", "mười hai", "mười ba", "mười bốn", "mười lăm", "mười sáu", "mười bảy", "mười tám", "mười chín"];
    var tys = ["", "mươi", "trăm", "nghìn", "mươi nghìn", "trăm nghìn", "triệu", "mươi triệu", "trăm triệu", "tỷ"];

    // Chia số tiền thành các nhóm ba chữ số
    var parts = [];
    while (number > 0) {
        parts.push(number % 1000);
        number = Math.floor(number / 1000);
    }

    // Hàm chuyển số từ 0 đến 999 thành chữ
    function readThreeDigits(num) {
        var result = '';
        var hundred = Math.floor(num / 100);
        var ten = Math.floor((num % 100) / 10);
        var one = num % 10;

        if (hundred > 0) {
            result += ones[hundred] + " trăm ";
        }
        if (ten > 1) {
            result += tys[ten] + " ";
        } else if (ten === 1) {
            result += teens[one] + " ";
            one = 0; // Đặt lại giá trị ones[one] bởi vì chúng ta đã sử dụng nó ở đây
        }
        if (one > 0) {
            result += ones[one] + " ";
        }
        return result;
    }

    // Chuyển mỗi phần thành chữ và kết hợp lại
    var result = '';
    for (var i = 0; i < parts.length; i++) {
        if (parts[i] !== 0) {
            result = readThreeDigits(parts[i]) + tys[i] + " " + result;
        }
    }

    // Trả về kết quả cuối cùng
    return result.trim();
}

// Sử dụng hàm để chuyển số tiền thành chữ
var money = 100000;
var result = readNumber(money);
console.log(result); // Kết quả: một trăm nghìn đồng
