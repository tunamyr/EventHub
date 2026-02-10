<?php
require __DIR__ . '/vendor/autoload.php';

use App\Classes\Database;
use App\Classes\Event;
use App\Classes\Auth;

Auth::startSession();
$db = Database::getInstance();
$eventModel = new Event();

// Build search parameters
$search = [
    'title' => $_GET['title'] ?? '',
    'artist' => $_GET['artist'] ?? '',
    'location' => $_GET['location'] ?? '',
    'date' => $_GET['date'] ?? ''
];

// Get events
$events = $eventModel->getApprovedEvents($search);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventHub - Concert & Event Tracker</title>
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <header>
        <div class="wrapper">
            <a href="index.php" class="logo">🎵 <span>EventHub</span></a>
            <nav>
                <a href="index.php" class="active">Events</a>
                <a href="api/events.php">API</a>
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
        <div class="page-title">
            <h1>Discover Amazing Events</h1>
            <p>Find concerts, festivals, and live entertainment near you</p>
        </div>

        <!-- Search Section -->
        <div class="search-section">
            <form method="GET" action="" class="search-form">
                <div class="form-group">
                    <label for="title">Event Title</label>
                    <input type="text" id="title" name="title" value="<?= Auth::sanitize($search['title']) ?>" placeholder="Search by title...">
                </div>
                <div class="form-group">
                    <label for="artist">Artist</label>
                    <input type="text" id="artist" name="artist" value="<?= Auth::sanitize($search['artist']) ?>" placeholder="Artist name...">
                </div>
                <div class="form-group">
                    <label for="location">Location</label>
                    <input type="text" id="location" name="location" value="<?= Auth::sanitize($search['location']) ?>" placeholder="City or venue...">
                </div>
                <div class="form-group">
                    <label for="date">Date</label>
                    <input type="date" id="date" name="date" value="<?= Auth::sanitize($search['date']) ?>">
                </div>
                <button type="submit">🔍 Search</button>
            </form>
        </div>

        <!-- Events Grid -->
        <?php if (count($events) > 0): ?>
            <div class="events-grid">
                <?php foreach ($events as $event): ?>
                    <div class="event-card">
                        <div class="poster">
                            <img src="uploads/<?= Auth::sanitize($event['poster']) ?>" alt="<?= Auth::sanitize($event['title']) ?>" 
                                 onerror="this.onerror=null;this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22200%22><rect fill=%22%231a1a2e%22 width=%22400%22 height=%22200%22/><text fill=%22%23e94560%22 font-family=%22Arial%22 font-size=%2220%22 x=%22150%22 y=%22110%22>No Image</text></svg>'">
                            <span class="date-badge"><?= date('M d, Y', strtotime($event['event_date'])) ?></span>
                            <span class="price-badge">
                                <?= $event['price'] > 0 ? '₺' . number_format($event['price'], 0) : 'FREE' ?>
                            </span>
                        </div>
                        <div class="content">
                            <h3><?= Auth::sanitize($event['title']) ?></h3>
                            <p class="artist">🎤 <?= Auth::sanitize($event['artist']) ?></p>
                            <div class="meta">
                                <span>📍 <?= Auth::sanitize($event['venue']) ?>, <?= Auth::sanitize($event['location']) ?></span>
                                <span>🕐 <?= date('H:i', strtotime($event['event_time'])) ?></span>
                                <span>👥 <?= $event['registered_count'] ?> / <?= $event['capacity'] ?> registered</span>
                            </div>
                            <a href="event.php?id=<?= $event['id'] ?>" class="btn">View Details</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h3>No events found</h3>
                <p>Try adjusting your search criteria or check back later for new events.</p>
                <a href="index.php" class="btn-submit" style="display:inline-block;max-width:200px;">View All Events</a>
            </div>
        <?php endif; ?>
    </div>

    <footer>
        <p>&copy; 2025 EventHub - Concert & Event Tracking | 
           <a href="api/events.php">Events API</a> | 
           <a href="api/organizer_events.php">Organizer API</a>
        </p>
    </footer>
</body>
</html>
