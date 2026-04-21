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
    
    /* Trainer Card Styles */
    .trainer-card {
        background: var(--card-bg);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        height: 100%;
        cursor: pointer;
        border: 1px solid var(--border-light);
    }
    
    .trainer-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        border-color: var(--primary-green);
    }
    
    .trainer-image {
        position: relative;
        height: 280px;
        overflow: hidden;
        background: linear-gradient(135deg, var(--primary-blue), var(--primary-green));
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .trainer-image img {
        width: 100%;
        height: 100%;
        /* object-fit: cover; */
        transition: transform 0.5s ease;
    }
    
    .trainer-card:hover .trainer-image img {
        transform: scale(1.1);
    }
    
    .trainer-image .no-image {
        color: white;
        text-align: center;
        padding: 20px;
    }
    
    .trainer-image .no-image i {
        font-size: 4rem;
        margin-bottom: 10px;
    }
    
    .trainer-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(27,79,114,0.9), rgba(46,125,50,0.9));
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        opacity: 0;
        transition: all 0.3s ease;
    }
    
    .trainer-card:hover .trainer-overlay {
        opacity: 1;
    }
    
    .trainer-overlay a {
        width: 40px;
        height: 40px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-blue);
        transition: all 0.3s ease;
        transform: translateY(20px);
        transition: all 0.3s ease;
    }
    
    .trainer-card:hover .trainer-overlay a {
        transform: translateY(0);
    }
    
    .trainer-overlay a:hover {
        background: var(--primary-orange);
        color: white;
        transform: scale(1.1);
    }
    
    .trainer-badge {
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
    
    .trainer-content {
        padding: 20px;
        text-align: center;
    }
    
    .trainer-content h4 {
        color: var(--primary-blue);
        font-weight: 700;
        font-size: 1.2rem;
        margin-bottom: 5px;
    }
    
    .trainer-content p {
        color: var(--primary-green);
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 10px;
    }
    
    .trainer-experience {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px solid var(--border-light);
    }
    
    .trainer-experience span {
        font-size: 0.75rem;
        color: var(--text-gray);
    }
    
    .trainer-experience i {
        color: var(--primary-green);
        margin-right: 5px;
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
        .trainer-image {
            height: 220px;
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
        <h1 data-aos="fade-down">Our Expert Trainers</h1>
        <p data-aos="fade-up" data-aos-delay="100">Learn from industry professionals with years of experience</p>
    </div>
</section>

<!-- Trainers Section -->
<section class="py-5" style="background: var(--light-bg);">
    <div class="container">
        <div class="row" id="trainersContainer">
            <?php
            $stmt = $pdo->query("SELECT * FROM trainers ORDER BY id ASC");
            if($stmt->rowCount() > 0):
                while($trainer = $stmt->fetch()):
                    $trainerImage = str_replace('../', '', $trainer['image']);
                    // Determine category based on position
                    $category = 'all';
                    $position_lower = strtolower($trainer['position']);
                    if(strpos($position_lower, 'web') !== false || strpos($position_lower, 'php') !== false || 
                       strpos($position_lower, 'javascript') !== false || strpos($position_lower, 'html') !== false) {
                        $category = 'web';
                    } elseif(strpos($position_lower, 'graphic') !== false || strpos($position_lower, 'design') !== false || 
                             strpos($position_lower, 'photoshop') !== false) {
                        $category = 'graphics';
                    } elseif(strpos($position_lower, 'cloud') !== false || strpos($position_lower, 'aws') !== false) {
                        $category = 'cloud';
                    } elseif(strpos($position_lower, 'ai') !== false || strpos($position_lower, 'ml') !== false || 
                             strpos($position_lower, 'machine') !== false) {
                        $category = 'ai';
                    } elseif(strpos($position_lower, 'digital') !== false || strpos($position_lower, 'marketing') !== false) {
                        $category = 'digital';
                    }
                    
                    // Check if image exists
                    $imageExists = file_exists($trainerImage) && !empty($trainer['image']);
                    $experience = rand(5, 15);
            ?>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4 trainer-item" 
                 data-category="<?php echo $category; ?>" 
                 data-name="<?php echo strtolower(htmlspecialchars($trainer['name'])); ?>" 
                 data-position="<?php echo strtolower(htmlspecialchars($trainer['position'])); ?>">
                <div class="trainer-card">
                    <div class="trainer-image">
                        <?php if($imageExists): ?>
                            <img src="<?php echo $trainerImage; ?>" alt="<?php echo htmlspecialchars($trainer['name']); ?>">
                        <?php else: ?>
                            <div class="no-image">
                                <i class="fas fa-user-circle"></i>
                                <p><?php echo htmlspecialchars($trainer['name']); ?></p>
                            </div>
                        <?php endif; ?>
                        
                        <!-- <span class="trainer-badge">Expert</span> -->
                    </div>
                    <div class="trainer-content">
                        <h4><?php echo htmlspecialchars($trainer['name']); ?></h4>
                        <p><?php echo htmlspecialchars($trainer['position']); ?></p>
                        <!-- <div class="trainer-experience">
                            <span><i class="fas fa-briefcase"></i> <?php echo $experience; ?>+ Years</span>
                            <span><i class="fas fa-graduation-cap"></i> Certified</span>
                        </div> -->
                    </div>
                </div>
            </div>
            <?php 
                endwhile;
            else:
            ?>
            <div class="col-12">
                <div class="no-results">
                    <i class="fas fa-chalkboard-user"></i>
                    <h3>No Trainers Available</h3>
                    <p>Please check back later for our expert trainers.</p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Why Choose Our Trainers Section -->
<section class="py-5" style="background: var(--card-bg);">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge" style="background: var(--primary-green); color: white; padding: 8px 20px; border-radius: 50px;">Why Choose Our Trainers</span>
            <h2 class="mt-3" style="color: var(--primary-blue); font-weight: 800;">Learn from the Best in Industry</h2>
            <p class="text-muted">Our trainers bring real-world experience to the classroom</p>
        </div>
        <div class="row">
            <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up">
                <div class="text-center p-4" style="background: var(--light-bg); border-radius: 15px; transition: all 0.3s ease; height: 100%;">
                    <i class="fas fa-briefcase fa-3x" style="color: var(--primary-green);"></i>
                    <h5 class="mt-3" style="color: var(--primary-blue);">Industry Experience</h5>
                    <p class="text-muted small">5-15 years of corporate experience</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="text-center p-4" style="background: var(--light-bg); border-radius: 15px; transition: all 0.3s ease; height: 100%;">
                    <i class="fas fa-certificate fa-3x" style="color: var(--primary-green);"></i>
                    <h5 class="mt-3" style="color: var(--primary-blue);;">Certified Professionals</h5>
                    <p class="text-muted small">Globally recognized certifications</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="text-center p-4" style="background: var(--light-bg); border-radius: 15px; transition: all 0.3s ease; height: 100%;">
                    <i class="fas fa-chalkboard-user fa-3x" style="color: var(--primary-green);"></i>
                    <h5 class="mt-3" style="color: var(--primary-blue);">Practical Training</h5>
                    <p class="text-muted small">Hands-on project-based learning</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="text-center p-4" style="background: var(--light-bg); border-radius: 15px; transition: all 0.3s ease; height: 100%;">
                    <i class="fas fa-heart fa-3x" style="color: var(--primary-green);"></i>
                    <h5 class="mt-3" style="color: var(--primary-blue);">Mentorship Support</h5>
                    <p class="text-muted small">24/7 guidance and career support</p>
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
                <h2 style="color: white; font-weight: 800;">Ready to Learn from Experts?</h2>
                <p style="color: rgba(255,255,255,0.9);">Join our courses and get mentored by industry professionals</p>
                <a href="courses.php" class="btn-cta">View Courses <i class="fas fa-arrow-right ms-2"></i></a>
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
    const trainerItems = document.querySelectorAll('.trainer-item');
    const trainersContainer = document.getElementById('trainersContainer');
    
    console.log('Found ' + trainerItems.length + ' trainers');
    
    // Function to filter trainers
    function filterTrainers() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        const activeFilter = document.querySelector('.filter-btn.active')?.getAttribute('data-filter') || 'all';
        
        let visibleCount = 0;
        
        trainerItems.forEach(item => {
            const category = item.getAttribute('data-category');
            const name = item.getAttribute('data-name');
            const position = item.getAttribute('data-position');
            
            const matchesFilter = activeFilter === 'all' || category === activeFilter;
            const matchesSearch = searchTerm === '' || 
                                  name.includes(searchTerm) || 
                                  position.includes(searchTerm);
            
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
        
        // Show no results message if no trainers visible
        if (visibleCount === 0 && trainerItems.length > 0) {
            const noResultsDiv = document.createElement('div');
            noResultsDiv.id = 'noResultsMessage';
            noResultsDiv.className = 'col-12';
            noResultsDiv.innerHTML = `
                <div class="no-results">
                    <i class="fas fa-search"></i>
                    <h3>No Trainers Found</h3>
                    <p>Try adjusting your search or filter criteria</p>
                    <button class="btn btn-sm btn-outline-primary mt-3" onclick="resetFilters()">
                        <i class="fas fa-sync-alt me-2"></i>Reset Filters
                    </button>
                </div>
            `;
            trainersContainer.appendChild(noResultsDiv);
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
        filterTrainers();
    };
    
    // Search input event
    if (searchInput) {
        searchInput.addEventListener('keyup', filterTrainers);
    }
    
    // Filter button clicks
    filterButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            filterButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            filterTrainers();
        });
    });
    
    // Initial filter to ensure everything is visible
    filterTrainers();
});
</script>

<?php include 'includes/footer.php'; ?>