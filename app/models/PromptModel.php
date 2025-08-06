<?php
namespace App\Models;

use Core\Model;

class PromptModel extends Model {
    public function getPrompts($page = 1, $perPage = 10, $search = null) {
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT p.id, p.name, u.name AS created_by, p.created_at
                FROM prompts p
                LEFT JOIN users u ON p.user_id = u.id
                WHERE 1=1";
        
        $params = [];
        
        // Add search filter
        if ($search) {
            $sql .= " AND p.name LIKE :search";
            $params[':search'] = "%$search%";
        }
        
        $sql .= " ORDER BY p.created_at DESC LIMIT :limit OFFSET :offset";

        $params[':limit'] = $perPage;
        $params[':offset'] = $offset;
        
        try {
            $stmt = $this->db->prepare($sql);
            
            // Bind parameters
            foreach ($params as $key => $value) {
                if ($key === ':limit' || $key === ':offset') {
                    $stmt->bindValue($key, $value, \PDO::PARAM_INT);
                } else {
                    $stmt->bindValue($key, $value);
                }
            }
            
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (\PDOException $e) {
            error_log("Error fetching prompts: " . $e->getMessage());
            return [];
        }
    }
    
    public function getPromptsCount($search = null) {
        $sql = "SELECT COUNT(*) as total FROM prompts WHERE 1=1";
        
        $params = [];
        
        // Add search filter
        if ($search) {
            $sql .= " AND (name LIKE :search)";
            $params[':search'] = "%$search%";
        }
        
        try {
            $stmt = $this->db->prepare($sql);
            
            // Bind parameters
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            
            $stmt->execute();
            $result = $stmt->fetch();
            return $result['total'];
        } catch (\PDOException $e) {
            error_log("Error counting prompts: " . $e->getMessage());
            return 0;
        }
    }
    
    public function getPromptById($id) {
        $sql = "SELECT p.*, u.name as created_by 
                FROM prompts p
                LEFT JOIN users u ON p.user_id = u.id
                WHERE p.id = :id";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            return $stmt->fetch();
        } catch (\PDOException $e) {
            error_log("Error fetching prompt: " . $e->getMessage());
            return null;
        }
    }
    
    public function addPrompt($promptData) {
        $sql = "INSERT INTO prompts (name, instructions, user_id, created_at) 
                VALUES (:name, :instructions, :user_id, NOW())";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':name', $promptData['name']);
            $stmt->bindParam(':instructions', $promptData['instructions']);
            $stmt->bindParam(':user_id', $promptData['user_id']);
            
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error adding prompt: " . $e->getMessage());
            return false;
        }
    }
    
    public function updatePrompt($promptData) {
        $sql = "UPDATE prompts 
                SET name = :name, instructions = :instructions 
                WHERE id = :id";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':name', $promptData['name']);
            $stmt->bindValue(':instructions', $promptData['instructions']);
            $stmt->bindValue(':id', $promptData['id'], \PDO::PARAM_INT);
            
            if ($stmt->execute()) {
                $affectedRows = $stmt->rowCount();
                error_log("Rows affected: " . $affectedRows);
                
                // Return true even if no rows are affected (data is unchanged)
                return $affectedRows >= 0;
            }
            return false;
        } catch (\PDOException $e) {
            error_log("Error updating prompt: " . $e->getMessage());
            return false;
        }
    }
    
    public function deletePrompt($id) {
        $sql = "DELETE FROM prompts WHERE id = :id";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id);
            
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error deleting prompt: " . $e->getMessage());
            return false;
        }
    }
}
