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
    
    body {
        background: var(--light-bg);
    }
    
    /* Hero Banner Slider */
    .hero-banner-slider {
        margin-top: 76px;
        position: relative;
        overflow: hidden;
    }
    
    .hero-slide {
        position: relative;
        min-height: 85vh;
        background-size: 100% 85vh;
        background-position: center;
        background-repeat: no-repeat;
        display: flex;
        align-items: center;
    }
    
    .hero-slide::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0.4) 100%);
        z-index: 1;
    }
    
    .hero-slide-content {
        position: relative;
        z-index: 2;
        color: white;
        max-width: 700px;
        padding: 60px;
        animation: fadeInUp 0.8s ease;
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
    
    .hero-slide-content h1 {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 20px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }
    
    .hero-slide-content h1 span {
        color: var(--primary-orange);
    }
    
    .hero-slide-content p {
        font-size: 1.2rem;
        margin-bottom: 30px;
        line-height: 1.6;
    }
    
    .hero-buttons {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }
    
    .btn-banner-primary {
        background: var(--primary-green);
        color: white;
        padding: 12px 35px;
        border-radius: 50px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
        border: 2px solid var(--primary-green);
    }
    
    .btn-banner-primary:hover {
        background: transparent;
        color: var(--primary-green);
        transform: translateY(-3px);
    }
    
    .btn-banner-outline {
        background: transparent;
        border: 2px solid white;
        color: white;
        padding: 12px 35px;
        border-radius: 50px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
    }
    
    .btn-banner-outline:hover {
        background: white;
        color: var(--primary-blue);
        transform: translateY(-3px);
    }
    
    /* Slider Navigation */
    .swiper-button-next, .swiper-button-prev {
        color: white;
        background: rgba(0,0,0,0.5);
        width: 50px;
        height: 50px;
        border-radius: 50%;
        transition: all 0.3s ease;
    }
    
    .swiper-button-next:hover, .swiper-button-prev:hover {
        background: var(--primary-green);
    }
    
    .swiper-button-next:after, .swiper-button-prev:after {
        font-size: 20px;
    }
    
    .swiper-pagination-bullet {
        background: white;
        opacity: 0.7;
    }
    
    .swiper-pagination-bullet-active {
        background: var(--primary-green);
        opacity: 1;
    }
    
    /* Stats Section */
    .stats-section {
        background: var(--card-bg);
        padding: 60px 0;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    .stat-item {
        text-align: center;
        transition: all 0.3s ease;
    }
    
    .stat-item:hover {
        transform: translateY(-10px);
    }
    
    .stat-number {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 10px;
        color: var(--primary-blue);
    }
    .stat-number::after{
        content: "+";
    }
    
    .stat-item p {
        color: var(--text-gray);
        font-weight: 500;
    }
    
    /* About Section */
    .about-section {
        padding: 80px 0;
        background: var(--light-bg);
    }
    
    .about-section h2 {
        color: var(--primary-blue);
        font-weight: 800;
    }
    
    .about-section h3 {
        color: var(--primary-green);
        margin-bottom: 20px;
    }
    
    .about-section p {
        color: var(--text-dark);
        line-height: 1.6;
    }
    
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
    
    /* Courses Section */
    .courses-section {
        padding: 80px 0;
        background: var(--light-bg);
    }
    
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
    
    .course-card {
        background: var(--card-bg);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: all 0.4s ease;
        height: 100%;
        cursor: pointer;
        border: 1px solid var(--border-light);
    }
    
    .course-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        border-color: var(--primary-green);
    }
    
    .course-image {
        position: relative;
        height: 220px;
        overflow: hidden;
    }
    
    .course-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    .course-card:hover .course-image img {
        transform: scale(1.1);
    }
    
    .course-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(46,125,50,0.9), rgba(27,79,114,0.9));
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: all 0.3s ease;
    }
    
    .course-card:hover .course-overlay {
        opacity: 1;
    }
    
    .course-overlay i {
        font-size: 3rem;
        color: white;
    }
    
    .course-content {
        padding: 20px;
    }
    
    .course-content h4 {
        color: var(--primary-blue);
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .course-content p {
        color: var(--text-gray);
    }
    
    .course-btn {
        background: var(--primary-green);
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 50px;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .course-btn:hover {
        background: var(--primary-blue);
        transform: translateX(5px);
    }
    
    /* Testimonial Section */
    .testimonial-section {
        padding: 80px 0;
        background: var(--card-bg);
    }
    
    .testimonial-section .section-title h2 {
        color: var(--primary-blue);
    }
    
    .testimonial-card {
        background: var(--light-bg);
        border-radius: 20px;
        padding: 30px;
        margin: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border: 1px solid var(--border-light);
    }
    
    .testimonial-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.12);
        border-color: var(--primary-green);
    }
    
    .testimonial-card .quote-icon {
        color: var(--primary-green);
        font-size: 2rem;
        margin-bottom: 15px;
    }
    
    .testimonial-card .rating {
        color: #FFB300;
        margin-bottom: 15px;
    }
    
    .testimonial-card p {
        color: var(--text-dark);
        line-height: 1.6;
    }
    
    .testimonial-card h5 {
        color: var(--primary-blue);
        font-weight: 700;
        margin-top: 15px;
    }
    
    /* Recruiters Section */
    .recruiters-section {
        padding: 80px 0;
        background: var(--light-bg);
    }
    
    .recruiters-section .section-title h2 {
        color: var(--primary-blue);
    }
    
    .recruiters-slider {
        overflow: hidden;
        padding: 30px 0;
    }
    
    .recruiter-item {
        text-align: center;
        padding: 20px;
        transition: all 0.3s ease;
        background: var(--card-bg);
        border-radius: 15px;
        margin: 10px;
        border: 1px solid var(--border-light);
    }
    
    .recruiter-item:hover {
        transform: scale(1.05);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        border-color: var(--primary-green);
    }
    
    .recruiter-item img {
        max-width: 100px;
        height: auto;
        filter: grayscale(100%);
        transition: all 0.3s ease;
    }
    
    .recruiter-item:hover img {
        filter: grayscale(0);
    }
    
    .recruiter-item i {
        font-size: 3rem;
        color: var(--primary-blue);
    }
    
    .recruiter-item p {
        color: var(--primary-blue);
        font-weight: 600;
        margin-top: 10px;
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
    
    .cta-section p i {
        margin-right: 8px;
    }
    
    @media (max-width: 768px) {
        .hero-slide-content h1 {
            font-size: 2rem;
        }
        .hero-slide-content {
            padding: 30px;
        }
        .section-title h2 {
            font-size: 1.8rem;
        }
        .stat-number {
            font-size: 2rem;
        }
        .hero-buttons {
            flex-direction: column;
            align-items: center;
        }
        .btn-banner-primary, .btn-banner-outline {
            text-align: center;
        }
    }
</style>

<!-- Hero Banner Slider -->
<div class="hero-banner-slider">
    <div class="swiper heroSwiper">
        <div class="swiper-wrapper">
            <?php
            // Get sliders from database
            $stmt = $pdo->query("SELECT * FROM sliders WHERE active = 1 ORDER BY id ASC");
            if($stmt->rowCount() > 0):
                while($slide = $stmt->fetch()):
                    $slideImage = str_replace('../', '', $slide['image']);
            ?>
            <div class="swiper-slide">
                <div class="hero-slide" style="background-image: url('<?php echo $slideImage; ?>');">
                    <div class="container">
                        <div class="hero-slide-content">
                            <h1><?php echo htmlspecialchars($slide['title']); ?></h1>
                            <p><?php echo htmlspecialchars($slide['subtitle']); ?></p>
                            <div class="hero-buttons">
                                <a href="courses.php" class="btn-banner-primary">Explore Courses <i class="fas fa-arrow-right ms-2"></i></a>
                                <a href="contact.php" class="btn-banner-outline">Enroll Now <i class="fas fa-graduation-cap ms-2"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php 
                endwhile;
            else:
                // Default slide if no sliders exist
            ?>
            <div class="swiper-slide">
                <div class="hero-slide" style="background: linear-gradient(135deg, #1B4F72, #2E7D32);">
                    <div class="container">
                        <div class="hero-slide-content">
                            <h1>H&B <span>COMPUTER EDUCATION</span></h1>
                            <p>Securing Your Dream With Complete Development. Join us for a successful career in IT.</p>
                            <div class="hero-buttons">
                                <a href="courses.php" class="btn-banner-primary">Explore Courses <i class="fas fa-arrow-right ms-2"></i></a>
                                <a href="contact.php" class="btn-banner-outline">Enroll Now <i class="fas fa-graduation-cap ms-2"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-pagination"></div>
    </div>
</div>

<!-- Stats Section -->
<section class="stats-section">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="stat-item">
                    <div class="stat-number" data-count="18">0</div>
                    <p><i class="fas fa-book me-2"></i> Popular Courses</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="stat-item">
                    <div class="stat-number" data-count="20000">0</div>
                    <p><i class="fas fa-users me-2"></i> Placed Students</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="stat-item">
                    <div class="stat-number" data-count="5000">0</div>
                    <p><i class="fas fa-building me-2"></i> Job Placement</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="stat-item">
                    <div class="stat-number" data-count="13">0</div>
                    <p><i class="fas fa-trophy me-2"></i> Years Experience</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="about-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4">
                <h2>Why Choose Us</h2>
                <h3>About H&B Group Of Company</h3>
                <p>At H&B Computer Education, We have a strong faculty with experienced and Qualified Faculty. The Atmosphere at our facility is great for learning and students are trained, not only technically but also in practical use.</p>
                <p>If you are looking for the best institute in GANDHINAGAR, AHMEDABAD, try us and you won't be disappointed.</p>
                <div class="row mt-4">
                    <div class="col-6">
                        <div class="about-card">
                            <div class="about-icon"><i class="fas fa-building"></i></div>
                            <h4>OWN IT COMPANYS</h4>
                            <p>H&B Infotech, Cybernet IT Solution</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="about-card">
                            <div class="about-icon"><i class="fas fa-chalkboard-user"></i></div>
                            <h4>IT TRAINING</h4>
                            <p>Company Based IT Training</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="about-card">
                            <div class="about-icon"><i class="fas fa-briefcase"></i></div>
                            <h4>100% PLACEMENT</h4>
                            <p>Get placed in your dream company</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="about-card">
                            <div class="about-icon"><i class="fas fa-handshake"></i></div>
                            <h4>ASSISTANCE</h4>
                            <p>Company base live setup</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div style="background: linear-gradient(135deg, var(--primary-blue), var(--primary-green)); border-radius: 20px; padding: 40px; text-align: center; color: white; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <i class="fas fa-graduation-cap fa-5x mb-3"></i>
                    <h3 class="text-white">H&B COMPUTER EDUCATION</h3>
                    <p class="text-white">Company Based IT Training</p>
                    <hr style="background: rgba(255,255,255,0.3);">
                    <p><strong class="text-white">H&B INFOTECH</strong> | <strong class="text-white">CYBERNET IT SOLUTION</strong></p>
                    <p><strong class="text-white">GANDHINAGAR SOLUTION</strong></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Grid -->
<section class="features-grid">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-laptop-code"></i></div>
                    <h4>COMPANY BASED IT TRAINING</h4>
                    <p>Industry-aligned curriculum with real-world projects from our own IT company</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-microchip"></i></div>
                    <h4>CYBERNET IT SOLUTION PVT. LTD.</h4>
                    <p>Live projects and practical exposure from our sister concern</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                    <h4>GANDHINAGAR SOLUTION</h4>
                    <p>Strategic location with direct industry connections</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Courses Section -->
<section class="courses-section">
    <div class="container">
        <div class="section-title">
            <span class="badge">Top Skill Courses</span>
            <h2>Modern Web Technologies</h2>
            <p>Get Access To Most In-Demand Courses</p>
        </div>
        <div class="row">
            <?php
            $stmt = $pdo->query("SELECT * FROM courses ORDER BY id ASC LIMIT 6");
            if($stmt->rowCount() > 0):
                while($course = $stmt->fetch()):
                    $courseImage = str_replace('../', '', $course['image']);
            ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="course-card" onclick="location.href='course_details.php?id=<?php echo $course['id']; ?>'">
                    <div class="course-image">
                        <img src="<?php echo $courseImage; ?>" alt="<?php echo htmlspecialchars($course['title']); ?>" onerror="this.src='https://via.placeholder.com/400x250?text=Course'">
                        <div class="course-overlay"><i class="fas fa-eye"></i></div>
                    </div>
                    <div class="course-content">
                        <h4><?php echo htmlspecialchars($course['title']); ?></h4>
                        <p><?php echo htmlspecialchars(substr($course['description'], 0, 80)); ?>...</p>
                        <button class="course-btn btn-sm">Know More <i class="fas fa-arrow-right ms-2"></i></button>
                    </div>
                </div>
            </div>
            <?php 
                endwhile;
            else:
            ?>
            <div class="col-12 text-center">
                <p class="text-muted">No courses available yet. Please add courses from admin panel.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Testimonial Section -->
<section class="testimonial-section">
    <div class="container">
        <div class="section-title">
            <h2>What Our Students Say</h2>
            <p>Success stories from our graduates</p>
        </div>
        <div class="swiper testimonialSwiper">
            <div class="swiper-wrapper">
                <?php
                $stmt = $pdo->query("SELECT * FROM reviews ORDER BY id DESC LIMIT 10");
                if($stmt->rowCount() > 0):
                    while($review = $stmt->fetch()):
                ?>
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                        <div class="rating">
                            <?php for($i=1; $i<=5; $i++): ?>
                                <i class="fas fa-star<?php echo $i <= $review['rating'] ? '' : '-o'; ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <p>"<?php echo htmlspecialchars(substr($review['review_text'], 0, 200)); ?>..."</p>
                        <h5><?php echo htmlspecialchars($review['student_name']); ?></h5>
                        <small class="text-muted"><?php echo date('F d, Y', strtotime($review['date_posted'])); ?></small>
                    </div>
                </div>
                <?php 
                    endwhile;
                else:
                ?>
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                        <div class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p>"Excellent training with great placement support! The faculty is very knowledgeable and helpful."</p>
                        <h5>Happy Student</h5>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>
</section>

<!-- Recruiters Section -->
<section class="recruiters-section">
    <div class="container">
        <div class="section-title">
            <h2>OUR ALLIANCE PARTNERS</h2>
            <p>Our students are placed at top companies</p>
        </div>
        <div class="swiper recruitersSwiper">
            <div class="swiper-wrapper">
                <?php
                $stmt = $pdo->query("SELECT * FROM recruiter_images ORDER BY id ASC");
                if($stmt->rowCount() > 0):
                    while($recruiter = $stmt->fetch()):
                        $recruiterImage = str_replace('../', '', $recruiter['image']);
                ?>
                <div class="swiper-slide">
                    <div class="recruiter-item">
                        <img src="<?php echo $recruiterImage; ?>" alt="<?php echo htmlspecialchars($recruiter['company_name']); ?>">
                        <!-- <p><?php echo htmlspecialchars($recruiter['company_name']); ?></p> -->
                    </div>
                </div>
                <?php 
                    endwhile;
                else:
                ?>
                <div class="swiper-slide"><div class="recruiter-item"><i class="fas fa-building"></i><p>NIELIT</p></div></div>
                <div class="swiper-slide"><div class="recruiter-item"><i class="fab fa-google"></i><p>Google</p></div></div>
                <div class="swiper-slide"><div class="recruiter-item"><i class="fab fa-microsoft"></i><p>Microsoft</p></div></div>
                <div class="swiper-slide"><div class="recruiter-item"><i class="fab fa-amazon"></i><p>Amazon</p></div></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <?php
                // Dynamic Admission Year
                $currentYear = date('Y');
                $nextYear = $currentYear + 1;
                
                // Check if current month is after June (mid-year), then show next year as academic year
                $currentMonth = date('n');
                if($currentMonth >= 1) {
                    $academicYear = $currentYear . ' - ' . ($currentYear + 1);
                } else {
                    $academicYear = ($currentYear - 1) . ' - ' . $currentYear;
                }
                ?>
                <h2>Admission Open <?php echo $academicYear; ?></h2>
                <p>Get 100% Job Placement support & get placed in your dream company</p>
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
// Initialize Swipers
document.addEventListener('DOMContentLoaded', function() {
    // Hero Banner Swiper
    const heroSwiper = new Swiper('.heroSwiper', {
        loop: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        effect: 'fade',
        fadeEffect: {
            crossFade: true
        }
    });
    
    // Testimonial Swiper
    const testimonialSwiper = new Swiper('.testimonialSwiper', {
        loop: true,
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
        },
        slidesPerView: 1,
        spaceBetween: 30,
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        breakpoints: {
            768: {
                slidesPerView: 2,
            },
            1024: {
                slidesPerView: 3,
            }
        }
    });
    
    // Recruiters Swiper
    const recruitersSwiper = new Swiper('.recruitersSwiper', {
        slidesPerView: 2,
        spaceBetween: 30,
        loop: true,
        autoplay: {
            delay: 2000,
            disableOnInteraction: false,
        },
        breakpoints: {
            640: {
                slidesPerView: 3,
            },
            768: {
                slidesPerView: 4,
            },
            1024: {
                slidesPerView: 6,
            }
        }
    });
    
    // Counter Animation
    const counters = document.querySelectorAll('.stat-number');
    counters.forEach(counter => {
        const target = parseInt(counter.getAttribute('data-count'));
        let count = 0;
        const increment = target / 100;
        const updateCount = () => {
            if(count < target) {
                count += increment;
                counter.innerText = Math.ceil(count);
                setTimeout(updateCount, 30);
            } else {
                counter.innerText = target;
            }
        };
        updateCount();
    });
});
</script>

<?php include 'includes/footer.php'; ?>