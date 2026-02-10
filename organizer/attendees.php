<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Classes\Event;
use App\Classes\Registration;
use App\Classes\Auth;

Auth::requireApprovedOrganizer();

$eventModel = new Event();
$registrationModel = new Registration();

$event_id = $_GET['id'] ?? 0;
$organizer_id = Auth::getUserId();

if (!$event_id) {
    Auth::redirect('events.php');
}

// Get event data (only if it belongs to this organizer)
$event = $eventModel->findById($event_id);

if (!$event || $event['organizer_id'] != $organizer_id) {
    Auth::redirect('events.php');
}

// Get attendees
$attendees = $registrationModel->getEventAttendees($event_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Attendees - EventHub</title>
    <link href="../style.css" rel="stylesheet">
</head>
<body>
    <header>
        <div class="wrapper">
            <a href="../index.php" class="logo">🎵 <span>EventHub</span></a>
            <nav>
                <a href="../index.php">Public Site</a>
                <a href="index.php">Dashboard</a>
                <a href="events.php" class="active">My Events</a>
                <a href="add_event.php">Add Event</a>
                <span class="user-info">
                    <span class="role-badge">Organizer</span>
                    <?= Auth::sanitize(Auth::getUserName()) ?>
                </span>
                <a href="../logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="dashboard-header">
            <h2>Attendees for: <?= Auth::sanitize($event['title']) ?></h2>
        </div>

        <div class="alert alert-info">
            📅 <?= date('M d, Y', strtotime($event['event_date'])) ?> at <?= date('H:i', strtotime($event['event_time'])) ?> | 
            📍 <?= Auth::sanitize($event['venue']) ?>, <?= Auth::sanitize($event['location']) ?> | 
            👥 <?= count($attendees) ?> / <?= $event['capacity'] ?> registered
        </div>

        <?php if (count($attendees) > 0): ?>
            <div class="table-container">
                <table>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Registered At</th>
                    </tr>
                    <?php $i = 1; foreach ($attendees as $attendee): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= Auth::sanitize($attendee['name']) ?></td>
                            <td><?= Auth::sanitize($attendee['email']) ?></td>
                            <td><?= Auth::sanitize($attendee['phone'] ?? 'N/A') ?></td>
                            <td><?= date('M d, Y H:i', strtotime($attendee['registered_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h3>No attendees yet</h3>
                <p>No one has registered for this event yet.</p>
            </div>
        <?php endif; ?>
        
        <p style="margin-top:20px;"><a href="events.php" style="color:#e94560;">← Back to Events</a></p>
    </div>

    <footer>
        <p>&copy; 2025 EventHub - Organizer Panel</p>
    </footer>
</body>
</html>
