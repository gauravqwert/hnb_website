<?php
require_once '../config/database.php';
if(!isset($_SESSION['admin_id'])) header('Location: index.php');

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_recruiter'])) {
    $target_dir = "../uploads/recruiters/";
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
    $file_name = time() . "_" . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $file_name;
    
    if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $stmt = $pdo->prepare("INSERT INTO recruiter_images (image, company_name) VALUES (?, ?)");
        $stmt->execute([$target_file, $_POST['company_name']]);
        $success = "Recruiter added successfully!";
    }
}

if(isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM recruiter_images WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: manage_recruiters.php');
    exit();
}

$recruiters = $pdo->query("SELECT * FROM recruiter_images ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Recruiters - H&B Admin</title>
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
        .form-card, .gallery-card { background: white; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); overflow: hidden; margin-bottom: 30px; }
        .card-header-custom { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 20px 25px; }
        .card-header-custom h5 { margin: 0; color: white; font-weight: 600; }
        .form-control { border-radius: 12px; padding: 12px 15px; border: 2px solid #e0e0e0; transition: all 0.3s ease; }
        .form-control:focus { border-color: #667eea; box-shadow: 0 0 0 0.2rem rgba(102,126,234,0.25); }
        .btn-primary-custom { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; padding: 12px 25px; border-radius: 12px; font-weight: 600; transition: all 0.3s ease; }
        .btn-primary-custom:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102,126,234,0.4); }
        .top-bar { background: white; border-radius: 15px; padding: 15px 25px; margin-bottom: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .recruiter-item { transition: all 0.3s ease; }
        .recruiter-item:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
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
                    <a class="nav-link" href="manage_reviews.php"><i class="fas fa-star"></i> Reviews</a>
                    <a class="nav-link" href="manage_placement.php"><i class="fas fa-briefcase"></i> Placement</a>
                    <a class="nav-link active" href="manage_recruiters.php"><i class="fas fa-building"></i> Recruiters</a>
                    <a class="nav-link" href="manage_branches.php"><i class="fas fa-store"></i> Branches</a>
                    <a class="nav-link" href="manage_franchise.php"><i class="fas fa-handshake"></i> Franchise</a>
                    <a class="nav-link" href="manage_contacts.php"><i class="fas fa-envelope"></i> Contacts</a>
                    <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </nav>
            </div>
            
            <div class="col-md-9 col-lg-10 ms-auto main-content">
                <div class="top-bar d-flex justify-content-between align-items-center">
                    <div><button class="btn btn-outline-primary d-md-none" id="sidebarToggle"><i class="fas fa-bars"></i></button><h4 class="d-inline-block ms-3 mb-0">Manage Recruiters</h4></div>
                    <div><i class="fas fa-user-circle fa-2x text-primary"></i><span class="ms-2"><?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?></span></div>
                </div>
                
                <div class="row">
                    <div class="col-lg-4 mb-4">
                        <div class="form-card">
                            <div class="card-header-custom"><h5><i class="fas fa-plus-circle"></i> Add Recruiter</h5></div>
                            <div class="card-body p-4">
                                <?php if(isset($success)): ?><div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle me-2"></i> <?php echo $success; ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
                                <form method="POST" enctype="multipart/form-data">
                                    <div class="mb-3"><label class="form-label fw-semibold"><i class="fas fa-building text-primary"></i> Company Name</label><input type="text" name="company_name" class="form-control" required></div>
                                    <div class="mb-3"><label class="form-label fw-semibold"><i class="fas fa-image text-primary"></i> Company Logo</label><input type="file" name="image" class="form-control" accept="image/*" required></div>
                                    <button type="submit" name="add_recruiter" class="btn btn-primary-custom w-100"><i class="fas fa-save me-2"></i> Add Recruiter</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-8 mb-4">
                        <div class="gallery-card">
                            <div class="card-header-custom" style="background: linear-gradient(135deg, #4facfe, #00f2fe);"><h5><i class="fas fa-building"></i> Recruiters (<?php echo count($recruiters); ?>)</h5></div>
                            <div class="card-body p-4">
                                <div class="row">
                                    <?php if(count($recruiters) > 0): ?>
                                        <?php foreach($recruiters as $recruiter): ?>
                                        <div class="col-md-3 mb-3">
                                            <div class="recruiter-item card h-100 text-center">
                                                <img src="<?php echo $recruiter['image']; ?>" class="card-img-top" style="height: 100px; object-fit: contain; padding: 15px;">
                                                <div class="card-body">
                                                    <p class="card-text small fw-bold"><?php echo htmlspecialchars($recruiter['company_name']); ?></p>
                                                    <a href="?delete=<?php echo $recruiter['id']; ?>" class="btn btn-danger btn-sm w-100" onclick="return confirm('Delete this recruiter?')"><i class="fas fa-trash"></i> Delete</a>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="col-12 text-center py-5"><i class="fas fa-building fa-3x text-muted mb-3 d-block"></i><p class="text-muted">No recruiters added yet</p></div>
                                    <?php endif; ?>
                                </div>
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