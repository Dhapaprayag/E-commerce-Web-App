<?php
include 'db.php';
session_start();

// Check login
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Cart</title>

<style>
body{
    font-family:Arial;
    background:linear-gradient(to right,#ff9a9e,#fad0c4);
}
.container{
    width:60%;
    margin:50px auto;
    background:white;
    padding:20px;
    border-radius:10px;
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
table{
    width:100%;
}
th, td{
    padding:10px;
    text-align:center;
}
.btn{
    padding:10px 20px;
    text-decoration:none;
    border-radius:5px;
    margin-top:10px;
    display:inline-block;
}
.order{
    background:green;
    color:white;
}
.back{
    background:black;
    color:white;
}
</style>

</head>

<body>

<div class="navbar">
    <div>🛒 Cart Page</div>
    <div>
        <a href="index.php">Home</a>
        <a href="logout.php" style="color:red;">Logout</a>
    </div>
</div>

<div class="container">

<h2>Your Cart</h2>

<table border="1">
<tr>
    <th>Book</th>
    <th>Price</th>
</tr>

<?php
$res = $conn->query("SELECT books.title, books.price 
                     FROM cart 
                     JOIN books ON cart.book_id = books.id");

while($row = $res->fetch_assoc()){
    $total += $row['price'];
?>
<tr>
    <td><?php echo $row['title']; ?></td>
    <td>₹<?php echo $row['price']; ?></td>
</tr>
<?php } ?>

<tr>
    <td><b>Total</b></td>
    <td><b>₹<?php echo $total; ?></b></td>
</tr>

</table>

<?php if($total > 0){ ?>
<a href="order_success.php" class="btn order">Place Order</a>
<?php } ?>

<a href="index.php" class="btn back">Continue Shopping</a>

</div>

</body>
</html>