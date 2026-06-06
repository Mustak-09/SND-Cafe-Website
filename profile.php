<?php
 include 'mst_header.php';
 $pid=1;
 if(isset($_SESSION['UID']))
{
    $UID = $_SESSION['UID'];
}


$sql="select * from mst_user where uid='$UID'";
$result=mysqli_query($con,$sql);
if($row=mysqli_fetch_array($result))
{
    $uname=$row['uname'];
    $umobile=$row['umobile'];
    $uemail=$row['uemail'];
    $upassword=$row['upassword'];
}
?>
 
<!-- page head section starts -->
  <section class="page-head-section" style="background-image: url('assets/images/home-bg.jpg') !important;">
        <div class="container page-heading">
            <h2 class="h3 mb-3 text-white text-center">Profile</h2>
           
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
                    <div class="change-profile-content">
                        <div class="title">
                            <div class="loader-line"></div>
                            <h3>Change Profile</h3>
                        </div>
                        <ul class="profile-details-list">
                            <li>
                                <div class="profile-content">
                                    <div class="d-flex align-items-center gap-sm-2 gap-1">
                                        <i class="ri-user-3-fill"></i>
                                        <span>Name :</span>
                                    </div>
                                    <h6><?php echo $uname;?></h6>

                                    <br>

                                    <div class="d-flex align-items-center gap-sm-2 gap-1">
                                        <i class="ri-mail-fill"></i>
                                        <span>Email :</span>
                                    </div>
                                    <h6><?php echo $uemail;?></h6>

                                    <br>

                                    
                                    <div class="d-flex align-items-center gap-sm-2 gap-1">
                                        <i class="ri-phone-fill"></i>
                                        <span>Phone Number :</span>
                                    </div>
                                    <h6><?php echo $umobile;?></h6>
                           
                                </div>
                                <!-- <a href="#name" class="btn theme-outline" data-bs-toggle="modal">Edit</a> -->

                            </li>   
                            
                            
                         
                            <li>
                                <div class="profile-content">
                                    <div class="d-flex align-items-center gap-sm-2 gap-1">
                                        <i class="ri-lock-2-fill"></i>
                                        <span>Password :</span>
                                    </div>
                                    <h6>****</h6>
                                </div>
                                <a href="#password" class="btn theme-outline mt-0" data-bs-toggle="modal">Change</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
<!-- profile section end -->





    <!-- edit password number modal starts -->
    <div class="modal profile-modal fade" id="password" aria-hidden="true" aria-labelledby="exampleModalTogglePass"
        tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title" id="exampleModalTogglePass">Password</h1>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="inputcurrentPassword" class="form-label">
                            Current Password</label>
                        <input type="password" class="form-control" id="inputcurrentPassword"
                            placeholder="Enter your current password" value="<?php echo $upassword?>">
                    </div>
                    <div class="form-group mt-2">
                        <label for="inputnewPassword" class="form-label">
                            New Password</label>
                        <input type="password" class="form-control" id="inputnewPassword"
                            placeholder="Enter your new password">
                    </div>
                    <div class="form-group mt-2">
                        <label for="inputconfirmPassword" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="inputconfirmPassword"
                            placeholder="Enter your confirm password">
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="profile.php" class="btn theme-btn" data-bs-dismiss="modal">Save</a>
                </div>
            </div>
        </div>
    </div>
    <!-- edit password number modal end -->
<?php
 include 'mst_footer.php';
?>