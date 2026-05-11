<?php
include 'auth.php';
include 'connection.php';
if(isset($_POST['Add'])){
    $name=$_POST['usern'];
    $cont=$_POST['phone'];
    $date=$_POST['date'];
    $dept=$_POST['dept'];
    $time=$_POST['time'];
    $sql="INSERT INTO `booking`( `Name`, `Date`, `Phone`, `Department`, `Time`) VALUES ('$name','$date','$cont','$dept','$time')";
    $result=mysqli_query($conn,$sql);
    if($result){
        header("location:booking.php");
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
    <title>Premium Booking | Medicure Grand</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; color: #0f172a; overflow-x: hidden; }
.nav-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            text-decoration: none;
            flex-shrink: 0;
        }

        .logo-icon {
            width: 44px; height: 44px;
            background: #2563eb;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 16px;
            transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s;
            box-shadow: 0 4px 16px rgba(37, 99, 235, 0.35);
        }
        .nav-logo:hover .logo-icon { transform: rotate(12deg) scale(1.05); }

        .logo-text {
            font-size: 1.2rem;
            font-weight: 900;
            letter-spacing: -0.04em;
            text-transform: uppercase;
            font-style: italic;
            color: #0f172a;
            white-space: nowrap;
        }
        .logo-text .accent { color: #2563eb; }
        .mg-nav.dark-mode .logo-text { color: #ffffff; }

        .glass-container {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 60px;
            box-shadow: 0 40px 100px -20px rgba(0, 0, 0, 0.05);
        }

        .input-premium {
            background: #f1f5f9;
            border: 2px solid transparent;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .input-premium:focus {
            background: #ffffff;
            border-color: #2563eb;
            outline: none;
            box-shadow: 0 10px 20px -5px rgba(37, 99, 235, 0.1);
        }

        /* Time Slot Styling */
        .time-chip {
            transition: all 0.3s ease;
            cursor: pointer;
            border: 1px solid #e2e8f0;
        }
        .time-chip:hover { border-color: #2563eb; color: #2563eb; }
        .time-chip.selected {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
            box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);
        }

        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-15px); } }
        .float-bg { animation: float 6s ease-in-out infinite; }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center">
    
<a href="index.php" class="nav-logo">
            <div class="logo-icon">
                <i class="fas fa-plus"></i>
            </div>
            <span class="logo-text">MEDICURE<span class="accent">GRAND</span></span>
        </a>
    <div class="fixed top-[-10%] right-[-10%] w-[500px] h-[500px] bg-blue-100 rounded-full blur-[120px] -z-10 float-bg opacity-60"></div>



    <section class="max-w-7xl w-full px-8 py-10 grid lg:grid-cols-12 gap-16">
        
        <div class="lg:col-span-4" data-aos="fade-right">
            <h1 class="text-6xl font-black tracking-tighter mb-8 leading-[0.9]">Select Your <br> <span class="text-blue-600 italic">Timeline.</span></h1>
            <p class="text-slate-500 font-medium mb-10">Waqt ki pabandi hamara munaasib usool hai. Apne schedule ke mutabiq slot chunein.</p>
            
            <div class="p-6 bg-white rounded-[40px] border border-slate-100 shadow-sm">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-10 h-10 bg-green-100 text-green-600 rounded-full flex items-center justify-center"><i class="fas fa-shield-halved"></i></div>
                    <p class="text-sm font-bold text-slate-700">Instant SMS Confirmation</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center"><i class="fas fa-headset"></i></div>
                    <p class="text-sm font-bold text-slate-700">24/7 Priority Support</p>
                </div>
            </div>
        </div>

        <div class="lg:col-span-8 glass-container p-10 lg:p-16 relative overflow-hidden" data-aos="zoom-in">
            <form id="bookingForm" method="post" class="space-y-10">
                
                <div id="docHeader" class="hidden flex items-center gap-6 p-6 bg-blue-50 rounded-[40px] border border-blue-100 mb-6">
                    <img id="docImg" src="" class="w-16 h-16 rounded-2xl object-cover">
                    <div>
                        <p class="text-[8px] font-black text-blue-600 uppercase tracking-widest">Medical Specialist</p>
                        <h4 id="docName" class="text-xl font-black italic text-slate-900"></h4>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-8">
                    <div class="space-y-3">
                        <label class="text-[10px] font-black uppercase tracking-[3px] text-slate-400 ml-4">Full Name</label>
                        <input type="text" name="usern" required class="input-premium w-full px-8 py-5 rounded-[30px] font-bold" placeholder="Ali Khan">
                    </div>
                    <div class="space-y-3">
                        <label class="text-[10px] font-black uppercase tracking-[3px] text-slate-400 ml-4">Phone Number</label>
                        <input type="tel" name="phone" required class="input-premium w-full px-8 py-5 rounded-[30px] font-bold" placeholder="03XX XXXXXXX">
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-8">
                    <div class="space-y-3">
                        <label class="text-[10px] font-black uppercase tracking-[3px] text-slate-400 ml-4">Appointment Date</label>
                        <input type="date" name="date" required class="input-premium w-full px-8 py-5 rounded-[30px] font-bold">
                    </div>
                    <div class="space-y-3">
                        <label class="text-[10px] font-black uppercase tracking-[3px] text-slate-400 ml-4">Department</label>
                        <select id="dept" name="dept" class="input-premium w-full px-8 py-5 rounded-[30px] font-bold appearance-none">
                            <option>Neurology</option>
                            <option>Cardiology</option>
                            <option>Orthopedics</option>
                        </select>
                    </div>
                </div>

                  <div class="space-y-3">
                        <label class="text-[10px] font-black uppercase tracking-[3px] text-slate-400 ml-4">Select Time</label>
                        <select id="dept" name="time" class="input-premium w-full px-8 py-5 rounded-[30px] font-bold appearance-none">
                            <option>9:00</option>
                            <option>10:00</option>
                            <option>11:00</option>
                            <option>12:00</option>
                            <option>1:00</option>
                            <option>2:00</option>
                            <option>3:00</option>
                            <option>4:00</option>
                            <option>5:00</option>
                            <option>6:00</option>
                            <option>7:00</option>
                            <option>8:00</option>
                        </select>
                    </div>

                <button type="submit" name="Add" class="w-full bg-blue-600 text-white py-6 rounded-[35px] font-black text-xl hover:bg-slate-900 transition-all shadow-xl shadow-blue-100 italic tracking-tighter">
                    Confirm My Slot
                </button>
            </form>

            <div id="successCard" class="hidden absolute inset-0 bg-white z-20 flex flex-col items-center justify-center text-center p-10">
                <div class="w-20 h-20 bg-blue-600 text-white rounded-full flex items-center justify-center text-3xl mb-6 shadow-2xl animate-bounce"><i class="fas fa-check"></i></div>
                <h2 class="text-4xl font-black italic tracking-tighter mb-4 text-slate-900">Appointment Confirmed!</h2>
                <p class="text-slate-500 font-medium mb-10">Hamaray staff aapko confirm timing ke liye call karenge.</p>
                <button onclick="window.location.href='index.html'" class="px-10 py-4 bg-slate-950 text-white rounded-full font-black text-[10px] uppercase tracking-widest">Finish</button>
            </div>
        </div>
    </section>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();

        function selectTime(element) {
            // Deselect others
            document.querySelectorAll('.time-chip').forEach(chip => chip.classList.remove('selected'));
            // Select clicked
            element.classList.add('selected');
            // Store value
            document.getElementById('selectedTime').value = element.innerText;
        }

        

      
    </script>
</body>
</html>