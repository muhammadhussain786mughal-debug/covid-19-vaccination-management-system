
<?php
include 'auth.php';

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elite Prevention Guide | Medicure Grand</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #ffffff;
            color: #0f172a;
            scroll-behavior: smooth;
        }

        .glass-nav {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .text-grad {
            background: linear-gradient(90deg, #2563eb, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Floating Animation for Icons */
        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .float-icon {
            animation: float 4s ease-in-out infinite;
        }

        /* Premium Card Hover */
        .prevention-card {
            transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1);
            border: 1px solid #f1f5f9;
        }

        .prevention-card:hover {
            transform: scale(1.02);
            box-shadow: 0 50px 80px -20px rgba(0, 0, 0, 0.08);
            border-color: #2563eb;
        }

        .section-dark {
            background: #020617;
            color: white;
        }
    </style>
</head>

<body>

   <?php 
include 'navbar.php';
?>

    <section class="pt-48 pb-32 px-10 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-blue-50 rounded-full blur-[120px] -z-10 opacity-50">
        </div>
        <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-20 items-center">
            <div data-aos="fade-right">
                <div
                    class="inline-flex items-center gap-2 px-4 py-1.5 bg-blue-600 text-white rounded-full text-[10px] font-black uppercase tracking-widest mb-8">
                    <i class="fas fa-shield-alt"></i> Bio-Defense Guide
                </div>
                <h1 class="text-7xl lg:text-[90px] font-black leading-[0.85] tracking-tighter mb-10">
                    Defend Your <br> <span class="text-grad italic">Vitality.</span>
                </h1>
                <p class="text-xl text-slate-500 font-medium max-w-lg mb-12">Ilaaj se behtar hifazat hai. Hamare
                    protocol aapke immune system ko bulletproof banate hain.</p>
                <a href="#guide"
                    class="text-blue-600 font-black text-xs uppercase tracking-[5px] flex items-center gap-4 hover:gap-6 transition-all">
                    Scroll to Explore <i class="fas fa-long-arrow-alt-down text-lg"></i>
                </a>
            </div>
            <div class="relative" data-aos="zoom-in">
                <img src="https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?q=80&w=1000"
                    class="rounded-[80px] h-[600px] w-full object-cover shadow-3xl">
                <div
                    class="absolute -bottom-10 -left-10 bg-white p-8 rounded-[40px] shadow-2xl border border-slate-100 hidden md:block">
                    <p class="text-[10px] font-black uppercase text-blue-600 tracking-widest mb-2 italic">Global Stat
                    </p>
                    <p class="text-4xl font-black italic">85% <span
                            class="text-sm font-medium text-slate-400 font-sans tracking-normal">Lower Risk</span></p>
                </div>
            </div>
        </div>
    </section>

    <section id="guide" class="py-32 px-10 bg-slate-50">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-24">
                <h2 class="text-6xl font-black italic tracking-tighter mb-4">The Pillars of Prevention</h2>
                <p class="text-slate-400 font-bold uppercase tracking-[5px] text-xs">Scientific protocols for a longer
                    life</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">
                <div class="prevention-card bg-white p-12 rounded-[60px]" data-aos="fade-up">
                    <div
                        class="w-20 h-20 bg-blue-50 text-blue-600 rounded-3xl flex items-center justify-center text-3xl mb-10 float-icon">
                        <i class="fas fa-vial"></i></div>
                    <h3 class="text-3xl font-black mb-6 italic">Immune Fortification</h3>
                    <p class="text-slate-500 font-medium mb-8">Vitamin D3 aur Antioxidants ka sahi tawazun aapke jism ki
                        quwat-e-mudafiat ko 3 guna barha deta hai.</p>
                    <div class="pt-8 border-t border-slate-50">
                        <span class="text-[10px] font-black text-blue-600 uppercase tracking-widest">Protocol: Daily
                            Check</span>
                    </div>
                </div>

                <div class="prevention-card bg-white p-12 rounded-[60px]" data-aos="fade-up" data-aos-delay="100">
                    <div
                        class="w-20 h-20 bg-green-50 text-green-600 rounded-3xl flex items-center justify-center text-3xl mb-10 float-icon">
                        <i class="fas fa-apple-alt"></i></div>
                    <h3 class="text-3xl font-black mb-6 italic">Precision Nutrition</h3>
                    <p class="text-slate-500 font-medium mb-8">Processed sugar ka khatma aur organic intake ka izafa
                        heart disease ke risk ko 60% tak kam kar sakta hai.</p>
                    <div class="pt-8 border-t border-slate-50">
                        <span class="text-[10px] font-black text-green-600 uppercase tracking-widest">Protocol: Zero
                            Sugar</span>
                    </div>
                </div>

                <div class="prevention-card bg-white p-12 rounded-[60px]" data-aos="fade-up" data-aos-delay="200">
                    <div
                        class="w-20 h-20 bg-purple-50 text-purple-600 rounded-3xl flex items-center justify-center text-3xl mb-10 float-icon">
                        <i class="fas fa-brain"></i></div>
                    <h3 class="text-3xl font-black mb-6 italic">Neurological Peace</h3>
                    <p class="text-slate-500 font-medium mb-8">Cortisol levels ko manage karna neend ki quality aur
                        brain health ke liye intehayi zaroori hai.</p>
                    <div class="pt-8 border-t border-slate-50">
                        <span class="text-[10px] font-black text-purple-600 uppercase tracking-widest">Protocol: 8hr
                            Sleep</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-40 section-dark px-10">
        <div class="max-w-5xl mx-auto">
            <h2 class="text-5xl lg:text-7xl font-black italic tracking-tighter mb-24 text-center">Daily Defense Routine
            </h2>

            <div class="space-y-32 relative">
                <div class="absolute left-1/2 top-0 bottom-0 w-px bg-white/10 -translate-x-1/2 hidden md:block"></div>

                <div class="relative flex flex-col md:flex-row items-center gap-20" data-aos="fade-right">
                    <div class="md:w-1/2 md:text-right">
                        <span class="text-blue-500 font-black text-4xl italic mb-4 block">07:00 AM</span>
                        <h4 class="text-3xl font-black mb-4 italic uppercase tracking-tighter">Hydration Mastery</h4>
                        <p class="text-slate-400 font-medium">Subah ka pehla glass pani aapke metabolism ko "Restart"
                            karta hai aur toxins ko flush karta hai.</p>
                    </div>
                    <div class="w-10 h-10 bg-blue-600 rounded-full border-8 border-slate-900 z-10"></div>
                    <div class="md:w-1/2"></div>
                </div>

                <div class="relative flex flex-col md:flex-row-reverse items-center gap-20" data-aos="fade-left">
                    <div class="md:w-1/2 text-left">
                        <span class="text-blue-500 font-black text-4xl italic mb-4 block">02:00 PM</span>
                        <h4 class="text-3xl font-black mb-4 italic uppercase tracking-tighter">Postural Reset</h4>
                        <p class="text-slate-400 font-medium">Har 2 ghantay baad 5 minute ki stretching spinal
                            compression aur muscle stiffness ko rokti hai.</p>
                    </div>
                    <div class="w-10 h-10 bg-blue-600 rounded-full border-8 border-slate-900 z-10"></div>
                    <div class="md:w-1/2"></div>
                </div>

                <div class="relative flex flex-col md:flex-row items-center gap-20" data-aos="fade-right">
                    <div class="md:w-1/2 md:text-right">
                        <span class="text-blue-500 font-black text-4xl italic mb-4 block">10:00 PM</span>
                        <h4 class="text-3xl font-black mb-4 italic uppercase tracking-tighter">Digital Detox</h4>
                        <p class="text-slate-400 font-medium">Sone se 1 ghanta pehle Blue Light ka khatma Melatonin
                            production ko optimize karta hai.</p>
                    </div>
                    <div class="w-10 h-10 bg-blue-600 rounded-full border-8 border-slate-900 z-10"></div>
                    <div class="md:w-1/2"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-40 px-10 text-center bg-white relative overflow-hidden">
        <div class="absolute -bottom-20 -right-20 w-96 h-96 bg-blue-50 rounded-full blur-[100px] opacity-60"></div>
        <div class="max-w-4xl mx-auto" data-aos="zoom-in">
            <h2 class="text-6xl lg:text-8xl font-black italic tracking-tighter mb-12">Prevention is the <br> <span
                    class="text-blue-600">Highest Form</span> of Care.</h2>
            <div class="flex flex-col md:flex-row items-center justify-center gap-6">
                <button onclick="window.location.href='booking.html'"
                    class="bg-slate-900 text-white px-12 py-6 rounded-[35px] font-black text-xl hover:bg-blue-600 transition-all shadow-2xl">Download
                    Full Report</button>
                <p class="text-slate-400 font-bold uppercase tracking-widest text-xs">Join 20k+ Members in the <br>
                    Wellness Program</p>
            </div>
        </div>
    </section>

    <footer class="py-12 bg-white border-t border-slate-50 text-center">
        <p class="text-[10px] font-black text-slate-300 uppercase tracking-[15px]">&copy; 2026 MEDICURE GRAND BIO-SHIELD
            DIVISION</p>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });
    </script>
</body>

</html>