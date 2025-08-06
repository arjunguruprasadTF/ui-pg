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
        $userModel = $this->model('User');
        
        $user = $userId 
            ? $userModel->getUserById($userId)
            : null;
        
        $this->view('user/profile', [
            'title' => $user 
                ? 'Profile of ' . $user['name']
                : 'User Profile',
            'user' => $user
        ], 'default');
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Handle form submission
            $userModel = $this->model('User');
            $result = $userModel->createUser($_POST);
            
            // Redirect or show message
            header('Location: /user');
            exit();
        }
        
        $this->view('user/create', [
            'title' => 'Create New User'
        ]);
    }
}
