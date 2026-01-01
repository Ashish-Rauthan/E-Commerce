<?php
// -----------------------------------------------------------------------------
// SETUP & SECURITY
// -----------------------------------------------------------------------------
session_start();

// --- CRITICAL: Turn OFF displaying errors to the user ---
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

// --- GOOD PRACTICE: Log errors to a file instead ---
ini_set('log_errors', 1);
ini_set('error_log', 'php_error.log'); // Make sure this file is writable by the server


file_put_contents('debug_log.txt', "--- NEW REQUEST ---\nPOST DATA:\n" . print_r($_POST, true) . "\nFILES DATA:\n" . print_r($_FILES, true), FILE_APPEND);

// Enable detailed error reporting FOR DEBUGGING ONLY.
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'db.php';

//



// --- CORS HEADERS ---
if (isset($_SERVER['HTTP_ORIGIN'])) {
    header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
}
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header('Access-Control-Allow-Credentials: true');

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit(); // Always exit after handling OPTIONS
}

header('Content-Type: application/json');

// -----------------------------------------------------------------------------
// ACTION ROUTER
// -----------------------------------------------------------------------------
$action = $_REQUEST['action'] ?? '';

if ($action === 'addDesignToCart' || $action === 'getAdminOrders') {
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(["error" => "Authentication failed. You must be logged in."]);
        exit(); // --- ADD EXIT ---
    }
}

switch ($action) {
    case 'addDesignToCart':
        addDesignToCart($conn);
        break;
    case 'getAdminOrders':
        getAdminOrders($conn);
        break;
    // Add other cases here if needed
    case 'uploadImage':
        addImg($conn);
        break;
        
    //case for delete 
    case 'deleteOrder':
        DeleteOrder($conn);
        
        break;
    
    default:
        http_response_code(400);
        echo json_encode(["error" => "Invalid or missing action specified."]);
        exit(); // --- ADD EXIT ---
}

$conn->close();

// -----------------------------------------------------------------------------
// CORE FUNCTIONS
// -----------------------------------------------------------------------------
// REVISED JAVASCRIPT FUNCTION FOR BETTER DEBUGGING
function addDesignToCart($conn) {
    // 1. Start a transaction. This ensures both inserts succeed or both fail together.
    $conn->begin_transaction();

    try {
        // --- Session and input validation ---
        if (empty($_SESSION['user_id'])) {
            throw new Exception('CRITICAL: Session is invalid or user ID is missing.', 401);
        }
        $userId = $_SESSION['user_id'];
        $username = $_SESSION['username'];

        if (!isset($_FILES['modelFile'], $_POST['modelJson'], $_FILES['previewImage']) ||
            $_FILES['modelFile']['error'] !== UPLOAD_ERR_OK ||
            $_FILES['previewImage']['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Required data is missing or a file upload error occurred.', 400);
        }

        // --- STEP A: Find or Create a Cart for the User ---
        // We need a cart_id before we can add an item to the cart.
        $stmt_find_cart = $conn->prepare("SELECT id FROM carts WHERE user_id = ?");
        if (!$stmt_find_cart) throw new Exception('SQL PREPARE FAILED (find cart): ' . $conn->error);
        $stmt_find_cart->bind_param("i", $userId);
        $stmt_find_cart->execute();
        $result = $stmt_find_cart->get_result();
        $cart = $result->fetch_assoc();
        $stmt_find_cart->close();

        if ($cart) {
            $cart_id = $cart['id'];
        } else {
            // No cart found, create a new one for this user
            $stmt_create_cart = $conn->prepare("INSERT INTO carts (user_id) VALUES (?)");
            if (!$stmt_create_cart) throw new Exception('SQL PREPARE FAILED (create cart): ' . $conn->error);
            $stmt_create_cart->bind_param("i", $userId);
            $stmt_create_cart->execute();
            $cart_id = $conn->insert_id;
            $stmt_create_cart->close();
        }

        // --- 2. Process and save the model file ---
        $modelUploadDir = 'uploads/final_models/';
        if (!file_exists($modelUploadDir)) {
            mkdir($modelUploadDir, 0775, true);
        }
        $modelFileName = 'design_' . $userId . '_' . time() . '_' . uniqid() . '.glb';
        $modelFinalPath = $modelUploadDir . $modelFileName;

        if (!move_uploaded_file($_FILES['modelFile']['tmp_name'], $modelFinalPath)) {
            throw new Exception('Server error: Failed to save the uploaded model file.', 500);
        }

        // --- 3. Process and save the preview image file ---
        $previewUploadDir = 'uploads/previews/';
        if (!file_exists($previewUploadDir)) {
            mkdir($previewUploadDir, 0775, true);
        }
        $fileExtension = pathinfo($_FILES['previewImage']['name'], PATHINFO_EXTENSION);
        $previewFileName = 'preview_' . $userId . '_' . time() . '_' . uniqid() . '.' . $fileExtension;
        $previewFinalPath = $previewUploadDir . $previewFileName;
        
        $status="pending";

        if (!move_uploaded_file($_FILES['previewImage']['tmp_name'], $previewFinalPath)) {
            // If this fails, delete the model file to keep things clean.
            unlink($modelFinalPath);
            throw new Exception('Server error: Failed to save the preview image.', 500);
        }

        // --- 4. Prepare and execute SQL to save to 'customize' table ---
        $stmt_customize = $conn->prepare("INSERT INTO customize (user_id, model, model_path, photo_path, created_at, user_name, price, size,status) VALUES (?, ?, ?, ?, ?, ?, ?, ?,?)");
        if ($stmt_customize === false) {
            throw new Exception('SQL PREPARE FAILED (customize): ' . $conn->error, 500);
        }

        // --- 5. Bind parameters for 'customize' table ---
        $designJson = $_POST['modelJson'];
        $date = date('Y-m-d H:i:s');
        $size = 'M'; // Or get from POST data if applicable
        $price = $_POST['totalPrice']; // This is the final model price

        $stmt_customize->bind_param("isssssdss", $userId, $designJson, $modelFinalPath, $previewFinalPath, $date, $username, $price, $size, $status);

        // --- 6. Execute the statement for 'customize' ---
        if (!$stmt_customize->execute()) {
            throw new Exception('DATABASE EXECUTE FAILED (customize): ' . $stmt_customize->error, 500);
        }

        // Get the ID of the newly created design. This is crucial.
        $newDesignId = $conn->insert_id;
        $stmt_customize->close();


        // --- STEP B: Prepare and execute SQL to save to 'cart_items' table ---
        $stmt_cart = $conn->prepare(
            "INSERT INTO cart_items (cart_id, product_id, product_name, product_price, quantity, product_size, model_price, photo_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        if ($stmt_cart === false) {
            throw new Exception('SQL PREPARE FAILED (cart_items): ' . $conn->error, 500);
        }

        // --- STEP C: Bind parameters for 'cart_items' table ---
        $product_name = 'Custom Designed Product'; // A generic name for the cart display
        $base_price = 0.00; // The base product price, can be 0 if not applicable
        $quantity = 1;

        // Note: $newDesignId is used as product_id to link the cart item to the specific design.
        // Note: $price is used as model_price to show the special price in the cart.
        // Note: $previewFinalPath is used as photo_path to show the preview image in the cart.
        $stmt_cart->bind_param(
            "iisdisds", 
            $cart_id, 
            $newDesignId, 
            $product_name, 
            $base_price, 
            $quantity, 
            $size, 
            $price, 
            $previewFinalPath
        );

        // --- STEP D: Execute the statement for 'cart_items' ---
        if (!$stmt_cart->execute()) {
            throw new Exception('DATABASE EXECUTE FAILED (cart_items): ' . $stmt_cart->error, 500);
        }
        $stmt_cart->close();


        // --- 7. If everything was successful, COMMIT the changes. This makes both saves permanent. ---
        $conn->commit();

        echo json_encode([
            'success' => true,
            'message' => 'Design saved and added to cart successfully!',
            'design_id' => $newDesignId
        ]);
        exit();

    } catch (Exception $e) {
        // --- 8. If any step failed, ROLLBACK. This cancels BOTH the 'customize' and 'cart_items' inserts. ---
        $conn->rollback();

        // Log the real error for your own debugging
        error_log("Add to Cart Exception on line " . $e->getLine() . ": " . $e->getMessage());
        
        // Send a clean, generic error message to the user
        $errorCode = ($e->getCode() >= 400) ? $e->getCode() : 500;
        http_response_code($errorCode);
        echo json_encode(['success' => false, 'error' => 'An internal server error occurred. Please try again.']);
        exit();
    }
}

//uploading image

function addImg(){
   if (isset($_FILES['customImage']) && $_FILES['customImage']['error'] === 0) {
        $tempDir = 'uploads/temp/'; // Save to the temp directory
        $fileExtension = pathinfo($_FILES['customImage']['name'], PATHINFO_EXTENSION);
        $fileName = uniqid() . '.' . $fileExtension;
        $targetPath = $tempDir . $fileName;

        if (move_uploaded_file($_FILES['customImage']['tmp_name'], $targetPath)) {
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
            $domainName = $_SERVER['HTTP_HOST'];
            $url = $protocol . $domainName . dirname($_SERVER['PHP_SELF']) . '/' . $targetPath;

            // IMPORTANT: Return both the full URL for display and the simple filename for later processing
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'url' => $url, 'filename' => $fileName]);
        } else {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => 'Failed to save the uploaded file.']);
        }
    } else {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'Error during file upload.']);
    }
    exit;
}


//end



//deleting an  order 
function DeleteOrder($conn){
    // --- Security check: Ensure the user is an admin ---
    if (!isset($_SESSION['user_status']) || $_SESSION['user_status'] != 1) {
        http_response_code(403); // Forbidden
        echo json_encode(['status' => 'error', 'message' => 'Access Denied. Administrator privileges required.']);
        exit();
    }

    // --- Input validation: Get the ID from the GET parameter ---
    $orderId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (empty($orderId)) {
        http_response_code(400); // Bad Request
        echo json_encode(['status' => 'error', 'message' => 'Invalid or missing order ID.']);
        exit();
    }

    // --- Begin Transaction ---
    $conn->begin_transaction();

    try {
        // 1. --- Get file paths AND the model JSON before deleting the database record ---
        // NEW: Added the 'model' column (which contains the JSON) to the SELECT statement.
        $stmt = $conn->prepare("SELECT model_path, photo_path, model FROM customize WHERE model_Id = ?");
        if ($stmt === false) {
            throw new Exception('SQL select prepare failed: ' . $conn->error);
        }
        $stmt->bind_param("i", $orderId);
        if (!$stmt->execute()) {
            throw new Exception('SQL select execute failed: ' . $stmt->error);
        }

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        if ($row) {
            // 2. --- Delete the main model and preview image files from the server ---
            $modelPath = $row['model_path'];
            $photoPath = $row['photo_path'];

            if (file_exists($modelPath)) {
                unlink($modelPath);
            }
            if (file_exists($photoPath)) {
                unlink($photoPath);
            }

            // NEW: SECTION START - Delete custom decal images from the temp folder
            $modelJson = $row['model'];
            $modelData = json_decode($modelJson);

            // Check if JSON is valid and has a 'decals' array
            if (json_last_error() === JSON_ERROR_NONE && isset($modelData->decals) && is_array($modelData->decals)) {
                foreach ($modelData->decals as $decal) {
                    // We only delete 'Custom' images, as others might be from external URLs
                    if (isset($decal->type) && $decal->type === 'Custom' && isset($decal->source)) {
                        // The 'source' is a full URL, we need to convert it to a local file path
                        $urlPath = parse_url($decal->source, PHP_URL_PATH); // Extracts '/uploads/temp/68b341d3af4ae.jpg'
                        $localFilePath = ltrim($urlPath, '/');      // Removes the leading '/' to make it a relative path

                        if (file_exists($localFilePath)) {
                            unlink($localFilePath);
                        }
                    }
                }
            }
            // NEW: SECTION END

        } else {
            // If no record is found, there's nothing to delete.
            http_response_code(404); // Not Found
            echo json_encode(['status' => 'error', 'message' => 'Order not found.']);
            $conn->rollback(); // Rollback the (empty) transaction
            exit();
        }

        // 3. --- Delete the order from the database ---
        $deleteStmt = $conn->prepare("DELETE FROM customize WHERE model_Id = ?");
        if ($deleteStmt === false) {
            throw new Exception('SQL delete prepare failed: ' . $conn->error);
        }
        $deleteStmt->bind_param("i", $orderId);
        if (!$deleteStmt->execute()) {
            throw new Exception('Database delete execute failed: ' . $deleteStmt->error);
        }

        // Check if a row was actually deleted
        if ($deleteStmt->affected_rows > 0) {
            // 4. --- Commit the transaction ---
            $conn->commit();
            echo json_encode(['status' => 'success', 'message' => 'Order and all associated files deleted successfully.']);
        } else {
             // This case is now handled by the select check above, but good for safety
            throw new Exception('Order not found during deletion.');
        }
        $deleteStmt->close();

    } catch (Exception $e) {
        // --- 5. If anything fails, rollback the transaction ---
        $conn->rollback();
        http_response_code(500);
        // Log the detailed error for debugging
        error_log('DeleteOrder Error: ' . $e->getMessage());
        // Send a generic error to the client
        echo json_encode(['status' => 'error', 'message' => 'An internal server error occurred.']);
    }

    exit(); // Always exit after sending a response
}


///ends here


function getAdminOrders($conn) {
    if (!isset($_SESSION['user_status']) || $_SESSION['user_status'] != 1) {
        http_response_code(403);
        echo json_encode(['error' => 'Access Denied. Administrator privileges required.']);
        exit(); // --- ADD EXIT ---
    }
    
    $sql ="SELECT * FROM customize";
    
    $result = $conn->query($sql);
    $designs = $result->fetch_all(MYSQLI_ASSOC);
    echo json_encode($designs);
    exit(); // --- ADD EXIT ---
}

?>