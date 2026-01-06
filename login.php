<!DOCTYPE html>
<HTML lang="en">

<head>

  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="css/loginstyle.css">
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE-edge">
  <meta name="viewport" content="width = device-width, initial-scale = 1.0">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link rel="icon" href="img/logo.png">
  <title> Login </title>
  </head>

<body>
  <!-- <body>

    
    <nav class="navbar main-nav fixed-top navbar-expand-md py-0">
      <div class="logo"> <img src="img/logo.png" alt="Coffeenoy logo" /></div>
   <div class="container-fluid ps-4 px-md-5 container-xxl">
       <a class="navbar-brand" href="/home"></a>                                                                        
       <ul class="nav nav-left me-auto d-md-flex d-none">
           <li class="nav-item">
             <a href="coffee.html" class="">HOME</a>
           </li>
           <li class="nav-item">
             <a href="#"> RECIPE </a>
             <ul class="dropdown-menu">
               <li><a class="dropdown" href="hotbrew.html" style="font-size: 12px;">Hot Brew</a></li>
               <li><a class="dropdown" href="DalgonaCoffee.html" style="font-size: 12px;">Cold Brew</a></li>
             </ul>
           </li>
           <li class="nav-item">
             <a href="#" class="">REWARDS</a>
           </li>                  
         </ul>

       <ul class="nav nav-right ms-auto d-md-flex d-none">

           <li class="nav-item mr6">
           <li class="nav-item">
               <a href="#"
               class="sb-button sb-button--default sb-button--black mr3">Sign in</a>
           </li>
           <li class="nav-item">
               <a href="#"
               class="sb-button sb-button--positive sb-button--black">Join Now</a>
           </li>
       </ul>
   </div>
</nav> -->
</body>
<div class="backgroundd"></div>
<div class="container">
  <div class = "content">
    <a href="index.php">
      <h2 class="logo"><i class='bx bxs-coffee-bean'></i> Coffeenoy</h2>
    </a>
<div class="intro-words">

<h2>Welcome!<br><span>To Coffeenoy!</span></h2>
<p>Welcome to our Coffee Recipe website! We are delighted to have you here. To unlock the full potential of our website, kindly log in using your account information. In case you don't have an account yet, creating one is effortless and free of cost. </p>
 <p> By logging in, you will have access to our extensive collection of coffee recipes that are sure to tantalize your taste buds. We appreciate your visit and hope you have a delightful experience on your coffee journey with us.</p>


<div class="soc-icons">
  <a href="https://www.facebook.com/"><i class='bx bxl-facebook-circle'></i></a>
  <a href="https://twitter.com/"><i class='bx bxl-twitter' ></i></a>
  <a href="https://www.instagram.com/"><i class='bx bxl-instagram-alt' ></i></a>
</div>
</div>
</div>

  <div class = "logreg-box">
    <div class="form-box login">
      <form action="#">
        <h2>Sign In</h2>

        <div class="input-box">
          <span class="icon"><i class='bx bxs-lock-alt' ></i></span>
          <input type="email" required>
          <label>Email</label>
        </div>
        <div class="input-box">
          <span class="icon"><i class='bx bxs-lock-alt' ></i></span>
          <input type="password" required>
          <label>Password</label>
        </div>
        <div class="remember-forgot">
          <label> <input type="checkbox">Remember me</label>
          <a href="#">Forgot password?</a>
        </div>

        <button type="submit" class="signin-btn"><a href="index.php">Sign in</a></button>
        <div class="login-register">
          <p>Don't have an account? <a href="#" class="register-link">Sign up</a></p>
        </div>

      </form>

    </div>
    <div class="form-box register">
      <form action="#">
        <h2>Sign Up</h2>

        <div class="input-box">
          <span class="icon"><i class='bx bxs-user'></i></i></span>
          <input type="Text" required>
          <label>Name</label>
        </div>

        <div class="input-box">
          <span class="icon"><i class='bx bxs-envelope'></i></span>
          <input type="email" required>
          <label>Email</label>
        </div>
        <div class="input-box">
          <span class="icon"><i class='bx bxs-lock-alt' ></i></span>
          <input type="password" required>
          <label>Password</label>
        </div>
        <div class="remember-forgot">
          <label> <input type="checkbox">I agree to the terms & conditions</label>
        </div>

        <button type="submit" class="signin-btn">Sign up</button>
        <div class="login-register">
          <p>Already have an account? <a href="#" class="login-link">Sign in</a></p>
        </div>
        </form>
    </div>
</div>

<script src="js/login.js"></script>
</body>
</HTML>



