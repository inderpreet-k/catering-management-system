<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo isset($documentTitle) ? $documentTitle : 'Invoice'; ?></title>

    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h1 { color: #b22222; margin-bottom: 5px; }

        .header-block {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            height: 80px;
        }

        table { width:100%; border-collapse: collapse; margin-top:20px; }
        th { background: #b22222; color:white; padding:8px; text-align:left; }
        td { padding:8px; border-bottom:1px solid #ddd; }

        .total { text-align:right; font-size:16px; font-weight:bold; margin-top:20px; }
        .meta { margin-top: 10px; margin-bottom: 5px; }
        .small { font-size: 11px; color: #555; }
    </style>
</head>
<body>

<?php
$logoPath = $_SERVER['DOCUMENT_ROOT'] . "/catering_ms/images/logo-transparent-jpg.jpg";
$logoBase64 = "data:image/jpg;base64," . base64_encode(file_get_contents($logoPath));
?>

<div class="header-block">
    <h1 style="font-size:28px; color:#b22222; font-weight:bold; margin:0;">
    CATERING MANAGEMENT SYSTEM
</h1>


    <div style="text-align:right;">
        <h1><?php echo isset($documentTitle) ? $documentTitle : 'Invoice'; ?></h1>

        <div class="small">
            Catering Management System<br>
            Generated on: <?php echo date('Y-m-d H:i'); ?>
        </div>
    </div>
</div>

<div class="meta">
    <p><strong>Customer:</strong> <?php echo htmlspecialchars($booking['fullName']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($booking['email']); ?></p>
    <p><strong>Event:</strong> 
        <?php echo htmlspecialchars($booking['eventDate']) . " at " . htmlspecialchars($booking['eventTime']); ?>
    </p>
    <p><strong>Location:</strong> <?php echo htmlspecialchars($booking['location']); ?></p>
</div>

<table>
    <tr>
        <th>Dish</th>
        <th>Price</th>
        <th>Qty</th>
        <th>Subtotal</th>
    </tr>

    <?php $total = 0; foreach($dishes as $d): 
        $lineTotal = $d['price'] * $d['quantity'];
        $total += $lineTotal;
    ?>
    <tr>
        <td><?php echo htmlspecialchars($d['dishName']); ?></td>
        <td>$<?php echo number_format($d['price'],2); ?></td>
        <td><?php echo (int)$d['quantity']; ?></td>
        <td>$<?php echo number_format($lineTotal,2); ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<p class="total">Total: $<?php echo number_format($total,2); ?></p>

</body>
</html>
