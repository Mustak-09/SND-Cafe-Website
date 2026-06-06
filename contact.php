<?php
    include 'mst_header.php';
 ?>
  
  <!-- page head section starts -->
    <section class="page-head-section" style="background-image: url('assets/images/home-bg.jpg') !important;">
        <div class="container page-heading">
            <h2 class="h3 mb-3 text-white text-center">Contact</h2>
           
        </div>
    </section>
    <!-- page head section end -->

    <!-- contact section starts -->
    <section class="section-b-space">
        <div class="container">
            <div class="title animated-title">
                <div class="loader-line"></div>
                <div class="d-flex align-items-center justify-content-between flex-wrap w-100">
                    <div>
                        <h2>Inform us of Yourself</h2>
                        <h6>
                            Contact us if you have any queries or merely want to say hi.
                        </h6>
                    </div>
                </div>
            </div>
            <div class="contact-detail">
                <div class="row g-4">
                    <div class="col-xxl-4 col-md-6">
                        <div class="contact-detail-box">
                            <div class="contact-icon">
                                <i class="ri-phone-fill"></i>
                            </div>
                            <div>
                                <div class="contact-detail-title">
                                    <h4>Phone</h4>
                                </div>
                                <div class="contact-detail-contain">
                                    <p>(+1) 618 190 496</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-4 col-md-6">
                        <div class="contact-detail-box">
                            <div class="contact-icon">
                                <i class="ri-mail-open-fill"></i>
                            </div>
                            <div>
                                <div class="contact-detail-title">
                                    <h4>Email</h4>
                                </div>
                                <div class="contact-detail-contain">
                                    <p>sndkitchen6891@gmail.com</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-4 col-md-6">
                        <div class="contact-detail-box">
                            <div class="contact-icon">
                                <i class="ri-map-pin-fill"></i>
                            </div>
                            <div>
                                <div class="contact-detail-title">
                                    <h4>SND CLOUD KITCHEN</h4>
                                </div>
                                <div class="contact-detail-contain">
                                    <p>Sangli Naka</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="col-xxl-3 col-md-6">
                        <div class="contact-detail-box">
                            <div class="contact-icon">
                                <i class="ri-building-fill"></i>
                            </div>
                            <div>
                                <div class="contact-detail-title">
                                    <h4>Bournemouth Office</h4>
                                </div>
                                <div class="contact-detail-contain">
                                    <p>Visitación de la Encina 22</p>
                                </div>
                            </div>
                        </div>
                    </div> -->
                </div>
            </div>
            <div class="row g-4">
                <div class="col-xl-8">
                 <form class="row g-3" action="enquiry.php" method="post">
                       <div class="contact-form">
                            <div class="col-md-6">
                                <label for="inputFirstname" class="form-label mt-0">First Name</label>
                                <input type="text" class="form-control" id="inputFirstname" name="fname"
                                    placeholder="Enter your fist name">
                            </div>
                            <div class="col-md-6">
                                <label for="inputLastname" class="form-label mt-0">Last Name</label>
                                <input type="text" class="form-control" id="inputLastname" name="lname"
                                    placeholder="Enter your last name">
                            </div>
                            <div class="col-md-6">
                                <label for="inputEmail" class="form-label">Email</label>
                                <input type="email" class="form-control" id="inputEmail" placeholder="Enter your email" name="email">
                            </div>
                            <div class="col-md-6">
                                <label for="inputPhone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="inputPhone" placeholder="Enter your number" name="phone_number">
                            </div>
                            <div class="col-md-12">
                                <label for="inputtext" class="form-label">How Can We Help You?</label>
                                <textarea class="form-control" id="inputtext" rows="3" name="enquiry"
                                    placeholder="Hi there, I would like to...."></textarea>
                            </div>
                          <div class="buttons d-flex align-items-center justify-content-end gap-3">
                            <button name="contact_submit" class="btn theme-btn mt-0">SUBMIT</button>
                          </div>
                       </div>
                   </form>
                </div>
                <div class="col-xl-4">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3821.377573967058!2d74.47566257593041!3d16.708002122019682!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc11ded0475eadb%3A0x79f3c5079c954ace!2sSharad%20Institute%20of%20Technology%20College%20of%20Engineering%2C%20Ichalkaranji%20(Kolhapur)!5e0!3m2!1sen!2sin!4v1736631998139!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

                
                   
                </div>
            </div>
        </div>
    </section>
    <!-- contact section end -->

<?php
  include 'mst_footer.php';
?>