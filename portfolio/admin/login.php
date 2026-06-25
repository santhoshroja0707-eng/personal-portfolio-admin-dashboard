<?php
session_start();

if(isset($_POST['login']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username=="admin" && $password=="admin123")
    {
        $_SESSION['admin']=true;
        header("Location: dashboard.php");
        exit();
    }
    else
    {
        $error = "Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>

<html>
<head>

<title>Admin Login</title>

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
min-height:100vh;
display:flex;
justify-content:center;
align-items:center;
overflow:hidden;
}

/* Background Glow */

body::before{
content:'';
position:absolute;
width:400px;
height:400px;
background:#ff2b2b;
filter:blur(180px);
opacity:.25;
top:-100px;
left:-100px;
}

body::after{
content:'';
position:absolute;
width:350px;
height:350px;
background:#ff2b2b;
filter:blur(180px);
opacity:.15;
bottom:-100px;
right:-100px;
}

/* Login Box */

.login-box{
position:relative;
width:420px;
padding:40px;
background:rgba(17,17,17,.95);
border:1px solid #222;
border-radius:30px;
backdrop-filter:blur(10px);
box-shadow:
0 0 30px rgba(255,43,43,.15),
0 0 60px rgba(255,43,43,.08);
z-index:10;
}

.logo{
text-align:center;
margin-bottom:25px;
}

.logo i{
font-size:60px;
color:#ff2b2b;
margin-bottom:15px;
}

.logo h1{
color:white;
font-size:30px;
}

.logo p{
color:#9ca3af;
margin-top:8px;
}

/* Error */

.error{
background:#2b0000;
border:1px solid #ff2b2b;
padding:12px;
border-radius:10px;
margin-bottom:20px;
text-align:center;
color:#fff;
}

/* Inputs */

.input-group{
margin-bottom:20px;
}

.input-group label{
display:block;
margin-bottom:8px;
color:#ddd;
font-size:14px;
}

.input-group input{
width:100%;
padding:15px;
background:#1a1a1a;
border:1px solid #333;
border-radius:15px;
color:white;
font-size:15px;
outline:none;
transition:.3s;
}

.input-group input:focus{
border-color:#ff2b2b;
box-shadow:0 0 15px rgba(255,43,43,.35);
}

/* Button */

.login-btn{
width:100%;
padding:16px;
border:none;
border-radius:15px;
background:linear-gradient(135deg,#ff2b2b,#b30000);
color:white;
font-size:16px;
font-weight:700;
cursor:pointer;
transition:.4s;
}

.login-btn:hover{
transform:translateY(-4px);
box-shadow:
0 0 25px rgba(255,43,43,.8),
0 0 50px rgba(255,43,43,.25);
}

/* Footer */

.footer{
text-align:center;
margin-top:20px;
color:#777;
font-size:13px;
}

</style>

</head>

<body>

<div class="login-box">

<div class="logo">

<i class="fas fa-user-shield"></i>

<h1>Admin Login</h1>

<p>Portfolio Management System</p>

</div>

<?php
if(isset($error))
{
echo "<div class='error'>$error</div>";
}
?>

<form method="POST">

<div class="input-group">

<label>Username</label>

<input
type="text"
name="username"
placeholder="Enter username"
required>

</div>

<div class="input-group">

<label>Password</label>

<input
type="password"
name="password"
placeholder="Enter password"
required>

</div>

<button
type="submit"
name="login"
class="login-btn">

<i class="fas fa-right-to-bracket"></i>
Login

</button>

</form>

<div class="footer">

© 2026 Santhosh R Portfolio

</div>

</div>

</body>
</html>
