<?php
require_once '../config/database.php';
if(!isset($_SESSION['admin_id'])) header('Location: index.php');

// Handle Add Review
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_review'])) {
    $stmt = $pdo->prepare("INSERT INTO reviews (student_name, rating, review_text, date_posted, status) VALUES (?, ?, ?, ?, 'approved')");
    $stmt->execute([$_POST['name'], $_POST['rating'], $_POST['review'], $_POST['date']]);
    $success = "Review added successfully!";
}

// Handle Approve Review
if(isset($_GET['approve'])) {
    $stmt = $pdo->prepare("UPDATE reviews SET status = 'approved' WHERE id = ?");
    $stmt->execute([$_GET['approve']]);
    header('Location: manage_reviews.php');
    exit();
}

// Handle Reject Review
if(isset($_GET['reject'])) {
    $stmt = $pdo->prepare("UPDATE reviews SET status = 'rejected' WHERE id = ?");
    $stmt->execute([$_GET['reject']]);
    header('Location: manage_reviews.php');
    exit();
}

// Handle Delete Review
if(isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: manage_reviews.php');
    exit();
}

// Get all reviews
$reviews = $pdo->query("SELECT * FROM reviews ORDER BY 
    CASE status 
        WHEN 'pending' THEN 1 
        WHEN 'approved' THEN 2 
        WHEN 'rejected' THEN 3 
    END, id DESC")->fetchAll();

// Get counts
$pendingCount = $pdo->query("SELECT COUNT(*) FROM reviews WHERE status = 'pending'")->fetchColumn();
$approvedCount = $pdo->query("SELECT COUNT(*) FROM reviews WHERE status = 'approved'")->fetchColumn();
$rejectedCount = $pdo->query("SELECT COUNT(*) FROM reviews WHERE status = 'rejected'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reviews - H&B Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f2f5; }
        .sidebar { min-height: 100vh; background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); transition: all 0.4s ease; }
        .sidebar .brand { padding: 25px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar .nav-link { color: rgba(255,255,255,0.8); padding: 12px 20px; margin: 5px 15px; border-radius: 12px; transition: all 0.3s ease; font-weight: 500; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: white; transform: translateX(5px); background: rgba(255,255,255,0.1); }
        .sidebar .nav-link i { margin-right: 12px; }
        .main-content { padding: 20px 30px; animation: fadeIn 0.5s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .form-card, .reviews-card { background: white; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); overflow: hidden; margin-bottom: 30px; }
        .card-header-custom { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 20px 25px; }
        .card-header-custom h5 { margin: 0; color: white; font-weight: 600; }
        .form-control, .form-select { border-radius: 12px; padding: 12px 15px; border: 2px solid #e0e0e0; transition: all 0.3s ease; }
        .form-control:focus { border-color: #667eea; box-shadow: 0 0 0 0.2rem rgba(102,126,234,0.25); }
        .btn-primary-custom { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; padding: 12px 25px; border-radius: 12px; font-weight: 600; transition: all 0.3s ease; }
        .btn-primary-custom:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102,126,234,0.4); }
        .top-bar { background: white; border-radius: 15px; padding: 15px 25px; margin-bottom: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .review-item { border-left: 3px solid; transition: all 0.3s ease; }
        .review-item:hover { background: #f8f9fa; transform: translateX(5px); }
        .review-item.pending { border-left-color: #ffc107; }
        .review-item.approved { border-left-color: #28a745; }
        .review-item.rejected { border-left-color: #dc3545; }
        .star-rating { color: #ffc107; }
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-pending { background: #ffc107; color: #856404; }
        .status-approved { background: #28a745; color: white; }
        .status-rejected { background: #dc3545; color: white; }
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
        }
        .stats-card:hover { transform: translateY(-5px); }
        .stats-number { font-size: 2rem; font-weight: 800; }
        @media (max-width: 768px) { .sidebar { position: fixed; left: -280px; top: 0; width: 280px; z-index: 1000; } .sidebar.active { left: 0; } .main-content { padding: 15px; } }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 col-lg-2 px-0 sidebar" id="sidebar">
                <div class="brand text-center"><i class="fas fa-laptop-code fa-2x text-white mb-2"></i><h4 class="text-white mb-0">H&B Admin</h4><small class="text-white-50">Panel</small></div>
                <nav class="nav flex-column">
                    <a class="nav-link" href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a class="nav-link" href="manage_sliders.php"><i class="fas fa-images"></i> Sliders</a>
                    <a class="nav-link" href="manage_courses.php"><i class="fas fa-book"></i> Courses</a>
                    <a class="nav-link" href="manage_trainers.php"><i class="fas fa-chalkboard-user"></i> Trainers</a>
                    <a class="nav-link active" href="manage_reviews.php"><i class="fas fa-star"></i> Reviews</a>
                    <a class="nav-link" href="manage_placement.php"><i class="fas fa-briefcase"></i> Placement</a>
                    <a class="nav-link" href="manage_recruiters.php"><i class="fas fa-building"></i> Recruiters</a>
                    <a class="nav-link" href="manage_branches.php"><i class="fas fa-store"></i> Branches</a>
                    <a class="nav-link" href="manage_franchise.php"><i class="fas fa-handshake"></i> Franchise</a>
                    <a class="nav-link" href="manage_contacts.php"><i class="fas fa-envelope"></i> Contacts</a>
                    <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </nav>
            </div>
            
            <div class="col-md-9 col-lg-10 ms-auto main-content">
                <div class="top-bar d-flex justify-content-between align-items-center">
                    <div><button class="btn btn-outline-primary d-md-none" id="sidebarToggle"><i class="fas fa-bars"></i></button><h4 class="d-inline-block ms-3 mb-0">Manage Reviews</h4></div>
                    <div><i class="fas fa-user-circle fa-2x text-primary"></i><span class="ms-2"><?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?></span></div>
                </div>
                
                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-4 mb-3">
                        <div class="stats-card">
                            <div class="stats-number" style="color: #ffc107;"><?php echo $pendingCount; ?></div>
                            <p><i class="fas fa-clock me-1"></i> Pending Reviews</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="stats-card">
                            <div class="stats-number" style="color: #28a745;"><?php echo $approvedCount; ?></div>
                            <p><i class="fas fa-check-circle me-1"></i> Approved Reviews</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="stats-card">
                            <div class="stats-number" style="color: #dc3545;"><?php echo $rejectedCount; ?></div>
                            <p><i class="fas fa-times-circle me-1"></i> Rejected Reviews</p>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-lg-5 mb-4">
                        <div class="form-card">
                            <div class="card-header-custom"><h5><i class="fas fa-plus-circle"></i> Add New Review (Admin)</h5></div>
                            <div class="card-body p-4">
                                <?php if(isset($success)): ?><div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle me-2"></i> <?php echo $success; ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
                                <form method="POST">
                                    <div class="mb-3"><label class="form-label fw-semibold"><i class="fas fa-user text-primary"></i> Student Name</label><input type="text" name="name" class="form-control" required></div>
                                    <div class="mb-3"><label class="form-label fw-semibold"><i class="fas fa-star text-primary"></i> Rating</label><select name="rating" class="form-select" required><option value="5">★★★★★ (5)</option><option value="4">★★★★☆ (4)</option><option value="3">★★★☆☆ (3)</option><option value="2">★★☆☆☆ (2)</option><option value="1">★☆☆☆☆ (1)</option></select></div>
                                    <div class="mb-3"><label class="form-label fw-semibold"><i class="fas fa-comment text-primary"></i> Review Text</label><textarea name="review" class="form-control" rows="4" required></textarea></div>
                                    <div class="mb-3"><label class="form-label fw-semibold"><i class="fas fa-calendar text-primary"></i> Date</label><input type="date" name="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required></div>
                                    <button type="submit" name="add_review" class="btn btn-primary-custom w-100"><i class="fas fa-save me-2"></i> Add Review</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-7 mb-4">
                        <div class="reviews-card">
                            <div class="card-header-custom" style="background: linear-gradient(135deg, #4facfe, #00f2fe);"><h5><i class="fas fa-star"></i> All Reviews (<?php echo count($reviews); ?>)</h5></div>
                            <div class="card-body p-4">
                                <?php if(count($reviews) > 0): ?>
                                    <?php foreach($reviews as $review): ?>
                                    <div class="review-item p-3 mb-3 bg-white rounded shadow-sm <?php echo $review['status']; ?>">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1"><?php echo htmlspecialchars($review['student_name']); ?></h6>
                                                <div class="star-rating mb-2">
                                                    <?php for($i=1;$i<=5;$i++): ?>
                                                        <i class="fas fa-star<?php echo $i <= $review['rating'] ? '' : '-o'; ?>"></i>
                                                    <?php endfor; ?>
                                                </div>
                                                <span class="status-badge status-<?php echo $review['status']; ?>">
                                                    <?php echo ucfirst($review['status']); ?>
                                                </span>
                                            </div>
                                            <div class="btn-group">
                                                <?php if($review['status'] == 'pending'): ?>
                                                    <a href="?approve=<?php echo $review['id']; ?>" class="btn btn-success btn-sm" onclick="return confirm('Approve this review?')"><i class="fas fa-check"></i></a>
                                                    <a href="?reject=<?php echo $review['id']; ?>" class="btn btn-warning btn-sm" onclick="return confirm('Reject this review?')"><i class="fas fa-times"></i></a>
                                                <?php endif; ?>
                                                <a href="?delete=<?php echo $review['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this review?')"><i class="fas fa-trash"></i></a>
                                            </div>
                                        </div>
                                        <p class="mt-2 mb-1"><?php echo htmlspecialchars($review['review_text']); ?></p>
                                        <small class="text-muted"><i class="fas fa-calendar-alt"></i> <?php echo $review['date_posted']; ?></small>
                                    </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="text-center py-5"><i class="fas fa-star fa-3x text-muted mb-3 d-block"></i><p class="text-muted">No reviews yet</p></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>document.getElementById('sidebarToggle')?.addEventListener('click', function() { document.getElementById('sidebar').classList.toggle('active'); });</script>
</body>
</html>