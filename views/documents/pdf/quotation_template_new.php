<?php
/**
 * Modern Quotation Template
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotation - <?= htmlspecialchars($document['document_number']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4e73df;
            --secondary: #858796;
            --success: #1cc88a;
            --info: #36b9cc;
            --warning: #f6c23e;
            --danger: #e74a3b;
            --light: #f8f9fc;
            --dark: #5a5c69;
            --accent: #7e57c2;
            --gray: #858796;
        }
        
        /* Fix for consistent table layout */
        table {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
        }
        
        /* Ensure consistent column widths */
        th, td {
            padding: 8px;
            overflow-wrap: break-word;
        }
        
        /* Prevent content from overflowing containers */
        * {
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            color: var(--dark);
            line-height: 1.5;
            background-color: #fff;
            font-size: 10pt;
            margin: 0;
            padding: 0;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 25px 30px;
            position: relative;
            box-shadow: 0 5px 25px rgba(0,0,0,0.05);
        }
        
        /* Status Stamp */
        .status-stamp {
            position: absolute;
            top: 40%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 80px;
            font-weight: 700;
            text-transform: uppercase;
            color: rgba(247, 37, 133, 0.1);
            border: 15px solid rgba(247, 37, 133, 0.1);
            padding: 20px;
            border-radius: 10px;
            z-index: 1;
            pointer-events: none;
        }
        
        /* Client and Company Section */
        .client-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            flex-wrap: wrap;
            align-items: flex-start;
        }
        
        .client-box {
            flex: 1;
            min-width: 250px;
            margin-bottom: 20px;
            margin-right: 20px;
            padding-right: 15px;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
            position: relative;
        }
        
        .header:after {
            content: '';
            position: absolute;
            bottom: -20px;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(to right, var(--primary), var(--accent));
        }
        
        .company-info {
            max-width: 50%;
        }
        
        .logo {
            max-width: 150px;
            max-height: 60px;
            margin-bottom: 15px;
        }
        
        .company-name {
            font-size: 18pt;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 5px;
        }
        
        .company-details {
            font-size: 9pt;
            color: var(--dark);
        }
        
        .document-info {
            text-align: right;
            background-color: var(--light);
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid var(--primary);
        }
        
        .document-title {
            font-size: 24pt;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 10px;
            text-transform: uppercase;
        }
        
        .document-number {
            font-size: 14pt;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .document-date {
            font-size: 10pt;
            margin-bottom: 3px;
        }
        
        /* Client Section */
        .client-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .client-box {
            background-color: var(--light);
            padding: 25px;
            border-radius: 8px;
        }
        
        .client-box h3 {
            font-size: 12pt;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 15px;
            position: relative;
            display: inline-block;
        }
        
        .client-box h3:after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 2px;
            background-color: var(--primary);
        }
        
        .client-details {
            font-size: 9pt;
            line-height: 1.6;
        }
        
        /* Items Section */
        .items-section {
            margin-bottom: 30px;
        }
        
        .items-section h2 {
            font-size: 14pt;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--primary);
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        
        th {
            text-align: center;
            padding: 14px 16px;
            font-weight: 600;
            font-size: 10pt;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        th:first-child {
            text-align: center;
            width: 5%;
        }
        
        th:nth-child(2) {
            text-align: left;
            width: 50%;
        }
        
        th:nth-child(3), th:nth-child(4), th:nth-child(5) {
            width: 15%;
        }
        
        thead {
            background-color: var(--primary);
            color: white;
        }
        
        tbody tr:nth-child(odd) {
            background-color: #f8f9fc;
        }
        
        tbody tr:hover {
            background-color: #eaecf4;
        }
        
        td {
            padding: 12px 16px;
            text-align: center;
            font-size: 9pt;
        }
        
        td:nth-child(2) {
            text-align: left;
        }
        
        /* Totals Section */
        .totals-section {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 30px;
        }
        
        .totals-table {
            width: 50%;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .totals-table td {
            padding: 12px 18px;
            border-bottom: 1px solid #e3e6f0;
        }
        
        .totals-table tr:last-child {
            background-color: var(--primary);
            color: white;
            font-weight: 600;
        }
        
        .totals-table tr:last-child td {
            padding: 16px 18px;
        }
        
        /* Notes Section */
        .notes-section {
            margin-bottom: 30px;
        }
        
        .notes-section h2 {
            font-size: 14pt;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--primary);
        }
        
        .notes-content {
            background-color: var(--light);
            padding: 20px;
            border-radius: 8px;
            font-size: 9pt;
            border-left: 4px solid var(--primary);
        }
        
        /* Signature Section */
        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
        }
        
        .signature-box {
            width: 45%;
        }
        
        .signature-title {
            font-size: 10pt;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--primary);
        }
        
        .signature-line {
            border-bottom: 1px solid var(--dark);
            padding-bottom: 25px;
            margin-bottom: 5px;
        }
        
        .signature-name {
            font-weight: 500;
            margin-top: 5px;
        }
        
        .signature-company {
            font-size: 8pt;
            color: var(--gray);
        }
        
        .signature-date {
            display: flex;
            align-items: center;
            margin-top: 15px;
        }
        
        .signature-date-label {
            font-size: 8pt;
            color: var(--gray);
            margin-right: 10px;
        }
        
        .signature-date-line {
            flex-grow: 1;
            border-bottom: 1px solid var(--dark);
        }
        
        /* Footer */
        .footer {
            text-align: center;
            margin-top: 40px;
            font-size: 8pt;
            color: var(--gray);
        }
        
        /* Print styles */
        @media print {
            body {
                padding: 0 !important;
                line-height: 1.3 !important;
                font-size: 9pt !important;
            }
            
            /* Adjust container padding for print */
            .container {
                width: 100% !important;
                max-width: 100% !important;
                padding: 15px 20px !important;
                margin: 0 !important;
                box-shadow: none !important;
            }
            
            /* Compress vertical spacing */
            h1, h2, h3, h4, h5, h6 {
                margin-top: 8px !important;
                margin-bottom: 8px !important;
            }
            
            p {
                margin-top: 4px !important;
                margin-bottom: 4px !important;
            }
            
            /* Optimize header */
            .header {
                margin-bottom: 20px !important;
            }
            
            /* Adjust client section spacing */
            .client-section {
                margin-bottom: 15px !important;
                gap: 15px !important;
            }
            
            .client-box {
                padding: 15px !important;
            }
            
            /* Adjust table for print */
            table {
                page-break-inside: avoid;
                margin-bottom: 15px !important;
            }
            
            th, td {
                padding: 8px 10px !important;
            }
            
            /* Ensure flex layouts maintain their structure but with less spacing */
            .client-section {
                display: flex !important;
                flex-wrap: wrap !important;
            }
            
            /* Ensure flex layouts for info sections are maintained */
            div[style*="display: flex; justify-content: space-between"] {
                display: flex !important;
                justify-content: space-between !important;
                align-items: flex-start !important;
                margin-bottom: 15px !important;
            }
            
            /* Adjust totals section for print */
            .totals-section {
                margin-bottom: 15px !important;
            }
            
            .totals-table td {
                padding: 8px 12px !important;
            }
            
            /* Adjust info boxes for print */
            .info-box {
                padding: 15px !important;
                margin-bottom: 15px !important;
            }
            
            div[style*="display: flex; justify-content: space-between"] > div {
                flex: 1 !important;
            }
            
            div[style*="display: flex; justify-content: space-between"] > div:first-child {
                margin-right: 20px !important;
            }
            
            /* Reduce signature section height */
            .signature-section {
                margin-top: 10px !important;
                margin-bottom: 10px !important;
            }
            
            .signature-line {
                margin-bottom: 5px !important;
            }
            
            /* Minimize footer */
            .footer {
                margin-top: 5px !important;
                font-size: 7pt !important;
            }
            
            /* Set minimal page margins */
            @page {
                margin: 0.8cm;
                size: A4 portrait;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if (isset($document['status']) && $document['status'] === 'expired'): ?>
            <div class="status-stamp">EXPIRED</div>
        <?php endif; ?>
        
        <!-- Header Section with Logo and Quotation Info Side by Side -->
        <div style="margin-bottom: 40px; display: flex; justify-content: space-between; align-items: center;">
            <!-- Logo on the left -->
            <div style="flex: 0 0 auto; margin-right: 20px;">
                <?php
                // Get the server's document root and base URL
                $isLocalView = isset($_SERVER['HTTP_HOST']);
                $serverDocRoot = $isLocalView ? $_SERVER['DOCUMENT_ROOT'] : __DIR__ . '/../../../';
                $baseUrl = $isLocalView ? '/Document_Management_System' : '';
                
                // Get company logo
                $logoPath = null;
                
                // First try to use the logo from the document
                if (!empty($document['logo_path'])) {
                    $logoPath = $baseUrl . $document['logo_path'];
                } 
                // Then try to use the company logo if available
                else if (!empty($company['logo_path'])) {
                    $logoPath = $baseUrl . '/uploads/companies/' . $company['logo_path'];
                }
                // If still no logo, try to get it directly from the database
                else if (!empty($document['company_id'])) {
                    require_once $serverDocRoot . '/Document_Management_System/config/database.php';
                    $db = getDbConnection();
                    $sql = "SELECT logo FROM companies WHERE id = ?";
                    $stmt = $db->prepare($sql);
                    $stmt->bind_param('i', $document['company_id']);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    if ($result && $result->num_rows > 0) {
                        $companyData = $result->fetch_assoc();
                        if (!empty($companyData['logo'])) {
                            $company['logo_path'] = $companyData['logo'];
                        }
                    }
                }
                
                // If still no logo, use default
                if (empty($logoPath) && !empty($company['logo_path'])) {
                    $logoPath = $baseUrl . '/uploads/companies/' . $company['logo_path'];
                }
                
                // Fallback to default logo if still empty
                if (empty($logoPath)) {
                    $logoPath = $baseUrl . '/assets/img/default-logo.png';
                }
                ?>
                <img src="<?= htmlspecialchars($logoPath) ?>" alt="Company Logo" class="logo" style="max-height: 80px;">
                
                <!-- Company details -->
                <div style="margin-top: 15px;">
                    <div class="company-name"><?= htmlspecialchars($company['name'] ?? '') ?></div>
                    <div class="company-details">
                        <?= nl2br(htmlspecialchars($company['address'] ?? '')) ?>
                        <?php if (!empty($company['phone'])): ?>
                            <br>Phone: <?= htmlspecialchars($company['phone']) ?>
                        <?php endif; ?>
                        <?php if (!empty($company['email'])): ?>
                            <br>Email: <?= htmlspecialchars($company['email']) ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Quotation info on the right -->
            <div class="document-info">
                <div class="document-title">Quotation</div>
                <div class="document-number"># <?= htmlspecialchars($document['document_number']) ?></div>
                <div class="document-date">Date: <?= date('F j, Y', strtotime($document['document_date'])) ?></div>
                <?php if (!empty($document['valid_until'])): ?>
                    <div class="document-date">Valid Until: <?= date('F j, Y', strtotime($document['valid_until'])) ?></div>
                <?php endif; ?>
                <?php if (!empty($document['reference'])): ?>
                    <div class="document-date">Reference: <?= htmlspecialchars($document['reference']) ?></div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Client Section -->
        <div class="client-section">
            <!-- Bill To -->
            <div class="client-box">
                <h3>Bill To</h3>
                <div class="client-details">
                    <?php
                    $clientInfo = '';
                    if (!empty($document['client_name'])) {
                        $clientInfo .= htmlspecialchars($document['client_name']) . "\n";
                    }
                    if (!empty($client['address'])) {
                        $clientInfo .= htmlspecialchars($client['address']) . "\n";
                    }
                    if (!empty($client['phone'])) {
                        $clientInfo .= 'Phone: ' . htmlspecialchars($client['phone']) . "\n";
                    }
                    if (!empty($client['email'])) {
                        $clientInfo .= 'Email: ' . htmlspecialchars($client['email']);
                    }
                    
                    if (empty($clientInfo)) {
                        $clientInfo = 'Walk-in Client';
                    }
                    
                    echo nl2br($clientInfo);
                    ?>
                </div>
            </div>
            
            <!-- Ship To (if different) -->
            <?php if (!empty($document['ship_to']) && $document['ship_to'] !== $clientInfo): ?>
                <div class="client-box">
                    <h3>Ship To</h3>
                    <div class="client-details">
                        <?= nl2br(htmlspecialchars($document['ship_to'])) ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Line Items Table -->
        <div class="items-section">
            <h2>Line Items</h2>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Description</th>
                        <th>Qty</th>
                        <th>Unit Price</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($items) || count($items) === 0): ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 20px;">No items available</td>
                    </tr>
                    <?php else: ?>
                        <?php 
                        $itemCount = 0;
                        foreach ($items as $index => $item): 
                            // Skip empty items or default items
                            if (empty($item['description']) || trim(strtolower($item['description'])) === 'default item') continue;
                            $itemCount++;
                        ?>
                        <tr>
                            <td><?= $itemCount ?></td>
                            <td><?= htmlspecialchars($item['description']) ?></td>
                            <td><?= number_format((float)$item['quantity'], 2) ?></td>
                            <td>KES <?= number_format((float)$item['unit_price'], 2) ?></td>
                            <td>KES <?= number_format((float)$item['amount'], 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if ($itemCount === 0): ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 20px;">No valid items available</td>
                        </tr>
                        <?php endif; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Totals Section -->
        <div class="totals-section">
            <table class="totals-table">
                <tr>
                    <td>Subtotal</td>
                    <td>KES <?= number_format((float)$document['subtotal'], 2) ?></td>
                </tr>
                <?php if (isset($document['discount_amount']) && (float)$document['discount_amount'] > 0): ?>
                <tr>
                    <td>Discount</td>
                    <td>KES <?= number_format((float)$document['discount_amount'], 2) ?></td>
                </tr>
                <?php endif; ?>
                <?php if (isset($document['tax_amount']) && (float)$document['tax_amount'] > 0): ?>
                <tr>
                    <td>Tax</td>
                    <td>KES <?= number_format((float)$document['tax_amount'], 2) ?></td>
                </tr>
                <?php endif; ?>
                <?php 
                // Get shipping amount from multiple possible sources
                $shippingAmount = 0;
                
                // First check document shipping_amount
                if (isset($document['shipping_amount']) && (float)$document['shipping_amount'] > 0) {
                    $shippingAmount = (float)$document['shipping_amount'];
                }
                // Then check session for shipping amount
                else if (isset($_SESSION['document_additional_data']['shipping_amount']) && 
                         (float)$_SESSION['document_additional_data']['shipping_amount'] > 0) {
                    $shippingAmount = (float)$_SESSION['document_additional_data']['shipping_amount'];
                }
                
                if ($shippingAmount > 0): 
                ?>
                <tr>
                    <td>Shipping</td>
                    <td>KES <?= number_format($shippingAmount, 2) ?></td>
                </tr>
                <?php endif; ?>
                <tr>
                    <td>Total</td>
                    <td>KES <?= number_format((float)$document['total_amount'], 2) ?></td>
                </tr>
            </table>
        </div>
        
        <!-- Notes Section -->
        <?php if (!empty($document['notes'])): ?>
        <div class="notes-section">
            <h2>Notes</h2>
            <div class="notes-content">
                <?= nl2br(htmlspecialchars($document['notes'])) ?>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Terms and Conditions Section -->
        <?php if (!empty($document['terms'])): ?>
        <div class="notes-section">
            <h2>Terms & Conditions</h2>
            <div class="notes-content">
                <?= nl2br(htmlspecialchars($document['terms'])) ?>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Signature Section -->
        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-title">Prepared By:</div>
                <div class="signature-line"></div>
                <div class="signature-name"><?= htmlspecialchars($document['first_name'] . ' ' . $document['last_name']) ?></div>
                <div class="signature-company"><?= htmlspecialchars($company['name'] ?? '') ?></div>
                <div class="signature-date">
                    <div class="signature-date-label">Date:</div>
                    <div class="signature-date-line"></div>
                </div>
            </div>
            
            <div class="signature-box">
                <div class="signature-title">Accepted By:</div>
                <div class="signature-line"></div>
                <div class="signature-name"><?= htmlspecialchars($client['name'] ?? 'Client') ?></div>
                <div class="signature-company"></div>
                <div class="signature-date">
                    <div class="signature-date-label">Date:</div>
                    <div class="signature-date-line"></div>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <p>Thank you for your business!</p>
        </div>
    </div>
</body>
</html>
