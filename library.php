<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Library Books</title>
<link rel="stylesheet" href="css/style.css">
<style>

body{
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(to right, #f5f7fa, #c3cfe2);
    margin:0;
}

.library-section{
    padding:60px 10%;
}

.library-title{
    text-align:center;
    font-size:40px;
    margin-bottom:40px;
    color:#203a43;
}

.books-container{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));
    gap:25px;
}

.book-card{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 15px 40px rgba(0,0,0,0.1);
    transition:0.4s;
}

.book-card:hover{
    transform:translateY(-10px);
    background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    color:white;
}

.book-title{
    font-weight:600;
    margin-bottom:8px;
}

.book-author{
    font-size:14px;
    opacity:0.7;
}

</style>
</head>

<body>

<section class="library-section">

<h2 class="library-title">📚 Library Books</h2>

<div class="books-container">

<?php
$books = [
"Data Structures","Operating System","Computer Networks","Artificial Intelligence","Machine Learning",
"Software Engineering","Database Management System","Compiler Design","Cyber Security","Cloud Computing",
"Python Programming","Java Programming","C Programming","C++ Programming","Web Development",
"Mobile App Development","Digital Logic","Microprocessors","Computer Graphics","Data Mining",
"Big Data Analytics","Blockchain Technology","IoT Fundamentals","Information Security","Linux Administration",
"Discrete Mathematics","Linear Algebra","Probability & Statistics","Numerical Methods","Theory of Computation",
"Android Development","PHP Programming","Laravel Framework","React JS","Node JS",
"Ethical Hacking","Network Security","Deep Learning","Robotics","Computer Architecture",
"Embedded Systems","Quantum Computing","Human Computer Interaction","Software Testing","Agile Methodology",
"Project Management","Cloud Security","Data Science","R Programming","Full Stack Development"
];

foreach($books as $book){
    echo "
    <div class='book-card'>
        <div class='book-title'>$book</div>
        <div class='book-author'>Smart College Library</div>
    </div>
    ";
}
?>

</div>

</section>

</body>
</html>
