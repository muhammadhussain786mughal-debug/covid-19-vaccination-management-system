

<?php

include('connection.php');
if(isset($_POST['Add'])){
    if($_POST['userp'] != $_POST['usercp']){
        echo 'Password are not match';
    }else{
        $fname=$_POST['userf'];
        $lname=$_POST['userl'];
        $email=$_POST['usere'];
        $password=$_POST['userp'];
        $in=$_FILES['img']['name'];
        $it=$_FILES['img']['tmp_name'];

        move_uploaded_file($it,'uploads/'.$in);
        $sql="INSERT INTO `register`( `First name`, `Last name`, `email`, `Password`, `Image`) VALUES ('$fname','$lname','$email','$password','$in')";
        $result=mysqli_query($conn,$sql);
        if($result){
            header("location:login.php");
        }else{
            echo 'form not submit';
        

    }
}
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join the Future | Medicure Grand</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(20px); }
    </style>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4 lg:p-10">
<?php
    include 'log.php';
    ?>
    <div class="fixed top-0 left-0 w-full h-full -z-10 overflow-hidden">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-blue-400/20 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-purple-400/20 rounded-full blur-[120px]"></div>
    </div>

    <div class="w-full max-w-6xl glass-card rounded-[60px] shadow-[0_32px_64px_rgba(0,0,0,0.1)] overflow-hidden grid lg:grid-cols-2 border border-white">
        
        <div class="p-10 lg:p-20">
            <div onclick="window.location.href='index.html'" class="flex items-center gap-3 mb-12 cursor-pointer group">
                <div class="w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition"><i class="fas fa-plus"></i></div>
                <span class="text-2xl font-black italic tracking-tighter uppercase">MEDICURE<span class="text-blue-600">GRAND</span></span>
            </div>

            <h1 class="text-6xl font-black italic tracking-tighter leading-none mb-4">START YOUR <br> <span class="text-blue-600">JOURNEY.</span></h1>
            <p class="text-slate-400 font-bold italic mb-10 uppercase tracking-widest text-[10px]">Create an elite health profile today</p>

            <form id="grandRegisterForm" method="post" enctype="multipart/form-data" class="space-y-6">
                <div class="group relative w-32 h-32 mx-auto lg:mx-0 mb-10">
                    <div class="w-full h-full rounded-[40px] bg-slate-100 border-4 border-white shadow-xl overflow-hidden flex items-center justify-center">
                        <img id="avatarPreview" src="" class="w-full h-full object-cover hidden">
                        <i id="placeholderIcon" class="fas fa-camera text-3xl text-slate-300"></i>
                    </div>
                    
                    <label class="absolute -bottom-2 -right-2 w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white cursor-pointer hover:bg-black transition shadow-lg">
                        <i class="fas fa-pen text-xs"></i>
                        <input type="file" name="img" id="userPhoto" class="hidden" accept="image/*" onchange="handlePreview(event)">
                    </label>
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <input type="text" name="userf" placeholder="First Name" required class="w-full p-5 bg-slate-50 rounded-2xl outline-none focus:ring-2 focus:ring-blue-600 font-bold italic transition">
                    <input type="text" name="userl" placeholder="Last Name" required class="w-full p-5 bg-slate-50 rounded-2xl outline-none focus:ring-2 focus:ring-blue-600 font-bold italic transition">
                </div>
                
                <input type="email" name="usere" placeholder="Email Address" required class="w-full p-5 bg-slate-50 rounded-2xl outline-none focus:ring-2 focus:ring-blue-600 font-bold italic transition">
                <input type="password" name="userp" placeholder="Password" required class="w-full p-5 bg-slate-50 rounded-2xl outline-none focus:ring-2 focus:ring-blue-600 font-bold italic transition">
                <input type="password" name="usercp" placeholder="Confirm Password" required class="w-full p-5 bg-slate-50 rounded-2xl outline-none focus:ring-2 focus:ring-blue-600 font-bold italic transition">

                <button type="submit" name="Add" class="w-full bg-slate-900 text-white py-6 rounded-3xl font-black italic text-xl hover:bg-blue-600 hover:scale-[1.02] active:scale-95 transition-all shadow-2xl shadow-blue-200 mt-4">
                    Register <i class="fas fa-chevron-right ml-2 text-sm"></i>
                </button>
            </form>

            <p class="text-center lg:text-left mt-8 text-sm font-bold italic text-slate-400 uppercase tracking-widest">
                Already Have an Account? <a href="login.html" class="text-blue-600 underline hover:text-black">Log In here</a>
            </p>
        </div>

        <div class="hidden lg:block bg-slate-900 relative p-20 overflow-hidden">
            <div class="absolute top-0 right-0 w-full h-full opacity-30">
                <img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=800" class="w-full h-full object-cover">
            </div>
            <div class="relative z-10 flex flex-col h-full justify-between">
                <div>
                    <span class="bg-blue-600 text-[8px] font-black uppercase tracking-[4px] px-4 py-2 rounded-full text-white">Security Protocol 4.0</span>
                    <h2 class="text-5xl font-black italic text-white mt-10 leading-tight">Your Health, <br> Our <span class="text-blue-500 underline">Priority.</span></h2>
                </div>
                <div class="bg-white/10 backdrop-blur-md border border-white/10 p-8 rounded-[40px]">
                    <p class="text-white italic text-lg mb-4">"Humara digital portal aapko reports aur appointments tak fori pohanch deta hai."</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-blue-500"></div>
                        <span class="text-xs font-black uppercase tracking-widest text-white">Medicure Grand IT Unit</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function handlePreview(event) {
            if(event.target.files.length > 0) {
                const src = URL.createObjectURL(event.target.files[0]);
                const preview = document.getElementById("avatarPreview");
                const icon = document.getElementById("placeholderIcon");
                preview.src = src;
                preview.classList.remove("hidden");
                icon.classList.add("hidden");
            }
        }

        // document.getElementById('grandRegisterForm').onsubmit = (e) => {
        //     e.preventDefault();
        //     // Elegant redirection
        //     window.location.href = "login.html";
        // };
    </script>
</body>
</html>