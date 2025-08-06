<?php
namespace App\Models;

use Core\Model;

class HomeModel extends Model {
    public function getAllClients() {
        $sql = "SELECT * FROM clients ORDER BY created_at DESC";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (\PDOException $e) {
            error_log("Error fetching batches: " . $e->getMessage());
            return [];
        }
    }

    public function addClient($clientData) {
        $sql = "INSERT INTO clients (name, rate_limit, id, secret, active, model, llm_key, temperature, max_tokens, created_at) 
                VALUES (:name, :rate_limit, :id, :secret, :active, :model, :llm_key, :temperature, :max_tokens, NOW())";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':name', $clientData['name']);
            $stmt->bindParam(':rate_limit', $clientData['rate_limit']);
            $stmt->bindParam(':id', $clientData['id']);
            $stmt->bindParam(':secret', $clientData['secret']);
            $stmt->bindParam(':active', $clientData['active']);
            $stmt->bindParam(':model', $clientData['model']);
            $stmt->bindParam(':llm_key', $clientData['llm_key']);
            $stmt->bindParam(':temperature', $clientData['temperature']);
            $stmt->bindParam(':max_tokens', $clientData['max_tokens']);
            
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error adding client: " . $e->getMessage());
            return false;
        }
    }
    
    public function getRequestLogs($page = 1, $perPage = 10, $clientId = null, $status = null, $type = null) {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT r.*, c.name as client_name 
                FROM requests r
                LEFT JOIN clients c ON r.client_id = c.id
                WHERE 1=1";
        
        $params = [];
        
        // Add filters
        if ($clientId) {
            $sql .= " AND r.client_id = :client_id";
            $params[':client_id'] = $clientId;
        }
        
        if ($status) {
            $sql .= " AND r.status = :status";
            $params[':status'] = $status;
        }
        
        if ($type) {
            $sql .= " AND r.type = :type";
            $params[':type'] = $type;
        }
        
        $sql .= " ORDER BY r.created_at DESC LIMIT :limit OFFSET :offset";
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
            error_log("Error fetching request logs: " . $e->getMessage());
            return [];
        }
    }
    
    public function getRequestLogsCount($clientId = null, $status = null, $type = null) {
        $sql = "SELECT COUNT(*) as total FROM requests WHERE 1=1";
        
        $params = [];
        
        // Add filters
        if ($clientId) {
            $sql .= " AND client_id = :client_id";
            $params[':client_id'] = $clientId;
        }
        
        if ($status) {
            $sql .= " AND status = :status";
            $params[':status'] = $status;
        }
        
        if ($type) {
            $sql .= " AND type = :type";
            $params[':type'] = $type;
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
            error_log("Error counting request logs: " . $e->getMessage());
            return 0;
        }
    }
    
    public function getRequestStatistics() {
        $statistics = [
            'total' => 0,
            'by_status' => [],
            'by_type' => [],
            'by_client' => [],
            'cost' => [
                'total' => 0,
                'average' => 0,
                'max' => 0,
                'min' => 0
            ]
        ];
        
        try {
            // Total requests
            $stmt = $this->db->query("SELECT COUNT(*) as total FROM requests");
            $result = $stmt->fetch();
            $statistics['total'] = $result['total'];
            
            // Requests by status
            $stmt = $this->db->query("SELECT status, COUNT(*) as count FROM requests GROUP BY status");
            while ($row = $stmt->fetch()) {
                // Map numeric status to descriptive text
                $statusText = $row['status'];
                if (is_numeric($statusText)) {
                    switch ($statusText) {
                        case '1':
                            $statusText = 'Success';
                            break;
                        case '0':
                            $statusText = 'Failed';
                            break;
                        // Add other mappings as needed
                    }
                }
                $statistics['by_status'][$statusText] = $row['count'];
            }
            
            // Requests by type (based on file extension)
            $stmt = $this->db->query("
                SELECT 
                    type as type,
                    COUNT(*) as count
                FROM requests
                GROUP BY type
            ");
            while ($row = $stmt->fetch()) {
                $statistics['by_type'][$row['type']] = $row['count'];
            }
            
            // Top 5 clients by request count
            $stmt = $this->db->query("
                SELECT c.name, COUNT(r.id) as count
                FROM requests r
                JOIN clients c ON r.client_id = c.id
                GROUP BY r.client_id
                ORDER BY count DESC
                LIMIT 5
            ");
            while ($row = $stmt->fetch()) {
                $statistics['by_client'][$row['name']] = $row['count'];
            }
            
            // Cost statistics
            $stmt = $this->db->query("
                SELECT 
                    SUM(cost) as total_cost,
                    AVG(cost) as avg_cost,
                    MAX(cost) as max_cost,
                    MIN(cost) as min_cost
                FROM requests
                WHERE cost > 0
            ");
            $costStats = $stmt->fetch();
            
            $statistics['cost'] = [
                'total' => round($costStats['total_cost'], 4),
                'average' => round($costStats['avg_cost'], 4),
                'max' => round($costStats['max_cost'], 4),
                'min' => round($costStats['min_cost'], 4)
            ];
            
            return $statistics;
        } catch (\PDOException $e) {
            error_log("Error fetching request statistics: " . $e->getMessage());
            return $statistics;
        }
    }

    public function getAllModels() {
        $sql = "SELECT DISTINCT model FROM clients WHERE model IS NOT NULL AND model != ''";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_COLUMN);
        } catch (\PDOException $e) {
            error_log("Error fetching models: " . $e->getMessage());
            return [];
        }
    }

    public function getClientByName($name) {
        $sql = "SELECT * FROM clients WHERE name = :name LIMIT 1";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':name', $name);
            $stmt->execute();
            return $stmt->fetch();
        } catch (\PDOException $e) {
            error_log("Error checking for client: " . $e->getMessage());
            return false;
        }
    }


    public function getDistinctTypes() {
        $sql = "SELECT DISTINCT type FROM requests WHERE type IS NOT NULL AND type != '' ORDER BY type";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_COLUMN);
        } catch (\PDOException $e) {
            error_log("Error fetching distinct types: " . $e->getMessage());
            return [];
        }
    }

    public function getDistinctStatuses() {
        $sql = "SELECT DISTINCT status FROM requests WHERE status IS NOT NULL ORDER BY status";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_COLUMN);
        } catch (\PDOException $e) {
            error_log("Error fetching distinct statuses: " . $e->getMessage());
            return [];
        }
    }
}
