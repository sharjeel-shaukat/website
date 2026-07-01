<?php
session_start();
include "db.php";

if(!isset($_SESSION['customer_id'])){
    header("Location: login.php");
    exit();
}
$query="Select * From products";
$result=mysqli_query($conn,$query);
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
.main{
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    margin-top:-150px;
    padding-top: 25px;
    padding-bottom: 50px;
    background-color: rgb(225, 225, 225);
}
.main .gallery{
    display: grid;
    grid-template-columns: repeat(3,1fr);
    grid-template-rows: repeat(2,1fr);
    gap:30px;
}
.main .sport{
    font-size: 4rem;
    margin-bottom: 30px;
    color: orange;
    background:linear-gradient(to right, #141e30, #284669);
    width:100%;
    text-align: center;
    padding: 10px;
}
.img{
    height:100%;
    width:100%;
    overflow: hidden;
    background-color: white;
    padding: 20px;
}
img{
    height: 300px;
    width: 300px;
    transition: all 0.4s ease-in-out;
}
img:hover{
    transform:scale(1.1);
    cursor: pointer;
}
 .main .gallery .img .child1 button{
    padding: 10px 15px;
    background-color: orange;
    margin-top: 15px;
    border-style: none;
    border-radius: 5px;
    color: white;
    font-weight: bold;
    transition: all 0.2s ease-in;
}
.main .gallery .img .child1 button:hover{
    background-color: rgb(252, 178, 43);
}
.gallery .img p{
    margin-top: 22px;
   font-size: 1.1rem;
   font-family:fantasy;
}
.mai h1{
    text-align: center;
    font-size:6rem;
    margin-bottom: 25px;
    display: flex;
    justify-content: center;
    align-items: center;
    height:80vh;
}
.mai #p{
    text-align: center;
    font-size:1.5rem;
    color: rgb(255, 166, 0);
    margin:40px 0px;
    font-weight:bold;
    background-color: rgba(0, 0, 0, 0.669);
    border-radius: 10px;
    padding: 10px;
    box-shadow: 0px 10px 10px black;
}
#p{
    text-align: center;
    font-size:1.5rem;
    color: rgb(255, 166, 0);
    margin:40px 0px;
    font-weight:bold;
    background-color: rgba(0, 0, 0, 0.669);
    border-radius: 10px;
    padding: 10px;
    box-shadow: 0px 10px 10px black;
}
.input{
    margin-top: -80px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    height:100vh;
}
.input h1{
    font-size: 4.5rem;
}
span{
    color: orange;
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
            <li><button><a href="aboutus.php">ABOUT US</a></button></li>
            <li><button><a href="contact.php">CONTACT US</a></button></li>
            <li><button><a href="cart.php">CART</a></button></li>
            <li><button><a href="logout.php">SIGN OUT</a></button></li>
        </ul>
    </nav>
    <div class="input">
        <h1><span>Product</span> Page</h1>
        <p id="p">Design with Purpose, Crafted with Precision, and Worn by Those<br> who Define Their Own Path</p>
    </div>
    <main class="main">
        <h1>Products For You</h1>
    <div class="gallery">
        <?php
    while($row=mysqli_fetch_assoc($result)){?>
            <div class="img">
                <img src="<?php echo $row['image'];?>" alt="pic">
                <div class="child1">
                      <p><?php echo $row['description'];?><br>
                    <br>
                    For <span><?php echo $row['price'];?></span> PKR</p>
                    <a href="product_detail.php?id=<?php echo $row['id']?>"><button>Product Details</button></a>
                    
                </div>
            </div>
            <?php } ?>
        </div>
</main>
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