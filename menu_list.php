<?php
 include 'mst_header.php';
 $UID=1;
?>
 
 <!-- page head section starts -->
    <section class="page-head-section" style="background-image: url('assets/images/home-bg.jpg') !important;">
        <div class="container page-heading">
            <?php
            include './Admin/backend/connection.php';
            if(isset($_GET['id']))
                        {
            $CID=$_GET['id'];
            $sql="select category_name from mst_category where cid=$CID";
            $result=mysqli_query($con,$sql);
            while($row=mysqli_fetch_assoc($result))
                        {
                ?>
            <h2 class="h3 mb-3 text-white text-center"><?php echo $row['category_name']?></h2>
            <?php
            }
        }
        else
        {
            ?>
             <h2 class="h3 mb-3 text-white text-center">Menu Grid</h2>
             <?php
        }
        ?>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb flex-lg-nowrap justify-content-center justify-content-lg-star">
                    <!-- <li class="breadcrumb-item">
                        <a href="index.html"><i class="ri-home-line"></i>Home</a>
                    </li> -->
                    <!-- <li class="breadcrumb-item active" aria-current="page">
                        Menu Grid
                    </li> -->
                </ol>
            </nav>
        </div>
    </section>
    <!-- page head section end -->

    <!-- menu section starts -->
    <section class="menu-section section-b-space">
        <div class="container">
            <div class="row">
                <div class="col-xl-12 col-lg-8">
                    <div class="row g-3 ratio2_3">
                        <?php
                        include './Admin/backend/connection.php';
                        if(isset($_GET['id']))
                        {
                            $CID=$_GET['id'];
                        $sql="select * from mst_product where cid=$CID";
                        $result=mysqli_query($con,$sql);
                        while($row=mysqli_fetch_assoc($result))
                        {
                        ?>
                        <div class="col-xl-3 col-sm-6">
                            <form action="php_cart.php" method="post">
                            <div class="pharmacy-product-box">
                                <div>
                                    <div class="pharmacy-product-img bg-white">
                                        <img class="bg-img img" src="./Admin/<?php echo $row['product_image'];?>" alt="p1">
                                    </div>
                                </div>
                                <div class="pharmacy-product-details">
                                    <div class="d-flex justify-content-between">
                                    <h6 class="content-color"><?php echo $row['product_name'];?></h6>
                                    <h6>Rating:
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
                                                 ?></h6></div>
                                    <h5 class="product-name dark-text">
                                        <?php echo $row['product_detail'];?>
                                    </h5>
                                    <div class="d-flex align-items-center justify-content-between my-1">
                                        <h5 class="fw-medium theme-color price">
                                           Rs.<?php echo $row['product_price'];?> 
                                        </h5>
                                       
                                    </div>
                                    <div class="bottom-panel d-flex align-items-center justify-content-between gap-1">
                                        <div class="plus-minus">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <i class="ri-subtract-line sub"></i>
                                                <input type="number" value="1" min="1" max="10" name="qty">
                                                <input type="hidden" name="price" value=<?php echo $row['product_price'];?>>
                                                <input type="hidden" name="pname" value=<?php echo $row['pid'];?>>
                                                <input type="hidden" value=<?php echo $UID?>>
                                                <i class="ri-add-line add"></i>
                                            </div>
                                        </div>
                                        <button type="submit" name="submit" class="btn theme-outline cart-btn rounded-2">Add
                                            Cart</button>
                                    </div>
                                </div>
                            </div>
                            </form>
                        </div>
                        <?php
                        }
                    }
                    else{
                          $sql="select * from mst_product where comboo_status=0";
                          $result=mysqli_query($con,$sql);
                          while($row=mysqli_fetch_assoc($result))
                        {
                        ?>
                        <div class="col-xl-3 col-sm-6">
                            <form action="php_cart.php" method="post">
                            <div class="pharmacy-product-box">
                                <div>
                                    <div class="pharmacy-product-img bg-white">
                                        <img class="bg-img img" src="./Admin/<?php echo $row['product_image'];?>" alt="p1">
                                    </div>
                                </div>
                                <div class="pharmacy-product-details">
                                    <div class="d-flex justify-content-between">
                                    <h6 class="content-color"><?php echo $row['product_name'];?></h6>
                                    <h6>Rating:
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
                                                 ?></h6></div>
                                    <h5 class="product-name dark-text">
                                        <?php echo $row['product_detail'];?>
                                    </h5>
                                    <div class="d-flex align-items-center justify-content-between my-1">
                                        <h5 class="fw-medium theme-color price">
                                           Rs.<?php echo $row['product_price'];?> 
                                        </h5>
                                       
                                    </div>
                                    <div class="bottom-panel d-flex align-items-center justify-content-between gap-1">
                                        <div class="plus-minus">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <i class="ri-subtract-line sub"></i>
                                                <input type="number" value="1" min="1" max="10" name="qty">
                                                <input type="hidden" name="price" value=<?php echo $row['product_price'];?>>
                                                <input type="hidden" name="pname" value=<?php echo $row['pid'];?>>
                                                <input type="hidden" value=<?php echo $UID?>>
                                                <i class="ri-add-line add"></i>
                                            </div>
                                        </div>
                                        <button type="submit" name="submit" class="btn theme-outline cart-btn rounded-2">Add
                                            Cart</a>
                                    </div>
                                </div>
                            </div>
                            </form>
                        </div>
                        <?php
                        }
                    }
                    ?>
                        
                        
                       
                    </div>
                </div>
              
            </div>
        </div>
    </section>
    <!-- menu section end -->

<?php
 include 'mst_footer.php';
?>