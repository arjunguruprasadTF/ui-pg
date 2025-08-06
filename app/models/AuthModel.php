<?php
namespace App\Models;

use Core\Model;

class AuthModel extends Model {
    public function authenticateUser($email, $password) {
        // Validate input
        if (empty($email) || empty($password)) {
            return [
                'success' => false,
                'message' => 'Email and password are required'
            ];
        }

        try {
            // Get user by email
            $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(\PDO::FETCH_ASSOC);
            
            // Check if user exists
            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'Invalid email or password 1'
                ];
            }
            
            // Verify password
            echo "Password: $password";
            echo "Hashed Password: " . $user['password'];
            echo "Hash generated password: ".password_hash($password, PASSWORD_DEFAULT);
            if (!password_verify($password, $user['password'])) {
                return [
                    'success' => false,
                    'message' => 'Invalid email or password 2'
                ];
            }
            
            // Authentication successful
            return [
                'success' => true,
                'user' => $user
            ];
        } catch (\PDOException $e) {
            error_log("Authentication Error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred during authentication'
            ];
        }
    }

    public function createUser($name, $email, $password) {
        // Validate input
        if (empty($name) || empty($email) || empty($password)) {
            return [
                'success' => false,
                'message' => 'Name, email, and password are required'
            ];
        }

        try {
            // Check if email already exists
            $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                return [
                    'success' => false,
                    'message' => 'Email already in use'
                ];
            }
            
            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert new user
            $stmt = $this->db->prepare(
                "INSERT INTO users (name, email, password, created_at) VALUES (?, ?, ?, NOW())"
            );
            $result = $stmt->execute([$name, $email, $hashedPassword]);
            
            if ($result) {
                return [
                    'success' => true,
                    'user_id' => $this->db->lastInsertId()
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to create user'
                ];
            }
        } catch (\PDOException $e) {
            error_log("User Creation Error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred during user creation'
            ];
        }
    }
}
