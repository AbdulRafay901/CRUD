<?php include 'db.php'; ?>

<?php  

$id = $_GET["id"];

mysqli_query($connect, "DELETE FROM crud WHERE id = $id");

header("Location: read.php");
exit;

?>