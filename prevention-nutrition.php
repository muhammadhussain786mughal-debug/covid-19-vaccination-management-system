<?php
include 'auth.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Precision Nutrition | Medicure Grand</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#fdfcfb]">
   <?php 
include 'navbar.php';
?>

    <section class="grid lg:grid-cols-2 min-h-screen pt-20">
        <div class="bg-orange-500 p-20 text-white flex flex-col justify-center">
            <h1 class="text-8xl font-black italic tracking-tighter leading-none mb-10">Eat <br> For <br> <span class="text-orange-200">Energy.</span></h1>
            <p class="text-xl font-medium opacity-90">Khaana sirf pait bharnay ke liye nahi, balki cellular regeneration ke liye hai.</p>
        </div>
        <div class="p-20 flex flex-col justify-center bg-white">
            <h2 class="text-5xl font-black italic mb-10 text-slate-900">Anti-Inflammatory Plate</h2>
            <div class="space-y-12">
                <div class="flex gap-6">
                    <span class="text-4xl font-black text-orange-200 italic">01</span>
                    <div>
                        <h4 class="text-xl font-bold mb-2">The Rainbow Strategy</h4>
                        <p class="text-slate-500">Har rang ki sabzi mein mukhtalif antioxidants hote hain jo body ki sozish khatam karte hain.</p>
                    </div>
                </div>
                <div class="flex gap-6">
                    <span class="text-4xl font-black text-orange-200 italic">02</span>
                    <div>
                        <h4 class="text-xl font-bold mb-2">Healthy Fats (Omega-3)</h4>
                        <p class="text-slate-500">Fish, walnuts, aur chia seeds aapke brain aur dil ki lubrication ke liye zaroori hain.</p>
                    </div>
                </div>
                <div class="flex gap-6">
                    <span class="text-4xl font-black text-orange-200 italic">03</span>
                    <div>
                        <h4 class="text-xl font-bold mb-2">Refined Sugar Detox</h4>
                        <p class="text-slate-500">Meethay se dori insulin sensitivity barhati hai aur susti khatam karti hai.</p>
                    </div>
                </div>
            </div>
            <button onclick="window.location.href='booking.html'" class="mt-16 bg-slate-900 text-white py-6 rounded-3xl font-black text-xs uppercase tracking-widest">Book Nutritionist</button>
        </div>
    </section>
</body>
</html>