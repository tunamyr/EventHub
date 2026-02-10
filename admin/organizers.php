<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Classes\User;
use App\Classes\Auth;

Auth::requireRole('admin');

$userModel = new User();

// Filter by status
$filter = $_GET['filter'] ?? 'all';
$organizers = $userModel->getOrganizers($filter);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Organizers - EventHub Admin</title>
    <link href="../style.css" rel="stylesheet">
</head>
<body>
    <header>
        <div class="wrapper">
            <a href="../index.php" class="logo">🎵 <span>EventHub</span></a>
            <nav>
                <a href="../index.php">Public Site</a>
                <a href="index.php">Dashboard</a>
                <a href="organizers.php" class="active">Organizers</a>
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
            <h2>Manage Organizers</h2>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success"><?= Auth::sanitize($_GET['success']) ?></div>
        <?php endif; ?>

        <!-- Filter Tabs -->
        <div class="tabs">
            <a href="organizers.php?filter=all" class="tab <?= $filter === 'all' ? 'active' : '' ?>">All</a>
            <a href="organizers.php?filter=pending" class="tab <?= $filter === 'pending' ? 'active' : '' ?>">Pending</a>
            <a href="organizers.php?filter=approved" class="tab <?= $filter === 'approved' ? 'active' : '' ?>">Approved</a>
            <a href="organizers.php?filter=inactive" class="tab <?= $filter === 'inactive' ? 'active' : '' ?>">Inactive</a>
        </div>

        <?php if (count($organizers) > 0): ?>
            <div class="table-container">
                <table>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Organization</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Registered</th>
                        <th>Actions</th>
                    </tr>
                    <?php foreach ($organizers as $org): ?>
                        <tr>
                            <td><?= Auth::sanitize($org['name']) ?></td>
                            <td><?= Auth::sanitize($org['email']) ?></td>
                            <td><?= Auth::sanitize($org['organization']) ?></td>
                            <td><?= Auth::sanitize($org['phone']) ?></td>
                            <td>
                                <?php if (!$org['is_active']): ?>
                                    <span class="status-badge status-rejected">Inactive</span>
                                <?php elseif ($org['is_approved']): ?>
                                    <span class="status-badge status-approved">Approved</span>
                                <?php else: ?>
                                    <span class="status-badge status-pending">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('M d, Y', strtotime($org['created_at'])) ?></td>
                            <td>
                                <?php if (!$org['is_approved'] && $org['is_active']): ?>
                                    <a href="approve_organizer.php?id=<?= $org['id'] ?>&action=approve" class="btn-action btn-approve">Approve</a>
                                <?php endif; ?>
                                
                                <?php if ($org['is_active']): ?>
                                    <a href="approve_organizer.php?id=<?= $org['id'] ?>&action=deactivate" class="btn-action btn-reject">Deactivate</a>
                                <?php else: ?>
                                    <a href="approve_organizer.php?id=<?= $org['id'] ?>&action=activate" class="btn-action btn-approve">Activate</a>
                                <?php endif; ?>
                                
                                <a href="delete_organizer.php?id=<?= $org['id'] ?>" class="btn-action btn-delete" onclick="return confirm('This will delete the organizer and all their events. Are you sure?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h3>No organizers found</h3>
                <p>No organizers match the selected filter.</p>
            </div>
        <?php endif; ?>
    </div>

    <footer>
        <p>&copy; 2025 EventHub - Admin Panel</p>
    </footer>
</body>
</html>
