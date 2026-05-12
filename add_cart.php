<?php
include 'db.php';
session_start();

if(isset($_GET['id'])){
    $book_id = $_GET['id'];

    // TEMP user id (you can improve later)
    $user_id = 1;

    $conn->query("INSERT INTO cart(user_id, book_id, quantity) VALUES('$user_id','$book_id',1)");

    header("Location: index.php");
}
?>