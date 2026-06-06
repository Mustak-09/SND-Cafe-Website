 <?php
    include 'mst_header.php';
    ?>

<style>
    /* For Mini Comboo Section */
#mini-comboo .vertical-product-box {
    width: 80% !important; /* Default: Take full width on small screens */
}

#mini-comboo .col-xxl-3 {
    width: 80% !important; /* Make sure the items in Mini Comboo take full width on mobile */
}

@media (min-width: 768px) {
    #mini-comboo .vertical-product-box {
        width: 400px; /* Adjust to 400px width for tablets and larger screens */
    }
}

/* For Special Offer Section */
#special-offer .vertical-product-box {
    width: 80% !important; /* Default: Take full width on small screens */
}

#special-offer .col-xxl-3 {
    width: 80% !important; /* Make sure the items in Special Offer take full width on mobile */
}

@media (min-width: 768px) {
    #special-offer .vertical-product-box {
        width: 400px; /* Adjust to 400px width for tablets and larger screens */
    }
}

</style>

 <!-- home section start -->
 <section id="home" class="home-wrapper home2 section-b-space overflow-hidden">
     <div class="container text-center">
         <div class="row">
             <div class="col-lg-7 col-12">
                 <h2>Top Food Delivery Services in Your Area</h2>
                 <br><br>
             </div>
             <div class="col-lg-5 position-relative">
                 <img src="assets/images/home-vector.png" class="img-fluid right-vector" alt="right-vector">
             </div>
         </div>
     </div>
 </section>
 <!-- home section end -->

 <!-- categories section starts -->
 <div class="categories-section">
     <img src="assets/images/popcorn.png" class="img-fluid popcorn-img" alt="">
     <div class="container">
         <div class="position-relative category-top">
             <div class="swiper categories-no-arrow categories-style">
                 <div class="swiper-wrapper">

                     <?php
                        include 'Admin/backend/connection.php';
                        $sql = "select * from mst_category";
                        $result = mysqli_query($con, $sql);
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                         <div class="swiper-slide">
                             <a href="menu_list.php?id=<?php echo $row['cid'] ?>" class="food-categories">
                                 <img class="img-fluid categories-img" src="./Admin/<?php echo $row['category_image']; ?>" alt="p-1">
                                 <h4 class="dark-text"><?php echo $row['category_name']; ?></h4>
                             </a>
                         </div>
                     <?php
                        }
                        ?>


                 </div>
             </div>
         </div>
     </div>
 </div>

 <!-- categories section end -->
 <!----Mini Combo----->
 <div class='container d-flex' style="justify-content: space-between;">
     <div class="col-12">
         <div class="row">
             <div id="mini-comboo" class="col-12 col-md-6">
                 <section class="popular-restaurant section-b-space ratio3_2 overflow-hidden">
                     <img class="img-fluid item-5" src="assets/images/svg/item5.svg" alt="item-5">
                     <!-- <div class="container"> -->
                     <div class="title">
                         <h2>Mini Comboo</h2>
                         <div class="loader-line"></div>
                         <div class="sub-title">
                             <p>Find Mini Comboo.</p>
                         </div>
                     </div>
                     <!-- <div class="row"> -->

                         <?php
                            include './Admin/backend/connection.php';

                            $sql = "select * from mst_product where comboo_status=1 ";
                            $result = mysqli_query($con, $sql);
                            while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                             <div class="col-xxl-3 col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12">
                                 <form action="php_cart.php" method="post">
                                     <div class="vertical-product-box" style="width:400px">
                                         <div class="vertical-product-box-img">
                                             <img class="product-img-top w-100 bg-img" src="./Admin/<?php echo $row['product_image']; ?>"
                                                 alt="vp1">
                                         </div>
                                         <div class="vertical-product-body">
                                             <div class="d-flex align-items-center justify-content-between mt-sm-3 mt-2">
                                                 <h4 class="vertical-product-title"><?php echo $row['product_name']; ?></h4>
                                                 <h6>Rating:<?php 
                                                 $rating= $row['product_rate'];
                                                 for($i=0;$i<5;$i++)
                                                 {
                                                  if($i<$rating)
                                                  {
                                                    echo '<i class="fa fa-star" style="color:#FFD700"></i>';
                                                  }
                                                  else
                                                  {
                                                    echo '<i class="fa fa-star-o" style="color:#FFD700"></i>';
                                                  }
                                                 }
                                                 ?></h6>
                                             </div> 
                                             <h5 class="product-items"><?php echo $row['product_detail']; ?></h5>
                                           
                                         </div>
                                         <div class="bottom-panel d-flex align-items-center justify-content-between gap-1">
                                             <h5 class="place">Rs.<?php echo $row['product_price']; ?></h5>

                                             <input type="hidden" value="1" min="1" max="10" name="qty">
                                             <input type="hidden" name="price" value=<?php echo $row['product_price']; ?>>
                                             <input type="hidden" name="pname" value=<?php echo $row['pid']; ?>>
                                             <!-- <input type="hidden" value=<?php echo $UID ?>> -->
                                             <button type="submit" name="submit" class="btn theme-outline cart-btn rounded-2">Add
                                                 Cart</button>
                                         </div>
                                     </div>
                                 </form>
                             </div>
                         <?php
                            }
                            ?>


                     <!-- </div> -->
                     <!-- </div> -->
                 </section>
             </div>


             <!----Special Offer----->
             <div  id="mini-comboo" class="col-12 col-md-6">
                 <section class="popular-restaurant section-b-space ratio3_2 overflow-hidden">

                     <img class="img-fluid item-5" src="assets/images/svg/item5.svg" alt="item-5">
                     <!-- <div class="container"> -->
                     <div class="title">
                         <h2>Special Offer</h2>
                         <div class="loader-line"></div>
                         <div class="sub-title">
                             <p>Find Special Offer.</p>
                         </div>
                     </div>
                     <!-- <div class="row"> -->
                         <?php
                            include './Admin/backend/connection.php';

                            $sql = "select * from mst_product where comboo_status=2";
                            $result = mysqli_query($con, $sql);
                            while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                             <div class="col-xxl-3 col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12">
                                 <form action="php_cart.php" method="post">
                                     <div class="vertical-product-box" style="width:400px">
                                         <div class="vertical-product-box-img bg-size ">
                                             <img class="product-img-top w-100 bg-img" src="./Admin/<?php echo $row['product_image']; ?>"
                                                 alt="vp1">
                                         </div>
                                         <div class="vertical-product-body">
                                             <div class="d-flex align-items-center justify-content-between mt-sm-3 mt-2">
                                                 <h4 class="vertical-product-title"><?php echo $row['product_name']; ?></h4>
                                                 <h6><?php 
                                                 $rating= $row['product_rate'];
                                                 for($i=0;$i<5;$i++)
                                                 {
                                                  if($i<$rating)
                                                  {
                                                    echo '<i class="fa fa-star" style="color:#FFD700"></i>';
                                                  }
                                                  else
                                                  {
                                                    echo '<i class="fa fa-star-o" style="color:#FFD700"></i>';
                                                  }
                                                 }
                                                 ?></h6>
                                             </div> 
                                             <h5 class="product-items"><?php echo $row['product_detail']; ?></h5>
                                            
                                            
                                             
                                         </div>
                                         <div class="bottom-panel d-flex align-items-center justify-content-between gap-1">
                                             <h5 class="place">Rs.<?php echo $row['product_price']; ?></h5>

                                             <input type="hidden" value="1" min="1" max="10" name="qty">
                                             <input type="hidden" name="price" value=<?php echo $row['product_price']; ?>>
                                             <input type="hidden" name="pname" value=<?php echo $row['pid']; ?>>
                                             <!-- <input type="hidden" value=<?php echo $UID ?>> -->
                                             <button type="submit" name="submit" class="btn theme-outline cart-btn rounded-2">Add
                                                 Cart</button>
                                         </div>
                                     </div>
                                 </form>
                             </div>
                         <?php
                            }
                            ?>


                     </div>
                     <!-- </div> -->
                 </section>
             </div>
         </div>
     </div>
 </div>


 <!-- popular restaurant section starts -->

 <section class="popular-restaurant section-b-space ratio3_2 overflow-hidden">
     <img class="img-fluid item-5" src="assets/images/svg/item5.svg" alt="item-5">
     <div class="container">
         <div class="title">
             <h2>Popular Food</h2>
             <div class="loader-line"></div>
             <div class="sub-title">
                 <p>Find popular Food.</p>
             </div>
         </div>
         <div class="row g-4">
             <?php
                include './Admin/backend/connection.php';

                $sql = "select * from mst_product LIMIT 8";
                $result = mysqli_query($con, $sql);
                while ($row = mysqli_fetch_assoc($result)) {
                ?>
                 <div class="col-xxl-3 col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12">
                     <form action="php_cart.php" method="post">
                         <div class="vertical-product-box">
                             <div class="vertical-product-box-img">
                                 <img class="product-img-top w-100 bg-img" src="./Admin/<?php echo $row['product_image']; ?>"
                                     alt="vp1">
                             </div>
                             <div class="vertical-product-body">
                                 <div class="d-flex align-items-center justify-content-between mt-sm-3 mt-2">
                                     <h6 class="vertical-product-title"><?php echo $row['product_name']; ?></h6>
                                     <h6><?php 
                                                 $rating= $row['product_rate'];
                                                 for($i=0;$i<5;$i++)
                                                 {
                                                  if($i<$rating)
                                                  {
                                                    echo '<i class="fa fa-star" style="color:#FFD700"></i>';
                                                  }
                                                  else
                                                  {
                                                    echo '<i class="fa fa-star-o" style="color:#FFD700"></i>';
                                                  }
                                                 }
                                                 ?></h6>
                                 </div>
                                 <h5 class="product-items"><?php echo $row['product_detail']; ?></h5>
                             </div>
                             <div class="bottom-panel d-flex align-items-center justify-content-between gap-1">
                                 <h5 class="place">Rs.<?php echo $row['product_price']; ?></h5>

                                 <input type="hidden" value="1" min="1" max="10" name="qty">
                                 <input type="hidden" name="price" value=<?php echo $row['product_price']; ?>>
                                 <input type="hidden" name="pname" value=<?php echo $row['pid']; ?>>
                                 <!-- <input type="hidden" value=<?php echo $UID ?>> -->
                                 <button type="submit" name="submit" class="btn theme-outline cart-btn rounded-2">Add
                                     Cart</button>
                             </div>
                         </div>
                     </form>
                 </div>
             <?php
                }
                ?>


         </div>
     </div>
 </section>



 <!-- popular restaurant section end -->
 <section class="restaurant-list section-b-space banner-section ratio3_2">
     <div class="container">
         <div class="title restaurant-title w-border pb-0">
             <h2>Pre Order Foods</h2>
             <div class="loader-line"></div>
             <ul class="nav nav-pills restaurant-tab tab-style2 w-100 border-0 m-0" id="Tab" role="tablist">
                 <li class="nav-item" role="presentation">
                     <button class="nav-link active" id="pill-pizzatab" data-bs-toggle="pill" name="pizzatab"
                         data-bs-target="#pizzatab">
                         Crispy Chicken Strips
                     </button>
                 </li>
                 <li class="nav-item" role="presentation">
                     <button class="nav-link" id="pill-Burger-tab" data-bs-toggle="pill"
                         data-bs-target="#Burger-tab">
                         Crispy Chicken Pop-corn
                     </button>
                 </li>
                 <li class="nav-item" role="presentation">
                     <button class="nav-link" id="pill-Mocktail-tab" data-bs-toggle="pill" data-bs-target="#Mocktail-tab">
                         Drum Stick
                     </button>
                 </li>
                 <li class="nav-item" role="presentation">
                     <button class="nav-link" id="pill-Coffee-tab" data-bs-toggle="pill" data-bs-target="#Coffee-tab">
                         Lolypop
                     </button>
                 </li>
             </ul>
         </div>
         <div class="tab-content restaurant-content" id="TabContent">
             <div class="tab-pane fade show active" id="pizzatab">
                 <div class="row g-lg-4 g-3">
                     <?php
                        include './Admin/backend/connection.php';
                        $sql = "select * from mst_product where status=1";
                        $result = mysqli_query($con, $sql);
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                         <div class="col-xl-3 col-lg-4 col-sm-6">
                             <form action="php_cart.php" method="post">
                                 <div class="vertical-product-box">
                                     <div class="vertical-product-box-img">
                                         <img class="product-img-top w-100 bg-img" src="./Admin/<?php echo $row['product_image']; ?>"
                                             alt="vp1">
                                     </div>
                                     <div class="vertical-product-body">
                                         <div class="d-flex align-items-center justify-content-between mt-sm-3 mt-2">
                                             <h4 class="vertical-product-title w-50"><?php echo $row['product_name']; ?></h4>
                                             <h6>
                                             <?php 
                                                 $rating= $row['product_rate'];
                                                 for($i=0;$i<5;$i++)
                                                 {
                                                  if($i<$rating)
                                                  {
                                                    echo '<i class="fa fa-star" style="color:#FFD700"></i>';
                                                  }
                                                  else
                                                  {
                                                    echo '<i class="fa fa-star-o" style="color:#FFD700"></i>';
                                                  }
                                                 }
                                                 ?></h6>
                                         </div>
                                         <h5 class="product-items">
                                             <?php echo $row['product_detail']; ?>
                                         </h5>
                                     </div>
                                     <div class="bottom-panel d-flex align-items-center justify-content-between gap-1">
                                         <h5 class="place">Rs.<?php echo $row['product_price']; ?></h5>
                                         <button type="submit" name="submit" class="btn theme-outline cart-btn rounded-2">Add
                                             Cart</button>
                                         <input type="hidden" value="1" min="1" max="10" name="qty">
                                         <input type="hidden" name="price" value=<?php echo $row['product_price']; ?>>
                                         <input type="hidden" name="pname" value=<?php echo $row['pid']; ?>>
                                     </div>
                                 </div>
                             </form>
                         </div>
                     <?php
                        }
                        ?>
                 </div>
             </div>
             <div class="tab-pane fade" id="Burger-tab">
                 <div class="row g-lg-4 g-3">


                     <?php
                        include './Admin/backend/connection.php';
                        $sql = "select * from mst_product where status=2";
                        $result = mysqli_query($con, $sql);
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                         <div class="col-xl-3 col-lg-4 col-sm-6">
                             <form action="php_cart.php" method="post">
                                 <div class="vertical-product-box">
                                     <div class="vertical-product-box-img">
                                         <img class="product-img-top w-100 bg-img" src="./Admin/<?php echo $row['product_image']; ?>"
                                             alt="vp1">
                                     </div>
                                     <div class="vertical-product-body">
                                         <div class="d-flex align-items-center justify-content-between mt-sm-3 mt-2">
                                             <h4 class="vertical-product-title w-50"><?php echo $row['product_name']; ?></h4>
                                             <h6>
                                             <?php 
                                                 $rating= $row['product_rate'];
                                                 for($i=0;$i<5;$i++)
                                                 {
                                                  if($i<$rating)
                                                  {
                                                    echo '<i class="fa fa-star" style="color:#FFD700"></i>';
                                                  }
                                                  else
                                                  {
                                                    echo '<i class="fa fa-star-o" style="color:#FFD700"></i>';
                                                  }
                                                 }
                                                 ?></h6>

                                         </div>
                                         <h5 class="product-items">
                                             <?php echo $row['product_detail']; ?>
                                         </h5>

                                     </div>

                                     <div class="bottom-panel d-flex align-items-center justify-content-between gap-1">
                                         <h5 class="place">Rs.<?php echo $row['product_price']; ?></h5>
                                         <button type="submit" name="submit" class="btn theme-outline cart-btn rounded-2">Add
                                             Cart</button>
                                         <input type="hidden" value="1" min="1" max="10" name="qty">
                                         <input type="hidden" name="price" value=<?php echo $row['product_price']; ?>>
                                         <input type="hidden" name="pname" value=<?php echo $row['pid']; ?>>

                                     </div>
                                 </div>
                             </form>
                         </div>
                     <?php
                        }
                        ?>




                 </div>
             </div>
             <div class="tab-pane fade" id="Mocktail-tab">
                 <div class="row g-lg-4 g-3">
                     <?php
                        include './Admin/backend/connection.php';
                        $sql = "select * from mst_product where status=3";
                        $result = mysqli_query($con, $sql);
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                         <div class="col-xl-3 col-lg-4 col-sm-6">
                             <form action="php_cart.php" method="post">
                                 <div class="vertical-product-box">
                                     <div class="vertical-product-box-img">
                                         <img class="product-img-top w-100 bg-img" src="./Admin/<?php echo $row['product_image']; ?>"
                                             alt="vp1">
                                     </div>
                                     <div class="vertical-product-body">
                                         <div class="d-flex align-items-center justify-content-between mt-sm-3 mt-2">
                                             <h4 class="vertical-product-title w-50"><?php echo $row['product_name']; ?></h4>
                                             <h6>
                                             <?php 
                                                 $rating= $row['product_rate'];
                                                 for($i=0;$i<5;$i++)
                                                 {
                                                  if($i<$rating)
                                                  {
                                                    echo '<i class="fa fa-star" style="color:#FFD700"></i>';
                                                  }
                                                  else
                                                  {
                                                    echo '<i class="fa fa-star-o" style="color:#FFD700"></i>';
                                                  }
                                                 }
                                                 ?></h6>
                                         </div>
                                         <h5 class="product-items">
                                             <?php echo $row['product_detail']; ?>
                                         </h5>

                                     </div>

                                     <div class="bottom-panel d-flex align-items-center justify-content-between gap-1">
                                         <h5 class="place">Rs.<?php echo $row['product_price']; ?></h5>
                                         <button type="submit" name="submit" class="btn theme-outline cart-btn rounded-2">Add
                                             Cart</button>
                                         <input type="hidden" value="1" min="1" max="10" name="qty">
                                         <input type="hidden" name="price" value=<?php echo $row['product_price']; ?>>
                                         <input type="hidden" name="pname" value=<?php echo $row['pid']; ?>>
                                     </div>
                                 </div>
                             </form>
                         </div>
                     <?php
                        }
                        ?>



                 </div>
             </div>
             <div class="tab-pane fade" id="Coffee-tab">
                 <div class="row g-lg-4 g-3">
                     <?php
                        include './Admin/backend/connection.php';
                        $sql = "select * from mst_product where status=4";
                        $result = mysqli_query($con, $sql);
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                         <div class="col-xl-3 col-lg-4 col-sm-6">
                             <form action="php_cart.php" method="post">
                                 <div class="vertical-product-box">
                                     <div class="vertical-product-box-img">
                                         <img class="product-img-top w-100 bg-img" src="./Admin/<?php echo $row['product_image']; ?>"
                                             alt="vp1">
                                     </div>
                                     <div class="vertical-product-body">
                                         <div class="d-flex align-items-center justify-content-between mt-sm-3 mt-2 ">
                                             <h4 class="vertical-product-title w-50"><?php echo $row['product_name']; ?></h4>
                                            <p>
                                             <?php 
                                                 $rating= $row['product_rate'];
                                                 for($i=0;$i<5;$i++)
                                                 {
                                                  if($i<$rating)
                                                  {
                                                    echo '<i class="fa fa-star" style="color:#FFD700"></i>';
                                                  }
                                                  else
                                                  {
                                                    echo '<i class="fa fa-star-o" style="color:#FFD700"></i>';
                                                  }
                                                 }
                                                 ?><p>
                                         </div>
                                         <h5 class="product-items">
                                             <?php echo $row['product_detail']; ?>
                                         </h5>

                                     </div>

                                     <div class="bottom-panel d-flex align-items-center justify-content-between gap-1">
                                         <h5 class="place">Rs.<?php echo $row['product_price']; ?></h5>
                                         <button type="submit" name="submit" class="btn theme-outline cart-btn rounded-2">Add
                                             Cart</button>
                                         <input type="hidden" value="1" min="1" max="10" name="qty">
                                         <input type="hidden" name="price" value=<?php echo $row['product_price']; ?>>
                                         <input type="hidden" name="pname" value=<?php echo $row['pid']; ?>>
                                     </div>
                                 </div>
                             </form>
                         </div>
                     <?php
                        }
                        ?>



                 </div>
             </div>
         </div>
         <div class="title restaurant-title w-border pb-0">
             <marquee>
                 <h4 style="color:red">****** Deep Souce <span style="font-size: 30px; color:blue"><b>free</b></span> for first order ******</h4>
             </marquee>
         </div>
     </div>
 </section>


 <!-- featured Restaurants section end -->





 <?php
    include 'mst_footer.php';
    ?>