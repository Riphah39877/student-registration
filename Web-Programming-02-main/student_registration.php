<?php
$host='localhost';
$user='root';
$pass='password';
$db='school';
$conn=new mysqli($host,$user,$pass,$db);
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name=$_POST['name'];
  $email=$_POST['email'];
  $dob=$_POST['dob'];
  $phone=$_POST['phone'];
  $stmt=$conn->prepare("INSERT INTO students (name,email,dob,phone) VALUES (?,?,?,?)");
  $stmt->bind_param("ssss",$name,$email,$dob,$phone);
  $stmt->execute();
  $stmt->close();
}
$result=$conn->query("SELECT * FROM students ORDER BY id DESC");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Student Registration</title>
<style>
body{font-family:Arial,Helvetica,sans-serif;background:#f4f4f4;padding:20px}
.container{max-width:800px;margin:0 auto;background:#fff;padding:20px;border-radius:6px;box-shadow:0 2px 6px rgba(0,0,0,.1)}
h1{margin-top:0}
form{display:grid;grid-template-columns:1fr 1fr;gap:10px}
input,button,select{padding:8px;border:1px solid #ccc;border-radius:4px}
button{grid-column:1 / -1;background:#007bff;color:#fff;border:none;cursor:pointer}
table{width:100%;border-collapse:collapse;margin-top:20px}
th,td{padding:8px;border:1px solid #ddd;text-align:left}
</style>
</head>
<body>
<div class="container">
<h1>Student Registration</h1>
<form method="post">
<input type="text" name="name" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="date" name="dob" placeholder="Date of Birth">
<input type="text" name="phone" placeholder="Phone">
<button type="submit">Register Student</button>
</form>
<table>
<thead><tr><th>ID</th><th>Name</th><th>Email</th><th>DOB</th><th>Phone</th></tr></thead>
<tbody>
<?php while($row=$result->fetch_assoc()){echo "<tr><td>{$row['id']}</td><td>{$row['name']}</td><td>{$row['email']}</td><td>{$row['dob']}</td><td>{$row['phone']}</td></tr>";} ?>
</tbody>
</table>
</div>
</body>
</html>
<?php
$host='localhost';
$user='root';
$pass='password';
$db='school';
$conn=new mysqli($host,$user,$pass,$db);
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name=$_POST['name'];
  $email=$_POST['email'];
  $dob=$_POST['dob'];
  $phone=$_POST['phone'];
  $stmt=$conn->prepare("INSERT INTO students (name,email,dob,phone) VALUES (?,?,?,?)");
  $stmt->bind_param("ssss",$name,$email,$dob,$phone);
  $stmt->execute();
  $stmt->close();
}
$result=$conn->query("SELECT * FROM students ORDER BY id DESC");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Student Registration</title>
<style>
body{font-family:Arial,Helvetica,sans-serif;background:#f4f4f4;padding:20px}
.container{max-width:800px;margin:0 auto;background:#fff;padding:20px;border-radius:6px;box-shadow:0 2px 6px rgba(0,0,0,.1)}
h1{margin-top:0}
form{display:grid;grid-template-columns:1fr 1fr;gap:10px}
input,button,select{padding:8px;border:1px solid #ccc;border-radius:4px}
button{grid-column:1 / -1;background:#007bff;color:#fff;border:none;cursor:pointer}
table{width:100%;border-collapse:collapse;margin-top:20px}
th,td{padding:8px;border:1px solid #ddd;text-align:left}
</style>
</head>
<body>
<div class="container">
<h1>Student Registration</h1>
<form method="post">
<input type="text" name="name" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="date" name="dob" placeholder="Date of Birth">
<input type="text" name="phone" placeholder="Phone">
<button type="submit">Register Student</button>
</form>
<table>
<thead><tr><th>ID</th><th>Name</th><th>Email</th><th>DOB</th><th>Phone</th></tr></thead>
<tbody>
<?php while($row=$result->fetch_assoc()){echo "<tr><td>{$row['id']}</td><td>{$row['name']}</td><td>{$row['email']}</td><td>{$row['dob']}</td><td>{$row['phone']}</td></tr>";} ?>
</tbody>
</table>
</div>
</body>
</html>
