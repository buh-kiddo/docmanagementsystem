<?php
/**
 * PDF Generator Class
 * Handles PDF generation for documents
 */
class PDFGenerator {
    private $document;
    private $company;
    private $client;
    private $items;
    
    /**
     * Constructor
     */
    public function __construct($document, $company, $client, $items) {
        $this->document = $document;
        $this->company = $company;
        $this->client = $client;
        $this->items = $items;
    }
    
    /**
     * Generate PDF for document
     */
    public function generate() {
        // Make sure the storage directory exists - store in a web-accessible location
        $storageDir = __DIR__ . '/../public/documents';
        if (!file_exists($storageDir)) {
            mkdir($storageDir, 0777, true);
        }
        
        // Define the file paths
        $filename = $this->document['document_number'] . '.html';
        $filepath = $storageDir . '/' . $filename;
        
        // Extract variables for use in templates
        $document = $this->document;
        $company = $this->company;
        $client = $this->client;
        $items = $this->items;
        
        // Get document type name
        $documentTypeName = $document['document_type_name'] ?? '';
        
        // Buffer the output
        ob_start();
        
        // Include the appropriate template based on document type
        switch ($documentTypeName) {
            case 'Invoice':
                include __DIR__ . '/../views/documents/pdf/invoice_template.php';
                break;
            case 'Local Purchase Order':
            case 'LPO':
                include __DIR__ . '/../views/documents/pdf/lpo_template.php';
                break;
            case 'Receipt':
                include __DIR__ . '/../views/documents/pdf/receipt_template.php';
                break;
            case 'Delivery Note':
                include __DIR__ . '/../views/documents/pdf/delivery_note_template.php';
                break;
            case 'Quotation':
                include __DIR__ . '/../views/documents/pdf/quotation_template.php';
                break;
            default:
                // If no specific template exists, use a generic template
                include __DIR__ . '/../views/documents/pdf/generic_template.php';
                break;
        }
        
        // Get the HTML content
        $html = ob_get_clean();
        
        // Save the HTML file
        file_put_contents($filepath, $html);
        
        return $filepath;
    }
    
    /**
     * Create PDF - Simplified version without external libraries
     * In a production environment, you would use a proper PDF library like DOMPDF
     */
    private function createPDF($html, $filepath) {
        // Check if the directory exists, if not create it
        $dir = dirname($filepath);
        if (!file_exists($dir)) {
            mkdir($dir, 0777, true);
        }
        
        // Save the HTML content to a file that can be opened in a browser
        $htmlFilepath = str_replace('.pdf', '.html', $filepath);
        file_put_contents($htmlFilepath, $html);
        
        // Add proper HTML headers to make it a complete HTML document
        $completeHtml = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>' . htmlspecialchars($this->document['document_number']) . '</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 20px; }
        .company-info { margin-bottom: 20px; }
        .document-info { margin-bottom: 20px; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .items-table th, .items-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .items-table th { background-color: #f2f2f2; }
        .totals { margin-left: auto; width: 300px; }
        .totals table { width: 100%; }
        .totals td { padding: 5px; }
        .footer { margin-top: 30px; text-align: center; font-size: 12px; color: #666; }
    </style>
</head>
<body>' . $html . '</body>
</html>';
        
        file_put_contents($htmlFilepath, $completeHtml);
        
        // For now, we'll create a copy of the HTML file with a .pdf extension
        // This allows the user to open it in a browser as a workaround
        // In a real implementation, you would use a PDF library
        copy($htmlFilepath, $filepath);
        
        // Add a note to the log about proper PDF generation
        error_log('PDF generation: For proper PDF generation, install a library like DOMPDF or MPDF');
        
        return true;
    }
    
    /**
     * Create PDF with DOMPDF - Implementation for when DOMPDF is available
     * Note: This is commented out until DOMPDF is installed
     */
    /*
    private function createPDFWithDomPDF($html, $filepath) {
        require_once __DIR__ . '/../vendor/autoload.php';
        
        $options = new \Dompdf\Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        
        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        file_put_contents($filepath, $dompdf->output());
        
        return true;
    }
    */
}
