<?php
/**
 * Task Model
 * 
 * Handles all database operations for tasks.
 */

require_once __DIR__ . '/../../config/database.php';

class Task {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Get all tasks
     * 
     * @param int|null $userId Optional user ID filter
     * @return array
     */
    public function getAll($userId = null) {
        try {
            if ($userId) {
                $stmt = $this->db->prepare("
                    SELECT * FROM tasks 
                    WHERE user_id = :user_id 
                    ORDER BY created_at DESC
                ");
                $stmt->execute(['user_id' => $userId]);
            } else {
                $stmt = $this->db->query("
                    SELECT * FROM tasks 
                    ORDER BY created_at DESC
                ");
            }
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Task::getAll Error: " . $e->getMessage());
            throw new Exception("Failed to retrieve tasks.");
        }
    }
    
    /**
     * Get a single task by ID
     * 
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM tasks WHERE id = :id");
            $stmt->execute(['id' => $id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Task::getById Error: " . $e->getMessage());
            throw new Exception("Failed to retrieve task.");
        }
    }
    
    /**
     * Create a new task
     * 
     * @param array $data
     * @return int Task ID
     */
    public function create($data) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO tasks (user_id, title, description, status, priority, due_date)
                VALUES (:user_id, :title, :description, :status, :priority, :due_date)
            ");
            
            $stmt->execute([
                'user_id' => $data['user_id'] ?? null,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'status' => $data['status'] ?? 'pending',
                'priority' => $data['priority'] ?? 'medium',
                'due_date' => $data['due_date'] ?? null
            ]);
            
            return $this->db->lastInsertId();
        } catch (PDOException $e) {
            error_log("Task::create Error: " . $e->getMessage());
            throw new Exception("Failed to create task.");
        }
    }
    
    /**
     * Update an existing task
     * 
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data) {
        try {
            $allowedFields = ['title', 'description', 'status', 'priority', 'due_date'];
            $updates = [];
            $params = ['id' => $id];
            
            foreach ($allowedFields as $field) {
                if (isset($data[$field])) {
                    $updates[] = "{$field} = :{$field}";
                    $params[$field] = $data[$field];
                }
            }
            
            if (empty($updates)) {
                return false;
            }
            
            $sql = "UPDATE tasks SET " . implode(', ', $updates) . " WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute($params);
        } catch (PDOException $e) {
            error_log("Task::update Error: " . $e->getMessage());
            throw new Exception("Failed to update task.");
        }
    }
    
    /**
     * Delete a task
     * 
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM tasks WHERE id = :id");
            return $stmt->execute(['id' => $id]);
        } catch (PDOException $e) {
            error_log("Task::delete Error: " . $e->getMessage());
            throw new Exception("Failed to delete task.");
        }
    }
    
    /**
     * Validate task data
     * 
     * @param array $data
     * @return array Array of validation errors (empty if valid)
     */
    public function validate($data) {
        $errors = [];
        
        if (empty($data['title'])) {
            $errors['title'] = 'Title is required';
        } elseif (strlen($data['title']) > 255) {
            $errors['title'] = 'Title must be 255 characters or less';
        }
        
        if (isset($data['status']) && !in_array($data['status'], ['pending', 'in_progress', 'completed'])) {
            $errors['status'] = 'Invalid status value';
        }
        
        if (isset($data['priority']) && !in_array($data['priority'], ['low', 'medium', 'high'])) {
            $errors['priority'] = 'Invalid priority value';
        }
        
        if (isset($data['due_date']) && !empty($data['due_date'])) {
            $date = DateTime::createFromFormat('Y-m-d', $data['due_date']);
            if (!$date || $date->format('Y-m-d') !== $data['due_date']) {
                $errors['due_date'] = 'Invalid date format. Use YYYY-MM-DD';
            }
        }
        
        return $errors;
    }
}

