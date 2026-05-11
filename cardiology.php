<?php
include 'auth.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cardiology Department | Medicure Grand</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #fffbff; }
    </style>
</head>
<body>
    <section class="py-24 px-10 max-w-7xl mx-auto">
        <a href="index.php" class="text-xs font-black uppercase tracking-widest text-slate-400 hover:text-rose-600"><i class="fas fa-arrow-left mr-2"></i> Back to Home</a>
        <div class="grid lg:grid-cols-2 gap-20 mt-16 items-center">
            <img src="https://images.unsplash.com/photo-1628177142898-93e36e4e3a50?w=800" class="rounded-[60px] shadow-2xl order-2 lg:order-1">
            <div class="order-1 lg:order-2">
                <span class="bg-rose-100 text-rose-700 px-4 py-1 rounded-full text-[10px] font-black uppercase tracking-widest">Cardiac Center</span>
                <h1 class="text-7xl font-black italic tracking-tighter mt-6 mb-8 text-slate-900">Heart <br> Vitality.</h1>
                <p class="text-slate-500 text-lg leading-relaxed mb-10">Dil ki sehat hamari awwalin tarjih hai. Minimally invasive surgeries aur heart-failure management ke liye hamaray pas specialized ICU units mojood hain.</p>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-rose-50 p-6 rounded-[30px] border border-rose-100">
                        <h4 class="text-3xl font-black text-rose-600">99%</h4>
                        <p class="text-[10px] font-bold uppercase tracking-widest">Success Rate</p>
                    </div>
                    <div class="bg-rose-50 p-6 rounded-[30px] border border-rose-100">
                        <h4 class="text-3xl font-black text-rose-600">24/7</h4>
                        <p class="text-[10px] font-bold uppercase tracking-widest">Emergency Care</p>
                    </div>
                </div>
                <button onclick="window.location.href='booking.html?dept=Cardiology'" class="mt-12 bg-rose-600 text-white px-12 py-5 rounded-full font-black text-xs uppercase tracking-widest shadow-xl">Get Heart Screening</button>
            </div>
        </div>
    </section>
</body>
</html>