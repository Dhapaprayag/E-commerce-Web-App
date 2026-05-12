<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<style>
body{
    font-family:Arial;
    background:linear-gradient(to right,#36d1dc,#5b86e5);
}
.box{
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
    background:#5b86e5;
    color:white;
    padding:10px;
    width:100%;
    border:none;
}
a{
    color:blue;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="box">
<h2>Register</h2>

<form method="POST">
<input type="text" name="name" placeholder="Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button name="register">Register</button>
</form>

<p>Already have account? <a href="login.php">Login</a></p>

</div>

</body>
</html>

<?php
if(isset($_POST['register'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $pass=$_POST['password'];

    $conn->query("INSERT INTO users(name,email,password) VALUES('$name','$email','$pass')");
    echo "<p style='text-align:center;color:green;'>Registered Successfully!</p>";
}
?>