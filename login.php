<?php
session_start();
include "db.php";

if(isset($_POST["login"])){

    $email = $_POST["email"];
    $pass  = $_POST["pass"];

    $query = "SELECT * FROM signup WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if(!$result){
        die("Query failed: " . mysqli_error($conn));
    }

    if(mysqli_num_rows($result) > 0){

        $row = mysqli_fetch_assoc($result);

        if(password_verify($pass, $row['pass'])){

            $_SESSION['customer_id'] = $row['id'];
            $_SESSION['customer_name'] = $row['name'];
            $_SESSION['customer_email'] = $row['email'];

            header("Location: home.php");
            exit();

        } else {
            echo "<script>alert('Password is incorrect !');</script>";
        }

    } else {
        echo "<script>
            alert('Customer does not Exist !');
            alert('Try signing up');
        </script>";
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
        body{
    margin: 0px;
    padding:0px;
    box-sizing: border-box;
    background-image: url(apg.png);
    background-repeat: no-repeat;
    background-size: cover;
    height: 100vh;
}
.container{
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}
h1{
    font-family:'Arial Narrow Bold', sans-serif;
    font-weight: bolder;
    font-size: 4rem;
    color: rgb(255, 255, 255);
    background: linear-gradient(to right,rgba(171, 171, 171, 0.425),rgba(167, 146, 146, 0.776));
    width:100%;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 25vh;
    margin-top: 0px;
    box-shadow: 10px 0px 7px black;
}
h2{
    color:rgb(255, 255, 254);
    margin-top: 0px;
    font-size: 3rem;
    font-weight: bold;
}
#form{
    height:70vh;
    width:70vh;
    background-color: rgba(0, 0, 0, 0.263);
    border-radius: 10px;
    box-shadow: 5px -5px 10px black;
    display: flex;
    flex-direction: column;
    justify-content: center;
    
}
#form .i1{
    display: flex;
    justify-content: center;
    align-items: center;
    margin:18px;
}
label{
    color: white;
    font-size: 16px;
    padding-right: 8px;
}
input{
    width:35vh;
    height:28px;
    border-radius: 20px;
    border-style: none;
    outline: none;
}
.ch{
    margin:10px;
    display: flex;
    align-items: center;
}
.ch input{
    width: auto;
}
.ch label{
    width: auto;
}
 button{
    width:200px;
    padding: 10px 15px;
    border-style: none;
    border-radius: 20px;
    text-align: center;
    transition:  all 0.2s ease-in-out;
}
button:hover{
    background-color: rgb(188, 187, 187);
    color: white;
}
#username,#email,#password,#c_password{
    text-align: center;
}
.sign{
    display: flex;
    flex-direction: row;
    justify-content: center;
    align-items: center;
}
.sign .link{
    padding-left:8px;
    font-size: 16px;
    color: white;
}
.sign .link a{
    font-weight: bold;
}
.sign .link a:hover{
    color: blueviolet;
}
    </style>
</head>
<body>
    <div class="container">
        <h1>Wearisum</h1>
        <h2>Login Page</h2>
        <form action="login.php" method="POST" id="form">
           
            <div class="i1">
             <label for="email">Email</label>
            <input type="email" id="email" placeholder="messi@gmail.com" required name="email">
            </div>
            <div class="i1">
             <label for="password">Password</label>
            <input type="password" id="password" required maxlength="8" name="pass">
            </div>
            <div class="sign">
            <div class="ch">
            <input type="checkbox" id="check">
            <label for="check">Remember Me</label>
            </div>
            <div class="link"><a href="sign.php">Sign Up</a> If you dont have an Account</div>
            </div>
            <div id="btn" class="i1">
            <button  id="btn1" name="login" type="submit">Login</button>
            </div>
        </form>
    </div>
</body>
</html>