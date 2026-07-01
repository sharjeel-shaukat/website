<?php
session_start();

if(!isset($_SESSION['customer_id'])){
    header("Location: login.php");
    exit();
}
include "db.php";
$search=null;
$result=null;
if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $search=mysqli_real_escape_string($conn, $_POST['search']);
    $query="Select * From products where description like '%$search%'";
    $result=mysqli_query($conn,$query);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Wearisum</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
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
    flex:1.5;
    font-family:'Arial Narrow Bold', sans-serif;
    font-weight: bolder;
    font-size: 3rem;
    color: rgb(255, 255, 255);
    margin-left:20px;
}
nav ul{
    flex:1.5;
    display: flex;
    flex-direction: row;
    justify-content: space-evenly;
    align-items: center;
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
    color: white;
}
.input #inp{
    height:45px;
    width:500px;
    border-radius: 30px;
    border-style: none;
    text-align: center;
    outline: none;
}
.input .parent{
    position: relative;
}
.input .child{
    position: absolute;
    top:2px;
    right: 2px;
}
.input .parent .child button{
    height:40px;
    width:40px;
    border-radius: 30px;
    border-style:none;
    background-color:orange;
    color: rgb(255, 255, 255);
}
.main{
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    margin-top:-30px;
    padding-top: 50px;
    padding-bottom: 50px;
    background-color: rgb(225, 225, 225);
}
.main .gallery{
    display: flex;
    flex-direction: row;
    flex-wrap: wrap;
    justify-content: center;
    align-items: center;
    gap:30px;
}
.img{
    height:100%;
    width:auto;
    overflow: hidden;
    background-color: white;
    padding: 20px;
}
.main h1{
    margin-top: -20px;
    font-size: 4rem;
    margin-bottom: 30px;
    color: orange;
    background:linear-gradient(to right, #141e30, #284669);
    width:100%;
    text-align: center;
    padding: 10px;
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
span{
    color: orange;
}
.main .gallery .img .child1 button:hover{
    background-color: rgb(252, 178, 43);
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
.gallery .img p{
    margin-top: 22px;
   font-size: 1.1rem;
   font-family:fantasy;
}
.main h1{
    text-align: center;
    font-size:3rem;
    margin-bottom: 25px;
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
.gallery {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 30px;
}
.notfound{
    height:40vh;
    width:100%;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    text-align:center;
}

.notfound h2{
    font-size:3rem;
    color:orange;
    margin-bottom:10px;
}

.notfound p{
    font-size:1.2rem;
    color:#444;
}
</style>
<body>
    <nav class="nav">
        <div class="main_h">Wearisum</div>
        <ul>
            <li><button><a href="product.php">PRODUCTS</a></button></li>
            <li><button><a href="aboutus.php">ABOUT US</a></button></li>
            <li><button><a href="cart.php">CART</a></button></li>
            <li><button><a href="contact.php">CONTACT US</a></button></li>
            <li><button><a href="logout.php">SIGN OUT</a></button></li>
        </ul>
    </nav>
    <form action="home.php" method="post">
    <div class="input">
        <h1><span>Wear</span> Your Identity</h1>
        <p id="p">Design with Purpose, Crafted with Precision, and Worn by Those<br> who Define Their Own Path</p>
        <div class="parent">        
        <input type="text" id="inp" placeholder="Search" name="search">
                <div class="child">
                <button type="submit" name="done"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>
            </div>
    </div>
    </form>
    <main class="main">

<?php if ($result) { ?>

    <?php if (mysqli_num_rows($result) > 0) { ?>

        <h1>Products For You</h1>

        <div class="gallery <?php echo mysqli_num_rows($result) == 1 ? 'single' : ''; ?>">

        <?php while($row=mysqli_fetch_assoc($result)){ ?>

            <div class="img">
                <img src="<?php echo $row['image'];?>" alt="pic">

                <div class="child1">
                    <p>
                        <?php echo $row['description'];?>
                        <br><br>
                        For <span><?php echo $row['price'];?></span> PKR
                    </p>

                    <a href="product_detail.php?id=<?php echo $row['id']?>">
                        <button>Product Details</button>
                    </a>
                </div>
            </div>

        <?php } ?>

        </div>

    <?php } else { ?>

        <div class="notfound">
            <h2>No Products Found</h2>
            <p>Try searching with another keyword.</p>
        </div>

    <?php } ?>

<?php } ?>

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