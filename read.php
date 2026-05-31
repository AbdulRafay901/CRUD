<?php include 'db.php'; ?>


<?php

$returndata = mysqli_query($connect, "SELECT * FROM crud");




   


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Read</title>
</head>
<body>
    
    <div id="read-div">
        <div id="display">
        <h2 id="read-text1">Employees Details</h2>
        <a href="create.php" id="new-employee">+ Add New Employee</a>

        </div>

       

        <table  border="1"  cellpadding="10" id="table">
        <tr>
            <td id="td-id">#</td>
            <td id="td-name">Name</td>
            <td id="td-address">Address</td>
            <td id="td-salary">Salary</td>
            <td id="td-action">Action</td>
        </tr>

        <?php 

        while($row = mysqli_fetch_assoc($returndata)){ 

          echo  "<tr>
            <td id='td-id'> ".$row['id']." </td>
            <td id='td-name'> ".$row['Name']."</td>
            <td id='td-address'> ".$row['Address']." </td>
            <td id='td-salary'> ".$row['Salary']."</td>
            <td id='td-action'>
                <a href='update.php?id=".$row['id']."' id='icon1'><i class='fa-solid fa-pen' ></i></a>
                <a  href='delete.php?id=". $row['id']."' id='icon2'><i class='fa-solid fa-trash'></i></a>
            </td>
        </tr>";

        }

        ?>

        
        
    </table>



    </div>

    
     
    
</body>
</html>