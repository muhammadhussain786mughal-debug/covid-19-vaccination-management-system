<?php
include 'auth.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Neurology Department | Medicure Grand</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #fcfdfe; }
    </style>
</head>
<body>
    <section class="py-24 px-10 max-w-7xl mx-auto">
        <a href="index.php" class="text-xs font-black uppercase tracking-widest text-slate-400 hover:text-blue-600"><i class="fas fa-arrow-left mr-2"></i> Back to Home</a>
        <div class="grid lg:grid-cols-2 gap-20 mt-16 items-center">
            <div>
                <span class="bg-indigo-100 text-indigo-700 px-4 py-1 rounded-full text-[10px] font-black uppercase tracking-widest">Neuro-Science Unit</span>
                <h1 class="text-7xl font-black italic tracking-tighter mt-6 mb-8 text-slate-900">Advanced <br> Brain Care.</h1>
                <p class="text-slate-500 text-lg leading-relaxed mb-10">Hum latest MRI-Guided Technology aur robotic neurosurgery ke zariay dimaghi amraaz ka ilaaj karte hain. Stroke prevention aur epilepsy management hamari specialty hai.</p>
                <div class="space-y-4">
                    <div class="p-4 bg-white border border-slate-100 rounded-2xl shadow-sm flex items-center gap-4">
                        <i class="fas fa-microchip text-indigo-600"></i> <span class="font-bold">AI-Powered Diagnostic Imaging</span>
                    </div>
                    <div class="p-4 bg-white border border-slate-100 rounded-2xl shadow-sm flex items-center gap-4">
                        <i class="fas fa-user-md text-indigo-600"></i> <span class="font-bold">Top 1% Global Neurosurgeons</span>
                    </div>
                </div>
                <button onclick="window.location.href='booking.php?dept=Neurology'" class="mt-12 bg-indigo-600 text-white px-12 py-5 rounded-full font-black text-xs uppercase tracking-widest shadow-xl">Request Consultation</button>
            </div>
            <img src="https://images.unsplash.com/photo-1559757175-5700dde675bc?w=800" class="rounded-[60px] shadow-2xl">
        </div>
    </section>
</body>
</html>