<?php
header('Content-Type: application/json');
require 'db.php'; // Ensure this uses MySQLi

$request_method = $_SERVER['REQUEST_METHOD'];

if ($request_method === 'GET') {
    $action = $_GET['action'] ?? '';
    
    // ... (other actions for products/orders)

    if ($action === 'fetchCustomers') {
        // This is the secure query. It NEVER selects password or is_admin.
        $sql = "SELECT id, username, email, created_at FROM users WHERE is_admin = 0 ORDER BY created_at DESC";
        $result = $conn->query($sql);
        $customers = [];
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $customers[] = $row;
            }
        }
        echo json_encode($customers);
    }
    // ... (other else/if blocks)
}
elseif ($request_method === 'POST') {
    $action = $_POST['action'] ?? '';
    
    // ... (other actions for products/orders)

    if ($action === 'deleteCustomer') {
        $id = $_POST['id'] ?? 0;
        if ($id > 0) {
            $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                echo json_encode(['status' => 'success', 'message' => 'Customer deleted successfully.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $stmt->error]);
            }
            $stmt->close();
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid Customer ID provided.']);
        }
    }
    // ... (other else/if blocks)
}
$conn->close();
?>