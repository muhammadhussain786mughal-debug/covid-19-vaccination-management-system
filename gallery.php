<?php
include 'auth.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Grand Gallery | Medicure Grand</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; scroll-behavior: smooth; overflow-x: hidden; }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 10px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #2563eb; border-radius: 10px; }

        .parallax { background-attachment: fixed; background-position: center; background-repeat: no-repeat; background-size: cover; }
        .masonry-item { break-inside: avoid; margin-bottom: 1.5rem; transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); }
        .masonry-item:hover { transform: translateY(-10px); }
    </style>
</head>
<body class="bg-[#fafafa]">

    <?php 
include 'navbar.php';
?>

    <section class="relative h-screen flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=1600" class="w-full h-full object-cover opacity-20 grayscale">
        </div>
        <div class="relative z-10 text-center px-6">
            <span class="text-blue-600 font-black tracking-[15px] uppercase text-xs mb-6 block animate-bounce">Scroll to Explore</span>
            <h1 class="text-7xl md:text-[12vw] font-black italic tracking-tighter leading-none mb-4">THE <span class="text-blue-600">GRAND</span><br>EXHIBIT.</h1>
            <p class="text-slate-500 max-w-2xl mx-auto text-xl font-medium italic">Healthcare through a cinematic lens. Excellence in every frame.</p>
        </div>
    </section>

    <section class="bg-slate-900 py-20 px-10 border-y border-white/5">
        <div class="max-w-7xl mx-auto grid grid-cols-2 md:grid-cols-4 gap-10 text-center text-white">
            <div><h4 class="text-5xl font-black italic text-blue-500">500+</h4><p class="text-[10px] uppercase tracking-widest mt-2 opacity-50">High-Tech Units</p></div>
            <div><h4 class="text-5xl font-black italic text-blue-500">24/7</h4><p class="text-[10px] uppercase tracking-widest mt-2 opacity-50">Patient Support</p></div>
            <div><h4 class="text-5xl font-black italic text-blue-500">15+</h4><p class="text-[10px] uppercase tracking-widest mt-2 opacity-50">Global Awards</p></div>
            <div><h4 class="text-5xl font-black italic text-blue-500">100%</h4><p class="text-[10px] uppercase tracking-widest mt-2 opacity-50">Care Quality</p></div>
        </div>
    </section>

    <section class="py-32 px-6 md:px-20 max-w-[1800px] mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-end mb-20 gap-8">
            <div>
                <h2 class="text-6xl font-black italic tracking-tighter">Facility <span class="text-slate-300">Showcase.</span></h2>
                <p class="text-slate-400 mt-4 max-w-md font-medium">Har corner ko m मरीज़ ki sukoon aur behtareen ilaaj ke liye design kiya gaya hai.</p>
            </div>
            <div class="flex gap-4 overflow-x-auto pb-4">
                <button class="bg-blue-600 text-white px-8 py-3 rounded-full text-[10px] font-black uppercase tracking-widest">All Photos</button>
                <button class="bg-white border text-slate-400 px-8 py-3 rounded-full text-[10px] font-black uppercase tracking-widest hover:border-blue-600 hover:text-blue-600 transition"><a href="/surgery.html">Surgery</a></button>
                <button class="bg-white border text-slate-400 px-8 py-3 rounded-full text-[10px] font-black uppercase tracking-widest hover:border-blue-600 hover:text-blue-600 transition"><a href="/suites.html">VIP Suites</a></button>
                <button class="bg-white border text-slate-400 px-8 py-3 rounded-full text-[10px] font-black uppercase tracking-widest hover:border-blue-600 hover:text-blue-600 transition"><a href="/labs.html">Labs</a></button>
            </div>
        </div>

        <div class="columns-1 md:columns-2 lg:columns-3 xl:columns-4 gap-6">
            <div class="masonry-item relative group overflow-hidden rounded-[40px] shadow-sm">
                <img src="https://images.unsplash.com/photo-1512678080530-7760d81faba6?w=800" class="w-full">
                <div class="absolute inset-0 bg-blue-600/90 opacity-0 group-hover:opacity-100 transition-opacity p-8 flex flex-col justify-end text-white">
                    <h4 class="text-2xl font-black italic uppercase">The Lobby</h4>
                    <p class="text-sm opacity-80">5-Star ambiance for comfort.</p>
                </div>
            </div>
            <div class="masonry-item relative group overflow-hidden rounded-[40px] shadow-sm">
                <img src="https://images.unsplash.com/photo-1516549655169-df83a0774514?w=800" class="w-full">
                <div class="absolute inset-0 bg-slate-900/90 opacity-0 group-hover:opacity-100 transition-opacity p-8 flex flex-col justify-end text-white">
                    <h4 class="text-2xl font-black italic uppercase">MRI Center</h4>
                    <p class="text-sm opacity-80">Tesla 3.0 Scanning Tech.</p>
                </div>
            </div>
            <div class="masonry-item relative group overflow-hidden rounded-[40px] shadow-sm">
                <img src="https://images.unsplash.com/photo-1538108190935-e12969c1888e?w=800" class="w-full">
                <div class="absolute inset-0 bg-blue-600/90 opacity-0 group-hover:opacity-100 transition-opacity p-8 flex flex-col justify-end text-white">
                    <h4 class="text-2xl font-black italic uppercase">Patient Suite</h4>
                    <p class="text-sm opacity-80">Luxury Recovery Rooms.</p>
                </div>
            </div>
            <div class="masonry-item relative group overflow-hidden rounded-[40px] shadow-sm">
                <img src="https://images.unsplash.com/photo-1551076805-e1869033e561?w=800" class="w-full">
                <div class="absolute inset-0 bg-blue-600/90 opacity-0 group-hover:opacity-100 transition-opacity p-8 flex flex-col justify-end text-white">
                    <h4 class="text-2xl font-black italic uppercase">Intensive Care</h4>
                    <p class="text-sm opacity-80">24/7 Monitoring.</p>
                </div>
            </div>
            <div class="masonry-item relative group overflow-hidden rounded-[40px] shadow-sm">
                <img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=800" class="w-full">
                <div class="absolute inset-0 bg-blue-600/90 opacity-0 group-hover:opacity-100 transition-opacity p-8 flex flex-col justify-end text-white">
                    <h4 class="text-2xl font-black italic uppercase">Main OR</h4>
                    <p class="text-sm opacity-80">Precision Surgery.</p>
                </div>
            </div>
            <div class="masonry-item relative group overflow-hidden rounded-[40px] shadow-sm">
                <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?w=800" class="w-full">
                <div class="absolute inset-0 bg-blue-600/90 opacity-0 group-hover:opacity-100 transition-opacity p-8 flex flex-col justify-end text-white">
                    <h4 class="text-2xl font-black italic uppercase">Lab Tech</h4>
                    <p class="text-sm opacity-80">Automated Analysis.</p>
                </div>
            </div>
            <div class="masonry-item relative group overflow-hidden rounded-[40px] shadow-sm">
                <img src="https://images.unsplash.com/photo-1527613426441-4da17471b66d?w=800" class="w-full">
                <div class="absolute inset-0 bg-blue-600/90 opacity-0 group-hover:opacity-100 transition-opacity p-8 flex flex-col justify-end text-white">
                    <h4 class="text-2xl font-black italic uppercase">Nursing Hub</h4>
                    <p class="text-sm opacity-80">Dedicated Staff.</p>
                </div>
            </div>
            <div class="masonry-item relative group overflow-hidden rounded-[40px] shadow-sm">
                <img src="https://images.unsplash.com/photo-1586773860418-d3b9a8ec817f?w=800" class="w-full">
                <div class="absolute inset-0 bg-blue-600/90 opacity-0 group-hover:opacity-100 transition-opacity p-8 flex flex-col justify-end text-white">
                    <h4 class="text-2xl font-black italic uppercase">Consultation</h4>
                    <p class="text-sm opacity-80">Expert Dialogues.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="parallax h-[600px] flex items-center justify-center relative rounded-[100px] mx-6 md:mx-10 overflow-hidden" style="background-image: url('https://images.unsplash.com/photo-1505751172876-fa1923c5c528?w=1600');">
        <div class="absolute inset-0 bg-slate-900/60"></div>
        <div class="relative z-10 text-center text-white px-6">
            <h2 class="text-5xl md:text-8xl font-black italic tracking-tighter mb-6">Designed to <span class="text-blue-400">Heal.</span></h2>
            <p class="max-w-2xl mx-auto text-lg opacity-80 italic">Architecture aur medicine ka aisa milap jo recovery speed ko 30% tak barha deta hai.</p>
        </div>
    </section>

    <section class="py-32 px-10 max-w-7xl mx-auto text-center">
        <h2 class="text-5xl font-black italic mb-16 underline decoration-blue-600 decoration-8 underline-offset-8">Digital Tour.</h2>
        <div class="relative aspect-video rounded-[60px] overflow-hidden shadow-3xl bg-slate-200 group flex items-center justify-center">
            <img src="https://images.unsplash.com/photo-1516549655169-df83a0774514?w=1200" class="w-full h-full object-cover group-hover:scale-110 transition duration-1000">
            <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                <button class="w-24 h-24 bg-blue-600 rounded-full flex items-center justify-center text-white text-3xl hover:scale-110 transition shadow-2xl">
                    <i class="fas fa-play ml-2"></i>
                </button>
            </div>
        </div>
    </section>

    <footer class="bg-slate-900 py-32 rounded-t-[100px] text-center text-white px-10">
        <span class="text-blue-500 font-black tracking-[10px] uppercase text-xs">Ready to visit?</span>
        <h2 class="text-6xl font-black italic tracking-tighter mt-6 mb-12">The Future is <span class="text-blue-500 italic">Medicure Grand.</span></h2>
        <div class="flex flex-wrap justify-center gap-6">
            <button onclick="window.location.href='booking.html'" class="bg-blue-600 text-white px-12 py-6 rounded-full font-black italic text-xl hover:bg-white hover:text-blue-600 transition shadow-2xl">Book My Visit</button>
            <button onclick="window.location.href='contact.html'" class="bg-transparent border border-white/20 text-white px-12 py-6 rounded-full font-black italic text-xl hover:bg-white hover:text-slate-900 transition">Contact Us</button>
        </div>
        <p class="mt-20 text-slate-500 text-[10px] uppercase tracking-widest font-bold">© 2026 Medicure Grand Healthcare System. All rights reserved.</p>
    </footer>

</body>
</html>