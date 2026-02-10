<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require __DIR__ . '/../vendor/autoload.php';

use App\Classes\Event;

$eventModel = new Event();

// Get all approved events
$events = $eventModel->getApprovedEventsForAPI();

// Add full URL for poster images and calculate spots left
foreach ($events as &$event) {
    $event['poster_url'] = 'uploads/' . $event['poster'];
    $event['spots_left'] = $event['capacity'] - $event['registered_count'];
}

echo json_encode([
    "success" => true,
    "count" => count($events),
    "events" => $events
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
