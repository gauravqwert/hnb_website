<?php 
require_once 'config/database.php';
include 'includes/header.php';

// Get course ID from URL
$course_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($course_id == 0) {
    header('Location: courses.php');
    exit();
}

// Fetch course details
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$course_id]);
$course = $stmt->fetch();

if(!$course) {
    header('Location: courses.php');
    exit();
}

// Decode chapters JSON
$chapters = json_decode($course['chapters'], true);
if(!is_array($chapters)) {
    $chapters = [];
}

// Get duration from database
$duration = !empty($course['duration']) ? $course['duration'] : '3-6 Months';
$courseImage = str_replace('../', '', $course['image']);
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
    
    /* Hero Section */
    .course-hero {
        position: relative;
        min-height: 50vh;
        /* background: linear-gradient(135deg, var(--primary-blue), var(--primary-green)); */
        background-image: url("./assets/images/same.jpeg");
        background-size: 100% 40vh;
        background-repeat: no-repeat;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        margin-top: 76px;
    }
    
    .course-hero::before {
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
    
    .course-hero-content {
        position: relative;
        z-index: 2;
        text-align: center;
        color: white;
        padding: 80px 20px;
    }
    
    .course-hero-content h1 {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 20px;
        animation: fadeInDown 0.8s ease;
    }
    
    .course-hero-content p {
        font-size: 1.2rem;
        opacity: 0.95;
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
    
    /* Course Info Card */
    .course-info-card {
        background: var(--card-bg);
        border-radius: 20px;
        padding: 35px;
        margin-top: -50px;
        position: relative;
        z-index: 10;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        animation: slideUp 0.6s ease;
        border: 1px solid var(--border-light);
    }
    
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(50px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .course-image {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: transform 0.4s ease;
    }
    
    .course-image:hover {
        transform: scale(1.02);
    }
    
    .course-image img {
        width: 100%;
        height: 350px;
        object-fit: cover;
    }
    
    /* Info Boxes */
    .info-box {
        background: var(--light-bg);
        border-radius: 15px;
        padding: 20px;
        text-align: center;
        transition: all 0.3s ease;
        height: 100%;
        border: 1px solid var(--border-light);
    }
    
    .info-box:hover {
        transform: translateY(-5px);
        background: var(--card-bg);
        border-color: var(--primary-green);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    .info-box i {
        font-size: 2.5rem;
        margin-bottom: 15px;
        color: var(--primary-green);
    }
    
    .info-box h4 {
        font-size: 1rem;
        font-weight: 700;
        color: var(--primary-blue);
        margin-bottom: 5px;
    }
    
    .info-box p {
        color: var(--text-gray);
        font-size: 0.85rem;
    }
    
    /* Duration Badge */
    .duration-badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: rgba(255,255,255,0.2);
        backdrop-filter: blur(10px);
        color: white;
        padding: 10px 25px;
        border-radius: 50px;
        font-weight: 600;
        margin-top: 20px;
        border: 1px solid rgba(255,255,255,0.3);
    }
    
    /* Curriculum Section */
    .curriculum-section {
        background: var(--card-bg);
        border-radius: 20px;
        padding: 35px;
        margin-top: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        border: 1px solid var(--border-light);
    }
    
    .section-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--primary-blue);
        margin-bottom: 30px;
        position: relative;
        padding-bottom: 15px;
    }
    
    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 60px;
        height: 4px;
        background: linear-gradient(135deg, var(--primary-green), var(--primary-blue));
        border-radius: 2px;
    }
    
    .accordion-item {
        border: none;
        margin-bottom: 15px;
        border-radius: 12px !important;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        border: 1px solid var(--border-light);
    }
    
    .accordion-item:hover {
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        transform: translateX(5px);
        border-color: var(--primary-green);
    }
    
    .accordion-button {
        background: var(--light-bg);
        font-weight: 700;
        padding: 20px;
        transition: all 0.3s ease;
        color: var(--primary-blue);
    }
    
    .accordion-button:not(.collapsed) {
        background: linear-gradient(135deg, var(--primary-green), var(--primary-blue));
        color: white;
    }
    
    .accordion-button:not(.collapsed)::after {
        filter: brightness(0) invert(1);
    }
    
    .accordion-body {
        padding: 25px;
        background: white;
    }
    
    .topic-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .topic-list li {
        padding: 12px 18px;
        margin-bottom: 10px;
        background: var(--light-bg);
        border-radius: 10px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 12px;
        border: 1px solid var(--border-light);
    }
    
    .topic-list li:hover {
        background: linear-gradient(135deg, rgba(46,125,50,0.1), rgba(27,79,114,0.1));
        transform: translateX(8px);
        border-color: var(--primary-green);
    }
    
    .topic-list li i {
        color: var(--primary-green);
        font-size: 14px;
    }
    
    .topic-list li span {
        color: var(--text-dark);
    }
    
    /* Back Button */
    .back-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: white;
        padding: 10px 25px;
        border-radius: 50px;
        text-decoration: none;
        color: var(--primary-blue);
        font-weight: 600;
        margin-bottom: 20px;
        transition: all 0.3s ease;
        border: 1px solid var(--border-light);
    }
    
    .back-button:hover {
        transform: translateX(-5px);
        background: var(--primary-green);
        color: white;
        border-color: var(--primary-green);
    }
    
    /* CTA Section */
    .cta-section {
        background: linear-gradient(135deg, var(--primary-blue), var(--primary-green));
        border-radius: 20px;
        padding: 50px;
        text-align: center;
        color: white;
        margin: 50px 0 30px;
        position: relative;
        overflow: hidden;
    }
    
    .cta-section::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: pulse 4s ease-in-out infinite;
    }
    
    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 0.5; }
        50% { transform: scale(1.1); opacity: 0.8; }
    }
    
    .btn-enroll {
        background: white;
        color: var(--primary-blue);
        border: none;
        padding: 15px 45px;
        border-radius: 50px;
        font-weight: 800;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        margin-top: 20px;
        position: relative;
        z-index: 2;
    }
    
    .btn-enroll:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        background: var(--primary-orange);
        color: white;
    }
    
    /* Learning Outcomes Section */
    .outcomes-section {
        background: var(--light-bg);
        border-radius: 20px;
        padding: 35px;
        margin-top: 40px;
        border: 1px solid var(--border-light);
    }
    
    .outcome-list {
        list-style: none;
        padding: 0;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }
    
    .outcome-list li {
        padding: 12px;
        display: flex;
        align-items: center;
        gap: 10px;
        background: white;
        border-radius: 10px;
        transition: all 0.3s ease;
        border: 1px solid var(--border-light);
    }
    
    .outcome-list li:hover {
        transform: translateX(5px);
        border-color: var(--primary-green);
    }
    
    .outcome-list li i {
        color: var(--primary-green);
        font-size: 1.2rem;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .course-hero-content h1 {
            font-size: 2rem;
        }
        .course-image img {
            height: 220px;
        }
        .cta-section {
            padding: 30px 20px;
        }
        .outcome-list {
            grid-template-columns: 1fr;
        }
        .section-title {
            font-size: 1.5rem;
        }
    }
</style>

<!-- Hero Section -->
<div class="course-hero">
    <div class="course-hero-content">
        <h1 data-aos="fade-down"><?php echo htmlspecialchars($course['title']); ?></h1>
        <p data-aos="fade-up">Master your skills with our comprehensive training program</p>
        <div class="duration-badge" data-aos="fade-up" data-aos-delay="100">
            <i class="fas fa-hourglass-half"></i>
            <span>Duration: <?php echo htmlspecialchars($duration); ?></span>
        </div>
    </div>
</div>

<div class="container">
    <!-- Back Button -->
    <div class="mt-4" data-aos="fade-right">
        <a href="courses.php" class="back-button">
            <i class="fas fa-arrow-left"></i> Back to Courses
        </a>
    </div>
    
    <!-- Course Info Card -->
    <div class="course-info-card my-4" data-aos="fade-up">
        <div class="row">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="course-image">
                    <img src="<?php echo $courseImage; ?>" alt="<?php echo htmlspecialchars($course['title']); ?>" onerror="this.src='https://via.placeholder.com/600x350?text=Course'">
                </div>
            </div>
            <div class="col-lg-6">
                <h2 style="color: var(--primary-blue); font-weight: 800; margin-bottom: 15px;">About This Course</h2>
                <p class="text-muted" style="line-height: 1.8;"><?php echo htmlspecialchars($course['description']); ?></p>
                
                <div class="row mt-4">
                    <div class="col-6 mb-3">
                        <div class="info-box">
                            <i class="fas fa-clock"></i>
                            <h4>Course Duration</h4>
                            <p class="mb-0 fw-bold" style="color: var(--primary-green);"><?php echo htmlspecialchars($duration); ?></p>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="info-box">
                            <i class="fas fa-certificate"></i>
                            <h4>Certificate</h4>
                            <p class="mb-0">Upon Completion</p>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="info-box">
                            <i class="fas fa-users"></i>
                            <h4>Students Enrolled</h4>
                            <p class="mb-0 fw-bold" style="color: var(--primary-green);">1000+</p>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="info-box">
                            <i class="fas fa-chalkboard-user"></i>
                            <h4>Learning Mode</h4>
                            <p class="mb-0">Online & Offline</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Learning Outcomes Section -->
    <div class="outcomes-section" data-aos="fade-up">
        <h3 class="section-title">
            <i class="fas fa-trophy me-2" style="color: var(--primary-green);"></i>
            What You'll Learn
        </h3>
        <ul class="outcome-list">
            <li><i class="fas fa-check-circle"></i> Master core concepts and advanced techniques</li>
            <li><i class="fas fa-check-circle"></i> Build real-world projects and portfolio</li>
            <li><i class="fas fa-check-circle"></i> Get hands-on experience with industry tools</li>
            <li><i class="fas fa-check-circle"></i> Prepare for job interviews and certifications</li>
            <li><i class="fas fa-check-circle"></i> Learn from industry experts and practitioners</li>
            <li><i class="fas fa-check-circle"></i> Lifetime access to course materials</li>
        </ul>
    </div>
    
    <!-- Curriculum Section -->
    <div class="curriculum-section" data-aos="fade-up">
        <h3 class="section-title">
            <i class="fas fa-layer-group me-2" style="color: var(--primary-green);"></i>
            Course Curriculum
        </h3>
        
        <?php if(count($chapters) > 0): ?>
            <div class="accordion" id="curriculumAccordion">
                <?php foreach($chapters as $index => $chapter): ?>
                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="<?php echo $index * 50; ?>">
                        <h2 class="accordion-header">
                            <button class="accordion-button <?php echo $index !== 0 ? 'collapsed' : ''; ?>" type="button" 
                                    data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $index; ?>">
                                <i class="fas fa-book-open me-3"></i>
                                <?php echo htmlspecialchars($chapter['title']); ?>
                                <?php if(isset($chapter['subparts']) && count($chapter['subparts']) > 0): ?>
                                    <span class="badge ms-3" style="background: var(--primary-orange);"><?php echo count($chapter['subparts']); ?> topics</span>
                                <?php endif; ?>
                            </button>
                        </h2>
                        <div id="collapse<?php echo $index; ?>" class="accordion-collapse collapse <?php echo $index === 0 ? 'show' : ''; ?>" 
                             data-bs-parent="#curriculumAccordion">
                            <div class="accordion-body">
                                <?php if(isset($chapter['subparts']) && count($chapter['subparts']) > 0): ?>
                                    <ul class="topic-list">
                                        <?php foreach($chapter['subparts'] as $subpart): ?>
                                            <?php if(trim($subpart)): ?>
                                                <li>
                                                    <i class="fas fa-check-circle"></i>
                                                    <span><?php echo htmlspecialchars($subpart); ?></span>
                                                </li>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php else: ?>
                                    <p class="text-muted mb-0 text-center py-3">No topics available for this chapter.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                <p class="text-muted">Curriculum details coming soon...</p>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Key Features -->
    <div class="row mt-4" data-aos="fade-up">
        <div class="col-md-3 col-6 mb-3">
            <div class="info-box text-center">
                <i class="fas fa-laptop-code"></i>
                <h4>Practical Training</h4>
                <p>Hands-on projects</p>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="info-box text-center">
                <i class="fas fa-user-tie"></i>
                <h4>Expert Trainers</h4>
                <p>Industry professionals</p>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="info-box text-center">
                <i class="fas fa-briefcase"></i>
                <h4>100% Placement</h4>
                <p>Job assistance</p>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="info-box text-center">
                <i class="fas fa-certificate"></i>
                <h4>Certification</h4>
                <p>Industry recognized</p>
            </div>
        </div>
    </div>
    
    <!-- CTA Section -->
    <div class="cta-section" data-aos="zoom-in">
        <h2 class="mb-3" style="font-weight: 800;">Ready to Start Your Journey?</h2>
        <p class="mb-2">Enroll now and get lifetime access to course materials</p>
        <p class="mb-3"><i class="fas fa-clock me-2"></i> Course Duration: <?php echo htmlspecialchars($duration); ?></p>
        <a href="contact.php" class="btn-enroll">
            Enroll Now <i class="fas fa-arrow-right ms-2"></i>
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        once: true,
        offset: 100
    });
    
    // Add animation to accordion items
    document.querySelectorAll('.accordion-button').forEach(button => {
        button.addEventListener('click', function() {
            const icon = this.querySelector('i');
            if(this.classList.contains('collapsed')) {
                icon.style.transform = 'rotate(0deg)';
            } else {
                icon.style.transform = 'rotate(90deg)';
            }
        });
    });
</script>

<?php include 'includes/footer.php'; ?>