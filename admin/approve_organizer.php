<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Classes\User;
use App\Classes\Auth;

Auth::requireRole('admin');

$userModel = new User();

$id = $_GET['id'] ?? 0;
$action = $_GET['action'] ?? '';

if (!$id || !$action) {
    Auth::redirect('organizers.php');
}

$success = '';

switch ($action) {
    case 'approve':
        $userModel->approveOrganizer($id);
        $success = 'Organizer approved successfully.';
        break;
        
    case 'reject':
        $userModel->delete($id);
        $success = 'Organizer rejected and removed.';
        break;
        
    case 'deactivate':
        $userModel->deactivate($id);
        $success = 'Organizer deactivated.';
        break;
        
    case 'activate':
        $userModel->activate($id);
        $success = 'Organizer activated.';
        break;
}

Auth::redirect('organizers.php?success=' . urlencode($success));
