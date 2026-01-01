<?php
// api.php - The backend for your admin panel

header('Content-Type: application/json');
require 'db.php'; // Make sure db.php is correct and present

$request_method = $_SERVER['REQUEST_METHOD'];

// --- HANDLE GET REQUESTS (for fetching data) ---
if ($request_method === 'GET') {
    $action = $_GET['action'] ?? '';

    if ($action === 'fetchProducts') {
        $sql = "SELECT id, name, category, price, image_path FROM products ORDER BY id DESC";
        $result = $conn->query($sql);
        $products = [];
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $products[] = $row;
            }
        }
        echo json_encode($products);
    }
    elseif ($action === 'fetchOrders') {
        $sql = "SELECT id, customer_name, order_date, amount, status FROM orders ORDER BY id DESC";
        $result = $conn->query($sql);
        $orders = [];
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $orders[] = $row;
            }
        }
        echo json_encode($orders);
    }
    elseif ($action === 'fetchOrderDetails') {
        $id = $_GET['id'] ?? 0;
        if ($id > 0) {
            $stmt = $conn->prepare("SELECT id, customer_name, order_date, amount, status, shipping_address, product_details FROM orders WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($details = $result->fetch_assoc()) {
                echo json_encode($details);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Order not found.']);
            }
            $stmt->close();
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid Order ID.']);
        }
    }
    // --- NEWLY ADDED GET ACTION FOR CUSTOMIZATIONS ---
    elseif ($action === 'fetchCustomizations') {
        // NOTE: Adjust 'users' and 'username' if your tables are named differently.
        $sql = "SELECT cd.id, u.username AS customer_name, cd.image_path, cd.date_submitted, cd.status
                FROM custom_designs cd
                JOIN users u ON cd.user_id = u.id
                ORDER BY cd.date_submitted DESC";
        $result = $conn->query($sql);
        $customizations = [];
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $row['date_submitted'] = date("Y-m-d", strtotime($row['date_submitted']));
                $customizations[] = $row;
            }
        }
        echo json_encode($customizations);
    }
    else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid GET action specified.']);
    }
}

// --- HANDLE POST REQUESTS (for creating, updating, or deleting data) ---
elseif ($request_method === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'addProduct') {
        // (Your existing addProduct logic)
        // ...
    } 
    elseif ($action === 'deleteProduct') {
        // (Your existing deleteProduct logic)
        // ...
    }
    elseif ($action === 'deleteCustomer') {
        $id = $_POST['id'] ?? 0;
        if ($id > 0) {
            // NOTE: This assumes a 'users' table. Change if needed.
            $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                echo json_encode(['status' => 'success', 'message' => 'Customer deleted successfully.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Database error during customer deletion.']);
            }
            $stmt->close();
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid Customer ID.']);
        }
    }
    // --- NEWLY ADDED POST ACTIONS FOR CUSTOMIZATIONS ---
    elseif ($action === 'updateCustomizationStatus') {
        $id = $_POST['id'] ?? 0;
        $status = $_POST['status'] ?? '';
        if ($id > 0 && in_array($status, ['Approved', 'Rejected'])) {
            $stmt = $conn->prepare("UPDATE custom_designs SET status = ? WHERE id = ?");
            $stmt->bind_param("si", $status, $id);
            if ($stmt->execute()) {
                echo json_encode(['status' => 'success', 'new_status' => $status]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $stmt->error]);
            }
            $stmt->close();
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid ID or status provided.']);
        }
    }
    elseif ($action === 'deleteCustomization') {
        $id = $_POST['id'] ?? 0;
        if ($id > 0) {
            // First, get image path to delete the physical file
            $stmt_select = $conn->prepare("SELECT image_path FROM custom_designs WHERE id = ?");
            $stmt_select->bind_param("i", $id);
            $stmt_select->execute();
            $result = $stmt_select->get_result();
            if ($row = $result->fetch_assoc()) {
                $image_path_to_delete = $row['image_path'];
                if (!empty($image_path_to_delete) && file_exists($image_path_to_delete)) {
                    unlink($image_path_to_delete);
                }
            }
            $stmt_select->close();

            // Now, delete the database record
            $stmt_delete = $conn->prepare("DELETE FROM custom_designs WHERE id = ?");
            $stmt_delete->bind_param("i", $id);
            if ($stmt_delete->execute()) {
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $stmt_delete->error]);
            }
            $stmt_delete->close();
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid ID provided.']);
        }
    }
    else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid POST action specified.']);
    }
}
else {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}

$conn->close();
?>