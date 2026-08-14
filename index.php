<?php

session_start();

include "config.php";


/* LOGIN */

if(isset($_POST['login'])){


    $username = $_POST['username'];

    $password = $_POST['password'];


    $query = mysqli_query(
        $conn,
        "SELECT * FROM users 
        WHERE username='$username'
        AND password='$password'"
    );


    if(mysqli_num_rows($query)>0){


        $user = mysqli_fetch_assoc($query);


        $_SESSION['id'] = $user['id'];

        $_SESSION['fullname'] = $user['fullname'];

        $_SESSION['username'] = $user['username'];

        $_SESSION['role'] = $user['role'];


        header("Location:index.php");

        exit();


    }else{


        $error = "Username au Password sio sahihi";


    }


}



?>


<!DOCTYPE html>

<html lang="en">


<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>
Water Payment Billing System
</title>


<link rel="stylesheet" href="css/style.css">


</head>


<body>



<?php if(!isset($_SESSION['username'])){ ?>


<div class="login-box">


<h2>
Water Billing System
</h2>


<?php

if(isset($error)){

echo "<div class='error'>$error</div>";

}

?>


<form method="POST">


<input 
type="text"
name="username"
placeholder="Username"
required>



<input 
type="password"
name="password"
placeholder="Password"
required>



<button name="login">
LOGIN
</button>


</form>


</div>



<?php }else{ ?>



<div class="header">

<h1>
Water Payment Billing System
</h1>

<p>
Administrator Dashboard
</p>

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


<div class="welcome">


<h2>

Welcome,
<?php echo $_SESSION['fullname']; ?>

</h2>


<p>

Manage water customers, bills and payments easily.

</p>


</div>




<div class="cards">


<div class="card">

<h3>
Customers
</h3>


<?php

$c=mysqli_query(
$conn,
"SELECT COUNT(*) AS total FROM customers"
);


$data=mysqli_fetch_assoc($c);


?>


<h1>

<?php echo $data['total']; ?>

</h1>


</div>





<div class="card">

<h3>
Bills
</h3>


<?php

$b=mysqli_query(
$conn,
"SELECT COUNT(*) AS total FROM bills"
);


$data=mysqli_fetch_assoc($b);


?>


<h1>

<?php echo $data['total']; ?>

</h1>


</div>





<div class="card">

<h3>
Payments
</h3>


<?php

$p=mysqli_query(
$conn,
"SELECT COUNT(*) AS total FROM payments"
);


$data=mysqli_fetch_assoc($p);


?>


<h1>

<?php echo $data['total']; ?>

</h1>


</div>





<div class="card">

<h3>
Revenue
</h3>


<?php

$r=mysqli_query(
$conn,
"SELECT SUM(amount_paid) AS total FROM payments"
);


$data=mysqli_fetch_assoc($r);


?>


<h1>

TZS <?php echo number_format($data['total'] ?? 0); ?>

</h1>


</div>



</div>




<div class="info">


<h2>
System Overview
</h2>


<p>

This system helps manage water customers,
meter readings, bills and payments.

</p>


</div>


</div>




<footer>

Water Payment Billing System © 2026

</footer>




<?php } ?>


</body>

</html>