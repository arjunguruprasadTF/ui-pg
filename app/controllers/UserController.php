<?php
namespace App\Controllers;

use Core\Controller;

class UserController extends Controller {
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
        $userModel = $this->model('User');
        $users = $userModel ? $userModel->getAllUsers() : [];
        
        $this->view('user/index', [
            'title' => 'User List',
            'users' => $users
        ]);
    }

    public function profile($userId = null) {
        // If no user ID specified, use the logged-in user's ID
        if ($userId === null && isset($_SESSION['user_id'])) {
            $userId = $_SESSION['user_id'];
        }
        
        // Validate userId is numeric
        if (!is_numeric($userId)) {
            $this->view('user/profile', [
                'title' => 'User Profile',
                'user' => null
            ]);
            return;
        }
        
        $userModel = $this->model('User');
        
        // Fetch user details - cast userId to integer to ensure proper comparison
        $user = $userModel->getUserById((int)$userId);
        
        // Check if user was found
        if (!$user) {
            // Log for debugging
            error_log("User with ID $userId not found");
        }
        
        // Render the profile view
        $this->view('user/profile', [
            'title' => $user ? 'Profile of ' . htmlspecialchars($user['name']) : 'User Profile',
            'user' => $user
        ]);
    }

    public function create() {
        // Clear any session data that might be related to user creation
        if (isset($_SESSION['temp_user_data'])) {
            unset($_SESSION['temp_user_data']);
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userModel = $this->model('User');
           
            // Fix: Pass individual parameters instead of the whole $_POST array
            $result = $userModel->createUser(
                $_POST['name'] ?? '',
                $_POST['email'] ?? '',
                $_POST['password'] ?? ''
            );
    
            if ($result && isset($result['success']) && $result['success']) {
                header('Location: ' . BASE_PATH . '/user');
                exit();
            } else {
                // If there was an error, you might want to display it
                $errorMessage = $result['message'] ?? 'An error occurred during user creation';
                $this->view('user/create', [
                    'title' => 'Create New User',
                    'error' => $errorMessage
                ]);
                return;
            }
        }
    
        // Pass an empty array to the view to ensure no pre-filled data
        $this->view('user/create', ['title' => 'Create New User']);
    }

    public function edit($userId) {
        // Validate userId is numeric
        if (!is_numeric($userId)) {
            header('Location: ' . BASE_PATH . '/user');
            exit();
        }
        
        $userModel = $this->model('User');
    
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $userModel->updateUser((int)$userId, $_POST);
    
            if ($result) {
                header('Location: ' . BASE_PATH . '/user');
                exit();
            }
        }
    
        $user = $userModel->getUserById((int)$userId);
        
        // If user not found, redirect to user list
        if (!$user) {
            header('Location: ' . BASE_PATH . '/user');
            exit();
        }
        
        $this->view('user/edit', ['title' => 'Edit User', 'user' => $user]);
    }

    public function delete($userId) {
        // Validate userId is numeric
        if (!is_numeric($userId)) {
            header('Location: ' . BASE_PATH . '/user');
            exit();
        }
        
        $userModel = $this->model('User');
        $result = $userModel->deleteUser((int)$userId);
    
        header('Location: ' . BASE_PATH . '/user');
        exit();
    }
}