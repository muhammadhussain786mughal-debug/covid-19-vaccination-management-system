<?php
include 'connection.php';
// Variable ka naam $row se badal kar $cart_data kar diya
$sql_c = "SELECT COUNT(*) as cu FROM `cart`";
$result_c = mysqli_query($conn, $sql_c);
$cart_data = mysqli_fetch_array($result_c);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medicure Grand | Pro Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #fbfcfd; }

        /* ─── NAVBAR BASE ─── */
        .mg-nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 9999;
            padding: 0 2.5rem; height: 85px; display: flex; align-items: center;
            background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(25px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .mg-nav.scrolled {
            height: 70px;
            background: rgba(255, 255, 255, 0.98);
            box-shadow: 0 10px 40px -10px rgba(0,0,0,0.06);
        }
        .nav-inner {
            max-width: 1440px; width: 100%; margin: 0 auto;
            display: flex; align-items: center; justify-content: space-between; gap: 1rem;
        }

        /* Logo */
        .logo-text {
            font-size: 1.2rem; font-weight: 900; letter-spacing: -0.04em;
            text-transform: uppercase; font-style: italic; color: #0f172a;
            text-decoration: none; display: flex; align-items: center; gap: 12px;
            flex-shrink: 0;
        }
        .logo-icon {
            width: 42px; height: 42px; background: #2563eb; border-radius: 12px;
            display: flex; align-items: center; justify-content: center; color: white;
            box-shadow: 0 8px 20px -5px rgba(37, 99, 235, 0.3); flex-shrink: 0;
        }

        /* Desktop Nav Links */
        .nav-links { display: flex; align-items: center; gap: 4px; list-style: none; }
        .nav-link {
            padding: 10px 15px; font-size: 10.5px; font-weight: 800;
            letter-spacing: 0.1em; text-transform: uppercase; color: #64748b;
            text-decoration: none; border-radius: 12px; transition: 0.3s; cursor: pointer;
            white-space: nowrap;
        }
        .nav-link:hover { color: #2563eb; background: #f1f5f9; }

        /* Dropdowns */
        .dropdown { position: relative; }
        .dropdown-menu {
            position: absolute; top: 100%; left: 50%;
            transform: translateX(-50%) translateY(10px);
            opacity: 0; visibility: hidden; transition: 0.3s; min-width: 220px;
            background: white; border-radius: 20px; padding: 10px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.1); border: 1px solid #f1f5f9;
        }
        .dropdown:hover .dropdown-menu {
            opacity: 1; visibility: visible;
            transform: translateX(-50%) translateY(5px);
        }
        .drop-item {
            display: flex; align-items: center; gap: 12px; padding: 12px;
            color: #475569; text-decoration: none; font-size: 13px; font-weight: 700;
            border-radius: 14px; transition: 0.2s;
        }
        .drop-item:hover { background: #eff6ff; color: #2563eb; transform: translateX(5px); }

        /* Right side buttons */
        .nav-right { display: flex; align-items: center; gap: 12px; flex-shrink: 0; }

        .emergency-btn {
            display: flex; align-items: center; gap: 8px;
            padding: 9px 16px;
            background: #fff1f2; color: #e11d48;
            border-radius: 12px; font-size: 10px; font-weight: 900;
            text-transform: uppercase; letter-spacing: 0.08em;
            border: 1px solid #ffe4e6; text-decoration: none;
            transition: all 0.3s; white-space: nowrap;
        }
        .emergency-btn:hover { background: #e11d48; color: white; }
        .emg-dot { width: 6px; height: 6px; background: #e11d48; border-radius: 50%; animation: pulse 1.5s infinite; }
        .emergency-btn:hover .emg-dot { background: white; }
        @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:0.4} }

        /* Dashboard Toggle Button */
        .dash-toggle {
            width: 48px; height: 48px; background: #0f172a; border-radius: 14px;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            gap: 4px; cursor: pointer; border: none; transition: 0.3s; flex-shrink: 0;
        }
        .dash-toggle span { width: 22px; height: 2px; background: white; border-radius: 5px; transition: 0.3s; }
        .dash-toggle:hover { background: #2563eb; transform: translateY(-2px); }

        .book-btn {
            background: #2563eb; color: white; padding: 12px 24px;
            border-radius: 14px; font-weight: 900; font-size: 10px;
            text-transform: uppercase; letter-spacing: 0.12em;
            text-decoration: none; transition: all 0.3s;
            box-shadow: 0 8px 20px -5px rgba(37,99,235,0.35);
            white-space: nowrap;
        }
        .book-btn:hover { background: #0f172a; }

        /* ─── MOBILE HAMBURGER ─── */
        .mob-toggle {
            display: none;
            width: 44px; height: 44px; background: #f8fafc;
            border: 1px solid #e2e8f0; border-radius: 12px;
            flex-direction: column; align-items: center; justify-content: center;
            gap: 5px; cursor: pointer; flex-shrink: 0;
        }
        .mob-toggle span { width: 20px; height: 2px; background: #0f172a; border-radius: 5px; transition: 0.3s; }
        .mob-toggle.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
        .mob-toggle.open span:nth-child(2) { opacity: 0; }
        .mob-toggle.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

        /* ─── MOBILE MENU DRAWER ─── */
        .mob-menu {
            display: none;
            position: fixed; top: 85px; left: 0; right: 0;
            background: rgba(255,255,255,0.98); backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(226,232,240,0.8);
            padding: 1.5rem;
            z-index: 9998;
            max-height: calc(100vh - 85px);
            overflow-y: auto;
            transform: translateY(-10px);
            opacity: 0;
            transition: all 0.35s cubic-bezier(0.4,0,0.2,1);
            pointer-events: none;
        }
        .mob-menu.open {
            transform: translateY(0);
            opacity: 1;
            pointer-events: all;
        }

        /* Mobile nav items */
        .mob-nav-item {
            display: flex; align-items: center; justify-content: space-between;
            padding: 13px 16px; color: #475569; text-decoration: none;
            font-size: 13px; font-weight: 700; border-radius: 14px;
            transition: 0.2s; cursor: pointer; border: none; background: none;
            width: 100%; text-transform: uppercase; letter-spacing: 0.08em;
        }
        .mob-nav-item:hover { background: #eff6ff; color: #2563eb; }
        .mob-nav-item.active { background: #eff6ff; color: #2563eb; }

        /* Mobile sub-menu */
        .mob-submenu {
            overflow: hidden; max-height: 0; transition: max-height 0.3s ease;
            padding-left: 12px;
        }
        .mob-submenu.open { max-height: 300px; }
        .mob-sub-item {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 14px; color: #64748b; text-decoration: none;
            font-size: 12.5px; font-weight: 600; border-radius: 10px;
            transition: 0.2s; margin-bottom: 2px;
        }
        .mob-sub-item::before { content: ''; width: 4px; height: 4px; background: #cbd5e1; border-radius: 50%; flex-shrink: 0; }
        .mob-sub-item:hover { background: #eff6ff; color: #2563eb; }
        .mob-sub-item:hover::before { background: #2563eb; }

        /* Mobile bottom actions */
        .mob-actions {
            display: flex; gap: 10px; margin-top: 1.25rem;
            padding-top: 1.25rem;
            border-top: 1px solid #f1f5f9;
        }
        .mob-emergency {
            flex: 1; display: flex; align-items: center; justify-content: center; gap: 8px;
            padding: 12px; background: #fff1f2; color: #e11d48;
            border-radius: 14px; font-size: 11px; font-weight: 800;
            text-transform: uppercase; letter-spacing: 0.08em;
            border: 1px solid #ffe4e6; text-decoration: none; transition: 0.3s;
        }
        .mob-emergency:hover { background: #e11d48; color: white; }
        .mob-book {
            flex: 1; display: flex; align-items: center; justify-content: center;
            padding: 12px; background: #2563eb; color: white;
            border-radius: 14px; font-size: 11px; font-weight: 800;
            text-transform: uppercase; letter-spacing: 0.08em;
            text-decoration: none; transition: 0.3s;
            box-shadow: 0 6px 16px -4px rgba(37,99,235,0.4);
        }
        .mob-book:hover { background: #0f172a; }

        /* Divider */
        .mob-divider { height: 1px; background: #f1f5f9; margin: 8px 0; }

        /* ─── USER SIDEBAR ─── */
        #userSidebar {
            position: fixed; top: 0; right: -400px; width: 360px; height: 100vh;
            background: white; z-index: 10001; transition: 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 40px 30px; box-shadow: -15px 0 50px rgba(0,0,0,0.06);
            display: flex; flex-direction: column; overflow-y: auto;
        }
        #userSidebar.open { right: 0; }
        .overlay {
            position: fixed; inset: 0; background: rgba(15, 23, 42, 0.2);
            backdrop-filter: blur(8px); z-index: 10000;
            opacity: 0; pointer-events: none; transition: 0.4s;
        }
        .overlay.active { opacity: 1; pointer-events: all; }

        .dash-link {
            display: flex; align-items: center; gap: 15px; padding: 14px 18px;
            color: #475569; text-decoration: none; font-size: 14px; font-weight: 700;
            border-radius: 16px; transition: 0.3s; margin-bottom: 4px;
        }
        .dash-link i {
            width: 34px; height: 34px; background: #f8fafc; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: #2563eb; transition: 0.3s; flex-shrink: 0;
        }
        .dash-link:hover { background: #eff6ff; color: #2563eb; }
        .dash-link:hover i { background: #2563eb; color: white; }
        .logout-btn { margin-top: auto; background: #fff1f2; color: #e11d48 !important; border: 1px solid #ffe4e6; }
        .logout-btn:hover { background: #e11d48 !important; color: white !important; }
        .logout-btn:hover i { background: white !important; color: #e11d48 !important; }

        /* Scroll Progress */
        .scroll-bar {
            position: fixed; top: 0; left: 0; height: 3px;
            background: linear-gradient(to right, #2563eb, #60a5fa);
            z-index: 10002; width: 0%; transition: width 0.1s;
        }

        /* ─── RESPONSIVE BREAKPOINTS ─── */
        @media (max-width: 1100px) {
            .nav-links { display: none; }
            .emergency-btn { display: none; }
            .book-btn { display: none; }
            .mob-toggle { display: flex; }
            .mob-menu { display: block; }
        }

        @media (max-width: 768px) {
            .mg-nav { padding: 0 1.25rem; height: 72px; }
            .mg-nav.scrolled { height: 60px; }
            .mob-menu { top: 72px; max-height: calc(100vh - 72px); }
            .logo-text { font-size: 1rem; gap: 9px; }
            .logo-icon { width: 36px; height: 36px; border-radius: 10px; font-size: 13px; }
            #userSidebar { width: 100%; right: -100%; padding: 30px 20px; }
        }

        @media (max-width: 480px) {
            .mg-nav { padding: 0 1rem; }
            .dash-toggle { width: 40px; height: 40px; border-radius: 11px; }
            .dash-toggle span { width: 18px; }
        }
    </style>
</head>
<body>

<div class="scroll-bar" id="scrollBar"></div>
<div class="overlay" id="overlay" onclick="closeSidebar()"></div>

<!-- ═══ USER SIDEBAR ═══ -->
<div id="userSidebar">
    <div class="flex justify-between items-center mb-10">
        <div>
            <h2 class="text-xl font-black italic text-slate-900 uppercase leading-none">User <span class="text-blue-600">Portal</span></h2>
            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-1">Management Center</p>
        </div>
        <button onclick="closeSidebar()" class="w-10 h-10 flex items-center justify-center rounded-full bg-slate-50 text-slate-400 hover:text-red-500 transition-all">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <?php 
    
    $uid=$_SESSION['uid'];
    $sql1="SELECT `Last name`, `Image` FROM `register` WHERE `uid` = $uid ";
    $result1=mysqli_query($conn,$sql1);
    $row=mysqli_fetch_assoc($result1);

    
    
    ?>
    <div class="bg-slate-50 p-5 rounded-2xl border border-slate-100 mb-8 flex items-center gap-4">
        <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center text-white font-bold shadow-lg shadow-blue-200 flex-shrink-0"><img src="uploads/<?php echo $row['Image'] ?>" height="50px" width="50px" alt=""></div>
        <div>
            <h4 class="font-bold text-slate-900 leading-none"><?php echo $row['Last name'] ?></h4>
            <p class="text-[10px] font-bold text-blue-600 uppercase mt-1">Verified Member</p>
        </div>
    </div>

    <nav class="flex flex-col flex-1">
        <a href="vaccination-request.php" class="dash-link"><i class="fas fa-syringe"></i> Vaccination Request</a>
        <a href="booking.php" class="dash-link"><i class="fas fa-calendar-check"></i> My Appointments</a>
        <a href="myorders.php" class="dash-link"><i class="fas fa-box"></i> Pharmacy Orders</a>
        <a href="blood-donation.php" class="dash-link"><i class="fas fa-tint"></i> Blood Donation</a>

        <a href="logout.php" onclick="return confirm('Bhai, Logout karna hai?')" class="dash-link logout-btn" style="margin-top:auto;">
            <i class="fas fa-power-off"></i> Logout Account
        </a>
    </nav>
</div>

<!-- ═══ NAVBAR ═══ -->
<nav class="mg-nav" id="mainNav">
    <div class="nav-inner">

        <!-- Logo -->
        <a href="index.php" class="logo-text">
            <div class="logo-icon"><i class="fas fa-plus"></i></div>
            MEDICURE<span class="text-blue-600">GRAND</span>
        </a>

        <!-- Desktop Links -->
        <ul class="nav-links">
            <li><a href="index.php" class="nav-link">Home</a></li>

            <li class="dropdown">
                <span class="nav-link">Departments <i class="fas fa-chevron-down text-[8px] ml-1"></i></span>
                <div class="dropdown-menu">
                    <a href="cardiology.php" class="drop-item"><i class="fas fa-heart text-red-400 text-xs"></i> Cardiology</a>
                    <a href="neurology.php" class="drop-item"><i class="fas fa-brain text-purple-400 text-xs"></i> Neurology</a>
                    <a href="orthopedics.php" class="drop-item"><i class="fas fa-bone text-amber-400 text-xs"></i> Orthopedics</a>
                    <a href="pediatrics.php" class="drop-item"><i class="fas fa-bone text-amber-400 text-xs"></i> Pediatics</a>
                </div>
            </li>

            <li class="dropdown">
                <span class="nav-link">Prevention <i class="fas fa-chevron-down text-[8px] ml-1"></i></span>
                <div class="dropdown-menu">
                    <a href="prevention.php" class="drop-item"><i class="fas fa-shield-heart text-green-400 text-xs"></i> Prevention Hub</a>
                    <a href="prevention-immunity.php" class="drop-item"><i class="fas fa-virus-slash text-blue-400 text-xs"></i> Immunity</a>
                    <a href="prevention-longevity.php" class="drop-item"><i class="fas fa-virus-slash text-blue-400 text-xs"></i> Longetivity</a>
                    <a href="prevention-mindset.php" class="drop-item"><i class="fas fa-virus-slash text-blue-400 text-xs"></i> Mindset</a>
                    <a href="prevention-nutrition.php" class="drop-item"><i class="fas fa-virus-slash text-blue-400 text-xs"></i> Nutrition</a>
                </div>
            </li>

            <li><a href="donate.php" class="nav-link">Donate</a></li>
            <li><a href="doctors.php" class="nav-link">Doctors</a></li>
            <li><a href="shop.php" class="nav-link">Shop</a></li>

            <li class="dropdown">
                <span class="nav-link">Explore <i class="fas fa-chevron-down text-[8px] ml-1"></i></span>
                <div class="dropdown-menu">
                    <a href="gallery.php" class="drop-item"><i class="fas fa-images text-pink-400 text-xs"></i> Gallery</a>
                    <a href="blog.php" class="drop-item"><i class="fas fa-newspaper text-blue-400 text-xs"></i> Blog</a>
                    <a href="about.php" class="drop-item"><i class="fas fa-info-circle text-slate-400 text-xs"></i> About Us</a>
                </div>
            </li>
            <li>
<li>
    <a href="cart.php">
        <i class="fa fa-shopping-cart"></i>
        <span><?php echo $cart_data['cu']; ?></span>
    </a>
</li>
            </li>
        </ul>

        <!-- Desktop Right -->
        <div class="nav-right">
            <a href="contact.php" class="emergency-btn">
                <span class="emg-dot"></span> Emergency
            </a>

            <!-- Mobile Hamburger -->
            <button class="mob-toggle" id="mobToggle" onclick="toggleMobMenu()" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>

            <button class="dash-toggle" title="User Portal" onclick="toggleSidebar()">
                <span></span><span></span><span></span>
            </button>

            <a href="booking.php" class="book-btn">Book Now</a>
        </div>

    </div>
</nav>

<div class="mob-menu" id="mobMenu">

    <a href="index.php" class="mob-nav-item">
        <span><i class="fas fa-home mr-2 text-blue-500 text-xs"></i>Home</span>
    </a>

    <a href="cart.php" class="mob-nav-item">
        <span>
            <i class="fa fa-shopping-cart mr-2 text-blue-500 text-xs"></i>Cart 
            <span class="ml-2 bg-blue-600 text-white text-[10px] px-2 py-0.5 rounded-full"><?php echo $cart_data['cu']; ?></span>
        </span>
    </a>

    <div class="mob-divider"></div>

    <button class="mob-nav-item" onclick="toggleMobSub('sub-dept', this)">
        <span><i class="fas fa-hospital mr-2 text-blue-500 text-xs"></i>Departments</span>
        <i class="fas fa-chevron-down text-xs text-slate-400 transition-transform"></i>
    </button>
    <div class="mob-submenu" id="sub-dept">
        <a href="cardiology.php" class="mob-sub-item">Cardiology</a>
        <a href="neurology.php" class="mob-sub-item">Neurology</a>
        <a href="orthopedics.php" class="mob-sub-item">Orthopedics</a>
        <a href="pediatrics.php" class="mob-sub-item">Pediatrics</a>
    </div>

    <button class="mob-nav-item" onclick="toggleMobSub('sub-prev', this)">
        <span><i class="fas fa-shield-heart mr-2 text-green-500 text-xs"></i>Prevention</span>
        <i class="fas fa-chevron-down text-xs text-slate-400 transition-transform"></i>
    </button>
    <div class="mob-submenu" id="sub-prev">
        <a href="prevention.php" class="mob-sub-item">Prevention Hub</a>
        <a href="prevention-immunity.php" class="mob-sub-item">Immunity</a>
        <a href="prevention-longevity.php" class="mob-sub-item">Longevity</a>
        <a href="prevention-mindset.php" class="mob-sub-item">Mindset</a>
        <a href="prevention-nutrition.php" class="mob-sub-item">Nutrition</a>
    </div>

    <div class="mob-divider"></div>

    <a href="donate.php" class="mob-nav-item">
        <span><i class="fas fa-hand-holding-heart mr-2 text-red-500 text-xs"></i>Donate</span>
    </a>
    <a href="doctors.php" class="mob-nav-item">
        <span><i class="fas fa-user-doctor mr-2 text-blue-500 text-xs"></i>Doctors</span>
    </a>
    <a href="shop.php" class="mob-nav-item">
        <span><i class="fas fa-bag-shopping mr-2 text-purple-500 text-xs"></i>Shop</span>
    </a>

    <div class="mob-divider"></div>

    <button class="mob-nav-item" onclick="toggleMobSub('sub-exp', this)">
        <span><i class="fas fa-compass mr-2 text-amber-500 text-xs"></i>Explore</span>
        <i class="fas fa-chevron-down text-xs text-slate-400 transition-transform"></i>
    </button>
    <div class="mob-submenu" id="sub-exp">
        <a href="gallery.php" class="mob-sub-item">Gallery</a>
        <a href="blog.php" class="mob-sub-item">Blog</a>
        <a href="about.php" class="mob-sub-item">About Us</a>
    </div>

    <div class="mob-actions">
        <a href="contact.php" class="mob-emergency">
            <span class="emg-dot"></span> Emergency
        </a>
        <a href="booking.php" class="mob-book">
            <i class="fas fa-calendar-plus mr-1"></i> Book Now
        </a>
    </div>

</div>
</div>



<script>
    const nav      = document.getElementById('mainNav');
    const sidebar  = document.getElementById('userSidebar');
    const overlay  = document.getElementById('overlay');
    const scrollBar= document.getElementById('scrollBar');
    const mobMenu  = document.getElementById('mobMenu');
    const mobToggle= document.getElementById('mobToggle');
    let mobOpen    = false;

    /* ── Sidebar ── */
    function toggleSidebar() {
        sidebar.classList.add('open');
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
        // close mob menu if open
        if (mobOpen) closeMobMenu();
    }
    function closeSidebar() {
        sidebar.classList.remove('open');
        overlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    /* ── Mobile Menu ── */
    function toggleMobMenu() {
        mobOpen ? closeMobMenu() : openMobMenu();
    }
    function openMobMenu() {
        mobOpen = true;
        mobMenu.classList.add('open');
        mobToggle.classList.add('open');
        document.body.style.overflow = 'hidden';
    }
    function closeMobMenu() {
        mobOpen = false;
        mobMenu.classList.remove('open');
        mobToggle.classList.remove('open');
        document.body.style.overflow = '';
    }

    /* ── Mobile Sub-menus ── */
    function toggleMobSub(id, btn) {
        const sub   = document.getElementById(id);
        const arrow = btn.querySelector('i.fa-chevron-down');
        const isOpen= sub.classList.contains('open');

        // close all first
        document.querySelectorAll('.mob-submenu.open').forEach(el => el.classList.remove('open'));
        document.querySelectorAll('.mob-nav-item.active').forEach(el => el.classList.remove('active'));
        document.querySelectorAll('.mob-nav-item i.fa-chevron-down').forEach(el => el.style.transform = '');

        if (!isOpen) {
            sub.classList.add('open');
            btn.classList.add('active');
            if (arrow) arrow.style.transform = 'rotate(180deg)';
        }
    }

    /* ── Scroll: shrink + progress bar ── */
    window.addEventListener('scroll', () => {
        if (window.scrollY > 30) nav.classList.add('scrolled');
        else nav.classList.remove('scrolled');

        const winScroll = document.documentElement.scrollTop;
        const height    = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        scrollBar.style.width = height > 0 ? (winScroll / height * 100) + '%' : '0%';
    });

    /* ── Close mob menu on resize to desktop ── */
    window.addEventListener('resize', () => {
        if (window.innerWidth > 1100 && mobOpen) closeMobMenu();
    });
</script>

</body>
</html>