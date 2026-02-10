<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Classes\User;
use App\Classes\Event;
use App\Classes\Registration;
use App\Classes\Auth;

Auth::requireRole('admin');

$userModel = new User();
$eventModel = new Event();
$registrationModel = new Registration();

// Get statistics
$stats = [
    'total_organizers' => $userModel->getCount('organizer'),
    'pending_organizers' => $userModel->getCount('organizer', 0),
    'total_events' => $eventModel->getCount(),
    'total_attendees' => $userModel->getCount('attendee'),
    'total_registrations' => $registrationModel->getTotalCount()
];

// Get recent pending organizers
$pendingOrganizers = $userModel->getOrganizers('pending');
$pendingOrganizers = array_slice($pendingOrganizers, 0, 5);

// Get recent events
$recentEvents = $eventModel->getAll();
$recentEvents = array_slice($recentEvents, 0, 5);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - EventHub</title>
    <link href="../style.css" rel="stylesheet">
</head>
<body>
    <header>
        <div class="wrapper">
            <a href="../index.php" class="logo">🎵 <span>EventHub</span></a>
            <nav>
                <a href="../index.php">Public Site</a>
                <a href="index.php" class="active">Dashboard</a>
                <a href="organizers.php">Organizers</a>
                <a href="events.php">Events</a>
                <span class="user-info">
                    <span class="role-badge">Admin</span>
                    <?= Auth::sanitize(Auth::getUserName()) ?>
                </span>
                <a href="../logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="dashboard-header">
            <h2>Admin Dashboard</h2>
        </div>

        <!-- Statistics -->
        <div class="dashboard-stats">
            <div class="stat-card">
                <h3><?= $stats['total_organizers'] ?></h3>
                <p>Total Organizers</p>
            </div>
            <div class="stat-card">
                <h3><?= $stats['pending_organizers'] ?></h3>
                <p>Pending Approval</p>
            </div>
            <div class="stat-card">
                <h3><?= $stats['total_events'] ?></h3>
                <p>Total Events</p>
            </div>
            <div class="stat-card">
                <h3><?= $stats['total_attendees'] ?></h3>
                <p>Total Attendees</p>
            </div>
            <div class="stat-card">
                <h3><?= $stats['total_registrations'] ?></h3>
                <p>Event Registrations</p>
            </div>
        </div>

        <!-- Pending Organizers -->
        <div class="dashboard-header" style="margin-top:40px;">
            <h2>Pending Organizer Approvals</h2>
            <a href="organizers.php" class="btn-action btn-view">View All</a>
        </div>
        
        <?php if (count($pendingOrganizers) > 0): ?>
            <div class="table-container">
                <table>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Organization</th>
                        <th>Registered</th>
                        <th>Actions</th>
                    </tr>
                    <?php foreach ($pendingOrganizers as $org): ?>
                        <tr>
                            <td><?= Auth::sanitize($org['name']) ?></td>
                            <td><?= Auth::sanitize($org['email']) ?></td>
                            <td><?= Auth::sanitize($org['organization']) ?></td>
                            <td><?= date('M d, Y', strtotime($org['created_at'])) ?></td>
                            <td>
                                <a href="approve_organizer.php?id=<?= $org['id'] ?>&action=approve" class="btn-action btn-approve">Approve</a>
                                <a href="approve_organizer.php?id=<?= $org['id'] ?>&action=reject" class="btn-action btn-reject">Reject</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <p>No pending organizer approvals.</p>
            </div>
        <?php endif; ?>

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
                        <th>Organizer</th>
                        <th>Date</th>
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
                            <td><?= Auth::sanitize($event['organizer_name']) ?></td>
                            <td><?= date('M d, Y', strtotime($event['event_date'])) ?></td>
                            <td><span class="status-badge status-<?= $event['status'] ?>"><?= $event['status'] ?></span></td>
                            <td>
                                <a href="edit_event.php?id=<?= $event['id'] ?>" class="btn-action btn-edit">Edit</a>
                                <a href="delete_event.php?id=<?= $event['id'] ?>" class="btn-action btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <p>No events yet.</p>
            </div>
        <?php endif; ?>
    </div>

    <footer>
        <p>&copy; 2025 EventHub - Admin Panel</p>
    </footer>
</body>
</html>
