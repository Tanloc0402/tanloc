<?php
$host = 'localhost';          
$db   = 'phone_shop';      
$user = 'root';               
$pass = 'matkhau_moi';                   
try {
    // Dòng này tạo kết nối thật sự tới database
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    
    // Nếu kết nối thành công → bật chế độ báo lỗi chi tiết (rất hữu ích khi code bị lỗi)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(Exception $e) {
    // Nếu kết nối thất bại → hiện thông báo lỗi rõ ràng (thay vì trang trắng)
    die("Lỗi kết nối CSDL: " . $e->getMessage());
}                
?>
