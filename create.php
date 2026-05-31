<?php include 'db.php'; ?>


<?php

if(isset($_POST["submit"])){
    $name = $_POST["name"];
    $address = $_POST["address"];
    $number = $_POST["number"];

    $datasend = "INSERT INTO crud (Name, Address, Salary) VALUES ('$name', '$address', '$number')";

    mysqli_query($connect, $datasend);

    header("Location: read.php");
    exit;


}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Create</title>
</head>
<body>
    
        <div id="div">
            <form method="POST">
            <h2 id="text1">Employees data</h2>

            <label id="text2">Name</label>
            <br>
            <input type="text" name="name" placeholder="Employee Name" id="name">
            <br>
            <p id="text3">Address</span>
            <br>
            <input type="text" name="address" placeholder="Address" id="address">
            <br>
            <p id="text3">Salary</p>
            <input type="number" name="number" placeholder="Salary" id="salary">
            <br>
            <button type="submit" name="submit" id="submit">Submit</button>
             </form>
        </div>
   
    
</body>
</html>

