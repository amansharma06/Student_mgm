<?php
require_once "auth.php";require_admin();require_once "db.php";
if($_SERVER["REQUEST_METHOD"]==="POST"){$id=filter_input(INPUT_POST,"id",FILTER_VALIDATE_INT);if($id){$q=$conn->prepare("DELETE FROM students_data WHERE id=?");$q->bind_param("i",$id);$q->execute();$q->close();}}
header("Location: dashboard.php");exit;
