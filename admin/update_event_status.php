<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Classes\Event;
use App\Classes\Auth;

Auth::requireRole('admin');

$eventModel = new Event();

$id = $_GET['id'] ?? 0;
$status = $_GET['status'] ?? '';

if (!$id || !in_array($status, ['approved', 'rejected', 'pending'])) {
    Auth::redirect('events.php');
}

$eventModel->updateStatus($id, $status);

Auth::redirect('events.php?success=' . urlencode("Event status updated to $status."));
