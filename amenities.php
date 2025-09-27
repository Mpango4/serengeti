<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amenities - Luxury Haven Hotel</title>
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
        
        /* Amenities Styles */
        .amenities {
            padding: 5rem 0;
        }
        
        .amenities-filters {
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
        
        .amenities-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .amenity-item {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .amenity-item:hover {
            transform: translateY(-5px);
        }
        
        .amenity-image {
            height: 200px;
            overflow: hidden;
            position: relative;
        }
        
        .amenity-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        
        .amenity-item:hover .amenity-image img {
            transform: scale(1.05);
        }
        
        .amenity-icon {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255, 255, 255, 0.9);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: #c19a6b;
        }
        
        .amenity-content {
            padding: 1.5rem;
        }
        
        .amenity-content h3 {
            margin-bottom: 0.5rem;
            color: #333;
        }
        
        .amenity-content p {
            color: #666;
            margin-bottom: 1rem;
        }
        
        .amenity-status {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .status-active {
            background-color: #e6f7ee;
            color: #0cbc87;
        }
        
        .status-inactive {
            background-color: #fef3f2;
            color: #f04438;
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
        
        /* Loading Spinner */
        .loading {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem;
        }
        
        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #c19a6b;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Error and No Results Messages */
        .error-message, .no-results {
            text-align: center;
            padding: 2rem;
            color: #666;
            grid-column: 1 / -1;
        }
        
        /* Responsive Styles */
        @media (max-width: 992px) {
            .amenities-container {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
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
            
            .amenities-container {
                grid-template-columns: 1fr;
            }
            
            .amenities-filters {
                gap: 0.5rem;
            }
            
            .filter-btn {
                padding: 6px 12px;
                font-size: 0.9rem;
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
                    <li><a href="amenities" class="active">Amenities</a></li>
                    <li><a href="gallery">Gallery</a></li>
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
            <h1>Hotel Amenities</h1>
            <p>Enhancing your stay with our premium facilities and services</p>
        </div>
    </section>

    <!-- Amenities Section -->
    <section class="amenities">
        <div class="container">
            <div class="amenities-filters" id="amenitiesFilters">
                <button class="filter-btn active" data-filter="all">All Amenities</button>
                <!-- Categories will be dynamically loaded here -->
            </div>
            
            <div class="amenities-container" id="amenitiesContainer">
                <div class="loading">
                    <div class="spinner"></div>
                </div>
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

        // Load hotel settings - Using the same approach as gallery page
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

        // Fetch amenities from backend
        function fetchAmenities() {
            fetch("/admin/ajax/amenities_api.php?action=read")
                .then(response => response.json())
                .then(data => {
                    const container = document.getElementById('amenitiesContainer');
                    
                    if (data.success && data.data) {
                        renderAmenities(data.data);
                        extractCategories(data.data);
                    } else {
                        container.innerHTML = '<p class="error-message">Failed to load amenities. Please try again later.</p>';
                    }
                })
                .catch(error => {
                    console.error('Error fetching amenities:', error);
                    document.getElementById('amenitiesContainer').innerHTML = '<p class="error-message">Error loading amenities. Please check your connection.</p>';
                });
        }

        // Render amenities
        function renderAmenities(amenities) {
            const container = document.getElementById('amenitiesContainer');
            container.innerHTML = '';
            
            if (amenities.length === 0) {
                container.innerHTML = '<p class="no-results">No amenities found.</p>';
                return;
            }
            
            amenities.forEach(amenity => {
                const amenityItem = document.createElement('div');
                amenityItem.className = 'amenity-item';
                amenityItem.setAttribute('data-category', amenity.category ? amenity.category.toLowerCase().replace(/\s+/g, '-') : 'uncategorized');
                
                // Use image if available, otherwise use icon
                const imageContent = amenity.image ? 
                    `<img src="/admin/ajax/${amenity.image}" alt="${amenity.name}">` : 
                    `<div style="background: #f5f5f5; height: 100%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas ${amenity.icon || 'fas fa-image'} fa-3x" style="color: #c19a6b;"></i>
                     </div>`;
                
                amenityItem.innerHTML = `
                    <div class="amenity-image">
                        ${imageContent}
                        <div class="amenity-icon">
                            <i class="fas ${amenity.icon || 'fas fa-image'}"></i>
                        </div>
                    </div>
                    <div class="amenity-content">
                        <h3>${amenity.name}</h3>
                        <p>${amenity.description || 'No description available.'}</p>
                        <span class="amenity-status ${amenity.status === 'active' ? 'status-active' : 'status-inactive'}">
                            ${amenity.status === 'active' ? 'Available' : 'Unavailable'}
                        </span>
                    </div>
                `;
                
                container.appendChild(amenityItem);
            });
        }

        // Extract and render categories
        function extractCategories(amenities) {
            const filtersContainer = document.getElementById('amenitiesFilters');
            const categories = new Set();
            
            // Extract unique categories
            amenities.forEach(amenity => {
                if (amenity.category) {
                    categories.add(amenity.category);
                }
            });
            
            // Add category filters
            categories.forEach(category => {
                const normalizedCategory = category.toLowerCase().replace(/\s+/g, '-');
                const button = document.createElement('button');
                button.className = 'filter-btn';
                button.dataset.filter = normalizedCategory;
                button.textContent = category;
                filtersContainer.appendChild(button);
            });
            
            // Enable filtering
            enableFiltering();
        }

        // Enable filtering functionality
        function enableFiltering() {
            const filterButtons = document.querySelectorAll('.filter-btn');
            
            filterButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    // Update active state
                    document.querySelector('.filter-btn.active').classList.remove('active');
                    btn.classList.add('active');
                    
                    const filter = btn.dataset.filter;
                    const items = document.querySelectorAll('.amenity-item');
                    
                    items.forEach(item => {
                        if (filter === 'all') {
                            item.style.display = 'block';
                        } else {
                            const itemCategory = item.getAttribute('data-category');
                            if (itemCategory === filter) {
                                item.style.display = 'block';
                            } else {
                                item.style.display = 'none';
                            }
                        }
                    });
                });
            });
        }

        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            fetchAmenities();
        });
    </script>
</body>
</html>