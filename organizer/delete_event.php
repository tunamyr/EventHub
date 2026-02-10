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

// Get event poster to delete the file (only if it belongs to this organizer)
$event = $eventModel->findById($id);

if ($event && $event['organizer_id'] == $organizer_id) {
    if ($event['poster']) {
        $fileUpload->delete($event['poster']);
    }
    
    // Delete the event
    $eventModel->delete($id, $organizer_id);
}

Auth::redirect('events.php?success=' . urlencode('Event deleted successfully.'));
