<?php
require __DIR__ . '/vendor/autoload.php';

use App\Classes\User;
use App\Classes\Auth;

Auth::startSession();

$error = '';
$email = '';

// Redirect if already logged in
if (Auth::isLoggedIn()) {
    $role = Auth::getUserRole();
    if ($role === 'admin') Auth::redirect('admin/index.php');
    elseif ($role === 'organizer') Auth::redirect('organizer/index.php');
    else Auth::redirect('user/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        $userModel = new User();
        $user = $userModel->authenticate($email, $password);
        
        if ($user) {
            Auth::login($user);
            
            if ($user['role'] === 'admin') {
                Auth::redirect('admin/index.php');
            } elseif ($user['role'] === 'organizer') {
                Auth::redirect('organizer/index.php');
            } else {
                Auth::redirect('user/index.php');
            }
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Concert & Event Tracker</title>
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <header>
        <div class="wrapper">
            <a href="index.php" class="logo">🎵 <span>EventHub</span></a>
            <nav>
                <a href="index.php">Events</a>
                <a href="login.php" class="active">Login</a>
                <a href="register.php" class="btn-primary">Register</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="form-container">
            <h2>Welcome Back</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?= Auth::sanitize($error) ?></div>
            <?php endif; ?>
            
            <?php if (isset($_GET['registered'])): ?>
                <div class="alert alert-success">Registration successful! Please login.</div>
            <?php endif; ?>
            
            <?php if (isset($_GET['logout'])): ?>
                <div class="alert alert-info">You have been logged out.</div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="<?= Auth::sanitize($email) ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn-submit">Login</button>
            </form>
            
            <div class="form-footer">
                <p>Don't have an account? <a href="register.php">Register here</a></p>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 EventHub - Concert & Event Tracking</p>
    </footer>
</body>
</html>
