<?php
include("db_connect.php");

if(isset($_POST['add']))
{
    $project_name = $_POST['project_name'];
    $description = $_POST['description'];

    $sql = "INSERT INTO projects(project_name,description)
            VALUES('$project_name','$description')";

    mysqli_query($conn,$sql);

    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>

<html>
<head>

<title>Add Project</title>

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
min-height:100vh;
padding:40px;
}

.container{
max-width:1000px;
margin:auto;
}

.top-bar{
display:flex;
justify-content:space-between;
align-items:center;
background:#111;
padding:30px;
border-radius:25px;
border:1px solid #222;
box-shadow:
0 0 20px rgba(255,43,43,.15),
0 0 40px rgba(255,43,43,.08);
margin-bottom:30px;
}

.top-bar h1{
color:#ff2b2b;
font-size:35px;
}

.top-bar p{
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

.dashboard-btn i{
margin-right:8px;
}

.stats{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:20px;
margin-bottom:30px;
}

.stat-card{
background:#111;
padding:25px;
border-radius:20px;
border:1px solid #222;
transition:.3s;
}

.stat-card:hover{
transform:translateY(-5px);
border-color:#ff2b2b;
box-shadow:0 0 20px rgba(255,43,43,.25);
}

.stat-card h3{
color:#ff2b2b;
margin-bottom:10px;
}

.stat-card p{
color:#9ca3af;
font-size:14px;
}

.form-box{
background:#111;
padding:35px;
border-radius:25px;
border:1px solid #222;
box-shadow:
0 0 25px rgba(255,43,43,.12);
}

.form-box h2{
color:#ff2b2b;
margin-bottom:25px;
}

label{
display:block;
margin-bottom:8px;
font-weight:500;
}

input,
textarea{
width:100%;
padding:15px;
background:#1a1a1a;
border:1px solid #333;
border-radius:15px;
color:white;
margin-bottom:20px;
outline:none;
transition:.3s;
}

input:focus,
textarea:focus{
border-color:#ff2b2b;
box-shadow:0 0 15px rgba(255,43,43,.3);
}

textarea{
height:180px;
resize:none;
}

.submit-btn{
width:100%;
padding:18px;
border:none;
border-radius:15px;
background:linear-gradient(135deg,#ff2b2b,#b30000);
color:white;
font-size:17px;
font-weight:700;
cursor:pointer;
transition:.4s;
}

.submit-btn:hover{
transform:translateY(-4px);
box-shadow:
0 0 25px rgba(255,43,43,.8),
0 0 50px rgba(255,43,43,.3);
}

@media(max-width:768px){

.top-bar{
flex-direction:column;
gap:20px;
text-align:center;
}

.stats{
grid-template-columns:1fr;
}

}

</style>

</head>

<body>

<div class="container">

<div class="top-bar">

<div>
<h1>Add New Project</h1>
<p>Create and showcase your latest portfolio project</p>
</div>

<a href="dashboard.php" class="dashboard-btn">
<i class="fas fa-gauge"></i>
Dashboard
</a>

</div>

<div class="stats">

<div class="stat-card">
<h3>Project Name</h3>
<p>Add a professional project title.</p>
</div>

<div class="stat-card">
<h3>Description</h3>
<p>Explain features and technologies used.</p>
</div>

<div class="stat-card">
<h3>Portfolio</h3>
<p>Display projects instantly on your website.</p>
</div>

</div>

<div class="form-box">

<h2>Project Information</h2>

<form method="POST">

<label>Project Name</label> <input type="text"
name="project_name"
placeholder="Enter project title"
required>

<label>Project Description</label>

<textarea
name="description"
placeholder="Describe your project..."
required></textarea>

<button type="submit"
name="add"
class="submit-btn">

🚀 Add Project

</button>

</form>

</div>

</div>

</body>
</html>
