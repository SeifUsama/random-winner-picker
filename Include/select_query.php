<?php 

$query = "SELECT * FROM users ORDER BY RAND() LIMIT 1";
$result = mysqli_query($conn , $query);

//$data = mysqli_fetch_array($result);
$users = mysqli_fetch_all($result, MYSQLI_ASSOC);

?>