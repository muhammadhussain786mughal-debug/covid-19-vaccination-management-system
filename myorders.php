<?php include 'auth.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders | Medicure</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { background-color: #f8fafc; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        
        .order-container {
            margin: 120px auto;
            width: 95%;
            max-width: 1100px;
            background-color: #ffffff;
            border-radius: 16px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .table-header {
            padding: 24px;
            border-bottom: 1px solid #f1f5f9;
            background: #fff;
        }

        .table-header h2 { margin: 0; font-size: 20px; color: #1e293b; display: flex; align-items: center; gap: 10px; }
        .table-header h2 i { color: #0069E3; }

        .medicure-table { width: 100%; border-collapse: collapse; text-align: left; }
        .medicure-table thead { background-color: #f8fafc; }
        .medicure-table th { 
            padding: 16px 24px; 
            font-size: 12px; 
            font-weight: 600; 
            text-transform: uppercase; 
            letter-spacing: 0.05em; 
            color: #64748b;
            border-bottom: 2px solid #edf2f7;
        }
        
        .medicure-table td { padding: 20px 24px; border-bottom: 1px solid #f1f5f9; color: #334155; font-size: 14px; }
        .medicure-table tr:last-child td { border-bottom: none; }
        .medicure-table tr:hover { background-color: #fcfcfd; }

        /* Icon Styles */
        .item-name { font-weight: 600; color: #1e293b; display: flex; align-items: center; gap: 8px; }
        .email-text { color: #64748b; font-size: 13px; }

        /* Dynamic Status Badges */
        .status { 
            padding: 5px 12px; 
            border-radius: 6px; 
            font-size: 11px; 
            font-weight: 700; 
            display: inline-flex; 
            align-items: center; 
            gap: 5px;
            text-transform: capitalize; 
        }
        
        /* Status Colors logic based on text */
        .pending { background-color: #fef3c7; color: #92400e; }
        .on-the-way { background-color: #e0e7ff; color: #3730a3; }
        .delivered { background-color: #dcfce7; color: #166534; }
        .cancelled { background-color: #fee2e2; color: #991b1b; }

        .msg-box { max-width: 250px; font-size: 13px; color: #64748b; line-height: 1.5; }

        @media screen and (max-width: 768px) {
            .order-container { margin: 80px auto; border-radius: 0; width: 100%; }
            .medicure-table thead { display: none; }
            .medicure-table tr { display: block; padding: 15px; border-bottom: 8px solid #f1f5f9; }
            .medicure-table td { 
                display: flex; 
                justify-content: space-between; 
                padding: 10px 5px; 
                text-align: right; 
                border-bottom: 1px solid #f8fafc; 
            }
            .medicure-table td::before { content: attr(data-label); font-weight: 700; color: #64748b; text-align: left; }
            .msg-box { max-width: 100%; }
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="order-container">
    <div class="table-header">
        <h2><i class="fa-solid fa-box-open"></i> Your Order History</h2>
    </div>
    <table class="medicure-table">
        <thead>
            <tr>
                <th>Customer</th>
                <th>Order Items</th>
                <th>Email Address</th>
                <th>Status</th>
                <th>Admin Message</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include 'connection.php';
            if(isset($_SESSION['uid'])){
                $logged_user_id = $_SESSION['uid'];
                $sql = "SELECT * FROM `orderstatus` WHERE `user_id` = '$logged_user_id' ORDER BY id DESC";
                $result = mysqli_query($conn, $sql);

                if(mysqli_num_rows($result) > 0){
                    while($row = mysqli_fetch_assoc($result)){
                        // Status class generator
                        $status_raw = strtolower($row['orderstatus']);
                        $status_class = str_replace(' ', '-', $status_raw);
                        
                        // Icon mapping
                        $icon = "fa-clock";
                        if($status_class == 'delivered') $icon = "fa-circle-check";
                        if($status_class == 'cancelled') $icon = "fa-circle-xmark";
                        if($status_class == 'on-the-way') $icon = "fa-truck-fast";
            ?>
            <tr>
                <td data-label="Customer"><strong><?php echo $row['username']; ?></strong></td>
                <td data-label="Order Items">
                    <div class="item-name"><i class="fa-solid fa-pills" style="color:#0069E3"></i> <?php echo $row['Itemname']; ?></div>
                </td>
                <td data-label="Email" class="email-text"><?php echo $row['useremail']; ?></td>
                <td data-label="Status">
                    <span class="status <?php echo $status_class; ?>">
                        <i class="fa-solid <?php echo $icon; ?>"></i>
                        <?php echo $row['orderstatus']; ?>
                    </span>
                </td>
                <td data-label="Message">
                    <div class="msg-box">
                        <i class="fa-solid fa-quote-left" style="font-size:10px; opacity:0.3"></i>
                        <?php echo $row['Message'] ? $row['Message'] : "No updates yet."; ?>
                    </div>
                </td>
            </tr>
            <?php 
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center; padding:50px; color:#94a3b8;'>No orders found.</td></tr>";
                }
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>