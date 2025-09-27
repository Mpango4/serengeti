<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rooms & Suites - Luxury Haven Hotel</title>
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
        
        /* Rooms Section */
        .rooms {
            padding: 5rem 0;
        }
        
        .room-detail {
            margin-bottom: 4rem;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .room-detail-content {
            display: flex;
            flex-wrap: wrap;
        }
        
        .room-detail-text {
            flex: 1;
            min-width: 300px;
            padding: 2rem;
        }
        
        .room-detail-image {
            flex: 1;
            min-width: 300px;
            overflow: hidden;
        }
        
        .room-detail-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        
        .room-detail:hover .room-detail-image img {
            transform: scale(1.05);
        }
        
        .room-detail h2 {
            font-size: 1.8rem;
            margin-bottom: 1rem;
            color: #333;
        }
        
        .room-price {
            font-size: 1.8rem;
            font-weight: bold;
            color: #c19a6b;
            margin-bottom: 1rem;
        }
        
        .room-price span {
            font-size: 1rem;
            color: #777;
        }
        
        .room-detail p {
            margin-bottom: 1.5rem;
            line-height: 1.6;
            color: #555;
        }
        
        .room-features {
            margin-bottom: 2rem;
        }
        
        .room-features li {
            margin-bottom: 0.8rem;
            display: flex;
            align-items: center;
            color: #555;
        }
        
        .room-features i {
            color: #c19a6b;
            margin-right: 0.8rem;
            width: 20px;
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
        @media (min-width: 769px) {
            .room-detail:nth-child(even) .room-detail-content {
                flex-direction: row-reverse;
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
            
            .rooms {
                padding: 3rem 0;
            }
            
            .room-detail-content {
                flex-direction: column;
            }
            
            .room-detail-text, 
            .room-detail-image {
                min-width: 100%;
            }
            
            .room-detail-image {
                height: 300px;
            }
            
            .header-logo .logo {
                font-size: 1.4rem;
            }
            
            .hotel-logo {
                width: 30px;
                height: 30px;
            }
        }
        
        @media (max-width: 480px) {
            .page-banner h1 {
                font-size: 1.8rem;
            }
            
            .room-detail h2 {
                font-size: 1.5rem;
            }
            
            .room-price {
                font-size: 1.5rem;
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
                    <li><a href="rooms" class="active">Rooms</a></li>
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
            <h1>Rooms & Suites</h1>
            <p>Experience unparalleled comfort in our meticulously designed accommodations</p>
        </div>
    </section>

    <!-- Rooms Section -->
    <section class="rooms">
        <div class="container" id="roomsContainer">
            <!-- Rooms will be dynamically populated here -->
            <p id="loadingRooms">Loading rooms...</p>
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
                <div class="faq-item">
                    <div class="faq-question">Do you have parking facilities?</div>
                    <div class="faq-answer">Yes, we offer complimentary valet parking for all our guests.</div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">Are pets allowed?</div>
                    <div class="faq-answer">We allow small pets with prior arrangement. Please contact us for details.</div>
                </div>
            </div>
        </div>
        
        <div class="container copyright">
            <p>&copy; <span id="currentYear">2023</span> <span id="copyrightHotelName">Luxury Haven Hotel</span>. All Rights Reserved.</p>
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

        // Fetch rooms from API
        const roomsContainer = document.getElementById('roomsContainer');
        const loadingText = document.getElementById('loadingRooms');

        fetch('/admin/ajax/room_api.php?action=read')
            .then(response => response.json())
            .then(data => {
                roomsContainer.innerHTML = ''; // Clear loading text
                if (data.success && data.data.length) {
                    data.data.forEach((room, index) => {
                        const roomDiv = document.createElement('div');
                        roomDiv.className = 'room-detail';
                        roomDiv.id = room.room_type.toLowerCase().replace(/\s+/g, '-');

                        // Construct room features (amenities)
                        let featuresHtml = '';
                        if (room.amenities && room.amenities.length) {
                            room.amenities.forEach(a => {
                                featuresHtml += `<li><i class="${a.icon || 'fas fa-check'}"></i> ${a.name}</li>`;
                            });
                        } else {
                            // Default features if none provided
                            featuresHtml = `
                                <li><i class="fas fa-bed"></i> ${room.beds || 'Comfortable Beds'}</li>
                                <li><i class="fas fa-user"></i> Sleeps ${room.capacity || 2}</li>
                                <li><i class="fas fa-wifi"></i> Free WiFi</li>
                                <li><i class="fas fa-tv"></i> Flat Screen TV</li>
                            `;
                        }

                        roomDiv.innerHTML = `
                            <div class="room-detail-content">
                                <div class="room-detail-text">
                                    <h2>${room.room_type || room.name}</h2>
                                    <div class="room-price">$${room.price || room.price_per_night} <span>/night</span></div>
                                    <p>${room.description || 'Luxurious accommodation with premium amenities.'}</p>
                                    <ul class="room-features">
                                        ${featuresHtml}
                                    </ul>
                                    <a href="room_details?id=${room.id}" class="btn">View Details</a>
                                </div>
                                <div class="room-detail-image">
                                    <img src="${room.primary_image || 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'}" alt="${room.room_type || room.name}">
                                </div>
                            </div>
                        `;

                        roomsContainer.appendChild(roomDiv);
                    });
                } else {
                    roomsContainer.innerHTML = '<p>No rooms found. Please check back later.</p>';
                }
            })
            .catch(err => {
                console.error('Error loading rooms:', err);
                roomsContainer.innerHTML = '<p>Error loading rooms. Please try again later.</p>';
            });
    </script>
</body>
</html>