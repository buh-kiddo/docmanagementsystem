<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - <?= htmlspecialchars($document['document_number']) ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
            font-size: 12pt;
        }
        .header {
            margin-bottom: 30px;
        }
        .company-info {
            float: left;
            width: 50%;
        }
        .document-info {
            float: right;
            width: 50%;
            text-align: right;
        }
        .client-info {
            margin-bottom: 30px;
        }
        .document-title {
            text-align: center;
            margin: 20px 0;
            font-size: 24pt;
            font-weight: bold;
            color: #8e44ad;
        }
        .document-number {
            text-align: center;
            margin-bottom: 30px;
            font-size: 14pt;
            color: #7f8c8d;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #8e44ad;
            color: white;
        }
        .text-right {
            text-align: right;
        }
        .totals {
            width: 40%;
            float: right;
            margin-bottom: 30px;
        }
        .totals table {
            width: 100%;
        }
        .totals table th {
            background-color: #2c3e50;
        }
        .footer {
            margin-top: 50px;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        .notes, .terms {
            margin-bottom: 20px;
        }
        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }
        .logo {
            max-height: 100px;
            max-width: 200px;
        }
        .payment-info {
            margin-top: 30px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
        .status-stamp {
            position: absolute;
            top: 200px;
            right: 50px;
            transform: rotate(-15deg);
            font-size: 48pt;
            color: rgba(142, 68, 173, 0.5);
            border: 10px solid rgba(142, 68, 173, 0.5);
            padding: 10px;
            border-radius: 10px;
            text-transform: uppercase;
            font-weight: bold;
        }
        .receipt-box {
            border: 2px solid #8e44ad;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 5px;
        }
        .thank-you {
            text-align: center;
            font-size: 18pt;
            color: #8e44ad;
            margin: 30px 0;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="status-stamp">PAID</div>
    
    <div class="header clearfix">
        <div class="company-info">
            <h2><?= htmlspecialchars($company['name']) ?></h2>
            <p>
                <?= nl2br(htmlspecialchars($company['address'] ?? '')) ?><br>
                <?= htmlspecialchars($company['phone'] ?? '') ?><br>
                <?= htmlspecialchars($company['email'] ?? '') ?>
            </p>
        </div>
        <div class="document-info">
            <?php if (!empty($company['logo'])): ?>
                <img src="<?= $company['logo'] ?>" alt="Company Logo" class="logo">
            <?php endif; ?>
            <p>
                <strong>Receipt Date:</strong> <?= date('F d, Y', strtotime($document['issue_date'])) ?><br>
                <strong>Receipt #:</strong> <?= htmlspecialchars($document['document_number']) ?>
            </p>
        </div>
    </div>
    
    <div class="document-title">
        RECEIPT
    </div>
    
    <?php if (!empty($document['title'])): ?>
        <div class="document-number">
            <?= htmlspecialchars($document['title']) ?>
        </div>
    <?php endif; ?>
    
    <div class="receipt-box">
        <p>
            <strong>Received from:</strong> <?= htmlspecialchars($client['name']) ?><br>
            <strong>Amount:</strong> <?= number_format($document['total_amount'], 2) ?><br>
            <strong>Date:</strong> <?= date('F d, Y', strtotime($document['issue_date'])) ?><br>
            <strong>Payment Method:</strong> <?= htmlspecialchars($document['payment_method'] ?? 'Bank Transfer') ?><br>
            <?php if (!empty($document['reference_number'])): ?>
                <strong>Reference Number:</strong> <?= htmlspecialchars($document['reference_number']) ?><br>
            <?php endif; ?>
            <strong>For:</strong> <?= htmlspecialchars($document['description'] ?? 'Payment for services rendered') ?>
        </p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Description</th>
                <th class="text-right">Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $index => $item): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= nl2br(htmlspecialchars($item['description'])) ?></td>
                    <td class="text-right"><?= number_format($item['amount'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <div class="totals">
        <table>
            <tr>
                <td><strong>Subtotal:</strong></td>
                <td class="text-right"><?= number_format($document['subtotal'], 2) ?></td>
            </tr>
            <?php if ($document['discount_amount'] > 0): ?>
                <tr>
                    <td><strong>Discount:</strong></td>
                    <td class="text-right"><?= number_format($document['discount_amount'], 2) ?></td>
                </tr>
            <?php endif; ?>
            <?php if ($document['tax_amount'] > 0): ?>
                <tr>
                    <td><strong>Tax:</strong></td>
                    <td class="text-right"><?= number_format($document['tax_amount'], 2) ?></td>
                </tr>
            <?php endif; ?>
            <tr>
                <td><strong>Total Received:</strong></td>
                <td class="text-right"><strong><?= number_format($document['total_amount'], 2) ?></strong></td>
            </tr>
        </table>
    </div>
    
    <div class="clearfix"></div>
    
    <div class="thank-you">
        Thank You For Your Business!
    </div>
    
    <div class="footer">
        <?php if (!empty($document['notes'])): ?>
            <div class="notes">
                <h3>Notes:</h3>
                <p><?= nl2br(htmlspecialchars($document['notes'])) ?></p>
            </div>
        <?php endif; ?>
        
        <div style="margin-top: 50px; border-top: 1px solid #333; padding-top: 10px;">
            <p style="text-align: center;">Authorized Signature</p>
        </div>
    </div>
</body>
</html>
