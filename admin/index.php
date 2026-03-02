<?php
/**
 * Admin Panel - Dashboard / Login
 * TinkerProto
 */

require_once '../includes/db.php';

// Handle Login
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    
    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        redirect('index.php');
    } else {
        $error = "Invalid username or password!";
    }
}

// Handle Logout
if (isset($_GET['logout'])) {
    session_destroy();
    redirect('index.php');
}

// Check if admin is logged in
$is_logged_in = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

// If not logged in, show login form
if (!$is_logged_in) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - TinkerProto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
    <style>
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0072ff 0%, #0056cc 100%);
        }
        .login-card {
            max-width: 450px;
            width: 100%;
            padding: 2.5rem;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card bg-white">
            <div class="text-center mb-4">
                <i class="bi bi-shield-lock-fill text-primary" style="font-size: 3rem;"></i>
                <h2 class="mt-3 fw-bold">Admin Login</h2>
                <p class="text-muted">TinkerProto Admin Panel</p>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i><?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Username</label>
                    <input type="text" name="username" class="form-control" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" name="login" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Login
                </button>
            </form>
            
            <div class="text-center mt-4">
                <small class="text-muted">
                    Default: <strong>admin</strong> / <strong>proto123</strong>
                </small>
            </div>
            
            <div class="text-center mt-3">
                <a href="../index.php" class="text-decoration-none">
                    <i class="bi bi-arrow-left me-1"></i>Back to Website
                </a>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
    exit();
}

// Admin is logged in - Show Dashboard
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - TinkerProto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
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
                        <a href="index.php" class="admin-nav-link text-white active">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                        <a href="add_project.php" class="admin-nav-link text-white">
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
                            <h2 class="fw-bold mb-1">Dashboard</h2>
                            <p class="text-muted mb-0">Welcome back, <?php echo clean($_SESSION['admin_username']); ?>!</p>
                        </div>
                        <a href="?logout=1" class="btn btn-outline-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </a>
                    </div>
                    
                    <!-- Statistics Cards -->
                    <div class="row g-3 mb-4">
                        <?php
                        // Get statistics
                        $total_projects = $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn();
                        $total_community = $pdo->query("SELECT COUNT(*) FROM community_projects WHERE approved = 1")->fetchColumn();
                        $pending_community = $pdo->query("SELECT COUNT(*) FROM community_projects WHERE approved = 0")->fetchColumn();
                        $kit_items = $pdo->query("SELECT COUNT(*) FROM tinkerproto_kit")->fetchColumn();
                        ?>
                        
                        <div class="col-md-6 col-lg-3">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-muted mb-2">Total Projects</h6>
                                            <h3 class="fw-bold mb-0"><?php echo $total_projects; ?></h3>
                                        </div>
                                        <div class="bg-primary bg-opacity-10 p-3 rounded">
                                            <i class="bi bi-folder-fill text-primary fs-3"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 col-lg-3">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-muted mb-2">Community Projects</h6>
                                            <h3 class="fw-bold mb-0"><?php echo $total_community; ?></h3>
                                        </div>
                                        <div class="bg-success bg-opacity-10 p-3 rounded">
                                            <i class="bi bi-people-fill text-success fs-3"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 col-lg-3">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-muted mb-2">Pending Approval</h6>
                                            <h3 class="fw-bold mb-0"><?php echo $pending_community; ?></h3>
                                        </div>
                                        <div class="bg-warning bg-opacity-10 p-3 rounded">
                                            <i class="bi bi-clock-fill text-warning fs-3"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 col-lg-3">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-muted mb-2">Kit Items</h6>
                                            <h3 class="fw-bold mb-0"><?php echo $kit_items; ?></h3>
                                        </div>
                                        <div class="bg-info bg-opacity-10 p-3 rounded">
                                            <i class="bi bi-box-seam-fill text-info fs-3"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Projects Table -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-0 py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="fw-bold mb-0">All Projects</h5>
                                <a href="add_project.php" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-lg me-1"></i>Add New
                                </a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>Title</th>
                                            <th>Level</th>
                                            <th>Created</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $stmt = $pdo->query("SELECT * FROM projects ORDER BY id DESC");
                                        while ($project = $stmt->fetch()):
                                        ?>
                                        <tr>
                                            <td><?php echo $project['id']; ?></td>
                                            <td><?php echo clean($project['title']); ?></td>
                                            <td>
                                                <span class="badge badge-<?php echo strtolower($project['level']); ?>">
                                                    <?php echo $project['level']; ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($project['created_at'])); ?></td>
                                            <td class="text-end">
                                                <a href="edit_project.php?id=<?php echo $project['id']; ?>" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="delete_project.php?id=<?php echo $project['id']; ?>" 
                                                   class="btn btn-sm btn-outline-danger"
                                                   onclick="return confirm('Delete this project?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Pending Community Projects -->
                    <?php
                    $pending_stmt = $pdo->query("SELECT * FROM community_projects WHERE approved = 0 ORDER BY created_at DESC");
                    $pending_projects = $pending_stmt->fetchAll();
                    if (count($pending_projects) > 0):
                    ?>
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="fw-bold mb-0">Pending Community Projects</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Project Title</th>
                                            <th>Date</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($pending_projects as $cp): ?>
                                        <tr>
                                            <td><?php echo clean($cp['name']); ?></td>
                                            <td><?php echo clean($cp['email']); ?></td>
                                            <td><?php echo clean($cp['project_title']); ?></td>
                                            <td><?php echo date('M d, Y', strtotime($cp['created_at'])); ?></td>
                                            <td class="text-end">
                                                <a href="approve_community.php?id=<?php echo $cp['id']; ?>&action=approve" 
                                                   class="btn btn-sm btn-success">
                                                    <i class="bi bi-check-lg"></i> Approve
                                                </a>
                                                <a href="approve_community.php?id=<?php echo $cp['id']; ?>&action=delete" 
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('Delete this submission?')">
                                                    <i class="bi bi-x-lg"></i> Reject
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

