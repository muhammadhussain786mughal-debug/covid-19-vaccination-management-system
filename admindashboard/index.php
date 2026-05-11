<?php
include 'conn.php';
$sql="SELECT COUNT(*) as tu FROM `register`";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_array($result);

$sql1="SELECT COUNT(*) as tc FROM `booking`";
$result1=mysqli_query($conn,$sql1);
$row1=mysqli_fetch_array($result1);

$sql2="SELECT COUNT(*) as tp FROM `products`";
$result2=mysqli_query($conn,$sql2);
$row2=mysqli_fetch_array($result2);

$sql3="SELECT COUNT(*) as su FROM `subscriptions`";
$result3=mysqli_query($conn,$sql3);
$row3=mysqli_fetch_array($result3);

$sql4="SELECT COUNT(*) as ca FROM `categories`";
$result4=mysqli_query($conn,$sql4);
$row4=mysqli_fetch_array($result4);

$sql5="SELECT COUNT(*) as co FROM `contact`";
$result5=mysqli_query($conn,$sql5);
$row5=mysqli_fetch_array($result5);

$sql6="SELECT COUNT(*) as ord FROM `orders`";
$result6=mysqli_query($conn,$sql6);
$row6=mysqli_fetch_array($result6);

$sql7="SELECT COUNT(*) as ordi FROM `order_items`";
$result7=mysqli_query($conn,$sql7);
$row7=mysqli_fetch_array($result7);


?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel — Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
*{margin:0;padding:0;box-sizing:border-box;}
:root{--sidebar-w:260px;--bg:#f0f4f8;--white:#fff;--border:#e2e8f0;--text:#0f172a;--muted:#64748b;--hint:#94a3b8;--accent:#4f8ef7;--radius:14px;--shadow:0 1px 3px rgba(0,0,0,0.06),0 4px 16px rgba(0,0,0,0.06);}
body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--bg);display:flex;min-height:100vh;color:var(--text);}
.main{margin-left:var(--sidebar-w);width:calc(100% - var(--sidebar-w));padding:32px 36px;}

/* Topbar */
.topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;}
.topbar-left h2{font-size:22px;font-weight:700;display:flex;align-items:center;gap:10px;}
.topbar-left h2 i{font-size:18px;color:var(--accent);}
.topbar-left p{font-size:13px;color:var(--muted);margin-top:4px;display:flex;align-items:center;gap:6px;}
.topbar-left p i{color:#22c55e;font-size:9px;}
.topbar-pills{display:flex;gap:10px;}
.pill{background:var(--white);border:1px solid var(--border);border-radius:10px;padding:8px 16px;font-size:12px;color:var(--muted);display:flex;align-items:center;gap:7px;}
.pill i{font-size:11px;}
.pill.green i{color:#22c55e;}
.pill.blue i{color:var(--accent);}

/* Stat Cards */
.cards{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-bottom:24px;}
.card{background:var(--white);border:1px solid var(--border);border-radius:var(--radius);padding:22px 22px 18px;box-shadow:var(--shadow);position:relative;overflow:hidden;transition:transform 0.2s,box-shadow 0.2s;}
.card:hover{transform:translateY(-4px);box-shadow:0 8px 28px rgba(0,0,0,0.1);}
.card-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:18px;margin-bottom:16px;}
.card-icon.blue{background:#eff6ff;color:#2563eb;}
.card-icon.green{background:#f0fdf4;color:#16a34a;}
.card-icon.amber{background:#fffbeb;color:#d97706;}
.card-icon.purple{background:#faf5ff;color:#7c3aed;}
.card-icon.rose{background:#fff1f2;color:#e11d48;}
.card-label{font-size:11px;font-weight:600;color:var(--hint);text-transform:uppercase;letter-spacing:0.7px;margin-bottom:5px;display:flex;align-items:center;gap:5px;}
.card-value{font-size:30px;font-weight:700;color:var(--text);line-height:1;}
.card-change{font-size:12px;margin-top:8px;font-weight:500;display:flex;align-items:center;gap:4px;}
.card-change.up{color:#16a34a;}
.card-change.down{color:#dc2626;}
.card-bg-icon{position:absolute;right:-8px;bottom:-10px;font-size:64px;opacity:0.04;color:var(--text);}

/* Bottom Grid */
.bottom-grid{display:grid;grid-template-columns:2fr 1fr;gap:18px;}
.box{background:var(--white);border:1px solid var(--border);border-radius:var(--radius);padding:24px;box-shadow:var(--shadow);}
.box-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;}
.box-title{font-size:15px;font-weight:600;display:flex;align-items:center;gap:8px;}
.box-title i{color:var(--accent);font-size:14px;}
.box-tag{background:#eff6ff;color:var(--accent);font-size:11px;font-weight:600;padding:4px 10px;border-radius:20px;display:flex;align-items:center;gap:4px;}
.box-tag i{font-size:9px;}

/* Activity */
.act-item{display:flex;align-items:flex-start;gap:12px;padding:11px 0;border-bottom:1px solid #f1f5f9;}
.act-item:last-child{border-bottom:none;}
.act-icon{width:34px;height:34px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:13px;flex-shrink:0;}
.act-icon.blue{background:#eff6ff;color:#2563eb;}
.act-icon.green{background:#f0fdf4;color:#16a34a;}
.act-icon.amber{background:#fffbeb;color:#d97706;}
.act-icon.red{background:#fff1f2;color:#e11d48;}
.act-icon.purple{background:#faf5ff;color:#7c3aed;}
.act-text{font-size:13px;color:var(--text);font-weight:500;line-height:1.4;}
.act-time{font-size:11px;color:var(--hint);margin-top:2px;display:flex;align-items:center;gap:4px;}
.act-time i{font-size:9px;}
</style>
</head>
<body>

<?php include 'sidebar.php' ?>

<div class="main">

  <div class="topbar">
    <div class="topbar-left">
      <h2><i class="fa-solid fa-gauge-high"></i> Dashboard Overview</h2>
      <p><i class="fa-solid fa-circle"></i> Welcome back, Hussain &mdash; everything is running smoothly</p>
    </div>
    <div class="topbar-pills">
      <div class="pill green"><i class="fa-solid fa-server"></i> Server Online</div>
      <div class="pill blue"><i class="fa-solid fa-clock"></i> <?php echo date('D, d M Y'); ?></div>
    </div>
  </div>

  <div class="cards">
    <div class="card">
      <div class="card-icon blue"><i class="fa-solid fa-users"></i></div>
      <div class="card-label"><i class="fa-solid fa-circle-dot"></i> Registers</div>
      <div class="card-value"><?php echo $row['tu']; ?></div>
      <div class="card-change up"><i class="fa-solid fa-arrow-trend-up"></i> +12% this month</div>
      <div class="card-bg-icon"><i class="fa-solid fa-users"></i></div>
    </div>
    <div class="card">
      <div class="card-icon green"><i class="fa-solid fa-rss"></i></div>
      <div class="card-label"><i class="fa-solid fa-circle-dot"></i> Subscriptions</div>
      <div class="card-value"><?php echo $row3['su']; ?></div>
      <div class="card-change up"><i class="fa-solid fa-arrow-trend-up"></i> +8% this month</div>
      <div class="card-bg-icon"><i class="fa-solid fa-rss"></i></div>
    </div>
    <div class="card">
      <div class="card-icon green"><i class="fa-brands fa-first-order-alt"></i></div>
      <div class="card-label"><i class="fa-solid fa-circle-dot"></i>Orders</div>
      <div class="card-value"><?php echo $row6['ord'] ?></div>
      <div class="card-change up"><i class="fa-solid fa-arrow-trend-up"></i> +8% this month</div>
      <div class="card-bg-icon"><i class="fa-brands fa-first-order-alt"></i></div>
    </div>
    <div class="card">
      <div class="card-icon amber"><i class="fa-solid fa-cart-plus"></i></div>
      <div class="card-label"><i class="fa-solid fa-circle-dot"></i>Ordered Items</div>
      <div class="card-value"><?php echo $row7['ordi'] ?></div>
      <div class="card-change up"><i class="fa-solid fa-arrow-trend-up"></i> +8% this month</div>
      <div class="card-bg-icon"><i class="fa-solid fa-cart-plus"></i></div>
    </div>
    <div class="card">
      <div class="card-icon blue"><i class="fa-solid fa-address-book"></i></div>
      <div class="card-label"><i class="fa-solid fa-circle-dot"></i>Contacts</div>
      <div class="card-value"><?php echo $row5['co'] ?></div>
      <div class="card-change up"><i class="fa-solid fa-arrow-trend-up"></i> +8% this month</div>
      <div class="card-bg-icon"><i class="fa-solid fa-address-book"></i></div>
    </div>
    <div class="card">
      <div class="card-icon green"><i class="fa-solid fa-layer-group"></i></div>
      <div class="card-label"><i class="fa-solid fa-circle-dot"></i>Categories</div>
      <div class="card-value"><?php echo $row4['ca'] ?></div>
      <div class="card-change up"><i class="fa-solid fa-arrow-trend-up"></i> +8% this month</div>
      <div class="card-bg-icon"><i class="fa-solid fa-layer-group"></i></div>
    </div>
    <div class="card">
      <div class="card-icon amber"><i class="fa-solid fa-boxes-stacked"></i></div>
      <div class="card-label"><i class="fa-solid fa-circle-dot"></i> Products</div>
      <div class="card-value"><?php echo $row2
      ['tp']; ?></div>
      <div class="card-change up"><i class="fa-solid fa-arrow-trend-up"></i> +5% this month</div>
      <div class="card-bg-icon"><i class="fa-solid fa-boxes-stacked"></i></div>
    </div>
    <div class="card">
      <div class="card-icon purple"><i class="fa-solid fa-calendar-days"></i></div>
      <div class="card-label"><i class="fa-solid fa-circle-dot"></i> Bookings</div>
      <div class="card-value"><?php echo $row1['tc']; ?></div>
      <div class="card-change down"><i class="fa-solid fa-arrow-trend-down"></i> -2% this month</div>
      <div class="card-bg-icon"><i class="fa-solid fa-calendar-days"></i></div>
    </div>
  </div>
  

  <div class="bottom-grid">
    <div class="box">
      <div class="box-head">
        <div class="box-title"><i class="fa-solid fa-chart-area"></i> Booking Trends</div>
        <div class="box-tag"><i class="fa-solid fa-calendar-week"></i> Last 6 Months</div>
      </div>
      <canvas id="myChart" height="110"></canvas>
    </div>

    <div class="box">
      <div class="box-head">
        <div class="box-title"><i class="fa-solid fa-bolt"></i> Recent Activity</div>
      </div>
      <div class="act-item">
        <div class="act-icon blue"><i class="fa-solid fa-user-plus"></i></div>
        <div>
          <div class="act-text">New user registered</div>
          <div class="act-time"><i class="fa-regular fa-clock"></i> 2 minutes ago</div>
        </div>
      </div>
      <div class="act-item">
        <div class="act-icon green"><i class="fa-solid fa-rss"></i></div>
        <div>
          <div class="act-text">New subscription added</div>
          <div class="act-time"><i class="fa-regular fa-clock"></i> 15 minutes ago</div>
        </div>
      </div>
      <div class="act-item">
        <div class="act-icon amber"><i class="fa-solid fa-calendar-check"></i></div>
        <div>
          <div class="act-text">Booking #064 confirmed</div>
          <div class="act-time"><i class="fa-regular fa-clock"></i> 1 hour ago</div>
        </div>
      </div>
      <div class="act-item">
        <div class="act-icon red"><i class="fa-solid fa-triangle-exclamation"></i></div>
        <div>
          <div class="act-text">Product stock running low</div>
          <div class="act-time"><i class="fa-regular fa-clock"></i> 3 hours ago</div>
        </div>
      </div>
      <div class="act-item">
        <div class="act-icon purple"><i class="fa-solid fa-heart-pulse"></i></div>
        <div>
          <div class="act-text">Donation received</div>
          <div class="act-time"><i class="fa-regular fa-clock"></i> 5 hours ago</div>
        </div>
      </div>
    </div>
  </div>

</div>

<script>
const ctx = document.getElementById('myChart');
new Chart(ctx,{
  type:'line',
  data:{
    labels:['Jan','Feb','Mar','Apr','May','Jun'],
    datasets:[{
      label:'Bookings',
      data:[120,190,300,250,220,400],
      borderColor:'#4f8ef7',
      backgroundColor:'rgba(79,142,247,0.08)',
      fill:true,tension:0.4,
      pointBackgroundColor:'#4f8ef7',
      pointBorderColor:'#fff',
      pointBorderWidth:2,pointRadius:5,
    }]
  },
  options:{
    responsive:true,
    plugins:{legend:{display:false},tooltip:{backgroundColor:'#0f172a',titleColor:'#f0f4ff',bodyColor:'#94a3b8',padding:10,cornerRadius:8}},
    scales:{
      x:{grid:{color:'rgba(0,0,0,0.04)'},ticks:{color:'#94a3b8',font:{family:'Plus Jakarta Sans',size:12}}},
      y:{grid:{color:'rgba(0,0,0,0.04)'},ticks:{color:'#94a3b8',font:{family:'Plus Jakarta Sans',size:12}}}
    }
  }
});
</script>
</body>
</html>
