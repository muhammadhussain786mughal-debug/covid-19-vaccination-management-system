<?php

include 'conn.php';
$id=$_GET['pid'];
$sql="SELECT * FROM `products` WHERE pid=$id";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
if (isset($_POST['add'])) {
  $name = $_POST['pname'];
  $category = $_POST['category'];
  $stock = $_POST['stock'];
  $description = $_POST['description'];
  $price = $_POST['price'];
  
  $in = $_FILES['image']['name'];
  $it = $_FILES['image']['tmp_name'];

  // AGAR IMAGE KHOLI HAI TOH NAYI WALI LO, WARNA PURANI RAKHO
  if (!empty($in)) {
      move_uploaded_file($it, '../uploads/' . $in);
  } else {
      $in = $row['pimg']; // Jo database se pehle fetch hui thi
  }

  $sql1 = "UPDATE `products` SET `pname`='$name',`pprice`='$price',`pimg`='$in',`pcategory`='$category',`stock`='$stock',`description`='$description' WHERE pid=$id";
  $result1 = mysqli_query($conn, $sql1);
  
  // ... baqi code same
  move_uploaded_file($it, '../uploads/' . $in);

  if ($result1) {
    echo "<script>alert('Product Updated');</script>";
    header('location:viewproduct.php');
  } else {
    echo "no product add";
  }
}

?>




<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Product</title>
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

    /* ── Main Layout ── */
    .main {
      margin-left: var(--sidebar-w);
      width: calc(100% - var(--sidebar-w));
      padding: 32px 36px;
    }

    /* ── Page Header ── */
    .page-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 28px;
    }

    .ph-left h1 {
      font-size: 22px;
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .ph-left h1 i {
      color: var(--accent);
    }

    .ph-left p {
      font-size: 13px;
      color: var(--muted);
      margin-top: 4px;
      display: flex;
      align-items: center;
      gap: 5px;
    }

    .ph-left p i {
      font-size: 9px;
      color: var(--hint);
    }

    .back-btn {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      background: var(--white);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 9px 16px;
      font-size: 13px;
      color: var(--muted);
      text-decoration: none;
      font-weight: 500;
      transition: all .2s;
    }

    .back-btn:hover {
      background: #f8fafc;
      color: var(--text);
    }

    /* ── Grid ── */
    .form-grid {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 22px;
      align-items: start;
    }

    .col {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    /* ── Cards ── */
    .card {
      background: var(--white);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      overflow: hidden;
    }

    .card-head {
      padding: 16px 22px;
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .chi {
      width: 36px;
      height: 36px;
      border-radius: 9px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 15px;
      flex-shrink: 0;
    }

    .chi.blue {
      background: #eff6ff;
      color: #2563eb;
    }

    .chi.green {
      background: #f0fdf4;
      color: #16a34a;
    }

    .chi.purple {
      background: #faf5ff;
      color: #7c3aed;
    }

    .chi.amber {
      background: #fffbeb;
      color: #d97706;
    }

    .cht {
      font-size: 14px;
      font-weight: 600;
      color: var(--text);
    }

    .chs {
      font-size: 11px;
      color: var(--hint);
      margin-top: 1px;
    }

    .card-body {
      padding: 22px;
    }

    /* ── Form Fields ── */
    .field {
      margin-bottom: 18px;
    }

    .field:last-child {
      margin-bottom: 0;
    }

    .row2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }

    label {
      display: flex;
      align-items: center;
      gap: 6px;
      font-size: 12.5px;
      font-weight: 600;
      color: var(--text);
      margin-bottom: 7px;
    }

    label i {
      font-size: 10px;
      color: var(--hint);
    }

    .inp {
      position: relative;
    }

    .inp .ico {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      font-size: 12px;
      color: var(--hint);
      pointer-events: none;
      z-index: 1;
    }

    .inp .ico.top {
      top: 12px;
      transform: none;
    }

    input[type="text"],
    input[type="number"],
    select,
    textarea {
      width: 100%;
      padding: 10px 13px 10px 36px;
      border: 1.5px solid var(--border);
      border-radius: 9px;
      font-size: 13.5px;
      font-family: 'Plus Jakarta Sans', sans-serif;
      color: var(--text);
      background: #fff;
      outline: none;
      transition: border-color .2s, box-shadow .2s;
      appearance: none;
    }

    textarea {
      padding: 10px 13px 10px 36px;
      min-height: 110px;
      resize: vertical;
      line-height: 1.6;
    }

    select {
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 12px center;
    }

    input:focus,
    select:focus,
    textarea:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(79, 142, 247, 0.12);
    }

    input::placeholder,
    textarea::placeholder {
      color: var(--hint);
    }

    /* ── Image Upload Zone ── */
    .upload-zone {
      border: 2px dashed #d1dde9;
      border-radius: 12px;
      padding: 30px 20px;
      text-align: center;
      cursor: pointer;
      transition: all .2s;
      background: #fafbfc;
      position: relative;
      overflow: hidden;
    }

    .upload-zone:hover {
      border-color: var(--accent);
      background: #f0f7ff;
    }

    .upload-zone input[type="file"] {
      position: absolute;
      inset: 0;
      opacity: 0;
      cursor: pointer;
      width: 100%;
      height: 100%;
    }

    .upload-zone-icon {
      width: 54px;
      height: 54px;
      background: #eff6ff;
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      color: var(--accent);
      margin: 0 auto 13px;
    }

    .upload-zone-title {
      font-size: 14px;
      font-weight: 600;
      color: var(--text);
      margin-bottom: 5px;
    }

    .upload-zone-sub {
      font-size: 12px;
      color: var(--hint);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 5px;
    }

    .upload-types {
      display: flex;
      justify-content: center;
      gap: 6px;
      margin-top: 12px;
    }

    .type-tag {
      background: #f1f5f9;
      color: var(--muted);
      font-size: 11px;
      padding: 3px 8px;
      border-radius: 5px;
      font-weight: 600;
    }

    /* Preview box (shown after pick) */
    .img-preview {
      display: none;
      margin-top: 14px;
      border-radius: 10px;
      overflow: hidden;
      border: 1px solid var(--border);
    }

    .img-preview img {
      width: 100%;
      height: 160px;
      object-fit: cover;
      display: block;
    }

    .img-preview-bar {
      padding: 8px 12px;
      background: #f8fafc;
      border-top: 1px solid var(--border);
      font-size: 12px;
      color: var(--muted);
      display: flex;
      align-items: center;
      gap: 6px;
    }

    /* ── Status Toggle ── */
    .toggle-group {
      display: flex;
      gap: 10px;
    }

    .tog-opt {
      flex: 1;
      border: 1.5px solid var(--border);
      border-radius: 9px;
      padding: 10px 14px;
      display: flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      font-size: 13px;
      font-weight: 500;
      color: var(--muted);
      transition: all .2s;
      user-select: none;
    }

    .tog-opt input {
      display: none;
    }

    .tog-opt:has(input:checked) {
      border-color: var(--accent);
      background: #eff6ff;
      color: #1d4ed8;
    }

    .tog-dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
      background: #d1dde9;
      transition: all .2s;
      flex-shrink: 0;
    }

    .tog-opt:has(input:checked) .tog-dot {
      background: var(--accent);
    }

    /* ── Tip Box ── */
    .tip-box {
      background: #fffbeb;
      border: 1px solid #fde68a;
      border-radius: 10px;
      padding: 14px 16px;
      display: flex;
      gap: 10px;
      align-items: flex-start;
    }

    .tip-box>i {
      color: #d97706;
      font-size: 14px;
      margin-top: 1px;
      flex-shrink: 0;
    }

    .tip-text {
      font-size: 12px;
      color: #92400e;
      line-height: 1.6;
    }

    .tip-text strong {
      font-weight: 700;
    }

    /* ── Buttons ── */
    .btn-submit {
      width: 100%;
      padding: 13px;
      background: linear-gradient(135deg, #4f8ef7, #2563eb);
      color: #fff;
      border: none;
      border-radius: 10px;
      font-size: 14px;
      font-weight: 700;
      font-family: 'Plus Jakarta Sans', sans-serif;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 9px;
      transition: all .2s;
      box-shadow: 0 4px 14px rgba(79, 142, 247, 0.35);
    }

    .btn-submit:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 22px rgba(79, 142, 247, 0.45);
    }

    .btn-submit:active {
      transform: translateY(0);
    }

    .btn-reset {
      width: 100%;
      padding: 11px;
      background: var(--white);
      color: var(--muted);
      border: 1.5px solid var(--border);
      border-radius: 10px;
      font-size: 13px;
      font-weight: 600;
      font-family: 'Plus Jakarta Sans', sans-serif;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 7px;
      margin-top: 10px;
      transition: all .2s;
    }

    .btn-reset:hover {
      background: #f8fafc;
      color: var(--text);
    }

    /* ── Success Toast ── */
    .toast {
      display: none;
      position: fixed;
      top: 24px;
      right: 24px;
      background: #0f172a;
      color: #f0f4ff;
      padding: 14px 20px;
      border-radius: 12px;
      font-size: 13px;
      font-weight: 500;
      align-items: center;
      gap: 10px;
      z-index: 9999;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
      animation: slideIn .3s ease;
    }

    .toast.show {
      display: flex;
    }

    .toast i {
      color: #4ade80;
      font-size: 15px;
    }

    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateX(30px)
      }

      to {
        opacity: 1;
        transform: translateX(0)
      }
    }
  </style>
</head>

<body>

  <?php include 'sidebar.php' ?>

  <!-- Success Toast -->
  <div class="toast" id="toast">
    <i class="fa-solid fa-circle-check"></i>
    Product added successfully!
  </div>

  <div class="main">

    <div class="page-head">
      <div class="ph-left">
        <h1><i class="fa-solid fa-circle-plus"></i> Add New Product</h1>
        <p><i class="fa-solid fa-circle-info"></i> Fill in all details below to add a product to the catalog</p>
      </div>
      <a href="viewproduct.php" class="back-btn">
        <i class="fa-solid fa-arrow-left"></i> View Products
      </a>
    </div>

    <form id="productForm" enctype="multipart/form-data" method="post">
      <div class="form-grid">

        <!-- ══ LEFT COLUMN ══ -->
        <div class="col">

          <!-- Product Info Card -->
          <div class="card">
            <div class="card-head">
              <div class="chi blue"><i class="fa-solid fa-box-open"></i></div>
              <div>
                <div class="cht">Product Information</div>
                <div class="chs">Basic details about the product</div>
              </div>
            </div>
            <div class="card-body">

              <div class="field">
                <label><i class="fa-solid fa-tag"></i> Product Name</label>
                <div class="inp">
                  <i class="ico fa-solid fa-box"></i>
                  <input type="text" name="pname" value="<?php echo $row['pname'] ?>" placeholder="e.g. Wireless Bluetooth Speaker" required>
                </div>
              </div>

              <div class="row2">
                <div class="field">
                  <label><i class="fa-solid fa-layer-group"></i> Category</label>
                  <?php
                  $sql = "SELECT * FROM `categories`";
                  $result = mysqli_query($conn, $sql);
                  $row_count = mysqli_num_rows($result);
                  ?>
                  <div class="inp">
                    <i class="ico fa-solid fa-tags"></i>

                    <select name="category"  required>
                      <option value="<?php echo $row['pcategory'] ?>" disabled selected>Select Category</option>
                      <?php
                      if ($row_count > 0) {
                        while ($rowi = mysqli_fetch_array($result)) {


                      ?>
                          <option value="<?php echo $rowi['cid'] ?>"><?php echo $rowi['cname'] ?></option>
                      <?php
                        }
                      }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="field">
                  <label><i class="fa-solid fa-cubes-stacked"></i> Stock Quantity</label>
                 <div class="inp">
  <i class="ico fa-solid fa-cubes"></i>
  <input type="number" name="stock" value="<?php echo $row['stock']; ?>" placeholder="e.g. 50" min="0" required>
</div>                </div>
              </div>

              <div class="field">
                <label><i class="fa-solid fa-align-left"></i> Description</label>
                <div class="inp">
                  <i class="ico top fa-solid fa-pen-to-square"></i>
                  <textarea name="description"  placeholder="Write a short description of the product..."><?php echo $row['description'] ?></textarea>
                </div>
              </div>

            </div>
          </div>

          <!-- Pricing Card -->
          <div class="card">
            <div class="card-head">
              <div class="chi green"><i class="fa-solid fa-money-bill-wave"></i></div>
              <div>
                <div class="cht">Pricing</div>
                <div class="chs">Set the product sale price</div>
              </div>
            </div>
            <div class="card-body">
              <div class="field" style="margin-bottom:0;">
                <label><i class="fa-solid fa-coins"></i> Sale Price (PKR)</label>
                <div class="inp">
                  <i class="ico fa-solid fa-money-bill"></i>
                  <input type="number" name="price" value="<?php echo $row['pprice'] ?>" placeholder="e.g. 2500" min="0" step="1" required>
                </div>
              </div>
            </div>
          </div>

        </div>

        <!-- ══ RIGHT COLUMN ══ -->
        <div class="col">

          <!-- Image Upload Card -->
          <div class="card">
            <div class="card-head">
              <div class="chi purple"><i class="fa-solid fa-image"></i></div>
              <div>
                <div class="cht">Product Image</div>
                <div class="chs">Upload a clear product photo</div>
              </div>
            </div>
            <div class="card-body">
              <div class="upload-zone" id="uploadZone">
                <input type="file" name="image" value="<?php echo $row['pimg'] ?>" id="imgInput" accept="image/*" onchange="previewImage(event)">
                <div class="upload-zone-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                <div class="upload-zone-title">Click or drag image here</div>
                <div class="upload-zone-sub"><i class="fa-solid fa-circle-info"></i> Max file size: 5MB</div>
                <div class="upload-types">
                  <span class="type-tag">JPG</span>
                  <span class="type-tag">PNG</span>
                  <span class="type-tag">WEBP</span>
                </div>
              </div>
              <div class="img-preview" id="imgPreview">
                <img id="previewImg" src="" alt="Preview">
                <div class="img-preview-bar">
                  <i class="fa-solid fa-circle-check" style="color:#16a34a;"></i>
                  <span id="imgName">image.jpg</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Status Card -->
          <div class="card">
            <div class="card-head">
              <div class="chi amber"><i class="fa-solid fa-toggle-on"></i></div>
              <div>
                <div class="cht">Product Status</div>
                <div class="chs">Is this product live in the store?</div>
              </div>
            </div>
            <div class="card-body">
              <div class="toggle-group">
                <label class="tog-opt">
                  <input type="radio" name="status" value="Active" checked>
                  <div class="tog-dot"></div>
                  <i class="fa-solid fa-circle-check" style="color:#16a34a;font-size:14px;"></i> Active
                </label>
                <label class="tog-opt">
                  <input type="radio" name="status" value="Inactive">
                  <div class="tog-dot"></div>
                  <i class="fa-solid fa-circle-xmark" style="color:#dc2626;font-size:14px;"></i> Inactive
                </label>
              </div>
            </div>
          </div>

          <!-- Tip -->
          <div class="tip-box">
            <i class="fa-solid fa-lightbulb"></i>
            <div class="tip-text">
              <strong>Pro tip:</strong> Use a clear, high-resolution image on a white or neutral background. Products with good photos sell 3× more.
            </div>
          </div>

          <!-- Action Buttons -->
          <button type="submit" name="add" class="btn-submit">
            <i class="fa-solid fa-circle-plus"></i> Add Product
          </button>
          <button type="reset" class="btn-reset" onclick="clearPreview()">
            <i class="fa-solid fa-rotate-left"></i> Reset Form
          </button>

        </div>
      </div>
    </form>
  </div>

  <script>
    function previewImage(e) {
      const file = e.target.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = function(ev) {
        document.getElementById('previewImg').src = ev.target.result;
        document.getElementById('imgName').textContent = file.name;
        document.getElementById('imgPreview').style.display = 'block';
        document.getElementById('uploadZone').style.borderColor = '#4f8ef7';
        document.getElementById('uploadZone').style.background = '#f0f7ff';
      };
      reader.readAsDataURL(file);
    }

    function clearPreview() {
      document.getElementById('imgPreview').style.display = 'none';
      document.getElementById('uploadZone').style.borderColor = '#d1dde9';
      document.getElementById('uploadZone').style.background = '#fafbfc';
      document.getElementById('previewImg').src = '';
    }
  </script>

</body>

</html>