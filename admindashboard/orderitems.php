<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --sidebar-w: 260px;
            --bg: #f0f4f8;
            --white: #fff;
            --border: #e2e8f0;
            --text: #0f172a;
            --muted: #64748b;
            --hint: #94a3b8;
            --accent: #4f8ef7;
            --radius: 14px;
            --shadow: 0 1px 3px rgba(0, 0, 0, 0.06), 0 4px 16px rgba(0, 0, 0, 0.06);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            display: flex;
            min-height: 100vh;
            color: var(--text);
        }

        .main {
            margin-left: var(--sidebar-w);
            width: calc(100% - var(--sidebar-w));
            padding: 32px 36px;
        }

        /* Responsive Scrollbar Container */
        .table-container {
            width: 100%;
            overflow-x: auto;
            /* Isse scroll bar aayega */
            border-radius: 0 0 var(--radius) var(--radius);
        }

        /* Custom Scrollbar Styling (Optional) */
        .table-container::-webkit-scrollbar {
            height: 8px;
        }

        .table-container::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .table-container::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        .table-container::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .page-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 26px;
        }

        .page-head h1 {
            font-size: 22px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .page-head h1 i {
            color: var(--accent);
        }

        .page-head p {
            font-size: 13px;
            color: var(--muted);
            margin-top: 4px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .table-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .toolbar {
            padding: 16px 22px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .toolbar-title {
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
            /* Force scrollbar on small screens */
        }

        thead tr {
            background: #f8fafc;
        }

        th {
            padding: 14px 20px;
            font-size: 10.5px;
            font-weight: 700;
            color: var(--hint);
            text-transform: uppercase;
            letter-spacing: 0.7px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        tbody tr {
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.15s;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        td {
            padding: 16px 20px;
            font-size: 13.5px;
            vertical-align: middle;
            white-space: nowrap;
        }

        .avatar {
            width: 32px;
            height: 32px;
            background: var(--accent);
            color: white;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 12px;
            margin-right: 8px;
        }

        .status-badge {
            background: #ecfdf5;
            color: #059669;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }
    </style>
</head>

<body>

    <?php include 'sidebar.php' ?>

    <div class="main">
        <div class="page-head">
            <div>
                <h1><i class="fa-solid fa-cart-shopping"></i> Orders Management</h1>
                <p><i class="fa-solid fa-circle-info"></i> Tracking and managing customer orders</p>
            </div>
        </div>

        <div class="table-card">
            <div class="toolbar">
                <div class="toolbar-title"><i class="fa-solid fa-table-list"></i> Recent Orders</div>
                <span class="status-badge"><i class="fa-solid fa-circle-check"></i> System Online</span>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th><i class="fa-solid fa-fingerprint icon-id"></i> Item ID</th>
                            <th><i class="fa-solid fa-box-open icon-user"></i> Product ID</th>
                            <th><i class="fa-solid fa-receipt icon-date"></i> Order ID</th>
                            <th><i class="fa-solid fa-tag icon-money"></i> Price</th>
                            <th><i class="fa-solid fa-layer-group icon-address"></i> Quantity</th>
                            <th><i class="fa-solid fa-wallet icon-money"></i> Subtotal</th>
                        </tr>
                    </thead>
                        <?php 
                        include 'conn.php';
                        $sql='SELECT * FROM `order_items` ORDER BY item_id DESC';
                        $result=mysqli_query($conn,$sql);
                        while($row=mysqli_fetch_array($result)){
                        
                        ?>
                    <tbody>

                        <tr>
                            <td><span class="id-badge">#<?php echo $row['item_id']; ?></span></td>
                            <td><i class="fa-solid fa-barcode" style="color: #64748b; font-size: 11px;"></i> PID-<?php echo $row['pid']; ?></td>
                            <td><i class="fa-solid fa-file-invoice" style="color: #4f8ef7; font-size: 11px;"></i> OID-<?php echo $row['oid']; ?></td>
                            <td class="price-cell">Rs. <?php echo number_format($row['price']); ?></td>
                            <td>
                                <span class="qty-badge"><?php echo $row['qty']; ?></span>
                            </td>
                            <td class="subtotal-cell">Rs. <?php echo number_format($row['subtotal']); ?></td>
                        </tr>
                    </tbody>
                    <?php } ?>
                </table>
            </div>
        </div>
    </div>

</body>

</html>