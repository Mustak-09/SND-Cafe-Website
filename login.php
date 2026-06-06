<?php
 include 'mst_header.php';
?>
 

 <section class="page-head-section" style="background-image: url('assets/images/home-bg.jpg') !important;">
        <div class="container page-heading">
            <h2 class="h3 mb-3 text-white text-center">Login</h2>
            
        </div>
    </section>

<!-- signin page start -->
    <section class="login-hero-section section-b-space">
        <div class="container">
            <div class="row">
                <div class="col-xl-5 col-lg-6 col-md-10 m-auto">

                <?php
                    if(isset($_POST['btnlogin']))
                    {
                        $mobile=$_POST['txtmobile'];
                        $pass=$_POST['txtpass'];
						

						$sql = "select * from mst_user where umobile='$mobile' and upassword='$pass' and status='1'"; 
						
						$result = mysqli_query($con, $sql) or die("SQL Query Failed.");
						
						if(mysqli_num_rows($result)==1)
						{   
							$row=$result->fetch_array();
						   $Id= $row['uid'];
                            $_SESSION['UID']=$row['uid'];
						echo '<script>
                        window.location.href="index.php"
                        </script>' ;                     
						}            
						else{
						   
							echo 'Login failed';
						}
	
                     }
              ?>
                    <div class="login-data">
                        <form class="auth-form" method="post">
                            <h2>Sign in</h2>
                            <h5>
                                or
                                <a href="signup.php"><span class="theme-color">create an a account</span></a>
                            </h5>
                            <div class="form-input">
                                <input type="text" class="form-control" placeholder="Enter your number" name="txtmobile">
                                <i class="ri-phone-line"></i>
                            </div>
                            <div class="form-input">
                                <input type="password" class="form-control" placeholder="Enter your password" name="txtpass">
                                <i class="ri-lock-password-line"></i>
                            </div>
                            <button class="btn theme-btn submit-btn w-100 rounded-2" name="btnlogin">Log In</button>
                           
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
<!-- signin page end -->


<?php
 include 'mst_footer.php';
?>
 