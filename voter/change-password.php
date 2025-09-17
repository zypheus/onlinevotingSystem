<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Check if user is logged in and is a voter
if (!isLoggedIn() || isAdmin()) {
    redirect('../auth/login.php');
}

$page_title = 'Change Password';
$success = '';
$error = '';

// Get user ID
$user_id = $_SESSION['user_id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validate input
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = 'All fields are required';
    } elseif ($new_password !== $confirm_password) {
        $error = 'New password and confirm password do not match';
    } elseif (strlen($new_password) < 8) {
        $error = 'New password must be at least 8 characters long';
    } else {
        try {
            // Get current user's password hash
            $stmt = $pdo->prepare('SELECT password FROM users WHERE id = ?');
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($current_password, $user['password'])) {
                // Current password is correct, update to new password
                $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
                $update_stmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
                
                if ($update_stmt->execute([$new_password_hash, $user_id])) {
                    $_SESSION['success'] = 'Password updated successfully';
                    redirect('profile.php');
                } else {
                    $error = 'Failed to update password. Please try again.';
                }
            } else {
                $error = 'Current password is incorrect';
            }
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Change Password</h1>
        <a href="profile.php" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Profile
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8 offset-lg-2">
            <!-- Change Password Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Update Your Password</h6>
                </div>
                <div class="card-body">
                    <form method="POST" id="changePasswordForm">
                        <div class="form-group">
                            <label for="current_password">Current Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="current_password" name="current_password" required>
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary toggle-password" type="button" data-target="current_password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="new_password">New Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="new_password" name="new_password" required>
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary toggle-password" type="button" data-target="new_password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <small class="form-text text-muted">Password must be at least 8 characters long</small>
                            <div class="progress mt-2" style="height: 5px;">
                                <div id="password-strength" class="progress-bar" role="progressbar" style="width: 0%"></div>
                            </div>
                            <small id="password-strength-text" class="form-text"></small>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_password">Confirm New Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary toggle-password" type="button" data-target="confirm_password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <div id="password-match" class="mt-1"></div>
                        </div>
                        
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <div class="form-group text-right">
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="fas fa-save fa-sm fa-fw mr-1"></i> Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Password Requirements Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Password Requirements</h6>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex align-items-center">
                            <i class="fas fa-check-circle text-success mr-2" id="length-check"></i>
                            <span>At least 8 characters long</span>
                        </li>
                        <li class="list-group-item d-flex align-items-center">
                            <i class="fas fa-check-circle text-success mr-2" id="uppercase-check"></i>
                            <span>At least one uppercase letter</span>
                        </li>
                        <li class="list-group-item d-flex align-items-center">
                            <i class="fas fa-check-circle text-success mr-2" id="lowercase-check"></i>
                            <span>At least one lowercase letter</span>
                        </li>
                        <li class="list-group-item d-flex align-items-center">
                            <i class="fas fa-check-circle text-success mr-2" id="number-check"></i>
                            <span>At least one number</span>
                        </li>
                        <li class="list-group-item d-flex align-items-center">
                            <i class="fas fa-check-circle text-success mr-2" id="special-check"></i>
                            <span>At least one special character (!@#$%^&*)</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
$(document).ready(function() {
    // Toggle password visibility
    $('.toggle-password').click(function() {
        const target = $(this).data('target');
        const input = $('#' + target);
        const icon = $(this).find('i');
        
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            input.attr('type', 'password');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });
    
    // Password strength checker
    $('#new_password').on('input', function() {
        const password = $(this).val();
        let strength = 0;
        let messages = [];
        
        // Check length
        if (password.length >= 8) {
            strength += 20;
            $('#length-check').removeClass('text-muted text-danger').addClass('text-success');
        } else {
            $('#length-check').removeClass('text-success').addClass('text-muted');
            messages.push('At least 8 characters');
        }
        
        // Check uppercase
        if (/[A-Z]/.test(password)) {
            strength += 20;
            $('#uppercase-check').removeClass('text-muted text-danger').addClass('text-success');
        } else {
            $('#uppercase-check').removeClass('text-success').addClass('text-muted');
            messages.push('Uppercase letter');
        }
        
        // Check lowercase
        if (/[a-z]/.test(password)) {
            strength += 20;
            $('#lowercase-check').removeClass('text-muted text-danger').addClass('text-success');
        } else {
            $('#lowercase-check').removeClass('text-success').addClass('text-muted');
            messages.push('Lowercase letter');
        }
        
        // Check number
        if (/[0-9]/.test(password)) {
            strength += 20;
            $('#number-check').removeClass('text-muted text-danger').addClass('text-success');
        } else {
            $('#number-check').removeClass('text-success').addClass('text-muted');
            messages.push('Number');
        }
        
        // Check special character
        if (/[!@#$%^&*]/.test(password)) {
            strength += 20;
            $('#special-check').removeClass('text-muted text-danger').addClass('text-success');
        } else {
            $('#special-check').removeClass('text-success').addClass('text-muted');
            messages.push('Special character (!@#$%^&*)');
        }
        
        // Update progress bar
        $('#password-strength').css('width', strength + '%');
        
        // Set progress bar color based on strength
        if (strength < 40) {
            $('#password-strength').removeClass('bg-warning bg-success').addClass('bg-danger');
            $('#password-strength-text').text('Weak').removeClass('text-warning text-success').addClass('text-danger');
        } else if (strength < 80) {
            $('#password-strength').removeClass('bg-danger bg-success').addClass('bg-warning');
            $('#password-strength-text').text('Moderate').removeClass('text-danger text-success').addClass('text-warning');
        } else {
            $('#password-strength').removeClass('bg-danger bg-warning').addClass('bg-success');
            $('#password-strength-text').text('Strong').removeClass('text-danger text-warning').addClass('text-success');
        }
        
        // Check if passwords match
        checkPasswordMatch();
    });
    
    // Check if passwords match
    $('#confirm_password').on('input', checkPasswordMatch);
    
    function checkPasswordMatch() {
        const password = $('#new_password').val();
        const confirmPassword = $('#confirm_password').val();
        
        if (confirmPassword.length === 0) {
            $('#password-match').html('');
            return;
        }
        
        if (password === confirmPassword) {
            $('#password-match').html('<span class="text-success"><i class="fas fa-check-circle"></i> Passwords match</span>');
            $('#submitBtn').prop('disabled', false);
        } else {
            $('#password-match').html('<span class="text-danger"><i class="fas fa-times-circle"></i> Passwords do not match</span>');
            $('#submitBtn').prop('disabled', true);
        }
    }
    
    // Form validation
    $('#changePasswordForm').submit(function(e) {
        const password = $('#new_password').val();
        let isValid = true;
        
        // Reset all error states
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
        
        // Check password strength
        if (password.length < 8) {
            showError('new_password', 'Password must be at least 8 characters long');
            isValid = false;
        }
        
        if (!/[A-Z]/.test(password)) {
            showError('new_password', 'Password must contain at least one uppercase letter');
            isValid = false;
        }
        
        if (!/[a-z]/.test(password)) {
            showError('new_password', 'Password must contain at least one lowercase letter');
            isValid = false;
        }
        
        if (!/[0-9]/.test(password)) {
            showError('new_password', 'Password must contain at least one number');
            isValid = false;
        }
        
        if (!/[!@#$%^&*]/.test(password)) {
            showError('new_password', 'Password must contain at least one special character (!@#$%^&*)');
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
        }
    });
    
    function showError(field, message) {
        $('#' + field).addClass('is-invalid');
        $('#' + field).after('<div class="invalid-feedback">' + message + '</div>');
    }
});
</script>
