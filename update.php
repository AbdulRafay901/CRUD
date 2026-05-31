<?php include 'db.php'; ?>

<?php 

$id = $_GET["id"];

$returndata = mysqli_query($connect, "SELECT * FROM crud WHERE id = $id");

$row = mysqli_fetch_assoc($returndata);

if(isset($_POST['update'])){
    $name = $_POST["name"];
    $address = $_POST["address"];
    $salary = $_POST["number"];

    $update = mysqli_query($connect, "UPDATE crud SET Name='$name', Address='$address', Salary='$salary'  WHERE id = $id");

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
    <title>Document</title>
</head>
<body>

<div id="div">
            <form method="POST">
            <h2 id="text1">Employees data</h2>

            <label id="text2">Name</label>
            <br>
            <input type="text" name="name" placeholder="Employee Name" id="name" value="<?php echo $row['Name'] ?>">
            <br>
            <p id="text3">Address</span>
            <br>
            <input type="text" name="address" placeholder="Address" id="address" value="<?php echo $row['Address'] ?>">
            <br>
            <p id="text3">Salary</p>
            <input type="number" name="number" placeholder="Salary" id="salary" value="<?php  echo $row['Salary'] ?>">
            <br>
            <button type="submit" name="update" id="submit">Update</button>
             </form>
        </div>
   
    
    
</body>
</html>