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
:root{--sidebar-w:260px;--bg:#f8fafc;--white:#fff;--border:#e2e8f0;--text:#0f172a;--muted:#64748b;--hint:#94a3b8;--accent:#4f8ef7;--radius:14px;--shadow:0 1px 3px rgba(0,0,0,0.06),0 4px 16px rgba(0,0,0,0.06);}
body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--bg);display:flex;min-height:100vh;color:var(--text);}
.main{margin-left:var(--sidebar-w);width:calc(100% - var(--sidebar-w));padding:32px 36px;}
.page-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:26px;}
.page-head h1{font-size:22px;font-weight:700;display:flex;align-items:center;gap:10px;}
.page-head h1 i{color:var(--accent);}
.page-head p{font-size:13px;color:var(--muted);margin-top:4px;display:flex;align-items:center;gap:5px;}

.table-card{background:var(--white);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);overflow-x: auto;}
.toolbar{padding:16px 22px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;}
.toolbar-title{font-size:14px;font-weight:600;display:flex;align-items:center;gap:8px;}

table{width:100%;border-collapse:collapse;white-space: nowrap;}
thead tr{background:#f8fafc;}
th{padding:14px 20px;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px;text-align:left;border-bottom:1px solid var(--border);}
th i{margin-right:6px;opacity:0.7;}

tbody tr{border-bottom:1px solid #f1f5f9;transition:background 0.15s;}
tbody tr:hover{background:#f8fafc;}
td{padding:14px 20px;font-size:13px;vertical-align:middle;color:#475569;}

/* ID & Tracking Styling */
.id-text{font-weight:700;color:var(--accent);}
.track-tag{background:#eff6ff;color:#2563eb;padding:4px 8px;border-radius:6px;font-size:11px;font-weight:600;}

/* Name Styling */
.user-name{font-weight:600;color:#1e293b;display:flex;align-items:center;gap:8px;}
.user-name i{color:#6366f1;}

/* Health Tags */
.blood-badge{background:#fff1f2;color:#e11d48;padding:3px 8px;border-radius:5px;font-weight:700;font-size:11px;border:1px solid #fecdd3;}
.weight-badge{color:#0891b2;font-weight:600;}
.warning-text{color:#dc2626;font-size:12px;font-weight:500;}

/* Hospital & Vaccine */
.hosp-cell{display:flex;align-items:center;gap:6px;color:#4b5563;}
.hosp-cell i{color:#059669;}
.vac-cell{color:#7c3aed;font-weight:600;}

/* Status Colors */
.status-pill{padding:4px 10px;border-radius:20px;font-size:11px;font-weight:600;text-transform:capitalize;}
.status-pending{background:#fef3c7;color:#d97706;}
.status-completed{background:#dcfce7;color:#15803d;}

/* Scrollbar */
.table-card::-webkit-scrollbar {height: 8px;}
.table-card::-webkit-scrollbar-thumb {background: #cbd5e1;border-radius: 10px;}
</style>
</head>
<body>
<?php include 'sidebar.php' ?>
<div class="main">
  <div class="page-head">
    <div>
      <h1><i class="fa-solid fa- Syringe"></i> Vaccination Records</h1>
      <p><i class="fa-solid fa-shield-halved"></i> Monitor and manage patient vaccine requests</p>
    </div>
  </div>

  <div class="table-card">
    <div class="toolbar">
      <div class="toolbar-title"><i class="fa-solid fa-list-check" style="color:#6366f1;"></i> Patient Log Database</div>
      <div class="act-badge" style="background:#ecfdf5; color:#10b981; padding:6px 12px; border-radius:30px; font-size:12px; font-weight:600; display:flex; align-items:center; gap:5px;">
        <i class="fa-solid fa-circle-dot"></i> Live System
      </div>
    </div>
    <table>
      <thead>
        <tr>
          <th><i class="fa-solid fa-fingerprint"></i>ID</th>
          <th><i class="fa-solid fa-route"></i>Tracking</th>
          <th><i class="fa-solid fa-user-injured"></i>Patient Name</th>
          <th><i class="fa-solid fa-id-card"></i>CNIC</th>
          <th><i class="fa-solid fa-cake-candles"></i>DOB</th>
          <th><i class="fa-solid fa-venus-mars"></i>Gender</th>
          <th><i class="fa-solid fa-phone-flip"></i>Contact</th>
          <th><i class="fa-solid fa-map-location-dot"></i>Address</th>
          <th><i class="fa-solid fa-droplet"></i>Blood</th>
          <th><i class="fa-solid fa-weight-scale"></i>Weight</th>
          <th><i class="fa-solid fa-ruler-vertical"></i>Height</th>
          <th><i class="fa-solid fa-triangle-exclamation"></i>Allergies</th>
          <th><i class="fa-solid fa-heart-pulse"></i>Chronic</th>
          <th><i class="fa-solid fa-vial"></i>Vaccine</th>
          <th><i class="fa-solid fa-hospital-user"></i>Hospital</th>
          <th><i class="fa-solid fa-layer-group"></i>Dose</th>
          <th><i class="fa-solid fa-calendar-check"></i>Last Date</th>
          <th><i class="fa-solid fa-circle-info"></i>Status</th>
          <th><i class="fa-solid fa-clock-rotate-left"></i>Registered</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        include 'conn.php';
        $sql="SELECT * FROM `vaccine_requests`";
        $result=mysqli_query($conn,$sql);
        while($row=mysqli_fetch_array($result)){
        ?>
        <tr>
          <td class="id-text">#<?php echo $row['id']; ?></td>
          <td><span class="track-tag"><?php echo $row['tracking_id']; ?></span></td>
          <td class="user-name"><i class="fa-solid fa-circle-user"></i> <?php echo $row['full_name']; ?></td>
          <td style="font-family:monospace;"><?php echo $row['cnic']; ?></td>
          <td><?php echo $row['dob']; ?></td>
          <td><?php echo $row['gender']; ?></td>
          <td style="color:#16a34a; font-weight:600;"><i class="fa-solid fa-phone"></i> <?php echo $row['phone']; ?></td>
          <td style="max-width:150px; overflow:hidden; text-overflow:ellipsis;"><?php echo $row['address']; ?></td>
          <td><span class="blood-badge"><?php echo $row['blood_group']; ?></span></td>
          <td class="weight-badge"><?php echo $row['weight_kg']; ?> kg</td>
          <td><?php echo $row['height_cm']; ?> cm</td>
          <td class="warning-text"><?php echo $row['allergies']; ?></td>
          <td><?php echo $row['chronic_conditions']; ?></td>
          <td class="vac-cell"><i class="fa-solid fa-shield-virus"></i> <?php echo $row['vaccine_name']; ?></td>
          <td class="hosp-cell"><i class="fa-solid fa-hospital"></i> <?php echo $row['hospital_name']; ?></td>
          <td><span style="background:#f1f5f9; padding:2px 7px; border-radius:4px;"><?php echo $row['dose_type']; ?></span></td>
          <td><i class="fa-regular fa-calendar-check" style="color:var(--accent);"></i> <?php echo $row['last_dose_date']; ?></td>
          <td><span class="status-pill status-pending"><?php echo $row['status']; ?></span></td>
          <td style="font-size:11px; color:var(--hint);"><?php echo $row['created_at']; ?></td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>