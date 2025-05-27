<?php
/**
 * Base Model Class
 * Provides common functionality for all models
 */
class Model {
    protected $db;
    protected $table;
    protected $primaryKey = 'id';
    
    public function __construct() {
        require_once __DIR__ . '/../config/database.php';
        $this->db = getDbConnection();
    }
    
    /**
     * Find a record by its primary key
     */
    public function find($id) {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        
        return null;
    }
    
    /**
     * Get all records from the table
     */
    public function all($conditions = [], $orderBy = null, $limit = null, $offset = null) {
        $sql = "SELECT * FROM {$this->table}";
        
        // Add WHERE conditions if provided
        if (!empty($conditions)) {
            $sql .= " WHERE ";
            $conditionStrings = [];
            
            foreach ($conditions as $field => $value) {
                $conditionStrings[] = "{$field} = '{$this->db->real_escape_string($value)}'";
            }
            
            $sql .= implode(" AND ", $conditionStrings);
        }
        
        // Add ORDER BY if provided
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        
        // Add LIMIT and OFFSET if provided
        if ($limit) {
            $sql .= " LIMIT {$limit}";
            
            if ($offset) {
                $sql .= " OFFSET {$offset}";
            }
        }
        
        $result = $this->db->query($sql);
        
        if ($result->num_rows > 0) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        
        return [];
    }
    
    /**
     * Create a new record
     */
    public function create($data) {
        // Process walk-in clients (client_id = -1) to use NULL instead
        if (isset($data['client_id']) && $data['client_id'] == -1) {
            $data['client_id'] = null;
        }
        
        $fields = array_keys($data);
        $values = array_values($data);
        
        $escapedValues = array_map(function($value) {
            if ($value === null) {
                return 'NULL';
            } else {
                return "'" . $this->db->real_escape_string($value) . "'";
            }
        }, $values);
        
        $sql = "INSERT INTO {$this->table} (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $escapedValues) . ")";
        
        // Debug SQL query
        file_put_contents(__DIR__ . '/../debug_document_creation.log', "\nSQL Query: {$sql}\n", FILE_APPEND);
        
        // Execute query and capture any error
        $result = $this->db->query($sql);
        if (!$result) {
            file_put_contents(__DIR__ . '/../debug_document_creation.log', "\nSQL Error: {$this->db->error}\n", FILE_APPEND);
        }
        
        if ($result) {
            return $this->db->insert_id;
        }
        
        return false;
    }
    
    /**
     * Update a record
     */
    public function update($id, $data) {
        $setParts = [];
        
        foreach ($data as $field => $value) {
            if ($value === null) {
                $setParts[] = "{$field} = NULL";
            } else {
                $setParts[] = "{$field} = '" . $this->db->real_escape_string($value) . "'";
            }
        }
        
        $sql = "UPDATE {$this->table} SET " . implode(', ', $setParts) . " WHERE {$this->primaryKey} = {$id}";
        
        // Debug SQL query
        file_put_contents(__DIR__ . '/../debug_document_update.log', "\nSQL Query: {$sql}\n", FILE_APPEND);
        
        // Execute query and capture any error
        $result = $this->db->query($sql);
        if (!$result) {
            file_put_contents(__DIR__ . '/../debug_document_update.log', "\nSQL Error: {$this->db->error}\n", FILE_APPEND);
        }
        
        return $result;
    }
    
    /**
     * Delete a record
     */
    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = {$id}";
        
        return $this->db->query($sql);
    }
    
    /**
     * Count records with optional conditions
     */
    public function count($conditions = []) {
        $sql = "SELECT COUNT(*) as count FROM {$this->table}";
        
        // Add WHERE conditions if provided
        if (!empty($conditions)) {
            $sql .= " WHERE ";
            $conditionStrings = [];
            
            foreach ($conditions as $field => $value) {
                $conditionStrings[] = "{$field} = '{$this->db->real_escape_string($value)}'";
            }
            
            $sql .= implode(" AND ", $conditionStrings);
        }
        
        $result = $this->db->query($sql);
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['count'];
        }
        
        return 0;
    }
    
    /**
     * Execute a custom query
     */
    public function query($sql, $params = []) {
        if (empty($params)) {
            return $this->db->query($sql);
        }
        
        $stmt = $this->db->prepare($sql);
        
        if (!$stmt) {
            return false;
        }
        
        // Determine parameter types
        $types = '';
        foreach ($params as $param) {
            if (is_int($param)) {
                $types .= 'i';
            } elseif (is_float($param)) {
                $types .= 'd';
            } elseif (is_string($param)) {
                $types .= 's';
            } else {
                $types .= 'b';
            }
        }
        
        // Bind parameters
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        
        return $stmt->get_result();
    }
}
