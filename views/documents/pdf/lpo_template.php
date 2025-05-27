<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Local Purchase Order - <?= htmlspecialchars($document['document_number']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', Arial, sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
            font-size: 10pt;
            line-height: 1.6;
            background-color: #fff;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 40px;
            position: relative;
        }
        .header {
            margin-bottom: 40px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 20px;
        }
        .company-info {
            width: 50%;
        }
        .document-info {
            width: 45%;
            text-align: right;
        }
        .logo {
            max-width: 180px;
            max-height: 70px;
            margin-bottom: 15px;
            object-fit: contain;
        }
        .document-title {
            font-size: 28pt;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .document-number {
            font-size: 12pt;
            color: #7f8c8d;
            margin-bottom: 20px;
        }
        .status-stamp {
            position: absolute;
            top: 100px;
            right: 40px;
            transform: rotate(-15deg);
            font-size: 48pt;
            font-weight: 700;
            color: rgba(231, 76, 60, 0.2);
            text-transform: uppercase;
            border: 10px solid rgba(231, 76, 60, 0.2);
            padding: 10px 20px;
            border-radius: 10px;
            z-index: 100;
        }
        .client-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
        }
        .client-info, .shipping-info {
            width: 48%;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 5px;
        }
        h3 {
            font-size: 12pt;
            font-weight: 700;
            color: #2c3e50;
            margin-top: 0;
            margin-bottom: 15px;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 10px;
        }
        .info-table {
            width: 100%;
            margin-bottom: 30px;
        }
        .info-table td {
            padding: 5px 0;
            vertical-align: top;
        }
        .info-table td:first-child {
            font-weight: 700;
            width: 40%;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th {
            background-color: #f2f2f2;
            font-weight: 700;
            text-align: left;
            padding: 10px;
            border-bottom: 2px solid #ddd;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        .items-table th, .items-table td {
            text-align: left;
        }
        .items-table th:nth-child(3), 
        .items-table td:nth-child(3), 
        .items-table th:nth-child(4), 
        .items-table td:nth-child(4), 
        .items-table th:nth-child(5), 
        .items-table td:nth-child(5) {
            text-align: right;
        }
        .totals-table {
            width: 350px;
            margin-left: auto;
            margin-bottom: 40px;
        }
        .totals-table td {
            padding: 5px 10px;
        }
        .totals-table td:first-child {
            text-align: left;
        }
        .totals-table td:last-child {
            text-align: right;
        }
        .totals-table tr.total-row td {
            font-weight: 700;
            font-size: 12pt;
            border-top: 2px solid #ddd;
            border-bottom: none;
        }
        .notes, .terms {
            margin-bottom: 30px;
        }
        .signature-section {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        .signature-box {
            width: 45%;
        }
        .signature-line {
            border-top: 1px solid #333;
            padding-top: 10px;
            margin-top: 50px;
            font-size: 9pt;
            color: #7f8c8d;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 9pt;
            color: #7f8c8d;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
        .info-box {
            background-color: #f9f9f9;
            border-left: 4px solid #3498db;
            padding: 15px 20px;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if ($document['status'] === 'expired' || $document['status'] === 'cancelled'): ?>
            <div class="status-stamp"><?= strtoupper($document['status']) ?></div>
        <?php endif; ?>
        
        <div class="header">
            <div class="company-info">
                <?php if (!empty($company['logo'])): ?>
                <img src="<?= $company['logo'] ?>" alt="<?= htmlspecialchars($company['name']) ?>" class="logo">
                <?php else: ?>
                <h2><?= htmlspecialchars($company['name']) ?></h2>
                <?php endif; ?>
                <!-- Company address and contact information hidden in LPO as requested -->
            </div>
            <div class="document-info">
                <div class="document-title">Local Purchase Order</div>
                <div class="document-number">LPO #<?= htmlspecialchars($document['document_number']) ?></div>
                <table class="info-table">
                    <tr>
                        <td>Issue Date:</td>
                        <td><?= date('F d, Y', strtotime($document['document_date'])) ?></td>
                    </tr>
                    <tr>
                        <td>Delivery Date:</td>
                        <td><?= date('F d, Y', strtotime($document['due_date'])) ?></td>
                    </tr>
                    <?php if (!empty($document['reference'])): ?>
                    <tr>
                        <td>Reference:</td>
                        <td><?= htmlspecialchars($document['reference']) ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr>
                        <td>Status:</td>
                        <td><?= ucfirst(htmlspecialchars($document['status'])) ?></td>
                    </tr>
                </table>
            </div>
        </div>
        
        <div class="client-section">
            <div class="client-info">
                <h3>Supplier</h3>
                <p>
                    <?php if (!empty($document['to_details'])): ?>
                        <?= nl2br(htmlspecialchars($document['to_details'])) ?>
                    <?php else: ?>
                        <?= htmlspecialchars($client['name']) ?><br>
                        <?= nl2br(htmlspecialchars($client['address'] ?? '')) ?><br>
                        <?php if (!empty($client['phone'])): ?>
                        Phone: <?= htmlspecialchars($client['phone']) ?><br>
                        <?php endif; ?>
                        <?php if (!empty($client['email'])): ?>
                        Email: <?= htmlspecialchars($client['email']) ?>
                        <?php endif; ?>
                    <?php endif; ?>
                </p>
            </div>
            
            <div class="shipping-info">
                <h3>Delivery Location</h3>
                <p>
                    <?php if (!empty($document['ship_to_details'])): ?>
                        <?= nl2br(htmlspecialchars($document['ship_to_details'])) ?>
                    <?php else: ?>
                        <?= htmlspecialchars($company['name']) ?><br>
                        <?= nl2br(htmlspecialchars($company['address'] ?? '')) ?>
                    <?php endif; ?>
                </p>
            </div>
        </div>
        
        <?php if (!empty($document['authorized_by'])): ?>
        <div class="info-box">
            <strong>Authorized By:</strong> <?= htmlspecialchars($document['authorized_by']) ?>
            <?php if (!empty($document['authorized_date'])): ?>
            on <?= date('F d, Y', strtotime($document['authorized_date'])) ?>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        
        <h3>Ordered Items</h3>
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 5%">#</th>
                    <th style="width: 45%">Description</th>
                    <th style="width: 15%">Qty</th>
                    <th style="width: 15%">Unit Price</th>
                    <th style="width: 20%">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $index => $item): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= nl2br(htmlspecialchars($item['description'])) ?></td>
                    <td><?= number_format($item['quantity'], 2) ?></td>
                    <td>KES <?= number_format($item['unit_price'], 2) ?></td>
                    <td>KES <?= number_format($item['amount'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <table class="totals-table">
            <tr>
                <td>Subtotal:</td>
                <td>KES <?= number_format($document['subtotal'], 2) ?></td>
            </tr>
            <?php if (!empty($document['discount_amount']) && $document['discount_amount'] > 0): ?>
            <tr>
                <td>Discount:</td>
                <td>KES <?= number_format($document['discount_amount'], 2) ?></td>
            </tr>
            <?php endif; ?>
            <?php if (!empty($document['tax_amount']) && $document['tax_amount'] > 0): ?>
            <tr>
                <td>Tax:</td>
                <td>KES <?= number_format($document['tax_amount'], 2) ?></td>
            </tr>
            <?php endif; ?>
            <tr class="total-row">
                <td>Total:</td>
                <td>KES <?= number_format($document['total_amount'], 2) ?></td>
            </tr>
        </table>
        
        <?php if (!empty($document['notes'])): ?>
        <div class="notes">
            <h3>Notes</h3>
            <p><?= nl2br(htmlspecialchars($document['notes'])) ?></p>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($document['terms_conditions'])): ?>
        <div class="terms">
            <h3>Terms & Conditions</h3>
            <p><?= nl2br(htmlspecialchars($document['terms_conditions'])) ?></p>
        </div>
        <?php endif; ?>
        
        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-line">Authorized Signature</div>
            </div>
            <div class="signature-box">
                <div class="signature-line">Date</div>
            </div>
        </div>
        
        <div class="footer">
            <p>This is an official purchase order from <?= htmlspecialchars($company['name']) ?>.</p>
            <p>LPO #<?= htmlspecialchars($document['document_number']) ?> | Issued: <?= date('F d, Y', strtotime($document['document_date'])) ?></p>
        </div>
    </div>
</body>
</html>
