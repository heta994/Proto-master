<?php
/**
 * Components Page - TinkerProto
 * Complete Arduino starter kit with all necessary components
 */

require_once 'includes/db.php';
$page_title = 'Components';

// Get kit components from database
try {
    $stmt = $pdo->query("SELECT * FROM tinkerproto_kit ORDER BY id");
    $kit_components = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $kit_components = [];
}

// Get filter parameter
$filter = isset($_GET['category']) ? $_GET['category'] : 'All';

// Function to categorize components
function categorizeComponent($item_name) {
    $item_name = strtolower($item_name);
    
    if (strpos($item_name, 'arduino') !== false) {
        return 'Microcontroller';
    } elseif (strpos($item_name, 'sensor') !== false || strpos($item_name, 'ldr') !== false || strpos($item_name, 'ultrasonic') !== false || strpos($item_name, 'temperature') !== false || strpos($item_name, 'thermistor') !== false) {
        return 'Sensor';
    } elseif (strpos($item_name, 'motor') !== false || strpos($item_name, 'servo') !== false || strpos($item_name, 'relay') !== false) {
        return 'Actuator';
    } elseif (strpos($item_name, 'lcd') !== false || strpos($item_name, 'display') !== false || strpos($item_name, 'led') !== false || strpos($item_name, 'segment') !== false) {
        return 'Display';
    } elseif (strpos($item_name, 'resistor') !== false || strpos($item_name, 'capacitor') !== false || strpos($item_name, 'transistor') !== false) {
        return 'Electronic';
    } elseif (strpos($item_name, 'breadboard') !== false || strpos($item_name, 'jumper') !== false || strpos($item_name, 'cable') !== false) {
        return 'Connector';
    } elseif (strpos($item_name, 'switch') !== false || strpos($item_name, 'button') !== false) {
        return 'Input';
    } elseif (strpos($item_name, 'battery') !== false || strpos($item_name, 'power') !== false) {
        return 'Power';
    }
    return 'Component';
}

// Filter components based on category
if ($filter !== 'All') {
    $kit_components = array_filter($kit_components, function($component) use ($filter) {
        return categorizeComponent($component['item_name']) === $filter;
    });
}

// Get all categories for filter buttons
$all_categories = ['All', 'Microcontroller', 'Sensor', 'Actuator', 'Display', 'Electronic', 'Connector', 'Input', 'Power'];
$category_counts = [];
foreach ($all_categories as $cat) {
    if ($cat === 'All') {
        $category_counts[$cat] = count($kit_components);
    } else {
        $category_counts[$cat] = count(array_filter($kit_components, function($component) use ($cat) {
            return categorizeComponent($component['item_name']) === $cat;
        }));
    }
}
?>
<?php include 'includes/header.php'; ?>

<!-- Page Header -->
<section class="bg-primary text-white py-5">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">TinkerProto Components</h1>
        <p class="lead mb-0 text-white">Everything you need to start building Arduino projects</p>
    </div>
</section>

<!-- Kit Overview -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4">Complete Arduino Starter Kit</h2>
                <p class="lead text-muted mb-4">
                    Get everything you need to start your electronics journey. Our carefully curated 
                    kit includes all essential components for building amazing Arduino projects.
                </p>
                
                <div class="row g-4 mb-4">
                    <div class="col-4">
                        <div class="text-center">
                            <h3 class="fw-bold text-primary">40+</h3>
                            <small class="text-muted">Components</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="text-center">
                            <h3 class="fw-bold text-primary">20+</h3>
                            <small class="text-muted">Projects</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="text-center">
                            <h3 class="fw-bold text-primary">Free</h3>
                            <small class="text-muted">Tutorials</small>
                        </div>
                    </div>
                </div>
                
                <div class="d-flex gap-3 flex-wrap">
                    <a href="https://tinkerstore.in" class="btn btn-primary btn-lg" target="_blank">
                        <i class="bi bi-cart me-2"></i>Order from TinkerStore
                    </a>
                    <a href="projects.php" class="btn btn-outline-primary btn-lg">
                        <i class="bi bi-grid me-2"></i>View Projects
                    </a>
                </div>
            </div>
            
            <div class="col-lg-6 text-center">
                <div class="kit-showcase">
                    <div class="position-relative">
                        <i class="bi bi-box-seam text-primary opacity-75" style="font-size: 15rem;"></i>
                        <div class="position-absolute top-50 start-50 translate-middle">
                            <i class="bi bi-cpu-fill text-white" style="font-size: 4rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Components Grid -->
<section class="section-padding bg-light" id="components">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">What's Included</h2>
            <p class="section-subtitle">Complete list of components in your starter kit</p>
        </div>
        
        <!-- Category Filter Buttons -->
        <div class="text-center mb-5">
            <div class="filter-buttons d-flex flex-wrap justify-content-center gap-2">
                <?php foreach ($all_categories as $category): ?>
                    <button type="button" 
                            class="filter-btn <?php echo $filter === $category ? 'active' : ''; ?>"
                            data-category="<?php echo strtolower($category); ?>"
                            onclick="filterComponents('<?php echo strtolower($category); ?>')">
                        <?php
                        $icon = 'bi-grid';
                        switch($category) {
                            case 'Microcontroller': $icon = 'bi-cpu-fill'; break;
                            case 'Sensor': $icon = 'bi-speedometer2'; break;
                            case 'Actuator': $icon = 'bi-gear'; break;
                            case 'Display': $icon = 'bi-display'; break;
                            case 'Electronic': $icon = 'bi-lightning'; break;
                            case 'Connector': $icon = 'bi-plug'; break;
                            case 'Input': $icon = 'bi-toggle-on'; break;
                            case 'Power': $icon = 'bi-battery-charging'; break;
                        }
                        ?>
                        <i class="bi <?php echo $icon; ?> me-2"></i>
                        <?php echo $category; ?>
                        <span class="badge bg-secondary ms-2"><?php echo $category_counts[$category]; ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
        
        <?php if (count($kit_components) > 0): ?>
        <div class="row g-4">
            <?php foreach ($kit_components as $component): 
                // Use the categorization function
                $category = categorizeComponent($component['item_name']);
                
                // Get appropriate icon for category
                $icon = 'bi-cpu';
                switch($category) {
                    case 'Microcontroller': $icon = 'bi-cpu-fill'; break;
                    case 'Sensor': $icon = 'bi-speedometer2'; break;
                    case 'Actuator': $icon = 'bi-gear'; break;
                    case 'Display': $icon = 'bi-display'; break;
                    case 'Electronic': $icon = 'bi-lightning'; break;
                    case 'Connector': $icon = 'bi-plug'; break;
                    case 'Input': $icon = 'bi-toggle-on'; break;
                    case 'Power': $icon = 'bi-battery-charging'; break;
                }
            ?>
            <div class="col-md-6 col-lg-4 component-item" data-category="<?php echo strtolower($category); ?>">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="component-icon me-3">
                                <i class="bi <?php echo $icon; ?> text-primary fs-2"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="fw-bold mb-1"><?php echo clean($component['item_name']); ?></h5>
                                <small class="text-muted"><?php echo $category; ?></small>
                            </div>
                        </div>
                        
                        <p class="text-muted small mb-3">
                            Essential component for building Arduino projects. High quality and reliable performance.
                        </p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-box-seam text-muted" style="font-size: 4rem;"></i>
            <h4 class="mt-3 text-muted">No components available</h4>
            <p class="text-muted">Check back later for our component list</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- What You Can Build -->
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">What You Can Build</h2>
            <p class="section-subtitle">Projects you can create with this kit</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm text-center">
                    <div class="card-body p-4">
                        <i class="bi bi-lightbulb text-warning" style="font-size: 3rem;"></i>
                        <h5 class="fw-bold mt-3">LED Projects</h5>
                        <p class="text-muted small mb-0">Blink, fade, RGB LED control, traffic lights</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm text-center">
                    <div class="card-body p-4">
                        <i class="bi bi-speedometer text-primary" style="font-size: 3rem;"></i>
                        <h5 class="fw-bold mt-3">Sensor Projects</h5>
                        <p class="text-muted small mb-0">Distance, temperature, light, motion sensing</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm text-center">
                    <div class="card-body p-4">
                        <i class="bi bi-display text-success" style="font-size: 3rem;"></i>
                        <h5 class="fw-bold mt-3">Display Projects</h5>
                        <p class="text-muted small mb-0">LCD displays, 7-segment, data visualization</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm text-center">
                    <div class="card-body p-4">
                        <i class="bi bi-robot text-danger" style="font-size: 3rem;"></i>
                        <h5 class="fw-bold mt-3">Motor Projects</h5>
                        <p class="text-muted small mb-0">Servo control, DC motors, robotics</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Order Section -->
<section class="section-padding bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h2 class="fw-bold mb-3">Ready to Start Building?</h2>
                <p class="lead mb-4 text-white">
                    Get your TinkerProto starter kit and begin creating amazing Arduino projects today!
                </p>
                
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-truck text-warning me-3" style="font-size: 2rem;"></i>
                            <div>
                                <h5 class="fw-bold mb-0">Free</h5>
                                <small class="text-white-50">Shipping</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-shield-check text-warning me-3" style="font-size: 2rem;"></i>
                            <div>
                                <h5 class="fw-bold mb-0">Quality</h5>
                                <small class="text-white-50">Guaranteed</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-clock text-warning me-3" style="font-size: 2rem;"></i>
                            <div>
                                <h5 class="fw-bold mb-0">24/7</h5>
                                <small class="text-white-50">Support</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-4 text-center">
                        <h3 class="fw-bold text-primary mb-3">₹2,999</h3>
                        <ul class="list-unstyled mb-4">
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                All Components Included
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                Step-by-step Tutorials
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                Free Online Support
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                Fast Shipping
                            </li>
                        </ul>
                        
                        <a href="https://tinkerstore.in" class="btn btn-accent btn-lg w-100 mb-2" target="_blank">
                            <i class="bi bi-cart me-2"></i>Order from TinkerStore
                        </a>
                        
                        <p class="text-muted small mb-0 mt-3">
                            <i class="bi bi-shield-check me-1"></i>
                            Secure payment • Fast delivery • Quality guaranteed
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
function filterComponents(category) {
    // Remove active class from all buttons
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    
    // Add active class to clicked button
    event.target.closest('.filter-btn').classList.add('active');
    
    // Get all component items
    const components = document.querySelectorAll('.component-item');
    
    // Show/hide components based on category
    components.forEach(component => {
        if (category === 'all' || component.dataset.category === category) {
            component.style.display = 'block';
            component.style.animation = 'fadeIn 0.3s ease-in-out';
        } else {
            component.style.display = 'none';
        }
    });
    
    // Update URL without page reload
    const url = new URL(window.location);
    if (category === 'all') {
        url.searchParams.delete('category');
    } else {
        url.searchParams.set('category', category);
    }
    url.hash = 'components';
    window.history.pushState({}, '', url);
}

// Add CSS for smooth animations
const style = document.createElement('style');
style.textContent = `
    .component-item {
        transition: all 0.3s ease-in-out;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
`;
document.head.appendChild(style);
</script>