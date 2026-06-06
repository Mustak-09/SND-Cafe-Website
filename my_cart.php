<?php
 include 'mst_header.php';

 if(isset($_SESSION['UID']))
 {
     $UID = $_SESSION['UID'];
 }
 else{
  
   
                         echo "<script>alert('Please Login First')
                         	window.location.href='login.php';
                            </script>";
                              }
                                                                 


?>
 
 <!-- page head section starts -->
    <section class="page-head-section" style="background-image: url('assets/images/home-bg.jpg') !important;">
        <div class="container page-heading">
            <h2 class="h3 mb-3 text-white text-center">My Cart</h2>
          
        </div>
    </section>
    <!-- page head section end -->

                    <section class="account-section section-b-space pt-0">
        <div class="container">
            <div class="layout-sec">
                    <div class="row g-lg-4 g-4">

<div class="col-lg-3">                        
</div>
                    <div class="col-lg-6">
                        <div class="order-summery-section sticky-top">

                        <form method="post" action="update_quantity.php">
                            <div class="checkout-detail">
                                <ul>
                                    <li>
                                    <?php
                  include './Admin/backend/connection.php';
                  $sql="select o.oid,p.product_name,o.product_price,o.quantity,o.Total FROM `mst_order` o INNER join `mst_product` p ON o.pid=p.pid INNER JOIN `mst_user` u ON o.uid=u.uid  WHERE o.uid = $UID and o.status=1;";
                  $result=mysqli_query($con,$sql);
                  $subTotal=0;
                  while($row=mysqli_fetch_assoc($result))
                  {
                    $place=$row['product_price'] * $row['quantity'];
                    $subTotal=$subTotal+$place;
                    ?>
                                        <div class="horizontal-product-box">
                                            <div class="product-content">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <h5><?php echo $row['product_name']?></h5>
                                                    <h6 class="product-price">Rs.<?php echo $row['product_price']?></h6>
                                                </div>
                                                <div class="d-flex align-items-center justify-content-between mt-md-2 mt-1 gap-1">
                                                    <h6 class="place">Rs.<?php echo $place?></h6>
                                                    <div class="plus-minus">
                                                        <i class="ri-subtract-line sub"></i>
                                                        <input type="number" value="<?php echo $row['quantity']?>" min="1" max="10" name="qty[<?php echo $row['oid']; ?>]">
                                                        <i class="ri-add-line add"></i> 
                                                        
                                                    </div>
                                                </div>
                                            
                                            </div>
                                        </div>
                                        <?php
                                        
                                      
                                }
                                ?>
                                    </li>
                                </ul>
                                <h5 class="bill-details-title fw-semibold dark-text">
                                    Bill Details
                                </h5>
                               
                                     <div class="sub-total">
                                     <h6 class="content-color fw-normal">Sub Total</h6>
                               <h6 class="fw-semibold"><?php echo $subTotal?></h6>
                                </div>
                                <div class="sub-total">
                                   
                                    <h6 class="content-color fw-normal">
                                        Delivery Charge 
                                    </h6>
                                    <h6 class="fw-semibold success-color">Rs.20</h6>
                                </div>
                                
                                <div class="grand-total">
                                    <h6 class="fw-semibold dark-text">To Pay</h6>
                                    <h6 class="fw-semibold amount"><?php echo $subTotal + 20?></h6>
                                </div>
                          
                                <br>

                                <ul class="card-list">
                                                <li>
                                                    <div class="form-check ">
                                                        <label class="form-check-label" for="cashRadio">
                                                            <span class="card-name dark-text">
                                                                Cash on Delivery
                                                            </span>
                                                        </label>
                                                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="cashRadio" checked="">
                                                    </div>
                                                </li>
                                </ul>
                            

                                <button name="save" class="btn theme-btn restaurant-btn w-100 rounded-2">CHECKOUT</button>
                               
                                <img class="dots-design" src="assets/images/svg/dots-design.svg" alt="dots">
                            </div>
                        </form>
                        </div>
                    </div>
                    </div>
                    </div>
        </div>
    </section>


                
           
<?php
 include 'mst_footer.php';
?>