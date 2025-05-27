<?php
/**
 * Document Management System
 * Export Approval History Controller
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../models/DocumentApproval.php';
require_once __DIR__ . '/../models/Document.php';
require_once __DIR__ . '/../includes/Auth.php';

// Check if user is logged in
Auth::requireLogin();

// Check if user is admin
if (!Auth::isAdmin()) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'You do not have permission to export approval history'
    ];
    header('Location: /approvals/history.php');
    exit;
}

// Get export format
$format = isset($_GET['format']) ? $_GET['format'] : 'csv';
if (!in_array($format, ['csv', 'pdf', 'excel'])) {
    $format = 'csv';
}

// Get filter parameters
$status = isset($_GET['status']) ? $_GET['status'] : '';
$dateFrom = isset($_GET['date_from']) ? $_GET['date_from'] : '';
$dateTo = isset($_GET['date_to']) ? $_GET['date_to'] : '';
$documentType = isset($_GET['document_type']) ? $_GET['document_type'] : '';

// Get company ID
$companyId = Auth::getCompanyId();

// Create model instances
$approvalModel = new DocumentApproval();

// Get all approvals for the company
$approvals = $approvalModel->getCompanyApprovalHistory($companyId, $status, $dateFrom, $dateTo, $documentType);

// Generate filename
$timestamp = date('Y-m-d_H-i-s');
$filename = "approval_history_{$timestamp}";

// Export based on format
switch ($format) {
    case 'pdf':
        exportPDF($approvals, $filename);
        break;
    case 'excel':
        exportExcel($approvals, $filename);
        break;
    case 'csv':
    default:
        exportCSV($approvals, $filename);
        break;
}

/**
 * Export data as CSV
 *
 * @param array $approvals
 * @param string $filename
 */
function exportCSV($approvals, $filename) {
    // Set headers for CSV download
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '.csv"');
    
    // Open output stream
    $output = fopen('php://output', 'w');
    
    // Add UTF-8 BOM
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    
    // Add CSV headers
    fputcsv($output, [
        'Document Number',
        'Document Title',
        'Document Type',
        'Workflow',
        'Status',
        'Started By',
        'Started At',
        'Completed At',
        'Duration (days)'
    ]);
    
    // Add data rows
    foreach ($approvals as $approval) {
        $startedAt = new DateTime($approval['started_at']);
        $completedAt = !empty($approval['completed_at']) ? new DateTime($approval['completed_at']) : null;
        $duration = $completedAt ? $startedAt->diff($completedAt)->days : '-';
        
        fputcsv($output, [
            $approval['document_number'],
            $approval['title'],
            $approval['document_type'],
            $approval['workflow_name'],
            formatStatus($approval['status']),
            $approval['started_by_name'],
            date('Y-m-d H:i:s', strtotime($approval['started_at'])),
            !empty($approval['completed_at']) ? date('Y-m-d H:i:s', strtotime($approval['completed_at'])) : '-',
            $duration
        ]);
    }
    
    // Close output stream
    fclose($output);
    exit;
}

/**
 * Export data as PDF
 *
 * @param array $approvals
 * @param string $filename
 */
function exportPDF($approvals, $filename) {
    // Check if mPDF is available
    if (!class_exists('Mpdf\Mpdf')) {
        // If mPDF is not available, fallback to CSV
        $_SESSION['flash'] = [
            'type' => 'warning',
            'message' => 'PDF export is not available. Exported as CSV instead.'
        ];
        exportCSV($approvals, $filename);
        exit;
    }
    
    // Create mPDF instance
    $mpdf = new \Mpdf\Mpdf([
        'margin_left' => 15,
        'margin_right' => 15,
        'margin_top' => 15,
        'margin_bottom' => 15
    ]);
    
    // Set document information
    $mpdf->SetTitle('Approval History');
    $mpdf->SetAuthor(Auth::getUserName());
    
    // Build HTML content
    $html = '
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        h1 {
            font-size: 18px;
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .footer {
            text-align: center;
            font-size: 10px;
            color: #666;
            margin-top: 30px;
        }
    </style>
    
    <h1>Approval History</h1>
    
    <table>
        <thead>
            <tr>
                <th>Document</th>
                <th>Workflow</th>
                <th>Status</th>
                <th>Started By</th>
                <th>Started At</th>
                <th>Completed At</th>
            </tr>
        </thead>
        <tbody>';
    
    foreach ($approvals as $approval) {
        $html .= '
            <tr>
                <td>
                    ' . htmlspecialchars($approval['document_number']) . '<br>
                    <small>' . htmlspecialchars($approval['title']) . '</small>
                </td>
                <td>' . htmlspecialchars($approval['workflow_name']) . '</td>
                <td>' . formatStatus($approval['status']) . '</td>
                <td>' . htmlspecialchars($approval['started_by_name']) . '</td>
                <td>' . date('Y-m-d H:i', strtotime($approval['started_at'])) . '</td>
                <td>' . (!empty($approval['completed_at']) ? date('Y-m-d H:i', strtotime($approval['completed_at'])) : '-') . '</td>
            </tr>';
    }
    
    $html .= '
        </tbody>
    </table>
    
    <div class="footer">
        Generated on ' . date('Y-m-d H:i:s') . ' by ' . htmlspecialchars(Auth::getUserName()) . '
    </div>';
    
    // Write HTML to PDF
    $mpdf->WriteHTML($html);
    
    // Output PDF
    $mpdf->Output($filename . '.pdf', 'D');
    exit;
}

/**
 * Export data as Excel
 *
 * @param array $approvals
 * @param string $filename
 */
function exportExcel($approvals, $filename) {
    // Check if PhpSpreadsheet is available
    if (!class_exists('PhpOffice\PhpSpreadsheet\Spreadsheet')) {
        // If PhpSpreadsheet is not available, fallback to CSV
        $_SESSION['flash'] = [
            'type' => 'warning',
            'message' => 'Excel export is not available. Exported as CSV instead.'
        ];
        exportCSV($approvals, $filename);
        exit;
    }
    
    // Create new Spreadsheet object
    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    
    // Set document properties
    $spreadsheet->getProperties()
        ->setCreator(Auth::getUserName())
        ->setLastModifiedBy(Auth::getUserName())
        ->setTitle('Approval History')
        ->setSubject('Approval History Export')
        ->setDescription('Document Management System - Approval History Export');
    
    // Set headers
    $sheet->setCellValue('A1', 'Document Number');
    $sheet->setCellValue('B1', 'Document Title');
    $sheet->setCellValue('C1', 'Document Type');
    $sheet->setCellValue('D1', 'Workflow');
    $sheet->setCellValue('E1', 'Status');
    $sheet->setCellValue('F1', 'Started By');
    $sheet->setCellValue('G1', 'Started At');
    $sheet->setCellValue('H1', 'Completed At');
    $sheet->setCellValue('I1', 'Duration (days)');
    
    // Style headers
    $headerStyle = [
        'font' => [
            'bold' => true,
        ],
        'fill' => [
            'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
            'startColor' => [
                'rgb' => 'E0E0E0',
            ],
        ],
    ];
    $sheet->getStyle('A1:I1')->applyFromArray($headerStyle);
    
    // Add data rows
    $row = 2;
    foreach ($approvals as $approval) {
        $startedAt = new DateTime($approval['started_at']);
        $completedAt = !empty($approval['completed_at']) ? new DateTime($approval['completed_at']) : null;
        $duration = $completedAt ? $startedAt->diff($completedAt)->days : '-';
        
        $sheet->setCellValue('A' . $row, $approval['document_number']);
        $sheet->setCellValue('B' . $row, $approval['title']);
        $sheet->setCellValue('C' . $row, $approval['document_type']);
        $sheet->setCellValue('D' . $row, $approval['workflow_name']);
        $sheet->setCellValue('E' . $row, formatStatus($approval['status']));
        $sheet->setCellValue('F' . $row, $approval['started_by_name']);
        $sheet->setCellValue('G' . $row, date('Y-m-d H:i:s', strtotime($approval['started_at'])));
        $sheet->setCellValue('H' . $row, !empty($approval['completed_at']) ? date('Y-m-d H:i:s', strtotime($approval['completed_at'])) : '-');
        $sheet->setCellValue('I' . $row, $duration);
        
        $row++;
    }
    
    // Auto-size columns
    foreach (range('A', 'I') as $column) {
        $sheet->getColumnDimension($column)->setAutoSize(true);
    }
    
    // Create writer
    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    
    // Set headers for Excel download
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $filename . '.xlsx"');
    header('Cache-Control: max-age=0');
    
    // Save to output
    $writer->save('php://output');
    exit;
}

/**
 * Format status string
 *
 * @param string $status
 * @return string
 */
function formatStatus($status) {
    return ucwords(str_replace('_', ' ', $status));
}
?>
