<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sports Events</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background:linear-gradient(to right,#e0eafc,#cfdef3);
}

.sports-section{
    padding:80px 8%;
    text-align:center;
}

.sports-title{
    font-size:40px;
    color:#1e3c72;
    margin-bottom:50px;
}

.sports-container{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:30px;
}

.sport-card{
    background:white;
    padding:40px 20px;
    border-radius:20px;
    box-shadow:0 15px 40px rgba(0,0,0,0.15);
    transition:0.4s;
}

.sport-card:hover{
    transform:translateY(-10px);
    background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    color:white;
}

.sport-icon{
    font-size:50px;
    margin-bottom:15px;
}

.sport-name{
    font-size:22px;
    font-weight:600;
}

.sport-event{
    font-size:15px;
    margin-top:10px;
}

</style>
</head>

<body>

<section class="sports-section">

<h2 class="sports-title">🏆 Sports Events</h2>

<div class="sports-container">

<div class="sport-card">
<div class="sport-icon">⚽</div>
<div class="sport-name">Football</div>
<div class="sport-event">Inter-College League</div>
</div>

<div class="sport-card">
<div class="sport-icon">🏏</div>
<div class="sport-name">Cricket</div>
<div class="sport-event">Annual Cricket Tournament</div>
</div>

<div class="sport-card">
<div class="sport-icon">🏀</div>
<div class="sport-name">Basketball</div>
<div class="sport-event">Basketball Championship</div>
</div>

<div class="sport-card">
<div class="sport-icon">🏸</div>
<div class="sport-name">Badminton</div>
<div class="sport-event">Badminton Competition</div>
</div>

<div class="sport-card">
<div class="sport-icon">🏐</div>
<div class="sport-name">Volleyball</div>
<div class="sport-event">Sports Day Special Match</div>
</div>

<div class="sport-card">
<div class="sport-icon">🏃</div>
<div class="sport-name">Athletics</div>
<div class="sport-event">Annual Sports Day</div>
</div>

</div>

</section>

</body>
</html>
