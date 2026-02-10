<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Classes\Registration;
use App\Classes\Auth;

Auth::requireRole('attendee');

$user_id = Auth::getUserId();
$registrationModel = new Registration();

// Get user's registered events
$registrations = $registrationModel->getUserRegistrations($user_id);

// Separate into upcoming and past events
$upcoming = [];
$past = [];
$today = date('Y-m-d');

foreach ($registrations as $reg) {
    if ($reg['event_date'] >= $today) {
        $upcoming[] = $reg;
    } else {
        $past[] = $reg;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Events - EventHub</title>
    <link href="../style.css" rel="stylesheet">
</head>
<body>
    <header>
        <div class="wrapper">
            <a href="../index.php" class="logo">🎵 <span>EventHub</span></a>
            <nav>
                <a href="../index.php">Browse Events</a>
                <a href="index.php" class="active">My Events</a>
                <span class="user-info">
                    <span class="role-badge">Attendee</span>
                    <?= Auth::sanitize(Auth::getUserName()) ?>
                </span>
                <a href="../logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="page-title">
            <h1>My Registered Events</h1>
            <p>View and manage your event registrations</p>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success"><?= Auth::sanitize($_GET['success']) ?></div>
        <?php endif; ?>

        <!-- Upcoming Events -->
        <div class="dashboard-header">
            <h2>🎫 Upcoming Events (<?= count($upcoming) ?>)</h2>
        </div>
        
        <?php if (count($upcoming) > 0): ?>
            <div class="events-grid">
                <?php foreach ($upcoming as $event): ?>
                    <div class="event-card">
                        <div class="poster">
                            <img src="../uploads/<?= Auth::sanitize($event['poster']) ?>" alt="<?= Auth::sanitize($event['title']) ?>"
                                 onerror="this.onerror=null;this.style.background='#1a1a2e';this.style.minHeight='200px'">
                            <span class="date-badge"><?= date('M d', strtotime($event['event_date'])) ?></span>
                            <span class="price-badge"><?= $event['price'] > 0 ? '₺' . number_format($event['price'], 0) : 'FREE' ?></span>
                        </div>
                        <div class="content">
                            <h3><?= Auth::sanitize($event['title']) ?></h3>
                            <p class="artist">🎤 <?= Auth::sanitize($event['artist']) ?></p>
                            <div class="meta">
                                <span>📍 <?= Auth::sanitize($event['venue']) ?></span>
                                <span>🕐 <?= date('H:i', strtotime($event['event_time'])) ?></span>
                                <span>✅ Registered: <?= date('M d', strtotime($event['registered_at'])) ?></span>
                            </div>
                            <a href="cancel_registration.php?id=<?= $event['id'] ?>" class="btn btn-secondary" onclick="return confirm('Are you sure you want to cancel?')">Cancel Registration</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <p>You don't have any upcoming events.</p>
                <a href="../index.php" class="btn-submit" style="display:inline-block;max-width:200px;">Browse Events</a>
            </div>
        <?php endif; ?>

        <!-- Past Events -->
        <?php if (count($past) > 0): ?>
            <div class="dashboard-header" style="margin-top:50px;">
                <h2>📅 Past Events (<?= count($past) ?>)</h2>
            </div>
            
            <div class="table-container">
                <table>
                    <tr>
                        <th>Poster</th>
                        <th>Event</th>
                        <th>Artist</th>
                        <th>Date</th>
                        <th>Venue</th>
                    </tr>
                    <?php foreach ($past as $event): ?>
                        <tr style="opacity:0.7;">
                            <td>
                                <img src="../uploads/<?= Auth::sanitize($event['poster']) ?>" class="table-thumbnail" 
                                     onerror="this.onerror=null;this.style.background='#1a1a2e';this.alt='N'">
                            </td>
                            <td><?= Auth::sanitize($event['title']) ?></td>
                            <td><?= Auth::sanitize($event['artist']) ?></td>
                            <td><?= date('M d, Y', strtotime($event['event_date'])) ?></td>
                            <td><?= Auth::sanitize($event['venue']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <footer>
        <p>&copy; 2025 EventHub - Concert & Event Tracking</p>
    </footer>
</body>
</html>
