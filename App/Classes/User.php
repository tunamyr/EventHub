<?php
namespace App\Classes;

use PDO;

class User {
    protected $db;
    protected $id;
    protected $email;
    protected $name;
    protected $role;
    protected $isApproved;
    protected $isActive;
    protected $phone;
    protected $organization;
    
    // Role constants
    const ROLE_ADMIN = 'admin';
    const ROLE_ORGANIZER = 'organizer';
    const ROLE_ATTENDEE = 'attendee';
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Find user by ID
    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Find user by email
    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Authenticate user
    public function authenticate($email, $password) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ? AND is_active = 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
    
    // Register new user
    public function register($data) {
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        $isApproved = ($data['role'] === self::ROLE_ATTENDEE) ? 1 : 0;
        
        $stmt = $this->db->prepare("INSERT INTO users (email, password, name, role, is_approved, phone, organization) VALUES (?, ?, ?, ?, ?, ?, ?)");
        
        return $stmt->execute([
            $data['email'],
            $hashedPassword,
            $data['name'],
            $data['role'],
            $isApproved,
            $data['phone'] ?? null,
            $data['organization'] ?? null
        ]);
    }
    
    // Check if email exists
    public function emailExists($email) {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch() !== false;
    }
    
    // Get all organizers
    public function getOrganizers($filter = 'all') {
        $where = "WHERE role = 'organizer'";
        if ($filter === 'pending') {
            $where .= " AND is_approved = 0 AND is_active = 1";
        } elseif ($filter === 'approved') {
            $where .= " AND is_approved = 1 AND is_active = 1";
        } elseif ($filter === 'inactive') {
            $where .= " AND is_active = 0";
        }
        
        $stmt = $this->db->query("SELECT * FROM users $where ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Approve organizer
    public function approveOrganizer($id) {
        $stmt = $this->db->prepare("UPDATE users SET is_approved = 1 WHERE id = ? AND role = 'organizer'");
        return $stmt->execute([$id]);
    }
    
    // Deactivate user
    public function deactivate($id) {
        $stmt = $this->db->prepare("UPDATE users SET is_active = 0 WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    // Activate user
    public function activate($id) {
        $stmt = $this->db->prepare("UPDATE users SET is_active = 1 WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    // Delete user
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    // Get user counts
    public function getCount($role = null, $approved = null) {
        $where = "WHERE 1=1";
        if ($role) {
            $where .= " AND role = '$role'";
        }
        if ($approved !== null) {
            $where .= " AND is_approved = $approved";
        }
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM users $where");
        return $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    }
}

