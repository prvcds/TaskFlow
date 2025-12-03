<?php
/**
 * User Model
 * 
 * Handles user authentication and database operations.
 */

require_once __DIR__ . '/../../config/database.php';

class User {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Create a new user
     * 
     * @param array $data
     * @return int User ID
     */
    public function create($data) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO users (username, email, password_hash)
                VALUES (:username, :email, :password_hash)
            ");
            
            $stmt->execute([
                'username' => $data['username'],
                'email' => $data['email'],
                'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT)
            ]);
            
            return $this->db->lastInsertId();
        } catch (PDOException $e) {
            error_log("User::create Error: " . $e->getMessage());
            throw new Exception("Failed to create user.");
        }
    }
    
    /**
     * Find user by username
     * 
     * @param string $username
     * @return array|false
     */
    public function findByUsername($username) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM users WHERE username = :username");
            $stmt->execute(['username' => $username]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("User::findByUsername Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Verify user credentials
     * 
     * @param string $username
     * @param string $password
     * @return array|false User data if valid, false otherwise
     */
    public function verify($username, $password) {
        $user = $this->findByUsername($username);
        
        if ($user && password_verify($password, $user['password_hash'])) {
            unset($user['password_hash']);
            return $user;
        }
        
        return false;
    }
    
    /**
     * Validate user data
     * 
     * @param array $data
     * @return array Array of validation errors
     */
    public function validate($data) {
        $errors = [];
        
        if (empty($data['username'])) {
            $errors['username'] = 'Username is required';
        } elseif (strlen($data['username']) < 3) {
            $errors['username'] = 'Username must be at least 3 characters';
        } elseif (strlen($data['username']) > 50) {
            $errors['username'] = 'Username must be 50 characters or less';
        }
        
        if (empty($data['email'])) {
            $errors['email'] = 'Email is required';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format';
        }
        
        if (empty($data['password'])) {
            $errors['password'] = 'Password is required';
        } elseif (strlen($data['password']) < 6) {
            $errors['password'] = 'Password must be at least 6 characters';
        }
        
        return $errors;
    }
}

