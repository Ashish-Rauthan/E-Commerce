<?php
// FILE: api.php (COMPLETE AND CORRECTED FINAL VERSION)
ini_set('display_errors', 1);
error_reporting(E_ALL);


session_start();
header('Content-Type: application/json');
require 'db.php';
require 'image_processor.php';
// ===================================================================
// ===         SECURITY & HELPER FUNCTIONS (UNCHANGED)           ===
// ===================================================================

// NEW: A security function to protect admin-only actions.
function requireAdmin() {
    if (!isset($_SESSION['user_status']) || $_SESSION['user_status'] != 1) {
        http_response_code(401);
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized Access: Admin privileges required.']);
        exit();
    }
}


// ===================================================================
// ===             MAIN API ROUTER LOGIC (RESTRUCTURED)            ===
// ===================================================================

// Use $_REQUEST to handle 'action' from both GET and POST
$action = $_REQUEST['action'] ?? '';

try {
    // We use a switch statement to route requests to the correct logic block.
    // Public actions are handled first, without security checks.
    switch ($action) {

        // =======================================================
        // ===              PUBLIC ACTIONS                     ===
        // === (Accessible to everyone, no admin login needed) ===
        // =======================================================

        case 'fetchAllTemplates':
            // This is now PUBLIC.
            // OPTIMIZED: The SQL query now ONLY selects templates that are published.
            $sql = "SELECT id, name, preview_image_url FROM templates WHERE is_published = 1 ORDER BY display_order ASC, created_at DESC";
            $result = $conn->query($sql);
            if (!$result) throw new Exception("Database query failed for templates.");
            $templates = $result->fetch_all(MYSQLI_ASSOC);
            echo json_encode($templates);
            break;

        case 'get_template_config':
            // This is now PUBLIC so the customizer can load selected templates.
            if (!isset($_GET['id'])) {
                throw new Exception('Template ID is missing.');
            }
            $templateId = (int)$_GET['id'];
            $stmt = $conn->prepare("SELECT name, config_json FROM templates WHERE id = ? AND is_published = 1");
            $stmt->bind_param("i", $templateId);
            $stmt->execute();
            $result = $stmt->get_result();
            $template = $result->fetch_assoc();

            if ($template) {
                $response = [
                    'name' => $template['name'],
                    'config' => json_decode($template['config_json'])
                ];
                echo json_encode($response);
            } else {
                http_response_code(404);
                throw new Exception('Published template not found.');
            }
            break;

        case 'uploadImage':
        // PUBLIC: So any user can upload an image in the product customizer.
        if (!isset($_FILES['customImage']) || $_FILES['customImage']['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Image is missing or failed to upload.');
        }
        
        $file = $_FILES['customImage'];
        $base_filename = 'custom_' . uniqid();
        // Process the sticker with a max width of 800px and 85% quality
        $processed_path = processAndSaveImage($file, 'uploads/custom_stickers/', $base_filename, 800, 85);
    
        if (!$processed_path) {
            throw new Exception('Failed to process and save the uploaded sticker.');
        }
        
        $publicUrl = 'https://' . $_SERVER['HTTP_HOST'] . '/' . $processed_path;
        echo json_encode([
            'status' => 'success',
            'message' => 'Image uploaded successfully.',
            'url' => $publicUrl
        ]);
        break;
        // =======================================================
        // ===              ADMIN-ONLY ACTIONS                 ===
        // === (All actions below this point require admin login) ===
        // =======================================================
                // =======================================================
        // ===       CORRECTED DASHBOARD DATA FETCHING         ===
        // =======================================================

        case 'fetchDashboardStats':
            requireAdmin();
            try {
                $stats = [];
        
                // Total Revenue: More reliable separate queries with COALESCE to prevent NULL errors
                $result_revenue_orders = $conn->query("SELECT COALESCE(SUM(amount), 0) as total FROM orders WHERE status = 'Shipped'");
                $result_revenue_custom = $conn->query("SELECT COALESCE(SUM(price), 0) as total FROM customize");
                $stats['totalRevenue'] = (float)($result_revenue_orders->fetch_assoc()['total'] ?? 0) + (float)($result_revenue_custom->fetch_assoc()['total'] ?? 0);
        
                // Total Orders
                $result_orders_count = $conn->query("SELECT COUNT(id) as total FROM orders");
                $result_custom_count = $conn->query("SELECT COUNT(model_Id) as total FROM customize");
                $stats['totalOrders'] = (int)($result_orders_count->fetch_assoc()['total'] ?? 0) + (int)($result_custom_count->fetch_assoc()['total'] ?? 0);
                
                // Total Customers
                $result_customers = $conn->query("SELECT COUNT(id) as total FROM users");
                $stats['newCustomers'] = (int)($result_customers->fetch_assoc()['total'] ?? 0);
                
                // Pending Orders
                $result_pending_orders = $conn->query("SELECT COUNT(id) as total FROM orders WHERE status = 'Processing'");
                $result_pending_custom = $conn->query("SELECT COUNT(model_Id) as total FROM customize");
                $stats['pendingOrders'] = (int)($result_pending_orders->fetch_assoc()['total'] ?? 0) + (int)($result_pending_custom->fetch_assoc()['total'] ?? 0);
        
                echo json_encode(['status' => 'success', 'stats' => $stats]);
                
            } catch (Exception $e) {
                http_response_code(500);
                echo json_encode(['status' => 'error', 'message' => 'Failed to fetch dashboard stats: ' . $e->getMessage()]);
            }
            break;
    
        case 'fetchRecentTransactions':
            requireAdmin();
            try {
                $transactions = [];

                // 1. Get latest 5 regular orders
                $sql_orders = "SELECT o.id, u.username AS customer_name, o.created_at AS order_date, o.amount, o.status 
                               FROM orders AS o 
                               LEFT JOIN users AS u ON o.user_id = u.id 
                               ORDER BY o.created_at DESC 
                               LIMIT 5";
                $result_orders = $conn->query($sql_orders);
                if ($result_orders) {
                    while ($row = $result_orders->fetch_assoc()) {
                        $transactions[] = $row;
                    }
                } else {
                    // Log error if query fails, but don't crash
                    error_log("Failed to fetch recent orders: " . $conn->error);
                }

                // 2. Get latest 5 custom orders
                $sql_customize = "SELECT model_Id AS id, user_name AS customer_name, created_at AS order_date, price AS amount, 'Pending' AS status 
                                  FROM customize 
                                  ORDER BY created_at DESC 
                                  LIMIT 5";
                $result_customize = $conn->query($sql_customize);
                if ($result_customize) {
                    while ($row = $result_customize->fetch_assoc()) {
                        $transactions[] = $row;
                    }
                } else {
                    // Log error if query fails, but don't crash
                    error_log("Failed to fetch recent custom orders: " . $conn->error);
                }


                // 3. Sort the combined list by date using PHP (more reliable than SQL UNION sorting)
                usort($transactions, function($a, $b) {
                    // Handle potential null dates
                    $timeA = isset($a['order_date']) ? strtotime($a['order_date']) : 0;
                    $timeB = isset($b['order_date']) ? strtotime($b['order_date']) : 0;
                    return $timeB - $timeA; // Sort descending (newest first)
                });

                // 4. Get only the top 5 most recent transactions from the combined list
                $recent_transactions = array_slice($transactions, 0, 5);

                echo json_encode($recent_transactions);

            } catch (Exception $e) {
                http_response_code(500);
                echo json_encode(['status' => 'error', 'message' => 'Failed to fetch recent transactions: ' . $e->getMessage()]);
            }
        break;

        case 'fetchProducts':
            requireAdmin(); // SECURITY CHECK
            $conn->begin_transaction();
            // --- MODIFICATION: Added `p.discount` to the SELECT statement ---
            $sql = "SELECT p.id, p.name, p.category, p.price, p.discount, p.image_path FROM products p ORDER BY p.created_at DESC";
            $result = $conn->query($sql);
            $products = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
            $conn->commit();
            echo json_encode($products);
            break;

        case 'fetchSingleProduct':
            requireAdmin();
            if (!isset($_GET['id'])) throw new Exception('Product ID is missing.');
            $productId = (int)$_GET['id'];
        
            // Get main product data
            $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->bind_param("i", $productId);
            $stmt->execute();
            $product = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if (!$product) throw new Exception('Product not found.');
        
            // Get all associated images, ordered to show the primary one first
            $stmt_img = $conn->prepare("SELECT id, image_path, is_primary FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, id ASC");
            $stmt_img->bind_param("i", $productId);
            $stmt_img->execute();
            $product['images'] = $stmt_img->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt_img->close();
        
            echo json_encode(['status' => 'success', 'product' => $product]);
            break;

        case 'addProduct':
        case 'updateProduct':
            requireAdmin();
            $conn->begin_transaction();
            $is_update = ($action === 'updateProduct');
        
            // --- Basic Data Validation ---
            if ($is_update) {
                $productId = (int)($_POST['editProductId'] ?? 0);
                if (empty($productId)) throw new Exception("Product ID is missing for update.");
            }
            if (empty($_POST['productName']) || !isset($_POST['productPrice'])) throw new Exception('Product Name and Price are required.');
            if (!$is_update && (empty($_FILES['productImageFile']) || empty($_FILES['productImageFile']['name'][0]))) {
                throw new Exception('At least one image is required for a new product.');
            }
        
            // --- Collect and Sanitize POST Data ---
            $productName = trim($_POST['productName']);
            $productCategory = trim($_POST['productCategory'] ?? 'Unisex');
            $productPrice = (float) $_POST['productPrice'];
            $productDiscount = isset($_POST['productDiscount']) ? (int)$_POST['productDiscount'] : 0;
            if ($productDiscount < 0 || $productDiscount > 100) $productDiscount = 0;
            $productSection = trim($_POST['productSection'] ?? 'main_grid');
            $productDescription = trim($_POST['productDescription'] ?? '');
            $productFabric = trim($_POST['productFabric'] ?? '');
            $productGsm = (int) ($_POST['productGsm'] ?? 0);
            $productFit = trim($_POST['productFit'] ?? '');
            $productSleeve = trim($_POST['productSleeve'] ?? '');
            $productNeck = trim($_POST['productNeck'] ?? '');
            $productOrigin = trim($_POST['productOrigin'] ?? '');
            $productCare = trim($_POST['productCare'] ?? '');
        
            // --- Database Insert/Update ---
            if ($is_update) {
                $sql = "UPDATE products SET name=?, category=?, price=?, discount=?, display_section=?, description=?, fabric=?, gsm=?, fit=?, sleeve=?, neck=?, origin=?, care=? WHERE id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssidsssisssssi", $productName, $productCategory, $productPrice, $productDiscount, $productSection, $productDescription, $productFabric, $productGsm, $productFit, $productSleeve, $productNeck, $productOrigin, $productCare, $productId);
            } else {
                $sql = "INSERT INTO products (name, category, price, discount, display_section, description, fabric, gsm, fit, sleeve, neck, origin, care) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssidsssisssss", $productName, $productCategory, $productPrice, $productDiscount, $productSection, $productDescription, $productFabric, $productGsm, $productFit, $productSleeve, $productNeck, $productOrigin, $productCare);
            }
            if (!$stmt->execute()) throw new Exception("Database execution failed: " . $stmt->error);
            if (!$is_update) $productId = $conn->insert_id;
            $stmt->close();
            
            // Handle image deletion
            if (!empty($_POST['deleteImages'])) {
                foreach ($_POST['deleteImages'] as $imageId) {
                    // Get image path before deletion
                    $stmt = $conn->prepare("SELECT image_path FROM product_images WHERE id = ?");
                    $stmt->bind_param("i", $imageId);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    if ($row = $result->fetch_assoc()) {
                        $imagePath = $row['image_path'];
                        // Delete file from server
                        if (file_exists($imagePath)) {
                            unlink($imagePath);
                        }
                    }
                    $stmt->close();
                    
                    // Delete from database
                    $stmt = $conn->prepare("DELETE FROM product_images WHERE id = ?");
                    $stmt->bind_param("i", $imageId);
                    $stmt->execute();
                    $stmt->close();
                }
            }
            // =================================================================
// ===      CORRECTED & ROBUST IMAGE PROCESSING LOGIC            ===
// =================================================================

        // --- A) Handle NEWLY UPLOADED product images ---
if (isset($_FILES['productImageFile']) && !empty($_FILES['productImageFile']['name'][0])) {
    // Count existing images for this product (if updating)
    $existingImageCount = 0;
    if ($is_update) {
        $countStmt = $conn->prepare("SELECT COUNT(*) as count FROM product_images WHERE product_id = ?");
        $countStmt->bind_param("i", $productId);
        $countStmt->execute();
        $existingImageCount = $countStmt->get_result()->fetch_assoc()['count'];
        $countStmt->close();
    }
    
    // Calculate how many new images we can add (max 4 total)
    $availableSlots = 4 - $existingImageCount;
    if ($availableSlots <= 0) {
        throw new Exception("Maximum of 4 images already reached. Delete some existing images first.");
    }
    
    // Process new images (limit to available slots)
    $primaryImageIndex = (int)($_POST['newPrimaryImageIndex'] ?? 0);
    $primaryImagePathForProductTable = '';
    $uploadedFilesCount = 0;

    foreach ($_FILES['productImageFile']['tmp_name'] as $index => $tmp_name) {
        // Stop if we've reached the maximum allowed images
        if ($uploadedFilesCount >= $availableSlots) {
            break;
        }
        
        if ($_FILES['productImageFile']['error'][$index] !== UPLOAD_ERR_OK) continue;
        
        // Reconstruct the file array for the processing function
        $file = [
            'tmp_name' => $tmp_name, 
            'name'     => $_FILES['productImageFile']['name'][$index], 
            'type'     => $_FILES['productImageFile']['type'][$index]
        ];
        $base_filename = "prod_{$productId}_" . uniqid();
        $processed_path = processAndSaveImage($file, 'products/', $base_filename, 1024, 80);

        if ($processed_path) {
            $isPrimary = ($index == $primaryImageIndex && $existingImageCount === 0); // Only set as primary if no existing images
            $image_stmt = $conn->prepare("INSERT INTO product_images (product_id, image_path, is_primary) VALUES (?, ?, ?)");
            $image_stmt->bind_param("isi", $productId, $processed_path, $isPrimary);
            $image_stmt->execute();
            $image_stmt->close();
            if ($isPrimary) {
                $primaryImagePathForProductTable = $processed_path;
            }
            $uploadedFilesCount++;
        }
    }

    // Update the main product image if we set a new primary image
    if (!empty($primaryImagePathForProductTable)) {
        $updateStmt = $conn->prepare("UPDATE products SET image_path = ? WHERE id = ?");
        $updateStmt->bind_param("si", $primaryImagePathForProductTable, $productId);
        $updateStmt->execute();
        $updateStmt->close();
    }
}
// --- B) Handle primary image selection when NO new images are uploaded ---
else if ($is_update && isset($_POST['primaryImageIndex'])) {
    $primaryImageId = (int)$_POST['primaryImageIndex'];

    // 1. Set all images for THIS product to NOT be primary
    $resetStmt = $conn->prepare("UPDATE product_images SET is_primary = 0 WHERE product_id = ?");
    $resetStmt->bind_param("i", $productId);
    $resetStmt->execute();
    $resetStmt->close();

    // 2. Set the selected image to be primary
    $primaryStmt = $conn->prepare("UPDATE product_images SET is_primary = 1 WHERE id = ? AND product_id = ?");
    $primaryStmt->bind_param("ii", $primaryImageId, $productId);
    $primaryStmt->execute();
    $primaryStmt->close();
    
    // 3. Update the main 'products' table with the new primary image path
    $pathStmt = $conn->prepare("SELECT image_path FROM product_images WHERE id = ?");
    $pathStmt->bind_param("i", $primaryImageId);
    $pathStmt->execute();
    $newPrimaryPath = $pathStmt->get_result()->fetch_assoc()['image_path'] ?? null;
    $pathStmt->close();
    
    if ($newPrimaryPath) {
        $updateProdTableStmt = $conn->prepare("UPDATE products SET image_path = ? WHERE id = ?");
        $updateProdTableStmt->bind_param("si", $newPrimaryPath, $productId);
        $updateProdTableStmt->execute();
        $updateProdTableStmt->close();
    }
}
            // B) Process Parallax Images
            if (isset($_FILES['parallaxBgImage']) && $_FILES['parallaxBgImage']['error'] === UPLOAD_ERR_OK) {
                $base_filename_bg = "parallax_bg_{$productId}_" . uniqid();
                $parallaxBgPath = processAndSaveImage($_FILES['parallaxBgImage'], 'products/parallax/', $base_filename_bg, 800, 75);
                if($parallaxBgPath) {
                     $conn->query("UPDATE products SET parallax_bg_path = '{$parallaxBgPath}' WHERE id = {$productId}");
                }
            }
            if (isset($_FILES['parallaxFgImage']) && $_FILES['parallaxFgImage']['error'] === UPLOAD_ERR_OK) {
                 $base_filename_fg = "parallax_fg_{$productId}_" . uniqid();
                 $parallaxFgPath = processAndSaveImage($_FILES['parallaxFgImage'], 'products/parallax/', $base_filename_fg, 600, 85);
                 if($parallaxFgPath) {
                     $conn->query("UPDATE products SET parallax_fg_path = '{$parallaxFgPath}' WHERE id = {$productId}");
                }
            }
        
            $conn->commit();
            echo json_encode(['status' => 'success', 'message' => 'Product ' . ($is_update ? 'updated' : 'added') . ' successfully!']);
            break;

        case 'save_template':
            requireAdmin(); // SECURITY CHECK
            $conn->begin_transaction();
            if (empty($_POST['template_name']) || empty($_POST['config_json']) || !isset($_FILES['preview_image_file']) || $_FILES['preview_image_file']['error'] !== UPLOAD_ERR_OK) {
                throw new Exception('Missing required template data.');
            }
            $templateName = trim($_POST['template_name']);
            $configJson = $_POST['config_json'];
            $file = $_FILES['preview_image_file'];
            $base_filename = 'template_preview_' . uniqid();
            $processed_path = processAndSaveImage($file, 'uploads/template_previews/', $base_filename, 600, 75);
        
            if (!$processed_path) {
                throw new Exception('Failed to process and save preview image.');
            }
            $previewImageUrl = $processed_path;
            $sql = "INSERT INTO templates (name, preview_image_url, config_json) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $templateName, $previewImageUrl, $configJson);
            $stmt->execute();
            $conn->commit();
            echo json_encode(['status' => 'success', 'message' => 'Template saved successfully!']);
            break;

        case 'toggleTemplateStatus':
            requireAdmin(); // SECURITY CHECK
            $conn->begin_transaction();
            $templateId = (int)($_POST['id'] ?? 0);
            if (empty($templateId)) throw new Exception("Template ID is missing.");
            $stmt = $conn->prepare("SELECT is_published FROM templates WHERE id = ?");
            $stmt->bind_param("i", $templateId);
            $stmt->execute();
            $currentStatus = (int)$stmt->get_result()->fetch_assoc()['is_published'];
            $newStatus = $currentStatus === 1 ? 0 : 1;
            $updateStmt = $conn->prepare("UPDATE templates SET is_published = ? WHERE id = ?");
            $updateStmt->bind_param("ii", $newStatus, $templateId);
            $updateStmt->execute();
            $conn->commit();
            echo json_encode(['status' => 'success', 'message' => 'Template status updated.']);
            break;

        case 'deleteTemplate':
            requireAdmin(); // SECURITY CHECK
            $conn->begin_transaction();
            if (empty($_POST['id'])) throw new Exception('Template ID is missing.');
            $templateId = (int)$_POST['id'];
            $stmt = $conn->prepare("SELECT preview_image_url FROM templates WHERE id = ?");
            $stmt->bind_param("i", $templateId);
            $stmt->execute();
            $imageUrl = $stmt->get_result()->fetch_assoc()['preview_image_url'];
            if ($imageUrl && file_exists($imageUrl)) {
                unlink($imageUrl);
            }
            $deleteStmt = $conn->prepare("DELETE FROM templates WHERE id = ?");
            $deleteStmt->bind_param("i", $templateId);
            $deleteStmt->execute();
            $conn->commit();
            echo json_encode(['status' => 'success', 'message' => 'Template deleted successfully.']);
            break;
            
        case 'updateTemplateOrder':
            requireAdmin(); // SECURITY CHECK
            $conn->begin_transaction();

            // The frontend will send an array of template IDs with the key 'order'
            $orderedIds = $_POST['order'] ?? [];
            if (empty($orderedIds)) {
                // No need to throw an exception here, just report the issue.
                echo json_encode(['status' => 'error', 'message' => 'No order data received.']);
                $conn->rollback(); // Rollback the transaction
                break; // Exit this case
            }

            // Prepare the update statement ONCE for efficiency
            $sql = "UPDATE templates SET display_order = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                 throw new Exception("Failed to prepare statement: " . $conn->error);
            }

            // Loop through the received IDs and execute the update for each one
            foreach ($orderedIds as $index => $id) {
                $order = $index + 1; // display_order will be 1, 2, 3...
                $stmt->bind_param('ii', $order, $id);
                $stmt->execute();
            }

            $stmt->close();
            $conn->commit();

            echo json_encode(['status' => 'success', 'message' => 'Template order updated successfully.']);
            break;

        case 'deleteProduct':
            requireAdmin(); // SECURITY CHECK
            $conn->begin_transaction();
            if (empty($_POST['productId'])) throw new Exception('Product ID is missing for deletion.');
            $productId = (int)$_POST['productId'];
            $stmt_select_img = $conn->prepare("SELECT image_path FROM product_images WHERE product_id = ?");
            $stmt_select_img->bind_param("i", $productId);
            $stmt_select_img->execute();
            $result_img = $stmt_select_img->get_result();
            while ($row = $result_img->fetch_assoc()) {
                if (!empty($row['image_path']) && file_exists($row['image_path'])) {
                    unlink($row['image_path']);
                }
            }
            $stmt_select_img->close();
            $stmt_delete_img = $conn->prepare("DELETE FROM product_images WHERE product_id = ?");
            $stmt_delete_img->bind_param("i", $productId);
            $stmt_delete_img->execute();
            $stmt_delete_img->close();
            $stmt_delete_prod = $conn->prepare("DELETE FROM products WHERE id = ?");
            $stmt_delete_prod->bind_param("i", $productId);
            $stmt_delete_prod->execute();
            $stmt_delete_prod->close();
            $conn->commit();
            echo json_encode(['status' => 'success', 'message' => 'Product deleted successfully.']);
            break;
            
        case 'fetchAllTemplatesForAdmin':
            requireAdmin(); // SECURITY CHECK - Only admins can call this.
            $conn->begin_transaction();
            // This query gets ALL templates and their status for the admin panel.
            $sql = "SELECT id, name, preview_image_url, is_published FROM templates ORDER BY display_order ASC, created_at DESC";
            $result = $conn->query($sql);
            if (!$result) throw new Exception("Database query failed for admin templates.");
            $templates = $result->fetch_all(MYSQLI_ASSOC);
            $conn->commit();
            echo json_encode($templates);
            break;
            
            
        case 'fetchProductsForNewsletter':
            $sql = "SELECT id, name, price FROM products WHERE notification_sent = 'no' ORDER BY created_at DESC";
            $result = $conn->query($sql);
            $products = [];
            while ($row = $result->fetch_assoc()) {
                $products[] = $row;
            }
            echo json_encode($products);
            break;

        default:
            // If the action is not recognized, throw an error.
            throw new Exception("Invalid or unspecified action: '$action'");
            break;
    }

} catch (Exception $e) {
    // If an error occurs anywhere, rollback the transaction and show an error message.
    if (isset($conn) && $conn->ping() && $conn->transaction_active()) {
        $conn->rollback();
    }
    http_response_code(500); // Internal Server Error
    echo json_encode(['status' => 'error', 'message' => $e->getMessage(), 'action' => $action]);
} finally {
    // Always close the database connection.
    if (isset($conn) && $conn->ping()) {
       $conn->close();
    }
}