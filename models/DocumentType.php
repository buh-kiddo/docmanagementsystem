<?php
require_once __DIR__ . '/Model.php';

/**
 * DocumentType Model
 * Handles document type related database operations
 */
class DocumentType extends Model {
    protected $table = 'document_types';
    
    /**
     * Get all document types
     */
    public function getAllTypes() {
        return $this->all([], 'id ASC');
    }
    
    /**
     * Get document type by name
     */
    public function getTypeByName($name) {
        $sql = "SELECT * FROM {$this->table} WHERE name = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $name);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        
        return null;
    }
    
    /**
     * Get document type by ID
     */
    public function getType($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = ?";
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
     * Get document counts by type
     */
    public function getDocumentCountsByType() {
        $sql = "SELECT dt.id, dt.name, COUNT(d.id) as count 
                FROM {$this->table} dt
                LEFT JOIN documents d ON dt.id = d.document_type_id
                GROUP BY dt.id, dt.name
                ORDER BY dt.id ASC";
        
        $result = $this->db->query($sql);
        
        if ($result->num_rows > 0) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        
        return [];
    }
    
    /**
     * Get document counts by type for a specific company
     */
    public function getDocumentCountsByTypeForCompany($companyId) {
        $sql = "SELECT dt.id, dt.name, COUNT(d.id) as count 
                FROM {$this->table} dt
                LEFT JOIN documents d ON dt.id = d.document_type_id AND d.company_id = ?
                GROUP BY dt.id, dt.name
                ORDER BY dt.name ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $companyId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        
        return [];
    }
}
