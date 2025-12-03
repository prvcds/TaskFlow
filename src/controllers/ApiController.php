<?php
/**
 * API Controller
 * 
 * Handles API requests and responses.
 */

require_once __DIR__ . '/../models/Task.php';

class ApiController {
    private $task;
    
    public function __construct() {
        $this->task = new Task();
        $this->setHeaders();
    }
    
    /**
     * Set appropriate headers for JSON API
     */
    private function setHeaders() {
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type');
        
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit;
        }
    }
    
    /**
     * Send JSON response
     */
    private function jsonResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    /**
     * Get request data from body
     */
    private function getRequestBody() {
        $input = file_get_contents('php://input');
        return json_decode($input, true) ?: [];
    }
    
    /**
     * Handle GET request - List all tasks or get single task
     */
    public function handleGet() {
        $id = $_GET['id'] ?? null;
        
        if ($id) {
            $task = $this->task->getById($id);
            if ($task) {
                $this->jsonResponse([
                    'success' => true,
                    'data' => $task
                ]);
            } else {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Task not found'
                ], 404);
            }
        } else {
            $tasks = $this->task->getAll();
            $this->jsonResponse([
                'success' => true,
                'data' => $tasks,
                'count' => count($tasks)
            ]);
        }
    }
    
    /**
     * Handle POST request - Create new task
     */
    public function handlePost() {
        $data = $this->getRequestBody();
        
        // Validate input
        $errors = $this->task->validate($data);
        if (!empty($errors)) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $errors
            ], 400);
        }
        
        try {
            $id = $this->task->create($data);
            $task = $this->task->getById($id);
            
            $this->jsonResponse([
                'success' => true,
                'message' => 'Task created successfully',
                'data' => $task
            ], 201);
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Handle PUT request - Update existing task
     */
    public function handlePut() {
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Task ID is required'
            ], 400);
        }
        
        $data = $this->getRequestBody();
        
        // Validate input
        $errors = $this->task->validate($data);
        if (!empty($errors)) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $errors
            ], 400);
        }
        
        try {
            $updated = $this->task->update($id, $data);
            
            if ($updated) {
                $task = $this->task->getById($id);
                $this->jsonResponse([
                    'success' => true,
                    'message' => 'Task updated successfully',
                    'data' => $task
                ]);
            } else {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Task not found or no changes made'
                ], 404);
            }
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Handle DELETE request - Delete task
     */
    public function handleDelete() {
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Task ID is required'
            ], 400);
        }
        
        try {
            $deleted = $this->task->delete($id);
            
            if ($deleted) {
                $this->jsonResponse([
                    'success' => true,
                    'message' => 'Task deleted successfully'
                ]);
            } else {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Task not found'
                ], 404);
            }
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Route requests based on HTTP method
     */
    public function route() {
        $method = $_SERVER['REQUEST_METHOD'];
        
        switch ($method) {
            case 'GET':
                $this->handleGet();
                break;
            case 'POST':
                $this->handlePost();
                break;
            case 'PUT':
                $this->handlePut();
                break;
            case 'DELETE':
                $this->handleDelete();
                break;
            default:
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Method not allowed'
                ], 405);
        }
    }
}

