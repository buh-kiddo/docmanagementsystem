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
            
            $query = "UPDATE documents SET " . implode(', ', $updateFields) . " WHERE id = ?";
            $stmt = $this->db->prepare($query);
            
            // Dynamically bind parameters
            $params = array_merge([$types], $updateValues);
            $bindParams = [];
            foreach ($params as $key => $value) {
                $bindParams[$key] = &$params[$key];
            }
            call_user_func_array([$stmt, 'bind_param'], $bindParams);
            
            $stmt->execute();
            
            // Delete existing items
            $query = "DELETE FROM document_items WHERE document_id = ?";
            $stmt = $this->db->prepare($query);
            $stmt->bind_param("i", $documentId);
            $stmt->execute();
            
            // Insert new items
            if (!empty($items)) {
                $query = "INSERT INTO document_items (document_id, description, quantity, unit_price, tax_rate, discount_rate, amount) 
                          VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmt = $this->db->prepare($query);
                
                foreach ($items as $item) {
                    $stmt->bind_param(
                        "isdddd",
                        $documentId,
                        $item['description'],
                        $item['quantity'],
                        $item['unit_price'],
                        $item['tax_rate'],
                        $item['discount_rate'],
                        $item['amount']
                    );
                    $stmt->execute();
                }
            }
            
            // Commit transaction
            $this->db->commit();
            
            return true;
        } catch (Exception $e) {
            // Rollback transaction on error
            $this->db->rollback();
            
            // Log the error
            error_log("Error updating document with items: " . $e->getMessage());
            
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
}
