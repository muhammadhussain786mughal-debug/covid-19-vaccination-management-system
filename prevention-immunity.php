<?php
include 'auth.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Immunity Intelligence | Medicure Grand</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 font-sans">
 <?php 
 include 'navbar.php';
 ?>

    <header class="pt-40 pb-20 px-10 bg-blue-600 text-white">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-8xl font-black italic tracking-tighter leading-none mb-6">Internal <br> <span class="text-blue-300">Fortress.</span></h1>
            <p class="text-xl max-w-2xl opacity-80 italic">Seekhein kaise aap apne body ke natural defense system ko supercharge kar sakte hain.</p>
        </div>
    </header>

    <main class="max-w-7xl mx-auto py-20 px-10">
        <div class="grid lg:grid-cols-2 gap-20 mb-32">
            <div>
                <h2 class="text-4xl font-black italic mb-6">The Science of T-Cells</h2>
                <p class="text-slate-600 text-lg leading-relaxed mb-6">Aapka immune system ek intelligence network hai. T-cells aur B-cells har waqt aapke khoon mein ghoomte hain taake dushman (virus) ko pehchan sakein.</p>
                <div class="space-y-4">
                    <div class="bg-white p-6 rounded-3xl shadow-sm border-l-4 border-blue-600">
                        <h4 class="font-bold">Natural Killer Cells</h4>
                        <p class="text-sm text-slate-500">Infected cells ko khatam karne wala front-line force.</p>
                    </div>
                    <div class="bg-white p-6 rounded-3xl shadow-sm border-l-4 border-blue-600">
                        <h4 class="font-bold">Cytokine Regulation</h4>
                        <p class="text-sm text-slate-500">Inflammation ko control karne wala messaging system.</p>
                    </div>
                </div>
            </div>
            <img src="https://images.unsplash.com/photo-1576086213369-97a306d36557?w=800" class="rounded-[50px] shadow-2xl">
        </div>
        
        <div class="bg-slate-900 rounded-[60px] p-20 text-white text-center">
            <h2 class="text-5xl font-black italic mb-10">Immunity Boosters</h2>
            <div class="grid md:grid-cols-3 gap-10">
                <div class="space-y-4">
                    <i class="fas fa-sun text-4xl text-blue-400"></i>
                    <h3 class="text-xl font-bold">Vitamin D3</h3>
                    <p class="text-slate-400 text-sm italic">Subha ki dhoop 15 mins daily.</p>
                </div>
                <div class="space-y-4">
                    <i class="fas fa-leaf text-4xl text-blue-400"></i>
                    <h3 class="text-xl font-bold">Zinc & Vitamin C</h3>
                    <p class="text-slate-400 text-sm italic">Fruits aur nuts ka regular istemal.</p>
                </div>
                <div class="space-y-4">
                    <i class="fas fa-bed text-4xl text-blue-400"></i>
                    <h3 class="text-xl font-bold">7-9h Sleep</h3>
                    <p class="text-slate-400 text-sm italic">Neend mein body repair hoti hai.</p>
                </div>
            </div>
        </div>
    </main>
</body>
</html>