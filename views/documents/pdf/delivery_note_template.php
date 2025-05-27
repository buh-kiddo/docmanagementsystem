<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Note - <?= htmlspecialchars($document['document_number']) ?></title>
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
            color: #3498db;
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
            background-color: #3498db;
            color: white;
        }
        .text-right {
            text-align: right;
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
        .delivery-info {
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
            color: rgba(52, 152, 219, 0.5);
            border: 10px solid rgba(52, 152, 219, 0.5);
            padding: 10px;
            border-radius: 10px;
            text-transform: uppercase;
            font-weight: bold;
        }
        .signatures {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        .signature-box {
            width: 45%;
            border-top: 1px solid #333;
            padding-top: 10px;
            text-align: center;
        }
    </style>
</head>
<body>
    <?php if ($document['status'] === 'delivered'): ?>
        <div class="status-stamp">DELIVERED</div>
    <?php endif; ?>
    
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
                <strong>Delivery Date:</strong> <?= date('F d, Y', strtotime($document['issue_date'])) ?><br>
                <strong>Delivery Note #:</strong> <?= htmlspecialchars($document['document_number']) ?><br>
                <?php if (!empty($document['reference_number'])): ?>
                    <strong>Reference:</strong> <?= htmlspecialchars($document['reference_number']) ?><br>
                <?php endif; ?>
            </p>
        </div>
    </div>
    
    <div class="document-title">
        DELIVERY NOTE
    </div>
    
    <?php if (!empty($document['title'])): ?>
        <div class="document-number">
            <?= htmlspecialchars($document['title']) ?>
        </div>
    <?php endif; ?>
    
    <div class="client-info">
        <h3>Delivered To:</h3>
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
    
    <div class="delivery-info">
        <p>
            <strong>Order Reference:</strong> <?= htmlspecialchars($document['reference_number'] ?? 'N/A') ?><br>
            <strong>Order Date:</strong> <?= !empty($document['order_date']) ? date('F d, Y', strtotime($document['order_date'])) : 'N/A' ?><br>
            <strong>Delivery Method:</strong> <?= htmlspecialchars($document['delivery_method'] ?? 'Standard Delivery') ?>
        </p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Item Description</th>
                <th class="text-right">Quantity</th>
                <th>Unit</th>
                <th>Serial/Batch Number</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $index => $item): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= nl2br(htmlspecialchars($item['description'])) ?></td>
                    <td class="text-right"><?= number_format($item['quantity'], 2) ?></td>
                    <td><?= htmlspecialchars($item['unit'] ?? 'Pcs') ?></td>
                    <td><?= htmlspecialchars($item['serial_number'] ?? '') ?></td>
                    <td><?= htmlspecialchars($item['remarks'] ?? '') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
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
    
    <div class="signatures">
        <div class="signature-box">
            <p>Delivered by</p>
            <p><?= htmlspecialchars($document['first_name'] . ' ' . $document['last_name']) ?></p>
        </div>
        <div class="signature-box">
            <p>Received by</p>
            <p>_______________________________</p>
            <p>Date: _________________________</p>
        </div>
    </div>
</body>
</html>
