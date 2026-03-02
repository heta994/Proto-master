<?php
/**
 * All Projects Page - TinkerProto
 * Browse all Arduino & Electronics projects
 */

require_once 'includes/db.php';
$page_title = 'All Projects';

// Get filter
$filter = isset($_GET['level']) ? $_GET['level'] : 'All';

// Build query
if ($filter == 'All') {
    $stmt = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC");
} else {
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE level = ? ORDER BY created_at DESC");
    $stmt->execute([$filter]);
}

$projects = $stmt->fetchAll();
?>
<?php include 'includes/header.php'; ?>

<!-- Page Header -->
<section class="bg-primary text-white py-5">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">All Projects</h1>
        <p class="lead mb-0 text-white">Browse step-by-step Arduino and electronics tutorials</p>
    </div>
</section>

<!-- Projects Section -->
<section class="section-padding">
    <div class="container">
        
        <!-- Filter Buttons -->
        <div class="text-center mb-4">
            <div class="filter-buttons">
                <a href="?level=All" class="filter-btn <?php echo $filter == 'All' ? 'active' : ''; ?>">
                    All Projects
                </a>
                <a href="?level=Beginner" class="filter-btn <?php echo $filter == 'Beginner' ? 'active' : ''; ?>">
                    <i class="bi bi-star me-1"></i> Beginner
                </a>
                <a href="?level=Intermediate" class="filter-btn <?php echo $filter == 'Intermediate' ? 'active' : ''; ?>">
                    <i class="bi bi-star-fill me-1"></i> Intermediate
                </a>
                <a href="?level=Advanced" class="filter-btn <?php echo $filter == 'Advanced' ? 'active' : ''; ?>">
                    <i class="bi bi-star-fill me-1"></i><i class="bi bi-star-fill me-1"></i> Advanced
                </a>
            </div>
        </div>
        
        <!-- Results Count -->
        <div class="text-center mb-4">
            <p class="text-muted">
                Showing <strong><?php echo count($projects); ?></strong> 
                <?php echo $filter == 'All' ? '' : $filter; ?> project<?php echo count($projects) != 1 ? 's' : ''; ?>
            </p>
        </div>
        
        <!-- Projects Grid -->
        <?php if (count($projects) > 0): ?>
        <div class="row g-4">
            <?php foreach ($projects as $project): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 project-card">
                    <div class="position-relative">
                        <?php if ($project['image'] && file_exists('uploads/images/' . $project['image'])): ?>
                            <img src="uploads/images/<?php echo $project['image']; ?>" 
                                 class="card-img-top" alt="<?php echo clean($project['title']); ?>">
                        <?php else: ?>
                            <div class="card-img-top bg-gradient d-flex align-items-center justify-content-center" 
                                 style="height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <i class="bi bi-cpu-fill text-white" style="font-size: 3rem;"></i>
                            </div>
                        <?php endif; ?>
                        <span class="project-badge badge-<?php echo strtolower($project['level']); ?>">
                            <?php echo $project['level']; ?>
                        </span>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo clean($project['title']); ?></h5>
                        <p class="card-text flex-grow-1">
                            <?php echo clean(substr($project['description'], 0, 120)) . '...'; ?>
                        </p>
                        
                        <?php if ($project['components']): ?>
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="bi bi-gear me-1"></i>
                                <?php 
                                $components = explode(',', $project['components']);
                                echo count($components) . ' components';
                                ?>
                            </small>
                        </div>
                        <?php endif; ?>
                        
                        <a href="project.php?id=<?php echo $project['id']; ?>" class="btn btn-primary w-100">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-inbox text-muted" style="font-size: 5rem;"></i>
            <h4 class="mt-3">No projects found</h4>
            <p class="text-muted">Try a different filter or check back later</p>
            <a href="projects.php" class="btn btn-primary">View All Projects</a>
        </div>
        <?php endif; ?>
        
    </div>
</section>

<!-- Call to Action -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h3 class="fw-bold mb-2">Need the Components?</h3>
                <p class="text-muted mb-0">Get the complete TinkerProto Starter Kit with 35+ components to build all these projects</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="components.php" class="btn btn-accent btn-lg">
                    <i class="bi bi-cart-check me-2"></i>View Starter Kit
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

