<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chức năng Đổi Ngôn Ngữ</title>
</head>
<body>
<?php
// Mảng chứa các dịch vụ
$translations = array(
    'en' => array(
        'welcome' => 'Welcome to our website!',
        // Thêm các chuỗi tiếng Anh khác nếu cần
    ),
    'vi' => array(
        'welcome' => 'Chào mừng bạn đến với trang web của chúng tôi!',
        // Thêm các chuỗi tiếng Việt khác nếu cần
    )
);

// Kiểm tra nếu người dùng đã chọn ngôn ngữ
if (isset($_GET['lang']) && array_key_exists($_GET['lang'], $translations)) {
    $currentLang = $_GET['lang'];
} else {
    // Nếu không, mặc định là tiếng Việt
    $currentLang = 'vi';
}
?>
    <h1>Chức năng Đổi Ngôn Ngữ</h1>
    <a href="?lang=en">English</a>
    <a href="?lang=vi">Tiếng Việt</a>

    <p><?php echo $translations['welcome']; ?></p>

    <!-- Thêm các phần tử khác cần dịch -->

</body>
</html>
