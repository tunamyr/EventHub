<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Classes\Event;
use App\Classes\Auth;

Auth::requireRole('admin');

$eventModel = new Event();

// Filter by status
$filter = $_GET['filter'] ?? 'all';
$status = ($filter !== 'all') ? $filter : null;
$events = $eventModel->getAll($status);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Events - EventHub Admin</title>
    <link href="../style.css" rel="stylesheet">
</head>
<body>
    <header>
        <div class="wrapper">
            <a href="../index.php" class="logo">🎵 <span>EventHub</span></a>
            <nav>
                <a href="../index.php">Public Site</a>
                <a href="index.php">Dashboard</a>
                <a href="organizers.php">Organizers</a>
                <a href="events.php" class="active">Events</a>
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
            <h2>Manage Events</h2>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success"><?= Auth::sanitize($_GET['success']) ?></div>
        <?php endif; ?>

        <!-- Filter Tabs -->
        <div class="tabs">
            <a href="events.php?filter=all" class="tab <?= $filter === 'all' ? 'active' : '' ?>">All</a>
            <a href="events.php?filter=pending" class="tab <?= $filter === 'pending' ? 'active' : '' ?>">Pending</a>
            <a href="events.php?filter=approved" class="tab <?= $filter === 'approved' ? 'active' : '' ?>">Approved</a>
            <a href="events.php?filter=rejected" class="tab <?= $filter === 'rejected' ? 'active' : '' ?>">Rejected</a>
        </div>

        <?php if (count($events) > 0): ?>
            <div class="table-container">
                <table>
                    <tr>
                        <th>Poster</th>
                        <th>Title</th>
                        <th>Artist</th>
                        <th>Organizer</th>
                        <th>Date</th>
                        <th>Registered</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                    <?php foreach ($events as $event): ?>
                        <tr>
                            <td>
                                <img src="../uploads/<?= Auth::sanitize($event['poster']) ?>" class="table-thumbnail" 
                                     onerror="this.onerror=null;this.style.background='#1a1a2e';this.alt='N'">
                            </td>
                            <td><?= Auth::sanitize($event['title']) ?></td>
                            <td><?= Auth::sanitize($event['artist']) ?></td>
                            <td><?= Auth::sanitize($event['organizer_name']) ?></td>
                            <td><?= date('M d, Y', strtotime($event['event_date'])) ?></td>
                            <td><?= $event['registered_count'] ?> / <?= $event['capacity'] ?></td>
                            <td><span class="status-badge status-<?= $event['status'] ?>"><?= $event['status'] ?></span></td>
                            <td>
                                <?php if ($event['status'] === 'pending'): ?>
                                    <a href="update_event_status.php?id=<?= $event['id'] ?>&status=approved" class="btn-action btn-approve">Approve</a>
                                    <a href="update_event_status.php?id=<?= $event['id'] ?>&status=rejected" class="btn-action btn-reject">Reject</a>
                                <?php endif; ?>
                                <a href="edit_event.php?id=<?= $event['id'] ?>" class="btn-action btn-edit">Edit</a>
                                <a href="delete_event.php?id=<?= $event['id'] ?>" class="btn-action btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h3>No events found</h3>
                <p>No events match the selected filter.</p>
            </div>
        <?php endif; ?>
    </div>

    <footer>
        <p>&copy; 2025 EventHub - Admin Panel</p>
    </footer>
</body>
</html>
