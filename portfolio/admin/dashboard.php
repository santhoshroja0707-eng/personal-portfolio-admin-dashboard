<?php
session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}
?>


<!DOCTYPE html>

<html>
<head>
<title>Admin Dashboard</title>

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
max-width:1200px;
margin:auto;
}

.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:40px;
padding:25px;
background:#111;
border-radius:20px;
border:1px solid #222;
box-shadow:0 0 30px rgba(255,43,43,.15);
}

.logo{
font-size:28px;
font-weight:700;
color:#ff2b2b;
}

.admin-info{
color:#aaa;
font-size:15px;
}

.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
gap:25px;
}

.card{
background:#111;
border:1px solid #222;
border-radius:20px;
padding:30px;
text-decoration:none;
color:#fff;
transition:.4s;
position:relative;
overflow:hidden;
}

.card::before{
content:'';
position:absolute;
top:0;
left:-100%;
width:100%;
height:100%;
background:linear-gradient(
90deg,
transparent,
rgba(255,43,43,.15),
transparent
);
transition:.6s;
}

.card:hover::before{
left:100%;
}

.card:hover{
transform:translateY(-8px);
border-color:#ff2b2b;
box-shadow:
0 0 25px rgba(255,43,43,.35),
0 0 50px rgba(255,43,43,.15);
}

.card i{
font-size:42px;
color:#ff2b2b;
margin-bottom:20px;
}

.card h3{
font-size:22px;
margin-bottom:10px;
}

.card p{
color:#aaa;
font-size:14px;
line-height:1.6;
}

.logout{
display:inline-flex;
align-items:center;
gap:10px;
padding:12px 24px;
background:#ff2b2b;
color:#fff;
text-decoration:none;
border-radius:12px;
font-weight:600;
transition:.3s;
}

.logout:hover{
transform:translateY(-3px);
box-shadow:0 0 25px rgba(255,43,43,.6);
}

.stats{
margin-top:35px;
padding:25px;
background:#111;
border-radius:20px;
border:1px solid #222;
}

.stats h2{
color:#ff2b2b;
margin-bottom:10px;
}

</style>

</head>

<body>

<div class="container">

<div class="header">

<div>
<div class="logo">Admin Dashboard</div>
<div class="admin-info">
Manage your portfolio website
</div>
</div>

<a href="logout.php" class="logout">
<i class="fas fa-right-from-bracket"></i>
Logout
</a>

</div>

<div class="cards">

<a href="update_portfolio.php" class="card">
<i class="fas fa-user-gear"></i>
<h3>Update Portfolio</h3>
<p>Edit hero section, about, skills, certifications, contact details, profile photo and resume.</p>
</a>

<a href="add_project.php" class="card">
<i class="fas fa-folder-plus"></i>
<h3>Add Project</h3>
<p>Add new projects to your portfolio website.</p>
</a>

<a href="view_projects.php" class="card">
<i class="fas fa-folder-open"></i>
<h3>View Projects</h3>
<p>View, edit and delete existing projects.</p>
</a>

<a href="../index.php" class="card">
<i class="fas fa-globe"></i>
<h3>View Portfolio</h3>
<p>Open the live portfolio website and preview changes.</p>
</a>

</div>

<div class="stats">

<h2>Portfolio Management Center</h2>

<p>
Manage all portfolio content from a single dashboard.
Update profile information, certifications, skills,
projects, resume and social media links with ease.
</p>

</div>

</div>

</body>
</html>
