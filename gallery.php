<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - serengeti space resort</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            line-height: 1.6;
            color: #333;
            background-color: #f9f9f9;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        a {
            text-decoration: none;
            color: inherit;
        }
        
        ul {
            list-style: none;
        }
        
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #c19a6b;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .btn:hover {
            background-color: #a5825d;
        }
        
        /* Header Styles */
        header {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 15px;
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            color: #333;
        }
        
        .logo span {
            color: #c19a6b;
        }
        
        nav ul {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
        
        nav ul li a {
            color: #333;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        nav ul li a:hover, 
        nav ul li a.active {
            color: #c19a6b;
        }
        
        /* Mobile Header Styles */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #333;
            cursor: pointer;
        }
        
        .header-scrolled {
            padding: 0.5rem 0;
        }
        
        .header-logo {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .hotel-logo {
            width: 40px;
            height: 40px;
            object-fit: contain;
        }
        
        /* Page Banner */
        .page-banner {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            text-align: center;
            padding: 120px 0 80px;
            margin-top: 80px;
        }
        
        .page-banner h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        /* Gallery Styles */
        .gallery {
            padding: 5rem 0;
        }
        
        .gallery-filters {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .filter-btn {
            padding: 8px 16px;
            background: #f1f1f1;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .filter-btn:hover, 
        .filter-btn.active {
            background: #c19a6b;
            color: white;
        }
        
        .gallery-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }
        
        .gallery-item {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            height: 250px; /* Fixed height for consistent sizing */
        }
        
        .gallery-item:hover {
            transform: translateY(-5px);
        }
        
        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Ensures images fill container without distortion */
            transition: transform 0.5s;
        }
        
        .gallery-item:hover img {
            transform: scale(1.05);
        }
        
        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.7));
            color: white;
            padding: 1.5rem;
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }
        
        .gallery-overlay h3 {
            margin-bottom: 0.5rem;
            font-size: 1.2rem;
        }
        
        /* Footer Styles */
        footer {
            background: #222;
            color: #fff;
            padding: 3rem 0 0;
        }
        
        .footer-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }
        
        .footer-col h4 {
            color: #c19a6b;
            margin-bottom: 1.2rem;
            font-size: 1.2rem;
        }
        
        .footer-col ul li {
            margin-bottom: 0.8rem;
        }
        
        .footer-col ul li a:hover {
            color: #c19a6b;
        }
        
        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1.2rem;
        }
        
        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: #333;
            border-radius: 50%;
            transition: all 0.3s;
        }
        
        .social-links a:hover {
            background: #c19a6b;
            transform: translateY(-3px);
        }
        
        .form-input {
            width: 100%;
            padding: 10px;
            margin-bottom: 1rem;
            border: 1px solid #444;
            border-radius: 4px;
            background: #333;
            color: white;
        }
        
        .copyright {
            text-align: center;
            padding: 1.5rem 0;
            margin-top: 3rem;
            border-top: 1px solid #444;
        }
        
        /* FAQ Styles */
        .faq-item {
            margin-bottom: 1rem;
            border-bottom: 1px solid #444;
            padding-bottom: 1rem;
        }
        
        .faq-question {
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: #fff;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .faq-question::after {
            content: '\f078';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            font-size: 0.8rem;
            transition: transform 0.3s;
        }
        
        .faq-question.active::after {
            transform: rotate(180deg);
        }
        
        .faq-answer {
            color: #aaa;
            line-height: 1.6;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }
        
        .faq-answer.open {
            max-height: 200px;
        }
        
        /* Responsive Styles */
        @media (max-width: 992px) {
            .gallery-container {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
        }
        
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                text-align: center;
                padding: 1rem;
            }
            
            .mobile-menu-btn {
                display: block;
                position: absolute;
                right: 1rem;
                top: 1rem;
            }
            
            nav ul {
                display: none;
                flex-direction: column;
                width: 100%;
                text-align: center;
                padding: 1rem 0;
            }
            
            nav ul.show {
                display: flex;
            }
            
            .page-banner {
                padding: 100px 0 60px;
            }
            
            .page-banner h1 {
                font-size: 2rem;
            }
            
            .gallery-filters {
                gap: 0.5rem;
            }
            
            .filter-btn {
                padding: 6px 12px;
                font-size: 0.9rem;
            }
            
            .gallery-container {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .footer-container {
                grid-template-columns: 1fr;
            }
            
            .header-logo .logo {
                font-size: 1.4rem;
            }
            
            .hotel-logo {
                width: 30px;
                height: 30px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header id="mainHeader">
        <div class="container header-container">
            <div class="header-logo">
                <img id="hotelLogo" src="" alt="Hotel Logo" class="hotel-logo">
                <a href="/" class="logo" id="hotelName">Luxury<span>Haven</span></a>
            </div>
            <button class="mobile-menu-btn" id="mobileMenuBtn">
                <i class="fas fa-bars"></i>
            </button>
            <nav>
                <ul id="navMenu">
                    <li><a href="/">Home</a></li>
                    <li><a href="rooms">Rooms</a></li>
                    <li><a href="amenities">Amenities</a></li>
                    <li><a href="gallery" class="active">Gallery</a></li>
                    <li><a href="contact">Contact</a></li>
                    <li><a href="login">Login</a></li>
                    <li><a href="booking" class="btn">Book Now</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Page Banner -->
    <section class="page-banner">
        <div class="container">
            <h1>Photo Gallery</h1>
            <p>Take a visual journey through our luxurious hotel and facilities</p>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="gallery">
        <div class="container">
            <div class="gallery-filters" id="galleryFilters">
                <!-- Categories will be dynamically loaded here -->
            </div>
            
            <div class="gallery-container" id="galleryContainer">
                <!-- Images will be dynamically populated here -->
                <p id="loadingGallery">Loading gallery images...</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container footer-container">
            <div class="footer-col">
                <h4 id="footerHotelName">Luxury Haven Hotel</h4>
                <p>Experience the epitome of luxury and comfort with our exceptional hospitality and world-class amenities.</p>
                <div class="social-links" id="socialLinks">
                    <!-- Social links will be populated by JavaScript -->
                </div>
            </div>
            
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index">Home</a></li>
                    <li><a href="rooms">Rooms & Suites</a></li>
                    <li><a href="amenities">Amenities</a></li>
                    <li><a href="gallery">Gallery</a></li>
                    <li><a href="contact">Contact</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h4>Support</h4>
                <ul>
                    <li><a href="faq">FAQs</a></li>
                    <li><a href="privacy">Privacy Policy</a></li>
                    <li><a href="terms">Terms & Conditions</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h4>Frequently Asked Questions</h4>
                <div class="faq-item">
                    <div class="faq-question">What time is check-in and check-out?</div>
                    <div class="faq-answer">Check-in is from 3:00 PM and check-out is until 12:00 PM.</div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">Do you offer free cancellation?</div>
                    <div class="faq-answer">Yes, we offer free cancellation up to 24 hours before check-in.</div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">Is breakfast included?</div>
                    <div class="faq-answer">Yes, a complimentary breakfast is included with all room bookings.</div>
                </div>
            </div>
        </div>
        
        <div class="container copyright">
            <p>&copy; 2023 <span id="copyrightHotelName">Luxury Haven Hotel</span>. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('mobileMenuBtn').addEventListener('click', function() {
            document.getElementById('navMenu').classList.toggle('show');
        });

        // Header scroll effect
        window.addEventListener('scroll', function() {
            const header = document.getElementById('mainHeader');
            if (window.scrollY > 50) {
                header.classList.add('header-scrolled');
            } else {
                header.classList.remove('header-scrolled');
            }
        });

        // FAQ Accordion functionality
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', () => {
                const answer = question.nextElementSibling;
                const isOpen = answer.classList.contains('open');
                
                // Close all answers
                document.querySelectorAll('.faq-answer').forEach(ans => {
                    ans.classList.remove('open');
                });
                
                // Remove active class from all questions
                document.querySelectorAll('.faq-question').forEach(q => {
                    q.classList.remove('active');
                });
                
                // If it wasn't open, open it
                if (!isOpen) {
                    answer.classList.add('open');
                    question.classList.add('active');
                }
            });
        });

        // Load hotel settings
        fetch('/admin/ajax/settings_api.php?action=fetch')
            .then(response => response.json())
            .then(data => {
                if (data.success && data.data) {
                    const general = data.data.general || {};
                    const website = data.data.website || {};
                    const social = data.data.social || {};

                    // Update hotel name
                    if (general.hotel_name) {
                        document.getElementById('hotelName').innerHTML = general.hotel_name;
                        document.getElementById('footerHotelName').textContent = general.hotel_name;
                        document.getElementById('copyrightHotelName').textContent = general.hotel_name;
                    }

                    // Update hotel logo
                    if (website.logo_path) {
                        document.getElementById('hotelLogo').src = '/admin/ajax/' + website.logo_path;
                    }

                    // Update social links
                    const socialLinks = document.getElementById('socialLinks');
                    socialLinks.innerHTML = ''; // Clear existing
                    if (social.facebook) socialLinks.innerHTML += `<a href="${social.facebook}"><i class="fab fa-facebook-f"></i></a>`;
                    if (social.twitter) socialLinks.innerHTML += `<a href="${social.twitter}"><i class="fab fa-twitter"></i></a>`;
                    if (social.instagram) socialLinks.innerHTML += `<a href="${social.instagram}"><i class="fab fa-instagram"></i></a>`;
                    if (social.linkedin) socialLinks.innerHTML += `<a href="${social.linkedin}"><i class="fab fa-linkedin-in"></i></a>`;
                }
            })
            .catch(err => {
                console.error('Error loading settings:', err);
            });

        // Gallery functionality
        document.addEventListener("DOMContentLoaded", () => {
            const galleryContainer = document.getElementById("galleryContainer");
            const galleryFilters = document.getElementById("galleryFilters");
            const loadingText = document.getElementById("loadingGallery");

            // 1. Fetch categories
            fetch("/admin/ajax/gallery_api.php?action=get_categories")
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        renderCategories(data.data);
                    } else {
                        galleryFilters.innerHTML = "<p>Failed to load categories.</p>";
                    }
                })
                .catch(err => {
                    console.error("Error fetching categories:", err);
                    galleryFilters.innerHTML = "<p>Error loading categories.</p>";
                });

            // 2. Fetch gallery images
            fetch("/admin/ajax/gallery_api.php?action=read")
                .then(res => res.json())
                .then(data => {
                    loadingText.style.display = "none";
                    if (data.success) {
                        renderGallery(data.data);
                    } else {
                        galleryContainer.innerHTML = "<p>Failed to load gallery images.</p>";
                    }
                })
                .catch(err => {
                    console.error("Error fetching gallery:", err);
                    loadingText.style.display = "none";
                    galleryContainer.innerHTML = "<p>Error loading gallery.</p>";
                });

// Replace the entire filter functionality in your public gallery page with this:

// Filter functionality
function enableFiltering() {
    const filterButtons = document.querySelectorAll(".filter-btn");
    filterButtons.forEach(btn => {
        btn.addEventListener("click", () => {
            document.querySelector(".filter-btn.active").classList.remove("active");
            btn.classList.add("active");

            const filter = btn.dataset.filter;
            const items = document.querySelectorAll(".gallery-item");
            
            console.log("Filtering by:", filter); // Debug log

            items.forEach(item => {
                const itemCategory = item.getAttribute("data-category");
                console.log("Item category:", itemCategory); // Debug log
                
                if (filter === "all") {
                    item.style.display = "block";
                } else {
                    // Compare with the normalized category name
                    if (itemCategory === filter) {
                        item.style.display = "block";
                    } else {
                        item.style.display = "none";
                    }
                }
            });
        });
    });
}

// Update the renderGallery function to ensure proper category matching:
function renderGallery(images) {
    galleryContainer.innerHTML = "";
    images.forEach(img => {
        // Get the category name from the image data
        let categoryName = "uncategorized";
        if (img.category && typeof img.category === 'string') {
            categoryName = img.category.toLowerCase().replace(/\s+/g, '-');
        } else if (img.category_name && typeof img.category_name === 'string') {
            categoryName = img.category_name.toLowerCase().replace(/\s+/g, '-');
        }
        
        console.log("Image category:", categoryName); // Debug log
        
        const galleryItem = document.createElement("div");
        galleryItem.className = "gallery-item";
        galleryItem.setAttribute("data-category", categoryName);

        galleryItem.innerHTML = `
            <img src="/admin/ajax/${img.image_path}" alt="${img.title || 'Hotel Image'}">
            <div class="gallery-overlay">
                <h3>${img.title || 'Luxury Haven'}</h3>
                ${categoryName !== 'uncategorized' ? `<p>${categoryName.replace(/-/g, ' ')}</p>` : ''}
            </div>
        `;
        galleryContainer.appendChild(galleryItem);
    });
}

// Update the renderCategories function to ensure consistency:
function renderCategories(categories) {
    galleryFilters.innerHTML = "";

    // Add "All" filter
    const allBtn = document.createElement("button");
    allBtn.className = "filter-btn active";
    allBtn.dataset.filter = "all";
    allBtn.textContent = "All";
    galleryFilters.appendChild(allBtn);

    categories.forEach(cat => {
        const btn = document.createElement("button");
        btn.className = "filter-btn";
        // Normalize the category name for filtering (same as in renderGallery)
        btn.dataset.filter = cat.name.toLowerCase().replace(/\s+/g, '-');
        btn.textContent = cat.name;
        galleryFilters.appendChild(btn);
    });

    enableFiltering();
}        });
    </script>
</body>
</html>