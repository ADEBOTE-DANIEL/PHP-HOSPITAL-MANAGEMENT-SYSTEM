<?php
include_once 'include/config.php';
session_start();
if(isset($_SESSION['doctor_email'])){
    header("location:dashboard.php");
}
if(isset($_POST['doctors_login']))
{
    $status=true;
    if (empty($_POST['email'])) {
        $status=false;
        $error_email="Email field is required";
    } else {
        $email=$_POST['email'];
    }
    if (empty($_POST['password'])) {
        $status=false;
        $error_pass="Password field is required";
    } else {
        $password=$_POST['password'];
    }
    if($status==true){
    $sql="SELECT * FROM doctors WHERE doctor_email='$email'";
    $run=mysqli_query($conn, $sql);
    if (mysqli_num_rows($run)) {
        $doctors=mysqli_fetch_assoc($run);
        if($doctors['doctor_pincode']==$password){
            $_SESSION['doctor_email']=$email;
            header("location:dashboard.php");
        } else{
            $error_pass="password incorrect";
        }
    } else {
        $error_email="Email Not Registered";
    }
}
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.101.0">
    <title>My Hospital Doctor Login</title>




    <!-- Bootstrap core CSS -->
<link href="./assets/css/bootstrap.min.css" rel="stylesheet">





    <style>
    .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
    }

    @media (min-width: 768px) {
        .bd-placeholder-img-lg {
        font-size: 3.5rem;
        }
    }
    </style>


    <!-- Custom styles for this template -->
    <link href="./assets/floating-labels.css" rel="stylesheet">
</head>
<body>

<form class="form-signin" method="post">
<div class="text-center mb-4">
    <img class="mb-4" src="./assets/1.jpg" alt="" width="72" height="72">
</div>

<div class="form-label-group">
    <input type="email" id="inputEmail" name= "email" class="form-control" placeholder="Email address" value="<?=(isset($email))?$email:''?>" >
    <label for="inputEmail">Email address</label>
    <small class="text-danger">
        <?=(isset($error_email)) ? $error_email:''?>
    </small>
</div>

<div class="form-label-group">
    <input type="password" id="inputPassword" name= "password" class="form-control" placeholder="Password">
    <label for="inputPassword">Password</label>
    <small class="text-danger">
        <?=(isset($error_pass)) ? $error_pass:''?>
    </small>
</div>

<div class="checkbox mb-3">
    <label>
    <input type="checkbox" value="remember-me"> Remember me
    </label>
</div>
<button class="btn btn-lg btn-primary btn-block" type="submit" name="doctors_login">Sign in</button>
<p class="mt-5 mb-3 text-muted text-center">&copy; 2017-2024</p>
</form>


</body>
</html>
