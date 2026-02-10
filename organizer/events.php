<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Classes\Event;
use App\Classes\Auth;

Auth::requireApprovedOrganizer();

$organizer_id = Auth::getUserId();
$eventModel = new Event();

// Filter by status
$filter = $_GET['filter'] ?? 'all';
$status = ($filter !== 'all') ? $filter : null;
$events = $eventModel->getByOrganizer($organizer_id, $status);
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
            <h2>My Events</h2>
            <a href="add_event.php" class="btn-action btn-approve" style="padding:12px 25px;">+ Add New Event</a>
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
                <h3>No events found</h3>
                <p>No events match the selected filter or you haven't created any events yet.</p>
                <a href="add_event.php" class="btn-submit" style="display:inline-block;max-width:200px;">Create Event</a>
            </div>
        <?php endif; ?>
    </div>

    <footer>
        <p>&copy; 2025 EventHub - Organizer Panel</p>
    </footer>
</body>
</html>
