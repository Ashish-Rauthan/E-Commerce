<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ThreadFusion - Select a Template</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        :root {
            --color-background: #111827; --color-panel-bg: rgba(31, 41, 55, 0.7);
            --color-panel-border: rgba(255, 255, 255, 0.1); --color-text-primary: #f9fafb;
            --color-text-secondary: #9ca3af; --color-accent: #38bdf8; --border-radius-main: 16px;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background-color: var(--color-background); color: var(--color-text-primary); }
        @keyframes fadeInSlideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes backgroundBlob1 { 0%{transform:translate(-10%,-20%) rotate(0deg) scale(1)} 50%{transform:translate(10%,20%) rotate(180deg) scale(1.1)} 100%{transform:translate(-10%,-20%) rotate(360deg) scale(1)} }
        @keyframes backgroundBlob2 { 0%{transform:translate(10%,20%) rotate(0deg) scale(1)} 50%{transform:translate(-10%,-20%) rotate(180deg) scale(1.15)} 100%{transform:translate(10%,20%) rotate(360deg) scale(1)} }
        #template-selection-page { position: relative; width: 100%; min-height: 100vh; z-index: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 4rem 2rem; overflow: hidden; }
        #template-selection-page::before, #template-selection-page::after { content: ''; position: absolute; z-index: -1; border-radius: 50%; filter: blur(150px); opacity: 0.25; }
        #template-selection-page::before { width: 50vw; height: 50vw; top: 10%; left: 5%; background: radial-gradient(circle, var(--color-accent), transparent 60%); animation: backgroundBlob1 50s infinite alternate ease-in-out; }
        #template-selection-page::after { width: 60vw; height: 60vw; bottom: 5%; right: 10%; background: radial-gradient(circle, #3730a3, transparent 70%); animation: backgroundBlob2 45s infinite alternate ease-in-out; }
        .header { text-align: center; margin-bottom: 3rem; animation: fadeInSlideUp 0.8s 0.2s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards; }
        .title { font-size: clamp(2.8rem, 5vw, 4.5rem); font-weight: 800; letter-spacing: -2px; line-height: 1.1; }
        .subtitle { font-size: 1.1rem; color: var(--color-text-secondary); max-width: 500px; margin: 1rem auto 0; }
        #template-gallery { display: flex; flex-wrap: wrap; gap: 2.5rem; justify-content: center; align-items: center; width: 100%; max-width: 1400px; perspective: 1500px; padding: 2rem 0; }
        .template-card { background-color: var(--color-panel-bg); border: 1px solid var(--color-panel-border); border-radius: var(--border-radius-main); overflow: hidden; cursor: pointer; transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1); box-shadow: 0 8px 30px rgba(0,0,0,0.2); position: relative; opacity: 0; animation: fadeInSlideUp 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards; width: 260px; aspect-ratio: 210 / 297; flex-shrink: 0; }
        .template-card:hover { transform: translateY(-15px) scale(1.05) rotateX(5deg) rotateY(-5deg); box-shadow: 0 25px 50px rgba(0,0,0,0.4), 0 0 30px rgba(56, 189, 248, 0.4); border-color: var(--color-accent); }
        .template-card-image { width: 100%; height: 100%; }
        .template-card-image img { width: 100%; height: 100%; object-fit: cover; }
        .template-card-header {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            padding: 1.25rem 1rem;
            background: linear-gradient(to bottom, rgba(0,0,0,0.7), transparent);
            font-weight: 800; /* Bolder: 700 -> 800 (Extra Bold) */
            text-align: center;
            font-size: 1.25rem; /* Bigger: 1.1rem -> 1.25rem */
            color: #ffffff;
            text-shadow: 0 1px 3px rgba(0,0,0,0.5);
        }
    </style>
</head>
<body>
    <div id="template-selection-page">
        <header class="header">
            <div class="title">Choose a Starting Point</div>
            <p class="subtitle">Select a template or start from a blank canvas to unleash your creativity.</p>
        </header>
        <div id="template-gallery">
            <!-- Templates will be loaded here by JavaScript -->
        </div>
    </div>

        <script>
        document.addEventListener('DOMContentLoaded', () => {
            const gallery = document.getElementById('template-gallery');
            const customizerPageUrl = 'customize.php'; // The name of your main editor page

            // Create a blank canvas card manually (this part is fine)
            const blankCard = document.createElement('a');
            blankCard.className = 'template-card';
            blankCard.href = customizerPageUrl;
            blankCard.style.animationDelay = '0.5s';
            blankCard.innerHTML = `
                <div class="template-card-image" style="position: relative; background: #e0e0e0; display:flex; align-items:center; justify-content:center;">
                    <img src="/uploads/template_previews/Blank" alt="Blank T-shirt" style="position: absolute; width: 100%; height: 100%; object-fit: cover; opacity: 0.6;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="rgba(0,0,0,0.7)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="position: relative; z-index: 2;"><path d="M12 5v14m-7-7h14"/></svg>
                </div>
                <div class="template-card-header"><span>Blank Canvas</span></div>`;
            gallery.appendChild(blankCard);

            // Fetch published templates from our API
            fetch('api.php?action=fetchAllTemplates')
                .then(response => {
                    // NEW: Check if the HTTP response status is OK (e.g., 200).
                    if (!response.ok) {
                        // If not, we create our own error to be caught by the .catch() block.
                        // This prevents the code from trying to process an error message as data.
                        throw new Error(`Server error: ${response.status} ${response.statusText}`);
                    }
                    // Only if the response is OK, we proceed to parse it as JSON.
                    return response.json();
                })
                .then(templates => {
                    // Now, this block will only execute on a successful fetch with valid JSON.
                    // We also add a check to ensure we actually received an array.
                    if (!Array.isArray(templates)) {
                        console.error("Received data is not an array:", templates);
                        throw new Error("Invalid data format from server.");
                    }

                    // NOTE: The .filter() is no longer needed because the new api.php already filters
                    // for is_published = 1. But it's harmless to keep as an extra safeguard.
                    if (templates.length === 0) {
                        console.log("No published templates found.");
                        return;
                    }
                    
                    templates.forEach((template, index) => {
                        const card = document.createElement('a');
                        card.className = 'template-card';
                        card.href = `${customizerPageUrl}?template_id=${template.id}`;
                        card.style.animationDelay = `${0.6 + index * 0.07}s`;
                        card.innerHTML = `
                        <div class="template-card-image"><img src="${template.preview_image_url}" alt="${template.name}"></div>
                        <div class="template-card-header"><span>${template.name}</span></div>`;
                        gallery.appendChild(card);
                    });
                })
                .catch(error => {
                    // This will now catch network failures AND server errors we threw above.
                    console.error('Error fetching templates:', error);
                    gallery.innerHTML += '<p style="color: red; width: 100%; text-align: center;">Could not load templates.</p>';
                });
        });
        
        </script>
</body>
</html>