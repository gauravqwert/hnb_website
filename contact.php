<?php 
include 'includes/header.php';

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_contact'])) {
    $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$_POST['name'], $_POST['email'], $_POST['phone'], $_POST['subject'], $_POST['message']]);
    $success = "Message sent successfully! We'll get back to you soon.";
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
    
    /* Contact Info Cards */
    .contact-info-card {
        background: var(--card-bg);
        border-radius: 20px;
        padding: 25px;
        text-align: center;
        transition: all 0.4s ease;
        border: 1px solid var(--border-light);
        height: 100%;
    }
    
    .contact-info-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        border-color: var(--primary-green);
    }
    
    .contact-icon {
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
    
    .contact-info-card:hover .contact-icon {
        transform: scale(1.1) rotate(360deg);
    }
    
    .contact-icon i {
        font-size: 2rem;
        color: white;
    }
    
    .contact-info-card h4 {
        color: var(--primary-blue);
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .contact-info-card p {
        color: var(--text-gray);
        margin-bottom: 5px;
    }
    
    .contact-info-card a {
        color: var(--text-gray);
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .contact-info-card a:hover {
        color: var(--primary-green);
    }
    
    /* Branch Cards */
    .branch-card {
        background: var(--card-bg);
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.4s ease;
        border: 1px solid var(--border-light);
        margin-bottom: 25px;
        cursor: pointer;
    }
    
    .branch-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        border-color: var(--primary-green);
    }
    
    .branch-image {
        height: 180px;
        overflow: hidden;
    }
    
    .branch-image img {
        width: 100%;
        height: 100%;
        /* object-fit: cover; */
        transition: transform 0.5s ease;
    }
    
    .branch-card:hover .branch-image img {
        transform: scale(1.05);
    }
    
    .branch-content {
        padding: 20px;
    }
    
    .branch-content h5 {
        color: var(--primary-blue);
        font-weight: 700;
        margin-bottom: 15px;
        font-size: 1.2rem;
    }
    
    .branch-content p {
        margin-bottom: 10px;
        color: var(--text-gray);
        font-size: 0.9rem;
    }
    
    .branch-content i {
        width: 25px;
        color: var(--primary-green);
        margin-right: 10px;
    }
    
    /* Form Styles */
    .form-card {
        background: var(--card-bg);
        border-radius: 20px;
        padding: 30px;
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
    
    /* Map Section */
    .map-card {
        background: var(--card-bg);
        border-radius: 20px;
        overflow: hidden;
        margin-top: 30px;
        border: 1px solid var(--border-light);
    }
    
    .map-card iframe {
        width: 100%;
        height: 500px;
        border: none;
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
        .contact-info-card {
            margin-bottom: 20px;
        }
        .branch-image {
            height: 150px;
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
        <h1 data-aos="fade-down">Contact Us</h1>
        <p data-aos="fade-up" data-aos-delay="100">Get in touch with us for any queries or support</p>
    </div>
</section>

<!-- Contact Info Cards -->
<section class="py-5" style="background: var(--light-bg);">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4" data-aos="fade-up">
                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <h4>Call Us</h4>
                    <p><a href="tel:+919737040893">+91 97370 40893</a></p>
                    <p><a href="tel:+919427664076">+91 94276 64076</a></p>
                    <small class="text-muted">Mon-Sat: 9:00 AM - 7:00 PM</small>
                </div>
            </div>
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h4>Email Us</h4>
                    <p><a href="mailto:hr@hnbinfo.com">hr@hnbinfo.com</a></p>
                    <p><a href="mailto:info@handbcomputereducation.com">info@handbcomputereducation.com</a></p>
                    <small class="text-muted">We reply within 24 hours</small>
                </div>
            </div>
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h4>Working Hours</h4>
                    <p>Monday - Saturday: 9:00 AM - 7:00 PM</p>
                    <p>Sunday: 9:00 AM - 4:00 PM</p>
                    <small class="text-muted">Emergency support available</small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Main Contact Section -->
<section class="py-5" style="background: var(--card-bg);">
    <div class="container">
        <div class="row">
            <!-- Branches Section -->
            <div class="col-lg-6 mb-4" data-aos="fade-right">
                <h2 style="color: var(--primary-blue); font-weight: 700; margin-bottom: 25px;">
                    <i class="fas fa-store me-2" style="color: var(--primary-green);"></i> Our Branches
                </h2>
                <?php
                $stmt = $pdo->query("SELECT * FROM branches ORDER BY id ASC");
                if($stmt->rowCount() > 0):
                    while($branch = $stmt->fetch()):
                        $branchImage = str_replace('../', '', $branch['image']);
                        $imageExists = file_exists($branchImage) && !empty($branch['image']);
                ?>
                <div class="branch-card" onclick="window.open('https://maps.google.com/?q=<?php echo urlencode($branch['address']); ?>', '_blank')">
                    <div class="branch-image">
                        <?php if($imageExists): ?>
                            <img src="<?php echo $branchImage; ?>" alt="<?php echo htmlspecialchars($branch['branch_name']); ?>">
                        <?php else: ?>
                            <div style="background: linear-gradient(135deg, var(--primary-blue), var(--primary-green)); height: 100%; display: flex; align-items: center; justify-content: center; color: white;">
                                <i class="fas fa-store fa-3x"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="branch-content">
                        <h5><i class="fas fa-building"></i> <?php echo htmlspecialchars($branch['branch_name']); ?></h5>
                        <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($branch['address']); ?></p>
                        <?php if(!empty($branch['phone'])): ?>
                        <p><i class="fas fa-phone"></i> <?php echo htmlspecialchars($branch['phone']); ?></p>
                        <?php endif; ?>
                        <?php if(!empty($branch['email'])): ?>
                        <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($branch['email']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php 
                    endwhile;
                else:
                ?>
                <div class="branch-card">
                    <div class="branch-content text-center">
                        <i class="fas fa-store fa-3x" style="color: var(--primary-green); margin-bottom: 15px;"></i>
                        <h5>Coming Soon</h5>
                        <p>New branches opening in your area soon!</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Contact Form -->
            <div class="col-lg-6" data-aos="fade-left">
                <div class="form-card">
                    <h3><i class="fas fa-paper-plane me-2" style="color: var(--primary-green);"></i> Send us a Message</h3>
                    <p class="form-subtitle">Have questions? We'd love to hear from you. Send us a message and we'll respond promptly.</p>
                    
                    <?php if(isset($success)): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i> <?php echo $success; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" id="contactForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent border-end-0" style="border-radius: 12px 0 0 12px;">
                                        <i class="fas fa-user" style="color: var(--primary-green);"></i>
                                    </span>
                                    <input type="text" name="name" class="form-control border-start-0" placeholder="Your Name" required style="border-radius: 0 12px 12px 0;">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent border-end-0" style="border-radius: 12px 0 0 12px;">
                                        <i class="fas fa-envelope" style="color: var(--primary-green);"></i>
                                    </span>
                                    <input type="email" name="email" class="form-control border-start-0" placeholder="Your Email" required style="border-radius: 0 12px 12px 0;">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent border-end-0" style="border-radius: 12px 0 0 12px;">
                                        <i class="fas fa-phone" style="color: var(--primary-green);"></i>
                                    </span>
                                    <input type="tel" name="phone" class="form-control border-start-0" placeholder="Your Phone" style="border-radius: 0 12px 12px 0;">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent border-end-0" style="border-radius: 12px 0 0 12px;">
                                        <i class="fas fa-tag" style="color: var(--primary-green);"></i>
                                    </span>
                                    <input type="text" name="subject" class="form-control border-start-0" placeholder="Subject" style="border-radius: 0 12px 12px 0;">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-end-0" style="border-radius: 12px 0 0 12px;">
                                    <i class="fas fa-comment" style="color: var(--primary-green);"></i>
                                </span>
                                <textarea name="message" class="form-control border-start-0" rows="5" placeholder="Your Message" required style="border-radius: 0 12px 12px 0;"></textarea>
                            </div>
                        </div>
                        <button type="submit" name="submit_contact" class="btn-submit">
                            <i class="fas fa-paper-plane me-2"></i> Send Message
                        </button>
                    </form>
                </div>
                
                <!-- Google Map -->
                <div class="map-card" data-aos="fade-up" data-aos-delay="100">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d44538.09059780553!2d72.60021441147966!3d23.208711572429742!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395c2ba287d577c3%3A0x3e96716daf6d9d01!2sH%26B%20Computer%20Education%20gandhinagar%20python%20php%20html%20ccc%20tally!5e1!3m2!1sen!2sin!4v1776231446333!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-5" style="background: var(--light-bg);">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge" style="background: var(--primary-green); color: white; padding: 8px 20px; border-radius: 50px;">FAQs</span>
            <h2 class="mt-3" style="color: var(--primary-blue); font-weight: 800;">Frequently Asked Questions</h2>
            <p class="text-muted">Find quick answers to common questions</p>
        </div>
        <div class="row">
            <div class="col-md-6 mb-4" data-aos="fade-up">
                <div class="p-4" style="background: var(--card-bg); border-radius: 15px; border: 1px solid var(--border-light);">
                    <i class="fas fa-question-circle fa-2x mb-3" style="color: var(--primary-green);"></i>
                    <h5 style="color: var(--primary-blue);">What courses do you offer?</h5>
                    <p class="text-muted">We offer Web Development, Graphics Design, Cloud Computing, AI/ML, Digital Marketing, and many more IT courses.</p>
                </div>
            </div>
            <div class="col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="p-4" style="background: var(--card-bg); border-radius: 15px; border: 1px solid var(--border-light);">
                    <i class="fas fa-clock fa-2x mb-3" style="color: var(--primary-green);"></i>
                    <h5 style="color: var(--primary-blue);">What is the course duration?</h5>
                    <p class="text-muted">Course duration varies from 3 to 12 months depending on the program. Weekend batches are also available.</p>
                </div>
            </div>
            <div class="col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="p-4" style="background: var(--card-bg); border-radius: 15px; border: 1px solid var(--border-light);">
                    <i class="fas fa-briefcase fa-2x mb-3" style="color: var(--primary-green);"></i>
                    <h5 style="color: var(--primary-blue);">Do you provide placement assistance?</h5>
                    <p class="text-muted">Yes, we provide 100% placement assistance with resume building, mock interviews, and job referrals.</p>
                </div>
            </div>
            <div class="col-md-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="p-4" style="background: var(--card-bg); border-radius: 15px; border: 1px solid var(--border-light);">
                    <i class="fas fa-certificate fa-2x mb-3" style="color: var(--primary-green);"></i>
                    <h5 style="color: var(--primary-blue);">Will I get a certificate?</h5>
                    <p class="text-muted">Yes, you will receive an industry-recognized certificate upon successful completion of the course.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section" style="background: linear-gradient(135deg, var(--primary-blue), var(--primary-green)); padding: 60px 0; text-align: center; color: white;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center" data-aos="zoom-in">
                <h2 style="color: white; font-weight: 800;">Ready to Start Your Journey?</h2>
                <p style="color: rgba(255,255,255,0.9);">Visit our nearest branch or contact us to begin your learning journey</p>
                <div class="mt-4">
                    <a href="tel:+919427664076" class="btn" style="background: white; color: var(--primary-blue); padding: 12px 30px; border-radius: 50px; font-weight: 700; text-decoration: none; margin: 0 10px;">
                        <i class="fas fa-phone-alt me-2"></i> Call Now
                    </a>
                    <a href="https://wa.me/919427664076" class="btn" style="background: #25D366; color: white; padding: 12px 30px; border-radius: 50px; font-weight: 700; text-decoration: none; margin: 0 10px;">
                        <i class="fab fa-whatsapp me-2"></i> WhatsApp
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
document.getElementById('contactForm')?.addEventListener('submit', function(e) {
    const submitBtn = this.querySelector('.btn-submit');
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Sending...';
    submitBtn.disabled = true;
    // Form will submit normally, button will reset if there's an error
    setTimeout(() => {
        submitBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i> Send Message';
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