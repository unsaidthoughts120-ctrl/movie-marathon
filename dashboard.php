<?php
session_start();

if(!isset($_SESSION['user'])){
header("Location:index.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<style>

body{
font-family:Poppins,sans-serif;
background:#f4f4f4;
padding:40px;
}

.card{
background:white;
padding:30px;
border-radius:10px;
max-width:600px;
margin:auto;
}

a{
background:black;
color:white;
padding:10px 20px;
text-decoration:none;
}

</style>
</head>
<body>

<div class="card">

<h1>
Welcome,
<?php echo $_SESSION['user']; ?>
</h1>

<p>You are successfully logged in.</p>

<br>

<a href="logout.php">
Logout
</a>

</div>

</body>
</html>