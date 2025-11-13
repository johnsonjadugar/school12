<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Student Details</h1>
        <p class="text-muted">Complete information for <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></p>
    </div>
    <div>
        <a href="/admin/students" class="btn btn-outline-secondary me-2">
            <i class="fas fa-arrow-left me-1"></i>Back to Students
        </a>
        <a href="/admin/students/<?php echo $student['id']; ?>/edit" class="btn btn-primary">
            <i class="fas fa-edit me-1"></i>Edit Student
        </a>
    </div>
</div>

<div class="row">
    <!-- Student Photo and Basic Info -->
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-body text-center">
                <?php if (!empty($student['photo_path'])): ?>
                    <img src="<?php echo htmlspecialchars($student['photo_path']); ?>"
                         alt="Student Photo"
                         class="rounded-circle mb-3"
                         width="120"
                         height="120"
                         onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTIwIiBoZWlnaHQ9IjEyMCIgdmlld0JveD0iMCAwIDEyMCAxMjAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxjaXJjbGUgY3g9IjYwIiBjeT0iNjAiIHI9IjYwIiBmaWxsPSIjRTVFN0VCIi8+CjxwYXRoIGQ9Ik02MCA1NEM2MS4xMDQ2IDU0IDYyIDU1LjEwNDYgNjIgNTZDNjIgMzkuMzMzMyA2MC42NjY3IDM4IDYwIDM4QzU5LjMzMzMgMzggNTggMzkuMzMzMyA1OCA0MEM1OCA1NiA1OS4xMDQ2IDU2IDYwIDU2Wk02MCA2OEM2My4zMTM3IDY4IDY2IDY1LjY4NjMgNjYgNjJDNjYgNDguMzEzNyA2My4zMTM3IDQ2IDYwIDQ2QzU2LjY4NjMgNDYgNTQgNDguMzEzNyA1NCA2MkM1NCA2NS42ODYzIDU2LjY4NjMgNjggNjAgNjhaIiBmaWxsPSIjOUNBM0FGIi8+Cjwvc3ZnPgo='">
                <?php else: ?>
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 120px; height: 120px;">
                        <i class="fas fa-user fa-3x text-muted"></i>
                    </div>
                <?php endif; ?>

                <h4 class="mb-1"><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['middle_name'] . ' ' . $student['last_name']); ?></h4>
                <p class="text-muted mb-2">Scholar No: <?php echo htmlspecialchars($student['scholar_number']); ?></p>
                <p class="text-muted mb-3">Admission No: <?php echo htmlspecialchars($student['admission_number']); ?></p>

                <div class="d-flex justify-content-center gap-2">
                    <span class="badge bg-primary"><?php echo htmlspecialchars($student['class_name'] ?? 'N/A'); ?></span>
                    <span class="badge bg-info"><?php echo htmlspecialchars($student['section'] ?? 'N/A'); ?></span>
                    <span class="badge bg-<?php echo $student['is_active'] ? 'success' : 'secondary'; ?>">
                        <?php echo $student['is_active'] ? 'Active' : 'Inactive'; ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="#" class="btn btn-outline-primary">
                        <i class="fas fa-calendar-check me-2"></i>Mark Attendance
                    </a>
                    <a href="#" class="btn btn-outline-success">
                        <i class="fas fa-money-bill me-2"></i>Record Payment
                    </a>
                    <a href="#" class="btn btn-outline-info">
                        <i class="fas fa-file-alt me-2"></i>View Results
                    </a>
                    <a href="#" class="btn btn-outline-warning">
                        <i class="fas fa-envelope me-2"></i>Send Message
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Information -->
    <div class="col-lg-8">
        <!-- Personal Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Personal Information</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Full Name</label>
                        <p class="mb-0"><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['middle_name'] . ' ' . $student['last_name']); ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Date of Birth</label>
                        <p class="mb-0"><?php echo $student['date_of_birth'] ? date('d/m/Y', strtotime($student['date_of_birth'])) : 'Not provided'; ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Gender</label>
                        <p class="mb-0"><?php echo htmlspecialchars($student['gender'] ?? 'Not specified'); ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Admission Date</label>
                        <p class="mb-0"><?php echo date('d/m/Y', strtotime($student['admission_date'])); ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Caste/Category</label>
                        <p class="mb-0"><?php echo htmlspecialchars($student['caste_category'] ?? 'Not specified'); ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Religion</label>
                        <p class="mb-0"><?php echo htmlspecialchars($student['religion'] ?? 'Not specified'); ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Blood Group</label>
                        <p class="mb-0"><?php echo htmlspecialchars($student['blood_group'] ?? 'Not specified'); ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nationality</label>
                        <p class="mb-0"><?php echo htmlspecialchars($student['nationality'] ?? 'Indian'); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Contact Information</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Mobile Number</label>
                        <p class="mb-0"><?php echo htmlspecialchars($student['mobile'] ?? 'Not provided'); ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Email</label>
                        <p class="mb-0"><?php echo htmlspecialchars($student['email'] ?? 'Not provided'); ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Aadhar Number</label>
                        <p class="mb-0"><?php echo htmlspecialchars($student['aadhar_number'] ?? 'Not provided'); ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Samagra Number</label>
                        <p class="mb-0"><?php echo htmlspecialchars($student['samagra_number'] ?? 'Not provided'); ?></p>
                    </div>
                </div>

                <hr>

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-bold">Address</label>
                        <p class="mb-0"><?php echo nl2br(htmlspecialchars($student['address'] ?? 'Not provided')); ?></p>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Permanent Address</label>
                        <p class="mb-0"><?php echo nl2br(htmlspecialchars($student['permanent_address'] ?? 'Not provided')); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Family Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Family Information</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Father's Name</label>
                        <p class="mb-0"><?php echo htmlspecialchars($student['father_name'] ?? 'Not provided'); ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Mother's Name</label>
                        <p class="mb-0"><?php echo htmlspecialchars($student['mother_name'] ?? 'Not provided'); ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Guardian's Name</label>
                        <p class="mb-0"><?php echo htmlspecialchars($student['guardian_name'] ?? 'Not provided'); ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Guardian's Contact</label>
                        <p class="mb-0"><?php echo htmlspecialchars($student['guardian_contact'] ?? 'Not provided'); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Academic Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Academic Information</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Previous School</label>
                        <p class="mb-0"><?php echo htmlspecialchars($student['previous_school'] ?? 'Not provided'); ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Medical Conditions</label>
                        <p class="mb-0"><?php echo htmlspecialchars($student['medical_conditions'] ?? 'None specified'); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Documents -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Documents</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Aapaar ID</label>
                        <p class="mb-0"><?php echo htmlspecialchars($student['apaar_id'] ?? 'Not provided'); ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">PAN Number</label>
                        <p class="mb-0"><?php echo htmlspecialchars($student['pan_number'] ?? 'Not provided'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>