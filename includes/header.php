<?php
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>H&B Computer Education - IT Education</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --accent: #4895ef;
            --dark: #1b263b;
            --darker: #0d1b2a;
            --light: #f8f9fa;
            --success: #4caf50;
            --warning: #ff9800;
            --danger: #f44336;
            --whatsapp: #25D366;
            --call: #34B7F1;
            --inquiry: #FF6B35;
            --review: #FF9800;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        
        /* ==================== NAVBAR STYLES - WHITE VERSION ==================== */
        .navbar {
            background: #ffffff;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            padding: 0.8rem 0;
            z-index: 1000;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
        }
        
        .navbar.scrolled {
            padding: 0.5rem 0;
            box-shadow: 0 5px 25px rgba(0,0,0,0.12);
            background: #ffffff;
        }
        
        .navbar-brand {
            padding: 0;
            margin: 0;
            display: flex;
            align-items: center;
        }
        
        .navbar-brand img {
            max-height: 70px;
            width: 200px;
            object-fit: contain;
        }
        
        .nav-link {
            color: #333 !important;
            margin: 0 0.2rem;
            padding: 0.5rem 0.8rem !important;
            transition: all 0.3s ease;
            position: relative;
            font-weight: 600;
            letter-spacing: 0.3px;
        }
        
        .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        
        .nav-link:hover::before {
            width: 70%;
        }
        
        .nav-link:hover {
            color: var(--primary) !important;
            transform: translateY(-2px);
        }
        
        .nav-link i {
            margin-right: 6px;
            font-size: 0.9rem;
            transition: transform 0.3s ease;
        }
        
        .nav-link:hover i {
            transform: translateX(-3px);
        }
        
        /* Active link styling */
        .nav-link.active {
            color: var(--primary) !important;
        }
        
        .nav-link.active::before {
            width: 70%;
        }
        
        /* Navbar Toggler */
        .navbar-toggler {
            border: none;
            padding: 0.5rem;
            background: var(--primary);
            border-radius: 8px;
        }
        
        .navbar-toggler:focus {
            box-shadow: none;
            outline: none;
        }
        
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255,255,255,0.9)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }
        
        /* Dropdown Menu */
        .dropdown-menu {
            background: #ffffff;
            border: 1px solid #eee;
            border-radius: 15px;
            margin-top: 10px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        
        .dropdown-item {
            color: #333;
            padding: 10px 20px;
            transition: all 0.3s ease;
            border-radius: 8px;
        }
        
        .dropdown-item:hover {
            background: linear-gradient(135deg, #4361ee10, #764ba210);
            color: var(--primary);
            transform: translateX(5px);
        }
        
        .dropdown-item i {
            margin-right: 8px;
            width: 20px;
        }
        
        /* ==================== FLOATING ACTION BUTTONS ==================== */
        .floating-buttons {
            position: fixed;
            bottom: 30px;
            right: 20px;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .floating-btn {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: white;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            position: relative;
            cursor: pointer;
        }
        
        .floating-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        }
        
        .floating-btn .btn-text {
            position: absolute;
            right: 70px;
            background: rgba(0,0,0,0.8);
            color: white;
            padding: 8px 15px;
            border-radius: 30px;
            font-size: 14px;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            pointer-events: none;
        }
        
        .floating-btn:hover .btn-text {
            opacity: 1;
            visibility: visible;
            right: 65px;
        }
        
        .btn-call {
            background: var(--call);
            animation: pulse-call 1.5s infinite;
        }
        
        .btn-whatsapp {
            background: var(--whatsapp);
            animation: pulse-whatsapp 1.8s infinite;
        }
        
        .btn-inquire {
            background: var(--inquiry);
            animation: pulse-inquire 2s infinite;
        }
        
        .btn-review {
            background: var(--review);
            animation: pulse-review 2.2s infinite;
        }
        
        @keyframes pulse-call {
            0% { box-shadow: 0 0 0 0 rgba(52, 183, 241, 0.7); }
            70% { box-shadow: 0 0 0 15px rgba(52, 183, 241, 0); }
            100% { box-shadow: 0 0 0 0 rgba(52, 183, 241, 0); }
        }
        
        @keyframes pulse-whatsapp {
            0% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.7); }
            70% { box-shadow: 0 0 0 15px rgba(37, 211, 102, 0); }
            100% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0); }
        }
        
        @keyframes pulse-inquire {
            0% { box-shadow: 0 0 0 0 rgba(255, 107, 53, 0.7); }
            70% { box-shadow: 0 0 0 15px rgba(255, 107, 53, 0); }
            100% { box-shadow: 0 0 0 0 rgba(255, 107, 53, 0); }
        }
        
        @keyframes pulse-review {
            0% { box-shadow: 0 0 0 0 rgba(255, 152, 0, 0.7); }
            70% { box-shadow: 0 0 0 15px rgba(255, 152, 0, 0); }
            100% { box-shadow: 0 0 0 0 rgba(255, 152, 0, 0); }
        }
        
        /* Tooltip/Badge for floating buttons */
        .floating-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: red;
            color: white;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 50%;
            font-weight: bold;
            animation: blink 1s infinite;
        }
        
        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        /* Review Modal Styles */
        .rating-input .stars {
            display: flex;
            gap: 10px;
            cursor: pointer;
            justify-content: center;
        }
        .rating-input .stars i {
            font-size: 2rem;
            color: #ddd;
            transition: all 0.2s ease;
        }
        .rating-input .stars i.active,
        .rating-input .stars i:hover,
        .rating-input .stars i:hover ~ i {
            color: #FFB300;
        }
        
        /* Responsive for floating buttons */
        @media (max-width: 768px) {
            .floating-buttons {
                bottom: 20px;
                right: 15px;
                gap: 10px;
            }
            .floating-btn {
                width: 45px;
                height: 45px;
            }
            .floating-btn i {
                font-size: 1.2rem;
            }
            .floating-btn .btn-text {
                font-size: 11px;
                padding: 5px 12px;
            }
            .floating-btn:hover .btn-text {
                right: 55px;
            }
        }
        
        /* ==================== FOOTER STYLES ==================== */
        footer {
            background: linear-gradient(135deg, #0d1b2a, #1b263b);
            color: rgba(255,255,255,0.85);
            padding: 60px 0 20px;
            margin-top: 50px;
            position: relative;
            overflow: hidden;
        }
        
        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #4361ee, #764ba2, #f093fb, #4facfe);
        }
        
        footer::after {
            content: '';
            position: absolute;
            bottom: 0;
            right: 0;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(67,97,238,0.1) 0%, transparent 70%);
            pointer-events: none;
        }
        
        .footer-brand {
            font-size: 2rem;
            font-weight: 800;
            background: linear-gradient(135deg, #fff, #4361ee);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            display: inline-block;
            margin-bottom: 15px;
        }
        
        .footer-social {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .social-icon {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            color: white;
            text-decoration: none;
        }
        
        .social-icon:hover {
            background: linear-gradient(135deg, #4361ee, #764ba2);
            transform: translateY(-5px);
            color: white;
        }
        
        footer h4, footer h5 {
            font-weight: 700;
            margin-bottom: 20px;
            position: relative;
            display: inline-block;
        }
        
        footer h4::after, footer h5::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 40px;
            height: 3px;
            background: linear-gradient(135deg, #4361ee, #764ba2);
            border-radius: 2px;
        }
        
        footer ul {
            padding: 0;
        }
        
        footer ul li {
            margin-bottom: 12px;
            list-style: none;
        }
        
        footer ul li a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        footer ul li a:hover {
            color: #4361ee;
            transform: translateX(8px);
        }
        
        footer ul li a i {
            font-size: 12px;
            transition: transform 0.3s ease;
        }
        
        footer ul li a:hover i {
            transform: translateX(3px);
        }
        
        .footer-contact p {
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .footer-contact p i {
            width: 30px;
            height: 30px;
            background: rgba(67,97,238,0.2);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        
        .footer-contact p:hover i {
            background: #4361ee;
            transform: scale(1.1);
        }
        
        .footer-newsletter {
            margin-top: 20px;
        }
        
        .newsletter-input {
            display: flex;
            background: rgba(255,255,255,0.1);
            border-radius: 50px;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.1);
            transition: all 0.3s ease;
        }
        
        .newsletter-input:hover {
            border-color: #4361ee;
        }
        
        .newsletter-input input {
            flex: 1;
            background: transparent;
            border: none;
            padding: 12px 20px;
            color: white;
            outline: none;
        }
        
        .newsletter-input input::placeholder {
            color: rgba(255,255,255,0.5);
        }
        
        .newsletter-input button {
            background: linear-gradient(135deg, #4361ee, #764ba2);
            border: none;
            padding: 0 15px;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .newsletter-input button:hover {
            transform: scale(1.05);
        }
        
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-top: 40px;
            padding-top: 20px;
            text-align: center;
        }
        
        .footer-bottom p {
            margin: 0;
            font-size: 0.9rem;
        }
        
        .footer-bottom a {
            color: #4361ee;
            text-decoration: none;
        }
        
        /* Back to Top Button */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            left: 30px;
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #4361ee, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            z-index: 999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(67,97,238,0.4);
        }
        
        .back-to-top.show {
            opacity: 1;
            visibility: visible;
        }
        
        .back-to-top:hover {
            transform: translateY(-5px);
            color: white;
        }
        
        /* Responsive */
        @media (max-width: 991px) {
            .navbar-collapse {
                background: #ffffff;
                padding: 20px;
                border-radius: 15px;
                margin-top: 15px;
                box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            }
            .nav-link {
                padding: 10px 0 !important;
            }
            .nav-link::before {
                display: none;
            }
            .navbar-brand img {
                max-height: 70px;
            }
        }
        
        @media (max-width: 768px) {
            .footer-brand {
                font-size: 1.5rem;
            }
            .back-to-top {
                bottom: 20px;
                left: 20px;
                width: 40px;
                height: 40px;
            }
            .navbar-brand img {
                max-height: 70px;
            }
        }
        
        /* Animation Classes */
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .animate-pulse {
            animation: pulse 2s infinite;
        }
    </style>
</head>
<body>
    
<!-- Navbar - White Version -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="./assets/images/logo.png" alt="H&B Education Logo">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="courses.php">Courses</a></li>
                <li class="nav-item"><a class="nav-link" href="trainers.php">Trainers</a></li>
                <li class="nav-item"><a class="nav-link" href="reviews.php">Reviews</a></li>
                <li class="nav-item"><a class="nav-link" href="placement.php">Placement</a></li>
                <li class="nav-item"><a class="nav-link" href="recruiters.php">Recruiters</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="certificate.php">Certificate</a></li>
                <li class="nav-item"><a class="nav-link" href="franchise.php">Franchise</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Floating Action Buttons -->
<div class="floating-buttons">
    <!-- Call Button -->
    <a href="tel:+919427664076" class="floating-btn btn-call" id="callBtn">
        <i class="fas fa-phone-alt fa-lg"></i>
        <span class="btn-text">Call Us</span>
        <span class="floating-badge">24/7</span>
    </a>
    
    <!-- WhatsApp Button -->
    <a href="https://wa.me/919427664076?text=Hello%20H%26B%20Education%2C%20I%20want%20to%20know%20more%20about%20your%20courses" 
       class="floating-btn btn-whatsapp" id="whatsappBtn" target="_blank">
        <i class="fab fa-whatsapp fa-lg"></i>
        <span class="btn-text">WhatsApp Us</span>
    </a>
    
    <!-- Inquire Button -->
    <a href="contact.php" class="floating-btn btn-inquire" id="inquireBtn">
        <i class="fas fa-envelope fa-lg"></i>
        <span class="btn-text">Inquire Now</span>
    </a>
    
    <!-- Review Button -->
    <a href="#" class="floating-btn btn-review" id="reviewBtn" data-bs-toggle="modal" data-bs-target="#reviewModal">
        <i class="fas fa-star fa-lg"></i>
        <span class="btn-text">Write a Review</span>
    </a>
</div>

<!-- Review Modal -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header" style="background: linear-gradient(135deg, #1B4F72, #2E7D32); color: white; border: none;">
                <h5 class="modal-title"><i class="fas fa-star me-2"></i> Share Your Experience</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="reviewForm" method="POST" action="submit_review.php">
                <div class="modal-body" style="padding: 25px;">
                    <div class="text-center mb-3">
                        <p class="text-muted">We value your feedback! Please rate your experience.</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Your Name *</label>
                        <input type="text" name="student_name" class="form-control" placeholder="Enter your full name" required style="border-radius: 10px; padding: 12px;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Rating *</label>
                        <div class="rating-input">
                            <div class="stars" id="starRating">
                                <i class="far fa-star" data-value="1"></i>
                                <i class="far fa-star" data-value="2"></i>
                                <i class="far fa-star" data-value="3"></i>
                                <i class="far fa-star" data-value="4"></i>
                                <i class="far fa-star" data-value="5"></i>
                            </div>
                            <input type="hidden" name="rating" id="ratingValue" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Your Review *</label>
                        <textarea name="review_text" class="form-control" rows="4" placeholder="Tell us about your experience..." required style="border-radius: 10px; padding: 12px;"></textarea>
                    </div>
                    <div class="text-muted small mt-2">
                        <i class="fas fa-lock me-1"></i> Your review will be published after admin approval.
                    </div>
                </div>
                <div class="modal-footer" style="border-top: 1px solid #eee; padding: 20px;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 10px;">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #1B4F72, #2E7D32); border: none; border-radius: 10px; padding: 10px 25px;">
                        <i class="fas fa-paper-plane me-2"></i> Submit Review
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Back to Top Button -->
<a href="#" class="back-to-top" id="backToTop">
    <i class="fas fa-arrow-up"></i>
</a>

<script>
    // Set active link based on current page
    const currentPage = window.location.pathname.split("/").pop();
    document.querySelectorAll('.nav-link').forEach(link => {
        const href = link.getAttribute('href');
        if(href === currentPage || (currentPage === '' && href === 'index.php')) {
            link.classList.add('active');
        }
    });
    
    // Back to Top button
    const backToTop = document.getElementById('backToTop');
    window.addEventListener('scroll', () => {
        if(window.scrollY > 300) {
            backToTop.classList.add('show');
        } else {
            backToTop.classList.remove('show');
        }
    });
    
    backToTop.addEventListener('click', (e) => {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    
    // Star Rating System
    document.addEventListener('DOMContentLoaded', function() {
        const stars = document.querySelectorAll('#starRating i');
        const ratingInput = document.getElementById('ratingValue');
        
        if(stars.length > 0) {
            stars.forEach(star => {
                star.addEventListener('click', function() {
                    const value = parseInt(this.getAttribute('data-value'));
                    ratingInput.value = value;
                    
                    stars.forEach(s => {
                        const starValue = parseInt(s.getAttribute('data-value'));
                        if (starValue <= value) {
                            s.classList.remove('far');
                            s.classList.add('fas', 'active');
                        } else {
                            s.classList.remove('fas', 'active');
                            s.classList.add('far');
                        }
                    });
                });
            });
        }
        
        // Handle logo loading error
        const logoImg = document.querySelector('.navbar-brand img');
        if(logoImg && logoImg.complete && logoImg.naturalWidth === 0) {
            logoImg.onerror();
        }
    });
    
    // Call Button Tracking
    document.getElementById('callBtn')?.addEventListener('click', function() {
        console.log('Call button clicked');
    });
    
    // WhatsApp Button Tracking
    document.getElementById('whatsappBtn')?.addEventListener('click', function() {
        console.log('WhatsApp button clicked');
    });
    
    // Inquire Button Tracking
    document.getElementById('inquireBtn')?.addEventListener('click', function() {
        console.log('Inquire button clicked');
    });
    
    // Optional: Show floating buttons after page load with animation
    document.addEventListener('DOMContentLoaded', function() {
        const floatingBtns = document.querySelectorAll('.floating-btn');
        floatingBtns.forEach((btn, index) => {
            setTimeout(() => {
                btn.style.animation = 'none';
                setTimeout(() => {
                    btn.style.animation = '';
                }, 10);
            }, index * 200);
        });
    });
</script>