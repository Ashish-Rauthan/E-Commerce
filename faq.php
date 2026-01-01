<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - [Your Website Name]</title>
    <style>
        /* --- Google Font Import --- */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

        /* --- General Styling --- */
        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #f4f7f6;
            color: #4a4a4a;
            line-height: 1.7;
            margin: 0;
            /* Removed padding from body to allow hero to be full-width */
        }

        /* --- NEW: Hero Section Styling --- */
        .faq-hero {
            background: linear-gradient(90deg, #4e54c8, #8f94fb);
            color: white;
            padding: 50px 20px; /* Adjusted padding for a hero feel */
            text-align: center;
            margin-bottom: 30px; /* Adds space between hero and FAQ container */
        }

        .faq-hero h1 {
            font-size: 2.8em;
            margin: 0 0 10px;
            font-weight: 700;
        }

        .faq-hero p {
            font-size: 1.1em;
            margin: 0;
            opacity: 0.9;
            max-width: 600px; /* Keeps the sub-headline from getting too wide */
            margin-left: auto;
            margin-right: auto;
        }


        /* --- UPDATED: Main FAQ Container Styling --- */
        .faq-container {
            max-width: 850px;
            margin: 0 auto 30px; /* Centered with no top margin, space at bottom */
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.07);
            /* overflow: hidden; --- This is no longer needed here */
        }

        /* --- Search Bar Styling --- */
        .faq-search {
            padding: 20px 40px;
            border-bottom: 1px solid #eef0f1;
        }

        #faq-search-input {
            width: 100%;
            padding: 15px 20px;
            font-size: 1em;
            border: 1px solid #dcdcdc;
            border-radius: 8px;
            box-sizing: border-box;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        #faq-search-input:focus {
            outline: none;
            border-color: #4e54c8;
            box-shadow: 0 0 0 3px rgba(78, 84, 200, 0.2);
        }

        /* --- Content Area --- */
        .faq-content {
            padding: 10px 40px 20px;
        }

        /* --- Category Styling --- */
        .faq-category {
            margin-bottom: 25px;
        }

        .faq-category-title {
            font-size: 1.5em;
            font-weight: 600;
            color: #333;
            padding-bottom: 10px;
            margin-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        /* --- Individual FAQ Item Styling --- */
        .faq-item {
            border-bottom: 1px solid #eef0f1;
            transition: background-color 0.2s;
        }
        .faq-item:last-child {
            border-bottom: none;
        }

        /* --- Question Button --- */
        .faq-question {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            background: none;
            border: none;
            padding: 20px 0;
            text-align: left;
            font-size: 1.15em;
            font-weight: 500;
            color: #333;
            cursor: pointer;
            transition: color 0.2s ease;
        }
        .faq-question:hover {
            color: #4e54c8;
        }

        /* --- Animated Icon Styling (SVG) --- */
        .faq-icon {
            flex-shrink: 0;
            width: 24px;
            height: 24px;
            transition: transform 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        }
        
        /* --- Answer Panel Styling --- */
        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-in-out, padding 0.3s ease;
            font-size: 1em;
            padding-left: 15px;
        }
        .faq-answer p, .faq-answer ul, .faq-answer li {
            margin-bottom: 15px;
        }
        .faq-answer strong {
            color: #333;
        }

        /* --- Active State --- */
        .faq-item.active .faq-question {
            font-weight: 600;
            color: #4e54c8;
        }
        .faq-item.active .faq-icon {
            transform: rotate(45deg);
        }
        .faq-item.active .faq-answer {
            padding-bottom: 15px;
        }

        /* --- "No Results" Message --- */
        #no-results {
            text-align: center;
            padding: 20px;
            font-size: 1.1em;
            color: #777;
            display: none;
        }

        /* --- "Contact Us" Footer --- */
        .faq-footer {
            background-color: #f8f9fa;
            text-align: center;
            padding: 30px 40px;
            border-top: 1px solid #eef0f1;
            border-radius: 0 0 12px 12px; /* Round bottom corners */
        }
        .faq-footer h3 {
            margin: 0 0 10px;
            font-size: 1.4em;
            color: #333;
        }
        .faq-footer p {
            margin: 0 0 15px;
        }
        .contact-button {
            display: inline-block;
            background-color: #4e54c8;
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: background-color 0.3s, transform 0.2s;
        }
        .contact-button:hover {
            background-color: #3c41a0;
            transform: translateY(-2px);
        }

        /* --- Responsive Design --- */
        @media (max-width: 768px) {
            .faq-hero { padding: 40px 20px; }
            .faq-hero h1 { font-size: 2.2em; }
            .faq-container { 
                margin: 0 10px 20px; /* Add side margins on mobile */
                width: auto; /* Allow it to shrink */
            }
            .faq-search, .faq-content { padding: 20px; }
            .faq-question { font-size: 1em; }
            .faq-footer { padding: 25px 20px; }
        }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <!-- ============================================= -->
    <!--  STEP 1: THIS IS THE NEW HERO SECTION         -->
    <!-- ============================================= -->
    <header class="faq-hero">
        <h1>Help & Support</h1>
        <p>Everything you need to know about creating and ordering your custom apparel.</p>
    </header>

    <!-- ============================================= -->
    <!--  STEP 2: THE FAQ CONTAINER IS NOW SEPARATE    -->
    <!-- ============================================= -->
    <div class="faq-container">
        
        <!-- The header is gone, so search is now the first element -->
        <section class="faq-search">
            <input type="text" id="faq-search-input" placeholder="Type keywords to find your answer...">
        </section>

        <main class="faq-content">
            <div id="faq-list">
                <!-- Category 1: Designing Your T-Shirt -->
                <div class="faq-category">
                    <!-- ... All your FAQ items remain unchanged ... -->
                    <h2 class="faq-category-title">Designing Your T-Shirt</h2>
                    <div class="faq-item">
                        <button class="faq-question">
                            <span>How do I start creating my custom t-shirt?</span>
                            <svg class="faq-icon" viewBox="0 0 24 24"><path fill="currentColor" d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z" /></svg>
                        </button>
                        <div class="faq-answer">
                            <p>It's easy! Navigate to your desired product, click "Customize", and our design tool will launch. You can add text, upload your own images, and choose colors to create your perfect design.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question">
                            <span>What file formats do you accept for uploads?</span>
                            <svg class="faq-icon" viewBox="0 0 24 24"><path fill="currentColor" d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z" /></svg>
                        </button>
                        <div class="faq-answer">
                            <p>For the best results, we recommend high-quality <strong>PNG</strong> files with a transparent background. We also accept <strong>JPG, SVG, and AI</strong>. Your image should be at least <strong>300 DPI</strong> for a sharp, clear print.</p>
                        </div>
                    </div>
                </div>

                <!-- ... Other categories go here ... -->

            </div>
            <div id="no-results">
                <p>Sorry, we couldn't find any answers matching your search.</p>
            </div>
        </main>

        <footer class="faq-footer">
            <h3>Still have questions?</h3>
            <p>Our support team is here to help you. Get in touch with us!</p>
            <a href="#" class="contact-button">Contact Support</a>
        </footer>
    </div>

    <script>
        // Your JavaScript remains exactly the same
        document.addEventListener('DOMContentLoaded', () => {
            const faqItems = document.querySelectorAll('.faq-item');
            const searchInput = document.getElementById('faq-search-input');
            const faqList = document.getElementById('faq-list');
            const noResults = document.getElementById('no-results');

            // Accordion functionality
            faqItems.forEach(item => {
                const question = item.querySelector('.faq-question');
                question.addEventListener('click', () => {
                    const answer = item.querySelector('.faq-answer');
                    const wasActive = item.classList.contains('active');

                    // Close all other items
                    faqItems.forEach(otherItem => {
                        otherItem.classList.remove('active');
                        otherItem.querySelector('.faq-answer').style.maxHeight = null;
                    });
                    
                    // Toggle the clicked item
                    if (!wasActive) {
                        item.classList.add('active');
                        answer.style.maxHeight = answer.scrollHeight + 'px';
                    }
                });
            });

            // Search functionality
            searchInput.addEventListener('keyup', (e) => {
                const searchTerm = e.target.value.toLowerCase();
                let found = false;

                document.querySelectorAll('.faq-category').forEach(category => {
                    let categoryHasVisibleItem = false;
                    category.querySelectorAll('.faq-item').forEach(item => {
                        const questionText = item.querySelector('.faq-question span').textContent.toLowerCase();
                        const answerText = item.querySelector('.faq-answer').textContent.toLowerCase();

                        if (questionText.includes(searchTerm) || answerText.includes(searchTerm)) {
                            item.style.display = 'block';
                            categoryHasVisibleItem = true;
                            found = true;
                        } else {
                            item.style.display = 'none';
                        }
                    });

                    // Hide category title if no items within it match
                    category.style.display = categoryHasVisibleItem ? 'block' : 'none';
                });

                // Show or hide the "no results" message
                faqList.style.display = found ? 'block' : 'none';
                noResults.style.display = found ? 'none' : 'block';
            });
        });
    </script>

    <?php include 'footer.php'; ?>
</body>
</html>
