<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Classes\User;
use App\Classes\Auth;

Auth::requireRole('admin');

$userModel = new User();

$id = $_GET['id'] ?? 0;

if (!$id) {
    Auth::redirect('organizers.php');
}

$userModel->delete($id);

Auth::redirect('organizers.php?success=' . urlencode('Organizer and their events deleted.'));
