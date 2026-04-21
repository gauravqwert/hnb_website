<?php
require_once '../config/database.php';

// Check if user is logged in - FIXED: redirect to login if NOT logged in
if(!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit();
}

// Get all counts for dashboard
$counts = [
    'courses' => $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn(),
    'trainers' => $pdo->query("SELECT COUNT(*) FROM trainers")->fetchColumn(),
    'reviews' => $pdo->query("SELECT COUNT(*) FROM reviews")->fetchColumn(),
    'placement' => $pdo->query("SELECT COUNT(*) FROM placement_images")->fetchColumn(),
    'recruiters' => $pdo->query("SELECT COUNT(*) FROM recruiter_images")->fetchColumn(),
    'branches' => $pdo->query("SELECT COUNT(*) FROM branches")->fetchColumn(),
    'franchise' => $pdo->query("SELECT COUNT(*) FROM franchise_enquiries")->fetchColumn(),
    'messages' => $pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn(),
    'sliders' => $pdo->query("SELECT COUNT(*) FROM sliders")->fetchColumn()
];

// Get recent activities
$recent_courses = $pdo->query("SELECT * FROM courses ORDER BY id DESC LIMIT 5")->fetchAll();
$recent_franchise = $pdo->query("SELECT * FROM franchise_enquiries ORDER BY id DESC LIMIT 5")->fetchAll();
$recent_messages = $pdo->query("SELECT * FROM contact_messages ORDER BY id DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - H&B Education</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

        /* Stats Cards */
        .stats-card {
            border: none;
            border-radius: 20px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            overflow: hidden;
            cursor: pointer;
        }

        .stats-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .stats-card .card-body {
            padding: 25px;
            position: relative;
        }

        .stats-card .stat-icon {
            position: absolute;
            right: 20px;
            bottom: 20px;
            font-size: 3rem;
            opacity: 0.2;
        }

        .stats-card h3 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        /* Chart Container */
        .chart-container {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }

        .chart-container:hover {
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        /* Activity List */
        .activity-list {
            max-height: 350px;
            overflow-y: auto;
        }

        .activity-item {
            padding: 15px;
            border-left: 3px solid;
            margin-bottom: 10px;
            background: white;
            border-radius: 12px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .activity-item:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        /* Top Bar */
        .top-bar {
            background: white;
            border-radius: 15px;
            padding: 15px 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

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
                    <small class="text-white-50">Dashboard</small>
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link active" href="dashboard.php">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <a class="nav-link" href="manage_sliders.php">
                        <i class="fas fa-images"></i> Sliders
                        <span class="badge bg-warning float-end"><?php echo $counts['sliders']; ?></span>
                    </a>
                    <a class="nav-link" href="manage_courses.php">
                        <i class="fas fa-book"></i> Courses
                        <span class="badge bg-info float-end"><?php echo $counts['courses']; ?></span>
                    </a>
                    <a class="nav-link" href="manage_trainers.php">
                        <i class="fas fa-chalkboard-user"></i> Trainers
                        <span class="badge bg-success float-end"><?php echo $counts['trainers']; ?></span>
                    </a>
                    <a class="nav-link" href="manage_reviews.php">
                        <i class="fas fa-star"></i> Reviews
                        <span class="badge bg-warning float-end"><?php echo $counts['reviews']; ?></span>
                    </a>
                    <a class="nav-link" href="manage_placement.php">
                        <i class="fas fa-briefcase"></i> Placement
                        <span class="badge bg-primary float-end"><?php echo $counts['placement']; ?></span>
                    </a>
                    <a class="nav-link" href="manage_recruiters.php">
                        <i class="fas fa-building"></i> Recruiters
                        <span class="badge bg-secondary float-end"><?php echo $counts['recruiters']; ?></span>
                    </a>
                    <a class="nav-link" href="manage_branches.php">
                        <i class="fas fa-store"></i> Branches
                        <span class="badge bg-danger float-end"><?php echo $counts['branches']; ?></span>
                    </a>
                    <a class="nav-link" href="manage_franchise.php">
                        <i class="fas fa-handshake"></i> Franchise
                        <span class="badge bg-purple float-end"><?php echo $counts['franchise']; ?></span>
                    </a>
                    <a class="nav-link" href="manage_contacts.php">
                        <i class="fas fa-envelope"></i> Messages
                        <span class="badge bg-pink float-end"><?php echo $counts['messages']; ?></span>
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
                        <h4 class="d-inline-block ms-3 mb-0">Welcome back, <?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?>!</h4>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="dropdown">
                            <button class="btn btn-link text-dark dropdown-toggle" data-bs-toggle="dropdown">
                                <i class="fas fa-bell"></i>
                                <span class="badge bg-danger rounded-pill"><?php echo $counts['franchise'] + $counts['messages']; ?></span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <h6 class="dropdown-header">Notifications</h6>
                                <a class="dropdown-item" href="manage_franchise.php">
                                    <?php echo $counts['franchise']; ?> new franchise applications
                                </a>
                                <a class="dropdown-item" href="manage_contacts.php">
                                    <?php echo $counts['messages']; ?> new contact messages
                                </a>
                            </div>
                        </div>
                        <div class="ms-3">
                            <i class="fas fa-user-circle fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="stats-card text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <div class="card-body">
                                <i class="fas fa-book stat-icon"></i>
                                <h3><?php echo $counts['courses']; ?></h3>
                                <p class="mb-0">Total Courses</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stats-card text-white" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                            <div class="card-body">
                                <i class="fas fa-users stat-icon"></i>
                                <h3><?php echo $counts['trainers']; ?></h3>
                                <p class="mb-0">Expert Trainers</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stats-card text-white" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                            <div class="card-body">
                                <i class="fas fa-star stat-icon"></i>
                                <h3><?php echo $counts['reviews']; ?></h3>
                                <p class="mb-0">Happy Reviews</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stats-card text-white" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                            <div class="card-body">
                                <i class="fas fa-briefcase stat-icon"></i>
                                <h3><?php echo $counts['placement']; ?></h3>
                                <p class="mb-0">Placements</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Charts Section -->
                <div class="row mb-4">
                    <div class="col-lg-8 mb-4">
                        <div class="chart-container">
                            <h5 class="mb-3"><i class="fas fa-chart-line text-primary"></i> Website Analytics</h5>
                            <canvas id="analyticsChart" height="250"></canvas>
                        </div>
                    </div>
                    <div class="col-lg-4 mb-4">
                        <div class="chart-container">
                            <h5 class="mb-3"><i class="fas fa-chart-pie text-primary"></i> Content Distribution</h5>
                            <canvas id="distributionChart" height="250"></canvas>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Activity Section -->
                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="chart-container">
                            <h5 class="mb-3">
                                <i class="fas fa-graduation-cap text-primary"></i> Recently Added Courses
                                <a href="manage_courses.php" class="btn btn-sm btn-outline-primary float-end">View All</a>
                            </h5>
                            <div class="activity-list">
                                <?php foreach($recent_courses as $course): ?>
                                <div class="activity-item" style="border-left-color: #667eea;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong><?php echo htmlspecialchars($course['title']); ?></strong>
                                            <br>
                                            <small class="text-muted">
                                                <i class="far fa-clock"></i> Added recently
                                            </small>
                                        </div>
                                        <i class="fas fa-arrow-right text-primary"></i>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                                <?php if(empty($recent_courses)): ?>
                                <p class="text-muted text-center">No courses added yet</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6 mb-4">
                        <div class="chart-container">
                            <h5 class="mb-3">
                                <i class="fas fa-envelope text-warning"></i> Recent Enquiries
                                <a href="manage_franchise.php" class="btn btn-sm btn-outline-primary float-end">View All</a>
                            </h5>
                            <div class="activity-list">
                                <?php foreach($recent_franchise as $enquiry): ?>
                                <div class="activity-item" style="border-left-color: #f5576c;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong><?php echo htmlspecialchars($enquiry['name']); ?></strong>
                                            <br>
                                            <small class="text-muted">
                                                <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($enquiry['city']); ?>
                                            </small>
                                        </div>
                                        <span class="badge bg-warning">New</span>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                                <?php if(empty($recent_franchise)): ?>
                                <p class="text-muted text-center">No enquiries yet</p>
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
        // Sidebar Toggle for Mobile
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
        
        // Analytics Chart
        const ctx1 = document.getElementById('analyticsChart')?.getContext('2d');
        if(ctx1) {
            new Chart(ctx1, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                    datasets: [{
                        label: 'Website Visits',
                        data: [1200, 1900, 1700, 2100, 2500, 2800, 3200, 3500, 3800, 4200, 4500, 5000],
                        borderColor: '#667eea',
                        backgroundColor: 'rgba(102, 126, 234, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
                    }, {
                        label: 'Enquiries',
                        data: [300, 450, 420, 580, 650, 720, 800, 850, 900, 980, 1050, 1200],
                        borderColor: '#f5576c',
                        backgroundColor: 'rgba(245, 87, 108, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true
                }
            });
        }
        
        // Distribution Chart
        const ctx2 = document.getElementById('distributionChart')?.getContext('2d');
        if(ctx2) {
            new Chart(ctx2, {
                type: 'doughnut',
                data: {
                    labels: ['Courses', 'Trainers', 'Placements', 'Reviews'],
                    datasets: [{
                        data: [
                            <?php echo $counts['courses']; ?>,
                            <?php echo $counts['trainers']; ?>,
                            <?php echo $counts['placement']; ?>,
                            <?php echo $counts['reviews']; ?>
                        ],
                        backgroundColor: ['#667eea', '#f093fb', '#4facfe', '#43e97b'],
                        borderWidth: 0,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true
                }
            });
        }
    </script>
</body>
</html>