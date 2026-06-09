<?php
include "db.php";

$msg="";

if(isset($_POST['reset'])){

$email=$_POST['email'];
$newpass=password_hash($_POST['password'],PASSWORD_DEFAULT);

$sql=$conn->query("SELECT * FROM users WHERE email='$email'");

if($sql->num_rows>0){

$conn->query(
"UPDATE users SET password='$newpass'
WHERE email='$email'"
);

$msg="Password Updated Successfully";

}else{

$msg="Email Not Found";

}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reset Password</title>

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

<h1>RESET PASSWORD</h1>

<p><?php echo $msg; ?></p>

<form method="POST">

<input type="email"
name="email"
placeholder="Email"
required>

<input type="password"
name="password"
placeholder="New Password"
required>

<button name="reset">
RESET PASSWORD
</button>

</form>

<br>

<a href="index.php">Back Login</a>

</div>

</body>
</html>