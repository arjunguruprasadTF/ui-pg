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
        // Redirect to Prompts page by default
        header('Location: ' . BASE_PATH . '/prompt');
        exit();
    }

    public function requests() {
        // Placeholder for Request Logs functionality
        $this->view('home/requests', [
            'title' => 'Request Logs'
        ]);
    }
}
