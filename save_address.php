<?php
 include 'mst_header.php';
 $sadd=1;

 if(isset($_SESSION['UID']))
{
    $UID = $_SESSION['UID'];
}


$sql="select * from mst_user where uid='$UID'";
$result=mysqli_query($con,$sql);
if($row=mysqli_fetch_array($result))
{
  
    $mobile=$row['umobile'];
   
    $address=$row['uaddress'];
}

?>   
    <!-- page head section starts -->
    <section class="page-head-section" style="background-image: url('assets/images/home-bg.jpg') !important;">
        <div class="container page-heading">
            <h2 class="h3 mb-3 text-white text-center">Saved Address</h2>
          
        </div>
    </section>
    <!-- page head section end -->

    <!-- card section starts -->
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
                    <div class="address-section bg-color h-100 mt-0">
                        <div class="title">
                            <div class="loader-line"></div>
                            <h3>Saved Address</h3>
                        </div>
                        <div class="row g-3">
                           
                            <div class="col-md-6">
                                <div class="address-box white-bg">
                                    <div class="address-title">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="ri-home-4-fill icon"></i>
                                            <h6>Home</h6>
                                        </div>
                                        <?php
                                                if(!empty($address) && !empty($mobile))
                                                {
                                        ?>
                                        <a href="#edit-address" class="edit-btn" data-bs-toggle="modal">Edit</a>
                                        <?php
                                                }
                                                else
                                                {

                                        ?>                                             

                                        <a href="#address-details" class="btn new-address-btn theme-outline rounded-2 mt-0"
                                        data-bs-toggle="modal">Add New Address</a>
                                        <?php            
                                            }
                                            ?>
                                    </div>
                                    <div class="address-details">
                                        <h6>
                                            <?php echo $address?>
                                        </h6>
                                        <h6 class="phone-number"><?php echo $mobile?></h6>
                                    </div>
                                </div>
                            </div>
                           
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- profile section end -->


    
    <!-- edit address modal starts -->
    <div class="modal address-details-modal fade" id="edit-address" tabindex="-1" aria-labelledby="exampleModalAdress"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalAdress">
                        Address Details
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <?php
                    

                   
                    if(isset($_POST['editaddress']))
                    {
                        
                        $address=$_POST['txtaddress'];                    
                        
                      

                 
                      $sql = "update mst_user set uaddress='$address' where uid='$UID'";           
                    
                      if($result = mysqli_query($con, $sql) or die("SQL Query Failed.")){  
                        
                        //   echo '
                        
                        //   <div class="alert alert-success alerttrash alert-dismissable">
                        //                     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                        //                     You <a class="alert-link" href="login.php">Singed Up successfully</a>.
                        //                     </div>
                          
                        //   ';


                        //   header("location:login.php");                        

                        
                                      
                      }  
                      else{                 
                          echo 'Failuer';
                      } 
                      
						
	
                     }
             
                ?>
                <form class="row g-3" method="post">
                <div class="modal-body">
                   
                             <div class="col-md-12">
                            <label for="inputCountry" class="form-label">Enter Address</label>
                            <textarea name="txtaddress" class="form-control" id="inputCountry" placeholder="Enter Your Address" ></textarea>               
                        </div>
                       
                   
                </div>
                <div class="modal-footer">
                   
                    <button class="btn theme-btn mt-0" type="submit" name="editaddress">SUBMIT</button>
                </div>
                </form>
            </div>
        </div>
    </div>
    <!-- edit address modal end -->


      <!-- add-card modal starts -->
      <div class="modal address-details-modal fade" id="address-details" tabindex="-1" aria-labelledby="addModalAdress"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="addModalAdress">
                        Address Details
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <?php
                    

                   
                    if(isset($_POST['btnaddress']))
                    {
                        
                        $address=$_POST['txtaddress'];                    
                        
                      

                 
                      $sql = "update mst_user set uaddres='$address' where uid='$UID'";           
                    
                      if($result = mysqli_query($con, $sql) or die("SQL Query Failed.")){  
                        
                          echo '
                        
                          <div class="alert alert-success alerttrash alert-dismissable">
                                            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                                            You <a class="alert-link" href="#">Singed Up successfully</a>.
                                            </div>
                          
                          ';


                          header("location:save_address.php");                        

                        
                                      
                      }  
                      else{                 
                          echo 'Failuer';
                      } 
                      
						
	
                     }
             
                ?>
                <form class="row g-3" method="post" action="edit_address.php">
                <div class="modal-body">
                   
                             <div class="col-md-12">
                            <label for="inputCountry" class="form-label">Enter Address</label>
                            <textarea name="newaddress" class="form-control" id="inputCountry" placeholder="Enter Your Address"></textarea>               
                        </div>
                       
                   
                </div>
                <div class="modal-footer">
                   
                    <button class="btn theme-btn mt-0" type="submit" name="btnaddress">SUBMIT</button>
                </div>
                </form>
            </div>
        </div>
    </div>
    <!-- add-card modal end -->


<?php
 include 'mst_footer.php';
?> 