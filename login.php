<?php
session_start(); require_once "db.php"; $error="";
if($_SERVER["REQUEST_METHOD"]==="POST"){
 $email=trim($_POST["email"]??""); $password=$_POST["password"]??"";
 $st=$conn->prepare("SELECT adminid,email,password FROM admin WHERE email=? LIMIT 1");
 $st->bind_param("s",$email); $st->execute(); $a=$st->get_result()->fetch_assoc(); $st->close();
 $ok=$a && (password_verify($password,(string)$a["password"]) || hash_equals((string)$a["password"],(string)$password));
 if($ok){session_regenerate_id(true);$_SESSION["admin_id"]=(int)$a["adminid"];$_SESSION["admin_email"]=$a["email"];header("Location: dashboard.php");exit;}
 $error="Incorrect email or password.";
}
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,"UTF-8");}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login</title><link rel="stylesheet" href="style.css"></head>
<body class="login"><main class="loginbox"><div class="mark">SM</div><h1>Student Management</h1><p class="muted center">Administrator sign in</p>
<?php if($error):?><p class="error"><?=e($error)?></p><?php endif;?>
<form method="post"><label>Email address</label><input type="email" name="email" required value="<?=e($_POST["email"]??"")?>"><label>Password</label><input type="password" name="password" required><button class="btn full">Sign in</button></form>
<p class="muted center small">Demo login: admin1@gmail.com / 12345</p></main></body></html>
