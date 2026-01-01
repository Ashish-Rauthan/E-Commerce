<?php
// bannerAPI.php

header('Content-Type: application/json');
require 'db.php'; 
require 'image_processor.php';

session_start();

// Security check: Almost all actions require admin login.
if (!isset($_SESSION['user_status']) || $_SESSION['user_status'] != 1) {
    http_response_code(401); // Unauthorized
    echo json_encode(['status' => 'error', 'message' => 'Authentication required.']);
    exit();
}

$action = $_REQUEST['action'] ?? null;

switch ($action) {
    // --- PRODUCT ACTIONS ---
    case 'fetchProducts':
        fetchProducts($conn);
        break;
    case 'fetchSingleProduct':
        fetchSingleProduct($conn);
        break;
    case 'deleteProduct':
        deleteProduct($conn);
        break;

    // --- TEMPLATE ACTIONS ---
    case 'fetchAllTemplates':
        fetchAllTemplates($conn);
        break;

    // --- BANNER ASSET ACTIONS ---
    case 'fetchBannerAssets':
        fetchBannerAssets($conn);
        break;
    case 'addBannerAsset':
        addBannerAsset($conn);
        break;
    case 'deleteBannerAsset':
        deleteBannerAsset($conn);
        break;

    // --- DASHBOARD ACTIONS (For future use if you consolidate) ---
    // case 'fetchDashboardStats':
    //     // ... function call ...
    //     break;

    default:
        http_response_code(400); // Bad Request
        echo json_encode(['status' => 'error', 'message' => 'Invalid action specified.']);
        break;
}

$conn->close();

// =========================================================
// === FUNCTION DEFINITIONS ================================
// =========================================================

function fetchProducts($conn) {
    try {
        $sql = "SELECT p.id, p.name, p.category, p.price, pi.image_path 
                FROM products p
                LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
                ORDER BY p.id DESC";
        $result = $conn->query($sql);
        $products = $result->fetch_all(MYSQLI_ASSOC);
        echo json_encode($products);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Failed to fetch products.']);
    }
}

function fetchSingleProduct($conn) {
    try {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) throw new Exception('Product ID not provided.', 400);
        
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $product = $stmt->get_result()->fetch_assoc();
        
        if ($product) {
            $stmt_images = $conn->prepare("SELECT id, image_path, is_primary FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, id ASC");
            $stmt_images->bind_param("i", $id);
            $stmt_images->execute();
            $product['images'] = $stmt_images->get_result()->fetch_all(MYSQLI_ASSOC);
            echo json_encode(['status' => 'success', 'product' => $product]);
        } else {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'Product not found.']);
        }
    } catch (Exception $e) {
        http_response_code($e->getCode() ?: 500);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}

function deleteProduct($conn) {
    $productId = filter_input(INPUT_POST, 'productId', FILTER_VALIDATE_INT);
    if (!$productId) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Invalid Product ID.']);
        return;
    }

    $conn->begin_transaction();
    try {
        // Step 1: Get all file paths
        $imagePaths = [];
        $stmt_img = $conn->prepare("SELECT image_path FROM product_images WHERE product_id = ?");
        $stmt_img->bind_param("i", $productId);
        $stmt_img->execute();
        $result = $stmt_img->get_result();
        while ($row = $result->fetch_assoc()) $imagePaths[] = $row['image_path'];

        $stmt_parallax = $conn->prepare("SELECT parallax_bg_path, parallax_fg_path FROM products WHERE id = ?");
        $stmt_parallax->bind_param("i", $productId);
        $stmt_parallax->execute();
        if ($row = $stmt_parallax->get_result()->fetch_assoc()) {
            if ($row['parallax_bg_path']) $imagePaths[] = $row['parallax_bg_path'];
            if ($row['parallax_fg_path']) $imagePaths[] = $row['parallax_fg_path'];
        }

        // Step 2: Delete DB records
        $conn->prepare("DELETE FROM product_images WHERE product_id = ?")->execute([$productId]);
        $stmt_product = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt_product->bind_param("i", $productId);
        $stmt_product->execute();

        if ($stmt_product->affected_rows > 0) {
            // Step 3: Delete files
            foreach ($imagePaths as $path) {
                if ($path && file_exists($path)) @unlink($path);
            }
            $conn->commit();
            echo json_encode(['status' => 'success', 'message' => 'Product deleted.']);
        } else {
            throw new Exception('Product not found.', 404);
        }
    } catch (Exception $e) {
        $conn->rollback();
        http_response_code($e->getCode() == 404 ? 404 : 500);
        echo json_encode(['status' => 'error', 'message' => 'Deletion failed: ' . $e->getMessage()]);
    }
}

function fetchAllTemplates($conn) {
    try {
        $result = $conn->query("SELECT id, name, is_published, created_at, preview_image_url FROM templates ORDER BY id DESC");
        $templates = $result->fetch_all(MYSQLI_ASSOC);
        echo json_encode($templates);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Failed to fetch templates.']);
    }
}

function fetchBannerAssets($conn) {
    try {
        $result = $conn->query("SELECT * FROM banner_assets ORDER BY id DESC");
        $assets = $result->fetch_all(MYSQLI_ASSOC);
        echo json_encode($assets);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Failed to fetch banner assets.']);
    }
}

// ===================================================================
// === START: NEWLY ADDED BANNER ASSET FUNCTIONS =====================
// ===================================================================

// --- REPLACE THE OLD FUNCTION WITH THIS NEW ONE ---

function addBannerAsset($conn) {
    try {
        // 1. Validate inputs (unchanged)
        if (empty($_POST['asset_key']) || !isset($_FILES['assetFile']) || $_FILES['assetFile']['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("Asset key and file are required.", 400);
        }

        $assetKey = trim($_POST['asset_key']);
        $altText = trim($_POST['alt_text'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $file = $_FILES['assetFile'];
        
        // 2. Determine file type and prepare directory (unchanged)
        $uploadDir = 'uploads/banner_assets/';
        $assetType = strpos($file['type'], 'video') === 0 ? 'video' : 'image';
        $finalPath = null;

        // 3. NEW: Process based on file type
        if ($assetType === 'image') {
            // It's an image, so we process it.
            $baseFilename = "banner_{$assetKey}_" . time();
            // Banners are wide, so we use a larger max_width. 80% quality is a good balance.
            $finalPath = processAndSaveImage($file, $uploadDir, $baseFilename, 1920, 80);
            if (!$finalPath) {
                throw new Exception("Failed to process the uploaded image.", 500);
            }
        } else {
            // It's a video, so we just move it.
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0775, true);
            $fileName = time() . '_' . basename($file['name']);
            $targetPath = $uploadDir . $fileName;
            if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
                throw new Exception("Failed to save the uploaded video file.", 500);
            }
            $finalPath = $targetPath;
        }

        // 4. Insert into database (uses the new $finalPath)
        $stmt = $conn->prepare("INSERT INTO banner_assets (asset_key, asset_type, file_path, alt_text, description) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $assetKey, $assetType, $finalPath, $altText, $description);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Asset uploaded successfully.']);
        } else {
            // If DB insert fails, delete the processed/uploaded file
            if (file_exists($finalPath)) {
                unlink($finalPath);
            }
            throw new Exception("Database error: could not save asset.", 500);
        }
    } catch (Exception $e) {
        http_response_code($e->getCode() ?: 500);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}

function deleteBannerAsset($conn) {
    try {
        // 1. Validate input
        $assetId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$assetId) throw new Exception('Invalid or missing asset ID.', 400);

        $conn->begin_transaction();

        // 2. Get file path before deleting record
        $stmt = $conn->prepare("SELECT file_path FROM banner_assets WHERE id = ?");
        $stmt->bind_param("i", $assetId);
        $stmt->execute();
        $result = $stmt->get_result();
        $asset = $result->fetch_assoc();
        if (!$asset) throw new Exception('Asset not found in database.', 404);
        
        $filePath = $asset['file_path'];

        // 3. Delete DB record
        $stmt = $conn->prepare("DELETE FROM banner_assets WHERE id = ?");
        $stmt->bind_param("i", $assetId);
        $stmt->execute();
        
        if ($stmt->affected_rows > 0) {
            // 4. Delete the file
            if (file_exists($filePath)) {
                @unlink($filePath); // Use @ to suppress warnings if file is already gone
            }
            $conn->commit();
            echo json_encode(['status' => 'success', 'message' => 'Asset deleted successfully.']);
        } else {
            // This case handles if the ID didn't exist in the first place
            throw new Exception('Asset not found.', 404);
        }
    } catch (Exception $e) {
        $conn->rollback();
        http_response_code($e->getCode() ?: 500);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}

// ===================================================================
// === END: NEWLY ADDED BANNER ASSET FUNCTIONS =======================
// ===================================================================

?>