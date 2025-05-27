<?php
/**
 * Delivery Note Template
 * Used for generating delivery note PDFs
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $document['title'] ?? 'Delivery Note' ?></title>
    <style>
        /* Include the styles inline for PDF generation */
        body {
            font-family: 'Arial', sans-serif;
            color: #2c3e50;
            background-color: #fff;
            margin: 0;
            padding: 0;
        }
        
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 30px;
        }
        
        .invoice-header {
            position: relative;
            margin-bottom: 40px;
            height: 150px;
        }
        
        .invoice-graphic {
            position: absolute;
            top: 0;
            left: 0;
            width: 150px;
            height: 200px;
            background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
            clip-path: polygon(0 0, 100% 0, 0 100%);
            z-index: -1;
        }
        
        .invoice-company {
            text-align: center;
            padding-top: 20px;
        }
        
        .invoice-company h1 {
            font-size: 28px;
            color: #2c3e50;
            text-transform: uppercase;
            margin-bottom: 5px;
            font-weight: 700;
        }
        
        .invoice-title {
            text-align: right;
            margin-top: 20px;
        }
        
        .invoice-title h2 {
            font-size: 24px;
            color: #27ae60;
            text-transform: uppercase;
            margin-bottom: 5px;
            font-weight: 600;
        }
        
        .invoice-title p {
            font-size: 18px;
            color: #2c3e50;
            margin: 0;
        }
        
        .invoice-details {
            display: flex;
            justify-content: space-between;
            margin: 30px 0;
        }
        
        .invoice-details-left {
            text-align: left;
            width: 50%;
        }
        
        .invoice-details-right {
            text-align: right;
            width: 50%;
        }
        
        .invoice-details-left h3, .invoice-details-right h3 {
            font-size: 16px;
            color: #2c3e50;
            text-transform: uppercase;
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .invoice-details-left p, .invoice-details-right p {
            font-size: 14px;
            margin: 5px 0;
            color: #555;
        }
        
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
        }
        
        .invoice-table th {
            background-color: #2c3e50;
            color: white;
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
        }
        
        .invoice-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }
        
        .invoice-table tr:last-child td {
            border-bottom: none;
        }
        
        .invoice-table .text-right {
            text-align: right;
        }
        
        .invoice-signature {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }
        
        .signature-box {
            width: 45%;
            border-top: 1px solid #2c3e50;
            padding-top: 10px;
            text-align: center;
        }
        
        .signature-box p {
            margin: 5px 0;
            font-size: 14px;
        }
        
        .invoice-footer {
            margin-top: 60px;
            text-align: center;
            font-size: 14px;
            color: #555;
        }
        
        .invoice-graphic-bottom {
            position: absolute;
            bottom: -50px;
            right: -30px;
            width: 200px;
            height: 100px;
            background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
            clip-path: polygon(100% 0, 0 100%, 100% 100%);
            z-index: -1;
        }
        
        .reference-box {
            margin-top: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-left: 4px solid #27ae60;
        }
        
        .reference-box p {
            margin: 5px 0;
            font-size: 14px;
        }
        
        .reference-box strong {
            color: #2c3e50;
            display: inline-block;
            width: 120px;
        }
        
        .remarks-box {
            margin-top: 30px;
            padding: 15px;
            background-color: #f8f9fa;
            border: 1px dashed #bdc3c7;
        }
        
        .remarks-box h3 {
            font-size: 16px;
            color: #2c3e50;
            text-transform: uppercase;
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .remarks-box p {
            margin: 5px 0;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <div class="invoice-header">
            <div class="invoice-graphic"></div>
            
            <div class="invoice-company">
                <h1><?= htmlspecialchars($company['name'] ?? 'COMPANY NAME') ?></h1>
            </div>
            
            <div class="invoice-title">
                <h2>DELIVERY NOTE</h2>
                <p><?= htmlspecialchars($document['document_number'] ?? 'DEL-0001') ?></p>
            </div>
        </div>
        
        <div class="invoice-details">
            <div class="invoice-details-left">
                <h3>DELIVERED FROM:</h3>
                <p><?= htmlspecialchars($company['name'] ?? '') ?></p>
                <p><?= htmlspecialchars($company['address'] ?? '') ?></p>
                <p>Phone: <?= htmlspecialchars($company['phone'] ?? '') ?></p>
                <p>Email: <?= htmlspecialchars($company['email'] ?? '') ?></p>
            </div>
            
            <div class="invoice-details-right">
                <h3>DELIVERED TO:</h3>
                <p><?= htmlspecialchars($client['name'] ?? 'Client Name') ?></p>
                <p><?= htmlspecialchars($client['contact_person'] ?? '') ?></p>
                <p><?= htmlspecialchars($client['address'] ?? '') ?></p>
                <p>Phone: <?= htmlspecialchars($client['phone'] ?? '') ?></p>
            </div>
        </div>
        
        <div class="reference-box">
            <p><strong>Delivery Date:</strong> <?= htmlspecialchars(date('d/m/Y', strtotime($document['issue_date'] ?? 'now'))) ?></p>
            <?php if (!empty($document['description'])): ?>
            <p><strong>Reference:</strong> <?= htmlspecialchars($document['description']) ?></p>
            <?php endif; ?>
            <p><strong>LPO/Invoice:</strong> <?= htmlspecialchars($document['notes'] ?? 'N/A') ?></p>
        </div>
        
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>DESCRIPTION</th>
                    <th>QUANTITY DELIVERED</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($document_items)): ?>
                    <?php foreach ($document_items as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['description']) ?></td>
                            <td><?= $item['quantity'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td>Sample Product</td>
                        <td>1</td>
                    </tr>
                    <tr>
                        <td>Another Item</td>
                        <td>2</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        
        <div class="remarks-box">
            <h3>REMARKS</h3>
            <p><?= nl2br(htmlspecialchars($document['terms_conditions'] ?? 'All items delivered in good condition.')) ?></p>
        </div>
        
        <div class="invoice-signature">
            <div class="signature-box">
                <p>Delivering Agent</p>
                <p>Name: ________________________</p>
                <p>Signature: ___________________</p>
                <p>Date: ________________________</p>
            </div>
            <div class="signature-box">
                <p>Receiving Party</p>
                <p>Name: ________________________</p>
                <p>Signature: ___________________</p>
                <p>Date: ________________________</p>
            </div>
        </div>
        
        <div class="invoice-footer">
            <p>
                <?= htmlspecialchars($company['address'] ?? '123 Business Street, City - Phone: 123-456-7890') ?><br>
                <?= htmlspecialchars($company['email'] ?? 'info@company.com') ?> | <?= htmlspecialchars($company['website'] ?? 'www.company.com') ?>
            </p>
        </div>
        
        <div class="invoice-graphic-bottom"></div>
    </div>
</body>
</html>
