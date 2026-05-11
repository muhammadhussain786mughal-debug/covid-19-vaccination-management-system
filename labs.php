<?php
include 'auth.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Diagnostic Excellence | Labs</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 font-sans">

    <?php 
include 'navbar.php';
?>

    <section class="pt-48 pb-20 px-10 max-w-7xl mx-auto">
        <div class="grid lg:grid-cols-2 gap-20 items-center">
            <div>
                <h1 class="text-8xl font-black italic tracking-tighter leading-none mb-10">THE <span class="text-blue-600">DNA</span> <br> OF CARE.</h1>
                <p class="text-slate-500 text-lg font-medium italic mb-10">Molecular diagnosis jo bimari ko shuru hone se pehle pakar le.</p>
                <div class="flex gap-4">
                    <img src="https://images.unsplash.com/photo-1579154235602-3c2c2aa95a1e?auto=format&fit=crop&q=80&w=200" class="w-24 h-24 rounded-3xl object-cover shadow-xl">
                    <img src="https://images.unsplash.com/photo-1581595221475-1ed22026602e?auto=format&fit=crop&q=80&w=200" class="w-24 h-24 rounded-3xl object-cover shadow-xl mt-4">
                    <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&q=80&w=200" class="w-24 h-24 rounded-3xl object-cover shadow-xl mt-8">
                </div>
            </div>
            <div class="bg-blue-600 p-20 rounded-[80px] text-white shadow-3xl shadow-blue-500/30">
                <i class="fas fa-flask text-6xl mb-10 opacity-30"></i>
                <h2 class="text-5xl font-black italic tracking-tighter leading-none mb-6">Reports in <br> 60 Minutes.</h2>
                <p class="text-blue-100 mb-10">Advanced robotics automation for blood work and pathology.</p>
                <button class="bg-white text-blue-600 px-10 py-5 rounded-full font-black uppercase text-[10px] tracking-widest shadow-xl">Download Test Menu</button>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-10 py-20">
        <div class="grid md:grid-cols-2 gap-10">
            <div class="relative h-[400px] rounded-[60px] overflow-hidden group">
                <img src="https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&q=80&w=1200" class="w-full h-full object-cover group-hover:scale-105 transition duration-1000">
                <div class="absolute inset-0 bg-black/40 p-12 flex flex-col justify-end text-white">
                    <h3 class="text-3xl font-black italic">Radiology 360</h3>
                    <p class="text-sm opacity-70">3.0 Tesla MRI for crystal clear imaging.</p>
                </div>
            </div>
            <div class="relative h-[400px] rounded-[60px] overflow-hidden group">
                <img src="https://images.unsplash.com/photo-1530026405186-ed1f139313f8?auto=format&fit=crop&q=80&w=1200" class="w-full h-full object-cover group-hover:scale-105 transition duration-1000">
                <div class="absolute inset-0 bg-blue-900/40 p-12 flex flex-col justify-end text-white">
                    <h3 class="text-3xl font-black italic">Genetic Mapping</h3>
                    <p class="text-sm opacity-70">Next-gen sequencing for personalized medicine.</p>
                </div>
            </div>
        </div>
    </section>
</body>
</html>