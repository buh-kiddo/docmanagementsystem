<?php
require_once __DIR__ . '/Model.php';

/**
 * Client Model
 * Handles client-related database operations
 */
class Client extends Model {
    protected $table = 'clients';
    
    /**
     * Get client by ID
     * 
     * @param int $id Client ID
     * @return array|null Client data or null if not found
     */
    public function getClient($id) {
        return $this->find($id);
    }
    
    /**
     * Get client with document stats
     */
    public function getClientWithStats($id) {
        $client = $this->find($id);
        
        if (!$client) {
            return null;
        }
        
        // Get document counts by type
        $sql = "SELECT dt.name, COUNT(*) as count 
                FROM documents d
                JOIN document_types dt ON d.document_type_id = dt.id
                WHERE d.client_id = ?
                GROUP BY dt.name";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $client['document_types'] = $result->fetch_all(MYSQLI_ASSOC);
        
        // Get total amount by document type
        $sql = "SELECT dt.name, SUM(d.total_amount) as total 
                FROM documents d
                JOIN document_types dt ON d.document_type_id = dt.id
                WHERE d.client_id = ?
                GROUP BY dt.name";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $client['totals_by_type'] = $result->fetch_all(MYSQLI_ASSOC);
        
        return $client;
    }
    
    /**
     * Get clients by company
     */
    public function getClientsByCompany($companyId) {
        $sql = "SELECT c.*, COUNT(d.id) as document_count 
                FROM {$this->table} c
                LEFT JOIN documents d ON c.id = d.client_id
                WHERE c.company_id = ?
                GROUP BY c.id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $companyId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        
        return [];
    }
    
    /**
     * Search for clients by name or email
     * 
     * @param string $query Search query
     * @param int $companyId Company ID
     * @return array Array of matching clients
     */
    public function searchClients($query, $companyId) {
        // Prepare the query for LIKE comparison
        // Using % at both ends to match anywhere in the text
        $query = "%{$query}%";
        
        $sql = "SELECT id, name, email, phone, address 
                FROM {$this->table} 
                WHERE (name LIKE ? OR email LIKE ?) 
                AND company_id = ? 
                ORDER BY name 
                LIMIT 10";
                
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ssi', $query, $query, $companyId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Search clients
     */
    public function searchClientsOld($companyId, $searchTerm) {
        $searchTerm = '%' . $searchTerm . '%';
        
        $sql = "SELECT * FROM {$this->table} 
                WHERE company_id = ? AND 
                (name LIKE ? OR contact_person LIKE ? OR email LIKE ? OR phone LIKE ?)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('issss', $companyId, $searchTerm, $searchTerm, $searchTerm, $searchTerm);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        
        return [];
    }
    
    /**
     * Count clients by company
     * 
     * @param int $companyId Company ID
     * @return int Number of clients
     */
    public function countByCompany($companyId) {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE company_id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $companyId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['count'];
        }
        
        return 0;
    }
    
    /**
     * Get client statistics for reports
     * 
     * @param int $companyId Company ID
     * @param string $startDate Start date (Y-m-d)
     * @param string $endDate End date (Y-m-d)
     * @return array Client statistics
     */
    public function getClientStatistics($companyId, $startDate = null, $endDate = null) {
        // Initialize statistics array
        $stats = [
            'total' => 0,
            'total_clients' => 0,  // Added for reports page compatibility
            'new_clients' => 0,    // Added for reports page compatibility
            'by_type' => [],
            'by_date' => [],
            'recent' => [],
            'top_clients' => []
        ];
        
        // Check if company ID is valid
        if (!$companyId) {
            return $stats;
        }
        
        // Base query conditions
        $conditions = ['c.company_id = ?'];
        $params = [$companyId];
        $types = 'i';
        
                // Add date range conditions if provided
        if ($startDate && $endDate) {
            $conditions[] = 'c.created_at BETWEEN ? AND ?';
            $params[] = $startDate . ' 00:00:00';
            $params[] = $endDate . ' 23:59:59';
            $types .= 'ss';
        } elseif ($startDate) {
            $conditions[] = 'c.created_at >= ?';
            $params[] = $startDate . ' 00:00:00';
            $types .= 's';
        } elseif ($endDate) {
            $conditions[] = 'c.created_at <= ?';
            $params[] = $endDate . ' 23:59:59';
            $types .= 's';
        }
// Build WHERE clause
        $whereClause = implode(' AND ', $conditions);
        
        // Get total count
        $sql = "SELECT COUNT(*) as count FROM {$this->table} c WHERE $whereClause";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        $totalCount = $result->fetch_assoc()['count'];
        $stats['total'] = $totalCount;
        $stats['total_clients'] = $totalCount; // Set the total_clients value for reports page
        
        // Get clients by type (using name as a grouping since industry doesn't exist)
        $sql = "SELECT c.name, COUNT(*) as count 
                FROM {$this->table} c
                WHERE $whereClause
                GROUP BY c.name";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        $stats['by_type'] = $result->fetch_all(MYSQLI_ASSOC);
        
        // Get clients by date (last 30 days)
        $sql = "SELECT DATE(c.created_at) as date, COUNT(*) as count 
                FROM {$this->table} c
                WHERE $whereClause AND c.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                GROUP BY DATE(c.created_at)
                ORDER BY DATE(c.created_at)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        $stats['by_date'] = $result->fetch_all(MYSQLI_ASSOC);
        
        // Count new clients in the selected date range
        if ($startDate && $endDate) {
            $newClientsConditions = ['c.company_id = ?'];
            $newClientsParams = [$companyId];
            $newClientsTypes = 'i';
            
            $newClientsConditions[] = 'c.created_at BETWEEN ? AND ?';
            $newClientsParams[] = $startDate . ' 00:00:00';
            $newClientsParams[] = $endDate . ' 23:59:59';
            $newClientsTypes .= 'ss';
            
            $newClientsWhereClause = implode(' AND ', $newClientsConditions);
            
            $sql = "SELECT COUNT(*) as count FROM {$this->table} c WHERE $newClientsWhereClause";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param($newClientsTypes, ...$newClientsParams);
            $stmt->execute();
            $result = $stmt->get_result();
            $stats['new_clients'] = $result->fetch_assoc()['count'];
        }
        
        // Get recent clients
        $sql = "SELECT c.* 
                FROM {$this->table} c
                WHERE $whereClause
                ORDER BY c.created_at DESC
                LIMIT 10";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        $stats['recent'] = $result->fetch_all(MYSQLI_ASSOC);
        
        // Get top clients by document count
        $sql = "SELECT c.*, COUNT(d.id) as document_count 
                FROM {$this->table} c
                LEFT JOIN documents d ON c.id = d.client_id
                WHERE c.company_id = ?
                GROUP BY c.id
                ORDER BY document_count DESC
                LIMIT 5";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $companyId);
        $stmt->execute();
        $result = $stmt->get_result();
        $stats['top_clients'] = $result->fetch_all(MYSQLI_ASSOC);
        
        // Get monthly client activity data
        // First, get all distinct months in the date range
        $monthsSql = "SELECT DISTINCT DATE_FORMAT(c.created_at, '%Y-%m') as month, 
                      DATE_FORMAT(c.created_at, '%b %Y') as month_name
                      FROM {$this->table} c 
                      WHERE c.company_id = ?";
        
        // Add date filters if provided
        if ($startDate) {
            $monthsSql .= " AND c.created_at >= ?";
        } else {
            // Default to last 12 months if no start date provided
            $monthsSql .= " AND c.created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)";
        }
        
        if ($endDate) {
            $monthsSql .= " AND c.created_at <= ?";
        }
        
        $monthsSql .= " UNION 
                       SELECT DISTINCT DATE_FORMAT(d.issue_date, '%Y-%m') as month, 
                       DATE_FORMAT(d.issue_date, '%b %Y') as month_name
                       FROM documents d 
                       WHERE d.company_id = ?";
        
        // Add date filters if provided
        if ($startDate) {
            $monthsSql .= " AND d.issue_date >= ?";
        } else {
            // Default to last 12 months if no start date provided
            $monthsSql .= " AND d.issue_date >= DATE_SUB(NOW(), INTERVAL 12 MONTH)";
        }
        
        if ($endDate) {
            $monthsSql .= " AND d.issue_date <= ?";
        }
        
        $monthsSql .= " ORDER BY month";
        
        // Prepare parameters for the months query
        $monthsParams = [$companyId];
        $monthsTypes = 'i';
        
        if ($startDate) {
            $monthsParams[] = $startDate . ' 00:00:00';
            $monthsTypes .= 's';
        }
        
        if ($endDate) {
            $monthsParams[] = $endDate . ' 23:59:59';
            $monthsTypes .= 's';
        }
        
        $monthsParams[] = $companyId; // For the second part of the UNION
        $monthsTypes .= 'i';
        
        if ($startDate) {
            $monthsParams[] = $startDate;
            $monthsTypes .= 's';
        }
        
        if ($endDate) {
            $monthsParams[] = $endDate;
            $monthsTypes .= 's';
        }
        
        $stmt = $this->db->prepare($monthsSql);
        $stmt->bind_param($monthsTypes, ...$monthsParams);
        $stmt->execute();
        $monthsResult = $stmt->get_result();
        
        $months = [];
        while ($row = $monthsResult->fetch_assoc()) {
            $months[$row['month']] = [
                'month_key' => $row['month'],
                'month' => $row['month_name'],
                'new_clients' => 0,
                'active_clients' => 0,
                'document_count' => 0,
                'document_value' => 0
            ];
        }
        
        // If no months found, provide at least the current month
        if (empty($months)) {
            $currentMonth = date('Y-m');
            $currentMonthName = date('M Y');
            $months[$currentMonth] = [
                'month_key' => $currentMonth,
                'month' => $currentMonthName,
                'new_clients' => 0,
                'active_clients' => 0,
                'document_count' => 0,
                'document_value' => 0
            ];
        }
        
        // Get new clients by month
        $newClientsSql = "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count 
                          FROM {$this->table} 
                          WHERE company_id = ?";
        
        // Add date filters if provided
        if ($startDate) {
            $newClientsSql .= " AND created_at >= ?";
        } else {
            // Default to last 12 months if no start date provided
            $newClientsSql .= " AND created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)";
        }
        
        if ($endDate) {
            $newClientsSql .= " AND created_at <= ?";
        }
        
        $newClientsSql .= " GROUP BY month";
        
        // Prepare parameters for the new clients query
        $newClientsParams = [$companyId];
        $newClientsTypes = 'i';
        
        if ($startDate) {
            $newClientsParams[] = $startDate . ' 00:00:00';
            $newClientsTypes .= 's';
        }
        
        if ($endDate) {
            $newClientsParams[] = $endDate . ' 23:59:59';
            $newClientsTypes .= 's';
        }
        
        $stmt = $this->db->prepare($newClientsSql);
        $stmt->bind_param($newClientsTypes, ...$newClientsParams);
        $stmt->execute();
        $newClientsResult = $stmt->get_result();
        
        while ($row = $newClientsResult->fetch_assoc()) {
            if (isset($months[$row['month']])) {
                $months[$row['month']]['new_clients'] = $row['count'];
            }
        }
        
        // Get active clients by month (clients with documents in that month)
        $activeClientsSql = "SELECT DATE_FORMAT(d.issue_date, '%Y-%m') as month, 
                             COUNT(DISTINCT d.client_id) as count 
                             FROM documents d 
                             WHERE d.company_id = ?";
        
        // Add date filters if provided
        if ($startDate) {
            $activeClientsSql .= " AND d.issue_date >= ?";
        } else {
            // Default to last 12 months if no start date provided
            $activeClientsSql .= " AND d.issue_date >= DATE_SUB(NOW(), INTERVAL 12 MONTH)";
        }
        
        if ($endDate) {
            $activeClientsSql .= " AND d.issue_date <= ?";
        }
        
        $activeClientsSql .= " GROUP BY month";
        
        // Prepare parameters for the active clients query
        $activeClientsParams = [$companyId];
        $activeClientsTypes = 'i';
        
        if ($startDate) {
            $activeClientsParams[] = $startDate;
            $activeClientsTypes .= 's';
        }
        
        if ($endDate) {
            $activeClientsParams[] = $endDate;
            $activeClientsTypes .= 's';
        }
        
        $stmt = $this->db->prepare($activeClientsSql);
        $stmt->bind_param($activeClientsTypes, ...$activeClientsParams);
        $stmt->execute();
        $activeClientsResult = $stmt->get_result();
        
        while ($row = $activeClientsResult->fetch_assoc()) {
            if (isset($months[$row['month']])) {
                $months[$row['month']]['active_clients'] = $row['count'];
            }
        }
        
        // Get document counts by month
        $documentCountSql = "SELECT DATE_FORMAT(issue_date, '%Y-%m') as month, 
                             COUNT(*) as count 
                             FROM documents 
                             WHERE company_id = ?";
        
        // Add date filters if provided
        if ($startDate) {
            $documentCountSql .= " AND issue_date >= ?";
        } else {
            // Default to last 12 months if no start date provided
            $documentCountSql .= " AND issue_date >= DATE_SUB(NOW(), INTERVAL 12 MONTH)";
        }
        
        if ($endDate) {
            $documentCountSql .= " AND issue_date <= ?";
        }
        
        $documentCountSql .= " GROUP BY month";
        
        // Prepare parameters for the document count query
        $documentCountParams = [$companyId];
        $documentCountTypes = 'i';
        
        if ($startDate) {
            $documentCountParams[] = $startDate;
            $documentCountTypes .= 's';
        }
        
        if ($endDate) {
            $documentCountParams[] = $endDate;
            $documentCountTypes .= 's';
        }
        
        $stmt = $this->db->prepare($documentCountSql);
        $stmt->bind_param($documentCountTypes, ...$documentCountParams);
        $stmt->execute();
        $documentCountResult = $stmt->get_result();
        
        while ($row = $documentCountResult->fetch_assoc()) {
            if (isset($months[$row['month']])) {
                $months[$row['month']]['document_count'] = $row['count'];
            }
        }
        
        // Get document value by month
        $documentValueSql = "SELECT DATE_FORMAT(issue_date, '%Y-%m') as month, 
                             SUM(total_amount) as total 
                             FROM documents 
                             WHERE company_id = ?";
        
        // Add date filters if provided
        if ($startDate) {
            $documentValueSql .= " AND issue_date >= ?";
        } else {
            // Default to last 12 months if no start date provided
            $documentValueSql .= " AND issue_date >= DATE_SUB(NOW(), INTERVAL 12 MONTH)";
        }
        
        if ($endDate) {
            $documentValueSql .= " AND issue_date <= ?";
        }
        
        $documentValueSql .= " GROUP BY month";
        
        // Prepare parameters for the document value query
        $documentValueParams = [$companyId];
        $documentValueTypes = 'i';
        
        if ($startDate) {
            $documentValueParams[] = $startDate;
            $documentValueTypes .= 's';
        }
        
        if ($endDate) {
            $documentValueParams[] = $endDate;
            $documentValueTypes .= 's';
        }
        
        $stmt = $this->db->prepare($documentValueSql);
        $stmt->bind_param($documentValueTypes, ...$documentValueParams);
        $stmt->execute();
        $documentValueResult = $stmt->get_result();
        
        while ($row = $documentValueResult->fetch_assoc()) {
            if (isset($months[$row['month']])) {
                $months[$row['month']]['document_value'] = $row['total'];
            }
        }
        
        // Convert months array to indexed array for the chart
        $stats['monthly_activity'] = array_values($months);
        
        // Calculate total document value for the period
        $totalValueSql = "SELECT SUM(total_amount) as total_value 
                          FROM documents 
                          WHERE company_id = ?";
        
        // Add date filters if provided
        if ($startDate) {
            $totalValueSql .= " AND issue_date >= ?";
        }
        
        if ($endDate) {
            $totalValueSql .= " AND issue_date <= ?";
        }
        
        // Prepare parameters for the total value query
        $totalValueParams = [$companyId];
        $totalValueTypes = 'i';
        
        if ($startDate) {
            $totalValueParams[] = $startDate;
            $totalValueTypes .= 's';
        }
        
        if ($endDate) {
            $totalValueParams[] = $endDate;
            $totalValueTypes .= 's';
        }
        
        $stmt = $this->db->prepare($totalValueSql);
        $stmt->bind_param($totalValueTypes, ...$totalValueParams);
        $stmt->execute();
        $totalValueResult = $stmt->get_result();
        $totalValueRow = $totalValueResult->fetch_assoc();
        $stats['total_value'] = $totalValueRow['total_value'] ?? 0;
        
        // Calculate total documents for the period
        $totalDocumentsSql = "SELECT COUNT(*) as total_documents 
                              FROM documents 
                              WHERE company_id = ?";
        
        // Add date filters if provided
        if ($startDate) {
            $totalDocumentsSql .= " AND issue_date >= ?";
        }
        
        if ($endDate) {
            $totalDocumentsSql .= " AND issue_date <= ?";
        }
        
        // Prepare parameters for the total documents query
        $totalDocumentsParams = [$companyId];
        $totalDocumentsTypes = 'i';
        
        if ($startDate) {
            $totalDocumentsParams[] = $startDate;
            $totalDocumentsTypes .= 's';
        }
        
        if ($endDate) {
            $totalDocumentsParams[] = $endDate;
            $totalDocumentsTypes .= 's';
        }
        
        $stmt = $this->db->prepare($totalDocumentsSql);
        $stmt->bind_param($totalDocumentsTypes, ...$totalDocumentsParams);
        $stmt->execute();
        $totalDocumentsResult = $stmt->get_result();
        $totalDocumentsRow = $totalDocumentsResult->fetch_assoc();
        $stats['total_documents'] = $totalDocumentsRow['total_documents'] ?? 0;
        
        return $stats;
    }
    
    /**
     * Get client by name
     * 
     * @param string $name Client name
     * @return array|null Client data or null if not found
     */
    public function getClientByName($name) {
        $sql = "SELECT * FROM {$this->table} WHERE name = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $name);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            return null;
        }
        
        return $result->fetch_assoc();
    }
}
