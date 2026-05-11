<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Status Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* ... Aapka baqi saara CSS purana wala hi hai ... */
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

        .page-head p i {
            font-size: 10px;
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

        .act-badge {
            background: #faf5ff;
            color: #7c3aed;
            font-size: 12px;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead tr {
            background: #f8fafc;
        }

        th {
            padding: 14px 20px;
            font-size: 10.5px;
            font-weight: 600;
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
            padding: 14px 20px;
            font-size: 13.5px;
            vertical-align: middle;
        }

        /* Naye Styles Icons ke liye */
        .status-pill {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .pending {
            background: #fff7ed;
            color: #c2410c;
        }

        .delivered {
            background: #f0fdf4;
            color: #15803d;
        }

        .action-btn {
            padding: 6px;
            border-radius: 6px;
            border: 1px solid var(--border);
            background: #fff;
            cursor: pointer;
            color: var(--muted);
        }

        .action-btn.edit:hover {
            color: var(--accent);
            border-color: var(--accent);
        }

        .action-btn.delete:hover {
            color: #ef4444;
            border-color: #ef4444;
        }

        .msg-text {
            color: var(--muted);
            font-style: italic;
            font-size: 12.5px;
        }
    </style>
</head>

<body>
    <?php include 'sidebar.php' ?>
    <div class="main">
        <div class="page-head">
            <div>
                <h1><i class="fa-solid fa-envelope-open-text"></i> Order Notifications</h1>
                <p><i class="fa-solid fa-clock-rotate-left"></i> History of all status messages sent to users</p>
            </div>
        </div>

        <div class="table-card">
            <div class="toolbar">
                <div class="act-badge"><i class="fa-solid fa-database"></i> Live Database Records</div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th><i class="fa-solid fa-hashtag"></i> ID</th>
                        <th><i class="fa-solid fa-fingerprint"></i> UID</th>
                        <th><i class="fa-solid fa-user"></i> Customer</th>
                        <th><i class="fa-solid fa-box-archive"></i> Item</th>
                        <th><i class="fa-solid fa-at"></i> Email</th>
                        <th><i class="fa-solid fa-signal"></i> Status</th>
                        <th><i class="fa-solid fa-comment-dots"></i> Message Preview</th>
                        <th style="text-align:center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include 'conn.php';
                    $sql = "SELECT * FROM `orderstatus` ORDER BY id DESC";
                    $result = mysqli_query($conn, $sql);
                    while ($row = mysqli_fetch_array($result)) {
                    ?>
                        <tr>
                            <td><span class="id-badge">#<?php echo $row['id'] ?></span></td>
                            <td><strong><?php echo $row['user_id'] ?></strong></td>
                            <td>
                                <div style="display:flex; align-items:center; gap:10px;">
                                    <div style="width:30px; height:30px; border-radius:50%; background:#e0e7ff; color:#4338ca; display:flex; align-items:center; justify-content:center; font-size:10px; font-weight:bold;">
                                        <?php echo strtoupper(substr($row['username'], 0, 1)); ?>
                                    </div>
                                    <?php echo $row['username'] ?>
                                </div>
                            </td>
                            <td><i class="fa-solid fa-cart-shopping" style="font-size:11px; color:var(--hint);"></i> <?php echo $row['Itemname'] ?></td>
                            <td><code style="color:var(--accent); font-size:12px;"><?php echo $row['useremail'] ?></code></td>
                            <td>
                                <span class="status-pill <?php echo (strtolower($row['orderstatus']) == 'delivered') ? 'delivered' : 'pending'; ?>">
                                    <i class="fa-solid fa-circle" style="font-size:7px; margin-right:5px;"></i>
                                    <?php echo $row['orderstatus'] ?>
                                </span>
                            </td>
                            <td class="msg-text">"<?php echo (strlen($row['Message']) > 30) ? substr($row['Message'], 0, 30) . '...' : $row['Message']; ?>"</td>
                            <td style="text-align:center;">
                                <a href="updatedm.php?id=<?php echo $row['id']; ?>" class="action-btn edit" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>

                                <a href="deletem.php?id=<?php echo $row['id']; ?>"
                                    class="action-btn delete"
                                    title="Delete"
                                    onclick="return confirm('Can you delete this message')">
                                    <i class="fa-solid fa-trash-can"></i>
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>