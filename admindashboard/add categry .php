<?php
include 'conn.php';
if(isset($_POST['Add'])){
    $name=$_POST['addct'];
    $sql="INSERT INTO `categories`( `cname`) VALUES ('$name')";
    $result=mysqli_query($conn,$sql);
    if($result){
        header('location:addproduct.php');
    }else{
        echo 'category not add';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add-Category</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
    *{margin:0;padding:0;box-sizing:border-box;}
    :root{
        --sidebar-w:260px;--bg:#f0f4f8;--white:#fff;--border:#e2e8f0;
        --text:#0f172a;--muted:#64748b;--hint:#94a3b8;--accent:#4f8ef7;
        --radius:14px;--shadow:0 1px 3px rgba(0,0,0,0.06),0 4px 16px rgba(0,0,0,0.06);
    }
    body{
        font-family:'Plus Jakarta Sans',sans-serif;
        background:var(--bg);
        display:flex;
        min-height:100vh;
        color:var(--text);
    }

    .main-content{
        margin-left:var(--sidebar-w);
        width:calc(100% - var(--sidebar-w));
        display:flex;
        justify-content:center;
        align-items:center;
        padding:40px;
        min-height:100vh;
    }

    /* Card */
    .card{
        background:var(--white);
        border:1px solid var(--border);
        border-radius:var(--radius);
        box-shadow:var(--shadow);
        width:100%;
        max-width:440px;
        overflow:hidden;
    }

    /* Card Header */
    .card-head{
        padding:22px 28px;
        border-bottom:1px solid var(--border);
        display:flex;
        align-items:center;
        gap:12px;
    }
    .card-head-icon{
        width:42px;height:42px;
        background:#eff6ff;
        color:#2563eb;
        border-radius:11px;
        display:flex;align-items:center;justify-content:center;
        font-size:18px;
        flex-shrink:0;
    }
    .card-head-title{
        font-size:16px;
        font-weight:700;
        color:var(--text);
    }
    .card-head-sub{
        font-size:11px;
        color:var(--hint);
        margin-top:2px;
    }

    /* Card Body */
    .card-body{padding:26px 28px;}

    /* Form group */
    .form-group{margin-bottom:22px;}

    label{
        display:flex;
        align-items:center;
        gap:6px;
        font-size:12.5px;
        font-weight:600;
        color:var(--text);
        margin-bottom:8px;
    }
    label i{font-size:10px;color:var(--hint);}

    .input-wrapper{position:relative;}
    .input-wrapper .ico{
        position:absolute;
        left:13px;
        top:50%;
        transform:translateY(-50%);
        font-size:13px;
        color:var(--hint);
        pointer-events:none;
    }

    input[type="text"]{
        width:100%;
        padding:11px 13px 11px 38px;
        border:1.5px solid var(--border);
        border-radius:10px;
        font-size:14px;
        font-family:'Plus Jakarta Sans',sans-serif;
        color:var(--text);
        background:#fff;
        outline:none;
        transition:border-color .2s,box-shadow .2s;
    }
    input[type="text"]:focus{
        border-color:var(--accent);
        box-shadow:0 0 0 3px rgba(79,142,247,0.12);
    }
    input[type="text"]::placeholder{color:var(--hint);}

    /* Tip box */
    .tip-box{
        background:#fffbeb;
        border:1px solid #fde68a;
        border-radius:10px;
        padding:12px 14px;
        display:flex;
        gap:9px;
        align-items:flex-start;
        margin-bottom:22px;
    }
    .tip-box i{color:#d97706;font-size:13px;margin-top:1px;flex-shrink:0;}
    .tip-text{font-size:12px;color:#92400e;line-height:1.6;}
    .tip-text strong{font-weight:700;}

    /* Submit button */
    button[type="submit"]{
        width:100%;
        background:linear-gradient(135deg,#4f8ef7,#2563eb);
        color:#fff;
        padding:13px;
        border:none;
        border-radius:10px;
        font-size:14px;
        font-weight:700;
        font-family:'Plus Jakarta Sans',sans-serif;
        cursor:pointer;
        display:flex;
        justify-content:center;
        align-items:center;
        gap:9px;
        transition:all .2s;
        box-shadow:0 4px 14px rgba(79,142,247,0.35);
    }
    button[type="submit"]:hover{
        transform:translateY(-2px);
        box-shadow:0 6px 22px rgba(79,142,247,0.45);
    }
    button[type="submit"]:active{transform:translateY(0);}
    button[type="submit"] i{font-size:14px;}
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="card">

            <div class="card-head">
                <div class="card-head-icon"><i class="fa-solid fa-folder-plus"></i></div>
                <div>
                    <div class="card-head-title">Add New Category</div>
                    <div class="card-head-sub">Category will appear in Add Product dropdown</div>
                </div>
            </div>

            <div class="card-body">

                <div class="tip-box">
                    <i class="fa-solid fa-lightbulb"></i>
                    <div class="tip-text"><strong>Tip:</strong> After adding, you will be redirected to Add Product page automatically.</div>
                </div>

                <form action="" method="post">
                    <div class="form-group">
                        <label><i class="fa-solid fa-tag"></i> Category Name</label>
                        <div class="input-wrapper">
                            <i class="ico fa-solid fa-folder"></i>
                            <input type="text" name="addct" id="addct" placeholder="e.g. Electronics" required>
                        </div>
                    </div>

                    <button type="submit" name="Add" value="Add">
                        <i class="fa-solid fa-circle-plus"></i> Add Category
                    </button>
                </form>

            </div>
        </div>
    </div>
</body>
</html>