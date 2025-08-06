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
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $search = isset($_GET['search']) ? $_GET['search'] : null;

        $perPage = 10;

        $promptModel = $this->model('prompt');

        $prompts = $promptModel->getPrompts($page, $perPage, null, $search);
        $totalPrompts = $promptModel->getPromptsCount(null, $search);
        $totalPages = ceil($totalPrompts / $perPage);

        $this->view('prompt/index', [
            'title' => 'Prompts',
            'prompts' => $prompts,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalPrompts' => $totalPrompts,
            'filters' => [
                'search' => $search
            ]
        ]);
    }
    
    public function add() {
        // Render the view
        $this->view('prompt/add', [
            'title' => 'Add Prompt'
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
        
        // Render the view
        $this->view('prompt/edit', [
            'title' => 'Edit Prompt',
            'prompt' => $prompt
        ]);
    }
    
    public function save() {
        try {
            // Validate input
            if (!isset($_POST['name']) || empty($_POST['name'])) {
                throw new \Exception('Prompt name is required');
            }
            
            if (!isset($_POST['instructions']) || empty($_POST['instructions'])) {
                throw new \Exception('Instructions are required');
            }
            
            $name = $_POST['name'];
            $instructions = $_POST['instructions'];
            $userId = $_SESSION['user_id']; // Assuming user_id is stored in session
            
            $promptModel = $this->model('prompt');
            
            // Add or update the prompt
            if (isset($_POST['id']) && !empty($_POST['id'])) {
                $id = $_POST['id'];
                $result = $promptModel->updatePrompt([
                    'id' => $id,
                    'name' => $name,
                    'instructions' => $instructions
                ]);
                
                if ($result) {
                    // Redirect to the main page after successful update
                    header('Location: ' . BASE_PATH . '/prompt');
                    exit();
                } else {
                    throw new \Exception('Failed to update prompt');
                }
            } else {
                $result = $promptModel->addPrompt([
                    'name' => $name,
                    'instructions' => $instructions,
                    'user_id' => $userId
                ]);
                
                if ($result) {
                    // Redirect to the main page after successful addition
                    header('Location: ' . BASE_PATH . '/prompt');
                    exit();
                } else {
                    throw new \Exception('Failed to add prompt');
                }
            }
        } catch (\Exception $e) {
            // Show an error message if something goes wrong
            $this->view('prompt/edit', [
                'error' => $e->getMessage(),
                'prompt' => $_POST // Pass the form data back to the view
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
