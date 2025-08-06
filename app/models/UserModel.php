<?php
namespace App\Models;

use Core\Model;

class UserModel extends Model {
    public function getAllUsers() {
        try {
            $stmt = $this->db->prepare("SELECT * FROM users");
            $stmt->execute();
            $result = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            
            // Log count for debugging
            error_log("Retrieved " . count($result) . " users from database.");
            
            return $result;
        } catch (\PDOException $e) {
            error_log("Database error in getAllUsers: " . $e->getMessage());
            return [];
        }
    }

    public function getUserById($userId) {
        try {
            // Ensure userId is treated as integer
            $userId = (int)$userId;
            
            $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id");
            $stmt->bindParam(':id', $userId, \PDO::PARAM_INT);
            $stmt->execute();
            
            $user = $stmt->fetch(\PDO::FETCH_ASSOC);
            
            // Log for debugging
            if (!$user) {
                error_log("No user found with ID: $userId");
            }
            
            return $user;
        } catch (\PDOException $e) {
            error_log("Database error in getUserById: " . $e->getMessage());
            return null;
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

    public function updateUser($userId, $data) {
        try {
            $stmt = $this->db->prepare("UPDATE users SET name = :name, email = :email WHERE id = :id");
            
            $stmt->bindParam(':name', $data['name'], \PDO::PARAM_STR);
            $stmt->bindParam(':email', $data['email'], \PDO::PARAM_STR);
            $stmt->bindParam(':id', $userId, \PDO::PARAM_INT);
            
            $result = $stmt->execute();
            
            if ($result) {
                error_log("User #$userId updated successfully");
            } else {
                error_log("Failed to update user #$userId");
            }
            
            return $result;
        } catch (\PDOException $e) {
            error_log("Database error in updateUser: " . $e->getMessage());
            return false;
        }
    }

    public function deleteUser($userId) {
        try {
            $stmt = $this->db->prepare("DELETE FROM users WHERE id = :id");
            $stmt->bindParam(':id', $userId, \PDO::PARAM_INT);
            
            $result = $stmt->execute();
            
            if ($result) {
                error_log("User #$userId deleted successfully");
            } else {
                error_log("Failed to delete user #$userId");
            }
            
            return $result;
        } catch (\PDOException $e) {
            error_log("Database error in deleteUser: " . $e->getMessage());
            return false;
        }
    }
}