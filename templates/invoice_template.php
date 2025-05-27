<?php
/**
 * Invoice Template
 * Used for generating invoice PDFs
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $document['title'] ?? 'Invoice' ?></title>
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
            background: linear-gradient(135deg, #9b59b6 0%, #8e44ad 100%);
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
            color: #9b59b6;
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
        
        .invoice-totals {
            margin-top: 30px;
            text-align: right;
        }
        
        .invoice-totals table {
            width: 350px;
            margin-left: auto;
        }
        
        .invoice-totals table td {
            padding: 5px 0;
        }
        
        .invoice-totals table td:last-child {
            text-align: right;
            width: 120px;
        }
        
        .invoice-totals .total-row td {
            font-weight: 700;
            font-size: 16px;
            border-top: 2px solid #2c3e50;
            padding-top: 10px;
        }
        
        .invoice-payment {
            margin-top: 40px;
        }
        
        .invoice-payment h3 {
            font-size: 16px;
            color: #2c3e50;
            text-transform: uppercase;
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .invoice-payment-details {
            display: flex;
            margin-top: 10px;
        }
        
        .invoice-payment-details div {
            margin-right: 40px;
        }
        
        .invoice-payment-details p {
            margin: 5px 0;
            font-size: 14px;
        }
        
        .invoice-payment-details p strong {
            display: inline-block;
            width: 120px;
        }
        
        .invoice-terms {
            margin-top: 40px;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
        
        .invoice-terms h3 {
            font-size: 16px;
            color: #2c3e50;
            text-transform: uppercase;
            margin-bottom: 10px;
            font-weight: 600;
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
            background: linear-gradient(135deg, #9b59b6 0%, #8e44ad 100%);
            clip-path: polygon(100% 0, 0 100%, 100% 100%);
            z-index: -1;
        }
        
        .reference-box {
            margin-top: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-left: 4px solid #9b59b6;
        }
        
        .reference-box p {
            margin: 5px 0;
            font-size: 14px;
        }
        
        .reference-box strong {
            color: #2c3e50;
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
                <h2>INVOICE</h2>
                <p><?= htmlspecialchars($document['document_number'] ?? 'INV-0001') ?></p>
            </div>
        </div>
        
        <div class="invoice-details">
            <div class="invoice-details-left">
                <h3>SELLER:</h3>
                <p><?= htmlspecialchars($company['name'] ?? '') ?></p>
                <p><?= htmlspecialchars($company['address'] ?? '') ?></p>
                <p>Phone: <?= htmlspecialchars($company['phone'] ?? '') ?></p>
                <p>Email: <?= htmlspecialchars($company['email'] ?? '') ?></p>
                <?php if (!empty($company['tax_number'])): ?>
                <p>Tax Number: <?= htmlspecialchars($company['tax_number']) ?></p>
                <?php endif; ?>
            </div>
            
            <div class="invoice-details-right">
                <h3>BILLED TO:</h3>
                <p><?= htmlspecialchars($client['name'] ?? 'Client Name') ?></p>
                <p><?= htmlspecialchars($client['contact_person'] ?? '') ?></p>
                <p><?= htmlspecialchars($client['address'] ?? '') ?></p>
                <p>Phone: <?= htmlspecialchars($client['phone'] ?? '') ?></p>
                <p>Email: <?= htmlspecialchars($client['email'] ?? '') ?></p>
            </div>
        </div>
        
        <div class="invoice-details">
            <div class="invoice-details-left">
                <h3>INVOICE DETAILS:</h3>
                <p>Issue Date: <?= htmlspecialchars(date('d/m/Y', strtotime($document['issue_date'] ?? 'now'))) ?></p>
                <?php if (!empty($document['due_date'])): ?>
                <p>Due Date: <?= htmlspecialchars(date('d/m/Y', strtotime($document['due_date']))) ?></p>
                <?php endif; ?>
            </div>
        </div>
        
        <?php if (!empty($document['description'])): ?>
        <div class="reference-box">
            <p><strong>Reference:</strong> <?= htmlspecialchars($document['description']) ?></p>
        </div>
        <?php endif; ?>
        
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>DESCRIPTION</th>
                    <th>QUANTITY</th>
                    <th>UNIT PRICE</th>
                    <th class="text-right">AMOUNT</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($document_items)): ?>
                    <?php foreach ($document_items as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['description']) ?></td>
                            <td><?= $item['quantity'] ?></td>
                            <td><?= number_format($item['unit_price'], 2) ?></td>
                            <td class="text-right"><?= number_format($item['total'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td>Service 1</td>
                        <td>4</td>
                        <td>$50.00</td>
                        <td class="text-right">$200.00</td>
                    </tr>
                    <tr>
                        <td>Product 1</td>
                        <td>2</td>
                        <td>$50.00</td>
                        <td class="text-right">$100.00</td>
                    </tr>
                    <tr>
                        <td>Design 1</td>
                        <td>5</td>
                        <td>$50.00</td>
                        <td class="text-right">$250.00</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        
        <div class="invoice-totals">
            <table>
                <tr>
                    <td>Sub-Total</td>
                    <td><?= number_format($document['subtotal'] ?? 550.00, 2) ?></td>
                </tr>
                <?php if (!empty($document['tax_amount']) && $document['tax_amount'] > 0): ?>
                <tr>
                    <td>Tax</td>
                    <td><?= number_format($document['tax_amount'], 2) ?></td>
                </tr>
                <?php endif; ?>
                <?php if (!empty($document['discount_amount']) && $document['discount_amount'] > 0): ?>
                <tr>
                    <td>Discount</td>
                    <td><?= number_format($document['discount_amount'], 2) ?></td>
                </tr>
                <?php endif; ?>
                <tr class="total-row">
                    <td>TOTAL</td>
                    <td><?= number_format($document['total_amount'] ?? 550.00, 2) ?></td>
                </tr>
            </table>
        </div>
        
        <div class="invoice-payment">
            <h3>PAYMENT DETAILS</h3>
            <div class="invoice-payment-details">
                <div>
                    <p><strong>Bank</strong> <?= htmlspecialchars($company['bank_name'] ?? 'Bank Name') ?></p>
                    <p><strong>Account Name</strong> <?= htmlspecialchars($company['account_name'] ?? $company['name'] ?? 'Company Account') ?></p>
                    <p><strong>Account Number</strong> <?= htmlspecialchars($company['account_number'] ?? '0000 0000') ?></p>
                </div>
            </div>
        </div>
        
        <div class="invoice-terms">
            <h3>PAYMENT TERMS</h3>
            <div>
                <?= nl2br(htmlspecialchars($document['terms_conditions'] ?? 'Payment due within 30 days of invoice date. Late payments may incur interest charges.')) ?>
            </div>
        </div>
        
        <div class="invoice-signature">
            <div class="signature-box">
                <p>Authorized Signature</p>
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
