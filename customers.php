<?php

session_start();

include "config.php";


if(!isset($_SESSION['username'])){

    header("Location:index.php");

    exit();

}



/* ADD CUSTOMER */

if(isset($_POST['add_customer'])){


    $customer_id = $_POST['customer_id'];

    $fullname = $_POST['fullname'];

    $phone = $_POST['phone'];

    $address = $_POST['address'];

    $meter_number = $_POST['meter_number'];

    $meter_type = $_POST['meter_type'];

    $status = "Active";



    $sql = mysqli_query(
        $conn,

        "INSERT INTO customers
        (
        customer_id,
        fullname,
        phone,
        address,
        meter_number,
        meter_type,
        status
        )

        VALUES

        (
        '$customer_id',
        '$fullname',
        '$phone',
        '$address',
        '$meter_number',
        '$meter_type',
        '$status'
        )"
    );



    if($sql){

        $message="Customer added successfully";

    }else{

        $message="Failed to add customer";

    }


}



/* DELETE CUSTOMER */

if(isset($_GET['delete'])){


    $id=$_GET['delete'];


    mysqli_query(
        $conn,
        "DELETE FROM customers WHERE id='$id'"
    );


    header("Location:customers.php");

}



?>



<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>
Customers
</title>


<link rel="stylesheet" href="css/style.css">


</head>


<body>



<div class="header">

<h1>
Customer Management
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
Add New Customer
</h2>



<form method="POST">



<input 
type="text"
name="customer_id"
placeholder="Customer ID (Example C001)"
required>



<input 
type="text"
name="fullname"
placeholder="Full Name"
required>



<input 
type="text"
name="phone"
placeholder="Phone Number"
required>



<input 
type="text"
name="address"
placeholder="Address"
required>



<input 
type="text"
name="meter_number"
placeholder="Meter Number"
required>




<select name="meter_type">


<option>
Domestic
</option>


<option>
Commercial
</option>


<option>
Industrial
</option>


</select>




<button name="add_customer">

Add Customer

</button>



</form>



</div>






<div class="table-box">


<h2>
Customer List
</h2>


<table>


<tr>

<th>ID</th>

<th>Customer ID</th>

<th>Name</th>

<th>Phone</th>

<th>Address</th>

<th>Meter Number</th>

<th>Type</th>

<th>Status</th>

<th>Action</th>


</tr>



<?php


$result=mysqli_query(
$conn,
"SELECT * FROM customers ORDER BY id DESC"
);



while($row=mysqli_fetch_assoc($result)){


?>


<tr>


<td>
<?php echo $row['id']; ?>
</td>


<td>
<?php echo $row['customer_id']; ?>
</td>


<td>
<?php echo $row['fullname']; ?>
</td>


<td>
<?php echo $row['phone']; ?>
</td>


<td>
<?php echo $row['address']; ?>
</td>


<td>
<?php echo $row['meter_number']; ?>
</td>


<td>
<?php echo $row['meter_type']; ?>
</td>


<td>
<?php echo $row['status']; ?>
</td>


<td>

<a class="btn-danger"
href="customers.php?delete=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this customer?')">

Delete

</a>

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