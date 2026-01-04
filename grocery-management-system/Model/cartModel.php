<?php
require_once "db.php";

function addToCart($userId, $productId){
    global $conn;

    $userId = (int)$userId;
    $productId = (int)$productId;

    $check = mysqli_query(
        $conn,
        "SELECT id, qty FROM cart_items 
         WHERE user_id=$userId AND product_id=$productId 
         LIMIT 1"
    );

    if($check && mysqli_num_rows($check) === 1){
        $row = mysqli_fetch_assoc($check);
        $newQty = ((int)$row['qty']) + 1;

        return mysqli_query(
            $conn,
            "UPDATE cart_items SET qty=$newQty WHERE id=".(int)$row['id']
        );
    }

    return mysqli_query(
        $conn,
        "INSERT INTO cart_items (user_id, product_id, qty) 
         VALUES ($userId, $productId, 1)"
    );
}


function getCartItems($userId){
    global $conn;

    $userId = (int)$userId;

    $sql = "
        SELECT 
            c.id AS cart_id,
            c.qty,
            p.id AS product_id,
            p.name,
            p.price,
            p.image,
            p.quantity AS stock_qty
        FROM cart_items c
        JOIN products p ON p.id = c.product_id
        WHERE c.user_id = $userId
        ORDER BY c.id DESC
    ";

    return mysqli_query($conn, $sql);
}


function removeFromCart($cartId, $userId){
    global $conn;

    $cartId = (int)$cartId;
    $userId = (int)$userId;

    return mysqli_query(
        $conn,
        "DELETE FROM cart_items 
         WHERE id=$cartId AND user_id=$userId"
    );
}

function updateCartQty($cartId, $userId, $qty){
    global $conn;

    $cartId = (int)$cartId;
    $userId = (int)$userId;
    $qty = (int)$qty;

    if($qty <= 0){
        return removeFromCart($cartId, $userId);
    }

    return mysqli_query(
        $conn,
        "UPDATE cart_items 
         SET qty=$qty 
         WHERE id=$cartId AND user_id=$userId"
    );
}


function clearCart($userId){
    global $conn;

    $userId = (int)$userId;

    return mysqli_query(
        $conn,
        "DELETE FROM cart_items WHERE user_id=$userId"
    );
}
