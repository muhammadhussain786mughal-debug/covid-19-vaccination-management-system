<?php
session_start();
include 'auth.php';
include 'connection.php';

$sql="SELECT * FROM products INNER JOIN categories ON products.pcategory=categories.cid";
$result=mysqli_query($conn,$sql);
$row_count=mysqli_num_rows($result);

if(isset($_POST['add'])){
    $uid=$_SESSION['uid'];
    $pid=$_POST['pid'];
    $price=$_POST['price'];
    $qty=$_POST['qty'];

    $subtotal=$price * $qty;

    $sql_insert="INSERT INTO `cart`( `pid`, `uid`, `price`, `qty`, `subtotal`) 
    VALUES ('$pid','$uid','$price','$qty','$subtotal') ";

    $resultinsert=mysqli_query($conn,$sql_insert);
    header('location:shop.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shop</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
:root{
    --bg:#f4f7fb;
    --white:#ffffff;
    --border:#e2e8f0;
    --accent:#2563eb;
    --accent-dark:#1d4ed8;
    --accent-light:#eff6ff;
    --accent-border:#bfdbfe;
    --text:#0f172a;
    --muted:#64748b;
    --hint:#94a3b8;
    --radius:14px;
    --shadow:0 1px 3px rgba(0,0,0,0.06),0 8px 24px rgba(0,0,0,0.06);
    --shadow-hover:0 4px 16px rgba(37,99,235,0.12),0 20px 40px rgba(0,0,0,0.1);
}

*,*::before,*::after{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;}

/* SECTION */
.shop-section{padding:52px 60px 72px;}

.section-head{
    display:flex;align-items:flex-end;
    justify-content:space-between;
    margin-bottom:32px;
    flex-wrap:wrap;
    gap:16px;
}

.section-head h2{
    font-size:22px;
    font-weight:700;
    color:var(--text);
}

.section-head h2 span{color:var(--accent);}

.section-sub{
    font-size:13px;
    color:var(--hint);
    margin-top:4px;
}

/* GRID */
.main{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:22px;
}

/* CARD */
.items{
    background:var(--white);
    border:1px solid var(--border);
    border-radius:var(--radius);
    overflow:hidden;
    box-shadow:var(--shadow);
    transition:.3s;
    display:flex;
    flex-direction:column;
}

.items:hover{
    transform:translateY(-5px);
    box-shadow:var(--shadow-hover);
    border-color:var(--accent-border);
}

/* IMAGE */
.img-wrap{
    height:200px;
    position:relative;
    overflow:hidden;
}

.pimage{
    width:100%;
    height:100%;
    object-fit:cover;
}

/* BADGES */
.category-badge{
    position:absolute;
    top:10px;left:10px;
    background:var(--accent-light);
    color:var(--accent);
    padding:4px 10px;
    font-size:10px;
    border-radius:20px;
}

.stock-badge{
    position:absolute;
    top:10px;right:10px;
    background:#f0fdf4;
    color:#16a34a;
    padding:4px 10px;
    font-size:10px;
    border-radius:20px;
}

/* BODY */
.card-body{padding:18px;}
.pname{font-size:15px;font-weight:700;margin-bottom:6px;}
.description{font-size:12px;color:var(--muted);margin-bottom:10px;}
.pprice{font-size:18px;font-weight:800;color:var(--accent);}

/* FORM */
.card-form{padding:0 18px 18px;}
.qty-row{display:flex;align-items:center;gap:10px;margin-bottom:10px;}

input[type="number"]{
    width:60px;
    padding:6px;
    border:1px solid var(--border);
    border-radius:8px;
    text-align:center;
}

.btn{
    width:100%;
    padding:10px;
    background:var(--accent);
    color:#fff;
    border:none;
    border-radius:10px;
    cursor:pointer;
}

.btn:hover{
    background:var(--accent-dark);
}

/* RESPONSIVE */

/* Desktop */
@media (max-width: 1200px){
    .main{
        grid-template-columns: repeat(3, 1fr);
    }
}

/* Tablet */
@media (max-width: 992px){
    .main{
        grid-template-columns: repeat(2, 1fr);
    }
}

/* Mobile */
@media (max-width: 576px){
    .main{
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<?php include 'navbar.php'; ?>

<!-- SHOP -->
<div class="shop-section">

    <div class="section-head">
        <div>
            <h2>Our <span>Products</span></h2>
            <div class="section-sub">Browse and add items to your cart</div>
        </div>
    </div>

    <div class="main">

    <?php
    if($row_count > 0){
        while($row = mysqli_fetch_assoc($result)){
    ?>

    <div class="items">

        <div class="img-wrap">
            <img src="uploads/<?php echo $row['pimg'] ?>" class="pimage">
            <span class="category-badge"><?php echo $row['pcategory'] ?></span>
            <span class="stock-badge">In Stock</span>
        </div>

        <div class="card-body">
            <h3 class="pname"><?php echo $row['pname'] ?></h3>
            <p class="description"><?php echo $row['description'] ?></p>
            <div class="pprice">Rs. <?php echo number_format($row['pprice']) ?></div>
        </div>

        <div class="card-form">
            <form method="post">
                <input type="hidden" name="pid" value="<?php echo $row['pid'] ?>">
                <input type="hidden" name="price" value="<?php echo $row['pprice'] ?>">

                <div class="qty-row">
                    <label>Qty</label>
                    <input type="number" name="qty" value="1" min="1">
                </div>

                <button class="btn" name="add">Add to Cart →</button>
            </form>
        </div>

    </div>

    <?php } } ?>

    </div>
</div>

</body>
</html>