<?php
// address_api.php

// --- BASIC SETUP ---
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json'); // We will always return JSON

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- SECURITY CHECK & DB CONNECTION ---
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Authentication required.']);
    exit();
}

require_once 'db.php'; // Your database connection file
$userId = $_SESSION['user_id'];

// --- HANDLE INCOMING REQUEST ---
$data = json_decode(file_get_contents('php://input'), true);
$action = $data['action'] ?? $_GET['action'] ?? null;

// --- ACTION ROUTER ---
switch ($action) {
    case 'get_addresses':
        get_user_addresses($conn, $userId);
        break;

    case 'save_address':
        save_user_address($conn, $userId, $data);
        break;

    case 'delete_address':
        delete_user_address($conn, $userId, $data);
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid action specified.']);
        break;
}

mysqli_close($conn);
exit();

// --- API FUNCTIONS ---

/**
 * Fetches and returns all addresses for the logged-in user.
 */
function get_user_addresses($conn, $userId) {
    $addresses = [];
    $sql = "SELECT * FROM addresses WHERE user_id = ? ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $addresses[] = $row;
    }
    $stmt->close();
    echo json_encode(['status' => 'success', 'addresses' => $addresses]);
}

/**
 * Saves (adds or updates) a user address.
 */
function save_user_address($conn, $userId, $data) {
    $address_id = $data['id'] ?? null;
    // Sanitize all inputs
    $address1 = mysqli_real_escape_string($conn, $data['address_line_1'] ?? '');
    $address2 = mysqli_real_escape_string($conn, $data['address_line_2'] ?? '');
    $city = mysqli_real_escape_string($conn, $data['city'] ?? '');
    $state = mysqli_real_escape_string($conn, $data['state'] ?? '');
    $zip_code = mysqli_real_escape_string($conn, $data['zip_code'] ?? '');
    $country = mysqli_real_escape_string($conn, $data['country'] ?? '');
    
    // For this cart, we can assume some fields from your form
    $name = mysqli_real_escape_string($conn, $data['name'] ?? '');
    $type = mysqli_real_escape_string($conn, $data['type'] ?? 'Home'); // Default type

    if ($address_id) { // This is an UPDATE
        $sql = "UPDATE addresses SET address_line_1 = ?, address_line_2 = ?, city = ?, state = ?, zip_code = ?, country = ? WHERE id = ? AND user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssii", $address1, $address2, $city, $state, $zip_code, $country, $address_id, $userId);
    } else { // This is an INSERT
        $sql = "INSERT INTO addresses (user_id, address_line_1, address_line_2, city, state, zip_code, country) VALUES (?, ?, ?, ?, ?, ?, ?)";
        // Note: Your 'addresses' table in Profile.php did not have 'name' or 'type'. If your actual table does, you need to add them here.
        // For now, we will stick to the schema from Profile.php.
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issssss", $userId, $address1, $address2, $city, $state, $zip_code, $country);
    }

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Address saved successfully!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $stmt->error]);
    }
    $stmt->close();
}

/**
 * Deletes a user address.
 */
function delete_user_address($conn, $userId, $data) {
    $address_id = $data['id'] ?? null;
    if (!$address_id) {
        echo json_encode(['status' => 'error', 'message' => 'Address ID is required.']);
        return;
    }

    $sql = "DELETE FROM addresses WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $address_id, $userId);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Address deleted successfully!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error deleting address.']);
    }
    $stmt->close();
}

?>