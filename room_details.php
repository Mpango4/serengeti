<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Details - Luxury Haven Hotel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css">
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
            padding: 12px 25px;
            background-color: #c19a6b;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 500;
        }
        
        .btn:hover {
            background-color: #a5825d;
            transform: translateY(-2px);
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
        
        .header-logo {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            color: #333;
        }
        
        .logo span {
            color: #c19a6b;
        }
        
        .hotel-logo {
            width: 40px;
            height: 40px;
            object-fit: contain;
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
            position: relative;
        }
        
        nav ul li a:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background-color: #c19a6b;
            transition: width 0.3s;
        }
        
        nav ul li a:hover:after, 
        nav ul li a.active:after {
            width: 100%;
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
            position: absolute;
            right: 1rem;
            top: 1rem;
        }
        
        .header-scrolled {
            padding: 0.5rem 0;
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
        
        /* Room Details Section */
        .room-details {
            padding: 5rem 0;
        }
        
        .breadcrumb {
            margin-bottom: 2rem;
            font-size: 0.9rem;
            color: #666;
        }
        
        .breadcrumb a {
            color: #c19a6b;
        }
        
        .breadcrumb span {
            color: #999;
            margin: 0 0.5rem;
        }
        
        /* Room Gallery - FIXED IMAGE DISPLAY */
        .room-gallery {
            margin-bottom: 3rem;
        }
        
        .gallery-main {
            position: relative;
            margin-bottom: 1rem;
            border-radius: 8px;
            overflow: hidden;
            height: 400px; /* Fixed height */
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .gallery-main img {
            width: auto;
            height: auto;
            max-width: 100%;
            max-height: 100%;
            object-fit: contain; /* Changed from cover to contain */
        }
        
        .gallery-thumbnails {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
            gap: 0.5rem;
        }
        
        .gallery-thumb {
            height: 80px;
            cursor: pointer;
            border-radius: 4px;
            overflow: hidden;
            transition: all 0.3s;
            border: 3px solid transparent;
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .gallery-thumb:hover {
            transform: scale(1.05);
        }
        
        .gallery-thumb.active {
            border-color: #c19a6b;
        }
        
        .gallery-thumb img {
            width: auto;
            height: auto;
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        
        /* Room Info */
        .room-info {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 3rem;
            margin-bottom: 3rem;
        }
        
        .room-content h2 {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: #333;
        }
        
        .room-meta {
            display: flex;
            gap: 2rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #eee;
            flex-wrap: wrap;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #666;
        }
        
        .meta-item i {
            color: #c19a6b;
        }
        
        .room-price {
            font-size: 2rem;
            font-weight: bold;
            color: #c19a6b;
            margin-bottom: 1.5rem;
        }
        
        .room-price span {
            font-size: 1rem;
            color: #777;
        }
        
        .room-description {
            color: #666;
            line-height: 1.8;
            margin-bottom: 2rem;
        }
        
        /* Amenities */
        .room-amenities {
            margin-bottom: 2rem;
        }
        
        .amenities-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        
        .amenity-item {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.8rem;
            background: #f8f8f8;
            border-radius: 4px;
        }
        
        .amenity-item i {
            color: #c19a6b;
            font-size: 1.2rem;
            width: 25px;
        }
        
        /* Booking Sidebar */
        .booking-sidebar {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 100px;
        }
        
        .booking-sidebar h3 {
            margin-bottom: 1.5rem;
            color: #333;
            text-align: center;
        }
        
        .booking-form .form-group {
            margin-bottom: 1rem;
        }
        
        .booking-form label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #555;
        }
        
        .booking-form input,
        .booking-form select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }
        
        .booking-btn {
            width: 100%;
            padding: 15px;
            font-size: 1.1rem;
            margin-top: 1rem;
        }
        
        /* Similar Rooms */
        .similar-rooms {
            margin-top: 4rem;
        }
        
        .similar-rooms h3 {
            margin-bottom: 2rem;
            text-align: center;
            color: #333;
        }
        
        .rooms-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .room-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }
        
        .room-card:hover {
            transform: translateY(-5px);
        }
        
        .room-card-image {
            height: 200px;
            overflow: hidden;
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .room-card-image img {
            width: auto;
            height: auto;
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        
        .room-card-content {
            padding: 1.5rem;
        }
        
        .room-card-title {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            color: #333;
        }
        
        .room-card-price {
            font-size: 1.3rem;
            font-weight: bold;
            color: #c19a6b;
            margin-bottom: 1rem;
        }
        
        .room-card-actions {
            display: flex;
            gap: 1rem;
        }
        
        /* Loading States */
        .loading {
            text-align: center;
            padding: 3rem;
        }
        
        .loading-spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #c19a6b;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 1rem;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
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
        
        .copyright {
            text-align: center;
            padding: 1.5rem 0;
            margin-top: 3rem;
            border-top: 1px solid #444;
        }
        
        /* Responsive Styles */
        @media (max-width: 992px) {
            .room-info {
                grid-template-columns: 1fr;
            }
            
            .booking-sidebar {
                position: static;
            }
            
            .gallery-main {
                height: 350px;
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
            
            .room-details {
                padding: 3rem 0;
            }
            
            .gallery-main {
                height: 300px;
            }
            
            .gallery-thumbnails {
                grid-template-columns: repeat(auto-fit, minmax(80px, 1fr));
            }
            
            .gallery-thumb {
                height: 70px;
            }
            
            .amenities-grid {
                grid-template-columns: 1fr;
            }
            
            .rooms-grid {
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
            <h1 id="roomTitle">Room Details</h1>
        </div>
    </section>

    <!-- Room Details Section -->
    <section class="room-details">
        <div class="container">
            <!-- Breadcrumb -->
            <div class="breadcrumb">
                <a href="/">Home</a>
                <span>/</span>
                <a href="rooms">Rooms</a>
                <span>/</span>
                <span id="breadcrumbRoomName">Room Details</span>
            </div>

            <div id="roomContainer">
                <div class="loading">
                    <div class="loading-spinner"></div>
                    <p>Loading room details...</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container footer-container">
            <div class="footer-col">
                <h4 id="footerHotelName">Luxury Haven Hotel</h4>
                <p id="footerDescription">Experience the epitome of luxury and comfort with our exceptional hospitality and world-class amenities.</p>
                <div class="social-links" id="socialLinks">
                    <!-- Social links will be populated by JavaScript -->
                </div>
            </div>
            
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="/">Home</a></li>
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
            <p>&copy; <span id="currentYear">2023</span> <span id="copyrightHotelName">Luxury Haven Hotel</span>. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Lightbox2 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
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

            // Get room ID from URL
            function getRoomId() {
                const urlParams = new URLSearchParams(window.location.search);
                return urlParams.get('id');
            }

            // Load room details
            function loadRoomDetails() {
                const roomId = getRoomId();
                if (!roomId) {
                    document.getElementById('roomContainer').innerHTML = `
                        <div class="alert alert-danger">
                            <h3>Room Not Found</h3>
                            <p>No room ID specified. Please select a room from the <a href="rooms">rooms page</a>.</p>
                        </div>
                    `;
                    return;
                }

                fetch(`/admin/ajax/room_api.php?action=read&id=${roomId}`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success && data.data) {
                            displayRoomDetails(data.data);
                        } else {
                            throw new Error(data.error || 'Failed to fetch room details');
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching room details:', error);
                        document.getElementById('roomContainer').innerHTML = `
                            <div class="alert alert-danger">
                                <h3>Error Loading Room</h3>
                                <p>Unable to load room details. Please try again later.</p>
                                <p class="error-detail">Error: ${error.message}</p>
                            </div>
                        `;
                    });
            }

            // Display room details
            function displayRoomDetails(room) {
                // Update page title and breadcrumb
                document.getElementById('roomTitle').textContent = room.name || room.room_type;
                document.getElementById('breadcrumbRoomName').textContent = room.name || room.room_type;

                // Generate gallery HTML
                let galleryHTML = '';
                if (room.images && room.images.length > 0) {
                    const mainImage = room.images[0];
                    galleryHTML = `
                        <div class="room-gallery">
                            <div class="gallery-main">
                                <a href="${mainImage.path}" data-lightbox="room-gallery" data-title="${room.name || room.room_type}">
                                    <img src="${mainImage.path}" alt="${room.name || room.room_type}">
                                </a>
                            </div>
                            <div class="gallery-thumbnails">
                                ${room.images.map((image, index) => `
                                    <div class="gallery-thumb ${index === 0 ? 'active' : ''}" data-image="${image.path}">
                                        <img src="${image.path}" alt="Thumbnail ${index + 1}">
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                    `;
                } else {
                    galleryHTML = `
                        <div class="room-gallery">
                            <div class="gallery-main">
                                <img src="/admin/ajax/uploads/rooms/default.png" alt="${room.name || room.room_type}">
                            </div>
                        </div>
                    `;
                }

                // Generate amenities HTML
                let amenitiesHTML = '';
                if (room.amenities && Object.keys(room.amenities).length > 0) {
                    amenitiesHTML = `
                        <div class="room-amenities">
                            <h3>Room Amenities</h3>
                            <div class="amenities-grid">
                                ${Object.values(room.amenities).map(amenity => `
                                    <div class="amenity-item">
                                        <i class="${amenity.icon || 'fas fa-check'}"></i>
                                        <span>${amenity.name}</span>
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                    `;
                }

                // Generate similar rooms HTML
                const similarRoomsHTML = `
                    <div class="similar-rooms">
                        <h3>Similar Rooms</h3>
                        <div class="rooms-grid" id="similarRoomsContainer">
                            <div class="loading">
                                <div class="loading-spinner"></div>
                                <p>Loading similar rooms...</p>
                            </div>
                        </div>
                    </div>
                `;

                const roomHTML = `
                    ${galleryHTML}
                    
                    <div class="room-info">
                        <div class="room-content">
                            <h2>${room.name || room.room_type}</h2>
                            
                            <div class="room-meta">
                                <div class="meta-item">
                                    <i class="fas fa-user"></i>
                                    <span>Sleeps ${room.capacity || 2} guests</span>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-hashtag"></i>
                                    <span>Room ${room.room_number || ''}</span>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-bed"></i>
                                    <span>${room.room_type || 'Standard Room'}</span>
                                </div>
                            </div>
                            
                            <div class="room-price">
                                $${parseFloat(room.price_per_night).toFixed(2)} <span>/night</span>
                            </div>
                            
                            <div class="room-description">
                                ${room.description || 'Luxurious accommodation with premium amenities and exceptional comfort.'}
                            </div>
                            
                            ${amenitiesHTML}
                        </div>
                        
                        <div class="booking-sidebar">
                            <h3>Book This Room</h3>
                            <form class="booking-form" action="booking-form" method="GET">
                                <input type="hidden" name="room_id" value="${room.id}">
                                
                                <div class="form-group">
                                    <label for="check-in">Check In</label>
                                    <input type="date" id="check-in" name="check_in" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="check-out">Check Out</label>
                                    <input type="date" id="check-out" name="check_out" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="adults">Adults</label>
                                    <select id="adults" name="adults" required>
                                        <option value="1">1 Adult</option>
                                        <option value="2" selected>2 Adults</option>
                                        <option value="3">3 Adults</option>
                                        <option value="4">4 Adults</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="children">Children</label>
                                    <select id="children" name="children">
                                        <option value="0" selected>0 Children</option>
                                        <option value="1">1 Child</option>
                                        <option value="2">2 Children</option>
                                        <option value="3">3 Children</option>
                                    </select>
                                </div>
                                
                                <button type="submit" class="btn booking-btn">
                                    <i class="fas fa-calendar-check"></i> Book Now
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    ${similarRoomsHTML}
                `;

                document.getElementById('roomContainer').innerHTML = roomHTML;

                // Initialize gallery functionality
                initializeGallery();
                
                // Initialize date inputs
                initializeDateInputs();
                
                // Load similar rooms
                loadSimilarRooms(room.room_type, room.id);
            }

            // Initialize gallery functionality
            function initializeGallery() {
                const thumbs = document.querySelectorAll('.gallery-thumb');
                const mainImage = document.querySelector('.gallery-main img');
                const mainLink = document.querySelector('.gallery-main a');
                
                thumbs.forEach(thumb => {
                    thumb.addEventListener('click', function() {
                        const imageSrc = this.getAttribute('data-image');
                        
                        // Update main image
                        if (mainImage) {
                            mainImage.src = imageSrc;
                        }
                        if (mainLink) {
                            mainLink.href = imageSrc;
                        }
                        
                        // Update active thumb
                        thumbs.forEach(t => t.classList.remove('active'));
                        this.classList.add('active');
                    });
                });
            }

            // Initialize date inputs
            function initializeDateInputs() {
                const checkInInput = document.getElementById('check-in');
                const checkOutInput = document.getElementById('check-out');
                
                if (checkInInput) {
                    const today = new Date().toISOString().split('T')[0];
                    checkInInput.setAttribute('min', today);
                }
                
                if (checkInInput && checkOutInput) {
                    checkInInput.addEventListener('change', function() {
                        checkOutInput.setAttribute('min', this.value);
                    });
                }
            }

            // Load similar rooms
            function loadSimilarRooms(roomType, currentRoomId) {
                fetch('/admin/ajax/room_api.php?action=read_available')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.data) {
                            // Filter similar rooms by type, excluding current room
                            const similarRooms = data.data.filter(room => 
                                room.room_type === roomType && room.id != currentRoomId
                            ).slice(0, 3); // Show max 3 similar rooms
                            
                            displaySimilarRooms(similarRooms);
                        }
                    })
                    .catch(error => {
                        console.error('Error loading similar rooms:', error);
                        document.getElementById('similarRoomsContainer').innerHTML = `
                            <p class="text-center">Unable to load similar rooms</p>
                        `;
                    });
            }

            // Display similar rooms
            function displaySimilarRooms(rooms) {
                const container = document.getElementById('similarRoomsContainer');
                
                if (rooms.length === 0) {
                    container.innerHTML = '<p class="text-center">No similar rooms found</p>';
                    return;
                }
                
                let roomsHTML = '';
                
                rooms.forEach(room => {
                    roomsHTML += `
                        <div class="room-card">
                            <div class="room-card-image">
                                <img src="${room.primary_image || '/admin/ajax/uploads/rooms/default.png'}" alt="${room.name || room.room_type}">
                            </div>
                            <div class="room-card-content">
                                <h4 class="room-card-title">${room.name || room.room_type}</h4>
                                <div class="room-card-price">$${parseFloat(room.price_per_night).toFixed(2)}/night</div>
                                <p>${room.description ? room.description.substring(0, 100) + '...' : 'Luxurious accommodation with premium amenities.'}</p>
                                <div class="room-card-actions">
                                    <a href="room-details?id=${room.id}" class="action-btn view-btn">
                                        <i class="fas fa-eye"></i> View Details
                                    </a>
                                    <a href="booking-form?room_id=${room.id}" class="action-btn book-btn">
                                        <i class="fas fa-calendar-check"></i> Book Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    `;
                });
                
                container.innerHTML = roomsHTML;
            }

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

                        // Update footer description
                        if (website.website_title) {
                            document.getElementById('footerDescription').textContent = website.website_title;
                        }

                        // Update social links
                        const socialLinks = document.getElementById('socialLinks');
                        socialLinks.innerHTML = ''; // Clear existing
                        if (social.facebook) socialLinks.innerHTML += `<a href="${social.facebook}"><i class="fab fa-facebook-f"></i></a>`;
                        if (social.twitter) socialLinks.innerHTML += `<a href="${social.twitter}"><i class="fab fa-twitter"></i></a>`;
                        if (social.instagram) socialLinks.innerHTML += `<a href="${social.instagram}"><i class="fab fa-instagram"></i></a>`;
                        if (social.linkedin) socialLinks.innerHTML += `<a href="${social.linkedin}"><i class="fab fa-linkedin-in"></i></a>`;
                        
                        // Update current year
                        document.getElementById('currentYear').textContent = new Date().getFullYear();
                    }
                })
                .catch(err => {
                    console.error('Error loading settings:', err);
                    document.getElementById('currentYear').textContent = new Date().getFullYear();
                });

            // Load room details
            loadRoomDetails();
        });
    </script>
</body>
</html>