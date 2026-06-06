<?php
 include 'mst_header.php';
 if(isset($_SESSION['UID']))
 {
     $UID = $_SESSION['UID'];
 }

 ?>
 <style>
    table.table-bordered td.text-center {
    text-align: center !important;
}
</style>
<?php

 ?>
 <!-- page head section starts -->
    <section class="page-head-section" style="background-image: url('assets/images/home-bg.jpg') !important;">
        <div class="container page-heading">
            <h2 class="h3 mb-3 text-white text-center">My Order</h2>
           
        </div>
    </section>
    <!-- page head section end -->

    <!-- profile section starts -->
    <section class="profile-section section-b-space">
        <div class="container">
            <div class="row g-3">
                <div class="col-lg-3">
                    <div class="profile-sidebar sticky-top">
                        <div class="profile-cover">
                            <img class="img-fluid profile-pic" src="assets/images/icons/p5.png" alt="profile">
                        </div>
                       
                            <?php
                                include 'side_profile_menu.php';
                            
                            ?>
                    </div>
                </div>
                <div class="col-lg-9">
                    <div class="my-order-content">
                        <div class="title">
                            <div class="loader-line"></div>
                            <h3>My Order</h3>
                        </div>
                        <ul class="order-box-list">
                            <li>
                                <div class="order-box">
                                    <div class="order-box-content">
                                    <div class="order-details">
                                    <div class="table-responsive">
                                        <table class="table table-borderd">
                                            <tbody>
                                              
                                        <?php
                                       
                                        $sql="select p.product_name,o.product_price,o.quantity,o.Time,o.Total from mst_order o 
                                        INNER JOIN mst_product p ON p.pid=o.pid 
                                        INNER JOIN mst_user u ON u.uid=o.uid where o.uid=$UID and o.status=1";
                                        $result=mysqli_query($con,$sql);
                                        $subTotal=0;
                                        while($row=mysqli_fetch_assoc($result))
                                        {
                                            $place=$row['product_price'] * $row['quantity'];
                                            $subTotal=$subTotal+$place;
                                            ?>
                                        <!-- <div class="brand-icon">
                                            <img class="img-fluid icon" src="assets/images/icons/brand2.png"
                                                alt="brand3">
                                        </div> -->
                                       
                                            <div class="d-flex align-items-center justify-content-between w-100">
                                            <tr>
                                                <td>
                                                <h5 class="brand-name dark-text fw-medium">
                                                  <?php echo $row['product_name']?>
                                                </h5>
                                                </td>
                                                <td class="text-center">
                                                <h5 class="brand-name dark-text fw-medium">
                                                  <?php echo $row['product_price']?>
                                                </h5>
                                                </td>
                                                <td class="text-center">
                                                <h5 class="brand-name dark-text fw-medium">
                                                  <?php echo $row['quantity']?>
                                                </h5>
                                                </td>
                                                <td>
                                                <h6 class="fw-medium content-color text-end">
                                                    <?php echo $row['Time'];?>
                                                </h6>
                                                </td>
                                            </tr>
                                               </div>
                                            
                                            <!-- <h6 class="fw-medium dark-text">
                                                <span class="fw-normal content-color">Transaction Id :
                                                </span>
                                                #ACB12345458
                                            </h6> -->
                                        
                                        <?php
                                        }
                                        ?>
                                                <td>
                                                    <h6 style="font-weight:800; color:green">Delivery Charges: Rs.20</h6>
                                                </td>
                                        </tbody>
                                        </table>
                                        </div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mt-sm-3 mt-2">
                                        <h6 class="fw-medium dark-text">
                                            <span class="fw-normal content-color">Total Amount :</span>
                                           <?php echo $subTotal + 20 ?>
                                        </h6>
                                       
                                    </div>
                                </div>
                            </li>
                           
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- profile section end -->


<?php
 include 'mst_footer.php';
?>