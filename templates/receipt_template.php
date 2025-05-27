<?php
/**
 * Receipt Template
 * Used for generating receipt PDFs
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $document['title'] ?? 'Receipt' ?></title>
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
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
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
            color: #e74c3c;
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
        
        .receipt-box {
            margin: 30px 0;
            padding: 30px;
            border: 2px solid #e74c3c;
            border-radius: 5px;
            text-align: center;
        }
        
        .receipt-box h3 {
            font-size: 18px;
            color: #2c3e50;
            margin-bottom: 20px;
        }
        
        .receipt-box .amount {
            font-size: 24px;
            font-weight: 700;
            color: #e74c3c;
            margin: 15px 0;
        }
        
        .receipt-box .amount-words {
            font-size: 16px;
            font-style: italic;
            margin-bottom: 20px;
        }
        
        .payment-method {
            display: inline-block;
            padding: 8px 15px;
            background-color: #f8f9fa;
            border-radius: 20px;
            font-weight: 600;
            color: #2c3e50;
            margin: 10px 0;
        }
        
        .reference-box {
            margin-top: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-left: 4px solid #e74c3c;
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
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            clip-path: polygon(100% 0, 0 100%, 100% 100%);
            z-index: -1;
        }
        
        .balance-info {
            margin-top: 20px;
            font-size: 16px;
            text-align: center;
        }
        
        .balance-info .balance {
            font-weight: 700;
            color: #e74c3c;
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
                <h2>RECEIPT</h2>
                <p><?= htmlspecialchars($document['document_number'] ?? 'RCT-0001') ?></p>
            </div>
        </div>
        
        <div class="invoice-details">
            <div class="invoice-details-left">
                <h3>RECEIVED FROM:</h3>
                <p><?= htmlspecialchars($client['name'] ?? 'Client Name') ?></p>
                <p><?= htmlspecialchars($client['contact_person'] ?? '') ?></p>
                <p><?= htmlspecialchars($client['address'] ?? '') ?></p>
                <p>Phone: <?= htmlspecialchars($client['phone'] ?? '') ?></p>
            </div>
            
            <div class="invoice-details-right">
                <h3>RECEIPT DETAILS:</h3>
                <p>Date of Payment: <?= htmlspecialchars(date('d/m/Y', strtotime($document['issue_date'] ?? 'now'))) ?></p>
                <?php if (!empty($document['description'])): ?>
                <p>Reference: <?= htmlspecialchars($document['description']) ?></p>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="receipt-box">
            <h3>PAYMENT RECEIVED</h3>
            <div class="amount"><?= number_format($document['total_amount'] ?? 0, 2) ?></div>
            <div class="amount-words"><?= htmlspecialchars($document['notes'] ?? 'Amount in words') ?></div>
            <div class="payment-method"><?= htmlspecialchars($document['terms_conditions'] ?? 'Cash / Bank Transfer / M-Pesa') ?></div>
        </div>
        
        <div class="reference-box">
            <p><strong>Invoice/LPO Ref:</strong> <?= htmlspecialchars($document['notes'] ?? 'N/A') ?></p>
            
            <?php
            // Calculate balance (if any)
            $balance = 0;
            if (!empty($document['subtotal']) && !empty($document['total_amount'])) {
                $balance = $document['subtotal'] - $document['total_amount'];
            }
            ?>
            
            <?php if ($balance > 0): ?>
            <div class="balance-info">
                <p>Balance Due: <span class="balance"><?= number_format($balance, 2) ?></span></p>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="invoice-signature">
            <div class="signature-box">
                <p>Received By</p>
                <p>Name: ________________________</p>
                <p>Signature: ___________________</p>
            </div>
            <div class="signature-box">
                <p>Company Stamp</p>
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
