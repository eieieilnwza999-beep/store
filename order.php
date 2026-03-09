<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.html");
}
?>

<h2>สั่งซื้อถุงคลุมดิน</h2>

<form action="save_order.php" method="POST">
จำนวนถุง
<input type="number" name="quantity">

<button type="submit">สั่งซื้อ</button>
</form>