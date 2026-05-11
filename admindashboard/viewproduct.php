<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View-Products</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
    *{margin:0;padding:0;box-sizing:border-box;}
    :root{
        --sidebar-w:260px;--bg:#f0f4f8;--white:#fff;--border:#e2e8f0;
        --text:#0f172a;--muted:#64748b;--hint:#94a3b8;--accent:#4f8ef7;
        --radius:14px;--shadow:0 1px 3px rgba(0,0,0,0.06),0 4px 16px rgba(0,0,0,0.06);
    }
    body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--bg);display:flex;min-height:100vh;color:var(--text);}

    .main{margin-left:var(--sidebar-w);width:calc(100% - var(--sidebar-w));padding:32px 36px;}

    /* Page Header */
    .page-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;}
    .page-head h1{font-size:22px;font-weight:700;display:flex;align-items:center;gap:10px;}
    .page-head h1 i{color:var(--accent);}
    .page-head p{font-size:13px;color:var(--muted);margin-top:4px;display:flex;align-items:center;gap:5px;}
    .page-head p i{font-size:9px;color:var(--hint);}
    .head-btn{display:inline-flex;align-items:center;gap:7px;background:linear-gradient(135deg,#4f8ef7,#2563eb);color:#fff;border-radius:10px;padding:9px 18px;font-size:13px;font-weight:600;text-decoration:none;transition:all .2s;box-shadow:0 4px 12px rgba(79,142,247,0.3);}
    .head-btn:hover{transform:translateY(-2px);box-shadow:0 6px 18px rgba(79,142,247,0.4);}
    .head-btn i{font-size:12px;}

    /* Table Card */
    .table-card{background:var(--white);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden;}

    .toolbar{padding:16px 22px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;}
    .toolbar-title{font-size:14px;font-weight:600;display:flex;align-items:center;gap:8px;}
    .toolbar-title i{color:var(--accent);}
    .toolbar-badge{background:#eff6ff;color:var(--accent);font-size:12px;font-weight:600;padding:4px 12px;border-radius:20px;display:flex;align-items:center;gap:5px;}
    .toolbar-badge i{font-size:10px;}

    table{width:100%;border-collapse:collapse;}

    thead tr{background:#f8fafc;}
    th{padding:12px 18px;font-size:10.5px;font-weight:700;color:var(--hint);text-transform:uppercase;letter-spacing:0.7px;text-align:left;border-bottom:1px solid var(--border);white-space:nowrap;}
    th i{margin-right:5px;font-size:10px;}

    tbody tr{border-bottom:1px solid #f1f5f9;transition:background .15s;}
    tbody tr:last-child{border-bottom:none;}
    tbody tr:hover{background:#f8fafc;}

    td{padding:14px 18px;font-size:13.5px;vertical-align:middle;}

    /* ID badge */
    .id-badge{background:#f1f5f9;color:var(--hint);font-size:11px;padding:3px 9px;border-radius:6px;font-weight:600;display:inline-flex;align-items:center;gap:4px;}
    .id-badge i{font-size:9px;}

    /* Name cell */
    .name-cell{font-weight:600;color:var(--text);}

    /* Price */
    .price-cell{display:inline-flex;align-items:center;gap:5px;background:#f0fdf4;color:#16a34a;font-size:13px;font-weight:700;padding:5px 11px;border-radius:20px;}
    .price-cell i{font-size:11px;}

    /* Stock */
    .stock-cell{display:inline-flex;align-items:center;gap:5px;font-size:13px;font-weight:600;}
    .stock-cell.low{color:#dc2626;}
    .stock-cell.ok{color:#0f172a;}
    .stock-cell i{font-size:11px;}

    /* Description */
    .desc-cell{font-size:12.5px;color:var(--muted);max-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}

    /* Category badge */
    .cat-badge{display:inline-flex;align-items:center;gap:5px;background:#faf5ff;color:#7c3aed;font-size:12px;font-weight:600;padding:5px 11px;border-radius:20px;}
    .cat-badge i{font-size:10px;}

    /* Image */
    .product-img{width:54px;height:54px;border-radius:10px;object-fit:cover;border:1px solid var(--border);display:block;}

    /* Action buttons */
    .btn-edit{display:inline-flex;align-items:center;gap:5px;background:#eff6ff;color:#2563eb;border:1px solid #bfdbfe;padding:7px 13px;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;transition:all .2s;font-family:'Plus Jakarta Sans',sans-serif;cursor:pointer;}
    .btn-edit:hover{background:#2563eb;color:#fff;border-color:#2563eb;}
    .btn-edit i{font-size:11px;}

    .btn-delete{display:inline-flex;align-items:center;gap:5px;background:#fff0f0;color:#dc2626;border:1px solid #fecaca;padding:7px 13px;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;transition:all .2s;font-family:'Plus Jakarta Sans',sans-serif;cursor:pointer;}
    .btn-delete:hover{background:#dc2626;color:#fff;border-color:#dc2626;}
    .btn-delete i{font-size:11px;}
    </style>
</head>
<body>
    <?php include 'sidebar.php' ?>

    <div class="main">

        <div class="page-head">
            <div>
                <h1><i class="fa-solid fa-boxes-stacked"></i> View Products</h1>
                <p><i class="fa-solid fa-circle-info"></i> Browse and manage all products in your catalog</p>
            </div>
            <a href="addproduct.php" class="head-btn">
                <i class="fa-solid fa-circle-plus"></i> Add Product
            </a>
        </div>

        <div class="table-card">
            <div class="toolbar">
                <div class="toolbar-title"><i class="fa-solid fa-table-list"></i> All Products</div>
                <div class="toolbar-badge"><i class="fa-solid fa-boxes-stacked"></i> Product List</div>
            </div>

            <table>
                <tr>
                    <th><i class="fa-solid fa-hashtag"></i>ID</th>
                    <th><i class="fa-solid fa-box"></i>Name</th>
                    <th><i class="fa-solid fa-coins"></i>Price</th>
                    <th><i class="fa-solid fa-cubes"></i>Stock</th>
                    <th><i class="fa-solid fa-align-left"></i>Description</th>
                    <th><i class="fa-solid fa-tags"></i>Category</th>
                    <th><i class="fa-solid fa-image"></i>Image</th>
                    <th colspan="2"><i class="fa-solid fa-gear"></i>Action</th>
                </tr>

<?php 
    include 'conn.php';
    $sql="SELECT * FROM `products` ORDER BY pid desc";
    $result=mysqli_query($conn,$sql);
    while($row=mysqli_fetch_array($result)){
?>
                <tr>
                    <td><span class="id-badge"><i class="fa-solid fa-fingerprint"></i><?php echo $row['pid'] ?></span></td>
                    <td><span class="name-cell"><?php echo $row['pname'] ?></span></td>
                    <td><span class="price-cell"><i class="fa-solid fa-money-bill-wave"></i>Rs. <?php echo $row['pprice'] ?></span></td>
                    <td>
                        <span class="stock-cell <?php echo $row['stock'] < 10 ? 'low' : 'ok'; ?>">
                            <i class="fa-solid <?php echo $row['stock'] < 10 ? 'fa-triangle-exclamation' : 'fa-cubes'; ?>"></i>
                            <?php echo $row['stock'] ?>
                        </span>
                    </td>
                    <td><span class="desc-cell"><?php echo $row['description'] ?></span></td>
                    <td><span class="cat-badge"><i class="fa-solid fa-folder"></i><?php echo $row['pcategory'] ?></span></td>
                    <td><img src="../uploads/<?php echo $row['pimg']; ?>" class="product-img" alt="Product"></td>
                    <td><a href="updatedp.php?pid=<?php echo $row['pid'] ?>"><i style="color: blue;" class="fa fa-edit"></i></a></td>
                </tr>
<?php 
    }
?>
            </table>
        </div>

    </div>
</body>
</html>