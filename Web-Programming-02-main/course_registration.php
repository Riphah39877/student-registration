<?php
$host='localhost';
$user='root';
$pass='password';
$db='school';
$conn=new mysqli($host,$user,$pass,$db);
if($_SERVER['REQUEST_METHOD']==='POST'){
  $code=$_POST['code'];
  $title=$_POST['title'];
  $credits=(int)$_POST['credits'];
  $stmt=$conn->prepare("INSERT INTO courses (code,title,credits) VALUES (?,?,?)");
  $stmt->bind_param("ssi",$code,$title,$credits);
  $stmt->execute();
  $stmt->close();
}
$result=$conn->query("SELECT * FROM courses ORDER BY id DESC");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Course Registration</title>
<style>
body{font-family:Arial,Helvetica,sans-serif;background:#f9f9f9;padding:20px}
.container{max-width:800px;margin:0 auto;background:#fff;padding:20px;border-radius:6px;box-shadow:0 2px 6px rgba(0,0,0,.08)}
h1{margin-top:0}
form{display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px}
input,button,select{padding:8px;border:1px solid #ccc;border-radius:4px}
button{grid-column:1 / -1;background:#28a745;color:#fff;border:none;cursor:pointer}
table{width:100%;border-collapse:collapse;margin-top:20px}
th,td{padding:8px;border:1px solid #eee;text-align:left}
</style>
</head>
<body>
<div class="container">
<h1>Course Registration</h1>
<form method="post">
<input type="text" name="code" placeholder="Course Code" required>
<input type="text" name="title" placeholder="Course Title" required>
<input type="number" name="credits" placeholder="Credits" min="0" required>
<button type="submit">Add Course</button>
</form>
<table>
<thead><tr><th>ID</th><th>Code</th><th>Title</th><th>Credits</th></tr></thead>
<tbody>
<?php while($row=$result->fetch_assoc()){echo "<tr><td>{$row['id']}</td><td>{$row['code']}</td><td>{$row['title']}</td><td>{$row['credits']}</td></tr>";} ?>
</tbody>
</table>
</div>
</body>
</html>
