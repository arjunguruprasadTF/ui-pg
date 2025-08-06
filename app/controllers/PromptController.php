<?php
namespace App\Controllers;

use Core\Controller;

class PromptController extends Controller {
    public function __construct() {
        parent::__construct();
        
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Check if user is authenticated
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_PATH . '/auth/signin');
            exit();
        }
    }
    
    public function index() {
        // Get filter parameters
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $clientId = isset($_GET['client_id']) ? $_GET['client_id'] : null;
        $search = isset($_GET['search']) ? $_GET['search'] : null;
        
        // Items per page
        $perPage = 10;
        
        // Get the prompt model
        $promptModel = $this->model('prompt');
        
        // Get clients for the filter dropdown
        $clients = $promptModel->getAllClients();
        
        // Get prompts with pagination and filters
        $prompts = $promptModel->getPrompts($page, $perPage, $clientId, $search);
        
        // Get total count for pagination
        $totalPrompts = $promptModel->getPromptsCount($clientId, $search);
        $totalPages = ceil($totalPrompts / $perPage);
        
        // Get statistics
        $statistics = $promptModel->getPromptStatistics();
        
        // Render the view
        $this->view('prompt/index', [
            'title' => 'Prompts',
            'prompts' => $prompts,
            'clients' => $clients,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalPrompts' => $totalPrompts,
            'filters' => [
                'client_id' => $clientId,
                'search' => $search
            ],
            'statistics' => $statistics
        ]);
    }
    
    public function add() {
        // Get the prompt model
        $promptModel = $this->model('prompt');
        
        // Get clients for the dropdown
        $clients = $promptModel->getAllClients();
        
        // Render the view
        $this->view('prompt/add', [
            'title' => 'Add Prompt',
            'clients' => $clients
        ]);
    }
    
    public function edit($id = null) {
        if (!$id) {
            header('Location: ' . BASE_PATH . '/prompt');
            exit();
        }
        
        // Get the prompt model
        $promptModel = $this->model('prompt');
        
        // Get the prompt
        $prompt = $promptModel->getPromptById($id);
        
        if (!$prompt) {
            header('Location: ' . BASE_PATH . '/prompt');
            exit();
        }
        
        // Get clients for the dropdown
        $clients = $promptModel->getAllClients();
        
        // Render the view
        $this->view('prompt/edit', [
            'title' => 'Edit Prompt',
            'prompt' => $prompt,
            'clients' => $clients
        ]);
    }
    
    public function save() {
        header('Content-Type: application/json');
        
        try {
            // Validate input
            if (!isset($_POST['name']) || empty($_POST['name'])) {
                throw new \Exception('Prompt name is required');
            }
            
            if (!isset($_POST['instructions']) || empty($_POST['instructions'])) {
                throw new \Exception('Instructions are required');
            }
            
            if (!isset($_POST['client_id']) || empty($_POST['client_id'])) {
                throw new \Exception('Client is required');
            }
            
            $name = $_POST['name'];
            $instructions = $_POST['instructions'];
            $clientId = $_POST['client_id'];
            
            $promptModel = $this->model('prompt');
            
            // Check if we're updating an existing prompt
            if (isset($_POST['id']) && !empty($_POST['id'])) {
                $id = $_POST['id'];
                $result = $promptModel->updatePrompt([
                    'id' => $id,
                    'name' => $name,
                    'instructions' => $instructions,
                    'client_id' => $clientId
                ]);
                
                if ($result) {
                    echo json_encode([
                        'success' => true,
                        'message' => 'Prompt updated successfully'
                    ]);
                } else {
                    throw new \Exception('Failed to update prompt');
                }
            } else {
                // We're adding a new prompt
                $result = $promptModel->addPrompt([
                    'name' => $name,
                    'instructions' => $instructions,
                    'client_id' => $clientId,
                    'user_id' => $_SESSION['user_id']
                ]);
                
                if ($result) {
                    echo json_encode([
                        'success' => true,
                        'message' => 'Prompt added successfully'
                    ]);
                } else {
                    throw new \Exception('Failed to add prompt');
                }
            }
            
        } catch (\Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    
    public function delete() {
        header('Content-Type: application/json');
        
        try {
            // Validate input
            if (!isset($_POST['id']) || empty($_POST['id'])) {
                throw new \Exception('Prompt ID is required');
            }
            
            $id = $_POST['id'];
            
            $promptModel = $this->model('prompt');
            $result = $promptModel->deletePrompt($id);
            
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Prompt deleted successfully'
                ]);
            } else {
                throw new \Exception('Failed to delete prompt');
            }
            
        } catch (\Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
}
