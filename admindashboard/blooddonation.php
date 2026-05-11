<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bookings</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
:root{--sidebar-w:260px;--bg:#f0f4f8;--white:#fff;--border:#e2e8f0;--text:#0f172a;--muted:#64748b;--hint:#94a3b8;--accent:#4f8ef7;--radius:14px;--shadow:0 1px 3px rgba(0,0,0,0.06),0 4px 16px rgba(0,0,0,0.06);}
body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--bg);display:flex;min-height:100vh;color:var(--text);}
.main{margin-left:var(--sidebar-w);width:calc(100% - var(--sidebar-w));padding:32px 36px;}
.page-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:26px;}
.page-head h1{font-size:22px;font-weight:700;display:flex;align-items:center;gap:10px;}
.page-head h1 i{color:var(--accent);}
.page-head p{font-size:13px;color:var(--muted);margin-top:4px;display:flex;align-items:center;gap:5px;}
.page-head p i{font-size:10px;}
.head-badge{background:var(--white);border:1px solid var(--border);border-radius:10px;padding:8px 16px;font-size:12px;color:var(--muted);display:flex;align-items:center;gap:7px;font-weight:500;}
.head-badge i{color:#7c3aed;font-size:12px;}
.table-card{background:var(--white);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden;}
.toolbar{padding:16px 22px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;}
.toolbar-title{font-size:14px;font-weight:600;display:flex;align-items:center;gap:8px;}
.toolbar-title i{color:var(--accent);}
.act-badge{background:#faf5ff;color:#7c3aed;font-size:12px;font-weight:600;padding:5px 12px;border-radius:20px;display:flex;align-items:center;gap:5px;}
.act-badge i{font-size:10px;}
table{width:100%;border-collapse:collapse;}
thead tr{background:#f8fafc;}
th{padding:11px 20px;font-size:10.5px;font-weight:600;color:var(--hint);text-transform:uppercase;letter-spacing:0.7px;text-align:left;border-bottom:1px solid var(--border);}
th i{margin-right:5px;font-size:10px;}
tbody tr{border-bottom:1px solid #f1f5f9;transition:background 0.15s;}
tbody tr:last-child{border-bottom:none;}
tbody tr:hover{background:#f8fafc;}
td{padding:14px 20px;font-size:13.5px;vertical-align:middle;}
.id-badge{background:#f1f5f9;color:var(--hint);font-size:11px;padding:3px 9px;border-radius:6px;font-weight:600;display:inline-flex;align-items:center;gap:4px;}
.id-badge i{font-size:9px;}
.name-cell{display:flex;align-items:center;gap:8px;font-weight:600;}
.name-cell .avatar{width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,#7c3aed,#4f8ef7);display:flex;align-items:center;justify-content:center;color:#fff;font-size:11px;font-weight:700;}
.dept-badge{display:inline-flex;align-items:center;gap:5px;background:#faf5ff;color:#7c3aed;font-size:12px;padding:5px 11px;border-radius:20px;font-weight:500;}
.dept-badge i{font-size:10px;}
.time-cell{display:flex;align-items:center;gap:6px;color:var(--muted);font-size:13px;font-weight:500;}
.time-cell i{color:#f59e0b;font-size:12px;}
.date-cell{display:flex;align-items:center;gap:6px;color:var(--muted);font-size:13px;}
.date-cell i{color:#4f8ef7;font-size:12px;}
.phone-cell{display:flex;align-items:center;gap:6px;color:#16a34a;font-size:13px;font-weight:600;}
.phone-cell i{font-size:12px;}
</style>
</head>
<body>
<?php include 'sidebar.php' ?>
<div class="main">
  <div class="page-head">
    <div>
      <h1><i class="fa-solid fa-calendar-days"></i> Contacts</h1>
      <p><i class="fa-solid fa-circle-info"></i> View and manage all Contacts</p>
    </div>
  </div>

  <div class="table-card">
    <div class="toolbar">
      <div class="toolbar-title"><i class="fa-solid fa-table-list"></i> Contacts Records</div>
      <div class="act-badge"><i class="fa-solid fa-circle-check"></i> Active</div>
    </div>
    <table>
      <thead>
        <tr>
         <th><i class="fa-solid fa-hashtag"></i>ID</th>
<th><i class="fa-solid fa-id-card"></i>Protocol ID</th>
<th><i class="fa-solid fa-user"></i>Donor Name</th>
<th><i class="fa-solid fa-address-card"></i>CNIC Identity</th>
<th><i class="fa-solid fa-droplet"></i>Blood Group</th>
<th><i class="fa-solid fa-flask"></i>ML Volume</th>
<th><i class="fa-solid fa-heart-pulse"></i>HB Level</th>
<th><i class="fa-solid fa-weight-scale"></i>Weight KG</th>
<th><i class="fa-solid fa-phone"></i>Phone No</th>
<th><i class="fa-solid fa-notes-medical"></i>Medical History</th>
<th><i class="fa-solid fa-calendar"></i>Created At</th>
        </tr>
      </thead>
      <tbody>
       <?php 
include 'conn.php';

$sql = "SELECT * FROM `blood_donations`";
$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_array($result)){
?>
<tr>

    <td>
        <span class="id-badge">
            <i class="fa-solid fa-fingerprint"></i>
            <?php echo $row['id']; ?>
        </span>
    </td>

    <td>
        <span class="dept-badge">
            <i class="fa-solid fa-id-card"></i>
            <?php echo $row['protocol_id']; ?>
        </span>
    </td>

    <td>
        <div class="name-cell">
            <div class="avatar">
                <?php echo strtoupper(substr($row['donor_name'],0,1)); ?>
            </div>
            <?php echo $row['donor_name']; ?>
        </div>
    </td>

    <td>
        <span class="time-cell">
            <i class="fa-solid fa-address-card"></i>
            <?php echo $row['cnic_identity']; ?>
        </span>
    </td>

    <td>
        <span class="dept-badge">
            <i class="fa-solid fa-droplet"></i>
            <?php echo $row['blood_group']; ?>
        </span>
    </td>

    <td>
        <span class="date-cell">
            <i class="fa-solid fa-flask"></i>
            <?php echo $row['ml_volume']; ?>
        </span>
    </td>

    <td>
        <span class="phone-cell">
            <i class="fa-solid fa-heart-pulse"></i>
            <?php echo $row['hb_level']; ?>
        </span>
    </td>

    <td>
        <span class="time-cell">
            <i class="fa-solid fa-weight-scale"></i>
            <?php echo $row['weight_kg']; ?>
        </span>
    </td>

    <td>
        <span class="phone-cell">
            <i class="fa-solid fa-phone"></i>
            <?php echo $row['phone_no']; ?>
        </span>
    </td>

    <td>
        <span class="date-cell">
            <i class="fa-solid fa-notes-medical"></i>
            <?php echo $row['medical_history']; ?>
        </span>
    </td>

    <td>
        <span class="time-cell">
            <i class="fa-solid fa-calendar"></i>
            <?php echo $row['created_at']; ?>
        </span>
    </td>

</tr>
<?php } ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
