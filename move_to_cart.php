<?php
// --- move_to_cart.php (Final Professional Version) ---
// This script uses the unique product_id to manage cart items,
// preventing issues with products that have the same name.

session_start();
require 'db.php';

header('Content-Type: application/json');

// 1. Authenticate User
if (!isset($_SESSION['user_id'])) {
    http_response_code(401); 
    echo json_encode(['status' => 'error', 'message' => 'You must be logged in to perform this action.']);
    exit;
}

// 2. Validate Input
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['product_id'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid request: Product ID is missing.']);
    exit;
}

// 3. Sanitize Data
$userId = (int)$_SESSION['user_id'];
$productId = (int)$_POST['product_id'];

// Use a transaction for data integrity.
$conn->begin_transaction();

try {
    // 4. Get Product Details (still needed for name/price in cart)
    $stmt_get_product = $conn->prepare("SELECT name, price FROM products WHERE id = ?");
    $stmt_get_product->bind_param("i", $productId);
    $stmt_get_product->execute();
    $product_result = $stmt_get_product->get_result();
    if ($product_result->num_rows === 0) {
        throw new Exception("Product not found.");
    }
    $product = $product_result->fetch_assoc();
    $productName = $product['name'];
    $productPrice = $product['price'];
    $productSize = 'M'; // Default size
    $stmt_get_product->close();

    // 5. Get the user's cart ID or Create a new one.
    $stmt_get_cart = $conn->prepare("SELECT id FROM carts WHERE user_id = ?");
    $stmt_get_cart->bind_param("i", $userId);
    $stmt_get_cart->execute();
    $cart_result = $stmt_get_cart->get_result();
    
    $cartId = null;
    if ($cart_result->num_rows > 0) {
        $cart = $cart_result->fetch_assoc();
        $cartId = $cart['id'];
    } else {
        $stmt_create_cart = $conn->prepare("INSERT INTO carts (user_id) VALUES (?)");
        $stmt_create_cart->bind_param("i", $userId);
        $stmt_create_cart->execute();
        $cartId = $conn->insert_id;
        $stmt_create_cart->close();
    }
    $stmt_get_cart->close();

    if (!$cartId) {
        throw new Exception("Could not find or create a cart for the user.");
    }

    // 6. Check if the item already exists in the cart using the unique product_id and size.
    // *** CHANGE 1: The query now uses product_id, not product_name ***
    $stmt_check_cart = $conn->prepare("SELECT id, quantity FROM cart_items WHERE cart_id = ? AND product_id = ? AND product_size = ?");
    $stmt_check_cart->bind_param("iis", $cartId, $productId, $productSize);
    $stmt_check_cart->execute();
    $cart_item_result = $stmt_check_cart->get_result();
    
    if ($cart_item_result->num_rows > 0) {
        // Item exists, UPDATE its quantity.
        $existing_item = $cart_item_result->fetch_assoc();
        $new_quantity = $existing_item['quantity'] + 1;
        $stmt_update_cart = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
        $stmt_update_cart->bind_param("ii", $new_quantity, $existing_item['id']);
        $stmt_update_cart->execute();
        $stmt_update_cart->close();
    } else {
        // Item does not exist, INSERT it.
        // *** CHANGE 2: The query now includes the product_id column ***
        $quantity = 1;
        $stmt_insert_cart = $conn->prepare("INSERT INTO cart_items (cart_id, product_id, product_name, product_price, product_size, quantity) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt_insert_cart->bind_param("iisdsi", $cartId, $productId, $productName, $productPrice, $productSize, $quantity);
        $stmt_insert_cart->execute();
        $stmt_insert_cart->close();
    }
    $stmt_check_cart->close();

    // 7. Remove the item from the wishlist table.
    $stmt_delete_wishlist = $conn->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
    $stmt_delete_wishlist->bind_param("ii", $userId, $productId);
    $stmt_delete_wishlist->execute();
    $stmt_delete_wishlist->close();
    
    // 8. Commit the transaction.
    $conn->commit();
    echo json_encode(['status' => 'success', 'message' => 'Item moved to cart successfully.']);

} catch (Exception $e) {
    // If any step failed, roll back all changes.
    $conn->rollback();
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'An operation failed: ' . $e->getMessage()]);
}

$conn->close();
?>