<?php
include 'auth.php';
include('connection.php'); // Aapki connection file yahan include hai
$msg = "";

if(isset($_POST['submit_donation'])) {
    $p_id = "MG-BLD-" . rand(1000, 9999);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $cnic = mysqli_real_escape_string($conn, $_POST['cnic']);
    $blood = $_POST['blood'];
    $ml = $_POST['ml_volume'];
    $hb = $_POST['hb'];
    $weight = $_POST['weight'];
    $phone = $_POST['phone'];
    $history = mysqli_real_escape_string($conn, $_POST['history']);

    $sql = "INSERT INTO blood_donations (protocol_id, donor_name, cnic_identity, blood_group, ml_volume, hb_level, weight_kg, phone_no, medical_history) 
            VALUES ('$p_id', '$name', '$cnic', '$blood', '$ml', '$hb', '$weight', '$phone', '$history')";
    
    if(mysqli_query($conn, $sql)) {
        $msg = "Protocol Activated! ID: " . $p_id;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Portal | Medicure Grand</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; overflow-x: hidden; }

        /* LEFT SLIDER ANIMATION */
        #leftNav { transform: translateX(-100%); transition: 0.5s cubic-bezier(0.4, 0, 0.2, 1); }
        #leftNav.active { transform: translateX(0); }
        .overlay { opacity: 0; pointer-events: none; transition: 0.5s; background: rgba(15, 23, 42, 0.3); backdrop-filter: blur(5px); }
        .overlay.active { opacity: 1; pointer-events: auto; }

        /* PREMIUM COMPONENTS */
        .input-premium { background: #ffffff; border: 2px solid #e2e8f0; border-radius: 18px; padding: 16px; width: 100%; transition: 0.3s; font-weight: 600; }
        .input-premium:focus { border-color: #2563eb; outline: none; box-shadow: 0 10px 25px rgba(37, 99, 235, 0.05); }
        
        .label-premium { font-size: 10px; font-weight: 800; text-transform: uppercase; color: #94a3b8; margin-bottom: 8px; display: block; letter-spacing: 1.5px; margin-left: 5px; }

        .ml-card { cursor: pointer; border: 2px solid #f1f5f9; background: white; transition: 0.3s; border-radius: 25px; text-align: center; }
        input[type="radio"]:checked + .ml-card { border-color: #2563eb; background: #eff6ff; transform: scale(1.05); }
        
        .btn-donate { background: #0f172a; color: white; padding: 22px; border-radius: 25px; font-weight: 800; text-transform: uppercase; letter-spacing: 4px; transition: 0.4s; box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        .btn-donate:hover { background: #2563eb; transform: translateY(-3px); }
    </style>
</head>
<body class="flex min-h-screen">

    <div id="overlay" class="overlay fixed inset-0 z-[60]" onclick="toggleLeftNav()"></div>

    <aside id="leftNav" class="fixed top-0 left-0 h-full w-[300px] bg-white z-[70] shadow-2xl p-8 flex flex-col border-r">
        <div class="flex justify-between items-center mb-12">
            <h1 class="text-xl font-black italic text-blue-600">MEDICURE</h1>
            <button onclick="toggleLeftNav()" class="text-slate-300 hover:text-red-500"><i class="fas fa-times text-xl"></i></button>
        </div>
        <nav class="space-y-4 flex-grow">
            <a href="index.php" class="flex items-center gap-4 p-4 rounded-2xl text-slate-500 hover:bg-blue-50 transition font-bold"><i class="fas fa-house"></i> Home</a>
            <a href="#" class="flex items-center gap-4 p-4 rounded-2xl bg-blue-600 text-white font-bold shadow-lg shadow-blue-100"><i class="fas fa-heart"></i> Blood Donation</a>
            <a href="vaccination-request.php" class="flex items-center gap-4 p-4 rounded-2xl bg-blue-600 text-white font-bold shadow-lg shadow-blue-100"><i class="fas fa-heart"></i>Vaccination-request</a>
        </nav>
        <button class="w-full py-4 bg-slate-100 text-slate-400 rounded-2xl font-black text-[10px] tracking-widest mt-auto">SYSTEM LOGOUT</button>
    </aside>

    <main class="flex-grow">
        <header class="p-6 bg-white border-b flex justify-between items-center sticky top-0 z-50">
            <div class="flex items-center gap-4">
                <button onclick="toggleLeftNav()" class="w-12 h-12 bg-slate-50 text-slate-400 rounded-2xl flex items-center justify-center hover:bg-blue-600 hover:text-white transition shadow-sm">
                    <i class="fas fa-bars-staggered"></i>
                </button>
                <h2 class="text-xl font-black italic text-slate-800 uppercase">Grand <span class="text-blue-600">Nexus.</span></h2>
            </div>
            <a href="index.php" class="px-6 py-2.5 bg-slate-900 text-white rounded-full text-[10px] font-black uppercase tracking-widest hover:bg-blue-600 transition">Home</a>
        </header>

        <div class="p-6 lg:p-12 max-w-5xl mx-auto">
            <?php if($msg): ?>
                <div class="bg-blue-600 text-white p-6 rounded-[30px] mb-8 flex justify-between items-center shadow-xl animate-bounce">
                    <span class="font-bold text-sm uppercase tracking-wider"><?= $msg ?></span>
                    <i class="fas fa-check-double"></i>
                </div>
            <?php endif; ?>

            <form action="" method="POST" class="space-y-12">
                
                <div class="bg-white p-8 lg:p-10 rounded-[45px] shadow-sm border border-slate-100">
                    <h3 class="label-premium mb-8 text-blue-600">01. Select Donation Volume (Milliliters)</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <label>
                            <input type="radio" name="ml_volume" value="350ml" class="hidden" checked>
                            <div class="ml-card p-10">
                                <p class="font-black text-3xl text-slate-800 italic">350 <span class="text-xs uppercase">ml</span></p>
                                <p class="text-[9px] font-bold text-slate-400 uppercase mt-2">Standard Unit</p>
                            </div>
                        </label>
                        <label>
                            <input type="radio" name="ml_volume" value="450ml" class="hidden">
                            <div class="ml-card p-10">
                                <p class="font-black text-3xl text-slate-800 italic">450 <span class="text-xs uppercase">ml</span></p>
                                <p class="text-[9px] font-bold text-slate-400 uppercase mt-2">Premium Unit</p>
                            </div>
                        </label>
                        <label>
                            <input type="radio" name="ml_volume" value="500ml" class="hidden">
                            <div class="ml-card p-10">
                                <p class="font-black text-3xl text-slate-800 italic">500 <span class="text-xs uppercase">ml</span></p>
                                <p class="text-[9px] font-bold text-slate-400 uppercase mt-2">Emergency Unit</p>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="bg-white p-8 lg:p-10 rounded-[45px] shadow-sm border border-slate-100">
                    <h3 class="label-premium mb-10">02. Bio-Clinical Integrity Labels</h3>
                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                        <div>
                            <label class="label-premium">Donor Full Name</label>
                            <input type="text" name="name" required class="input-premium" placeholder="Abdullah Tariq">
                        </div>
                        <div>
                            <label class="label-premium">National Identity (CNIC)</label>
                            <input type="text" name="cnic" required class="input-premium" placeholder="42xxx-xxxxxxx-x">
                        </div>
                        <div>
                            <label class="label-premium">Blood Group</label>
                            <select name="blood" class="input-premium appearance-none">
                                <option>A+</option><option>O-</option><option>B+</option><option>AB+</option>
                            </select>
                        </div>
                        <div>
                            <label class="label-premium">Hb Level (Hemoglobin)</label>
                            <input type="number" step="0.1" name="hb" class="input-premium" placeholder="e.g. 14.5">
                        </div>
                        <div>
                            <label class="label-premium">Body Weight (KG)</label>
                            <input type="number" name="weight" required class="input-premium" placeholder="Min 50kg">
                        </div>
                        <div>
                            <label class="label-premium">Phone Link</label>
                            <input type="tel" name="phone" required class="input-premium" placeholder="+92 3XX XXXXXXX">
                        </div>
                        <div class="md:col-span-3">
                            <label class="label-premium">Clinical History & Observations</label>
                            <textarea name="history" rows="3" class="input-premium resize-none" placeholder="Allergies, surgeries, or medication notes..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row gap-6 pb-10">
                    <button type="submit" name="submit_donation" class="flex-grow btn-donate">
                        Register Donation Protocol
                    </button>
                    <a href="index.php" class="px-12 py-6 bg-white border border-slate-200 rounded-[25px] text-slate-400 font-black uppercase text-[10px] tracking-widest text-center flex items-center justify-center hover:bg-slate-50">
                        Discard
                    </a>
                </div>
            </form>
        </div>
    </main>

    <script>
        function toggleLeftNav() {
            document.getElementById('leftNav').classList.toggle('active');
            document.getElementById('overlay').classList.toggle('active');
        }
    </script>
</body>
</html>