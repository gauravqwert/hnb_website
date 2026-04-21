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
    
    /* Filter Section */
    .filter-section {
        padding: 40px 0;
        background: var(--light-bg);
    }
    
    .search-box {
        position: relative;
        max-width: 500px;
        margin: 0 auto;
    }
    
    .search-box input {
        width: 100%;
        padding: 15px 25px;
        border: 2px solid var(--border-light);
        border-radius: 50px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: white;
    }
    
    .search-box input:focus {
        outline: none;
        border-color: var(--primary-green);
        box-shadow: 0 0 0 3px rgba(46,125,50,0.1);
    }
    
    .search-box i {
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-gray);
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
    
    /* Course Card Styles */
    .course-card {
        background: var(--card-bg);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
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
        background: linear-gradient(135deg, var(--primary-blue), var(--primary-green));
        display: flex;
        align-items: center;
        justify-content: center;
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
    
    .course-image .no-image {
        color: white;
        text-align: center;
        padding: 20px;
    }
    
    .course-image .no-image i {
        font-size: 3rem;
        margin-bottom: 10px;
    }
    
    .course-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(27,79,114,0.9), rgba(46,125,50,0.9));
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
        transform: scale(0);
        transition: transform 0.3s ease;
    }
    
    .course-card:hover .course-overlay i {
        transform: scale(1);
    }
    
    .course-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: var(--primary-orange);
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        z-index: 2;
    }
    
    .course-content {
        padding: 20px;
    }
    
    .course-content h4 {
        color: var(--primary-blue);
        font-weight: 700;
        font-size: 1.2rem;
        margin-bottom: 10px;
        line-height: 1.4;
    }
    
    .course-content p {
        color: var(--text-gray);
        font-size: 0.9rem;
        line-height: 1.5;
        margin-bottom: 15px;
    }
    
    .course-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--border-light);
    }
    
    .course-meta span {
        font-size: 0.75rem;
        color: var(--text-gray);
    }
    
    .course-meta i {
        margin-right: 5px;
        color: var(--primary-green);
    }
    
    .btn-view-details {
        background: linear-gradient(135deg, var(--primary-green), var(--primary-blue));
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 50px;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        font-weight: 600;
        font-size: 0.85rem;
    }
    
    .btn-view-details:hover {
        transform: translateX(5px);
        box-shadow: 0 5px 15px rgba(46,125,50,0.4);
        color: white;
    }
    
    .price {
        color: var(--primary-green);
        font-weight: 700;
        font-size: 1.1rem;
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
    
    /* Category Filters */
    .category-filters {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 30px;
    }
    
    .filter-btn {
        padding: 8px 20px;
        border: 2px solid var(--border-light);
        background: white;
        border-radius: 50px;
        color: var(--text-dark);
        font-weight: 500;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .filter-btn:hover, .filter-btn.active {
        background: var(--primary-green);
        border-color: var(--primary-green);
        color: white;
    }
    
    @media (max-width: 768px) {
        .page-header h1 {
            font-size: 2rem;
        }
        .course-image {
            height: 180px;
        }
        .filter-btn {
            padding: 5px 12px;
            font-size: 0.8rem;
        }
        .stat-number {
            font-size: 1.8rem;
        }
    }
</style>

<!-- Page Header -->
<section class="page-header">
    <div class="container text-center">
        <h1 data-aos="fade-down">Our Courses</h1>
        <p data-aos="fade-up" data-aos-delay="100">Explore our comprehensive training programs and upskill your career</p>
    </div>
</section>

<!-- Courses Section -->
<section class="py-5" style="background: var(--light-bg);">
    <div class="container">
        <div class="row" id="coursesContainer">
            <?php
            $stmt = $pdo->query("SELECT * FROM courses ORDER BY id ASC");
            if($stmt->rowCount() > 0):
                while($course = $stmt->fetch()):
                    $courseImage = str_replace('../', '', $course['image']);
                    // Determine category based on title
                    $category = 'all';
                    $title_lower = strtolower($course['title']);
                    if(strpos($title_lower, 'web') !== false || strpos($title_lower, 'php') !== false || 
                       strpos($title_lower, 'javascript') !== false || strpos($title_lower, 'html') !== false ||
                       strpos($title_lower, 'css') !== false || strpos($title_lower, 'react') !== false) {
                        $category = 'web';
                    } elseif(strpos($title_lower, 'graphic') !== false || strpos($title_lower, 'design') !== false || 
                             strpos($title_lower, 'photoshop') !== false || strpos($title_lower, 'illustrator') !== false) {
                        $category = 'graphics';
                    } elseif(strpos($title_lower, 'cloud') !== false || strpos($title_lower, 'aws') !== false || 
                             strpos($title_lower, 'azure') !== false) {
                        $category = 'cloud';
                    } elseif(strpos($title_lower, 'ai') !== false || strpos($title_lower, 'ml') !== false || 
                             strpos($title_lower, 'machine') !== false || strpos($title_lower, 'artificial') !== false) {
                        $category = 'ai';
                    } elseif(strpos($title_lower, 'digital') !== false || strpos($title_lower, 'marketing') !== false || 
                             strpos($title_lower, 'seo') !== false || strpos($title_lower, 'social') !== false) {
                        $category = 'digital';
                    }
                    
                    // Check if image exists
                    $imageExists = file_exists($courseImage) && !empty($course['image']);
            ?>
            <div class="col-lg-4 col-md-6 mb-4 course-item" 
                 data-category="<?php echo $category; ?>" 
                 data-title="<?php echo strtolower(htmlspecialchars($course['title'])); ?>" 
                 data-description="<?php echo strtolower(htmlspecialchars($course['description'])); ?>">
                <div class="course-card" onclick="location.href='course_details.php?id=<?php echo $course['id']; ?>'">
                    <div class="course-image">
                        <?php if($imageExists): ?>
                            <img src="<?php echo $courseImage; ?>" alt="<?php echo htmlspecialchars($course['title']); ?>">
                        <?php else: ?>
                            <div class="no-image">
                                <i class="fas fa-laptop-code"></i>
                                <p><?php echo htmlspecialchars($course['title']); ?></p>
                            </div>
                        <?php endif; ?>
                        <div class="course-overlay">
                            <i class="fas fa-eye"></i>
                        </div>
                        <span class="course-badge">Popular</span>
                    </div>
                    <div class="course-content">
                        <!-- <div class="course-meta">
                            <span><i class="fas fa-clock"></i> <?php echo rand(40, 150); ?> Hours</span>
                            <span><i class="fas fa-users"></i> <?php echo rand(100, 800); ?>+ Students</span>
                        </div> -->
                        <h4><?php echo htmlspecialchars($course['title']); ?></h4>
                        <p><?php echo htmlspecialchars(substr($course['description'], 0, 100)); ?>...</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="course_details.php?id=<?php echo $course['id']; ?>" class="btn-view-details">
                                Read More <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                            <!-- <span class="price">₹<?php echo rand(5000, 35000); ?></span> -->
                        </div>
                    </div>
                </div>
            </div>
            <?php 
                endwhile;
            else:
            ?>
            <div class="col-12">
                <div class="no-results">
                    <i class="fas fa-book-open"></i>
                    <h3>No Courses Available</h3>
                    <p>Please check back later for our exciting courses.</p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Why Choose Our Courses Section -->
<section class="py-5" style="background: var(--card-bg);">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge" style="background: var(--primary-green); color: white; padding: 8px 20px; border-radius: 50px;">Why Choose Us</span>
            <h2 class="mt-3" style="color: var(--primary-blue); font-weight: 800;">What Makes Our Courses Special</h2>
            <p class="text-muted">Industry-recognized training with practical exposure</p>
        </div>
        <div class="row">
            <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up">
                <div class="text-center p-4" style="background: var(--light-bg); border-radius: 15px; transition: all 0.3s ease; height: 100%;">
                    <i class="fas fa-laptop-code fa-3x" style="color: var(--primary-green);"></i>
                    <h5 class="mt-3" style="color: var(--primary-blue);">Hands-on Training</h5>
                    <p class="text-muted small">Practical projects and real-world scenarios</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="text-center p-4" style="background: var(--light-bg); border-radius: 15px; transition: all 0.3s ease; height: 100%;">
                    <i class="fas fa-user-tie fa-3x" style="color: var(--primary-green);"></i>
                    <h5 class="mt-3" style="color: var(--primary-blue);">Expert Trainers</h5>
                    <p class="text-muted small">Learn from industry professionals</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="text-center p-4" style="background: var(--light-bg); border-radius: 15px; transition: all 0.3s ease; height: 100%;">
                    <i class="fas fa-certificate fa-3x" style="color: var(--primary-green);"></i>
                    <h5 class="mt-3" style="color: var(--primary-blue);">Certification</h5>
                    <p class="text-muted small">Industry-recognized certificates</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="text-center p-4" style="background: var(--light-bg); border-radius: 15px; transition: all 0.3s ease; height: 100%;">
                    <i class="fas fa-briefcase fa-3x" style="color: var(--primary-green);"></i>
                    <h5 class="mt-3" style="color: var(--primary-blue);">Placement Support</h5>
                    <p class="text-muted small">100% job assistance guaranteed</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5" style="background: linear-gradient(135deg, var(--primary-blue), var(--primary-green));">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="zoom-in">
                <h2 style="color: white; font-weight: 800;">Ready to Begin Your Learning Journey?</h2>
                <p style="color: rgba(255,255,255,0.9);">Get certified and boost your career with our expert-led courses</p>
                <div class="mt-4">
                    <a href="contact.php" class="btn" style="background: white; color: var(--primary-blue); padding: 12px 35px; border-radius: 50px; font-weight: 700; text-decoration: none; transition: all 0.3s ease;">
                        Enroll Now <i class="fas fa-arrow-right ms-2"></i>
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

// Search and Filter Functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const filterButtons = document.querySelectorAll('.filter-btn');
    const courseItems = document.querySelectorAll('.course-item');
    const coursesContainer = document.getElementById('coursesContainer');
    
    console.log('Found ' + courseItems.length + ' courses');
    
    // Function to filter courses
    function filterCourses() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        const activeFilter = document.querySelector('.filter-btn.active')?.getAttribute('data-filter') || 'all';
        
        let visibleCount = 0;
        
        courseItems.forEach(item => {
            const category = item.getAttribute('data-category');
            const title = item.getAttribute('data-title');
            const description = item.getAttribute('data-description');
            
            const matchesFilter = activeFilter === 'all' || category === activeFilter;
            const matchesSearch = searchTerm === '' || 
                                  title.includes(searchTerm) || 
                                  description.includes(searchTerm);
            
            if (matchesFilter && matchesSearch) {
                item.style.display = 'block';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });
        
        // Remove existing no results message
        const existingNoResults = document.getElementById('noResultsMessage');
        if (existingNoResults) {
            existingNoResults.remove();
        }
        
        // Show no results message if no courses visible
        if (visibleCount === 0 && courseItems.length > 0) {
            const noResultsDiv = document.createElement('div');
            noResultsDiv.id = 'noResultsMessage';
            noResultsDiv.className = 'col-12';
            noResultsDiv.innerHTML = `
                <div class="no-results">
                    <i class="fas fa-search"></i>
                    <h3>No Courses Found</h3>
                    <p>Try adjusting your search or filter criteria</p>
                    <button class="btn btn-sm btn-outline-primary mt-3" onclick="resetFilters()">
                        <i class="fas fa-sync-alt me-2"></i>Reset Filters
                    </button>
                </div>
            `;
            coursesContainer.appendChild(noResultsDiv);
        }
    }
    
    // Reset filters function
    window.resetFilters = function() {
        searchInput.value = '';
        const allButton = document.querySelector('.filter-btn[data-filter="all"]');
        if (allButton) {
            filterButtons.forEach(btn => btn.classList.remove('active'));
            allButton.classList.add('active');
        }
        filterCourses();
    };
    
    // Search input event
    if (searchInput) {
        searchInput.addEventListener('keyup', filterCourses);
    }
    
    // Filter button clicks
    filterButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            filterButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            filterCourses();
        });
    });
    
    // Initial filter to ensure everything is visible
    filterCourses();
});
</script>

<?php include 'includes/footer.php'; ?>