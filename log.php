<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Navbar</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Plus Jakarta Sans', sans-serif;
            background:#f8fafc;
        }

        /* ===== NAVBAR ===== */

        .mg-nav{
            position:fixed;
            top:0;
            left:0;
            width:100%;
            height:85px;
            padding:0 2rem;
            display:flex;
            align-items:center;
            background:rgba(255,255,255,0.85);
            backdrop-filter:blur(20px);
            border-bottom:1px solid #e2e8f0;
            z-index:999;
            transition:0.3s;
        }

        .mg-nav.scrolled{
            height:70px;
            background:white;
            box-shadow:0 10px 30px rgba(0,0,0,0.05);
        }

        .nav-inner{
            width:100%;
            max-width:1400px;
            margin:auto;
            display:flex;
            align-items:center;
            justify-content:space-between;
        }

        /* ===== LOGO ===== */

        .logo-text{
            display:flex;
            align-items:center;
            gap:12px;
            text-decoration:none;
            font-size:1.2rem;
            font-weight:900;
            font-style:italic;
            color:#0f172a;
            letter-spacing:-1px;
        }

        .logo-icon{
            width:42px;
            height:42px;
            border-radius:12px;
            background:#2563eb;
            display:flex;
            align-items:center;
            justify-content:center;
            color:white;
            box-shadow:0 8px 20px rgba(37,99,235,0.3);
        }

        /* ===== DESKTOP LINKS ===== */

        .nav-links{
            display:flex;
            align-items:center;
            gap:10px;
            list-style:none;
        }

        .nav-link{
            padding:12px 18px;
            border-radius:12px;
            text-decoration:none;
            color:#64748b;
            font-size:12px;
            font-weight:800;
            text-transform:uppercase;
            letter-spacing:1px;
            transition:0.3s;
        }

        .nav-link:hover{
            background:#eff6ff;
            color:#2563eb;
        }

        /* ===== MOBILE TOGGLE ===== */

        .mob-toggle{
            display:none;
            width:45px;
            height:45px;
            border:none;
            border-radius:12px;
            background:#f1f5f9;
            flex-direction:column;
            align-items:center;
            justify-content:center;
            gap:5px;
            cursor:pointer;
        }

        .mob-toggle span{
            width:20px;
            height:2px;
            background:#0f172a;
            border-radius:10px;
            transition:0.3s;
        }

        .mob-toggle.open span:nth-child(1){
            transform:translateY(7px) rotate(45deg);
        }

        .mob-toggle.open span:nth-child(2){
            opacity:0;
        }

        .mob-toggle.open span:nth-child(3){
            transform:translateY(-7px) rotate(-45deg);
        }

        /* ===== MOBILE MENU ===== */

        .mob-menu{
            position:fixed;
            top:85px;
            left:0;
            width:100%;
            background:white;
            padding:1rem;
            border-bottom:1px solid #e2e8f0;
            display:none;
            flex-direction:column;
            gap:10px;
            z-index:998;
        }

        .mob-menu.open{
            display:flex;
        }

        .mob-nav-item{
            padding:14px 16px;
            border-radius:14px;
            text-decoration:none;
            color:#475569;
            font-size:13px;
            font-weight:700;
            text-transform:uppercase;
            letter-spacing:1px;
            transition:0.3s;
        }

        .mob-nav-item:hover{
            background:#eff6ff;
            color:#2563eb;
        }

        /* ===== RESPONSIVE ===== */

        @media(max-width:768px){

            .nav-links{
                display:none;
            }

            .mob-toggle{
                display:flex;
            }

            .mg-nav{
                height:75px;
                padding:0 1rem;
            }

            .mob-menu{
                top:75px;
            }

            .logo-text{
                font-size:1rem;
            }

            .logo-icon{
                width:36px;
                height:36px;
            }

        }

    </style>
</head>

<body>

<!-- ===== NAVBAR ===== -->

<nav class="mg-nav" id="mainNav">

    <div class="nav-inner">

        <!-- LOGO -->

        <a href="index.php" class="logo-text">

            <div class="logo-icon">
                <i class="fas fa-plus"></i>
            </div>

            MEDICURE
            <span class="text-blue-600">GRAND</span>

        </a>

        <!-- DESKTOP LINKS -->

        <ul class="nav-links">

            <li>
                <a href="index2.php" class="nav-link">
                    Home
                </a>
            </li>

            <li>
                <a href="login.php" class="nav-link">
                    Login
                </a>
            </li>

            <li>
                <a href="register.php" class="nav-link">
                    Register
                </a>
            </li>

        </ul>

        <!-- MOBILE BUTTON -->

        <button class="mob-toggle" id="mobToggle" onclick="toggleMobMenu()">

            <span></span>
            <span></span>
            <span></span>

        </button>

    </div>

</nav>

<!-- ===== MOBILE MENU ===== -->

<div class="mob-menu" id="mobMenu">

    <a href="index2.php" class="mob-nav-item">
        <i class="fas fa-home mr-2 text-blue-500"></i>
        Home
    </a>

    <a href="login.php" class="mob-nav-item">
        <i class="fas fa-right-to-bracket mr-2 text-green-500"></i>
        Login
    </a>

    <a href="register.php" class="mob-nav-item">
        <i class="fas fa-user-plus mr-2 text-purple-500"></i>
        Register
    </a>

</div>

<script>

    const mobMenu = document.getElementById('mobMenu');
    const mobToggle = document.getElementById('mobToggle');

    let mobOpen = false;

    function toggleMobMenu(){

        if(mobOpen){

            mobMenu.classList.remove('open');
            mobToggle.classList.remove('open');

            mobOpen = false;

        }
        else{

            mobMenu.classList.add('open');
            mobToggle.classList.add('open');

            mobOpen = true;

        }

    }

    // Navbar Scroll Effect

    const nav = document.getElementById('mainNav');

    window.addEventListener('scroll', ()=>{

        if(window.scrollY > 30){

            nav.classList.add('scrolled');

        }
        else{

            nav.classList.remove('scrolled');

        }

    });

</script>

</body>
</html>