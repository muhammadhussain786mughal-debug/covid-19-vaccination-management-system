<?php
include 'auth.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surgical Precision | Medicure Grand</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#05070a] text-white font-sans">

<?php 
include 'navbar.php';
?>

    <header class="relative h-[90vh] flex items-center justify-center overflow-hidden">
        <img src="https://images.unsplash.com/photo-1551076805-e1869033e561?auto=format&fit=crop&q=80&w=2000" class="absolute inset-0 w-full h-full object-cover opacity-40 scale-105 animate-pulse">
        <div class="absolute inset-0 bg-gradient-to-t from-[#05070a] via-transparent to-transparent"></div>
        <div class="relative z-10 text-center px-6">
            <span class="inline-block px-4 py-1 border border-blue-500 text-blue-500 rounded-full text-[10px] font-black uppercase tracking-[5px] mb-8">Operating Theaters 4.0</span>
            <h1 class="text-7xl lg:text-[12vw] font-black italic tracking-tighter leading-none mb-4">CYBER <span class="text-blue-600">SURGERY.</span></h1>
            <p class="text-slate-400 max-w-xl mx-auto italic text-lg">99.9% precision rate with robotic-assisted neuro-navigation.</p>
        </div>
    </header>

    <section class="max-w-7xl mx-auto px-10 py-32 grid lg:grid-cols-2 gap-20">
        <div class="space-y-12">
            <div class="p-10 bg-white/5 border border-white/10 rounded-[40px] hover:border-blue-500/50 transition">
                <img src="https://images.unsplash.com/photo-1581595221475-1ed22026602e?auto=format&fit=crop&q=80&w=800" class="w-full h-64 object-cover rounded-[30px] mb-8 grayscale hover:grayscale-0 transition duration-700">
                <h3 class="text-3xl font-black italic mb-4">Intelligent OT</h3>
                <p class="text-slate-400">Har theater AI-monitoring se लैस hai jo real-time vitals analyze karta hai.</p>
            </div>
        </div>
        <div class="flex flex-col justify-center">
            <h2 class="text-5xl font-black italic mb-8">Zero Infection <br> <span class="text-blue-500">Protocol.</span></h2>
            <p class="text-slate-400 text-lg leading-relaxed mb-10 italic">Humari air-filtration systems NASA-grade standards par kaam karti hain, ensuring a 100% sterile environment.</p>
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-blue-600 p-8 rounded-[30px]"><h4 class="text-4xl font-black">0%</h4><p class="text-[10px] uppercase font-bold tracking-widest">Infection Risk</p></div>
                <div class="bg-white/10 p-8 rounded-[30px]"><h4 class="text-4xl font-black">3D</h4><p class="text-[10px] uppercase font-bold tracking-widest">Organ Mapping</p></div>
            </div>
        </div>
    </section>
</body>
</html>