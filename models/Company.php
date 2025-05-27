<?php
require_once __DIR__ . '/Model.php';

/**
 * Company Model
 * Handles company-related database operations
 */
class Company extends Model {
    protected $table = 'companies';
    
    /**
     * Get company by ID
     * 
     * @param int $id Company ID
     * @return array|null Company data or null if not found
     */
    public function getCompany($id) {
        return $this->find($id);
    }
    
    /**
     * Get company with related counts
     */
    public function getCompanyWithStats($id) {
        $company = $this->find($id);
        
        if (!$company) {
            return null;
        }
        
        // Get user count
        $sql = "SELECT COUNT(*) as user_count FROM users WHERE company_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $company['user_count'] = $row['user_count'];
        
        // Get client count
        $sql = "SELECT COUNT(*) as client_count FROM clients WHERE company_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $company['client_count'] = $row['client_count'];
        
        // Get document count
        $sql = "SELECT COUNT(*) as document_count FROM documents WHERE company_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $company['document_count'] = $row['document_count'];
        
        // Get document counts by type
        $sql = "SELECT dt.name, COUNT(*) as count 
                FROM documents d
                JOIN document_types dt ON d.document_type_id = dt.id
                WHERE d.company_id = ?
                GROUP BY dt.name";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $company['document_types'] = $result->fetch_all(MYSQLI_ASSOC);
        
        return $company;
    }
    
    /**
     * Get company settings
     */
    public function getSettings($companyId) {
        $sql = "SELECT setting_key, setting_value FROM settings WHERE company_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $companyId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $settings = [];
        
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $settings[$row['setting_key']] = $row['setting_value'];
            }
        }
        
        return $settings;
    }
    
    /**
     * Update company settings
     */
    public function updateSetting($companyId, $key, $value) {
        $sql = "INSERT INTO settings (company_id, setting_key, setting_value) 
                VALUES (?, ?, ?) 
                ON DUPLICATE KEY UPDATE setting_value = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('isss', $companyId, $key, $value, $value);
        
        return $stmt->execute();
    }
    
    /**
     * Get company analytics data
     */
    public function getAnalytics($companyId, $startDate = null, $endDate = null) {
        $analytics = [];
        
        // Set default date range if not provided
        if (!$startDate) {
            $startDate = date('Y-m-d', strtotime('-30 days'));
        }
        
        if (!$endDate) {
            $endDate = date('Y-m-d');
        }
        
        // Total documents by type
        $sql = "SELECT dt.name, COUNT(*) as count 
                FROM documents d
                JOIN document_types dt ON d.document_type_id = dt.id
                WHERE d.company_id = ? AND d.issue_date BETWEEN ? AND ?
                GROUP BY dt.name";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('iss', $companyId, $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();
        $analytics['documents_by_type'] = $result->fetch_all(MYSQLI_ASSOC);
        
        // Total amounts by document type
        $sql = "SELECT dt.name, SUM(d.total_amount) as total 
                FROM documents d
                JOIN document_types dt ON d.document_type_id = dt.id
                WHERE d.company_id = ? AND d.issue_date BETWEEN ? AND ?
                GROUP BY dt.name";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('iss', $companyId, $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();
        $analytics['amounts_by_type'] = $result->fetch_all(MYSQLI_ASSOC);
        
        // Documents by status
        $sql = "SELECT status, COUNT(*) as count 
                FROM documents 
                WHERE company_id = ? AND issue_date BETWEEN ? AND ?
                GROUP BY status";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('iss', $companyId, $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();
        $analytics['documents_by_status'] = $result->fetch_all(MYSQLI_ASSOC);
        
        // Top clients by document count
        $sql = "SELECT c.name, COUNT(*) as count 
                FROM documents d
                JOIN clients c ON d.client_id = c.id
                WHERE d.company_id = ? AND d.issue_date BETWEEN ? AND ?
                GROUP BY c.name
                ORDER BY count DESC
                LIMIT 5";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('iss', $companyId, $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();
        $analytics['top_clients_by_count'] = $result->fetch_all(MYSQLI_ASSOC);
        
        // Top clients by amount
        $sql = "SELECT c.name, SUM(d.total_amount) as total 
                FROM documents d
                JOIN clients c ON d.client_id = c.id
                WHERE d.company_id = ? AND d.issue_date BETWEEN ? AND ?
                GROUP BY c.name
                ORDER BY total DESC
                LIMIT 5";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('iss', $companyId, $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();
        $analytics['top_clients_by_amount'] = $result->fetch_all(MYSQLI_ASSOC);
        
        return $analytics;
    }
    
    /**
     * Get all companies
     * 
     * @return array List of all companies
     */
    public function getAll() {
        $sql = "SELECT * FROM {$this->table} ORDER BY name ASC";
        
        $result = $this->db->query($sql);
        
        if ($result->num_rows > 0) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        
        return [];
    }
    
    /**
     * Get all companies with stats
     * 
     * @param array $conditions Optional conditions for filtering
     * @param string|null $orderBy Optional ORDER BY clause
     * @param int|null $limit Optional LIMIT clause
     * @param int|null $offset Optional OFFSET clause
     * @return array List of all companies with statistics
     */
    public function all($conditions = [], $orderBy = null, $limit = null, $offset = null) {
        // Get companies using parent method or getAll based on parameters
        if (empty($conditions) && $orderBy === null && $limit === null && $offset === null) {
            $companies = $this->getAll();
        } else {
            $companies = parent::all($conditions, $orderBy, $limit, $offset);
        }
        
        // Add statistics to each company
        foreach ($companies as &$company) {
            // Get user count
            $sql = "SELECT COUNT(*) as user_count FROM users WHERE company_id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('i', $company['id']);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $company['user_count'] = $row['user_count'];
            
            // Get client count
            $sql = "SELECT COUNT(*) as client_count FROM clients WHERE company_id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('i', $company['id']);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $company['client_count'] = $row['client_count'];
            
            // Get document count
            $sql = "SELECT COUNT(*) as document_count FROM documents WHERE company_id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('i', $company['id']);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $company['document_count'] = $row['document_count'];
        }
        
        return $companies;
    }
}
