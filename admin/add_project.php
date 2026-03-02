<?php
/**
 * Admin Panel - Add New Project
 * TinkerProto
 */

require_once '../includes/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    redirect('index.php');
}

$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $level = $_POST['level'];
    $description = trim($_POST['description']);
    $components = trim($_POST['components']);
    $steps = $_POST['steps']; // Allow HTML
    $youtube_link = trim($_POST['youtube_link']);
    $pdf_link = trim($_POST['pdf_link']);
    
    // Handle image upload
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = uniqid() . '_' . time() . '.' . $ext;
            $upload_path = '../uploads/images/' . $new_filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $image = $new_filename;
            }
        }
    }
    
    // Validate
    if (empty($title) || empty($description)) {
        $error = "Title and description are required!";
    } else {
        // Insert into database
        try {
            $stmt = $pdo->prepare("INSERT INTO projects (title, level, description, components, steps, image, pdf_link, youtube_link) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $level, $description, $components, $steps, $image, $pdf_link, $youtube_link]);
            $success = "Project added successfully!";
            
            // Clear form
            $_POST = array();
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Project - Admin - TinkerProto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
    
    <!-- TinyMCE -->
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: '#steps',
            height: 400,
            menubar: false,
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'charmap', 'preview',
                'searchreplace', 'visualblocks', 'code', 'fullscreen',
                'insertdatetime', 'table', 'code', 'help', 'wordcount'
            ],
            toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | code | help'
        });
    </script>
</head>
<body class="bg-light">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0 bg-dark">
                <div class="admin-sidebar bg-dark text-white" style="min-height: 100vh;">
                    <div class="p-3 border-bottom border-secondary">
                        <h4 class="fw-bold mb-0">
                            <i class="bi bi-lightning-charge-fill text-warning"></i> 
                            TinkerProto
                        </h4>
                        <small class="text-white-50">Admin Panel</small>
                    </div>
                    
                    <nav class="mt-3">
                        <a href="index.php" class="admin-nav-link text-white">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                        <a href="add_project.php" class="admin-nav-link text-white active">
                            <i class="bi bi-plus-circle me-2"></i> Add Project
                        </a>
                        <a href="../index.php" class="admin-nav-link text-white" target="_blank">
                            <i class="bi bi-globe me-2"></i> View Website
                        </a>
                        <a href="?logout=1" class="admin-nav-link text-white">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </a>
                    </nav>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="p-4">
                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h2 class="fw-bold mb-1">Add New Project</h2>
                            <p class="text-muted mb-0">Create a new Arduino/Electronics project</p>
                        </div>
                        <a href="index.php" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Back to Dashboard
                        </a>
                    </div>
                    
                    <!-- Alerts -->
                    <?php if ($success): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="bi bi-check-circle me-2"></i><?php echo $success; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="bi bi-exclamation-circle me-2"></i><?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Form -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <form method="POST" enctype="multipart/form-data">
                                <div class="row g-3">
                                    <!-- Title -->
                                    <div class="col-md-8">
                                        <label class="form-label fw-semibold">Project Title *</label>
                                        <input type="text" name="title" class="form-control" 
                                               value="<?php echo isset($_POST['title']) ? clean($_POST['title']) : ''; ?>" 
                                               required>
                                    </div>
                                    
                                    <!-- Level -->
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Difficulty Level *</label>
                                        <select name="level" class="form-select" required>
                                            <option value="Beginner" <?php echo (isset($_POST['level']) && $_POST['level'] == 'Beginner') ? 'selected' : ''; ?>>Beginner</option>
                                            <option value="Intermediate" <?php echo (isset($_POST['level']) && $_POST['level'] == 'Intermediate') ? 'selected' : ''; ?>>Intermediate</option>
                                            <option value="Advanced" <?php echo (isset($_POST['level']) && $_POST['level'] == 'Advanced') ? 'selected' : ''; ?>>Advanced</option>
                                        </select>
                                    </div>
                                    
                                    <!-- Description -->
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Description *</label>
                                        <textarea name="description" class="form-control" rows="3" required><?php echo isset($_POST['description']) ? clean($_POST['description']) : ''; ?></textarea>
                                    </div>
                                    
                                    <!-- Components -->
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Required Components</label>
                                        <textarea name="components" class="form-control" rows="2" 
                                                  placeholder="Arduino Uno, HC-SR04, Breadboard, Jumper Wires..."><?php echo isset($_POST['components']) ? clean($_POST['components']) : ''; ?></textarea>
                                        <small class="text-muted">Separate with commas</small>
                                    </div>
                                    
                                    <!-- Steps (with TinyMCE) -->
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Build Steps</label>
                                        <textarea id="steps" name="steps"><?php echo isset($_POST['steps']) ? $_POST['steps'] : ''; ?></textarea>
                                        <small class="text-muted">Use emojis like 1️⃣ 2️⃣ 3️⃣ for step numbers</small>
                                    </div>
                                    
                                    <!-- Image Upload -->
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Project Image</label>
                                        <input type="file" name="image" class="form-control" accept="image/*">
                                        <small class="text-muted">JPG, PNG, GIF (Max 5MB)</small>
                                    </div>
                                    
                                    <!-- PDF Link -->
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">PDF File Name</label>
                                        <input type="text" name="pdf_link" class="form-control" 
                                               value="<?php echo isset($_POST['pdf_link']) ? clean($_POST['pdf_link']) : ''; ?>"
                                               placeholder="project_guide.pdf">
                                    </div>
                                    
                                    <!-- YouTube Link -->
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">YouTube Video Link</label>
                                        <input type="url" name="youtube_link" class="form-control" 
                                               value="<?php echo isset($_POST['youtube_link']) ? clean($_POST['youtube_link']) : ''; ?>"
                                               placeholder="https://www.youtube.com/watch?v=...">
                                    </div>
                                    
                                    <!-- Submit -->
                                    <div class="col-12 mt-4">
                                        <button type="submit" class="btn btn-primary px-4">
                                            <i class="bi bi-plus-circle me-2"></i>Add Project
                                        </button>
                                        <a href="index.php" class="btn btn-outline-secondary px-4">
                                            Cancel
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

