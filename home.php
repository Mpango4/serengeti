<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title id="siteTitle">Luxury Haven Hotel</title>
  <meta name="description" id="metaDescription" content="">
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
    
    /* Hero Section */
    .hero {
      position: relative;
      height: 100vh;
      overflow: hidden;
      margin-top: 80px;
    }
    
    .hero-slider {
      position: absolute;
      width: 100%;
      height: 100%;
    }
    
    .hero-slide {
      position: absolute;
      width: 100%;
      height: 100%;
      background-size: cover;
      background-position: center;
      opacity: 0;
      transition: opacity 1s ease-in-out;
    }
    
    .hero-slide.active {
      opacity: 1;
    }
    
    .hero-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5);
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: white;
    }
    
    .hero-content {
      max-width: 800px;
      padding: 0 20px;
    }
    
    .hero-content h1 {
      font-size: 3.5rem;
      margin-bottom: 1rem;
      animation: fadeInUp 1s ease;
    }
    
    .hero-content p {
      font-size: 1.5rem;
      margin-bottom: 2rem;
      animation: fadeInUp 1.2s ease;
    }
    
    .hero-btn {
      padding: 15px 30px;
      background: #c19a6b;
      color: white;
      border-radius: 4px;
      font-size: 1.1rem;
      font-weight: 500;
      transition: all 0.3s;
      display: inline-block;
      animation: fadeInUp 1.4s ease;
    }
    
    .hero-btn:hover {
      background: #a5825d;
      transform: translateY(-3px);
    }
    
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    /* Section Styles */
    section {
      padding: 5rem 0;
    }
    
    .section-title {
      text-align: center;
      margin-bottom: 3rem;
    }
    
    .section-title h2 {
      font-size: 2.5rem;
      margin-bottom: 1rem;
      color: #333;
    }
    
    .section-title p {
      font-size: 1.2rem;
      color: #666;
    }
    
    /* About Section */
    .about-content {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 3rem;
      align-items: center;
    }
    
    .about-text h2 {
      font-size: 2rem;
      margin-bottom: 1.5rem;
      color: #333;
    }
    
    .about-text p {
      margin-bottom: 1.5rem;
      line-height: 1.8;
      color: #555;
    }
    
    .about-image {
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .about-image img {
      width: 100%;
      height: auto;
      display: block;
      transition: transform 0.5s;
    }
    
    .about-image:hover img {
      transform: scale(1.05);
    }
    
    /* Featured Rooms */
    .featured-rooms-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
      gap: 2rem;
    }
    
    .featured-room-card {
      background: white;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      transition: transform 0.3s;
    }
    
    .featured-room-card:hover {
      transform: translateY(-10px);
    }
    
    .featured-room-image {
      height: 250px;
      overflow: hidden;
    }
    
    .featured-room-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s;
    }
    
    .featured-room-card:hover .featured-room-image img {
      transform: scale(1.1);
    }
    
    .featured-room-details {
      padding: 1.5rem;
    }
    
    .featured-room-title {
      font-size: 1.5rem;
      margin-bottom: 0.5rem;
      color: #333;
    }
    
    .featured-room-price {
      font-size: 1.3rem;
      font-weight: bold;
      color: #c19a6b;
      margin-bottom: 1rem;
    }
    
    .featured-room-price span {
      font-size: 1rem;
      font-weight: normal;
      color: #666;
    }
    
    .featured-room-features {
      margin-bottom: 1.5rem;
    }
    
    .featured-room-features li {
      margin-bottom: 0.5rem;
      color: #555;
    }
    
    .featured-room-features i {
      color: #c19a6b;
      margin-right: 0.5rem;
    }
    
    /* Testimonials */
    .testimonials {
      background: #f5f5f5;
    }
    
    .testimonials-list {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 2rem;
    }
    
    .testimonial {
      background: white;
      padding: 2rem;
      border-radius: 8px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
      text-align: center;
    }
    
    .testimonial-avatar {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      object-fit: cover;
      margin: 0 auto 1rem;
      border: 4px solid #c19a6b;
    }
    
    .testimonial-text {
      font-style: italic;
      margin-bottom: 1.5rem;
      color: #555;
      line-height: 1.6;
    }
    
    .testimonial-author {
      font-weight: bold;
      color: #333;
      margin-bottom: 0.5rem;
    }
    
    .testimonial-role {
      color: #666;
      font-size: 0.9rem;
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
    @media (max-width: 992px) {
      .hero-content h1 {
        font-size: 2.8rem;
      }
      
      .about-content {
        grid-template-columns: 1fr;
        gap: 2rem;
      }
      
      .about-image {
        order: -1;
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
      
      .hero {
        height: 80vh;
      }
      
      .hero-content h1 {
        font-size: 2.2rem;
      }
      
      .hero-content p {
        font-size: 1.2rem;
      }
      
      .section-title h2 {
        font-size: 2rem;
      }
      
      .featured-rooms-container {
        grid-template-columns: 1fr;
      }
      
      .testimonials-list {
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
    
    @media (max-width: 480px) {
      .hero-content h1 {
        font-size: 1.8rem;
      }
      
      .hero-content p {
        font-size: 1rem;
      }
      
      .section-title h2 {
        font-size: 1.8rem;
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
        <a href="/" class="logo" id="logoText">Luxury<span>Haven</span></a>
      </div>
      <button class="mobile-menu-btn" id="mobileMenuBtn">
        <i class="fas fa-bars"></i>
      </button>
      <nav>
        <ul id="navMenu">
          <li><a href="/" class="active">Home</a></li>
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

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-slider" id="heroSlider">
      <!-- Slides will be injected dynamically -->
    </div>
    <div class="hero-overlay">
      <div class="container hero-content">
        <h1 id="heroTitle">Experience Unparalleled Luxury</h1>
        <p id="heroSubtitle">Welcome to Luxury Haven Hotel, where exceptional experiences begin</p>
        <a href="booking" class="hero-btn">Book Your Stay</a>
      </div>
    </div>
  </section>

  <!-- About Section -->
  <section class="about">
    <div class="container">
      <div class="section-title">
        <h2>Welcome to <span id="hotelName">Luxury Haven</span></h2>
        <p>Where exceptional experiences begin</p>
      </div>
      <div class="about-content">
        <div class="about-text">
          <h2>Discover Our Story</h2>
          <p id="aboutText">Loading...</p>
          <a href="about" class="btn">Learn More</a>
        </div>
        <div class="about-image">
          <img id="aboutImage" src="" alt="Hotel Lobby">
        </div>
      </div>
    </div>
  </section>

  <!-- Featured Rooms Section -->
  <section class="featured-rooms">
    <div class="container">
      <div class="section-title">
        <h2>Featured Accommodations</h2>
        <p>Experience our most popular room categories</p>
      </div>
      <div class="featured-rooms-container" id="featuredRooms"></div>
      <div class="view-all" style="text-align: center; margin-top: 3rem;">
        <a href="rooms" class="btn">View All Rooms</a>
      </div>
    </div>
  </section>

  <!-- Testimonials Section -->
  <section class="testimonials">
    <div class="container testimonials-container">
      <div class="section-title">
        <h2>Guest Testimonials</h2>
        <p>What our guests say about us</p>
      </div>
      <div id="testimonialsList" class="testimonials-list"></div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="container footer-container">
      <div class="footer-col">
        <h4 id="footerHotelName">Luxury Haven Hotel</h4>
        <p id="footerDescription">Loading...</p>
        <div class="social-links" id="socialLinks"></div>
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
      <p>&copy; <span id="year"></span> <span id="footerHotelName2">Luxury Haven Hotel</span>. All Rights Reserved.</p>
    </div>
  </footer>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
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

      // Dynamic Year
      document.getElementById("year").textContent = new Date().getFullYear();

      // Load settings
      fetch("/admin/ajax/settings_api.php?action=fetch")
        .then(res => res.json())
        .then(data => {
          console.log("Settings API Response:", data);
          
          if (data.success && data.data) {
            const general = data.data.general || {};
            const website = data.data.website || {};
            const social = data.data.social || {};
            const seo = data.data.seo || {};
            const about = data.data.about || {};

            // Update page content
            document.getElementById("siteTitle").textContent = general.hotel_name || "Luxury Haven Hotel";
            document.getElementById("metaDescription").setAttribute("content", website.meta_description || seo.meta_description_default || "");
            document.getElementById("logoText").innerHTML = general.hotel_name || "Luxury<span>Haven</span>";
            document.getElementById("hotelName").textContent = general.hotel_name || "Luxury Haven";
            document.getElementById("footerHotelName").textContent = general.hotel_name || "Luxury Haven Hotel";
            document.getElementById("footerHotelName2").textContent = general.hotel_name || "Luxury Haven Hotel";
            document.getElementById("footerDescription").textContent = website.meta_description || seo.meta_description_default || "";

            // Update hero section
            document.getElementById("heroTitle").textContent = website.hero_title || "Experience Unparalleled Luxury";
            document.getElementById("heroSubtitle").textContent = website.hero_subtitle || "Welcome to our luxurious hotel experience";

            // About section
            if (about.about_title) {
              document.querySelector(".about-text h2").textContent = about.about_title;
            }
            document.getElementById("aboutText").textContent = about.about_text || "Discover our luxurious accommodations and exceptional service.";
            
            if (about.about_image) {
              document.getElementById("aboutImage").src = "/admin/ajax/" + about.about_image;
            } else {
              document.getElementById("aboutImage").src = "https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80";
            }

            // Hotel logo
            if (website.logo_path) {
              document.getElementById("hotelLogo").src = "/admin/ajax/" + website.logo_path;
            }

            // Social links
            const socials = document.getElementById("socialLinks");
            socials.innerHTML = "";
            if (social.facebook) socials.innerHTML += `<a href="${social.facebook}" target="_blank"><i class="fab fa-facebook-f"></i></a>`;
            if (social.twitter) socials.innerHTML += `<a href="${social.twitter}" target="_blank"><i class="fab fa-twitter"></i></a>`;
            if (social.instagram) socials.innerHTML += `<a href="${social.instagram}" target="_blank"><i class="fab fa-instagram"></i></a>`;
            if (social.linkedin) socials.innerHTML += `<a href="${social.linkedin}" target="_blank"><i class="fab fa-linkedin-in"></i></a>`;
            if (social.youtube) socials.innerHTML += `<a href="${social.youtube}" target="_blank"><i class="fab fa-youtube"></i></a>`;
          } else {
            console.error("Failed to load settings:", data.message);
          }
        })
        .catch(error => {
          console.error("Error fetching settings:", error);
        });

      // Load hero splash images
      fetch("/admin/ajax/gallery_api.php?action=get_featured")
        .then(res => res.json())
        .then(data => {
          const slider = document.getElementById("heroSlider");
          slider.innerHTML = "";

          if (data.success && data.data.length) {
            data.data.forEach((img, idx) => {
              const div = document.createElement("div");
              div.className = "hero-slide" + (idx === 0 ? " active" : "");
              div.style.backgroundImage = `url('/admin/ajax/${img.image_path}')`;
              slider.appendChild(div);
            });

            // Simple fade slider
            let current = 0;
            const slides = slider.querySelectorAll(".hero-slide");
            setInterval(() => {
              slides[current].classList.remove("active");
              current = (current + 1) % slides.length;
              slides[current].classList.add("active");
            }, 5000);
          } else {
            slider.innerHTML = `<div class="hero-slide active" style="background-image:url('https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80')"></div>`;
          }
        });

      // Load featured rooms
      fetch("/admin/ajax/room_api.php?action=read&featured=1")
        .then(res => res.json())
        .then(data => {
          const container = document.getElementById("featuredRooms");
          container.innerHTML = "";
          if (data.success && data.data.length) {
            data.data.forEach(room => {
              container.innerHTML += `
                <div class="featured-room-card">
                  <div class="featured-room-image">
                    <img src="${room.primary_image || 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'}" alt="${room.room_type}">
                  </div>
                  <div class="featured-room-details">
                    <h3 class="featured-room-title">${room.room_type}</h3>
                    <div class="featured-room-price">$${room.price} <span>/night</span></div>
                    <ul class="featured-room-features">
                      <li><i class="fas fa-check"></i> ${room.beds || 'Comfortable'} Beds</li>
                      <li><i class="fas fa-check"></i> Sleeps ${room.capacity || 2}</li>
                      <li><i class="fas fa-check"></i> Free WiFi</li>
                    </ul>
                    <a href="rooms?id=${room.id}" class="btn">View Details</a>
                  </div>
                </div>
              `;
            });
          } else {
            container.innerHTML = "<p>No featured rooms available. Please check back later.</p>";
          }
        });

      // Load testimonials
      fetch("/admin/ajax/testimonials_api.php?action=get_testimonials&limit=3")
        .then(res => res.json())
        .then(data => {
          const container = document.getElementById("testimonialsList");
          container.innerHTML = "";
          if (data.success && data.data.length) {
            data.data.forEach(t => {
              container.innerHTML += `
                <div class="testimonial">
                  <img src="${t.avatar_url || 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80'}" alt="${t.guest_name}" class="testimonial-avatar">
                  <p class="testimonial-text">"${t.testimonial_text}"</p>
                  <div class="testimonial-author">${t.guest_name}</div>
                  <div class="testimonial-role">${t.created_at}</div>
                </div>
              `;
            });
          } else {
            // Fallback testimonials
            container.innerHTML = `
              <div class="testimonial">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Sarah Johnson" class="testimonial-avatar">
                <p class="testimonial-text">"The most luxurious hotel I've ever stayed at. The attention to detail was exceptional!"</p>
                <div class="testimonial-author">Sarah Johnson</div>
                <div class="testimonial-role">Guest</div>
              </div>
              <div class="testimonial">
                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Michael Chen" class="testimonial-avatar">
                <p class="testimonial-text">"Perfect blend of modern amenities and classic luxury. Will definitely return!"</p>
                <div class="testimonial-author">Michael Chen</div>
                <div class="testimonial-role">Business Traveler</div>
              </div>
            `;
          }
        });
    });
  </script>
</body>
</html>