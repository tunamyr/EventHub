<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Classes\Registration;
use App\Classes\Auth;

Auth::requireRole('attendee');

$registrationModel = new Registration();

$event_id = $_GET['id'] ?? 0;
$user_id = Auth::getUserId();

if (!$event_id) {
    Auth::redirect('index.php');
}

// Cancel registration
$registrationModel->cancel($user_id, $event_id);

Auth::redirect('index.php?success=' . urlencode('Successfully cancelled your registration.'));
