<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $cek = mysqli_query($conn,"
        SELECT * FROM user
        WHERE username='$username'
        AND password='$password'
    ");

    if(mysqli_num_rows($cek)>0){
        $_SESSION['login']=true;
        header("Location:index.php");
        exit;
    }else{
        $error = "Username / Password salah";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Gudang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
    background: url('assets/img/bg-login.jpg.jpeg') no-repeat center center fixed;
    background-size: cover;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}
.box{
    width:380px;
    background: rgba(255,255,255,0.15);
    padding:35px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,.2);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.3);
}
    </style>
</head>
<body>

<div class="box">
    <h3 class="text-center mb-4">Login Gudang</h3>

    <?php if(isset($error)){ ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php } ?>

    <form method="POST">
        <input type="text"
               name="username"
               class="form-control mb-3"
               placeholder="Username"
               required>

        <input type="password"
               name="password"
               class="form-control mb-3"
               placeholder="Password"
               required>

        <button name="login"
                class="btn btn-primary w-100">
                Login
        </button>
    </form>
</div>

</body>
</html>