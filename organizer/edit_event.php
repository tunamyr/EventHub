<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Classes\Event;
use App\Classes\FileUpload;
use App\Classes\Auth;

Auth::requireApprovedOrganizer();

$eventModel = new Event();
$fileUpload = new FileUpload('../uploads/');

$id = $_GET['id'] ?? 0;
$organizer_id = Auth::getUserId();

if (!$id) {
    Auth::redirect('events.php');
}

// Get event data (only if it belongs to this organizer)
$event = $eventModel->findById($id);

if (!$event || $event['organizer_id'] != $organizer_id) {
    Auth::redirect('events.php');
}

$error = '';
$success = '';

// Sticky form values
$title = $event['title'];
$description = $event['description'];
$artist = $event['artist'];
$venue = $event['venue'];
$location = $event['location'];
$event_date = $event['event_date'];
$event_time = $event['event_time'];
$capacity = $event['capacity'];
$price = $event['price'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $artist = trim($_POST['artist'] ?? '');
    $venue = trim($_POST['venue'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $event_date = $_POST['event_date'] ?? '';
    $event_time = $_POST['event_time'] ?? '';
    $capacity = intval($_POST['capacity'] ?? 100);
    $price = floatval($_POST['price'] ?? 0);
    
    // Validation
    if (empty($title) || empty($venue) || empty($location) || empty($event_date) || empty($event_time)) {
        $error = 'Please fill in all required fields.';
    } else {
        // Handle file upload if new poster provided
        $poster = $event['poster'];
        
        if (isset($_FILES['poster']) && $_FILES['poster']['error'] === UPLOAD_ERR_OK) {
            $result = $fileUpload->upload($_FILES['poster'], 'event_' . $id);
            
            if ($result['success']) {
                // Delete old poster
                $fileUpload->delete($event['poster']);
                $poster = $result['filename'];
            } else {
                $error = $result['error'];
            }
        }
        
        if (!$error) {
            $data = [
                'title' => $title,
                'description' => $description,
                'artist' => $artist,
                'venue' => $venue,
                'location' => $location,
                'event_date' => $event_date,
                'event_time' => $event_time,
                'capacity' => $capacity,
                'price' => $price,
                'poster' => $poster
            ];
            
            if ($eventModel->update($id, $data, $organizer_id)) {
                $success = 'Event updated successfully.';
            } else {
                $error = 'Failed to update event.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event - EventHub</title>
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
        <div class="form-container" style="max-width:700px;">
            <h2>Edit Event</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?= Auth::sanitize($error) ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?= Auth::sanitize($success) ?></div>
            <?php endif; ?>
            
            <div class="alert alert-info">
                Current Status: <span class="status-badge status-<?= $event['status'] ?>"><?= $event['status'] ?></span>
            </div>
            
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Event Title *</label>
                    <input type="text" id="title" name="title" value="<?= Auth::sanitize($title) ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="artist">Artist / Performer</label>
                    <input type="text" id="artist" name="artist" value="<?= Auth::sanitize($artist) ?>">
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description"><?= Auth::sanitize($description) ?></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="venue">Venue *</label>
                        <input type="text" id="venue" name="venue" value="<?= Auth::sanitize($venue) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="location">Location *</label>
                        <input type="text" id="location" name="location" value="<?= Auth::sanitize($location) ?>" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="event_date">Event Date *</label>
                        <input type="date" id="event_date" name="event_date" value="<?= Auth::sanitize($event_date) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="event_time">Event Time *</label>
                        <input type="time" id="event_time" name="event_time" value="<?= Auth::sanitize($event_time) ?>" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="capacity">Capacity</label>
                        <input type="number" id="capacity" name="capacity" value="<?= $capacity ?>" min="1">
                    </div>
                    
                    <div class="form-group">
                        <label for="price">Ticket Price (₺)</label>
                        <input type="number" id="price" name="price" value="<?= $price ?>" min="0" step="0.01">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Current Poster</label>
                    <img src="../uploads/<?= Auth::sanitize($event['poster']) ?>" style="max-width:200px;border-radius:10px;margin-top:10px;"
                         onerror="this.onerror=null;this.style.background='#1a1a2e';this.style.minHeight='100px'">
                </div>
                
                <div class="form-group">
                    <label for="poster">New Poster (leave empty to keep current)</label>
                    <input type="file" id="poster" name="poster" accept="image/*">
                </div>
                
                <button type="submit" class="btn-submit">Update Event</button>
            </form>
            
            <p style="margin-top:20px;text-align:center;"><a href="events.php" style="color:#e94560;">← Back to Events</a></p>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 EventHub - Organizer Panel</p>
    </footer>
</body>
</html>
