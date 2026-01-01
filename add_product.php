<?php
require 'db.php';
session_start();
// if (!isset($_SESSION['loggedin']) || $_SESSION['is_admin'] != 1) {
//     header('Location: index.php');
//     exit;
// }

$is_edit = isset($_GET['id']);
$product = [];
$variants = [];

if ($is_edit) {
    $product_id = $_GET['id'];

    // Fetch product
    // Assuming you have a price column in your products table as per your description.php
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();

    // Fetch existing variants
    $stmt = $pdo->prepare("SELECT * FROM product_variants WHERE product_id = ?");
    $stmt->execute([$product_id]);
    $variants = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $existing_sizes = array_column($variants, 'size');
} else {
    $existing_sizes = [];
}
$all_sizes = ['S', 'M', 'L', 'XL', 'XXL'];
$remaining_sizes = array_diff($all_sizes, $existing_sizes);
?>

<form action="save_product.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="product_id" value="<?= $product['id'] ?? '' ?>">
    <h2><?= $is_edit ? 'Edit Product' : 'Add Product' ?></h2>

    <input type="text" name="name" placeholder="T-Shirt Name" required value="<?= $product['name'] ?? '' ?>"><br>
    
    <!-- NOTE: The price from your 'products' table is used on the description page. -->
    <!-- Make sure you have an input for the main product price if it's not managed by variants. -->
    <input type="number" name="price" placeholder="Current Price" step="0.01" required value="<?= $product['price'] ?? '' ?>"><br>

    <!-- NEW: Discount Field -->
    <input type="number" name="discount" placeholder="Discount Percentage" min="0" max="100" value="<?= $product['discount'] ?? '0' ?>"><br>
    
    <textarea name="description" placeholder="Description"><?= $product['description'] ?? '' ?></textarea><br>
    <input type="text" name="fabric" placeholder="Fabric" required value="<?= $product['fabric'] ?? '' ?>"><br>
    <input type="number" name="gsm" placeholder="GSM" required value="<?= $product['gsm'] ?? '' ?>"><br>
    <input type="text" name="fit" placeholder="Fit" required value="<?= $product['fit'] ?? '' ?>"><br>
    <input type="text" name="care" placeholder="Care Instructions" required value="<?= $product['care'] ?? '' ?>"><br>
    <input type="text" name="sleeve" placeholder="Sleeve Type" required value="<?= $product['sleeve'] ?? '' ?>"><br>
    <input type="text" name="neck" placeholder="Neck Type" required value="<?= $product['neck'] ?? '' ?>"><br>
    <input type="text" name="origin" placeholder="Origin" required value="<?= $product['origin'] ?? '' ?>"><br>

    <h3>Existing Variants</h3>
    <?php foreach ($variants as $variant): ?>
        <div style="margin-bottom:10px; border:1px solid #ccc; padding:10px;">
            <strong><?= $variant['size'] ?></strong><br>
            Price: <input type="number" name="variant_price[<?= $variant['size'] ?>]" value="<?= $variant['price'] ?>" step="0.01"><br>
            Quantity: <input type="number" name="quantity[<?= $variant['size'] ?>]" value="<?= $variant['quantity'] ?>"><br>
            SKU: <input type="text" name="sku[<?= $variant['size'] ?>]" value="<?= $variant['sku'] ?>"><br>
            Current Image: <img src="<?= $variant['variant_image_url'] ?>" width="80"><br>
            Replace Image: <input type="file" name="variant_image[<?= $variant['size'] ?>]"><br>
            <label><input type="checkbox" name="remove_size[]" value="<?= $variant['size'] ?>"> Remove this size</label>
        </div>
    <?php endforeach; ?>

    <?php if (count($remaining_sizes) > 0): ?>
        <h3>Add New Sizes</h3>
        <?php foreach ($remaining_sizes as $size): ?>
            <div style="margin-bottom:10px;">
                <strong><?= $size ?>:</strong><br>
                Price: <input type="number" name="new_variant_price[<?= $size ?>]" step="0.01"><br>
                Quantity: <input type="number" name="new_quantity[<?= $size ?>]"><br>
                SKU: <input type="text" name="new_sku[<?= $size ?>]"><br>
                Image: <input type="file" name="new_variant_image[<?= $size ?>]"><br>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <h3>Product Images</h3>
    <input type="file" name="product_images[]" multiple><br><br>

    <button type="submit"><?= $is_edit ? 'Update Product' : 'Add Product' ?></button>
</form>
```**Important:** You must also update your `save_product.php` file to handle saving the new `discount` and `price` fields to the database when the form is submitted.

---

### Step 3: Update the Product Description Page (`description.php`)

Finally, let's modify `description.php` to fetch the discount, calculate the original price, and display it dynamically.

**Updated `description.php`**
```php
<?php
// Start the session only if it's not already active.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db.php'; // Your database connection file.

// --- HANDLE ADD TO CART & BUY NOW ACTIONS ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id']) && isset($_POST['product_size'])) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: Signup.php"); 
        exit();
    }
    $product_id_to_add = (int)$_POST['product_id'];
    $product_size_to_add = trim($_POST['product_size']);
    $user_id = $_SESSION['user_id'];

    if ($product_id_to_add > 0 && !empty($product_size_to_add)) {
        $conn->begin_transaction();
        try {
            $stmt_get_cart = $conn->prepare("SELECT id FROM carts WHERE user_id = ?");
            $stmt_get_cart->bind_param("i", $user_id);
            $stmt_get_cart->execute();
            $cart_result = $stmt_get_cart->get_result();
            $cart = $cart_result->fetch_assoc();
            $stmt_get_cart->close();
            $cart_id = 0;
            if ($cart) {
                $cart_id = $cart['id'];
            } else {
                $stmt_create_cart = $conn->prepare("INSERT INTO carts (user_id) VALUES (?)");
                $stmt_create_cart->bind_param("i", $user_id);
                $stmt_create_cart->execute();
                $cart_id = $conn->insert_id;
                $stmt_create_cart->close();
            }
            $stmt_prod = $conn->prepare("SELECT name, price FROM products WHERE id = ?");
            $stmt_prod->bind_param("i", $product_id_to_add);
            $stmt_prod->execute();
            $product_data = $stmt_prod->get_result()->fetch_assoc();
            $stmt_prod->close();
            if (!$product_data) {
                 throw new Exception("Product data not found for ID: {$product_id_to_add}");
            }
            $stmt_check_item = $conn->prepare("SELECT id, quantity FROM cart_items WHERE cart_id = ? AND product_id = ? AND product_size = ?");
            $stmt_check_item->bind_param("iis", $cart_id, $product_id_to_add, $product_size_to_add);
            $stmt_check_item->execute();
            $item_result = $stmt_check_item->get_result();
            $existing_item = $item_result->fetch_assoc();
            $stmt_check_item->close();
            if ($existing_item) {
                $new_quantity = $existing_item['quantity'] + 1;
                $stmt_update = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
                $stmt_update->bind_param("ii", $new_quantity, $existing_item['id']);
                $stmt_update->execute();
                $stmt_update->close();
            } else {
                $stmt_insert = $conn->prepare("INSERT INTO cart_items (cart_id, product_id, product_name, product_price, product_size, quantity) VALUES (?, ?, ?, ?, ?, 1)");
                $stmt_insert->bind_param("iisds", $cart_id, $product_id_to_add, $product_data['name'], $product_data['price'], $product_size_to_add);
                $stmt_insert->execute();
                $stmt_insert->close();
            }
            $conn->commit();
            $_SESSION['flash_message'] = "Item added to cart!";
        } catch (Exception $e) {
            $conn->rollback();
            $_SESSION['flash_message'] = "Error adding item to cart: " . $e->getMessage();
        }
    } else {
         $_SESSION['flash_message'] = "Error: Please select a size.";
    }
    if (isset($_POST['action_redirect_to_cart']) && $_POST['action_redirect_to_cart'] === 'buy_now') {
        header("Location: cart.php");
    } else {
        header("Location: " . $_SERVER['REQUEST_URI']);
    }
    exit();
}

include 'header.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($product_id === 0) {
    echo "<div class='container'><h1>Product not found!</h1></div>";
    include 'footer.php';
    exit();
}

$stmt_product = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt_product->bind_param("i", $product_id);
$stmt_product->execute();
$product = $stmt_product->get_result()->fetch_assoc();
$stmt_product->close();
if (!$product) {
    echo "<div class='container'><h1>Product with ID $product_id does not exist.</h1></div>";
    include 'footer.php';
    exit();
}

// --- NEW: CALCULATE DYNAMIC DISCOUNT ---
$discount_percentage = $product['discount'] ?? 0;
$has_discount = $discount_percentage > 0;
$original_price = 0;
if ($has_discount) {
    // Formula: Original Price = Sale Price / (1 - (Discount Percentage / 100))
    if ($discount_percentage < 100) {
        $original_price = round($product['price'] / (1 - ($discount_percentage / 100)));
    }
}

$stmt_images = $conn->prepare("SELECT image_path, is_primary FROM product_images WHERE product_id = ? ORDER BY is_primary DESC");
$stmt_images->bind_param("i", $product_id);
$stmt_images->execute();
$images_result = $stmt_images->get_result();
$product_images = [];
while($row = $images_result->fetch_assoc()) {
    $product_images[] = $row;
}
$stmt_images->close();
$main_image_src = !empty($product_images) ? $product_images[0]['image_path'] : 'images/placeholder.png';

$stmt_reviews = $conn->prepare("
    SELECT r.id, r.rating, r.title, r.body, r.created_at, u.username
    FROM reviews r JOIN users u ON r.user_id = u.id
    WHERE r.product_id = ? ORDER BY r.created_at DESC");
$stmt_reviews->bind_param("i", $product_id);
$stmt_reviews->execute();
$reviews_result = $stmt_reviews->get_result();
$reviews = [];
while ($row = $reviews_result->fetch_assoc()) {
    $reviews[] = $row;
}
$stmt_reviews->close();

$total_reviews = count($reviews);
$avg_rating = 0;
$star_counts = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
if ($total_reviews > 0) {
    $total_rating_sum = 0;
    foreach ($reviews as $review) {
        $total_rating_sum += $review['rating'];
        if (isset($star_counts[$review['rating']])) {
            $star_counts[$review['rating']]++;
        }
    }
    $avg_rating = round($total_rating_sum / $total_reviews, 1);
}

$review_images = [];
$all_review_images_flat = [];
if ($total_reviews > 0) {
    $review_ids = array_column($reviews, 'id');
    if (!empty($review_ids)) {
        $placeholders = implode(',', array_fill(0, count($review_ids), '?'));
        $types = str_repeat('i', count($review_ids));
        $stmt_review_images = $conn->prepare("SELECT review_id, image_filename FROM review_images WHERE review_id IN ($placeholders)");
        $stmt_review_images->bind_param($types, ...$review_ids);
        $stmt_review_images->execute();
        $images_result = $stmt_review_images->get_result();
        while ($image_row = $images_result->fetch_assoc()) {
            $review_images[$image_row['review_id']][] = $image_row['image_filename'];
            $all_review_images_flat[] = $image_row['image_filename'];
        }
        $stmt_review_images->close();
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - Description</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        /* Your existing CSS styles remain unchanged */
        :root{--primary-color:#2a2a72;--secondary-color:#ff9f1c;--accent-color:#ff6b6b;--dark-color:#1a1a2e;--light-color:#f8f9fa;--text-color:#333;--new-color:#0f1d2a;--border-color:#dee2e6;--success-color:#28a745;--font-main:'Poppins',sans-serif;--font-heading:'Playfair Display',serif;--box-shadow:0 5px 15px rgba(0,0,0,0.07);--transition:all 0.3s ease;--header-height:80px}html{scroll-behavior:smooth}*{box-sizing:border-box;margin:0;padding:0}body{font-family:var(--font-main);color:var(--text-color);background-color:#fff;padding-top:var(--header-height)}
        .container{padding:20px 40px;max-width:1400px;margin:0 auto}img{max-width:100%;display:block}h1,h2,h3{font-family:var(--font-heading);color:var(--dark-color)}.product-page-main{display:flex;gap:40px;margin-top:20px;align-items:flex-start}.product-gallery{flex:0.7;display:flex;gap:15px;position:sticky;top:calc(var(--header-height) + 20px)}
        .thumbnail-list{display:flex;flex-direction:column;gap:10px;flex-shrink:0;flex-basis:80px;}
        .thumbnail-list img{width:120px;aspect-ratio:3 / 4;object-fit:cover;border:2px solid var(--border-color);border-radius:4px;cursor:pointer;transition:var(--transition)}.thumbnail-list img:hover,.thumbnail-list img.active{border-color:var(--primary-color)}.main-image{flex-grow:1;overflow:hidden;border-radius:5px;aspect-ratio:3 / 4;background-color:var(--light-color)}.main-image img{border-radius:5px;width:100%;height:97%;object-fit:cover;transition:transform .3s ease,opacity .3s ease;opacity:1}.main-image img.fade{opacity:0}.main-image:hover img{transform:scale(1.05)}.product-details{flex:1}.product-details h1{font-size:2.2rem;margin:5px 0 10px}.product-rating-summary{display:flex;align-items:center;gap:8px;margin-bottom:20px;font-size:.9rem;color:var(--new-color)}.product-rating-summary .stars{color:var(--secondary-color)}.product-price{margin-bottom:15px;font-size:1.2rem;display:flex;align-items:center;gap:10px;flex-wrap:wrap}.product-price .current-price{font-size:2rem;font-weight:700;color:var(--dark-color)}.product-price .original-price{text-decoration:line-through;color:var(--new-color)}.product-price .discount{color:var(--success-color);font-weight:700}.taxes-info{font-size:.8rem;color:var(--new-color);margin-bottom:20px}
        .size-selector { margin-bottom: 25px; }
        .size-selector-header{display:flex;justify-content:space-between;margin-bottom:10px;align-items:center}.size-selector-header strong{color:var(--dark-color)}.size-guide{color:var(--secondary-color);text-decoration:none;font-weight:700;cursor:pointer}.size-buttons{display:flex;gap:10px;flex-wrap:wrap}.size-btn{padding:10px 15px;border:1px solid var(--border-color);background-color:#fff;cursor:pointer;border-radius:5px;font-weight:700;min-width:50px;text-align:center;transition:var(--transition)}.size-btn:hover{border-color:var(--primary-color)}.size-btn.active{border-color:var(--primary-color);background-color:var(--primary-color);color:#fff}.size-btn.disabled{background-color:var(--light-color);color:var(--new-color);cursor:not-allowed;text-decoration:line-through}
        .action-buttons{display:flex;gap:15px;margin-bottom:25px}.btn{flex:1;padding:15px;font-size:1rem;font-weight:700;border-radius:5px;cursor:pointer;text-align:center;transition:var(--transition);display:flex;align-items:center;justify-content:center;gap:8px}.btn-buy-now{background-color:var(--dark-color);color:#fff;border:1px solid var(--dark-color); text-decoration: none;}.btn-buy-now:hover{background-color:var(--primary-color);border-color:var(--primary-color)}.btn-add-to-cart{background-color:#fff;color:var(--dark-color);border:2px solid var(--dark-color)}.btn-add-to-cart:hover{background-color:var(--dark-color);color:#fff}.product-info-accordion details{border-bottom:1px solid var(--border-color);padding:15px 0}.product-info-accordion summary{font-weight:700;cursor:pointer;list-style:none;position:relative;padding-right:20px;color:var(--dark-color)}.product-info-accordion summary::-webkit-details-marker{display:none}.product-info-accordion summary::after{content:'+';position:absolute;right:0;font-size:1.2rem;transition:transform .2s}.product-info-accordion details[open] summary::after{transform:rotate(45deg)}.product-info-accordion .details-content{padding-top:15px;line-height:1.6;color:var(--new-color)}.specs-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:10px 20px}.specs-grid li{list-style:none}.specs-grid strong{color:var(--dark-color)}
        .customer-reviews-section{border-top:1px solid var(--border-color);margin-top:60px;padding-top:40px}.customer-reviews-section>h2{font-size:1.8rem;margin-bottom:20px;text-align:left}.customer-reviews-container{display:flex;flex-direction:row;gap:60px;align-items:flex-start}.reviews-summary-block{flex:1;position:sticky;top:calc(var(--header-height) + 20px)}.review-list-block{flex:1.5}.ratings-breakdown .total-rating{margin-bottom:20px;text-align:center;border:1px solid var(--border-color);padding:20px;border-radius:8px}.ratings-breakdown .total-rating h3{font-size:3.5rem;line-height:1}.ratings-breakdown .total-rating p{font-weight:500;margin-top:5px;color:var(--new-color)}.rating-row{display:flex;align-items:center;gap:10px;margin-bottom:8px;font-size:.9rem}.progress-bar{flex-grow:1;height:8px;background-color:var(--light-color);border-radius:4px;overflow:hidden}.progress-bar div{height:100%;background-color:var(--secondary-color);transition:width .5s ease}.write-review-prompt{margin-top:30px;text-align:center;padding:20px;background-color:var(--light-color);border-radius:8px}.write-review-prompt h3{font-family:var(--font-main);font-size:1.1rem;font-weight:600}.write-review-prompt p{font-size:.9rem;margin-bottom:15px}.write-review-btn{background:#fff;border:2px solid var(--primary-color);color:var(--primary-color);padding:10px 20px;font-weight:700;border-radius:5px;cursor:pointer;transition:var(--transition)}.write-review-btn:hover{background:var(--primary-color);color:#fff}.review-images-gallery{margin-top:30px}.review-images-gallery h3{font-family:var(--font-main);font-weight:600;font-size:1.1rem;margin-bottom:15px}.review-images-carousel{display:flex;gap:10px;overflow-x:auto;padding-bottom:10px}.review-images-carousel::-webkit-scrollbar{height:6px}.review-images-carousel::-webkit-scrollbar-thumb{background:var(--border-color);border-radius:3px}.review-images-carousel img{width:110px;height:130px;object-fit:cover;border-radius:8px;flex-shrink:0;border:1px solid var(--border-color);cursor:pointer}
        .review-card{border:1px solid var(--border-color);padding:20px;border-radius:8px;margin-bottom:20px;background-color:#fff;box-shadow:var(--box-shadow);transition:var(--transition)}.review-card:hover{transform:translateY(-3px)}.review-card .review-header{display:flex;align-items:center;gap:10px;margin-bottom:5px}.review-card .author{font-weight:700;color:var(--dark-color)}.review-card .stars{color:var(--secondary-color)}.review-card .review-meta{font-size:.8rem;color:#888;margin-bottom:10px}.review-card .review-title{font-weight:700;margin-bottom:10px;color:var(--dark-color)}.review-card .review-body{color:var(--new-color);line-height:1.6}.review-card .review-images-carousel{margin-top: 15px;}.review-card .review-images-carousel img {width: 80px; height: 100px;}
        #load-more-reviews-btn{width:auto;margin:20px auto 0;display:block;background-color:#fff;color:var(--primary-color);border:2px solid var(--primary-color);padding:10px 30px}.hidden-review{display:none}
        .modal-overlay{position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.6);z-index:1000;display:none;align-items:center;justify-content:center;opacity:0;transition:opacity .3s ease}.modal-overlay.visible{display:flex;opacity:1}.modal-content{background:#fff;padding:30px;border-radius:8px;width:90%;max-width:600px;position:relative;transform:scale(.9);transition:transform .3s ease}.modal-overlay.visible .modal-content{transform:scale(1)}.modal-close{position:absolute;top:15px;right:15px;font-size:1.5rem;color:#888;cursor:pointer;border:none;background:0 0}.modal-content h3{margin-bottom:20px}.size-chart-table{width:100%;border-collapse:collapse;text-align:center}.size-chart-table th,.size-chart-table td{border:1px solid var(--border-color);padding:12px 8px}.size-chart-table th{background-color:var(--light-color);font-weight:600}.size-chart-table td{font-size:0.9rem}
        .cart-success-popup{position:fixed;top:100px;right:20px;background-color:var(--success-color);color:white;padding:15px 25px;border-radius:8px;box-shadow:0 4px 15px rgba(0,0,0,0.2);display:flex;align-items:center;gap:15px;z-index:2000;transform:translateX(120%);transition:transform 0.5s ease-in-out}.cart-success-popup.visible{transform:translateX(0)}.cart-success-popup i{font-size:1.5rem}.cart-success-popup span{font-weight:600;font-size:1rem}
        .modal-star-rating { margin: 15px 0; text-align: center; }
        .modal-star-rating .fa-star { cursor: pointer; font-size: 1.8rem; margin: 0 3px; transition: transform 0.2s; }
        .modal-star-rating .fa-star:hover { transform: scale(1.2); }
        .image-preview-container { display: flex; flex-wrap: wrap; gap: 10px; margin: 15px 0; }
        .image-preview-container img { width: 100px; height: 100px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border-color); }
        .btn-upload-label { display: inline-block; padding: 10px 15px; border: 2px dashed var(--border-color); background-color: var(--light-color); color: var(--dark-color); border-radius: 5px; cursor: pointer; text-align: center; width: 100%; transition: var(--transition); font-weight: 500; }
        .btn-upload-label:hover { background-color: #e9ecef; }
        @media (max-width: 992px) {
            .customer-reviews-container { flex-direction: column; gap: 30px; }
            .reviews-summary-block { position: static; width: 100%; }
        }
        @media (max-width: 767px) {
            body { padding-top: 60px; } 
            .container { padding: 15px; }
            .product-page-main { flex-direction: column; gap: 30px; }
            .product-gallery { position: static; flex-direction: column-reverse; width: 100%; }
            .thumbnail-list { flex-direction: row; justify-content: center; flex-wrap: wrap; }
            .thumbnail-list img { width: 80px; }
            .product-details h1 { font-size: 1.8rem; }
            .action-buttons { flex-direction: column; }
            .specs-grid { grid-template-columns: 1fr; }
            .product-page-container { flex-direction: column; align-items: center; }
            .product-details { width: 100%; max-width: 500px; padding: 20px 15px; margin-top: 25px; text-align: left; }
            .product-price .current-price { font-size: 22px; }
            .action-buttons { flex-direction: column; gap: 10px; }
            .btn-add-to-cart, .btn-buy-now { width: 100%; text-align: center; }
        }
    </style>
</head>
<body>
    <?php
    if (isset($_SESSION['flash_message'])) {
        echo '<div class="cart-success-popup" id="cart-popup"><i class="fa-solid fa-check-circle"></i><span>' . htmlspecialchars($_SESSION['flash_message']) . '</span></div>';
        unset($_SESSION['flash_message']);
    }
    ?>
    
    <main class="container">
        <input type="hidden" id="product-id-for-review" value="<?php echo $product_id; ?>">
        <section class="product-page-main">
            <div class="product-gallery">
                <div class="thumbnail-list">
                    <?php if (!empty($product_images)): ?>
                        <?php foreach ($product_images as $index => $image): ?>
                            <img src="<?php echo htmlspecialchars($image['image_path']); ?>"
                                 alt="<?php echo htmlspecialchars($product['name']); ?> view <?php echo $index + 1; ?>"
                                 class="<?php echo $image['is_primary'] ? 'active' : ''; ?>"
                                 onclick="changeImage(this)">
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <div class="main-image">
                    <img id="main-product-image"
                         src="<?php echo htmlspecialchars($main_image_src); ?>"
                         alt="Main view of <?php echo htmlspecialchars($product['name']); ?>">
                </div>
            </div>

            <div class="product-details">
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                
                <div class="product-rating-summary">
                    <!-- Rating summary remains the same -->
                </div>

                <!-- MODIFIED: DYNAMIC PRICE AND DISCOUNT DISPLAY -->
                <div class="product-price">
                    <span class="current-price">₹<?php echo htmlspecialchars($product['price']); ?></span>
                    <?php if ($has_discount): ?>
                        <span class="original-price">₹<?php echo htmlspecialchars($original_price); ?></span>
                        <span class="discount">(<?php echo htmlspecialchars($discount_percentage); ?>% OFF)</span>
                    <?php endif; ?>
                </div>
                <p class="taxes-info">Inclusive of all taxes</p>

                <div class="size-selector">
                    <!-- Size selector remains the same -->
                </div>

                <div class="action-buttons">
                    <!-- Action buttons remain the same -->
                </div>
                
                <div class="product-info-accordion">
                   <!-- Product info remains the same -->
                </div>
            </div>
        </section>

        <!-- The rest of your HTML for reviews and modals remains unchanged -->
        
    </main>
    
    <!-- All modals and the script tag remain unchanged -->
    <script>
    // Your existing Javascript remains the same
    </script>
    <?php include 'footer.php'; ?>
</body>
</html>