<?php
include 'auth.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Presidential Suites | Luxury Healthcare</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#fcfaf7] text-slate-900 font-sans">

    <?php 
include 'navbar.php';
?>

    <header class="pt-48 pb-20 px-10">
        <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-10 items-center">
            <div>
                <span class="text-blue-600 font-black tracking-[10px] uppercase text-[10px] mb-6 block">Elite Patient Care</span>
                <h1 class="text-7xl lg:text-9xl font-black italic tracking-tighter leading-none mb-10 italic">Better <br> <span class="text-slate-200">Than Home.</span></h1>
                <p class="text-slate-500 text-xl font-medium max-w-md italic leading-relaxed">Health meets hospitality. Hospital ki deewaro ke beech 7-star luxury.</p>
            </div>
            <div class="relative">
                <img src="https://images.unsplash.com/photo-1590490359683-658d3d23f972?auto=format&fit=crop&q=80&w=1000" class="rounded-[80px] shadow-3xl transform -rotate-2 hover:rotate-0 transition duration-700">
                <div class="absolute -bottom-10 -left-10 bg-white p-8 rounded-[40px] shadow-2xl">
                    <div class="flex gap-4 items-center">
                        <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center"><i class="fas fa-bed"></i></div>
                        <div><h5 class="font-black text-xl italic leading-none">Smart Suites</h5><p class="text-[10px] uppercase tracking-widest font-bold text-slate-400">IoT Integrated</p></div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="max-w-7xl mx-auto px-10 py-32 grid md:grid-cols-3 gap-8">
        <div class="overflow-hidden rounded-[50px] relative group h-[500px]">
            <img src="https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&q=80&w=800" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 p-10 flex flex-col justify-end text-white">
                <h3 class="text-2xl font-black italic mb-2">Master Lounges</h3>
                <p class="text-xs opacity-60">Family gatherings ke liye spacious separate area.</p>
            </div>
        </div>
        <div class="overflow-hidden rounded-[50px] relative group h-[500px] mt-20">
            <img src="https://images.unsplash.com/photo-1544148103-0773bf10d330?auto=format&fit=crop&q=80&w=800" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
            <div class="absolute inset-0 bg-gradient-to-t from-blue-900/80 p-10 flex flex-col justify-end text-white">
                <h3 class="text-2xl font-black italic mb-2">Gourmet Dining</h3>
                <p class="text-xs opacity-60">Customized menu by certified nutritionists.</p>
            </div>
        </div>
        <div class="overflow-hidden rounded-[50px] relative group h-[500px]">
            <img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&q=80&w=800" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 p-10 flex flex-col justify-end text-white">
                <h3 class="text-2xl font-black italic mb-2">Private Entrance</h3>
                <p class="text-xs opacity-60">Maximum confidentiality aur security protocol.</p>
            </div>
        </div>
    </section>
</body>
</html>
