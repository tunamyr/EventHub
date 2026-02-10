<?php
require __DIR__ . '/vendor/autoload.php';

use App\Classes\User;
use App\Classes\Auth;

Auth::startSession();

$error = '';
$success = '';

// Sticky form values
$name = '';
$email = '';
$phone = '';
$organization = '';
$role = 'attendee';

// Redirect if already logged in
if (Auth::isLoggedIn()) {
    Auth::redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? 'attendee';
    $organization = trim($_POST['organization'] ?? '');
    
    // Validation
    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif ($role === 'organizer' && empty($organization)) {
        $error = 'Organization name is required for organizers.';
    } else {
        $userModel = new User();
        
        // Check if email already exists
        if ($userModel->emailExists($email)) {
            $error = 'This email is already registered.';
        } else {
            $data = [
                'email' => $email,
                'password' => $password,
                'name' => $name,
                'role' => $role,
                'phone' => $phone,
                'organization' => $organization
            ];
            
            if ($userModel->register($data)) {
                if ($role === 'organizer') {
                    $success = 'Registration successful! Your organizer account is pending admin approval.';
                } else {
                    Auth::redirect('login.php?registered=1');
                }
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Concert & Event Tracker</title>
    <link href="style.css" rel="stylesheet">
    <style>
        .organizer-fields { display: none; }
        .organizer-fields.show { display: block; }
    </style>
</head>
<body>
    <header>
        <div class="wrapper">
            <a href="index.php" class="logo">🎵 <span>EventHub</span></a>
            <nav>
                <a href="index.php">Events</a>
                <a href="login.php">Login</a>
                <a href="register.php" class="active btn-primary">Register</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="form-container">
            <h2>Create Account</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?= Auth::sanitize($error) ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?= Auth::sanitize($success) ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Register as:</label>
                    <div class="role-selection">
                        <div class="role-option">
                            <input type="radio" id="role_attendee" name="role" value="attendee" <?= $role === 'attendee' ? 'checked' : '' ?>>
                            <label for="role_attendee">👤 Attendee</label>
                        </div>
                        <div class="role-option">
                            <input type="radio" id="role_organizer" name="role" value="organizer" <?= $role === 'organizer' ? 'checked' : '' ?>>
                            <label for="role_organizer">🎤 Organizer</label>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" name="name" value="<?= Auth::sanitize($name) ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" value="<?= Auth::sanitize($email) ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" value="<?= Auth::sanitize($phone) ?>">
                </div>
                
                <div class="organizer-fields <?= $role === 'organizer' ? 'show' : '' ?>">
                    <div class="form-group">
                        <label for="organization">Organization Name *</label>
                        <input type="text" id="organization" name="organization" value="<?= Auth::sanitize($organization) ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password">Password * (min 6 characters)</label>
                    <input type="password" id="password" name="password" required minlength="6">
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm Password *</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                
                <button type="submit" class="btn-submit">Register</button>
            </form>
            
            <div class="form-footer">
                <p>Already have an account? <a href="login.php">Login here</a></p>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 EventHub - Concert & Event Tracking</p>
    </footer>
    
    <script>
        document.querySelectorAll('input[name="role"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                var orgFields = document.querySelector('.organizer-fields');
                if (this.value === 'organizer') {
                    orgFields.classList.add('show');
                } else {
                    orgFields.classList.remove('show');
                }
            });
        });
    </script>
</body>
</html>
