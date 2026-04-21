<?php 
include 'includes/header.php';

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_franchise'])) {
    $stmt = $pdo->prepare("INSERT INTO franchise_enquiries (name, email, phone, city, message) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$_POST['name'], $_POST['email'], $_POST['phone'], $_POST['city'], $_POST['message']]);
    $success = "Application submitted successfully! We'll contact you soon.";
}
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
        from { opacity: 0; transform: translateY(-30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    /* Stats Section */
    .stats-section {
        background: linear-gradient(135deg, var(--primary-blue), var(--primary-green));
        padding: 60px 0;
        color: white;
    }
    
    .stat-item {
        text-align: center;
        transition: all 0.3s ease;
    }
    
    .stat-item:hover {
        transform: translateY(-10px);
    }
    
    .stat-number {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 10px;
        color: #FFD700;
    }
    
    /* Info Cards */
    .info-card {
        background: var(--card-bg);
        border-radius: 20px;
        padding: 30px;
        text-align: center;
        transition: all 0.4s ease;
        border: 1px solid var(--border-light);
        height: 100%;
    }
    
    .info-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        border-color: var(--primary-green);
    }
    
    .info-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--primary-green), var(--primary-blue));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        transition: all 0.3s ease;
    }
    
    .info-card:hover .info-icon {
        transform: scale(1.1) rotate(360deg);
    }
    
    .info-icon i {
        font-size: 2.5rem;
        color: white;
    }
    
    .info-card h4 {
        color: var(--primary-blue);
        font-weight: 700;
        margin-bottom: 15px;
    }
    
    .info-card p {
        color: var(--text-gray);
        line-height: 1.6;
    }
    
    /* Benefits Section */
    .benefit-card {
        background: var(--light-bg);
        border-radius: 15px;
        padding: 25px;
        text-align: center;
        transition: all 0.3s ease;
        border: 1px solid var(--border-light);
        height: 100%;
    }
    
    .benefit-card:hover {
        transform: translateY(-5px);
        background: var(--card-bg);
        border-color: var(--primary-green);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    
    .benefit-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--primary-blue), var(--primary-green));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
    }
    
    .benefit-icon i {
        font-size: 1.8rem;
        color: white;
    }
    
    .benefit-card h5 {
        color: var(--primary-blue);
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .benefit-card p {
        color: var(--text-gray);
        font-size: 0.9rem;
    }
    
    /* Form Styles */
    .form-card {
        background: var(--card-bg);
        border-radius: 20px;
        padding: 35px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        border: 1px solid var(--border-light);
    }
    
    .form-card h3 {
        color: var(--primary-blue);
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .form-card .form-subtitle {
        color: var(--text-gray);
        margin-bottom: 25px;
        font-size: 0.9rem;
    }
    
    .form-control {
        border-radius: 12px;
        padding: 12px 18px;
        border: 2px solid var(--border-light);
        transition: all 0.3s ease;
    }
    
    .form-control:focus {
        outline: none;
        border-color: var(--primary-green);
        box-shadow: 0 0 0 3px rgba(46,125,50,0.1);
    }
    
    .form-label {
        font-weight: 600;
        color: var(--primary-blue);
        margin-bottom: 8px;
    }
    
    .btn-submit {
        background: linear-gradient(135deg, var(--primary-green), var(--primary-blue));
        color: white;
        border: none;
        padding: 14px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 1rem;
        transition: all 0.3s ease;
        width: 100%;
    }
    
    .btn-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(46,125,50,0.3);
    }
    
    /* Requirements Section */
    .requirement-list {
        list-style: none;
        padding: 0;
    }
    
    .requirement-list li {
        padding: 12px 0;
        border-bottom: 1px solid var(--border-light);
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s ease;
    }
    
    .requirement-list li:hover {
        transform: translateX(8px);
        color: var(--primary-green);
    }
    
    .requirement-list li i {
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
    
    /* Alert Styles */
    .alert-success {
        background: linear-gradient(135deg, #d4edda, #c3e6cb);
        border: none;
        border-radius: 12px;
        padding: 15px;
        color: #155724;
        animation: slideDown 0.5s ease;
    }
    
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @media (max-width: 768px) {
        .page-header h1 {
            font-size: 2rem;
        }
        .info-card {
            margin-bottom: 20px;
        }
        .form-card {
            padding: 20px;
            margin-top: 30px;
        }
    }
</style>

<!-- Page Header -->
<section class="page-header">
    <div class="container text-center">
        <h1 data-aos="fade-down">Become a Franchise Partner</h1>
        <p data-aos="fade-up" data-aos-delay="100">Join the H&B Education family and grow with us</p>
    </div>
</section>


<!-- Why Franchise Section -->
<section class="py-5" style="background: var(--light-bg);">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge" style="background: var(--primary-green); color: white; padding: 8px 20px; border-radius: 50px;">Why Choose Us</span>
            <h2 class="mt-3" style="color: var(--primary-blue); font-weight: 800;">Why Partner with H&B Education?</h2>
            <p class="text-muted">Join a trusted brand with proven success</p>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4" data-aos="fade-up">
                <div class="info-card">
                    <div class="info-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h4>Proven Business Model</h4>
                    <p>Benefit from our successful business model with 10+ years of experience in the education industry.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="info-card">
                    <div class="info-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h4>Comprehensive Curriculum</h4>
                    <p>Get access to our industry-aligned curriculum and course materials developed by experts.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="info-card">
                    <div class="info-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h4>Complete Support</h4>
                    <p>Receive marketing, operational, and technical support from our experienced team.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Franchise Benefits Section -->
<section class="py-5" style="background: var(--card-bg);">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge" style="background: var(--primary-green); color: white; padding: 8px 20px; border-radius: 50px;">Franchise Benefits</span>
            <h2 class="mt-3" style="color: var(--primary-blue); font-weight: 800;">What We Offer Our Partners</h2>
            <p class="text-muted">Comprehensive support to help you succeed</p>
        </div>
        <div class="row">
            <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h5>Course Materials</h5>
                    <p>Ready-to-use curriculum and study materials</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-chalkboard-user"></i>
                    </div>
                    <h5>Trainer Training</h5>
                    <p>Comprehensive trainer development programs</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-chart-simple"></i>
                    </div>
                    <h5>Marketing Support</h5>
                    <p>Digital marketing and promotional materials</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h5>Certification</h5>
                    <p>Industry-recognized certification for students</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Requirements Section -->
<section class="py-5" style="background: var(--light-bg);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4" data-aos="fade-right">
                <h2 style="color: var(--primary-blue); font-weight: 700; margin-bottom: 25px;">
                    <i class="fas fa-check-circle me-2" style="color: var(--primary-green);"></i> Franchise Requirements
                </h2>
                <ul class="requirement-list">
                    <li><i class="fas fa-check"></i> Minimum 500 sq. ft. space in prime location</li>
                    <li><i class="fas fa-check"></i> Passion for education and student development</li>
                    <li><i class="fas fa-check"></i> Basic computer infrastructure and internet connectivity</li>
                    <li><i class="fas fa-check"></i> Investment capacity for setup and operations</li>
                    <li><i class="fas fa-check"></i> Dedicated team for center management</li>
                    <li><i class="fas fa-check"></i> Commitment to quality education standards</li>
                </ul>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="form-card">
                    <h3><i class="fas fa-handshake me-2" style="color: var(--primary-green);"></i> Apply for Franchise</h3>
                    <p class="form-subtitle">Fill out the form below and our team will get in touch with you.</p>
                    
                    <?php if(isset($success)): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i> <?php echo $success; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" id="franchiseForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent border-end-0" style="border-radius: 12px 0 0 12px;">
                                        <i class="fas fa-user" style="color: var(--primary-green);"></i>
                                    </span>
                                    <input type="text" name="name" class="form-control border-start-0" placeholder="Enter your full name" required style="border-radius: 0 12px 12px 0;">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent border-end-0" style="border-radius: 12px 0 0 12px;">
                                        <i class="fas fa-envelope" style="color: var(--primary-green);"></i>
                                    </span>
                                    <input type="email" name="email" class="form-control border-start-0" placeholder="Enter your email" required style="border-radius: 0 12px 12px 0;">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent border-end-0" style="border-radius: 12px 0 0 12px;">
                                        <i class="fas fa-phone" style="color: var(--primary-green);"></i>
                                    </span>
                                    <input type="tel" name="phone" class="form-control border-start-0" placeholder="Enter your phone number" required style="border-radius: 0 12px 12px 0;">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">City *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent border-end-0" style="border-radius: 12px 0 0 12px;">
                                        <i class="fas fa-city" style="color: var(--primary-green);"></i>
                                    </span>
                                    <input type="text" name="city" class="form-control border-start-0" placeholder="Your city" required style="border-radius: 0 12px 12px 0;">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Your Message</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-end-0" style="border-radius: 12px 0 0 12px;">
                                    <i class="fas fa-comment" style="color: var(--primary-green);"></i>
                                </span>
                                <textarea name="message" class="form-control border-start-0" rows="4" placeholder="Tell us about your interest and experience..." style="border-radius: 0 12px 12px 0;"></textarea>
                            </div>
                        </div>
                        <button type="submit" name="submit_franchise" class="btn-submit">
                            <i class="fas fa-paper-plane me-2"></i> Submit Application
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-5" style="background: var(--card-bg);">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge" style="background: var(--primary-green); color: white; padding: 8px 20px; border-radius: 50px;">FAQs</span>
            <h2 class="mt-3" style="color: var(--primary-blue); font-weight: 800;">Frequently Asked Questions</h2>
            <p class="text-muted">Everything you need to know about franchise opportunities</p>
        </div>
        <div class="row">
            <div class="col-md-6 mb-4" data-aos="fade-up">
                <div class="p-4" style="background: var(--light-bg); border-radius: 15px; border: 1px solid var(--border-light);">
                    <i class="fas fa-question-circle fa-2x mb-3" style="color: var(--primary-green);"></i>
                    <h5 style="color: var(--primary-blue);">What is the initial investment required?</h5>
                    <p class="text-muted">The initial investment varies based on location and size. Contact us for a detailed breakdown based on your requirements.</p>
                </div>
            </div>
            <div class="col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="p-4" style="background: var(--light-bg); border-radius: 15px; border: 1px solid var(--border-light);">
                    <i class="fas fa-clock fa-2x mb-3" style="color: var(--primary-green);"></i>
                    <h5 style="color: var(--primary-blue);">How long does it take to set up?</h5>
                    <p class="text-muted">Typically, a franchise can be operational within 2-3 months after signing the agreement and securing the location.</p>
                </div>
            </div>
            <div class="col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="p-4" style="background: var(--light-bg); border-radius: 15px; border: 1px solid var(--border-light);">
                    <i class="fas fa-chart-line fa-2x mb-3" style="color: var(--primary-green);"></i>
                    <h5 style="color: var(--primary-blue);">What kind of returns can I expect?</h5>
                    <p class="text-muted">ROI varies based on location, marketing efforts, and operational efficiency. We provide detailed projections during discussions.</p>
                </div>
            </div>
            <div class="col-md-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="p-4" style="background: var(--light-bg); border-radius: 15px; border: 1px solid var(--border-light);">
                    <i class="fas fa-headset fa-2x mb-3" style="color: var(--primary-green);"></i>
                    <h5 style="color: var(--primary-blue);">What training and support is provided?</h5>
                    <p class="text-muted">We provide comprehensive training for center heads and trainers, along with ongoing operational and marketing support.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Info Section -->
<section class="py-5" style="background: linear-gradient(135deg, var(--primary-blue), var(--primary-green));">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center" data-aos="zoom-in">
                <h2 style="color: white; font-weight: 800;">Have Questions?</h2>
                <p style="color: rgba(255,255,255,0.9);">Our franchise team is here to help you</p>
                <div class="mt-4">
                    <a href="tel:+919427664076" class="btn" style="background: white; color: var(--primary-blue); padding: 12px 30px; border-radius: 50px; font-weight: 700; text-decoration: none; margin: 0 10px;">
                        <i class="fas fa-phone-alt me-2"></i> Call Us
                    </a>
                    <a href="mailto:info@hnbinfo.com" class="btn" style="background: var(--primary-orange); color: white; padding: 12px 30px; border-radius: 50px; font-weight: 700; text-decoration: none; margin: 0 10px;">
                        <i class="fas fa-envelope me-2"></i> Email Us
                    </a>
                </div>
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

// Form validation and submission animation
document.getElementById('franchiseForm')?.addEventListener('submit', function(e) {
    const submitBtn = this.querySelector('.btn-submit');
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Submitting...';
    submitBtn.disabled = true;
    // Form will submit normally, button will reset if there's an error
    setTimeout(() => {
        submitBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i> Submit Application';
        submitBtn.disabled = false;
    }, 3000);
});

// Auto-dismiss alert after 5 seconds
setTimeout(function() {
    const alert = document.querySelector('.alert');
    if (alert) {
        const bsAlert = new bootstrap.Alert(alert);
        setTimeout(() => bsAlert.close(), 5000);
    }
}, 1000);
</script>

<?php include 'includes/footer.php'; ?>