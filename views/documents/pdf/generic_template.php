<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($document['document_type_name']) ?> - <?= htmlspecialchars($document['document_number']) ?></title>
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
            font-size: 18pt;
            font-weight: bold;
        }
        .document-number {
            text-align: center;
            margin-bottom: 30px;
            font-size: 14pt;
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
            background-color: #f2f2f2;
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
    </style>
</head>
<body>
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
                <strong>Date:</strong> <?= date('F d, Y', strtotime($document['issue_date'])) ?><br>
                <?php if (!empty($document['due_date'])): ?>
                    <strong>Due Date:</strong> <?= date('F d, Y', strtotime($document['due_date'])) ?><br>
                <?php endif; ?>
                <strong>Document #:</strong> <?= htmlspecialchars($document['document_number']) ?>
            </p>
        </div>
    </div>
    
    <div class="document-title">
        <?= htmlspecialchars($document['document_type_name']) ?>
    </div>
    
    <?php if (!empty($document['title'])): ?>
        <div class="document-number">
            <?= htmlspecialchars($document['title']) ?>
        </div>
    <?php endif; ?>
    
    <div class="client-info">
        <h3>Bill To:</h3>
        <p>
            <strong><?= htmlspecialchars($client['name']) ?></strong><br>
            <?= nl2br(htmlspecialchars($client['address'] ?? '')) ?><br>
            <?= htmlspecialchars($client['phone'] ?? '') ?><br>
            <?= htmlspecialchars($client['email'] ?? '') ?>
        </p>
    </div>
    
    <?php if (!empty($document['description'])): ?>
        <div class="description">
            <?= nl2br(htmlspecialchars($document['description'])) ?>
        </div>
    <?php endif; ?>
    
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Description</th>
                <th class="text-right">Quantity</th>
                <th class="text-right">Unit Price</th>
                <th class="text-right">Tax (%)</th>
                <th class="text-right">Discount (%)</th>
                <th class="text-right">Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $index => $item): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= nl2br(htmlspecialchars($item['description'])) ?></td>
                    <td class="text-right"><?= number_format($item['quantity'], 2) ?></td>
                    <td class="text-right"><?= number_format($item['unit_price'], 2) ?></td>
                    <td class="text-right"><?= number_format($item['tax_rate'], 2) ?>%</td>
                    <td class="text-right"><?= number_format($item['discount_rate'], 2) ?>%</td>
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
                <td><strong>Total:</strong></td>
                <td class="text-right"><strong><?= number_format($document['total_amount'], 2) ?></strong></td>
            </tr>
        </table>
    </div>
    
    <div class="clearfix"></div>
    
    <div class="footer">
        <?php if (!empty($document['notes'])): ?>
            <div class="notes">
                <h3>Notes:</h3>
                <p><?= nl2br(htmlspecialchars($document['notes'])) ?></p>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($document['terms_conditions'])): ?>
            <div class="terms">
                <h3>Terms and Conditions:</h3>
                <p><?= nl2br(htmlspecialchars($document['terms_conditions'])) ?></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
