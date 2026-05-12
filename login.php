<?php include 'db.php'; session_start(); ?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<style>
body{
    font-family: Arial;
    background: linear-gradient(to right, #667eea, #764ba2);
}
.login-box{
    width:300px;
    margin:100px auto;
    background:white;
    padding:20px;
    border-radius:10px;
    text-align:center;
}
input{
    width:90%;
    padding:10px;
    margin:10px 0;
}
button{
    background:#764ba2;
    color:white;
    padding:10px;
    width:100%;
    border:none;
}
a{
    text-decoration:none;
    color:blue;
}
</style>
</head>

<body>

<div class="login-box">
<h2>Login</h2>

<form method="POST">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button name="login">Login</button>
</form>

<p>New user? <a href="register.php">Register here</a></p>

</div>

</body>
</html>

<?php
if(isset($_POST['login'])){
    $email=$_POST['email'];
    $pass=$_POST['password'];

    $res=$conn->query("SELECT * FROM users WHERE email='$email' AND password='$pass'");
    
    if($res->num_rows>0){
        $_SESSION['user']=$email;
        header("Location:index.php");
    } else {
        echo "<p style='color:red;text-align:center;'>Invalid Login!</p>";
    }
}
?>