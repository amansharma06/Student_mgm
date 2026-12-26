<?php
require_once "auth.php";require_admin();require_once "db.php";
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,"UTF-8");}
$total=(int)$conn->query("SELECT COUNT(*) n FROM students_data")->fetch_assoc()["n"];
$rows=$conn->query("SELECT id,name,course,gender,email,mysqlTime FROM students_data ORDER BY id DESC");
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Dashboard</title><link rel="stylesheet" href="style.css"></head><body>
<header><div class="wrap nav"><b>Student Management</b><span>Signed in: <?=e($_SESSION["admin_email"]??"Admin")?> &nbsp; <a class="btn secondary" href="logout.php">Logout</a></span></div></header>
<main class="wrap page"><div class="heading"><div><small>ADMIN PANEL</small><h1>Dashboard</h1><p class="muted">Manage student records.</p></div><a class="btn" href="student_form.php">+ Add Student</a></div>
<div class="stat"><span class="muted">Total students</span><strong><?=$total?></strong></div>
<section class="panel"><h2>Student records</h2><div class="scroll"><table><thead><tr><th>ID</th><th>Name</th><th>Course</th><th>Gender</th><th>Email</th><th>Updated</th><th>Actions</th></tr></thead><tbody>
<?php if($rows&&$rows->num_rows):while($s=$rows->fetch_assoc()):?><tr><td><?=(int)$s["id"]?></td><td><b><?=e($s["name"])?></b></td><td><?=e($s["course"])?></td><td><?=e($s["gender"])?></td><td><?=e($s["email"])?></td><td><?=e($s["mysqlTime"])?></td><td><a href="student_form.php?id=<?=(int)$s["id"]?>">Edit</a> <form class="inline" method="post" action="delete_student.php" onsubmit="return confirm('Delete this student?')"><input type="hidden" name="id" value="<?=(int)$s["id"]?>"><button class="link danger">Delete</button></form></td></tr><?php endwhile;else:?><tr><td colspan="7" class="center muted">No students found.</td></tr><?php endif;?>
</tbody></table></div></section></main></body></html>
