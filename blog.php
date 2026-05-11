<?php
include 'auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Grand Pulse | Medical Blog</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; scroll-behavior: smooth; }
        .blog-card:hover .blog-image { transform: scale(1.05); }
        .glass-nav { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(20px); }
    </style>
</head>
<body class="bg-[#fafafa] text-slate-900">

<?php 
include 'navbar.php';
?>

    <header class="pt-48 pb-20 px-10 text-center max-w-5xl mx-auto">
        <span class="text-blue-600 font-black tracking-[12px] uppercase text-[10px] mb-6 block italic">Knowledge for Life</span>
        <h1 class="text-7xl lg:text-9xl font-black italic tracking-tighter leading-[0.85] mb-10 text-slate-900">The Grand <br> <span class="text-blue-600">Pulse.</span></h1>
        <p class="text-xl text-slate-500 font-medium italic mb-12">Expert insights, medical breakthroughs, aur aapki sehat se mutaliq har zaroori maloomat ek hi jagah.</p>
        
        <div class="flex flex-wrap justify-center gap-4 mt-12 border-t border-b py-8 border-slate-200">
            <button class="px-8 py-2 bg-blue-600 text-white rounded-full text-xs font-black uppercase tracking-widest">Latest</button>
            <button class="px-8 py-2 hover:bg-slate-100 rounded-full text-xs font-black uppercase tracking-widest transition">Technology</button>
            <button class="px-8 py-2 hover:bg-slate-100 rounded-full text-xs font-black uppercase tracking-widest transition">Nutrition</button>
            <button class="px-8 py-2 hover:bg-slate-100 rounded-full text-xs font-black uppercase tracking-widest transition">Mental Health</button>
            <button class="px-8 py-2 hover:bg-slate-100 rounded-full text-xs font-black uppercase tracking-widest transition">Case Studies</button>
        </div>
    </header>

    <section class="max-w-7xl mx-auto px-10 mb-32">
        <div class="relative group cursor-pointer overflow-hidden rounded-[60px] bg-white shadow-2xl border border-slate-100 flex flex-col lg:flex-row items-center">
            <div class="lg:w-1/2 overflow-hidden h-[500px]">
                <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&q=80&w=1200" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-105 blog-image">
            </div>
            <div class="lg:w-1/2 p-16">
                <span class="text-blue-600 font-bold text-xs uppercase tracking-widest mb-4 block">Medical Technology • 5 Min Read</span>
                <h2 class="text-5xl font-black italic tracking-tighter leading-none mb-6 group-hover:text-blue-600 transition">How AI is Changing the Future of Surgery in 2026.</h2>
                <p class="text-slate-500 text-lg mb-8 leading-relaxed italic">Robotic precision aur AI-driven diagnostics ne surgical success rates ko 100% ke qareeb pohoncha diya hai. Jaaniye kaise Medicure Grand ise adopt kar raha hai...</p>
                <div class="flex items-center gap-4">
                    <img src="https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?w=100" class="w-12 h-12 rounded-full object-cover">
                    <div>
                        <h5 class="font-black italic text-sm">Dr. Sarah Ahmed</h5>
                        <p class="text-[10px] uppercase font-bold text-slate-400">Chief Medical Officer</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <main class="max-w-7xl mx-auto px-10 pb-40">
        <h3 class="text-4xl font-black italic tracking-tighter mb-16 underline decoration-blue-600 decoration-8 underline-offset-8">Recent Stories.</h3>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-16">
            
            <div class="group cursor-pointer">
                <div class="h-80 overflow-hidden rounded-[40px] mb-8 shadow-lg">
                    <img src="https://images.unsplash.com/photo-1505751172876-fa1923c5c528?w=800" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                </div>
                <span class="text-blue-600 font-black text-[10px] uppercase tracking-widest block mb-4">Wellness • July 2026</span>
                <h4 class="text-2xl font-black italic tracking-tighter mb-4 group-hover:text-blue-600 transition">10 Foods That Boost Immunity Naturally.</h4>
                <p class="text-slate-500 text-sm leading-relaxed mb-6">Apni diet mein in superfoods ko shamil karein aur beemariyon se hamesha ke liye door rahein...</p>
                <a href="#" class="text-xs font-black uppercase tracking-widest flex items-center gap-2 hover:gap-4 transition-all">Read Story <i class="fas fa-arrow-right"></i></a>
            </div>

            <div class="group cursor-pointer">
                <div class="h-80 overflow-hidden rounded-[40px] mb-8 shadow-lg">
                    <img src="https://images.unsplash.com/photo-1551076805-e1869033e561?w=800" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                </div>
                <span class="text-emerald-600 font-black text-[10px] uppercase tracking-widest block mb-4">Case Study • June 2026</span>
                <h4 class="text-2xl font-black italic tracking-tighter mb-4 group-hover:text-emerald-600 transition">Recovering from Major Spine Surgery: A Success Story.</h4>
                <p class="text-slate-500 text-sm leading-relaxed mb-6">Patient Ahmed ki kahani, jinhone hamari robotic surgery ke baad sirf 48 ghanto mein chalna shuru kiya...</p>
                <a href="#" class="text-xs font-black uppercase tracking-widest flex items-center gap-2 hover:gap-4 transition-all">Read Story <i class="fas fa-arrow-right"></i></a>
            </div>

            <div class="group cursor-pointer">
                <div class="h-80 overflow-hidden rounded-[40px] mb-8 shadow-lg">
                    <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?w=800" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                </div>
                <span class="text-purple-600 font-black text-[10px] uppercase tracking-widest block mb-4">Innovation • June 2026</span>
                <h4 class="text-2xl font-black italic tracking-tighter mb-4 group-hover:text-purple-600 transition">The Rise of Telemedicine in Remote Areas.</h4>
                <p class="text-slate-500 text-sm leading-relaxed mb-6">Kaikese video consultations ne healthcare ko har ghar tak pohoncha diya hai...</p>
                <a href="#" class="text-xs font-black uppercase tracking-widest flex items-center gap-2 hover:gap-4 transition-all">Read Story <i class="fas fa-arrow-right"></i></a>
            </div>

            <div class="group cursor-pointer">
                <div class="h-80 overflow-hidden rounded-[40px] mb-8 shadow-lg">
                    <img src="https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=800" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                </div>
                <span class="text-orange-600 font-black text-[10px] uppercase tracking-widest block mb-4">Mental Health • May 2026</span>
                <h4 class="text-2xl font-black italic tracking-tighter mb-4 group-hover:text-orange-600 transition">Breaking the Stigma: Mental Health in 2026.</h4>
                <p class="text-slate-500 text-sm leading-relaxed mb-6">Depression aur anxiety ko samajhna aur unka behtareen hal talaash karna...</p>
                <a href="#" class="text-xs font-black uppercase tracking-widest flex items-center gap-2 hover:gap-4 transition-all">Read Story <i class="fas fa-arrow-right"></i></a>
            </div>

        </div>

        <div class="mt-32 text-center">
            <button class="bg-white border-2 border-slate-900 text-slate-900 px-12 py-5 rounded-full font-black italic text-xl hover:bg-slate-900 hover:text-white transition-all duration-500">
                Load Older Articles <i class="fas fa-sync-alt ml-2"></i>
            </button>
        </div>
    </main>

    <section class="bg-blue-600 py-32 px-10 rounded-t-[100px] text-white overflow-hidden relative">
        <div class="absolute right-0 top-0 opacity-10 text-[20vw] font-black italic transform translate-x-1/4 -translate-y-1/4">NEWS</div>
        <div class="max-w-4xl mx-auto text-center relative z-10">
            <h2 class="text-6xl font-black italic tracking-tighter mb-8 leading-none">Stay Ahead of <br> <span class="underline">Medical Trends.</span></h2>
            <p class="text-blue-100 text-lg italic mb-12">Hafte mein sirf ek baar, sabse behtareen medical updates directly aapke inbox mein.</p>
            <form class="flex flex-col md:flex-row gap-4 max-w-2xl mx-auto">
                <input type="email" placeholder="Aapka Email Address" class="flex-1 bg-white/10 border border-white/20 p-6 rounded-3xl outline-none focus:bg-white focus:text-slate-900 transition font-bold">
                <button class="bg-white text-blue-600 px-12 py-6 rounded-3xl font-black italic text-xl shadow-2xl hover:bg-slate-900 hover:text-white transition-all">Join the Grand List</button>
            </form>
        </div>
    </section>

    <footer class="bg-slate-900 py-20 text-center text-white px-10">
        <div class="flex justify-center gap-8 mb-12">
            <a href="#" class="text-slate-400 hover:text-white transition"><i class="fab fa-instagram text-2xl"></i></a>
            <a href="#" class="text-slate-400 hover:text-white transition"><i class="fab fa-linkedin text-2xl"></i></a>
            <a href="#" class="text-slate-400 hover:text-white transition"><i class="fab fa-twitter text-2xl"></i></a>
        </div>
        <p class="text-slate-500 font-bold uppercase tracking-[4px] text-[10px]">© 2026 Medicure Grand Healthcare Insights.</p>
    </footer>

</body>
</html>