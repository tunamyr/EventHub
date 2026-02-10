<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Classes\Event;
use App\Classes\FileUpload;
use App\Classes\Auth;

Auth::requireRole('admin');

$eventModel = new Event();
$fileUpload = new FileUpload('../uploads/');

$id = $_GET['id'] ?? 0;

if (!$id) {
    Auth::redirect('events.php');
}

// Get event poster to delete the file
$event = $eventModel->findById($id);

if ($event && $event['poster']) {
    $fileUpload->delete($event['poster']);
}

$eventModel->delete($id);

Auth::redirect('events.php?success=' . urlencode('Event deleted successfully.'));
