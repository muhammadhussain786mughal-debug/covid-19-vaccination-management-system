<?php
session_start();
include 'conn.php';
if(isset($_POST['add'])){
    $uid=$_SESSION['uid'];
    $name=$_POST['uname'];
    $oname=$_POST['oname'];
    $uemail=$_POST['uemail'];
    $radio=$_POST['status'];
    $message=$_POST['anote'];

$sql = "INSERT INTO `orderstatus`(`user_id`, `username`, `Itemname`, `useremail`, `orderstatus`, `Message`) 
            VALUES ('$uid', '$name', '$oname', '$uemail', '$radio', '$message')";
    $result=mysqli_query($conn,$sql);
    if($result){
        header('location:message.php');
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Order Status</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
    *{margin:0;padding:0;box-sizing:border-box;}
    :root{
        --sidebar-w:260px;--bg:#f0f4f8;--white:#fff;--border:#e2e8f0;
        --text:#0f172a;--muted:#64748b;--hint:#94a3b8;--accent:#4f8ef7;
        --radius:14px;--shadow:0 1px 3px rgba(0,0,0,0.06),0 4px 16px rgba(0,0,0,0.06);
    }
    body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--bg);display:flex;min-height:100vh;color:var(--text);}

    .main{margin-left:var(--sidebar-w);width:calc(100% - var(--sidebar-w));padding:32px 36px;}

    /* Page Header */
    .page-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;}
    .page-head h1{font-size:22px;font-weight:700;display:flex;align-items:center;gap:10px;}
    .page-head h1 i{color:var(--accent);}
    .page-head p{font-size:13px;color:var(--muted);margin-top:4px;display:flex;align-items:center;gap:5px;}
    .page-head p i{font-size:9px;color:var(--hint);}

    .center{max-width:780px;}

    /* Info box */
    .info-box{
        background:var(--accent);
        background:linear-gradient(135deg,#4f8ef7,#2563eb);
        border-radius:12px;
        padding:16px 20px;
        display:flex;align-items:flex-start;gap:12px;
        margin-bottom:22px;
        box-shadow:0 4px 14px rgba(79,142,247,0.25);
    }
    .info-box-icon{
        width:36px;height:36px;
        background:rgba(255,255,255,0.15);
        border-radius:9px;
        display:flex;align-items:center;justify-content:center;
        font-size:15px;color:#fff;flex-shrink:0;
    }
    .info-box-text{font-size:13px;color:rgba(255,255,255,0.9);line-height:1.6;font-weight:500;}
    .info-box-text strong{color:#fff;font-weight:700;}

    /* Card */
    .card{background:var(--white);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden;margin-bottom:20px;}
    .card-head{padding:16px 22px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:10px;}
    .chi{width:36px;height:36px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0;}
    .chi.blue{background:#eff6ff;color:#2563eb;}
    .chi.purple{background:#faf5ff;color:#7c3aed;}
    .chi.amber{background:#fffbeb;color:#d97706;}
    .chi.green{background:#f0fdf4;color:#16a34a;}
    .cht{font-size:14px;font-weight:600;color:var(--text);}
    .chs{font-size:11px;color:var(--hint);margin-top:1px;}
    .card-body{padding:22px;}

    /* Form */
    .form-row{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:18px;}
    .form-row.single{grid-template-columns:1fr;}
    .field{display:flex;flex-direction:column;gap:7px;}

    label{display:flex;align-items:center;gap:6px;font-size:12px;font-weight:600;color:var(--text);text-transform:uppercase;letter-spacing:0.5px;}
    label i{font-size:10px;color:var(--hint);}

    .inp{position:relative;}
    .inp .ico{position:absolute;left:13px;top:50%;transform:translateY(-50%);font-size:13px;color:var(--hint);pointer-events:none;z-index:1;}
    .inp .ico.top{top:14px;transform:none;}

    input[type="text"],
    input[type="email"],
    select,
    textarea{
        width:100%;
        padding:11px 13px 11px 38px;
        border:1.5px solid var(--border);
        border-radius:10px;
        font-size:13.5px;
        font-family:'Plus Jakarta Sans',sans-serif;
        color:var(--text);
        background:#fff;
        outline:none;
        transition:border-color .2s,box-shadow .2s;
        appearance:none;
    }
    textarea{padding:12px 13px 12px 38px;min-height:110px;resize:vertical;line-height:1.6;}
    select{
        background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
        background-repeat:no-repeat;background-position:right 13px center;
    }
    input:focus,select:focus,textarea:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(79,142,247,0.12);}
    input::placeholder,textarea::placeholder{color:var(--hint);}

    /* Status options styled */
    .status-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;}
    .status-opt{position:relative;}
    .status-opt input{display:none;}
    .status-btn{
        border:1.5px solid var(--border);
        border-radius:10px;
        padding:11px 10px;
        text-align:center;
        cursor:pointer;
        font-size:12px;font-weight:600;
        color:var(--muted);
        transition:all .2s;
        display:flex;flex-direction:column;align-items:center;gap:6px;
    }
    .status-btn i{font-size:16px;}
    .status-opt input:checked + .status-btn{border-color:var(--accent);background:var(--accent);color:#fff;box-shadow:0 4px 12px rgba(79,142,247,0.3);}

    /* Status colors */
    .status-opt.pending input:checked + .status-btn{background:#f59e0b;border-color:#f59e0b;box-shadow:0 4px 12px rgba(245,158,11,0.3);}
    .status-opt.onway input:checked + .status-btn{background:#2563eb;border-color:#2563eb;box-shadow:0 4px 12px rgba(37,99,235,0.3);}
    .status-opt.delivered input:checked + .status-btn{background:#16a34a;border-color:#16a34a;box-shadow:0 4px 12px rgba(22,163,74,0.3);}
    .status-opt.cancelled input:checked + .status-btn{background:#dc2626;border-color:#dc2626;box-shadow:0 4px 12px rgba(220,38,38,0.3);}

    /* Submit button */
    .btn-submit{
        width:100%;padding:13px;
        background:linear-gradient(135deg,#4f8ef7,#2563eb);
        color:#fff;border:none;border-radius:10px;
        font-size:14px;font-weight:700;
        font-family:'Plus Jakarta Sans',sans-serif;
        cursor:pointer;
        display:flex;align-items:center;justify-content:center;gap:9px;
        transition:all .2s;
        box-shadow:0 4px 14px rgba(79,142,247,0.35);
    }
    .btn-submit:hover{transform:translateY(-2px);box-shadow:0 6px 22px rgba(79,142,247,0.45);}
    .btn-submit:active{transform:translateY(0);}
    .btn-submit i{font-size:14px;}

    .btn-reset{
        width:100%;padding:11px;
        background:var(--white);color:var(--muted);
        border:1.5px solid var(--border);border-radius:10px;
        font-size:13px;font-weight:600;
        font-family:'Plus Jakarta Sans',sans-serif;
        cursor:pointer;
        display:flex;align-items:center;justify-content:center;gap:7px;
        margin-top:10px;transition:all .2s;
    }
    .btn-reset:hover{background:#f8fafc;color:var(--text);}

    /* Toast */
    .toast{display:none;position:fixed;top:24px;right:24px;background:#0f172a;color:#f0f4ff;padding:13px 18px;border-radius:12px;font-size:13px;font-weight:500;align-items:center;gap:9px;z-index:9999;box-shadow:0 8px 32px rgba(0,0,0,0.2);animation:slideIn .3s ease;}
    .toast.show{display:flex;}
    @keyframes slideIn{from{opacity:0;transform:translateX(30px)}to{opacity:1;transform:translateX(0)}}
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="toast" id="toast">
    <i class="fa-solid fa-circle-check" style="color:#4ade80;font-size:15px;"></i>
    Order status updated successfully!
</div>

<div class="main">

    <div class="page-head">
        <div>
            <h1><i class="fa-solid fa-truck-fast"></i> Update Order Status</h1>
            <p><i class="fa-solid fa-circle-info"></i> Send real-time notification and status to the user</p>
        </div>
    </div>

    <div class="center">

        <!-- Info Box -->
        <div class="info-box">
            <div class="info-box-icon"><i class="fa-solid fa-bell"></i></div>
            <div class="info-box-text">
                <strong>Admin Alert:</strong> Yahan se aap user ko real-time notification aur order status bhej sakte hain. User ko email update mil jayega.
            </div>
        </div>

        <form method="post" >

            <!-- User & Order Info -->
            <div class="card">
                <div class="card-head">
                    <div class="chi blue"><i class="fa-solid fa-user-tie"></i></div>
                    <div>
                        <div class="cht">User & Order Details</div>
                        <div class="chs">Enter user and order information</div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="form-row">
                        <div class="field">
                            <label><i class="fa-solid fa-user"></i> User Name</label>
                            <div class="inp">
                                <i class="ico fa-solid fa-user"></i>
                                <input type="text" name="uname" placeholder="e.g. Ahmed Khan" required>
                            </div>
                        </div>
                        <div class="field">
                            <label><i class="fa-solid fa-box"></i> Order Name</label>
                            <div class="inp">
                                <i class="ico fa-solid fa-box"></i>
                                <input type="text" name="oname" placeholder="e.g. Panadol Pack" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-row single">
                        <div class="field">
                            <label><i class="fa-solid fa-envelope"></i> User Email Address</label>
                            <div class="inp">
                                <i class="ico fa-solid fa-envelope"></i>
                                <input type="email" name="uemail" placeholder="email@example.com">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Status -->
            <div class="card">
                <div class="card-head">
                    <div class="chi amber"><i class="fa-solid fa-list-check"></i></div>
                    <div>
                        <div class="cht">Order Status</div>
                        <div class="chs">Select the current status of the order</div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="status-grid">
                        <label class="status-opt pending">
                            <input type="radio" name="status" value="Pending" checked>
                            <div class="status-btn">
                                <i class="fa-solid fa-clock"></i>
                                Pending
                            </div>
                        </label>
                        <label class="status-opt onway">
                            <input type="radio" name="status" value="On the Way">
                            <div class="status-btn">
                                <i class="fa-solid fa-truck-fast"></i>
                                On the Way
                            </div>
                        </label>
                        <label class="status-opt delivered">
                            <input type="radio" name="status" value="Delivered">
                            <div class="status-btn">
                                <i class="fa-solid fa-circle-check"></i>
                                Delivered
                            </div>
                        </label>
                        <label class="status-opt cancelled">
                            <input type="radio" name="status" value="Cancelled">
                            <div class="status-btn">
                                <i class="fa-solid fa-circle-xmark"></i>
                                Cancelled
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Admin Message -->
            <div class="card">
                <div class="card-head">
                    <div class="chi purple"><i class="fa-solid fa-message"></i></div>
                    <div>
                        <div class="cht">Admin Message</div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="field">
                        <label><i class="fa-solid fa-pen-to-square"></i> Message</label>
                        <div class="inp">
                            <i class="ico top fa-solid fa-pen-to-square"></i>
                            <textarea name="anote" placeholder="Tumhara order pack ho gaya hai aur kal tak mil jayega..."></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <button type="submit" name="add" class="btn-submit">
                <i class="fa-solid fa-paper-plane"></i> Update Order & Send Alert
            </button>
            <button type="reset" class="btn-reset">
                <i class="fa-solid fa-rotate-left"></i> Reset Form
            </button>

        </form>
    </div>
</div>



</body>
</html>