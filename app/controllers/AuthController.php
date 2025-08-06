<?php
namespace App\Controllers;

use Core\Controller;

class AuthController extends Controller {
    public function index() {
        // Redirect to sign in page
        header('Location: /doc-pro-ai-portal/auth/signin');
        exit();
    }

    public function signin() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // If user is already signed in, redirect to home
        if (isset($_SESSION['user_id'])) {
            header('Location: /doc-pro-ai-portal/');
            exit();
        }

        // Handle form submission
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $authModel = $this->model('Auth');
            $result = $authModel->authenticateUser($email, $password);
            
            if ($result['success']) {
                // Set session variables
                $_SESSION['user_id'] = $result['user']['id'];
                $_SESSION['user_name'] = $result['user']['name'];
                $_SESSION['user_email'] = $result['user']['email'];
                
                // Redirect to home page
                header('Location: /doc-pro-ai-portal/');
                exit();
            } else {
                $error = $result['message'];
            }
        }
        
        $this->view('auth/signin', [
            'title' => 'Sign In',
            'error' => $error
        ]);
    }

    public function signout() {
        // Destroy session
        session_start();
        session_unset();
        session_destroy();
        
        // Redirect to sign in page
        header('Location: /doc-pro-ai-portal/auth/signin');
        exit();
    }
}
