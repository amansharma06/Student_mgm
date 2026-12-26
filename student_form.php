<?php
require_once "auth.php";require_admin();require_once "db.php";
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,"UTF-8");}
$id=filter_input(INPUT_GET,"id",FILTER_VALIDATE_INT)?:0;
$s=["name"=>"","course"=>"","gender"=>"","email"=>""];
if($id){$q=$conn->prepare("SELECT name,course,gender,email FROM students_data WHERE id=?");$q->bind_param("i",$id);$q->execute();$found=$q->get_result()->fetch_assoc();$q->close();if(!$found)die("Student not found. <a href='dashboard.php'>Back</a>");$s=$found;}
$error="";
if($_SERVER["REQUEST_METHOD"]==="POST"){
 $name=trim($_POST["name"]??"");$course=trim($_POST["course"]??"");$gender=trim($_POST["gender"]??"");$email=trim($_POST["email"]??"");$password=$_POST["password"]??"";
 if($name===""||$course===""||!filter_var($email,FILTER_VALIDATE_EMAIL))$error="Enter a name, course and valid email.";
 else{
  if($id&&$password!==""){$q=$conn->prepare("UPDATE students_data SET name=?,course=?,gender=?,email=?,password=? WHERE id=?");$q->bind_param("sssssi",$name,$course,$gender,$email,$password,$id);}
  elseif($id){$q=$conn->prepare("UPDATE students_data SET name=?,course=?,gender=?,email=? WHERE id=?");$q->bind_param("ssssi",$name,$course,$gender,$email,$id);}
  else{$q=$conn->prepare("INSERT INTO students_data(name,course,gender,email,password) VALUES(?,?,?,?,?)");$q->bind_param("sssss",$name,$course,$gender,$email,$password);}
  if($q->execute()){$q->close();header("Location: dashboard.php");exit;}
  $error="Could not save record: ".$q->error;$q->close();$s=compact("name","course","gender","email");
 }
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= $id?"Edit":"Add" ?> Student</title><link rel="stylesheet" href="style.css"></head><body>
<header><div class="wrap nav"><b>Student Management</b><a class="btn secondary" href="logout.php">Logout</a></div></header><main class="narrow page"><p><a href="dashboard.php">← Back to dashboard</a></p><section class="panel formpanel"><h1><?=$id?"Edit":"Add"?> Student</h1><?php if($error):?><p class="error"><?=e($error)?></p><?php endif;?>
<form method="post"><label>Full name *</label><input name="name" required maxlength="100" value="<?=e($s["name"])?>"><label>Course *</label><input name="course" required maxlength="100" value="<?=e($s["course"])?>"><label>Gender</label><select name="gender"><option value="">Select</option><?php foreach(["Male","Female","Other"] as $g):?><option <?=($s["gender"]===$g)?"selected":""?>><?=e($g)?></option><?php endforeach;?></select><label>Email *</label><input type="email" name="email" required value="<?=e($s["email"])?>"><label><?=$id?"New password (optional)":"Password (optional)"?></label><input type="password" name="password"><button class="btn">Save Student</button> <a class="btn secondary" href="dashboard.php">Cancel</a></form></section></main></body></html>
