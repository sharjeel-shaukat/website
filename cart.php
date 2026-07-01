<?php
session_start();
if(!isset($_SESSION['customer_id'])){
    header("Location: login.php");
    exit();
}
$cart = $_SESSION['cart'] ?? [];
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
    background-color: rgb(235, 232, 232);
}
.nav{
    height:15vh;
    width:100%;
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    align-items: center;
    background-color: rgb(0, 0, 0);
    box-shadow: 0px 2px 10px black;
}
.main_h{
    flex:1.5;
    font-family: 'Arial Narrow Bold', sans-serif;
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
    border-bottom:2px solid rgb(255, 255, 255);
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
    margin-bottom:40px;
}
span{
    color: white;
}
#cart_item{
    display: grid;
    grid-template-columns: repeat(2,1fr);
    grid-template-rows: repeat(auto,1fr);
    gap:20px;
    margin-left:20px;
}
#total{
    font-size:2rem;
    font-weight:bolder;
    margin:20px;
}
#btnnn{
    background-color:orange;
    color:white;
    padding:15px 60px;
    border-radius: 10px;
    border-style: none;
    font-size:1.5rem;
    margin-left: 20px;
}
#btnnn:hover{
    background-color: rgb(248, 174, 36);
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
    margin-top: 17vh;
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
.btnn{
    font-size: 2rem;
    display: inline-block;
    padding: 18px 90px;
    background-color: black;
    color: white;
    text-decoration: none;
    transition: all 0.3s ease-in-out;
    border-radius: 20px;
    border:2px solid transparent;
}
.btnn:hover{
    background-color: rgb(255, 254, 254);
    color: rgb(0, 0, 0);
    border:2px solid rgb(0, 0, 0);
}
    </style>
</head>
<body>
    <nav class="nav">
        <div class="main_h">Wearisum</div>
        <ul>
            <li><button><a href="product.php">PRODUCTS</a></button></li>
            <li><button><a href="aboutus.php">ABOUT US</a></button></li>
            <li><button><a href="contact.php">CONTACT US</a></button></li>
            <li><button><a href="home.php">HOME</a></button></li>
        </ul>
    </nav>
    <div class="heading">Cart <span>items</span></div>
    <div id="cart_item"></div>
    <div id="total"></div>
    <button id="btnnn"> Delete all Items</button>
    <a href="buy.php" class="btnn">Buy Now</a>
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
     <script>
        let cartitems = document.getElementById("cart_item");
let tot = document.getElementById("total");

function renderCart() {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    cartitems.innerHTML = "";

    let total = 0;

    cart.forEach((item, index) => {

        let div = document.createElement("div");
        div.style.display = "flex";
        div.style.flexDirection = "column";
        div.style.alignItems = "center";
        div.style.marginBottom = "20px";

        let img = document.createElement("img");
        img.src = item.image;
        img.style.height = "250px";
        img.style.width = "250px";

        let p = document.createElement("p");
        p.style.fontSize = "1.2rem";
        p.style.backgroundColor = "lightgrey";
        p.style.padding = "10px";
        p.style.borderRadius = "10px";
        p.style.marginBottom="10px";

        p.textContent =
           "Title: " + item.title +
            " | Size: " + item.size +
            " | Qty: " + item.quantity +
            " | Price: Rs " + item.price;

        let btn = document.createElement("button");
        btn.innerText = "Delete Item";

        btn.style.marginTop = "10px";
        btn.style.backgroundColor = "orange";
        btn.style.color = "white";
        btn.style.padding = "10px 30px";
        btn.style.border = "none";
        btn.style.borderRadius = "8px";

        btn.onclick = () => {
            cart.splice(index, 1);
            localStorage.setItem("cart", JSON.stringify(cart));
            renderCart();
        };

        div.appendChild(p);
        div.appendChild(img);
        div.appendChild(btn);

        cartitems.appendChild(div);

        total += item.price * item.quantity;
    });

    tot.textContent = "Total Price: Rs " + total;
}

renderCart();
document.getElementById("btnnn").addEventListener("click", () => {
    localStorage.removeItem("cart");
    renderCart();
});
     </script>
</body>
</html>
