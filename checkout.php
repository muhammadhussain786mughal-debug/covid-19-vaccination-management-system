<?php

include 'auth.php';
include 'connection.php';

if(isset($_POST['order'])){
    $uid=$_SESSION['uid'];
    $name=$_POST['name'];
    $phone=$_POST['phone'];
    $address=$_POST['address'];
    $email=$_POST['email'];

    $sqltotal="SELECT SUM(subtotal) AS total FROM cart WHERE uid=$uid";
    $resulttotal=mysqli_query($conn,$sqltotal);
    $total=mysqli_fetch_assoc($resulttotal)['total'];

    $sqlorder="INSERT INTO `orders`(`uid`, `oname`, `ophone`, `oaddress`, `oemail`,  `total`) VALUES ('$uid','$name','$phone','$address','$email','$total')";
    if(mysqli_query($conn,$sqlorder)){
        $oid=mysqli_insert_id($conn);
        $sqlcart="SELECT * FROM cart WHERE `uid` = $uid";
        $resultcart=mysqli_query($conn,$sqlcart);
        $row_countcart=mysqli_num_rows($resultcart);
        if($row_countcart){
            while($row=mysqli_fetch_assoc($resultcart)){
                $cart_id=$row['cart_id'];
                $pid=$row['pid'];
                $price=$row['price'];
                $qty=$row['qty'];
                $subtotal=$row['subtotal'];
                $sqlcartinsert="INSERT INTO `order_items`( `pid`, `oid`, `price`, `qty`, `subtotal`) VALUES ('$pid','$oid','$price','$qty','$subtotal')";
                if(mysqli_query($conn,$sqlcartinsert)){
                    $sqldelete="DELETE FROM `cart` WHERE cart_id = $cart_id";
                    $resultdelete=mysqli_query($conn,$sqldelete);
                }
            }
            echo "Successfull";
            header('location:shop.php');
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root{
            --bg:#f4f7fb;--white:#fff;--border:#e2e8f0;
            --accent:#2563eb;--accent-dark:#1d4ed8;
            --accent-light:#eff6ff;--accent-border:#bfdbfe;
            --text:#0f172a;--muted:#64748b;--hint:#94a3b8;
            --input-bg:#f8fafc;--radius:14px;
            --shadow:0 1px 3px rgba(0,0,0,0.06),0 8px 24px rgba(0,0,0,0.06);
        }
        *,*::before,*::after{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:40px 20px;}

        .checkout-wrap{width:100%;max-width:560px;}

        /* HEADER */
        .checkout-header{margin-bottom:32px;}
        .step-label{display:inline-flex;align-items:center;gap:6px;font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--accent);background:var(--accent-light);border:1px solid var(--accent-border);padding:5px 13px;border-radius:20px;margin-bottom:16px;}
        .step-label i{font-size:10px;}
        .checkout-header h1{font-size:clamp(1.7rem,4vw,2.6rem);font-weight:800;letter-spacing:-1px;line-height:1.1;color:var(--text);margin-bottom:10px;}
        .checkout-header p{color:var(--muted);font-size:14px;display:flex;align-items:center;gap:6px;font-weight:400;}
        .checkout-header p i{font-size:12px;color:var(--accent);}

        /* TRUST BADGES */
        .trust-badges{display:flex;gap:10px;margin-bottom:24px;flex-wrap:wrap;}
        .trust-badge{display:inline-flex;align-items:center;gap:6px;background:var(--white);border:1px solid var(--border);border-radius:9px;padding:8px 14px;font-size:12px;font-weight:500;color:var(--muted);}
        .trust-badge i{font-size:12px;}
        .trust-badge.green i{color:#16a34a;}
        .trust-badge.blue i{color:var(--accent);}
        .trust-badge.amber i{color:#d97706;}

        /* CARD */
        .checkout-card{background:var(--white);border:1px solid var(--border);border-radius:18px;padding:34px 30px;box-shadow:var(--shadow);}

        /* SECTION TITLE */
        .form-section-title{display:flex;align-items:center;gap:8px;font-size:10.5px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;color:var(--hint);margin-bottom:20px;}
        .form-section-title i{font-size:11px;color:var(--accent);}
        .form-section-title::after{content:'';flex:1;height:1px;background:var(--border);margin-left:8px;}

        .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px;}
        .form-group{display:flex;flex-direction:column;gap:7px;}
        .form-group.full{grid-column:1 / -1;}

        label{display:flex;align-items:center;gap:5px;font-size:11.5px;font-weight:600;letter-spacing:0.5px;color:var(--muted);text-transform:uppercase;}
        label i{font-size:10px;color:var(--accent);}

        .input-wrap{position:relative;}
        .input-wrap .ico{position:absolute;left:13px;top:50%;transform:translateY(-50%);font-size:13px;color:var(--hint);pointer-events:none;}

        input[type="text"],input[type="email"]{
            width:100%;padding:12px 13px 12px 38px;
            background:var(--input-bg);
            border:1.5px solid var(--border);
            border-radius:10px;
            color:var(--text);
            font-family:'Inter',sans-serif;
            font-size:14px;font-weight:400;
            transition:border-color .2s,box-shadow .2s;
            outline:none;
        }
        input::placeholder{color:var(--hint);opacity:0.8;}
        input:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(37,99,235,0.1);}

        .divider{height:1px;background:var(--border);margin:24px 0;}

        input[type="submit"]{
            width:100%;padding:15px;
            background:var(--accent);color:#fff;
            font-family:'Inter',sans-serif;
            font-weight:700;font-size:15px;
            border:none;border-radius:10px;
            cursor:pointer;
            transition:all .2s ease;
            letter-spacing:0.2px;
        }
        input[type="submit"]:hover{background:var(--accent-dark);transform:translateY(-2px);box-shadow:0 12px 32px rgba(37,99,235,0.28);}
        input[type="submit"]:active{transform:translateY(0);}

        /* FOOTER TRUST */
        .trust-row{display:flex;align-items:center;justify-content:center;gap:20px;margin-top:20px;color:var(--hint);font-size:12px;flex-wrap:wrap;}
        .trust-row span{display:flex;align-items:center;gap:5px;font-weight:500;}
        .trust-row .green{color:#16a34a;}
        .trust-row .blue{color:var(--accent);}

        @media(max-width:480px){.form-grid{grid-template-columns:1fr;}.checkout-card{padding:24px 18px;}.trust-badges{display:none;}}
    </style>
</head>
<body>

    <div class="checkout-wrap">
        <a href="cart.php"><input type="submit" width="30px" value="⬅Back">
</a>

        <div class="checkout-header">
            <div class="step-label"><i class="fa-solid fa-circle-check"></i> Step 2 of 2</div>
            <h1>Complete Your Order</h1>
            <p><i class="fa-solid fa-truck-fast"></i> Fill in your delivery details below.</p>
        </div>

        <div class="trust-badges">
            <div class="trust-badge green"><i class="fa-solid fa-shield-halved"></i> Secure Checkout</div>
            <div class="trust-badge blue"><i class="fa-solid fa-truck-fast"></i> Fast Delivery</div>
            <div class="trust-badge amber"><i class="fa-solid fa-rotate-left"></i> Easy Returns</div>
        </div>

        <div class="checkout-card">
            <form action="" method="post">

                <div class="form-section-title"><i class="fa-solid fa-user"></i> Personal Details</div>

                <div class="form-grid">
                    <div class="form-group full">
                        <label><i class="fa-solid fa-user"></i> Full Name</label>
                        <div class="input-wrap">
                            <i class="ico fa-solid fa-user"></i>
                            <input type="text" name="name" id="name" placeholder="John Doe" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label><i class="fa-solid fa-phone"></i> Phone</label>
                        <div class="input-wrap">
                            <i class="ico fa-solid fa-phone"></i>
                            <input type="text" name="phone" id="phone" placeholder="+92 300 0000000" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label><i class="fa-solid fa-envelope"></i> Email</label>
                        <div class="input-wrap">
                            <i class="ico fa-solid fa-envelope"></i>
                            <input type="email" name="email" id="email" placeholder="you@example.com" required>
                        </div>
                    </div>
                    <div class="form-group full">
                        <label><i class="fa-solid fa-location-dot"></i> Delivery Address</label>
                        <div class="input-wrap">
                            <i class="ico fa-solid fa-location-dot"></i>
                            <input type="text" name="address" id="address" placeholder="Street, City, Province" required>
                        </div>
                    </div>
                </div>

                <div class="divider"></div>

                <input type="submit" name="order" value="✓  Finish & Place Order">
            </form>
        </div>

        <div class="trust-row">
            <span><i class="fa-solid fa-lock green"></i> SSL Secured</span>
            <span><i class="fa-solid fa-envelope blue"></i> Confirmation via email</span>
        </div>

    </div>
</body>
</html>
