<?php
include('connection.php');
$success = false;

if(isset($_POST['submit_app'])) {
    $tid = "MG-" . rand(100000, 999999);
    $stmt = $conn->prepare("INSERT INTO vaccine_requests (tracking_id, full_name, cnic, dob, gender, phone, address, blood_group, weight_kg, height_cm, allergies, chronic_conditions, vaccine_name, hospital_name, dose_type, last_dose_date) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    
    $stmt->bind_param("ssssssssddssssss", $tid, $_POST['name'], $_POST['cnic'], $_POST['dob'], $_POST['gender'], $_POST['phone'], $_POST['address'], $_POST['blood'], $_POST['weight'], $_POST['height'], $_POST['allergies'], $_POST['chronic'], $_POST['vax'], $_POST['hosp'], $_POST['dose'], $_POST['last_date']);
    
    if($stmt->execute()) { $success = true; }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Elite Vaccination | Medicure Grand</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; overflow-x: hidden; }
        
        .sidebar { width: 80px; transition: 0.5s cubic-bezier(0.4, 0, 0.2, 1); }
        .sidebar:hover { width: 280px; }
        .sidebar-text { opacity: 0; transition: 0.3s; white-space: nowrap; pointer-events: none; }
        .sidebar:hover .sidebar-text { opacity: 1; pointer-events: auto; }

        #profileSlide { transform: translateX(100%); transition: 0.5s cubic-bezier(0.4, 0, 0.2, 1); }
        #profileSlide.active { transform: translateX(0); }

        .premium-input { background: #f1f5f9; border: 2px solid transparent; transition: 0.4s; padding: 18px; border-radius: 20px; font-weight: 600; }
        .premium-input:focus { background: white; border-color: #2563eb; outline: none; box-shadow: 0 10px 30px rgba(37,99,235,0.08); }
        .label-elite { font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 2px; color: #94a3b8; margin-bottom: 8px; display: block; margin-left: 10px; }
    </style>
</head>
<body class="flex">

    <aside class="sidebar h-screen bg-slate-950 sticky top-0 z-[60] flex flex-col py-10 shadow-2xl overflow-hidden">
        <div class="px-6 mb-12 flex items-center">
            <div class="min-w-[40px] h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white"><i class="fas fa-plus"></i></div>
            <span class="sidebar-text ml-4 text-xl font-black italic text-white uppercase tracking-tighter">MEDICURE</span>
        </div>
        <nav class="flex-grow px-4 space-y-4">
            <a href="index.php" class="flex items-center gap-4 p-4 rounded-2xl text-slate-500 hover:bg-blue-50 transition font-bold"><i class="fas fa-house"></i> Home</a>
            <a href="#" class="flex items-center p-4 rounded-2xl bg-white/5 text-blue-400"><i class="fas fa-shield-virus text-xl"></i><span class="sidebar-text font-bold uppercase text-[10px] tracking-widest">Vaccination</span></a>
            <a href="#" class="flex items-center p-4 rounded-2xl text-slate-400 hover:bg-white/5 transition"><i class="fas fa-file-medical text-xl"></i><span class="sidebar-text font-bold uppercase text-[10px] tracking-widest">Reports</span></a>
            <a href="blood-donation.php" class="flex items-center p-4 rounded-2xl bg-white/5 text-blue-400"><i class="fas fa-shield-virus text-xl"></i><span class="sidebar-text font-bold uppercase text-[10px] tracking-widest">blood-donate</span></a>
        </nav>
    </aside>

    <main class="flex-grow">
        <header class="p-8 flex justify-between items-center sticky top-0 bg-white/80 backdrop-blur-md z-40 border-b">
            <h1 class="text-2xl font-black italic tracking-tighter uppercase">Health <span class="text-blue-600 font-extrabold">Portal.</span></h1>
            
            <div onclick="toggleProfile()" class="flex items-center gap-4 bg-white p-2 pr-6 rounded-full shadow-sm border cursor-pointer hover:shadow-lg transition group">
                <img src="https://i.pravatar.cc/150?u=medic" class="w-10 h-10 rounded-full border-2 border-blue-600 group-hover:scale-105 transition">
                <div class="text-left">
                    <p class="text-[9px] font-black uppercase text-slate-400 leading-none">Verified Profile</p>
                    <p class="text-xs font-black text-slate-900">Abdullah Tariq</p>
                </div>
            </div>
        </header>

        <div class="p-8 lg:p-16 max-w-6xl mx-auto">
            <?php if($success): ?>
            <div class="mb-12 p-8 bg-slate-900 text-white rounded-[40px] flex items-center justify-between animate-pulse">
                <div><h4 class="text-xl font-black italic">Application Submitted!</h4><p class="opacity-70 font-bold">Ref ID: <?= $tid ?></p></div>
                <i class="fas fa-check-circle text-4xl text-emerald-400"></i>
            </div>
            <?php endif; ?>

            <form action="" method="POST" class="space-y-10">
                <div class="bg-white p-12 rounded-[50px] shadow-sm border border-slate-100">
                    <h3 class="text-xs font-black text-blue-600 uppercase tracking-[4px] mb-10 flex items-center gap-3">
                        <span class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center">01</span> Personal Information
                    </h3>
                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                        <div><label class="label-elite">Full Legal Name</label><input type="text" name="name" required class="premium-input w-full" placeholder="John Doe"></div>
                        <div><label class="label-elite">CNIC / Passport</label><input type="text" name="cnic" required class="premium-input w-full" placeholder="42101-XXXXXXX-X"></div>
                        <div><label class="label-elite">Date of Birth</label><input type="date" name="dob" required class="premium-input w-full"></div>
                        <div><label class="label-elite">Gender</label><select name="gender" class="premium-input w-full"><option>Male</option><option>Female</option><option>Other</option></select></div>
                        <div><label class="label-elite">Phone Number</label><input type="tel" name="phone" class="premium-input w-full" placeholder="+92 300 1234567"></div>
                        <div><label class="label-elite">Address</label><input type="text" name="address" class="premium-input w-full" placeholder="City, Area, Street"></div>
                    </div>
                </div>

                <div class="bg-white p-12 rounded-[50px] shadow-sm border border-slate-100">
                    <h3 class="text-xs font-black text-blue-600 uppercase tracking-[4px] mb-10 flex items-center gap-3">
                        <span class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center">02</span> Clinical Details
                    </h3>
                    <div class="grid md:grid-cols-3 lg:grid-cols-4 gap-8">
                        <div><label class="label-elite">Blood Group</label><select name="blood" class="premium-input w-full"><option>A+</option><option>O+</option><option>B+</option><option>AB+</option></select></div>
                        <div><label class="label-elite">Weight (KG)</label><input type="number" step="0.1" name="weight" class="premium-input w-full"></div>
                        <div><label class="label-elite">Height (CM)</label><input type="number" step="0.1" name="height" class="premium-input w-full"></div>
                        <div><label class="label-elite">Chronic Conditions</label><select name="chronic" class="premium-input w-full"><option>None</option><option>Diabetes</option><option>Asthma</option></select></div>
                        <div class="md:col-span-2 lg:col-span-4"><label class="label-elite">Clinical Allergies</label><textarea name="allergies" rows="2" class="premium-input w-full resize-none" placeholder="List any allergies to medicine or food..."></textarea></div>
                    </div>
                </div>

                <div class="bg-white p-12 rounded-[50px] shadow-sm border border-slate-100">
                    <h3 class="text-xs font-black text-blue-600 uppercase tracking-[4px] mb-10 flex items-center gap-3">
                        <span class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center">03</span> Dose Scheduling
                    </h3>
                    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                        <div><label class="label-elite">Select Vaccine</label><select name="vax" class="premium-input w-full"><option>Pfizer</option><option>Moderna</option><option>SinoVac</option></select></div>
                        <div><label class="label-elite">Hospital</label><select name="hosp" class="premium-input w-full"><option>Grand Central (Karachi)</option><option>Elite Care (Lahore)</option></select></div>
                        <div><label class="label-elite">Dose Type</label><select name="dose" class="premium-input w-full"><option>1st Dose</option><option>2nd Dose</option><option>Booster</option></select></div>
                        <div><label class="label-elite">Last Dose Date</label><input type="date" name="last_date" class="premium-input w-full"></div>
                    </div>
                </div>

                <button type="submit" name="submit_app" class="w-full bg-blue-600 text-white py-10 rounded-[45px] font-black italic uppercase tracking-[10px] text-sm shadow-2xl hover:bg-slate-900 transition-all transform hover:-translate-y-2">Submit Global Application</button>
            </form>
        </div>
    </main>

    <div id="profileSlide" class="fixed top-0 right-0 h-full w-[420px] bg-white z-[100] shadow-[-30px_0_60px_rgba(0,0,0,0.1)] p-12 flex flex-col">
        <button onclick="toggleProfile()" class="w-12 h-12 bg-slate-100 rounded-2xl mb-12 hover:text-red-500 transition"><i class="fas fa-times text-xl"></i></button>
        
        <div class="text-center mb-10">
            <img src="https://i.pravatar.cc/150?u=medic" class="w-32 h-32 rounded-[50px] border-4 border-blue-50 shadow-2xl mx-auto mb-6">
            <h3 class="text-2xl font-black italic text-slate-900 uppercase">Abdullah Tariq</h3>
            <p class="text-[10px] font-black text-blue-600 uppercase tracking-widest mt-2">Premium Member ID: #MG-2901</p>
        </div>

        <div class="space-y-6 flex-grow">
            <div class="p-6 bg-slate-50 rounded-3xl"><p class="text-[9px] font-black text-slate-400 uppercase mb-2">Primary Contact</p><p class="font-bold italic text-slate-800">+92 300 1234567</p></div>
            <div class="p-6 bg-slate-50 rounded-3xl"><p class="text-[9px] font-black text-slate-400 uppercase mb-2">Vax Status</p><span class="px-4 py-1 bg-emerald-100 text-emerald-600 rounded-full text-[10px] font-black uppercase italic">Partially Verified</span></div>
            <div class="p-6 bg-slate-50 rounded-3xl"><p class="text-[9px] font-black text-slate-400 uppercase mb-2">Emergency Access</p><p class="font-bold italic text-slate-800">Father: 0321-XXXXXXX</p></div>
        </div>

        <button class="w-full py-6 bg-slate-900 text-white rounded-[30px] font-black italic uppercase tracking-widest text-xs mt-auto">Edit Medical Cloud</button>
    </div>

    <script>
        function toggleProfile() {
            document.getElementById('profileSlide').classList.toggle('active');
        window.location.href = ".html";
        }
    </script>
</body>
</html>