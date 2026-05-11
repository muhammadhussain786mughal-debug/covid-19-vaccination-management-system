<?php

include 'connection.php';
if(isset($_POST['add'])){
    $email=$_POST['email'];
    $sql="INSERT INTO `subscriptions`(`email`) VALUES ('$email')";
    $result=mysqli_query($conn,$sql);
    if($result){
        header('location:index.php');

    }else{
        echo 'Subscription not send try again';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer</title>
</head>
<body>
    <section class="py-24 px-10">
        <div class="max-w-7xl mx-auto newsletter-section rounded-[80px] p-12 lg:p-24 relative overflow-hidden shadow-3xl">
            <div class="relative z-10 grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="text-5xl lg:text-7xl font-black text-white italic leading-tight tracking-tighter">Stay In <br> The <span class="text-blue-400">Loop.</span></h2>
                    <p class="text-slate-400 mt-6 text-lg">Join our medical network for exclusive health insights.</p>
                </div>
                <div>
                    <form id="newsForm" method="post" class="bg-white/10 backdrop-blur-md p-3 rounded-[40px] border border-white/20 flex flex-col sm:flex-row gap-3">
                        <input type="email" name="email" required placeholder="yourname@email.com" class="flex-grow bg-transparent px-8 py-5 text-white outline-none font-bold">

<input type="submit" name="add" value="SUBSCRIBED" 
    class="bg-[#2563eb] text-white font-black py-4 px-10 rounded-full shadow-[0_10px_25px_-5px_rgba(37,99,235,0.4)] hover:bg-[#1d4ed8] transition-all duration-300 cursor-pointer uppercase text-[12px] tracking-wider border-none outline-none active:scale-95">                </div>
            </div>
        </div>
    </section>
</body>
</html>