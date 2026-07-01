<?php
session_start();
include "db.php";

if(!isset($_SESSION['customer_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $query = "SELECT * FROM products WHERE id='$id'";
    $result = mysqli_query($conn,$query);

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
    } else {
        echo "Product Not Found";
        exit();
    }

} else {
    echo "Invalid Request";
    exit();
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
    padding: 30px;
    font-weight: bold;
    text-align: center;
    color: rgb(0, 0, 0);
}
span{
    color: white;
}
.par{
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    margin-top: -10px;
}
.detail{
    background-color:rgba(0, 0, 0, 0.39);
    box-shadow: 10px 10px 10px black;
    padding:20px;
    width: fit-content;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}
.detail .inside{
    height:410px;
    width:410px;
    background-color: white;
    display: flex;
    justify-content: center;
    align-items: center;
}
.detail img{
    width:380px;
    height: 380px;
    background-color: white;
    transition: all 0.4s ease-in-out;
    overflow: hidden;
}
.detail img:hover{
    transform: scale(1.05);
}
.detail #tittle{
    margin-top: 25px;
    font-size: 2rem;
    font-weight: bold;
}
.detail #price{
    margin-top: -10px;
    font-size: 2rem;
    font-weight: bold;
}
.detail .pr{
    position: relative;
    font-size: 2rem;
    bottom:-27px;
    right:55px;
}
.detail .pr1{
    position: relative;
    font-size: 2rem;
    bottom:36px;
    left:75px;
    font-weight: bold;
    color: orange;
}
.detail .pr0{
    position: relative;
    font-size: 2rem;
    top:64px;
    right:125px;
    font-weight: bold;
}
.sizes{
    height:20vh;
    position: relative;
    margin-top:20px;
}
.sizes .initial{
    font-size: 2rem;
    font-weight: bold;
    padding: 30px;
    margin-left:80px;
}

.sizes .start{
    display: grid;
    grid-template-columns: repeat(3,100px);
    grid-template-rows: repeat(2,50px);
    gap:20px;
    padding-left: 100px;
}
.sizes .start button{
    border-radius: 70px;
    border-style: none;
    background-color: orange;
    color: white;
    font-size:1rem;
}
.sizes .start button:hover{
    background-color: rgb(250, 186, 65);
}
.done{
    height:15vh;
    padding: 20px;
    display: flex;
    flex-direction: row;
    justify-content:center;
    align-items: center;
    margin-bottom: 30px;
    margin-top:150px;
}
.done .btnn1{
    font-size: 1.5rem;
    display: inline-block;
    padding: 11px 50px;
    margin-right: 30px;
    border:2px solid rgb(0, 0, 0);
    background-color: rgb(255, 255, 255);
    color: rgb(0, 0, 0);
    text-decoration: none;
    transition: all 0.3s ease-in-out;
    margin-bottom: 5px;
}
.done .btnn1:hover{
    background-color: rgb(0, 0, 0);
    color: rgb(255, 255, 255);
    border:2px solid rgb(255, 255, 255);
}
.done .btnn{
    font-size: 1.5rem;
    display: inline-block;
    margin-left: 30px;
    padding: 12px 53px;
    background-color: black;
    color: white;
    text-decoration: none;
    transition: all 0.3s ease-in-out;
    border:2px solid white;
}
.done .btnn:hover{
    background-color: rgb(255, 254, 254);
    color: rgb(0, 0, 0);
    border:2px solid rgb(0, 0, 0);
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
.quantity{
    position: absolute;
    top:15px;
    right:0;
    padding-right: 100px;
    display: flex;
    flex-direction: column;
}
.quantity label{
    font-size: 2rem;
    font-weight: bold;
    padding: 20px;
}
.quantity input{
    height:50px;
    font-size: 1.5rem;
    text-align: center;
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
            <li><button><a href="product.php">PRODUCTS</a></button></li>
            <li><button><a href="aboutus.php">ABOUT US</a></button></li>
            <li><button><a href="contact.php">CONTACT US</a></button></li>
            <li><button><a href="cart.php">CART</a></button></li>
            <li><button><a href="logout.php">SIGN OUT</a></button></li>
        </ul>
    </nav>
    <form action="product_detail.php?id=<?php echo $id; ?>" method="post">
    <div class="heading">Product <span>Detial</span></div>
    <div class="par">
    <div class="detail">
        <div class="inside">
    <img src="<?php echo $row['image']; ?>" alt="" id="img">
    </div>
    <p id="tittle"><?php echo $row['description']; ?></p>
    <p class="pr0">Price:</p><p class="pr">Rs.</p><p id="price"><?php echo $row['price']; ?></p><p class="pr1"> PKR</p>
    </div>
    </div>
    <div class="sizes">
        <div class="initial">Sizes:</div>
        <div class="start">
        <button type="button" id="small">Small</button>
        <button type="button" id="medium">Medium</button>
        <button type="button" id="large">Large</button>
        <button type="button" id="xl">XL</button>
        <button type="button" id="xxl">XXL</button>
        </div>
        <input type="hidden" name="size" id="selected_size">
        <div class="quantity">
            <label for="quan">Enter Quantity:</label>
            <input type="number" name="quantity" id="quan" max=10 min=0 value=1>
        </div>
    </div>
    <div class="done">
        <button type="button" class="btnn1" onclick="addToCartFromPage()">Add to Cart</button>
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
        <script>
        let s = document.getElementById("small");
let m = document.getElementById("medium");
let l = document.getElementById("large");
let xl = document.getElementById("xl");
let xxl = document.getElementById("xxl");

let hiddenSize = document.getElementById("selected_size");

s.onclick = () => { hiddenSize.value = "Small"; };
m.onclick = () => { hiddenSize.value = "Medium"; };
l.onclick = () => { hiddenSize.value = "Large"; };
xl.onclick = () => { hiddenSize.value = "XL"; };
xxl.onclick = () => { hiddenSize.value = "XXL"; };

function addTocart(id, title, price, img, size, quantity){

    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    quantity = Number(quantity);


    let existing = cart.find(item =>
        item.product_id === id &&
        item.size === size
    );

    if(existing){
        existing.quantity += quantity;
    } else {
        cart.push({
            product_id: id,
            title: title,
            price: Number(price),
            image: img,
            size: size,
            quantity: quantity
        });
    }

    localStorage.setItem("cart", JSON.stringify(cart));

    alert("Added To Cart!");
}

function addToCartFromPage(){

    let size = document.getElementById("selected_size").value;
    let quantity = Number(document.getElementById("quan").value);

    if(size === ""){
        alert("Please select a size");
        return;
    }

    addTocart(
        <?php echo $id; ?>,
        "<?php echo $row['description']; ?>",
        <?php echo $row['price']; ?>,
        "<?php echo $row['image']; ?>",
        size,
        quantity
    );
}
</script>
        
</body>
</html>