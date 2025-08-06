<?php
namespace App\Controllers;

use Core\Controller;

class TestSuiteController extends Controller {
    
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
    
    /**
     * List all test suites
     */
    public function index() {
        $testSuiteModel = $this->model('testSuite');
        $page = $_GET['page'] ?? 1;
        $perPage = $_GET['per_page'] ?? 10;
        $search = $_GET['search'] ?? null;
        
        $suites = $testSuiteModel->getTestSuites($page, $perPage, $search);
        $totalSuites = $testSuiteModel->getTotalTestSuites($search);
        $totalPages = ceil($totalSuites / $perPage);
        
        $this->view('testsuite/index', [
            'title' => 'Test Suites',
            'suites' => $suites,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'search' => $search,
            'totalSuites' => $totalSuites
        ]);
    }
    
    /**
     * Show create test suite form
     */
    public function create() {
        $this->view('testsuite/create', [
            'title' => 'Create Test Suite'
        ]);
    }
    
    /**
     * Store new test suite
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_PATH . '/testsuite');
            exit();
        }
        
        try {
            // Validate input
            if (!isset($_POST['name']) || empty($_POST['name'])) {
                throw new \Exception('Suite name is required');
            }
            
            $name = trim($_POST['name']);
            $description = trim($_POST['description'] ?? '');
            
            $testSuiteModel = $this->model('testSuite');
            
            // Check if suite name already exists
            if ($testSuiteModel->suiteNameExists($name)) {
                throw new \Exception('A test suite with this name already exists');
            }
            
            $suiteData = [
                'name' => $name,
                'description' => $description,
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $result = $testSuiteModel->createTestSuite($suiteData);
            
            if ($result) {
                $_SESSION['success_message'] = 'Test suite created successfully';
                header('Location: ' . BASE_PATH . '/testsuite');
                exit();
            } else {
                throw new \Exception('Failed to create test suite');
            }
            
        } catch (\Exception $e) {
            $_SESSION['error_message'] = $e->getMessage();
            header('Location: ' . BASE_PATH . '/testsuite/create');
            exit();
        }
    }
    
    /**
     * Show edit test suite form
     */
    public function edit($id = null) {
        if (!$id) {
            header('Location: ' . BASE_PATH . '/testsuite');
            exit();
        }
        
        $testSuiteModel = $this->model('testSuite');
        $suite = $testSuiteModel->getTestSuiteById($id);
        
        if (!$suite) {
            $_SESSION['error_message'] = 'Test suite not found';
            header('Location: ' . BASE_PATH . '/testsuite');
            exit();
        }
        
        // Note: Since we removed user_id, all test suites are accessible to all users
        // You can implement your own access control logic here if needed
        
        $this->view('testsuite/edit', [
            'title' => 'Edit Test Suite',
            'suite' => $suite
        ]);
    }
    
    /**
     * Update test suite
     */
    public function update($id = null) {
        if (!$id || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_PATH . '/testsuite');
            exit();
        }
        
        try {
            $testSuiteModel = $this->model('testSuite');
            $suite = $testSuiteModel->getTestSuiteById($id);
            
            if (!$suite) {
                throw new \Exception('Test suite not found');
            }
            
            // Note: Since we removed user_id, all test suites are accessible to all users
            // You can implement your own access control logic here if needed
            
            // Validate input
            if (!isset($_POST['name']) || empty($_POST['name'])) {
                throw new \Exception('Suite name is required');
            }
            
            $name = trim($_POST['name']);
            $description = trim($_POST['description'] ?? '');
            
            // Check if suite name already exists (excluding current suite)
            if ($testSuiteModel->suiteNameExists($name, $id)) {
                throw new \Exception('A test suite with this name already exists');
            }
            
            $suiteData = [
                'id' => $id,
                'name' => $name,
                'description' => $description,
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            $result = $testSuiteModel->updateTestSuite($suiteData);
            
            if ($result) {
                $_SESSION['success_message'] = 'Test suite updated successfully';
                header('Location: ' . BASE_PATH . '/testsuite');
                exit();
            } else {
                throw new \Exception('Failed to update test suite');
            }
            
        } catch (\Exception $e) {
            $_SESSION['error_message'] = $e->getMessage();
            header('Location: ' . BASE_PATH . '/testsuite/edit/' . $id);
            exit();
        }
    }
    
    /**
     * Delete test suite
     */
    public function delete($id = null) {
        if (!$id || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_PATH . '/testsuite');
            exit();
        }
        
        try {
            $testSuiteModel = $this->model('testSuite');
            $suite = $testSuiteModel->getTestSuiteById($id);
            
            if (!$suite) {
                throw new \Exception('Test suite not found');
            }
            
            // Note: Since we removed user_id, all test suites are accessible to all users
            // You can implement your own access control logic here if needed
            
            $result = $testSuiteModel->deleteTestSuite($id);
            
            if ($result) {
                $_SESSION['success_message'] = 'Test suite deleted successfully';
            } else {
                throw new \Exception('Failed to delete test suite');
            }
            
        } catch (\Exception $e) {
            $_SESSION['error_message'] = $e->getMessage();
        }
        
        header('Location: ' . BASE_PATH . '/testsuite');
        exit();
    }
    
    /**
     * Show test suite details with files
     */
    public function show($id = null) {
        if (!$id) {
            header('Location: ' . BASE_PATH . '/testsuite');
            exit();
        }
        
        $testSuiteModel = $this->model('testSuite');
        $suite = $testSuiteModel->getTestSuiteById($id);
        
        if (!$suite) {
            $_SESSION['error_message'] = 'Test suite not found';
            header('Location: ' . BASE_PATH . '/testsuite');
            exit();
        }
        
        // Get files for this suite with expected results and comparison data
        $files = $testSuiteModel->getSuiteFilesWithComparison($id);
        
        $this->view('testsuite/show', [
            'title' => 'Test Suite Details',
            'suite' => $suite,
            'files' => $files
        ]);
    }
    
    /**
     * Upload files to test suite
     */
    public function uploadFiles($suiteId = null) {
        if (!$suiteId || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_PATH . '/testsuite');
            exit();
        }
        
        try {
            $testSuiteModel = $this->model('testSuite');
            $suite = $testSuiteModel->getTestSuiteById($suiteId);
            
            if (!$suite) {
                throw new \Exception('Test suite not found');
            }
            
            // Note: Since we removed user_id, all test suites are accessible to all users
            // You can implement your own access control logic here if needed
            
            if (!isset($_FILES['files']) || empty($_FILES['files']['name'][0])) {
                throw new \Exception('Please select at least one file to upload');
            }
            
            $uploadedFiles = [];
            $errors = [];
            
            // Process each uploaded file
            for ($i = 0; $i < count($_FILES['files']['name']); $i++) {
                if ($_FILES['files']['error'][$i] === UPLOAD_ERR_OK) {
                    $fileName = $_FILES['files']['name'][$i];
                    $fileSize = $_FILES['files']['size'][$i];
                    $fileTmp = $_FILES['files']['tmp_name'][$i];
                    $fileType = $_FILES['files']['type'][$i];
                    
                    // Validate file type
                    $allowedTypes = ['pdf', 'docx', 'doc', 'txt', 'jpg', 'jpeg', 'png'];
                    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                    
                    if (!in_array($fileExtension, $allowedTypes)) {
                        $errors[] = "File '{$fileName}' has an unsupported type. Allowed types: " . implode(', ', $allowedTypes);
                        continue;
                    }
                    
                    // Validate file size (max 10MB)
                    if ($fileSize > 10 * 1024 * 1024) {
                        $errors[] = "File '{$fileName}' is too large. Maximum size is 10MB.";
                        continue;
                    }
                    
                    // Generate unique filename
                    $uniqueFileName = uniqid() . '_' . $fileName;
                    $uploadDir = APP_ROOT . '/uploads/test_suites/' . $suiteId . '/';
                    
                    // Create directory if it doesn't exist
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }
                    
                    $filePath = $uploadDir . $uniqueFileName;
                    
                    if (move_uploaded_file($fileTmp, $filePath)) {
                        $fileData = [
                            'suite_id' => $suiteId,
                            'original_name' => $fileName,
                            'file_name' => $uniqueFileName,
                            'file_path' => $filePath,
                            'file_size' => $fileSize,
                            'file_type' => $fileType,
                            'uploaded_at' => date('Y-m-d H:i:s')
                        ];
                        
                        if ($testSuiteModel->addSuiteFile($fileData)) {
                            $uploadedFiles[] = $fileName;
                        } else {
                            $errors[] = "Failed to save file '{$fileName}' to database";
                        }
                    } else {
                        $errors[] = "Failed to upload file '{$fileName}'";
                    }
                } else {
                    $errors[] = "Error uploading file: " . $_FILES['files']['name'][$i];
                }
            }
            
            if (!empty($uploadedFiles)) {
                $_SESSION['success_message'] = 'Successfully uploaded: ' . implode(', ', $uploadedFiles);
            }
            
            if (!empty($errors)) {
                $_SESSION['error_message'] = 'Upload errors: ' . implode('; ', $errors);
            }
            
        } catch (\Exception $e) {
            $_SESSION['error_message'] = $e->getMessage();
        }
        
        header('Location: ' . BASE_PATH . '/testsuite/show/' . $suiteId);
        exit();
    }
    
    /**
     * Delete file from test suite
     */
    public function deleteFile($suiteId = null, $fileId = null) {
        if (!$suiteId || !$fileId || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_PATH . '/testsuite');
            exit();
        }
        
        try {
            $testSuiteModel = $this->model('testSuite');
            $suite = $testSuiteModel->getTestSuiteById($suiteId);
            
            if (!$suite) {
                throw new \Exception('Test suite not found');
            }
            
            // Note: Since we removed user_id, all test suites are accessible to all users
            // You can implement your own access control logic here if needed
            
            $file = $testSuiteModel->getSuiteFileById($fileId);
            
            if (!$file || $file['suite_id'] != $suiteId) {
                throw new \Exception('File not found');
            }
            
            $result = $testSuiteModel->deleteSuiteFile($fileId);
            
            if ($result) {
                // Delete physical file
                if (file_exists($file['file_path'])) {
                    unlink($file['file_path']);
                }
                
                $_SESSION['success_message'] = 'File deleted successfully';
            } else {
                throw new \Exception('Failed to delete file');
            }
            
        } catch (\Exception $e) {
            $_SESSION['error_message'] = $e->getMessage();
        }
        
        header('Location: ' . BASE_PATH . '/testsuite/show/' . $suiteId);
        exit();
    }
    
    /**
     * Show JSON comparison screen
     */
    public function compare($id = null) {
        if (!$id) {
            header('Location: ' . BASE_PATH . '/testsuite');
            exit();
        }
        
        $testSuiteModel = $this->model('testSuite');
        $suite = $testSuiteModel->getTestSuiteById($id);
        
        if (!$suite) {
            $_SESSION['error_message'] = 'Test suite not found';
            header('Location: ' . BASE_PATH . '/testsuite');
            exit();
        }
        
        // Note: Since we removed user_id, all test suites are accessible to all users
        // You can implement your own access control logic here if needed
        
        // Parse JSON data
        $expectedResult = null;
        $actualResult = null;
        $comparisonResult = null;
        
        if ($suite['expected_result']) {
            $expectedResult = json_decode($suite['expected_result'], true);
        }
        
        if ($suite['actual_result']) {
            $actualResult = json_decode($suite['actual_result'], true);
        }
        
        // Perform comparison if both results exist
        if ($expectedResult && $actualResult) {
            $comparisonResult = $this->compareJson($expectedResult, $actualResult);
        }
        
        $this->view('testsuite/compare', [
            'title' => 'Compare Results - ' . $suite['name'],
            'suite' => $suite,
            'expectedResult' => $expectedResult,
            'actualResult' => $actualResult,
            'comparisonResult' => $comparisonResult
        ]);
    }
    
        /**
     * Compare two JSON structures and highlight differences
     */
    private function compareJson($expected, $actual, $path = '') {
        $differences = [];
        $missingKeys = [];
        $extraKeys = [];

        // If types are different
        if (gettype($expected) !== gettype($actual)) {
            $differences[] = [
                'path' => $path ?: 'root',
                'expected' => $expected,
                'actual' => $actual
            ];
            return [
                'identical' => false,
                'differences' => $differences,
                'missing_keys' => $missingKeys,
                'extra_keys' => $extraKeys
            ];
        }

        // If both are arrays/objects
        if (is_array($expected) && is_array($actual)) {
            $expectedKeys = array_keys($expected);
            $actualKeys = array_keys($actual);
            $allKeys = array_unique(array_merge($expectedKeys, $actualKeys));

            // Find missing and extra keys
            $missingKeys = array_diff($expectedKeys, $actualKeys);
            $extraKeys = array_diff($actualKeys, $expectedKeys);

            foreach ($allKeys as $key) {
                $currentPath = $path ? $path . '.' . $key : $key;

                if (!array_key_exists($key, $expected)) {
                    // Key exists in actual but not in expected (extra key)
                    $differences[] = [
                        'path' => $currentPath,
                        'expected' => null,
                        'actual' => $actual[$key]
                    ];
                } elseif (!array_key_exists($key, $actual)) {
                    // Key exists in expected but not in actual (missing key)
                    $differences[] = [
                        'path' => $currentPath,
                        'expected' => $expected[$key],
                        'actual' => null
                    ];
                } else {
                    // Both keys exist, compare values
                    if ($expected[$key] !== $actual[$key]) {
                        // If both are arrays/objects, recursively compare
                        if (is_array($expected[$key]) && is_array($actual[$key])) {
                            $nestedResult = $this->compareJson($expected[$key], $actual[$key], $currentPath);
                            if (!$nestedResult['identical']) {
                                $differences = array_merge($differences, $nestedResult['differences']);
                                $missingKeys = array_merge($missingKeys, $nestedResult['missing_keys']);
                                $extraKeys = array_merge($extraKeys, $nestedResult['extra_keys']);
                            }
                        } else {
                            // Primitive values are different
                            $differences[] = [
                                'path' => $currentPath,
                                'expected' => $expected[$key],
                                'actual' => $actual[$key]
                            ];
                        }
                    }
                }
            }
        } else {
            // Compare primitive values
            if ($expected !== $actual) {
                $differences[] = [
                    'path' => $path ?: 'root',
                    'expected' => $expected,
                    'actual' => $actual
                ];
            }
        }

        return [
            'identical' => empty($differences),
            'differences' => $differences,
            'missing_keys' => array_values(array_unique($missingKeys)),
            'extra_keys' => array_values(array_unique($extraKeys))
        ];
    }

    // ==================== TEST SUITE RUNS METHODS ====================

    /**
     * Show test suite runs
     */
    public function runs($suiteId = null) {
        if (!$suiteId) {
            header('Location: ' . BASE_PATH . '/testsuite');
            exit();
        }

        $testSuiteModel = $this->model('testSuite');
        $suite = $testSuiteModel->getTestSuiteById($suiteId);

        if (!$suite) {
            $_SESSION['error_message'] = 'Test suite not found';
            header('Location: ' . BASE_PATH . '/testsuite');
            exit();
        }

        // Get pagination parameters
        $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
        $perPage = 10;

                            // Get runs for this suite with comparison status
        $runsData = $testSuiteModel->getTestSuiteRunsWithComparison($suiteId, $page, $perPage);
        $runs = $runsData['runs'];
        $totalRuns = $runsData['total'];
        $totalPages = ceil($totalRuns / $perPage);

        $this->view('testsuite/runs', [
            'title' => 'Test Suite Runs - ' . $suite['name'],
            'suite' => $suite,
            'runs' => $runs,
            'totalRuns' => $totalRuns,
            'currentPage' => $page,
            'totalPages' => $totalPages
        ]);
    }

                /**
     * Create new test suite run
     */
    public function createRun($suiteId = null) {
        if (!$suiteId) {
            header('Location: ' . BASE_PATH . '/testsuite');
            exit();
        }

        $testSuiteModel = $this->model('testSuite');
        $suite = $testSuiteModel->getTestSuiteById($suiteId);

        if (!$suite) {
            $_SESSION['error_message'] = 'Test suite not found';
            header('Location: ' . BASE_PATH . '/testsuite');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Validate input
                if (!isset($_POST['run_name']) || empty($_POST['run_name'])) {
                    throw new \Exception('Run name is required');
                }

                $runName = trim($_POST['run_name']);
                $processingMode = $_POST['processing_mode'] ?? 'automatic';

                // Create the test run with automatic status management
                $runData = [
                    'suite_id' => $suiteId,
                    'run_name' => $runName,
                    'status' => 'pending', // Will be updated based on processing
                    'type' => $processingMode,
                    'created_at' => date('Y-m-d H:i:s')
                ];

                $runId = $testSuiteModel->createTestSuiteRun($runData);


                if ($runId) {
                    // Update run status to running and set started_at
                    $testSuiteModel->updateTestSuiteRun($runId, [
                        'status' => 'running',
                        'started_at' => date('Y-m-d H:i:s')
                    ]);
                    
                    if ($processingMode === 'automatic') {
                        // Get selected file IDs
                        $selectedFileIds = $_POST['selected_files'] ?? [];
                        // For automatic mode, just create run file entries with expected results
                        // Actual results will be updated by cron job later
                        $this->createRunFileEntries($suiteId, $runId, $selectedFileIds);
                        
                        // Update run status to pending (will be updated by cron job)
                        $testSuiteModel->updateTestSuiteRun($runId, [
                            'status' => 'pending',
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                    } else {
                        // Manual mode - process actual results for selected files
                        $selectedFileIds = $_POST['selected_files'] ?? [];
                        $actualResults = $_POST['actual_results'] ?? [];
                        
                        foreach ($selectedFileIds as $fileId) {
                            $actualResult = $actualResults[$fileId] ?? null;
                            if (!empty($actualResult)) {
                                // Get the file's expected result
                                $file = $testSuiteModel->getSuiteFileById($fileId);
                                $expectedResult = $file['expected_result'] ?? null;
                                
                                // Create run file entry with expected result and manual type
                                $testSuiteModel->createRunFile($runId, $fileId, $expectedResult, 'Manual Run', null);
                                
                                // Update the run file with actual result
                                $testSuiteModel->updateRunFileActualResult($runId, $fileId, $actualResult);
                                
                                if ($expectedResult) {
                                    $expectedJson = json_decode($expectedResult, true);
                                    $actualJson = json_decode($actualResult, true);
                                    
                                    if ($expectedJson && $actualJson) {
                                        $comparisonResult = $this->compareJson($expectedJson, $actualJson);
                                        $resultsMatch = isset($comparisonResult['identical']) ? ($comparisonResult['identical'] ? 1 : 0) : null;
                                        
                                        // Update comparison results
                                        $testSuiteModel->updateRunFileComparisonResults($runId, $fileId, $resultsMatch, json_encode($comparisonResult));
                                    }
                                }
                            }
                        }
                        
                        // Update run status to completed
                        $testSuiteModel->updateTestSuiteRun($runId, [
                            'status' => 'completed',
                            'completed_at' => date('Y-m-d H:i:s')
                        ]);
                    }

                    $_SESSION['success_message'] = 'Test run created successfully';
                    header('Location: ' . BASE_PATH . '/testsuite/runs/' . $suiteId);
                    exit();
                } else {
                    throw new \Exception('Failed to create test run');
                }
            } catch (\Exception $e) {
                $_SESSION['error_message'] = $e->getMessage();
            }
        }

        // Get all files for this suite
        $files = $testSuiteModel->getSuiteFiles($suiteId);

        $this->view('testsuite/create_run', [
            'title' => 'Create Test Run - ' . $suite['name'],
            'suite' => $suite,
            'files' => $files
        ]);
    }

    /**
     * Create run file entries with expected results (for automatic mode)
     */
    private function createRunFileEntries($suiteId, $runId, $selectedFileIds = []) {
        $testSuiteModel = $this->model('testSuite');
        
        // Only process selected files
        foreach ($selectedFileIds as $fileId) {
            // Get the file details
            $file = $testSuiteModel->getSuiteFileById($fileId);
            if (!$file) {
                continue; // Skip if file doesn't exist
            }
            
            // Create run file entry with expected result from test_suite_files
            $expectedResult = isset($file['expected_result']) && $file['expected_result'] ? $file['expected_result'] : null;
            
            // Generate a unique doc-pro-ai-id for this file
            $docProAiId = null;
            
            $testSuiteModel->createRunFile($runId, $fileId, $expectedResult, 'Automatic Run', $docProAiId);
        }
    }

    /**
     * Update run file entries for editing (for automatic mode)
     */
    private function updateRunFileEntries($runId, $selectedFileIds = []) {
        $testSuiteModel = $this->model('testSuite');
        
        // First, remove all existing run files
        $testSuiteModel->deleteRunFiles($runId);
        
        // Then create new run file entries for selected files
        foreach ($selectedFileIds as $fileId) {
            // Get the file details
            $file = $testSuiteModel->getSuiteFileById($fileId);
            if (!$file) {
                continue; // Skip if file doesn't exist
            }
            
            // Create run file entry with expected result from test_suite_files
            $expectedResult = isset($file['expected_result']) && $file['expected_result'] ? $file['expected_result'] : null;
            
            // Generate a unique doc-pro-ai-id for this file
            $docProAiId = null;
            
            $testSuiteModel->createRunFile($runId, $fileId, $expectedResult, 'Automatic Run', $docProAiId);
        }
    }

    /**
     * Generate a unique DocPro AI ID
     */
    private function generateDocProAiId() {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );
    }

    /**
     * Process files for a test run (for manual mode or cron job)
     */
    private function processFilesForRun($suiteId, $runId) {
        $testSuiteModel = $this->model('testSuite');
        $files = $testSuiteModel->getSuiteFiles($suiteId);
        
        foreach ($files as $file) {
            // Create run file entry with expected result from test_suite_files
            $expectedResult = isset($file['expected_result']) && $file['expected_result'] ? $file['expected_result'] : null;
            $testSuiteModel->createRunFile($runId, $file['id'], $expectedResult, 'Automatic Run');
            
            // Process the file through your API
            $processedResult = $this->processFile($file);
            
            if ($processedResult) {
                // Update the run file with processed result as actual result
                $testSuiteModel->updateRunFileActualResult($runId, $file['id'], json_encode($processedResult));
                
                // If we have both expected and processed results, compare them
                if ($expectedResult) {
                    $expectedJson = json_decode($expectedResult, true);
                    $comparisonResult = $this->compareJson($expectedJson, $processedResult);
                    $resultsMatch = isset($comparisonResult['identical']) ? ($comparisonResult['identical'] ? 1 : 0) : null;
                    
                    // Update comparison results
                    $testSuiteModel->updateRunFileComparisonResults($runId, $file['id'], $resultsMatch, json_encode($comparisonResult));
                }
            }
        }
    }

    /**
     * Process a single file through the API
     */
    private function processFile($file) {
        // TODO: Implement your API call here
        // This is where you would call your DocProAI API to process the file
        // For now, returning a mock result
        
        $filePath = $file['file_path'];
        $fileName = $file['original_name'];
        
        // Mock API response - replace with actual API call
        return [
            'status' => 'success',
            'file_processed' => $fileName,
            'processing_time' => rand(1, 5),
            'extracted_data' => [
                'text_content' => 'Sample extracted text',
                'confidence' => 0.95
            ]
        ];
    }

    /**
     * Show test suite run details
     */
    public function showRun($runId = null) {
        if (!$runId) {
            header('Location: ' . BASE_PATH . '/testsuite');
            exit();
        }

        $testSuiteModel = $this->model('testSuite');
        $run = $testSuiteModel->getTestSuiteRunById($runId);

        if (!$run) {
            $_SESSION['error_message'] = 'Test run not found';
            header('Location: ' . BASE_PATH . '/testsuite');
            exit();
        }

        // Get the suite information
        $suite = $testSuiteModel->getTestSuiteById($run['suite_id']);
        
        // Get run files with results
        $runFiles = $testSuiteModel->getRunFiles($runId);

        $this->view('testsuite/show_run', [
            'title' => 'Test Run - ' . $run['run_name'],
            'suite' => $suite,
            'run' => $run,
            'runFiles' => $runFiles
        ]);
    }

            /**
         * Edit test suite run
         */
        public function editRun($runId = null) {
            if (!$runId) {
                header('Location: ' . BASE_PATH . '/testsuite');
                exit();
            }

            $testSuiteModel = $this->model('testSuite');
            $run = $testSuiteModel->getTestSuiteRunById($runId);

            if (!$run) {
                $_SESSION['error_message'] = 'Test run not found';
                header('Location: ' . BASE_PATH . '/testsuite');
                exit();
            }

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                try {
                    // Validate input
                    if (!isset($_POST['run_name']) || empty($_POST['run_name'])) {
                        throw new \Exception('Run name is required');
                    }

                    $runName = trim($_POST['run_name']);
                    $processingMode = $_POST['processing_mode'] ?? 'automatic';
                    $selectedFileIds = $_POST['selected_files'] ?? [];

                    if (empty($selectedFileIds)) {
                        throw new \Exception('Please select at least one file to process');
                    }

                    // Update run basic information
                    $runData = [
                        'id' => $runId,
                        'run_name' => $runName,
                        'type' => $processingMode,
                        'updated_at' => date('Y-m-d H:i:s')
                    ];

                    $result = $testSuiteModel->updateTestSuiteRun($runData);

                    if (!$result) {
                        throw new \Exception('Failed to update test run');
                    }

                    // Handle file processing based on mode
                    if ($processingMode === 'automatic') {
                        // For automatic mode, update run file entries
                        $this->updateRunFileEntries($runId, $selectedFileIds);
                        
                        // Update run status to pending (will be updated by cron job)
                        $testSuiteModel->updateTestSuiteRun($runId, [
                            'status' => 'pending',
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                    } else {
                        // Manual mode - process actual results for selected files
                        $actualResults = $_POST['actual_results'] ?? [];
                        
                        // First, remove all existing run files
                        $testSuiteModel->deleteRunFiles($runId);
                        
                        // Then create new run file entries for selected files
                        foreach ($selectedFileIds as $fileId) {
                            $actualResult = $actualResults[$fileId] ?? null;
                            
                            // Get the file's expected result
                            $file = $testSuiteModel->getSuiteFileById($fileId);
                            $expectedResult = $file['expected_result'] ?? null;
                            
                            // Create run file entry with expected result and manual type
                            $testSuiteModel->createRunFile($runId, $fileId, $expectedResult, 'Manual Run', null);
                            
                            // Update the run file with actual result if provided
                            if (!empty($actualResult)) {
                                $testSuiteModel->updateRunFileActualResult($runId, $fileId, $actualResult);
                                
                                if ($expectedResult) {
                                    $expectedJson = json_decode($expectedResult, true);
                                    $actualJson = json_decode($actualResult, true);
                                    
                                    if ($expectedJson && $actualJson) {
                                        $comparisonResult = $this->compareJson($expectedJson, $actualJson);
                                        $resultsMatch = isset($comparisonResult['identical']) ? ($comparisonResult['identical'] ? 1 : 0) : null;
                                        
                                        // Update comparison results
                                        $testSuiteModel->updateRunFileComparisonResults($runId, $fileId, $resultsMatch, json_encode($comparisonResult));
                                    }
                                }
                            }
                        }
                        
                        // Update run status to completed
                        $testSuiteModel->updateTestSuiteRun($runId, [
                            'status' => 'completed',
                            'completed_at' => date('Y-m-d H:i:s')
                        ]);
                    }

                    $_SESSION['success_message'] = 'Test run updated successfully';
                    header('Location: ' . BASE_PATH . '/testsuite/runs/' . $run['suite_id']);
                    exit();
                } catch (\Exception $e) {
                    $_SESSION['error_message'] = $e->getMessage();
                }
            }

            // Get the suite information and files
            $suite = $testSuiteModel->getTestSuiteById($run['suite_id']);
            $files = $testSuiteModel->getSuiteFiles($run['suite_id']);
            $runFiles = $testSuiteModel->getRunFiles($runId);

            $this->view('testsuite/edit_run', [
                'title' => 'Edit Test Run - ' . $run['run_name'],
                'suite' => $suite,
                'run' => $run,
                'files' => $files,
                'runFiles' => $runFiles
            ]);
        }

    /**
     * Delete test suite run
     */
    public function deleteRun($runId = null) {
        if (!$runId) {
            header('Location: ' . BASE_PATH . '/testsuite');
            exit();
        }

        $testSuiteModel = $this->model('testSuite');
        $run = $testSuiteModel->getTestSuiteRunById($runId);

        if (!$run) {
            $_SESSION['error_message'] = 'Test run not found';
            header('Location: ' . BASE_PATH . '/testsuite');
            exit();
        }

        $result = $testSuiteModel->deleteTestSuiteRun($runId);

        if ($result) {
            $_SESSION['success_message'] = 'Test run deleted successfully';
        } else {
            $_SESSION['error_message'] = 'Failed to delete test run';
        }

        header('Location: ' . BASE_PATH . '/testsuite/runs/' . $run['suite_id']);
        exit();
    }

            /**
         * Compare test suite run results
         */
        public function compareRun($runId = null) {
            if (!$runId) {
                header('Location: ' . BASE_PATH . '/testsuite');
                exit();
            }

            $testSuiteModel = $this->model('testSuite');
            $run = $testSuiteModel->getTestSuiteRunById($runId);

            if (!$run) {
                $_SESSION['error_message'] = 'Test run not found';
                header('Location: ' . BASE_PATH . '/testsuite');
                exit();
            }

            // Get the suite information
            $suite = $testSuiteModel->getTestSuiteById($run['suite_id']);
            
            // Get run files
            $runFiles = $testSuiteModel->getRunFiles($runId);
            
            // Check if we're comparing a specific file
            $specificFile = null;
            $fileId = $_GET['file'] ?? null;
            
            if ($fileId) {
                foreach ($runFiles as $file) {
                    if ($file['file_id'] == $fileId) {
                        $specificFile = $file;
                        break;
                    }
                }
            }

            // Parse JSON data for comparison
            $expectedResult = null;
            $actualResult = null;
            $comparisonResult = null;
            $fileName = '';

            if ($specificFile) {
                // Compare specific file
                $fileName = $specificFile['original_name'];
                if ($specificFile['expected_result']) {
                    $expectedResult = json_decode($specificFile['expected_result'], true);
                }
                if ($specificFile['actual_result']) {
                    $actualResult = json_decode($specificFile['actual_result'], true);
                }
                
                // Perform comparison if both results are available
                if ($expectedResult && $actualResult) {
                    $comparisonResult = $this->compareJson($expectedResult, $actualResult);
                    
                    // Update comparison status in database
                    $resultsMatch = $comparisonResult['identical'] ? 1 : 0;
                    $testSuiteModel->updateRunFileComparisonResults($runId, $specificFile['file_id'], $resultsMatch, json_encode($comparisonResult));
                }
            } else {
                // Compare all files (aggregate view)
                $allComparisons = [];
                $totalFiles = count($runFiles);
                $matchingFiles = 0;
                
                foreach ($runFiles as $file) {
                    if ($file['expected_result'] && $file['actual_result']) {
                        $fileExpected = json_decode($file['expected_result'], true);
                        $fileActual = json_decode($file['actual_result'], true);
                        
                        if ($fileExpected && $fileActual) {
                            $fileComparison = $this->compareJson($fileExpected, $fileActual);
                            $allComparisons[] = [
                                'file_name' => $file['original_name'],
                                'file_id' => $file['file_id'],
                                'comparison' => $fileComparison,
                                'matches' => $fileComparison['identical']
                            ];
                            
                            if ($fileComparison['identical']) {
                                $matchingFiles++;
                            }
                        }
                    }
                }
                
                $comparisonResult = [
                    'identical' => ($matchingFiles === $totalFiles && $totalFiles > 0),
                    'total_files' => $totalFiles,
                    'matching_files' => $matchingFiles,
                    'file_comparisons' => $allComparisons
                ];
            }

            $this->view('testsuite/compare_run', [
                'title' => 'Compare Results - ' . $run['run_name'],
                'suite' => $suite,
                'run' => $run,
                'runFiles' => $runFiles,
                'specificFile' => $specificFile,
                'fileName' => $fileName,
                'expectedResult' => $expectedResult,
                'actualResult' => $actualResult,
                'comparisonResult' => $comparisonResult
            ]);
        }

    /**
     * Update expected result for a file
     */
    public function updateFileExpectedResult() {
        // Start output buffering to prevent any unwanted output
        ob_start();
        
        // Set JSON content type
        header('Content-Type: application/json');
        
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                echo json_encode(['success' => false, 'message' => 'Method not allowed']);
                return;
            }
            
            $fileId = $_POST['file_id'] ?? null;
            $expectedResult = $_POST['expected_result'] ?? null;
            
            if (!$fileId || !$expectedResult) {
                echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
                return;
            }
            
            // Validate JSON
            if (!json_decode($expectedResult)) {
                echo json_encode(['success' => false, 'message' => 'Invalid JSON format']);
                return;
            }
            
            $testSuiteModel = new \App\Models\TestSuiteModel();
            
            if ($testSuiteModel->updateFileExpectedResult($fileId, $expectedResult)) {
                echo json_encode(['success' => true, 'message' => 'Expected result updated successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update expected result']);
            }
            
        } catch (\Exception $e) {
            // Log the error
            error_log("Error in updateFileExpectedResult: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Server error occurred']);
        }
        
        // Get the final output
        $output = ob_get_clean();
        
        // Check if there's any unexpected output before our JSON response
        $jsonStart = strpos($output, '{"success":');
        if ($jsonStart > 0) {
            $unexpectedOutput = substr($output, 0, $jsonStart);
            if (!empty(trim($unexpectedOutput))) {
                error_log("Unexpected output in updateFileExpectedResult: " . $unexpectedOutput);
            }
            // Only send the JSON part
            echo substr($output, $jsonStart);
        } else {
            // Send the entire output
            echo $output;
        }
    }

} 