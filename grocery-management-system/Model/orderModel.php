<?php
require_once "db.php";


function createOrder($userId, $status = "Pending"){
    global $conn;

    $userId = (int)$userId;
    $status = mysqli_real_escape_string($conn, $status);

    $sql = "INSERT INTO orders (user_id, total_amount, status, created_at)
            VALUES ($userId, 0, '$status', NOW())";

    $ok = mysqli_query($conn, $sql);
    if(!$ok) return false;

    return mysqli_insert_id($conn);
}


function createOrderItemsFromCart($orderId, $userId){
    global $conn;

    $orderId = (int)$orderId;
    $userId  = (int)$userId;

    $sql = "
        SELECT c.product_id, c.qty, p.price, p.quantity AS stock_qty
        FROM cart_items c
        JOIN products p ON p.id = c.product_id
        WHERE c.user_id = $userId
    ";
    $res = mysqli_query($conn, $sql);
    if(!$res) return false;

    if(mysqli_num_rows($res) == 0) return false;

    while($row = mysqli_fetch_assoc($res)){
        $productId = (int)$row['product_id'];
        $qty       = (int)$row['qty'];
        $price     = (float)$row['price'];
        $stock     = (int)$row['stock_qty'];

        if($qty <= 0) continue;

        if($stock < $qty){
            return "OUT_OF_STOCK";
        }

        $ins = "INSERT INTO order_items (order_id, product_id, qty, price)
                VALUES ($orderId, $productId, $qty, $price)";
        $okIns = mysqli_query($conn, $ins);
        if(!$okIns) return false;

        $upd = "UPDATE products SET quantity = quantity - $qty WHERE id = $productId";
        $okUpd = mysqli_query($conn, $upd);
        if(!$okUpd) return false;
    }

    $totalSql = "SELECT IFNULL(SUM(qty * price), 0) AS total_amount
                 FROM order_items WHERE order_id = $orderId";
    $tRes = mysqli_query($conn, $totalSql);
    if(!$tRes) return false;

    $tRow = mysqli_fetch_assoc($tRes);
    $totalAmount = (float)$tRow['total_amount'];

    $updOrder = "UPDATE orders SET total_amount = $totalAmount WHERE id = $orderId";
    $okFinal = mysqli_query($conn, $updOrder);
    if(!$okFinal) return false;

    return true;
}


function getOrdersByUser($userId){
    global $conn;
    $userId = (int)$userId;

    $sql = "
        SELECT id, user_id, total_amount, status, created_at
        FROM orders
        WHERE user_id = $userId
        ORDER BY id DESC
    ";
    return mysqli_query($conn, $sql);
}


function getOrdersWithItemsByUser($userId){
    global $conn;
    $userId = (int)$userId;

    $sql = "
        SELECT
            o.id,
            o.total_amount,
            o.created_at,
            o.status,
            GROUP_CONCAT(CONCAT(p.name, '(', oi.qty, ')') ORDER BY p.name SEPARATOR ', ') AS items_summary
        FROM orders o
        JOIN order_items oi ON oi.order_id = o.id
        JOIN products p ON p.id = oi.product_id
        WHERE o.user_id = $userId
        GROUP BY o.id, o.total_amount, o.created_at, o.status
        ORDER BY o.id DESC
    ";
    return mysqli_query($conn, $sql);
}

function getAllOrders(){
    global $conn;

    $sql = "
        SELECT 
            o.id,
            o.total_amount,
            o.status,
            o.created_at,
            u.name  AS customer_name,
            u.email AS customer_email
        FROM orders o
        JOIN users u ON u.id = o.user_id
        ORDER BY o.id DESC
    ";
    return mysqli_query($conn, $sql);
}


function updateOrderStatus($orderId, $status){
    global $conn;

    $orderId = (int)$orderId;
    $status = mysqli_real_escape_string($conn, $status);

    $sql = "UPDATE orders SET status='$status' WHERE id=$orderId";
    return mysqli_query($conn, $sql);
}
