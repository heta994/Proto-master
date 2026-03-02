<?php
/**
 * Homepage - TinkerProto
 * Learn Arduino & Electronics Prototyping
 */

require_once 'includes/db.php';
$page_title = 'Learn Arduino & Electronics Prototyping';

// Get featured projects (latest 3)
$featured_projects = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC LIMIT 3")->fetchAll();
?>
<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold text-white mb-3">
                    Build • Prototype • Learn
                </h1>
                <p class="lead text-white mb-4">
                    Transform your ideas into reality with Arduino and electronics. 
                    From basic circuits to advanced prototypes, we've got you covered.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="projects.php" class="btn btn-accent btn-lg">
                        <i class="bi bi-rocket-takeoff me-2"></i>Start Learning
                    </a>
                    <a href="https://tinkerstore.in" class="btn btn-outline-light btn-lg" target="_blank">
                        <i class="bi bi-cart me-2"></i>Buy Starter Kit
                    </a>
                </div>
                
                <!-- Stats -->
                <div class="row mt-5 text-white">
                    <div class="col-4">
                        <h3 class="fw-bold"><?php echo $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn(); ?>+</h3>
                        <p class="mb-0 small text-white">Projects</p>
                    </div>
                    <div class="col-4">
                        <h3 class="fw-bold">5K+</h3>
                        <p class="mb-0 small text-white">Students</p>
                    </div>
                    <div class="col-4">
                        <h3 class="fw-bold">100%</h3>
                        <p class="mb-0 small text-white">Free</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 d-none d-lg-block text-center">
                <i class="bi bi-cpu-fill text-white opacity-75" style="font-size: 20rem;"></i>
            </div>
        </div>
    </div>
</section>

<!-- What You'll Learn -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">What You'll Learn</h2>
            <p class="section-subtitle">Master electronics and Arduino from scratch</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card text-center h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="bg-primary bg-opacity-10 d-inline-block p-3 rounded-circle mb-3">
                            <i class="bi bi-diagram-3 text-primary fs-1"></i>
                        </div>
                        <h5 class="fw-bold">Circuit Basics</h5>
                        <p class="text-muted mb-0">Learn breadboard wiring, components, and circuit design fundamentals.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3">
                <div class="card text-center h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="bg-success bg-opacity-10 d-inline-block p-3 rounded-circle mb-3">
                            <i class="bi bi-code-square text-success fs-1"></i>
                        </div>
                        <h5 class="fw-bold">Arduino Programming</h5>
                        <p class="text-muted mb-0">Write code to control sensors, motors, and displays with Arduino.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3">
                <div class="card text-center h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="bg-warning bg-opacity-10 d-inline-block p-3 rounded-circle mb-3">
                            <i class="bi bi-lightbulb text-warning fs-1"></i>
                        </div>
                        <h5 class="fw-bold">Sensors & Modules</h5>
                        <p class="text-muted mb-0">Work with ultrasonic, temperature, IR sensors and LCD displays.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3">
                <div class="card text-center h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="bg-danger bg-opacity-10 d-inline-block p-3 rounded-circle mb-3">
                            <i class="bi bi-robot text-danger fs-1"></i>
                        </div>
                        <h5 class="fw-bold">Build Projects</h5>
                        <p class="text-muted mb-0">Create robots, IoT devices, and automation systems.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Projects -->
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Featured Projects</h2>
            <p class="section-subtitle">Start with these beginner-friendly projects</p>
        </div>
        
        <div class="row g-4">
            <?php foreach ($featured_projects as $project): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 project-card">
                    <div class="position-relative">
                        <?php if ($project['image'] && file_exists('uploads/images/' . $project['image'])): ?>
                            <img src="uploads/images/<?php echo $project['image']; ?>" 
                                 class="card-img-top" alt="<?php echo clean($project['title']); ?>">
                        <?php else: ?>
                            <div class="card-img-top bg-gradient d-flex align-items-center justify-content-center" 
                                 style="height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <i class="bi bi-image text-white" style="font-size: 3rem;"></i>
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
                        <div class="components-preview mb-3">
                            <small class="text-muted">
                                <i class="bi bi-gear me-1"></i>
                                <?php 
                                $components = explode(',', $project['components']);
                                $display_components = array_slice($components, 0, 2);
                                echo implode(', ', $display_components);
                                if (count($components) > 2) echo ' +' . (count($components) - 2) . ' more';
                                ?>
                            </small>
                        </div>
                        <?php endif; ?>
                        
                        <a href="project.php?id=<?php echo $project['id']; ?>" class="btn btn-primary">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-5">
            <a href="projects.php" class="btn btn-outline-primary btn-lg">
                View All Projects <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>


<!-- Call to Action -->
<section class="section-padding bg-primary text-white">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Ready to Start Your Electronics Journey?</h2>
        <p class="lead mb-4 text-white">Join thousands of students, makers, and hobbyists building amazing projects</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="projects.php" class="btn btn-accent btn-lg">
                <i class="bi bi-play-circle me-2"></i>Browse Projects
            </a>
            <a href="https://tinkerstore.in" class="btn btn-outline-light btn-lg" target="_blank">
                <i class="bi bi-cart me-2"></i>Get Starter Kit
            </a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

