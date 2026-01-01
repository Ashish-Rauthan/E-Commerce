<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Your Order - Your T-Shirt Store</title>
    <!-- Using the same styles as index.html for consistency -->
    <style>
        :root {
            --amazon-yellow: #FFD814;
            --amazon-yellow-darker: #F7CA00;
            --amazon-blue: #007185;
            --amazon-blue-darker: #005a6b;
            --amazon-light-grey: #f0f2f2;
            --amazon-dark-grey: #565959;
            --amazon-border-grey: #DDD;
            --amazon-red-error: #D0021B;
            --amazon-green-success: #007600;
            --amazon-orange: #FF9900;
            --shadow-light: 0 2px 5px rgba(0,0,0,0.1);
            --shadow-medium: 0 4px 12px rgba(0,0,0,0.15);
            --transition-smooth: all 0.3s ease;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: "Amazon Ember", "Helvetica Neue", Arial, sans-serif; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); color: #0F1111; line-height: 1.6; min-height: 100vh; }
        .checkout-container { max-width: 1200px; margin: 30px auto; display: flex; align-items: flex-start; gap: 30px; padding: 0 20px; }
        .main-content { flex: 2; display: flex; flex-direction: column; gap: 20px; }
        .summary-sidebar { flex: 1; align-self: flex-start; position: sticky; top: 30px; }
        .card { background: #fff; border-radius: 12px; box-shadow: var(--shadow-medium); overflow: hidden; transition: var(--transition-smooth); padding: 25px; }
        .card:hover { box-shadow: 0 6px 20px rgba(0,0,0,0.15); }
        .card-header { font-size: 20px; font-weight: 700; color: #0F1111; padding-bottom: 15px; border-bottom: 2px solid var(--amazon-border-grey); margin-bottom: 20px; }
        .detail-item { font-size: 14px; line-height: 1.5; margin-bottom: 10px; }
        .detail-item strong { color: #0F1111; }
        .btn { padding: 14px 20px; font-size: 16px; font-weight: 600; border: none; border-radius: 8px; cursor: pointer; text-align: center; transition: var(--transition-smooth); text-decoration: none; display: block; width: 100%; position: relative; overflow: hidden; }
        .btn-primary { background: linear-gradient(135deg, var(--amazon-yellow) 0%, var(--amazon-yellow-darker) 100%); color: #111; font-size: 18px; padding: 16px; box-shadow: var(--shadow-light); }
        .btn-primary:hover { background: linear-gradient(135deg, var(--amazon-yellow-darker) 0%, #e6b800 100%); transform: translateY(-2px); box-shadow: var(--shadow-medium); }
        .price-details-list { list-style: none; padding: 0; margin: 0; }
        .price-details-list li { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; font-size: 16px; padding: 8px 0; }
        .price-details-list .discount-value { color: var(--amazon-green-success); font-weight: 600; }
        .total-amount { display: flex; justify-content: space-between; align-items: center; font-size: 20px; font-weight: 700; color: #b12704; padding-top: 20px; border-top: 2px solid var(--amazon-border-grey); margin-top: 15px; }
        .legal-text { font-size: 12px; margin-top: 15px; text-align: center; color: #666; }
        .no-data-message { text-align: center; padding: 50px; font-size: 18px; font-weight: 600; color: var(--amazon-dark-grey); }
        
      /* --- START: Responsive Media Queries --- */

        /* == Large Tablets & Small Laptops (1024px) == */
        @media (max-width: 1024px) {
            .checkout-container {
                flex-direction: column-reverse; /* Stacks the summary above the main content */
                gap: 20px;
            }
            .summary-sidebar {
                position: static; /* Removes the sticky positioning */
                width: 100%;
                top: auto;
            }
        }

        /* == Tablets (768px) == */
        @media (max-width: 768px) {
            .checkout-container {
                margin: 20px auto;
                padding: 0 15px;
            }
            .card {
                padding: 20px;
            }
            .card-header {
                font-size: 18px;
                padding-bottom: 12px;
                margin-bottom: 15px;
            }
            .btn-primary {
                font-size: 16px;
                padding: 14px;
            }
            .total-amount {
                font-size: 18px;
            }
            .price-details-list li {
                font-size: 15px;
            }
        }

        /* == Mobile (480px) == */
        @media (max-width: 480px) {
            body {
                line-height: 1.5;
            }
            .checkout-container {
                margin: 15px auto;
                padding: 0 10px;
                gap: 15px;
            }
            .card {
                padding: 15px;
                border-radius: 8px;
            }
            .card-header {
                font-size: 16px;
                padding-bottom: 10px;
                margin-bottom: 10px;
            }
             h3 { /* Targeting the 'Order Summary' heading */
                font-size: 18px !important;
             }
            .btn-primary {
                padding: 12px;
                font-size: 15px;
            }
             .price-details-list li {
                font-size: 14px;
                margin-bottom: 10px;
                padding: 4px 0;
            }
            .total-amount {
                font-size: 16px;
                padding-top: 15px;
                margin-top: 10px;
            }
            .detail-item, a[href="checkout.html"] {
                font-size: 13px;
            }
        }
        /* --- END: Responsive Media Queries --- */   
     
        </style>
</head>
<body>

    <div id="review-page-container" class="checkout-container">
        <!-- LEFT: Review Details -->
        <main class="main-content">
            <div class="card">
                <h2 class="card-header">1. Shipping Address</h2>
                <div class="detail-item">
                    <strong>Rahul Kumar</strong><br>
                    Chanderbani sewala kalan, Sarika pradhan wali gli, DEHRADUN, UTTARAKHAND, 248001, India
                </div>
            </div>
             <div class="card">
                <h2 class="card-header">2. Payment Method</h2>
                <div class="detail-item">
                    <strong>UPI (Unified Payments Interface)</strong><br>
                    UPI ID: <span id="review-upi-id" style="font-weight: bold; color: var(--amazon-blue);"></span>
                </div>
                 <a href="checkout.html" style="color: var(--amazon-blue); font-size: 14px; text-decoration: none;">Change payment method</a>
            </div>
            <div class="card">
                <h2 class="card-header">3. Review Items and Delivery</h2>
                <div class="detail-item">
                    Arriving by <strong style="color: var(--amazon-green-success);">22 Jul 2025</strong><br>
                    Items will be shipped from T-Shirt Warehouse.
                </div>
            </div>
        </main>

        <!-- RIGHT: Final Summary & Pay Button -->
        <aside class="summary-sidebar">
            <div class="card">
                <!-- IMPORTANT: The href attribute will be set dynamically by JavaScript -->
                <a href="#" id="upi-pay-button" class="btn btn-primary">
                    Pay with UPI
                </a>
                <p class="legal-text">
                    By placing your order, you agree to our <a href="#" style="color: var(--amazon-blue);">privacy notice</a> and <a href="#" style="color: var(--amazon-blue);">conditions of use</a>.
                </p>
                <hr style="margin: 20px 0;">
                <h3 style="font-size: 20px; font-weight: 700; margin-bottom: 20px;">Order Summary</h3>
                <ul class="price-details-list">
                    <li><span>Items (<span id="summary-item-count">0</span>):</span> <span id="summary-mrp">₹0.00</span></li>
                    <li><span>Delivery:</span> <span id="summary-delivery">₹0.00</span></li>
                    <li><span>Discount:</span> <span id="summary-discount" class="discount-value">-₹0.00</span></li>
                </ul>
                <div class="total-amount">
                    <span>Order Total:</span>
                    <span id="summary-total">₹0.00</span>
                </div>
            </div>
        </aside>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const checkoutDataJSON = localStorage.getItem('checkoutReviewData');
            const container = document.getElementById('review-page-container');

            if (!checkoutDataJSON) {
                container.innerHTML = `<div class="card no-data-message">
                    <p>😞 Oops! No order data found.</p>
                    <p style="font-size: 14px; font-weight: normal; margin-top: 10px;">Please start your checkout process again from the cart.</p>
                    <a href="cart.html" class="btn btn-primary" style="margin-top: 20px; max-width: 200px; margin-inline: auto;">Go to Cart</a>
                </div>`;
                return;
            }

            const data = JSON.parse(checkoutDataJSON);

            const formatCurrency = (amount) => new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR', minimumFractionDigits: 2 }).format(amount);

            // Populate the review page with data
            document.getElementById('review-upi-id').textContent = data.upiId;
            document.getElementById('summary-item-count').textContent = data.itemCount;
            document.getElementById('summary-mrp').textContent = formatCurrency(data.totalMRP);
            document.getElementById('summary-delivery').textContent = data.deliveryFee > 0 ? formatCurrency(data.deliveryFee) : 'FREE';
            document.getElementById('summary-discount').textContent = `- ${formatCurrency(data.totalDiscount)}`;
            document.getElementById('summary-total').textContent = formatCurrency(data.finalAmount);
            
            // Dynamically create the UPI payment link
            const upiButton = document.getElementById('upi-pay-button');
            const payeeName = "My T-Shirt Store"; // Your Store Name
            const payeeVPA = "your-vpa@okbank"; // Your UPI ID
            const amount = data.finalAmount.toFixed(2);
            const transactionNote = `Order ${data.orderId}`;
            
            // URL encode the parameters to be safe
            const upiLink = `upi://pay?pa=${encodeURIComponent(payeeVPA)}&pn=${encodeURIComponent(payeeName)}&am=${encodeURIComponent(amount)}&cu=INR&tn=${encodeURIComponent(transactionNote)}`;
            
            upiButton.href = upiLink;

        });
    </script>
</body>
</html>