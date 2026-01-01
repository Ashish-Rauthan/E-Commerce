<?php
// Start the session only if it's not already active.
// This must be done before any HTML is outputted.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db.php'; // Your database connection file.

// --- HANDLE ADD TO CART & BUY NOW ACTIONS ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id']) && isset($_POST['product_size'])) {
    
    // 1. Authenticate User
    if (!isset($_SESSION['user_id'])) {
        header("Location: Signup.php"); 
        exit();
    }

    // 2. Sanitize Data
    $product_id_to_add = (int)$_POST['product_id'];
    $product_size_to_add = trim($_POST['product_size']);
    $user_id = $_SESSION['user_id'];

    // 3. Validate input
    if ($product_id_to_add > 0 && !empty($product_size_to_add)) {
        
        $conn->begin_transaction();

        try {
            // Find or create the user's cart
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

            // --- START: MODIFICATION FOR CART PRICE ---
            // Get the product's name, original price, AND discount to calculate the correct final price for the cart.
            $stmt_prod = $conn->prepare("SELECT name, price, discount FROM products WHERE id = ?");
            $stmt_prod->bind_param("i", $product_id_to_add);
            $stmt_prod->execute();
            $product_data = $stmt_prod->get_result()->fetch_assoc();
            $stmt_prod->close();

            if (!$product_data) {
                 throw new Exception("Product data not found for ID: {$product_id_to_add}");
            }

            // Calculate the final price to be added to the cart
            $price_for_cart = (float)$product_data['price'];
            $discount_for_cart = (int)$product_data['discount'];
            if ($discount_for_cart > 0) {
                $discount_amount = $price_for_cart * ($discount_for_cart / 100);
                $price_for_cart = round($price_for_cart - $discount_amount);
            }
            // --- END: MODIFICATION FOR CART PRICE ---

            // Check if item already exists in cart_items
            $stmt_check_item = $conn->prepare("SELECT id, quantity FROM cart_items WHERE cart_id = ? AND product_id = ? AND product_size = ?");
            $stmt_check_item->bind_param("iis", $cart_id, $product_id_to_add, $product_size_to_add);
            $stmt_check_item->execute();
            $item_result = $stmt_check_item->get_result();
            $existing_item = $item_result->fetch_assoc();
            $stmt_check_item->close();

            if ($existing_item) {
                // Item with this ID and size already exists, update quantity
                $new_quantity = $existing_item['quantity'] + 1;
                $stmt_update = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
                $stmt_update->bind_param("ii", $new_quantity, $existing_item['id']);
                $stmt_update->execute();
                $stmt_update->close();
            } else {
                // Insert new item with the correctly calculated final price
                $stmt_insert = $conn->prepare("INSERT INTO cart_items (cart_id, product_id, product_name, product_price, product_size, quantity) VALUES (?, ?, ?, ?, ?, 1)");
                $stmt_insert->bind_param("iisds", $cart_id, $product_id_to_add, $product_data['name'], $price_for_cart, $product_size_to_add);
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

// --- 1. FETCH THE MAIN PRODUCT DETAILS ---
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

// --- START: CORRECTED DYNAMIC PRICE AND DISCOUNT CALCULATION ---

// The price from the database is the ORIGINAL price.
$original_price = (float) $product['price'];
$discount_percentage = (int) $product['discount'];
$has_discount = $discount_percentage > 0;

// The current_price starts as the original price.
$current_price = $original_price;

// If a discount exists, calculate the new current_price.
if ($has_discount) {
    // Formula: Current Price = Original Price - (Original Price * (Discount % / 100))
    $discount_amount = $original_price * ($discount_percentage / 100);
    $current_price = round($original_price - $discount_amount);
}
// --- END: CORRECTED DYNAMIC PRICE AND DISCOUNT CALCULATION ---


// --- 2. FETCH ALL IMAGES FOR THIS PRODUCT ---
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


// --- 3. FETCH REVIEWS AND CALCULATE RATINGS ---
$stmt_reviews = $conn->prepare("
    SELECT r.id, r.rating, r.title, r.body, r.created_at, u.username
    FROM reviews r
    JOIN users u ON r.user_id = u.id
    WHERE r.product_id = ?
    ORDER BY r.created_at DESC
");
$stmt_reviews->bind_param("i", $product_id);
$stmt_reviews->execute();
$reviews_result = $stmt_reviews->get_result();
$reviews = [];
while ($row = $reviews_result->fetch_assoc()) {
    $reviews[] = $row;
}
$stmt_reviews->close();

// Calculate stats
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

// Fetch images for all reviews of this product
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
        /* All your existing CSS styles remain unchanged */
        :root{--primary-color:#2a2a72;--secondary-color:#ff9f1c;--accent-color:#ff6b6b;--dark-color:#1a1a2e;--light-color:#f8f9fa;--text-color:#333;--new-color:#0f1d2a;--border-color:#dee2e6;--success-color:#28a745;--font-main:'Poppins',sans-serif;--font-heading:'Playfair Display',serif;--box-shadow:0 5px 15px rgba(0,0,0,0.07);--transition:all 0.3s ease;--header-height:80px}html{scroll-behavior:smooth}*{box-sizing:border-box;margin:0;padding:0}body{font-family:var(--font-main);color:var(--text-color);background:linear-gradient(270deg,#E87732,#EDDE71);padding-top:var(--header-height)}

        .container{padding:20px 40px;max-width:1400px;margin:0 auto}img{max-width:100%;display:block}h1,h2,h3{font-family:var(--font-heading);color:var(--dark-color)}.product-page-main{display:flex;gap:40px;margin-top:20px;align-items:flex-start}.product-gallery{flex:0.7;display:flex;gap:15px;position:sticky;top:calc(var(--header-height) + 20px)}
        .thumbnail-list{display:flex;flex-direction:column;gap:10px;flex-shrink:0;flex-basis:80px;}
        .thumbnail-list img{width:120px;aspect-ratio:3 / 4;object-fit:cover;border:2px solid var(--border-color);border-radius:4px;cursor:pointer;transition:var(--transition)}.thumbnail-list img:hover,.thumbnail-list img.active{border-color:var(--primary-color)}.main-image{flex-grow:1;overflow:hidden;border-radius:5px;aspect-ratio:3 / 4;background-color:var(--light-color)}.main-image img{border-radius:5px;width:100%;height:97%;object-fit:cover;transition:transform .3s ease,opacity .3s ease;opacity:1}.main-image img.fade{opacity:0}.main-image:hover img{transform:scale(1.05)}.product-details{flex:1}.product-details h1{font-size:2.2rem;margin:5px 0 10px}.product-rating-summary{display:flex;align-items:center;gap:8px;margin-bottom:20px;font-size:.9rem;color:var(--new-color)}.product-rating-summary .stars{color:var(--secondary-color)}.product-price{margin-bottom:15px;font-size:1.2rem;display:flex;align-items:center;gap:10px;flex-wrap:wrap}.product-price .current-price{font-size:2rem;font-weight:700;color:var(--dark-color)}.product-price .original-price{text-decoration:line-through;color:var(--new-color)}.product-price .discount{color:var(--success-color);font-weight:700}.taxes-info{font-size:.8rem;color:var(--new-color);margin-bottom:20px}
        .size-selector { margin-bottom: 25px; }
        .size-selector-header{display:flex;justify-content:space-between;margin-bottom:10px;align-items:center}.size-selector-header strong{color:var(--dark-color)}.size-guide{color:var(--secondary-color);text-decoration:none;font-weight:700;cursor:pointer}.size-buttons{display:flex;gap:10px;flex-wrap:wrap}.size-btn{padding:10px 15px;border:1px solid var(--border-color);background-color:#fff;cursor:pointer;border-radius:5px;font-weight:700;min-width:50px;text-align:center;transition:var(--transition)}.size-btn:hover{border-color:var(--primary-color)}.size-btn.active{border-color:#B468AA;background-color:#B468AA;color:#fff}.size-btn.disabled{background-color:var(--light-color);color:var(--new-color);cursor:not-allowed;text-decoration:line-through}
        .action-buttons{display:flex;gap:15px;margin-bottom:25px}.btn{flex:1;padding:15px;font-size:1rem;font-weight:700;border-radius:5px;cursor:pointer;text-align:center;transition:var(--transition);display:flex;align-items:center;justify-content:center;gap:8px}.btn-buy-now{background-color:var(--dark-color);color:#fff;border:1px solid var(--dark-color); text-decoration: none;}.btn-buy-now:hover{background-color:#B468AA;border-color:#B468AA}.btn-add-to-cart{background-color:#fff;color:var(--dark-color);border:2px solid var(--dark-color)}.btn-add-to-cart:hover{background-color:#B468AA;color:#fff;border-color:#B468AA}.product-info-accordion details{border-bottom:1px solid var(--border-color);padding:15px 0}.product-info-accordion summary{font-weight:700;cursor:pointer;list-style:none;position:relative;padding-right:20px;color:var(--dark-color)}.product-info-accordion summary::-webkit-details-marker{display:none}.product-info-accordion summary::after{content:'+';position:absolute;right:0;font-size:1.2rem;transition:transform .2s}.product-info-accordion details[open] summary::after{transform:rotate(45deg)}.product-info-accordion .details-content{padding-top:15px;line-height:1.6;color:var(--new-color)}.specs-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:10px 20px}.specs-grid li{list-style:none}.specs-grid strong{color:var(--dark-color)}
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
    
    <?php 
        include 'WhatsApp.php';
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
                    <?php if ($total_reviews > 0): ?>
                        <a href="#customer-reviews-section" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 8px;">
                            <span class="stars">
                                <?php
                                $rounded_rating = round($avg_rating);
                                for ($i = 1; $i <= 5; $i++) {
                                    echo '<i class="fa-' . ($i <= $rounded_rating ? 'solid' : 'regular') . ' fa-star"></i>';
                                }
                                ?>
                            </span>
                            <strong><?php echo number_format($avg_rating, 1); ?></strong>
                            <span>(<?php echo htmlspecialchars($total_reviews); ?> Ratings)</span>
                        </a>
                    <?php else: ?>
                        <span>No reviews yet. Be the first!</span>
                    <?php endif; ?>
                </div>

                <!-- START: CORRECTED DYNAMIC PRICE DISPLAY -->
                <div class="product-price">
                    <span class="current-price">₹<?php echo htmlspecialchars(number_format($current_price)); ?></span>
                    
                    <?php if ($has_discount): ?>
                        <span class="original-price">₹<?php echo htmlspecialchars(number_format($original_price)); ?></span>
                        <span class="discount">(<?php echo htmlspecialchars($discount_percentage); ?>% OFF)</span>
                    <?php endif; ?>
                </div>
                <!-- END: CORRECTED DYNAMIC PRICE DISPLAY -->
                <p class="taxes-info">Inclusive of all taxes</p>

                <div class="size-selector">
                    <div class="size-selector-header">
                        <strong>SELECT SIZE</strong>
                        <a id="size-guide-link" class="size-guide">SIZE GUIDE <i class="fa-solid fa-ruler-horizontal"></i></a>
                    </div>
                    <div class="size-buttons">
                        <button class="size-btn">S</button>
                        <button class="size-btn active">M</button>
                        <button class="size-btn">L</button>
                        <button class="size-btn">XL</button>
                        <button class="size-btn disabled">XXL</button>
                    </div>
                </div>

                <div class="action-buttons">
                    <form id="add-to-cart-form" action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>" method="post" style="flex: 1; display: contents;">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <input type="hidden" name="product_size" id="selected-size" value="M"> 
                        <button type="submit" name="add_to_cart" class="btn btn-add-to-cart">
                            <i class="fa-solid fa-cart-shopping"></i> ADD TO CART
                        </button>
                    </form>
                    <a href="#" id="buy-now-btn" class="btn btn-buy-now"><i class="fa-solid fa-bolt"></i> BUY NOW</a>
                </div>
                
                <div class="product-info-accordion">
                    <details open>
                        <summary>PRODUCT DESCRIPTION</summary>
                        <div class="details-content">
                            <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                        </div>
                    </details>
                    <details>
                        <summary>PRODUCT SPECIFICATIONS</summary>
                         <div class="details-content">
                            <ul class="specs-grid">
                                <?php if (!empty($product['fabric'])): ?><li><strong>Material:</strong> <?php echo htmlspecialchars($product['fabric']); ?></li><?php endif; ?>
                                <?php if (!empty($product['gsm'])): ?><li><strong>GSM:</strong> <?php echo htmlspecialchars($product['gsm']); ?></li><?php endif; ?>
                                <?php if (!empty($product['fit'])): ?><li><strong>Fit:</strong> <?php echo htmlspecialchars($product['fit']); ?></li><?php endif; ?>
                                <?php if (!empty($product['sleeve'])): ?><li><strong>Sleeve:</strong> <?php echo htmlspecialchars($product['sleeve']); ?></li><?php endif; ?>
                                <?php if (!empty($product['neck'])): ?><li><strong>Neck:</strong> <?php echo htmlspecialchars($product['neck']); ?></li><?php endif; ?>
                                <?php if (!empty($product['origin'])): ?><li><strong>Origin:</strong> <?php echo htmlspecialchars($product['origin']); ?></li><?php endif; ?>
                            </ul>
                        </div>
                    </details>
                </div>
            </div>
        </section>

        <!-- The rest of your HTML for reviews and modals remains unchanged -->
        <section class="customer-reviews-section" id="customer-reviews-section">
            <h2>Ratings & Reviews</h2>
            <div class="customer-reviews-container">
                <div class="reviews-summary-block">
                    <div class="ratings-breakdown">
                        <div class="total-rating">
                            <h3><?php echo number_format($avg_rating, 1); ?> <i class="fa-solid fa-star" style="font-size: 2.5rem; color:var(--secondary-color);"></i></h3>
                            <p><?php echo htmlspecialchars($total_reviews); ?> Ratings</p>
                        </div>
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                        <div class="rating-row">
                            <span><?php echo $i; ?> ★</span>
                            <div class="progress-bar">
                                <div style="width: <?php echo $total_reviews > 0 ? ($star_counts[$i] / $total_reviews) * 100 : 0; ?>%;"></div>
                            </div>
                            <span><?php echo htmlspecialchars($star_counts[$i]); ?></span>
                        </div>
                        <?php endfor; ?>
                    </div>
                    
                    <?php if (!empty($all_review_images_flat)): ?>
                    <div class="review-images-gallery">
                        <h3>Reviews with images</h3>
                        <div class="review-images-carousel">
                            <?php foreach($all_review_images_flat as $img_file): ?>
                            <img src="<?php echo htmlspecialchars($img_file); ?>" alt="Customer review image">
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                     <div class="write-review-prompt">
                        <h3>Share your thoughts</h3>
                        <p>Help other customers make their decision.</p>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <button class="write-review-btn" id="write-review-btn">Write a Review</button>
                        <?php else: ?>
                            <p>You must <a href="Signup.php" style="font-weight: bold; color: var(--primary-color);">log in</a> to write a review.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="review-list-block">
                    <?php if (empty($reviews)): ?>
                        <div class="review-card" style="text-align: center;">Be the first to review this product!</div>
                    <?php else: ?>
                        <?php 
                        $review_limit = 3; 
                        $review_counter = 0;
                        foreach ($reviews as $review): 
                            $review_counter++;
                            $extra_class = ($review_counter > $review_limit) ? 'hidden-review' : '';
                        ?>
                            <div class="review-card <?php echo $extra_class; ?>" id="review-<?php echo $review['id']; ?>">
                                <div class="review-header">
                                    <span class="author"><?php echo htmlspecialchars($review['username']); ?></span>
                                    <span class="stars">
                                        <?php for($s = 1; $s <= 5; $s++): ?>
                                            <i class="fa-<?php echo $s <= $review['rating'] ? 'solid' : 'regular'; ?> fa-star"></i>
                                        <?php endfor; ?>
                                    </span>
                                </div>
                                <div class="review-meta">Reviewed on: <?php echo date('F j, Y', strtotime($review['created_at'])); ?></div>
                                <p class="review-title"><?php echo htmlspecialchars($review['title']); ?></p>
                                <p class="review-body"><?php echo nl2br(htmlspecialchars($review['body'])); ?></p>
                                <?php if (!empty($review_images[$review['id']])): ?>
                                    <div class="review-images-carousel">
                                        <?php foreach ($review_images[$review['id']] as $image_filename): ?>
                                            <a href="<?php echo htmlspecialchars($image_filename); ?>" target="_blank">
                                                <img src="<?php echo htmlspecialchars($image_filename); ?>" alt="User review image for <?php echo htmlspecialchars($review['title']); ?>">
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                        <?php if ($total_reviews > $review_limit): ?>
                            <button id="load-more-reviews-btn" class="btn">Show All Reviews</button>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>

    <!-- All modals and Javascript remain unchanged -->
    <div class="modal-overlay" id="size-chart-modal">
        <div class="modal-content">
            <button class="modal-close" id="size-chart-close-btn">×</button>
            <h3>Size Chart (Inches)</h3>
            <table class="size-chart-table">
                <thead><tr><th>Size</th><th>Chest</th><th>Length</th><th>Shoulder</th></tr></thead>
                <tbody>
                    <tr><td>S</td><td>38</td><td>26</td><td>17</td></tr>
                    <tr><td>M</td><td>40</td><td>27</td><td>18</td></tr>
                    <tr><td>L</td><td>42</td><td>28</td><td>19</td></tr>
                    <tr><td>XL</td><td>44</td><td>29</td><td>20</td></tr>
                    <tr><td>XXL</td><td>46</td><td>30</td><td>21</td></tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="modal-overlay" id="review-modal">
        <div class="modal-content">
            <button class="modal-close" id="modal-close-btn">×</button>
            <h3>Write a Review</h3>
            <input type="text" id="modal-review-title" placeholder="Give your review a title..." style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 5px; margin-bottom: 15px;">
            <div class="modal-star-rating" id="modal-stars">
                <span class="stars">
                    <i class="fa-regular fa-star" data-value="1"></i><i class="fa-regular fa-star" data-value="2"></i><i class="fa-regular fa-star" data-value="3"></i><i class="fa-regular fa-star" data-value="4"></i><i class="fa-regular fa-star" data-value="5"></i>
                </span>
            </div>
            <textarea id="modal-review-body" placeholder="Share your experience..." style="width:100%; height:100px; padding:10px; border:1px solid var(--border-color); border-radius:5px; margin-bottom:20px;"></textarea>
            <div class="modal-image-upload">
                <div class="image-preview-container" id="image-preview-container"></div>
                <label for="review-image-upload" class="btn-upload-label"><i class="fa-solid fa-camera"></i> Add Photos</label>
                <input type="file" id="review-image-upload" accept="image/*" style="display: none;" multiple>
            </div>
            <button class="btn btn-buy-now" id="submit-review-btn">SUBMIT REVIEW</button>
        </div>
    </div>
    <script>
    // All your existing Javascript remains unchanged.
    document.addEventListener('DOMContentLoaded', function() {
        const mainImage = document.getElementById('main-product-image');
        const thumbnails = document.querySelectorAll('.thumbnail-list img');
        window.changeImage = function(thumb) { if (thumb.classList.contains('active')) return; thumbnails.forEach(t => t.classList.remove('active')); thumb.classList.add('active'); mainImage.classList.add('fade'); setTimeout(() => { mainImage.src = thumb.src; mainImage.classList.remove('fade') }, 200); };
        const sizeButtons = document.querySelectorAll('.size-btn');
        const selectedSizeInput = document.getElementById('selected-size');
        const addToCartForm = document.getElementById('add-to-cart-form');
        sizeButtons.forEach(button => { button.addEventListener('click', function() { if (this.classList.contains('disabled')) return; sizeButtons.forEach(btn => btn.classList.remove('active')); this.classList.add('active'); selectedSizeInput.value = this.textContent.trim(); }); });
        if (addToCartForm) { addToCartForm.addEventListener('submit', function(event) { if (!selectedSizeInput.value) { event.preventDefault(); alert('Please select a size before adding to cart.'); } }); }
        const sizeGuideLink = document.getElementById('size-guide-link');
        const sizeChartModal = document.getElementById('size-chart-modal');
        const sizeChartCloseBtn = document.getElementById('size-chart-close-btn');
        if (sizeGuideLink) { sizeGuideLink.addEventListener('click', (e) => { e.preventDefault(); sizeChartModal.classList.add('visible'); }); }
        function closeSizeChartModal() { if (sizeChartModal) sizeChartModal.classList.remove('visible'); }
        if (sizeChartCloseBtn) sizeChartCloseBtn.addEventListener('click', closeSizeChartModal);
        if (sizeChartModal) sizeChartModal.addEventListener('click', (e) => { if (e.target === sizeChartModal) closeSizeChartModal(); });
        const reviewModal = document.getElementById('review-modal');
        const writeReviewBtn = document.getElementById('write-review-btn');
        const closeModalBtn = document.getElementById('modal-close-btn');
        const submitReviewBtn = document.getElementById('submit-review-btn');
        const imageUploadInput = document.getElementById('review-image-upload');
        const imagePreviewContainer = document.getElementById('image-preview-container');
        const modalStars = document.getElementById('modal-stars');
        const starIcons = modalStars.querySelectorAll('.fa-star');
        let currentRating = 0;
        let uploadedImages = [];
        if (starIcons) { starIcons.forEach(star => { star.addEventListener('click', function() { const value = parseInt(this.getAttribute('data-value')); currentRating = value; starIcons.forEach(s => { const starValue = parseInt(s.getAttribute('data-value')); if (starValue <= value) { s.classList.add('fa-solid'); s.classList.remove('fa-regular'); } else { s.classList.add('fa-regular'); s.classList.remove('fa-solid'); } }); }); }); }
        if (imageUploadInput && imagePreviewContainer) { imageUploadInput.addEventListener('change', function() { imagePreviewContainer.innerHTML = ''; uploadedImages = []; const files = this.files; for (let i = 0; i < files.length; i++) { const file = files[i]; if (file.type.match('image.*')) { uploadedImages.push(file); const reader = new FileReader(); reader.onload = function(e) { const img = document.createElement('img'); img.src = e.target.result; imagePreviewContainer.appendChild(img); }; reader.readAsDataURL(file); } } }); }
        function openReviewModal() { if(reviewModal) reviewModal.classList.add('visible'); }
        function closeReviewModal() { if(reviewModal) reviewModal.classList.remove('visible'); }
        if (writeReviewBtn) writeReviewBtn.addEventListener('click', openReviewModal);
        if (closeModalBtn) closeModalBtn.addEventListener('click', closeReviewModal);
        if (reviewModal) reviewModal.addEventListener('click', e => { if (e.target === reviewModal) closeReviewModal(); });
        if (submitReviewBtn) { submitReviewBtn.addEventListener('click', function() { const title = document.getElementById('modal-review-title').value.trim(); const body = document.getElementById('modal-review-body').value.trim(); const productId = document.getElementById('product-id-for-review').value; if (currentRating === 0) { alert('Please select a rating'); return; } if (title === '') { alert('Please enter a title for your review'); return; } if (body === '') { alert('Please write your review'); return; } const formData = new FormData(); formData.append('product_id', productId); formData.append('rating', currentRating); formData.append('title', title); formData.append('body', body); for (let i = 0; i < uploadedImages.length; i++) { formData.append('review_images[]', uploadedImages[i]); } fetch('submit_review.php', { method: 'POST', body: formData }).then(response => response.json()).then(data => { if (data.success) { alert('Review submitted successfully!'); closeReviewModal(); location.reload(); } else { alert('Error: ' + data.message); } }).catch(error => { console.error('Error:', error); alert('An error occurred while submitting your review'); }); }); }
        const loadMoreBtn = document.getElementById('load-more-reviews-btn');
        if (loadMoreBtn) { loadMoreBtn.addEventListener('click', function() { const hiddenReviews = document.querySelectorAll('.review-card.hidden-review'); hiddenReviews.forEach(review => { review.classList.remove('hidden-review'); }); this.style.display = 'none'; }); }
        const cartPopup = document.getElementById('cart-popup');
        if (cartPopup) { setTimeout(() => { cartPopup.classList.add('visible'); }, 100); setTimeout(() => { cartPopup.classList.remove('visible'); }, 4000); }
        const buyNowBtn = document.getElementById('buy-now-btn');
        const addToCartFormForBuyNow = document.getElementById('add-to-cart-form'); 
        if (buyNowBtn && addToCartFormForBuyNow) { buyNowBtn.addEventListener('click', function(event) { event.preventDefault(); if (!selectedSizeInput.value) { alert('Please select a size before proceeding.'); return; } const hiddenInput = document.createElement('input'); hiddenInput.type = 'hidden'; hiddenInput.name = 'action_redirect_to_cart'; hiddenInput.value = 'buy_now'; addToCartFormForBuyNow.appendChild(hiddenInput); addToCartFormForBuyNow.submit(); }); }
    });
    </script>
    <?php include 'footer.php'; ?>
</body>
</html>