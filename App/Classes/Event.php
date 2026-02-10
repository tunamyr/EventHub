<?php
namespace App\Classes;

use PDO;

class Event {
    protected $db;
    
    // Status constants
    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Find event by ID
    public function findById($id) {
        $stmt = $this->db->prepare("SELECT e.*, u.name as organizer_name, u.organization,
                                    (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id) as registered_count 
                                    FROM events e 
                                    JOIN users u ON e.organizer_id = u.id 
                                    WHERE e.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Find approved event by ID (for public view)
    public function findApprovedById($id) {
        $stmt = $this->db->prepare("SELECT e.*, u.name as organizer_name, u.organization,
                                    (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id) as registered_count 
                                    FROM events e 
                                    JOIN users u ON e.organizer_id = u.id 
                                    WHERE e.id = ? AND e.status = 'approved'");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Get all approved events with optional search
    public function getApprovedEvents($search = []) {
        $where = "WHERE e.status = 'approved'";
        $params = [];
        
        if (!empty($search['title'])) {
            $where .= " AND e.title LIKE ?";
            $params[] = "%{$search['title']}%";
        }
        if (!empty($search['artist'])) {
            $where .= " AND e.artist LIKE ?";
            $params[] = "%{$search['artist']}%";
        }
        if (!empty($search['location'])) {
            $where .= " AND (e.location LIKE ? OR e.venue LIKE ?)";
            $params[] = "%{$search['location']}%";
            $params[] = "%{$search['location']}%";
        }
        if (!empty($search['date'])) {
            $where .= " AND e.event_date = ?";
            $params[] = $search['date'];
        }
        
        $sql = "SELECT e.*, u.name as organizer_name, 
                (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id) as registered_count 
                FROM events e 
                JOIN users u ON e.organizer_id = u.id 
                $where 
                ORDER BY e.event_date ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get events by organizer
    public function getByOrganizer($organizerId, $status = null) {
        $where = "WHERE e.organizer_id = ?";
        $params = [$organizerId];
        
        if ($status) {
            $where .= " AND e.status = ?";
            $params[] = $status;
        }
        
        $stmt = $this->db->prepare("SELECT e.*, 
                                    (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id) as registered_count 
                                    FROM events e 
                                    $where 
                                    ORDER BY e.created_at DESC");
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get all events (for admin)
    public function getAll($status = null) {
        $where = "";
        if ($status) {
            $where = "WHERE e.status = '$status'";
        }
        
        $stmt = $this->db->query("SELECT e.*, u.name as organizer_name, 
                                  (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id) as registered_count 
                                  FROM events e 
                                  JOIN users u ON e.organizer_id = u.id 
                                  $where 
                                  ORDER BY e.created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Create new event
    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO events (organizer_id, title, description, artist, venue, location, event_date, event_time, capacity, price, poster, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
        
        return $stmt->execute([
            $data['organizer_id'],
            $data['title'],
            $data['description'],
            $data['artist'],
            $data['venue'],
            $data['location'],
            $data['event_date'],
            $data['event_time'],
            $data['capacity'],
            $data['price'],
            $data['poster']
        ]);
    }
    
    // Update event
    public function update($id, $data, $organizerId = null) {
        $sql = "UPDATE events SET title = ?, description = ?, artist = ?, venue = ?, location = ?, event_date = ?, event_time = ?, capacity = ?, price = ?, poster = ?";
        $params = [
            $data['title'],
            $data['description'],
            $data['artist'],
            $data['venue'],
            $data['location'],
            $data['event_date'],
            $data['event_time'],
            $data['capacity'],
            $data['price'],
            $data['poster']
        ];
        
        if (isset($data['status'])) {
            $sql .= ", status = ?";
            $params[] = $data['status'];
        }
        
        $sql .= " WHERE id = ?";
        $params[] = $id;
        
        if ($organizerId) {
            $sql .= " AND organizer_id = ?";
            $params[] = $organizerId;
        }
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
    
    // Update event status
    public function updateStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE events SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }
    
    // Delete event
    public function delete($id, $organizerId = null) {
        $sql = "DELETE FROM events WHERE id = ?";
        $params = [$id];
        
        if ($organizerId) {
            $sql .= " AND organizer_id = ?";
            $params[] = $organizerId;
        }
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
    
    // Get event count
    public function getCount($organizerId = null, $status = null) {
        $where = "WHERE 1=1";
        if ($organizerId) {
            $where .= " AND organizer_id = $organizerId";
        }
        if ($status) {
            $where .= " AND status = '$status'";
        }
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM events $where");
        return $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    }
    
    // Get events for JSON API
    public function getApprovedEventsForAPI() {
        $stmt = $this->db->query("SELECT e.id, e.title, e.description, e.artist, e.venue, e.location, 
                                  e.event_date, e.event_time, e.capacity, e.price, e.poster, e.status,
                                  u.name as organizer_name, u.organization,
                                  (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id) as registered_count 
                                  FROM events e 
                                  JOIN users u ON e.organizer_id = u.id 
                                  WHERE e.status = 'approved' 
                                  ORDER BY e.event_date ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get events by organizer for API
    public function getByOrganizerForAPI($organizerId) {
        $stmt = $this->db->prepare("SELECT e.id, e.title, e.description, e.artist, e.venue, e.location, 
                                    e.event_date, e.event_time, e.capacity, e.price, e.poster, e.status,
                                    (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id) as registered_count 
                                    FROM events e 
                                    WHERE e.organizer_id = ? AND e.status = 'approved' 
                                    ORDER BY e.event_date ASC");
        $stmt->execute([$organizerId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

