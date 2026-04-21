<?php 
include 'includes/header.php';
?>

<style>
    :root {
        --primary-blue: #1B4F72;
        --primary-green: #2E7D32;
        --primary-orange: #E65100;
        --dark-blue: #0D3B66;
        --light-bg: #F5F5F5;
        --card-bg: #FFFFFF;
        --text-dark: #1B3A4B;
        --text-gray: #5D6D7E;
        --border-light: #E0E0E0;
        --accent-green: #4CAF50;
        --accent-blue: #2196F3;
    }
    
    /* Page Header */
    .page-header {
        /* background: linear-gradient(135deg, var(--primary-blue), var(--primary-green)); */
        background-image: url("./assets/images/same.jpeg");
        background-size: 100% 40vh;
        background-repeat: no-repeat;
        padding: 80px 0;
        margin-top: 76px;
        position: relative;
        overflow: hidden;
    }
    
    .page-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.1)" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
        background-size: cover;
        opacity: 0.15;
    }
    
    .page-header h1 {
        font-size: 3rem;
        font-weight: 800;
        color: white;
        position: relative;
        z-index: 2;
        animation: fadeInDown 0.8s ease;
    }
    
    .page-header p {
        color: rgba(255,255,255,0.9);
        font-size: 1.2rem;
        position: relative;
        z-index: 2;
        animation: fadeInUp 0.8s ease;
    }
    
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* About Content Section */
    .about-content {
        padding: 80px 0;
        background: var(--light-bg);
    }
    
    .about-image {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        transition: all 0.4s ease;
    }
    
    .about-image:hover {
        transform: scale(1.02);
        box-shadow: 0 25px 50px rgba(0,0,0,0.15);
    }
    
    .about-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    .about-image:hover img {
        transform: scale(1.05);
    }
    
    .about-image .image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(27,79,114,0.3), rgba(46,125,50,0.3));
        border-radius: 20px;
    }
    
    .about-text h1 {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--primary-blue);
        margin-bottom: 20px;
        position: relative;
        display: inline-block;
    }
    
    .about-text h1::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 0;
        width: 60px;
        height: 4px;
        background: linear-gradient(135deg, var(--primary-green), var(--primary-blue));
        border-radius: 2px;
    }
    
    .about-text .lead {
        color: var(--primary-green);
        font-weight: 600;
        margin-bottom: 20px;
    }
    
    .about-text p {
        color: var(--text-dark);
        line-height: 1.8;
        margin-bottom: 20px;
    }
    
    .about-features-list {
        list-style: none;
        padding: 0;
        margin-top: 20px;
    }
    
    .about-features-list li {
        padding: 12px 0;
        border-bottom: 1px solid var(--border-light);
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s ease;
    }
    
    .about-features-list li:hover {
        transform: translateX(8px);
        color: var(--primary-green);
    }
    
    .about-features-list li i {
        width: 30px;
        height: 30px;
        background: linear-gradient(135deg, var(--primary-green), var(--primary-blue));
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 0.8rem;
    }
    
    /* Stats Cards */
    .stats-cards {
        padding: 60px 0;
        background: var(--card-bg);
    }
    
    .stat-card {
        background: var(--light-bg);
        border-radius: 20px;
        padding: 30px;
        text-align: center;
        transition: all 0.4s ease;
        border: 1px solid var(--border-light);
        cursor: pointer;
    }
    
    .stat-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        border-color: var(--primary-green);
    }
    
    .stat-card .stat-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, var(--primary-green), var(--primary-blue));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        transition: all 0.3s ease;
    }
    
    .stat-card:hover .stat-icon {
        transform: scale(1.1) rotate(360deg);
    }
    
    .stat-card .stat-icon i {
        font-size: 2rem;
        color: white;
    }
    
    .stat-card h3 {
        font-size: 2rem;
        font-weight: 800;
        color: var(--primary-blue);
        margin-bottom: 10px;
    }
    
    .stat-card p {
        color: var(--text-gray);
        font-weight: 500;
        margin: 0;
    }
    
    /* Mission Vision Section */
    .mission-vision {
        padding: 80px 0;
        background: linear-gradient(135deg, var(--primary-blue), var(--primary-green));
        position: relative;
        overflow: hidden;
    }
    
    .mission-vision::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.05)" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
        background-size: cover;
    }
    
    .mv-card {
        background: rgba(255,255,255,0.95);
        border-radius: 20px;
        padding: 40px;
        text-align: center;
        transition: all 0.4s ease;
        height: 100%;
        position: relative;
        z-index: 2;
    }
    
    .mv-card:hover {
        transform: translateY(-10px);
        background: white;
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    }
    
    .mv-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--primary-green), var(--primary-blue));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }
    
    .mv-icon i {
        font-size: 2.5rem;
        color: white;
    }
    
    .mv-card h3 {
        color: var(--primary-blue);
        font-weight: 800;
        margin-bottom: 15px;
    }
    
    .mv-card p {
        color: var(--text-dark);
        line-height: 1.6;
    }
    
    /* About Cards */
    .about-card {
        background: var(--card-bg);
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 20px;
        text-align: center;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        border: 1px solid var(--border-light);
    }
    
    .about-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.12);
        border-color: var(--primary-green);
    }
    
    .about-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--primary-green), var(--primary-blue));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
    }
    
    .about-icon i {
        font-size: 1.8rem;
        color: white;
    }
    
    .about-card h4 {
        color: var(--primary-blue);
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 10px;
    }
    
    .about-card p {
        color: var(--text-gray);
        font-size: 0.9rem;
    }
    
    /* Features Grid */
    .features-grid {
        background: var(--card-bg);
        padding: 60px 0;
    }
    
    .feature-item {
        text-align: center;
        padding: 30px;
        border-radius: 20px;
        transition: all 0.3s ease;
        margin-bottom: 30px;
        background: var(--light-bg);
        border: 1px solid var(--border-light);
    }
    
    .feature-item:hover {
        transform: translateY(-5px);
        background: white;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        border-color: var(--primary-green);
    }
    
    .feature-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, var(--primary-green), var(--primary-blue));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }
    
    .feature-icon i {
        font-size: 2rem;
        color: white;
    }
    
    .feature-item h4 {
        color: var(--primary-blue);
        font-weight: 700;
        font-size: 1.2rem;
        margin-bottom: 10px;
    }
    
    .feature-item p {
        color: var(--text-gray);
    }
    
    /* Section Title */
    .section-title {
        text-align: center;
        margin-bottom: 50px;
    }
    
    .section-title h2 {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--primary-blue);
        margin-bottom: 15px;
    }
    
    .section-title .badge {
        background: var(--primary-green);
        color: white;
        padding: 8px 20px;
        border-radius: 50px;
        font-size: 1rem;
        display: inline-block;
        margin-bottom: 15px;
    }
    
    .section-title p {
        color: var(--text-gray);
    }
    
    /* CTA Section */
    .cta-section {
        background: linear-gradient(135deg, var(--primary-blue), var(--primary-green));
        padding: 60px 0;
        text-align: center;
        color: white;
    }
    
    .btn-cta {
        background: white;
        color: var(--primary-blue);
        padding: 15px 40px;
        border-radius: 50px;
        font-weight: 700;
        transition: all 0.3s ease;
        display: inline-block;
        margin-top: 20px;
        text-decoration: none;
    }
    
    .btn-cta:hover {
        background: var(--primary-orange);
        color: white;
        transform: translateY(-3px);
    }
    
    @media (max-width: 768px) {
        .page-header h1 {
            font-size: 2rem;
        }
        .about-text h1 {
            font-size: 1.8rem;
        }
        .section-title h2 {
            font-size: 1.8rem;
        }
        .stat-card h3 {
            font-size: 1.5rem;
        }
    }
</style>

<!-- Page Header -->
<section class="page-header">
    <div class="container text-center">
        <h1 data-aos="fade-down">About H&B Computer Education</h1>
        <p data-aos="fade-up" data-aos-delay="100">Empowering careers through quality IT education since 2013</p>
    </div>
</section>

<!-- About Content Section -->
<section class="about-content">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                <div class="about-image">
                      <img src="./assets/images/about2.jpeg" alt="">
                    <div class="image-overlay"></div>
                </div>
            </div>
            <div class="col-lg-6 about-text" data-aos="fade-left">
                <h1>About H&B Group Of Company</h1>
                <p class="lead">At H&B Computer Education, We have a strong faculty with experienced and Qualified Faculty.</p>
                <p>The Atmosphere at our facility is great for learning and students are trained, not only technically but also in practical use. If you are looking for the best institute in GANDHINAGAR, AHMEDABAD, try us and you won't be disappointed.</p>
                <h4 class="mt-4" style="color: var(--primary-green); font-weight: 700;">We Provide:</h4>
                <ul class="about-features-list">
                    <li><i class="fas fa-check"></i> Company Based Training</li>
                    <li><i class="fas fa-check"></i> Focus on practical base training</li>
                    <li><i class="fas fa-check"></i> Our own IT Company: H&B Infotech</li>
                    <li><i class="fas fa-check"></i> Cybernet IT Solution Pvt. Ltd.</li>
                    <li><i class="fas fa-check"></i> 100% Placement Assistance</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Stats Cards Section -->
<section class="stats-cards">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <h3>3</h3>
                    <p>Own IT Companies</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-chalkboard-user"></i>
                    </div>
                    <h3>50+</h3>
                    <p>Expert Trainers</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h3>100%</h3>
                    <p>Placement Record</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3>200+</h3>
                    <p>Corporate Partners</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision Section -->
<section class="mission-vision">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-4" data-aos="fade-right">
                <div class="mv-card">
                    <div class="mv-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3>Our Mission</h3>
                    <p>To provide industry-relevant IT education and training that empowers students with practical skills, ensuring they are job-ready and capable of excelling in their careers. We strive to bridge the gap between academic knowledge and industry requirements.</p>
                </div>
            </div>
            <div class="col-lg-6 mb-4" data-aos="fade-left">
                <div class="mv-card">
                    <div class="mv-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3>Our Vision</h3>
                    <p>To become a premier IT training institute recognized for excellence in education, innovation, and student success. We aim to create skilled professionals who drive technological advancement and contribute to the global IT industry.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Values Section -->
<section class="about-content" style="padding-top: 30px;">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <span class="badge">Core Values</span>
            <h2>What Makes Us Different</h2>
            <p>The principles that guide our education and training</p>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="about-card">
                    <div class="about-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>Excellence</h4>
                    <p>Striving for excellence in every aspect of education and training delivery</p>
                </div>
            </div>
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="about-card">
                    <div class="about-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h4>Innovation</h4>
                    <p>Embracing new technologies and teaching methodologies</p>
                </div>
            </div>
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="about-card">
                    <div class="about-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4>Student First</h4>
                    <p>Putting student success at the heart of everything we do</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Key Strengths -->
<section class="features-grid">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <span class="badge">Why Choose Us</span>
            <h2>Our Key Strengths</h2>
            <p>What makes H&B Education the preferred choice for IT training</p>
        </div>
        <div class="row">
            <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up">
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-laptop-code"></i></div>
                    <h4>COMPANY BASED IT TRAINING</h4>
                    <p>Industry-aligned curriculum with real-world projects from our own IT company</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-microchip"></i></div>
                    <h4>CYBERNET IT SOLUTION PVT. LTD.</h4>
                    <p>Live projects and practical exposure from our sister concern</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                    <h4>100% PLACEMENT ASSISTANCE</h4>
                    <p>Dedicated placement cell with 200+ corporate partners</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-certificate"></i></div>
                    <h4>INDUSTRY RECOGNIZED CERTIFICATION</h4>
                    <p>Certified courses recognized by leading IT companies</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Branches -->
<section class="stats-cards" style="background: var(--light-bg);">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <span class="badge">Our Presence</span>
            <h2>Our Branches</h2>
            <p>7 strategic locations across Gujarat</p>
        </div>
        <div class="row">
            <div class="col-md-3 col-sm-4 col-6 mb-4" data-aos="fade-up" data-aos-delay="0">
                <div class="stat-card" style="padding: 20px;">
                    <div class="stat-icon" style="width: 50px; height: 50px; margin-bottom: 15px;">
                        <i class="fas fa-city"></i>
                    </div>
                    <h3 style="font-size: 1rem;">Maninagar</h3>
                </div>
            </div>
            <div class="col-md-3 col-sm-4 col-6 mb-4" data-aos="fade-up" data-aos-delay="50">
                <div class="stat-card" style="padding: 20px;">
                    <div class="stat-icon" style="width: 50px; height: 50px; margin-bottom: 15px;">
                        <i class="fas fa-building"></i>
                    </div>
                    <h3 style="font-size: 1rem;">Gandhinagar</h3>
                </div>
            </div>
            <div class="col-md-3 col-sm-4 col-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-card" style="padding: 20px;">
                    <div class="stat-icon" style="width: 50px; height: 50px; margin-bottom: 15px;">
                        <i class="fas fa-laptop-house"></i>
                    </div>
                    <h3 style="font-size: 1rem;">Bopal</h3>
                </div>
            </div>
            <div class="col-md-3 col-sm-4 col-6 mb-4" data-aos="fade-up" data-aos-delay="150">
                <div class="stat-card" style="padding: 20px;">
                    <div class="stat-icon" style="width: 50px; height: 50px; margin-bottom: 15px;">
                        <i class="fas fa-church"></i>
                    </div>
                    <h3 style="font-size: 1rem;">Nikol</h3>
                </div>
            </div>
            <div class="col-md-3 col-sm-4 col-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-card" style="padding: 20px;">
                    <div class="stat-icon" style="width: 50px; height: 50px; margin-bottom: 15px;">
                        <i class="fas fa-school"></i>
                    </div>
                    <h3 style="font-size: 1rem;">Kudasan</h3>
                </div>
            </div>
            <div class="col-md-3 col-sm-4 col-6 mb-4" data-aos="fade-up" data-aos-delay="250">
                <div class="stat-card" style="padding: 20px;">
                    <div class="stat-icon" style="width: 50px; height: 50px; margin-bottom: 15px;">
                        <i class="fas fa-university"></i>
                    </div>
                    <h3 style="font-size: 1rem;">Mehsana</h3>
                </div>
            </div>
            <div class="col-md-3 col-sm-4 col-6 mb-4" data-aos="fade-up" data-aos-delay="0">
                <div class="stat-card" style="padding: 20px;">
                    <div class="stat-icon" style="width: 50px; height: 50px; margin-bottom: 15px;">
                        <i class="fas fa-city"></i>
                    </div>
                    <h3 style="font-size: 1rem;">Gurukul</h3>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our brand logo -->
<section class="stats-cards" style="background: var(--light-bg);">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <span class="badge">Why Choose Us</span>
        </div>
        <div class="row">
            <div class="col-md-3 col-sm-4 col-6 mb-4" data-aos="fade-up" data-aos-delay="0">
                <div class="stat-card" style="padding: 20px;">
                   <img src="./assets/images/brand/tally.png" alt="" class="img-fluid">  
                </div>
            </div>
            <div class="col-md-3 col-sm-4 col-6 mb-4" data-aos="fade-up" data-aos-delay="50">
                <div class="stat-card" style="padding: 20px;">
                   <img src="./assets/images/brand/nsvtlogo.png" alt="" class="img-fluid" style="height: 150px;">  
                </div>
            </div>
            <div class="col-md-3 col-sm-4 col-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-card" style="padding: 20px;">
                   <img src="./assets/images/brand/microsoft1.png" alt="" class="img-fluid">  
                </div>
            </div>
            <div class="col-md-3 col-sm-4 col-6 mb-4" data-aos="fade-up" data-aos-delay="150">
                <div class="stat-card" style="padding: 20px;">
                   <img src="./assets/images/brand/iso.png" alt="" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center" data-aos="zoom-in">
                <h2>Ready to Start Your Journey?</h2>
                <p>Join H&B Education and get 100% placement assistance. Your dream job awaits!</p>
                <div class="mt-3">
                    <p><i class="fas fa-phone-alt me-2"></i> <strong>9427664076 | 9737040893</strong></p>
                    <p><i class="fas fa-map-marker-alt me-2"></i> Maninagar, Gandhinagar, Bopal, Nikol, Kudasan, Mehsana, Gurukul</p>
                </div>
                <a href="contact.php" class="btn-cta">Enroll Now <i class="fas fa-arrow-right ms-2"></i></a>
            </div>
        </div>
    </div>
</section>

<script>
// Initialize AOS
AOS.init({
    duration: 800,
    once: true,
    offset: 100
});
</script>

<?php include 'includes/footer.php'; ?>