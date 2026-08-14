<?php

session_start();

include "config.php";


if(!isset($_SESSION['username'])){

    header("Location:index.php");

    exit();

}



/* ADD METER READING */

if(isset($_POST['add_reading'])){


    $customer_id = $_POST['customer_id'];

    $previous = $_POST['previous_reading'];

    $current = $_POST['current_reading'];

    $units = $current - $previous;

    $date = $_POST['reading_date'];



    $query = mysqli_query(
        $conn,

        "INSERT INTO meter_readings
        (
        customer_id,
        previous_reading,
        current_reading,
        units_used,
        reading_date
        )

        VALUES

        (
        '$customer_id',
        '$previous',
        '$current',
        '$units',
        '$date'
        )"
    );


    if($query){

        $message="Meter reading added successfully";

    }else{

        $message="Failed to add reading";

    }


}


?>


<!DOCTYPE html>

<html lang="en">


<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>
Meter Reading
</title>


<link rel="stylesheet" href="css/style.css">


</head>


<body>



<div class="header">

<h1>
Meter Reading Management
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
Add Meter Reading
</h2>



<form method="POST">


<select name="customer_id" required>


<option value="">
Select Customer
</option>



<?php


$customers=mysqli_query(
$conn,
"SELECT * FROM customers"
);



while($row=mysqli_fetch_assoc($customers)){


?>


<option value="<?php echo $row['id']; ?>">


<?php

echo $row['fullname'];

?>


</option>


<?php } ?>


</select>





<input

type="number"

name="previous_reading"

placeholder="Previous Reading"

required

>




<input

type="number"

name="current_reading"

placeholder="Current Reading"

required

>




<input

type="date"

name="reading_date"

required

>




<button name="add_reading">

Save Reading

</button>




</form>


</div>






<div class="table-box">


<h2>
Meter Reading List
</h2>



<table>


<tr>

<th>ID</th>

<th>Customer</th>

<th>Previous</th>

<th>Current</th>

<th>Units Used</th>

<th>Date</th>


</tr>



<?php


$result=mysqli_query(

$conn,

"SELECT 
meter_readings.*,
customers.fullname

FROM meter_readings

INNER JOIN customers

ON meter_readings.customer_id = customers.id

ORDER BY meter_readings.id DESC"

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
<?php echo $row['previous_reading']; ?>
</td>


<td>
<?php echo $row['current_reading']; ?>
</td>


<td>
<?php echo $row['units_used']; ?>
</td>


<td>
<?php echo $row['reading_date']; ?>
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