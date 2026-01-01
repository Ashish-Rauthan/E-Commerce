<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel - Orders</title>
  <style>
    body {
      margin: 0;
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
      background-color: #f9fafb;
      color: #333;
    }
code
Code
.layout {
  display: flex;
  min-height: 100vh;
}

/* Sidebar */
.sidebar {
  width: 220px;
  background:  #f0f2f5;
  border-right: 1px solid #e5e7eb;
  padding: 20px 0;
}

.sidebar h2 {
  font-size: 18px;
  padding: 0 20px;
  margin-bottom: 20px;
  color: #2563eb;
}

.menu {
  list-style: none;
  padding: 0;
  margin: 0;
}

.menu li {
  padding: 12px 20px;
  cursor: pointer;
  color: #374151;
}

.menu li:hover,
.menu li.active {
  background: #f3f4f6;
  font-weight: bold;
}

/* Main Content */
.main {
  flex: 1;
  padding: 20px;
}

.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

.header h1 {
  font-size: 24px;
  margin: 0;
}

.header .btn-back {
  background: #f3f4f6;
  color: #374151;
  border: 1px solid #d1d5db;
}

.actions button {
  margin-left: 10px;
  padding: 8px 14px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-weight: 500;
}

.btn-primary {
    background: #2563eb;
    color: white;
}
.btn-primary:hover {
    background-color: #1d4ed8;
}

/* Table */
table {
  width: 100%;
  border-collapse: collapse;
  background: #fff;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

tbody tr {
    cursor: pointer;
}

th,
td {
  padding: 12px 15px;
  border-bottom: 1px solid #e5e7eb;
  text-align: left;
  font-size: 14px;
}

th {
  background: #f9fafb;
  font-weight: 600;
  color: #6b7280;
  text-transform: uppercase;
  font-size: 12px;
}

tbody tr:hover {
  background: #f3f4f6;
}

.status {
  padding: 4px 10px;
  border-radius: 12px;
  font-size: 12px;
  font-weight: 500;
}

.status.pending {
  background: #fef3c7;
  color: #b45309;
}

/* --- NEW: Styles for Action Menu --- */
.actions-cell {
    width: 50px;
    text-align: center;
    overflow: visible; /* Important for the dropdown */
}
.action-menu-container {
    position: relative;
    display: inline-block;
}
.action-menu-toggle {
    background: none;
    border: none;
    font-size: 20px;
    cursor: pointer;
    padding: 5px;
    border-radius: 50%;
    line-height: 1;
}
.action-menu-toggle:hover {
    background-color: #e5e7eb;
}
.action-menu-dropdown {
    display: none; /* Hidden by default */
    position: absolute;
    right: 0;
    top: 30px;
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    z-index: 10;
    min-width: 120px;
}
.action-menu-dropdown.visible {
    display: block; /* Shown when active */
}
.delete-btn {
    display: block;
    width: 100%;
    text-align: left;
    padding: 10px 15px;
    background: none;
    border: none;
    cursor: pointer;
    font-size: 14px;
    color: #ef4444; /* Red color for delete */
}
.delete-btn:hover {
    background-color: #fef2f2;
}
/* --- End New Styles --- */

/* --- Styles for Order Detail View --- */
.order-details-layout {
  display: grid; grid-template-columns: 2fr 1fr; gap: 20px;
}
.details-card, .preview-card {
  background: #fff; border-radius: 8px; padding: 20px; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}
.details-card h3 {
    margin-top: 0; border-bottom: 1px solid #e5e7eb; padding-bottom: 10px; margin-bottom: 15px;
}
.detail-item {
    margin-bottom: 12px; font-size: 14px;
}
.detail-item strong {
    display: inline-block; width: 120px; color: #6b7280;
}
.preview-card img {
    width: 100%; border-radius: 6px; border: 1px solid #e5e7eb;
}
.preview-card .download-actions {
    display: flex; flex-direction: column; gap: 10px; margin-top: 15px;
}
.preview-card .download-actions a, .preview-card .download-actions button {
    text-align: center; padding: 10px; color: white; text-decoration: none;
    border-radius: 4px; font-weight: 500; font-size: 14px; border: none;
}

/*new adding css*/
.details-card h3.section-title {
    font-size: 16px;
    color: #374151;
    margin-top: 25px;
    margin-bottom: 10px;
    padding-bottom: 10px;
    border-bottom: 1px solid #e5e7eb;
}

.text-decal-list {
    padding-left: 0;
    list-style: none;
}

.text-decal-item {
    background-color: #f9fafb;
    border: 1px solid #e5e7eb;
    padding: 15px;
    border-radius: 6px;
    margin-bottom: 10px;
    font-size: 20px; /* Make text larger to see font better */
    white-space: pre-wrap; /* Respect newlines in the text */
}

.btn-secondary {
    background: #6b7280; /* A neutral gray */
    color: white;
}
.btn-secondary:hover {
    background-color: #4b5563;
}
.action-icons .fa-trash-alt:hover {
    color: var(--danger-color);
}

/*ends here*/
  </style>
</head>
<body>
  <div class="layout">
    <div class="sidebar">
      <h2><?php echo $_SESSION['username'];?></h2>
      <ul class="menu">
        <li data-page="orders" class="active">Orders</li>
        <li data-page="track">Track Order</li>
      </ul>
    </div>
    <div class="main" id="main-content"></div>
  </div>
  <script>
    const mainContent = document.getElementById("main-content");
    const menuItems = document.querySelectorAll(".menu li");
    
    let allOrders = [];
    const API_BASE_URL = "https://lightpink-dragonfly-628120.hostingersite.com/";

    // --- RENDERERS ---

    function renderOrders(ordersData) {
    const ordersTableBody = document.getElementById('ordersTableBody');
    ordersTableBody.innerHTML = ''; // Clear skeleton or old data

    if (ordersData.length === 0) {
        ordersTableBody.innerHTML = '<tr><td colspan="6" style="text-align:center;">No orders found.</td></tr>';
        return;
    }

    ordersData.forEach(order => {
        const row = document.createElement('tr');
        row.setAttribute('data-id', order.model_Id);
        row.setAttribute('data-type', 'Custom');

        row.innerHTML = `
            <td>#${order.model_Id}</td>
            <td>${order.user_name}</td>
            <td>${new Date(order.created_at).toLocaleDateString('en-GB')}</td>
            <td>₹${parseFloat(order.price).toLocaleString('en-IN', { minimumFractionDigits: 2 })}</td>
            <td><span class="status-badge pending">Pending</span></td>
            <td class="action-icons">
                <!-- Action for viewing details -->
                <i class="fas fa-eye" data-action="view" title="View Details"></i>
                
                <!-- NEW: Action for deleting the order -->
                <i class="fas fa-trash-alt" data-action="delete" title="Delete Order"></i>
            </td>`;
        
        ordersTableBody.appendChild(row);
    });
}

async function handleDeleteOrder(orderId) {
    const order = allOrders.find(o => o.model_Id == orderId);
    const orderName = order ? order.user_name : `Order #${orderId}`;

    // Use a confirmation dialog before deleting
    if (confirm(`Are you sure you want to delete the order for ${orderName}? This cannot be undone.`)) {
        try {
            const response = await fetch(`${CUSTOM_ORDER_API_URL}model_back.php?action=deleteOrder&id=${orderId}`, {
                method: 'POST' 
            });
            
            if (!response.ok) {
                throw new Error(`Server error: ${response.statusText}`);
            }
            
            const result = await response.json();
            if (!result.success) {
                throw new Error(result.error || 'Backend failed to delete the order.');
            }

            // If successful, update the local data and UI
            showToast(`Order #${orderId} has been deleted.`, 'success');
            
            // Remove the order from our local array
            allOrders = allOrders.filter(o => o.model_Id != orderId);
            
            // Re-render the table with the updated data
            renderOrders(allOrders);

        } catch (error) {
            console.error("Failed to delete order:", error);
            showToast(`Error: Could not delete the order.`, 'error');
        }
    }
}

 function renderOrderDetail(order) {
    if (!order) return `<p>Order not found.</p>`;

    // --- NEW: Parse model JSON to find text decals ---
    let textDetailsHtml = '';
    let hasTextDecals = false;
    try {
        const modelData = JSON.parse(order.model);
        const textDecals = modelData.decals.filter(decal => decal.type === 'Text' && decal.source);
        
        if (textDecals.length > 0) {
            hasTextDecals = true;
            textDetailsHtml = `
                <h3 class="section-title">Text Content</h3>
                <ul class="text-decal-list">
                    ${textDecals.map(decal => {
                        // Provide defaults for safety
                        const style = decal.textStyle || {};
                        const fontFamily = style.fontFamily || 'Arial';
                        const color = style.color || '#000000';
                        const textContent = decal.source;

                        return `
                            <li class="text-decal-item" style="font-family: '${fontFamily}', sans-serif; color: ${color};">
                                ${textContent}
                            </li>`;
                    }).join('')}
                </ul>`;
        } else {
             textDetailsHtml = `<h3 class="section-title">Text Content</h3><p>No text items in this design.</p>`;
        }
    } catch (e) {
        console.error("Could not parse model JSON for order #" + order.model_Id, e);
        textDetailsHtml = `<h3 class="section-title">Text Content</h3><p style="color: red;">Could not read design data.</p>`;
    }
    // --- END NEW ---

    const price = parseFloat(order.price).toFixed(2);
    return `
        <div class="header">
            <h1>Order #${order.model_Id}</h1>
            <div class="actions"><button id="back-to-orders-btn" class="btn-back">← Back to Orders</button></div>
        </div>
        <div class="order-details-layout">
            <div class="details-card">
                <h3>Order Details</h3>
                <div class="detail-item"><strong>Customer:</strong> ${order.user_name} (User ID: ${order.user_Id})</div>
                <div class="detail-item"><strong>Order Date:</strong> ${new Date(order.created_at).toLocaleString()}</div>
                <div class="detail-item"><strong>Price:</strong> ₹${price}</div>
                <div class="detail-item"><strong>Size:</strong> ${order.size}</div>

                <!-- The generated text HTML will be injected here -->
                ${textDetailsHtml}
            </div>
            <div class="preview-card">
                <h3>Assets</h3>
                <img src="${API_BASE_URL}${order.photo_path}" alt="Design Preview">
                <div class="download-actions">
                    <button id="download-images-btn" data-order-id="${order.model_Id}" class="btn-primary">Download Images</button>
                    <!-- NEW: Conditionally add the download text button -->
                    ${hasTextDecals ? `<button id="download-text-btn" data-order-id="${order.model_Id}" class="btn-secondary">Download Text (.txt)</button>` : ''}
                    <a href="${API_BASE_URL}${order.model_path}" class="btn-primary" download>Download 3D Model (.glb)</a>
                </div>
            </div>
        </div>`;
}

    // --- DATA HANDLING AND ACTIONS ---
    
    //new function 
    async function handleDownloadText(orderId) {
        const order = allOrders.find(o => o.model_Id == orderId);
        if (!order || !order.model) {
            alert("Error: Could not find order data.");
            return;
        }

        try {
            const modelData = JSON.parse(order.model);
            const textDecals = modelData.decals.filter(decal => decal.type === 'Text' && decal.source);

            if (textDecals.length === 0) {
                alert("No text items found in this design to download.");
                return;
            }

            // Create a nicely formatted string for the .txt file
            const textContent = textDecals.map((decal, index) => {
                const style = decal.textStyle || {};
                const fontFamily = style.fontFamily || 'Default';
                const color = style.color || 'Default';
                return `--- Item ${index + 1} ---\nText: "${decal.source}"\nFont: ${fontFamily}\nColor: ${color}\n`;
            }).join('\n');

            // Create a Blob (file in memory)
            const blob = new Blob([textContent], { type: 'text/plain;charset=utf-8' });

            // Create a temporary link to trigger the download
            const a = document.createElement('a');
            a.style.display = 'none';
            a.href = window.URL.createObjectURL(blob);
            a.download = `order_${orderId}_text.txt`;
            
            document.body.appendChild(a);
            a.click();
            
            // Clean up
            window.URL.revokeObjectURL(a.href);
            document.body.removeChild(a);

        } catch (e) {
            console.error("Failed to process text for download:", e);
            alert("An error occurred while preparing the text file.");
        }
    }
    
    
    
    
    //ends here

    async function handleDownloadImages(orderId) { /* ... (This function is unchanged) ... */ 
         const order = allOrders.find(o => o.model_Id == orderId);
    if (!order || !order.model) {
        alert("Error: Could not find order data or the design information is missing.");
        return;
    }

    try {
        // 2. Parse the JSON string from the 'model' field. 
        const modelData = JSON.parse(order.model);
        const decals = modelData.decals || [];

        // 3. Filter the decals to get only the image sources.
        const imageUrls = decals
            .filter(decal => (decal.type === 'Image' || decal.type === 'Custom') && decal.source)
            .map(decal => decal.source);

        if (imageUrls.length === 0) {
            alert("No downloadable images were found in this design.");
            return;
        }

        alert(`Found ${imageUrls.length} image(s). Your download(s) will begin shortly.`);

        // 4. Loop through each URL and trigger a download.
        for (const url of imageUrls) {
            try {
                // Fetch the image data
                const response = await fetch(url);
                if (!response.ok) {
                    throw new Error(`Server responded with status ${response.status}`);
                }
                
                // Convert the response into a Blob (a file-like object)
                const blob = await response.blob();
                
                // Create a temporary, invisible link element
                const a = document.createElement('a');
                a.style.display = 'none';
                
                // Create a temporary URL for the blob
                a.href = window.URL.createObjectURL(blob);
                
                // Set the filename for the download
                const filename = `order_${orderId}_${url.split('/').pop()}`;
                a.setAttribute('download', filename);
                
                document.body.appendChild(a);
                a.click(); // Programmatically click the link to trigger the download
                
                // Clean up by removing the link and revoking the temporary URL
                window.URL.revokeObjectURL(a.href);
                document.body.removeChild(a
            } catch (fetchError) {
                console.error(`Could not download image from ${url}:`, fetchError);
                alert(`Failed to download one of the images. Please check the console for details.`);
                // Continue to the next image even if one fails
            }
        }
    } catch (parseError) {
        console.error("Failed to parse the model JSON data:", parseError);
        alert("Error: The design data for this order appears to be corrupted and could not be read.");
    }
    }

    async function handleDeleteOrder(orderId) {
        const orderName = allOrders.find(o => o.model_Id == orderId)?.user_name || `Order #${orderId}`;
        if (confirm(`Are you sure you want to delete the order for ${orderName}?`)) {
  
        try {
            const response = await fetch(`${API_BASE_URL}model_back.php?action=deleteOrder&id=${orderId}`, {
                method: 'POST' 
            });

          
            if (!response.ok) {
               
                throw new Error(`Server error: ${response.statusText}`);
            }

            
            const result = await response.json();
            if (!result.success) {
                throw new Error(result.error || 'Backend failed to delete the order.');
            }

           
            console.log(`Successfully deleted order ID: ${orderId}`);
            allOrders = allOrders.filter(o => o.model_Id != orderId);
            mainContent.innerHTML = renderOrders(allOrders);
            

        } catch (error) {
            
            console.error("Failed to delete order:", error);
            alert(`Error: Could not delete the order. Please check the console for details.`);
        }

           
            allOrders = allOrders.filter(o => o.model_Id != orderId);
            
        
            mainContent.innerHTML = renderOrders(allOrders);
            alert(`Order ${orderId} has been deleted.`);
        }
    }

    async function loadPage(page) {
        menuItems.forEach(i => i.classList.remove("active"));
        document.querySelector(`.menu li[data-page="${page}"]`).classList.add("active");
        mainContent.innerHTML = "<h2>Loading...</h2>"; 
        if (page === "orders") {
            try {
                if (allOrders.length === 0) {
                    const response = await fetch(`${API_BASE_URL}model_back.php?action=getAdminOrders`);
                    if (!response.ok) throw new Error(`Server error: ${response.status}`);
                    allOrders = await response.json();
                }
                mainContent.innerHTML = renderOrders(allOrders);
            } catch (error) {
                console.error("Failed to fetch orders:", error);
                mainContent.innerHTML = `<div class="header"><h1>Orders</h1></div><p style="color: red;"><b>Error:</b> Could not load orders.</p>`;
            }
        }
    }

    // --- EVENT LISTENERS ---
    
    document.getElementById('ordersTableBody').addEventListener('click', function(e) {
    // Check if an icon inside the "action-icons" cell was clicked
    if (e.target.closest('.action-icons')) {
        const action = e.target.dataset.action;
        const row = e.target.closest('tr');
        if (!action || !row) return;

        const orderId = row.dataset.id;
        
        // Decide what to do based on the icon clicked
        if (action === 'delete') {
            handleDeleteOrder(orderId);
        }

        if (action === 'view') {
            // We will build this functionality in the next step
            showToast('View details functionality is next!', 'success'); 
        }
    }
});

    mainContent.addEventListener('click', (event) => {
        const target = event.target;
        
        // --- NEW: Handle Action Menu Toggle ---
        if (target.classList.contains('action-menu-toggle')) {
            event.stopPropagation(); // Prevents row click from firing
            const menu = target.nextElementSibling;
            
            // Close all other menus before opening a new one
            document.querySelectorAll('.action-menu-dropdown').forEach(m => {
                if (m !== menu) m.classList.remove('visible');
            });

            menu.classList.toggle('visible');
            return;
        }

        // --- NEW: Handle Delete Button Click ---
        if (target.classList.contains('delete-btn')) {
            const orderId = target.dataset.orderId;
            handleDeleteOrder(orderId);
            return;
        }

        if (target.id === 'back-to-orders-btn') {
            mainContent.innerHTML = renderOrders(allOrders);
        } else if (target.id === 'download-images-btn') {
            handleDownloadImages(target.dataset.orderId);
        } else {
            const row = target.closest('tr[data-order-id]');
            if (row) {
                const orderId = row.dataset.orderId;
                const orderToShow = allOrders.find(o => o.model_Id == orderId);
                if (orderToShow) {
                    mainContent.innerHTML = renderOrderDetail(orderToShow);
                }
            }
        }
        
        
        //new code here
        
        if (target.id === 'back-to-orders-btn') {
            mainContent.innerHTML = renderOrders(allOrders);
        } else if (target.id === 'download-images-btn') {
            handleDownloadImages(target.dataset.orderId);
        } 
        // --- ADD THIS NEW CASE ---
        else if (target.id === 'download-text-btn') {
            handleDownloadText(target.dataset.orderId);
        } 
        // --- END NEW CASE ---
        else {
            const row = target.closest('tr[data-order-id]');
            if (row) {
                // ... (rest of the code is unchanged) ...
            }
        }
    });

    // NEW: Close any open menus when clicking elsewhere on the page
    window.addEventListener('click', () => {
        document.querySelectorAll('.action-menu-dropdown').forEach(menu => {
            menu.classList.remove('visible');
        });
    });

    menuItems.forEach(item => {
      item.addEventListener("click", () => loadPage(item.getAttribute("data-page")));
    });

    loadPage("orders");
  </script>
</body>
</html> 