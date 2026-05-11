<?php
include 'auth.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Faculty | Medicure Grand</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #ffffff; color: #0f172a; scroll-behavior: smooth; }
        
        .nav-glass { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(20px); border-bottom: 1px solid #f1f5f9; }
        
        /* Doctor Card Luxury Styling */
        .doc-card { 
            transition: all 0.7s cubic-bezier(0.19, 1, 0.22, 1);
            border: 1px solid #f1f5f9;
        }
        .doc-card:hover { 
            transform: translateY(-20px); 
            box-shadow: 0 60px 100px -20px rgba(0,0,0,0.1);
            border-color: #2563eb;
        }
        
        .img-zoom { transition: transform 1.2s cubic-bezier(0.19, 1, 0.22, 1); }
        .doc-card:hover .img-zoom { transform: scale(1.15); }

        /* Status Glow */
        .status-online {
            width: 10px; height: 10px; background: #22c55e;
            border-radius: 50%; display: inline-block;
            box-shadow: 0 0 15px #22c55e;
        }

        .category-btn.active { background: #2563eb; color: white; border-color: #2563eb; }
    </style>
</head>
<body class="bg-slate-50/50">

 <?php 
include 'navbar.php';
?>

    <section class="pt-48 pb-32 px-10 bg-white border-b border-slate-100">
        <div class="max-w-7xl mx-auto text-center">
            <h1 class="text-7xl lg:text-9xl font-black tracking-tighter mb-10 italic leading-none" data-aos="fade-up">
                World-Class <br> <span class="text-blue-600">Faculties.</span>
            </h1>
            <p class="text-xl text-slate-500 max-w-2xl mx-auto font-medium leading-relaxed" data-aos="fade-up" data-aos-delay="100">
                Hamaray doctors sirf medicated professionals nahi, balki clinical research aur innovation ke leaders hain.
            </p>
        </div>
    </section>

    <section id="board" class="py-40 px-10 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-full bg-slate-900 -z-10"></div>
        <div class="max-w-7xl mx-auto">
            <div class="mb-24 flex flex-col md:flex-row justify-between items-end gap-10">
                <div>
                    <h2 class="text-white text-5xl lg:text-7xl font-black italic tracking-tighter mb-4">Board of Directors</h2>
                    <p class="text-blue-400 font-bold uppercase tracking-[5px] text-xs">The Visionaries behind Medicure Grand</p>
                </div>
                <div class="text-slate-500 font-black text-8xl opacity-10 italic hidden lg:block">LEADERSHIP</div>
            </div>

            <div class="grid md:grid-cols-2 gap-16">
                <div class="flex flex-col md:flex-row gap-10 items-center bg-white/5 p-10 rounded-[60px] border border-white/10" data-aos="fade-right">
                    <img src="https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?w=400" class="w-64 h-80 object-cover rounded-[40px] grayscale hover:grayscale-0 transition-all duration-700">
                    <div>
                        <span class="text-blue-500 font-black uppercase text-[10px] tracking-widest">Founder & CEO</span>
                        <h3 class="text-white text-3xl font-black italic mt-2">Prof. Dr. Victor Sterling</h3>
                        <p class="text-slate-400 mt-6 text-sm leading-relaxed">30+ years of excellence in Neurosurgery and Robotic Health Systems globally.</p>
                        <div class="flex gap-4 mt-8">
                            <i class="fab fa-linkedin text-white/20 hover:text-blue-500 cursor-pointer text-xl"></i>
                            <i class="fas fa-award text-white/20 hover:text-yellow-500 cursor-pointer text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col md:flex-row gap-10 items-center bg-white/5 p-10 rounded-[60px] border border-white/10" data-aos="fade-left">
                    <img src="https://images.unsplash.com/photo-1594824476967-48c8b964273f?w=400" class="w-64 h-80 object-cover rounded-[40px] grayscale hover:grayscale-0 transition-all duration-700">
                    <div>
                        <span class="text-blue-500 font-black uppercase text-[10px] tracking-widest">Medical Director</span>
                        <h3 class="text-white text-3xl font-black italic mt-2">Dr. Sarah Montgomery</h3>
                        <p class="text-slate-400 mt-6 text-sm leading-relaxed">Pioneer in Cardiovascular Research and Preventive Medicine protocols.</p>
                        <div class="flex gap-4 mt-8">
                            <i class="fab fa-linkedin text-white/20 hover:text-blue-500 cursor-pointer text-xl"></i>
                            <i class="fas fa-certificate text-white/20 hover:text-blue-500 cursor-pointer text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="faculty" class="py-32 px-10">
        <div class="max-w-7xl mx-auto">
            
            <div class="flex flex-wrap justify-center gap-4 mb-24">
                <button class="category-btn active px-10 py-4 rounded-full border border-slate-200 font-black text-[10px] uppercase tracking-widest transition-all">All Faculties</button>
                <button class="category-btn px-10 py-4 rounded-full border border-slate-200 font-black text-[10px] uppercase tracking-widest transition-all hover:border-blue-600"><a href="/neurology.html">Neurology</a></button>
                <button class="category-btn px-10 py-4 rounded-full border border-slate-200 font-black text-[10px] uppercase tracking-widest transition-all hover:border-blue-600"><a href="/cardiology.html">Cardiology</a></button>
                <button class="category-btn px-10 py-4 rounded-full border border-slate-200 font-black text-[10px] uppercase tracking-widest transition-all hover:border-blue-600"><a href="/orthopedics.html">Orthopedics</a></button>
                <button class="category-btn px-10 py-4 rounded-full border border-slate-200 font-black text-[10px] uppercase tracking-widest transition-all hover:border-blue-600"><a href="/prevention.html">Pediatrics</a></button>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8" id="doctors-list">
                </div>

            <div class="mt-24 text-center">
                <button class="px-12 py-5 bg-white border border-slate-200 rounded-[30px] font-black text-xs uppercase tracking-[5px] hover:bg-slate-900 hover:text-white transition-all shadow-xl">
                    View More Specialists (50+)
                </button>
            </div>
        </div>
    </section>

    <section class="py-32 px-10 bg-blue-600 text-white text-center">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-5xl lg:text-7xl font-black italic tracking-tighter mb-10">Can't find your specialist?</h2>
            <p class="text-xl text-blue-100 mb-12 font-medium">Hamara support team 24/7 available hai aapko behtreen doctor suggest karne ke liye.</p>
            <button class="bg-slate-950 px-12 py-6 rounded-[35px] font-black text-xl hover:scale-105 transition-transform">Contact Medical Board</button>
        </div>
    </section>

    <footer class="py-12 bg-white text-center">
        <p class="text-[10px] font-black text-slate-300 uppercase tracking-[15px]">&copy; 2026 MEDICURE GRAND FACULTY DIRECTORY</p>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });

        const list = document.getElementById('doctors-list');
        const roles = ['Neurologist', 'Cardiologist', 'Surgeon', 'Orthopedic'];
        const images = [
            "https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?w=500",
            "https://images.unsplash.com/photo-1594824476967-48c8b964273f?w=500",
            "https://images.unsplash.com/photo-1622253692010-333f2da6031d?w=500",
            "https://images.unsplash.com/photo-1559839734-2b71f1536783?w=500"
        ];

        // Generating 12 Doctors for the long list
        for(let i=1; i<=12; i++) {
            const role = roles[i % roles.length];
            const img = images[i % images.length];
            const name = `Dr. Alexander Smith ${i}`;

            list.innerHTML += `
                <div class="doc-card bg-white p-6 rounded-[50px]" data-aos="fade-up" data-aos-delay="${i * 50}">
                    <div class="relative h-80 rounded-[40px] overflow-hidden mb-6">
                        <img src="${img}" class="img-zoom w-full h-full object-cover">
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-[8px] font-black uppercase tracking-widest text-slate-900">
                            <span class="status-online mr-1"></span> Available
                        </div>
                    </div>
                    <div class="px-2">
                        <span class="text-blue-600 font-black text-[9px] uppercase tracking-[3px]">${role}</span>
                        <h4 class="text-xl font-black italic tracking-tight mt-1 text-slate-900">${name}</h4>
                        <div class="flex items-center gap-2 mt-4 text-slate-400 text-[10px] font-bold">
                            <i class="fas fa-graduation-cap"></i> MBBS, FCPS, MD (USA)
                        </div>
                        <div class="mt-8 flex gap-2">
                            <button onclick="window.location.href='booking.html?name=${name}&dept=${role}'" class="flex-grow bg-slate-50 py-4 rounded-2xl font-black text-[9px] uppercase tracking-widest hover:bg-blue-600 hover:text-white transition-all">Book Now</button>
                            <button class="w-12 h-12 bg-slate-50 rounded-2xl flex items-center justify-center hover:bg-slate-900 hover:text-white transition-all"><i class="far fa-heart"></i></button>
                        </div>
                    </div>
                </div>
            `;
        }
    </script>
</body>
</html>