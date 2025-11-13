<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Edit Student</h1>
        <p class="text-muted">Update information for <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></p>
    </div>
    <div>
        <a href="/admin/students/<?php echo $student['id']; ?>" class="btn btn-outline-info me-2">
            <i class="fas fa-eye me-1"></i>View Details
        </a>
        <a href="/admin/students" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Back to Students
        </a>
    </div>
</div>

<?php
$errors = $this->session->getTemp('validation_errors') ?? [];
$old = $this->session->getTemp('old_input') ?? $student; // Use student data if no old input
?>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger">
    <h6>Please correct the following errors:</h6>
    <ul class="mb-0">
        <?php foreach ($errors as $field => $fieldErrors): ?>
            <?php foreach ($fieldErrors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
    <input type="hidden" name="csrf_token" value="<?php echo $this->security->getCSRFToken(); ?>">

    <!-- Basic Information -->
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="mb-0">Basic Information</h6>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="scholar_number" class="form-label">Scholar Number <span class="text-danger">*</span></label>
                    <input type="text"
                           class="form-control <?php echo isset($errors['scholar_number']) ? 'is-invalid' : ''; ?>"
                           id="scholar_number"
                           name="scholar_number"
                           value="<?php echo htmlspecialchars($old['scholar_number'] ?? ''); ?>"
                           required>
                </div>
                <div class="col-md-4">
                    <label for="admission_number" class="form-label">Admission Number <span class="text-danger">*</span></label>
                    <input type="text"
                           class="form-control <?php echo isset($errors['admission_number']) ? 'is-invalid' : ''; ?>"
                           id="admission_number"
                           name="admission_number"
                           value="<?php echo htmlspecialchars($old['admission_number'] ?? ''); ?>"
                           required>
                </div>
                <div class="col-md-4">
                    <label for="admission_date" class="form-label">Admission Date <span class="text-danger">*</span></label>
                    <input type="date"
                           class="form-control <?php echo isset($errors['admission_date']) ? 'is-invalid' : ''; ?>"
                           id="admission_date"
                           name="admission_date"
                           value="<?php echo htmlspecialchars($old['admission_date'] ?? ''); ?>"
                           required>
                </div>
            </div>
        </div>
    </div>

    <!-- Personal Information -->
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="mb-0">Personal Information</h6>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                    <input type="text"
                           class="form-control <?php echo isset($errors['first_name']) ? 'is-invalid' : ''; ?>"
                           id="first_name"
                           name="first_name"
                           value="<?php echo htmlspecialchars($old['first_name'] ?? ''); ?>"
                           required>
                </div>
                <div class="col-md-4">
                    <label for="middle_name" class="form-label">Middle Name</label>
                    <input type="text"
                           class="form-control"
                           id="middle_name"
                           name="middle_name"
                           value="<?php echo htmlspecialchars($old['middle_name'] ?? ''); ?>">
                </div>
                <div class="col-md-4">
                    <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                    <input type="text"
                           class="form-control <?php echo isset($errors['last_name']) ? 'is-invalid' : ''; ?>"
                           id="last_name"
                           name="last_name"
                           value="<?php echo htmlspecialchars($old['last_name'] ?? ''); ?>"
                           required>
                </div>
                <div class="col-md-3">
                    <label for="date_of_birth" class="form-label">Date of Birth</label>
                    <input type="date"
                           class="form-control"
                           id="date_of_birth"
                           name="date_of_birth"
                           value="<?php echo htmlspecialchars($old['date_of_birth'] ?? ''); ?>">
                </div>
                <div class="col-md-3">
                    <label for="gender" class="form-label">Gender</label>
                    <select class="form-select" id="gender" name="gender">
                        <option value="">Select Gender</option>
                        <option value="Male" <?php echo ($old['gender'] ?? '') === 'Male' ? 'selected' : ''; ?>>Male</option>
                        <option value="Female" <?php echo ($old['gender'] ?? '') === 'Female' ? 'selected' : ''; ?>>Female</option>
                        <option value="Other" <?php echo ($old['gender'] ?? '') === 'Other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="blood_group" class="form-label">Blood Group</label>
                    <select class="form-select" id="blood_group" name="blood_group">
                        <option value="">Select Blood Group</option>
                        <option value="A+" <?php echo ($old['blood_group'] ?? '') === 'A+' ? 'selected' : ''; ?>>A+</option>
                        <option value="A-" <?php echo ($old['blood_group'] ?? '') === 'A-' ? 'selected' : ''; ?>>A-</option>
                        <option value="B+" <?php echo ($old['blood_group'] ?? '') === 'B+' ? 'selected' : ''; ?>>B+</option>
                        <option value="B-" <?php echo ($old['blood_group'] ?? '') === 'B-' ? 'selected' : ''; ?>>B-</option>
                        <option value="AB+" <?php echo ($old['blood_group'] ?? '') === 'AB+' ? 'selected' : ''; ?>>AB+</option>
                        <option value="AB-" <?php echo ($old['blood_group'] ?? '') === 'AB-' ? 'selected' : ''; ?>>AB-</option>
                        <option value="O+" <?php echo ($old['blood_group'] ?? '') === 'O+' ? 'selected' : ''; ?>>O+</option>
                        <option value="O-" <?php echo ($old['blood_group'] ?? '') === 'O-' ? 'selected' : ''; ?>>O-</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="photo" class="form-label">Student Photo</label>
                    <?php if (!empty($student['photo_path'])): ?>
                        <div class="mb-2">
                            <img src="<?php echo htmlspecialchars($student['photo_path']); ?>"
                                 alt="Current Photo"
                                 class="img-thumbnail"
                                 style="width: 80px; height: 80px; object-fit: cover;">
                        </div>
                    <?php endif; ?>
                    <input type="file"
                           class="form-control"
                           id="photo"
                           name="photo"
                           accept="image/*">
                    <div class="form-text">Accepted formats: JPG, PNG, GIF. Max size: 2MB</div>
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
                    <label for="class_id" class="form-label">Class <span class="text-danger">*</span></label>
                    <select class="form-select <?php echo isset($errors['class_id']) ? 'is-invalid' : ''; ?>"
                            id="class_id"
                            name="class_id"
                            required>
                        <option value="">Select Class</option>
                        <?php foreach ($classes as $class): ?>
                            <option value="<?php echo $class['id']; ?>"
                                    <?php echo ($old['class_id'] ?? '') == $class['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($class['class_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="section" class="form-label">Section</label>
                    <select class="form-select" id="section" name="section">
                        <option value="">Select Section</option>
                        <option value="A" <?php echo ($old['section'] ?? '') === 'A' ? 'selected' : ''; ?>>A</option>
                        <option value="B" <?php echo ($old['section'] ?? '') === 'B' ? 'selected' : ''; ?>>B</option>
                        <option value="C" <?php echo ($old['section'] ?? '') === 'C' ? 'selected' : ''; ?>>C</option>
                        <option value="D" <?php echo ($old['section'] ?? '') === 'D' ? 'selected' : ''; ?>>D</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="previous_school" class="form-label">Previous School</label>
                    <input type="text"
                           class="form-control"
                           id="previous_school"
                           name="previous_school"
                           value="<?php echo htmlspecialchars($old['previous_school'] ?? ''); ?>">
                </div>
                <div class="col-md-6">
                    <label for="medical_conditions" class="form-label">Medical Conditions</label>
                    <input type="text"
                           class="form-control"
                           id="medical_conditions"
                           name="medical_conditions"
                           value="<?php echo htmlspecialchars($old['medical_conditions'] ?? ''); ?>"
                           placeholder="Any medical conditions or allergies">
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
                    <label for="mobile" class="form-label">Mobile Number</label>
                    <input type="tel"
                           class="form-control"
                           id="mobile"
                           name="mobile"
                           value="<?php echo htmlspecialchars($old['mobile'] ?? ''); ?>"
                           pattern="[0-9]{10}">
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email"
                           class="form-control"
                           id="email"
                           name="email"
                           value="<?php echo htmlspecialchars($old['email'] ?? ''); ?>">
                </div>
                <div class="col-md-6">
                    <label for="aadhar_number" class="form-label">Aadhar Number</label>
                    <input type="text"
                           class="form-control"
                           id="aadhar_number"
                           name="aadhar_number"
                           value="<?php echo htmlspecialchars($old['aadhar_number'] ?? ''); ?>"
                           pattern="[0-9]{12}">
                </div>
                <div class="col-md-6">
                    <label for="samagra_number" class="form-label">Samagra Number</label>
                    <input type="text"
                           class="form-control"
                           id="samagra_number"
                           name="samagra_number"
                           value="<?php echo htmlspecialchars($old['samagra_number'] ?? ''); ?>">
                </div>
            </div>
        </div>
    </div>

    <!-- Address Information -->
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="mb-0">Address Information</h6>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="village" class="form-label">Village/City</label>
                    <input type="text"
                           class="form-control"
                           id="village"
                           name="village"
                           value="<?php echo htmlspecialchars($old['village'] ?? ''); ?>">
                </div>
                <div class="col-md-6">
                    <label for="nationality" class="form-label">Nationality</label>
                    <input type="text"
                           class="form-control"
                           id="nationality"
                           name="nationality"
                           value="<?php echo htmlspecialchars($old['nationality'] ?? 'Indian'); ?>">
                </div>
                <div class="col-12">
                    <label for="address" class="form-label">Current Address</label>
                    <textarea class="form-control"
                              id="address"
                              name="address"
                              rows="3"><?php echo htmlspecialchars($old['address'] ?? ''); ?></textarea>
                </div>
                <div class="col-12">
                    <label for="permanent_address" class="form-label">Permanent Address</label>
                    <textarea class="form-control"
                              id="permanent_address"
                              name="permanent_address"
                              rows="3"><?php echo htmlspecialchars($old['permanent_address'] ?? ''); ?></textarea>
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
                    <label for="father_name" class="form-label">Father's Name</label>
                    <input type="text"
                           class="form-control"
                           id="father_name"
                           name="father_name"
                           value="<?php echo htmlspecialchars($old['father_name'] ?? ''); ?>">
                </div>
                <div class="col-md-6">
                    <label for="mother_name" class="form-label">Mother's Name</label>
                    <input type="text"
                           class="form-control"
                           id="mother_name"
                           name="mother_name"
                           value="<?php echo htmlspecialchars($old['mother_name'] ?? ''); ?>">
                </div>
                <div class="col-md-6">
                    <label for="guardian_name" class="form-label">Guardian's Name</label>
                    <input type="text"
                           class="form-control"
                           id="guardian_name"
                           name="guardian_name"
                           value="<?php echo htmlspecialchars($old['guardian_name'] ?? ''); ?>">
                </div>
                <div class="col-md-6">
                    <label for="guardian_contact" class="form-label">Guardian's Contact</label>
                    <input type="tel"
                           class="form-control"
                           id="guardian_contact"
                           name="guardian_contact"
                           value="<?php echo htmlspecialchars($old['guardian_contact'] ?? ''); ?>"
                           pattern="[0-9]{10}">
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Information -->
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="mb-0">Additional Information</h6>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="caste_category" class="form-label">Caste/Category</label>
                    <input type="text"
                           class="form-control"
                           id="caste_category"
                           name="caste_category"
                           value="<?php echo htmlspecialchars($old['caste_category'] ?? ''); ?>">
                </div>
                <div class="col-md-4">
                    <label for="religion" class="form-label">Religion</label>
                    <input type="text"
                           class="form-control"
                           id="religion"
                           name="religion"
                           value="<?php echo htmlspecialchars($old['religion'] ?? ''); ?>">
                </div>
                <div class="col-md-4">
                    <label for="apaar_id" class="form-label">Aapaar ID</label>
                    <input type="text"
                           class="form-control"
                           id="apaar_id"
                           name="apaar_id"
                           value="<?php echo htmlspecialchars($old['apaar_id'] ?? ''); ?>">
                </div>
                <div class="col-md-6">
                    <label for="pan_number" class="form-label">PAN Number</label>
                    <input type="text"
                           class="form-control"
                           id="pan_number"
                           name="pan_number"
                           value="<?php echo htmlspecialchars($old['pan_number'] ?? ''); ?>"
                           pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}">
                </div>
            </div>
        </div>
    </div>

    <!-- Form Actions -->
    <div class="d-flex justify-content-end gap-2">
        <a href="/admin/students" class="btn btn-outline-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save me-1"></i>Update Student
        </button>
    </div>
</form>

<script>
// Form validation
(function () {
    'use strict'
    var forms = document.querySelectorAll('.needs-validation')
    Array.prototype.slice.call(forms).forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }
            form.classList.add('was-validated')
        }, false)
    })
})();
</script>