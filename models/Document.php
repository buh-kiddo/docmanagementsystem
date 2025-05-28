<?php
require_once __DIR__ . '/Model.php';
require_once __DIR__ . '/DocumentApproval.php';

/**
 * Document Model
 * Handles document-related database operations
 */
class Document extends Model {
    protected $table = 'documents';
    
    /**
     * Get document with related data
     */
    public function getDocument($id) {
        $sql = "SELECT d.*, dt.name as document_type_name, c.name as client_name, 
                u.first_name, u.last_name, comp.name as company_name,
                comp.logo as company_logo
                FROM {$this->table} d
                LEFT JOIN document_types dt ON d.document_type_id = dt.id
                LEFT JOIN clients c ON d.client_id = c.id
                LEFT JOIN users u ON d.user_id = u.id
                LEFT JOIN companies comp ON d.company_id = comp.id
                WHERE d.id = ?";
        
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
     * Get a document with all its line items
     * 
     * @param int $id The document ID
     * @return array|false Document data with items or false if not found
     */
    public function getDocumentWithItems($id) {
        // Get the document
        $document = $this->getDocument($id);
        
        if (!$document) {
            return false;
        }
        
        // Get document items
        $document['items'] = $this->getDocumentItems($id);
        
        return $document;
    }
    
    /**
     * Get all line items for a document
     * 
     * @param int $documentId The document ID
     * @return array An array of document items
     */
    public function getDocumentItems($documentId) {
        $query = "SELECT * FROM document_items WHERE document_id = ? ORDER BY id ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $documentId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
        
        return $items;
    }
    
    /**
     * Delete all line items for a document
     * 
     * @param int $documentId The document ID
     * @return bool Success or failure
     */
    public function deleteDocumentItems($documentId) {
        $query = "DELETE FROM document_items WHERE document_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $documentId);
        return $stmt->execute();
    }
    
    /**
     * Get document type information by ID
     * 
     * @param int $documentTypeId The document type ID
     * @return array|false Document type data or false if not found
     */
    public function getDocumentType($documentTypeId) {
        $query = "SELECT * FROM document_types WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $documentTypeId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            return false;
        }
        
        return $result->fetch_assoc();
    }
    
    /**
     * Update a document with its line items
     * 
     * @param int $documentId The document ID to update
     * @param array $documentData The document data to update
     * @param array $items The line items data
     * @return bool Success or failure
     */
    public function updateWithItems($documentId, $documentData, $items) {
        // Debug log file
        $debugLogFile = __DIR__ . '/../logs/document_db_operations.log';
        $logDir = dirname($debugLogFile);
        
        // Create logs directory if it doesn't exist
        if (!file_exists($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        file_put_contents($debugLogFile, "\n\n[" . date('Y-m-d H:i:s') . "] Updating document ID: {$documentId}\n", FILE_APPEND);
        file_put_contents($debugLogFile, "Document data: " . print_r($documentData, true) . "\n", FILE_APPEND);
        file_put_contents($debugLogFile, "Items data: " . print_r($items, true) . "\n", FILE_APPEND);
        
        try {
            // Start transaction
            $this->db->begin_transaction();
            
            // Update the document
            $updateFields = [];
            $updateValues = [];
            $types = '';
            
            foreach ($documentData as $key => $value) {
                $updateFields[] = "`{$key}` = ?";
                $updateValues[] = $value;
                
                // Determine the type for bind_param
                if (is_int($value)) {
                    $types .= 'i';
                } elseif (is_float($value) || is_double($value)) {
                    $types .= 'd';
                } else {
                    $types .= 's';
                }
            }
            
            $updateValues[] = $documentId;
            $types .= 'i';
            
            $query = "UPDATE {$this->table} SET " . implode(', ', $updateFields) . " WHERE id = ?";
            file_put_contents($debugLogFile, "Update query: {$query}\n", FILE_APPEND);
            file_put_contents($debugLogFile, "Types: {$types}\n", FILE_APPEND);
            file_put_contents($debugLogFile, "Values: " . print_r($updateValues, true) . "\n", FILE_APPEND);
            
            $stmt = $this->db->prepare($query);
            
            if (!$stmt) {
                file_put_contents($debugLogFile, "Prepare statement failed: " . $this->db->error . "\n", FILE_APPEND);
                throw new Exception("Prepare statement failed: " . $this->db->error);
            }
            
            // Dynamically bind parameters
            $params = array_merge([$types], $updateValues);
            $bindParams = [];
            foreach ($params as $key => $value) {
                $bindParams[$key] = &$params[$key];
            }
            
            $bindResult = call_user_func_array([$stmt, 'bind_param'], $bindParams);
            if (!$bindResult) {
                file_put_contents($debugLogFile, "Bind parameters failed: " . $stmt->error . "\n", FILE_APPEND);
                throw new Exception("Bind parameters failed: " . $stmt->error);
            }
            
            $executeResult = $stmt->execute();
            if (!$executeResult) {
                file_put_contents($debugLogFile, "Execute failed: " . $stmt->error . "\n", FILE_APPEND);
                throw new Exception("Execute failed: " . $stmt->error);
            }
            
            file_put_contents($debugLogFile, "Document update successful\n", FILE_APPEND);
        
        // Note: We're not deleting document items here because it's already done in the controller
        file_put_contents($debugLogFile, "Items already deleted in controller, proceeding to insert new items\n", FILE_APPEND);
        
        // Insert new items
        if (!empty($items)) {
            file_put_contents($debugLogFile, "Inserting " . count($items) . " new items\n", FILE_APPEND);
            foreach ($items as $index => $item) {
                $description = $this->db->real_escape_string($item['description']);
                $quantity = floatval($item['quantity']);
                $unitPrice = floatval($item['unit_price']);
                $taxRate = isset($item['tax_rate']) ? floatval($item['tax_rate']) : 0;
                $discountRate = isset($item['discount_rate']) ? floatval($item['discount_rate']) : 0;
                $amount = floatval($item['amount']);
                
                $sql = "INSERT INTO document_items (document_id, description, quantity, unit_price, tax_rate, discount_rate, amount) 
                       VALUES ($documentId, '$description', $quantity, $unitPrice, $taxRate, $discountRate, $amount)";
                
                file_put_contents($debugLogFile, "Item {$index} SQL: {$sql}\n", FILE_APPEND);
                
                // Execute the query directly
                if (!$this->db->query($sql)) {
                    file_put_contents($debugLogFile, "Failed to insert item {$index}: " . $this->db->error . "\n", FILE_APPEND);
                    error_log("Failed to insert item: " . $this->db->error);
                } else {
                    file_put_contents($debugLogFile, "Item {$index} inserted successfully\n", FILE_APPEND);
                }
            }
        } else {
            file_put_contents($debugLogFile, "No items to insert\n", FILE_APPEND);
        }
        
        // Commit transaction
        $this->db->commit();
        file_put_contents($debugLogFile, "Transaction committed successfully\n", FILE_APPEND);
        
        return true;
    } catch (Exception $e) {
        // Rollback transaction on error
        $this->db->rollback();
        
        // Log the error
        $errorMessage = "Error updating document with items: " . $e->getMessage();
        error_log($errorMessage);
        file_put_contents($debugLogFile, "ERROR: {$errorMessage}\n", FILE_APPEND);
        file_put_contents($debugLogFile, "Stack trace: " . $e->getTraceAsString() . "\n", FILE_APPEND);
        
        return false;
    }
    }
    
    /**
     * Create a version of the document before updating
     * 
     * @param int $documentId The document ID
     * @param int $userId The user ID making the change
     * @return bool Success or failure
     */
    public function createVersion($documentId, $userId) {
        // Temporary workaround: Return true without trying to insert into document_versions table
        // This avoids errors when the table doesn't exist or has column mismatches
        // TODO: Implement proper document versioning when database is updated
        return true;
    }
    
    /* Original implementation - commented out until database is fixed
    public function createVersionOriginal($documentId, $userId) {
        try {
            // Get the current document data
            $document = $this->getDocument($documentId);
            if (!$document) {
                return false;
            }
            
            // Get the latest version number for this document
            $query = "SELECT MAX(version_number) as max_version FROM document_versions WHERE document_id = ?";
            $stmt = $this->db->prepare($query);
            $stmt->bind_param("i", $documentId);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $versionNumber = ($row['max_version'] ?? 0) + 1;
            
            // Serialize the document data
            $documentData = json_encode($document);
            
            // Insert the new version
            $query = "INSERT INTO document_versions (document_id, version_number, document_data, user_id, created_at) 
                      VALUES (?, ?, ?, ?, NOW())";
            $stmt = $this->db->prepare($query);
            $stmt->bind_param("iisi", $documentId, $versionNumber, $documentData, $userId);
            $success = $stmt->execute();
            
            return $success;
        } catch (Exception $e) {
            // Log the error
            error_log("Error creating document version: " . $e->getMessage());
            return false;
        }
    }
    */
    
    /**
     * Get comments for a document
     * 
     * @param int $documentId The document ID
     * @return array The document comments
     */
    public function getComments($documentId) {
        $sql = "SELECT dc.*, u.username, u.first_name, u.last_name, u.profile_image
                FROM document_comments dc
                JOIN users u ON dc.user_id = u.id
                WHERE dc.document_id = ?
                ORDER BY dc.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            return [];
        }
        
        $stmt->bind_param('i', $documentId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $comments = [];
        while ($row = $result->fetch_assoc()) {
            $comments[] = $row;
        }
        
        return $comments;
    }
    
    /**
     * Add a comment to a document
     * 
     * @param int $documentId Document ID
     * @param int $userId User ID
     * @param string $comment Comment text
     * @param string $commentType Comment type (public or internal)
     * @return int|false New comment ID or false if failed
     */
    public function addComment($documentId, $userId, $comment, $commentType = 'public') {
        require_once __DIR__ . '/DocumentComment.php';
        $commentModel = new DocumentComment();
        return $commentModel->addComment($documentId, $userId, $comment, $commentType);
    }
    
    /**
     * Get documents by company with filtering options
     * 
     * @param int $companyId The company ID
     * @param string $status The document status (optional)
     * @param int $documentTypeId The document type ID (optional)
     * @param int $clientId The client ID (optional)
     * @param string $startDate The start date (optional)
     * @param string $endDate The end date (optional)
     * @return array The filtered documents
     */
    public function getDocumentsByCompany(
        $companyId, 
        $status = null, 
        $documentTypeId = null, 
        $clientId = null,
        $startDate = null, 
        $endDate = null
    ) {
        $sql = "SELECT d.*, dt.name as document_type_name, c.name as client_name, 
                u.first_name, u.last_name, comp.name as company_name
                FROM {$this->table} d
                LEFT JOIN document_types dt ON d.document_type_id = dt.id
                LEFT JOIN clients c ON d.client_id = c.id
                LEFT JOIN users u ON d.user_id = u.id
                LEFT JOIN companies comp ON d.company_id = comp.id
                WHERE d.company_id = ?";
        
        $params = [$companyId];
        $types = 'i';
        
        // Add document type filter if provided
        if ($documentTypeId !== null && $documentTypeId > 0) {
            $sql .= " AND d.document_type_id = ?";
            $params[] = $documentTypeId;
            $types .= 'i';
        }
        
        // Add client filter if provided
        if ($clientId !== null && $clientId > 0) {
            $sql .= " AND d.client_id = ?";
            $params[] = $clientId;
            $types .= 'i';
        }
        
        // Add status filter if provided
        if ($status !== null && $status !== '') {
            $sql .= " AND d.status = ?";
            $params[] = $status;
            $types .= 's';
        }
        
        // Add date filters if provided
        if ($startDate !== null && $startDate !== '') {
            $sql .= " AND d.issue_date >= ?";
            $params[] = $startDate;
            $types .= 's';
        }
        
        if ($endDate !== null && $endDate !== '') {
            $sql .= " AND d.issue_date <= ?";
            $params[] = $endDate;
            $types .= 's';
        }
        
        $sql .= " ORDER BY d.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $documents = [];
        while ($row = $result->fetch_assoc()) {
            $documents[] = $row;
        }
        
        return $documents;
    }
    
    /**
     * Get documents by client ID
     * 
     * @param int $clientId The client ID
     * @param int $companyId The company ID (for security check)
     * @param string $orderBy Order by clause (default: created_at DESC)
     * @param string $status Filter by status (optional)
     * @param int $documentTypeId Filter by document type (optional)
     * @return array The documents associated with the client
     */
    public function getDocumentsByClient($clientId, $companyId, $orderBy = 'created_at DESC', $status = null, $documentTypeId = null) {
        $sql = "SELECT d.*, dt.name as document_type_name, c.name as client_name, 
                u.first_name, u.last_name, comp.name as company_name
                FROM {$this->table} d
                LEFT JOIN document_types dt ON d.document_type_id = dt.id
                LEFT JOIN clients c ON d.client_id = c.id
                LEFT JOIN users u ON d.user_id = u.id
                LEFT JOIN companies comp ON d.company_id = comp.id
                WHERE d.client_id = ? AND d.company_id = ?";
        
        $params = [$clientId, $companyId];
        $types = 'ii';
        
        // Add status filter if provided
        if ($status !== null && $status !== '') {
            $sql .= " AND d.status = ?";
            $params[] = $status;
            $types .= 's';
        }
        
        // Add document type filter if provided
        if ($documentTypeId !== null && $documentTypeId > 0) {
            $sql .= " AND d.document_type_id = ?";
            $params[] = $documentTypeId;
            $types .= 'i';
        }
        
        // Add order by clause
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $documents = [];
        while ($row = $result->fetch_assoc()) {
            $documents[] = $row;
        }
        
        return $documents;
    }
    
    /**
     * Generate a document number based on document type ID
     * 
     * @param int $documentTypeId The document type ID
     * @param int $companyId The company ID (optional)
     * @return string The generated document number
     */
    public function generateDocumentNumber($documentTypeId, $companyId = null) {
        // Get document type information to get the prefix
        $documentType = $this->getDocumentType($documentTypeId);
        
        if (!$documentType || empty($documentType['prefix'])) {
            // Fallback to a default prefix if document type not found or has no prefix
            $prefix = 'DOC';
        } else {
            $prefix = $documentType['prefix'];
        }
        
        // Use the getNextDocumentNumber method to generate the number
        $documentNumber = $this->getNextDocumentNumber($prefix, $companyId);
        
        // Add debug logging
        error_log("Generated document number: {$documentNumber}");
        
        return $documentNumber;
    }
    
    /**
     * Get top clients by document count
     * 
     * @param int $companyId The company ID
     * @param string $startDate Start date for filtering (optional)
     * @param string $endDate End date for filtering (optional)
     * @param int $limit Maximum number of clients to return (default: 10)
     * @return array Array of clients with document counts
     */
    public function getTopClientsByDocumentCount($companyId, $startDate = null, $endDate = null, $limit = 10) {
        $sql = "SELECT c.id, c.name, COUNT(d.id) as document_count 
                FROM clients c
                JOIN {$this->table} d ON c.id = d.client_id
                WHERE d.company_id = ?";
        
        $params = [$companyId];
        $types = 'i';
        
        // Add date filters if provided
        if ($startDate !== null && $startDate !== '') {
            $sql .= " AND d.issue_date >= ?";
            $params[] = $startDate;
            $types .= 's';
        }
        
        if ($endDate !== null && $endDate !== '') {
            $sql .= " AND d.issue_date <= ?";
            $params[] = $endDate;
            $types .= 's';
        }
        
        $sql .= " GROUP BY c.id, c.name
                 ORDER BY document_count DESC
                 LIMIT ?";
        
        $params[] = $limit;
        $types .= 'i';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $clients = [];
        while ($row = $result->fetch_assoc()) {
            $clients[] = $row;
        }
        
        return $clients;
    }
    
    /**
     * Get top clients by document value (total amount)
     * 
     * @param int $companyId The company ID
     * @param string $startDate Start date for filtering (optional)
     * @param string $endDate End date for filtering (optional)
     * @param int $limit Maximum number of clients to return (default: 10)
     * @return array Array of clients with total document values
     */
    public function getTopClientsByDocumentValue($companyId, $startDate = null, $endDate = null, $limit = 10) {
        $sql = "SELECT c.id, c.name, SUM(d.total_amount) as total_value 
                FROM clients c
                JOIN {$this->table} d ON c.id = d.client_id
                WHERE d.company_id = ?";
        
        $params = [$companyId];
        $types = 'i';
        
        // Add date filters if provided
        if ($startDate !== null && $startDate !== '') {
            $sql .= " AND d.issue_date >= ?";
            $params[] = $startDate;
            $types .= 's';
        }
        
        if ($endDate !== null && $endDate !== '') {
            $sql .= " AND d.issue_date <= ?";
            $params[] = $endDate;
            $types .= 's';
        }
        
        $sql .= " GROUP BY c.id, c.name
                 ORDER BY total_value DESC
                 LIMIT ?";
        
        $params[] = $limit;
        $types .= 'i';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $clients = [];
        while ($row = $result->fetch_assoc()) {
            $clients[] = $row;
        }
        
        return $clients;
    }
    
    /**
     * Create a new document with its line items in a single transaction
     * 
     * @param array $documentData The document data
     * @param array $items The document items
     * @return int|bool The ID of the created document or false on failure
     */
    public function createWithItems($documentData, $items) {
        // Create a debug log file for database operations
        $debugLogFile = __DIR__ . '/../logs/document_db_operations.log';
        $logDir = dirname($debugLogFile);
        
        // Create logs directory if it doesn't exist
        if (!file_exists($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        // Start a transaction
        $this->db->begin_transaction();
        
        try {
            // Use direct SQL insertion to avoid bind_param issues
            // Escape all values properly
            $documentNumber = $this->db->real_escape_string($documentData['document_number']);
            $documentTypeId = intval($documentData['document_type_id']);
            $companyId = intval($documentData['company_id']);
            $clientId = intval($documentData['client_id']);
            $userId = intval($documentData['user_id']);
            $title = $this->db->real_escape_string($documentData['title']);
            $description = $this->db->real_escape_string($documentData['description'] ?? '');
            
            // Handle both issue_date and document_date field names
            $issueDate = $this->db->real_escape_string($documentData['issue_date'] ?? $documentData['document_date'] ?? date('Y-m-d'));
            
            // Handle both valid_until and due_date field names
            $dueDate = $this->db->real_escape_string($documentData['valid_until'] ?? $documentData['due_date'] ?? null);
            
            $status = $this->db->real_escape_string($documentData['status']);
            $subtotal = floatval($documentData['subtotal']);
            $discountAmount = floatval($documentData['discount_amount']);
            $taxAmount = floatval($documentData['tax_amount']);
            $shippingAmount = isset($documentData['shipping_amount']) ? floatval($documentData['shipping_amount']) : 0;
            $totalAmount = floatval($documentData['total_amount']);
            $notes = $this->db->real_escape_string($documentData['notes'] ?? '');
            
            // Handle both terms and terms_conditions field names
            $termsConditions = $this->db->real_escape_string($documentData['terms_conditions'] ?? $documentData['terms'] ?? '');
            
            // Get signature image if provided
            $signatureImage = isset($documentData['signature_image']) ? "'" . $this->db->real_escape_string($documentData['signature_image']) . "'" : "NULL";
            $authorizedSignature = isset($documentData['authorized_signature']) ? "'" . $this->db->real_escape_string($documentData['authorized_signature']) . "'" : "NULL";
            
            // Check which columns exist in the database to avoid errors
            $columnsQuery = "SHOW COLUMNS FROM {$this->table}";
            $columnsResult = $this->db->query($columnsQuery);
            $existingColumns = [];
            
            if ($columnsResult) {
                while ($column = $columnsResult->fetch_assoc()) {
                    $existingColumns[] = $column['Field'];
                }
            }
            
            // Log existing columns for debugging
            file_put_contents($debugLogFile, "Existing database columns: " . implode(", ", $existingColumns) . "\n", FILE_APPEND);
            
            // Build column and value arrays based on what exists in the database
            $columns = [];
            $values = [];
            
            // Required fields that must exist
            $requiredFields = [
                'document_number' => "'$documentNumber'",
                'document_type_id' => $documentTypeId,
                'company_id' => $companyId,
                'client_id' => $clientId,
                'user_id' => $userId,
                'title' => "'$title'",
                'status' => "'$status'"
            ];
            
            // Optional fields that may not exist in all database schemas
            $optionalFields = [
                'description' => "'$description'",
                'issue_date' => "'$issueDate'",
                'document_date' => "'$issueDate'",
                'due_date' => "'$dueDate'",
                'valid_until' => "'$dueDate'",
                'from_details' => isset($documentData['from_details']) ? "'" . $this->db->real_escape_string($documentData['from_details']) . "'" : "NULL",
                'to_details' => isset($documentData['to_details']) ? "'" . $this->db->real_escape_string($documentData['to_details']) . "'" : "NULL",
                'ship_to' => isset($documentData['ship_to']) ? "'" . $this->db->real_escape_string($documentData['ship_to']) . "'" : "NULL",
                'notes' => "'$notes'",
                'terms' => "'$termsConditions'",
                'terms_conditions' => "'$termsConditions'",
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'tax_amount' => $taxAmount,
                'shipping_amount' => $shippingAmount,
                'total_amount' => $totalAmount,
                'signature_image' => $signatureImage,
                'authorized_signature' => $authorizedSignature
            ];
            
            // Add required fields
            foreach ($requiredFields as $field => $value) {
                $columns[] = $field;
                $values[] = $value;
            }
            
            // Add optional fields if they exist in the database
            foreach ($optionalFields as $field => $value) {
                if (in_array($field, $existingColumns)) {
                    $columns[] = $field;
                    $values[] = $value;
                }
            }
            
            // Build the SQL with escaped values
            $sql = "INSERT INTO {$this->table} (" . implode(", ", $columns) . ") 
                VALUES (" . implode(", ", $values) . ")";
            
            // Log the SQL and document data for debugging
            error_log("SQL: " . $sql);
            error_log("Document number: " . $documentNumber);
            error_log("Document date fields: issue_date={$issueDate}, due_date={$dueDate}");
            
            // Create a debug log file for database operations
            $debugLogFile = __DIR__ . '/../logs/document_db_operations.log';
            $logDir = dirname($debugLogFile);
            
            // Create logs directory if it doesn't exist
            if (!file_exists($logDir)) {
                mkdir($logDir, 0755, true);
            }
            
            // Log the SQL query and data
            file_put_contents($debugLogFile, "\n\n[" . date('Y-m-d H:i:s') . "] Executing SQL:\n{$sql}\n", FILE_APPEND);
            file_put_contents($debugLogFile, "Document Data: " . print_r($documentData, true) . "\n", FILE_APPEND);
            
            // Execute the query directly
            if (!$this->db->query($sql)) {
                // If document creation failed, roll back the transaction
                $this->db->rollback();
                $error = $this->db->error;
                
                // Log detailed error information
                file_put_contents($debugLogFile, "Document creation failed: {$error}\n", FILE_APPEND);
                file_put_contents($debugLogFile, "MySQL Error Number: {$this->db->errno}\n", FILE_APPEND);
                file_put_contents($debugLogFile, "SQL State: {$this->db->sqlstate}\n", FILE_APPEND);
                
                error_log("Document creation failed: " . $error);
                
                // Log detailed error information
                error_log("ERROR DETAILS: SQL Error: {$error}");
                error_log("ERROR DETAILS: Document Data: " . print_r($documentData, true));
                error_log("ERROR DETAILS: SQL Query: {$sql}");
                
                // Check if there's an issue with column names
                $result = $this->db->query("DESCRIBE {$this->table}");
                $columns = [];
                while ($row = $result->fetch_assoc()) {
                    $columns[] = $row['Field'];
                }
                error_log("ERROR DETAILS: Available columns: " . implode(", ", $columns));
                
                return false;
            }
            
            $documentId = $this->db->insert_id;
            
            // Now update the additional fields in a separate query
            if (isset($documentData['to_details']) || isset($documentData['ship_to_details']) || 
                isset($documentData['from_details']) || isset($documentData['reference']) || 
                isset($documentData['project']) || isset($documentData['payment_terms']) || 
                isset($documentData['delivery_time']) || isset($documentData['logo_path']) || 
                isset($documentData['pdf_path'])) {
                
                // Check which columns exist in the database to avoid errors
                $columnsQuery = "SHOW COLUMNS FROM {$this->table}";
                $columnsResult = $this->db->query($columnsQuery);
                $existingColumns = [];
                
                if ($columnsResult) {
                    while ($column = $columnsResult->fetch_assoc()) {
                        $existingColumns[] = $column['Field'];
                    }
                }
                
                // Log existing columns for debugging
                file_put_contents($debugLogFile, "Existing database columns for update: " . implode(", ", $existingColumns) . "\n", FILE_APPEND);
                
                // Check if we need to update additional fields like to_details, from_details, etc.
                $possibleUpdateFields = ['from_details', 'to_details', 'ship_to', 'notes', 'terms', 'terms_conditions'];
                $updateNeeded = false;
                $updateSql = "UPDATE {$this->table} SET ";
                $updateParams = [];
                $updateTypes = '';
                
                foreach ($possibleUpdateFields as $field) {
                    // Only include fields that exist in the database
                    if (in_array($field, $existingColumns) && isset($documentData[$field]) && !empty($documentData[$field])) {
                        $updateNeeded = true;
                        $updateSql .= "{$field} = ?, ";
                        $updateParams[] = $documentData[$field];
                        $updateTypes .= 's';
                    }
                }
                
                // Only check these fields if they exist in the database
                if (in_array('ship_to_details', $existingColumns) && isset($documentData['ship_to_details'])) {
                    $updateNeeded = true;
                    $updateSql .= "ship_to_details = ?, ";
                    $updateParams[] = $documentData['ship_to_details'];
                    $updateTypes .= 's';
                }
                
                // Only check these fields if they exist in the database
                if (in_array('from_details', $existingColumns) && isset($documentData['from_details'])) {
                    $updateNeeded = true;
                    $updateSql .= "from_details = ?, ";
                    $updateParams[] = $documentData['from_details'];
                    $updateTypes .= 's';
                }
                
                if (isset($documentData['reference'])) {
                    $updateSql .= "reference = ?, ";
                    $updateParams[] = $documentData['reference'];
                    $updateTypes .= 's';
                }
                
                if (isset($documentData['project'])) {
                    $updateSql .= "project = ?, ";
                    $updateParams[] = $documentData['project'];
                    $updateTypes .= 's';
                }
                
                if (isset($documentData['payment_terms'])) {
                    $updateSql .= "payment_terms = ?, ";
                    $updateParams[] = $documentData['payment_terms'];
                    $updateTypes .= 's';
                }
                
                if (isset($documentData['delivery_time'])) {
                    $updateSql .= "delivery_time = ?, ";
                    $updateParams[] = $documentData['delivery_time'];
                    $updateTypes .= 's';
                }
                
                if (isset($documentData['logo_path'])) {
                    $updateSql .= "logo_path = ?, ";
                    $updateParams[] = $documentData['logo_path'];
                    $updateTypes .= 's';
                }
                
                if (isset($documentData['pdf_path'])) {
                    $updateSql .= "pdf_path = ?, ";
                    $updateParams[] = $documentData['pdf_path'];
                    $updateTypes .= 's';
                }
                
                // Only proceed if we have fields to update
                if ($updateNeeded && !empty($updateParams)) {
                    // Remove trailing comma and space
                    $updateSql = rtrim($updateSql, ', ');
                    
                    // Add WHERE clause
                    $updateSql .= " WHERE id = ?";
                    $updateParams[] = $documentId;
                    $updateTypes .= 'i';
                    
                    // Log the SQL query for debugging
                    file_put_contents($debugLogFile, "Update SQL: {$updateSql}\n", FILE_APPEND);
                    file_put_contents($debugLogFile, "Update params: " . print_r($updateParams, true) . "\n", FILE_APPEND);
                    
                    $updateStmt = $this->db->prepare($updateSql);
                    
                    if ($updateStmt) {
                        // Dynamically bind parameters
                        $bindParams = array_merge([$updateTypes], $updateParams);
                        $refBindParams = [];
                        foreach ($bindParams as $key => $value) {
                            $refBindParams[$key] = &$bindParams[$key];
                        }
                        call_user_func_array([$updateStmt, 'bind_param'], $refBindParams);
                        
                        if (!$updateStmt->execute()) {
                            file_put_contents($debugLogFile, "Failed to update additional fields: " . $updateStmt->error . "\n", FILE_APPEND);
                            error_log("Failed to update additional fields: " . $updateStmt->error);
                            // Continue even if this fails
                        }
                    } else {
                        file_put_contents($debugLogFile, "Failed to prepare update statement: " . $this->db->error . "\n", FILE_APPEND);
                        error_log("Failed to prepare update statement: " . $this->db->error);
                    }
                } else {
                    file_put_contents($debugLogFile, "No fields to update or no valid fields found in database schema\n", FILE_APPEND);
                }
            }
            
            // Store items in the document_items table
            if (!empty($items)) {
                
                // Insert individual items if needed
                foreach ($items as $item) {
                    $sql = "INSERT INTO document_items (document_id, description, quantity, unit_price, tax_rate, discount_rate, amount) 
                           VALUES (?, ?, ?, ?, ?, ?, ?)";
                    $stmt = $this->db->prepare($sql);
                    
                    // Extract item data
                    $description = $item['description'];
                    $quantity = floatval($item['quantity']);
                    $unitPrice = floatval($item['unit_price']);
                    $taxRate = isset($item['tax_rate']) ? floatval($item['tax_rate']) : 0;
                    $discountRate = isset($item['discount_rate']) ? floatval($item['discount_rate']) : 0;
                    $amount = floatval($item['amount']);
                    
                    // Use direct SQL insertion for items too
                    $description = $this->db->real_escape_string($description);
                    $sql = "INSERT INTO document_items (document_id, description, quantity, unit_price, tax_rate, discount_rate, amount) 
                           VALUES ($documentId, '$description', $quantity, $unitPrice, $taxRate, $discountRate, $amount)";
                    
                    // If item insertion fails, log but continue
                    if (!$this->db->query($sql)) {
                        error_log("Failed to insert item: " . $this->db->error);
                    }
                }
            }
            
            // Commit the transaction
            $this->db->commit();
            return $documentId;
        } catch (\Exception $e) {
            // If an error occurs, roll back the transaction
            $this->db->rollback();
            error_log("Error in createWithItems: " . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Get the next document number for a given prefix without creating a document
     * @param string $prefix The document prefix (e.g., 'QUO' for quotations)
     * @param int $companyId The company ID (optional)
     * @return string The next available document number in the format PREFIX-DDMMYY-XXX
     */
    public function getNextDocumentNumber($prefix, $companyId = null) {
        // If company ID is not provided, try to get it from the Auth class
        if ($companyId === null) {
            require_once __DIR__ . '/../includes/Auth.php';
            $companyId = Auth::getCompanyId();
        }
        
        $year = date('Y');
        $month = date('m');
        $day = date('d');
        $dateCode = $day . $month . substr($year, 2, 2); // Format: DDMMYY
        
        // Get the highest number for this prefix and date code
        $sql = "SELECT document_number FROM {$this->table} 
               WHERE document_number LIKE ? 
               ORDER BY CAST(SUBSTRING_INDEX(document_number, '-', -1) AS UNSIGNED) DESC 
               LIMIT 1";
        
        $pattern = "{$prefix}-{$dateCode}-%";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $pattern);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $lastNumber = $row['document_number'];
            $parts = explode('-', $lastNumber);
            $sequence = (int)end($parts) + 1;
        } else {
            $sequence = 1;
        }
        
        // Format the sequence number with leading zeros
        $sequenceFormatted = str_pad($sequence, 3, '0', STR_PAD_LEFT);
        $documentNumber = "{$prefix}-{$dateCode}-{$sequenceFormatted}";
        
        return $documentNumber;
    }
    
    /**
     * Get documents created by a specific user
     * 
     * @param int $userId The user ID
     * @param string $orderBy Order by clause (default: created_at DESC)
     * @param int $limit Maximum number of documents to return (default: 10)
     * @return array The documents created by the user
     */
    public function getDocumentsByUser($userId, $orderBy = 'created_at DESC', $limit = 10) {
        $query = "SELECT d.*, dt.name as document_type_name, c.name as client_name 
                 FROM {$this->table} d
                 LEFT JOIN document_types dt ON d.document_type_id = dt.id
                 LEFT JOIN clients c ON d.client_id = c.id
                 WHERE d.user_id = ?
                 ORDER BY {$orderBy}
                 LIMIT ?";
                 
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ii", $userId, $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $documents = [];
        while ($row = $result->fetch_assoc()) {
            $documents[] = $row;
        }
        
        return $documents;
    }
    
    /**
     * Get document statistics for reporting
     * 
     * @param int $companyId The company ID
     * @param string $startDate Start date for filtering (format: Y-m-d)
     * @param string $endDate End date for filtering (format: Y-m-d)
     * @param int|null $documentTypeId Document type ID for filtering (optional)
     * @param string|null $status Document status for filtering (optional)
     * @return array Statistics data including counts and chart data
     */
    public function getDocumentStatistics($companyId, $startDate = null, $endDate = null, $documentTypeId = null, $status = null) {
        // Initialize the result array
        $stats = [
            'total_count' => 0,
            'status_counts' => [
                'draft' => 0,
                'pending_approval' => 0,
                'approved' => 0,
                'rejected' => 0,
                'archived' => 0
            ],
            'type_counts' => [],
            'monthly_trend' => [],
            'status_trend' => []
        ];
        
        // Base SQL for filtering with table alias
        $whereClause = "WHERE d.company_id = ? AND d.created_at BETWEEN ? AND ?";
        $params = [$companyId, $startDate . ' 00:00:00', $endDate . ' 23:59:59'];
        $types = 'iss';
        
        // Add document type filter if specified
        if ($documentTypeId) {
            $whereClause .= " AND d.document_type_id = ?";
            $params[] = $documentTypeId;
            $types .= 'i';
        }
        
        // Add status filter if specified
        if ($status) {
            $whereClause .= " AND d.status = ?";
            $params[] = $status;
            $types .= 's';
        }
        
        // 1. Get total document count
        $sql = "SELECT COUNT(*) as count FROM {$this->table} d {$whereClause}";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stats['total_count'] = $row['count'];
        
        // 2. Get counts by status
        $sql = "SELECT d.status, COUNT(*) as count FROM {$this->table} d {$whereClause} GROUP BY d.status";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        
        while ($row = $result->fetch_assoc()) {
            $status = $row['status'];
            if (isset($stats['status_counts'][$status])) {
                $stats['status_counts'][$status] = $row['count'];
            }
        }
        
        // 3. Get counts by document type
        $sql = "SELECT dt.id, dt.name, COUNT(d.id) as count 
                FROM {$this->table} d
                JOIN document_types dt ON d.document_type_id = dt.id
                {$whereClause}
                GROUP BY dt.id, dt.name";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        
        while ($row = $result->fetch_assoc()) {
            $stats['type_counts'][] = [
                'id' => $row['id'],
                'name' => $row['name'],
                'count' => $row['count']
            ];
        }
        
        // 4. Get monthly trend data
        $sql = "SELECT 
                    DATE_FORMAT(d.created_at, '%Y-%m') as month,
                    COUNT(*) as count
                FROM {$this->table} d
                {$whereClause}
                GROUP BY DATE_FORMAT(d.created_at, '%Y-%m')
                ORDER BY month ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        
        while ($row = $result->fetch_assoc()) {
            $stats['monthly_trend'][] = [
                'month' => $row['month'],
                'count' => $row['count']
            ];
        }
        
        // 5. Get monthly trend data by status
        $sql = "SELECT 
                    DATE_FORMAT(d.created_at, '%Y-%m') as month,
                    d.status,
                    COUNT(*) as count
                FROM {$this->table} d
                {$whereClause}
                GROUP BY DATE_FORMAT(d.created_at, '%Y-%m'), d.status
                ORDER BY month ASC, d.status";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        
        while ($row = $result->fetch_assoc()) {
            if (!isset($stats['status_trend'][$row['month']])) {
                $stats['status_trend'][$row['month']] = [
                    'month' => $row['month'],
                    'draft' => 0,
                    'pending_approval' => 0,
                    'approved' => 0,
                    'rejected' => 0,
                    'archived' => 0
                ];
            }
            
            $status = $row['status'];
            if (isset($stats['status_trend'][$row['month']][$status])) {
                $stats['status_trend'][$row['month']][$status] = $row['count'];
            }
        }
        
        // Convert status_trend from associative array to indexed array for easier use in JavaScript
        $stats['status_trend'] = array_values($stats['status_trend']);
        
        return $stats;
    }
}
