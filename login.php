<?php
if(!session_id()){
    session_start();
}

include 'connection.php';

if(isset($_POST['Add'])){

    $email = $_POST['usere'];
    $password = $_POST['userp'];

    $sql = "SELECT * FROM `register`
            WHERE `email`='$email'
            AND `password`='$password'";

    $result = mysqli_query($conn,$sql);

    $count = mysqli_num_rows($result);

    if($count == 1){

        $user = mysqli_fetch_assoc($result);

        $_SESSION['uid'] = $user['uid'];
        $_SESSION['email'] = $user['email'];

        header("location:index.php");
        exit();

    }else{

        echo "<script>alert 'Fields are not match';</script>";

    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Access | Medicure Grand</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-white min-h-screen flex items-center justify-center p-6">
    <?php
    include 'log.php';
    ?>

    <div class="fixed inset-0 flex items-center justify-center -z-10 select-none">
        <h1 class="text-[25vw] font-black italic text-slate-50 uppercase tracking-tighter">ACCESS</h1>
    </div>

    <div class="w-full max-w-lg bg-white p-12 lg:p-20 rounded-[80px] shadow-[0_50px_100px_rgba(0,0,0,0.08)] border border-slate-50 relative overflow-hidden">
        
        <div class="text-center mb-16">
            <div class="w-16 h-16 bg-blue-600 rounded-[25px] flex items-center justify-center text-white mx-auto shadow-2xl rotate-12 mb-8 animate-bounce">
                <i class="fas fa-lock"></i>
            </div>
            <h2 class="text-5xl font-black italic tracking-tighter">HELLO <span class="text-blue-600 italic">AGAIN.</span></h2>
            <p class="text-slate-400 font-bold italic mt-4 uppercase tracking-[4px] text-[10px]">Enter your vault credentials</p>
        </div>

        <form id="grandLoginForm" method="post" class="space-y-6">
            <div class="group">
                <label class="text-[9px] font-black uppercase tracking-[4px] text-slate-400 ml-6 mb-2 block group-focus-within:text-blue-600 transition">Email Identity</label>
                <input type="email" name="usere" required class="w-full p-6 bg-slate-50 rounded-3xl outline-none focus:bg-white focus:ring-4 focus:ring-blue-100 font-bold italic transition-all border border-transparent focus:border-blue-600" placeholder="user@medicure.grand">
            </div>

            <div class="group">
                <label class="text-[9px] font-black uppercase tracking-[4px] text-slate-400 ml-6 mb-2 block group-focus-within:text-blue-600 transition">Passphrase</label>
                <input type="password" name="userp" required class="w-full p-6 bg-slate-50 rounded-3xl outline-none focus:bg-white focus:ring-4 focus:ring-blue-100 font-bold italic transition-all border border-transparent focus:border-blue-600" placeholder="••••••••">
            </div>

            <div class="flex justify-between items-center px-4">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" class="w-4 h-4 rounded-md accent-blue-600">
                    <span class="text-[10px] font-black italic text-slate-400 uppercase tracking-widest">Keep me active</span>
                </label>
                <a href="#" class="text-[10px] font-black italic text-blue-600 uppercase tracking-widest hover:underline">Reset Key?</a>
            </div>

            <button type="submit" name="Add" class="w-full bg-slate-900 text-white py-7 rounded-[35px] font-black italic text-2xl hover:bg-blue-600 hover:shadow-3xl shadow-blue-200 transition-all active:scale-95 mt-6">
                Login<i class="fas fa-key ml-2 text-sm opacity-50"></i>
            </button>
        </form>

        <div class="mt-12 text-center">
            <p class="text-[10px] font-black italic text-slate-300 uppercase tracking-[4px]">No have an account?<a href="register.php" class="text-blue-600 underline ml-1 hover:text-black transition">Create Entry</a></p>
        </div>
    </div>

 

</body>
</html>