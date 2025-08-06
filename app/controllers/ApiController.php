<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\HomeModel;

class ApiController extends Controller {
    public function __construct() {
        parent::__construct();
        
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Check if user is authenticated for API access
        if (!isset($_SESSION['user_id'])) {
            header('Content-Type: application/json');
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized access']);
            exit();
        }
    }

    public function getDownloadUrl() {
        header('Content-Type: application/json');
    
        if (!isset($_GET['file'])) {
            echo json_encode(['error' => 'File path not provided']);
            return;
        }
    
        $filePath = $_GET['file'];
        error_log("Requested file path: " . $filePath);
        
        $homeModel = new HomeModel();
        try {
            error_log("Processing file request for: " . $filePath);
            
            $url = $homeModel->getS3DownloadUrl($filePath);
            
            if ($url) {
                error_log("Generated S3 URL: " . $url);
                echo json_encode([
                    'url' => $url,
                    'success' => true,
                    'file' => $filePath,
                    'bucket' => $_ENV['AWS_S3_BUCKET'],
                    'region' => $_ENV['AWS_REGION']
                ]);
            } else {
                error_log("Failed to generate URL for file: " . $filePath);
                echo json_encode([
                    'error' => 'Failed to generate download URL',
                    'file' => $filePath,
                    'bucket' => $_ENV['AWS_S3_BUCKET'],
                    'region' => $_ENV['AWS_REGION']
                ]);
            }
        } catch (\Exception $e) {
            error_log("S3 Error: " . $e->getMessage());
            echo json_encode([
                'error' => 'Failed to generate download URL: ' . $e->getMessage(),
                'file' => $filePath,
                'bucket' => $_ENV['AWS_S3_BUCKET'],
                'region' => $_ENV['AWS_REGION']
            ]);
        }
    }
}
