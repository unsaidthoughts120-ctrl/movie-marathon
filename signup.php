<?php
include "db.php";

$message="";

if(isset($_POST['signup'])){

$username=$_POST['username'];
$email=$_POST['email'];
$password=password_hash($_POST['password'],PASSWORD_DEFAULT);

$sql="INSERT INTO users(username,email,password)
VALUES('$username','$email','$password')";

if($conn->query($sql)){
$message="Account Created!";
}else{
$message="Email Already Exists";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<style>

body{
font-family:Poppins,sans-serif;
background:#e5e5e5;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.card{
background:white;
padding:40px;
width:350px;
border:3px solid black;
box-shadow:8px 8px 0 black;
}

input{
width:100%;
padding:12px;
margin-bottom:15px;
border:2px solid black;
}

button{
width:100%;
padding:12px;
background:black;
color:white;
border:none;
}

</style>
</head>
<body>

<div class="card">

<h1 align="center">SIGN UP</h1>

<p><?php echo $message; ?></p>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button name="signup">CREATE ACCOUNT</button>

</form>

<br>

<center>
<a href="index.php">Back Login</a>
</center>

</div>

</body>
</html>