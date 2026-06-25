<?php
include("db_connect.php");

if(isset($_POST['update']))
{
    $name = $_POST['name'];
    $role = $_POST['role'];
    $about = $_POST['about'];
    $skills = $_POST['skills'];
    $certifications = $_POST['certifications'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $linkedin = $_POST['linkedin'];
    $github = $_POST['github'];
    $profile_photo = $_POST['profile_photo'];
    $resume_file = $_POST['resume_file'];

    $sql = "UPDATE portfolio_content SET
            name='$name',
            role='$role',
            about='$about',
            skills='$skills',
            certifications='$certifications',
            email='$email',
            phone='$phone',
            linkedin='$linkedin',
            github='$github',
            profile_photo='$profile_photo',
            resume_file='$resume_file'
            WHERE id=1";

    if(mysqli_query($conn,$sql))
    {
        header("Location: dashboard.php?updated=1");
        exit();
    }
}

$result = mysqli_query($conn,"SELECT * FROM portfolio_content WHERE id=1");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>

<html>
<head>
<title>Update Portfolio</title>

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
max-width:1100px;
margin:auto;
background:#111;
padding:40px;
border-radius:25px;
border:1px solid #222;
box-shadow:
0 0 20px rgba(255,43,43,.15),
0 0 50px rgba(255,43,43,.08);
}

.title{
text-align:center;
font-size:35px;
font-weight:700;
color:#ff2b2b;
margin-bottom:30px;
}

.form-grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
}

.full-width{
grid-column:1 / 3;
}

label{
display:block;
margin-bottom:8px;
font-size:14px;
font-weight:500;
color:#ddd;
}

input,
textarea{
width:100%;
padding:14px;
background:#1a1a1a;
border:1px solid #333;
border-radius:12px;
color:#fff;
font-size:15px;
outline:none;
transition:.3s;
}

input:focus,
textarea:focus{
border-color:#ff2b2b;
box-shadow:0 0 15px rgba(255,43,43,.4);
}

textarea{
height:150px;
resize:none;
}

.update-btn{
width:100%;
margin-top:25px;
padding:15px;
background:#ff2b2b;
border:none;
border-radius:12px;
font-size:16px;
font-weight:600;
color:white;
cursor:pointer;
transition:.3s;
}

.update-btn:hover{
transform:translateY(-4px);
box-shadow:0 0 20px #ff2b2b;
}



.back-btn{
display:inline-flex;
align-items:center;
gap:10px;
padding:12px 22px;
background:linear-gradient(135deg,#ff2b2b,#cc0000);
color:#fff;
text-decoration:none;
border-radius:50px;
font-weight:600;
font-size:15px;
box-shadow:0 0 15px rgba(255,43,43,.4);
transition:.3s;
margin-bottom:25px;
}

.back-btn i{
font-size:14px;
transition:.3s;
}

.back-btn:hover{
transform:translateY(-3px);
box-shadow:0 0 25px rgba(255,43,43,.8);
}

.back-btn:hover i{
transform:translateX(-5px);
}



@media(max-width:768px){

.form-grid{
grid-template-columns:1fr;
}

.full-width{
grid-column:auto;
}

}

</style>

</head>

<body>

<div class="container">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<a href="dashboard.php" class="back-btn">
    <i class="fas fa"></i>
    Dashboard
</a>


<h1 class="title">Update Portfolio</h1>

<form method="POST">

<div class="form-grid">

<div>
<label>Name</label>
<input type="text" name="name"
value="<?php echo $row['name']; ?>">
</div>

<div>
<label>Role</label>
<input type="text" name="role"
value="<?php echo $row['role']; ?>">
</div>

<div class="full-width">
<label>About</label>
<textarea name="about"><?php echo $row['about']; ?></textarea>
</div>

<div>
<label>Skills (comma separated)</label>
<input type="text" name="skills"
value="<?php echo $row['skills']; ?>">
</div>

<div>
<label>Certifications (comma separated)</label>
<input type="text" name="certifications"
value="<?php echo $row['certifications']; ?>">
</div>

<div>
<label>Email</label>
<input type="email" name="email"
value="<?php echo $row['email']; ?>">
</div>

<div>
<label>Phone</label>
<input type="text" name="phone"
value="<?php echo $row['phone']; ?>">
</div>

<div>
<label>LinkedIn</label>
<input type="text" name="linkedin"
value="<?php echo $row['linkedin']; ?>">
</div>

<div>
<label>GitHub</label>
<input type="text" name="github"
value="<?php echo $row['github']; ?>">
</div>

<div>
<label>Profile Photo</label>
<input type="text" name="profile_photo"
value="<?php echo $row['profile_photo']; ?>">
</div>

<div>
<label>Resume File</label>
<input type="text" name="resume_file"
value="<?php echo $row['resume_file']; ?>">
</div>

</div>

<button type="submit" name="update" class="update-btn">
🚀 Update Portfolio
</button>

</form>

</div>

</body>
</html>

