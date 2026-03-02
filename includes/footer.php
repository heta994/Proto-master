    </main>
    
    <!-- Footer -->
    <footer class="bg-white text-primary py-5 mt-5" style="border-top: 3px solid #87CEEB;">
        <div class="container">
            <div class="row g-4">
                <!-- About Section -->
                <div class="col-lg-4 col-md-6">
                    <h5 class="fw-bold mb-3 text-primary">
                        <i class="bi bi-lightning-charge-fill text-primary"></i> TinkerProto
                    </h5>
                    <p class="text-muted">
                        Your journey from circuits to prototypes. Learn Arduino, electronics, and bring your ideas to life.
                    </p>
                    <div class="social-links mt-3">
                        <a href="#" class="text-primary me-3" title="Facebook"><i class="bi bi-facebook fs-5"></i></a>
                        <a href="#" class="text-primary me-3" title="Instagram"><i class="bi bi-instagram fs-5"></i></a>
                        <a href="#" class="text-primary me-3" title="YouTube"><i class="bi bi-youtube fs-5"></i></a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6">
                    <h6 class="fw-bold mb-3 text-primary">Quick Links</h6>
                    <ul class="list-unstyled text-muted">
                        <li class="mb-2">
                            <i class="bi bi-house-door me-2 text-primary"></i>
                            <a href="index.php" class="text-muted text-decoration-none">Home</a>
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-grid-3x3-gap me-2 text-primary"></i>
                            <a href="projects.php" class="text-muted text-decoration-none">Projects</a>
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-gear me-2 text-primary"></i>
                            <a href="components.php" class="text-muted text-decoration-none">Components</a>
                        </li>
                    </ul>
                </div>
                
                <!-- Resources -->
                <div class="col-lg-3 col-md-6">
                    <h6 class="fw-bold mb-3 text-primary">Resources</h6>
                    <ul class="list-unstyled text-muted">
                        <li class="mb-2">
                            <i class="bi bi-lightning-charge me-2 text-primary"></i>
                            <a href="https://tinkering.in" class="text-muted text-decoration-none" target="_blank">TinkerElectro</a>
                        </li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div class="col-lg-3 col-md-6">
                    <h6 class="fw-bold mb-3 text-primary">Get in Touch</h6>
                    <ul class="list-unstyled text-muted">
                        <li class="mb-2">
                            <i class="bi bi-envelope me-2 text-primary"></i>
                            <a href="mailto:info@tinkering.in" class="text-muted text-decoration-none">info@tinkering.in</a>
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-whatsapp me-2 text-primary"></i>
                            <a href="https://wa.me/919876543210" class="text-muted text-decoration-none" target="_blank">WhatsApp Support</a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <hr class="my-4" style="border-color: #e9ecef;">
            
            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0 text-muted">&copy; <?php echo date('Y'); ?> TinkerProto. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // Add animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in');
                }
            });
        }, observerOptions);
        
        document.querySelectorAll('.card, .project-card').forEach(el => {
            observer.observe(el);
        });
    </script>
</body>
</html>

