<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "water_billing"
);


if(!$conn){

    die("Database connection failed: " . mysqli_connect_error());

}

?>