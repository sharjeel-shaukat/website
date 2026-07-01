<?php
   session_start();
   include "db.php";
   if(isset($_POST["done"])){
    $email=$_POST["email"];
    $pass=$_POST["pass"];
    $c_pass=$_POST["c_pass"];
    $name=$_POST["name"];
    $phone=$_POST["phone"];
    if($pass!=$c_pass){
         echo "<script>alert('Make Sure both passwords are same !');</script>";
    }
    else{
        $h_pass=password_hash($pass,PASSWORD_DEFAULT);
        $insert="Insert into signup(name,email,phone,pass)
        values('$name','$email','$phone','$h_pass')";
        mysqli_query($conn, $insert);
        echo "<script>
        alert('Sigup Successfull!');
        window.location.href='login.php';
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
    font-family:Haettenschweiler, 'Arial Narrow Bold', sans-serif;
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
}
button a:hover{
color:white;
}
button a{
    color: black;
    text-decoration: none;
}
#username,#email,#password,#c_password{
    text-align: center;
}

    </style>
</head>
<body>
    <div class="container">
        <h1>Wearisum</h1>
        <h2>Sign UP</h2>
        <form action="sign.php" method="POST" id="form">
            <div class="i1">
            <label for="uesername">User_Name</label>
            <input type="text" id="username" placeholder="Enter Your Name" name="name">
            </div>
            <div class="i1">
             <label for="email">Email</label>
            <input type="email" id="email" placeholder="messi@gmail.com" name="email">
            </div>
            <div class="i1">
            <label for="phone">Phone Number</label>
            <input type="text" id="username" placeholder="+92 000-0000000" name="phone">
            </div>
            <div class="i1">
             <label for="password">Password</label>
            <input type="password" id="password" required maxlength="8" name="pass">
            </div>
            <div class="i1"> 
            <label for="c_password">Confirm_Password</label>
            <input type="password" id="c_password" required maxlength="8" name="c_pass">
            </div>
            
            <div id="btn" class="i1">
            <button type="submit" name="done">Sign Up</button>
            </div>
        </form>
    </div>
</body>
</html>