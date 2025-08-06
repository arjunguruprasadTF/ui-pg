<?php
namespace App\Controllers;

use Core\Controller;
class HomeController extends Controller {
    public function __construct() {
        parent::__construct();
        
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    public function index() {
        // Check if user is authenticated
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_PATH . '/auth/signin');
            exit();
        }

        $homeModel = $this->model('home');
        $clients = $homeModel->getAllClients();
        $models = $homeModel->getAllModels();

        $this->view('home/index', [
            'title' => 'Clients',
            'clients' => $clients,
            'models' => $models
        ]);
    }

    public function addClient() {
        header('Content-Type: application/json');
        
        // Check if user is authenticated
        if (!isset($_SESSION['user_id'])) {
            echo json_encode([
                'success' => false,
                'message' => 'Authentication required'
            ]);
            exit();
        }
        
        try {
            // Validate input
            if (!isset($_POST['name']) || empty($_POST['name'])) {
                throw new \Exception('Client name is required');
            }

            // Check for duplicate client name
            $homeModel = $this->model('home');
            $existingClient = $homeModel->getClientByName($_POST['name']);
            
            if ($existingClient) {
                throw new \Exception('A client with this name already exists');
            }
            
            if (!isset($_POST['rate_limit']) || !is_numeric($_POST['rate_limit']) || $_POST['rate_limit'] < 1) {
                throw new \Exception('Valid rate limit is required');
            }

            // Get model value (custom or selected)
            $model = ($_POST['model'] === 'other' && isset($_POST['custom_model'])) 
                ? $_POST['custom_model'] 
                : $_POST['model'];
                
            // Validate model and LLM key
            if (empty($model)) {
                throw new \Exception('Model is required');
            }
            
            if (!isset($_POST['llm_key']) || empty($_POST['llm_key'])) {
                throw new \Exception('LLM Key is required');
            }
            
            $name = $_POST['name'];
            $rateLimit = (int)$_POST['rate_limit'];
            $active = isset($_POST['active']) ? (int)$_POST['active'] : 1;
            $llmKey = $_POST['llm_key'];
            $temperature = isset($_POST['temperature']) ? (float)$_POST['temperature'] : 0.0;
            $maxTokens = isset($_POST['max_tokens']) ? (int)$_POST['max_tokens'] : 0;
            
            // Generate client key (UUID) and secret
            $clientKey = $this->generateUUID();
            $clientSecret = $this->generateSecret();
            
            $homeModel = $this->model('home');
            $result = $homeModel->addClient([
                'name' => $name,
                'rate_limit' => $rateLimit,
                'id' => $clientKey,
                'secret' => $clientSecret,
                'active' => $active,
                'model' => $model,
                'llm_key' => $llmKey,
                'temperature' => $temperature,
                'max_tokens' => $maxTokens
            ]);
            
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Client added successfully'
                ]);
            } else {
                throw new \Exception('Failed to add client');
            }
            
        } catch (\Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    
    private function generateUUID() {
        // Generate a random 16-character UUID
        return bin2hex(random_bytes(16));
    }
    
    private function generateSecret() {
        // Generate a random 32-character string for the secret
        return bin2hex(random_bytes(32));
    }
    
    public function requests() {
        // Check if user is authenticated
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_PATH . '/auth/signin');
            exit();
        }
        
        // Get filter parameters
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $clientId = isset($_GET['client_id']) && $_GET['client_id'] !== '' ? $_GET['client_id'] : null;
        $status = isset($_GET['status']) && $_GET['status'] !== '' ? $_GET['status'] : null;
        $type = isset($_GET['type']) && $_GET['type'] !== '' ? $_GET['type'] : null;

        // Convert display status to database status
        $dbStatus = $status;
        if ($status === 'Success') {
            $dbStatus = '1';
        } elseif ($status === 'Failed') {
            $dbStatus = '0';
        }
        
        // Items per page
        $perPage = 10;
        
        // Get the home model
        $homeModel = $this->model('home');
        
        // Get clients for the filter dropdown
        $clients = $homeModel->getAllClients();

        // Get distinct statuses for the filter dropdown
        $rawStatuses = $homeModel->getDistinctStatuses();
        $statuses = [];

        // Map numeric statuses to readable labels
        foreach ($rawStatuses as $rawStatus) {
            $statusLabel = $rawStatus;
            if ($rawStatus == '1') { // Use loose equality
                $statusLabel = 'Success';
            } elseif ($rawStatus == '0') { // Use loose equality
                $statusLabel = 'Failed';
            }
            $statuses[$rawStatus] = $statusLabel;
        }
        
        // Get request logs with pagination and filters
        $requestLogs = $homeModel->getRequestLogs($page, $perPage, $clientId, $dbStatus, $type);
        
        // Get total count for pagination
        $totalRequests = $homeModel->getRequestLogsCount($clientId, $dbStatus, $type);
        $totalPages = ceil($totalRequests / $perPage);
        
        // Get statistics
        $statistics = $homeModel->getRequestStatistics();

        // Get distinct types for the filter dropdown
        $types = $homeModel->getDistinctTypes();
        
        // Render the view
        $this->view('home/requests', [
            'title' => 'Request Logs',
            'requestLogs' => $requestLogs,
            'clients' => $clients,
            'types' => $types, 
            'statuses' => $statuses,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalRequests' => $totalRequests,
            'filters' => [
                'client_id' => $clientId,
                'status' => $status,
                'type' => $type
            ],
            'statistics' => $statistics
        ]);
    }
}
