<?php
/**
 * Public Homepage View
 *
 * Displays the main school website homepage with dynamic content
 */
?>

<!-- Hero Section -->
<section class="hero bg-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Welcome to <?php echo htmlspecialchars($school_name ?? 'Our School'); ?></h1>
                <p class="lead mb-4">
                    <?php echo htmlspecialchars($school_description ?? 'Providing quality education and shaping future leaders since 1990.'); ?>
                </p>
                <div class="d-flex gap-3">
                    <a href="#about" class="btn btn-light btn-lg">Learn More</a>
                    <a href="#contact" class="btn btn-outline-light btn-lg">Contact Us</a>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="<?php echo ASSETS_PATH; ?>/images/school-building.jpg"
                     alt="School Building"
                     class="img-fluid rounded shadow"
                     onerror="this.src='https://via.placeholder.com/600x400?text=School+Building'">
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="mb-4">About Our School</h2>
                <p class="lead mb-4">
                    We are committed to providing a nurturing environment where students can develop academically,
                    socially, and emotionally. Our experienced faculty and modern facilities create the perfect
                    learning atmosphere.
                </p>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-graduation-cap fa-3x text-primary mb-3"></i>
                                <h5>Quality Education</h5>
                                <p>Comprehensive curriculum designed to meet modern educational standards.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-users fa-3x text-success mb-3"></i>
                                <h5>Experienced Faculty</h5>
                                <p>Dedicated teachers committed to student success and development.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-flask fa-3x text-info mb-3"></i>
                                <h5>Modern Facilities</h5>
                                <p>State-of-the-art laboratories, libraries, and sports facilities.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Courses Section -->
<section id="courses" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2>Our Programs</h2>
            <p class="lead">Comprehensive educational programs from nursery to senior secondary</p>
        </div>
        <div class="row g-4">
            <?php
            $courses = [
                ['name' => 'Primary Education', 'grades' => 'Classes 1-5', 'icon' => 'fas fa-book-open'],
                ['name' => 'Middle School', 'grades' => 'Classes 6-8', 'icon' => 'fas fa-atom'],
                ['name' => 'Secondary School', 'grades' => 'Classes 9-10', 'icon' => 'fas fa-microscope'],
                ['name' => 'Senior Secondary', 'grades' => 'Classes 11-12', 'icon' => 'fas fa-graduation-cap']
            ];

            foreach ($courses as $course):
            ?>
            <div class="col-md-3">
                <div class="card h-100 border-0 shadow-sm text-center">
                    <div class="card-body">
                        <i class="<?php echo $course['icon']; ?> fa-3x text-primary mb-3"></i>
                        <h5><?php echo htmlspecialchars($course['name']); ?></h5>
                        <p class="text-muted"><?php echo htmlspecialchars($course['grades']); ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Events Section -->
<section id="events" class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2>Upcoming Events</h2>
            <p class="lead">Stay connected with school activities and events</p>
        </div>
        <div class="row g-4">
            <?php if (!empty($events)): ?>
                <?php foreach (array_slice($events, 0, 3) as $event): ?>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <?php if ($event['image_path']): ?>
                        <img src="<?php echo ASSETS_PATH . '/uploads/events/' . htmlspecialchars($event['image_path']); ?>"
                             class="card-img-top" alt="<?php echo htmlspecialchars($event['title']); ?>"
                             style="height: 200px; object-fit: cover;">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($event['title']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars(substr($event['description'], 0, 100)); ?>...</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="fas fa-calendar"></i>
                                    <?php echo date('M d, Y', strtotime($event['event_date'])); ?>
                                </small>
                                <span class="badge bg-primary">Upcoming</span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        No upcoming events at the moment. Check back later!
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section id="gallery" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2>School Gallery</h2>
            <p class="lead">A glimpse of life at our school</p>
        </div>
        <div class="row g-3">
            <?php
            // Sample gallery images - in real implementation, fetch from database
            $galleryImages = [
                ['src' => 'https://via.placeholder.com/300x200?text=Classroom', 'alt' => 'Modern Classroom'],
                ['src' => 'https://via.placeholder.com/300x200?text=Laboratory', 'alt' => 'Science Laboratory'],
                ['src' => 'https://via.placeholder.com/300x200?text=Sports', 'alt' => 'Sports Activities'],
                ['src' => 'https://via.placeholder.com/300x200?text=Library', 'alt' => 'School Library'],
                ['src' => 'https://via.placeholder.com/300x200?text=Assembly', 'alt' => 'School Assembly'],
                ['src' => 'https://via.placeholder.com/300x200?text=Cultural', 'alt' => 'Cultural Events']
            ];

            foreach ($galleryImages as $image):
            ?>
            <div class="col-md-4">
                <div class="gallery-item">
                    <img src="<?php echo $image['src']; ?>"
                         alt="<?php echo htmlspecialchars($image['alt']); ?>"
                         class="img-fluid rounded shadow-sm"
                         style="width: 100%; height: 200px; object-fit: cover;">
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section id="testimonials" class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2>What Parents Say</h2>
            <p class="lead">Hear from our satisfied parents and students</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-quote-left fa-2x text-primary"></i>
                        </div>
                        <p class="card-text">
                            "The school has provided an excellent learning environment for my child.
                            The teachers are dedicated and the facilities are top-notch."
                        </p>
                        <div class="mt-3">
                            <strong>Mr. Sharma</strong><br>
                            <small class="text-muted">Parent</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-quote-left fa-2x text-primary"></i>
                        </div>
                        <p class="card-text">
                            "I love the interactive teaching methods and the extracurricular activities.
                            School has helped me grow both academically and personally."
                        </p>
                        <div class="mt-3">
                            <strong>Priya</strong><br>
                            <small class="text-muted">Class 10 Student</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-quote-left fa-2x text-primary"></i>
                        </div>
                        <p class="card-text">
                            "The school's focus on holistic development is commendable.
                            My child has shown remarkable improvement in all areas."
                        </p>
                        <div class="mt-3">
                            <strong>Mrs. Patel</strong><br>
                            <small class="text-muted">Parent</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-5 bg-primary text-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2>Get In Touch</h2>
            <p class="lead">We'd love to hear from you</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="text-center">
                    <i class="fas fa-map-marker-alt fa-3x mb-3"></i>
                    <h5>Address</h5>
                    <p><?php echo htmlspecialchars($school_address ?? 'School Address, City, State - PIN'); ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center">
                    <i class="fas fa-phone fa-3x mb-3"></i>
                    <h5>Phone</h5>
                    <p><?php echo htmlspecialchars($school_phone ?? '+91-1234567890'); ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center">
                    <i class="fas fa-envelope fa-3x mb-3"></i>
                    <h5>Email</h5>
                    <p><?php echo htmlspecialchars($school_email ?? 'info@school.com'); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 bg-dark text-white">
    <div class="container text-center">
        <h2>Ready to Join Our School?</h2>
        <p class="lead mb-4">Take the first step towards a bright future for your child</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="/login" class="btn btn-primary btn-lg">Student Portal</a>
            <a href="#contact" class="btn btn-outline-light btn-lg">Admission Inquiry</a>
        </div>
    </div>
</section>