<?php

session_start();

include "config.php";


if(!isset($_SESSION['username'])){

header("Location:index.php");

exit();

}



/* MAKE PAYMENT */

if(isset($_POST['make_payment'])){


    $bill_id = $_POST['bill_id'];

    $customer_id = $_POST['customer_id'];

    $amount_paid = $_POST['amount_paid'];

    $payment_method = $_POST['payment_method'];

    $receipt_no = "REC".rand(1000,9999);

    $payment_date = $_POST['payment_date'];



    $insert=mysqli_query($conn,


    "INSERT INTO payments

    (
    bill_id,
    customer_id,
    amount_paid,
    payment_method,
    receipt_no,
    payment_date
    )


    VALUES

    (

    '$bill_id',

    '$customer_id',

    '$amount_paid',

    '$payment_method',

    '$receipt_no',

    '$payment_date'

    )"

    );



    if($insert){


        mysqli_query($conn,

        "UPDATE bills 
        SET status='Paid'
        WHERE id='$bill_id'"

        );


        $message="Payment completed successfully";


    }else{


        $message="Payment failed";


    }



}



?>



<!DOCTYPE html>

<html lang="en">


<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>
Payments
</title>


<link rel="stylesheet" href="css/style.css">


</head>



<body>



<div class="header">

<h1>
Payment Management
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
Make Payment
</h2>




<form method="POST">



<select name="bill_id" required>


<option>
Select Bill
</option>


<?php


$b=mysqli_query($conn,


"SELECT bills.*,customers.fullname

FROM bills

INNER JOIN customers

ON bills.customer_id=customers.id

WHERE bills.status='Unpaid'"

);



while($row=mysqli_fetch_assoc($b)){


?>


<option value="<?php echo $row['id']; ?>">


Bill No:
<?php echo $row['id']; ?>

-

<?php echo $row['fullname']; ?>

-

TZS <?php echo number_format($row['total_amount']); ?>


</option>


<?php } ?>


</select>





<input

type="number"

name="customer_id"

placeholder="Customer ID"

required

>




<input

type="number"

name="amount_paid"

placeholder="Amount Paid"

required

>




<select name="payment_method">


<option>
Cash
</option>


<option>
Mobile Money
</option>


<option>
Bank
</option>


</select>




<input

type="date"

name="payment_date"

required

>




<button name="make_payment">

Pay Now

</button>



</form>



</div>







<div class="table-box">


<h2>
Payment History
</h2>



<table>


<tr>

<th>ID</th>

<th>Bill ID</th>

<th>Customer ID</th>

<th>Amount</th>

<th>Method</th>

<th>Receipt</th>

<th>Date</th>

</tr>




<?php


$result=mysqli_query($conn,


"SELECT * FROM payments

ORDER BY id DESC"

);



while($row=mysqli_fetch_assoc($result)){


?>


<tr>


<td>
<?php echo $row['id']; ?>
</td>


<td>
<?php echo $row['bill_id']; ?>
</td>


<td>
<?php echo $row['customer_id']; ?>
</td>


<td>
TZS <?php echo number_format($row['amount_paid']); ?>
</td>


<td>
<?php echo $row['payment_method']; ?>
</td>


<td>
<?php echo $row['receipt_no']; ?>
</td>


<td>
<?php echo $row['payment_date']; ?>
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