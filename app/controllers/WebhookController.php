<?php
namespace App\Controllers;

use Core\Controller;

class WebhookController extends Controller {
    
    public function __construct() {
        // Skip authentication for webhook endpoints
        // Don't call parent constructor to avoid any authentication checks
    }

    /**
     * Webhook endpoint to receive DocPro AI processing results
     */
    public function docpro() {
        // Start output buffering
        ob_start();
        
        // Set JSON content type
        header('Content-Type: application/json');
        
        try {
            // Check if it's a POST request
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                echo json_encode(['success' => false, 'message' => 'Method not allowed']);
                return;
            }
            
            // Get the raw POST data
            $rawData = file_get_contents('php://input');
            $data = json_decode($rawData, true);
            
            if (!$data) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Invalid JSON data']);
                return;
            }
            
            // Check for required fields
            if (!isset($data['doc-pro-ai-id'])) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Missing doc-pro-ai-id']);
                return;
            }
            
            $docProAiId = $data['doc-pro-ai-id'];
            
            // Initialize the model
            $testSuiteModel = new \App\Models\TestSuiteModel();
            
            // Find the run file entry with matching doc-pro-ai-id
            $runFile = $testSuiteModel->getRunFileByDocProAiId($docProAiId);
            
            if (!$runFile) {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Run file not found for doc-pro-ai-id: ' . $docProAiId]);
                return;
            }
            
            // Update the actual_result with the webhook response
            $actualResult = json_encode($data);
            $updateSuccess = $testSuiteModel->updateRunFileActualResult($runFile['run_id'], $runFile['file_id'], $actualResult);
            
            if (!$updateSuccess) {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Failed to update actual result']);
                return;
            }
            
            // Update the status to 'Completed'
            $testSuiteModel->updateRunFileStatus($runFile['run_id'], $runFile['file_id'], 'Completed');
            
            // Perform comparison if expected result exists
            if ($runFile['expected_result']) {
                $expectedJson = json_decode($runFile['expected_result'], true);
                $actualJson = $data; // Use the webhook data directly
                
                if ($expectedJson && $actualJson) {
                    $comparisonResult = $this->compareJson($expectedJson, $actualJson);
                    $resultsMatch = isset($comparisonResult['identical']) ? ($comparisonResult['identical'] ? 1 : 0) : null;
                    
                    // Update comparison results
                    $testSuiteModel->updateRunFileComparisonResults($runFile['run_id'], $runFile['file_id'], $resultsMatch, json_encode($comparisonResult));
                }
            }
            
            // Check if all files in the run are completed
            $allCompleted = $testSuiteModel->checkRunCompletion($runFile['run_id']);
            
            if ($allCompleted) {
                // Update run status to completed
                $testSuiteModel->updateStatusTestSuiteRun($runFile['run_id'], [
                    'status' => 'completed',
                    'completed_at' => date('Y-m-d H:i:s')
                ]);
            }
            
            // Success response
            echo json_encode([
                'success' => true, 
                'message' => 'Webhook processed successfully',
                'run_id' => $runFile['run_id'],
                'file_id' => $runFile['file_id']
            ]);
            
        } catch (\Exception $e) {
            // Log the error
            error_log("Error in webhook: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Server error occurred']);
        }
        
        // Get the final output
        $output = ob_get_clean();
        
        // Check if there's any unexpected output before our JSON response
        $jsonStart = strpos($output, '{"success":');
        if ($jsonStart > 0) {
            $unexpectedOutput = substr($output, 0, $jsonStart);
            if (!empty(trim($unexpectedOutput))) {
                error_log("Unexpected output in webhook: " . $unexpectedOutput);
            }
            // Only send the JSON part
            echo substr($output, $jsonStart);
        } else {
            // Send the entire output
            echo $output;
        }
    }

    /**
     * Compare JSON data (copied from TestSuiteController)
     */
    private function compareJson($expected, $actual, $path = '') {
        $differences = [];
        $identical = true;

        // Check if both are arrays
        if (is_array($expected) && is_array($actual)) {
            // Check for keys in expected that are missing in actual
            foreach ($expected as $key => $value) {
                $currentPath = $path ? $path . '.' . $key : $key;
                
                if (!array_key_exists($key, $actual)) {
                    $differences[] = [
                        'path' => $currentPath,
                        'expected' => $value,
                        'actual' => null,
                        'type' => 'missing_key'
                    ];
                    $identical = false;
                } else {
                    // Recursively compare nested values
                    $nestedResult = $this->compareJson($value, $actual[$key], $currentPath);
                    $differences = array_merge($differences, $nestedResult['differences']);
                    if (!$nestedResult['identical']) {
                        $identical = false;
                    }
                }
            }

            // Check for keys in actual that are not in expected
            foreach ($actual as $key => $value) {
                if (!array_key_exists($key, $expected)) {
                    $currentPath = $path ? $path . '.' . $key : $key;
                    $differences[] = [
                        'path' => $currentPath,
                        'expected' => null,
                        'actual' => $value,
                        'type' => 'extra_key'
                    ];
                    $identical = false;
                }
            }
        } else {
            // Compare scalar values
            if ($expected !== $actual) {
                $differences[] = [
                    'path' => $path,
                    'expected' => $expected,
                    'actual' => $actual,
                    'type' => 'value_mismatch'
                ];
                $identical = false;
            }
        }

        return [
            'identical' => $identical,
            'differences' => $differences
        ];
    }
} 