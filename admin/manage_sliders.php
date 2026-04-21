<?php
require_once '../config/database.php';
if(!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit();
}

// Handle POST requests
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_slider'])) {
    $target_dir = "../uploads/sliders/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    $file_name = time() . "_" . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $file_name;
    
    if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $stmt = $pdo->prepare("INSERT INTO sliders (image, title, subtitle, active) VALUES (?, ?, ?, ?)");
        $stmt->execute([$target_file, $_POST['title'], $_POST['subtitle'], isset($_POST['active']) ? 1 : 0]);
        $success = "Slider added successfully!";
    }
}

// Handle delete
if(isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM sliders WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: manage_sliders.php');
    exit();
}

// Handle toggle active status
if(isset($_GET['toggle'])) {
    $stmt = $pdo->prepare("UPDATE sliders SET active = NOT active WHERE id = ?");
    $stmt->execute([$_GET['toggle']]);
    header('Location: manage_sliders.php');
    exit();
}

// Get all sliders
$sliders = $pdo->query("SELECT * FROM sliders ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Sliders - H&B Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            overflow-x: hidden;
        }

        /* Sidebar Styles */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            transition: all 0.4s ease;
            box-shadow: 2px 0 20px rgba(0,0,0,0.1);
        }

        .sidebar .brand {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            margin: 5px 15px;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .sidebar .nav-link:hover {
            color: white;
            transform: translateX(5px);
            background: rgba(255,255,255,0.1);
        }

        .sidebar .nav-link i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
        }

        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.2);
            color: white;
        }

        /* Main Content */
        .main-content {
            padding: 20px 30px;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Cards */
        .form-card, .table-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            overflow: hidden;
            margin-bottom: 30px;
        }

        .form-card:hover, .table-card:hover {
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .card-header-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px 25px;
            border-bottom: none;
        }

        .card-header-custom h5 {
            margin: 0;
            color: white;
            font-weight: 600;
        }

        .card-header-custom i {
            margin-right: 10px;
        }

        /* Form Controls */
        .form-control, .form-select {
            border-radius: 12px;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102,126,234,0.25);
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px 25px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102,126,234,0.4);
        }

        /* Table Styles */
        .table-custom {
            margin-bottom: 0;
        }

        .table-custom thead th {
            background: #f8f9fa;
            border-bottom: 2px solid #e0e0e0;
            padding: 15px;
            font-weight: 600;
            color: #333;
        }

        .table-custom tbody td {
            padding: 15px;
            vertical-align: middle;
        }

        .slider-image {
            width: 80px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
        }

        /* Badge Styles */
        .badge-active {
            background: linear-gradient(135deg, #43e97b, #38f9d7);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .badge-inactive {
            background: linear-gradient(135deg, #f093fb, #f5576c);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        /* Button Actions */
        .btn-action {
            padding: 6px 12px;
            border-radius: 8px;
            margin: 0 3px;
            transition: all 0.3s ease;
        }

        .btn-action:hover {
            transform: scale(1.05);
        }

        /* Top Bar */
        .top-bar {
            background: white;
            border-radius: 15px;
            padding: 15px 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -280px;
                top: 0;
                width: 280px;
                z-index: 1000;
                transition: left 0.3s ease;
            }
            .sidebar.active {
                left: 0;
            }
            .main-content {
                padding: 15px;
            }
        }

        /* Alert Animation */
        .alert {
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
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0 sidebar" id="sidebar">
                <div class="brand text-center">
                    <i class="fas fa-laptop-code fa-2x text-white mb-2"></i>
                    <h4 class="text-white mb-0">H&B Admin</h4>
                    <small class="text-white-50">Panel</small>
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link" href="dashboard.php">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <a class="nav-link active" href="manage_sliders.php">
                        <i class="fas fa-images"></i> Sliders
                    </a>
                    <a class="nav-link" href="manage_courses.php">
                        <i class="fas fa-book"></i> Courses
                    </a>
                    <a class="nav-link" href="manage_trainers.php">
                        <i class="fas fa-chalkboard-user"></i> Trainers
                    </a>
                    <a class="nav-link" href="manage_reviews.php">
                        <i class="fas fa-star"></i> Reviews
                    </a>
                    <a class="nav-link" href="manage_placement.php">
                        <i class="fas fa-briefcase"></i> Placement
                    </a>
                    <a class="nav-link" href="manage_recruiters.php">
                        <i class="fas fa-building"></i> Recruiters
                    </a>
                    <a class="nav-link" href="manage_branches.php">
                        <i class="fas fa-store"></i> Branches
                    </a>
                    <a class="nav-link" href="manage_franchise.php">
                        <i class="fas fa-handshake"></i> Franchise
                    </a>
                    <a class="nav-link" href="manage_contacts.php">
                        <i class="fas fa-envelope"></i> Contacts
                    </a>
                    <a class="nav-link" href="logout.php">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </nav>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 ms-auto main-content">
                <!-- Top Bar -->
                <div class="top-bar d-flex justify-content-between align-items-center">
                    <div>
                        <button class="btn btn-outline-primary d-md-none" id="sidebarToggle">
                            <i class="fas fa-bars"></i>
                        </button>
                        <h4 class="d-inline-block ms-3 mb-0">Manage Sliders</h4>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="ms-3">
                            <i class="fas fa-user-circle fa-2x text-primary"></i>
                            <span class="ms-2"><?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?></span>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <!-- Add Slider Form -->
                    <div class="col-lg-5 mb-4">
                        <div class="form-card">
                            <div class="card-header-custom">
                                <h5><i class="fas fa-plus-circle"></i> Add New Slider</h5>
                            </div>
                            <div class="card-body p-4">
                                <?php if(isset($success)): ?>
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        <i class="fas fa-check-circle me-2"></i> <?php echo $success; ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                <?php endif; ?>
                                
                                <form method="POST" enctype="multipart/form-data">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">
                                            <i class="fas fa-heading text-primary"></i> Title
                                        </label>
                                        <input type="text" name="title" class="form-control" placeholder="Enter slider title" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">
                                            <i class="fas fa-align-left text-primary"></i> Subtitle
                                        </label>
                                        <textarea name="subtitle" class="form-control" rows="3" placeholder="Enter slider description"></textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">
                                            <i class="fas fa-image text-primary"></i> Slider Image
                                        </label>
                                        <input type="file" name="image" class="form-control" accept="image/*" required>
                                        <small class="text-muted">Recommended size: 1920x1080px</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input type="checkbox" name="active" class="form-check-input" id="activeCheck" checked>
                                            <label class="form-check-label" for="activeCheck">
                                                <i class="fas fa-toggle-on text-success"></i> Active (Show on website)
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <button type="submit" name="add_slider" class="btn btn-primary-custom w-100">
                                        <i class="fas fa-save me-2"></i> Add Slider
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sliders List -->
                    <div class="col-lg-7 mb-4">
                        <div class="table-card">
                            <div class="card-header-custom" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
                                <h5><i class="fas fa-list"></i> All Sliders</h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-custom">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Image</th>
                                                <th>Title</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if(count($sliders) > 0): ?>
                                                <?php foreach($sliders as $slider): ?>
                                                <tr>
                                                    <td><?php echo $slider['id']; ?></td>
                                                    <td>
                                                        <img src="<?php echo $slider['image']; ?>" class="slider-image" alt="Slider">
                                                    </td>
                                                    <td>
                                                        <strong><?php echo htmlspecialchars($slider['title']); ?></strong>
                                                        <br>
                                                        <small class="text-muted"><?php echo htmlspecialchars(substr($slider['subtitle'], 0, 50)); ?></small>
                                                    </td>
                                                    <td>
                                                        <span class="badge <?php echo $slider['active'] ? 'badge-active' : 'badge-inactive'; ?>">
                                                            <i class="fas fa-<?php echo $slider['active'] ? 'check-circle' : 'times-circle'; ?>"></i>
                                                            <?php echo $slider['active'] ? 'Active' : 'Inactive'; ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <a href="?toggle=<?php echo $slider['id']; ?>" class="btn btn-action btn-<?php echo $slider['active'] ? 'warning' : 'success'; ?>" 
                                                           title="<?php echo $slider['active'] ? 'Deactivate' : 'Activate'; ?>">
                                                            <i class="fas fa-<?php echo $slider['active'] ? 'eye-slash' : 'eye'; ?>"></i>
                                                        </a>
                                                        <a href="?delete=<?php echo $slider['id']; ?>" class="btn btn-action btn-danger" 
                                                           onclick="return confirm('Are you sure you want to delete this slider?')" title="Delete">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="5" class="text-center py-5">
                                                        <i class="fas fa-images fa-3x text-muted mb-3 d-block"></i>
                                                        <p class="text-muted">No sliders found. Add your first slider!</p>
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar Toggle for Mobile
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
        
        // Auto-hide sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('sidebarToggle');
            if(window.innerWidth < 768 && sidebar?.classList.contains('active')) {
                if(!sidebar.contains(event.target) && !toggleBtn?.contains(event.target)) {
                    sidebar.classList.remove('active');
                }
            }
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