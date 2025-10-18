<?php 

include './admin_sc.php';


$a_user = $_GET['user'];
$a_pass = $_GET['pass'];


echo @file_get_contents("./me/".$a_user."/".$a_pass."/ticket.json");


?>

