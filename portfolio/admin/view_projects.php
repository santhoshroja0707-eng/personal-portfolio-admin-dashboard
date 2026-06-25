<?php
include("db_connect.php");

if(isset($_GET['delete']))
{
    $id = $_GET['delete'];

    mysqli_query($conn,"DELETE FROM projects WHERE id='$id'");

    header("Location: view_projects.php");
    exit();
}
?>

<!DOCTYPE html>

<html>
<head>

<title>View Projects</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:#000;
color:#fff;
padding:40px;
min-height:100vh;
}

.container{
max-width:1200px;
margin:auto;
}

.header{
display:flex;
justify-content:space-between;
align-items:center;
background:#111;
padding:30px;
border-radius:25px;
border:1px solid #222;
margin-bottom:30px;
box-shadow:
0 0 20px rgba(255,43,43,.15),
0 0 40px rgba(255,43,43,.08);
}

.header h1{
font-size:35px;
color:#ff2b2b;
}

.header p{
color:#9ca3af;
margin-top:8px;
}

.dashboard-btn{
padding:12px 22px;
background:#111;
border:1px solid #ff2b2b;
border-radius:15px;
color:white;
text-decoration:none;
font-weight:600;
transition:.3s;
}

.dashboard-btn:hover{
background:#ff2b2b;
box-shadow:0 0 20px rgba(255,43,43,.5);
}

.projects-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(350px,1fr));
gap:25px;
}

.project-card{
background:#111;
padding:25px;
border-radius:20px;
border:1px solid #222;
transition:.3s;
}

.project-card:hover{
transform:translateY(-5px);
border-color:#ff2b2b;
box-shadow:
0 0 20px rgba(255,43,43,.25);
}

.project-id{
display:inline-block;
padding:6px 14px;
background:#ff2b2b;
border-radius:50px;
font-size:12px;
font-weight:600;
margin-bottom:15px;
}

.project-card h2{
color:#ff2b2b;
margin-bottom:12px;
font-size:22px;
}

.project-card p{
color:#d1d5db;
line-height:1.8;
margin-bottom:20px;
}

.actions{
display:flex;
gap:12px;
}

.edit-btn,
.delete-btn{

flex:1;
text-align:center;
padding:12px;
text-decoration:none;
border-radius:12px;
font-weight:600;
transition:.3s;

}

.edit-btn{
background:#1f2937;
color:white;
border:1px solid #3b82f6;
}

.edit-btn:hover{
background:#3b82f6;
}

.delete-btn{
background:#1f2937;
color:white;
border:1px solid #ff2b2b;
}

.delete-btn:hover{
background:#ff2b2b;
}

.no-projects{
background:#111;
padding:40px;
text-align:center;
border-radius:20px;
border:1px solid #222;
}

@media(max-width:768px){

.header{
flex-direction:column;
gap:20px;
text-align:center;
}

}

</style>

</head>

<body>

<div class="container">

<div class="header">

<div>
<h1>View Projects</h1>
<p>Manage your portfolio projects</p>
</div>

<a href="dashboard.php" class="dashboard-btn">
<i class="fas fa-gauge"></i>
 Dashboard
</a>

</div>

<div class="projects-grid">

<?php

$result = mysqli_query($conn,"SELECT * FROM projects ORDER BY id DESC");

if(mysqli_num_rows($result)>0)
{
while($row=mysqli_fetch_assoc($result))
{
?>

<div class="project-card">

<div class="project-id">
Project #<?php echo $row['id']; ?>
</div>

<h2>
<?php echo $row['project_name']; ?>
</h2>

<p>
<?php echo $row['description']; ?>
</p>

<div class="actions">

<a href="edit_project.php?id=<?php echo $row['id']; ?>"
class="edit-btn"> <i class="fas fa-pen"></i>
Edit </a>

<a href="view_projects.php?delete=<?php echo $row['id']; ?>"
class="delete-btn"
onclick="return confirm('Delete this project?')">

<i class="fas fa-trash"></i>
Delete

</a>

</div>

</div>

<?php
}
}
else
{
?>

<div class="no-projects">
<h2>No Projects Found</h2>
<p>Add your first project from the dashboard.</p>
</div>

<?php
}
?>

</div>

</div>

</body>
</html>

