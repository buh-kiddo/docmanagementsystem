<?php
/**
 * Document Generator Class
 * Handles document generation using templates
 */
class DocumentGenerator {
    /**
     * Generate a document based on template
     * 
     * @param array $document Document data
     * @param array $company Company data
     * @param array $client Client data
     * @param array $document_items Document line items
     * @return string HTML content of the document
     */
    public static function generateDocument($document, $company, $client, $document_items = []) {
        // Start output buffering
        ob_start();
        
        // Determine which template to use based on document type
        $template = 'document_template.php'; // Default template
        
        if (!empty($document['document_type_name'])) {
            // Map document type names to template files
            $templateMap = [
                'Quotation' => 'quotation_template.php',
                'Local Purchase Order' => 'lpo_template.php',
                'Invoice' => 'invoice_template.php',
                'Delivery Note' => 'delivery_note_template.php',
                'Receipt' => 'receipt_template.php'
            ];
            
            // Check if we have a specific template for this document type
            if (isset($templateMap[$document['document_type_name']])) {
                $template = $templateMap[$document['document_type_name']];
            }
        }
        
        // Include the template file
        include __DIR__ . '/../templates/' . $template;
        
        // Get the contents and clean the buffer
        $html = ob_get_clean();
        
        return $html;
    }
    
    /**
     * Generate a PDF from HTML content
     * 
     * @param string $html HTML content
     * @param string $filename Output filename
     * @return string Path to the generated PDF file
     */
    public static function generatePDF($html, $filename = null) {
        // Check if mPDF is available
        if (!class_exists('\Mpdf\Mpdf')) {
            throw new Exception('mPDF library is not available. Please install it using Composer.');
        }
        
        // Create mPDF instance
        $mpdf = new \Mpdf\Mpdf([
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 10,
            'margin_bottom' => 10,
        ]);
        
        // Write HTML to PDF
        $mpdf->WriteHTML($html);
        
        // If no filename provided, generate a temporary one
        if ($filename === null) {
            $filename = 'document_' . time() . '.pdf';
        }
        
        // Set the output path
        $output_path = __DIR__ . '/../storage/documents/' . $filename;
        
        // Ensure the directory exists
        $dir = dirname($output_path);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        
        // Save the PDF to file
        $mpdf->Output($output_path, \Mpdf\Output\Destination::FILE);
        
        return $output_path;
    }
    
    /**
     * Preview document as HTML
     * 
     * @param array $document Document data
     * @param array $company Company data
     * @param array $client Client data
     * @param array $document_items Document line items
     * @return string HTML content of the document
     */
    public static function previewDocument($document, $company, $client, $document_items = []) {
        return self::generateDocument($document, $company, $client, $document_items);
    }
    
    /**
     * Generate a document and return it as PDF
     * 
     * @param array $document Document data
     * @param array $company Company data
     * @param array $client Client data
     * @param array $document_items Document line items
     * @param string $filename Output filename
     * @return string Path to the generated PDF file
     */
    public static function generateDocumentPDF($document, $company, $client, $document_items = [], $filename = null) {
        // Generate HTML
        $html = self::generateDocument($document, $company, $client, $document_items);
        
        // Generate filename if not provided
        if ($filename === null) {
            $document_type = strtolower($document['document_type_name'] ?? 'document');
            $document_number = preg_replace('/[^a-zA-Z0-9]/', '_', $document['document_number'] ?? '');
            $filename = $document_type . '_' . $document_number . '_' . date('Ymd') . '.pdf';
        }
        
        // Generate PDF
        return self::generatePDF($html, $filename);
    }
}
