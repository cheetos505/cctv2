<?php
$conn = new mysqli("localhost", "root", "", "cctv_system");
if($conn->connect_error){
    die("DB Error");
}
?>
