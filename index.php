<?php
session_start();
include "db.php";

$error = "";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = $conn->query("SELECT * FROM users WHERE email='$email'");

    if($sql->num_rows > 0){

        $user = $sql->fetch_assoc();

        if(password_verify($password,$user['password'])){

            $_SESSION['user'] = $user['username'];

            header("Location: dashboard.php");
            exit();

        } else {
            $error = "Wrong Password";
        }

    } else {
        $error = "Account Not Found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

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
margin-top:5px;
margin-bottom:15px;
border:2px solid black;
}

button{
width:100%;
padding:12px;
background:black;
color:white;
border:none;
cursor:pointer;
}

.password{
display:flex;
}

.password input{
flex:1;
}

.password button{
width:80px;
}

.error{
color:red;
margin-bottom:10px;
}

.links{
text-align:center;
margin-top:20px;
}

a{
color:black;
font-weight:bold;
text-decoration:none;
}

</style>
</head>
<body>

<div class="card">

<h1 align="center">SIGN IN</h1>

<?php if($error){ ?>
<p class="error"><?php echo $error; ?></p>
<?php } ?>

<form method="POST">

<label>Email</label>
<input type="email" name="email" required>

<label>Password</label>

<div class="password">
<input type="password" id="pass" name="password" required>
<button type="button" onclick="showPass()">SHOW</button>
</div>

<button name="login">SIGN IN</button>

</form>

<div class="links">
<a href="reset.php">Forgot Password?</a>
<br><br>
No account?
<a href="signup.php">Create One</a>
</div>

</div>

<script>
function showPass(){

let p=document.getElementById("pass");

if(p.type=="password"){
p.type="text";
}else{
p.type="password";
}

}
</script>

</body>
</html>