<?php
include 'auth.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Orthopedics Department | Medicure Grand</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #fdfdfd; }
    </style>
</head>
<body>
    <section class="py-24 px-10 max-w-7xl mx-auto">
        <a href="index.php" class="text-xs font-black uppercase tracking-widest text-slate-400 hover:text-emerald-600"><i class="fas fa-arrow-left mr-2"></i> Back to Home</a>
        <div class="grid lg:grid-cols-2 gap-20 mt-16 items-center">
            <div>
                <span class="bg-emerald-100 text-emerald-700 px-4 py-1 rounded-full text-[10px] font-black uppercase tracking-widest">Mobility Specialist</span>
                <h1 class="text-7xl font-black italic tracking-tighter mt-6 mb-8 text-slate-900">Total <br> Mobility.</h1>
                <p class="text-slate-500 text-lg leading-relaxed mb-10">Joint replacement surgeries (Knee & Hip) aur sports injuries ke liye advanced physiotherapy aur surgical options available hain.</p>
                <ul class="space-y-4">
                    <li class="flex items-center gap-3 font-bold text-slate-700"><i class="fas fa-check-circle text-emerald-500"></i> Robotic Joint Replacement</li>
                    <li class="flex items-center gap-3 font-bold text-slate-700"><i class="fas fa-check-circle text-emerald-500"></i> Sports Injury Rehabilitation</li>
                    <li class="flex items-center gap-3 font-bold text-slate-700"><i class="fas fa-check-circle text-emerald-500"></i> Spinal Alignment Therapy</li>
                </ul>
                <button onclick="window.location.href='booking.php?dept=Orthopedics'" class="mt-12 bg-emerald-600 text-white px-12 py-5 rounded-full font-black text-xs uppercase tracking-widest shadow-xl">Book Specialist</button>
            </div>
            <img src="https://images.unsplash.com/photo-1579154235602-3c2c2992d231?w=800" class="rounded-[60px] shadow-2xl">
        </div>
    </section>
</body>
</html>