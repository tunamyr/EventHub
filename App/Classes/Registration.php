<?php
namespace App\Classes;

use PDO;

class Registration {
    protected $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Check if user is registered for an event
    public function isRegistered($userId, $eventId) {
        $stmt = $this->db->prepare("SELECT id FROM registrations WHERE user_id = ? AND event_id = ?");
        $stmt->execute([$userId, $eventId]);
        return $stmt->fetch() !== false;
    }
    
    // Register user for an event
    public function register($userId, $eventId) {
        $stmt = $this->db->prepare("INSERT INTO registrations (user_id, event_id) VALUES (?, ?)");
        return $stmt->execute([$userId, $eventId]);
    }
    
    // Cancel registration
    public function cancel($userId, $eventId) {
        $stmt = $this->db->prepare("DELETE FROM registrations WHERE user_id = ? AND event_id = ?");
        return $stmt->execute([$userId, $eventId]);
    }
    
    // Get user's registrations
    public function getUserRegistrations($userId) {
        $stmt = $this->db->prepare("SELECT e.*, u.name as organizer_name, r.registered_at 
                                    FROM registrations r 
                                    JOIN events e ON r.event_id = e.id 
                                    JOIN users u ON e.organizer_id = u.id 
                                    WHERE r.user_id = ? 
                                    ORDER BY e.event_date ASC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get attendees for an event
    public function getEventAttendees($eventId) {
        $stmt = $this->db->prepare("SELECT u.*, r.registered_at 
                                    FROM registrations r 
                                    JOIN users u ON r.user_id = u.id 
                                    WHERE r.event_id = ? 
                                    ORDER BY r.registered_at DESC");
        $stmt->execute([$eventId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get registration count for an event
    public function getEventRegistrationCount($eventId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM registrations WHERE event_id = ?");
        $stmt->execute([$eventId]);
        return $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    }
    
    // Get total registrations count
    public function getTotalCount() {
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM registrations");
        return $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    }
    
    // Get registrations count for organizer's events
    public function getOrganizerRegistrationCount($organizerId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM registrations r 
                                    JOIN events e ON r.event_id = e.id 
                                    WHERE e.organizer_id = ?");
        $stmt->execute([$organizerId]);
        return $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    }
}

