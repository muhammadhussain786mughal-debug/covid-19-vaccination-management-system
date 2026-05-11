<?php
include 'auth.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pediatrics Department | Medicure Grand</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #fffaff; }
    </style>
</head>
<body>
    <section class="py-24 px-10 max-w-7xl mx-auto">
        <a href="index.php" class="text-xs font-black uppercase tracking-widest text-slate-400 hover:text-purple-600"><i class="fas fa-arrow-left mr-2"></i> Back to Home</a>
        <div class="grid lg:grid-cols-2 gap-20 mt-16 items-center">
            <div class="grid grid-cols-2 gap-4">
                <img src="https://images.unsplash.com/photo-1584622650111-993a426fbf0a?w=400" class="rounded-3xl mt-12">
                <img src="https://images.unsplash.com/photo-1532938911079-1b06ac7ceec7?w=400" class="rounded-3xl">
            </div>
            <div>
                <span class="bg-purple-100 text-purple-700 px-4 py-1 rounded-full text-[10px] font-black uppercase tracking-widest">Child Care Unit</span>
                <h1 class="text-7xl font-black italic tracking-tighter mt-6 mb-8 text-slate-900">Bright <br> Futures.</h1>
                <p class="text-slate-500 text-lg leading-relaxed mb-10">Bacho ki sehat ke liye aik dostana aur sakoon-dah mahool. NICU support aur complete vaccination program ke sath hum bacho ka khayal rakhte hain.</p>
                <button onclick="window.location.href='booking.php?dept=Pediatrics'" class="bg-purple-600 text-white px-12 py-5 rounded-full font-black text-xs uppercase tracking-widest shadow-xl">Consult Child Specialist</button>
            </div>
        </div>
    </section>
</body>
</html>