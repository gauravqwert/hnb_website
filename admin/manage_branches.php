<?php
require_once '../config/database.php';
if(!isset($_SESSION['admin_id'])) header('Location: index.php');

// Function to convert stored path to browser-accessible path
function getImageUrl($path) {
    if(empty($path)) {
        return '';
    }
    return str_replace('../', '../', $path);
}

// Handle Add Branch
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_branch'])) {
    $target_dir = "../uploads/branches/";
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
    $file_name = time() . "_" . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $file_name;
    
    if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $stmt = $pdo->prepare("INSERT INTO branches (branch_name, address, image, phone, email, latitude, longitude) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$_POST['branch_name'], $_POST['address'], $target_file, $_POST['phone'], $_POST['email'], $_POST['latitude'], $_POST['longitude']]);
        $success = "Branch added successfully!";
        header('Location: manage_branches.php');
        exit();
    }
}

// Handle Edit Branch
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_branch'])) {
    $branch_id = $_POST['branch_id'];
    $branch_name = $_POST['branch_name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    
    // Check if new image is uploaded
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0 && !empty($_FILES['image']['name'])) {
        $target_dir = "../uploads/branches/";
        if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
        $file_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $file_name;
        
        if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // Delete old image
            $stmt = $pdo->prepare("SELECT image FROM branches WHERE id = ?");
            $stmt->execute([$branch_id]);
            $old_branch = $stmt->fetch();
            if($old_branch && !empty($old_branch['image']) && file_exists($old_branch['image'])) {
                unlink($old_branch['image']);
            }
            
            // Update with new image
            $stmt = $pdo->prepare("UPDATE branches SET branch_name = ?, address = ?, image = ?, phone = ?, email = ?, latitude = ?, longitude = ? WHERE id = ?");
            $stmt->execute([$branch_name, $address, $target_file, $phone, $email, $latitude, $longitude, $branch_id]);
            $success = "Branch updated successfully!";
        }
    } else {
        // Update without changing image
        $stmt = $pdo->prepare("UPDATE branches SET branch_name = ?, address = ?, phone = ?, email = ?, latitude = ?, longitude = ? WHERE id = ?");
        $stmt->execute([$branch_name, $address, $phone, $email, $latitude, $longitude, $branch_id]);
        $success = "Branch updated successfully!";
    }
    header('Location: manage_branches.php');
    exit();
}

// Handle Delete
if(isset($_GET['delete'])) {
    // Get image path before deleting
    $stmt = $pdo->prepare("SELECT image FROM branches WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    $branch = $stmt->fetch();
    if($branch && !empty($branch['image']) && file_exists($branch['image'])) {
        unlink($branch['image']);
    }
    
    $stmt = $pdo->prepare("DELETE FROM branches WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: manage_branches.php');
    exit();
}

// Get branch for editing
$edit_branch = null;
if(isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM branches WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_branch = $stmt->fetch();
}

$branches = $pdo->query("SELECT * FROM branches ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Branches - H&B Admin</title>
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
        .form-card, .table-card { background: white; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); overflow: hidden; margin-bottom: 30px; }
        .card-header-custom { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 20px 25px; }
        .card-header-custom h5 { margin: 0; color: white; font-weight: 600; }
        .form-control, .form-select { border-radius: 12px; padding: 12px 15px; border: 2px solid #e0e0e0; transition: all 0.3s ease; }
        .form-control:focus { border-color: #667eea; box-shadow: 0 0 0 0.2rem rgba(102,126,234,0.25); }
        .btn-primary-custom { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; padding: 12px 25px; border-radius: 12px; font-weight: 600; transition: all 0.3s ease; }
        .btn-primary-custom:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102,126,234,0.4); }
        .btn-secondary-custom { background: #6c757d; border: none; padding: 12px 25px; border-radius: 12px; font-weight: 600; transition: all 0.3s ease; color: white; text-decoration: none; display: inline-block; text-align: center; }
        .btn-secondary-custom:hover { background: #5a6268; transform: translateY(-2px); }
        .top-bar { background: white; border-radius: 15px; padding: 15px 25px; margin-bottom: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .branch-card { border: 1px solid #e0e0e0; border-radius: 15px; padding: 15px; margin-bottom: 15px; transition: all 0.3s ease; background: white; }
        .branch-card:hover { transform: translateX(5px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); border-color: #667eea; }
        .branch-image { width: 80px; height: 80px; object-fit: cover; border-radius: 10px; }
        .current-image { margin-top: 10px; text-align: center; }
        .current-image img { border-radius: 10px; border: 2px solid #e0e0e0; padding: 3px; width: 100px; height: 80px; object-fit: cover; }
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
                    <a class="nav-link" href="manage_recruiters.php"><i class="fas fa-building"></i> Recruiters</a>
                    <a class="nav-link active" href="manage_branches.php"><i class="fas fa-store"></i> Branches</a>
                    <a class="nav-link" href="manage_franchise.php"><i class="fas fa-handshake"></i> Franchise</a>
                    <a class="nav-link" href="manage_contacts.php"><i class="fas fa-envelope"></i> Contacts</a>
                    <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </nav>
            </div>
            
            <div class="col-md-9 col-lg-10 ms-auto main-content">
                <div class="top-bar d-flex justify-content-between align-items-center">
                    <div><button class="btn btn-outline-primary d-md-none" id="sidebarToggle"><i class="fas fa-bars"></i></button><h4 class="d-inline-block ms-3 mb-0">Manage Branches</h4></div>
                    <div><i class="fas fa-user-circle fa-2x text-primary"></i><span class="ms-2"><?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?></span></div>
                </div>
                
                <div class="row">
                    <div class="col-lg-5 mb-4">
                        <div class="form-card">
                            <div class="card-header-custom">
                                <h5><i class="fas fa-<?php echo $edit_branch ? 'edit' : 'plus-circle'; ?>"></i> <?php echo $edit_branch ? 'Edit Branch' : 'Add New Branch'; ?></h5>
                            </div>
                            <div class="card-body p-4">
                                <?php if(isset($success) && !$edit_branch): ?>
                                    <div class="alert alert-success alert-dismissible fade show">
                                        <i class="fas fa-check-circle me-2"></i> <?php echo $success; ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                <?php endif; ?>
                                
                                <form method="POST" enctype="multipart/form-data" action="">
                                    <?php if($edit_branch): ?>
                                        <input type="hidden" name="branch_id" value="<?php echo $edit_branch['id']; ?>">
                                        <input type="hidden" name="edit_branch" value="1">
                                    <?php endif; ?>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold"><i class="fas fa-store text-primary"></i> Branch Name</label>
                                        <input type="text" name="branch_name" class="form-control" value="<?php echo $edit_branch ? htmlspecialchars($edit_branch['branch_name']) : ''; ?>" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold"><i class="fas fa-map-marker-alt text-primary"></i> Address</label>
                                        <textarea name="address" class="form-control" rows="2" required><?php echo $edit_branch ? htmlspecialchars($edit_branch['address']) : ''; ?></textarea>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold"><i class="fas fa-phone text-primary"></i> Phone</label>
                                            <input type="text" name="phone" class="form-control" value="<?php echo $edit_branch ? htmlspecialchars($edit_branch['phone']) : ''; ?>">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold"><i class="fas fa-envelope text-primary"></i> Email</label>
                                            <input type="email" name="email" class="form-control" value="<?php echo $edit_branch ? htmlspecialchars($edit_branch['email']) : ''; ?>">
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold"><i class="fas fa-latitude text-primary"></i> Latitude</label>
                                            <input type="text" name="latitude" class="form-control" placeholder="23.2156" value="<?php echo $edit_branch ? htmlspecialchars($edit_branch['latitude']) : ''; ?>">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold"><i class="fas fa-longitude-alt text-primary"></i> Longitude</label>
                                            <input type="text" name="longitude" class="form-control" placeholder="72.6369" value="<?php echo $edit_branch ? htmlspecialchars($edit_branch['longitude']) : ''; ?>">
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold"><i class="fas fa-image text-primary"></i> Branch Image</label>
                                        <input type="file" name="image" class="form-control" accept="image/*" <?php echo !$edit_branch ? 'required' : ''; ?>>
                                        <?php if($edit_branch && !empty($edit_branch['image'])): ?>
                                            <div class="current-image mt-3">
                                                <small class="text-muted fw-semibold">Current Image:</small>
                                                <div class="mt-2">
                                                    <img src="<?php echo getImageUrl($edit_branch['image']); ?>" alt="Current Branch Image" onerror="this.src='https://via.placeholder.com/100x80?text=No+Image'">
                                                </div>
                                                <small class="text-muted mt-2 d-block">Leave empty to keep current image</small>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <button type="submit" name="<?php echo $edit_branch ? 'edit_branch' : 'add_branch'; ?>" class="btn btn-primary-custom w-100">
                                        <i class="fas fa-save me-2"></i> <?php echo $edit_branch ? 'Update Branch' : 'Add Branch'; ?>
                                    </button>
                                    
                                    <?php if($edit_branch): ?>
                                        <a href="manage_branches.php" class="btn btn-secondary-custom w-100 mt-2">
                                            <i class="fas fa-times me-2"></i> Cancel Edit
                                        </a>
                                    <?php endif; ?>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-7 mb-4">
                        <div class="table-card">
                            <div class="card-header-custom" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
                                <h5><i class="fas fa-list"></i> All Branches (<?php echo count($branches); ?>)</h5>
                            </div>
                            <div class="card-body p-4">
                                <?php if(count($branches) > 0): ?>
                                    <?php foreach($branches as $branch): ?>
                                    <div class="branch-card">
                                        <div class="row align-items-center">
                                            <div class="col-md-3">
                                                <?php 
                                                $imageUrl = getImageUrl($branch['image']);
                                                $fullImagePath = str_replace('../', '../', $branch['image']);
                                                if(!empty($branch['image']) && file_exists($fullImagePath)):
                                                ?>
                                                    <img src="<?php echo $imageUrl; ?>" class="branch-image" alt="<?php echo htmlspecialchars($branch['branch_name']); ?>">
                                                <?php else: ?>
                                                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #667eea, #764ba2); display: flex; align-items: center; justify-content: center; border-radius: 10px;">
                                                        <i class="fas fa-store fa-2x text-white"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="col-md-6">
                                                <h6 class="mb-1"><?php echo htmlspecialchars($branch['branch_name']); ?></h6>
                                                <small class="text-muted"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars(substr($branch['address'], 0, 60)); ?></small><br>
                                                <small><i class="fas fa-phone"></i> <?php echo $branch['phone']; ?></small>
                                            </div>
                                            <div class="col-md-3 text-end">
                                                <a href="?edit=<?php echo $branch['id']; ?>" class="btn btn-warning btn-sm mb-1">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <a href="?delete=<?php echo $branch['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this branch?')">
                                                    <i class="fas fa-trash"></i> Delete
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="text-center py-5">
                                        <i class="fas fa-store fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No branches found. Add your first branch!</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', function() { 
            document.getElementById('sidebar').classList.toggle('active'); 
        });
        
        // Auto-dismiss alerts after 3 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                setTimeout(function() {
                    bsAlert.close();
                }, 3000);
            });
        }, 100);
    </script>
</body>
</html>