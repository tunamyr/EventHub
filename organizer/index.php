<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Classes\Event;
use App\Classes\Registration;
use App\Classes\Auth;

Auth::startSession();

// Check if user is organizer
if (!Auth::isLoggedIn() || Auth::getUserRole() !== 'organizer') {
    Auth::redirect('../login.php');
}

$organizer_id = Auth::getUserId();
$is_approved = Auth::isApprovedOrganizer();

$eventModel = new Event();
$registrationModel = new Registration();

// Get statistics
$stats = [
    'total_events' => $eventModel->getCount($organizer_id),
    'approved_events' => $eventModel->getCount($organizer_id, 'approved'),
    'pending_events' => $eventModel->getCount($organizer_id, 'pending'),
    'total_registrations' => $registrationModel->getOrganizerRegistrationCount($organizer_id)
];

// Get recent events
$recentEvents = $eventModel->getByOrganizer($organizer_id);
$recentEvents = array_slice($recentEvents, 0, 5);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organizer Dashboard - EventHub</title>
    <link href="../style.css" rel="stylesheet">
</head>
<body>
    <header>
        <div class="wrapper">
            <a href="../index.php" class="logo">🎵 <span>EventHub</span></a>
            <nav>
                <a href="../index.php">Public Site</a>
                <a href="index.php" class="active">Dashboard</a>
                <?php if ($is_approved): ?>
                    <a href="events.php">My Events</a>
                    <a href="add_event.php">Add Event</a>
                <?php endif; ?>
                <span class="user-info">
                    <span class="role-badge">Organizer</span>
                    <?= Auth::sanitize(Auth::getUserName()) ?>
                </span>
                <a href="../logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <?php if (!$is_approved): ?>
            <div class="pending-notice">
                <h3>⏳ Account Pending Approval</h3>
                <p>Your organizer account is pending admin approval. You'll be able to create and manage events once approved.</p>
            </div>
        <?php else: ?>
            <div class="dashboard-header">
                <h2>Organizer Dashboard</h2>
                <a href="add_event.php" class="btn-action btn-approve" style="padding:12px 25px;">+ Add New Event</a>
            </div>

            <!-- Statistics -->
            <div class="dashboard-stats">
                <div class="stat-card">
                    <h3><?= $stats['total_events'] ?></h3>
                    <p>Total Events</p>
                </div>
                <div class="stat-card">
                    <h3><?= $stats['approved_events'] ?></h3>
                    <p>Approved Events</p>
                </div>
                <div class="stat-card">
                    <h3><?= $stats['pending_events'] ?></h3>
                    <p>Pending Events</p>
                </div>
                <div class="stat-card">
                    <h3><?= $stats['total_registrations'] ?></h3>
                    <p>Total Registrations</p>
                </div>
            </div>

            <!-- Recent Events -->
            <div class="dashboard-header" style="margin-top:40px;">
                <h2>Recent Events</h2>
                <a href="events.php" class="btn-action btn-view">View All</a>
            </div>
            
            <?php if (count($recentEvents) > 0): ?>
                <div class="table-container">
                    <table>
                        <tr>
                            <th>Poster</th>
                            <th>Title</th>
                            <th>Date</th>
                            <th>Registered</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                        <?php foreach ($recentEvents as $event): ?>
                            <tr>
                                <td>
                                    <img src="../uploads/<?= Auth::sanitize($event['poster']) ?>" class="table-thumbnail" 
                                         onerror="this.onerror=null;this.style.background='#1a1a2e';this.alt='N'">
                                </td>
                                <td><?= Auth::sanitize($event['title']) ?></td>
                                <td><?= date('M d, Y', strtotime($event['event_date'])) ?></td>
                                <td><?= $event['registered_count'] ?> / <?= $event['capacity'] ?></td>
                                <td><span class="status-badge status-<?= $event['status'] ?>"><?= $event['status'] ?></span></td>
                                <td>
                                    <a href="attendees.php?id=<?= $event['id'] ?>" class="btn-action btn-view">Attendees</a>
                                    <a href="edit_event.php?id=<?= $event['id'] ?>" class="btn-action btn-edit">Edit</a>
                                    <a href="delete_event.php?id=<?= $event['id'] ?>" class="btn-action btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <h3>No events yet</h3>
                    <p>Start creating events to see them here.</p>
                    <a href="add_event.php" class="btn-submit" style="display:inline-block;max-width:200px;">Create Event</a>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <footer>
        <p>&copy; 2025 EventHub - Organizer Panel</p>
    </footer>
</body>
</html>
