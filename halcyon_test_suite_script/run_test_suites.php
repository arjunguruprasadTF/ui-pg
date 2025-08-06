<?php
require 'vendor/autoload.php';
require 'configuration.php';

use Aws\S3\S3Client;
use Aws\Lambda\LambdaClient;
use Aws\Exception\AwsException;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class TestSuiteProcessor {
    private $pdo;
    private $httpClient;
    private $maxRetry;
    private $batchSize;

    
    public function __construct() {
        $this->maxRetry = MAX_RETRY_LIMIT;
        $this->batchSize = MAX_LIMIT;
        $this->httpClient = new Client(['timeout' => 30]);
        $this->connectDatabase();
    }
    
    private function connectDatabase() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);
        } catch (PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage());
            exit(1);
        }
    }
    
    public function processTestSuites() {
        try {
            // Get records to process
            $records = $this->getRecordsToProcess();
            if (empty($records)) {
                echo "No records to process.\n";
                return;
            }
            
            echo "Processing " . count($records) . " records...\n";
            
            // Get API headers once for all processing
            $apiHeaders = $this->getApiHeaders();
            if (empty($apiHeaders)) {
                throw new Exception("Failed to generate API headers");
            }
            
            // Update status to In Progress for all records to prevent other cron jobs from picking them up
            $recordIds = array_column($records, 'id');
            $this->updateStatusToInProgress($recordIds);
            
            foreach ($records as $record) {
                $this->processRecord($record, $apiHeaders);
            }
            
        } catch (Exception $e) {
            error_log("Error in processTestSuites: " . $e->getMessage());
            echo "Error: " . $e->getMessage() . "\n";
        }
    }
    
        private function getRecordsToProcess() {
        // Get 20 records directly from test_suite_run_files
        $sql = "SELECT * FROM test_suite_run_files 
                WHERE ((status = 'New') 
                   OR (status = 'Failed' AND attempt < ?))
                ORDER BY id ASC 
                LIMIT 20";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$this->maxRetry]);
        $records = $stmt->fetchAll();
        
        if (empty($records)) {
            return [];
        }
        
        // Get unique run_ids from these records
        $runIds = array_unique(array_column($records, 'run_id'));
        
        // Update status to 'running' for all these runs
        if (!empty($runIds)) {
            $placeholders = str_repeat('?,', count($runIds) - 1) . '?';
            $updateRunSql = "UPDATE test_suite_runs SET status = 'running', started_at = NOW() WHERE id IN ($placeholders)";
            $updateRunStmt = $this->pdo->prepare($updateRunSql);
            $updateRunStmt->execute($runIds);
            
            echo "Updated " . count($runIds) . " runs to 'running' status.\n";
        }
        
        return $records;
    }
    
    private function updateStatusToInProgress($recordIds) {
        if (empty($recordIds)) return;
        
        $placeholders = str_repeat('?,', count($recordIds) - 1) . '?';
        $sql = "UPDATE test_suite_run_files 
                SET status = 'In Progress', 
                    attempt = CASE 
                        WHEN status = 'Failed' THEN attempt + 1 
                        ELSE 1 
                    END
                WHERE id IN ($placeholders)";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($recordIds);
    }
    
    private function processRecord($record, $apiHeaders) {
        try {
            echo "Processing record ID: " . $record['id'] . "\n";
            
            // Get file details
            $fileDetails = $this->getFileDetails($record['file_id']);
            if (!$fileDetails) {
                $this->markRecordAsFailed($record['id'], "File not found");
                return;
            }
            //print_r($fileDetails);exit;
            // Upload file to DocPro AI
            $docProAiId = $this->uploadFileToDocProAI($fileDetails, $apiHeaders);
            if (!$docProAiId) {
                $this->markRecordAsFailed($record['id'], "File upload failed");
                return;
            }
            
            // Update doc_pro_ai_id
            $this->updateDocProAiId($record['id'], $docProAiId);
            
            // Process file with webhook
            $this->processFileWithWebhook($docProAiId, $apiHeaders, $record['id']);
            
            // Mark as completed
            $this->markRecordAsInProgress($record['id']);
            
            echo "Successfully processed record ID: " . $record['id'] . "\n";
            
        } catch (Exception $e) {
            error_log("Error processing record {$record['id']}: " . $e->getMessage());
            $this->markRecordAsFailed($record['id'], $e->getMessage());
        }
    }
    
    private function getFileDetails($fileId) {
        $sql = "SELECT * FROM test_suite_files WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$fileId]);
        
        return $stmt->fetch();
    }
    
    private function uploadFileToDocProAI($fileDetails, $apiHeaders) {
        $filePath = $fileDetails['file_path'];
        
        if (!file_exists($filePath)) {
            throw new Exception("File not found: $filePath");
        }
        
        $multipart = [
            [
                'name' => 'file',
                'contents' => fopen($filePath, 'r'),
                'filename' => $fileDetails['original_name']
            ]
        ];
        
        try {
            $response = $this->httpClient->post(DOCPROAIAPI_FILE_UPLOAD, [
                'headers' => $apiHeaders,
                'multipart' => $multipart
            ]);
            
            $responseData = json_decode($response->getBody()->getContents(), true);
            if (isset($responseData['doc-pro-ai-id'])) {
                return $responseData['doc-pro-ai-id'];
            } else {
                throw new Exception("No doc-pro-ai-id in response: " . json_encode($responseData));
            }
            
        } catch (RequestException $e) {
            throw new Exception("API upload failed: " . $e->getMessage());
        }
    }
    
    private function processFileWithWebhook($docProAiId, $apiHeaders, $recordId) {
        
        $webhookData = [
            'url' => WEBHOOK_URL,
            'method' => 'POST',
            'headers' => [],
            'parameter' => ['reference_id' => $recordId]
        ];
        
        $multipart = [
            [
                'name' => 'doc-pro-ai-id',
                'contents' => $docProAiId
            ],
            [
                'name' => 'webhook',
                'contents' => json_encode($webhookData)
            ]
        ];
        
        try {
            $response = $this->httpClient->post(DOCPROAIAPI_FILE_PROCESS, [
                'headers' => $apiHeaders,
                'multipart' => $multipart
            ]);
            
            $responseData = json_decode($response->getBody()->getContents(), true);
            echo "File processing initiated for doc-pro-ai-id: $docProAiId\n";
            
        } catch (RequestException $e) {
            throw new Exception("API process failed: " . $e->getMessage());
        }
    }
    
    private function getApiHeaders(): array
    {
        error_log("Generating DocProAI API headers - calling Lambda function.");

        try {
            $lambda = new LambdaClient([
                'region'  => AWS_REGION,  // e.g. 'us-east-1'
                'version' => 'latest',
                'credentials' => [
                    'key'    => AWS_ACCESS_KEY_ID,
                    'secret' => AWS_SECRET_ACCESS_KEY,
                ]
            ]);

            $result = $lambda->invoke([
                'FunctionName' => 'hc_generate_api_signature',
                'InvocationType' => 'RequestResponse',
            ]);

            $payload = $result['Payload']->getContents();
            $decoded = json_decode($payload, true);

            $headers = $decoded['body'] ?? [];
            $headers['Accept'] = 'application/json';

            return $headers;

        } catch (AwsException $e) {
            error_log("Lambda invocation failed: " . $e->getMessage());
            return [];
        }
    }

    private function formatHeaders(array $headers): array
    {
        $formatted = [];
        foreach ($headers as $key => $value) {
            $formatted[] = "$key: $value";
        }
        return $formatted;
    }
    
    private function updateDocProAiId($recordId, $docProAiId) {
        $sql = "UPDATE test_suite_run_files SET doc_pro_ai_id = ? WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$docProAiId, $recordId]);
    }
    
    private function markRecordAsInProgress($recordId) {
        $sql = "UPDATE test_suite_run_files SET status = 'In Progress', processed_at = NOW() WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$recordId]);
    }
    
    private function markRecordAsFailed($recordId, $errorMessage) {
        $sql = "UPDATE test_suite_run_files SET status = 'Failed', processed_at = NOW() WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$recordId]);
        
        error_log("Record $recordId failed: $errorMessage");
    }

}

// Main execution
try {
    $processor = new TestSuiteProcessor();
    $processor->processTestSuites();
    echo "Cron job completed successfully.\n";
} catch (Exception $e) {
    error_log("Cron job failed: " . $e->getMessage());
    echo "Cron job failed: " . $e->getMessage() . "\n";
    exit(1);
}
   
