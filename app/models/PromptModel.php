<?php
namespace App\Models;

use Core\Model;

class PromptModel extends Model {
    public function getAllClients() {
        $sql = "SELECT * FROM clients ORDER BY name ASC";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (\PDOException $e) {
            error_log("Error fetching clients: " . $e->getMessage());
            return [];
        }
    }
    
    public function getPrompts($page = 1, $perPage = 10, $clientId = null, $search = null) {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT p.*, c.name as client_name, u.name as created_by 
                FROM prompts p
                LEFT JOIN clients c ON p.client_id = c.id
                LEFT JOIN users u ON p.user_id = u.id
                WHERE 1=1";
        
        $params = [];
        
        // Add filters
        if ($clientId) {
            $sql .= " AND p.client_id = :client_id";
            $params[':client_id'] = $clientId;
        }
        
        if ($search) {
            $sql .= " AND (p.name LIKE :search )";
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
    
    public function getPromptsCount($clientId = null, $search = null) {
        $sql = "SELECT COUNT(*) as total FROM prompts WHERE 1=1";
        
        $params = [];
        
        // Add filters
        if ($clientId) {
            $sql .= " AND client_id = :client_id";
            $params[':client_id'] = $clientId;
        }
        
        if ($search) {
            $sql .= " AND (name LIKE :search OR instructions LIKE :search)";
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
        $sql = "SELECT * FROM prompts WHERE id = :id";
        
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
        $sql = "INSERT INTO prompts (name, instructions, client_id, user_id, created_at) 
                VALUES (:name, :instructions, :client_id, :user_id, NOW())";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':name', $promptData['name']);
            $stmt->bindParam(':instructions', $promptData['instructions']);
            $stmt->bindParam(':client_id', $promptData['client_id']);
            $stmt->bindParam(':user_id', $promptData['user_id']);
            
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error adding prompt: " . $e->getMessage());
            return false;
        }
    }
    
    public function updatePrompt($promptData) {
        $sql = "UPDATE prompts 
                SET name = :name, instructions = :instructions, client_id = :client_id 
                WHERE id = :id";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':name', $promptData['name']);
            $stmt->bindParam(':instructions', $promptData['instructions']);
            $stmt->bindParam(':client_id', $promptData['client_id']);
            $stmt->bindParam(':id', $promptData['id']);
            
            return $stmt->execute();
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
    
    public function getPromptStatistics() {
        $statistics = [
            'total' => 0,
            'by_client' => [],
            'recent_activity' => []
        ];
        
        try {
            // Total prompts
            $stmt = $this->db->query("SELECT COUNT(*) as total FROM prompts");
            $result = $stmt->fetch();
            $statistics['total'] = $result['total'];
            
            // Prompts by client
            $stmt = $this->db->query("
                SELECT c.name, COUNT(p.id) as count
                FROM prompts p
                JOIN clients c ON p.client_id = c.id
                GROUP BY p.client_id
                ORDER BY count DESC
                LIMIT 5
            ");
            while ($row = $stmt->fetch()) {
                $statistics['by_client'][$row['name']] = $row['count'];
            }
            
            // Recent activity (last 5 prompts added/updated)
            $stmt = $this->db->query("
                SELECT p.id, p.name, p.created_at, c.name as client_name, u.username
                FROM prompts p
                JOIN clients c ON p.client_id = c.id
                JOIN users u ON p.user_id = u.id
                ORDER BY p.created_at DESC
                LIMIT 5
            ");
            $statistics['recent_activity'] = $stmt->fetchAll();
            
            return $statistics;
        } catch (\PDOException $e) {
            error_log("Error fetching prompt statistics: " . $e->getMessage());
            return $statistics;
        }
    }
}
