<?php
 include 'mst_header.php';

?>
 
 <!-- page head section starts -->
    <section class="page-head-section" style="background-image: url('assets/images/home-bg.jpg') !important;">
        <div class="container page-heading">
            <h2 class="h3 mb-3 text-white text-center">Create Account</h2>
           
        </div>
    </section>
    <!-- page head section end -->

    <!-- signup page start -->
    <section class="login-hero-section section-b-space">
        <div class="container">
            <div class="row">
                <div class="col-xl-5 col-lg-6 col-md-10 m-auto">

                <?php
                    if(isset($_POST['btnregister']))
                    {
                        $umobile=$_POST['txtmobile'];
                        $pass=$_POST['txtpass'];
                        $name=$_POST['txtname'];
                        $email=$_POST['txtemail'];   
                        $address=$_POST['new_address']; 
                        $ucity=$_POST['city'];                
                        
                      

                  $query=mysqli_query($con,"SELECT * FROM mst_user WHERE umobile='$umobile'");
                  if(mysqli_num_rows($query)>0)
                  {
                      echo '<div class="alert alert-warning alerttrash alert-dismissable">
                      <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                      <a class="alert-link" href="#">already Exist</a>.
                      </div>';
                  }
                  
                  else{
                      $sql = "insert into mst_user(uname,umobile,uemail,upassword,uaddress,city) values('$name','$umobile','$email','$pass','$address',' $ucity')";           
                    
                      if($result = mysqli_query($con, $sql) or die("SQL Query Failed.")){  
                        
                          echo '
                        
                          <div class="alert alert-success alerttrash alert-dismissable">
                                            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                                            You <a href="login.php" class="alert-link" href="#">Singed Up successfully</a>.
                                            </div>
                          
                          ';


                        //   header("location:login.php");                        

                        
                                      
                      }  
                      else{                 
                          echo 'Failuer';
                      } 
                  }        
						
	
                     }
              ?>
                    <div class="login-data">
                        <form class="auth-form" method="post">
                            <h2>Sign up</h2>
                            <h5>
                                or
                                <a href="login.php"><span class="theme-color">login to your account</span></a>
                            </h5>
                            <div class="form-input">
                                <input type="text" class="form-control" placeholder="Enter your name" name="txtname">
                                <i class="ri-user-3-line"></i>
                            </div>

                            <div class="form-input">
                               <textarea class="form-control" id="inputCountry" placeholder="Enter Your Address" name='new_address'></textarea>
                               <i class="ri-user-3-line"></i>               
                        </div>
                        <div class="form-input">
                            <?php
                            $sql="select * from mst_city";
                            $result=mysqli_query($con,$sql);
                            if(mysqli_num_rows($result)>0)
                            {
                                ?>
                                 
                            <select class="form-control" id="fls1" required="" name="city">
                            
                              <option value="">Choose...City Only below city allow for delivery </option>
                              <?php
                              while($row=mysqli_fetch_assoc($result))
                              {
                                ?>
                              <option value=<?php echo $row['cid'];?>> <?php echo $row['city_name'];?></option>
                           <?php
                              }
                            }
                              ?>
                            </select>
                            <i class="ri-user-3-line"></i> 
                          </div>

                            <div class="form-input">
                                <input type="email" class="form-control" placeholder="Enter your email" name="txtemail">
                               
                                <i class="ri-mail-open-fill"></i>
                            </div>
                            <div class="form-input">
                                <input type="text" class="form-control" placeholder="Enter your number" name="txtmobile">
                                <i class="ri-phone-line"></i>
                            </div>
                            <div class="form-input">
                                <input type="password" class="form-control" placeholder="Enter your password" name="txtpass">
                                <i class="ri-lock-password-line"></i>
                            </div>
                            <button class="btn theme-btn submit-btn w-100 rounded-2" type="submit" name="btnregister">Sign Up</button>
                           
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- signup page end -->


<?php
 include 'mst_footer.php';
?>