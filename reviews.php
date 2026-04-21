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
    
    /* Review Card Styles */
    .review-card {
        background: var(--card-bg);
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        height: 100%;
        border: 1px solid var(--border-light);
        position: relative;
        overflow: hidden;
    }
    
    .review-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        border-color: var(--primary-green);
    }
    
    .review-card::before {
        content: '"';
        position: absolute;
        top: -20px;
        right: 15px;
        font-size: 100px;
        color: rgba(46,125,50,0.08);
        font-family: serif;
        pointer-events: none;
    }
    
    .review-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }
    
    .review-avatar {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--primary-blue), var(--primary-green));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        font-weight: bold;
    }
    
    .review-info {
        flex: 1;
    }
    
    .review-info h4 {
        color: var(--primary-blue);
        font-weight: 700;
        margin-bottom: 5px;
        font-size: 1.1rem;
    }
    
    .review-date {
        font-size: 0.7rem;
        color: var(--text-gray);
    }
    
    .rating {
        color: #FFB300;
        margin-bottom: 15px;
        font-size: 0.9rem;
    }
    
    .rating i {
        margin-right: 2px;
    }
    
    .review-text {
        color: var(--text-dark);
        line-height: 1.6;
        margin-bottom: 20px;
        font-style: italic;
    }
    
    .review-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 15px;
        border-top: 1px solid var(--border-light);
    }
    
    .review-course {
        background: var(--light-bg);
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        color: var(--primary-green);
        font-weight: 600;
    }
    
    /* No Results */
    .no-results {
        text-align: center;
        padding: 60px 20px;
        background: var(--card-bg);
        border-radius: 20px;
        border: 1px solid var(--border-light);
    }
    
    .no-results i {
        font-size: 4rem;
        color: var(--text-gray);
        margin-bottom: 20px;
    }
    
    .no-results h3 {
        color: var(--primary-blue);
        margin-bottom: 10px;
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
        padding: 12px 35px;
        border-radius: 50px;
        font-weight: 700;
        transition: all 0.3s ease;
        display: inline-block;
        text-decoration: none;
        margin-top: 20px;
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
        .stat-number {
            font-size: 1.8rem;
        }
        .review-header {
            flex-direction: column;
            text-align: center;
        }
    }
</style>

<!-- Page Header -->
<section class="page-header">
    <div class="container text-center">
        <h1 data-aos="fade-down">Student Reviews</h1>
        <p data-aos="fade-up" data-aos-delay="100">Real stories from our successful graduates</p>
    </div>
</section>


<!-- Reviews Section -->
<section class="py-5" style="background: var(--light-bg);">
    <div class="container">
        <div class="row">
            <?php
            // Only fetch approved reviews for frontend display
            $stmt = $pdo->query("SELECT * FROM reviews WHERE status = 'approved' ORDER BY id DESC");
            if($stmt->rowCount() > 0):
                while($review = $stmt->fetch()):
                    $firstLetter = strtoupper(substr($review['student_name'], 0, 1));
                    $courseNames = ['Web Development', 'Graphics Design', 'Cloud Computing', 'AI/ML', 'Digital Marketing', 'Full Stack Development'];
                    $randomCourse = $courseNames[array_rand($courseNames)];
            ?>
            <div class="col-lg-6 mb-4">
                <div class="review-card">
                    <div class="review-header">
                        <div class="review-avatar">
                            <?php echo $firstLetter; ?>
                        </div>
                        <div class="review-info">
                            <h4><?php echo htmlspecialchars($review['student_name']); ?></h4>
                            <div class="review-date">
                                <i class="fas fa-calendar-alt me-1"></i> <?php echo date('F d, Y', strtotime($review['date_posted'])); ?>
                            </div>
                        </div>
                    </div>
                    <div class="rating">
                        <?php for($i=1; $i<=5; $i++): ?>
                            <i class="fas fa-star<?php echo $i <= $review['rating'] ? '' : '-o'; ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <p class="review-text">"<?php echo htmlspecialchars($review['review_text']); ?>"</p>
                    <div class="review-footer">
                        <span class="review-course"><i class="fas fa-graduation-cap me-1"></i> <?php echo $randomCourse; ?></span>
                    </div>
                </div>
            </div>
            <?php 
                endwhile;
            else:
            ?>
            <div class="col-12">
                <div class="no-results">
                    <i class="fas fa-comments"></i>
                    <h3>No Reviews Yet</h3>
                    <p>Be the first to share your experience with us!</p>
                    <button class="btn btn-primary-custom mt-3" data-bs-toggle="modal" data-bs-target="#reviewModal">
                        <i class="fas fa-star me-2"></i> Write a Review
                    </button>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Why Students Love Us Section -->
<section class="py-5" style="background: var(--card-bg);">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge" style="background: var(--primary-green); color: white; padding: 8px 20px; border-radius: 50px;">Why Students Love Us</span>
            <h2 class="mt-3" style="color: var(--primary-blue); font-weight: 800;">What Makes H&B Special</h2>
            <p class="text-muted">Our commitment to student success speaks through their reviews</p>
        </div>
        <div class="row">
            <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up">
                <div class="text-center p-4" style="background: var(--light-bg); border-radius: 15px; transition: all 0.3s ease; height: 100%;">
                    <i class="fas fa-chalkboard-user fa-3x" style="color: var(--primary-green);"></i>
                    <h5 class="mt-3" style="color: var(--primary-blue);">Expert Faculty</h5>
                    <p class="text-muted small">Industry professionals as trainers</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="text-center p-4" style="background: var(--light-bg); border-radius: 15px; transition: all 0.3s ease; height: 100%;">
                    <i class="fas fa-laptop-code fa-3x" style="color: var(--primary-green);"></i>
                    <h5 class="mt-3" style="color: var(--primary-blue);">Practical Training</h5>
                    <p class="text-muted small">Hands-on real-world projects</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="text-center p-4" style="background: var(--light-bg); border-radius: 15px; transition: all 0.3s ease; height: 100%;">
                    <i class="fas fa-briefcase fa-3x" style="color: var(--primary-green);"></i>
                    <h5 class="mt-3" style="color: var(--primary-blue);">100% Placement</h5>
                    <p class="text-muted small">Guaranteed job assistance</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="text-center p-4" style="background: var(--light-bg); border-radius: 15px; transition: all 0.3s ease; height: 100%;">
                    <i class="fas fa-certificate fa-3x" style="color: var(--primary-green);"></i>
                    <h5 class="mt-3" style="color: var(--primary-blue);">Certification</h5>
                    <p class="text-muted small">Industry-recognized certificates</p>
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
                <h2 style="color: white; font-weight: 800;">Ready to Start Your Journey?</h2>
                <p style="color: rgba(255,255,255,0.9);">Join thousands of successful students who trusted H&B Education</p>
                <a href="courses.php" class="btn-cta">Explore Courses <i class="fas fa-arrow-right ms-2"></i></a>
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