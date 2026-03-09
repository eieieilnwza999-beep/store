<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin'])){
    echo "เฉพาะพนักงานเท่านั้น";
    exit();
}

$sql = "SELECT users.firstname,users.lastname,users.phone,users.address,
orders.quantity,orders.order_date
FROM orders
JOIN users ON orders.user_id = users.id";

$result = $conn->query($sql);
?>

<h2>รายการสั่งซื้อถุงคลุมดิน</h2>

<table border="1">

<tr>
<th>ชื่อ</th>
<th>เบอร์โทร</th>
<th>ที่อยู่</th>
<th>จำนวน</th>
<th>เวลา</th>
</tr>

<?php

while($row = $result->fetch_assoc()){

echo "<tr>
<td>".$row['firstname']." ".$row['lastname']."</td>
<td>".$row['phone']."</td>
<td>".$row['address']."</td>
<td>".$row['quantity']."</td>
<td>".$row['order_date']."</td>
</tr>";

}

?>

</table>