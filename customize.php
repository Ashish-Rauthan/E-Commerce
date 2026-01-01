<?php
include 'header.php';
?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ThreadFusion - Premium T-Shirt Customizer</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');

/* --- Global Styles & Variables --- */
    :root {
        --color-background: #111827;
        --color-panel-bg: rgba(31, 41, 55, 0.7);
        --color-panel-border: rgba(255, 255, 255, 0.1);
        --color-text-primary: #f9fafb;
        --color-text-secondary: #9ca3af;
        --color-accent: #38bdf8;
        --color-accent-hover: #7dd3fc;
        --color-success: #22c55e;
        --color-danger: #ef4444;
        --shadow-medium: 0 15px 35px rgba(0, 0, 0, 0.25);
        --border-radius-main: 16px;
        --border-radius-small: 10px;
        --toolbar-height: 70px;
        --panel-transition: all 0.5s cubic-bezier(0.22, 1, 0.36, 1);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    body {
    /* --- Overriding main site theme for the customizer app --- */
    --color-background: #111827;
    --color-panel-bg: rgba(31, 41, 55, 0.7);
    --color-panel-border: rgba(255, 255, 255, 0.1);
    --color-text-primary: #f9fafb;
    --color-text-secondary: #9ca3af;
    --color-accent: #38bdf8;
    --color-accent-hover: #7dd3fc;
    --color-success: #22c55e;
    --color-danger: #ef4444;
    
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    background-color: var(--color-background);
    color: var(--color-text-primary);
    line-height: 1.6;
    }
    
    .no-select {
    user-select: none; /* Standard syntax */
    -webkit-user-select: none; /* Safari */
    -moz-user-select: none; /* Firefox */
    -ms-user-select: none; /* IE/Edge */
    }
    
    /* --- Animations --- */
    @keyframes fadeIn {
        from { opacity: 0; } to { opacity: 1; }
    }
   
    /* --- Main App Layout --- */
    #main-layout { display: block; opacity: 1; animation: fadeIn 0.8s ease-in-out; }
    #scene-container { position: fixed; top: 0; left: 0; width: 100%; height: 100%; outline: none; }
    #scene-container:active { cursor: grabbing; }

    /* --- UI Elements & Toolbars --- */
    .ui-overlay { position: fixed; z-index: 100; left: 0; padding: 0 2rem; width: 100%; pointer-events: none; }
    .ui-overlay > * { pointer-events: auto; }
    #top-bar { top: 4rem; display: flex; justify-content: space-between; align-items: center; }
    #bottom-toolbar { bottom: 1.5rem; display: flex; justify-content: center; }

    .glass-panel {
        background: var(--color-panel-bg); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
        border: 1px solid var(--color-panel-border); box-shadow: var(--shadow-medium); border-radius: var(--border-radius-main);
    }
    
    #model-switcher { display: flex; gap: 8px; padding: 8px; }
    .model-btn {
        padding: 10px 20px; font-size: 0.9em; font-weight: 600; border: none; background: rgba(255,255,255,0.05);
        color: var(--color-text-secondary); border-radius: var(--border-radius-small); transition: all 0.3s ease; cursor: pointer;
    }
    .model-btn.active { background: var(--color-accent); color: var(--color-background); }
    .model-btn:hover:not(.active) { background: rgba(255,255,255,0.1); color: var(--color-text-primary); }

    #main-controls { display: flex; align-items: center; padding: 8px; gap: 8px; }
    .tool-btn {
        width: 54px; height: 54px; border: none; background: none; color: var(--color-text-secondary);
        border-radius: var(--border-radius-small); display: flex; align-items: center; justify-content: center;
        cursor: pointer; transition: all 0.3s ease; position: relative;
    }
    .tool-btn img { width: 24px; height: 24px; filter: invert(0); transition: all 0.3s ease; }
    .tool-btn:hover img, .tool-btn.active img { filter: invert(0); }
    .tool-btn:hover, .tool-btn.active { background: var(--color-accent); color: var(--color-text-primary); }

    /* --- Floating Panels --- */
    .floating-panel {
        position: fixed; z-index: 90; bottom: calc(var(--toolbar-height) + 2.5rem); left: 50%;
        width: 90%; max-width: 420px; max-height: 50vh;
        transform: translate(-50%, 50px) scale(0.95); opacity: 0;
        transition: var(--panel-transition); pointer-events: none;
        display: flex; flex-direction: column;
    }
    .floating-panel.visible { transform: translate(-50%, 0) scale(1); opacity: 1; pointer-events: auto; }
    .panel-header {
        padding: 1rem 1.5rem; border-bottom: 1px solid var(--color-panel-border);
        display: flex; justify-content: space-between; align-items: center;
    }
    .panel-title { font-size: 1.1em; font-weight: 600; }
    .close-panel-btn {
        background: rgba(255,255,255,0.1); border: none; color: var(--color-text-secondary); font-size: 1.2em;
        line-height: 1; cursor: pointer; transition: all 0.2s ease; width: 32px; height: 32px;
        border-radius: 8px; display: flex; align-items: center; justify-content: center;
    }
    .close-panel-btn:hover {
        transform: scale(1.1); color: var(--color-text-primary); background-color: rgba(255,255,255,0.2);
    }
    .panel-body { padding: 1.5rem; overflow-y: auto; }

    /* --- Form Controls & UI Elements (Shared) --- */
    .control-group { margin-bottom: 1.5rem; }
    label { display: block; margin-bottom: 10px; font-weight: 500; font-size: 0.8em; color: var(--color-text-secondary); text-transform: uppercase; letter-spacing: 0.8px; }
    input, select, button { width: 100%; border-radius: var(--border-radius-small); font-size: 1em; font-family: inherit; transition: all 0.3s ease; box-sizing: border-box; }
    input, select { padding: 12px 16px; border: 1px solid var(--color-panel-border); background: rgba(0,0,0,0.2); color: var(--color-text-primary); }
    input:focus, select:focus { outline: none; border-color: var(--color-accent); box-shadow: 0 0 0 3px rgba(56,189,248,0.2); }
    button { background: var(--color-accent); color: var(--color-background); border: none; cursor: pointer; font-weight: 600; padding: 14px 16px; }
    button:hover { background-color: var(--color-accent-hover); transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.2); }
    .btn-success { background: var(--color-success); color: var(--color-text-primary); }
    input[type="file"] { border: 2px dashed var(--color-panel-border); background-color: rgba(0,0,0,0.2); cursor: pointer; text-align: center; color: var(--color-text-secondary); padding: 2rem 1rem; }
    input[type="file"]:hover { border-color: var(--color-accent); background-color: rgba(0,0,0,0.3); }

    /* Specific Panel Content */
    .color-swatches { display: flex; gap: 1rem; justify-content: center; }
    .swatch { width: 38px; height: 38px; border-radius: 50%; cursor: pointer; border: 3px solid transparent; transition: all 0.3s ease; }
    .swatch:hover { transform: scale(1.1); border-color: rgba(255,255,255,0.5); }
    .swatch.active { border-color: var(--color-accent); transform: scale(1.15); box-shadow: 0 0 10px var(--color-accent); }
    
    .sticker-gallery { display: grid; grid-template-columns: repeat(auto-fill, minmax(65px, 1fr)); gap: 1rem; }
    .sticker-item { width: 100%; padding-bottom: 100%; position: relative; cursor: pointer; border-radius: var(--border-radius-small); overflow: hidden; border: 2px solid transparent; transition: all 0.3s ease; background: rgba(0,0,0,0.2); }
    .sticker-item img { position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; }
    .sticker-item:hover { transform: scale(1.05); border-color: var(--color-accent); }
    .sticker-item--more { display: flex; align-items: center; justify-content: center; font-weight: 600; color: var(--color-text-secondary); border: 2px dashed var(--color-panel-border); aspect-ratio: 1/1; padding-bottom: 0; }
    .sticker-item--more:hover { border-color: var(--color-accent); color: var(--color-text-primary); }
    
    /* --- Price Display Styling --- */

    /* DESKTOP: Fixed panel on the left side */
    @media (min-width: 1025px) {
        #price-details-modal {
            position: fixed;
            z-index: 90;
            top: 50%;
            left: 2rem;
            transform: translateY(-50%);
            width: 100%;
            max-width: 350px;
            display: flex;
            flex-direction: column;
        }
    }

        .price-line { display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; font-size: 0.95em; color: var(--color-text-secondary); border-bottom: 1px solid rgba(255,255,255,0.05); }
    .price-line:last-of-type { border-bottom: none; }
    #price-line-total { font-weight: bold; color: var(--color-text-primary); font-size: 1.1em; padding-top: 1rem; }

    /* --- Transform Controls Bounding Box --- */
    #transform-controls {
    position: absolute;
    z-index: 110;
    border: 1px solid var(--color-accent);
    pointer-events: none;
    transform-origin: center center;
    box-sizing: border-box;
    }

    #transform-controls.hidden {
        display: none;
    }
    
    #transform-controls .handle, #transform-controls .delete-button {
    position: absolute;
    pointer-events: all;
    z-index: 111;
    transform: translate(-50%, -50%); /* Center the handles */
    }
    
    #transform-controls .handle {
        width: 14px;
        height: 14px;
        background-color: white;
        border: 2px solid var(--color-accent);
        border-radius: 50%;
    }
    .handle.corner {
        cursor: nwse-resize; /* Default cursor, will be overridden */
    }
    .handle.corner[data-handle="tl"] { top: -7px; left: -7px; cursor: nwse-resize; }
    .handle.corner[data-handle="tr"] { top: -7px; right: -7px; cursor: nesw-resize; }
    .handle.corner[data-handle="bl"] { bottom: -7px; left: -7px; cursor: nesw-resize; }
    .handle.corner[data-handle="br"] { bottom: -7px; right: -7px; cursor: nwse-resize; }
    
    .handle.edge[data-handle="t"] { top: -7px; left: 50%; transform: translateX(-50%); cursor: ns-resize; }
    .handle.edge[data-handle="b"] { bottom: -7px; left: 50%; transform: translateX(-50%); cursor: ns-resize; }
    .handle.edge[data-handle="l"] { left: -7px; top: 50%; transform: translateY(-50%); cursor: ew-resize; }
    .handle.edge[data-handle="r"] { right: -7px; top: 50%; transform: translateY(-50%); cursor: ew-resize; }
    
    .rotate-line {
        position: absolute;
        bottom: 100%;
        left: 50%;
        width: 1px;
        height: 25px;
        background-color: var(--color-accent);
        transform-origin: bottom center;
    }
    .rotate-handle {
        bottom: calc(100% + 25px);
        left: 50%;
        transform: translate(-50%, 50%);
        cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 4v6h-6"/><path d="M1 20v-6h6"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg>'), auto;
    }
    .delete-button {
        width: 26px;
        height: 26px;
        top: -38px;
        right: -13px; /* Position it next to the rotator line */
        background: var(--color-danger);
        border-radius: 50%;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.2s ease;
    }
    .delete-button:hover {
        transform: scale(1.1);
    }
    .delete-button img {
        width: 14px;
        height: 14px;
        filter: invert(1);
    }

    /* --- Modals (Sticker Library, Layers) --- */
    .side-modal {
        position: fixed; top: 0; right: 0; width: 100%; max-width: 450px; height: 100vh; z-index: 1010;
        transform: translateX(100%); transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
        display: flex; flex-direction: column;
    }
    .side-modal.visible { transform: translateX(0); }
    .sticker-library-search { padding: 1rem 1.5rem; border-bottom: 1px solid var(--color-panel-border); }
    .sticker-library-body { flex-grow: 1; padding: 1.5rem; overflow-y: auto; display: grid; grid-template-columns: repeat(auto-fill, minmax(80px, 1fr)); gap: 1rem; align-content: flex-start; }
    
    #layers-list { list-style: none; padding: 1rem; margin: 0; overflow-y: auto; flex-grow: 1; }
    .layer-item { display: flex; align-items: center; gap: 1rem; padding: 0.75rem; background: rgba(0,0,0,0.2); border-radius: var(--border-radius-small); margin-bottom: 0.5rem; cursor: grab; user-select: none; border: 2px solid transparent; transition: all 0.2s ease; }
    .layer-item.active { border-color: var(--color-accent); background: rgba(56,189,248,0.2); }
    .layer-item .thumbnail { width: 40px; height: 40px; border-radius: 6px; background: rgba(255,255,255,0.05); flex-shrink: 0; padding: 4px; }
    .layer-item .thumbnail img { width: 100%; height: 100%; object-fit: contain; }
    .layer-item .name { flex-grow: 1; font-weight: 500; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .layer-item .handle { font-size: 1.5em; opacity: 0.5; cursor: grab; }
    .layer-item.dragging { opacity: 0.5; background: var(--color-accent); }

    /* --- Scrollbar --- */
    ::-webkit-scrollbar { width: 8px; }
    ::-webkit-scrollbar-track { background: rgba(0,0,0,0.2); border-radius: 4px; }
    ::-webkit-scrollbar-thumb { background: var(--color-accent); border-radius: 4px; }

    /* --- RESPONSIVE STYLES START HERE --- */

    /* DESKTOP (or any wide screen) */
    @media (min-width: 1025px) {
        /* Show the main price panel on the left */
        #price-details-modal {
            position: fixed;
            z-index: 90;
            top: 50%;
            left: 2rem;
            transform: translateY(-50%);
            width: 100%;
            max-width: 350px;
            display: flex;
            flex-direction: column;
        }

        /* HIDE the mobile-only button on desktop */
        #price-btn-mobile {
            display: none;
        }
    }

    /* TOUCH DEVICES (Tablets & Phones) */
    @media (max-width: 1024px) {
        /* HIDE the main price panel on mobile */
        #price-details-modal {
            display: none; /* Hidden by default */
        }

        /* SHOW the mobile-only button in the toolbar */
        #price-btn-mobile {
            display: flex; /* Make it visible */
            width: auto; /* Allow it to be wider than other buttons */
            padding: 0 16px;
            font-weight: 600;
            font-size: 0.9em;
            color: var(--color-text-primary);
        }
        
        /* This is the pop-up panel that appears on mobile when the button is clicked.
           We re-use the .floating-panel styles for consistency. */
        #price-details-modal.visible {
            display: flex; /* This class will be toggled by JavaScript */
            flex-direction: column;
            position: fixed;
            z-index: 90;
            bottom: calc(var(--toolbar-height) + 2.5rem);
            left: 50%;
            width: 90%;
            max-width: 420px;
            /* Use translate for positioning */
            transform: translate(-50%, 0); 
            animation: fadeIn 0.3s ease-out;
            pointer-events: auto;
        }
    }
    
    /* --- MOBILE-SPECIFIC RESPONSIVE STYLES (PHONES) --- */
    @media (max-width: 768px) {
    
        /* --- General UI Adjustments for Small Screens --- */
        .ui-overlay {
            padding: 0 1rem; /* Reduce side padding to give more space */
        }
    
        #top-bar {
            top: 1.5rem; /* Move top bar slightly higher */
        }
    
        #bottom-toolbar {
            bottom: 1rem; /* Move bottom bar slightly higher */
        }
    
        /* Make the side modals (Stickers/Layers) take up more of the screen */
        .side-modal {
            max-width: 95%;
        }
    
        /* --- Transform Controls Bounding Box for Touch --- */
        
        /* Make all handles significantly larger for easier touch interaction */
        #transform-controls .handle {
            width: 28px;
            height: 28px;
            border-width: 3px; /* Make the border thicker to be more visible */
        }
    
        /* Re-center the larger corner handles. The offset is now -14px (half of 28px) */
        .handle.corner[data-handle="tl"] { top: -14px; left: -14px; }
        .handle.corner[data-handle="tr"] { top: -14px; right: -14px; }
        .handle.corner[data-handle="bl"] { bottom: -14px; left: -14px; }
        .handle.corner[data-handle="br"] { bottom: -14px; right: -14px; }
    
        /* IMPORTANT: Hide the edge handles on mobile. 
           This simplifies the interface, reduces clutter, and prevents accidental non-proportional scaling.
           Users can still do proportional scaling with the corner handles, which is more common. */
        #transform-controls .handle.edge {
            display: none;
        }
    
        /* Give the rotation and delete controls more space so they don't overlap with other UI */
        .rotate-line {
            height: 35px; /* Make the line longer to push the handle further away */
        }
    
        /* Adjust the rotate handle to match the new line length */
        .rotate-handle {
            bottom: calc(100% + 35px);
        }
        
        /* Reposition and enlarge the delete button for easier access */
        .delete-button {
            width: 32px;
            height: 32px;
            /* Position it further up and over the top-right corner for a predictable location */
            top: -55px; 
            right: 0px;
            transform: translateX(50%); /* Center it on the corner axis */
        }
    
        .delete-button img {
            width: 18px; /* Make the icon inside a bit bigger too */
            height: 18px;
        }
    }
</style>
</head>
<body>
    
    
<!-- Template Selection Screen has been COMPLETELY REMOVED -->

<!-- Main 3D Customizer UI -->
<div id="main-layout">
    <!-- 3D Model Render Target -->
    <div id="scene-container" tabindex="0"></div>

    <!-- Top Bar UI -->
    <div id="top-bar" class="ui-overlay">
        <div id="model-switcher" class="glass-panel">
            <button class="model-btn active" data-model="./model/crew_neck_tshirt2.glb">Crew-Neck</button>
            <button class="model-btn" data-model="./model/m2.glb">Polo Shirt</button>
        </div>
        <!-- Future buttons like save/load can go here -->
    </div>

    <!-- Bottom Toolbar -->
    <div id="bottom-toolbar" class="ui-overlay">
        <div id="main-controls" class="glass-panel">
            <button class="tool-btn" data-panel="colors-panel" title="Colors"><img src="https://icongr.am/feather/aperture.svg?size=128&color=ffffff" alt="Colors"/></button>
            <button class="tool-btn" data-panel="stickers-panel" title="Stickers"><img src="https://icongr.am/feather/smile.svg?size=128&color=ffffff" alt="Stickers"/></button>
            <button class="tool-btn" data-panel="text-panel" title="Text"><img src="https://icongr.am/feather/type.svg?size=128&color=ffffff" alt="Text"/></button>
            <button id="layers-btn" class="tool-btn" title="Layers"><img src="https://icongr.am/feather/layers.svg?size=128&color=ffffff" alt="Layers"/></button>
            <button id="price-btn-mobile" class="tool-btn"><span id="price-btn-mobile-value">₹0.00</span></button>
        </div>
    </div>

    <!-- Floating Tool Panels -->
    <div id="colors-panel" class="floating-panel glass-panel">
        <header class="panel-header"><h3 class="panel-title">Base Color</h3><button class="close-panel-btn">&times;</button></header>
        <div class="panel-body">
            <div class="color-swatches">
                <div class="swatch active" style="background-color: #ffffff;" data-color="#ffffff"></div>
                <div class="swatch" style="background-color: #2d3748;" data-color="#2d3748"></div>
                <div class="swatch" style="background-color: #e53e3e;" data-color="#e53e3e"></div>
                <div class="swatch" style="background-color: #38a169;" data-color="#38a169"></div>
                <div class="swatch" style="background-color: #3182ce;" data-color="#3182ce"></div>
            </div>
        </div>
    </div>

    <div id="stickers-panel" class="floating-panel glass-panel">
        <header class="panel-header"><h3 class="panel-title">Add Stickers</h3><button class="close-panel-btn">&times;</button></header>
        <div class="panel-body">
            <div class="control-group">
                <label>Add a Sticker (₹20)</label>
                <div class="sticker-gallery">
                    <div class="sticker-item" data-sticker-id="cat"><img src="https://cdn.pixabay.com/photo/2023/03/02/19/40/cat-7826224_1280.png" alt="Cat Sticker" data-name="Cute Cat"></div>
                    <div class="sticker-item" data-sticker-id="panda"><img src="https://cdn.pixabay.com/photo/2023/09/22/15/45/panda-8269335_1280.png" alt="Panda Sticker" data-name="Chilling Panda"></div>
                    <div class="sticker-item" data-sticker-id="duck"><img src="https://cdn.pixabay.com/animation/2024/11/06/02/49/02-49-08-527__480.png" alt="Duck Sticker" data-name="Cool Duck"></div>
                    <div class="sticker-item--more" id="open-sticker-library-btn"><span>More</span></div>
                </div>
            </div>
            <div class="control-group">
                <label>Or Upload Your Own (₹50)</label>
                <input type="file" id="image-upload" accept="image/png, image/jpeg">
            </div>
            <div><button id="but-new">Get My Designs</button></div>
        </div>
    </div>

    <div id="text-panel" class="floating-panel glass-panel">
        <header class="panel-header"><h3 class="panel-title">Add & Style Text</h3><button class="close-panel-btn">&times;</button></header>
        <div class="panel-body">
             <div class="control-group">
                <label for="text-input">Text Content (₹20)</label>
                <input type="text" id="text-input" placeholder="Enter your text...">
                <div style="display: flex; gap: 1rem; margin-top: 1rem;">
                    <select id="font-select" style="flex: 2;">
                        <option>Arial</option><option>Verdana</option><option>Georgia</option><option>Impact</option>
                    </select>
                    <input type="color" id="text-color" value="#000000" style="flex: 1; padding: 5px; height: 50px;">
                </div>
                <button id="add-text-btn" style="margin-top: 1.5rem;">Add Text</button>
            </div>
        </div>
    </div>
    
    <div id="price-details-modal" class="glass-panel" tabindex="0">
                <header class="panel-header"><h3 class="panel-title">Order Summary</h3></header>
                <div class="panel-body">
                    <div class="price-line"><span class="label">Base Price</span><span class="value" id="price-base">₹0.00</span></div>
                    <div class="price-line"><span class="label" id="price-stickers-label">Stickers</span><span class="value" id="price-stickers">₹0.00</span></div>
                    <div class="price-line"><span class="label" id="price-custom-label">Custom Images</span><span class="value" id="price-custom">₹0.00</span></div>
                    <div class="price-line"><span class="label" id="price-text-label">Text Items</span><span class="value" id="price-text">₹0.00</span></div>
                    <div class="price-line" id="price-line-total"><span class="label">Total</span><span class="value" id="price-total-breakdown">₹0.00</span></div>
                    <button id="add-to-cart-btn" class="btn-success" style="margin-top: 1.5rem;">Add to Cart</button>
                </div>
            </div>

</div>

<!-- NEW Bounding Box Transform Controls -->
    <div id="transform-controls" class="hidden">
        <!-- Corner Handles (Proportional Resize) -->
        <div class="handle corner" data-handle="tl"></div>
        <div class="handle corner" data-handle="tr"></div>
        <div class="handle corner" data-handle="bl"></div>
        <div class="handle corner" data-handle="br"></div>
    
        <!-- Edge Handles (Non-Proportional Resize) -->
        <div class="handle edge" data-handle="t"></div>
        <div class="handle edge" data-handle="b"></div>
        <div class="handle edge" data-handle="l"></div>
        <div class="handle edge" data-handle="r"></div>
    
        <!-- Rotation Handle and Delete Button -->
        <div class="rotate-line"></div>
        <div class="handle rotate-handle" data-handle="rotate"></div>
        <div class="delete-button" data-handle="delete" title="Delete">
            <img src="https://icongr.am/feather/trash-2.svg?size=128&color=ffffff" alt="Delete"/>
        </div>
    </div>

<!-- Sticker Library & Layers Modals (Side Panels) -->
<div id="sticker-library-modal" class="side-modal glass-panel">
    <header class="panel-header"><h3 class="panel-title">Sticker Library</h3><button id="close-sticker-library-btn" class="close-panel-btn">&times;</button></header>
    <div class="sticker-library-search"><input type="text" id="sticker-search-input" placeholder="Search stickers..."></div>
    <div class="sticker-library-body">
        <div class="sticker-item" data-sticker-id="astronaut"><img src="https://cdn.pixabay.com/photo/2022/03/10/13/59/astronaut-7059915_1280.png" data-name="Astronaut" alt="Astronaut"></div>
        <div class="sticker-item" data-sticker-id="pizza"><img src="https://cdn.pixabay.com/photo/2024/02/25/18/06/ai-generated-8596340_1280.png" data-name="Pizza Slice" alt="Pizza Slice"></div>
        <div class="sticker-item" data-sticker-id="controller"><img src="https://cdn.pixabay.com/photo/2023/10/08/08/33/game-8301705_1280.png" data-name="Game Controller" alt="Game Controller"></div>
        <div class="sticker-item" data-sticker-id="cactus"><img src="https://cdn.pixabay.com/photo/2018/12/12/20/05/cactus-3871544_1280.png" data-name="Cactus" alt="Cactus"></div>
        <div class="sticker-item" data-sticker-id="ufo"><img src="https://cdn.pixabay.com/photo/2020/04/02/16/22/ufo-4995753_1280.png" data-name="UFO" alt="UFO"></div>
        <div class="sticker-item" data-sticker-id="cool-dog"><img src="https://cdn.pixabay.com/photo/2024/10/11/01/48/ai-generated-9111973_1280.png" data-name="Dolphin" alt="Dolphin"></div>
        <div class="sticker-item" data-sticker-id="unicorn"><img src="https://cdn.pixabay.com/photo/2024/04/07/15/50/unicorn-8681671_1280.png" data-name="Unicorn" alt="Unicorn"></div>
    </div>
</div>

<div id="layers-dialog" class="side-modal glass-panel">
    <header class="panel-header"><h3 class="panel-title">Layers</h3><button id="close-layers-btn" class="close-panel-btn">&times;</button></header>
    <ul id="layers-list"></ul>
</div>


<script type="importmap">
    { "imports": { "three": "https://unpkg.com/three@0.158.0/build/three.module.js", "three/addons/": "https://unpkg.com/three@0.158.0/examples/jsm/" } }
</script>
<script type="module">
    import * as THREE from 'three';
    import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';
    import { OrbitControls } from 'three/addons/controls/OrbitControls.js';
    import { DecalGeometry } from 'three/addons/geometries/DecalGeometry.js';
    import { GLTFExporter } from 'three/addons/exporters/GLTFExporter.js';
    
    function dataURLtoBlob(dataurl) {
        let arr = dataurl.split(','),
            mime = arr[0].match(/:(.*?);/)[1],
            bstr = atob(arr[1]),
            n = bstr.length,
            u8arr = new Uint8Array(n);
        while (n--) {
            u8arr[n] = bstr.charCodeAt(n);
        }
        return new Blob([u8arr], {
            type: mime
        });
    }
    
    class TShirtCustomizer {
         constructor() {
            this.container = document.getElementById('scene-container');
            this.scene = new THREE.Scene();
            this.camera = new THREE.PerspectiveCamera(35, this.container.clientWidth / this.container.clientHeight, 0.1, 1000);
            this.renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, preserveDrawingBuffer: true });
            this.controls = new OrbitControls(this.camera, this.renderer.domElement);
            this.tshirtMesh = null;
            this.initialCameraPosition = new THREE.Vector3(0, 0.2, 5.5);
            this.initialControlsTarget = new THREE.Vector3(0, 0.2, 0);
            this.gltfLoader = new GLTFLoader();
            this.textureLoader = new THREE.TextureLoader();
            this.textureLoader.setCrossOrigin('anonymous');
            this.raycaster = new THREE.Raycaster();
            this.mouse = new THREE.Vector2();
            this.decalMeshes = [];
            this.hittableMeshes = [];
            this.activeDecal = null;
            this.isDragging = false;
            this.currentLoadToken = 0;
            this.prices = { base: 500, sticker: 20, custom: 50, text: 20 };
            this.moveHelper = new THREE.Mesh( new THREE.PlaneGeometry(1, 1), new THREE.MeshBasicMaterial({ color: 0xffffff, transparent: true, opacity: 0.5, side: THREE.DoubleSide, depthTest: false }) );
            this.moveHelper.visible = false;
            this.animate = this.animate.bind(this);
            this.pendingTemplateConfig = null;
            this.transformProxy = new THREE.Mesh(
            new THREE.PlaneGeometry(1, 1),
            new THREE.MeshBasicMaterial({ transparent: true, depthTest: false, side: THREE.DoubleSide })
            );
            this.transformProxy.visible = false;
            this.scene.add(this.transformProxy);
        }

        init() {
            this.setupScene();
            this.setupLights();
            this.setupControls();
            this.loadModel(document.querySelector('.model-btn.active').dataset.model);
            this.setupUIEventListeners();
            this.setupLayersSystem();
            this.updateUI();
            this.animate();
        }
    
        setupScene() { this.camera.position.copy(this.initialCameraPosition); this.renderer.setPixelRatio(window.devicePixelRatio); this.renderer.setSize(this.container.clientWidth, this.container.clientHeight); this.renderer.setClearColor(0x000000, 0); this.container.appendChild(this.renderer.domElement); this.scene.add(this.moveHelper); }
        setupLights() { const hemisphereLight = new THREE.HemisphereLight(0xffffff, 0x404040, 1.2); this.scene.add(hemisphereLight); const mainLight = new THREE.DirectionalLight(0xffffff, 1.5); mainLight.position.set(5, 10, 7.5); this.scene.add(mainLight); const backLight = new THREE.DirectionalLight(0xffffff, 1.0); backLight.position.set(0, 5, -10); this.scene.add(backLight); }
        setupControls() { this.controls.enableDamping = true; this.controls.minDistance = 2.5; this.controls.maxDistance = 6; this.controls.target.copy(this.initialControlsTarget); this.controls.enablePan = false; this.controls.minPolarAngle = Math.PI / 2.8; this.controls.maxPolarAngle = Math.PI / 1.7; }
        
        loadModel(url) {
            const loadToken = ++this.currentLoadToken;
            const oldDecalsData = this.decalMeshes.map(d => ({ ...d.userData }));
            this.gltfLoader.load(url, (gltf) => {
                if (loadToken !== this.currentLoadToken) return;
                if (this.tshirtMesh) this.scene.remove(this.tshirtMesh);
                this.decalMeshes.forEach(d => this.deleteDecal(d, false));
                this.decalMeshes = [];
                this.hittableMeshes = [];
                this.tshirtMesh = gltf.scene.getObjectByProperty('isMesh', true);
                if (!this.tshirtMesh) return;
                this.tshirtMesh.material = new THREE.MeshStandardMaterial({ color: new THREE.Color(document.querySelector('.swatch.active')?.dataset.color || '#ffffff'), metalness: 0.1, roughness: 0.8, side: THREE.DoubleSide });
                const box = new THREE.Box3().setFromObject(this.tshirtMesh);
                const scale = 2.5 / box.getSize(new THREE.Vector3()).y;
                this.tshirtMesh.scale.setScalar(scale);
                const center = box.getCenter(new THREE.Vector3());
                this.tshirtMesh.position.sub(center.multiplyScalar(scale));
                this.scene.add(this.tshirtMesh);
                if (this.pendingTemplateConfig) {
                    this.applyTemplate(this.pendingTemplateConfig);
                    this.pendingTemplateConfig = null;
                } else {
                    oldDecalsData.reverse().forEach(data => {
                        this.createNewDecal(data.type, data.textureSrc, data.name, data.stickerId, false, data.position, data.orientation, data.size.y, data.textStyle);
                    });
                }
            });
        }

        async applyTemplate(config) {
            if (!config || !config.decals) return;
            const colorSwatch = document.querySelector(`.swatch[data-color="${config.shirtColor}"]`);
            if (colorSwatch) { colorSwatch.click(); }
            for (const decalInfo of config.decals) {
                const position = decalInfo.position ? new THREE.Vector3(decalInfo.position.x, decalInfo.position.y, decalInfo.position.z) : null;
                const orientation = decalInfo.orientation ? new THREE.Euler(decalInfo.orientation.x, decalInfo.orientation.y, decalInfo.orientation.z) : null;
                const size = decalInfo.size ? decalInfo.size.y : null;
                if (decalInfo.type === 'Text') {
                    const textTexture = this.createTextTexture(decalInfo.src, decalInfo.textStyle);
                    this.createNewDecal('Text', textTexture.image.toDataURL(), decalInfo.name, null, false, position, orientation, size, decalInfo.textStyle);
                } else {
                    const texture = await this.loadTexture(decalInfo.src);
                    this.createNewDecal(decalInfo.type, texture, decalInfo.name, decalInfo.stickerId, false, position, orientation, size);
                }
            }
        }
        
        loadTexture(url) {
            return new Promise((resolve) => {
                this.textureLoader.load(url, (texture) => { resolve(texture); });
            });
        }

        createNewDecal(type, srcOrTexture, name, stickerId = null, isNew = true, position = null, orientation = null, sizeOverride = null, textStyle = null) {
            const initialYSize = sizeOverride || ((type === 'Text') ? 0.25 : 0.5);
            const decalSize = new THREE.Vector3(initialYSize, initialYSize, 1.0);
            if (!position) {
                const centerRaycaster = new THREE.Raycaster();
                centerRaycaster.setFromCamera({ x: 0, y: 0 }, this.camera);
                const intersection = this.getFrontFaceIntersection(centerRaycaster);
                position = intersection ? intersection.point : new THREE.Vector3(0, 0.15, 0.5);
            }
            if (!orientation) {
                orientation = new THREE.Euler();
                const direction = position.clone().normalize();
                const rayOrigin = direction.clone().multiplyScalar(10);
                const raycaster = new THREE.Raycaster(rayOrigin, direction.negate());
                const intersects = raycaster.intersectObject(this.tshirtMesh);
                if (intersects.length > 0) {
                    orientation.setFromRotationMatrix(new THREE.Matrix4().lookAt(intersects[0].point, intersects[0].point.clone().add(intersects[0].face.normal), this.camera.up));
                }
            }
            const decalData = { id: Date.now() + Math.random(), name, type, isNew, position, orientation, size: decalSize, stickerId };
            if (type === 'Text') {
                decalData.textStyle = textStyle;
                decalData.textureSrc = srcOrTexture;
            }
            if (srcOrTexture instanceof THREE.Texture) {
                decalData.textureSrc = srcOrTexture.image.src;
                this.placeDecal(decalData, srcOrTexture);
            } else {
                if (type !== 'Text') decalData.textureSrc = srcOrTexture;
                this.textureLoader.load(srcOrTexture, (texture) => { this.placeDecal(decalData, texture); });
            }
        }

        placeDecal(decalData, texture) {
            texture.repeat.x = -1; 
            texture.wrapS = THREE.RepeatWrapping;
            texture.colorSpace = THREE.SRGBColorSpace;
            texture.anisotropy = this.renderer.capabilities.getMaxAnisotropy();
            
            const aspectRatio = texture.image.width / texture.image.height;
            decalData.size.x = decalData.size.y * aspectRatio;
            
            const visibleMaterial = new THREE.MeshStandardMaterial({ map: texture, transparent: true, depthTest: true, depthWrite: false, polygonOffset: true, roughness: 0.6 });
            const visibleDecal = new THREE.Mesh(new DecalGeometry(this.tshirtMesh, decalData.position, decalData.orientation, decalData.size), visibleMaterial);
            visibleDecal.userData = { ...decalData, material: visibleMaterial };
            
            const hitboxSize = new THREE.Vector3(
                decalData.size.x + 0.05, 
                decalData.size.y + 0.05, 
                decalData.size.z * 10
            );
            const hitboxMaterial = new THREE.MeshBasicMaterial({ transparent: true, opacity: 0, depthWrite: false, depthTest: false });
            const hitboxDecal = new THREE.Mesh(new DecalGeometry(this.tshirtMesh, decalData.position, decalData.orientation, hitboxSize), hitboxMaterial);
            
            visibleDecal.userData.hitbox = hitboxDecal;
            hitboxDecal.userData.visibleDecal = visibleDecal;
            
            this.decalMeshes.unshift(visibleDecal);
            this.hittableMeshes.unshift(hitboxDecal);
            this.scene.add(visibleDecal);
            this.scene.add(hitboxDecal);
            
            this.reprojectDecal(visibleDecal);
            if (decalData.isNew) { this.selectDecal(visibleDecal); } else { this.updateUI(); }
            this.updateDecalRenderOrder();
        }

        onPointerDown(event) {
            this.updateMouseCoords(event);
            this.raycaster.setFromCamera(this.mouse, this.camera);
            if (!this.tshirtMesh) return;
            const intersects = this.raycaster.intersectObjects([this.tshirtMesh, ...this.hittableMeshes], false);
            if (intersects.length > 0 && this.hittableMeshes.includes(intersects[0].object)) {
                const topHit = intersects[0];
                const visibleDecal = topHit.object.userData.visibleDecal;
                this.selectDecal(visibleDecal);
                this.moveHelper.position.copy(topHit.point);
                this.moveHelper.rotation.copy(this.activeDecal.userData.orientation); 
                this.moveHelper.scale.set(this.activeDecal.userData.size.x, this.activeDecal.userData.size.y, 1);
                this.moveHelper.material.map = this.activeDecal.userData.material.map;
                this.moveHelper.material.needsUpdate = true;
                this.moveHelper.visible = true;
                this.activeDecal.visible = false;
                this.isDragging = true;
                this.controls.enabled = false;
            } else {
                this.deselectDecal();
            }
        }
        
        onPointerMove(event) {
            if (!this.isDragging || !this.activeDecal) return;
            this.updateMouseCoords(event);
            this.raycaster.setFromCamera(this.mouse, this.camera);
            const intersection = this.getFrontFaceIntersection(this.raycaster);
            if (intersection) {
                this.moveHelper.position.copy(intersection.point);
                const matrix = new THREE.Matrix4().lookAt(intersection.point, intersection.point.clone().add(intersection.face.normal), this.camera.up);
                const newSurfaceRotation = new THREE.Euler().setFromRotationMatrix(matrix);
                this.moveHelper.rotation.x = newSurfaceRotation.x;
                this.moveHelper.rotation.y = newSurfaceRotation.y;
            }
        }
        
        onPointerUp() { 
            if (this.isDragging && this.activeDecal) { 
                this.activeDecal.userData.position.copy(this.moveHelper.position); 
                this.activeDecal.userData.orientation.copy(this.moveHelper.rotation); 
                this.reprojectDecal(this.activeDecal); 
                this.activeDecal.visible = true; 
                this.selectDecal(this.activeDecal); 
            } 
            this.moveHelper.visible = false; 
            this.isDragging = false; 
            this.controls.enabled = true; 
        }

        reorderDecals(newOrderedIds) { const decalMap = new Map(this.decalMeshes.map(d => [d.userData.id, d])); this.decalMeshes = newOrderedIds.map(id => decalMap.get(id)); this.hittableMeshes = this.decalMeshes.map(d => d.userData.hitbox); this.updateDecalRenderOrder(); this.updateUI(); }
        updateDecalRenderOrder() { const total = this.decalMeshes.length; this.decalMeshes.forEach((decal, index) => { decal.renderOrder = total - index; decal.material.polygonOffsetFactor = -(index + 1) * 2; if(decal.userData.hitbox) decal.userData.hitbox.renderOrder = total - index; }); }
        deleteDecal(decalToDelete, update = true) { if (!decalToDelete) return; if (decalToDelete.userData.hitbox) { this.scene.remove(decalToDelete.userData.hitbox); decalToDelete.userData.hitbox.geometry.dispose(); decalToDelete.userData.hitbox.material.dispose(); } this.scene.remove(decalToDelete); decalToDelete.geometry.dispose(); decalToDelete.material.map?.dispose(); decalToDelete.material.dispose(); if (update) { this.decalMeshes = this.decalMeshes.filter(d => d.userData.id !== decalToDelete.userData.id); this.hittableMeshes = this.hittableMeshes.filter(h => h.userData.visibleDecal.userData.id !== decalToDelete.userData.id); this.updateDecalRenderOrder(); this.updateUI(); } }
        deleteSelectedDecal() { if (!this.activeDecal) return; const decalToDelete = this.activeDecal; this.deselectDecal(); this.deleteDecal(decalToDelete, true); }
        selectDecal(decal) { if (this.activeDecal === decal) return; this.activeDecal = decal; this.updateUI(); }
        deselectDecal() { if (!this.activeDecal) return; this.activeDecal = null; this.updateUI(); }
        setupLayersSystem() { const dialog = document.getElementById('layers-dialog'); const openBtn = document.getElementById('layers-btn'); const closeBtn = document.getElementById('close-layers-btn'); const list = document.getElementById('layers-list'); let draggedItem = null; openBtn.addEventListener('click', () => dialog.classList.toggle('visible')); closeBtn.addEventListener('click', () => dialog.classList.remove('visible')); list.addEventListener('dragstart', e => { draggedItem = e.target.closest('.layer-item'); setTimeout(() => draggedItem.classList.add('dragging'), 0); }); list.addEventListener('dragend', () => { if(draggedItem) draggedItem.classList.remove('dragging'); draggedItem = null; }); list.addEventListener('dragover', e => { e.preventDefault(); const afterElement = this.getDragAfterElement(list, e.clientY); const currentDraggable = document.querySelector('.dragging'); if (!currentDraggable) return; if (afterElement == null) list.appendChild(currentDraggable); else list.insertBefore(currentDraggable, afterElement); }); list.addEventListener('drop', e => { e.preventDefault(); const newOrderedIds = Array.from(list.querySelectorAll('.layer-item')).map(item => parseFloat(item.dataset.id)); this.reorderDecals(newOrderedIds); }); }
        getDragAfterElement(container, y) { const draggableElements = [...container.querySelectorAll('.layer-item:not(.dragging)')]; return draggableElements.reduce((closest, child) => { const box = child.getBoundingClientRect(); const offset = y - box.top - box.height / 2; if (offset < 0 && offset > closest.offset) return { offset: offset, element: child }; else return closest; }, { offset: Number.NEGATIVE_INFINITY }).element; }
        calculatePrice() { let stickerCount = 0, customCount = 0, textCount = 0; this.decalMeshes.forEach(decal => { if (decal.userData.type === 'Text') textCount++; else if (decal.userData.type === 'Custom') customCount++; else if (decal.userData.type === 'Image') stickerCount++; }); const stickerCost = stickerCount * this.prices.sticker; const customCost = customCount * this.prices.custom; const textCost = textCount * this.prices.text; const total = this.prices.base + stickerCost + customCost + textCost; return { base: this.prices.base, stickerCost, stickerCount, customCost, customCount, textCost, textCount, total }; }
        createTextTexture(text, style) { const canvas = document.createElement('canvas'); const context = canvas.getContext('2d'); const fontSize = 96; const font = `${style.isItalic ? 'italic ' : ''}${style.isBold ? 'bold ' : ''}${fontSize}px ${style.fontFamily || 'Arial'}`; context.font = font; const maxWidth = 800, lineHeight = 110, words = text.split(' '), lines = []; let line = ''; for(let n=0; n < words.length; n++) { const testLine = line + words[n] + ' '; if (context.measureText(testLine).width > maxWidth && n > 0) { lines.push(line); line = words[n] + ' '; } else { line = testLine; } } lines.push(line); let maxLineWidth = 0; lines.forEach(l => { if (context.measureText(l).width > maxLineWidth) maxLineWidth = context.measureText(l).width; }); canvas.width = maxLineWidth + 40; canvas.height = lines.length * lineHeight; context.font = font; context.fillStyle = style.color || '#000000'; context.textAlign = 'center'; context.textBaseline = 'middle'; const startY = (canvas.height / 2) - ((lines.length - 1) * lineHeight) / 2; for(let i=0; i < lines.length; i++) { context.fillText(lines[i], canvas.width / 2, startY + (i * lineHeight)); } return new THREE.CanvasTexture(canvas); }
        
        // --- START BUG FIX: Ensure hitbox stays large after reprojection ---
        reprojectDecal(decal) {
            if (!decal || !this.tshirtMesh) return;
            const { position, orientation, size, hitbox } = decal.userData;
            decal.geometry.dispose();
            decal.geometry = new DecalGeometry(this.tshirtMesh, position, orientation, size);
            if (hitbox) {
                hitbox.geometry.dispose();
                const hitboxSize = new THREE.Vector3(
                    size.x + 0.05,
                    size.y + 0.05,
                    size.z * 10
                );
                hitbox.geometry = new DecalGeometry(this.tshirtMesh, position, orientation, hitboxSize);
            }
        }
        // --- END BUG FIX ---

        getFrontFaceIntersection(raycaster) { if (!this.tshirtMesh) return null; const intersects = raycaster.intersectObject(this.tshirtMesh); for (const intersect of intersects) { const normal = intersect.face.normal.clone(); normal.transformDirection(this.tshirtMesh.matrixWorld); if (normal.dot(raycaster.ray.direction) < 0) return intersect; } return null; }
        onWindowResize() { this.camera.aspect = this.container.clientWidth / this.container.clientHeight; this.camera.updateProjectionMatrix(); this.renderer.setSize(this.container.clientWidth, this.container.clientHeight); }
        updateMouseCoords(event) { const rect = this.renderer.domElement.getBoundingClientRect(); this.mouse.x = ((event.clientX - rect.left) / rect.width) * 2 - 1; this.mouse.y = -((event.clientY - rect.top) / rect.height) * 2 + 1; }

        clearDesign() { this.deselectDecal(); [...this.decalMeshes].forEach(d => this.deleteDecal(d, false)); this.decalMeshes = []; this.hittableMeshes = []; this.updateUI(); }
        loadDesign(designData) { console.log("Applying loaded design data:", designData); this.clearDesign(); const colorSwatch = document.querySelector(`.swatch[data-color="${designData.baseColor}"]`); if (colorSwatch) { colorSwatch.click(); } const currentModel = document.querySelector('.model-btn.active').dataset.model; if (currentModel !== designData.baseModel) { const modelBtn = document.querySelector(`.model-btn[data-model="${designData.baseModel}"]`); if (modelBtn) { this.pendingTemplateConfig = designData; modelBtn.click(); return; } } designData.decals.forEach(decalInfo => { const position = new THREE.Vector3(decalInfo.position.x, decalInfo.position.y, decalInfo.position.z); const orientation = new THREE.Euler(decalInfo.orientation.x, decalInfo.orientation.y, decalInfo.orientation.z, decalInfo.orientation.order); const sizeOverride = decalInfo.size.y; if (decalInfo.type === 'Text') { const textTexture = this.createTextTexture(decalInfo.source, decalInfo.textStyle); this.createNewDecal('Text', textTexture.image.toDataURL(), decalInfo.name, null, false, position, orientation, sizeOverride); } else { this.createNewDecal(decalInfo.type, decalInfo.source, decalInfo.name, decalInfo.stickerId, false, position, orientation, sizeOverride); } }); }

        animate() { requestAnimationFrame(this.animate); this.controls.update(); this.updateTransformControlsUI(); this.renderer.render(this.scene, this.camera); }

        closeAllToolPanels() {
            document.querySelectorAll('.floating-panel').forEach(p => p.classList.remove('visible'));
            document.querySelectorAll('#main-controls .tool-btn').forEach(b => b.classList.remove('active'));
        }

        setupUIEventListeners() {
            this.container.addEventListener('pointerdown', (e) => this.onPointerDown(e));
            this.container.addEventListener('pointermove', (e) => this.onPointerMove(e));
            this.container.addEventListener('pointerup', (e) => this.onPointerUp());
            window.addEventListener('resize', () => this.onWindowResize());

            const toolBtns = document.querySelectorAll('.tool-btn');
            toolBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const targetPanelId = btn.dataset.panel;
                    if (!targetPanelId) return;
                    const currentlyActive = btn.classList.contains('active');
                    this.closeAllToolPanels();
                    if (!currentlyActive) {
                        btn.classList.add('active');
                        document.getElementById(targetPanelId).classList.add('visible');
                    }
                });
            });
            
            document.querySelectorAll('.close-panel-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.currentTarget.closest('.floating-panel, .side-modal').classList.remove('visible');
                    document.querySelectorAll('#main-controls .tool-btn').forEach(b => b.classList.remove('active'));
                });
            });

            const mobilePriceBtn = document.getElementById('price-btn-mobile');
            const priceModal = document.getElementById('price-details-modal');
            mobilePriceBtn.addEventListener('click', (e) => { this.closeAllToolPanels(); priceModal.classList.toggle('visible'); e.stopPropagation(); });
            document.addEventListener('click', (e) => { if (priceModal.classList.contains('visible') && !priceModal.contains(e.target) && e.target !== mobilePriceBtn) { priceModal.classList.remove('visible'); } });
            
            document.getElementById("add-to-cart-btn").addEventListener("click", () => { if (window.customizer) { window.customizer.addDesignToCart(); } else { console.error("Customizer not initialized."); } });
            
            document.querySelectorAll('.model-btn').forEach(btn => btn.addEventListener('click', () => { if (btn.classList.contains('active')) return; document.querySelectorAll('.model-btn').forEach(b => b.classList.remove('active')); btn.classList.add('active'); this.loadModel(btn.dataset.model); }));
            document.querySelectorAll('.swatch').forEach(sw => sw.addEventListener('click', e => { if(this.tshirtMesh) this.tshirtMesh.material.color.set(e.target.dataset.color); document.querySelectorAll('.swatch').forEach(s => s.classList.remove('active')); e.target.classList.add('active'); this.updatePriceDisplay(); }));
            document.querySelectorAll('#stickers-panel .sticker-gallery .sticker-item:not(.sticker-item--more)').forEach(s => s.addEventListener('click', e => { const stickerEl = e.currentTarget; this.createNewDecal('Image', stickerEl.querySelector('img').src, stickerEl.querySelector('img').dataset.name, stickerEl.dataset.stickerId, true); this.closeAllToolPanels(); }));
            
            document.getElementById('image-upload').addEventListener('change', e => {
                const file = e.target.files[0]; if (!file) return; const formData = new FormData(); formData.append('action', 'uploadImage'); formData.append('customImage', file);
                fetch('https://lightpink-dragonfly-628120.hostingersite.com/model_back.php', { method: 'POST', body: formData })
                .then(response => response.json()).then(data => {
                    if (data.success && data.url) { this.createNewDecal('Custom', data.url, 'Custom Image', null, true); this.closeAllToolPanels(); } 
                    else { alert("Sorry, there was an error uploading your image: " + data.error); }
                }).catch(error => { alert("A network error occurred while uploading the image."); }).finally(() => { e.target.value = ''; });
            });
            document.getElementById("but-new").addEventListener("click",(event)=>{ let designVal=1234; fetch(`http://localhost/pro/helo.php?action=getModel&id=${designVal}`).then(res => res.json()).then(result => { if (window.customizer) { window.customizer.loadDesign(result); } else { console.error("Customizer object not found."); } }).catch(error => console.error("Fetch error:", error)); });
            
           document.getElementById('add-text-btn').addEventListener('click', () => { 
                const textTexture = this.createTextTexture(textInput.value, style); this.createNewDecal('Text', textTexture.image.toDataURL(), textInput.value, null, true, null, null, null, style); textInput.value = ''; this.closeAllToolPanels();
            });
            
            const stickerModal = document.getElementById('sticker-library-modal');
            document.getElementById('open-sticker-library-btn').addEventListener('click', () => stickerModal.classList.add('visible'));
            document.getElementById('close-sticker-library-btn').addEventListener('click', () => stickerModal.classList.remove('visible'));
            document.querySelector('#sticker-library-modal .sticker-library-body').addEventListener('click', (e) => { const stickerItem = e.target.closest('.sticker-item'); if (!stickerItem) return; const img = stickerItem.querySelector('img'); this.createNewDecal('Image', img.src, img.dataset.name, stickerItem.dataset.stickerId, true); stickerModal.classList.remove('visible'); this.closeAllToolPanels(); });
            document.getElementById('sticker-search-input').addEventListener('input', (e) => { const searchTerm = e.target.value.toLowerCase().trim(); document.querySelectorAll('#sticker-library-modal .sticker-library-body .sticker-item').forEach(item => { const stickerName = item.querySelector('img').dataset.name.toLowerCase(); item.style.display = stickerName.includes(searchTerm) ? 'block' : 'none'; }); });
            
                        // ... (keep the code for panels, modals, etc. the same) ...

            // --- START: THIS IS THE CORRECTED AND FINAL BLOCK TO PASTE IN ---
            const transformControls = document.getElementById('transform-controls');
            let isTransforming = false, activeHandle = null, startMouse = new THREE.Vector2(), initialDecalState = {};
            
            const onTransformEnd = () => {
                // BUG FIX: Remove the text selection prevention class from the body
                document.body.classList.remove('no-select');
                
                if (!isTransforming) return;
                
                isTransforming = false;
                activeHandle = null;

                if (this.activeDecal) {
                    this.transformProxy.visible = false;
                    this.reprojectDecal(this.activeDecal);
                    this.activeDecal.visible = true;
                    this.updateTransformControlsUI();
                }
                
                // BUG FIX: Remove the event listeners from the WINDOW object
                window.removeEventListener('pointermove', onTransformMove);
                window.removeEventListener('pointerup', onTransformEnd);
            };
            
            const onTransformMove = (e) => {
                if (!isTransforming || !this.activeDecal) return;

                const decalData = this.activeDecal.userData;
                const sensitivity = 0.002;
                const moveVec = new THREE.Vector2(e.clientX - startMouse.x, e.clientY - startMouse.y);

                switch (activeHandle) {
                    case 'br': case 'tl': case 'tr': case 'bl': {
                        const currentMouse = new THREE.Vector2(e.clientX, e.clientY);
                        const newDist = currentMouse.distanceTo(initialDecalState.screenCenter);
                        const scaleRatio = newDist / initialDecalState.startDist;
                        const newSizeY = Math.max(0.05, initialDecalState.size.y * scaleRatio);
                        decalData.size.y = newSizeY;
                        decalData.size.x = newSizeY * initialDecalState.aspectRatio;
                        break;
                    }
                    case 'r': { const change = moveVec.dot(initialDecalState.rightVec); decalData.size.x = Math.max(0.05, initialDecalState.size.x + change * sensitivity); break; }
                    case 'l': { const change = moveVec.dot(initialDecalState.rightVec); decalData.size.x = Math.max(0.05, initialDecalState.size.x - change * sensitivity); break; }
                    case 't': { const change = moveVec.dot(initialDecalState.upVec); decalData.size.y = Math.max(0.05, initialDecalState.size.y - change * sensitivity); break; }
                    case 'b': { const change = moveVec.dot(initialDecalState.upVec); decalData.size.y = Math.max(0.05, initialDecalState.size.y + change * sensitivity); break; }
                    case 'rotate': {
                        const startAngle = Math.atan2(startMouse.y - initialDecalState.screenCenter.y, startMouse.x - initialDecalState.screenCenter.x);
                        const currentAngle = Math.atan2(e.clientY - initialDecalState.screenCenter.y, e.clientX - initialDecalState.screenCenter.x);
                        const angleDelta = currentAngle - startAngle;
                        decalData.orientation.z = initialDecalState.orientation.z + angleDelta;
                        break;
                    }
                }
                this.transformProxy.scale.set(decalData.size.x, decalData.size.y, 1);
                this.transformProxy.quaternion.setFromEuler(decalData.orientation);
                this.transformProxy.position.copy(decalData.position);
                
                this.updateTransformControlsUI();
            };
            
            transformControls.addEventListener('pointerdown', (e) => {
                e.stopPropagation();
                const handleElement = e.target.closest('[data-handle]');
                if (handleElement && this.activeDecal) { // Check for activeDecal
                    const handle = handleElement.dataset.handle;
                    if (handle === 'delete') { this.deleteSelectedDecal(); return; }
                    
                    // BUG FIX: Add the no-select class to the body to prevent text selection
                    document.body.classList.add('no-select');

                    isTransforming = true;
                    activeHandle = handle;
                    startMouse.set(e.clientX, e.clientY);
                    
                    const decalData = this.activeDecal.userData;
                    
                    this.transformProxy.material.map = this.activeDecal.material.map;
                    this.transformProxy.material.needsUpdate = true;
                    this.transformProxy.scale.set(decalData.size.x, decalData.size.y, 1);
                    this.transformProxy.quaternion.setFromEuler(decalData.orientation);
                    this.transformProxy.position.copy(decalData.position);
                    
                    this.activeDecal.visible = false;
                    this.transformProxy.visible = true;

                    const centerScreen = decalData.position.clone().project(this.camera);
                    const screenCenterVec = new THREE.Vector2((centerScreen.x * 0.5 + 0.5) * this.container.clientWidth, (-centerScreen.y * 0.5 + 0.5) * this.container.clientHeight);
                    const transform = document.getElementById('transform-controls').style.transform;
                    const angleMatch = transform.match(/rotate\(([^)]+)\)/);
                    const screenAngle = angleMatch ? parseFloat(angleMatch[1]) : 0;
                    
                    initialDecalState = {
                        size: decalData.size.clone(),
                        orientation: decalData.orientation.clone(),
                        aspectRatio: decalData.size.x / decalData.size.y,
                        screenCenter: screenCenterVec,
                        startDist: new THREE.Vector2(e.clientX, e.clientY).distanceTo(screenCenterVec),
                        rightVec: new THREE.Vector2(Math.cos(screenAngle), Math.sin(screenAngle)),
                        upVec: new THREE.Vector2(-Math.sin(screenAngle), Math.cos(screenAngle))
                    };
                    
                    // BUG FIX: Attach event listeners to the WINDOW, not the canvas
                    window.addEventListener('pointermove', onTransformMove);
                    window.addEventListener('pointerup', onTransformEnd);
                }
            });
            // --- END: REPLACEMENT BLOCK ---
        }

        updateUI() { this.updateLayersDialog(); this.updateTransformControlsUI(); this.updatePriceDisplay(); }

        updateLayersDialog() {
            const container = document.getElementById('layers-list'); container.innerHTML = '';
            if (this.decalMeshes.length === 0) { container.innerHTML = '<div style="text-align: center; padding: 40px 0; color: var(--color-text-secondary); font-style: italic;">No layers yet.</div>'; return; }
            this.decalMeshes.forEach(decal => {
                const item = document.createElement('li'); item.className = 'layer-item'; item.dataset.id = decal.userData.id; item.draggable = true;
                if (this.activeDecal?.userData.id === decal.userData.id) item.classList.add('active');
                item.innerHTML = ` <div class="thumbnail"><img src="${decal.userData.textureSrc}" alt="thumb"></div> <span class="name">${decal.userData.name}</span><span class="handle">⠿</span>`;
                item.addEventListener('click', () => this.selectDecal(decal));
                container.appendChild(item);
            });
        }
        
        //new code HERE
                // --- NEW: Function specifically for building the Crew-Neck model ---
        async constructCrewNeckModel(baseMesh, decals, baseColor) {
            // This function contains the logic that is known to work for the Crew-Neck.
            console.log("Constructing final Crew-Neck model...");
            return this.bakeDecalsAndExport(baseMesh, decals, baseColor);
        }

        // --- NEW: Function specifically for building the Polo Shirt model ---
                // --- NEW: Export function for models with bad UV maps (like the Polo Shirt) ---
               // --- CORRECTED: Export function for models with bad UV maps (like the Polo Shirt) ---
               // --- THE DEFINITIVE SOLUTION: Inflating the Conforming Geometry ---
               // --- THE FINAL ROBUST SOLUTION: Manually Copying Geometry Data ---
        async exportWithLiveDecals(baseMesh, decals) {
            console.log("Reconstructing model with UV coordinates to ensure textures are visible...");
            
            const exportGroup = new THREE.Group();

            const shirtClone = baseMesh.clone();
            shirtClone.material = new THREE.MeshStandardMaterial({
                color: baseMesh.material.color,
                roughness: baseMesh.material.roughness,
                metalness: baseMesh.material.metalness
            });
            exportGroup.add(shirtClone);

            decals.forEach(decalMesh => {
                const exportMaterial = new THREE.MeshStandardMaterial({
                    map: decalMesh.material.map,
                    transparent: true,
                    side: THREE.DoubleSide,
                    depthWrite: false,
                    roughness: 0.8
                });

                // 1. Create a SAFE, modifiable copy of the decal's geometry data
                const inflatedGeometry = new THREE.BufferGeometry();
                inflatedGeometry.setAttribute(
                    'position', 
                    decalMesh.geometry.attributes.position.clone()
                );
                inflatedGeometry.setAttribute(
                    'normal', 
                    decalMesh.geometry.attributes.normal.clone()
                );

                // 2. THE CRITICAL FIX: We must also copy the UV texture coordinates.
                //    Without this line, the renderer doesn't know how to display the texture.
                inflatedGeometry.setAttribute(
                    'uv',
                    decalMesh.geometry.attributes.uv.clone()
                );
                // --- END OF FIX ---

                const positions = inflatedGeometry.attributes.position;
                const normals = inflatedGeometry.attributes.normal;
                const pushOutDistance = 0.003;

                for (let i = 0; i < positions.count; i++) {
                    const normal = new THREE.Vector3().fromBufferAttribute(normals, i);
                    const position = new THREE.Vector3().fromBufferAttribute(positions, i);
                    position.add(normal.multiplyScalar(pushOutDistance));
                    positions.setXYZ(i, position.x, position.y, position.z);
                }

                const finalMesh = new THREE.Mesh(inflatedGeometry, exportMaterial);
                
                finalMesh.position.copy(decalMesh.position);
                finalMesh.quaternion.copy(decalMesh.quaternion);
                finalMesh.scale.copy(decalMesh.scale);

                exportGroup.add(finalMesh);
            });
            
            const exporter = new GLTFExporter();
            const options = { binary: true, trs: true, onlyVisible: true };
            const glbData = await new Promise((resolve, reject) => {
                exporter.parse(exportGroup, resolve, (err) => reject(err), options);
            });

            return new Blob([glbData], { type: 'model/gltf-binary' });
        }
        // --- MODIFIED: The Polo Shirt model now calls the new export function ---
        async constructPoloShirtModel(baseMesh, decals, baseColor) {
            console.log("Constructing final Polo Shirt model using live decal method.");
            // This bypasses the problematic UV-baking process entirely for this model.
            return this.exportWithLiveDecals(baseMesh, decals);
        }
       

        // --- NEW: Generic decal baking and exporting utility function ---
        async bakeDecalsAndExport(baseMesh, decals) {
            const loadingPromises = decals.map(decalMesh => {
                return new Promise((resolve, reject) => {
                    const data = decalMesh.userData;
                    if (data.type === 'Text') {
                        const textTexture = this.createTextTexture(data.name, data.textStyle);
                        resolve({ image: textTexture.image, data: data });
                        return;
                    }
                    const texture = decalMesh.material.map;
                    if (!texture || !texture.image || !texture.image.src) {
                        return reject(new Error('Decal is missing a valid texture source.'));
                    }
                    const image = new Image();
                    image.crossOrigin = 'anonymous';
                    image.onload = () => resolve({ image: image, data: data });
                    image.onerror = () => reject(new Error(`Failed to load image: ${texture.image.src}`));
                    image.src = texture.image.src;
                });
            });

            const loadedDecals = await Promise.all(loadingPromises);
            const exportModel = baseMesh.clone();
            exportModel.geometry = baseMesh.geometry.clone();

            const textureSize = 2048;
            const canvas = document.createElement('canvas');
            canvas.width = textureSize;
            canvas.height = textureSize;
            const context = canvas.getContext('2d');
            context.imageSmoothingEnabled = true;
            context.imageSmoothingQuality = 'high';

            context.fillStyle = baseMesh.material.color.getStyle();
            context.fillRect(0, 0, textureSize, textureSize);

            const localRaycaster = new THREE.Raycaster();
            function getUvAtPoint(origin, normal, mesh) {
                const direction = normal.clone().negate();
                const rayOrigin = origin.clone().add(normal.clone().multiplyScalar(0.1));
                localRaycaster.set(rayOrigin, direction);
                const intersects = localRaycaster.intersectObject(mesh, false);
                return (intersects.length > 0 && intersects[0].uv) ? intersects[0].uv : null;
            }

            for (const loadedDecal of loadedDecals) {
                const decalImage = loadedDecal.image;
                const decalData = loadedDecal.data;
                const { position, orientation, size } = decalData;

                const normal = new THREE.Vector3(0, 0, 1).applyEuler(orientation);
                const centerUv = getUvAtPoint(position, normal, baseMesh);
                if (!centerUv) {
                    console.warn(`Could not project CENTER for decal: ${decalData.name}. Skipping.`);
                    continue;
                }
                const centerPx = new THREE.Vector2(centerUv.x * textureSize, centerUv.y * textureSize);

                const probeDist = 0.01;
                const rightVec = new THREE.Vector3(1, 0, 0).applyEuler(orientation);
                const rightProbePoint = position.clone().add(rightVec.clone().multiplyScalar(probeDist));
                const rightProbeUv = getUvAtPoint(rightProbePoint, normal, baseMesh);
                if (!rightProbeUv) {
                    console.error(`CRITICAL: Local scale probe failed for decal: ${decalData.name}. Skipping.`);
                    continue;
                }

                const rightProbePx = new THREE.Vector2(rightProbeUv.x * textureSize, rightProbeUv.y * textureSize);
                const localScale = centerPx.distanceTo(rightProbePx) / probeDist;
                const drawWidth = size.x * localScale;
                const drawHeight = size.y * localScale;
                const angle = Math.atan2(rightProbePx.y - centerPx.y, rightProbePx.x - centerPx.x);

                context.save();
                context.translate(centerPx.x, centerPx.y);
                context.rotate(angle);
                context.scale(-1, 1);
                context.drawImage(decalImage, -drawWidth / 2, -drawHeight / 2, drawWidth, drawHeight);
                context.restore();
            }

            const bakedTexture = new THREE.CanvasTexture(canvas);
            bakedTexture.flipY = false;
            bakedTexture.needsUpdate = true;
            const bakedMaterial = new THREE.MeshStandardMaterial({
                map: bakedTexture,
                roughness: baseMesh.material.roughness,
                metalness: baseMesh.material.metalness
            });
            exportModel.material = bakedMaterial;

            const exporter = new GLTFExporter();
            const options = { binary: true, trs: true, onlyVisible: true };
            const glbData = await new Promise((resolve, reject) => {
                exporter.parse(exportModel, resolve, (err) => reject(err), options);
            });

            return new Blob([glbData], { type: 'model/gltf-binary' });
        }


        // --- REFACTORED: Main 'Add to Cart' function ---
        async addDesignToCart() {
            if (!this.tshirtMesh) {
                alert("Error: The 3D customizer is not ready.");
                return;
            }
            alert("Finalizing your design. Please wait...");

            const activeModelBtn = document.querySelector('.model-btn.active');
            const baseModelPath = activeModelBtn ? activeModelBtn.dataset.model : '';
            const activeSwatch = document.querySelector('.swatch.active');
            const baseColor = activeSwatch ? activeSwatch.dataset.color : '#ffffff';
            
            // 1. Serialize design data into JSON (this is always needed)
            const designData = { version: "1.0", baseModel: baseModelPath, baseColor: baseColor, decals: [] };
            const reversedDecals = [...this.decalMeshes].reverse();
            for (const decalMesh of reversedDecals) {
                const data = decalMesh.userData;
                const decalObject = { type: data.type, name: data.name, source: data.textureSrc, stickerId: data.stickerId || null, position: { x: data.position.x, y: data.position.y, z: data.position.z }, orientation: { x: data.orientation.x, y: data.orientation.y, z: data.orientation.z, order: data.orientation.order }, size: { x: data.size.x, y: data.size.y, z: data.size.z } };
                if (data.type === 'Text') {
                    decalObject.source = data.name;
                    decalObject.textStyle = data.textStyle;
                }
                designData.decals.push(decalObject);
            }
            const designJsonString = JSON.stringify(designData);

            try {
                let modelBlob = null;
                
                // 2. Delegate model construction to the correct function based on the active model
                if (baseModelPath.includes('crew_neck_tshirt')) {
                    modelBlob = await this.constructCrewNeckModel(this.tshirtMesh, reversedDecals);
                } else if (baseModelPath.includes('m2.glb')) {
                    modelBlob = await this.constructPoloShirtModel(this.tshirtMesh, reversedDecals);
                } else {
                    throw new Error("Unknown model type selected. Cannot construct the final model.");
                }

                // 3. Get preview image
                const previewImageDataURL = this.renderer.domElement.toDataURL('image/png');
                const previewImageBlob = dataURLtoBlob(previewImageDataURL);

                // 4. Prepare and send data to the server
                const priceData = this.calculatePrice();
                const formData = new FormData();
                formData.append('action', 'addDesignToCart');
                formData.append('modelJson', designJsonString);
                formData.append('modelFile', modelBlob, `design_${Date.now()}.glb`);
                formData.append('previewImage', previewImageBlob, `preview_${Date.now()}.png`);
                formData.append('totalPrice', priceData.total.toFixed(2));
                
                const response = await fetch('https://lightpink-dragonfly-628120.hostingersite.com/model_back.php', { method: 'POST', body: formData });

                if (!response.ok) {
                    const errorData = await response.json();
                    throw new Error(errorData.error || `Server error: ${response.status}`);
                }
                const result = await response.json();
                alert(result.message || 'Design added successfully!');

            } catch (error) {
                console.error("Problem with 'Add to Cart' operation:", error);
                alert(`An error occurred: ${error.message}`);
            }
        }
        
        
        
        
        //ends here 

        updatePriceDisplay() {
            const priceData = this.calculatePrice(); const formattedTotal = `₹${priceData.total.toFixed(2)}`;
            document.getElementById('price-total-breakdown').textContent = formattedTotal;
            document.getElementById('price-btn-mobile-value').textContent = formattedTotal;
            document.getElementById('price-base').textContent = `₹${priceData.base.toFixed(2)}`;
            document.getElementById('price-stickers-label').textContent = `Stickers (${priceData.stickerCount} x ₹${this.prices.sticker})`;
            document.getElementById('price-stickers').textContent = `₹${priceData.stickerCost.toFixed(2)}`;
            document.getElementById('price-custom-label').textContent = `Custom Images (${priceData.customCount} x ₹${this.prices.custom})`;
            document.getElementById('price-custom').textContent = `₹${priceData.customCost.toFixed(2)}`;
            document.getElementById('price-text-label').textContent = `Text Items (${priceData.textCount} x ₹${this.prices.text})`;
            document.getElementById('price-text').textContent = `₹${priceData.textCost.toFixed(2)}`;
        }
        
        updateTransformControlsUI() {
            const controls = document.getElementById('transform-controls');
            if (!this.activeDecal || this.isDragging) { controls.classList.add('hidden'); return; }
            const decalData = this.activeDecal.userData;
            const halfW = decalData.size.x / 2; const halfH = decalData.size.y / 2;
            const corners3D = [ new THREE.Vector3(-halfW,  halfH, 0), new THREE.Vector3( halfW,  halfH, 0), new THREE.Vector3( halfW, -halfH, 0), new THREE.Vector3(-halfW, -halfH, 0) ];
            const worldMatrix = new THREE.Matrix4().compose( decalData.position, new THREE.Quaternion().setFromEuler(decalData.orientation), new THREE.Vector3(1, 1, 1) );
            corners3D.forEach(c => c.applyMatrix4(worldMatrix));
            const screenCorners = corners3D.map(corner => { const screenPos = corner.clone().project(this.camera); return { x: (screenPos.x * 0.5 + 0.5) * this.container.clientWidth, y: (-screenPos.y * 0.5 + 0.5) * this.container.clientHeight, }; });
            const center3D = decalData.position.clone(); const centerScreen = center3D.project(this.camera); const centerX = (centerScreen.x * 0.5 + 0.5) * this.container.clientWidth; const centerY = (-centerScreen.y * 0.5 + 0.5) * this.container.clientHeight;
            const width = Math.sqrt(Math.pow(screenCorners[1].x - screenCorners[0].x, 2) + Math.pow(screenCorners[1].y - screenCorners[0].y, 2));
            const height = Math.sqrt(Math.pow(screenCorners[2].x - screenCorners[1].x, 2) + Math.pow(screenCorners[2].y - screenCorners[1].y, 2));
            const angle = Math.atan2(screenCorners[2].y - screenCorners[1].y, screenCorners[2].x - screenCorners[1].x) - (Math.PI / 2);
            controls.classList.remove('hidden'); controls.style.width = `${width}px`; controls.style.height = `${height}px`; controls.style.left = `${centerX}px`; controls.style.top = `${centerY}px`;
            controls.style.transform = `translate(-50%, -50%) rotate(${angle}rad)`; controls.style.transformOrigin = 'center';
        }
    }
    
    document.addEventListener('DOMContentLoaded', () => {
        const customizer = new TShirtCustomizer();
        const urlParams = new URLSearchParams(window.location.search);
        const templateId = urlParams.get('template_id');
        if (templateId) {
            console.log(`Loading customizer with template: ${templateId}`);
            fetch(`api.php?action=get_template_config&id=${templateId}`)
                .then(response => {
                    if (!response.ok) { throw new Error(`Template '${templateId}' not found.`); }
                    return response.json();
                })
                .then(templateData => {
                    customizer.pendingTemplateConfig = templateData.config;
                    customizer.init();
                })
                .catch(error => {
                    console.error('Failed to load template configuration:', error);
                    alert("Error: Could not load the selected design. Starting with a blank canvas.");
                    customizer.init();
                });
        } else {
            console.log("No template ID found in URL. Starting blank.");
            customizer.init();
        }
        window.customizer = customizer;
    });

</script>
</body>
</html>
</script>
</body>
</html>
