<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require __DIR__ . '/../vendor/autoload.php';

use App\Classes\Event;
use App\Classes\User;

$eventModel = new Event();
$userModel = new User();

// Get organizer ID from query parameter
$organizer_id = $_GET['organizer_id'] ?? null;

if (!$organizer_id) {
    // If no organizer_id provided, list all approved organizers
    $organizers = $userModel->getOrganizers('approved');
    
    // Simplify organizer data for API
    $organizerList = [];
    foreach ($organizers as $org) {
        $organizerList[] = [
            'id' => $org['id'],
            'name' => $org['name'],
            'organization' => $org['organization'],
            'email' => $org['email']
        ];
    }
    
    echo json_encode([
        "success" => true,
        "message" => "Provide ?organizer_id=ID to get events for a specific organizer",
        "organizers" => $organizerList
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

// Verify organizer exists and is approved
$organizer = $userModel->findById($organizer_id);

if (!$organizer || $organizer['role'] !== 'organizer' || !$organizer['is_approved'] || !$organizer['is_active']) {
    echo json_encode([
        "success" => false,
        "error" => "Organizer not found or not approved"
    ], JSON_PRETTY_PRINT);
    exit;
}

// Get approved events by this organizer
$events = $eventModel->getByOrganizerForAPI($organizer_id);

// Add full URL for poster images
foreach ($events as &$event) {
    $event['poster_url'] = 'uploads/' . $event['poster'];
    $event['spots_left'] = $event['capacity'] - $event['registered_count'];
}

echo json_encode([
    "success" => true,
    "organizer" => [
        "id" => $organizer['id'],
        "name" => $organizer['name'],
        "organization" => $organizer['organization'],
        "email" => $organizer['email']
    ],
    "event_count" => count($events),
    "events" => $events
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
