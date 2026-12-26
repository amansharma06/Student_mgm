<?php
$host="localhost"; $user="root"; $pass=""; $dbname="student_mgm";
$conn=new mysqli($host,$user,$pass,$dbname);
if($conn->connect_error) die("Database connection failed: ".htmlspecialchars($conn->connect_error));
$conn->set_charset("utf8mb4");
