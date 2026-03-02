<?php
/**
 * Buy Kit Page - TinkerProto
 * TinkerProto Starter Kit details and purchase
 */

require_once 'includes/db.php';
$page_title = 'Buy TinkerProto Starter Kit';

// Get kit items from database
$kit_items = $pdo->query("SELECT * FROM tinkerproto_kit ORDER BY id ASC")->fetchAll();
?>
<?php include 'includes/header.php'; ?>

<!-- Page Header -->
<section class="bg-primary text-white py-5">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">TinkerProto Starter Kit</h1>
        <p class="lead mb-0 text-white">Everything you need to start building Arduino projects</p>
    </div>
</section>

<!-- Kit Overview -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="bg-light rounded p-5 text-center">
                    <i class="bi bi-box-seam text-primary" style="font-size: 12rem;"></i>
                </div>
            </div>
            
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4">Complete Learning Kit for Beginners</h2>
                <p class="lead text-muted mb-4">
                    The TinkerProto Starter Kit contains 35+ high-quality components carefully selected 
                    to help you build 40+ exciting projects. Perfect for students, hobbyists, and makers!
                </p>
                
                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <div class="bg-success bg-opacity-10 p-3 rounded me-3">
                                <i class="bi bi-check-circle text-success fs-4"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0">35+</h5>
                                <small class="text-muted">Components</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 p-3 rounded me-3">
                                <i class="bi bi-folder text-primary fs-4"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0">40+</h5>
                                <small class="text-muted">Projects</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <div class="bg-warning bg-opacity-10 p-3 rounded me-3">
                                <i class="bi bi-book text-warning fs-4"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0">Free</h5>
                                <small class="text-muted">Tutorials</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <div class="bg-danger bg-opacity-10 p-3 rounded me-3">
                                <i class="bi bi-shield-check text-danger fs-4"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0">Quality</h5>
                                <small class="text-muted">Guaranteed</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <a href="#order" class="btn btn-accent btn-lg">
                    <i class="bi bi-cart-check me-2"></i>Order Now
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Kit Contents -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">What's Inside the Kit?</h2>
            <p class="section-subtitle">Complete list of all components included</p>
        </div>
        
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="60">#</th>
                                <th>Component Name</th>
                                <th width="120" class="text-center">Quantity</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $counter = 1;
                            foreach ($kit_items as $item): 
                            ?>
                            <tr>
                                <td class="fw-semibold"><?php echo $counter++; ?></td>
                                <td><?php echo clean($item['item_name']); ?></td>
                                <td class="text-center">
                                    <span class="badge bg-primary"><?php echo clean($item['qty']); ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="alert alert-info mt-4">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Note:</strong> All components are tested and come with a quality guarantee. 
            The kit is packaged in a convenient storage box (IKEA Box) to keep everything organized.
        </div>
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

<!-- Pricing & Order -->
<section id="order" class="section-padding bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-5 text-center">
                        <h3 class="fw-bold mb-3">TinkerProto Starter Kit</h3>
                        <div class="mb-4">
                            <span class="display-4 fw-bold text-primary">₹1,999</span>
                            <span class="text-muted text-decoration-line-through ms-2">₹2,999</span>
                        </div>
                        
                        <ul class="list-unstyled text-start mb-4">
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                35+ Quality Components
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                Arduino Uno Compatible Board
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                Storage Box Included
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                Free Online Tutorials
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                Community Support
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                Fast Shipping
                            </li>
                        </ul>
                        
                        <a href="https://wa.me/919876543210" class="btn btn-accent btn-lg w-100 mb-2" target="_blank">
                            <i class="bi bi-whatsapp me-2"></i>Order via WhatsApp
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
