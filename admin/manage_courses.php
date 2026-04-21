<?php
require_once '../config/database.php';
if(!isset($_SESSION['admin_id'])) header('Location: index.php');

// Handle Add/Edit Course
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['add_course'])) {
        $target_dir = "../uploads/courses/";
        if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
        $file_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $file_name;
        
        if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // Store chapters as JSON with subparts
            $chapters_data = [];
            if(isset($_POST['chapters']) && is_array($_POST['chapters'])) {
                foreach($_POST['chapters'] as $chapter_index => $chapter_title) {
                    if(!empty($chapter_title)) {
                        $subparts = [];
                        if(isset($_POST['subparts'][$chapter_index]) && is_array($_POST['subparts'][$chapter_index])) {
                            foreach($_POST['subparts'][$chapter_index] as $subpart) {
                                if(!empty($subpart)) {
                                    $subparts[] = trim($subpart);
                                }
                            }
                        }
                        $chapters_data[] = [
                            'title' => trim($chapter_title),
                            'subparts' => $subparts
                        ];
                    }
                }
            }
            
            $chapters_json = json_encode($chapters_data);
            $stmt = $pdo->prepare("INSERT INTO courses (title, description, duration, image, chapters) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$_POST['title'], $_POST['description'], $_POST['duration'], $target_file, $chapters_json]);
            $success = "Course added successfully!";
        }
    }
    
    if(isset($_POST['edit_course'])) {
        $stmt = $pdo->prepare("UPDATE courses SET title = ?, description = ?, duration = ? WHERE id = ?");
        $stmt->execute([$_POST['title'], $_POST['description'], $_POST['duration'], $_POST['course_id']]);
        
        // Update chapters if provided
        if(isset($_POST['chapters']) && is_array($_POST['chapters'])) {
            $chapters_data = [];
            foreach($_POST['chapters'] as $chapter_index => $chapter_title) {
                if(!empty($chapter_title)) {
                    $subparts = [];
                    if(isset($_POST['subparts'][$chapter_index]) && is_array($_POST['subparts'][$chapter_index])) {
                        foreach($_POST['subparts'][$chapter_index] as $subpart) {
                            if(!empty($subpart)) {
                                $subparts[] = trim($subpart);
                            }
                        }
                    }
                    $chapters_data[] = [
                        'title' => trim($chapter_title),
                        'subparts' => $subparts
                    ];
                }
            }
            $chapters_json = json_encode($chapters_data);
            $stmt = $pdo->prepare("UPDATE courses SET chapters = ? WHERE id = ?");
            $stmt->execute([$chapters_json, $_POST['course_id']]);
        }
        
        $success = "Course updated successfully!";
    }
    
    if(isset($_POST['update_image'])) {
        $target_dir = "../uploads/courses/";
        $file_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $file_name;
        if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $stmt = $pdo->prepare("UPDATE courses SET image = ? WHERE id = ?");
            $stmt->execute([$target_file, $_POST['course_id']]);
            $success = "Course image updated successfully!";
        }
    }
}

// Handle Delete
if(isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM courses WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: manage_courses.php');
    exit();
}

$courses = $pdo->query("SELECT * FROM courses ORDER BY id DESC")->fetchAll();

// Get course for editing
$edit_course = null;
if(isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_course = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Courses - H&B Admin</title>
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
        .top-bar { background: white; border-radius: 15px; padding: 15px 25px; margin-bottom: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .course-card { border: 1px solid #e0e0e0; border-radius: 15px; padding: 15px; margin-bottom: 15px; transition: all 0.3s ease; background: white; }
        .course-card:hover { transform: translateX(5px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); border-color: #667eea; }
        .chapter-card { background: #f8f9fa; border-radius: 12px; padding: 15px; margin-bottom: 15px; border-left: 4px solid #667eea; }
        .subpart-item { background: white; border-radius: 8px; padding: 8px 12px; margin-bottom: 8px; display: flex; align-items: center; gap: 10px; }
        .btn-add { background: #28a745; color: white; border: none; padding: 5px 10px; border-radius: 5px; font-size: 12px; }
        .btn-remove { background: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 5px; font-size: 12px; }
        .btn-add-chapter { background: #17a2b8; color: white; border: none; padding: 8px 15px; border-radius: 8px; margin-top: 10px; }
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
                    <a class="nav-link active" href="manage_courses.php"><i class="fas fa-book"></i> Courses</a>
                    <a class="nav-link" href="manage_trainers.php"><i class="fas fa-chalkboard-user"></i> Trainers</a>
                    <a class="nav-link" href="manage_reviews.php"><i class="fas fa-star"></i> Reviews</a>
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
                    <div><button class="btn btn-outline-primary d-md-none" id="sidebarToggle"><i class="fas fa-bars"></i></button><h4 class="d-inline-block ms-3 mb-0">Manage Courses</h4></div>
                    <div><i class="fas fa-user-circle fa-2x text-primary"></i><span class="ms-2"><?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?></span></div>
                </div>
                
                <div class="row">
                    <div class="col-lg-12 mb-4">
                        <div class="form-card">
                            <div class="card-header-custom">
                                <h5><i class="fas fa-<?php echo $edit_course ? 'edit' : 'plus-circle'; ?>"></i> <?php echo $edit_course ? 'Edit Course' : 'Add New Course'; ?></h5>
                            </div>
                            <div class="card-body p-4">
                                <?php if(isset($success)): ?><div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle me-2"></i> <?php echo $success; ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
                                
                                <form method="POST" enctype="multipart/form-data" id="courseForm">
                                    <?php if($edit_course): ?>
                                        <input type="hidden" name="course_id" value="<?php echo $edit_course['id']; ?>">
                                        <input type="hidden" name="edit_course" value="1">
                                    <?php endif; ?>
                                    
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold"><i class="fas fa-heading text-primary"></i> Course Title</label>
                                                <input type="text" name="title" class="form-control" value="<?php echo $edit_course ? htmlspecialchars($edit_course['title']) : ''; ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold"><i class="fas fa-align-left text-primary"></i> Description</label>
                                                <textarea name="description" class="form-control" rows="3" required><?php echo $edit_course ? htmlspecialchars($edit_course['description']) : ''; ?></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold"><i class="fas fa-clock text-primary"></i> Course Duration</label>
                                                <input type="text" name="duration" class="form-control" placeholder="e.g., 3 Months, 6 Months, 1 Year" value="<?php echo $edit_course ? htmlspecialchars($edit_course['duration']) : '3-6 Months'; ?>" required>
                                                <small class="text-muted">Example: 3 Months, 6-12 Months, 1 Year</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold"><i class="fas fa-image text-primary"></i> Course Image</label>
                                                <?php if($edit_course && $edit_course['image']): ?>
                                                    <div class="mb-2">
                                                        <img src="<?php echo $edit_course['image']; ?>" style="height: 100px; object-fit: cover; border-radius: 10px;">
                                                    </div>
                                                <?php endif; ?>
                                                <input type="file" name="image" class="form-control" accept="image/*" <?php echo !$edit_course ? 'required' : ''; ?>>
                                                <?php if($edit_course): ?>
                                                    <small class="text-muted">Leave empty to keep current image</small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Chapters and Subparts Section -->
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold"><i class="fas fa-layer-group text-primary"></i> Course Curriculum (Chapters & Subparts)</label>
                                        <div id="chapters-container">
                                            <?php
                                            $chapters_data = [];
                                            if($edit_course && $edit_course['chapters']) {
                                                $chapters_data = json_decode($edit_course['chapters'], true);
                                            }
                                            
                                            if(empty($chapters_data)) {
                                                $chapters_data = [['title' => '', 'subparts' => ['']]];
                                            }
                                            
                                            foreach($chapters_data as $chapter_idx => $chapter):
                                            ?>
                                            <div class="chapter-card" data-chapter-index="<?php echo $chapter_idx; ?>">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h6 class="mb-0"><i class="fas fa-book-open text-primary"></i> Chapter <?php echo $chapter_idx + 1; ?></h6>
                                                    <button type="button" class="btn-remove-chapter btn btn-sm btn-danger" onclick="removeChapter(this)"><i class="fas fa-trash"></i> Remove Chapter</button>
                                                </div>
                                                <div class="mb-3">
                                                    <input type="text" name="chapters[<?php echo $chapter_idx; ?>]" class="form-control" placeholder="Chapter Title" value="<?php echo htmlspecialchars($chapter['title']); ?>" required>
                                                </div>
                                                <div class="subparts-container" data-chapter="<?php echo $chapter_idx; ?>">
                                                    <label class="form-label small fw-semibold">Topics/Subparts:</label>
                                                    <?php
                                                    $subparts = isset($chapter['subparts']) && is_array($chapter['subparts']) ? $chapter['subparts'] : [''];
                                                    foreach($subparts as $subpart_idx => $subpart):
                                                    ?>
                                                    <div class="subpart-item">
                                                        <i class="fas fa-circle text-primary" style="font-size: 8px;"></i>
                                                        <input type="text" name="subparts[<?php echo $chapter_idx; ?>][<?php echo $subpart_idx; ?>]" class="form-control form-control-sm" placeholder="Topic/Subpart title" value="<?php echo htmlspecialchars($subpart); ?>">
                                                        <button type="button" class="btn-remove-subpart btn btn-sm btn-outline-danger" onclick="removeSubpart(this)"><i class="fas fa-times"></i></button>
                                                    </div>
                                                    <?php endforeach; ?>
                                                </div>
                                                <button type="button" class="btn-add-subpart btn btn-sm btn-outline-primary mt-2" onclick="addSubpart(this)"><i class="fas fa-plus"></i> Add Topic</button>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>
                                        <button type="button" class="btn-add-chapter mt-3" onclick="addChapter()"><i class="fas fa-plus-circle"></i> Add New Chapter</button>
                                    </div>
                                    
                                    <button type="submit" name="<?php echo $edit_course ? 'edit_course' : 'add_course'; ?>" class="btn btn-primary-custom mt-3"><i class="fas fa-save me-2"></i> <?php echo $edit_course ? 'Update Course' : 'Add Course'; ?></button>
                                    <?php if($edit_course): ?>
                                        <a href="manage_courses.php" class="btn btn-secondary mt-3 ms-2"><i class="fas fa-times"></i> Cancel</a>
                                    <?php endif; ?>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-12 mb-4">
                        <div class="table-card">
                            <div class="card-header-custom" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
                                <h5><i class="fas fa-list"></i> All Courses (<?php echo count($courses); ?>)</h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-light">
                                            <tr><th>ID</th><th>Image</th><th>Title</th><th>Duration</th><th>Chapters</th><th>Actions</th></tr>
                                        </thead>
                                        <tbody>
                                            <?php if(count($courses) > 0): ?>
                                                <?php foreach($courses as $course): 
                                                    $chapters_count = 0;
                                                    $chapters_data = json_decode($course['chapters'], true);
                                                    if(is_array($chapters_data)) {
                                                        $chapters_count = count($chapters_data);
                                                    }
                                                ?>
                                                <tr>
                                                    <td><?php echo $course['id']; ?></td>
                                                    <td><img src="<?php echo $course['image']; ?>" style="height: 50px; width: 60px; object-fit: cover; border-radius: 8px;"></td>
                                                    <td><strong><?php echo htmlspecialchars($course['title']); ?></strong><br><small class="text-muted"><?php echo htmlspecialchars(substr($course['description'], 0, 50)); ?>...</small></td>
                                                    <td><span class="badge bg-success"><?php echo htmlspecialchars($course['duration']); ?></span></td>
                                                    <td><span class="badge bg-info"><?php echo $chapters_count; ?> Chapters</span></td>
                                                    <td>
                                                        <a href="?edit=<?php echo $course['id']; ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Edit</a>
                                                        <a href="?delete=<?php echo $course['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this course?')"><i class="fas fa-trash"></i> Delete</a>
                                                        <button class="btn btn-info btn-sm" onclick="viewCourse(<?php echo $course['id']; ?>, '<?php echo htmlspecialchars($course['title']); ?>', `<?php echo addslashes($course['chapters']); ?>`)"><i class="fas fa-eye"></i> View</button>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr><td colspan="6" class="text-center py-5"><i class="fas fa-book fa-3x text-muted mb-3 d-block"></i><p class="text-muted">No courses found. Add your first course!</p></td></tr>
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
    
    <!-- View Course Modal -->
    <div class="modal fade" id="viewCourseModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-book"></i> <span id="modalCourseTitle"></span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="modalCourseContent">
                    <!-- Dynamic content will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let chapterCounter = <?php echo count($chapters_data); ?>;
        
        function addChapter() {
            const container = document.getElementById('chapters-container');
            const chapterIndex = chapterCounter;
            const newChapter = document.createElement('div');
            newChapter.className = 'chapter-card';
            newChapter.setAttribute('data-chapter-index', chapterIndex);
            newChapter.innerHTML = `
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0"><i class="fas fa-book-open text-primary"></i> Chapter ${chapterIndex + 1}</h6>
                    <button type="button" class="btn-remove-chapter btn btn-sm btn-danger" onclick="removeChapter(this)"><i class="fas fa-trash"></i> Remove Chapter</button>
                </div>
                <div class="mb-3">
                    <input type="text" name="chapters[${chapterIndex}]" class="form-control" placeholder="Chapter Title" required>
                </div>
                <div class="subparts-container" data-chapter="${chapterIndex}">
                    <label class="form-label small fw-semibold">Topics/Subparts:</label>
                    <div class="subpart-item">
                        <i class="fas fa-circle text-primary" style="font-size: 8px;"></i>
                        <input type="text" name="subparts[${chapterIndex}][0]" class="form-control form-control-sm" placeholder="Topic/Subpart title">
                        <button type="button" class="btn-remove-subpart btn btn-sm btn-outline-danger" onclick="removeSubpart(this)"><i class="fas fa-times"></i></button>
                    </div>
                </div>
                <button type="button" class="btn-add-subpart btn btn-sm btn-outline-primary mt-2" onclick="addSubpart(this)"><i class="fas fa-plus"></i> Add Topic</button>
            `;
            container.appendChild(newChapter);
            chapterCounter++;
        }
        
        function removeChapter(button) {
            if(confirm('Remove this chapter?')) {
                const chapterCard = button.closest('.chapter-card');
                chapterCard.remove();
                // Renumber remaining chapters
                document.querySelectorAll('.chapter-card').forEach((card, idx) => {
                    const titleInput = card.querySelector('input[name^="chapters"]');
                    if(titleInput) {
                        const oldName = titleInput.getAttribute('name');
                        titleInput.setAttribute('name', `chapters[${idx}]`);
                    }
                    const subpartsContainer = card.querySelector('.subparts-container');
                    if(subpartsContainer) {
                        subpartsContainer.setAttribute('data-chapter', idx);
                        const subpartInputs = subpartsContainer.querySelectorAll('input[name^="subparts"]');
                        subpartInputs.forEach((input, subIdx) => {
                            input.setAttribute('name', `subparts[${idx}][${subIdx}]`);
                        });
                    }
                    const chapterHeader = card.querySelector('h6');
                    if(chapterHeader) {
                        chapterHeader.innerHTML = `<i class="fas fa-book-open text-primary"></i> Chapter ${idx + 1}`;
                    }
                });
                chapterCounter = document.querySelectorAll('.chapter-card').length;
            }
        }
        
        function addSubpart(button) {
            const chapterCard = button.closest('.chapter-card');
            const chapterIndex = chapterCard.getAttribute('data-chapter-index');
            const subpartsContainer = chapterCard.querySelector('.subparts-container');
            const subpartCount = subpartsContainer.querySelectorAll('.subpart-item').length;
            
            const newSubpart = document.createElement('div');
            newSubpart.className = 'subpart-item';
            newSubpart.innerHTML = `
                <i class="fas fa-circle text-primary" style="font-size: 8px;"></i>
                <input type="text" name="subparts[${chapterIndex}][${subpartCount}]" class="form-control form-control-sm" placeholder="Topic/Subpart title">
                <button type="button" class="btn-remove-subpart btn btn-sm btn-outline-danger" onclick="removeSubpart(this)"><i class="fas fa-times"></i></button>
            `;
            subpartsContainer.appendChild(newSubpart);
        }
        
        function removeSubpart(button) {
            const subpartItem = button.closest('.subpart-item');
            subpartItem.remove();
        }
        
        function viewCourse(id, title, chaptersJson) {
            document.getElementById('modalCourseTitle').innerText = title;
            const modalBody = document.getElementById('modalCourseContent');
            
            try {
                const chapters = JSON.parse(chaptersJson);
                let html = '<div class="accordion" id="courseAccordion">';
                
                chapters.forEach((chapter, idx) => {
                    html += `
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button ${idx !== 0 ? 'collapsed' : ''}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse${idx}">
                                    <strong><i class="fas fa-book-open text-primary me-2"></i> ${escapeHtml(chapter.title)}</strong>
                                </button>
                            </h2>
                            <div id="collapse${idx}" class="accordion-collapse collapse ${idx === 0 ? 'show' : ''}" data-bs-parent="#courseAccordion">
                                <div class="accordion-body">
                                    <ul class="list-group list-group-flush">
                    `;
                    
                    if(chapter.subparts && chapter.subparts.length > 0) {
                        chapter.subparts.forEach(subpart => {
                            if(subpart.trim()) {
                                html += `<li class="list-group-item"><i class="fas fa-check-circle text-success me-2"></i> ${escapeHtml(subpart)}</li>`;
                            }
                        });
                    } else {
                        html += `<li class="list-group-item text-muted">No topics added yet</li>`;
                    }
                    
                    html += `
                                    </ul>
                                </div>
                            </div>
                        </div>
                    `;
                });
                
                html += '</div>';
                modalBody.innerHTML = html;
            } catch(e) {
                modalBody.innerHTML = '<p class="text-muted">No curriculum data available</p>';
            }
            
            new bootstrap.Modal(document.getElementById('viewCourseModal')).show();
        }
        
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
        
        // Fix chapter indices before form submission
        document.getElementById('courseForm')?.addEventListener('submit', function(e) {
            document.querySelectorAll('.chapter-card').forEach((card, idx) => {
                const titleInput = card.querySelector('input[name^="chapters"]');
                if(titleInput) {
                    titleInput.setAttribute('name', `chapters[${idx}]`);
                }
                const subpartInputs = card.querySelectorAll('input[name^="subparts"]');
                subpartInputs.forEach((input, subIdx) => {
                    input.setAttribute('name', `subparts[${idx}][${subIdx}]`);
                });
            });
        });
    </script>
</body>
</html>