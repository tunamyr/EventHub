<?php
require __DIR__ . '/vendor/autoload.php';

use App\Classes\Event;
use App\Classes\Registration;
use App\Classes\Auth;

Auth::startSession();

$event_id = $_GET['id'] ?? 0;

if (!$event_id) {
    Auth::redirect('index.php');
}

$eventModel = new Event();
$registrationModel = new Registration();

// Get event details
$event = $eventModel->findApprovedById($event_id);

if (!$event) {
    Auth::redirect('index.php');
}

// Check if user is already registered
$isRegistered = false;
if (Auth::isLoggedIn() && Auth::getUserRole() === 'attendee') {
    $isRegistered = $registrationModel->isRegistered(Auth::getUserId(), $event_id);
}

// Handle registration/cancellation
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && Auth::isLoggedIn() && Auth::getUserRole() === 'attendee') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'register') {
        // Check capacity
        if ($event['registered_count'] >= $event['capacity']) {
            $message = 'Sorry, this event is fully booked.';
            $messageType = 'error';
        } else {
            if ($registrationModel->register(Auth::getUserId(), $event_id)) {
                $message = 'Successfully registered for this event!';
                $messageType = 'success';
                $isRegistered = true;
                $event['registered_count']++;
            } else {
                $message = 'Registration failed. Please try again.';
                $messageType = 'error';
            }
        }
    } elseif ($action === 'cancel') {
        if ($registrationModel->cancel(Auth::getUserId(), $event_id)) {
            $message = 'Successfully cancelled your registration.';
            $messageType = 'success';
            $isRegistered = false;
            $event['registered_count']--;
        } else {
            $message = 'Cancellation failed. Please try again.';
            $messageType = 'error';
        }
    }
}

$spotsLeft = $event['capacity'] - $event['registered_count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Auth::sanitize($event['title']) ?> - EventHub</title>
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <header>
        <div class="wrapper">
            <a href="index.php" class="logo">🎵 <span>EventHub</span></a>
            <nav>
                <a href="index.php">Events</a>
                <?php if (Auth::isLoggedIn()): ?>
                    <?php if (Auth::getUserRole() === 'admin'): ?>
                        <a href="admin/index.php">Admin Panel</a>
                    <?php elseif (Auth::getUserRole() === 'organizer'): ?>
                        <a href="organizer/index.php">Dashboard</a>
                    <?php else: ?>
                        <a href="user/index.php">My Events</a>
                    <?php endif; ?>
                    <span class="user-info">
                        <span class="role-badge"><?= Auth::sanitize(Auth::getUserRole()) ?></span>
                        <?= Auth::sanitize(Auth::getUserName()) ?>
                    </span>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php" class="btn-primary">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <div class="container">
        <?php if ($message): ?>
            <div class="alert alert-<?= $messageType ?>"><?= Auth::sanitize($message) ?></div>
        <?php endif; ?>
        
        <div class="event-details">
            <div class="poster-section">
                <img src="uploads/<?= Auth::sanitize($event['poster']) ?>" alt="<?= Auth::sanitize($event['title']) ?>"
                     onerror="this.onerror=null;this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22600%22 height=%22500%22><rect fill=%22%231a1a2e%22 width=%22600%22 height=%22500%22/><text fill=%22%23e94560%22 font-family=%22Arial%22 font-size=%2224%22 x=%22240%22 y=%22260%22>No Image</text></svg>'">
            </div>
            <div class="info-section">
                <h1><?= Auth::sanitize($event['title']) ?></h1>
                <p class="artist-name">🎤 <?= Auth::sanitize($event['artist']) ?></p>
                
                <p class="description"><?= nl2br(Auth::sanitize($event['description'])) ?></p>
                
                <ul class="details-list">
                    <li>
                        <span>📅 Date</span>
                        <span><?= date('l, F d, Y', strtotime($event['event_date'])) ?></span>
                    </li>
                    <li>
                        <span>🕐 Time</span>
                        <span><?= date('H:i', strtotime($event['event_time'])) ?></span>
                    </li>
                    <li>
                        <span>📍 Venue</span>
                        <span><?= Auth::sanitize($event['venue']) ?></span>
                    </li>
                    <li>
                        <span>🌍 Location</span>
                        <span><?= Auth::sanitize($event['location']) ?></span>
                    </li>
                    <li>
                        <span>🎫 Capacity</span>
                        <span><?= $event['capacity'] ?> people (<?= $spotsLeft ?> spots left)</span>
                    </li>
                    <li>
                        <span>🎭 Organizer</span>
                        <span><?= Auth::sanitize($event['organizer_name']) ?></span>
                    </li>
                </ul>
                
                <p class="price-tag">
                    <?= $event['price'] > 0 ? '₺' . number_format($event['price'], 2) : 'FREE' ?>
                </p>
                
                <?php if (Auth::isLoggedIn() && Auth::getUserRole() === 'attendee'): ?>
                    <form method="POST" action="">
                        <?php if ($isRegistered): ?>
                            <input type="hidden" name="action" value="cancel">
                            <button type="submit" class="btn-register btn-cancel-reg">Cancel Registration</button>
                        <?php elseif ($spotsLeft > 0): ?>
                            <input type="hidden" name="action" value="register">
                            <button type="submit" class="btn-register">Register for Event</button>
                        <?php else: ?>
                            <button type="button" class="btn-register" disabled style="opacity:0.5;cursor:not-allowed;">Sold Out</button>
                        <?php endif; ?>
                    </form>
                <?php elseif (!Auth::isLoggedIn()): ?>
                    <a href="login.php" class="btn-register">Login to Register</a>
                <?php endif; ?>
                
                <p style="margin-top:20px;"><a href="index.php" style="color:#e94560;">← Back to Events</a></p>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 EventHub - Concert & Event Tracking</p>
    </footer>
</body>
</html>
