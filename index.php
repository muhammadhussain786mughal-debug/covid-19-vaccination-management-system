<?php
include ('auth.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medicure Grand | Premium Medical Institutions</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        
        :root { --brand: #2563eb; --dark: #020617; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #ffffff; color: #0f172a; scroll-behavior: smooth; overflow-x: hidden; }
        body.loading { overflow: hidden !important; }

        /* Premium Navigation */
        .nav-blur { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(20px); border-bottom: 1px solid rgba(0,0,0,0.05); }
        
        /* Advanced Slider Customization */
        .swiper-slide { transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1); opacity: 0.4; transform: scale(0.9); }
        .swiper-slide-active { opacity: 1; transform: scale(1); }
        .doctor-card { position: relative; overflow: hidden; border-radius: 50px; transition: all 0.5s ease; }
        .doctor-card:hover { transform: translateY(-15px); }

        /* Luxury Newsletter & Footer */
        .newsletter-section { background: linear-gradient(135deg, #1e3a8a 0%, #020617 100%); }
        .footer-gradient { background: #020617; position: relative; }
        .footer-glow { position: absolute; width: 500px; height: 500px; background: radial-gradient(circle, rgba(37, 99, 235, 0.08) 0%, transparent 70%); top: -250px; right: -100px; }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb { background: var(--brand); border-radius: 10px; }
    </style>
</head>
<body class="loading">

    <div id="preloader" class="fixed inset-0 z-[9999] bg-slate-950 flex flex-col items-center justify-center transition-opacity duration-1000">
        <div class="relative mb-6">
            <div class="w-20 h-20 border-2 border-blue-600/10 rounded-full absolute"></div>
            <div class="w-20 h-20 border-t-2 border-blue-600 rounded-full animate-spin"></div>
        </div>
        <p class="text-white font-black tracking-[10px] uppercase text-xs italic animate-pulse">Medicure Grand</p>
    </div>

<?php 

include 'navbar.php';

?>




    <section id="home" class="min-h-screen flex items-center pt-24 px-10 bg-[#fafafa]">
        <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-20 items-center">
            <div data-aos="fade-up">
                <h1 class="text-7xl lg:text-[110px] font-black leading-[0.85] tracking-tighter mb-10">
                    The Art of <br> <span class="text-blue-600 italic">Healing.</span>
                </h1>
                <p class="text-xl text-slate-500 font-medium max-w-lg mb-12 leading-relaxed">
                    Combining human empathy with robotic precision to create the world's most advanced patient recovery system.
                </p>
                <div class="flex gap-4">
                    <button class="bg-blue-600 text-white px-12 py-5 rounded-[30px] font-black text-lg shadow-2xl hover:bg-slate-900 transition-transform hover:-translate-y-1">Explore Clinic</button>
                </div>
            </div>
            <div class="relative" data-aos="zoom-in" data-aos-duration="1500">
                <div class="absolute inset-0 bg-blue-600/10 rounded-[100px] blur-3xl -z-10 animate-pulse"></div>
                <img src="https://images.unsplash.com/photo-1551076805-e1869033e561?q=80&w=1000" class="rounded-[100px] h-[650px] w-full object-cover shadow-3xl">
            </div>
        </div>
    </section>

    <section id="specialists" class="py-40 bg-white">
        <div class="max-w-[1400px] mx-auto px-10 text-center mb-24">
            <h2 class="text-6xl font-black italic tracking-tighter mb-4">Our Elite Board</h2>
            <div class="w-24 h-1.5 bg-blue-600 mx-auto rounded-full"></div>
        </div>
        
        <div class="swiper doctorSwiper px-10">
            <div class="swiper-wrapper" id="doctor-container">
                </div>
            <div class="flex justify-center gap-4 mt-20">
                <div class="swiper-button-prev-custom w-14 h-14 border border-slate-200 rounded-full flex items-center justify-center cursor-pointer hover:bg-blue-600 hover:text-white transition-all"><i class="fas fa-arrow-left"></i></div>
                <div class="swiper-button-next-custom w-14 h-14 border border-slate-200 rounded-full flex items-center justify-center cursor-pointer hover:bg-blue-600 hover:text-white transition-all"><i class="fas fa-arrow-right"></i></div>
            </div>
        </div>
    </section>

    <section id="symptoms" class="py-32 px-10 bg-slate-50">
        <div class="max-w-7xl mx-auto grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="bg-white p-10 rounded-[50px] shadow-sm hover:shadow-2xl transition-all" data-aos="fade-up">
                <i class="fas fa-brain text-4xl text-blue-600 mb-8"></i>
                <h4 class="text-2xl font-black mb-4 italic">Neurology</h4>
                <p class="text-slate-500 text-sm font-medium">Memory loss ya chronic headache ke liye hamare specialists se rabta karein.</p>
            </div>
            <div class="bg-white p-10 rounded-[50px] shadow-sm hover:shadow-2xl transition-all" data-aos="fade-up" data-aos-delay="100">
                <i class="fas fa-heart text-4xl text-blue-600 mb-8"></i>
                <h4 class="text-2xl font-black mb-4 italic">Cardiology</h4>
                <p class="text-slate-500 text-sm font-medium">Heart health hamari priority hai. Latest ECG aur Stress tests available hain.</p>
            </div>
            <div class="bg-white p-10 rounded-[50px] shadow-sm hover:shadow-2xl transition-all" data-aos="fade-up" data-aos-delay="200">
                <i class="fas fa-lungs text-4xl text-blue-600 mb-8"></i>
                <h4 class="text-2xl font-black mb-4 italic">Pulmonology</h4>
                <p class="text-slate-500 text-sm font-medium">Saans ki dushwari aur respiratory issues ka permanent solution yahan hai.</p>
            </div>
            <div class="bg-white p-10 rounded-[50px] shadow-sm hover:shadow-2xl transition-all" data-aos="fade-up" data-aos-delay="300">
                <i class="fas fa-dna text-4xl text-blue-600 mb-8"></i>
                <h4 class="text-2xl font-black mb-4 italic">Diagnostics</h4>
                <p class="text-slate-500 text-sm font-medium">Fully automated genetic testing aur blood analysis 24/7 available.</p>
            </div>
        </div>
    </section>

  <?php 
  include 'footer.php'
  
  ?>

    <footer id="contact" class="footer-gradient text-white pt-40 pb-12 px-10">
        <div class="footer-glow"></div>
        <div class="max-w-7xl mx-auto relative z-10">
            <div class="grid lg:grid-cols-4 gap-20 mb-32">
                <div class="col-span-2">
                    <div class="flex items-center gap-3 mb-10">
                        <div class="w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center text-white"><i class="fas fa-plus"></i></div>
                        <span class="text-3xl font-black tracking-tighter italic uppercase">MEDICURE<span class="text-blue-500">GRAND</span></span>
                    </div>
                    <p class="text-slate-500 text-lg leading-relaxed max-w-sm mb-12">Redefining health standards globally through medical innovation and empathy since 1995.</p>
                    <div class="flex gap-4">
                        <div class="w-14 h-14 bg-white/5 rounded-2xl flex items-center justify-center text-slate-400 hover:bg-blue-600 hover:text-white transition-all cursor-pointer border border-white/10"><i class="fab fa-instagram text-xl"></i></div>
                        <div class="w-14 h-14 bg-white/5 rounded-2xl flex items-center justify-center text-slate-400 hover:bg-blue-600 hover:text-white transition-all cursor-pointer border border-white/10"><i class="fab fa-linkedin-in text-xl"></i></div>
                    </div>
                </div>
                <div>
                    <h5 class="text-blue-600 font-black text-[10px] uppercase tracking-[5px] mb-10">Departments</h5>
                    <ul class="space-y-4 text-slate-400 font-bold text-sm">
                        <li><a href="#" class="hover:text-white transition">Cardiology</a></li>
                        <li><a href="#" class="hover:text-white transition">Neuro Science</a></li>
                        <li><a href="#" class="hover:text-white transition">DNA Testing</a></li>
                        <li><a href="#" class="hover:text-white transition">Child Care</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="text-blue-600 font-black text-[10px] uppercase tracking-[5px] mb-10">Quick Contact</h5>
                    <div class="space-y-6">
                        <p class="text-white font-black text-lg">+92 (300) 123 4567</p>
                        <p class="text-slate-500 font-bold text-sm">Elite Medical Row, Block 4,<br>Karachi, Sindh</p>
                    </div>
                </div>
            </div>
            <div class="pt-12 border-t border-white/5 flex flex-col md:flex-row justify-between items-center text-[10px] font-black text-slate-700 uppercase tracking-[5px]">
                <p>&copy; 2026 MEDICURE GRAND GROUP</p>
                <p>Designed for Excellence</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // PRELOADER
        window.addEventListener("load", () => {
            setTimeout(() => {
                document.getElementById('preloader').style.opacity = '0';
                document.body.classList.remove('loading');
                setTimeout(() => document.getElementById('preloader').style.display = 'none', 1000);
            }, 1000);
        });

        AOS.init({ duration: 1000, once: true });

        // DYNAMIC DOCTORS SLIDER DATA
        const container = document.getElementById('doctor-container');
        const roles = ['Head of Neurosurgery', 'Chief Cardiologist', 'Senior Oncologist', 'Chief Physician'];
        const pics = [
            "https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?w=500",
            "https://images.unsplash.com/photo-1594824476967-48c8b964273f?w=500",
            "https://images.unsplash.com/photo-1622253692010-333f2da6031d?w=500",
            "https://images.unsplash.com/photo-1559839734-2b71f1536783?w=500"
        ];

        for(let i=1; i<=12; i++) {
            const role = roles[i % roles.length];
            const pic = pics[i % pics.length];
            const name = `Prof. Dr. Specialist ${i}`;
            container.innerHTML += `
                <div class="swiper-slide">
                    <div class="doctor-card bg-white p-8 border border-slate-100 group">
                        <div class="h-[400px] rounded-[40px] overflow-hidden mb-8 shadow-2xl relative">
                            <img src="${pic}" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110">
                            <div class="absolute inset-0 bg-gradient-to-t from-blue-900/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        </div>
                        <div class="text-center">
                            <h3 class="text-2xl font-black text-slate-900 tracking-tighter italic">${name}</h3>
                            <p class="text-blue-600 font-black text-[10px] uppercase tracking-[3px] mt-2">${role}</p>
                            <button onclick="window.location.href='booking.html?name=${name}&dept=${role}&img=${pic}'" 
                                class="mt-8 w-full bg-slate-900 text-white py-4.5 rounded-[25px] font-black text-[10px] uppercase tracking-widest hover:bg-blue-600 transition-all">
                                Request Appointment
                            </button>
                        </div>
                    </div>
                </div>`;
        }

        // INITIALIZE SWIPER
        const swiper = new Swiper(".doctorSwiper", {
            slidesPerView: 1,
            spaceBetween: 40,
            centeredSlides: true,
            loop: true,
            autoplay: { delay: 4000, disableOnInteraction: false },
            navigation: {
                nextEl: ".swiper-button-next-custom",
                prevEl: ".swiper-button-prev-custom",
            },
            breakpoints: {
                768: { slidesPerView: 2 },
                1024: { slidesPerView: 3.5 }
            }
        });

       
    </script>
</body>
</html>