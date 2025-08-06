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
                    'message' => 'Invalid email or password'
                ];
            }
            
            // Verify password
            if (!password_verify($password, $user['password'])) {
                return [
                    'success' => false,
                    'message' => 'Invalid email or password'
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
}
