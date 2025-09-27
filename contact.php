<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title id="pageTitle">Contact Us - Luxury Haven Hotel</title>
    <meta name="description" content="" id="metaDescription">
    <meta name="keywords" content="" id="metaKeywords">
    <meta name="author" content="" id="metaAuthor">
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
        
        /* Contact Section */
        .contact {
            padding: 5rem 0;
        }
        
        .contact-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
        }
        
        .contact-info h3, 
        .contact-form h3 {
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
            color: #333;
            position: relative;
            padding-bottom: 10px;
        }
        
        .contact-info h3:after, 
        .contact-form h3:after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 3px;
            background-color: #c19a6b;
        }
        
        .contact-details li {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1.5rem;
        }
        
        .contact-details i {
            font-size: 1.2rem;
            color: #c19a6b;
            margin-right: 15px;
            margin-top: 5px;
            min-width: 20px;
        }
        
        .contact-details div {
            flex: 1;
        }
        
        .map {
            margin-top: 2rem;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .map iframe {
            display: block;
            width: 100%;
        }
        
        .contact-form {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .form-input {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 1.2rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        .form-input:focus {
            border-color: #c19a6b;
            outline: none;
            box-shadow: 0 0 0 3px rgba(193, 154, 107, 0.2);
        }
        
        textarea.form-input {
            min-height: 150px;
            resize: vertical;
        }
        
        .form-group {
            margin-bottom: 1.2rem;
        }
        
        .form-message {
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 1rem;
            display: none;
        }
        
        .form-message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            display: block;
        }
        
        .form-message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            display: block;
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
            .contact-container {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            
            .map {
                height: 300px;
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
            
            .contact {
                padding: 3rem 0;
            }
            
            .contact-form {
                padding: 1.5rem;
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
            
            .page-banner p {
                font-size: 1rem;
            }
            
            .contact-info h3, 
            .contact-form h3 {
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
                    <li><a href="rooms">Rooms</a></li>
                    <li><a href="amenities">Amenities</a></li>
                    <li><a href="gallery">Gallery</a></li>
                    <li><a href="contact" class="active">Contact</a></li>
                    <li><a href="login">Login</a></li>
                    <li><a href="booking" class="btn">Book Now</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Page Banner -->
    <section class="page-banner">
        <div class="container">
            <h1 id="bannerTitle">Contact Us</h1>
            <p id="bannerSubtitle">We'd love to hear from you. Get in touch with us.</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact">
        <div class="container">
            <div class="contact-container">
                <div class="contact-info">
                    <h3>Get In Touch</h3>
                    <ul class="contact-details">
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <div id="hotelAddress">123 Luxury Avenue, Prestige District, City</div>
                        </li>
                        <li>
                            <i class="fas fa-phone"></i>
                            <div id="hotelPhone">+1 (555) 123-4567</div>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <div id="hotelEmail">info@luxuryhaven.com</div>
                        </li>
                        <li>
                            <i class="fas fa-clock"></i>
                            <div id="frontDeskHours">Front Desk: 24/7</div>
                        </li>
                    </ul>
                    
                    <div class="map" id="mapContainer">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.343059446825!2d33.912345!3d-2.028901!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x185c1f0d0f1c2c7d%3A0xabcdef1234567890!2sBunda%20DDH%2C%20Mara%2C%20Tanzania!5e0!3m2!1sen!2sus!4v1694410000000!5m2!1sen!2sus" 
                            width="100%" 
                            height="300" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy"
                            title="Hotel Location Map">
                        </iframe>
                    </div>
                </div>
                
                <div class="contact-form">
                    <h3>Send Us a Message</h3>
                    <div id="formMessage" class="form-message"></div>
                    <form id="contactForm">
                        <input type="text" class="form-input" placeholder="Your Name" id="name" required>
                        <input type="email" class="form-input" placeholder="Your Email" id="email" required>
                        <input type="tel" class="form-input" placeholder="Your Phone" id="phone">
                        <input type="text" class="form-input" placeholder="Subject" id="subject">
                        <textarea class="form-input" placeholder="Your Message" id="message" rows="5" required></textarea>
                        <button type="submit" class="btn">Send Message</button>
                    </form>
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
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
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
                <h4>Newsletter</h4>
                <p>Subscribe to our newsletter for exclusive offers and updates.</p>
                <form id="newsletterForm">
                    <input type="email" class="form-input" placeholder="Your Email" required>
                    <button type="submit" class="btn">Subscribe</button>
                </form>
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

        // Form submission handling
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formMessage = document.getElementById('formMessage');
            formMessage.textContent = 'Thank you for your message! We will get back to you soon.';
            formMessage.classList.remove('error');
            formMessage.classList.add('success');
            formMessage.style.display = 'block';
            
            // Reset form
            this.reset();
            
            // Hide message after 5 seconds
            setTimeout(() => {
                formMessage.style.display = 'none';
            }, 5000);
        });

        // Newsletter form handling
        document.getElementById('newsletterForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Thank you for subscribing to our newsletter!');
            this.reset();
        });

        // Load hotel settings
        fetch('/admin/ajax/settings_api.php?action=fetch')
            .then(response => response.json())
            .then(data => {
                if (data.success && data.data) {
                    const general = data.data.general || {};
                    const website = data.data.website || {};
                    const social = data.data.social || {};
                    const seo = data.data.seo || {};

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

                    // Update contact information
                    if (general.hotel_address) {
                        document.getElementById('hotelAddress').textContent = general.hotel_address;
                    }
                    if (general.hotel_phone) {
                        document.getElementById('hotelPhone').textContent = general.hotel_phone;
                    }
                    if (general.hotel_email) {
                        document.getElementById('hotelEmail').textContent = general.hotel_email;
                    }

                    // Update SEO elements
                    document.title = seo.meta_title_default || `${general.hotel_name} - Contact Us`;
                    document.getElementById('metaDescription').setAttribute('content', seo.meta_description_default || '');
                    document.getElementById('metaKeywords').setAttribute('content', seo.meta_keywords || '');
                    document.getElementById('metaAuthor').setAttribute('content', general.hotel_name || '');

                    // Update banner
                    if (website.website_title) {
                        document.getElementById('bannerSubtitle').textContent = website.website_title;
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
    </script>
</body>
</html>