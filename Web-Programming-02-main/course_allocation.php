<?php
$host='localhost';
$user='root';
$pass='password';
$db='school';
$conn=new mysqli($host,$user,$pass,$db);
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['student_id']) && isset($_POST['course_id'])){
  $student_id=(int)$_POST['student_id'];
  $course_id=(int)$_POST['course_id'];
  $semester=$_POST['semester'];
  $stmt=$conn->prepare("INSERT INTO allocations (student_id,course_id,semester) VALUES (?,?,?)");
  $stmt->bind_param("iis",$student_id,$course_id,$semester);
  $stmt->execute();
  $stmt->close();
}
$students=$conn->query("SELECT id,name FROM students ORDER BY name");
$courses=$conn->query("SELECT id,code,title FROM courses ORDER BY code");
$allocs=$conn->query("SELECT a.id,s.name,c.code,c.title,a.semester FROM allocations a JOIN students s ON a.student_id=s.id JOIN courses c ON a.course_id=c.id ORDER BY a.id DESC");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Course Allocation</title>
<style>
body{font-family:Arial,Helvetica,sans-serif;background:#eef2f3;padding:20px}
.container{max-width:900px;margin:0 auto;background:#fff;padding:20px;border-radius:6px;box-shadow:0 2px 6px rgba(0,0,0,.06)}
h1{margin-top:0}
form{display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;align-items:end}
select,input,button{padding:8px;border:1px solid #ccc;border-radius:4px}
button{grid-column:1 / -1;background:#17a2b8;color:#fff;border:none;cursor:pointer}
table{width:100%;border-collapse:collapse;margin-top:20px}
th,td{padding:8px;border:1px solid #e6e6e6;text-align:left}
</style>
</head>
<body>
<div class="container">
<h1>Course Allocation</h1>
<form method="post">
<select name="student_id" required>
<option value="">Select Student</option>
<?php while($s=$students->fetch_assoc()){echo "<option value=\"{$s['id']}\">{$s['name']}</option>";} ?>
</select>
<select name="course_id" required>
<option value="">Select Course</option>
<?php while($c=$courses->fetch_assoc()){echo "<option value=\"{$c['id']}\">{$c['code']} - {$c['title']}</option>";} ?>
</select>
<input type="text" name="semester" placeholder="Semester (e.g. Fall 2025)" required>
<button type="submit">Allocate Course</button>
</form>
<table>
<thead><tr><th>ID</th><th>Student</th><th>Course Code</th><th>Course Title</th><th>Semester</th></tr></thead>
<tbody>
<?php while($r=$allocs->fetch_assoc()){echo "<tr><td>{$r['id']}</td><td>{$r['name']}</td><td>{$r['code']}</td><td>{$r['title']}</td><td>{$r['semester']}</td></tr>";} ?>
</tbody>
</table>
</div>
</body>
</html>
