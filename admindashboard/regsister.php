<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registered Users</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
:root{--sidebar-w:260px;--bg:#f0f4f8;--white:#fff;--border:#e2e8f0;--text:#0f172a;--muted:#64748b;--hint:#94a3b8;--accent:#4f8ef7;--radius:14px;--shadow:0 1px 3px rgba(0,0,0,0.06),0 4px 16px rgba(0,0,0,0.06);}
body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--bg);display:flex;min-height:100vh;color:var(--text);}
.main{margin-left:var(--sidebar-w);width:calc(100% - var(--sidebar-w));padding:32px 36px;}
.page-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:26px;}
.page-head-left h1{font-size:22px;font-weight:700;display:flex;align-items:center;gap:10px;}
.page-head-left h1 i{color:var(--accent);font-size:18px;}
.page-head-left p{font-size:13px;color:var(--muted);margin-top:4px;display:flex;align-items:center;gap:5px;}
.page-head-left p i{font-size:10px;color:var(--hint);}
.stat-pills{display:flex;gap:10px;}
.stat-pill{background:var(--white);border:1px solid var(--border);border-radius:10px;padding:8px 16px;font-size:12px;color:var(--muted);display:flex;align-items:center;gap:7px;font-weight:500;}
.stat-pill i{font-size:12px;}
.stat-pill.blue i{color:#2563eb;}
.stat-pill.green i{color:#16a34a;}
.table-card{background:var(--white);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden;}
.toolbar{padding:16px 22px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;}
.toolbar-title{font-size:14px;font-weight:600;display:flex;align-items:center;gap:8px;}
.toolbar-title i{color:var(--accent);}
.toolbar-right{display:flex;align-items:center;gap:10px;}
.search-box{display:flex;align-items:center;gap:7px;background:#f8fafc;border:1px solid var(--border);border-radius:8px;padding:7px 13px;font-size:12.5px;color:var(--hint);}
.search-box i{font-size:11px;}
table{width:100%;border-collapse:collapse;}
thead tr{background:#f8fafc;}
th{padding:11px 20px;font-size:10.5px;font-weight:600;color:var(--hint);text-transform:uppercase;letter-spacing:0.7px;text-align:left;border-bottom:1px solid var(--border);white-space:nowrap;}
th i{margin-right:5px;font-size:10px;}
tbody tr{border-bottom:1px solid #f1f5f9;transition:background 0.15s;}
tbody tr:last-child{border-bottom:none;}
tbody tr:hover{background:#f8fafc;}
td{padding:13px 20px;font-size:13.5px;vertical-align:middle;}
.id-badge{background:#f1f5f9;color:var(--hint);font-size:11px;padding:3px 9px;border-radius:6px;font-weight:600;display:inline-flex;align-items:center;gap:4px;}
.id-badge i{font-size:9px;}
.user-cell{display:flex;align-items:center;gap:10px;}
.user-avatar{width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#4f8ef7,#7c3aed);display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:600;color:#fff;flex-shrink:0;}
.user-name{font-weight:600;font-size:13px;color:var(--text);}
.user-sub{font-size:11px;color:var(--hint);display:flex;align-items:center;gap:3px;margin-top:1px;}
.user-sub i{font-size:9px;}
.product-img{width:44px;height:44px;border-radius:10px;object-fit:cover;border:1px solid var(--border);}
.pass-cell{display:flex;align-items:center;gap:6px;color:var(--hint);font-size:12px;}
.pass-cell i{font-size:11px;color:#94a3b8;}
.email-badge{display:inline-flex;align-items:center;gap:5px;background:#eff6ff;color:#2563eb;font-size:12px;padding:5px 11px;border-radius:20px;font-weight:500;}
.email-badge i{font-size:10px;}
.btn-delete{display:inline-flex;align-items:center;gap:6px;background:#fff0f0;color:#dc2626;padding:7px 14px;border-radius:8px;text-decoration:none;font-size:12px;font-weight:600;border:1px solid #fecaca;transition:all 0.2s;}
.btn-delete:hover{background:#dc2626;color:#fff;border-color:#dc2626;}
.btn-delete i{font-size:11px;}
</style>
</head>
<body>
<?php include 'sidebar.php' ?>
<div class="main">
  <div class="page-head">
    <div class="page-head-left">
      <h1><i class="fa-solid fa-users"></i> Registered Users</h1>
      <p><i class="fa-solid fa-circle-info"></i> Manage and view all registered accounts</p>
    </div>
    <div class="stat-pills">
      <div class="stat-pill blue"><i class="fa-solid fa-users"></i> All Users</div>
      <div class="stat-pill green"><i class="fa-solid fa-circle-check"></i> Active</div>
    </div>
  </div>

  <div class="table-card">
    <div class="toolbar">
      <div class="toolbar-title"><i class="fa-solid fa-table-list"></i> User Records</div>
      <div class="toolbar-right">
        <div class="search-box"><i class="fa-solid fa-magnifying-glass"></i> <input style="border: none;" type="text" name="search"  placeholder="Search ..." id="search"></div>
      </div>
    </div>
    <table>
      <thead>
        <tr>
          <th><i class="fa-solid fa-hashtag"></i>ID</th>
          <th><i class="fa-solid fa-user"></i>User</th>
          <th><i class="fa-solid fa-image"></i>Photo</th>
          <th><i class="fa-solid fa-lock"></i>Password</th>
          <th><i class="fa-solid fa-envelope"></i>Email</th>
          <th><i class="fa-solid fa-clock"></i>Register at</th>
        </tr>
      </thead>
      <tbody>
      <?php 
      include 'conn.php';
      $sql="SELECT * FROM `register`";
      $result=mysqli_query($conn,$sql);
      while($row=mysqli_fetch_array($result)){
      ?>
      <tr>
        <td><span class="id-badge"><i class="fa-solid fa-fingerprint"></i><?php echo $row['uid'] ?></span></td>
        <td>
          <div class="user-cell">
            <div class="user-avatar"><?php echo strtoupper(substr($row['First name'],0,1)); ?></div>
            <div>
              <div class="user-name"><?php echo $row['First name'].' '.$row['Last name'] ?></div>
              <div class="user-sub"><i class="fa-solid fa-circle-check"></i> Verified</div>
            </div>
          </div>
        </td>
        <td><img src="../uploads/<?php echo $row['Image']; ?>" class="product-img" alt="User Photo"></td>
        <td><span class="pass-cell"><i class="fa-solid fa-key"></i> ••••••••</span></td>
        <td><span class="email-badge"><i class="fa-solid fa-envelope"></i><?php echo $row['email'] ?></span></td>
        <td>
          <span>
        <i class="fa fa-clock" style="color:#0d6efd;"></i>
            <?php echo $row['created_at'] ?>
          </span>
        </td>
      </tr>
      <?php } ?>
      </tbody>
    </table>
  </div>
</div>
</body>
<script>
let search = document.getElementById("search");

search.addEventListener("keyup", function () {

    let filter = search.value.toLowerCase();

    let items = document.querySelectorAll("tbody tr");

    items.forEach(function (item) {

        let text = item.textContent.toLowerCase();

        if (text.includes(filter)) {
            item.style.display = "";
        } else {
            item.style.display = "none";
        }

    });

});
</script>
</html>
