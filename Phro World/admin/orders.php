<?php require 'include/auth.php'; require '../config/db.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Đơn Hàng</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .admin-container {max-width: 1200px; margin: 40px auto; padding: 0 20px;}
        .orders-table {width: 100%; border-collapse: collapse; background: white; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;}
        .orders-table th {background: linear-gradient(135deg, #1a1a2e, #16213e); color: white; padding: 18px; text-align: left; font-weight: 600;}
        .orders-table td {padding: 15px 18px; border-bottom: 1px solid #eee;}
        .orders-table tr:hover {background: #f9f9f9;}
        .status-pending {background: #fff3cd; color: #ff9800; padding: 6px 12px; border-radius: 20px; font-weight: bold;}
        .status-completed {background: #d4edda; color: #27ae60; padding: 6px 12px; border-radius: 20px; font-weight: bold;}
        .status-cancelled {background: #f8d7da; color: #e74c3c; padding: 6px 12px; border-radius: 20px; font-weight: bold;}
        .btn-view {background: #0066cc; color: white; padding: 8px 15px; border: none; border-radius: 8px; cursor: pointer; transition: 0.3s; text-decoration: none; display: inline-block;}
        .btn-view:hover {background: #0052a3;}
        .btn-update {background: #27ae60; color: white; padding: 8px 15px; border: none; border-radius: 8px; cursor: pointer; transition: 0.3s;}
        .btn-update:hover {background: #229954;}
        .btn-delete {background: #e74c3c; color: white; padding: 8px 15px; border: none; border-radius: 8px; cursor: pointer; transition: 0.3s;}
        .btn-delete:hover {background: #c0392b;}
        .modal {display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center;}
        .modal.active {display: flex;}
        .modal-content {background: white; padding: 30px; border-radius: 15px; max-width: 600px; max-height: 80vh; overflow-y: auto; box-shadow: 0 10px 40px rgba(0,0,0,0.2);}
        .modal-header {font-size: 24px; font-weight: bold; color: #1a1a2e; margin-bottom: 20px;}
        .modal-close {float: right; font-size: 28px; cursor: pointer; color: #999;}
        .modal-close:hover {color: #1a1a2e;}
        .order-detail {margin: 15px 0; padding: 15px; background: #f9f9f9; border-radius: 8px;}
        .order-detail strong {color: #1a1a2e;}
    </style>
</head>
<body>

<div class="header">
    <h1>QUẢN LÝ ĐƠN HÀNG</h1>
</div>

<div class="admin-container">
    <h2 style="color: #1a1a2e; margin-bottom: 30px;">📦 Danh Sách Đơn Hàng</h2>
    
    <?php
    // Xử lý cập nhật trạng thái
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
        $order_id = intval($_POST['order_id']);
        $status = $_POST['status'];
        $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?")->execute([$status, $order_id]);
        echo '<p style="color: green; font-weight: bold; padding: 15px; background: #d4edda; border-radius: 8px; margin-bottom: 20px;">✓ Cập nhật trạng thái thành công!</p>';
    }

    $stmt = $pdo->query("SELECT * FROM orders ORDER BY id DESC");
    $orders = $stmt->fetchAll();

    if (empty($orders)) {
        echo '<p style="text-align: center; color: #999; font-size: 18px; padding: 40px;">Không có đơn hàng nào</p>';
    } else {
        echo '<table class="orders-table">';
        echo '<tr>';
        echo '<th>Mã ĐH</th>';
        echo '<th>Khách Hàng</th>';
        echo '<th>Điện Thoại</th>';
        echo '<th>Tổng Tiền</th>';
        echo '<th>Trạng Thái</th>';
        echo '<th>Ngày Tạo</th>';
        echo '<th>Thao Tác</th>';
        echo '</tr>';

        foreach ($orders as $order) {
            $status_class = 'status-' . $order['status'];
            $status_text = $order['status'] == 'pending' ? 'Đang xử lý' : ($order['status'] == 'completed' ? 'Hoàn tất' : 'Hủy');
            
            echo '<tr>';
            echo '<td><strong>#' . $order['id'] . '</strong></td>';
            echo '<td>' . $order['customer_name'] . '</td>';
            echo '<td>' . $order['customer_phone'] . '</td>';
            echo '<td><strong>' . number_format($order['total']) . ' ₫</strong></td>';
            echo '<td><span class="' . $status_class . '">' . $status_text . '</span></td>';
            echo '<td>' . date('d/m/Y H:i', strtotime($order['created_at'])) . '</td>';
            echo '<td>';
            echo '<button onclick="viewOrder(' . $order['id'] . ')" class="btn-view">👁 Xem</button>';
            echo '</td>';
            echo '</tr>';
        }

        echo '</table>';
    }
    ?>

    <a href="index.php" style="display: inline-block; margin-top: 30px; color: #1a1a2e; text-decoration: none; font-weight: bold;">← Quay lại</a>
</div>

<!-- MODAL XEM CHI TIẾT -->
<div id="orderModal" class="modal">
    <div class="modal-content">
        <span class="modal-close" onclick="closeModal()">&times;</span>
        <div class="modal-header">Chi Tiết Đơn Hàng #<span id="orderId"></span></div>
        
        <h3 style="color: #1a1a2e; margin-top: 20px;">Thông Tin Khách Hàng</h3>
        <div class="order-detail">
            <strong>Tên:</strong> <span id="customerName"></span><br>
            <strong>Email:</strong> <span id="customerEmail"></span><br>
            <strong>Điện thoại:</strong> <span id="customerPhone"></span><br>
            <strong>Địa chỉ:</strong> <span id="customerAddress"></span>
        </div>

        <h3 style="color: #1a1a2e; margin-top: 20px;">Sản Phẩm Đặt Hàng</h3>
        <div id="orderItems"></div>

        <h3 style="color: #1a1a2e; margin-top: 20px;">Tổng Tiền</h3>
        <div class="order-detail">
            <strong style="font-size: 20px; color: #e8c77a;">Tổng: <span id="orderTotal"></span> ₫</strong>
        </div>

        <h3 style="color: #1a1a2e; margin-top: 20px;">Cập Nhật Trạng Thái</h3>
        <form method="post" style="display: flex; gap: 10px;">
            <input type="hidden" name="order_id" id="formOrderId">
            <select name="status" id="statusSelect" style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
                <option value="pending">Đang xử lý</option>
                <option value="completed">Hoàn tất</option>
                <option value="cancelled">Hủy đơn</option>
            </select>
            <button type="submit" name="update_status" class="btn-update">Cập nhật</button>
        </form>
    </div>
</div>

<?php include '../footer.php'; ?>

<script>
function viewOrder(orderId) {
    fetch(`get-order.php?id=${orderId}`)
        .then(res => res.json())
        .then(data => {
            document.getElementById('orderId').textContent = data.id;
            document.getElementById('customerName').textContent = data.customer_name;
            document.getElementById('customerEmail').textContent = data.customer_email;
            document.getElementById('customerPhone').textContent = data.customer_phone;
            document.getElementById('customerAddress').textContent = data.customer_address + ', ' + data.customer_city;
            document.getElementById('orderTotal').textContent = new Intl.NumberFormat('vi-VN').format(data.total);
            document.getElementById('formOrderId').value = data.id;
            document.getElementById('statusSelect').value = data.status;
            
            let itemsHtml = '';
            data.items.forEach(item => {
                itemsHtml += `
                    <div class="order-detail">
                        <strong>${item.product_name}</strong><br>
                        Số lượng: ${item.quantity}<br>
                        Giá: ${new Intl.NumberFormat('vi-VN').format(item.price)} ₫<br>
                        Tổng: <strong>${new Intl.NumberFormat('vi-VN').format(item.quantity * item.price)} ₫</strong>
                    </div>
                `;
            });
            document.getElementById('orderItems').innerHTML = itemsHtml;
            document.getElementById('orderModal').classList.add('active');
        });
}

function closeModal() {
    document.getElementById('orderModal').classList.remove('active');
}

window.onclick = function(event) {
    const modal = document.getElementById('orderModal');
    if (event.target === modal) {
        modal.classList.remove('active');
    }
}
</script>

</body>
</html>