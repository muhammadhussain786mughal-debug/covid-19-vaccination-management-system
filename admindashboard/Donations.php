<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Donations</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
:root{--sidebar-w:260px;--bg:#f0f4f8;--white:#fff;--border:#e2e8f0;--text:#0f172a;--muted:#64748b;--hint:#94a3b8;--accent:#4f8ef7;--radius:14px;--shadow:0 1px 3px rgba(0,0,0,0.06),0 4px 16px rgba(0,0,0,0.06);}
body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--bg);display:flex;min-height:100vh;color:var(--text);}
.main{margin-left:var(--sidebar-w);width:calc(100% - var(--sidebar-w));padding:32px 36px;}
.page-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:26px;}
.page-head h1{font-size:22px;font-weight:700;display:flex;align-items:center;gap:10px;}
.page-head h1 i{color:#e11d48;}
.page-head p{font-size:13px;color:var(--muted);margin-top:4px;display:flex;align-items:center;gap:5px;}
.head-badge{background:#fff1f2;border:1px solid #fecdd3;border-radius:10px;padding:8px 16px;font-size:12px;color:#e11d48;display:flex;align-items:center;gap:7px;font-weight:600;}
.head-badge i{font-size:12px;}
.table-card{background:var(--white);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden;}
.toolbar{padding:16px 22px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;}
.toolbar-title{font-size:14px;font-weight:600;display:flex;align-items:center;gap:8px;}
.toolbar-title i{color:#e11d48;}
.donor-badge{background:#fff1f2;color:#e11d48;font-size:12px;font-weight:600;padding:5px 12px;border-radius:20px;display:flex;align-items:center;gap:5px;}
.donor-badge i{font-size:10px;}
table{width:100%;border-collapse:collapse;}
thead tr{background:#f8fafc;}
th{padding:11px 20px;font-size:10.5px;font-weight:600;color:var(--hint);text-transform:uppercase;letter-spacing:0.7px;text-align:left;border-bottom:1px solid var(--border);}
th i{margin-right:5px;font-size:10px;}
tbody tr{border-bottom:1px solid #f1f5f9;transition:background 0.15s;}
tbody tr:last-child{border-bottom:none;}
tbody tr:hover{background:#f8fafc;}
td{padding:14px 20px;font-size:13.5px;vertical-align:middle;}
.id-badge{background:#f1f5f9;color:var(--hint);font-size:11px;padding:3px 9px;border-radius:6px;font-weight:600;display:inline-flex;align-items:center;gap:4px;}
.name-cell{display:flex;align-items:center;gap:8px;font-weight:600;}
.name-cell .avatar{width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,#e11d48,#f43f5e);display:flex;align-items:center;justify-content:center;color:#fff;font-size:11px;font-weight:700;}
.date-cell{display:flex;align-items:center;gap:6px;color:var(--muted);font-size:13px;}
.date-cell i{color:#4f8ef7;font-size:12px;}
.card-cell{display:flex;align-items:center;gap:7px;font-size:13px;color:var(--muted);font-weight:500;}
.card-cell i{color:#f59e0b;font-size:13px;}
.card-chip{background:#fffbeb;border:1px solid #fde68a;color:#92400e;font-size:11px;padding:3px 9px;border-radius:6px;font-family:monospace;font-weight:600;letter-spacing:1px;}
.cvc-cell{display:inline-flex;align-items:center;gap:5px;background:#f8fafc;border:1px solid var(--border);color:var(--hint);font-size:12px;padding:4px 10px;border-radius:8px;font-family:monospace;}
.cvc-cell i{font-size:10px;}
.email-badge{display:inline-flex;align-items:center;gap:5px;background:#eff6ff;color:#2563eb;font-size:12px;padding:5px 11px;border-radius:20px;font-weight:500;}
.email-badge i{font-size:10px;}
</style>
</head>
<body>
<?php include 'sidebar.php' ?>
<div class="main">
  <div class="page-head">
    <div>
      <h1><i class="fa-solid fa-heart-pulse"></i> Donations</h1>
      <p><i class="fa-solid fa-circle-info"></i> Track all incoming donations and donor details</p>
    </div>
    <div class="head-badge"><i class="fa-solid fa-hand-holding-heart"></i> Donor Records</div>
  </div>

  <div class="table-card">
    <div class="toolbar">
      <div class="toolbar-title"><i class="fa-solid fa-table-list"></i> Donation History</div>
      <div class="donor-badge"><i class="fa-solid fa-heart"></i> All Donors</div>
    </div>
    <table>
      <thead>
        <tr>
          <th><i class="fa-solid fa-hashtag"></i>ID</th>
          <th><i class="fa-solid fa-user-heart"></i>Donor</th>
          <th><i class="fa-solid fa-calendar"></i>Date</th>
          <th><i class="fa-solid fa-credit-card"></i>Card Details</th>
          <th><i class="fa-solid fa-shield-halved"></i>CVC</th>
          <th><i class="fa-solid fa-envelope"></i>Email</th>
        </tr>
      </thead>
      <tbody>
      <?php 
      include 'conn.php';
      $sql="SELECT * FROM `donation`";
      $result=mysqli_query($conn,$sql);
      while($row=mysqli_fetch_array($result)){
      ?>
      <tr>
        <td><span class="id-badge"><i class="fa-solid fa-fingerprint"></i><?php echo $row['id'] ?></span></td>
        <td>
          <div class="name-cell">
            <div class="avatar"><?php echo strtoupper(substr($row['Name'],0,1)); ?></div>
            <?php echo $row['Name'] ?>
          </div>
        </td>
        <td><span class="date-cell"><i class="fa-solid fa-calendar-day"></i><?php echo $row['Date'] ?></span></td>
        <td>
          <div class="card-cell">
            <i class="fa-brands fa-cc-visa"></i>
            <span class="card-chip">•••• <?php echo substr($row['Card details'],-4) ?></span>
          </div>
        </td>
        <td><span class="cvc-cell"><i class="fa-solid fa-lock"></i> •••</span></td>
        <td><span class="email-badge"><i class="fa-solid fa-envelope"></i><?php echo $row['Email'] ?></span></td>
      </tr>
      <?php } ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
