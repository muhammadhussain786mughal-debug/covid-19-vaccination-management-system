<?php

include 'auth.php';
include 'connection.php';

$uid=$_SESSION['uid'];
$sql="SELECT * FROM products, cart WHERE cart.pid = products.pid AND cart.uid =$uid";
$result=mysqli_query($conn,$sql);
$row_count=mysqli_num_rows($result);
$totalprice= 0;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root{
            --bg:#f4f7fb;--white:#fff;--border:#e2e8f0;
            --accent:#2563eb;--accent-dark:#1d4ed8;
            --accent-light:#eff6ff;--accent-border:#bfdbfe;
            --text:#0f172a;--muted:#64748b;--hint:#94a3b8;
            --danger:#dc2626;--danger-light:#fff1f2;--danger-border:#fecaca;
            --radius:14px;
            --shadow:0 1px 3px rgba(0,0,0,0.06),0 8px 24px rgba(0,0,0,0.06);
        }
        *,*::before,*::after{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;}

        .page-wrapper{max-width:960px;margin:0 auto;padding:60px 24px 80px;}

        /* HEADER */
        .page-header{display:flex;align-items:center;gap:16px;margin-bottom:36px;flex-wrap:wrap;}
        .page-header h1{font-size:clamp(1.8rem,4vw,2.6rem);font-weight:800;letter-spacing:-1px;color:var(--text);}
        .page-header h1 span{color:var(--accent);}
        .item-count{display:inline-flex;align-items:center;gap:6px;font-size:12px;color:var(--accent);font-weight:600;background:var(--accent-light);border:1px solid var(--accent-border);padding:5px 13px;border-radius:999px;}
        .item-count i{font-size:10px;}

        /* TABLE CARD */
        .cart-table-wrap{background:var(--white);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;box-shadow:var(--shadow);}

        table{width:100%;border-collapse:collapse;}
        thead tr{background:#f8fafc;border-bottom:1px solid var(--border);}
        thead td{font-size:10.5px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;color:var(--hint);padding:14px 22px;white-space:nowrap;}
        thead td i{margin-right:5px;font-size:10px;color:var(--accent);}

        tbody tr{border-bottom:1px solid var(--border);transition:background .15s;}
        tbody tr:last-child{border-bottom:none;}
        tbody tr:hover{background:#f8fafc;}

        tbody td{padding:18px 22px;font-size:14px;color:var(--text);vertical-align:middle;}

        .td-name{display:flex;align-items:center;gap:11px;}
        .td-name-icon{width:38px;height:38px;background:var(--accent-light);border:1px solid var(--accent-border);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:14px;color:var(--accent);flex-shrink:0;}
        .td-name-text{font-weight:600;font-size:14.5px;}

        .td-price{color:var(--muted);font-size:13.5px;display:flex;align-items:center;gap:4px;}
        .td-price i{font-size:10px;color:var(--hint);}

        .td-qty{display:inline-flex;align-items:center;justify-content:center;min-width:34px;height:34px;background:var(--accent-light);border:1px solid var(--accent-border);border-radius:8px;font-weight:700;font-size:13px;color:var(--accent);padding:0 10px;}

        .td-subtotal{font-weight:800;color:var(--accent);font-size:15px;letter-spacing:-0.3px;}

        .remove-btn{display:inline-flex;align-items:center;gap:6px;text-decoration:none;color:var(--danger);font-size:12.5px;font-weight:600;padding:7px 13px;border-radius:8px;border:1px solid var(--danger-border);background:var(--danger-light);transition:all .2s;}
        .remove-btn:hover{background:var(--danger);color:#fff;border-color:var(--danger);}
        .remove-btn i{font-size:11px;}

        /* FOOTER */
        .cart-footer{margin-top:26px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:20px;}
        .total-block{display:flex;flex-direction:column;gap:4px;}
        .total-label{font-size:11px;text-transform:uppercase;letter-spacing:1.5px;color:var(--hint);font-weight:600;display:flex;align-items:center;gap:5px;}
        .total-label i{font-size:10px;color:var(--accent);}
        .total-amount{font-size:clamp(1.8rem,4vw,2.4rem);font-weight:800;color:var(--text);letter-spacing:-1px;line-height:1;}
        .total-amount span{color:var(--accent);}

        .checkout-btn{display:inline-flex;align-items:center;gap:10px;text-decoration:none;background:var(--accent);color:#fff;font-family:'Inter',sans-serif;font-weight:700;font-size:14.5px;padding:14px 34px;border-radius:10px;border:none;cursor:pointer;transition:all .2s;}
        .checkout-btn i{font-size:13px;transition:transform .2s;}
        .checkout-btn:hover{background:var(--accent-dark);transform:translateY(-2px);box-shadow:0 10px 28px rgba(37,99,235,0.28);}
        .checkout-btn:hover i{transform:translateX(3px);}

        /* EMPTY STATE */
        .empty-state{display:flex;flex-direction:column;align-items:center;justify-content:center;padding:90px 24px;text-align:center;gap:14px;}
        .empty-icon-wrap{width:76px;height:76px;background:var(--accent-light);border:1px solid var(--accent-border);border-radius:20px;display:flex;align-items:center;justify-content:center;font-size:30px;color:var(--accent);margin-bottom:6px;}
        .empty-state h2{font-size:1.6rem;font-weight:800;letter-spacing:-0.5px;}
        .empty-state p{color:var(--muted);font-size:14px;}
        .shop-link{margin-top:8px;display:inline-flex;align-items:center;gap:7px;text-decoration:none;background:var(--accent);color:#fff;font-family:'Inter',sans-serif;font-weight:600;font-size:13.5px;padding:11px 22px;border-radius:9px;transition:all .2s;}
        .shop-link:hover{background:var(--accent-dark);}
        .shop-link i{font-size:12px;}

        @media(max-width:600px){
            thead td:nth-child(2),tbody td:nth-child(2){display:none;}
            .cart-footer{flex-direction:column;align-items:flex-start;}
            .checkout-btn{width:100%;justify-content:center;}
            .page-wrapper{padding:36px 16px 60px;}
        }
    </style>
</head>
<body>
    <?php include 'connection.php'; ?>

    <div class="page-wrapper">

        <div class="page-header">
            <a href="shop.php" class="checkout-btn">
                <i class="fa-solid fa-arrow-left"></i>Go to shop
            </a>
            <h1>Your <span>Cart</span></h1>
            <?php if($row_count > 0): ?>
                <span class="item-count"><i class="fa-solid fa-bag-shopping"></i> <?php echo $row_count; ?> item<?php echo $row_count > 1 ? 's' : ''; ?></span>
            <?php endif; ?>
        </div>

        <?php if($row_count > 0): ?>
        <div class="cart-table-wrap">
            <table>
                <thead>
                    <tr>
                        <td><i class="fa-solid fa-box"></i>Product</td>
                        <td><i class="fa-solid fa-coins"></i>Price</td>
                        <td><i class="fa-solid fa-cubes"></i>Qty</td>
                        <td><i class="fa-solid fa-money-bill-wave"></i>Subtotal</td>
                        <td><i class="fa-solid fa-gear"></i>Action</td>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <?php $totalprice += $row['subtotal']; ?>
                        <tr>
                            <td>
                                <div class="td-name">
                                    <div class="td-name-icon"><i class="fa-solid fa-box"></i></div>
                                    <span class="td-name-text"><?php echo $row['pname'] ?></span>
                                </div>
                            </td>
                            <td><span class="td-price"><i class="fa-solid fa-money-bill"></i> Rs. <?php echo $row['pprice'] ?></span></td>
                            <td><span class="td-qty"><?php echo $row['qty'] ?></span></td>
                            <td class="td-subtotal">Rs. <?php echo $row['subtotal'] ?></td>
                            <td><a href="delete.php?cart_id=<?php echo $row['cart_id'] ?>" class="remove-btn"><i class="fa-solid fa-trash-can"></i> Remove</a></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="cart-footer">
            <div class="total-block">
                <div class="total-label"><i class="fa-solid fa-calculator"></i> Total Amount</div>
                <div class="total-amount"><span>Rs. </span><?php echo number_format($totalprice, 0); ?></div>
            </div>
            <a href="checkout.php" class="checkout-btn">
                Proceed to Checkout <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon-wrap"><i class="fa-solid fa-bag-shopping"></i></div>
            <h2>Your cart is empty</h2>
            <p>Looks like you haven't added anything yet.</p>
            <a href="shop.php" class="shop-link"><i class="fa-solid fa-arrow-left"></i> Browse Products</a>
        </div>
        <?php endif; ?>

    </div>
</body>
</html>
