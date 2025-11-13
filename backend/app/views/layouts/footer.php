<?php
/**
 * Public Website Footer Layout
 *
 * Common footer for all public pages
 */
?>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5><?php echo htmlspecialchars($school_name ?? APP_NAME); ?></h5>
                    <p class="mb-3">
                        <?php echo htmlspecialchars($school_description ?? 'Committed to excellence in education and holistic development of students.'); ?>
                    </p>
                    <div class="d-flex">
                        <?php if (!empty($school_social_links)): ?>
                            <?php foreach ($school_social_links as $platform => $url): ?>
                                <a href="<?php echo htmlspecialchars($url); ?>" class="text-white me-3" target="_blank">
                                    <i class="fab fa-<?php echo strtolower($platform); ?> fa-lg"></i>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <a href="#" class="text-white me-3"><i class="fab fa-facebook fa-lg"></i></a>
                            <a href="#" class="text-white me-3"><i class="fab fa-twitter fa-lg"></i></a>
                            <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-lg"></i></a>
                            <a href="#" class="text-white"><i class="fab fa-youtube fa-lg"></i></a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-lg-2">
                    <h6>Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="/" class="text-white-50 text-decoration-none">Home</a></li>
                        <li><a href="#about" class="text-white-50 text-decoration-none">About Us</a></li>
                        <li><a href="#courses" class="text-white-50 text-decoration-none">Courses</a></li>
                        <li><a href="#events" class="text-white-50 text-decoration-none">Events</a></li>
                        <li><a href="#gallery" class="text-white-50 text-decoration-none">Gallery</a></li>
                        <li><a href="#contact" class="text-white-50 text-decoration-none">Contact</a></li>
                    </ul>
                </div>

                <div class="col-lg-3">
                    <h6>Student Portal</h6>
                    <ul class="list-unstyled">
                        <li><a href="/login" class="text-white-50 text-decoration-none">Student Login</a></li>
                        <li><a href="/login" class="text-white-50 text-decoration-none">Parent Login</a></li>
                        <li><a href="/login" class="text-white-50 text-decoration-none">Teacher Login</a></li>
                        <li><a href="#contact" class="text-white-50 text-decoration-none">Admission Inquiry</a></li>
                        <li><a href="#contact" class="text-white-50 text-decoration-none">Fee Structure</a></li>
                    </ul>
                </div>

                <div class="col-lg-3">
                    <h6>Contact Info</h6>
                    <ul class="list-unstyled text-white-50">
                        <li class="mb-2">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            <?php echo htmlspecialchars($school_address ?? 'School Address, City, State - PIN'); ?>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-phone me-2"></i>
                            <?php echo htmlspecialchars($school_phone ?? '+91-1234567890'); ?>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-envelope me-2"></i>
                            <?php echo htmlspecialchars($school_email ?? 'info@school.com'); ?>
                        </li>
                        <li>
                            <i class="fas fa-clock me-2"></i>
                            Mon - Sat: 8:00 AM - 4:00 PM
                        </li>
                    </ul>
                </div>
            </div>

            <hr class="my-4">

            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 text-white-50">
                        &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($school_name ?? APP_NAME); ?>.
                        All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="text-white-50 text-decoration-none me-3">Privacy Policy</a>
                    <a href="#" class="text-white-50 text-decoration-none">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Custom JS -->
    <script src="<?php echo ASSETS_PATH; ?>/js/custom/main.js"></script>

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

        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>
</html>