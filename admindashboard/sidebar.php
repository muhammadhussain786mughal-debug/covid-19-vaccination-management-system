<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sidebar</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
:root{--sidebar-bg:#0a0f1e;--sidebar-border:#1a2340;--accent:#4f8ef7;--text-muted:#6b7db3;--text-white:#f0f4ff;--hover-bg:rgba(79,142,247,0.12);--active-bg:rgba(79,142,247,0.2);}
body{font-family:'Plus Jakarta Sans',sans-serif;background:#f0f4f8;}
.sidebar{width:260px;height:100vh;background:var(--sidebar-bg);position:fixed;left:0;top:0;display:flex;flex-direction:column;border-right:1px solid var(--sidebar-border);z-index:100;overflow:hidden;}
.sidebar::before{content:'';position:absolute;top:-80px;left:-80px;width:240px;height:240px;background:radial-gradient(circle,rgba(79,142,247,0.08) 0%,transparent 70%);pointer-events:none;}
.sidebar-logo{padding:24px 20px 18px;border-bottom:1px solid var(--sidebar-border);display:flex;align-items:center;gap:12px;}
.logo-icon{width:40px;height:40px;background:linear-gradient(135deg,#4f8ef7,#2563eb);border-radius:11px;display:flex;align-items:center;justify-content:center;font-size:17px;color:#fff;box-shadow:0 4px 14px rgba(79,142,247,0.4);flex-shrink:0;}
.logo-text{font-size:16px;font-weight:700;color:var(--text-white);}
.logo-sub{font-size:10px;color:var(--text-muted);margin-top:2px;display:flex;align-items:center;gap:4px;}
.logo-sub i{font-size:7px;color:#22c55e;}
.section-label{font-size:9px;font-weight:700;letter-spacing:1.4px;color:var(--text-muted);text-transform:uppercase;padding:16px 20px 6px;display:flex;align-items:center;gap:6px;}
.sidebar ul{list-style:none;padding:0 12px;}
.sidebar ul li{margin-bottom:2px;}
.sidebar ul li a{display:flex;align-items:center;gap:11px;text-decoration:none;color:var(--text-muted);padding:10px 12px;border-radius:10px;transition:all 0.2s;font-size:13.5px;font-weight:500;position:relative;}
.nav-icon{width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:13px;background:rgba(255,255,255,0.04);flex-shrink:0;transition:all 0.2s;}
.sidebar ul li a:hover{color:var(--text-white);background:var(--hover-bg);}
.sidebar ul li a:hover .nav-icon{background:rgba(79,142,247,0.2);color:var(--accent);}
.sidebar ul li a.active{color:var(--text-white);background:var(--active-bg);}
.sidebar ul li a.active .nav-icon{background:rgba(79,142,247,0.25);color:var(--accent);}
.sidebar ul li a.active::before{content:'';position:absolute;left:0;top:20%;height:60%;width:3px;background:var(--accent);border-radius:0 3px 3px 0;}
.nav-arrow{margin-left:auto;font-size:10px;opacity:0.35;}
.sidebar-footer{margin-top:auto;padding:14px;border-top:1px solid var(--sidebar-border);}
.admin-profile{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:10px;background:rgba(255,255,255,0.04);cursor:pointer;}
.admin-avatar{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#4f8ef7,#7c3aed);display:flex;align-items:center;justify-content:center;color:#fff;flex-shrink:0;}
.admin-name{font-size:12.5px;font-weight:600;color:var(--text-white);}
.admin-role{font-size:10px;color:var(--text-muted);display:flex;align-items:center;gap:4px;margin-top:1px;}
.admin-role i{font-size:7px;color:#22c55e;}
.status-dot{width:7px;height:7px;border-radius:50%;background:#22c55e;margin-left:auto;box-shadow:0 0 6px rgba(34,197,94,0.5);}
.ver{text-align:center;font-size:9px;color:var(--text-muted);padding:8px;letter-spacing:0.5px;}
.sidebar {
    width: 260px;
    height: 100vh;
    background: var(--sidebar-bg);
    position: fixed;
    left: 0;
    top: 0;
    display: flex;
    flex-direction: column;
    border-right: 1px solid var(--sidebar-border);
    z-index: 100;
    
    /* In do lines ko update karein */
    overflow-y: auto; 
    overflow-x: hidden;
}

/* Scrollbar ko stylish banane ke liye ye CSS add karein */
.sidebar::-webkit-scrollbar {
    width: 5px; /* Scrollbar ki width */
}

.sidebar::-webkit-scrollbar-thumb {
    background: var(--sidebar-border); /* Scrollbar ka color */
    border-radius: 10px;
}

.sidebar::-webkit-scrollbar-thumb:hover {
    background: var(--accent); /* Hover karne par color change */
}
</style>
</head>
<body>
<div class="sidebar">
  <div class="sidebar-logo">
    <div class="logo-icon"><i class="fa-solid fa-shield-halved"></i></div>
    <div>
      <div class="logo-text">Admin Panel</div>
      <div class="logo-sub"><i class="fa-solid fa-circle"></i> System Active</div>
    </div>
  </div>

  <div class="section-label"><i class="fa-solid fa-grip-dots"></i> &nbsp;Main</div>
  <ul>
    <li><a href="index.php"><div class="nav-icon"><i class="fa-solid fa-house-chimney"></i></div>Dashboard<i class="fa-solid fa-chevron-right nav-arrow"></i></a></li>
    <li><a href="regsister.php"><div class="nav-icon"><i class="fa-solid fa-users"></i></div>Registers<i class="fa-solid fa-chevron-right nav-arrow"></i></a></li>
    <li><a href="Subscribtions.php"><div class="nav-icon"><i class="fa-solid fa-rss"></i></div>Subscriptions<i class="fa-solid fa-chevron-right nav-arrow"></i></a></li>
  </ul>

  <div class="section-label"><i class="fa-solid fa-store"></i> &nbsp;Products</div>
  <ul>
    <li><a href="addproduct.php"><div class="nav-icon"><i class="fa-solid fa-circle-plus"></i></div>Add Product<i class="fa-solid fa-chevron-right nav-arrow"></i></a></li>
    <li><a href="viewproduct.php"><div class="nav-icon"><i class="fa-solid fa-boxes-stacked"></i></div>View Products<i class="fa-solid fa-chevron-right nav-arrow"></i></a></li>
    <li><a href="add categry .php"><div class="nav-icon"><i class="fa-solid fa-tags"></i></div>Categories<i class="fa-solid fa-chevron-right nav-arrow"></i></a></li>
  </ul>

  <div class="section-label"><i class="fa-solid fa-chart-line"></i> &nbsp;Activity</div>
  <ul>
    <li><a href="Donations.php"><div class="nav-icon"><i class="fa-solid fa-heart-pulse"></i></div>Donations<i class="fa-solid fa-chevron-right nav-arrow"></i></a></li>
    <li><a href="Bookings.php"><div class="nav-icon"><i class="fa-solid fa-calendar-days"></i></div>Bookings<i class="fa-solid fa-chevron-right nav-arrow"></i></a></li>
        <li><a href="contact.php"><div class="nav-icon"><i class="fa-solid fa-phone"></i></div>Contacts<i class="fa-solid fa-chevron-right nav-arrow"></i></a></li>
        <li><a href="blooddonation.php"><div class="nav-icon"><i class="fa-solid fa-hand-holding-droplet"></i></div>Blood Donations<i class="fa-solid fa-chevron-right nav-arrow"></i></a></li>
        <li><a href="vaccinerecords.php"><div class="nav-icon"><i class="fa-solid fa-syringe"></i></div>vaccinerecords<i class="fa-solid fa-chevron-right nav-arrow"></i></a></li>
                <li><a href="orders.php"><div class="nav-icon"><i class="fas fa-shopping-cart"></i></div>Orders<i class="fa-solid fa-chevron-right nav-arrow"></i></a></li>
                                  <li><a href="orderitems.php"><div class="nav-icon"><i class="fa-solid fa-boxes-stacked"></i></div>Order items<i class="fa-solid fa-chevron-right nav-arrow"></i></a></li>
                                  <li><a href="message.php"><div class="nav-icon">  <i class="fa-solid fa-paper-plane"></i> </div>Send message<i class="fa-solid fa-chevron-right nav-arrow"></i></a></li>

                                  <li><a href="vieworderstatus.php"><div class="nav-icon">  <i class="fa-solid fa-paper-plane"></i> </div>View send message<i class="fa-solid fa-chevron-right nav-arrow"></i></a></li>


  </ul>


  <div class="sidebar-footer">
    <div class="admin-profile">
      <div class="admin-avatar"><i class="fa-solid fa-user-tie" style="font-size:13px;"></i></div>
      <div>
        <div class="admin-name">Hussain</div>
        <div class="admin-role"><i class="fa-solid fa-circle"></i> Administrator</div>
      </div>
      <div class="status-dot"></div>
    </div>
    <div class="ver"><i class="fa-solid fa-code-branch" style="margin-right:3px;"></i>v1.0.0</div>
  </div>
</div>
</body>
</html>
