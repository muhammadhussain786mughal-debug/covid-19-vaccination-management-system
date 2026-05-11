 <?php
include 'auth.php';
include 'connection.php';
if(isset($_POST['Add'])){
   $name=$_POST['usern'];
   $email=$_POST['usere'];
   $cdetails=$_POST['userc'];
   $date=$_POST['date'];
   $cvc=$_POST['cvc'];
   $sql="INSERT INTO `donation`(`Name`, `Email`, `Date`, `CVC`, `Card details`) VALUES ('$name','$email','$date','$cvc','$cdetails')";

    $result=mysqli_query($conn,$sql);
    if($result){
        header("location:donate.php");
    }else{
        echo 'no record added';
    }
}
?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donate | Medicure Grand Foundation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; scroll-behavior: smooth; }
        .tab-active { border-color: #2563eb; color: #2563eb; background: #eff6ff; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900">

   <?php 
include 'navbar.php';
?>

    <header class="pt-32 pb-16 px-6 text-center">
        <h1 class="text-5xl lg:text-7xl font-black italic tracking-tighter mb-6">Every Cent <span class="text-blue-600 underline">Saves a Life.</span></h1>
        <p class="text-slate-500 max-w-xl mx-auto italic font-medium">Be-sahara mareezon ke ilaj ke liye aapka taawun unki umeed hai.</p>
    </header>

    <main class="max-w-6xl mx-auto px-6 pb-40 grid lg:grid-cols-12 gap-12">
        
        <div class="lg:col-span-7 space-y-8">
            <div class="relative rounded-[40px] overflow-hidden h-64 shadow-2xl group">
                <img src="https://images.unsplash.com/photo-1532938911079-1b06ac7ceec7?w=800" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent p-10 flex flex-col justify-end">
                    <span class="bg-blue-600 text-[8px] font-black uppercase tracking-widest px-3 py-1 rounded-full w-fit mb-3 text-white">Featured Case</span>
                    <h3 class="text-white text-2xl font-black italic italic">Help Baby Aisha breathe again.</h3>
                </div>
            </div>

            <div class="bg-white p-10 rounded-[40px] shadow-sm border border-slate-100">
                <h3 class="text-xl font-black italic mb-8">Select Donation Amount</h3>
                <div class="grid grid-cols-3 gap-4 mb-8">
                    <button onclick="setAmount(50, this)" class="amt-btn py-6 rounded-[25px] border-2 border-slate-100 font-black text-xl hover:border-blue-600 transition">$50</button>
                    <button onclick="setAmount(200, this)" class="amt-btn py-6 rounded-[25px] border-2 border-slate-100 font-black text-xl hover:border-blue-600 transition tab-active">$200</button>
                    <button onclick="setAmount(1000, this)" class="amt-btn py-6 rounded-[25px] border-2 border-slate-100 font-black text-xl hover:border-blue-600 transition">$1k</button>
                </div>
                <div class="relative">
                    <span class="absolute left-6 top-1/2 -translate-y-1/2 font-black text-slate-400">$</span>
                    <input type="number" id="custom-amount" placeholder="Enter Custom Amount" class="w-full p-6 pl-12 rounded-[25px] bg-slate-50 border-none outline-none focus:ring-2 focus:ring-blue-600 font-bold">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div class="p-8 bg-blue-50 rounded-[40px] border border-blue-100">
                    <i class="fas fa-shield-alt text-blue-600 text-2xl mb-4"></i>
                    <h4 class="font-black italic mb-2">Secure Payment</h4>
                    <p class="text-[10px] text-slate-500 uppercase tracking-widest font-bold">256-bit Encryption</p>
                </div>
                <div class="p-8 bg-emerald-50 rounded-[40px] border border-emerald-100">
                    <i class="fas fa-hand-holding-heart text-emerald-600 text-2xl mb-4"></i>
                    <h4 class="font-black italic mb-2">Direct Impact</h4>
                    <p class="text-[10px] text-slate-500 uppercase tracking-widest font-bold">100% Goes to Patient</p>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="bg-white p-10 rounded-[50px] shadow-2xl border border-slate-50 sticky top-32">
                <h3 class="text-2xl font-black italic mb-8 text-center">Complete <span class="text-blue-600">Donation</span></h3>
                
                <form method="post" id="donate-form"  class="space-y-5">
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest ml-4 mb-2 block text-slate-400">Full Name</label>
                        <input type="text" name="usern" required class="w-full p-5 rounded-2xl bg-slate-50 outline-none focus:bg-white focus:ring-2 focus:ring-blue-600 transition font-bold" placeholder="John Doe">
                    </div>
                    
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest ml-4 mb-2 block text-slate-400">Email Address</label>
                        <input type="email" name="usere" required class="w-full p-5 rounded-2xl bg-slate-50 outline-none focus:bg-white focus:ring-2 focus:ring-blue-600 transition font-bold" placeholder="john@example.com">
                    </div>

                    <div class="pt-4">
                        <label class="text-[10px] font-black uppercase tracking-widest ml-4 mb-2 block text-slate-400">Card Details</label>
                        <div class="relative">
                            <input type="text" name="userc" required class="w-full p-5 rounded-2xl bg-slate-50 outline-none font-bold" placeholder="0000 0000 0000 0000">
                            <i class="fas fa-credit-card absolute right-6 top-1/2 -translate-y-1/2 text-slate-300"></i>
                        </div>
                        <div class="grid grid-cols-2 gap-4 mt-4">
                            <input type="date" name="date" placeholder="MM/YY" class="w-full p-5 rounded-2xl bg-slate-50 outline-none font-bold">
                            <input type="text" name="cvc" placeholder="CVC" class="w-full p-5 rounded-2xl bg-slate-50 outline-none font-bold">
                        </div>
                    </div>

                    <button type="submit" name="Add" class="w-full bg-slate-900 text-white py-6 rounded-[25px] font-black italic text-xl hover:bg-blue-600 transition-all shadow-xl shadow-blue-100 mt-6">
                        Donate <span id="display-amount" >$200</span> Now
                    </button>
                    
                    <p class="text-[9px] text-center text-slate-400 uppercase tracking-widest font-bold mt-6">By donating, you agree to our Terms of Service.</p>
                </form>
            </div>
        </div>

    </main>

    <div id="success-modal" class="fixed inset-0 bg-slate-900/90 backdrop-blur-md z-[2000] hidden items-center justify-center p-6">
        <div class="bg-white rounded-[60px] p-16 max-w-md text-center">
            <div class="w-24 h-24 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center text-4xl mx-auto mb-8"><i class="fas fa-check"></i></div>
            <h2 class="text-4xl font-black italic mb-4">God Bless You!</h2>
            <p class="text-slate-500 italic mb-10">Aapka taawun received ho gaya hai. Aapko email par confirmation raseed bhej di gayi hai.</p>
            <button onclick="location.reload()" class="w-full py-5 bg-slate-900 text-white rounded-full font-black uppercase tracking-widest">Done</button>
        </div>
    </div>

    <script>
        function setAmount(amt, btn) {
            // Update UI buttons
            document.querySelectorAll('.amt-btn').forEach(b => b.classList.remove('tab-active'));
            btn.classList.add('tab-active');
            
            // Update inputs and displays
            document.getElementById('custom-amount').value = '';
            document.getElementById('display-amount').innerText = '$' + amt;
        }

        document.getElementById('custom-amount').addEventListener('input', (e) => {
            document.querySelectorAll('.amt-btn').forEach(b => b.classList.remove('tab-active'));
            const val = e.target.value || 0;
            document.getElementById('display-amount').innerText = '$' + val;
        });

        
    </script>

</body>
</html>