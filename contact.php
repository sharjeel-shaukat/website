<?php
session_start();

if(!isset($_SESSION['customer_id'])){
    header("Location: login.php");
    exit();
}
include "db.php";
if(isset($_POST["done"])){
    $name=$_POST["name"];
    $email=$_POST["email"];
    $phone=$_POST["phone"];
    $comment=$_POST["comment"];
    $insert="Insert into contact(name,email,phone,comment)
    values('$name','$email','$phone','$comment')";
    mysqli_query($conn, $insert);
    echo "<script>alert('Comment added successfully!');
    window.location.href='home.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        *{
    margin: 0px;
    padding:0px;
    box-sizing: border-box;
}
body{
    height:100vh;
    background-image: url(apg.png);
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center;
}
.nav{
    height:15vh;
    width:100%;
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    align-items: center;
    background-color: rgba(0, 0, 0, 0.231);
    box-shadow: 0px 2px 10px black;
}
.main_h{
    flex:1;
    font-family:'Arial Narrow Bold', sans-serif;
    font-weight: bolder;
    font-size: 3rem;
    color: rgb(255, 255, 255);
    margin-left:20px;
}
nav ul{
    flex:1;
    display: flex;
    flex-direction: row;
    justify-content: space-evenly;
    align-items: center;
}
nav .sea .child button{
    height:40px;
    width:40px;
    border-radius: 30px;
    border-style:none;
    background-color:orange;
}
nav .sea .child button i{
    color: rgb(255, 255, 255);
}
nav .sea{
    flex:1;
    position: relative;
}
nav .sea .child{
    position:absolute;
    top: 2.5px;
    right: 52px;
}
nav .sea input{
    width:390px;
    height: 45px;
    border-radius: 30px;
    border-style: none;
    outline: none;
    text-align: center;
    margin-right: 50px;
}
nav ul li{
    list-style-type: none;
}
nav ul li button{
    padding:15px 15px;
    background-color: transparent;
    border-bottom:2px solid transparent;
    border-top: none;
    border-left: none;
    border-right: none;
    transition: all 0.1s ease-in-out;
}
nav ul li a{
    font-weight: bolder;
    font-size:0.9rem;
    color: white;
    text-decoration: none;
}
nav ul li button:hover{
    border-bottom:2px solid orange;
}
.heading{
    font-size: 4rem;
    margin-top: 15px;
    padding: 15px;
    font-weight: bold;
    text-align: center;
    color: orange;
    background-color: rgba(0, 0, 0, 0.345);
    box-shadow: 10px 0px 10px black;
}
span{
    color: white;
}
.high{
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 20px;
}
.contact{
    margin-top:20px;
    height: 400px;
    display:grid;
    grid-template-rows: repeat(4,1fr);
    grid-template-columns: repeat(2,1fr);
    margin-left: 20px;
    background-color: rgba(0, 0, 0, 0.701);
    width:fit-content;
    padding:5px;
    box-shadow: 10px -10px 10px black;
    border-radius: 10px;
}
.contact #phone{
    outline:none;
    grid-column: 1/3;
    width:100%;
    margin-top:-30px;
    height: 25px;
    padding: 20px;
}
.contact #com{
    outline:none;
    grid-column: 1/3;
    width:100%;
    padding: 20px;
    margin-top: -60px;
}
.contact #nam{
    height:25px;
    margin: 5px;
    width:360px;
    padding: 20px;
    outline: none;
}
.contact #mail{
    margin: 5px;
    height:25px;
    width:360px;
    padding: 20px;
    outline: none;
}
.contact button{
    height:40px;
    width:100px;
    margin-top:10px;
    background-color: orange;
    border-radius:20px;
    border-style: none;
    color: white;
    padding: 10px;
}
.contact button a{
    color: white;
    text-decoration: none;
}
.contact button:hover{
    background-color: rgb(255, 179, 37);
}
.footer{
    background-color:rgb(62,62,62);
    width: 100%;
    color: white;
    text-align: center;
    padding-top:15px;
    height: 18vh;
    display: flex;
    justify-content: center;
    align-items: center;
    box-shadow: 0px -5px 10px black;
}
.btn3{
    border-style: solid;
    background-color:rgb(62,62,62);
    color: white;
    border-color: white;
    border-radius: 33px;
    height:39px;
    width: 39px;
    padding: 0px 5px;
    transition: 0.2s;
}
.btn:hover{
    background-color:rgb(90, 90, 90);
}
.btn3:hover{
    background-color:rgb(255, 255, 255);
    color:rgb(62,62,62);
}.footer p{
    margin-top:10px;
    font-size:20px;
}
.footer .fo button a{
    color: white;
    font-size: 20px;
    text-align: center;
}
.footer .fo button a:hover{
     color:rgb(62,62,62);
}
.fo{
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}
    </style>
</head>
<body>
    <nav class="nav">
        <div class="main_h">Wearisum</div>
        <ul>
            <li><button><a href="home.php">HOME</a></button></li>
            <li><button><a href="product.php">PRODUCT</a></button></li>
            <li><button><a href="aboutus.php">ABOUT US</a></button></li>
            <li><button><a href="cart.php">CART</a></button></li>
            <li><button><a href="logout.php">SIGN OUT</a></button></li>
        </ul>
    </nav>
    <form action="contact.php" method="post">
    <div class="heading">Contact <span>Us</span></div>
    <div class="high">
    <div class="contact">
        <input type="text" id="nam" placeholder="Name" name="name">
        <input type="email"  id="mail" placeholder="Email*" name="email">
        <input type="tel" id="phone" placeholder="Phone Number" name="phone">
        <textarea  rows="8" cols="45" id="com" placeholder="Comment" name="comment"></textarea>
    <button name="done">Send</button>
    </div>
    </div>
    </form>
    <footer class="footer">
            <div class="fo">
                <div>
                <button class="btn3"><a href="#"><i class="fa-brands fa-facebook-f"></i></a></button>
                <button class="btn3"><a href="#"><i class="fa-brands fa-twitter"></i></a></button>
                <button class="btn3"><a href="#"><i class="fa-brands fa-instagram"></i></a></button>
                <button class="btn3"><a href="#"><i class="fa-brands fa-pinterest"></i></a></button>
                </div>

                <div>
                <p>Wearisum Blog Page</p>
                </div>
            </div>
        </footer>
</body>
</html>