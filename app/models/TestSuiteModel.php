<?php
namespace App\Models;

use Core\Model;

class TestSuiteModel extends Model {
    
    public function __construct() {
        parent::__construct();
        
        // Use separate database connection for test suite
        require_once APP_ROOT . '/config/database_test_suite.php';
        
        try {
            $this->db = getTestSuiteDatabase();
            error_log("TestSuiteModel: Database connection successful");
        } catch (\Exception $e) {
            // If database connection fails, set db to null
            // This will cause methods to return empty results instead of crashing
            $this->db = null;
            error_log("TestSuiteModel: Database connection failed: " . $e->getMessage());
        }
    }
    
    /**
     * Get test suites with pagination and search
     */
    public function getTestSuites($page = 1, $perPage = 10, $search = null) {
        if (!$this->db) {
            return [];
        }
        
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT ts.id, ts.name, ts.description, ts.created_at, ts.updated_at, 
                       COUNT(tsf.id) AS file_count
                FROM test_suites ts
                LEFT JOIN test_suite_files tsf ON ts.id = tsf.suite_id";
        
        $params = [];
        
        // Add search filter
        if ($search) {
            $sql .= " WHERE (ts.name LIKE :search OR ts.description LIKE :search)";
            $params[':search'] = "%$search%";
        }
        
        $sql .= " GROUP BY ts.id ORDER BY ts.created_at DESC LIMIT :limit OFFSET :offset";
        
        $params[':limit'] = $perPage;
        $params[':offset'] = $offset;
        
        try {
            $stmt = $this->db->prepare($sql);
            
            // Bind parameters
            foreach ($params as $key => $value) {
                if ($key === ':limit' || $key === ':offset') {
                    $stmt->bindValue($key, $value, \PDO::PARAM_INT);
                } else {
                    $stmt->bindValue($key, $value);
                }
            }
            
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (\PDOException $e) {
            error_log("Error fetching test suites: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get total number of test suites
     */
    public function getTotalTestSuites($search = null) {
        if (!$this->db) {
            return 0;
        }
        
        $sql = "SELECT COUNT(*) FROM test_suites";
        $params = [];
        
        if ($search) {
            $sql .= " WHERE (name LIKE :search OR description LIKE :search)";
            $params[':search'] = "%$search%";
        }
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchColumn();
        } catch (\PDOException $e) {
            error_log("Error counting test suites: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Get test suite by ID
     */
    public function getTestSuiteById($id) {
        if (!$this->db) {
            return null;
        }
        
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM test_suites WHERE id = :id
            ");
            $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch();
        } catch (\PDOException $e) {
            error_log("Error fetching test suite: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Check if suite name exists
     */
    public function suiteNameExists($name, $excludeId = null) {
        if (!$this->db) {
            return false;
        }
        
        $sql = "SELECT COUNT(*) FROM test_suites WHERE name = :name";
        $params = [':name' => $name];
        
        if ($excludeId) {
            $sql .= " AND id != :exclude_id";
            $params[':exclude_id'] = $excludeId;
        }
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchColumn() > 0;
        } catch (\PDOException $e) {
            error_log("Error checking suite name: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Create new test suite
     */
    public function createTestSuite($suiteData) {
        if (!$this->db) {
            return false;
        }
        
        $sql = "INSERT INTO test_suites (name, description, created_at) 
                VALUES (:name, :description, :created_at)";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':name', $suiteData['name']);
            $stmt->bindParam(':description', $suiteData['description']);
            $stmt->bindParam(':created_at', $suiteData['created_at']);
            
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error creating test suite: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update test suite
     */
    public function updateTestSuite($suiteData) {
        if (!$this->db) {
            return false;
        }
        
        $sql = "UPDATE test_suites 
                SET name = :name, description = :description, updated_at = :updated_at 
                WHERE id = :id";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':name', $suiteData['name']);
            $stmt->bindValue(':description', $suiteData['description']);
            $stmt->bindValue(':updated_at', $suiteData['updated_at']);
            $stmt->bindValue(':id', $suiteData['id'], \PDO::PARAM_INT);
            
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error updating test suite: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete test suite
     */
    public function deleteTestSuite($id) {
        if (!$this->db) {
            return false;
        }
        
        try {
            // Start transaction
            $this->db->beginTransaction();
            
            // Delete associated files first
            $stmt = $this->db->prepare("DELETE FROM test_suite_files WHERE suite_id = :suite_id");
            $stmt->bindParam(':suite_id', $id, \PDO::PARAM_INT);
            $stmt->execute();
            
            // Delete the test suite
            $stmt = $this->db->prepare("DELETE FROM test_suites WHERE id = :id");
            $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
            $result = $stmt->execute();
            
            // Commit transaction
            $this->db->commit();
            
            return $result;
        } catch (\PDOException $e) {
            // Rollback transaction
            $this->db->rollBack();
            error_log("Error deleting test suite: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get files for a test suite
     */
    public function getSuiteFiles($suiteId) {
        if (!$this->db) {
            return [];
        }
        
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM test_suite_files 
                WHERE suite_id = :suite_id 
                ORDER BY uploaded_at DESC
            ");
            $stmt->bindParam(':suite_id', $suiteId, \PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (\PDOException $e) {
            error_log("Error fetching suite files: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get file by ID
     */
    public function getSuiteFileById($fileId) {
        if (!$this->db) {
            return null;
        }
        
        try {
            $stmt = $this->db->prepare("SELECT * FROM test_suite_files WHERE id = :id");
            $stmt->bindParam(':id', $fileId, \PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch();
        } catch (\PDOException $e) {
            error_log("Error fetching suite file: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Add file to test suite
     */
    public function addSuiteFile($fileData) {
        $sql = "INSERT INTO test_suite_files (suite_id, original_name, file_name, file_path, file_size, file_type, expected_result, uploaded_at) 
                VALUES (:suite_id, :original_name, :file_name, :file_path, :file_size, :file_type, :expected_result, :uploaded_at)";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':suite_id', $fileData['suite_id']);
            $stmt->bindParam(':original_name', $fileData['original_name']);
            $stmt->bindParam(':file_name', $fileData['file_name']);
            $stmt->bindParam(':file_path', $fileData['file_path']);
            $stmt->bindParam(':file_size', $fileData['file_size']);
            $stmt->bindParam(':file_type', $fileData['file_type']);
            
            // Use bindValue for null values to avoid reference issues
            $expectedResult = $fileData['expected_result'] ?? null;
            
            $stmt->bindValue(':expected_result', $expectedResult);
            $stmt->bindParam(':uploaded_at', $fileData['uploaded_at']);
            
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error adding suite file: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete file from test suite
     */
    public function deleteSuiteFile($fileId) {
        try {
            $stmt = $this->db->prepare("DELETE FROM test_suite_files WHERE id = :id");
            $stmt->bindParam(':id', $fileId, \PDO::PARAM_INT);
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error deleting suite file: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get file statistics for a test suite
     */
    public function getSuiteFileStats($suiteId) {
        try {
            $stmt = $this->db->prepare("
                SELECT 
                    COUNT(*) as total_files,
                    SUM(file_size) as total_size,
                    COUNT(CASE WHEN file_type LIKE 'image/%' THEN 1 END) as image_files,
                    COUNT(CASE WHEN file_type LIKE 'application/pdf' THEN 1 END) as pdf_files,
                    COUNT(CASE WHEN file_type LIKE 'application/vnd.openxmlformats%' THEN 1 END) as docx_files,
                    COUNT(CASE WHEN file_type = 'text/plain' THEN 1 END) as txt_files
                FROM test_suite_files 
                WHERE suite_id = :suite_id
            ");
            $stmt->bindParam(':suite_id', $suiteId, \PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch();
        } catch (\PDOException $e) {
            error_log("Error fetching suite file stats: " . $e->getMessage());
            return null;
        }
    }

    // ==================== TEST SUITE RUNS METHODS ====================

        /**
         * Create new test suite run
         */
        public function createTestSuiteRun($runData) {
            if (!$this->db) {
                return false;
            }
            
            $sql = "INSERT INTO test_suite_runs (suite_id, run_name, status, type, created_at) 
                    VALUES (:suite_id, :run_name, :status, :type, :created_at)";
            
            try {
                $stmt = $this->db->prepare($sql);
                $stmt->bindParam(':suite_id', $runData['suite_id']);
                $stmt->bindParam(':run_name', $runData['run_name']);
                $stmt->bindParam(':status', $runData['status']);
                $stmt->bindParam(':type', $runData['type']);
                $stmt->bindParam(':created_at', $runData['created_at']);
                
                if ($stmt->execute()) {
                    return $this->db->lastInsertId();
                }
                return false;
            } catch (\PDOException $e) {
                error_log("Error creating test suite run: " . $e->getMessage());
                return false;
            }
        }

    /**
     * Get test suite runs by suite ID
     */
    public function getTestSuiteRuns($suiteId, $page = 1, $perPage = 10) {
        if (!$this->db) {
            return [];
        }
        
        $offset = ($page - 1) * $perPage;
        
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM test_suite_runs 
                WHERE suite_id = :suite_id 
                ORDER BY created_at DESC 
                LIMIT :limit OFFSET :offset
            ");
            $stmt->bindParam(':suite_id', $suiteId, \PDO::PARAM_INT);
            $stmt->bindParam(':limit', $perPage, \PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, \PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (\PDOException $e) {
            error_log("Error fetching test suite runs: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get test suite run by ID
     */
    public function getTestSuiteRunById($runId) {
        if (!$this->db) {
            return null;
        }
        
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM test_suite_runs WHERE id = :id
            ");
            $stmt->bindParam(':id', $runId, \PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch();
        } catch (\PDOException $e) {
            error_log("Error fetching test suite run: " . $e->getMessage());
            return null;
        }
    }

            /**
         * Update test suite run
         */
        public function updateTestSuiteRun($runData) {
            if (!$this->db) {
                return false;
            }
            
            $sql = "UPDATE test_suite_runs 
                    SET run_name = :run_name, expected_result = :expected_result, actual_result = :actual_result, 
                        status = :status, results_match = :results_match, comparison_details = :comparison_details,
                        started_at = :started_at, completed_at = :completed_at, updated_at = :updated_at 
                    WHERE id = :id";
            
            try {
                $stmt = $this->db->prepare($sql);
                $stmt->bindValue(':run_name', $runData['run_name']);
                $stmt->bindValue(':expected_result', $runData['expected_result']);
                $stmt->bindValue(':actual_result', $runData['actual_result']);
                $stmt->bindValue(':status', $runData['status']);
                $stmt->bindValue(':results_match', $runData['results_match']);
                $stmt->bindValue(':comparison_details', $runData['comparison_details']);
                $stmt->bindValue(':started_at', $runData['started_at']);
                $stmt->bindValue(':completed_at', $runData['completed_at']);
                $stmt->bindValue(':updated_at', $runData['updated_at']);
                $stmt->bindValue(':id', $runData['id'], \PDO::PARAM_INT);
                
                return $stmt->execute();
            } catch (\PDOException $e) {
                error_log("Error updating test suite run: " . $e->getMessage());
                return false;
            }
        }

    /**
     * Delete test suite run
     */
    public function deleteTestSuiteRun($runId) {
        if (!$this->db) {
            return false;
        }
        
        try {
            $stmt = $this->db->prepare("DELETE FROM test_suite_runs WHERE id = :id");
            $stmt->bindParam(':id', $runId, \PDO::PARAM_INT);
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error deleting test suite run: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get total number of test suite runs for a suite
     */
    public function getTotalTestSuiteRuns($suiteId) {
        if (!$this->db) {
            return 0;
        }
        
        try {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM test_suite_runs WHERE suite_id = :suite_id");
            $stmt->bindParam(':suite_id', $suiteId, \PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchColumn();
        } catch (\PDOException $e) {
            error_log("Error counting test suite runs: " . $e->getMessage());
            return 0;
        }
    }

            /**
         * Get latest test suite run for a suite
         */
        public function getLatestTestSuiteRun($suiteId) {
            if (!$this->db) {
                return null;
            }
            
            try {
                $stmt = $this->db->prepare("
                    SELECT * FROM test_suite_runs 
                    WHERE suite_id = :suite_id 
                    ORDER BY created_at DESC 
                    LIMIT 1
                ");
                $stmt->bindParam(':suite_id', $suiteId, \PDO::PARAM_INT);
                $stmt->execute();
                return $stmt->fetch();
            } catch (\PDOException $e) {
                error_log("Error fetching latest test suite run: " . $e->getMessage());
                return null;
            }
        }

        /**
         * Update comparison results for a test suite run
         */
        public function updateComparisonResults($runId, $resultsMatch, $comparisonDetails) {
            if (!$this->db) {
                return false;
            }
            
            try {
                $stmt = $this->db->prepare("
                    UPDATE test_suite_runs 
                    SET results_match = :results_match, comparison_details = :comparison_details, updated_at = NOW() 
                    WHERE id = :id
                ");
                $stmt->bindParam(':results_match', $resultsMatch, \PDO::PARAM_INT);
                $stmt->bindParam(':comparison_details', $comparisonDetails);
                $stmt->bindParam(':id', $runId, \PDO::PARAM_INT);
                
                return $stmt->execute();
            } catch (\PDOException $e) {
                error_log("Error updating comparison results: " . $e->getMessage());
                return false;
            }
        }

        /**
         * Get test suite runs with comparison status
         */
        public function getTestSuiteRunsWithComparison($suiteId, $page = 1, $perPage = 10) {
            if (!$this->db) {
                return ['runs' => [], 'total' => 0];
            }
            
            $offset = ($page - 1) * $perPage;
            
            try {
                // Get total count
                $countStmt = $this->db->prepare("
                    SELECT COUNT(*) as total 
                    FROM test_suite_runs 
                    WHERE suite_id = :suite_id
                ");
                $countStmt->bindParam(':suite_id', $suiteId, \PDO::PARAM_INT);
                $countStmt->execute();
                $total = $countStmt->fetch()['total'];
                
                // Get runs with file results summary
                $stmt = $this->db->prepare("
                    SELECT r.*, 
                           CASE 
                               WHEN r.status = 'completed' THEN 'completed'
                               WHEN r.status = 'running' THEN 'running'
                               WHEN r.status = 'failed' THEN 'failed'
                               ELSE 'pending'
                           END as comparison_status,
                           (SELECT COUNT(*) FROM test_suite_run_files rf WHERE rf.run_id = r.id) as total_files,
                           (SELECT COUNT(*) FROM test_suite_run_files rf WHERE rf.run_id = r.id AND rf.expected_result IS NOT NULL) as files_with_expected,
                           (SELECT COUNT(*) FROM test_suite_run_files rf WHERE rf.run_id = r.id AND rf.actual_result IS NOT NULL) as files_with_actual,
                           (SELECT COUNT(*) FROM test_suite_run_files rf WHERE rf.run_id = r.id AND rf.results_match = 1) as files_matched,
                           (SELECT COUNT(*) FROM test_suite_run_files rf WHERE rf.run_id = r.id AND rf.results_match = 0) as files_differed
                    FROM test_suite_runs r
                    WHERE r.suite_id = :suite_id 
                    ORDER BY r.created_at DESC
                    LIMIT :limit OFFSET :offset
                ");
                $stmt->bindParam(':suite_id', $suiteId, \PDO::PARAM_INT);
                $stmt->bindParam(':limit', $perPage, \PDO::PARAM_INT);
                $stmt->bindParam(':offset', $offset, \PDO::PARAM_INT);
                $stmt->execute();
                $runs = $stmt->fetchAll();
                
                return ['runs' => $runs, 'total' => $total];
            } catch (\PDOException $e) {
                error_log("Error fetching test suite runs with comparison: " . $e->getMessage());
                return ['runs' => [], 'total' => 0];
            }
        }

    /**
     * Update expected result for a file
     */
    public function updateFileExpectedResult($fileId, $expectedResult) {
        if (!$this->db) {
            error_log("TestSuiteModel: No database connection available");
            return false;
        }
        
        try {
            $stmt = $this->db->prepare("
                UPDATE test_suite_files 
                SET expected_result = :expected_result 
                WHERE id = :id
            ");
            $stmt->bindParam(':expected_result', $expectedResult);
            $stmt->bindParam(':id', $fileId, \PDO::PARAM_INT);
            
            $result = $stmt->execute();
            error_log("TestSuiteModel: updateFileExpectedResult executed successfully for file ID: $fileId");
            return $result;
        } catch (\PDOException $e) {
            error_log("Error updating file expected result: " . $e->getMessage());
            error_log("File ID: $fileId, Expected Result: " . substr($expectedResult, 0, 100) . "...");
            return false;
        }
    }

    /**
     * Get files with expected results for a test suite
     */
    public function getSuiteFilesWithExpectedResults($suiteId) {
        if (!$this->db) {
            return [];
        }
        
        try {
            $stmt = $this->db->prepare("
                SELECT *, 
                       CASE 
                           WHEN expected_result IS NOT NULL THEN 'has_expected'
                           ELSE 'no_expected'
                       END as expected_status
                FROM test_suite_files 
                WHERE suite_id = :suite_id 
                ORDER BY uploaded_at DESC
            ");
            $stmt->bindParam(':suite_id', $suiteId, \PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (\PDOException $e) {
            error_log("Error fetching suite files with expected results: " . $e->getMessage());
            return [];
        }
    }



    /**
     * Get files with comparison status for a test suite
     */
    public function getSuiteFilesWithComparison($suiteId) {
        if (!$this->db) {
            return [];
        }
        
        try {
            $stmt = $this->db->prepare("
                SELECT *, 
                       CASE 
                           WHEN expected_result IS NOT NULL THEN 'has_expected'
                           ELSE 'no_expected'
                       END as expected_status
                FROM test_suite_files 
                WHERE suite_id = :suite_id 
                ORDER BY uploaded_at DESC
            ");
            $stmt->bindParam(':suite_id', $suiteId, \PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (\PDOException $e) {
            error_log("Error fetching suite files with comparison: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Create a run file entry
     */
    public function createRunFile($runId, $fileId, $expectedResult = null, $type = 'Manual Run', $docProAiId = null) {
        if (!$this->db) {
            return false;
        }
        
        try {
            $stmt = $this->db->prepare("
                INSERT INTO test_suite_run_files (run_id, file_id, expected_result, type, status, doc_pro_ai_id, processed_at) 
                VALUES (:run_id, :file_id, :expected_result, :type, 'New', :doc_pro_ai_id, NOW())
            ");
            $stmt->bindParam(':run_id', $runId, \PDO::PARAM_INT);
            $stmt->bindParam(':file_id', $fileId, \PDO::PARAM_INT);
            $stmt->bindValue(':expected_result', $expectedResult);
            $stmt->bindParam(':type', $type);
            $stmt->bindValue(':doc_pro_ai_id', $docProAiId);
            
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error creating run file: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Update actual result for a run file
     */
    public function updateRunFileActualResult($runId, $fileId, $actualResult) {
        if (!$this->db) {
            return false;
        }
        
        try {
            $stmt = $this->db->prepare("
                UPDATE test_suite_run_files 
                SET actual_result = :actual_result, processed_at = NOW()
                WHERE run_id = :run_id AND file_id = :file_id
            ");
            $stmt->bindParam(':actual_result', $actualResult);
            $stmt->bindParam(':run_id', $runId, \PDO::PARAM_INT);
            $stmt->bindParam(':file_id', $fileId, \PDO::PARAM_INT);
            
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error updating run file actual result: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Update comparison results for a run file
     */
    public function updateRunFileComparisonResults($runId, $fileId, $resultsMatch, $comparisonDetails) {
        if (!$this->db) {
            return false;
        }
        
        try {
            $stmt = $this->db->prepare("
                UPDATE test_suite_run_files 
                SET results_match = :results_match, comparison_details = :comparison_details, processed_at = NOW()
                WHERE run_id = :run_id AND file_id = :file_id
            ");
            $stmt->bindParam(':results_match', $resultsMatch, \PDO::PARAM_INT);
            $stmt->bindParam(':comparison_details', $comparisonDetails);
            $stmt->bindParam(':run_id', $runId, \PDO::PARAM_INT);
            $stmt->bindParam(':file_id', $fileId, \PDO::PARAM_INT);
            
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error updating run file comparison results: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get run files with results for a specific run
     */
    public function getRunFiles($runId) {
        if (!$this->db) {
            return [];
        }
        
        try {
            $stmt = $this->db->prepare("
                SELECT rf.*, f.original_name, f.file_size, f.expected_result,
                       CASE 
                           WHEN rf.results_match = 1 THEN 'match'
                           WHEN rf.results_match = 0 THEN 'differ'
                           ELSE 'not_compared'
                       END as comparison_status
                FROM test_suite_run_files rf
                JOIN test_suite_files f ON rf.file_id = f.id
                WHERE rf.run_id = :run_id
                ORDER BY f.original_name
            ");
            $stmt->bindParam(':run_id', $runId, \PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (\PDOException $e) {
            error_log("Error fetching run files: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get run file by run_id and file_id
     */
    public function getRunFile($runId, $fileId) {
        if (!$this->db) {
            return null;
        }
        
        try {
            $stmt = $this->db->prepare("
                SELECT rf.*, f.original_name, f.file_size, f.expected_result
                FROM test_suite_run_files rf
                JOIN test_suite_files f ON rf.file_id = f.id
                WHERE rf.run_id = :run_id AND rf.file_id = :file_id
            ");
            $stmt->bindParam(':run_id', $runId, \PDO::PARAM_INT);
            $stmt->bindParam(':file_id', $fileId, \PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch();
        } catch (\PDOException $e) {
            error_log("Error fetching run file: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Get run file by doc_pro_ai_id
     */
    public function getRunFileByDocProAiId($docProAiId) {
        if (!$this->db) {
            return null;
        }
        
        try {
            $stmt = $this->db->prepare("
                SELECT rf.*, f.original_name, f.file_size, f.expected_result
                FROM test_suite_run_files rf
                JOIN test_suite_files f ON rf.file_id = f.id
                WHERE rf.doc_pro_ai_id = :doc_pro_ai_id
                LIMIT 1
            ");
            $stmt->bindParam(':doc_pro_ai_id', $docProAiId);
            $stmt->execute();
            
            return $stmt->fetch();
        } catch (\PDOException $e) {
            error_log("Error fetching run file by doc_pro_ai_id: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Update run file status
     */
    public function updateRunFileStatus($runId, $fileId, $status) {
        if (!$this->db) {
            return false;
        }
        
        try {
            $stmt = $this->db->prepare("
                UPDATE test_suite_run_files 
                SET status = :status, processed_at = NOW()
                WHERE run_id = :run_id AND file_id = :file_id
            ");
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':run_id', $runId, \PDO::PARAM_INT);
            $stmt->bindParam(':file_id', $fileId, \PDO::PARAM_INT);
            
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error updating run file status: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Check if all files in a run are completed
     */
    public function checkRunCompletion($runId) {
        if (!$this->db) {
            return false;
        }
        
        try {
            $stmt = $this->db->prepare("
                SELECT 
                    COUNT(*) AS total_files, 
                    SUM(
                        CASE 
                            WHEN status = 'Completed' THEN 1
                            WHEN status = 'Failed' AND attempt = 3 THEN 1
                            ELSE 0
                        END
                    ) AS completed_files
                FROM test_suite_run_files 
                WHERE run_id = :run_id
            ");
            $stmt->bindParam(':run_id', $runId, \PDO::PARAM_INT);
            $stmt->execute();
            
            $result = $stmt->fetch();
            
            return $result['total_files'] > 0 && $result['total_files'] == $result['completed_files'];
        } catch (\PDOException $e) {
            error_log("Error checking run completion: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete all run files for a specific run
     */
    public function deleteRunFiles($runId) {
        if (!$this->db) {
            return false;
        }
        
        try {
            $stmt = $this->db->prepare("
                DELETE FROM test_suite_run_files
                WHERE run_id = :run_id
            ");
            $stmt->bindParam(':run_id', $runId, \PDO::PARAM_INT);
            
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error deleting run files: " . $e->getMessage());
            return false;
        }
    }

    public function updateStatusTestSuiteRun($id, $suiteData) {
        if (!$this->db) {
            return false;
        }
        
        $sql = "UPDATE test_suite_runs 
                SET status = :status, completed_at = :completed_at 
                WHERE id = :id";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':status', $suiteData['status']);
            $stmt->bindValue(':completed_at', $suiteData['completed_at']);
            $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
            
            return $stmt->execute();
        } catch (\PDOException $e) {
            
            error_log("Error updating test suite: " . $e->getMessage());
            return false;
        }
    }
} 