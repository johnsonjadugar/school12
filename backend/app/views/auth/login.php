<?php
/**
 * Login Page View
 *
 * Displays the login form for user authentication
 */
?>

<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-lg border-0">
                <div class="card-body p-5">
                    <!-- Logo/Brand -->
                    <div class="text-center mb-4">
                        <img src="<?php echo defined('ASSETS_PATH') ? ASSETS_PATH : '/assets'; ?>/images/logo.png"
                             alt="School Logo"
                             class="mb-3"
                             height="60"
                             onerror="this.style.display='none'">
                        <h2 class="h4 text-primary mb-1"><?php echo htmlspecialchars(APP_NAME); ?></h2>
                        <p class="text-muted small">Please sign in to continue</p>
                    </div>

                    <!-- Database Error -->
                    <?php if (!empty($db_error)): ?>
                        <div class="alert alert-warning" role="alert">
                            <h6 class="alert-heading">
                                <i class="fas fa-exclamation-triangle me-1"></i>
                                Database Setup Required
                            </h6>
                            <p class="mb-2"><?php echo htmlspecialchars($db_error); ?></p>
                            <hr>
                            <p class="mb-2">To set up the database:</p>
                            <ol class="mb-0 small">
                                <li>Create a MySQL database named 'school_management'</li>
                                <li>Import the schema from <code>database/schema.sql</code></li>
                                <li>Refresh this page</li>
                            </ol>
                        </div>
                    <?php endif; ?>

                    <!-- Error Messages -->
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0">
                                <?php foreach ($errors as $field => $fieldErrors): ?>
                                    <?php foreach ($fieldErrors as $error): ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <!-- Login Form -->
                    <form id="loginForm" method="POST" action="/login" data-validate="true" <?php echo !empty($db_error) ? 'style="pointer-events: none; opacity: 0.6;"' : ''; ?>>
                        <!-- CSRF Token -->
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">

                        <!-- Username/Email Field -->
                        <div class="mb-3">
                            <label for="username" class="form-label">Username or Email</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-user"></i>
                                </span>
                                <input type="text"
                                       class="form-control <?php echo isset($errors['username']) ? 'is-invalid' : ''; ?>"
                                       id="username"
                                       name="username"
                                       value="<?php echo htmlspecialchars($old_input['username'] ?? ''); ?>"
                                       placeholder="Enter username or email"
                                       required
                                       autofocus>
                                <?php if (isset($errors['username'])): ?>
                                    <div class="invalid-feedback">
                                        <?php echo htmlspecialchars($errors['username'][0]); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Password Field -->
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password"
                                       class="form-control <?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>"
                                       id="password"
                                       name="password"
                                       placeholder="Enter password"
                                       required>
                                <?php if (isset($errors['password'])): ?>
                                    <div class="invalid-feedback">
                                        <?php echo htmlspecialchars($errors['password'][0]); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Remember Me & Forgot Password -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                <label class="form-check-label small" for="remember">
                                    Remember me
                                </label>
                            </div>
                            <a href="/forgot-password" class="small text-decoration-none">
                                Forgot password?
                            </a>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary w-100 mb-3" id="loginBtn">
                            <span class="spinner d-none me-2"></span>
                            Sign In
                        </button>
                    </form>

                    <!-- Back to Home -->
                    <div class="text-center">
                        <a href="/" class="text-decoration-none">
                            <i class="fas fa-arrow-left me-1"></i>
                            Back to Homepage
                        </a>
                    </div>
                </div>
            </div>

            <!-- Demo Credentials (Remove in production) -->
            <div class="card mt-3 border-warning">
                <div class="card-body">
                    <h6 class="card-title text-warning">
                        <i class="fas fa-info-circle me-1"></i>
                        Demo Credentials
                    </h6>
                    <div class="row g-2">
                        <div class="col-6">
                            <small class="text-muted d-block">Admin</small>
                            <code class="small">admin / admin123</code>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Teacher</small>
                            <code class="small">teacher1 / teacher123</code>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Student</small>
                            <code class="small">student1 / student123</code>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Cashier</small>
                            <code class="small">cashier1 / cashier123</code>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.min-vh-100 {
    min-height: 100vh;
}

.card {
    border-radius: 1rem;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 0.5rem;
    padding: 0.75rem 1rem;
    font-weight: 500;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.input-group-text {
    background-color: #f8f9fa;
    border-color: #dee2e6;
}

.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.spinner {
    width: 1rem;
    height: 1rem;
    border: 2px solid #ffffff;
    border-top: 2px solid transparent;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>

<script>
// Form submission handling
document.getElementById('loginForm').addEventListener('submit', function(e) {
    const btn = document.getElementById('loginBtn');
    const spinner = btn.querySelector('.spinner');

    // Show loading state
    btn.disabled = true;
    spinner.classList.remove('d-none');
    btn.innerHTML = '<span class="spinner me-2"></span>Signing in...';

    // Re-enable button after 10 seconds in case of error
    setTimeout(function() {
        btn.disabled = false;
        spinner.classList.add('d-none');
        btn.innerHTML = 'Sign In';
    }, 10000);
});

// Auto-focus username field
document.addEventListener('DOMContentLoaded', function() {
    const usernameField = document.getElementById('username');
    if (usernameField && !usernameField.value) {
        usernameField.focus();
    }

    // Re-enable button if page loads with errors
    const btn = document.getElementById('loginBtn');
    if (btn) {
        btn.disabled = false;
        const spinner = btn.querySelector('.spinner');
        if (spinner) {
            spinner.classList.add('d-none');
        }
        btn.innerHTML = 'Sign In';
    }
});
</script>