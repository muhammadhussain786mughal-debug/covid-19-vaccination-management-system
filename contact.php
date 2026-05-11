<?php
include 'auth.php';
include('connection.php');
if(isset($_POST['Add'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $option=$_POST['opt'];
    $message=$_POST['message'];
    $sql="INSERT INTO `contact`(`name`, `email`, `department`, `Message`) VALUES ('$name','$email','$option','$message')";
    $result=mysqli_query($conn,$sql);
    if($result){
        header('location:contact.php');
    }else{
        echo 'could not send data';
    }
}

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Medicure Grand</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#fafbfc] font-sans">

   <?php 
include 'navbar.php';
?>

    <section class="pt-40 pb-20 px-10 text-center">
        <span class="text-blue-600 font-black tracking-[10px] uppercase text-xs mb-4 block">Get In Touch</span>
        <h1 class="text-7xl font-black italic tracking-tighter mb-6 text-slate-900">We’re Here to <span class="text-blue-600">Help.</span></h1>
        <p class="text-slate-500 max-w-xl mx-auto font-medium">Koi sawal hai ya emergency? Hamari team 24/7 aapki rahnnumayi ke liye mojood hai.</p>
    </section>

    <main class="max-w-7xl mx-auto px-10 pb-32 grid lg:grid-cols-3 gap-16">
        
        <div class="lg:col-span-1 space-y-8">
            <div class="bg-white p-10 rounded-[40px] shadow-sm border border-slate-100 hover:shadow-xl transition-all duration-500">
                <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-xl mb-6">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <h4 class="text-2xl font-black italic mb-2">Emergency Call</h4>
                <p class="text-slate-500 text-sm mb-4">Immediate medical assistance ke liye call karein.</p>
                <p class="text-blue-600 font-black text-xl">+92 300 1234567</p>
            </div>

            <div class="bg-white p-10 rounded-[40px] shadow-sm border border-slate-100 hover:shadow-xl transition-all duration-500">
                <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-xl mb-6">
                    <i class="fas fa-envelope"></i>
                </div>
                <h4 class="text-2xl font-black italic mb-2">Email Us</h4>
                <p class="text-slate-500 text-sm mb-4">Reports ya queries ke liye email karein.</p>
                <p class="text-slate-900 font-black text-lg underline decoration-emerald-400">care@medicuregrand.com</p>
            </div>

            <div class="bg-slate-900 p-10 rounded-[40px] text-white shadow-2xl">
                <h4 class="text-2xl font-black italic mb-6">Visit Our Clinic</h4>
                <p class="text-slate-400 text-sm leading-relaxed">
                    123 Medical Avenue, Healthcare City,<br>
                    Karachi, Pakistan.
                </p>
                <div class="mt-8 flex gap-4">
                    <a href="#" class="w-10 h-10 bg-slate-800 rounded-full flex items-center justify-center hover:bg-blue-600 transition"><i class="fab fa-facebook-f text-sm"></i></a>
                    <a href="#" class="w-10 h-10 bg-slate-800 rounded-full flex items-center justify-center hover:bg-blue-600 transition"><i class="fab fa-instagram text-sm"></i></a>
                    <a href="#" class="w-10 h-10 bg-slate-800 rounded-full flex items-center justify-center hover:bg-blue-600 transition"><i class="fab fa-linkedin-in text-sm"></i></a>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 bg-white p-12 md:p-16 rounded-[60px] shadow-2xl shadow-blue-900/5 border border-slate-50">
            <h3 class="text-4xl font-black italic mb-10">Send a <span class="text-blue-600">Message</span></h3>
            
            <form id="contactForm" method="post" class="space-y-8">
                <div class="grid md:grid-cols-2 gap-8">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Full Name</label>
                        <input type="text" name="name" placeholder="e.g. Ali Ahmed" class="w-full bg-slate-50 p-5 rounded-2xl border border-transparent focus:border-blue-600 focus:bg-white outline-none transition font-bold" required>
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Email Address</label>
                        <input type="email" name="email" placeholder="ali@example.com" class="w-full bg-slate-50 p-5 rounded-2xl border border-transparent focus:border-blue-600 focus:bg-white outline-none transition font-bold" required>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Select Department</label>
                    <select name="opt" class="w-full bg-slate-50 p-5 rounded-2xl border border-transparent focus:border-blue-600 focus:bg-white outline-none transition font-bold appearance-none">
                        <option>General Inquiry</option>
                        <option>Technical Support</option>
                        <option>Pharmacy Support</option>
                        <option>Feedback</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Your Message</label>
                    <textarea name="message" rows="5" placeholder="Aapka sawal ya feedback..." class="w-full bg-slate-50 p-5 rounded-2xl border border-transparent focus:border-blue-600 focus:bg-white outline-none transition font-bold resize-none" required></textarea>
                </div>

                <button name="Add" type="submit" class="w-full bg-blue-600 text-white py-6 rounded-3xl font-black text-xl italic shadow-xl shadow-blue-200 hover:bg-slate-900 transition-all duration-500">
                    Submit Message <i class="fas fa-paper-plane ml-2"></i>
                </button>
            </form>

            <div id="formSuccess" class="hidden mt-8 p-6 bg-emerald-50 text-emerald-700 rounded-3xl text-center font-bold italic">
                Shukriya! Aapka message humein mil gaya hai. Hamari team jald hi rabta karegi.
            </div>
        </div>
    </main>

    <script>
    document.getElementById('contactForm').onsubmit = (e) => {
        // e.preventDefault(); // Default form submit ko rokne ke liye

        // 1. Form ko disable aur halka sa gayab (fade) karne ke liye
        document.getElementById('contactForm').classList.add('opacity-50', 'pointer-events-none');
        
        // 2. Success message dikhane ke liye
        document.getElementById('formSuccess').classList.remove('hidden');

        // 3. Redirection Logic: 3 seconds (3000ms) ke baad home page par bhej dega
        setTimeout(() => {
            // window.location.href = "index.html";
        }, 3000);
    }
</script>

</body>
</html>