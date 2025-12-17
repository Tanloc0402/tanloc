<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phro World - Shop Điện Thoại Chính Hãng</title>
    <style>

        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: Arial, Helvetica, sans-serif;
        }

        .bg {
            background-image: url('assets/images/Phroend.jpg');
            background-size: cover;              
            background-position: center center;  
            background-repeat: no-repeat;
            background-attachment: fixed;        
            height: 100vh;                       
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }


        .bg::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.4); 
            z-index: 1;
        }

 
        .content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: white;
            padding: 20px;
        }

        h1 {
            font-size: 60px;
            margin: 0 0 20px 0;
            text-shadow: 3px 3px 10px rgba(0,0,0,0.8);
        }

        p {
            font-size: 24px;
            margin: 10px 0;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.8);
        }

        .btn {
            display: inline-block;
            margin-top: 30px;
            padding: 15px 40px;
            background: #ff4500;
            color: white;
            text-decoration: none;
            font-size: 20px;
            border-radius: 50px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.4);
            transition: 0.3s;
        }

        .btn:hover {
            background: #ff6500;
            transform: scale(1.05);
        }

        .admin-link {
            margin-top: 50px;
        }

        .admin-link a {
            color: #ffff00;
            text-decoration: underline;
            font-size: 18px;
        }
    </style>
</head>
<body>

    <div class="bg">
        <div class="content">
            <h1>PHRO WORLD</h1>
            <p>Shop Điện Thoại & Phụ Kiện Chính Hãng</p>
            <p>Giá tốt nhất - Bảo hành dài hạn - Giao hàng nhanh</p>

      
            <a href="shop.php" class="btn">XEM SẢN PHẨM NGAY</a>

            <div class="admin-link" style="margin-top: 60px;">
                <p>Chủ shop click → <a href="admin/login.php">Vào trang quản trị Admin</a></p>
            </div>
        </div>
    </div>

</body>
</html>