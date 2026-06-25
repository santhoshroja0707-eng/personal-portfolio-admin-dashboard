<?php
$conn = mysqli_connect("localhost","root","","portfolio_db");

$portfolio_result = mysqli_query($conn,"SELECT * FROM portfolio_content WHERE id=1");
$portfolio = mysqli_fetch_assoc($portfolio_result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Santhosh Portfolio</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
scroll-behavior:smooth;
}

body{
background:#000;
color:#fff;
}

nav{
display:flex;
justify-content:space-between;
align-items:center;
padding:25px 10%;
background:#000;
position:fixed;
width:100%;
top:0;
z-index:1000;
}

.logo{
font-size:30px;
font-weight:700;
color:#ff3b3b;
}

nav ul{
display:flex;
list-style:none;
}

nav ul li{
margin-left:30px;
}

nav ul li a{
color:white;
text-decoration:none;
font-weight:500;
transition:.3s;
}

nav ul li a:hover{
color:#ff3b3b;
}


.dashboard-float{
position:fixed;
bottom:30px;
right:30px;
background:linear-gradient(135deg,#ff2b2b,#b30000);
color:#fff;
text-decoration:none;
padding:14px 28px;
border-radius:50px;
font-size:15px;
font-weight:600;
letter-spacing:.5px;
z-index:999;
border:1px solid rgba(255,255,255,.1);

box-shadow:
0 0 20px rgba(255,43,43,.5),
0 0 40px rgba(255,43,43,.2);

transition:.4s ease;
}

.dashboard-float:hover{
transform:translateY(-5px);
box-shadow:
0 0 30px rgba(255,43,43,.8),
0 0 60px rgba(255,43,43,.3);
}

.dashboard-float:active{
transform:scale(.97);
}

@media(max-width:768px){

.dashboard-float{
bottom:20px;
right:20px;
padding:12px 22px;
font-size:14px;
}

}

.hero{
min-height:100vh;
display:flex;
align-items:center;
justify-content:space-between;
padding:120px 10%;
}

.hero-image{
position:relative;
}

.hero-image::before{
content:'';
position:absolute;
width:400px;
height:400px;
background:#ff2a2a;
border-radius:50%;
top:-20px;
left:-20px;
z-index:-1;
filter:blur(10px);
}

.hero-image img{
width:350px;
height:350px;
border-radius:50%;
object-fit:cover;
border:5px solid #111;
}

.hero-content{
max-width:600px;
}

.hero-content h1{
font-size:60px;
margin-bottom:10px;
}

.hero-content span{
color:#ff3b3b;
}

.hero-content h3{
font-size:35px;
margin-bottom:20px;
}

.hero-content p{
color:#ccc;
line-height:1.8;
margin-bottom:20px;
}

.social-links{
    margin-top:25px;
}

.social-links a{
    width:50px;
    height:50px;
    display:inline-flex;
    justify-content:center;
    align-items:center;
    border:2px solid #ff2b2b;
    border-radius:50%;
    color:#ff2b2b;
    text-decoration:none;
    margin-right:15px;
    font-size:22px;
    transition:0.4s;
}

.social-links a:hover{
    background:#ff2b2b;
    color:white;
    transform:translateY(-5px);
    box-shadow:0 0 20px #ff2b2b;
}

#about {
    padding: 80px 10%;
    background: #000;
}

#about h2 {
    text-align: center;
    font-size: 40px;
    color: #ff0033;
    margin-bottom: 40px;
}

.about-box {
    background: #111;
    border: 1px solid #ff0033;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 0 25px rgba(255,0,51,0.4);
}

.about-box p {
    color: #ddd;
    font-size: 18px;
    line-height: 1.8;
    margin-bottom: 20px;
}

.about-box span {
    color: #ff0033;
    font-weight: bold;
}

.btn{
display:inline-block;
margin-top:25px;
padding:12px 30px;
border:2px solid #ff3b3b;
border-radius:30px;
color:#ff3b3b;
text-decoration:none;
transition:.3s;
}

.btn:hover{
background:#ff3b3b;
color:white;
}

section{
padding:100px 10%;
}

.section-title{
font-size:40px;
color:#ff3b3b;
text-align:center;
margin-bottom:40px;
}

.about-box,
.project-card,
.skill-box{
background:#111;
padding:25px;
border-radius:15px;
border:1px solid #222;
}

.skills{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:20px;
}

.skill-box{
    background:#111;
    border:1px solid #222;
    border-radius:15px;
    padding:20px;
    text-align:center;
    font-weight:600;
    transition:0.4s;
    cursor:pointer;
}

.skill-box:hover{
    transform:translateY(-12px) scale(1.05);
    border-color:#ff2b2b;
    box-shadow:
    0 0 15px #ff2b2b,
    0 0 30px rgba(255,43,43,0.4);
}



.projects{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
gap:25px;
}

.project-card{
    background:#111;
    border-radius:15px;
    padding:25px;
    border:1px solid #222;
    transition:0.4s;
    cursor:pointer;


}

.project-card:hover{
    transform:translateY(-12px);
    border-color:#ff2b2b;
    box-shadow:
    0 0 15px #ff2b2b,
    0 0 30px rgba(255,43,43,0.4);
}

.project-card h3{
    color:#ff2b2b;
    margin-bottom:10px;
}

.contact-container{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
    margin-top:40px;
}

.contact-card{
    background:#111;
    border:2px solid #ff2b2b;
    border-radius:20px;
    padding:25px;
    text-align:center;
    transition:0.3s;
}

.contact-card:hover{
    transform:translateY(-8px);
    box-shadow:0 0 20px rgba(255,43,43,0.5);
}

.contact-card h3{
    color:#ff2b2b;
    margin-bottom:10px;
}

.contact-card p{
    color:#ddd;
}

.contact-card a{
    color:#ff2b2b;
    text-decoration:none;
    font-weight:600;
}

.contact-card{
    background:#111;
    border:2px solid #ff2b2b;
    border-radius:20px;
    padding:25px;
    text-align:center;
    transition:0.3s;

    word-wrap:break-word;
    overflow-wrap:break-word;
}

footer{
background:#111;
padding:25px;
text-align:center;
margin-top:50px;
}

@media(max-width:768px){

.hero{
flex-direction:column;
text-align:center;
}


.hero{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    gap:120px;
    padding:120px 10%;
    background:#000;
}

.hero-image{
    position:relative;
}

.hero-image::before{
    content:'';
    position:absolute;
    width:420px;
    height:420px;
    background:#ff2b2b;
    border-radius:50%;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%);
    z-index:-1;
    box-shadow:
    0 0 50px #ff2b2b,
    0 0 100px #ff2b2b,
    0 0 150px #ff2b2b;
}

.hero-image img{
    width:380px;
    height:380px;
    object-fit:cover;
    border-radius:50%;
    border:6px solid #111;
}

.hero-content h1{
    font-size:4rem;
    margin-bottom:10px;
    color:#fff;
}

.hero-content span{
    color:#ff2b2b;
}

.hero-content h3{
    font-size:2rem;
    color:#ff2b2b;
    margin-bottom:20px;
}

.hero-content p{
    max-width:500px;
    line-height:1.8;
    color:#bdbdbd;
}

nav{
flex-direction:column;
}

nav ul{
margin-top:15px;
flex-wrap:wrap;
justify-content:center;
}

}


/* Mobile Responsive */
@media (max-width: 768px) {

    .hero {
        flex-direction: column;
        text-align: center;
        gap: 30px;
    }

    .hero-text,
    .hero-image {
        width: 100%;
    }

    .hero-image img {
        max-width: 80%;
        height: auto;
    }

    .container {
        width: 90%;
        padding: 20px 0;
    }

    h1 {
        font-size: 32px;
    }

    p {
        font-size: 16px;
    }

}
</style>


</head>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<body>

<nav>
    <div class="logo">
    <?php echo $portfolio['name']; ?>
</div>

    <ul>
        <li><a href="admin/dashboard.php" class="dashboard-float">Dashboard</a></li>
        <li><a href="#home">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#skills">Skills</a></li>
        <li><a href="#projects">Projects</a></li>
        <li><a href="#certifications">Certificates</a></li>
        <li><a href="#resume">Resume</a></li>
        <li><a href="#contact">Contact</a></li>
    </ul>
</nav>

<<section class="hero" id="home">

<div class="hero-image">
<img src="<?php echo $portfolio['profile_photo']; ?>" alt="Santhosh">
</div>

<div class="hero-content">

<h1>Hi, It's <span><?php echo $portfolio['name']; ?></span></h1>

<h3><?php echo $portfolio['role']; ?></h3>

<p>
Information Technology student passionate about
Frontend Development, PHP, MySQL and modern web technologies.
Building responsive websites and real-world projects.
</p>

<div class="social-links">

    <a href="https://github.com/santhoshroja0707-eng" target="_blank">
        <i class="fab fa-github"></i>
    </a>

    <a href="https://www.linkedin.com/in/santhosh-r-38b211332" target="_blank">
        <i class="fab fa-linkedin-in"></i>
    </a>

</div>

<a href="#contact" class="btn">Hire Me</a>

</div>

</section>

<section id="about">
    <div class="container">
        <h2>About Me</h2>

        <div class="about-box">
            <p>
                Hi, I'm <span>Santhosh R</span>, a passionate web developer and
                computer science student. I love creating modern, responsive,
                and attractive websites with clean designs.
            </p>

            <p>
                I have skills in frontend development and programming languages
                like C, Python, and Java. I enjoy building projects, learning
                new technologies, and improving my development skills.
            </p>
        </div>
    </div>
</section>


<section id="skills"><h2 class="section-title">Skills</h2>

<div class="skills">

<?php
$skills = explode(',', $portfolio['skills']);

foreach($skills as $skill)
{
?>
<div class="skill-box">
    <?php echo trim($skill); ?>
</div>
<?php
}
?>

</div>

</section>


<section id="projects">

<h2 class="section-title">Projects</h2>

<div class="projects">

<?php

$sql = "SELECT * FROM projects";
$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_assoc($result))
{
?>

<div class="project-card">

<h3><?php echo $row['project_name']; ?></h3>

<p><?php echo $row['description']; ?></p>

</div>

<?php
}
?>

</div>

</section>


<section id="certifications">

    <h2 class="section-title">Certifications</h2>

    <div class="projects">

<?php
$certs = explode(',', $portfolio['certifications']);

foreach($certs as $cert)
{
?>
<div class="project-card">
    <h3><?php echo trim($cert); ?></h3>
</div>
<?php
}
?>

</div>

</section>


<section id="contact">

    <h2 class="section-title">Contact Me</h2>

    <div class="contact-container">

        <div class="contact-card">
    <h3>Email</h3>
    <p><?php echo $portfolio['email']; ?></p>
</div>

 <div class="contact-card">
            <h3>Phone</h3>
    <p>Phone: <?php echo $portfolio['phone']; ?></p>
</div>


 <div class="contact-card">
            <h3>Location</h3>
<p>Chennai, Tamil Nadu, India</p>
</div>

        <div class="contact-card">
            <h3>LinkedIn</h3>
           <a href="<?php echo $portfolio['linkedin']; ?>" target="_blank">
              view profile
            </a>
        </div>

        <div class="contact-card">
            <h3>GitHub</h3>
           <a href="<?php echo $portfolio['github']; ?>" target="_blank">
            view profile
            </a>
        </div>

    </div>

</section>



<section id="resume">

    <h2>Resume</h2>

   <a href="<?php echo $portfolio['resume_file']; ?>" class="btn" download>
    Download Resume
</a>
</section>






<footer>
    <p>© 2026 Santhosh R. All Rights Reserved.</p>

    <p>
        <a href="https://github.com/santhoshroja0707-eng" target="_blank">GitHub</a> |
        <a href="https://www.linkedin.com/in/santhosh-r-38b211332" target="_blank">LinkedIn</a>
    </p>
</footer>

</body>
</html> 