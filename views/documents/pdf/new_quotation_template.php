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
            --primary: #4361ee;
            --secondary: #3f37c9;
            --accent: #4895ef;
            --success: #4cc9f0;
            --warning: #f72585;
            --dark: #242423;
            --light: #f8f9fa;
            --gray: #adb5bd;
            --border: #dee2e6;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            color: var(--dark);
            line-height: 1.5;
            background-color: #fff;
            font-size: 10pt;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 40px;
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
        
        /* Header Section */
        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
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
            padding: 15px;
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
            font-size: 12pt;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .document-date {
            font-size: 9pt;
            color: var(--gray);
            margin-bottom: 3px;
        }
        
        /* Client Section */
        .client-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .client-box {
            background-color: var(--light);
            padding: 20px;
            border-radius: 8px;
        }
        
        .client-box h3 {
            font-size: 12pt;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid var(--border);
        }
        
        .client-name {
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        /* Items Table */
        .section-title {
            font-size: 14pt;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 20px;
            padding-bottom: 8px;
            border-bottom: 2px solid var(--border);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        thead {
            background-color: var(--primary);
            color: white;
        }
        
        th {
            text-align: left;
            padding: 12px 15px;
            font-weight: 500;
            font-size: 9pt;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        td {
            padding: 12px 15px;
            border-bottom: 1px solid var(--border);
        }
        
        tbody tr:last-child td {
            border-bottom: none;
        }
        
        tbody tr:nth-child(even) {
            background-color: var(--light);
        }
        
        .amount-column {
            text-align: right;
            font-weight: 500;
        }
        
        /* Totals Section */
        .totals-section {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 40px;
        }
        
        .totals-table {
            width: 350px;
            border-collapse: collapse;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-radius: 8px;
            overflow: hidden;
        }
        
        .totals-table td {
            padding: 10px 15px;
            border-bottom: 1px solid var(--border);
        }
        
        .totals-table tr:last-child {
            background-color: var(--primary);
            color: white;
            font-weight: 600;
        }
        
        .totals-table tr:last-child td {
            padding: 15px;
        }
        
        /* Info Boxes */
        .info-box {
            background-color: var(--light);
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
            border-left: 4px solid var(--primary);
        }
        
        .info-box h3 {
            font-size: 12pt;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        /* Signature Section */
        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }
        
        .signature-box {
            width: 45%;
        }
        
        .signature-title {
            font-weight: 600;
            margin-bottom: 10px;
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
        
        .date-label {
            font-weight: 500;
            margin-right: 10px;
        }
        
        .date-line {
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
    </style>
</head>
<body>
    <div class="container">
        <?php if (isset($document['status']) && $document['status'] === 'expired'): ?>
            <div class="status-stamp">EXPIRED</div>
        <?php endif; ?>
        
        <!-- Header Section -->
        <div class="header">
            <div class="company-info">
                <?php if (!empty($company['logo_path'])): ?>
                    <img src="/Document_Management_System/uploads/logos/<?= htmlspecialchars($company['logo_path']) ?>" alt="Company Logo" class="logo">
                <?php endif; ?>
                <div class="company-name"><?= htmlspecialchars($company['name']) ?></div>
                <div class="company-details">
                    <?= nl2br(htmlspecialchars($company['address'] ?? '')) ?><br>
                    <?php if (!empty($company['phone'])): ?>
                        Phone: <?= htmlspecialchars($company['phone']) ?><br>
                    <?php endif; ?>
                    <?php if (!empty($company['email'])): ?>
                        Email: <?= htmlspecialchars($company['email']) ?>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="document-info">
                <div class="document-title">Quotation</div>
                <div class="document-number"># <?= htmlspecialchars($document['document_number']) ?></div>
                <div class="document-date">Issue Date: <?= date('F j, Y', strtotime($document['issue_date'])) ?></div>
                <div class="document-date">Valid Until: <?= date('F j, Y', strtotime($document['due_date'])) ?></div>
            </div>
        </div>
        
        <!-- Client Section -->
        <div class="client-section">
            <div class="client-box">
                <h3>Bill To</h3>
                <div class="client-name"><?= htmlspecialchars($client['name']) ?></div>
                <div><?= nl2br(htmlspecialchars($client['address'] ?? '')) ?></div>
                <?php if (!empty($client['email'])): ?>
                    <div>Email: <?= htmlspecialchars($client['email']) ?></div>
                <?php endif; ?>
                <?php if (!empty($client['phone'])): ?>
                    <div>Phone: <?= htmlspecialchars($client['phone']) ?></div>
                <?php endif; ?>
            </div>
            
            <?php if (!empty($document['project_title']) || !empty($document['project_description'])): ?>
            <div class="client-box">
                <h3>Project Information</h3>
                <?php if (!empty($document['project_title'])): ?>
                    <div class="client-name"><?= htmlspecialchars($document['project_title']) ?></div>
                <?php endif; ?>
                <?php if (!empty($document['project_description'])): ?>
                    <div><?= nl2br(htmlspecialchars($document['project_description'])) ?></div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Items Section -->
        <div class="section-title">Item Details</div>
        
        <?php
        // Check if items are in the document array instead of the items variable
        if (empty($items) && isset($document['items']) && !empty($document['items'])) {
            $items = $document['items'];
        }
        ?>
        
        <?php if (empty($items)): ?>
            <div class="info-box">
                <p>No items have been added to this quotation.</p>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th style="width: 5%">#</th>
                        <th style="width: 50%">Description</th>
                        <th style="width: 15%">Quantity</th>
                        <th style="width: 15%">Unit Price</th>
                        <th style="width: 15%">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $index => $item): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($item['description']) ?></td>
                        <td class="amount-column"><?= number_format($item['quantity'], 2) ?></td>
                        <td class="amount-column">KES <?= number_format($item['unit_price'], 2) ?></td>
                        <td class="amount-column">KES <?= number_format($item['amount'], 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        
        <!-- Totals Section -->
        <?php if (isset($document['subtotal']) || isset($document['total_amount'])): ?>
            <div class="totals-section">
                <table class="totals-table">
                    <tr>
                        <td>Subtotal:</td>
                        <td class="amount-column">KES <?= number_format($document['subtotal'] ?? 0, 2) ?></td>
                    </tr>
                    <?php if (!empty($document['discount_amount']) && $document['discount_amount'] > 0): ?>
                    <tr>
                        <td>Discount:</td>
                        <td class="amount-column" style="color: var(--warning);">- KES <?= number_format($document['discount_amount'], 2) ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if (!empty($document['tax_amount']) && $document['tax_amount'] > 0): ?>
                    <tr>
                        <td>Tax (16%):</td>
                        <td class="amount-column">KES <?= number_format($document['tax_amount'], 2) ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if (!empty($document['shipping_amount']) && $document['shipping_amount'] > 0): ?>
                    <tr>
                        <td>Shipping:</td>
                        <td class="amount-column">KES <?= number_format($document['shipping_amount'], 2) ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr>
                        <td>Total Amount:</td>
                        <td class="amount-column">KES <?= number_format($document['total_amount'] ?? 0, 2) ?></td>
                    </tr>
                </table>
            </div>
        <?php endif; ?>
        
        <!-- Info Boxes -->
        <?php 
        $validityDays = !empty($document['due_date']) ? ceil((strtotime($document['due_date']) - strtotime($document['issue_date'])) / (60 * 60 * 24)) : 30;
        ?>
        <div class="info-box">
            <h3>Quotation Information</h3>
            <p><strong>Validity:</strong> This quotation is valid for <?= $validityDays ?> days from the date of issue.</p>
            <p><strong>Payment Terms:</strong> <?= !empty($document['payment_terms']) ? htmlspecialchars($document['payment_terms']) : '50% advance payment, 50% upon completion' ?></p>
            <p><strong>Delivery Time:</strong> <?= !empty($document['delivery_time']) ? htmlspecialchars($document['delivery_time']) : 'To be discussed upon confirmation' ?></p>
        </div>
        
        <?php if (!empty($document['notes'])): ?>
            <div class="info-box">
                <h3>Notes</h3>
                <p><?= nl2br(htmlspecialchars($document['notes'])) ?></p>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($document['terms_conditions'])): ?>
            <div class="info-box">
                <h3>Terms and Conditions</h3>
                <p><?= nl2br(htmlspecialchars($document['terms_conditions'])) ?></p>
            </div>
        <?php endif; ?>
        
        <!-- Signature Section -->
        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-title">Prepared by:</div>
                <div class="signature-name"><?= htmlspecialchars($document['first_name'] . ' ' . $document['last_name']) ?></div>
                <div class="signature-company"><?= htmlspecialchars($document['company_name']) ?></div>
            </div>
            
            <div class="signature-box">
                <div class="signature-title">Customer Acceptance:</div>
                <div class="signature-line"></div>
                <div class="signature-date">
                    <div class="date-label">Date:</div>
                    <div class="date-line"></div>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            This document was generated by <?= htmlspecialchars($document['company_name']) ?> Document Management System
        </div>
    </div>
</body>
</html>
