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
    
    /* Recruiter Card Styles */
    .recruiter-card {
        background: var(--card-bg);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        height: 100%;
        cursor: pointer;
        border: 1px solid var(--border-light);
    }
    
    .recruiter-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        border-color: var(--primary-green);
    }
    
    .recruiter-image {
        position: relative;
        height: 180px;
        overflow: hidden;
        /* background: linear-gradient(135deg, var(--primary-blue), var(--primary-green)); */
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    
    .recruiter-image img {
        max-width: 80%;
        max-height: 80%;
        object-fit: contain;
        transition: transform 0.5s ease;
        filter: grayscale(100%);
    }
    
    .recruiter-card:hover .recruiter-image img {
        transform: scale(1.1);
        filter: grayscale(0);
    }
    
    .recruiter-image .no-image {
        color: white;
        text-align: center;
    }
    
    .recruiter-image .no-image i {
        font-size: 4rem;
        margin-bottom: 10px;
    }
    
    .recruiter-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        /* background: linear-gradient(135deg, rgba(27,79,114,0.9), rgba(46,125,50,0.9)); */
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: all 0.3s ease;
    }
    
    .recruiter-card:hover .recruiter-overlay {
        opacity: 1;
    }
    
    .recruiter-overlay i {
        font-size: 3rem;
        color: white;
        transform: scale(0);
        transition: transform 0.3s ease;
    }
    
    .recruiter-card:hover .recruiter-overlay i {
        transform: scale(1);
    }
    
    .recruiter-badge {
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
    
    .recruiter-content {
        padding: 20px;
        text-align: center;
    }
    
    .recruiter-content h4 {
        color: var(--primary-blue);
        font-weight: 700;
        margin-bottom: 5px;
        font-size: 1.1rem;
    }
    
    /* Modal Styles */
    .modal-content {
        border-radius: 20px;
        overflow: hidden;
    }
    
    .modal-header {
        background: linear-gradient(135deg, var(--primary-blue), var(--primary-green));
        color: white;
        border: none;
    }
    
    .modal-header .btn-close {
        filter: brightness(0) invert(1);
    }
    
    .modal-body img {
        border-radius: 15px;
        width: 100%;
        max-height: 200px;
        object-fit: contain;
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
        .recruiter-image {
            height: 150px;
        }
        .stat-number {
            font-size: 1.8rem;
        }
    }
</style>

<!-- Page Header -->
<section class="page-header">
    <div class="container text-center">
        <h1 data-aos="fade-down">Our Recruiters</h1>
        <p data-aos="fade-up" data-aos-delay="100">Proud to be trusted by world's leading companies</p>
    </div>
</section>


<!-- Recruiters Section -->
<section class="py-5" style="background: var(--light-bg);">
    <div class="container">
        <div class="row" id="recruitersContainer">
            <?php
            $stmt = $pdo->query("SELECT * FROM recruiter_images ORDER BY id ASC");
            if($stmt->rowCount() > 0):
                while($recruiter = $stmt->fetch()):
                    $recruiterImage = str_replace('../', '', $recruiter['image']);
                    $imageExists = file_exists($recruiterImage) && !empty($recruiter['image']);
            ?>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4 recruiter-item" 
                 data-name="<?php echo strtolower(htmlspecialchars($recruiter['company_name'])); ?>">
                <div class="recruiter-card" onclick="showRecruiterModal('<?php echo $recruiterImage; ?>', '<?php echo htmlspecialchars($recruiter['company_name']); ?>')">
                    <div class="recruiter-image">
                        <?php if($imageExists): ?>
                            <img src="<?php echo $recruiterImage; ?>" alt="<?php echo htmlspecialchars($recruiter['company_name']); ?>">
                        <?php else: ?>
                            <div class="no-image">
                                <i class="fas fa-building"></i>
                                <p><?php echo htmlspecialchars($recruiter['company_name']); ?></p>
                            </div>
                        <?php endif; ?>
                        <!-- <div class="recruiter-overlay">
                            <i class="fas fa-eye"></i>
                        </div> -->
                        <span class="recruiter-badge">Hiring</span>
                    </div>
                </div>
            </div>
            <?php 
                endwhile;
            else:
            ?>
            <div class="col-12">
                <div class="no-results">
                    <i class="fas fa-building"></i>
                    <h3>No Recruiters Added Yet</h3>
                    <p>Our recruiter network is growing. Check back soon!</p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Why Recruiters Choose Us Section -->
<section class="py-5" style="background: var(--card-bg);">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge" style="background: var(--primary-green); color: white; padding: 8px 20px; border-radius: 50px;">Why Recruiters Trust Us</span>
            <h2 class="mt-3" style="color: var(--primary-blue); font-weight: 800;">What Makes H&B Different</h2>
            <p class="text-muted">We produce industry-ready professionals</p>
        </div>
        <div class="row">
            <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up">
                <div class="text-center p-4" style="background: var(--light-bg); border-radius: 15px; transition: all 0.3s ease; height: 100%;">
                    <i class="fas fa-user-graduate fa-3x" style="color: var(--primary-green);"></i>
                    <h5 class="mt-3" style="color: var(--primary-blue);">Job-Ready Students</h5>
                    <p class="text-muted small">Industry-aligned curriculum</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="text-center p-4" style="background: var(--light-bg); border-radius: 15px; transition: all 0.3s ease; height: 100%;">
                    <i class="fas fa-chalkboard-user fa-3x" style="color: var(--primary-green);"></i>
                    <h5 class="mt-3" style="color: var(--primary-blue);">Skilled Workforce</h5>
                    <p class="text-muted small">Practical training approach</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="text-center p-4" style="background: var(--light-bg); border-radius: 15px; transition: all 0.3s ease; height: 100%;">
                    <i class="fas fa-certificate fa-3x" style="color: var(--primary-green);"></i>
                    <h5 class="mt-3" style="color: var(--primary-blue);">Certified Professionals</h5>
                    <p class="text-muted small">Industry-recognized certifications</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="text-center p-4" style="background: var(--light-bg); border-radius: 15px; transition: all 0.3s ease; height: 100%;">
                    <i class="fas fa-handshake fa-3x" style="color: var(--primary-green);"></i>
                    <h5 class="mt-3" style="color: var(--primary-blue);">Dedicated Support</h5>
                    <p class="text-muted small">End-to-end placement assistance</p>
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
                <h2 style="color: white; font-weight: 800;">Partner With Us For Recruitment</h2>
                <p style="color: rgba(255,255,255,0.9);">Connect with our talented pool of job-ready professionals</p>
                <a href="contact.php" class="btn-cta">Contact Us <i class="fas fa-arrow-right ms-2"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- Modal for Recruiter Details -->
<div class="modal fade" id="recruiterModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Recruiter Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" class="img-fluid mb-3" style="border-radius: 15px; max-height: 150px; width: auto; object-fit: contain;">
                <h4 id="modalTitle" style="color: var(--primary-blue);"></h4>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
// Initialize AOS
AOS.init({
    duration: 800,
    once: true,
    offset: 100
});

// Search Functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const recruiterItems = document.querySelectorAll('.recruiter-item');
    const recruitersContainer = document.getElementById('recruitersContainer');
    
    function filterRecruiters() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        let visibleCount = 0;
        
        recruiterItems.forEach(item => {
            const name = item.getAttribute('data-name');
            const matchesSearch = searchTerm === '' || name.includes(searchTerm);
            
            if (matchesSearch) {
                item.style.display = 'block';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });
        
        const existingNoResults = document.getElementById('noResultsMessage');
        if (existingNoResults) {
            existingNoResults.remove();
        }
        
        if (visibleCount === 0 && recruiterItems.length > 0) {
            const noResultsDiv = document.createElement('div');
            noResultsDiv.id = 'noResultsMessage';
            noResultsDiv.className = 'col-12';
            noResultsDiv.innerHTML = `
                <div class="no-results">
                    <i class="fas fa-search"></i>
                    <h3>No Recruiters Found</h3>
                    <p>Try adjusting your search criteria</p>
                    <button class="btn btn-sm btn-outline-primary mt-3" onclick="resetSearch()">
                        <i class="fas fa-sync-alt me-2"></i>Clear Search
                    </button>
                </div>
            `;
            recruitersContainer.appendChild(noResultsDiv);
        }
    }
    
    window.resetSearch = function() {
        searchInput.value = '';
        filterRecruiters();
    };
    
    if (searchInput) {
        searchInput.addEventListener('keyup', filterRecruiters);
    }
});

function showRecruiterModal(image, title) {
    document.getElementById('modalImage').src = image;
    document.getElementById('modalTitle').innerHTML = title;
    new bootstrap.Modal(document.getElementById('recruiterModal')).show();
}
</script>

<?php include 'includes/footer.php'; ?>