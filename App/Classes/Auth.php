<?php
namespace App\Classes;

class Auth {
    
    // Start session if not already started
    public static function startSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    // Check if user is logged in
    public static function isLoggedIn() {
        self::startSession();
        return isset($_SESSION['user_id']);
    }
    
    // Get current user's role
    public static function getUserRole() {
        self::startSession();
        return $_SESSION['role'] ?? 'guest';
    }
    
    // Get current user's ID
    public static function getUserId() {
        self::startSession();
        return $_SESSION['user_id'] ?? null;
    }
    
    // Get current user's name
    public static function getUserName() {
        self::startSession();
        return $_SESSION['user_name'] ?? null;
    }
    
    // Check if organizer is approved
    public static function isApprovedOrganizer() {
        self::startSession();
        return isset($_SESSION['role']) && $_SESSION['role'] === 'organizer' 
               && isset($_SESSION['is_approved']) && $_SESSION['is_approved'] == 1;
    }
    
    // Login user
    public static function login($user) {
        self::startSession();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['is_approved'] = $user['is_approved'];
    }
    
    // Logout user
    public static function logout() {
        self::startSession();
        session_destroy();
    }
    
    // Redirect to URL
    public static function redirect($url) {
        header("Location: $url");
        exit;
    }
    
    // Check if user has specific role, redirect if not
    public static function requireRole($role, $redirectTo = '../login.php') {
        if (!self::isLoggedIn() || self::getUserRole() !== $role) {
            self::redirect($redirectTo);
        }
    }
    
    // Require approved organizer
    public static function requireApprovedOrganizer($redirectTo = '../login.php') {
        if (!self::isLoggedIn() || self::getUserRole() !== 'organizer' || !self::isApprovedOrganizer()) {
            self::redirect($redirectTo);
        }
    }
    
    // Sanitize input
    public static function sanitize($data) {
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }
}

