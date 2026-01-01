<?php
session_start();
require 'db.php'; // Make sure this file exists and connects to your database

// Redirect to login if user is not logged in
if (!isset($_SESSION['user_id'])) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Required - TrendWear</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
    body { margin: 0; font-family: 'Poppins', sans-serif; background: linear-gradient(to right, #2c2a4d, #e89a3e); display: flex; justify-content: center; align-items: center; height: 100vh; }
    .container { background: white; padding: 40px; border-radius: 15px; text-align: center; box-shadow: 0px 8px 20px rgba(0,0,0,0.2); max-width: 400px; width: 100%; animation: fadeIn 1s ease-in-out; }
    .container img { width: 100px; margin-bottom: 20px; }
    h1 { font-size: 24px; font-weight: 600; margin-bottom: 10px; }
    p { font-size: 16px; color: #555; margin-bottom: 20px; }
    .btn { display: inline-block; background: #f3a73c; color: white; padding: 12px 25px; border-radius: 8px; text-decoration: none; font-weight: 600; transition: 0.3s; }
    .btn:hover { background: #e89a3e; }
    @keyframes fadeIn { from {opacity: 0; transform: translateY(20px);} to {opacity: 1; transform: translateY(0);} }
</style>
</head>
<body>
<div class="container">
    <img src="https://cdn-icons-png.flaticon.com/512/5087/5087579.png" alt="Shopping Bag Icon">
    <h1>Login Required</h1>
    <p>You must be logged in to view your cart and continue shopping for the latest trends.</p>
    <a href="Signup.php" class="btn">Login Now</a>
</div>
</body>
</html>
<?php
    exit; // Stop executing the rest of the cart page
}

$user_id = $_SESSION['user_id'];

// Find or create a cart for the user
$stmt = $conn->prepare("SELECT id FROM carts WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$cart = $result->fetch_assoc();

if ($cart) {
    $cart_id = $cart['id'];
} else {
    $stmt = $conn->prepare("INSERT INTO carts (user_id) VALUES (?)");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $cart_id = $conn->insert_id;
}

// Handle item removal from cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_item_id'])) {
    $item_to_remove = $_POST['remove_item_id'];
    $stmt = $conn->prepare("DELETE FROM cart_items WHERE id = ? AND cart_id = ?");
    $stmt->bind_param("ii", $item_to_remove, $cart_id);
    $stmt->execute();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Handle quantity updates via AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_item_id']) && isset($_POST['new_quantity'])) {
    $item_to_update = (int)$_POST['update_item_id'];
    $new_quantity = (int)$_POST['new_quantity'];

    if ($new_quantity <= 0) {
        $stmt = $conn->prepare("DELETE FROM cart_items WHERE id = ? AND cart_id = ?");
        $stmt->bind_param("ii", $item_to_update, $cart_id);
    } else {
        $stmt = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE id = ? AND cart_id = ?");
        $stmt->bind_param("iii", $new_quantity, $item_to_update, $cart_id);
    }
    
    $stmt->execute();
    echo json_encode(['status' => 'success']);
    exit;
}

// Fetch items for the cart display
$stmt = $conn->prepare("
    SELECT ci.id, ci.product_id, ci.product_name, ci.product_price, ci.quantity, ci.product_size, pi.image_path, ci.model_price, ci.photo_path
    FROM cart_items ci
    LEFT JOIN products p ON ci.product_id = p.id
    LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
    WHERE ci.cart_id = ?
    GROUP BY ci.id
");
$stmt->bind_param("i", $cart_id);
$stmt->execute();
$result = $stmt->get_result();
$cartItems = [];
while ($row = $result->fetch_assoc()) {
    $cartItems[] = $row;
}

// --- FETCH USER ADDRESSES FROM DATABASE ---
$userAddresses = [];
$sql_addresses = "SELECT * FROM addresses WHERE user_id = ? ORDER BY id DESC"; // Most recent first
$stmt_addresses = $conn->prepare($sql_addresses);
if ($stmt_addresses) {
    $stmt_addresses->bind_param("i", $user_id);
    $stmt_addresses->execute();
    $result_addresses = $stmt_addresses->get_result();
    while($row = $result_addresses->fetch_assoc()) {
        $userAddresses[] = $row;
    }
    $stmt_addresses->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <style>
        html { height: 100%; }
        body { display: flex; flex-direction: column; min-height: 100%; font-family: Arial, sans-serif; background-color: #ffffff; color: #495057; margin: 0; padding: 0; }
        .site-content { flex: 1 0 auto; }
        .cart-container { display: flex; gap: 30px; width: 100%; padding: 40px; box-sizing: border-box; margin-top: 50px; }
        .cart-and-suggestions { flex: 2; }
        .product-list { background-color: #fff; padding: 20px; border-radius: 5px; }
        .product-header { display: grid; grid-template-columns: 3fr 1fr 1fr 1fr 1fr 0.2fr; font-weight: bold; color: #343a40; padding-bottom: 10px; border-bottom: 1px solid #dee2e6; margin-bottom: 20px; }
        .header-item { text-align: center; }
        .header-item.product-details { text-align: left; }
        .product-item { display: grid; grid-template-columns: 3fr 1fr 1fr 1fr 1fr 0.2fr; align-items: center; padding: 20px 0; border-bottom: 1px solid #e9ecef; }
        .product-details { display: flex; align-items: center; }
        .product-details img { width: 80px; height: 80px; object-fit: cover; margin-right: 20px; border: 1px solid #e9ecef; border-radius: 5px; }
        .product-name { font-weight: bold; color: #343a40; margin: 0 0 5px 0; }
        .price, .size, .total { text-align: center; font-weight: bold; color: #343a40; }
        .quantity { display: flex; justify-content: center; align-items: center; }
        .quantity button { border: 1px solid #ced4da; background-color: #fff; cursor: pointer; padding: 5px 10px; }
        .quantity span { padding: 0 15px; }
        .remove-form { text-align: center; }
        .remove-button { background: none; border: none; font-size: 1.5em; cursor: pointer; color: #6c757d; padding: 0; }
        .promo-section { display: flex; margin-top: 20px; }
        .promo-section input { flex-grow: 1; border: 1px solid #ced4da; padding: 10px; border-radius: 3px 0 0 3px; }
        .apply-button { border-radius: 0 4px 4px 0; } /* Keep this to join with the input field */
        .cart-totals-section { flex: 1; background-color: #fff; padding: 30px; border: 1px solid #e9ecef; border-radius: 5px; height: fit-content; }
        .cart-totals-section h2 { margin-top: 0; margin-bottom: 20px; font-weight: bold; color: #343a40; }
        .totals-item { display: flex; justify-content: space-between; padding: 15px 0; border-bottom: 1px solid #e9ecef; }
        .totals-item:last-of-type { border-bottom: none; }
        .totals-item span:first-child { color: #495057; }
        .totals-item span:last-child { font-weight: bold; color: #343a40; }
        .shipping-options { text-align: right; }
        .shipping-options label { margin-left: 5px; }
        .shipping-options input[type="radio"] { accent-color: #c562df; } /* Changed accent color to match */
        .shipping-address { font-size: 0.9em; margin: 10px 0; }
        .change-address { color: #c562df; text-decoration: none; font-size: 0.9em; cursor: pointer; } /* Changed color */
        .final-total { font-size: 1.2em; font-weight: bold; }
        
        /* === START: NEW REUSABLE PRIMARY BUTTON STYLE === */
        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background-color: #c562df;
            color: white !important;
            padding: 12px 25px;
            border-radius: 4px;
            font-weight: 700;
            text-transform: uppercase;
            transition: all 0.3s ease;
            border: 2px solid #c562df;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            box-sizing: border-box;
            font-size: 14px;
            letter-spacing: 0.5px;
        }

        .btn-primary:hover {
            background-color: transparent;
            color: #c562df !important;
        }
        /* === END: NEW REUSABLE PRIMARY BUTTON STYLE === */

        .checkout-button {
            width: 100%;
            margin-top: 20px;
            font-size: 1.1em;
            border-radius: 25px; /* Keeping this one pill-shaped as requested */
        }
        
        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.6); z-index: 1000; display: flex; align-items: center; justify-content: center; }
        .modal-content { background: white; padding: 25px; border-radius: 8px; max-width: 500px; width: 90%; max-height: 90vh; overflow-y: auto; position: relative; }
        .modal-close-btn { position: absolute; top: 15px; right: 15px; background: none; border: none; font-size: 24px; cursor: pointer; color: #6c757d; }
        .modal-header h2 { margin-top: 0; margin-bottom: 20px; font-size: 20px; }
        
        .location-btn {
            width: 100%;
            margin-bottom: 20px;
        }
        .location-btn:disabled {
            background-color: #e4a9f5;
            border-color: #e4a9f5;
            cursor: wait;
        }

        .saved-address-item { border: 1px solid #dee2e6; border-radius: 5px; margin-bottom: 15px; position: relative; }
        .saved-address-item label { display: flex; padding: 15px; align-items: flex-start; cursor: pointer; }
        .saved-address-item input[type="radio"] { margin-top: 3px; accent-color: #c562df; } /* Changed accent color */
        .address-details { margin-left: 15px; }
        .address-details strong { font-size: 16px; color: #343a40; }
        .address-details p { margin: 4px 0 0; font-size: 14px; color: #6c757d; }
        .address-actions { position: absolute; top: 10px; right: 10px; }
        .address-actions button { background: none; border: none; cursor: pointer; color: #6c757d; font-size: 16px; padding: 5px; }
        .form-divider { text-align: center; font-weight: 600; color: #6c757d; margin: 30px 0; }
        .address-form .form-group { margin-bottom: 15px; }
        .address-form input { width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 5px; font-size: 15px; box-sizing: border-box; }
        .address-form button {
            width: 100%;
            margin-top: 10px;
        }
        .hidden { display: none; }
        #map { height: 300px; width: 100%; border-radius: 5px; border: 1px solid #dee2e6; margin-bottom: 15px; }
        .map-instructions { background-color: #e9f7ff; color: #0d6efd; border: 1px solid #bde0fe; padding: 15px; border-radius: 5px; margin-bottom: 20px; text-align: center; font-size: 14px; }
        .map-controls { display: flex; gap: 15px; }
        .map-controls button { flex: 1; }
        .cancel-map-btn { padding: 12px; border-radius: 5px; border: 1px solid #ced4da; cursor: pointer; font-weight: 600; font-size: 15px; background-color: #f8f9fa; color: #495057; }
        @media (max-width: 768px) { .cart-container { padding: 20px; flex-direction: column; } .product-header { display: none; } .product-item { display: block; position: relative; padding-bottom: 20px; } .product-details { margin-bottom: 20px; } .price, .size, .total, .quantity { text-align: center; margin-bottom: 10px; } .price::before { content: 'Price: '; font-weight: normal; color: #6c757d; } .size::before { content: 'Size: '; font-weight: normal; color: #6c757d; } .total::before { content: 'Total: '; font-weight: normal; color: #6c757d; } .remove-form { position: absolute; top: 10px; right: 10px; } .remove-button { font-size: 2em; } }
        @media (max-width: 480px) { .cart-container { padding: 10px; } .product-details { flex-direction: column; text-align: center; } .product-details img { margin-right: 0; margin-bottom: 15px; } .promo-section { flex-direction: column; } .promo-section input, .promo-section button { border-radius: 3px; } .promo-section button { margin-top: 10px; } }
    </style>
</head>
<body>
    <?php include 'WhatsApp.php'; ?>

<div class="site-content">
    <?php include 'header.php'; ?>

    <div class="cart-container">
        <div class="cart-and-suggestions">
            <div class="product-list">
                <div class="product-header">
                    <div class="header-item product-details">Product</div>
                    <div class="header-item">Price</div>
                    <div class="header-item">Size</div>
                    <div class="header-item">Quantity</div>
                    <div class="header-item">Total</div>
                </div>

                <?php
                $subtotal = 0;
                $shipping_cost = 50.00;
                $discount_amount = 0;
                $applied_promo_code = null;
                $final_total = 0;

                if (!empty($cartItems)) {
                    foreach ($cartItems as $item) {
                        $is_model_product = !empty($item['model_price']) && (float)$item['model_price'] > 0;
                        $display_price = $is_model_product ? (float)$item['model_price'] : (float)$item['product_price'];
                        $display_image = $is_model_product ? htmlspecialchars($item['photo_path']) : htmlspecialchars($item['image_path']);
                        if (empty($display_image)) { $display_image = 'https://placehold.co/80x80/eeeeee/cccccc?text=No+Image'; }
                        
                        $item_id = (int)$item['id'];
                        $name = htmlspecialchars($item['product_name']);
                        $quantity = (int)$item['quantity'];
                        $size = htmlspecialchars($item['product_size']);
                        $item_total = $display_price * $quantity;
                        $subtotal += $item_total;

                        echo '
                        <div class="product-item" data-item-id="' . $item_id . '" data-item-price="' . $display_price . '">
                            <div class="product-details">
                                <img src="' . $display_image . '" alt="' . $name . '">
                                <div><p class="product-name">' . $name . '</p></div>
                            </div>
                            <div class="price">₹' . number_format($display_price, 2) . '</div>
                            <div class="size">' . $size . '</div>
                            <div class="quantity">
                                <button class="quantity-btn minus-btn">-</button>
                                <span class="quantity-value">' . str_pad($quantity, 2, '0', STR_PAD_LEFT) . '</span>
                                <button class="quantity-btn plus-btn">+</button>
                            </div>
                            <div class="total">₹' . number_format($item_total, 2) . '</div>
                            <form method="POST" action="' . $_SERVER['PHP_SELF'] . '" class="remove-form" onsubmit="return confirm(\'Remove this item from cart?\');">
                               <input type="hidden" name="remove_item_id" value="' . $item_id . '">
                               <button type="submit" class="remove-button">×</button>
                            </form>
                        </div>';
                    }
                } else {
                    echo '<p style="text-align: center;">Your shopping cart is empty.</p>';
                }

                if (isset($_SESSION['promo_code']) && isset($_SESSION['promo_discount_percentage']) && $subtotal > 0) {
                    $applied_promo_code = $_SESSION['promo_code'];
                    $discount_percentage = (int)$_SESSION['promo_discount_percentage'];
                    $discount_amount = ($subtotal * $discount_percentage) / 100;
                }
                $final_total = ($subtotal - $discount_amount) + $shipping_cost;
                ?>
            </div>
            
            <div class="promo-section" id="promo-section">
                <input type="text" id="promo-code-input" placeholder="Promo Code Here" value="<?php echo htmlspecialchars($applied_promo_code ?? ''); ?>" <?php echo $applied_promo_code ? 'disabled' : ''; ?>>
                <button class="apply-button btn-primary" id="apply-promo-btn" <?php echo $applied_promo_code ? 'style="display:none;"' : ''; ?>>Apply</button>
                <button class="apply-button btn-primary" id="remove-promo-btn" <?php echo !$applied_promo_code ? 'style="display:none;"' : ''; ?>>Remove</button>
            </div>
            <div id="promo-message" style="margin-top: 10px; font-weight: bold; height: 20px;"></div>
        </div>
        
        <div class="cart-totals-section">
            <h2>Cart Totals</h2>
            <div class="totals-item">
                <span>Subtotal</span>
                <span id="subtotal-display">₹<?php echo number_format($subtotal, 2); ?></span>
            </div>
            <div class="totals-item" id="discount-row" <?php echo ($discount_amount <= 0) ? 'style="display: none;"' : ''; ?>>
                <span>Discount (<span id="promo-code-display"><?php echo htmlspecialchars($applied_promo_code ?? ''); ?></span>)</span>
                <span id="discount-amount-display">- ₹<?php echo number_format($discount_amount, 2); ?></span>
            </div>
            <div class="totals-item">
                <span>Shipping</span>
                <div class="shipping-options">
                    <div>
                        <input type="radio" id="flat-rate" name="shipping" checked>
                        <label for="flat-rate">Flat rate: ₹<?php echo number_format($shipping_cost, 2); ?></label>
                    </div>
                    <p class="shipping-address" id="shipping-address-display">Shipping to...</p>
                    <a class="change-address" id="change-address-btn">Change Address</a>
                </div>
            </div>
            <div class="totals-item final-total">
                <span>Total</span>
                <span id="final-total-display">₹<?php echo number_format($final_total, 2); ?></span>
            </div>
            <a href="checkout.php" class="checkout-button btn-primary">Proceed to Checkout</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<div class="modal-overlay hidden" id="address-modal">
    <div class="modal-content">
        <button class="modal-close-btn">&times;</button>
        <div class="modal-header">
            <h2 id="modal-title">Select Delivery Address</h2>
        </div>

        <div id="address-selection-view">
            <button class="location-btn btn-primary" id="use-location-btn"><i class="fa-solid fa-location-crosshairs"></i> Use my current location</button>
            <div id="saved-addresses-list"></div>
            <div class="form-divider">OR ADD/EDIT AN ADDRESS</div>
             
            <form class="address-form" id="address-form">
                <input type="hidden" id="form-edit-id">
                <div class="form-group"><input type="text" id="form-address1" placeholder="Address Line 1 (House No, Building, etc)" required></div>
                <div class="form-group"><input type="text" id="form-address2" placeholder="Address Line 2 (Area, Landmark)"></div>
                <div class="form-group"><input type="text" id="form-city" placeholder="City / District / Town" required></div>
                <div class="form-group"><input type="text" id="form-state" placeholder="State" required></div>
                <div class="form-group"><input type="text" id="form-zip_code" placeholder="ZIP Code" required></div>
                <div class="form-group"><input type="text" id="form-country" placeholder="Country" required></div>
                <button type="submit" id="address-form-submit-btn" class="btn-primary">SAVE AND DELIVER HERE</button>
            </form>
        </div>

        <div id="map-selection-view" class="hidden">
            <div class="map-instructions"><strong>Double-click</strong> or <strong>drag</strong> the marker to adjust your location.</div>
            <div id="map"></div>
            <div class="map-controls">
                <button class="cancel-map-btn">Cancel</button>
                <button class="confirm-location-btn btn-primary">Confirm This Location</button>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
// --- PASS PHP DATA TO JAVASCRIPT ---
const userAddressesFromServer = <?php echo json_encode($userAddresses); ?>;
window.promoDiscountPercentage = <?php echo (int)($_SESSION['promo_discount_percentage'] ?? 0); ?>;
const shippingCost = <?php echo $shipping_cost; ?>;

document.addEventListener('DOMContentLoaded', function() {

    // --- SECTION: CART QUANTITY LOGIC ---
    document.querySelectorAll('.quantity-btn').forEach(button => {
        button.addEventListener('click', function() {
            const productItem = this.closest('.product-item');
            const itemId = productItem.dataset.itemId;
            const quantitySpan = productItem.querySelector('.quantity-value');
            let currentQuantity = parseInt(quantitySpan.textContent);

            if (this.classList.contains('plus-btn')) {
                currentQuantity++;
            } else if (this.classList.contains('minus-btn')) {
                currentQuantity--;
            }
            
            if (currentQuantity <= 0) {
                if (confirm('Remove this item from cart?')) {
                    productItem.querySelector('.remove-form').submit();
                }
                return;
            }

            updateCartQuantity(itemId, currentQuantity);
            quantitySpan.textContent = String(currentQuantity).padStart(2, '0');
            updateTotals();
        });
    });

    function updateCartQuantity(itemId, newQuantity) {
        const formData = new FormData();
        formData.append('update_item_id', itemId);
        formData.append('new_quantity', newQuantity);

        fetch(window.location.href, { method: 'POST', body: formData })
        .then(response => response.json())
        .catch(error => {
            console.error('Error updating quantity:', error);
            window.location.reload();
        });
    }
    
    // --- SECTION: TOTALS & PROMO CODE LOGIC ---

    const promoUI = {
        applyBtn: document.getElementById('apply-promo-btn'),
        removeBtn: document.getElementById('remove-promo-btn'),
        promoInput: document.getElementById('promo-code-input'),
        promoMessage: document.getElementById('promo-message'),
        discountRow: document.getElementById('discount-row'),
        promoCodeDisplay: document.getElementById('promo-code-display')
    };

    promoUI.applyBtn.addEventListener('click', handleApplyPromoCode);
    promoUI.removeBtn.addEventListener('click', handleRemovePromoCode);

    async function handleApplyPromoCode() {
        const code = promoUI.promoInput.value.trim();
        if (!code) { showMessage('Please enter a promo code.', 'error'); return; }
        setLoadingState(true);
        const formData = new FormData();
        formData.append('action', 'applyPromoCode');
        formData.append('promo_code', code);
        try {
            const response = await fetch('promo_codeAPI.php', { method: 'POST', body: formData });
            const result = await response.json();
            if (result.status === 'success') {
                showMessage(result.message, 'success');
                window.promoDiscountPercentage = result.discount_percentage;
                updateUIAfterApply(result.promo_code);
                updateTotals();
            } else {
                showMessage(result.message, 'error');
            }
        } catch (error) { showMessage('An unexpected error occurred.', 'error'); }
        finally { setLoadingState(false); }
    }

    async function handleRemovePromoCode() {
        setLoadingState(true, true);
        const formData = new FormData();
        formData.append('action', 'removePromoCode');
        try {
            const response = await fetch('promo_codeAPI.php', { method: 'POST', body: formData });
            const result = await response.json();
            if (result.status === 'success') {
                showMessage(result.message, 'success');
                window.promoDiscountPercentage = 0;
                updateUIAfterRemove();
                updateTotals();
            } else { showMessage(result.message, 'error'); }
        } catch (error) { showMessage('An unexpected error occurred.', 'error'); }
        finally { setLoadingState(false, true); }
    }

    function updateUIAfterApply(appliedCode) {
        promoUI.promoInput.value = appliedCode;
        promoUI.promoInput.disabled = true;
        promoUI.applyBtn.style.display = 'none';
        promoUI.removeBtn.style.display = 'inline-flex'; // Changed to inline-flex
    }

    function updateUIAfterRemove() {
        promoUI.promoInput.value = '';
        promoUI.promoInput.disabled = false;
        promoUI.applyBtn.style.display = 'inline-flex'; // Changed to inline-flex
        promoUI.removeBtn.style.display = 'none';
    }

    function setLoadingState(isLoading, isRemoving = false) {
        const btn = isRemoving ? promoUI.removeBtn : promoUI.applyBtn;
        const text = isRemoving ? 'Removing...' : 'Applying...';
        btn.disabled = isLoading;
        btn.textContent = isLoading ? text : (isRemoving ? 'Remove' : 'Apply');
    }

    function showMessage(message, type) {
        promoUI.promoMessage.textContent = message;
        promoUI.promoMessage.style.color = (type === 'success') ? '#28a745' : '#dc3545';
        setTimeout(() => { promoUI.promoMessage.textContent = ''; }, 4000);
    }

    function updateTotals() {
        let subtotal = 0;
        document.querySelectorAll('.product-item').forEach(item => {
            const price = parseFloat(item.dataset.itemPrice);
            const quantity = parseInt(item.querySelector('.quantity-value').textContent);
            subtotal += price * quantity;
        });
        let discountAmount = 0;
        if (window.promoDiscountPercentage > 0 && subtotal > 0) {
            discountAmount = (subtotal * window.promoDiscountPercentage) / 100;
            promoUI.discountRow.style.display = 'flex';
            document.getElementById('discount-amount-display').textContent = `- ₹${discountAmount.toFixed(2)}`;
        } else {
            promoUI.discountRow.style.display = 'none';
        }
        const finalTotal = (subtotal - discountAmount) + shippingCost;
        document.getElementById('subtotal-display').textContent = `₹${subtotal.toFixed(2)}`;
        document.getElementById('final-total-display').textContent = `₹${finalTotal.toFixed(2)}`;
    }
    
    // --- SECTION: ADDRESS MANAGEMENT LOGIC ---
    const addressModal = document.getElementById('address-modal');
    const openModalBtn = document.getElementById('change-address-btn');
    const closeModalBtn = addressModal.querySelector('.modal-close-btn');
    const addressListContainer = document.getElementById('saved-addresses-list');
    const shippingAddressDisplay = document.getElementById('shipping-address-display');
    const addressForm = document.getElementById('address-form');
    let addresses = userAddressesFromServer;
    
    function updateMainPageAddress() {
        if (addresses.length > 0) {
            const primary = addresses[0];
            shippingAddressDisplay.innerHTML = `Shipping to <strong>${primary.address_line_1}, ${primary.city} - ${primary.zip_code}</strong>`;
        } else {
            shippingAddressDisplay.innerHTML = `Shipping to <strong>Please add an address</strong>`;
        }
    }

    function renderAddresses() {
        addressListContainer.innerHTML = '';
        if (addresses.length === 0) {
            addressListContainer.innerHTML = '<p style="text-align:center; color: #6c757d;">No saved addresses found.</p>';
        } else {
            addresses.forEach((addr, index) => {
                const isChecked = index === 0 ? 'checked' : '';
                const fullText = [addr.address_line_1, addr.address_line_2, addr.city, addr.state, addr.zip_code, addr.country].filter(Boolean).join(', ');
                const item = document.createElement('div');
                item.className = 'saved-address-item';
                item.dataset.id = addr.id;
                item.innerHTML = `
                    <label>
                        <input type="radio" name="saved-address" value="${addr.id}" ${isChecked}>
                        <div class="address-details"><strong>Address ${index + 1}</strong><p>${fullText}</p></div>
                    </label>
                    <div class="address-actions">
                        <button class="edit-btn"><i class="fa-solid fa-pencil"></i></button>
                        <button class="delete-btn"><i class="fa-solid fa-trash"></i></button>
                    </div>`;
                addressListContainer.appendChild(item);
            });
        }
    }

    function resetForm() {
        addressForm.reset();
        addressForm.querySelector('#form-edit-id').value = '';
        document.getElementById('address-form-submit-btn').textContent = 'SAVE AND DELIVER HERE';
    }

    async function refreshAddressList() {
        try {
            const response = await fetch('address_api.php?action=get_addresses');
            const result = await response.json();
            if (result.status === 'success') {
                addresses = result.addresses;
                renderAddresses();
                updateMainPageAddress();
            } else { alert('Error fetching addresses: ' + result.message); }
        } catch (error) { console.error('Failed to refresh addresses:', error); alert('Could not connect to the server.'); }
    }

    openModalBtn.addEventListener('click', () => addressModal.classList.remove('hidden'));
    closeModalBtn.addEventListener('click', () => { addressModal.classList.add('hidden'); resetForm(); });
    
    addressForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const editId = document.getElementById('form-edit-id').value;
        const data = {
            action: 'save_address', id: editId || null,
            address_line_1: document.getElementById('form-address1').value,
            address_line_2: document.getElementById('form-address2').value,
            city: document.getElementById('form-city').value,
            state: document.getElementById('form-state').value,
            zip_code: document.getElementById('form-zip_code').value,
            country: document.getElementById('form-country').value,
        };
        const response = await fetch('address_api.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data) });
        const result = await response.json();
        if (result.status === 'success') { await refreshAddressList(); addressModal.classList.add('hidden'); }
        else { alert('Error saving address: ' + result.message); }
    });

    addressListContainer.addEventListener('click', async function(e) {
        const item = e.target.closest('.saved-address-item');
        if (!item) return;
        const id = item.dataset.id;
        const addr = addresses.find(a => a.id == id);
        if (e.target.closest('.edit-btn')) {
            document.getElementById('form-edit-id').value = addr.id;
            document.getElementById('form-address1').value = addr.address_line_1;
            document.getElementById('form-address2').value = addr.address_line_2 || '';
            document.getElementById('form-city').value = addr.city;
            document.getElementById('form-state').value = addr.state;
            document.getElementById('form-zip_code').value = addr.zip_code;
            document.getElementById('form-country').value = addr.country;
            document.getElementById('address-form-submit-btn').textContent = 'UPDATE ADDRESS';
            addressForm.scrollIntoView({ behavior: 'smooth' });
        } else if (e.target.closest('.delete-btn')) {
            if (confirm(`Are you sure you want to delete this address?`)) {
                const response = await fetch('address_api.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ action: 'delete_address', id: id }) });
                const result = await response.json();
                if (result.status === 'success') { await refreshAddressList(); }
                else { alert('Error deleting address: ' + result.message); }
            }
        } else if (e.target.type === 'radio') {
            const selected = addresses.find(a => a.id == e.target.value);
            addresses = addresses.filter(a => a.id != selected.id);
            addresses.unshift(selected);
            updateMainPageAddress();
            renderAddresses();
            addressModal.classList.add('hidden');
        }
    });

    // --- SECTION: MAP LOGIC ---
    const useLocationBtn = document.getElementById('use-location-btn');
    const confirmLocationBtn = document.querySelector('.confirm-location-btn');
    const cancelMapBtn = document.querySelector('.cancel-map-btn');
    const addressSelectionView = document.getElementById('address-selection-view');
    const mapSelectionView = document.getElementById('map-selection-view');
    let map, marker;
    
    useLocationBtn.addEventListener('click', function() {
        addressSelectionView.classList.add('hidden');
        mapSelectionView.classList.remove('hidden');
        useLocationBtn.disabled = true;
        useLocationBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Getting Location...';
        navigator.geolocation.getCurrentPosition(
            (pos) => { initMap(pos.coords.latitude, pos.coords.longitude); },
            () => { alert(`Could not get location.`); initMap(28.58, 77.37); },
            { enableHighAccuracy: true }
        );
        useLocationBtn.disabled = false;
        useLocationBtn.innerHTML = '<i class="fa-solid fa-location-crosshairs"></i> Use my current location';
    });

    function initMap(lat, lon) {
        if(map) map.remove();
        map = L.map('map').setView([lat, lon], 16);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
        marker = L.marker([lat, lon], {draggable: true}).addTo(map);
        map.on('dblclick', (e) => marker.setLatLng(e.latlng));
    }

    cancelMapBtn.addEventListener('click', () => {
        mapSelectionView.classList.add('hidden');
        addressSelectionView.classList.remove('hidden');
    });

    confirmLocationBtn.addEventListener('click', async () => {
        const { lat, lng } = marker.getLatLng();
        confirmLocationBtn.disabled = true; confirmLocationBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Confirming...';
        const apiUrl = `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`;
        try {
            const response = await fetch(apiUrl);
            const data = await response.json();
            if (data.address) {
                const addr = data.address;
                resetForm();
                document.getElementById('form-zip_code').value = addr.postcode || '';
                document.getElementById('form-address1').value = [addr.road, addr.suburb || addr.quarter].filter(Boolean).join(', ');
                document.getElementById('form-city').value = addr.city || addr.town || '';
                document.getElementById('form-state').value = addr.state || '';
                document.getElementById('form-country').value = addr.country || '';
                mapSelectionView.classList.add('hidden');
                addressSelectionView.classList.remove('hidden');
                document.getElementById('form-address1').focus();
            } else { alert("Could not find address details for the selected location."); }
        } catch (error) { alert("An error occurred while fetching the address."); }
        finally { confirmLocationBtn.disabled = false; confirmLocationBtn.textContent = 'Confirm This Location'; }
    });


    // --- INITIAL PAGE LOAD ---
    updateMainPageAddress();
    renderAddresses();
});
</script>

</body>
</html>