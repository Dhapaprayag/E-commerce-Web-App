<?php 
include 'db.php'; 
session_start();

// Check login
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Book Store</title>

<style>
body{
    font-family:Arial;
    margin:0;
    background:linear-gradient(to right,#ffecd2,#fcb69f);
}
.navbar{
    background:#333;
    color:white;
    padding:15px;
    display:flex;
    justify-content:space-between;
}
.navbar a{
    color:white;
    text-decoration:none;
    margin-left:15px;
}
.container{
    padding:20px;
}
.books{
    display:flex;
    flex-wrap:wrap;
    gap:20px;
    justify-content:center;
}
.card{
    width:220px;
    background:white;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,0.2);
}
.card img{
    width:100%;
    height:250px;
}
.btn{
    display:block;
    text-align:center;
    margin:10px;
    padding:10px;
    background:#ff7e5f;
    color:white;
    text-decoration:none;
}
</style>

</head>

<body>

<div class="navbar">
    <div>📚 Book Store</div>
    <div>
        Welcome <?php echo $_SESSION['user']; ?> |
        <a href="cart.php">🛒 Cart</a>
        <a href="logout.php" style="color:red;">Logout</a>
    </div>
</div>

<div class="container">
<h2 style="text-align:center;">Books</h2>

<div class="books">

<?php
$res = $conn->query("SELECT * FROM books");
while($row = $res->fetch_assoc()){
?>

<div class="card">
    <img src="images/<?php echo $row['image']; ?>">
    <h3><?php echo $row['title']; ?></h3>
    <p>₹<?php echo $row['price']; ?></p>
    <a href="add_cart.php?id=<?php echo $row['id']; ?>" class="btn">Add to Cart</a>
</div>

<?php } ?>

</div>
</div>

</body>
</html>