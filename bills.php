<?php

session_start();

include "config.php";


if(!isset($_SESSION['username'])){

header("Location:index.php");

exit();

}


/* CREATE BILL */

if(isset($_POST['create_bill'])){


    $customer_id=$_POST['customer_id'];

    $reading_id=$_POST['reading_id'];

    $units=$_POST['units'];

    $unit_price=100;

    $service_charge=1000;


    $total_amount=($units*$unit_price)+$service_charge;


    $bill_month=$_POST['bill_month'];

    $status="Unpaid";



    mysqli_query($conn,

    "INSERT INTO bills

    (
    customer_id,
    reading_id,
    units,
    unit_price,
    service_charge,
    total_amount,
    bill_month,
    status
    )

    VALUES

    (
    '$customer_id',
    '$reading_id',
    '$units',
    '$unit_price',
    '$service_charge',
    '$total_amount',
    '$bill_month',
    '$status'
    )"

    );


    $message="Bill created successfully";


}



?>



<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Bills</title>

<link rel="stylesheet" href="css/style.css">

</head>


<body>


<div class="header">

<h1>
Billing Management
</h1>

</div>



<div class="menu">


<a href="index.php">
🏠 Dashboard
</a>


<a href="customers.php">
👥 Customers
</a>


<a href="meter_reading.php">
🚰 Meter Reading
</a>


<a href="bills.php">
🧾 Bills
</a>


<a href="payments.php">
💰 Payments
</a>


<a href="logout.php">
🚪 Logout
</a>


</div>




<div class="container">


<?php

if(isset($message)){

echo "<div class='success'>$message</div>";

}

?>



<div class="form-box">


<h2>
Generate Bill
</h2>



<form method="POST">


<select name="customer_id" required>


<option>
Select Customer
</option>


<?php


$c=mysqli_query($conn,

"SELECT * FROM customers"

);



while($row=mysqli_fetch_assoc($c)){


?>


<option value="<?php echo $row['id']; ?>">

<?php echo $row['fullname']; ?>

</option>


<?php } ?>


</select>





<select name="reading_id" required>


<option>
Select Reading
</option>



<?php


$r=mysqli_query($conn,

"SELECT * FROM meter_readings"

);



while($row=mysqli_fetch_assoc($r)){


?>


<option value="<?php echo $row['id']; ?>">


Reading ID:
<?php echo $row['id']; ?>

-
Units:
<?php echo $row['units_used']; ?>


</option>


<?php } ?>


</select>




<input 
type="number"
name="units"
placeholder="Units Used"
required>



<input

type="month"

name="bill_month"

required>



<button name="create_bill">

Generate Bill

</button>



</form>


</div>







<div class="table-box">


<h2>
Bills List
</h2>



<table>


<tr>

<th>ID</th>

<th>Customer</th>

<th>Units</th>

<th>Total Amount</th>

<th>Month</th>

<th>Status</th>

</tr>



<?php


$result=mysqli_query($conn,


"SELECT bills.*,customers.fullname

FROM bills

INNER JOIN customers

ON bills.customer_id=customers.id

ORDER BY bills.id DESC"

);



while($row=mysqli_fetch_assoc($result)){


?>


<tr>


<td>
<?php echo $row['id']; ?>
</td>


<td>
<?php echo $row['fullname']; ?>
</td>


<td>
<?php echo $row['units']; ?>
</td>


<td>

TZS <?php echo number_format($row['total_amount']); ?>

</td>


<td>
<?php echo $row['bill_month']; ?>
</td>


<td>
<?php echo $row['status']; ?>
</td>


</tr>


<?php } ?>


</table>


</div>


</div>




<footer>

Water Payment Billing System © 2026

</footer>


</body>

</html>