<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Availability - Luxury Haven Hotel</title>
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
        
        .page-banner p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto;
        }
        
        /* Availability Section */
        .availability {
            padding: 5rem 0;
        }
        
        .availability-filter {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }
        
        .filter-title {
            text-align: center;
            margin-bottom: 1.5rem;
            color: #333;
            font-size: 1.8rem;
        }
        
        .filter-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
        }
        
        .form-group label {
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #555;
        }
        
        .form-input, .form-select {
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        .form-input:focus, .form-select:focus {
            border-color: #c19a6b;
            outline: none;
            box-shadow: 0 0 0 3px rgba(193, 154, 107, 0.2);
        }
        
        .filter-btn {
            grid-column: 1 / -1;
            display: flex;
            justify-content: center;
            margin-top: 1rem;
        }
        
        .results-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
        }
        
        .room-result-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }
        
        .room-result-card:hover {
            transform: translateY(-5px);
        }
        
        .room-result-image {
            height: 200px;
            overflow: hidden;
        }
        
        .room-result-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }
        
        .room-result-card:hover .room-result-image img {
            transform: scale(1.05);
        }
        
        .room-result-details {
            padding: 1.5rem;
        }
        
        .room-result-title {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: #333;
        }
        
        .room-result-price {
            font-size: 1.5rem;
            font-weight: bold;
            color: #c19a6b;
            margin-bottom: 1rem;
        }
        
        .room-result-price span {
            font-size: 1rem;
            color: #777;
        }
        
        .room-result-features {
            list-style: none;
            margin-bottom: 1.5rem;
        }
        
        .room-result-features li {
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            font-size: 0.9rem;
            color: #555;
        }
        
        .room-result-features li i {
            color: #c19a6b;
            margin-right: 0.5rem;
        }
        
        .room-result-actions {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
        }
        
        .action-btn {
            padding: 0.7rem 1.2rem;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            transition: all 0.3s;
            flex: 1;
            justify-content: center;
        }
        
        .view-btn {
            background: #f8f8f8;
            color: #333;
            border: 1px solid #ddd;
        }
        
        .view-btn:hover {
            background: #e8e8e8;
        }
        
        .book-btn {
            background: #c19a6b;
            color: white;
        }
        
        .book-btn:hover {
            background: #a5825d;
        }
        
        .action-btn i {
            margin-right: 0.5rem;
        }
        
        .no-results {
            grid-column: 1 / -1;
            text-align: center;
            padding: 3rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .no-results i {
            font-size: 3rem;
            color: #ddd;
            margin-bottom: 1rem;
        }
        
        .no-results h3 {
            color: #777;
            margin-bottom: 1rem;
        }
        
        .loading {
            grid-column: 1 / -1;
            text-align: center;
            padding: 2rem;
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
            
            .availability {
                padding: 3rem 0;
            }
            
            .filter-form {
                grid-template-columns: 1fr;
            }
            
            .results-container {
                grid-template-columns: 1fr;
            }
            
            .room-result-actions {
                flex-direction: column;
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
            <h1>Find Available Rooms</h1>
            <p>Check availability and book your perfect stay</p>
        </div>
    </section>

    <!-- Availability Section -->
    <section class="availability">
        <div class="container">
            <div class="availability-filter">
                <h2 class="filter-title">Search Availability</h2>
                <form class="filter-form" id="availabilityForm">
                    <div class="form-group">
                        <label for="check-in">Check In</label>
                        <input type="date" id="check-in" name="check-in" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label for="check-out">Check Out</label>
                        <input type="date" id="check-out" name="check-out" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label for="adults">Adults</label>
                        <select id="adults" name="adults" class="form-select">
                            <option value="1">1 Adult</option>
                            <option value="2" selected>2 Adults</option>
                            <option value="3">3 Adults</option>
                            <option value="4">4 Adults</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="children">Children</label>
                        <select id="children" name="children" class="form-select">
                            <option value="0" selected>0 Children</option>
                            <option value="1">1 Child</option>
                            <option value="2">2 Children</option>
                            <option value="3">3 Children</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="room-type">Room Type</label>
                        <select id="room-type" name="room-type" class="form-select">
                            <option value="any">Any Room Type</option>
                            <option value="standard">Standard Room</option>
                            <option value="deluxe">Deluxe Room</option>
                            <option value="executive">Executive Suite</option>
                            <option value="presidential">Presidential Suite</option>
                        </select>
                    </div>
                    <div class="form-group filter-btn">
                        <button type="submit" class="btn">
                            <i class="fas fa-search"></i> Check Availability
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="results-container" id="resultsContainer">
                <div class="no-results">
                    <i class="fas fa-search"></i>
                    <h3>Search for available rooms</h3>
                    <p>Use the form above to check availability for your stay</p>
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

    // Set minimum date for check-in to today
    const today = new Date().toISOString().split('T')[0];
    const checkInInput = document.getElementById('check-in');
    const checkOutInput = document.getElementById('check-out');
    
    if (checkInInput) {
        checkInInput.setAttribute('min', today);
    }
    
    // Set minimum date for check-out to check-in date
    if (checkInInput && checkOutInput) {
        checkInInput.addEventListener('change', function() {
            checkOutInput.setAttribute('min', this.value);
        });
    }
    
    // Handle form submission
    const availabilityForm = document.getElementById('availabilityForm');
    const resultsContainer = document.getElementById('resultsContainer');
    
    if (availabilityForm) {
        availabilityForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Show loading state
            resultsContainer.innerHTML = `
                <div class="loading">
                    <div class="loading-spinner"></div>
                    <p>Searching for available rooms...</p>
                </div>
            `;
            
            // Get form data
            const formData = new FormData(availabilityForm);
            const checkIn = formData.get('check-in');
            const checkOut = formData.get('check-out');
            const roomType = formData.get('room-type');
            const adults = formData.get('adults');
            const children = formData.get('children');
            
            // Check availability with real API
            checkAvailability(checkIn, checkOut, roomType, adults, children);
        });
    }
    
    // Check availability function with real API
    function checkAvailability(checkIn, checkOut, roomType, adults, children) {
        // First, fetch all available rooms
        fetch('/admin/ajax/room_api.php?action=read_available')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success && data.data) {
                    let availableRooms = data.data;
                    
                    // Filter by room type if specified
                    if (roomType !== 'any') {
                        availableRooms = availableRooms.filter(room => 
                            room.room_type && room.room_type.toLowerCase() === roomType.toLowerCase()
                        );
                    }
                    
                    // Filter by capacity (adults + children)
                    const totalGuests = parseInt(adults) + parseInt(children);
                    availableRooms = availableRooms.filter(room => 
                        room.capacity && parseInt(room.capacity) >= totalGuests
                    );
                    
                    // Display results
                    displayResults(availableRooms, checkIn, checkOut, adults, children);
                } else {
                    throw new Error(data.error || 'Failed to fetch rooms');
                }
            })
            .catch(error => {
                console.error('Error fetching rooms:', error);
                resultsContainer.innerHTML = `
                    <div class="no-results">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h3>Error loading rooms</h3>
                        <p>Please try again later or contact support</p>
                        <p class="error-detail" style="font-size: 0.8rem; margin-top: 1rem; color: #888;">
                            Error: ${error.message}
                        </p>
                    </div>
                `;
            });
    }
    
    // Display results function
    function displayResults(rooms, checkIn, checkOut, adults, children) {
        if (rooms.length === 0) {
            resultsContainer.innerHTML = `
                <div class="no-results">
                    <i class="fas fa-bed"></i>
                    <h3>No rooms available for your selected criteria</h3>
                    <p>Please try adjusting your search criteria or dates</p>
                </div>
            `;
            return;
        }
        
        let resultsHTML = '';
        
        // Calculate number of nights
        const checkInDate = new Date(checkIn);
        const checkOutDate = new Date(checkOut);
        const timeDiff = checkOutDate.getTime() - checkInDate.getTime();
        const nights = Math.ceil(timeDiff / (1000 * 3600 * 24));
        
        rooms.forEach(room => {
            // Calculate total price
            const totalPrice = room.price_per_night * nights;
            
            // Get room image
            const roomImage = room.primary_image || '/admin/ajax/uploads/rooms/default.png';
            
            // Generate features list from amenities
            let featuresHTML = '';
            if (room.amenities && room.amenities.length > 0) {
                room.amenities.forEach(amenity => {
                    featuresHTML += `<li><i class="fas fa-check"></i> ${amenity.name}</li>`;
                });
            } else {
                // Default features if no amenities
                featuresHTML = `
                    <li><i class="fas fa-bed"></i> Comfortable Bed</li>
                    <li><i class="fas fa-wifi"></i> Free WiFi</li>
                    <li><i class="fas fa-tv"></i> Flat Screen TV</li>
                    <li><i class="fas fa-snowflake"></i> Air Conditioning</li>
                `;
            }
            
            resultsHTML += `
                <div class="room-result-card">
                    <div class="room-result-image">
                        <img src="${roomImage}" alt="${room.name || room.room_type}">
                    </div>
                    <div class="room-result-details">
                        <h3 class="room-result-title">${room.name || room.room_type}</h3>
                        <div class="room-result-price">$${room.price_per_night} <span>/night</span></div>
                        <div class="room-result-price" style="font-size: 1rem; color: #777;">
                            Total: $${totalPrice} for ${nights} night${nights !== 1 ? 's' : ''}
                        </div>
                        <ul class="room-result-features">
                            ${featuresHTML}
                            <li><i class="fas fa-user"></i> Sleeps ${room.capacity || 2} guests</li>
                            <li><i class="fas fa-hashtag"></i> Room ${room.room_number || ''}</li>
                        </ul>
                        <div class="room-result-actions">
                            <a href="room_details?id=${room.id}" class="action-btn view-btn">
                                <i class="fas fa-eye"></i> View Details
                            </a>
                            <a href="booking?room_id=${room.id}&check_in=${checkIn}&check_out=${checkOut}&adults=${adults}&children=${children}" 
                               class="action-btn book-btn">
                                <i class="fas fa-calendar-check"></i> Book Now
                            </a>
                        </div>
                    </div>
                </div>
            `;
        });
        
        resultsContainer.innerHTML = resultsHTML;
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
            // Set current year even if settings fail to load
            document.getElementById('currentYear').textContent = new Date().getFullYear();
        });
});
    </script>
</body>
</html>   