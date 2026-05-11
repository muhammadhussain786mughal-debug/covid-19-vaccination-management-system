<?php
include 'auth.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mindset Mastery | Medicure Grand</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-900 text-white font-sans">
<?php 
include 'navbar.php';
?>

    <header class="h-screen flex items-center justify-center text-center p-10">
        <div>
            <span class="text-cyan-400 font-black tracking-[15px] uppercase text-xs mb-10 block">Neurological Control</span>
            <h1 class="text-9xl font-black italic tracking-tighter leading-none mb-10">Master Your <br> <span class="text-cyan-400">Reality.</span></h1>
            <p class="text-xl text-slate-400 max-w-xl mx-auto italic font-medium">Mindset is the software that runs your biological hardware.</p>
        </div>
    </header>

    <section class="py-32 px-10 max-w-7xl mx-auto grid md:grid-cols-2 gap-20">
        <div class="bg-slate-800 p-16 rounded-[60px] border border-white/5 shadow-2xl">
            <h3 class="text-3xl font-black italic mb-8">Stress Regulation</h3>
            <p class="text-slate-400 leading-relaxed mb-8">Cortisol ko manage karna seekhein. Chronic stress immune system ko switch-off kar deta hai.</p>
            <div class="bg-cyan-900/30 p-8 rounded-3xl border border-cyan-500/30">
                <p class="font-bold text-cyan-400 italic">"Stress isn't what happens to you, it's how you respond to it."</p>
            </div>
        </div>
        <div class="space-y-10">
            <h2 class="text-5xl font-black italic tracking-tighter leading-tight">Dopamine Detox Protocols.</h2>
            <div class="space-y-8">
                <div class="flex gap-4 items-start">
                    <i class="fas fa-check-circle text-cyan-400 text-2xl"></i>
                    <p class="text-slate-300 font-medium">Subha uthte hi 1 hour screen se door rahein.</p>
                </div>
                <div class="flex gap-4 items-start">
                    <i class="fas fa-check-circle text-cyan-400 text-2xl"></i>
                    <p class="text-slate-300 font-medium">Deep meditation (10 mins) focused attention barhati hai.</p>
                </div>
                <div class="flex gap-4 items-start">
                    <i class="fas fa-check-circle text-cyan-400 text-2xl"></i>
                    <p class="text-slate-300 font-medium">Gratitude journaling dimagh mein serotonin boost karta hai.</p>
                </div>
            </div>
        </div>
    </section>
</body>
</html>