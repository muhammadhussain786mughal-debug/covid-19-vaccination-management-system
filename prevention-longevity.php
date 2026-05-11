<?php
include 'auth.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Longevity Science | Medicure Grand</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-black text-white selection:bg-blue-600">
    <?php 
include 'navbar.php';
?>

    <section class="relative h-screen flex flex-col justify-center items-center text-center px-10 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-blue-900/20 to-black"></div>
        <h1 class="relative z-10 text-[12vw] font-black italic tracking-tighter leading-none opacity-20 absolute top-20">LONGEVITY</h1>
        <h2 class="relative z-10 text-7xl font-black italic tracking-tighter mt-20">Age Is A <br> <span class="text-blue-500 underline decoration-blue-500/50">Variable.</span></h2>
        <p class="relative z-10 mt-10 text-slate-400 max-w-xl mx-auto italic">Explore the biological possibility of living 120 healthy years.</p>
    </section>

    <section class="py-40 px-10 max-w-7xl mx-auto">
        <div class="grid lg:grid-cols-3 gap-16">
            <div class="p-16 bg-zinc-900 rounded-[80px] border border-white/5 hover:border-blue-500 transition-all group">
                <span class="text-blue-500 font-black italic text-4xl">01</span>
                <h3 class="text-3xl font-black italic mt-6 mb-8">Autophagy</h3>
                <p class="text-slate-500 leading-relaxed italic group-hover:text-slate-300">Fasting ke zariay cells apne purane kachre (waste) ko khud saaf karte hain.</p>
            </div>
            <div class="p-16 bg-zinc-900 rounded-[80px] border border-white/5 hover:border-blue-500 transition-all group">
                <span class="text-blue-500 font-black italic text-4xl">02</span>
                <h3 class="text-3xl font-black italic mt-6 mb-8">Telomeres</h3>
                <p class="text-slate-500 leading-relaxed italic group-hover:text-slate-300">DNA ke ends ko protect karna hi aging ko roknay ki asli chabi hai.</p>
            </div>
            <div class="p-16 bg-zinc-900 rounded-[80px] border border-white/5 hover:border-blue-500 transition-all group">
                <span class="text-blue-500 font-black italic text-4xl">03</span>
                <h3 class="text-3xl font-black italic mt-6 mb-8">NAD+</h3>
                <p class="text-slate-500 leading-relaxed italic group-hover:text-slate-300">Cellular fuel levels jo aging ke sath kam hote hain, unhein bio-hacking se optimize kiya jata hai.</p>
            </div>
        </div>
        
        <div class="mt-40 p-24 bg-blue-600 rounded-[100px] text-center shadow-3xl shadow-blue-900/20">
            <h2 class="text-6xl font-black italic mb-10">Start Your Life Extension Journey.</h2>
            <button onclick="window.location.href='booking.html'" class="bg-black text-white px-20 py-8 rounded-full font-black text-2xl italic tracking-tighter hover:scale-105 transition-all">Consult Bio-Hacker</button>
        </div>
    </section>
</body>
</html>