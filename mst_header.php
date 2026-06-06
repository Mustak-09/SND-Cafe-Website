<?php
session_start();
include './Admin/backend/connection.php';
if(isset($_SESSION['UID']))
{
    $UID = $_SESSION['UID'];


// $UID=1;
//name displayed when login
$sql="select * from mst_user where uid=$UID";
$result=mysqli_query($con,$sql);
while($row=mysqli_fetch_assoc($result))
{
$UName=$row['uname'];
}
//product count in the cart
$sql1="select count(oid) as count from mst_order where uid=$UID and status=1";
$result1=mysqli_query($con,$sql1);
$row=mysqli_fetch_assoc($result1);
$count=$row['count'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Cafe Food Order">
    <meta name="keywords" content="Cafe Food Order">
    <meta name="author" content="Cafe Food Order">
    <link rel="icon" href="assets/images/logo/favicon.png" type="image/x-icon">
    <title>Cafe Food Order</title>
    <link rel="apple-touch-icon" href="assets/images/logo/favicon.png">
    <meta name="theme-color" content="#ff8d2f">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="Cafe Food Order">
    <meta name="msapplication-TileImage" content="assets/images/logo/favicon.png">
    <meta name="msapplication-TileColor" content="#FFFFFF">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!--Google font-->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&amp;display=swap"
        rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">


    <!-- bootstrap css -->
    <link rel="stylesheet" type="text/css" id="rtl-link" href="assets/css/vendors/bootstrap.css">

    <!-- swiper css -->
    <link rel="stylesheet" type="text/css" href="assets/css/vendors/swiper-bundle.min.css">

    <!-- remixicon css -->
    <link rel="stylesheet" type="text/css" href="assets/css/vendors/remixicon.css">

    <!-- Theme css -->
    <link rel="stylesheet" id="change-link" type="text/css" href="assets/css/style.css">
</head>

<body class="position-relative">
   

    <!-- Header section start -->
    <header>
        <div class="container">
            <nav class="navbar navbar-expand-lg p-0">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#offcanvasNavbar">
                    <span class="navbar-toggler-icon">
                        <i class="ri-menu-line"></i>
                    </span>
                </button>
                <a href="index.php">
                    <img class="img-fluid logo" src="./Admin/upload/logo_final1.png" style="height:70px; width:100px" alt="logo">
                </a>
              
                <div class="nav-option order-md-2">
                <?php

if(!isset($UID))
{
?>
 <div class="dropdown-button">
                        <a href="my_cart.php">
                            <div class="cart-button">
                                <span><?php echo $count=0;?></span>
                                <i class="ri-shopping-cart-line text-white cart-bag"></i>
                            </div>
                        </a>

                        
                        
                    </div>
                    <?php
}
else
{
?>

                        
                   <div class="dropdown-button">
                        <a href="my_cart.php">
                            <div class="cart-button">
                                <span><?php echo $count?></span>
                                <i class="ri-shopping-cart-line text-white cart-bag"></i>
                            </div>
                        </a>

                        
                        
                    </div>


                    <?php
}

                            if(!isset($UID))
                            {
                        ?>

                        <a href="login.php" class="btn btn-sm theme-btn"> Login
                        </a>

                        <a href="/online_cafe/Admin/index.php" class="btn btn-sm theme-btn"> Admin
                        </a>

                        <?php
                            }
                        ?>


                    <?php
                            if(isset($UID))
                            {
                        ?>

                      
                    <div class="profile-part dropdown-button order-md-2">
                        <img class="img-fluid profile-pic" src="assets/images/icons/p5.png" alt="profile">
                        <div>
                            <h6 class="fw-normal"><?php echo $UName?></h6>
                            <h5 class="fw-medium">My Account</h5>
                        </div>
                        <div class="onhover-box onhover-sm">
                            <ul class="menu-list">
                                <li>
                                    <a class="dropdown-item" href="profile.php">Profile</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="my_order.php">My orders</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="save_address.php">Saved Address</a>
                                </li>                               
                               
                            </ul>
                            <div class="bottom-btn">
                                <a href="logout.php" class="theme-color fw-medium d-flex"><i
                                        class="ri-login-box-line me-2"></i>Logout</a>
                            </div>
                        </div>
                    </div> 

                        <?php
                            }
                        ?>
                </div>
                <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar">
                    <div class="offcanvas-header">
                        <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Menu</h5>
                        <button class="navbar-toggler btn-close" id="offcanvas-close"></button>
                    </div>
                    <div class="offcanvas-body">
                        <ul class="navbar-nav justify-content-center flex-grow-1">
                            
                            <li class="nav-item">
                                <a class="nav-link" href="index.php">Home</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="about.php">About Us</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="menu_list.php">Menu</a>
                            </li>
                          
                            <li class="nav-item">
                                <a class="nav-link" href="contact.php">Contact</a>
                            </li>
                        </ul>

                       
                       
                    </div>
                    </div>
                </div>
            </nav>
        </div>
    </header>
    <!-- Header Section end -->

  