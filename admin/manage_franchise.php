<?php
require_once '../config/database.php';
if(!isset($_SESSION['admin_id'])) header('Location: index.php');

if(isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM franchise_enquiries WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: manage_franchise.php');
    exit();
}

$enquiries = $pdo->query("SELECT * FROM franchise_enquiries ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Franchise - H&B Admin</title>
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
        .table-card { background: white; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); overflow: hidden; margin-bottom: 30px; }
        .card-header-custom { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 20px 25px; }
        .card-header-custom h5 { margin: 0; color: white; font-weight: 600; }
        .top-bar { background: white; border-radius: 15px; padding: 15px 25px; margin-bottom: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .enquiry-row { transition: all 0.3s ease; border-left: 3px solid transparent; }
        .enquiry-row:hover { background: #f8f9fa; border-left-color: #f5576c; transform: translateX(5px); }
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
                    <a class="nav-link" href="manage_branches.php"><i class="fas fa-store"></i> Branches</a>
                    <a class="nav-link active" href="manage_franchise.php"><i class="fas fa-handshake"></i> Franchise</a>
                    <a class="nav-link" href="manage_contacts.php"><i class="fas fa-envelope"></i> Contacts</a>
                    <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </nav>
            </div>
            
            <div class="col-md-9 col-lg-10 ms-auto main-content">
                <div class="top-bar d-flex justify-content-between align-items-center">
                    <div><button class="btn btn-outline-primary d-md-none" id="sidebarToggle"><i class="fas fa-bars"></i></button><h4 class="d-inline-block ms-3 mb-0">Franchise Enquiries</h4></div>
                    <div><i class="fas fa-user-circle fa-2x text-primary"></i><span class="ms-2"><?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?></span></div>
                </div>
                
                <div class="table-card">
                    <div class="card-header-custom"><h5><i class="fas fa-handshake"></i> All Applications (<?php echo count($enquiries); ?>)</h5></div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light"><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>City</th><th>Message</th><th>Date</th><th>Action</th></tr></thead>
                                <tbody>
                                    <?php if(count($enquiries) > 0): ?>
                                        <?php foreach($enquiries as $enq): ?>
                                        <tr class="enquiry-row">
                                            <td><?php echo $enq['id']; ?></td>
                                            <td><strong><?php echo htmlspecialchars($enq['name']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($enq['email']); ?></td>
                                            <td><?php echo $enq['phone']; ?></td>
                                            <td><span class="badge bg-info"><?php echo htmlspecialchars($enq['city']); ?></span></td>
                                            <td><?php echo htmlspecialchars(substr($enq['message'], 0, 40)); ?>...</td>
                                            <td><small><?php echo date('d M Y', strtotime($enq['submitted_at'])); ?></small></td>
                                            <td><a href="?delete=<?php echo $enq['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this enquiry?')"><i class="fas fa-trash"></i></a></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="8" class="text-center py-5"><i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i><p class="text-muted">No franchise enquiries yet</p></td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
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