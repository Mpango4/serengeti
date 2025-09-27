<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Form - Luxury Haven Hotel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="booking.css">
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
            <h1>Complete Your Booking</h1>
        </div>
    </section>

    <!-- Booking Form Section -->
    <section class="booking-form-section">
        <div class="container">
            <!-- Breadcrumb -->
            <div class="breadcrumb">
                <a href="/">Home</a>
                <span>/</span>
                <a href="rooms">Rooms</a>
                <span>/</span>
                <span>Booking</span>
            </div>

            <div class="booking-container">
                <div class="booking-content">
                    <h2>Guest Information</h2>
                    <form id="bookingForm">
                        <input type="hidden" id="roomId" name="room_id">
                        <input type="hidden" id="checkIn" name="check_in">
                        <input type="hidden" id="checkOut" name="check_out">
                        <input type="hidden" id="adultsCount" name="adults">
                        <input type="hidden" id="childrenCount" name="children">
                        
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="firstName">First Name *</label>
                                <input type="text" id="firstName" name="first_name" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="lastName">Last Name *</label>
                                <input type="text" id="lastName" name="last_name" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="phone">Phone Number *</label>
                                <input type="tel" id="phone" name="phone" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="address">Address</label>
                            <input type="text" id="address" name="address">
                        </div>
                        
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="city">City</label>
                            <input type="text" id="city" name="city">
                            </div>
                            
                            <div class="form-group">
                                <label for="country">Country</label>
                                <input type="text" id="country" name="country">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="specialRequests">Special Requests</label>
                            <textarea id="specialRequests" name="special_requests" placeholder="Any special requests or requirements..."></textarea>
                        </div>
                        
                        <div class="form-submit">
                            <button type="submit" class="btn">
                                <i class="fas fa-check-circle"></i> Confirm Booking
                            </button>
                        </div>
                    </form>
                </div>
                
                <div class="booking-summary">
                    <h3>Booking Summary</h3>
                    <div id="bookingSummary">
                        <div class="loading">
                            <div class="loading-spinner"></div>
                            <p>Loading booking details...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Login Modal -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h3 class="modal-title">Login Required</h3>
            <p>You need to be logged in to complete your booking.</p>
            <div class="modal-form">
                <input type="text" id="loginUsername" placeholder="Username or Email">
                <input type="password" id="loginPassword" placeholder="Password">
                <button id="modalLoginBtn">Login</button>
            </div>
            <p>Don't have an account? <a href="register">Register here</a></p>
        </div>
    </div>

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

            // Modal functionality
            const modal = document.getElementById('loginModal');
            const closeBtn = document.querySelector('.close');
            
            closeBtn.addEventListener('click', function() {
                modal.style.display = 'none';
            });
            
            window.addEventListener('click', function(event) {
                if (event.target == modal) {
                    modal.style.display = 'none';
                }
            });

            // Get URL parameters
            function getUrlParams() {
                const urlParams = new URLSearchParams(window.location.search);
                return {
                    room_id: urlParams.get('room_id'),
                    check_in: urlParams.get('check_in'),
                    check_out: urlParams.get('check_out'),
                    adults: urlParams.get('adults'),
                    children: urlParams.get('children')
                };
            }

            // Load booking details
            function loadBookingDetails() {
                const params = getUrlParams();
                
                if (!params.room_id) {
                    document.getElementById('bookingSummary').innerHTML = `
                        <div class="alert alert-danger">
                            <p>No room selected. Please <a href="rooms">select a room</a> first.</p>
                        </div>
                    `;
                    return;
                }

                // Set hidden form values
                document.getElementById('roomId').value = params.room_id;
                document.getElementById('checkIn').value = params.check_in || '';
                document.getElementById('checkOut').value = params.check_out || '';
                document.getElementById('adultsCount').value = params.adults || '2';
                document.getElementById('childrenCount').value = params.children || '0';

                // Fetch room details
                fetch(`/admin/ajax/room_api.php?action=read&id=${params.room_id}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.data) {
                            displayBookingSummary(data.data, params);
                        } else {
                            throw new Error('Failed to load room details');
                        }
                    })
                    .catch(error => {
                        console.error('Error loading booking details:', error);
                        document.getElementById('bookingSummary').innerHTML = `
                            <div class="alert alert-danger">
                                <p>Error loading booking details. Please try again.</p>
                            </div>
                        `;
                    });
            }

            // Display booking summary
            function displayBookingSummary(room, params) {
                // Calculate number of nights
                let nights = 1;
                if (params.check_in && params.check_out) {
                    const checkInDate = new Date(params.check_in);
                    const checkOutDate = new Date(params.check_out);
                    const timeDiff = checkOutDate.getTime() - checkInDate.getTime();
                    nights = Math.ceil(timeDiff / (1000 * 3600 * 24));
                }

                // Calculate prices
                const roomPrice = parseFloat(room.price_per_night) || 0;
                const subtotal = roomPrice * nights;
                const tax = subtotal * 0.1; // 10% tax
                const total = subtotal + tax;

                const summaryHTML = `
                    <div class="room-summary">
                        <div class="room-summary-image">
                            <img src="${room.primary_image || '/admin/ajax/uploads/rooms/default.png'}" alt="${room.name || room.room_type}">
                        </div>
                        <div class="room-summary-details">
                            <h4>${room.name || room.room_type}</h4>
                            <div class="room-summary-price">$${roomPrice.toFixed(2)}/night</div>
                        </div>
                    </div>
                    
                    <div class="price-details">
                        <div class="price-item">
                            <span>Room Rate (${nights} night${nights !== 1 ? 's' : ''})</span>
                            <span>$${subtotal.toFixed(2)}</span>
                        </div>
                        <div class="price-item">
                            <span>Tax & Fees</span>
                            <span>$${tax.toFixed(2)}</span>
                        </div>
                    </div>
                    
                    <div class="price-total">
                        <span>Total</span>
                        <span>$${total.toFixed(2)}</span>
                    </div>
                    
                    <div class="booking-details">
                        <h4>Booking Details</h4>
                        <p><strong>Check-in:</strong> ${params.check_in || 'Not specified'}</p>
                        <p><strong>Check-out:</strong> ${params.check_out || 'Not specified'}</p>
                        <p><strong>Guests:</strong> ${params.adults || '2'} Adults, ${params.children || '0'} Children</p>
                    </div>
                `;

                document.getElementById('bookingSummary').innerHTML = summaryHTML;
            }

            // Form submission
            document.getElementById('bookingForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Validate all required fields
                const requiredFields = ['first_name', 'last_name', 'email', 'phone'];
                let isValid = true;
                
                requiredFields.forEach(field => {
                    const input = this.elements[field];
                    if (!input.value.trim()) {
                        isValid = false;
                        input.style.borderColor = '#f44336';
                    } else {
                        input.style.borderColor = '#ddd';
                    }
                });
                
                if (!isValid) {
                    showNotification('Please fill all required fields', 'error');
                    return;
                }
                
                // Validate dates
                const checkIn = document.getElementById('checkIn').value;
                const checkOut = document.getElementById('checkOut').value;
                
                if (!checkIn || !checkOut) {
                    showNotification('Please select check-in and check-out dates', 'error');
                    return;
                }
                
                // Show loading state
                const submitBtn = this.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
                submitBtn.disabled = true;
                
                // Get form data
                const formData = new FormData(this);
                
                // Try to submit to the booking API
                fetch('/admin/ajax/bookings_api.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    // Check if we got redirected to login
                    if (response.redirected && response.url.includes('login')) {
                        // Show login modal instead of redirecting
                        modal.style.display = 'block';
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                        throw new Error('Authentication required');
                    }
                    
                    // Check if response is JSON
                    const contentType = response.headers.get('content-type');
                    if (contentType && contentType.includes('application/json')) {
                        return response.json();
                    } else {
                        return response.text().then(text => {
                            throw new Error('Server returned non-JSON response: ' + text.substring(0, 100));
                        });
                    }
                })
                .then(data => {
                    if (data && data.success) {
                        // Show success message
                        showNotification('Booking confirmed successfully! Your booking code: ' + data.booking_code, 'success');
                        
                        // Show booking details on the same page since no confirmation page exists
                        document.getElementById('bookingSummary').innerHTML += `
                            <div class="booking-confirmation" style="margin-top: 20px; padding: 15px; background: #f0f9f0; border-radius: 5px; border-left: 4px solid #4caf50;">
                                <h4>Booking Confirmed!</h4>
                                <p><strong>Booking ID:</strong> ${data.booking_id}</p>
                                <p><strong>Booking Code:</strong> ${data.booking_code}</p>
                                <p>Thank you for your booking. We've sent a confirmation to your email.</p>
                            </div>
                        `;
                        
                        // Disable the form after successful submission
                        document.getElementById('bookingForm').querySelectorAll('input, textarea, button').forEach(element => {
                            element.disabled = true;
                        });
                    } else if (data) {
                        throw new Error(data.error || 'Failed to create booking');
                    }
                })
                .catch(error => {
                    console.error('Booking error:', error);
                    
                    // If it's an auth error, we already showed the modal
                    if (error.message === 'Authentication required') {
                        return;
                    }
                    
                    let errorMessage = 'Error creating booking: ';
                    if (error.message.includes('non-JSON response')) {
                        errorMessage += 'Server error. Please check if the booking API is working.';
                    } else {
                        errorMessage += error.message;
                    }
                    
                    showNotification(errorMessage, 'error');
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                });
            });
            
            // Modal login functionality
            document.getElementById('modalLoginBtn').addEventListener('click', function() {
                const username = document.getElementById('loginUsername').value;
                const password = document.getElementById('loginPassword').value;
                
                if (!username || !password) {
                    showNotification('Please enter both username and password', 'error');
                    return;
                }
                
                const loginData = new FormData();
                loginData.append('username', username);
                loginData.append('password', password);
                
                fetch('admin/ajax/login_api.php', {
                    method: 'POST',
                    body: loginData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification('Login successful! You can now complete your booking.', 'success');
                        modal.style.display = 'none';
                        
                        // Resubmit the booking form after successful login
                        document.getElementById('bookingForm').dispatchEvent(new Event('submit'));
                    } else {
                        showNotification(data.message || 'Login failed', 'error');
                    }
                })
                .catch(error => {
                    console.error('Login error:', error);
                    showNotification('Error during login', 'error');
                });
            });
            
            // Helper function to show notifications
            function showNotification(message, type) {
                // Remove any existing notifications
                const existingNotification = document.querySelector('.booking-notification');
                if (existingNotification) {
                    existingNotification.remove();
                }
                
                const notification = document.createElement('div');
                notification.className = `booking-notification ${type}`;
                notification.innerHTML = `
                    <div class="notification-content">
                        <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
                        <span>${message}</span>
                    </div>
                `;
                
                document.body.appendChild(notification);
                
                // Auto remove after 5 seconds
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.remove();
                    }
                }, 5000);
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

            // Load booking details
            loadBookingDetails();
        });
    </script>
</body>
</html>