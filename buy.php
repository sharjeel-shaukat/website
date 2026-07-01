<?php
session_start();
if(!isset($_SESSION['customer_id'])){
    header("Location: login.php");
    exit();
}
include "db.php";
$success = false;
if(isset($_POST['done'])){

    $name=$_POST['name'];
    $city=$_POST['city'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $cart = json_decode($_POST['cart_items'], true);

    if(!$cart || count($cart) == 0){
        die("Cart is empty");
    }

    $total = 0;
    foreach($cart as $item){
        $total += $item['price'] * $item['quantity'];
    }

    $query = "INSERT INTO customer(name,city,email,phone)
    VALUES('$name','$city','$email','$phone')";

    $result = mysqli_query($conn, $query);

    if($result){

        $customer_id = mysqli_insert_id($conn);
        $titles = [];
$totalPrice = 0;

foreach($cart as $item){

    $titles[] = $item['title'];

    $totalPrice += $item['price'] * $item['quantity'];
}

$all_titles = implode(", ", $titles);

mysqli_query($conn,"
INSERT INTO `order`
(customer_name,item,price,status)
VALUES
(
    '$name',
    '$all_titles',
    '$totalPrice',
    'Pending'
)
");

        $cart = json_decode($_POST['cart_items'], true);

        if($cart){

            $titles = [];

            foreach($cart as $item){
                $titles[] = $item['title'];
            }

            $all_titles = implode(", ", $titles);

            mysqli_query($conn,
            "UPDATE customer
             SET item_name='$all_titles'
             WHERE id='$customer_id'");
        }

        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
.delievery{
    background-color: white;
    padding: 10px;
    border-radius: 20px;
    width:70%;
    margin:20px auto;
}
.delievery .head{
    font-size: 2rem;
    margin-bottom:20px;
}
.delievery .input{
    display: grid;
    grid-template-columns: repeat(2,1fr);
    grid-template-rows: repeat(5,1fr);
    column-gap: 20px;
    row-gap: 20px;
    margin:20px 0px;
    padding: 20px;
}
.delievery input{
    outline: none;
}
.delievery #i3{
    grid-column: 1/3;
}
.delievery #i4{
    grid-column: 1/3;
}
.delievery #i7{
    grid-column: 1/3;
}
.delievery input{
    padding: 10px;
}
.delievery #checkbox{
    margin-left: 10px;
}
.delievery .che{
    display: flex;
    align-items: center;
    justify-content: flex-start;
}
.delievery label{
    margin:5px;
}
.ship{
    background-color: white;
    padding: 10px;
    border-radius: 20px;
    width:70%;
    margin:20px auto;
}
.ship .head{
    font-size: 2rem;
    margin-bottom:20px;
}
.ship .sh{
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: space-between;
    background-color: rgba(205, 223, 251, 0.683);
    border:2px solid rgb(0, 140, 255);
    padding:20px;
    border-radius: 20px;
}
.pay{
    background-color: white;
    padding: 10px;
    border-radius: 20px;
    width:70%;
    margin:20px auto;
}
.pay .head{
    font-size: 2rem;
    margin-bottom: 2px;
}
.pay p{
    color: rgb(104, 104, 104);
    margin-bottom: 15px;
}
.pay .pay_i .e1{
    background-color:rgb(235, 232, 232);
    padding: 10px;
    border:2px solid black;
    margin-bottom: 5px;
    border-radius: 10px;
}
.pay .pay_i .e2{
    background-color:rgb(235, 232, 232);
    padding: 10px;
    border:2px solid black;
    border-radius: 10px;
}
.pay .pay_i .e1:hover,.pay .pay_i .e2:hover{
    background-color: rgba(205, 223, 251, 0.683);
    border:2px solid rgb(0, 140, 255);
}
.butn{
    display: flex;
    justify-content: center;
    align-items: center;
}
.butn button{
    background-color: rgb(28, 93, 255);
    padding:20px 394px;
    border-radius: 10px;
    border-style: none;
    color: white;
    margin-bottom: 40px;
}
.butn button:hover{
    background-color: rgb(63, 116, 250);
}

    </style>
</head>
<?php if($success){ ?>
<script>
    alert("Order Successful!");
    localStorage.removeItem('cart');
    window.location.href="home.php";
</script>
<?php } ?>
<body>
    <nav class="nav">
        <div class="main_h">Wearisum</div>
        <ul>
            <li><button><a href="product.php">PRODUCTS</a></button></li>
            <li><button><a href="aboutus.php">ABOUT US</a></button></li>
            <li><button><a href="contact.php">CONTACT US</a></button></li>
            <li><button><a href="cart.php">CART</a></button></li>
            <li><button><a href="home.php">HOME</a></button></li>
        </ul>
    </nav>
    <form action="buy.php" method="post">
    <div class="delievery">
        <div class="head">Delievery</div>
        <div class="input">
        <input type="text" id="i1" placeholder="Full Name" name="name">
        <input type="text" id="i2" placeholder="Email Address" name="email">
        <input type="text" id="i3" placeholder="Address">
        <input type="text" id="i4" placeholder="Appartment (optional)">
        <input type="text" id="i5" placeholder="City" name="city">
        <input type="text" id="i6" placeholder="Postal">
        <input type="tel" id="i7" placeholder="Phone Number" name="phone">
        <input type="hidden" name="cart_items" id="cart_items">
        </div>
        <div class="che">
        <input type="checkbox" id="checkbox"><label for="checkbox">Save this information for next time</label>
        </div>
    </div>
    <div class="ship">
        <div class="head">Shipping Method</div>
        <div class="sh">
            <p>Shipping</p>
            <p>Rs. 249.00</p>
        </div>
    </div>
    <div class="pay">
        <div class="head">Payment</div>
        <p>All transactions are secured and encrypted.</p>
        <div class="pay_i" id="pay_i">
             <div class="e1" id="e1"><input type="radio" id="l1" name="select"><label for="l1">Cash on Delievery (COD)</label></div>
             <div class="e2" id="e2"><input type="radio" id="l2" name="select"><label for="l2">Bank Deposit</label></div>
             
        </div>
    </div>
    <div class="order_c" style="background-color:white;width:50%;margin-bottom:20px;border-radius:10px;margin-left:25%;">
    <h2 style="margin-left:10px;">Order Summary</h2>

    <div id="orderItems"></div>

    <div style="display:flex;justify-content:space-between;margin-top:15px;margin-left:10px;">
        <span>Subtotal</span>
        <span id="subtotal" style="margin-right:10px;">Rs 0</span>
    </div>

    <div style="display:flex;justify-content:space-between;margin-top:10px;margin-left:10px;">
        <span>Shipping</span>
        <span style="margin-right:10px;">Rs 249</span>
    </div>

    <hr style="margin:15px 0;">

    <div style="display:flex;justify-content:space-between;font-weight:bold;font-size:20px;margin-left:10px;">
        <span>Total</span>
        <span id="grandTotal" style="margin-right:10px;">Rs 0</span>
    </div>
</div>
    <div class="butn">
        <div><button name="done" type="submit" id="btun">Complete oreder</button></div>
    </div>
</form>
    <script>
         let e1=document.getElementById("e1");
         let l1=document.getElementById("l1");
         l1.addEventListener("change",()=>{
            if(l1.checked){
            e1.style.backgroundColor="rgba(205, 223, 251, 0.683)";
            e2.style.backgroundColor="";
           }
         });
         let e2=document.getElementById("e2");
         let l2=document.getElementById("l2");
         l2.addEventListener("change",()=>{
            if(l2.checked){
            e2.style.backgroundColor="rgba(205, 223, 251, 0.683)";
            e1.style.backgroundColor="";
           }
         });
         let cart = JSON.parse(localStorage.getItem("cart")) || [];

console.log("Cart Data:", cart);

let subtotal = 0;

cart.forEach(item => {

    console.log(item);

    let price = Number(item.price);
    let qty = Number(item.quantity);

    subtotal += price * qty;
});

console.log("Subtotal:", subtotal);

document.getElementById("subtotal").innerText =
    "Rs " + subtotal;

document.getElementById("grandTotal").innerText =
    "Rs " + (subtotal + 249);
    </script>
    <script>
        document.querySelector("form").addEventListener("submit", function() {
         document.getElementById("cart_items").value =
        localStorage.getItem("cart") || "[]";});
    </script>
</body>
</html>
